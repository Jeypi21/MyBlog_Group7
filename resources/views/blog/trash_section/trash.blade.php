@extends('layout.default')

@section('content')
    <h2>Trash</h2>
    <hr>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center justify-content-between py-2 px-3 small" role="alert">
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close btn-sm position-static p-0 ms-3" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div>
        <div class="mb-5">
            <h3>Users</h3>
            <div class="list-group list-group-flush border-top border-bottom">
                @forelse ($trashedUsers as $user)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-medium">{{ $user->name }}</span>
                            <span class="text-muted small">
                                &middot; deleted {{ $user->deleted_at->diffForHumans() }} {{-- convert timestamp | liek 5 minutes ago --}}
                            </span>
                        </div>

                        <div class="d-inline-flex align-items-center gap-3">
                            <form action="{{ route('user.restore', $user->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-link text-success text-decoration-none p-0 small">
                                    Restore
                                </button>
                            </form>

                            <button type="button"
                                    class="btn btn-link text-danger text-decoration-none p-0 small"
                                    data-bs-toggle="modal"
                                    data-bs-target="#permaDeleteUserModal-{{ $user->id }}">
                                Delete forever
                            </button>
                        </div>

                        @include('blog.modals.confirm', [
                            'id'      => 'permaDeleteUserModal-' . $user->id,
                            'action'  => route('user.delete', $user->id),
                            'title'   => 'Delete user forever?',
                            'message' => $user->name . ' and all of their blogs and comments will be permanently removed. This cannot be undone.',
                            'button'  => 'Delete forever',
                        ])
                    </div>
                @empty
                    <div class="py-3 text-muted small text-center">No trashed users.</div>
                @endforelse
            </div>
        </div>
        
        <div>
            <h3>Blogs</h3> 
            <div class="list-group list-group-flush border-top border-bottom">
                @forelse ($trashedBlogs as $blog)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-medium">{{ $blog->title }}</span>
                            <span class="text-muted small">
                                &middot; by {{ $blog->author?->name ?? 'Unknown' }}
                                &middot; deleted {{ $blog->deleted_at->diffForHumans() }}
                            </span>
                        </div>

                        <div class="d-inline-flex align-items-center gap-3">
                            <form action="{{ route('blog.restore', $blog->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-link text-success text-decoration-none p-0 small">
                                    Restore
                                </button>
                            </form>

                            <button type="button"
                                    class="btn btn-link text-danger text-decoration-none p-0 small"
                                    data-bs-toggle="modal"
                                    data-bs-target="#permaDeleteBlogModal-{{ $blog->id }}">
                                Delete forever
                            </button>
                        </div>

                        @include('blog.modals.confirm', [
                            'id'      => 'permaDeleteBlogModal-' . $blog->id,
                            'action'  => route('blog.delete', $blog->id),
                            'title'   => 'Delete blog forever?',
                            'message' => '"' . $blog->title . '" will be permanently removed. This cannot be undone.',
                            'button'  => 'Delete forever',
                        ])
                    </div>
                @empty
                    <div class="py-3 text-muted small text-center">No trashed blogs.</div>
                @endforelse
            </div>
        </div>
    
    </div>

@endsection