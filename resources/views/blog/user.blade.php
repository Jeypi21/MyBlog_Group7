@extends('layout.default')

@section('content')

<style>
    .users-page {
        max-width: 980px;
        margin: 0 auto;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: #1f2937;
        font-size: 14px;
    }

    .users-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .users-header h2 {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        color: #111827;
        letter-spacing: -0.02em;
    }

    .btn-solid {
        background: #1c1917;
        color: #ffffff;
        border: 1px solid #1c1917;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 13.5px;
        font-weight: 500;
        cursor: pointer;
        display: inline-block;
        user-select: none;
    }

    .btn-solid:hover {
        background: #292524;
    }

    .btn-sm {
        padding: 6px 12px;
        font-size: 13px;
    }

    .alert-banner {
        background-color: #e3f1d8;
        color: #3d6321;
        padding: 11px 16px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-size: 13.5px;
        font-weight: 500;
    }

    .popover-wrap {
        position: relative;
        display: inline-block;
    }

    .popover-wrap>summary {
        list-style: none;
    }

    .popover-wrap>summary::-webkit-details-marker {
        display: none;
    }

    .popover-box {
        position: absolute;
        right: 0;
        top: calc(100% + 8px);
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 14px;
        width: 280px;
        z-index: 20;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        text-align: left;
    }

    .popover-box label {
        display: block;
        font-size: 12px;
        color: #6b7280;
        margin-bottom: 4px;
    }

    .popover-box input,
    .popover-box select {
        width: 100%;
        box-sizing: border-box;
        padding: 7px 10px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 13.5px;
        margin-bottom: 10px;
        color: #111827;
        background: #ffffff;
    }

    .popover-box input:focus,
    .popover-box select:focus {
        outline: none;
        border-color: #1c1917;
    }

    .filter-bar {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-bottom: 24px;
    }

    .search-box {
        position: relative;
        flex: 1;
        display: flex;
        align-items: center;
    }

    .search-box svg {
        position: absolute;
        left: 14px;
        color: #9ca3af;
        pointer-events: none;
    }

    .search-box input {
        width: 100%;
        padding: 9px 14px 9px 38px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        font-size: 13.5px;
        text-align: right;
        color: #111827;
        background: #ffffff;
    }

    .search-box input::placeholder {
        color: #9ca3af;
    }

    .search-box input:focus,
    .status-select:focus {
        outline: none;
        border-color: #9ca3af;
    }

    .status-select {
        padding: 9px 12px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        font-size: 13.5px;
        color: #111827;
        background: #ffffff;
        min-width: 150px;
        cursor: pointer;
    }

    .reset-link {
        color: #6b7280;
        text-decoration: none;
        font-size: 13.5px;
        padding: 0 4px;
    }

    .reset-link:hover {
        color: #111827;
    }

    .users-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .users-table th {
        padding: 10px 8px;
        font-size: 13px;
        font-weight: 500;
        color: #6b7280;
        border-bottom: 1px solid #e5e7eb;
    }

    .users-table td {
        padding: 14px 8px;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
        color: #374151;
    }

    .users-table tr:hover td {
        background-color: #fafafa;
    }

    .badge-status {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-active {
        background-color: #e3f1d8;
        color: #3d6321;
    }

    .badge-inactive {
        background-color: #f3f4f6;
        color: #4b5563;
    }

    .badge-posts {
        display: inline-block;
        background-color: #dbeafe;
        color: #1d4ed8;
        padding: 3px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }

    .row-actions {
        display: inline-flex;
        align-items: center;
        gap: 14px;
    }

    .action-edit {
        color: #2563eb;
        cursor: pointer;
        font-size: 13.5px;
        user-select: none;
    }

    .action-edit:hover {
        text-decoration: underline;
    }

    .action-delete {
        background: none;
        border: none;
        color: #dc2626;
        cursor: pointer;
        padding: 0;
        font-size: 13.5px;
        font-family: inherit;
    }

    .action-delete:hover {
        text-decoration: underline;
    }

    .table-footer {
        margin-top: 14px;
        font-size: 13px;
        color: #6b7280;
    }

    .user-form {
        max-width: 444px;
    }

    .field {
        margin-bottom: 14px;
    }

    .field label {
        display: block;
        font-size: 12px;
        color: #6b7280;
        margin-bottom: 5px;
    }

    .field input,
    .field select {
        width: 100%;
        box-sizing: border-box;
        padding: 9px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 13.5px;
        background: #fff;
    }

    .field input:focus,
    .field select:focus {
        outline: none;
        border-color: #1c1917;
    }

    .field .has-error {
        border-color: #dc2626;
    }

    .field-error {
        margin-top: 5px;
        font-size: 12px;
        color: #dc2626;
    }

    .form-actions {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-top: 18px;
    }
</style>

<div class="users-page">
    @if(isset($formUser))
    <div class="users-header">
        <h2>{{ $formUser->exists ? 'Edit user' : 'Add user' }}</h2>
    </div>

    <form class="user-form" method="POST" novalidate
        action="{{ $formUser->exists ? route('user.update', $formUser->id) : route('user.add') }}">
        @csrf
        @if($formUser->exists) @method('PUT') @endif

        <div class="field">
            <label for="user_name">Name</label>
            <input type="text" id="user_name" name="user_name" maxlength="255" required
                value="{{ old('user_name', $formUser->name) }}"
                class="@error('user_name') has-error @enderror">
            @error('user_name') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="user_email">Email</label>
            <input type="email" id="user_email" name="user_email" maxlength="255" required
                value="{{ old('user_email', $formUser->email) }}"
                class="@error('user_email') has-error @enderror">
            @error('user_email') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="status_id">Status</label>
            <select id="status_id" name="status_id" class="@error('status_id') has-error @enderror">
                <option value="">No status</option>
                @foreach($statuses as $id => $label)
                <option value="{{ $id }}" @selected(old('status_id', $formUser->status_id) == $id)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status_id') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">{{ $formUser->exists ? 'Save changes' : 'Save user' }}</button>
            <a href="{{ route('user.show') }}" class="reset-link">Cancel</a>
        </div>
    </form>
    @else
    <div class="users-header">
        <h2>Users</h2>
        <a href="{{ route('user.create') }}" class="btn-solid" style="text-decoration: none;">Add user</a>
    </div>

    @if(session('success'))
    <div class="alert-banner">{{ session('success') }}</div>
    @endif

    @if(session('error'))
    <div class="alert-banner" style="background: #fee2e2; color: #991b1b;">{{ session('error') }}</div>
    @endif

    <form action="{{ route('user.show') }}" method="GET" class="filter-bar">
        <div class="search-box">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <input type="text" name="search" placeholder="Search name or email" value="{{ request('search') }}">
        </div>

        <select name="status_id" class="status-select">
            <option value="">All Status</option>
            @foreach($statuses as $id => $label)
            <option value="{{ $id }}" @selected(request('status_id')==$id)>{{ $label }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn-solid">Filter</button>
        <a href="{{ route('user.show') }}" class="reset-link">Reset</a>
    </form>

    <table class="users-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Blogs</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            @php
            $count = $user->blogs_count ?? 0;
            $status = $statuses->get($user->status_id ?? 0, 'No status');
            @endphp
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <span class="badge-status {{ $status === 'Active' ? 'badge-active' : 'badge-inactive' }}">{{ $status }}</span>
                </td>
                <td>
                    <span class="badge-posts">{{ $count }} {{ Str::plural('post', $count) }}</span>
                </td>
                <td style="text-align: right;">
                    <div class="row-actions">
                        <a href="{{ route('user.edit', $user->id) }}" class="action-edit">Edit</a>

                        <button type="button" class="action-delete"
                            data-confirm="{{ route('user.delete', $user->id) }}"
                            data-title="Delete user?"
                            data-message="Si {{ $user->name }} ay ililipat sa Trash. Puwede pa itong i-restore.">Delete</button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #6b7280; padding: 28px 8px;">No users found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="table-footer">
        {{ $users->count() }} {{ Str::plural('user', $users->count()) }}@if(request('status_id')), status: {{ $statuses->get(request('status_id')) }}@endif
    </div>
    @endif
</div>
@include('blog.confirm')
@endsection