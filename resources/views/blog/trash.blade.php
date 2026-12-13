@extends('layout.default')

@section('content')
<style>
    .trash {
        max-width: 980px;
        margin: 0 auto;
        padding-top: 24px;
        font-size: 14px;
    }

    .trash h2 {
        font-size: 22px;
    }

    .trash h4 {
        margin: 22px 0 4px;
        font-size: 14px;
    }

    .trash-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 8px;
        border-bottom: 1px solid #e5e7eb;
    }

    .trash-row small,
    .trash-empty {
        color: #6b7280;
    }

    .trash-actions {
        display: flex;
        gap: 14px;
        white-space: nowrap;
    }

    .trash-actions form {
        margin: 0;
    }

    .trash-actions button {
        background: none;
        border: 0;
        padding: 0;
        cursor: pointer;
        color: #3d6321;
    }

    .trash-actions button[data-confirm] {
        color: #dc2626;
    }
</style>

<div class="trash">
    <h2>Trash</h2>
    @if(session('success')) <p style="color: #3d6321;">{{ session('success') }}</p> @endif

    @foreach(['users' => $users, 'blogs' => $blogs] as $type => $items)
    <h4>{{ ucfirst($type) }}</h4>

    @forelse($items as $item)
    @php $name = $type === 'users' ? $item->name : $item->title; @endphp
    <div class="trash-row">
        <div>
            {{ $name }}
            <small>
                @if($type === 'blogs') · by {{ $item->author?->name ?? 'Unknown' }} @endif
                · deleted {{ $item->deleted_at->diffForHumans() }}
            </small>
        </div>
        <div class="trash-actions">
            <form method="POST" action="{{ route('trash.restore', [$type, $item->id]) }}">
                @csrf @method('PATCH')
                <button type="submit">Restore</button>
            </form>
            <button type="button"
                data-confirm="{{ route('trash.destroy', [$type, $item->id]) }}"
                data-title="Delete forever?"
                data-label="Delete forever"
                data-message="Permanente nang mabubura ang {{ $name }}{{ $type === 'users' ? ', kasama ang mga blog at comment ng user na ito' : '' }}. Hindi na ito maibabalik.">Delete forever</button>
        </div>
    </div>
    @empty
    <p class="trash-empty">No deleted {{ $type }}.</p>
    @endforelse
    @endforeach
</div>

@include('blog.confirm')
@endsection