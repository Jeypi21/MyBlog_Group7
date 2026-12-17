@extends('layout.default')

@section('content')
    <div class="mb-3">
        <a href="{{ route('blogs.index') }}" class="text-muted text-decoration-none small">&larr; Back to blogs</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center justify-content-between py-2 px-3 small" role="alert">
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close btn-sm position-static p-0 ms-3" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <article class="mb-5 card">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <h2 class="mb-1">{{ $blog->title }}</h2>

                    <div class="d-flex flex-wrap align-items-center gap-2 text-muted small">
                        <span>
                            by <span class="fw-medium text-dark">{{ $blog->author?->name ?? 'Unknown' }}</span>
                        </span>

                        @if($blog->category)
                            <span>&middot;</span>
                            <span class="badge bg-success text-light border fw-normal">{{ $blog->category->display_name }}</span>
                        @endif

                        @if($blog->tags->isNotEmpty())
                            <span>&middot;</span>
                            <div class="d-flex flex-wrap align-items-center gap-1">
                                @foreach($blog->tags as $tag)
                                    <span class="badge bg-info text-dark border fw-normal">
                                        #{{ ltrim($tag->display_name, '#') }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        <span>&middot;</span>
                        <span>{{ $blog->created_at?->format('M d, Y') }}</span>
                    </div>
                </div>

                <div class="d-inline-flex align-items-center gap-2 flex-shrink-0">
                    <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-outline-secondary btn-sm">Edit</a>

                    <button type="button"
                            class="btn btn-outline-danger btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteBlogModal-{{ $blog->id }}">
                        Delete
                    </button>
                </div>
            </div>

            @if($blog->desc)
                <p class="text-muted mt-3 mb-2">{{ $blog->desc }}</p>
            @endif

            <div class="mt-3">
                {!! $blog->body !!}
            </div>
        </div>
    </article>

    @include('blog.modals.confirm', [
        'id'      => 'deleteBlogModal-' . $blog->id,
        'action'  => route('blogs.destroy', $blog->id),
        'title'   => 'Move blog to Trash?',
        'message' => '"' . $blog->title . '" will be moved to Trash. You can restore it later.',
        'button'  => 'Move to Trash',
    ])

    <section class="mt-5 pt-3 border-top">
        <h4 class="mb-3">Comments ({{ $blog->comments->count() }})</h4>

        <div class="d-flex flex-column gap-2 mb-4 flex-grow-1">
            @forelse($blog->comments as $comment)
                <div class="card">
                    <div class="card-body d-flex justify-content-between align-items-start gap-3">
                        <div>
                            <div class="small">
                                <span class="fw-medium"><strong>{{ $comment->author?->name ?? 'Unknown' }}</strong></span>
                                <span class="text-muted">&middot; {{ $comment->created_at?->diffForHumans() }}</span>
                            </div>
                            <p class="mb-0 mt-1 small">{{ $comment->body }}</p>
                        </div>

                        <button type="button"
                                class="btn btn-link text-danger text-decoration-none p-0 small flex-shrink-0"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteCommentModal-{{ $comment->id }}">
                            Delete
                        </button>

                        @include('blog.modals.confirm', [
                            'id'      => 'deleteCommentModal-' . $comment->id,
                            'action'  => route('comments.delete', $comment->id),
                            'title'   => 'Delete comment?',
                            'message' => 'This comment will be removed.',
                            'button'  => 'Delete',
                        ])
                    </div>
                </div>
            @empty
                <div class="py-3 text-muted small">No comments yet.</div>
            @endforelse
        </div>

        <form action="{{ route('comments.store', $blog->id) }}" method="POST" class="mb-4 card">
            @csrf
            <div class="card-body">
                <div class="mb-2">
                    <label for="user_id" class="form-label small text-muted mb-1">Comment as</label>
                    <select id="user_id" name="user_id" required
                            class="form-select form-select-sm @error('user_id') is-invalid @enderror">
                        <option value="">Select a user</option>
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}" @selected(old('user_id') == $author->id)>
                                {{ $author->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-2">
                    <label for="comment_body" class="form-label small text-muted mb-1">Comment</label>
                    <textarea id="comment_body" name="body" rows="3" required
                            class="form-control @error('body') is-invalid @enderror"
                            placeholder="Write a comment...">{{ old('body') }}</textarea>
                    @error('body')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-dark btn-sm">Post comment</button>
            </div>
        </form>
    </section>
@endsection