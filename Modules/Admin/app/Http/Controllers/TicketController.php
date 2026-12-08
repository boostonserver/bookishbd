<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Controllers;

use App\Enums\TicketCategory;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Http\Controllers\Controller;
use App\Mail\TicketReplyNotificationMail;
use App\Mail\TicketStatusChangedMail;
use App\Models\Admin;
use App\Models\Publisher;
use App\Models\SupportTicket;
use App\Models\SupportTicketMessage;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RealRashid\SweetAlert\Facades\Alert;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $query = SupportTicket::with(['publisher', 'assignedAdmin', 'messages' => fn ($q) => $q->latest()->limit(1)])
            ->latest('last_replied_at');

        // Status filter
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Category filter
        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        // Priority filter
        if ($priority = $request->input('priority')) {
            $query->where('priority', $priority);
        }

        // Publisher filter
        if ($publisherId = $request->input('publisher_id')) {
            $query->where('publisher_id', (int) $publisherId);
        }

        // Quick operational filters
        if ($request->boolean('unassigned')) {
            $query->whereNull('assigned_to_admin_id');
        }

        if ($request->boolean('needs_reply')) {
            $query->where('last_replied_by_type', 'publisher')
                ->whereNotIn('status', [TicketStatus::Resolved->value, TicketStatus::Closed->value]);
        }

        if ($request->input('assigned_to') === 'me') {
            $query->where('assigned_to_admin_id', Auth::guard('admin')->id());
        }

        // Search
        if ($search = $request->input('search')) {
            $term = '%' . addcslashes(trim($search), '\%_') . '%';
            $query->where(function ($q) use ($term) {
                $q->where('ticket_number', 'like', $term)
                  ->orWhere('subject', 'like', $term)
                  ->orWhereHas('publisher', fn ($pq) => $pq->where('name', 'like', $term));
            });
        }

        $tickets = $query->paginate(15)->withQueryString();

        // Summary counts for filter tabs
        $totalCount = SupportTicket::count();
        $openCount = SupportTicket::where('status', TicketStatus::Open)->count();
        $inProgressCount = SupportTicket::where('status', TicketStatus::InProgress)->count();
        $waitingReplyCount = SupportTicket::where('status', TicketStatus::WaitingReply)->count();
        $resolvedCount = SupportTicket::where('status', TicketStatus::Resolved)->count();
        $closedCount = SupportTicket::where('status', TicketStatus::Closed)->count();
        $unassignedCount = SupportTicket::whereNull('assigned_to_admin_id')
            ->whereNotIn('status', [TicketStatus::Resolved->value, TicketStatus::Closed->value])
            ->count();
        $needsReplyCount = SupportTicket::where('last_replied_by_type', 'publisher')
            ->whereNotIn('status', [TicketStatus::Resolved->value, TicketStatus::Closed->value])
            ->count();
        $urgentCount = SupportTicket::where('priority', TicketPriority::Urgent)
            ->whereNotIn('status', [TicketStatus::Resolved->value, TicketStatus::Closed->value])
            ->count();

        $publishers = Publisher::orderBy('name')->get(['id', 'name']);

        return view('admin::tickets.index', compact(
            'tickets',
            'publishers',
            'totalCount',
            'openCount',
            'inProgressCount',
            'waitingReplyCount',
            'resolvedCount',
            'closedCount',
            'unassignedCount',
            'needsReplyCount',
            'urgentCount'
        ));
    }

    public function show(int $id): View
    {
        $ticket = SupportTicket::with(['publisher', 'assignedAdmin', 'messages'])->findOrFail($id);
        $admins = Admin::orderBy('name')->get(['id', 'name', 'email']);

        return view('admin::tickets.show', compact('ticket', 'admins'));
    }

    public function reply(Request $request, int $id): RedirectResponse
    {
        $admin = Auth::guard('admin')->user();
        $ticket = SupportTicket::with('publisher')->findOrFail($id);

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:30000'],
            'is_internal_note' => ['nullable', 'boolean'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xlsx,zip', 'max:10240'],
        ]);

        if (!HtmlSanitizer::hasContent($validated['message'])) {
            return back()
                ->withInput()
                ->withErrors(['message' => 'দয়া করে রিপ্লাই বা নোট লিখুন।']);
        }

        $cleanMessage = HtmlSanitizer::clean($validated['message']);
        $isInternal = !empty($validated['is_internal_note']);

        $uploadedAttachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('tickets', 'public');
                    $uploadedAttachments[] = [
                        'name' => $file->getClientOriginalName(),
                        'path' => $path,
                        'size' => $file->getSize(),
                        'mime' => $file->getMimeType(),
                    ];
                }
            }
        }

        $msg = DB::transaction(function () use ($ticket, $admin, $cleanMessage, $uploadedAttachments, $isInternal): SupportTicketMessage {
            $msg = SupportTicketMessage::create([
                'ticket_id' => $ticket->id,
                'sender_type' => 'admin',
                'sender_id' => $admin?->id,
                'sender_name' => $admin?->name ?? 'Granthobazar Support Staff',
                'message' => $cleanMessage,
                'attachments' => $uploadedAttachments,
                'is_internal_note' => $isInternal,
            ]);

            if (!$isInternal) {
                $ticket->update([
                    'status' => TicketStatus::InProgress,
                    'last_replied_at' => now(),
                    'last_replied_by_type' => 'admin',
                    'assigned_to_admin_id' => $ticket->assigned_to_admin_id ?? $admin?->id,
                ]);
            }

            return $msg;
        });

        if (!$isInternal) {
            // Notify publisher safely
            if ($ticket->publisher && !empty($ticket->publisher->email)) {
                \App\Services\SafeMailService::sendAfterResponse($ticket->publisher->email, new TicketReplyNotificationMail($ticket, $msg, 'publisher'));
            }

            Alert::success('রিপ্লাই পাঠানো হয়েছে', 'প্রকাশককে ইমেইল ও নোটিফিকেশন সফলভাবে পাঠানো হয়েছে।');
        } else {
            Alert::success('নোট সংরক্ষিত', 'অভ্যন্তরীণ স্টাফ নোট সফলভাবে সংরক্ষণ করা হয়েছে।');
        }

        return redirect()->route('admin.tickets.show', $ticket->id);
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $ticket = SupportTicket::with('publisher')->findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::enum(TicketStatus::class)],
            'priority' => ['required', 'string', Rule::enum(TicketPriority::class)],
            'category' => ['nullable', 'string', Rule::enum(TicketCategory::class)],
            'assigned_to_admin_id' => ['nullable', 'exists:admins,id'],
        ]);

        $oldStatus = $ticket->status->value;
        $newStatus = $validated['status'];

        $ticket->status = $newStatus;
        $ticket->priority = $validated['priority'];
        if (!empty($validated['category'])) {
            $ticket->category = $validated['category'];
        }
        $ticket->assigned_to_admin_id = !empty($validated['assigned_to_admin_id']) ? (int) $validated['assigned_to_admin_id'] : null;

        if ($newStatus === TicketStatus::Closed->value && empty($ticket->closed_at)) {
            $ticket->closed_at = now();
        } elseif ($newStatus !== TicketStatus::Closed->value) {
            $ticket->closed_at = null;
        }

        $ticket->save();

        // If status changed, send notification email to publisher safely
        if ($oldStatus !== $newStatus) {
            if ($ticket->publisher && !empty($ticket->publisher->email)) {
                \App\Services\SafeMailService::sendAfterResponse($ticket->publisher->email, new TicketStatusChangedMail($ticket));
            }
        }

        Alert::success('স্ট্যাটাস আপডেট', 'টিকেটের স্ট্যাটাস ও অ্যাসাইনমেন্ট সফলভাবে আপডেট করা হয়েছে।');
        return redirect()->route('admin.tickets.show', $ticket->id);
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ticket_ids' => ['required', 'array', 'min:1'],
            'ticket_ids.*' => ['integer', 'exists:support_tickets,id'],
            'action' => ['required', 'string', Rule::in([
                'mark_in_progress',
                'mark_resolved',
                'mark_closed',
                'set_priority_urgent',
                'set_priority_high',
                'assign_to_me',
                'delete',
            ])],
        ]);

        $ids = $validated['ticket_ids'];
        $action = $validated['action'];
        $adminId = Auth::guard('admin')->id();

        DB::transaction(function () use ($ids, $action, $adminId): void {
            $query = SupportTicket::whereIn('id', $ids);

            match ($action) {
                'mark_in_progress' => $query->update(['status' => TicketStatus::InProgress->value, 'closed_at' => null]),
                'mark_resolved' => $query->update(['status' => TicketStatus::Resolved->value, 'closed_at' => null]),
                'mark_closed' => $query->update(['status' => TicketStatus::Closed->value, 'closed_at' => now()]),
                'set_priority_urgent' => $query->update(['priority' => TicketPriority::Urgent->value]),
                'set_priority_high' => $query->update(['priority' => TicketPriority::High->value]),
                'assign_to_me' => $query->update(['assigned_to_admin_id' => $adminId]),
                'delete' => $query->delete(),
            };
        });

        Alert::success('Bulk Action Complete', count($ids) . ' টি টিকেটে বাল্ক অ্যাকশন সফলভাবে প্রয়োগ হয়েছে।');
        return redirect()->route('admin.tickets.index');
    }

    public function destroy(int $id): RedirectResponse
    {
        $ticket = SupportTicket::findOrFail($id);
        $ticketNumber = $ticket->ticket_number;
        $ticket->delete();

        Alert::success('টিকেট ডিলিট করা হয়েছে', "টিকেট #{$ticketNumber} স্থায়ীভাবে মুছে ফেলা হয়েছে।");
        return redirect()->route('admin.tickets.index');
    }
}
