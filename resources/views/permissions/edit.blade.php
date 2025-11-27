@extends('layout.layout')


@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <h1>
                Edit Permission
                <small>Modify permission details</small>
            </h1>
            <ol class="breadcrumb">
                <li><a href="{{ route('user-management.users.index') }}">User Management</a></li>
                <li><a href="{{ route('user-management.permissions.index') }}">Permissions</a></li>
                <li class="active">Edit</li>
            </ol>
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-md-6">
                    <div class="box box-warning">
                        <div class="box-header with-border">
                            <h3 class="box-title">Edit Permission: {{ $permission->name }}</h3>
                        </div>
                        <!-- /.box-header -->
                        <!-- form start -->
                        <form role="form" method="POST" action="{{ route('user-management.permissions.update', $permission) }}">
                            @csrf
                            @method('PUT')
                            <div class="box-body">
                                <div class="form-group @error('name') has-error @enderror">
                                    <label for="name">Permission Name *</label>
                                    <input type="text"
                                           class="form-control"
                                           id="name"
                                           name="name"
                                           placeholder="Enter permission name"
                                           value="{{ old('name', $permission->name) }}"
                                           required
                                        {{ $permission->users_count > 0 ? 'readonly' : '' }}>
                                    @error('name')
                                    <span class="help-block">{{ $message }}</span>
                                    @enderror
                                    @if($permission->users_count > 0)
                                        <small class="text-warning">
                                            <i class="fa fa-warning"></i>
                                            Cannot change name because this permission is assigned to {{ $permission->users_count }} user(s).
                                        </small>
                                    @endif
                                </div>
                            </div>
                            <!-- /.box-body -->

                            <div class="box-footer">
                                <button type="submit" class="btn btn-warning">
                                    <i class="fa fa-save"></i> Update Permission
                                </button>
                                <a href="{{ route('user-management.permissions.index') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-left"></i> Back to List
                                </a>
                            </div>
                        </form>
                    </div>
                    <!-- /.box -->
                </div>

                <div class="col-md-6">
                    <div class="box box-info">
                        <div class="box-header with-border">
                            <h3 class="box-title">Permission Information</h3>
                        </div>
                        <div class="box-body">
                            <dl>
                                <dt>Created At:</dt>
                                <dd>{{ $permission->created_at->format('M j, Y g:i A') }}</dd>

                                <dt>Updated At:</dt>
                                <dd>{{ $permission->updated_at->format('M j, Y g:i A') }}</dd>

                                <dt>Assigned Users:</dt>
                                <dd>
                                    <span class="badge bg-blue">{{ $permission->users_count }}</span> user(s)
                                    @if($permission->users_count > 0)
                                        <a href="{{ route('user-management.permissions.show', $permission) }}" class="btn btn-xs btn-info">
                                            View Users
                                        </a>
                                    @endif
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
@endsection
