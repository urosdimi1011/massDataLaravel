<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('import.index') }}" class="brand-link">
        <img src="{{ asset('img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
             style="opacity: .8">
        <span class="brand-text font-weight-light">Import System</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ Auth::user()->name }}</a>
                <small class="text-light">{{ ucfirst(Auth::user()->role) }}</small>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                @php
                    $hasUserManagement = auth()->user()->hasPermission('user-management');
                @endphp

                @if($hasUserManagement)
                    <li class="nav-item {{ request()->routeIs('user-management.*') ? 'menu-open' : '' }}">
                        <a href="{{ route('user-management.users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>User Management</p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('user-management.users.index') }}"
                                   class="nav-link {{ request()->routeIs('user-management.users.*') ? 'active' : '' }}">
                                    <i class="fas fa-user nav-icon"></i>
                                    <p>Users</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('user-management.permissions.index') }}"
                                   class="nav-link {{ request()->routeIs('user-management.permissions.*') ? 'active' : '' }}">
                                    <i class="fas fa-key nav-icon"></i>
                                    <p>Permissions</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif
                <!-- Data Import Tab - SAMO ako ima bar jednu import permisiju -->
                @php
                    $hasImportPermission = auth()->user()->hasPermission('import-orders') ||
                                         auth()->user()->hasPermission('import-inventory');
                @endphp

                @if($hasImportPermission)
                    <li class="nav-item">
                        <a href="{{ route('import.index') }}" class="nav-link {{ request()->routeIs('import.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-upload"></i>
                            <p>Data Import</p>
                        </a>
                    </li>
                @endif

                <!-- Import History - SVI ulogovani korisnici vide -->
                <li class="nav-item">
                    <a href="{{ route('imports-log.index') }}"
                       class="nav-link {{ request()->routeIs('imports-log.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-history"></i>
                        <p>Import History</p>
                    </a>
                </li>

                <!-- Imported Data Tab - SVI ulogovani korisnici vide -->
                <li class="nav-item {{ request()->routeIs('imported-data.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('imported-data.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-database"></i>
                        <p>
                            Imported Data
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <!-- Orders - ako postoji orders import -->
                        @if(config('imports.import_types.orders'))
                            <li class="nav-item">
                                <a href="{{ route('imported-data.orders') }}"
                                   class="nav-link {{ request()->routeIs('imported-data.orders') ? 'active' : '' }}">
                                    <i class="fas fa-file-invoice-dollar nav-icon"></i>
                                    <p>Orders</p>
                                </a>
                            </li>
                        @endif

                        <!-- Products/Inventory - ako postoji inventory import -->
                        @if(config('imports.import_types.inventory'))
                            <li class="nav-item">
                                <a href="{{ route('imported-data.inventory') }}"
                                   class="nav-link {{ request()->routeIs('imported-data.inventory') ? 'active' : '' }}">
                                    <i class="fas fa-cube nav-icon"></i>
                                    <p>Products</p>
                                </a>
                            </li>
                        @endif

                        <!-- Imported Files Section -->
                        <li class="nav-header" style="padding-left: 20px; color: #6c757d; font-size: 12px;">
                            <i class="fas fa-file-import"></i> IMPORTED FILES
                        </li>

                        <!-- File 1 Data -->
                        @if(config('imports.import_types.orders.files.file1'))
                            <li class="nav-item">
                                <a href="{{ route('imported-data.file', ['type' => 'orders', 'file' => 'file1']) }}"
                                   class="nav-link {{ request()->routeIs('imported-data.file') && request()->type == 'orders' && request()->file == 'file1' ? 'active' : '' }}">
                                    <i class="fas fa-file-excel nav-icon"></i>
                                    <p>Orders - File 1 Data</p>
                                </a>
                            </li>
                        @endif

                        <!-- File 2 Data -->
                        @if(config('imports.import_types.orders.files.file2'))
                            <li class="nav-item">
                                <a href="{{ route('imported-data.file', ['type' => 'orders', 'file' => 'file2']) }}"
                                   class="nav-link {{ request()->routeIs('imported-data.file') && request()->type == 'orders' && request()->file == 'file2' ? 'active' : '' }}">
                                    <i class="fas fa-file-excel nav-icon"></i>
                                    <p>Orders - File 2 Data</p>
                                </a>
                            </li>
                        @endif

                        <!-- Inventory Files -->
                        @if(config('imports.import_types.inventory.files.stock_file'))
                            <li class="nav-item">
                                <a href="{{ route('imported-data.file', ['type' => 'inventory', 'file' => 'stock_file']) }}"
                                   class="nav-link {{ request()->routeIs('imported-data.file') && request()->type == 'inventory' && request()->file == 'stock_file' ? 'active' : '' }}">
                                    <i class="fas fa-file-excel nav-icon"></i>
                                    <p>Inventory - Stock Data</p>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>

                <!-- Logout -->
                <li class="nav-item">
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link text-left" style="border: none; background: none; width: 100%;">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p class="d-inline">Logout</p>
                        </button>
                    </form>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
