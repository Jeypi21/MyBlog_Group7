@props(['status' => null])

@if ($status?->display_name === 'Active')
    <span class="badge text-bg-success">{{ $status->display_name }}</span>
@elseif ($status?->display_name === 'Inactive')
    <span class="badge text-bg-secondary">{{ $status->display_name }}</span>
@else
    <span class="badge text-bg-secondary">{{ $status?->display_name ?? 'No status' }}</span>
@endif