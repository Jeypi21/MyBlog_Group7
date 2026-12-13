@extends('layout.default')

@section('content')
<div class="container py-4">

    {{-- Success message after posting or deleting a comment --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- (1) Blog title --}}
    <h1 class="h3">{{ $blog->title }}</h1>

    {{-- (2) Meta line: author, category, tags, date --}}
    <div class="text-muted small mb-3">
        {{ $blog->author?->name ?? 'Unknown author' }}

        @if ($blog->category)
            <span class="badge text-bg-primary">{{ $blog->category->name }}</span>
        @endif

        @foreach ($blog->tags as $tag)
            <a href="{{ route('show', ['tag' => $tag->name]) }}" class="badge text-bg-light text-decoration-none">#{{ $tag->name }}</a>
        @endforeach

        @if ($blog->created_at)
            &middot; {{ \Carbon\Carbon::parse($blog->created_at)->format('M j, Y') }}
        @endif
    </div>

    {{-- (3) Blog body, cleaned of unsafe HTML.
         clean() comes from mews/purifier (composer require mews/purifier).
         Until it is installed, the body is shown as plain escaped text instead. --}}
    <div class="mb-4">
        {!! function_exists('clean') ? clean($blog->body) : e($blog->body) !!}
    </div>

    {{-- (4) Comments heading --}}
    <h2 class="h6">Comments ({{ $comments->count() }})</h2>

    {{-- (5) Comment items, newest first --}}
    @foreach ($comments as $comment)
        <div class="border rounded p-2 mb-2 d-flex justify-content-between">
            <div>
                <strong>{{ $comment->user?->name ?? 'Unknown user' }}</strong>
                <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                <div>{{ $comment->body }}</div>
            </div>

            {{-- (6) Delete comment opens the confirmation dialog (1.6) --}}
            <button type="button"
                    class="btn btn-link btn-sm text-danger text-decoration-none p-0 align-self-start"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteModal"
                    data-action="{{ route('comment.delete', $comment->id) }}"
                    data-title="this comment">
                Delete
            </button>
        </div>
    @endforeach

    {{-- New comment form --}}
    <form method="POST" action="{{ route('comment.store', $blog->id) }}" class="border rounded p-3 mt-3">
        @csrf

        {{-- (7) Comment as (required, no login yet) --}}
        <select name="user_id" class="form-select mb-2" required>
            <option value="">Comment as...</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>{{ $user->name }}</option>
            @endforeach
        </select>

        {{-- (8) Comment text (required, up to 1000 characters) --}}
        <textarea name="body" class="form-control mb-2" rows="3" maxlength="1000" required placeholder="Write a comment">{{ old('body') }}</textarea>

        @error('user_id')
            <div class="text-danger small mb-2">{{ $message }}</div>
        @enderror
        @error('body')
            <div class="text-danger small mb-2">{{ $message }}</div>
        @enderror

        {{-- (9) Post comment --}}
        <button type="submit" class="btn btn-dark btn-sm">Post comment</button>
    </form>
</div>

{{-- Delete confirmation dialog (1.6) --}}
<div id="deleteModal" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-6 fw-bold">Delete comment?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete <strong id="deleteModalTitle"></strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteModalForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Fills the dialog with the comment that was clicked
    document.getElementById('deleteModal').addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        document.getElementById('deleteModalForm').action = button.dataset.action;
        document.getElementById('deleteModalTitle').textContent = button.dataset.title;
    });
</script>
@endsection