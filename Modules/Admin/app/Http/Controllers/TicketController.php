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
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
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

        $publishers = Publisher::orderBy('name')->get(['id', 'name']);

        return view('admin::tickets.index', compact(
            'tickets',
            'publishers',
            'totalCount',
            'openCount',
            'inProgressCount',
            'waitingReplyCount',
            'resolvedCount',
            'closedCount'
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
            'message' => ['required', 'string', 'min:2', 'max:10000'],
            'is_internal_note' => ['nullable', 'boolean'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xlsx,zip', 'max:10240'],
        ]);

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

        $msg = SupportTicketMessage::create([
            'ticket_id' => $ticket->id,
            'sender_type' => 'admin',
            'sender_id' => $admin?->id,
            'sender_name' => $admin?->name ?? 'Granthobazar Support Staff',
            'message' => $validated['message'],
            'attachments' => $uploadedAttachments,
            'is_internal_note' => $isInternal,
        ]);

        if (!$isInternal) {
            $ticket->update([
                'status' => TicketStatus::InProgress,
                'last_replied_at' => now(),
                'last_replied_by_type' => 'admin',
            ]);

            // Notify publisher safely
            if ($ticket->publisher && !empty($ticket->publisher->email)) {
                \App\Services\SafeMailService::send($ticket->publisher->email, new TicketReplyNotificationMail($ticket, $msg, 'publisher'));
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
            'status' => ['required', 'string'],
            'priority' => ['required', 'string'],
            'assigned_to_admin_id' => ['nullable', 'exists:admins,id'],
        ]);

        $oldStatus = $ticket->status->value;
        $newStatus = $validated['status'];

        $ticket->status = $newStatus;
        $ticket->priority = $validated['priority'];
        $ticket->assigned_to_admin_id = !empty($validated['assigned_to_admin_id']) ? (int) $validated['assigned_to_admin_id'] : null;

        if ($newStatus === TicketStatus::Closed->value && empty($ticket->closed_at)) {
            $ticket->closed_at = now();
        }

        $ticket->save();

        // If status changed, send notification email to publisher safely
        if ($oldStatus !== $newStatus) {
            if ($ticket->publisher && !empty($ticket->publisher->email)) {
                \App\Services\SafeMailService::send($ticket->publisher->email, new TicketStatusChangedMail($ticket));
            }
        }

        Alert::success('স্ট্যাটাস আপডেট', 'টিকেটের স্ট্যাটাস ও অ্যাসাইনমেন্ট সফলভাবে আপডেট করা হয়েছে।');
        return redirect()->route('admin.tickets.show', $ticket->id);
    }
}
