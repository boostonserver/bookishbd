@extends('adminlte::page')

@section('title', 'টিকেট #' . $ticket->ticket_number)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0" style="font-weight: 600; color: #181512; font-size: 1.4rem;">
                <i class="fas fa-ticket-alt mr-2" style="color: #C9A84C;"></i>{{ $ticket->subject }}
            </h1>
            <p class="text-muted small mb-0">
                টিকেট নম্বর: <code>{{ $ticket->ticket_number }}</code>
                &bull; তৈরি: {{ $ticket->created_at->format('d M Y, h:i A') }}
            </p>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('publisher.tickets.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> টিকেট তালিকা
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-8">
            {{-- Conversation Thread --}}
            <div class="card shadow-none mb-4" style="border: 1px solid #e2e8f0; border-radius: 10px;">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #e2e8f0;">
                    <h5 class="m-0" style="font-weight: 600; color: #181512;">
                        <i class="fas fa-comments mr-2" style="color: #C9A84C;"></i>কথোপকথন ({{ $ticket->publicMessages->count() }})
                    </h5>
                    <span class="badge {{ $ticket->status->badgeClass() }} px-3 py-1">
                        {{ $ticket->status->label() }}
                    </span>
                </div>

                <div class="card-body" style="background: #f8fafc;">
                    @forelse($ticket->publicMessages as $msg)
                        @php $isAdmin = $msg->sender_type === 'admin'; @endphp
                        <div class="card shadow-none mb-3"
                             style="border: 1px solid {{ $isAdmin ? '#bfdbfe' : '#e2e8f0' }};
                                    border-left: 4px solid {{ $isAdmin ? '#2563eb' : '#C9A84C' }};
                                    border-radius: 8px;
                                    background: {{ $isAdmin ? '#f0f7ff' : '#ffffff' }};">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center mb-2 pb-2" style="border-bottom: 1px solid rgba(0,0,0,0.06);">
                                    <div class="d-flex align-items-center" style="gap: 8px;">
                                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                                              style="width: 32px; height: 32px; background: {{ $isAdmin ? '#2563eb' : '#181512' }}; color: #fff; font-size: 13px;">
                                            <i class="fas {{ $isAdmin ? 'fa-user-shield' : 'fa-building' }}"></i>
                                        </span>
                                        <div>
                                            <span style="font-weight: 600; color: #181512;">
                                                {{ $isAdmin ? 'BookishBD সাপোর্ট টিম' : ($msg->sender_name ?: auth('publisher')->user()->name) }}
                                            </span>
                                            @if($isAdmin)
                                                <span class="badge badge-primary ml-1" style="font-size: 10px;">Staff</span>
                                            @else
                                                <span class="badge badge-light border ml-1" style="font-size: 10px;">আপনি</span>
                                            @endif
                                        </div>
                                    </div>
                                    <small class="text-muted">{{ $msg->created_at->format('d M Y, h:i A') }}</small>
                                </div>

                                <div class="ticket-rich-content">
                                    {!! \App\Support\HtmlSanitizer::clean($msg->message) !!}
                                </div>

                                @include('partials.tickets.attachments', ['attachments' => $msg->attachments])
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4">
                            এখনো কোনো বার্তা পাওয়া যায়নি।
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Reply Box --}}
            @if($ticket->status !== \App\Enums\TicketStatus::Closed)
                <div class="card shadow-none" style="border: 1px solid #e2e8f0; border-top: 3px solid #2563eb; border-radius: 10px;">
                    <div class="card-header bg-white py-3" style="border-bottom: 1px solid #e2e8f0;">
                        <h5 class="m-0" style="font-weight: 600; color: #181512;">
                            <i class="fas fa-reply text-primary mr-2"></i>নতুন উত্তর / বার্তা পাঠান
                        </h5>
                    </div>
                    <form action="{{ route('publisher.tickets.reply', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <div class="form-group">
                                <textarea name="message"
                                          id="publisher-reply-editor"
                                          class="form-control ticket-rich-editor @error('message') is-invalid @enderror"
                                          data-height="200"
                                          placeholder="আপনার উত্তর বা প্রয়োজনীয় তথ্য লিখুন...">{!! old('message') !!}</textarea>
                                @error('message')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group mb-0">
                                <label class="small text-muted mb-1" style="font-weight: 500;">
                                    ফাইল/ছবি সংযুক্ত করুন <span class="font-weight-normal">(সর্বোচ্চ ৫টি, ১০MB পর্যন্ত)</span>
                                </label>
                                <input type="file"
                                       name="attachments[]"
                                       class="form-control-file border rounded p-2 w-100 bg-light"
                                       multiple
                                       accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xlsx,.zip">
                                @error('attachments.*')
                                    <span class="text-danger small d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="card-footer bg-light d-flex justify-content-end" style="border-top: 1px solid #e2e8f0;">
                            <button type="submit" class="btn btn-primary px-4" style="font-weight: 500;">
                                <i class="fas fa-paper-plane mr-1"></i> উত্তর পাঠান
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <div class="alert alert-light border d-flex justify-content-between align-items-center flex-wrap" style="border-radius: 8px;">
                    <div>
                        <i class="fas fa-lock text-muted mr-2"></i>
                        এই সাপোর্ট টিকেটটি <strong>বন্ধ (Closed)</strong> করা হয়েছে। প্রয়োজনে পুনরায় চালু করতে পারবেন।
                    </div>
                    <form action="{{ route('publisher.tickets.reopen', $ticket->id) }}" method="POST" class="mt-2 mt-sm-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-redo mr-1"></i> টিকেট পুনরায় চালু করুন
                        </button>
                    </form>
                </div>
            @endif
        </div>

        {{-- Sidebar Details --}}
        <div class="col-lg-4">
            <div class="card shadow-none" style="border: 1px solid #e2e8f0; border-top: 3px solid #C9A84C; border-radius: 10px;">
                <div class="card-header bg-white py-3" style="border-bottom: 1px solid #e2e8f0;">
                    <h5 class="m-0" style="font-weight: 600; color: #181512;">টিকেটের তথ্য</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <tr>
                            <td class="text-muted pl-3 py-2">টিকেট আইডি</td>
                            <td class="text-right pr-3 py-2" style="font-weight: 600;"><code>{{ $ticket->ticket_number }}</code></td>
                        </tr>
                        <tr>
                            <td class="text-muted pl-3 py-2">ক্যাটাগরি</td>
                            <td class="text-right pr-3 py-2">
                                <span class="badge badge-light border">
                                    <i class="{{ $ticket->category->icon() }} mr-1"></i>{{ $ticket->category->label() }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted pl-3 py-2">স্ট্যাটাস</td>
                            <td class="text-right pr-3 py-2">
                                <span class="badge {{ $ticket->status->badgeClass() }}">{{ $ticket->status->label() }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted pl-3 py-2">গুরুত্ব</td>
                            <td class="text-right pr-3 py-2">
                                <span class="badge {{ $ticket->priority->badgeClass() }}">{{ $ticket->priority->label() }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted pl-3 py-2">তৈরির সময়</td>
                            <td class="text-right pr-3 py-2 small">{{ $ticket->created_at->format('d M Y, h:i A') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted pl-3 py-2">সর্বশেষ আপডেট</td>
                            <td class="text-right pr-3 py-2 small">{{ ($ticket->last_replied_at ?? $ticket->updated_at)?->diffForHumans() }}</td>
                        </tr>
                    </table>
                </div>

                @if($ticket->status !== \App\Enums\TicketStatus::Closed)
                    <div class="card-footer bg-light" style="border-top: 1px solid #e2e8f0;">
                        <form action="{{ route('publisher.tickets.close', $ticket->id) }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিত যে টিকেটটি বন্ধ করতে চান?');">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm btn-block">
                                <i class="fas fa-times-circle mr-1"></i> টিকেটটি বন্ধ (Close) করুন
                            </button>
                        </form>
                    </div>
                @else
                    <div class="card-footer bg-light" style="border-top: 1px solid #e2e8f0;">
                        <form action="{{ route('publisher.tickets.reopen', $ticket->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary btn-sm btn-block">
                                <i class="fas fa-redo mr-1"></i> টিকেট পুনরায় চালু (Reopen) করুন
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
@stop

@include('partials.tickets.summernote')
