@extends('layout.default')

@section('content')
<div class="container py-4">

    {{-- (1) New blog button --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Blogs</h1>
        <a href="{{ route('create.blog') }}" class="btn btn-dark">New blog</a>
    </div>

    {{-- (2) Search, (3) Author filter, (4) Category filter, (5) Filter button --}}
    <form method="GET" action="{{ route('show') }}" class="row g-2 mb-4">
        {{-- Keeps the tag filter when arriving from a tag link on the detail page --}}
        @if (request('tag'))
            <input type="hidden" name="tag" value="{{ request('tag') }}">
        @endif

        <div class="col-md-5">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search title">
        </div>

        <div class="col-md-3">
            <select name="author" class="form-select">
                <option value="">All authors</option>
                @foreach ($authors as $author)
                    <option value="{{ $author->id }}" @selected(request('author') == $author->id)>{{ $author->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-1 d-grid">
            <button type="submit" class="btn btn-dark">Filter</button>
        </div>
    </form>

    {{-- Blog cards --}}
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse ($blogs as $blog)
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            {{-- (6) Category label, hidden when the blog has no category --}}
                            @if ($blog->category)
                                <span class="badge text-bg-primary mb-2">{{ $blog->category->name }}</span>
                            @endif

                            {{-- (7) Title links to the detail page (1.5) --}}
                            <h2 class="h6 card-title fw-bold">
                                <a href="{{ route('blog.detail', $blog->id) }}" class="text-decoration-none text-dark">
                                    {{ $blog->title }}
                                </a>
                            </h2>

                            {{-- (8) Short description --}}
                            <p class="card-text text-muted small mb-4">{{ str($blog->desc)->limit(90) }}</p>
                        </div>

                        <div class="pt-2 border-top d-flex justify-content-between align-items-center small text-muted">
                            {{-- (9) Author and date --}}
                            <span class="text-truncate">
                                {{ $blog->author?->name ?? 'Unknown author' }}
                                @if ($blog->created_at)
                                    &middot; {{ \Carbon\Carbon::parse($blog->created_at)->format('M j') }}
                                @endif
                            </span>

                            <div class="d-flex gap-2 ms-2 text-nowrap">
                                {{-- (10) Edit link (1.4) --}}
                                <a href="{{ url('/blogs/' . $blog->id . '/edit') }}" class="text-primary text-decoration-none">Edit</a>

                                {{-- (11) Delete link opens the confirmation dialog (1.6) --}}
                                <button type="button"
                                        class="btn btn-link btn-sm p-0 text-danger text-decoration-none"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal"
                                        data-action="{{ route('blog.delete', $blog->id) }}"
                                        data-title="{{ $blog->title }}">
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border text-center text-muted mb-0">No blogs found.</div>
            </div>
        @endforelse
    </div>

    {{-- (12) Pagination, keeps the search and filters --}}
    <div class="mt-4">
        {{ $blogs->withQueryString()->links() }}
    </div>
</div>

{{-- Delete confirmation dialog (1.6) --}}
<div id="deleteModal" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-6 fw-bold">Move blog to Trash?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to move <strong id="deleteModalTitle"></strong> to Trash?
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
    // Fills the dialog with the blog that was clicked
    document.getElementById('deleteModal').addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        document.getElementById('deleteModalForm').action = button.dataset.action;
        document.getElementById('deleteModalTitle').textContent = button.dataset.title;
    });
</script>
@endsection