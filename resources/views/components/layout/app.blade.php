<x-head />

<body>
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">

        <div
            class="app-topstrip bg-dark text-white py-3 px-4 w-100 d-flex flex-column flex-lg-row align-items-center justify-content-between">
            <div
                class="d-flex align-items-center justify-content-center justify-content-lg-start flex-grow-1 mb-2 mb-lg-0">
                <a href="#" class="text-white text-decoration-none fs-5 fw-bold text-center text-lg-start"
                    style="letter-spacing: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    Clinical Decision Support System of Coding
                </a>
            </div>
        </div>

        <x-sidebar />

        <div class="body-wrapper d-flex flex-column" style="min-height: 100vh;">
            <x-header :user="$user" :title="$title" />
            <div class="body-wrapper-inner">
                <div class="container-fluid p-0">
                    {{ $slot }}
                </div>
            </div>
            <x-foot />
        </div>
    </div>
    <x-script />
</body>

</html>