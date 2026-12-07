@extends('adminlte::page')

@section('title', 'Ticket #' . $ticket->ticket_number)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 font-weight-bold text-dark">
                <i class="fas fa-headset text-primary mr-2"></i>{{ $ticket->subject }}
            </h1>
            <p class="text-muted small mb-0">Ticket <code>{{ $ticket->ticket_number }}</code> &bull; Created by <strong>{{ optional($ticket->publisher)->name ?? 'Publisher' }}</strong> on {{ $ticket->created_at->format('d M Y, h:i A') }}</p>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('admin.tickets.index') }}" class="btn btn-outline-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left mr-1"></i> Back to Tickets
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        {{-- LEFT COLUMN: CONVERSATION & REPLY --}}
        <div class="col-lg-8">
            {{-- CONVERSATION THREAD --}}
            <div class="card card-outline card-primary shadow-sm mb-4">
                <div class="card-header border-0 bg-white">
                    <h3 class="card-title font-weight-bold text-dark">
                        <i class="fas fa-comments text-primary mr-1"></i> Ticket Conversation & Activity
                    </h3>
                </div>
                <div class="card-body p-4" style="background-color: #F8F9FA;">
                    @foreach($ticket->messages as $msg)
                        @php
                            $isInternal = (bool) $msg->is_internal_note;
                            $isPublisher = $msg->sender_type === 'publisher';
                        @endphp
                        <div class="d-flex {{ $isPublisher ? 'justify-content-start' : 'justify-content-end' }} mb-4">
                            <div style="max-width: 88%;">
                                <div class="d-flex align-items-center mb-1 {{ $isPublisher ? 'justify-content-start' : 'justify-content-end' }}">
                                    @if($isInternal)
                                        <span class="badge badge-warning mr-2 px-2 py-1"><i class="fas fa-lock mr-1"></i>Internal Staff Note</span>
                                    @elseif($isPublisher)
                                        <span class="badge badge-info mr-2 px-2 py-1"><i class="fas fa-building mr-1"></i>{{ $msg->sender_name ?? 'Publisher' }}</span>
                                    @else
                                        <span class="badge badge-success mr-2 px-2 py-1"><i class="fas fa-shield-alt mr-1"></i>{{ $msg->sender_name ?? 'Admin Staff' }}</span>
                                    @endif
                                    <small class="text-muted">{{ $msg->created_at->format('d M, h:i A') }} ({{ $msg->created_at->diffForHumans() }})</small>
                                </div>

                                <div class="card shadow-sm border-0 mb-1" 
                                     style="{{ $isInternal ? 'background-color: #FFF9E6; border-left: 4px solid #ffc107 !important;' : ($isPublisher ? 'background-color: #FFFFFF; border-left: 4px solid #17a2b8 !important;' : 'background-color: #EBF8F2; border-left: 4px solid #28a745 !important;') }} border-radius: 10px;">
                                    <div class="card-body p-3">
                                        @if($isInternal)
                                            <div class="small font-weight-bold text-warning mb-2">
                                                <i class="fas fa-eye-slash mr-1"></i> Private Note (Only visible to admin staff)
                                            </div>
                                        @endif
                                        <div style="white-space: pre-line; font-size: 14px; line-height: 1.6; color: #2D3748;">
                                            {{ $msg->message }}
                                        </div>

                                        {{-- ATTACHMENTS --}}
                                        @if(!empty($msg->attachments) && is_array($msg->attachments))
                                            <div class="border-top mt-3 pt-2">
                                                <div class="small font-weight-bold text-muted mb-2">
                                                    <i class="fas fa-paperclip mr-1"></i>Attachments ({{ count($msg->attachments) }}):
                                                </div>
                                                <div class="d-flex flex-wrap gap-2">
                                                    @foreach($msg->attachments as $att)
                                                        @php
                                                            $attPath = $att['path'] ?? '';
                                                            $attName = $att['name'] ?? 'attachment';
                                                            $attUrl = asset('storage/' . $attPath);
                                                            $isImg = in_array(strtolower(pathinfo($attName, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                                                        @endphp
                                                        @if($isImg)
                                                            <a href="{{ $attUrl }}" target="_blank" class="d-inline-block border rounded p-1 bg-white mr-2 mb-2 text-decoration-none shadow-sm">
                                                                <img src="{{ $attUrl }}" alt="{{ $attName }}" style="max-height: 90px; max-width: 130px; object-fit: cover;" class="rounded">
                                                                <div class="small text-truncate mt-1 text-center text-dark" style="max-width: 130px;">{{ $attName }}</div>
                                                            </a>
                                                        @else
                                                            <a href="{{ $attUrl }}" target="_blank" class="btn btn-sm btn-outline-secondary mr-2 mb-2 shadow-sm text-decoration-none">
                                                                <i class="fas fa-file-download mr-1 text-primary"></i> {{ $attName }}
                                                            </a>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- REPLY & NOTE FORM --}}
            <div class="card card-outline card-success shadow-sm mb-4">
                <div class="card-header border-0 bg-white">
                    <h4 class="card-title font-weight-bold text-dark">
                        <i class="fas fa-reply text-success mr-1"></i>Post Reply or Internal Staff Note
                    </h4>
                </div>
                <form action="{{ route('admin.tickets.reply', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        {{-- Message --}}
                        <div class="mb-3">
                            <label for="admin_message" class="form-label font-weight-bold">
                                Message / Response <span class="text-danger">*</span>
                            </label>
                            <textarea name="message" 
                                      id="admin_message" 
                                      rows="5" 
                                      class="form-control @error('message') is-invalid @enderror" 
                                      placeholder="Type your response to publisher, or enter staff notes..." 
                                      required>{{ old('message') }}</textarea>
                            @error('message')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Internal Note Toggle --}}
                        <div class="form-group mb-3">
                            <div class="custom-control custom-checkbox bg-light p-2 rounded border">
                                <input type="checkbox" class="custom-control-input" id="is_internal_note" name="is_internal_note" value="1">
                                <label class="custom-control-label font-weight-bold text-dark" for="is_internal_note">
                                    <i class="fas fa-lock text-warning mr-1"></i> Mark as Internal Staff Note (Publisher will NOT see this or receive an email)
                                </label>
                            </div>
                        </div>

                        {{-- Attachments --}}
                        <div class="mb-3">
                            <label for="admin_attachments" class="form-label font-weight-bold">
                                File Attachments (Optional)
                            </label>
                            <input type="file" 
                                   name="attachments[]" 
                                   id="admin_attachments" 
                                   class="form-control-file @error('attachments.*') is-invalid @enderror" 
                                   multiple 
                                   accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xlsx,.zip">
                            <small class="text-muted">Images, PDF, Doc, Excel files (Max 10MB each).</small>
                            @error('attachments.*')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="card-footer bg-light text-right">
                        <button type="submit" class="btn btn-success btn-sm px-4 font-weight-bold shadow-sm">
                            <i class="fas fa-paper-plane mr-1"></i> Send Reply / Save Note
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- RIGHT COLUMN: STATUS & PUBLISHER DETAILS --}}
        <div class="col-lg-4">
            {{-- UPDATE STATUS & ASSIGNMENT --}}
            <div class="card shadow-sm border-0 mb-4" style="border-top: 3px solid #007bff !important;">
                <div class="card-header bg-white border-0">
                    <h5 class="font-weight-bold text-dark mb-0">
                        <i class="fas fa-sliders-h text-primary mr-1"></i> Ticket Controls
                    </h5>
                </div>
                <form action="{{ route('admin.tickets.status.update', $ticket->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="card-body pt-0">
                        {{-- Status --}}
                        <div class="form-group mb-3">
                            <label for="update_status" class="form-label font-weight-bold small">Status</label>
                            <select name="status" id="update_status" class="form-control form-control-sm">
                                @foreach(\App\Enums\TicketStatus::cases() as $st)
                                    <option value="{{ $st->value }}" @selected($ticket->status->value === $st->value)>
                                        {{ $st->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Priority --}}
                        <div class="form-group mb-3">
                            <label for="update_priority" class="form-label font-weight-bold small">Priority</label>
                            <select name="priority" id="update_priority" class="form-control form-control-sm">
                                @foreach(\App\Enums\TicketPriority::cases() as $prio)
                                    <option value="{{ $prio->value }}" @selected($ticket->priority->value === $prio->value)>
                                        {{ $prio->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Assign Admin --}}
                        <div class="form-group mb-3">
                            <label for="assigned_to_admin_id" class="form-label font-weight-bold small">Assigned Staff</label>
                            <select name="assigned_to_admin_id" id="assigned_to_admin_id" class="form-control form-control-sm">
                                <option value="">Unassigned</option>
                                @foreach($admins as $adm)
                                    <option value="{{ $adm->id }}" @selected($ticket->assigned_to_admin_id == $adm->id)>
                                        {{ $adm->name }} ({{ $adm->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm btn-block font-weight-bold shadow-sm">
                            <i class="fas fa-save mr-1"></i> Update Ticket Status
                        </button>
                    </div>
                </form>
            </div>

            {{-- PUBLISHER PROFILE SUMMARY --}}
            @if($ticket->publisher)
                <div class="card shadow-sm border-0 mb-4" style="border-top: 3px solid #28a745 !important;">
                    <div class="card-header bg-white border-0">
                        <h5 class="font-weight-bold text-dark mb-0">
                            <i class="fas fa-building text-success mr-1"></i> Publisher Details
                        </h5>
                    </div>
                    <div class="card-body pt-0">
                        <div class="d-flex align-items-center mb-3">
                            @if($ticket->publisher->photo_url)
                                <img src="{{ $ticket->publisher->photo_url }}" 
                                     alt="{{ $ticket->publisher->name }}" 
                                     class="rounded-circle mr-3 shadow-sm" 
                                     style="width: 50px; height: 50px; object-fit: cover;">
                            @else
                                <div class="rounded-circle bg-light border mr-3 d-flex align-items-center justify-content-center" 
                                     style="width: 50px; height: 50px; font-weight: bold; font-size: 20px;">
                                    {{ mb_substr($ticket->publisher->name, 0, 1) }}
                                </div>
                            @endif
                            <div>
                                <h6 class="font-weight-bold text-dark mb-0">{{ $ticket->publisher->name }}</h6>
                                <small class="text-muted">{{ $ticket->publisher->email }}</small>
                            </div>
                        </div>

                        <table class="table table-sm table-borderless small mb-3">
                            <tbody>
                                <tr>
                                    <td class="text-muted font-weight-bold" style="width: 35%;">Phone:</td>
                                    <td class="text-dark">{{ $ticket->publisher->phone ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted font-weight-bold">Total Books:</td>
                                    <td class="text-dark">{{ $ticket->publisher->products()->count() }} Books</td>
                                </tr>
                                <tr>
                                    <td class="text-muted font-weight-bold">Verified:</td>
                                    <td>
                                        @if($ticket->publisher->is_verified)
                                            <span class="badge badge-success">Verified</span>
                                        @else
                                            <span class="badge badge-secondary">Unverified</span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <a href="{{ route('admin.publishers.show', $ticket->publisher->id) }}" target="_blank" class="btn btn-outline-dark btn-sm btn-block">
                            <i class="fas fa-external-link-alt mr-1"></i> View Publisher in Admin
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
@stop
