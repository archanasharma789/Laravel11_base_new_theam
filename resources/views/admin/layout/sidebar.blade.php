 <aside class="admin-sidebar" id="admin-sidebar">
    <div class="sidebar-content">
        <nav class="sidebar-nav">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{route('dashboard')}}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('view-user')}}">
                        <i class="bi bi-people"></i>
                        <span>Users</span>
                    </a>
                </li>

                {{-- Settings Parent --}}
            @php
                $settingsActive = request()->routeIs('view-policy') || request()->routeIs('view-banner');
            @endphp
            <li class="nav-item">
                <a class="nav-link {{ $settingsActive ? '' : 'collapsed' }}"
                data-bs-toggle="collapse"
                href="#settingsSubmenu"
                role="button"
                aria-expanded="{{ $settingsActive ? 'true' : 'false' }}"
                aria-controls="settingsSubmenu">
                    <i class="bi bi-gear"></i>
                    <span>Settings</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <div class="collapse {{ $settingsActive ? 'show' : '' }}" id="settingsSubmenu">

                    <ul class="nav flex-column ms-3">

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('view-policy') ? 'active' : '' }}"
                            href="{{ route('view-policy') }}">
                                <i class="bi bi-shield-check"></i>
                                <span>Policy</span>
                            </a>
                        </li>
                        <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('view-banner') ? 'active' : '' }}"
                                href="{{ route('view-banner') }}">
                                    <i class="bi bi-image"></i>
                                    <span>Banner</span>
                                </a>
                        </li>
                    </ul>
                </div>
            </li>
                @php
                    $userManagementActive =
                        request()->routeIs('permission.*') ||
                        request()->routeIs('roles.*') ||
                        request()->routeIs('roles.Permission.*') ||
                        request()->routeIs('assign.roles.*');
                @endphp
                <li class="nav-item">
                    <a class="nav-link {{ $userManagementActive ? '' : 'collapsed' }}"
                    data-bs-toggle="collapse"
                    href="#elementsSubmenu"
                    role="button"
                    aria-expanded="{{ $userManagementActive ? 'true' : 'false' }}"
                    aria-controls="elementsSubmenu">
                        <i class="bi bi-puzzle"></i>
                        <span>User Management</span>
                        <i class="bi bi-chevron-down ms-auto"></i>
                    </a>
                    <div class="collapse {{ $userManagementActive ? 'show' : '' }}"
                        id="elementsSubmenu">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('permission.view') ? 'active' : '' }}"
                                href="{{ route('permission.view') }}">
                                    <i class="bi bi-grid"></i>
                                    <span>Permission</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('roles.view') ? 'active' : '' }}"
                                href="{{ route('roles.view') }}">
                                    <i class="bi bi-grid"></i>
                                    <span>Role</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('roles.Permission.view') ? 'active' : '' }}"
                                href="{{ route('roles.Permission.view') }}">
                                    <i class="bi bi-grid"></i>
                                    <span>Role Permission</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('assign.roles.view') ? 'active' : '' }}"
                                href="{{ route('assign.roles.view') }}">
                                    <i class="bi bi-grid"></i>
                                    <span>Assign Role</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </nav>
    </div>
</aside>