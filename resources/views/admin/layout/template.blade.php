<!DOCTYPE html>
<html lang="en">
@include('admin.layout.header')
<body data-page="users" class="user-management">
    <div class="admin-app">
        <div class="admin-wrapper" id="admin-wrapper">
            <!-- Header -->
            @include('admin.layout.menubar')
            <!-- Sidebar -->
            @include('admin.layout.sidebar')
            <!-- Sidebar Backdrop (mobile overlay) -->
            <div class="sidebar-backdrop" aria-hidden="true"></div>
            <main class="admin-main">
                <div class="container-fluid p-4 p-lg-5">
                    <div x-data="userTable">
                        @include('admin.layout.flash_message')
                        @yield('contents')
                    </div>
                </div>
            </main>
            @include('admin.layout.footer')
        </div> 
    </div>
</body>
</html>
