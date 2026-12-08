<?php

declare(strict_types=1);

namespace Modules\Publisher\Http\Controllers;

use App\Enums\TicketCategory;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Http\Controllers\Controller;
use App\Mail\TicketCreatedAdminMail;
use App\Mail\TicketCreatedPublisherMail;
use App\Mail\TicketReplyNotificationMail;
use App\Mail\TicketStatusChangedMail;
use App\Models\Admin;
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
        $publisher = Auth::guard('publisher')->user();
        $baseQuery = SupportTicket::forPublisher((int) $publisher->id);

        $totalCount = (clone $baseQuery)->count();
        $openCount = (clone $baseQuery)->whereIn('status', [TicketStatus::Open, TicketStatus::InProgress])->count();
        $waitingReplyCount = (clone $baseQuery)->where('status', TicketStatus::WaitingReply)->count();
        $resolvedCount = (clone $baseQuery)->whereIn('status', [TicketStatus::Resolved, TicketStatus::Closed])->count();

        $query = (clone $baseQuery)
            ->with(['publicMessages' => fn ($q) => $q->latest()->limit(1)])
            ->latest('last_replied_at');

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        if ($priority = $request->input('priority')) {
            $query->where('priority', $priority);
        }

        if ($search = $request->input('search')) {
            $term = '%' . addcslashes(trim($search), '\%_') . '%';
            $query->where(function ($q) use ($term) {
                $q->where('ticket_number', 'like', $term)
                  ->orWhere('subject', 'like', $term);
            });
        }

        $tickets = $query->paginate(12)->withQueryString();

        return view('publisher::tickets.index', compact(
            'tickets',
            'totalCount',
            'openCount',
            'waitingReplyCount',
            'resolvedCount'
        ));
    }

    public function create(): View
    {
        return view('publisher::tickets.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $publisher = Auth::guard('publisher')->user();

        $validated = $request->validate([
            'category' => ['required', 'string', Rule::enum(TicketCategory::class)],
            'priority' => ['required', 'string', Rule::enum(TicketPriority::class)],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:30000'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xlsx,zip', 'max:10240'],
        ]);

        if (!HtmlSanitizer::hasContent($validated['message'])) {
            return back()
                ->withInput()
                ->withErrors(['message' => 'দয়া করে বিস্তারিত বার্তা লিখুন।']);
        }

        $cleanMessage = HtmlSanitizer::clean($validated['message']);

        // Process attachments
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

        $ticket = DB::transaction(function () use ($publisher, $validated, $cleanMessage, $uploadedAttachments): SupportTicket {
            $ticket = SupportTicket::create([
                'ticket_number' => SupportTicket::generateTicketNumber(),
                'user_type' => 'publisher',
                'user_id' => $publisher->id,
                'publisher_id' => $publisher->id,
                'category' => $validated['category'],
                'priority' => $validated['priority'],
                'status' => TicketStatus::Open,
                'subject' => trim($validated['subject']),
                'last_replied_at' => now(),
                'last_replied_by_type' => 'publisher',
            ]);

            SupportTicketMessage::create([
                'ticket_id' => $ticket->id,
                'sender_type' => 'publisher',
                'sender_id' => $publisher->id,
                'sender_name' => $publisher->name,
                'message' => $cleanMessage,
                'attachments' => $uploadedAttachments,
            ]);

            return $ticket;
        });

        // Trigger Automated Emails (Safe SMTP with zero-crash fallback)
        $adminEmail = config('mail.from.address', 'support@granthobazar.com');
        $adminUser = Admin::first();
        if ($adminUser && !empty($adminUser->email)) {
            $adminEmail = $adminUser->email;
        }

        \App\Services\SafeMailService::sendAfterResponse($adminEmail, new TicketCreatedAdminMail($ticket));

        if (!empty($publisher->email)) {
            \App\Services\SafeMailService::sendAfterResponse($publisher->email, new TicketCreatedPublisherMail($ticket));
        }

        Alert::success('সফল হয়েছে!', 'আপনার সাপোর্ট টিকেট #' . $ticket->ticket_number . ' সফলভাবে জমা হয়েছে।');
        return redirect()->route('publisher.tickets.show', $ticket->id);
    }

    public function show(int $id): View|RedirectResponse
    {
        $publisher = Auth::guard('publisher')->user();
        $ticket = SupportTicket::forPublisher((int) $publisher->id)
            ->with(['publicMessages', 'publisher'])
            ->findOrFail($id);

        return view('publisher::tickets.show', compact('ticket'));
    }

    public function reply(Request $request, int $id): RedirectResponse
    {
        $publisher = Auth::guard('publisher')->user();
        $ticket = SupportTicket::forPublisher((int) $publisher->id)->findOrFail($id);

        if ($ticket->status === TicketStatus::Closed) {
            Alert::error('অননুমোদিত', 'এই সাপোর্ট টিকেটটি ইতিমধ্যে বন্ধ (Closed) করা হয়েছে।');
            return back();
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:30000'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xlsx,zip', 'max:10240'],
        ]);

        if (!HtmlSanitizer::hasContent($validated['message'])) {
            return back()
                ->withInput()
                ->withErrors(['message' => 'দয়া করে রিপ্লাই বার্তা লিখুন।']);
        }

        $cleanMessage = HtmlSanitizer::clean($validated['message']);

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

        $msg = DB::transaction(function () use ($ticket, $publisher, $cleanMessage, $uploadedAttachments): SupportTicketMessage {
            $msg = SupportTicketMessage::create([
                'ticket_id' => $ticket->id,
                'sender_type' => 'publisher',
                'sender_id' => $publisher->id,
                'sender_name' => $publisher->name,
                'message' => $cleanMessage,
                'attachments' => $uploadedAttachments,
                'is_internal_note' => false,
            ]);

            $ticket->update([
                'status' => TicketStatus::WaitingReply,
                'last_replied_at' => now(),
                'last_replied_by_type' => 'publisher',
            ]);

            return $msg;
        });

        // Send Email Alert to Admin safely
        $adminEmail = config('mail.from.address', 'support@granthobazar.com');
        $adminUser = Admin::first();
        if ($adminUser && !empty($adminUser->email)) {
            $adminEmail = $adminUser->email;
        }

        \App\Services\SafeMailService::sendAfterResponse($adminEmail, new TicketReplyNotificationMail($ticket, $msg, 'admin'));

        Alert::success('রিপ্লাই পাঠানো হয়েছে', 'আপনার বার্তাটি সফলভাবে জমা করা হয়েছে।');
        return redirect()->route('publisher.tickets.show', $ticket->id);
    }

    public function close(int $id): RedirectResponse
    {
        $publisher = Auth::guard('publisher')->user();
        $ticket = SupportTicket::forPublisher((int) $publisher->id)->findOrFail($id);

        $ticket->update([
            'status' => TicketStatus::Closed,
            'closed_at' => now(),
        ]);

        if (!empty($publisher->email)) {
            \App\Services\SafeMailService::sendAfterResponse($publisher->email, new TicketStatusChangedMail($ticket));
        }

        Alert::success('টিকেট ক্লোজ করা হয়েছে', 'আপনার অনুরোধে টিকেটটি Closed হিসেবে চিহ্নিত করা হয়েছে।');
        return redirect()->route('publisher.tickets.show', $ticket->id);
    }

    public function reopen(int $id): RedirectResponse
    {
        $publisher = Auth::guard('publisher')->user();
        $ticket = SupportTicket::forPublisher((int) $publisher->id)->findOrFail($id);

        $ticket->update([
            'status' => TicketStatus::Open,
            'closed_at' => null,
            'last_replied_at' => now(),
            'last_replied_by_type' => 'publisher',
        ]);

        Alert::success('টিকেট পুনরায় চালু হয়েছে', 'টিকেটটি আবার Open করা হয়েছে। আপনি এখন নতুন বার্তা পাঠাতে পারবেন।');
        return redirect()->route('publisher.tickets.show', $ticket->id);
    }
}
