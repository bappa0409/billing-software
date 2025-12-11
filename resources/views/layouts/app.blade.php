<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<!--begin::Head-->

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="BPDB">
    <meta name="author" content="BPDB">

    <title>@yield('title')</title>

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{asset('assets/images/favicon.png')}}" />

    @include('include.css')
    @stack('css')

</head>
<!--end::Head-->

<body>
    <!--wrapper-->
    <div class="wrapper">
        <!--start header wrapper-->
        <div class="header-wrapper">

            <!--begin::Header-->
            @include('include.header')
            <!--end::Header-->

            <!--navigation-->
            <div class="primary-menu">
                <nav class="navbar navbar-expand-lg align-items-center">
                    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar"
                        aria-labelledby="offcanvasNavbarLabel">
                        <div class="offcanvas-header border-bottom">
                            <div class="d-flex align-items-center">
                                <div class="">
                                    <img src="assets/images/logo-icon.png" class="logo-icon" alt="logo icon">
                                </div>
                                <div class="">
                                    <h4 class="logo-text">Utility Billing</h4>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                        </div>
                        
                        <div class="offcanvas-body">
                            <ul class="navbar-nav align-items-center flex-grow-1">
                                {{-- @dd($dynamicMenus) --}}
                                @foreach($dynamicMenus as $key => $menu)
                                    @php
                                        $hasSubmenus = isset($menu['submenus']) && count($menu['submenus']) > 0;
                                        $isMainActive = false;
                                        $activeSubKey = null;

                                        if ($hasSubmenus) {
                                            foreach ($menu['submenus'] as $subKey => $submenu) {
                                                $subRoute = trim($submenu['MOD_APP']);
                                                $isSubActive = Route::has($subRoute) && request()->routeIs($subRoute);
                                                if ($isSubActive) {
                                                    $isMainActive = true;
                                                    $activeSubKey = $subKey;
                                                    break;
                                                }
                                                // check 3rd level
                                                if (isset($submenu['submenus'])) {
                                                    foreach ($submenu['submenus'] as $subsubmenu) {
                                                        $subSubRoute = trim($subsubmenu['MOD_APP']);
                                                        if (Route::has($subSubRoute) && request()->routeIs($subSubRoute)) {
                                                            $isMainActive = true;
                                                            $activeSubKey = $subKey;
                                                            break 2;
                                                        }
                                                    }
                                                }
                                            }
                                        } else {
                                            $routeName = trim($menu['MOD_APP']);
                                            $isMainActive = Route::has($routeName) && request()->routeIs($routeName);
                                        }
                                    @endphp

                                    <li class="nav-item dropdown {{ $isMainActive ? 'active' : '' }}">
                                        <a class="nav-link dropdown-toggle dropdown-toggle-nocaret"
                                            href="{{ $hasSubmenus ? 'javascript:;' : (Route::has($menu['MOD_APP']) ? route($menu['MOD_APP']) : '#') }}"
                                            @if($hasSubmenus) data-bs-toggle="dropdown" @endif>
                                            <div class="menu-title d-flex align-items-center">{{ $menu['MOD_NAME'] }}</div>
                                            @if($hasSubmenus)
                                                <div class="ms-auto dropy-icon"><i class="bx bx-chevron-down"></i></div>
                                            @endif
                                        </a>

                                        @if($hasSubmenus)
                                            <ul class="dropdown-menu {{ $isMainActive ? 'show' : '' }}">
                                                @foreach($menu['submenus'] as $subKey => $submenu)
                                                    @php
                                                        $hasSubSubmenus = isset($submenu['submenus']) && count($submenu['submenus']) > 0;
                                                        $subRoute = trim($submenu['MOD_APP']);
                                                        $isSubActive = Route::has($subRoute) && request()->routeIs($subRoute);
                                                        $isSubExpanded = ($activeSubKey === $subKey);
                                                    @endphp

                                                    <li class="nav-item {{ $hasSubSubmenus ? 'dropend' : '' }} {{ $isSubActive ? 'active' : '' }}">
                                                        <a class="dropdown-item px-1 {{ $hasSubSubmenus ? 'dropdown-toggle dropdown-toggle-nocaret' : '' }}"
                                                            href="{{ $hasSubSubmenus ? 'javascript:;' : (Route::has($subRoute) ? route($subRoute) : '#') }}"
                                                            @if($hasSubSubmenus) data-bs-toggle="dropdown" @endif>
                                                            <i class="bx bx-radio-circle"></i> {{ $submenu['MOD_NAME'] }}
                                                        </a>

                                                        @if($hasSubSubmenus)
                                                            <ul class="dropdown-menu submenu {{ $isSubExpanded ? 'show' : '' }}">
                                                                @foreach($submenu['submenus'] as $subsubmenu)
                                                                    @php
                                                                        $subSubRoute = trim($subsubmenu['MOD_APP']);
                                                                        $isSubSubActive = Route::has($subSubRoute) && request()->routeIs($subSubRoute);
                                                                    @endphp
                                                                    <li>
                                                                        <a class="dropdown-item {{ $isSubSubActive ? 'active' : '' }}"
                                                                            href="{{ Route::has($subSubRoute) ? route($subSubRoute) : '#' }}">
                                                                            <i class="bx bx-radio-circle"></i> {{ $subsubmenu['MOD_NAME'] }}
                                                                        </a>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                    </div>
                </nav>
            </div>
            <!--end navigation-->
        </div>
        <!--end header wrapper-->
        <!--start page wrapper -->
        <div class="page-wrapper">
            <div class="page-content">
                @yield('content')
            </div>
        </div>
        <!--end page wrapper -->



        <!-- search modal -->
        <div class="modal" id="SearchModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-md-down">
                <div class="modal-content">
                    <div class="modal-header gap-2">
                        <div class="position-relative popup-search w-100">
                            <input class="form-control form-control-lg ps-5 border border-3 border-primary" type="search"
                                placeholder="Search">
                            <span
                                class="position-absolute top-50 search-show ms-3 translate-middle-y start-0 top-50 fs-4"><i
                                    class="bx bx-search"></i></span>
                        </div>
                        <button type="button" class="btn-close d-md-none" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="search-list">
                            <p class="mb-1">Html Templates</p>
                            <div class="list-group">
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action active align-items-center d-flex gap-2 py-1"><i
                                        class="bx bxl-angular fs-4"></i>Best Html Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class="bx bxl-vuejs fs-4"></i>Html5 Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class="bx bxl-magento fs-4"></i>Responsive Html5 Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class="bx bxl-shopify fs-4"></i>eCommerce Html Templates</a>
                            </div>
                            <p class="mb-1 mt-3">Web Designe Company</p>
                            <div class="list-group">
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class="bx bxl-windows fs-4"></i>Best Html Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class="bx bxl-dropbox fs-4"></i>Html5 Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class="bx bxl-opera fs-4"></i>Responsive Html5 Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class="bx bxl-wordpress fs-4"></i>eCommerce Html Templates</a>
                            </div>
                            <p class="mb-1 mt-3">Software Development</p>
                            <div class="list-group">
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class="bx bxl-mailchimp fs-4"></i>Best Html Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class="bx bxl-zoom fs-4"></i>Html5 Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class="bx bxl-sass fs-4"></i>Responsive Html5 Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class="bx bxl-vk fs-4"></i>eCommerce Html Templates</a>
                            </div>
                            <p class="mb-1 mt-3">Online Shoping Portals</p>
                            <div class="list-group">
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class="bx bxl-slack fs-4"></i>Best Html Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class="bx bxl-skype fs-4"></i>Html5 Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class="bx bxl-twitter fs-4"></i>Responsive Html5 Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class="bx bxl-vimeo fs-4"></i>eCommerce Html Templates</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end search modal -->



        <!--start overlay-->
        <div class="overlay toggle-icon"></div>
        <!--end overlay-->
        <!--Start Back To Top Button--> <a href="javaScript:;" class="back-to-top" style="display: none;"><i
                class="bx bxs-up-arrow-alt"></i></a>
        <!--End Back To Top Button-->
        <footer class="page-footer">
            <p class="mb-0">Copyright © 2023. All right reserved.</p>
        </footer>
    </div>
    <!--end wrapper-->

    @include('include.js')
    @stack('scripts')
    <script>
        const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                })
    </script>
</body>
</html>