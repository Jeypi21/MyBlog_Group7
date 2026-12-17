@extends('layout.default')

@section('content')
    <div class="d-flex justify-content-between">
        <h1>Users</h1>
        <a href="{{ route('users.create') }}"><button class="btn btn-dark" type="submit">Add User</button></a>
    </div>
    
    <hr>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center justify-content-between py-2 px-3 small" role="alert">
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close btn-sm position-static p-0 ms-3" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div>
        <form action="" method="GET" class="d-flex flex-wrap flex-sm-nowrap gap-2 align-items-center mb-4">
            <div class="flex-grow-1">
                <input type="text" name="s" class="form-control ps-5" value="{{ request('search') }}" placeholder="Search name or email">
            </div>

            <select name="status_id" class="form-select w-auto">
                <option value="" selected>All Status</option>
                @foreach ($statuses as $status)
                   <option value="{{ $status->id }}">{{$status->display_name}}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-dark">Filter</button>
            <a href="{{ route('users.index') }}" class="text-muted text-decoration-none small px-1">Reset</a>
        </form>
    </div>
    
    <div>
        <table class="table">
            <thead>
                <tr>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Status</th>
                <th scope="col">Blogs</th>
                <th scope="col"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="align-middle">
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><x-status-badge :status="$user->status" /></td>
                        <td>
                            <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis">
                                {{ $user->blogs_count ?? 0 }} {{ Str::plural('post', $user->blogs_count ?? 0) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex align-items-center gap-3">
                                <a href="{{ route('users.edit', $user->id) }}" class="text-primary text-decoration-none">Edit</a>

                                <button type="button"
                                        class="btn btn-link text-danger text-decoration-none p-0"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteUserModal-{{ $user->id }}">
                                    Delete
                                </button>
                            </div>

                            @include('blog.modals.confirm', [
                                'id'      => 'deleteUserModal-' . $user->id,
                                'action'  => route('users.destroy', $user->id),
                                'title'   => 'Delete user?',
                                'message' => $user->name . ' will be moved to Trash, and can be restored.',
                                'button'  => 'Confirm',
                            ])
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No users found</td>
                    </tr>
                @endforelse 
            </tbody>
        </table>

        <div class="mt-3">
            {{ $users->links() }} {{-- for the page selectiong/pagination --}}
        </div>
    </div>
@endsection