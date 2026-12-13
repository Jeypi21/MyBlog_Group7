    @extends('layout.default')

    @section('content')
    <h2 class="mb-3">Create Blog</h2>
    <form action="{{ route('post.blog') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="author" class="form-label">Author</label>
            <select class="form-select" aria-label="Default" name="author" required>
                <option selected>Choose an author</option>
                @foreach ($authors as $author)
                <option value="{{ $author->id }}">{{ $author->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" aria-describedby="title" name="title" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <input type="text" class="form-control" id="description" aria-describedby="description" name="description" required>
        </div>
        <div class="mb-3">
            <label for="category" class="form-label">Category</label>
            <input type="text" class="form-control" id="category" name="category" list="category-options" placeholder="e.g. Coding, Fitness, News">
            @if(!empty($categories))
            <datalist id="category-options">
                @foreach ($categories as $category)
                <option value="{{ is_object($category) ? $category->name : $category }}">
                @endforeach
            </datalist>
            @endif
        </div>
        <div class="mb-3">
            <label for="body" class="form-label">Body</label>
            <textarea class="form-control" id="body" aria-describedby="body" placeholder="Input here the content of the blog..." name="body"></textarea>
        </div>
        <button type="submit" class="btn btn-primary mt-2">Publish Blog</button>
    </form>
    @endsection