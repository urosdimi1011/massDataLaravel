@extends('layout.layout')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <h1>
                Edit User
                <small>Update user information</small>
            </h1>
            <ol class="breadcrumb">
                <li><a href="{{ route('user-management.users.index') }}">Users</a></li>
                <li class="active">Edit User</li>
            </ol>
        </section>

        <section class="content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h4><i class="icon fa fa-check"></i> Success!</h4>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h4><i class="icon fa fa-ban"></i> Error!</h4>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">
                <div class="col-md-8">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title">Edit User: {{ $user->name }}</h3>
                            <div class="box-tools">
                                <a href="{{ route('user-management.users.index') }}" class="btn btn-default btn-sm">
                                    <i class="fa fa-arrow-left"></i> Back to Users
                                </a>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('user-management.users.update', $user) }}">
                            @csrf
                            @method('PUT')

                            <div class="box-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">Full Name *</label>
                                            <input type="text"
                                                   class="form-control"
                                                   id="name"
                                                   name="name"
                                                   value="{{ old('name', $user->name) }}"
                                                   required
                                                   placeholder="Enter full name">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="username">Username *</label>
                                            <input type="text"
                                                   class="form-control"
                                                   id="username"
                                                   name="username"
                                                   value="{{ old('username', $user->username) }}"
                                                   required
                                                   placeholder="Enter username">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email">Email Address *</label>
                                            <input type="email"
                                                   class="form-control"
                                                   id="email"
                                                   name="email"
                                                   value="{{ old('email', $user->email) }}"
                                                   required
                                                   placeholder="Enter email address">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="role">Role *</label>
                                            <select class="form-control" id="role" name="role" required>
                                                <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                                                <option value="manager" {{ old('role', $user->role) == 'manager' ? 'selected' : '' }}>Manager</option>
                                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrator</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox"
                                                   name="is_active"
                                                   value="1"
                                                {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                                            User is active
                                        </label>
                                    </div>
                                    <small class="text-muted">Inactive users cannot log in to the system.</small>
                                </div>

                                <hr>

                                <div class="form-group">
                                    <label for="password">Change Password</label>
                                    <input type="password"
                                           class="form-control"
                                           id="password"
                                           name="password"
                                           placeholder="Leave blank to keep current password">
                                    <small class="text-muted">Minimum 8 characters. Leave empty if you don't want to change the password.</small>
                                </div>

                                <div class="form-group">
                                    <label for="password_confirmation">Confirm New Password</label>
                                    <input type="password"
                                           class="form-control"
                                           id="password_confirmation"
                                           name="password_confirmation"
                                           placeholder="Confirm new password">
                                </div>
                            </div>

                            <div class="box-footer">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Update User
                                </button>
                                <a href="{{ route('user-management.users.index') }}" class="btn btn-default">
                                    <i class="fa fa-times"></i> Cancel
                                </a>

                                @if(auth()->user()->id !== $user->id && !$user->trashed())
                                    <button type="button"
                                            class="btn btn-danger pull-right"
                                            data-toggle="modal"
                                            data-target="#deleteModal">
                                        <i class="fa fa-trash"></i> Delete User
                                    </button>
                                @endif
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
                                     class="img-circle img-responsive"
                                     alt="User Image"
                                     style="width: 100px; height: 100px; margin-bottom: 15px;">
                            </div>

                            <ul class="list-group list-group-unbordered">
                                <li class="list-group-item">
                                    <b>User ID</b>
                                    <span class="pull-right">#{{ $user->id }}</span>
                                </li>
                                <li class="list-group-item">
                                    <b>Username</b>
                                    <span class="pull-right">{{ $user->username }}</span>
                                </li>
                                <li class="list-group-item">
                                    <b>Status</b>
                                    <span class="pull-right">
                                    @if($user->trashed())
                                            <span class="label label-danger">Deleted</span>
                                        @elseif($user->is_active)
                                            <span class="label label-success">Active</span>
                                        @else
                                            <span class="label label-warning">Inactive</span>
                                        @endif
                                </span>
                                </li>
                                <li class="list-group-item">
                                    <b>Last Login</b>
                                    <span class="pull-right">
                                    @if($user->last_login_at)
                                            {{ $user->last_login_at->format('M j, Y H:i') }}
                                        @else
                                            <span class="text-muted">Never</span>
                                        @endif
                                </span>
                                </li>
                                <li class="list-group-item">
                                    <b>Created</b>
                                    <span class="pull-right">{{ $user->created_at->format('M j, Y') }}</span>
                                </li>
                                <li class="list-group-item">
                                    <b>Last Updated</b>
                                    <span class="pull-right">{{ $user->updated_at->format('M j, Y') }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    @if(auth()->user()->id === $user->id)
                        <div class="alert alert-warning">
                            <h4><i class="icon fa fa-warning"></i> Note</h4>
                            You are currently editing your own profile. Changes will affect your account immediately.
                        </div>
                    @endif
                </div>
            </div>
        </section>
    </div>

    <!-- Delete Confirmation Modal -->
    @if(auth()->user()->id !== $user->id && !$user->trashed())
        <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <h4 class="modal-title">Confirm Delete</h4>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete user <strong>{{ $user->name }}</strong>?</p>
                        <p class="text-warning">
                            <i class="fa fa-warning"></i>
                            This action cannot be undone. The user will be moved to trash and can be restored later.
                        </p>
                    </div>
                    <div class="modal-footer">
                        <form action="{{ route('user-management.users.destroy', $user) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">Delete User</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').fadeOut('slow');
            }, 5000);

            // Password confirmation validation
            $('#password, #password_confirmation').on('keyup', function() {
                var password = $('#password').val();
                var confirmPassword = $('#password_confirmation').val();

                if (password !== confirmPassword && confirmPassword !== '') {
                    $('#password_confirmation').addClass('is-invalid');
                } else {
                    $('#password_confirmation').removeClass('is-invalid');
                }
            });
        });
    </script>

    <style>
        .list-group-unbordered .list-group-item {
            border-left: 0;
            border-right: 0;
            border-radius: 0;
            padding: 10px 0;
        }
        .is-invalid {
            border-color: #dc3545;
        }
    </style>
@endsection
