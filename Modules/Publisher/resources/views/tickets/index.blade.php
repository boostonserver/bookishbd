@extends('adminlte::page')

@section('title', 'সাপোর্ট টিকেটসমূহ')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0" style="font-weight: 600; color: #181512; font-size: 1.5rem;">
                <i class="fas fa-headset mr-2" style="color: #C9A84C;"></i>সাপোর্ট টিকেট ও যোগাযোগ
            </h1>
            <p class="text-muted small mb-0">অ্যাডমিন টিমের সাথে সরাসরি যোগাযোগ ও আপনার সাপোর্ট টিকেটের অবস্থান দেখুন।</p>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('publisher.tickets.create') }}" class="btn btn-primary btn-sm px-3" style="font-weight: 500;">
                <i class="fas fa-plus mr-1"></i> নতুন টিকেট খুলুন
            </a>
        </div>
    </div>
@stop

@section('content')
    {{-- KPI Summary Strip --}}
    <div class="row mb-3">
        <div class="col-6 col-md-3 mb-2 mb-md-0">
            <a href="{{ route('publisher.tickets.index') }}" class="text-decoration-none">
                <div class="card shadow-none mb-0 h-100" style="border: 1px solid #e2e8f0; border-radius: 8px;">
                    <div class="card-body py-2 px-3 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small">মোট টিকেট</div>
                            <div class="h5 mb-0" style="font-weight: 600; color: #181512;">{{ $totalCount }}</div>
                        </div>
                        <span class="d-flex align-items-center justify-content-center rounded" style="width: 36px; height: 36px; background: #f8fafc; border: 1px solid #e2e8f0; color: #475569;">
                            <i class="fas fa-ticket-alt"></i>
                        </span>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3 mb-2 mb-md-0">
            <a href="{{ route('publisher.tickets.index', ['status' => \App\Enums\TicketStatus::Open->value]) }}" class="text-decoration-none">
                <div class="card shadow-none mb-0 h-100" style="border: 1px solid #e2e8f0; border-radius: 8px;">
                    <div class="card-body py-2 px-3 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small">চলমান / প্রক্রিয়াধীন</div>
                            <div class="h5 mb-0 text-primary" style="font-weight: 600;">{{ $openCount }}</div>
                        </div>
                        <span class="d-flex align-items-center justify-content-center rounded" style="width: 36px; height: 36px; background: #eff6ff; border: 1px solid #bfdbfe; color: #2563eb;">
                            <i class="fas fa-spinner"></i>
                        </span>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('publisher.tickets.index', ['status' => \App\Enums\TicketStatus::WaitingReply->value]) }}" class="text-decoration-none">
                <div class="card shadow-none mb-0 h-100" style="border: 1px solid #e2e8f0; border-radius: 8px;">
                    <div class="card-body py-2 px-3 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small">উত্তরের অপেক্ষায়</div>
                            <div class="h5 mb-0 text-warning" style="font-weight: 600;">{{ $waitingReplyCount }}</div>
                        </div>
                        <span class="d-flex align-items-center justify-content-center rounded" style="width: 36px; height: 36px; background: #fffbeb; border: 1px solid #fde68a; color: #d97706;">
                            <i class="fas fa-clock"></i>
                        </span>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('publisher.tickets.index', ['status' => \App\Enums\TicketStatus::Resolved->value]) }}" class="text-decoration-none">
                <div class="card shadow-none mb-0 h-100" style="border: 1px solid #e2e8f0; border-radius: 8px;">
                    <div class="card-body py-2 px-3 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small">সমাধান / বন্ধ</div>
                            <div class="h5 mb-0 text-success" style="font-weight: 600;">{{ $resolvedCount }}</div>
                        </div>
                        <span class="d-flex align-items-center justify-content-center rounded" style="width: 36px; height: 36px; background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a;">
                            <i class="fas fa-check-circle"></i>
                        </span>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- Filter & Search Card --}}
    <div class="card shadow-none mb-3" style="border: 1px solid #e2e8f0; border-radius: 8px;">
        <div class="card-body py-2 px-3">
            <form method="GET" action="{{ route('publisher.tickets.index') }}" class="row align-items-end">
                <div class="col-md-4 mb-2 mb-md-0">
                    <label class="small text-muted mb-1">খুঁজুন (টিকেট নম্বর / বিষয়)</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="যেমন: TKT-... বা বইয়ের নাম">
                </div>
                <div class="col-6 col-md-2 mb-2 mb-md-0">
                    <label class="small text-muted mb-1">ক্যাটাগরি</label>
                    <select name="category" class="form-control form-control-sm">
                        <option value="">সব ক্যাটাগরি</option>
                        @foreach(\App\Enums\TicketCategory::cases() as $cat)
                            <option value="{{ $cat->value }}" @selected(request('category') === $cat->value)>{{ $cat->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2 mb-2 mb-md-0">
                    <label class="small text-muted mb-1">স্ট্যাটাস</label>
                    <select name="status" class="form-control form-control-sm">
                        <option value="">সব স্ট্যাটাস</option>
                        @foreach(\App\Enums\TicketStatus::cases() as $st)
                            <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2 mb-2 mb-md-0">
                    <label class="small text-muted mb-1">গুরুত্ব</label>
                    <select name="priority" class="form-control form-control-sm">
                        <option value="">সব গুরুত্ব</option>
                        @foreach(\App\Enums\TicketPriority::cases() as $pr)
                            <option value="{{ $pr->value }}" @selected(request('priority') === $pr->value)>{{ $pr->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2 d-flex" style="gap: 6px;">
                    <button type="submit" class="btn btn-dark btn-sm flex-fill">
                        <i class="fas fa-filter mr-1"></i> ফিল্টার
                    </button>
                    @if(request()->hasAny(['search', 'category', 'status', 'priority']))
                        <a href="{{ route('publisher.tickets.index') }}" class="btn btn-outline-secondary btn-sm" title="রিসেট">
                            <i class="fas fa-undo"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Ticket Table --}}
    <div class="card shadow-none" style="border: 1px solid #e2e8f0; border-radius: 8px;">
        <div class="card-body p-0">
            @if($tickets->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small">
                            <tr>
                                <th class="pl-4">টিকেট নম্বর</th>
                                <th>বিষয় ও সর্বশেষ বার্তা</th>
                                <th>ক্যাটাগরি</th>
                                <th>গুরুত্ব</th>
                                <th>স্ট্যাটাস</th>
                                <th>সর্বশেষ আপডেট</th>
                                <th class="text-right pr-4">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tickets as $ticket)
                                @php
                                    $latestMessage = $ticket->publicMessages->first();
                                    $previewText = $latestMessage
                                        ? \App\Support\HtmlSanitizer::plainText($latestMessage->message, 85)
                                        : '';
                                @endphp
                                <tr>
                                    <td class="pl-4" style="font-weight: 600;">
                                        <a href="{{ route('publisher.tickets.show', $ticket->id) }}" class="text-dark">
                                            <code>{{ $ticket->ticket_number }}</code>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('publisher.tickets.show', $ticket->id) }}" class="text-dark d-block" style="font-weight: 500;">
                                            {{ $ticket->subject }}
                                        </a>
                                        @if($previewText !== '')
                                            <small class="text-muted">{{ $previewText }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-light border">
                                            <i class="{{ $ticket->category->icon() }} mr-1 text-muted"></i>{{ $ticket->category->label() }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $ticket->priority->badgeClass() }}">
                                            {{ $ticket->priority->label() }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $ticket->status->badgeClass() }}">
                                            {{ $ticket->status->label() }}
                                        </span>
                                    </td>
                                    <td class="small text-muted">
                                        {{ ($ticket->last_replied_at ?? $ticket->updated_at)?->diffForHumans() }}
                                    </td>
                                    <td class="text-right pr-4">
                                        <a href="{{ route('publisher.tickets.show', $ticket->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye mr-1"></i> দেখুন
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-ticket-alt fa-3x text-muted mb-3" style="opacity: 0.3;"></i>
                    <h5 style="font-weight: 600;">কোনো সাপোর্ট টিকেট পাওয়া যায়নি</h5>
                    <p class="text-muted small">নতুন বইয়ের তথ্য দিতে, স্টক আপডেট করতে বা যেকোনো প্রয়োজনে নতুন টিকেট খুলুন।</p>
                    <a href="{{ route('publisher.tickets.create') }}" class="btn btn-primary btn-sm mt-2">
                        <i class="fas fa-plus mr-1"></i> নতুন টিকেট খুলুন
                    </a>
                </div>
            @endif
        </div>
        @if($tickets->hasPages())
            <div class="card-footer bg-white d-flex justify-content-end" style="border-top: 1px solid #e2e8f0;">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>
@stop
