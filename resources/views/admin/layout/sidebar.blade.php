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
                           <li class="nav-item">
                            @php
                                $userManagementActive = request()->routeIs('permission.*') 
                                    || request()->routeIs('roles.*') 
                                    || request()->routeIs('roles.Permission.*')
                                    || request()->routeIs('assign.roles.*');
                            @endphp

                            <a class="nav-link {{ $userManagementActive ? '' : 'collapsed' }}"
                            href="#"
                            data-bs-toggle="collapse"
                            data-bs-target="#elementsSubmenu"
                            aria-expanded="{{ $userManagementActive ? 'true' : 'false' }}">
                                <i class="bi bi-puzzle"></i>
                                <span>User Management</span>
                                <i class="bi bi-chevron-down ms-auto"></i>
                            </a>

                            <div class="collapse {{ $userManagementActive ? 'show' : '' }}" id="elementsSubmenu">
                                <ul class="nav nav-submenu">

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

                            {{-- <li class="nav-item">
                                <a class="nav-link" href="./help.html">
                                    <i class="bi bi-question-circle"></i>
                                    <span>Help & Support</span>
                                </a>
                            </li> --}}
                        </ul>
                    </nav>
                </div>
            </aside>