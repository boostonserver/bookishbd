@extends('adminlte::page')

@section('title', 'টিকেট #' . $ticket->ticket_number)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 font-weight-bold" style="color: #181512;">
                <i class="fas fa-ticket-alt text-primary mr-2"></i>টিকেট #{{ $ticket->ticket_number }}
            </h1>
            <p class="text-muted small mb-0">বিষয়: <strong>{{ $ticket->subject }}</strong></p>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('publisher.tickets.index') }}" class="btn btn-outline-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left mr-1"></i> টিকেট তালিকা
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-8">
            {{-- TICKET MESSAGES TIMELINE --}}
            <div class="timeline">
                {{-- Original message --}}
                <div>
                    <i class="fas fa-user-circle bg-primary"></i>
                    <div class="timeline-item shadow-sm">
                        <span class="time"><i class="fas fa-clock mr-1"></i>{{ $ticket->created_at->format('d M Y, h:i A') }}</span>
                        <h3 class="timeline-header"><strong class="text-primary">{{ $ticket->publisher->name }}</strong> (প্রকাশক) টিকেট ওপেন করেছেন</h3>
                        <div class="timeline-body" style="font-size: 15px; line-height: 1.6;">
                            {!! nl2br(e($ticket->message)) !!}
                        </div>
                        @if($ticket->attachments)
                            <div class="timeline-footer bg-light border-top py-2">
                                <small class="font-weight-bold text-muted d-block mb-1">সংযুক্ত ফাইলসমূহ:</small>
                                <div class="d-flex flex-wrap" style="gap: 6px;">
                                    @foreach($ticket->attachments as $att)
                                        <a href="{{ Storage::disk('public')->url($att) }}" target="_blank" class="badge badge-light border text-dark p-2">
                                            <i class="fas fa-paperclip mr-1 text-muted"></i>{{ basename($att) }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Thread replies --}}
                @foreach($ticket->messages as $msg)
                    <div>
                        <i class="fas fa-{{ $msg->sender_type === 'admin' ? 'user-shield bg-dark' : 'user-circle bg-primary' }}"></i>
                        <div class="timeline-item shadow-sm">
                            <span class="time"><i class="fas fa-clock mr-1"></i>{{ $msg->created_at->format('d M Y, h:i A') }}</span>
                            <h3 class="timeline-header">
                                @if($msg->sender_type === 'admin')
                                    <strong class="text-danger"><i class="fas fa-shield-alt mr-1"></i>Granthobazar সাপোর্ট টিম</strong>
                                @else
                                    <strong class="text-primary">{{ $ticket->publisher->name }}</strong>
                                @endif
                            </h3>
                            <div class="timeline-body" style="font-size: 15px; line-height: 1.6;">
                                {!! nl2br(e($msg->message)) !!}
                            </div>
                            @if($msg->attachments)
                                <div class="timeline-footer bg-light border-top py-2">
                                    <small class="font-weight-bold text-muted d-block mb-1">সংযুক্ত ফাইলসমূহ:</small>
                                    <div class="d-flex flex-wrap" style="gap: 6px;">
                                        @foreach($msg->attachments as $att)
                                            <a href="{{ Storage::disk('public')->url($att) }}" target="_blank" class="badge badge-light border text-dark p-2">
                                                <i class="fas fa-paperclip mr-1 text-muted"></i>{{ basename($att) }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
                <div>
                    <i class="fas fa-clock bg-gray"></i>
                </div>
            </div>

            {{-- REPLY FORM (If not closed) --}}
            @if($ticket->status !== 'closed')
                <div class="card card-outline card-primary shadow-sm mt-4">
                    <div class="card-header border-0 bg-white">
                        <h3 class="card-title font-weight-bold text-dark">
                            <i class="fas fa-reply mr-1 text-primary"></i> উত্তর লিখুন (Reply to Ticket)
                        </h3>
                    </div>
                    <form action="{{ route('publisher.tickets.reply', $ticket) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <div class="mb-3">
                                <textarea name="message" id="message" rows="4" class="form-control @error('message') is-invalid @enderror" placeholder="আপনার জবাব লিখুন..." required>{{ old('message') }}</textarea>
                                @error('message')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-2">
                                <label for="attachments" class="form-label font-weight-bold small">ফাইল সংযুক্ত করুন (ঐচ্ছিক)</label>
                                <input type="file" name="attachments[]" id="attachments" class="form-control-file" multiple accept="image/*,.pdf,.doc,.docx,.xls,.xlsx">
                            </div>
                        </div>
                        <div class="card-footer bg-light text-right">
                            <button type="submit" class="btn btn-primary font-weight-bold px-4">
                                <i class="fas fa-paper-plane mr-1"></i> মেসেজ পাঠান
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <div class="alert alert-secondary mt-4 shadow-sm">
                    <i class="fas fa-lock mr-1"></i> এই টিকেটটি বন্ধ করা হয়েছে। কোনো নতুন প্রশ্ন থাকলে অনুগ্রহ করে নতুন একটি টিকেট খুলুন।
                </div>
            @endif
        </div>

        {{-- SIDEBAR TICKET DETAILS --}}
        <div class="col-lg-4">
            <div class="card card-outline card-secondary shadow-sm">
                <div class="card-header border-0 bg-white">
                    <h3 class="card-title font-weight-bold text-dark">
                        <i class="fas fa-info-circle text-muted mr-1"></i> টিকেটের বিস্তারিত
                    </h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <tr>
                            <td class="text-muted pl-3">টিকেট আইডি</td>
                            <td class="text-right pr-3 font-weight-bold text-primary">#{{ $ticket->ticket_number }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted pl-3">স্ট্যাটাস</td>
                            <td class="text-right pr-3">
                                @if($ticket->status === 'open')
                                    <span class="badge badge-success">Open</span>
                                @elseif($ticket->status === 'in_progress')
                                    <span class="badge badge-warning">In Progress</span>
                                @elseif($ticket->status === 'replied')
                                    <span class="badge badge-info">Replied</span>
                                @else
                                    <span class="badge badge-secondary">Closed</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted pl-3">বিভাগ</td>
                            <td class="text-right pr-3 font-weight-bold text-dark">{{ ucfirst(str_replace('_', ' ', $ticket->category)) }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted pl-3">অগ্রাধিকার</td>
                            <td class="text-right pr-3">
                                @if($ticket->priority === 'urgent')
                                    <span class="badge badge-danger">Urgent</span>
                                @elseif($ticket->priority === 'high')
                                    <span class="badge badge-warning">High</span>
                                @else
                                    <span class="badge badge-info">Normal</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted pl-3">তৈরির সময়</td>
                            <td class="text-right pr-3">{{ $ticket->created_at->format('d M Y, h:i A') }}</td>
                        </tr>
                    </table>
                </div>
                @if($ticket->status !== 'closed')
                    <div class="card-footer bg-light text-center">
                        <form action="{{ route('publisher.tickets.close', $ticket) }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিত যে টিকেটটি বন্ধ করতে চান?');">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm btn-block">
                                <i class="fas fa-times mr-1"></i> টিকেটটি বন্ধ (Close) করুন
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
@stop
