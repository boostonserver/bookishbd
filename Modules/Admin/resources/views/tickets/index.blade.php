@extends('adminlte::page')

@section('title', 'Support Tickets Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 font-weight-bold text-dark">
                <i class="fas fa-headset text-primary mr-2"></i>Support Tickets
            </h1>
            <p class="text-muted small mb-0">Manage and respond to publisher inquiries, stock updates, and support requests</p>
        </div>
    </div>
@stop

@section('content')
    {{-- STATUS TABS SUMMARY --}}
    <div class="row mb-3">
        <div class="col-6 col-sm-4 col-md-2 mb-2">
            <a href="{{ route('admin.tickets.index') }}" class="text-decoration-none d-block h-100">
                <div class="card shadow-sm border-0 mb-0 h-100" style="{{ !request('status') ? 'background: #181512; color: #FAF5EA; border-top: 3px solid #C9A84C !important; box-shadow: 0 4px 12px rgba(24,21,18,0.15);' : 'background: #FFFFFF; border: 1px solid #E5E7EB;' }}">
                    <div class="card-body p-3 text-center">
                        <div class="small font-weight-bold text-uppercase" style="{{ !request('status') ? 'color: #C9A84C;' : 'color: #4B5563;' }}">All Tickets</div>
                        <div class="h4 mb-0 font-weight-bold" style="{{ !request('status') ? 'color: #FFFFFF;' : 'color: #181512;' }}">{{ $totalCount }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-sm-4 col-md-2 mb-2">
            <a href="{{ route('admin.tickets.index', ['status' => 'open']) }}" class="text-decoration-none d-block h-100">
                <div class="card shadow-sm border-0 mb-0 h-100" style="{{ request('status') === 'open' ? 'background: #181512; color: #FAF5EA; border-top: 3px solid #0284C7 !important; box-shadow: 0 4px 12px rgba(2,132,199,0.2);' : 'background: #FFFFFF; border: 1px solid #E5E7EB;' }}">
                    <div class="card-body p-3 text-center">
                        <div class="small font-weight-bold text-uppercase" style="{{ request('status') === 'open' ? 'color: #38BDF8;' : 'color: #0284C7;' }}">Open</div>
                        <div class="h4 mb-0 font-weight-bold" style="{{ request('status') === 'open' ? 'color: #FFFFFF;' : 'color: #0284C7;' }}">{{ $openCount }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-sm-4 col-md-2 mb-2">
            <a href="{{ route('admin.tickets.index', ['status' => 'in_progress']) }}" class="text-decoration-none d-block h-100">
                <div class="card shadow-sm border-0 mb-0 h-100" style="{{ request('status') === 'in_progress' ? 'background: #181512; color: #FAF5EA; border-top: 3px solid #D97706 !important; box-shadow: 0 4px 12px rgba(217,119,6,0.2);' : 'background: #FFFFFF; border: 1px solid #E5E7EB;' }}">
                    <div class="card-body p-3 text-center">
                        <div class="small font-weight-bold text-uppercase" style="{{ request('status') === 'in_progress' ? 'color: #FBBF24;' : 'color: #D97706;' }}">In Progress</div>
                        <div class="h4 mb-0 font-weight-bold" style="{{ request('status') === 'in_progress' ? 'color: #FFFFFF;' : 'color: #D97706;' }}">{{ $inProgressCount }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-sm-4 col-md-2 mb-2">
            <a href="{{ route('admin.tickets.index', ['status' => 'waiting_reply']) }}" class="text-decoration-none d-block h-100">
                <div class="card shadow-sm border-0 mb-0 h-100" style="{{ request('status') === 'waiting_reply' ? 'background: #181512; color: #FAF5EA; border-top: 3px solid #8B5CF6 !important; box-shadow: 0 4px 12px rgba(139,92,246,0.2);' : 'background: #FFFFFF; border: 1px solid #E5E7EB;' }}">
                    <div class="card-body p-3 text-center">
                        <div class="small font-weight-bold text-uppercase" style="{{ request('status') === 'waiting_reply' ? 'color: #A78BFA;' : 'color: #6B7280;' }}">Waiting Reply</div>
                        <div class="h4 mb-0 font-weight-bold" style="{{ request('status') === 'waiting_reply' ? 'color: #FFFFFF;' : 'color: #6B7280;' }}">{{ $waitingReplyCount }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-sm-4 col-md-2 mb-2">
            <a href="{{ route('admin.tickets.index', ['status' => 'resolved']) }}" class="text-decoration-none d-block h-100">
                <div class="card shadow-sm border-0 mb-0 h-100" style="{{ request('status') === 'resolved' ? 'background: #181512; color: #FAF5EA; border-top: 3px solid #16A34A !important; box-shadow: 0 4px 12px rgba(22,163,74,0.2);' : 'background: #FFFFFF; border: 1px solid #E5E7EB;' }}">
                    <div class="card-body p-3 text-center">
                        <div class="small font-weight-bold text-uppercase" style="{{ request('status') === 'resolved' ? 'color: #4ADE80;' : 'color: #16A34A;' }}">Resolved</div>
                        <div class="h4 mb-0 font-weight-bold" style="{{ request('status') === 'resolved' ? 'color: #FFFFFF;' : 'color: #16A34A;' }}">{{ $resolvedCount }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-sm-4 col-md-2 mb-2">
            <a href="{{ route('admin.tickets.index', ['status' => 'closed']) }}" class="text-decoration-none d-block h-100">
                <div class="card shadow-sm border-0 mb-0 h-100" style="{{ request('status') === 'closed' ? 'background: #181512; color: #FAF5EA; border-top: 3px solid #64748B !important; box-shadow: 0 4px 12px rgba(100,116,139,0.2);' : 'background: #FFFFFF; border: 1px solid #E5E7EB;' }}">
                    <div class="card-body p-3 text-center">
                        <div class="small font-weight-bold text-uppercase" style="{{ request('status') === 'closed' ? 'color: #94A3B8;' : 'color: #475569;' }}">Closed</div>
                        <div class="h4 mb-0 font-weight-bold" style="{{ request('status') === 'closed' ? 'color: #FFFFFF;' : 'color: #475569;' }}">{{ $closedCount }}</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- FILTERS CARD --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-3">
            <form action="{{ route('admin.tickets.index') }}" method="GET" class="row g-2 align-items-center">
                {{-- Search --}}
                <div class="col-12 col-md-3 mb-2 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input type="text" name="search" class="form-control" placeholder="Search ticket # or subject..." value="{{ request('search') }}">
                    </div>
                </div>

                {{-- Publisher Filter --}}
                <div class="col-6 col-md-3 mb-2 mb-md-0">
                    <select name="publisher_id" class="form-control select2" onchange="this.form.submit()">
                        <option value="">All Publishers</option>
                        @foreach($publishers as $pub)
                            <option value="{{ $pub->id }}" @selected(request('publisher_id') == $pub->id)>
                                {{ $pub->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Category Filter --}}
                <div class="col-6 col-md-2 mb-2 mb-md-0">
                    <select name="category" class="form-control" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        @foreach(\App\Enums\TicketCategory::cases() as $cat)
                            <option value="{{ $cat->value }}" @selected(request('category') === $cat->value)>
                                {{ $cat->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Priority Filter --}}
                <div class="col-6 col-md-2 mb-2 mb-md-0">
                    <select name="priority" class="form-control" onchange="this.form.submit()">
                        <option value="">All Priorities</option>
                        @foreach(\App\Enums\TicketPriority::cases() as $prio)
                            <option value="{{ $prio->value }}" @selected(request('priority') === $prio->value)>
                                {{ $prio->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status Filter --}}
                <div class="col-6 col-md-2">
                    <select name="status" class="form-control" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        @foreach(\App\Enums\TicketStatus::cases() as $st)
                            <option value="{{ $st->value }}" @selected(request('status') === $st->value)>
                                {{ $st->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
    </div>

    {{-- TICKETS TABLE --}}
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 140px;">Ticket No</th>
                        <th>Publisher</th>
                        <th>Subject & Category</th>
                        <th class="text-center" style="width: 110px;">Priority</th>
                        <th class="text-center" style="width: 130px;">Status</th>
                        <th style="width: 170px;">Last Activity</th>
                        <th class="text-right" style="width: 100px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        <tr>
                            <td>
                                <a href="{{ route('admin.tickets.show', $ticket->id) }}" class="font-weight-bold text-primary">
                                    <code>{{ $ticket->ticket_number }}</code>
                                </a>
                            </td>
                            <td>
                                @if($ticket->publisher)
                                    <div class="font-weight-bold text-dark">{{ $ticket->publisher->name }}</div>
                                    <small class="text-muted">{{ $ticket->publisher->email }}</small>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.tickets.show', $ticket->id) }}" class="font-weight-bold text-dark text-decoration-none">
                                    {{ $ticket->subject }}
                                </a>
                                <div class="text-muted small mt-1">
                                    <span class="badge badge-light border">
                                        <i class="{{ $ticket->category->icon() }} mr-1 text-secondary"></i>{{ $ticket->category->label() }}
                                    </span>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $ticket->priority->badgeClass() }} px-2 py-1">
                                    {{ $ticket->priority->label() }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $ticket->status->badgeClass() }} px-2 py-1">
                                    {{ $ticket->status->label() }}
                                </span>
                            </td>
                            <td>
                                <div class="small font-weight-bold text-dark">{{ $ticket->last_replied_at ? $ticket->last_replied_at->diffForHumans() : $ticket->created_at->diffForHumans() }}</div>
                                <div class="small text-muted">{{ $ticket->last_replied_by_type === 'admin' ? 'Support Replied' : 'Publisher Replied' }}</div>
                            </td>
                            <td class="text-right">
                                <a href="{{ route('admin.tickets.show', $ticket->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye mr-1"></i> Manage
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="fas fa-headset fa-3x mb-3 text-secondary"></i>
                                <h5>No support tickets found</h5>
                                <p class="small text-muted mb-0">No tickets match the selected criteria.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($tickets->hasPages())
            <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center flex-wrap p-3">
                <div class="text-muted small">
                    Showing {{ $tickets->firstItem() }} to {{ $tickets->lastItem() }} of {{ $tickets->total() }} tickets
                </div>
                <div>
                    {{ $tickets->links('pagination::bootstrap-4') }}
                </div>
            </div>
        @endif
    </div>
@stop
