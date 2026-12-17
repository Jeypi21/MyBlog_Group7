@extends('layout.default')

@section('content')
    <h2>{{ $blog->exists ? 'Edit blog' : 'New blog' }}</h2>
    <hr>
    <form id="blogForm" method="POST" novalidate
        action="{{ $blog->exists ? route('blogs.update', $blog->id) : route('blogs.store') }}">
        @csrf
        @if($blog->exists) @method('PUT') @endif

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="author_id" class="form-label small text-muted mb-1">Author</label>
                <select id="author_id" name="author_id" required
                    class="form-select @error('author_id') is-invalid @enderror">
                    <option value="">Select an author</option>
                    @foreach($authors as $author)
                        <option value="{{ $author->id }}" @selected(old('author_id', $blog->author_id) == $author->id)>
                            {{ $author->name }}
                        </option>
                    @endforeach
                </select>
                @error('author_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="category_id" class="form-label small text-muted mb-1">Category</label>
                <select id="category_id" name="category_id"
                    class="form-select @error('category_id') is-invalid @enderror">
                    <option value="" selected>No category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $blog->category_id) == $category->id)>
                            {{ $category->display_name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="title" class="form-label small text-muted mb-1">Title</label>
            <input type="text" id="title" name="title" maxlength="255" required
                value="{{ old('title', $blog->title) }}"
                class="form-control @error('title') is-invalid @enderror">
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="desc" class="form-label small text-muted mb-1">Description</label>
            <input type="text" id="desc" name="desc" maxlength="255"
                value="{{ old('desc', $blog->desc) }}"
                class="form-control @error('desc') is-invalid @enderror">
            @error('desc')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        @php
            $selectedTags = old('tags', $blog->exists ? $blog->tags->pluck('id')->toArray() : []);
        @endphp
        <div class="mb-3">
            <label class="form-label small text-muted d-block mb-1">Tags</label>
            <div class="d-flex flex-wrap gap-3">
                @foreach($tags as $tag)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="tags[]"
                            id="tag_{{ $tag->id }}" value="{{ $tag->id }}"
                            @checked(in_array($tag->id, $selectedTags))>
                        <label class="form-check-label small" for="tag_{{ $tag->id }}">
                            #{{ ltrim($tag->display_name, '#') }}
                        </label>
                    </div>
                @endforeach
            </div>
            @error('tags')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label small text-muted mb-1">Body</label>
            <div class="border rounded @error('body') border-danger @enderror">
                <div class="d-flex flex-wrap gap-1 p-2 border-bottom bg-light rounded-top" id="editorToolbar">
                    <button type="button" class="btn btn-outline-secondary btn-sm fw-bold" data-cmd="bold" title="Bold">B</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm fst-italic" data-cmd="italic" title="Italic">I</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm text-decoration-line-through" data-cmd="strikeThrough" title="Strikethrough">S</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-cmd="createLink" title="Link">Link</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-cmd="formatBlock" data-val="H3" title="Heading">H</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-cmd="formatBlock" data-val="BLOCKQUOTE" title="Quote">”</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-cmd="insertUnorderedList" title="Bullet list">• List</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-cmd="insertOrderedList" title="Numbered list">1. List</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-cmd="undo" title="Undo">↶</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-cmd="redo" title="Redo">↷</button>
                </div>

                <div id="editorArea" contenteditable="true" class="p-3 bg-white rounded-bottom"
                    style="min-height: 220px; outline: none;">{!! old('body', $blog->body) !!}</div>
            </div>

            <input type="hidden" name="body" id="bodyInput" value="{{ old('body', $blog->body) }}">
            @error('body')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex align-items-center gap-3 mt-4">
            <button type="submit" class="btn btn-dark">
                {{ $blog->exists ? 'Save changes' : 'Publish blog' }}
            </button>
            <a href="{{ route('blogs.index') }}" class="text-muted text-decoration-none small">Cancel</a>
        </div>
    </form>
</div>

<script>
    const editor = document.getElementById('editorArea');
    const bodyInput = document.getElementById('bodyInput');
    const toolbar = document.getElementById('editorToolbar');

    toolbar.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-cmd]');
        if (!btn) return;

        editor.focus();
        const cmd = btn.dataset.cmd;

        if (cmd === 'createLink') {
            const url = prompt('Enter URL:', 'https://');
            if (url) document.execCommand(cmd, false, url);
        } else if (cmd === 'formatBlock') {
            document.execCommand(cmd, false, btn.dataset.val);
        } else {
            document.execCommand(cmd, false, null);
        }

        bodyInput.value = editor.innerHTML;
    });

    editor.addEventListener('input', () => {
        bodyInput.value = editor.innerHTML;
    });

    document.getElementById('blogForm').addEventListener('submit', () => {
        bodyInput.value = editor.innerHTML.trim();
    });
</script>
@endsection