<aside class="left-sidebar">
    <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="./index.html" class="text-nowrap logo-img d-flex align-items-center">
                <img class="me-2" src="{{ asset('images/logo.png') }}" alt="Logo"
                    style="height: 50px; width: auto; object-fit: contain;" />
                RSUD Mardi Waluyo
            </a>
            <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                <i class="ti ti-x fs-6"></i>
            </div>
        </div>
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
            <ul id="sidebarnav">
                <li class="nav-small-cap">
                    <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
                    <span class="hide-menu">Main Features</span>
                </li>
                <x-sidelink label="Home" route="home" :activeRoutes="['home','diagnosis','catatan']"
                    icon="fa-solid fa-home" />
                <x-sidelink label="Tambah Aturan Klaim" route="icd" icon="fa-solid fa-book-medical" />
            </ul>
        </nav>
    </div>
</aside>