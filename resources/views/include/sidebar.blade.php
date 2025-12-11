@php
    $currentUrl = url()->current();
@endphp

<nav id="sidebar" class="sidebar js-sidebar">
    <div class="sidebar-content js-simplebar">
        <a class="sidebar-brand" href="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <div class="d-flex justify-content-center">
                <img src="{{asset('assets/img/logo.jpg')}}" alt="Logo" class="img-fluid w-100 rounded" style="max-height: 80px;">
            </div>
        </a>

        {{-- <ul class="sidebar-nav">
            @foreach($dynamicMenus as $key => $menu)
                @php
                    $hasSub = isset($menu['submenus']) && count($menu['submenus']) > 0;
                    $isSubActive = false;

                    if ($hasSub) {
                        foreach ($menu['submenus'] as $submenu) {
                            $routeName = trim($submenu['MOD_APP']);
                            if (Route::has($routeName) && request()->routeIs($routeName)) {
                                $isSubActive = true;
                                break;
                            }
                        }
                    }

                    $routeName = trim($menu['MOD_APP']);
                    $isMenuActive = !$hasSub && Route::has($routeName) && request()->routeIs($routeName);
                @endphp

                <li class="sidebar-item {{ $isSubActive || $isMenuActive  ? 'active' : '' }}">
                    <a class="sidebar-link {{ $hasSub && !$isSubActive ? 'collapsed' : '' }}"
                        @if($hasSub)
                            data-bs-toggle="collapse"
                            data-bs-target="#{{ $key }}"
                            role="button"
                            aria-expanded="{{ $isSubActive ? 'true' : 'false' }}"
                        @else
                            href="{{ Route::has($routeName) ? route($routeName) : '#' }}"
                        @endif
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="feather feather-check-circle align-middle">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <span class="align-middle">{{ $menu['MOD_NAME'] }}</span>
                    </a>

                    @if($hasSub)
                        <ul id="{{ $key }}" class="sidebar-dropdown list-unstyled collapse {{ $isSubActive ? 'show' : '' }}" data-bs-parent="#sidebar">
                            @foreach($menu['submenus'] as $submenu)
                                @php
                                    $subRoute = trim($submenu['MOD_APP']);
                                @endphp

                                @if(Route::has($subRoute))
                                    <li class="sidebar-item {{ request()->routeIs($subRoute) ? 'active' : '' }}">
                                        <a class="sidebar-link" href="{{ route($subRoute) }}">{{ $submenu['MOD_NAME'] }}
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul> --}}

        {{-- <ul class="sidebar-nav">
            @foreach($dynamicMenus as $key => $menu)
                @php
                    $routeName = trim($menu['MOD_APP']);
                    $isMainActive = Route::has($routeName) && request()->routeIs($routeName);
                    $hasSubmenus = isset($menu['submenus']) && count($menu['submenus']) > 0;

                    $isSubActive = false;

                    if ($hasSubmenus) {
                        foreach ($menu['submenus'] as $submenu) {
                            $routeName = trim($submenu['MOD_APP']);
                            if (Route::has($routeName) && request()->routeIs($routeName)) {
                                $isSubActive = true;
                                break;
                            }
                        }
                    }
                    $isMenuActive = !$hasSubmenus && Route::has($routeName) && request()->routeIs($routeName);
                @endphp

                <li class="sidebar-item {{ $isSubActive || $isMenuActive  ? 'active' : '' }}">
                    <a class="sidebar-link {{ $hasSubmenus && !$isSubActive ? 'collapsed' : '' }}"
                    @if($hasSubmenus)
                        data-bs-toggle="collapse"
                        data-bs-target="#main-{{ $key }}"
                        role="button"
                        aria-expanded="{{ $isSubActive ? 'true' : 'false' }}"
                    @else
                        href="{{ Route::has($routeName) ? route($routeName) : '#' }}"
                    @endif>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="feather feather-check-circle align-middle">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <span class="align-middle">{{ $menu['MOD_NAME'] }}</span>
                    </a>
                    

                    @if($hasSubmenus)
                        <ul id="main-{{ $key }}" class="sidebar-dropdown list-unstyled collapse {{ $isSubActive ? 'show' : '' }}" data-bs-parent="#sidebar">
                            @foreach($menu['submenus'] as $subKey => $submenu)
                                @php
                                    $subRoute = trim($submenu['MOD_APP']);
                                    $isSubActive = Route::has($subRoute) && request()->routeIs($subRoute);
                                    $hasSubSubmenus = isset($submenu['submenus']) && count($submenu['submenus']) > 0;
                                @endphp

                                <li class="sidebar-item {{ $isSubActive ? 'active' : '' }}">
                                    <a class="sidebar-link {{ $hasSubSubmenus ? 'collapsed' : '' }}"
                                    @if($hasSubSubmenus)
                                        data-bs-toggle="collapse"
                                        data-bs-target="#sub-{{ $key }}-{{ $subKey }}"
                                        role="button"
                                        aria-expanded="{{ $isSubActive ? 'true' : 'false' }}"
                                    @else
                                        href="{{ Route::has($subRoute) ? route($subRoute) : '#' }}"
                                    @endif>
                                        {{ $submenu['MOD_NAME'] }}
                                    </a>

                                    @if($hasSubSubmenus)
                                        <ul id="sub-{{ $key }}-{{ $subKey }}" class="sidebar-dropdown list-unstyled collapse">
                                            @foreach($submenu['submenus'] as $subsubmenu)
                                                @php
                                                    $subSubRoute = trim($subsubmenu['MOD_APP']);
                                                    $isSubSubActive = Route::has($subSubRoute) && request()->routeIs($subSubRoute);
                                                @endphp
                                                <li class="sidebar-item {{ $isSubSubActive ? 'active' : '' }}">
                                                    <a class="sidebar-link level3"
                                                    href="{{ Route::has($subSubRoute) ? route($subSubRoute) : '#' }}">
                                                        {{ $subsubmenu['MOD_NAME'] }}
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
        </ul> --}}
        <ul class="sidebar-nav">
            @foreach($dynamicMenus as $key => $menu)
                @php
                    $hasSubmenus = isset($menu['submenus']) && count($menu['submenus']) > 0;
                    $isMainActive = false;
                    $activeSubKey = null;

                    if ($hasSubmenus) {
                        foreach ($menu['submenus'] as $subKey => $submenu) {
                            $subRoute = trim($submenu['MOD_APP']);
                            $isSubActive = Route::has($subRoute) && request()->routeIs($subRoute);

                            // Check if 2nd level submenu is active
                            if ($isSubActive) {
                                $isMainActive = true;
                                $activeSubKey = $subKey;
                                break;
                            }

                            // Check if any 3rd level submenu is active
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

                <li class="sidebar-item {{ $isMainActive ? 'active' : '' }}">
                    <a class="sidebar-link {{ $hasSubmenus && !$isMainActive ? 'collapsed' : '' }}"
                        @if($hasSubmenus)
                            data-bs-toggle="collapse"
                            data-bs-target="#main-{{ $key }}"
                            role="button"
                            aria-expanded="{{ $isMainActive ? 'true' : 'false' }}"
                        @else
                            href="{{ Route::has($routeName) ? route($routeName) : '#' }}"
                        @endif>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="feather feather-check-circle align-middle">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <span class="align-middle">{{ $menu['MOD_NAME'] }}</span>
                    </a>

                    @if($hasSubmenus)
                        <ul id="main-{{ $key }}" class="sidebar-dropdown list-unstyled collapse {{ $isMainActive ? 'show' : '' }}" data-bs-parent="#sidebar">
                            @foreach($menu['submenus'] as $subKey => $submenu)
                                @php
                                    $hasSubSubmenus = isset($submenu['submenus']) && count($submenu['submenus']) > 0;
                                    $subRoute = trim($submenu['MOD_APP']);
                                    $isSubActive = Route::has($subRoute) && request()->routeIs($subRoute);
                                    $isSubExpanded = ($activeSubKey === $subKey);  // expand this submenu if active or parent of active 3rd level
                                @endphp

                                <li class="sidebar-item {{ $isSubActive ? 'active' : '' }}">
                                    <a class="sidebar-link {{ $hasSubSubmenus && !$isSubExpanded ? 'collapsed' : '' }}"
                                        @if($hasSubSubmenus)
                                            data-bs-toggle="collapse"
                                            data-bs-target="#sub-{{ $key }}-{{ $subKey }}"
                                            role="button"
                                            aria-expanded="{{ $isSubExpanded ? 'true' : 'false' }}"
                                        @else
                                            href="{{ Route::has($subRoute) ? route($subRoute) : '#' }}"
                                        @endif>
                                        {{ $submenu['MOD_NAME'] }}
                                    </a>

                                    @if($hasSubSubmenus)
                                        <ul id="sub-{{ $key }}-{{ $subKey }}" class="sidebar-dropdown list-unstyled collapse {{ $isSubExpanded ? 'show' : '' }}">
                                            @foreach($submenu['submenus'] as $subsubmenu)
                                                @php
                                                    $subSubRoute = trim($subsubmenu['MOD_APP']);
                                                    $isSubSubActive = Route::has($subSubRoute) && request()->routeIs($subSubRoute);
                                                @endphp

                                                <li class="sidebar-item {{ $isSubSubActive ? 'active' : '' }}">
                                                    <a class="sidebar-link level3"
                                                        href="{{ Route::has($subSubRoute) ? route($subSubRoute) : '#' }}">
                                                        {{ $subsubmenu['MOD_NAME'] }}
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


        {{-- <ul class="sidebar-nav">
            @foreach($dynamicMenus as $key => $menu)
                @php
                    $mainRoute = trim($menu['MOD_APP']);
                    $hasSubmenus = !empty($menu['submenus']);
                    $isMainActive = Route::has($mainRoute) && request()->routeIs($mainRoute);

                    $isSubActive = false;
                    if ($hasSubmenus) {
                        foreach ($menu['submenus'] as $submenu) {
                            $subRoute = trim($submenu['MOD_APP']);
                            if (Route::has($subRoute) && request()->routeIs($subRoute)) {
                                $isSubActive = true;
                                break;
                            }

                            if (!empty($submenu['submenus'])) {
                                foreach ($submenu['submenus'] as $subsubmenu) {
                                    $subSubRoute = trim($subsubmenu['MOD_APP']);
                                    if (Route::has($subSubRoute) && request()->routeIs($subSubRoute)) {
                                        $isSubActive = true;
                                        break 2;
                                    }
                                }
                            }
                        }
                    }

                    $isMenuActive = !$hasSubmenus && $isMainActive;
                @endphp

                <li class="sidebar-item {{ $isSubActive || $isMenuActive ? 'active' : '' }}">
                    <a class="sidebar-link {{ $hasSubmenus && !$isSubActive ? 'collapsed' : '' }}"
                        @if($hasSubmenus)
                            data-bs-toggle="collapse"
                            data-bs-target="#main-{{ $key }}"
                            role="button"
                            aria-expanded="{{ $isSubActive ? 'true' : 'false' }}"
                        @else
                            href="{{ Route::has($mainRoute) ? route($mainRoute) : '#' }}"
                        @endif>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="feather feather-check-circle align-middle">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <span class="align-middle">{{ $menu['MOD_NAME'] }}</span>
                    </a>

                    @if($hasSubmenus)
                        <ul id="main-{{ $key }}" class="sidebar-dropdown list-unstyled collapse {{ $isSubActive ? 'show' : '' }}" data-bs-parent="#sidebar">
                            @foreach($menu['submenus'] as $subKey => $submenu)
                                @php
                                    $subRoute = trim($submenu['MOD_APP']);
                                    $hasSubSubmenus = !empty($submenu['submenus']);

                                    $isSubMenuActive = false;
                                    if (Route::has($subRoute) && request()->routeIs($subRoute)) {
                                        $isSubMenuActive = true;
                                    } elseif ($hasSubSubmenus) {
                                        foreach ($submenu['submenus'] as $subsubmenu) {
                                            $subSubRouteCheck = trim($subsubmenu['MOD_APP']);
                                            if (Route::has($subSubRouteCheck) && request()->routeIs($subSubRouteCheck)) {
                                                $isSubMenuActive = true;
                                                break;
                                            }
                                        }
                                    }
                                @endphp

                                <li class="sidebar-item {{ $isSubMenuActive ? 'active' : '' }}">
                                    <a class="sidebar-link {{ $hasSubSubmenus ? 'collapsed' : '' }}"
                                        @if($hasSubSubmenus)
                                            data-bs-toggle="collapse"
                                            data-bs-target="#sub-{{ $key }}-{{ $subKey }}"
                                            role="button"
                                            aria-expanded="{{ $isSubMenuActive ? 'true' : 'false' }}"
                                        @else
                                            href="{{ Route::has($subRoute) ? route($subRoute) : '#' }}"
                                        @endif>
                                        {{ $submenu['MOD_NAME'] }}
                                    </a>

                                    @if($hasSubSubmenus)
                                        <ul id="sub-{{ $key }}-{{ $subKey }}" class="sidebar-dropdown list-unstyled collapse {{ $isSubMenuActive ? 'show' : '' }}">
                                            @foreach($submenu['submenus'] as $subSubKey => $subsubmenu)
                                                @php
                                                    $subSubRoute = trim($subsubmenu['MOD_APP']);
                                                    $isSubSubActive = Route::has($subSubRoute) && request()->routeIs($subSubRoute);
                                                @endphp
                                                <li class="sidebar-item {{ $isSubSubActive ? 'active' : '' }}">
                                                    <a class="sidebar-link level3 {{ $isSubSubActive ? 'active' : '' }}"
                                                        href="{{ Route::has($subSubRoute) ? route($subSubRoute) : '#' }}">
                                                        {{ $subsubmenu['MOD_NAME'] }}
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
        </ul> --}}




        <div class="sidebar-cta">
            <div class="sidebar-cta-content">
                <div class="d-grid">
                    <a href="{{ route('logout') }}" class="btn btn-primary" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="align-middle me-1" data-feather="log-out"></i>Log out
                        <form action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>







