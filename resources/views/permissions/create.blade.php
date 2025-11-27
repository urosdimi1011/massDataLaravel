@extends('layout.layout')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <h1>
                Create New Permission
                <small>Add a new system permission</small>
            </h1>
            <ol class="breadcrumb">
                <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
                <li><a href="{{ route('user-management.users.index') }}">User Management</a></li>
                <li><a href="{{ route('user-management.permissions.index') }}">Permissions</a></li>
                <li class="active">Create</li>
            </ol>
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-md-6">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title">Permission Details</h3>
                        </div>
                        <!-- /.box-header -->
                        <!-- form start -->
                        <form role="form" method="POST" action="{{ route('user-management.permissions.store') }}">
                            @csrf
                            <div class="box-body">
                                <div class="form-group @error('name') has-error @enderror">
                                    <label for="name">Permission Name *</label>
                                    <input type="text"
                                           class="form-control"
                                           id="name"
                                           name="name"
                                           placeholder="Enter permission name (e.g., user_management)"
                                           value="{{ old('name') }}"
                                           required>
                                    @error('name')
                                    <span class="help-block">{{ $message }}</span>
                                    @enderror
                                    <small class="text-muted">
                                        Use lowercase letters and underscores only (e.g., import_orders, view_reports)
                                    </small>
                                </div>

                                <div class="form-group @error('description') has-error @enderror">
                                    <label for="description">Description</label>
                                    <textarea class="form-control"
                                              id="description"
                                              name="description"
                                              rows="3"
                                              placeholder="Enter permission description">{{ old('description') }}</textarea>
                                    @error('description')
                                    <span class="help-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <!-- /.box-body -->

                            <div class="box-footer">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Create Permission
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
                            <h3 class="box-title">About Permissions</h3>
                        </div>
                        <div class="box-body">
                            <p><strong>Permission Naming Convention:</strong></p>
                            <ul>
                                <li>Use lowercase letters only</li>
                                <li>Use underscores for spaces</li>
                                <li>Be descriptive but concise</li>
                            </ul>

                            <p><strong>Examples:</strong></p>
                            <ul>
                                <li><code>user_management</code></li>
                                <li><code>import_orders</code></li>
                                <li><code>view_reports</code></li>
                                <li><code>delete_records</code></li>
                            </ul>

                            <p class="text-warning">
                                <i class="fa fa-warning"></i>
                                <strong>Note:</strong> Permission names cannot be changed once created.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
@endsection
