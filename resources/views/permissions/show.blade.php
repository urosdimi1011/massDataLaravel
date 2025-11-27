@extends('layout.layout')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <h1>
                View Permission
                <small>Permission details and assigned users</small>
            </h1>
            <ol class="breadcrumb">
                <li><a href="{{ route('user-management.users.index') }}">User Management</a></li>
                <li><a href="{{ route('user-management.permissions.index') }}">Permissions</a></li>
                <li class="active">View</li>
            </ol>
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-md-4">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title">Permission Details</h3>
                            <div class="box-tools">
                                <a href="{{ route('user-management.permissions.edit', $permission) }}"
                                   class="btn btn-warning btn-xs">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                            </div>
                        </div>
                        <div class="box-body">
                            <dl>
                                <dt>ID:</dt>
                                <dd>{{ $permission->id }}</dd>

                                <dt>Name:</dt>
                                <dd>
                                    <span class="label label-primary">{{ $permission->name }}</span>
                                </dd>

                                <dt>Description:</dt>
                                <dd>{{ $permission->description ?? 'No description' }}</dd>

                                <dt>Created At:</dt>
                                <dd>{{ $permission->created_at->format('M j, Y g:i A') }}</dd>

                                <dt>Updated At:</dt>
                                <dd>{{ $permission->updated_at->format('M j, Y g:i A') }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="box box-info">
                        <div class="box-header with-border">
                            <h3 class="box-title">
                                Assigned Users ({{ $permission->users->count() }})
                            </h3>
                        </div>
                        <div class="box-body">
                            @if($permission->users->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Username</th>
                                            <th>Email</th>
                                            <th>Assigned At</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($permission->users as $user)
                                            <tr>
                                                <td>{{ $user->id }}</td>
                                                <td>
                                                    <a href="{{ route('user-management.users.edit', $user) }}">
                                                        {{ $user->name }}
                                                    </a>
                                                </td>
                                                <td>{{ $user->username }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>
{{--                                                    {{ $user->pivot->created_at->format('M j, Y') }}--}}
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center text-muted">
                                    <i class="fa fa-users fa-3x"></i>
                                    <h4>No users assigned</h4>
                                    <p>This permission is not assigned to any users.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
