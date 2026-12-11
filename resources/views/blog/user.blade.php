@extends('layout.default')

@section('content')
    <div class="container">
        <h2>User</h2>
        
        <form action="{{ route('user.add') }}" method="POST">
            @csrf
            <div class="row mt-3 align-items-end">
                <div class="col-md-5">
                    <div class="mb-3">
                        <label for="userName" class="form-label">Name</label>
                        <input type="text" class="form-control" id="userName" aria-describedby="userName" placeholder="Juan Dela Cruz" name="user_name" required>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="mb-3">
                        <label for="userEmail" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="userEmail" aria-describedby="userEmail" placeholder="juandelacruz@example.com" name="user_email" required>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Save User</button>
                    </div>
                </div>
            </div>
        </form>

        <table class="table mt-3">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Blogs</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr class="align-middle">
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <button class="btn btn-info rounded-pill disabled">
                            <small>{{ $user->blogs_count }} {{ Str::plural('post', $user->blogs_count) }}</small>
                        </button>
                    </td>
                </tr>
                @empty
                    <td colspan="3">No users found.</td>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
