@extends('adminlte::page')

@section('title', 'সাপোর্ট টিকেটসমূহ')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 font-weight-bold" style="color: #181512;">
                <i class="fas fa-headset text-primary mr-2"></i>সাপোর্ট টিকেটসমূহ (Support Tickets)
            </h1>
            <p class="text-muted small mb-0">নতুন বই তালিকাভুক্তি, স্টক আপডেট বা যেকোনো সহায়তার জন্য টিকেট পরিচালনা করুন।</p>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('publisher.tickets.create') }}" class="btn btn-primary btn-sm shadow-sm">
                <i class="fas fa-plus-circle mr-1"></i> নতুন টিকেট খুলুন
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>টিকেট নম্বর</th>
                        <th>বিষয় (Subject)</th>
                        <th>বিভাগ (Category)</th>
                        <th>অগ্রাধিকার (Priority)</th>
                        <th>স্ট্যাটাস (Status)</th>
                        <th>সর্বশেষ আপডেট</th>
                        <th class="text-right">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        <tr>
                            <td>
                                <strong class="text-primary">#{{ $ticket->ticket_number }}</strong>
                            </td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $ticket->subject }}</div>
                                <div class="text-muted small">{{ Str::limit($ticket->message, 70) }}</div>
                            </td>
                            <td>
                                <span class="badge badge-light border text-dark">{{ ucfirst(str_replace('_', ' ', $ticket->category)) }}</span>
                            </td>
                            <td>
                                @if($ticket->priority === 'urgent')
                                    <span class="badge badge-danger">Urgent</span>
                                @elseif($ticket->priority === 'high')
                                    <span class="badge badge-warning">High</span>
                                @else
                                    <span class="badge badge-info">Normal</span>
                                @endif
                            </td>
                            <td>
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
                            <td>{{ $ticket->updated_at->diffForHumans() }}</td>
                            <td class="text-right">
                                <a href="{{ route('publisher.tickets.show', $ticket) }}" class="btn btn-xs btn-primary shadow-sm">
                                    <i class="fas fa-eye mr-1"></i> দেখুন
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-comments fa-3x mb-3 d-block text-muted opacity-50"></i>
                                <h5>কোনো টিকেট পাওয়া যায়নি</h5>
                                <p class="small mb-0">কোনো সমস্যা বা রিকোয়েস্ট থাকলে উপরের 'নতুন টিকেট খুলুন' বাটনে ক্লিক করুন।</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($tickets->hasPages())
            <div class="card-footer bg-white border-top d-flex justify-content-end py-2">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>
@stop
