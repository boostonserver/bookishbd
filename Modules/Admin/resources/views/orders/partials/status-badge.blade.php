@php($status = $status instanceof \App\Enums\OrderStatus ? $status : \App\Enums\OrderStatus::from($status))
<span class="badge badge-{{ $status->badgeClass() }}">{{ $status->label() }}</span>
