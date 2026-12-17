@extends('layout.default')

@section('content')
    <h2>{{ $user->exists ? 'Edit user' : 'Add user' }}</h2>
    <hr>
    <form action="{{ $user->exists ? route('users.update', $user->id) : route('users.store') }}"
        method="POST"
        class="col-md-6"
        novalidate>
        @csrf
        @if($user->exists)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="inputName" class="form-label">Name</label>
            <input type="text"
                class="form-control @error('name') is-invalid @enderror"
                id="inputName"
                name="name"
                value="{{ old('name', $user->name) }}"
                placeholder="Juan P. Dela Cruz"
                maxlength="255"
                required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="inputEmail" class="form-label">Email address</label>
            <input type="email"
                class="form-control @error('email') is-invalid @enderror"
                id="inputEmail"
                name="email"
                value="{{ old('email', $user->email) }}"
                placeholder="juandelacruz@example.com"
                maxlength="255"
                required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="selectStatus" class="form-label">Status</label>
            <select class="form-select @error('status_id') is-invalid @enderror" id="selectStatus" name="status_id">
                <option value="3">Choose status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->id }}" @selected(old('status_id', $user->status_id) == $status->id)>
                        {{ $status->display_name }}
                    </option>
                @endforeach
            </select>
            @error('status_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex align-items-center gap-3 mt-4">
            <button type="submit" class="btn btn-dark">
                {{ $user->exists ? 'Save changes' : 'Save user' }}
            </button>
            <a href="{{ route('users.index') }}" class="text-muted text-decoration-none small">Cancel</a>
        </div>
    </form>
@endsection