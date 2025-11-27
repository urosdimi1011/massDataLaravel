@extends('layout.layout')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <h1>{{ isset($user) ? 'Edit User' : 'Create User' }}</h1>
        </section>

        <section class="content">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">User Information</h3>
                </div>
                <form method="POST" action="{{ isset($user) ? route('user-management.users.update', $user) : route('user-management.users.store') }}">
                    @csrf
                    @if(isset($user)) @method('PUT') @endif

                    <div class="box-body">
                        <div class="form-group">
                            <label>Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name ?? '') }}" required>
                        </div>

                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" required>
                        </div>

                        <div class="form-group">
                            <label>Password {{ isset($user) ? '(leave blank to keep current)' : '*' }}</label>
                            <input type="password" name="password" class="form-control" {{ isset($user) ? '' : 'required' }}>
                        </div>

                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label>Address</label>
                            <textarea name="address" class="form-control">{{ old('address', $user->address ?? '') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Role *</label>
                            <select name="role" class="form-control" required>
                                <option value="user" {{ (old('role', $user->role ?? '') == 'user') ? 'selected' : '' }}>User</option>
                                <option value="manager" {{ (old('role', $user->role ?? '') == 'manager') ? 'selected' : '' }}>Manager</option>
                                <option value="admin" {{ (old('role', $user->role ?? '') == 'admin') ? 'selected' : '' }}>Admin</option>
                            </select>
                        </div>

                        @if(isset($user))
                            <div class="form-group">
                                <label>
                                    <input type="checkbox" name="is_active" value="1" {{ $user->is_active ? 'checked' : '' }}>
                                    Active User
                                </label>
                            </div>
                        @endif
                    </div>

                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary">Save User</button>
                        <a href="{{ route('user-management.users.index') }}" class="btn btn-default">Cancel</a>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection
