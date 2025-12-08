<header class="app-header">
    <nav class="navbar navbar-expand-lg navbar-light px-3 py-2"
        style="position: sticky; top: 0; z-index: 1030; background-color: #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">

        <div class="d-flex align-items-center justify-content-between w-100">
            <!-- Sidebar toggler for small screens -->
            <a class="nav-link d-block d-xl-none me-3 sidebartoggler" id="headerCollapse" href="javascript:void(0)">
                <i class="ti ti-menu-2"></i>
            </a>

            <!-- Page Title -->
            <h5 class="text-uppercase fw-bolder mb-0 text-truncate" style="letter-spacing: 2px;">
                {{ $title }}
            </h5>

            <!-- Profile visible on mobile -->
            <div class="d-block d-xl-none">
                <a class="nav-link p-0" href="javascript:void(0)" id="dropMobile" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <img src="{{ asset('images/profile/user-1.jpg') }}" alt="User" width="35" height="35"
                        class="rounded-circle">
                </a>

                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up py-3" aria-labelledby="dropMobile">
                    <div class="text-center px-4">
                        <img src="{{ asset('images/profile/user-1.jpg') }}" alt="User" width="60" height="60"
                            class="rounded-circle mb-2">
                        <h6 class="fw-bold mb-0">{{ $user->name }}</h6>
                        <small class="text-muted fst-italic d-block mb-3">{{ $user->username }}</small>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Desktop profile -->
        <div class="collapse navbar-collapse justify-content-end d-none d-xl-flex" id="navbarNav">
            <ul class="navbar-nav align-items-center flex-row">
                <li class="nav-item dropdown">
                    <a class="nav-link p-0" href="javascript:void(0)" id="dropDesktop" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <img src="{{ asset('images/profile/user-1.jpg') }}" alt="User" width="35" height="35"
                            class="rounded-circle">
                    </a>

                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up py-3"
                        aria-labelledby="dropDesktop">
                        <div class="text-center px-4">
                            <img src="{{ asset('images/profile/user-1.jpg') }}" alt="User" width="60" height="60"
                                class="rounded-circle mb-2">
                            <h6 class="fw-bold mb-0">{{ $user->name }}</h6>
                            <small class="text-muted fst-italic d-block mb-3">{{ $user->username }}</small>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger w-100">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
</header>