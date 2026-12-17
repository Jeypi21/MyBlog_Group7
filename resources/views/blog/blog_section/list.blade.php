@extends('layout.default')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Blogs</h2>
        <a href="{{ route('blogs.create') }}" class="btn btn-dark">New blog</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center justify-content-between py-2 px-3 small" role="alert">
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close btn-sm position-static p-0 ms-3" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('blogs.index') }}" method="GET" class="mb-4">
        <div class="d-flex flex-wrap flex-lg-nowrap gap-2 align-items-center">
            <input type="text" name="q" class="form-control flex-grow-1"
                value="{{ request('q') }}" placeholder="Search title">

            <select name="category_id" class="form-select flex-shrink-0" style="width: 300px;">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                        {{ $category->display_name }}
                    </option>
                @endforeach
            </select>

            <select name="tag_id" class="form-select flex-shrink-0" style="width: 300px;">
                <option value="">All tags</option>
                @foreach ($tags as $tag)
                    <option value="{{ $tag->id }}" @selected(request('tag_id') == $tag->id)>
                        #{{ ltrim($tag->display_name, '#') }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-dark px-3">Filter</button>
            <a href="{{ route('blogs.index') }}" class="text-muted text-decoration-none small px-1">Reset</a>
        </div>
    </form>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
        @forelse ($blogs as $blog)
            <div class="col">
                <div class="card h-100 rounded-3">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-2">
                            @if($blog->category)
                                <span class="badge bg-primary-subtle text-primary-emphasis fw-normal">
                                    {{ $blog->category->display_name }}
                                </span>
                            @endif
                        </div>

                        <h5 class="card-title mb-1">
                            <a href="{{ route('blogs.show', $blog->id) }}" class="text-dark text-decoration-none stretched-link">
                                {{ $blog->title }}
                            </a>
                        </h5>

                        @if($blog->desc)
                            <p class="card-text text-muted small mb-3">
                                {{ $blog->desc }}
                            </p>
                        @endif

                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center small">
                            <span class="text-muted">
                                {{ $blog->author?->name ?? 'Unknown' }} &middot; {{ $blog->created_at?->format('M j') }}
                            </span>

                            <div class="d-inline-flex align-items-center gap-2 position-relative" style="z-index: 2;">
                                <a href="{{ route('blogs.edit', $blog->id) }}" class="text-primary text-decoration-none">Edit</a>

                                <button type="button"
                                        class="btn btn-link text-danger text-decoration-none p-0 small"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteBlogModal-{{ $blog->id }}">
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                @include('blog.modals.confirm', [
                    'id'      => 'deleteBlogModal-' . $blog->id,
                    'action'  => route('blogs.destroy', $blog->id),
                    'title'   => 'Move blog to Trash?',
                    'message' => '"' . $blog->title . '" will be moved to Trash. You can restore it later.',
                    'button'  => 'Confirm',
                ])
            </div>
        @empty
            <div class="col-12 w-100">
                <div class="py-5 text-center text-muted border rounded-3">
                    No blogs found.
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $blogs->links() }} {{-- for the page selectiong/pagination --}}
    </div>
@endsection