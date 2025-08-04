<ul class="navbar-nav bg-gradient-dark sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon rotate-n-15">
            <img src="{{asset('images/logo.png')}}" width="50px" height="50px" alt="">
        </div>
        <div class="sidebar-brand-text tw-text-xs">{{config('app.name')}}</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item @yield('dashboard')">
        <a class="nav-link" href="{{route('dashboard')}}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>
    <li class="nav-item @yield('adminuser')">
        <a class="nav-link" href="{{route('adminuser.index')}}">
            <i class="fas fa-fw fa-users"></i>
            <span>AdminUsers</span></a>
    </li>
    <li class="nav-item @yield('user')">
        <a class="nav-link" href="{{route('user.index')}}">
            <i class="fas fa-fw fa-users"></i>
            <span>Users</span></a>
    </li>




    <li class="nav-item @yield('station')">
        <a class="nav-link" href="{{route('station.index')}}">
            <i class="fas fa-fw fa-subway"></i>
            <span>Station</span></a>
    </li>

    <li class="nav-item @yield('route')">
        <a class="nav-link" href="{{route('route.index')}}">
            <i class="fas fa-fw fa-route"></i>
            <span>Route</span></a>
    </li>




    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
