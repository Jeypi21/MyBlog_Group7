<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand mx-4" href="{{ route('home') }}">MyBlog</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-4 ms-auto">
        <li class="nav-item">
          <a class="nav-link" aria-current="page" href="{{ route('users.index') }}">Users</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('blogs.index') }}">Blogs</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('blogs.create') }}">New Blog</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('trash.index') }}">Trash</a>
        </li>
      </ul>
    </div>
  </div>
</nav>