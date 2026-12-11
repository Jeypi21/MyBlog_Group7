@extends('layout.default')

@section('content')
    <div class="container">
        <h2 class="mt-3">Blogs</h2>

        <table class="table mt-3">
            <thead>
                <tr>
                    <th scope="col">Title</th>
                    <th scope="col">Description</th>
                    <th scope="col">Author</th>
                    <th scope="col">Created</th>
                </tr>
            </thead>
            <tbody>
                @forelse($blogs as $blog)
                <tr>
                    <td>{{ $blog->title }}</td>
                    <td>{{ $blog->desc }}</td>
                    <td>{{ $blog->author->name }}</td>
                    <td>{{ date('M j, Y', strtotime($blog->created_at)) }}</td>
                </tr>
                @empty
                    <td colspan="3">No blogs found.</td>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection