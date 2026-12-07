@extends('adminlte::page')

@section('title', 'Hero Sliders (হোম ব্যানার ও স্লাইডার)')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark font-weight-bold" style="font-size: 22px;">
                <i class="fas fa-images mr-2 text-primary"></i>Hero Sliders (হোম ব্যানার ও স্লাইডার)
            </h1>
            <small class="text-muted">
                স্টোরফ্রন্ট হোমপেজের প্রধান প্রমোশনাল স্লাইডার ও ব্যানার পরিচালনা করুন।
            </small>
        </div>
        <div>
            @can('slider.create')
                <a href="{{ route('admin.sliders.create') }}" class="btn btn-primary font-weight-bold shadow-sm">
                    <i class="fas fa-plus mr-1"></i> Add New Slider (নতুন স্লাইডার যোগ করুন)
                </a>
            @endcan
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <x-adminlte-alert theme="success" title="Success" dismissable>
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        </x-adminlte-alert>
    @endif

    <div class="card shadow-sm border" style="border-radius: 8px;">
        <div class="card-header bg-light py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title font-weight-bold text-dark mb-0">
                <i class="fas fa-layer-group mr-2 text-secondary"></i>All Sliders (সর্বমোট: {{ $sliders->total() }}টি)
            </h5>
            <small class="text-muted"><i class="fas fa-sort-numeric-down mr-1"></i>কম সিরিয়াল নাম্বারের স্লাইডার আগে প্রদর্শিত হয়</small>
        </div>

        <div class="card-body p-0">
            @if ($sliders->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-images fa-4x text-muted mb-3"></i>
                    <h5 class="font-weight-bold text-dark">কোনো স্লাইডার পাওয়া যায়নি</h5>
                    <p class="text-muted">হোমপেজে আকর্ষণীয় অফার প্রদর্শন করতে এখনই একটি স্লাইডার যোগ করুন।</p>
                    @can('slider.create')
                        <a href="{{ route('admin.sliders.create') }}" class="btn btn-primary btn-sm font-weight-bold mt-2">
                            <i class="fas fa-plus mr-1"></i> Create First Slider
                        </a>
                    @endcan
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 140px;">Banner Image</th>
                                <th>Content & Destination</th>
                                <th style="width: 90px;" class="text-center">Order</th>
                                <th style="width: 110px;" class="text-center">Status</th>
                                <th style="width: 160px;">Schedule</th>
                                <th style="width: 120px;" class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sliders as $slider)
                                <tr>
                                    {{-- Banner Image --}}
                                    <td class="align-middle">
                                        <div class="border rounded bg-white p-1 shadow-xs" style="width: 120px; height: 60px; overflow: hidden;">
                                            <img src="{{ $slider->image_url }}" alt="{{ $slider->image_alt ?: $slider->title }}"
                                                 style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;">
                                        </div>
                                    </td>

                                    {{-- Content --}}
                                    <td class="align-middle">
                                        <div class="d-flex flex-column">
                                            <div class="d-flex align-items-center mb-1">
                                                @if ($slider->badge)
                                                    <span class="badge badge-success mr-2 font-weight-normal px-2 py-1" style="font-size: 11px;">
                                                        {{ $slider->badge }}
                                                    </span>
                                                @endif
                                                <strong class="text-dark" style="font-size: 15px;">
                                                    {{ $slider->title ?: 'Untitled Banner' }}
                                                </strong>
                                            </div>

                                            @if ($slider->subtitle)
                                                <small class="text-muted text-truncate mb-1" style="max-width: 450px;">
                                                    {{ Str::limit($slider->subtitle, 85) }}
                                                </small>
                                            @endif

                                            @if ($slider->button_url)
                                                <small class="text-primary">
                                                    <i class="fas fa-link mr-1"></i>{{ Str::limit($slider->button_url, 50) }}
                                                    @if($slider->button_text)
                                                        <span class="text-secondary">({{ $slider->button_text }})</span>
                                                    @endif
                                                </small>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- Order --}}
                                    <td class="align-middle text-center">
                                        <span class="badge badge-light border font-weight-bold px-2 py-1" style="font-size: 13px;">
                                            #{{ $slider->sort_order }}
                                        </span>
                                    </td>

                                    {{-- Status --}}
                                    <td class="align-middle text-center">
                                        @if ($slider->is_active)
                                            <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> Active</span>
                                        @else
                                            <span class="badge badge-secondary px-2 py-1"><i class="fas fa-times-circle mr-1"></i> Inactive</span>
                                        @endif
                                    </td>

                                    {{-- Schedule --}}
                                    <td class="align-middle small text-muted">
                                        @if ($slider->starts_at || $slider->ends_at)
                                            <div><strong>From:</strong> {{ $slider->starts_at ? $slider->starts_at->format('d M, Y') : 'Immediate' }}</div>
                                            <div><strong>Until:</strong> {{ $slider->ends_at ? $slider->ends_at->format('d M, Y') : 'No Expiry' }}</div>
                                        @else
                                            <span class="text-success"><i class="fas fa-infinity mr-1"></i> Always Active</span>
                                        @endif
                                    </td>

                                    {{-- Actions --}}
                                    <td class="align-middle text-right">
                                        <div class="btn-group">
                                            @can('slider.update')
                                                <a href="{{ route('admin.sliders.edit', $slider) }}" class="btn btn-sm btn-outline-primary" title="Edit Slider">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endcan

                                            @can('slider.delete')
                                                <form action="{{ route('admin.sliders.destroy', $slider) }}" method="POST" class="d-inline"
                                                      onsubmit="return confirm('আপনি কি নিশ্চিত যে এই স্লাইডারটি মুছে ফেলতে চান?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Slider">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @if ($sliders->hasPages())
            <div class="card-footer bg-light py-3 d-flex justify-content-center">
                {{ $sliders->links() }}
            </div>
        @endif
    </div>
@stop
