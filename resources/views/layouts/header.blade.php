<nav class="navbar navbar-expand-sm navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
        <!-- Navbar left -->
        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
                   href="{{ route('admin.dashboard') }}" style="font-weight: 500; font-size: 16px;">
                    Home
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.student.*') ? 'active' : '' }}" 
                   href="{{ route('admin.student.index') }}" style="font-weight: 500; font-size: 16px;">
                    Student Management
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" 
                   href="{{ route('admin.products.index') }}" style="font-weight: 500; font-size: 16px;">
                    Product Management
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" 
                   href="{{ route('admin.orders.index') }}" style="font-weight: 500; font-size: 16px;">
                    Order Management
                </a>
            </li>
        </ul>

        <!-- Navbar right -->
        <ul class="navbar-nav ms-auto">
            @auth
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" id="userDropdown" 
                       role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Xin chào, <span class="fw-bold">{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li>
                            <span class="dropdown-item-text fw-bold text-dark">Thông tin cá nhân</span>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route( 'admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger fw-bold">
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            @else
                <li class="nav-item">
                    <a class="nav-link btn btn-outline-light btn-sm px-3" 
                       href="{{ route('admin.login') }}">
                        Login
                    </a>
                </li>
            @endauth
        </ul>
    </div>
</nav>

<style>
.navbar-nav .nav-link {
    transition: all 0.3s;
}

.navbar-nav .nav-link:hover {
    color: #FFD700 !important; /* vàng nổi bật khi hover */
    background-color: rgba(255,255,255,0.1);
    border-radius: 5px;
}

.navbar-nav .active {
    color: #00FFFF !important; /* màu cyan cho link active */
    font-weight: 600;
}
</style>
