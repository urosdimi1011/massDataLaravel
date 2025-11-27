@extends('layout.layout')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <h1>User Management</h1>
        </section>

        <section class="content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="box">
                <div class="box-header">
                    <h3 class="box-title">Users</h3>
                    <div class="box-tools">
                        <a href="{{ route('user-management.users.create') }}" class="btn btn-primary">Add New User</a>
                    </div>
                </div>
                <div class="box-body">
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($users as $user)
                            <tr class="{{ $user->trashed() ? 'bg-danger' : '' }}">
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td><span class="label label-info">{{ ucfirst($user->role) }}</span></td>
                                <td>
                                    @if($user->trashed())
                                        <span class="label label-danger">Deleted</span>
                                    @elseif($user->is_active)
                                        <span class="label label-success">Active</span>
                                    @else
                                        <span class="label label-warning">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->trashed())
                                        <form action="{{ route('user-management.users.restore', $user->id) }}" method="POST" style="display:inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-xs">Restore</button>
                                        </form>
                                        <form action="{{ route('user-management.users.force-delete', $user->id) }}" method="POST" style="display:inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Permanently delete?')">Delete Forever</button>
                                        </form>
                                    @else
                                        <a href="{{ route('user-management.users.edit', $user) }}" class="btn btn-warning btn-xs">Edit</a>
                                        <form action="{{ route('user-management.users.destroy', $user) }}" method="POST" style="display:inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                        <a href="{{ route('user-management.users.edit-permissions', $user) }}"
                                           class="btn btn-info btn-xs"
                                           title="Manage Permissions">
                                            <i class="fa fa-key"></i> Permissions
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
@endsection
