@extends('layout.layout')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <h1>
                Manage Permissions - {{ $user->name }}
                <small>Assign custom permissions to user</small>
            </h1>
        </section>

        <section class="content">
            <div class="row">
                <div class="col-md-8">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title">User Permissions</h3>
                        </div>
                        <form method="POST" action="{{ route('user-management.users.update-permissions', $user) }}">
                            @csrf
                            @method('PUT')

                            <div class="box-body">
                                <div class="alert alert-info">
                                    <h4><i class="icon fa fa-info"></i> Information</h4>
                                    <p>User role: <strong>{{ ucfirst($user->role) }}</strong></p>
                                    <p>Custom permissions will be added to the user's role-based permissions.</p>
                                </div>

                                <h4>Available Permissions</h4>
                                @foreach($allPermissions as $permissionKey => $permissionName)
                                    <div class="form-group">
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox"
                                                       name="permissions[]"
                                                       value="{{ $permissionName->id  }}"
                                                    {{ in_array($permissionName->id, $userPermissions) ? 'checked' : '' }}>
                                                <strong>{{ $permissionName->name }}</strong>
                                                <br>
                                                <small class="text-muted">Key: {{ $permissionName->id }}</small>
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="box-footer">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Update Permissions
                                </button>
                                <a href="{{ route('user-management.users.index') }}" class="btn btn-default">
                                    Back to Users
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="box box-info">
                        <div class="box-header with-border">
                            <h3 class="box-title">User Information</h3>
                        </div>
                        <div class="box-body">
                            <div class="text-center">
                                <img src="{{ asset('img/user2-160x160.jpg') }}"
                                     class="img-circle"
                                     alt="User Image"
                                     style="width: 80px; height: 80px;">
                            </div>

                            <ul class="list-group list-group-unbordered mt-3">
                                <li class="list-group-item">
                                    <b>Name</b>
                                    <span class="pull-right">{{ $user->name }}</span>
                                </li>
                                <li class="list-group-item">
                                    <b>Username</b>
                                    <span class="pull-right">{{ $user->username }}</span>
                                </li>
                                <li class="list-group-item">
                                    <b>Role</b>
                                    <span class="pull-right">
                                    <span class="label label-info">{{ ucfirst($user->role) }}</span>
                                </span>
                                </li>
                                <li class="list-group-item">
                                    <b>Custom Permissions</b>
                                    <span class="pull-right">{{ count($userPermissions) }}</span>
                                </li>
                            </ul>

                            <hr>

                            <h5>Current Effective Permissions:</h5>
                            @php
                                $effectivePermissions = $user->getAllPermissionsAttribute();
                            @endphp

                            @if(count($effectivePermissions) > 0)
                                <ul class="list-unstyled">
                                    @foreach($effectivePermissions as $permission)
                                        @if(isset($allPermissions[$permission]))
                                            <li>
                                                <i class="fa fa-check text-success"></i>
                                                {{ $allPermissions[$permission] }}
                                                @if(in_array($permission, $userPermissions))
                                                    <span class="label label-warning btn-xs">Custom</span>
                                                @else
                                                    <span class="label label-info btn-xs">Role</span>
                                                @endif
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-muted">No permissions assigned</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
