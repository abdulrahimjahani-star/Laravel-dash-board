<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3">SB Admin <sup>2</sup></div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Interface Heading -->
    <div class="sidebar-heading">Interface</div>

    <!-- Components -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseComponents" aria-expanded="true">
            <i class="fas fa-fw fa-cog"></i>
            <span>Components</span>
        </a>
        <div id="collapseComponents" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Custom Components:</h6>
                <a class="collapse-item" href="{{ route('components.buttons') }}">Buttons</a>
                <a class="collapse-item" href="{{ route('components.cards') }}">Cards</a>
            </div>
        </div>
    </li>

    <!-- Utilities -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities" aria-expanded="true">
            <i class="fas fa-fw fa-wrench"></i>
            <span>Utilities</span>
        </a>
        <div id="collapseUtilities" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Custom Utilities:</h6>
                <a class="collapse-item" href="{{ route('utilities.color') }}">Colors</a>
                <a class="collapse-item" href="{{ route('utilities.border') }}">Borders</a>
                <a class="collapse-item" href="{{ route('utilities.animation') }}">Animations</a>
                <a class="collapse-item" href="{{ route('utilities.other') }}">Other</a>
            </div>
        </div>
    </li>

    <hr class="sidebar-divider">

    <!-- Addons Heading -->
    <div class="sidebar-heading">Addons</div>

    <!-- Pages -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('pages.404') }}">
            <i class="fas fa-fw fa-folder"></i>
            <span>404 Page</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('pages.blank') }}">
            <i class="fas fa-fw fa-folder"></i>
            <span>Blank Page</span>
        </a>
    </li>

    <!-- Charts -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('charts') }}">
            <i class="fas fa-fw fa-chart-area"></i>
            <span>Charts</span>
        </a>
    </li>

    <!-- Tables -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('tables') }}">
            <i class="fas fa-fw fa-table"></i>
            <span>Tables</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
