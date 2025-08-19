<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Classic Roof India Pvt Ltd')</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/classicrooflogo.png') }}" type="image/png">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap-extended.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">


    <!-- Plugins CSS -->
    <link href="{{ asset('assets/plugins/vectormap/jquery-jvectormap-2.0.2.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <!-- Application CSS -->
    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/pace.min.css') }}" rel="stylesheet">

    <!-- Theme Style CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/dark-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/semi-dark.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-colors.css') }}">

    <!-- In layouts/structure.blade.php -->

    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <style>
        #loader {
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.9);
            z-index: 9999;
            display: flex;
            /* visible by default */
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(4px);
        }

        .loader-animation {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        /* Ring Animation */
        .ring {
            width: 70px;
            height: 70px;
            border: 6px solid transparent;
            border-top: 6px solid #3498db;
            border-right: 6px solid #3498db;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            box-shadow: 0 0 15px rgba(52, 152, 219, 0.5);
        }

        /* Loading text */
        .loader-animation span {
            font-family: Arial, sans-serif;
            font-size: 16px;
            font-weight: bold;
            color: #3498db;
            animation: pulse 1.5s ease-in-out infinite;
            letter-spacing: 1px;
        }

        /* Spin Animation */
        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Pulse Animation */
        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        /* Fade Out Effect */
        .fade-out {
            opacity: 0;
            transition: opacity 0.5s ease;
        }
    </style>

</head>

<body>

    <!-- Global Loader -->
    <div id="loader">
        <div class="loader-animation">
            <div class="ring"></div>
            <span>Loading...</span>
        </div>
    </div>



    <!--wrapper-->
    <div class="wrapper">
        <!--start header wrapper-->
        <div class="header-wrapper">
            <!--start header -->
            <header>
                <div class="topbar d-flex align-items-center">
                    <nav class="navbar navbar-expand gap-3">
                        <div class="topbar-logo-header d-none d-lg-flex">
                            <div style="text-align: center; padding: 10px;">
                                <img src="https://classicroofindia.com/assets/img/logo/logo-blue-dark.png"
                                    alt="Logo Icon" style="max-width: 13rem; height: 3rem; max-height: 80px;">
                            </div>
                        </div>
                        <div class="mobile-toggle-menu d-block d-lg-none" data-bs-toggle="offcanvas"
                            data-bs-target="#offcanvasNavbar">
                            <i class='bx bx-menu'></i>
                        </div>
                        <div class="top-menu ms-auto">
                            <ul class="navbar-nav align-items-center gap-1">
                                <li class="nav-item mobile-search-icon d-flex d-lg-none" data-bs-toggle="modal"
                                    data-bs-target="#SearchModal">
                                    <a class="nav-link" href="javascript:;"><i class='bx bx-search'></i></a>
                                </li>
                            </ul>
                        </div>
                        <div class="user-box dropdown px-3">
                            <a class="d-flex align-items-center nav-link dropdown-toggle gap-3 dropdown-toggle-nocaret"
                                href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="user-info">
                                    @if (Auth::check())
                                        <p class="user-name mb-0">{{ Auth::user()->name }}</p>
                                    @else
                                        <p class="user-name mb-0">--</p>
                                    @endif
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item d-flex align-items-center" href="javascript:;"><i
                                            class="bx bx-user fs-5"></i><span>Profile</span></a></li>
                                <li><a class="dropdown-item d-flex align-items-center" href="javascript:;"><i
                                            class="bx bx-cog fs-5"></i><span>Settings</span></a></li>
                                <li><a class="dropdown-item d-flex align-items-center" href="javascript:;"><i
                                            class="bx bx-home-circle fs-5"></i><span>Dashboard</span></a></li>
                                <li><a class="dropdown-item d-flex align-items-center" href="javascript:;"><i
                                            class="bx bx-dollar-circle fs-5"></i><span>Earnings</span></a></li>
                                <li><a class="dropdown-item d-flex align-items-center" href="javascript:;"><i
                                            class="bx bx-download fs-5"></i><span>Downloads</span></a></li>
                                <li>
                                    <div class="dropdown-divider mb-0"></div>
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item d-flex align-items-center">
                                            <i class="bx bx-log-out-circle"></i><span>Logout</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </nav>
                </div>
            </header>
            <!--end header -->

            <!--navigation-->
            <div class="primary-menu">
                <nav class="navbar navbar-expand-lg align-items-center">
                    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar"
                        aria-labelledby="offcanvasNavbarLabel">
                        <div class="offcanvas-header border-bottom">
                            <div class="d-flex align-items-center">
                                <div>
                                    <img src="{{ asset('assets/images/logo-icon.png') }}" class="logo-icon"
                                        alt="logo icon">
                                </div>
                                <div>
                                    <h4 class="logo-text">Classic Roof</h4>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                                aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body">
                            <ul class="navbar-nav align-items-center flex-grow-1">


                                <li class="ms-3 me-2">
                                    <a href="{{ route('home') }}" class="d-flex align-items-center text-dark me-3">
                                        <div class="parent-icon me-2"><i class='bx bx-home-alt'></i></div>
                                        <div class="menu-title">Dashboard</div>
                                    </a>
                                </li>






                                @can('add-plant')
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="javascript:;" id="inwardDropdown"
                                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <div class="parent-icon"><i class="bx bx-shape-square"></i></div>
                                            <div class="menu-title">Master</div>
                                        </a>
                                        <ul class="dropdown-menu">
                                            <!-- Plant Section -->
                                            <li class="nav-item dropend">
                                                <a class="dropdown-item dropdown-toggle dropdown-toggle-nocaret"
                                                    href="javascript:;" data-bs-toggle="dropdown">
                                                    <i class="lni lni-folder me-2"></i>Plant
                                                </a>
                                                <ul class="dropdown-menu dropdown-submenu">
                                                    @can('add-plant')
                                                        <li><a class="dropdown-item" href="{{ route('plant.create') }}"><i
                                                                    class="bx bx-plus-circle me-2"></i>Create</a></li>
                                                    @endcan
                                                    @can('show-plant')
                                                        <li><a class="dropdown-item" href="{{ route('plant.index') }}"><i
                                                                    class="bx bx-list-ul me-2"></i>Show</a></li>
                                                    @endcan
                                                </ul>
                                            </li>
                                            <!-- Line Section -->
                                            <li class="nav-item dropend">
                                                <a class="dropdown-item dropdown-toggle dropdown-toggle-nocaret"
                                                    href="javascript:;" data-bs-toggle="dropdown">
                                                    <i class="lni lni-folder me-2"></i>Line
                                                </a>
                                                <ul class="dropdown-menu dropdown-submenu">
                                                    @can('add-line')
                                                        <li><a class="dropdown-item" href="{{ route('line.create') }}"><i
                                                                    class="bx bx-plus-circle me-2"></i>Create</a></li>
                                                    @endcan
                                                    @can('show-line')
                                                        <li><a class="dropdown-item" href="{{ route('line.index') }}"><i
                                                                    class="bx bx-list-ul me-2"></i>Show</a></li>
                                                    @endcan
                                                </ul>
                                            </li>
                                            <!-- Client Section -->
                                            <li class="nav-item dropend">
                                                <a class="dropdown-item dropdown-toggle dropdown-toggle-nocaret"
                                                    href="javascript:;" data-bs-toggle="dropdown">
                                                    <i class="lni lni-folder me-2"></i>Client
                                                </a>
                                                <ul class="dropdown-menu dropdown-submenu">
                                                    @can('add-client')
                                                        <li><a class="dropdown-item" href="{{ route('client.create') }}"><i
                                                                    class="bx bx-plus-circle me-2"></i>Create</a></li>
                                                    @endcan
                                                    @can('show-client')
                                                        <li><a class="dropdown-item" href="{{ route('client.index') }}"><i
                                                                    class="bx bx-list-ul me-2"></i>Show</a></li>
                                                    @endcan
                                                </ul>
                                            </li>
                                            <!-- Manufacturer Section -->
                                            <li class="nav-item dropend">
                                                <a class="dropdown-item dropdown-toggle dropdown-toggle-nocaret"
                                                    href="javascript:;" data-bs-toggle="dropdown">
                                                    <i class="lni lni-folder me-2"></i>Manufacturer
                                                </a>
                                                <ul class="dropdown-menu dropdown-submenu">
                                                    @can('add-manufacturer')
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('manufacturer.create') }}"><i
                                                                    class="bx bx-plus-circle me-2"></i>Create</a></li>
                                                    @endcan
                                                    @can('show-manufacturer')
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('manufacturer.index') }}"><i
                                                                    class="bx bx-list-ul me-2"></i>Show</a></li>
                                                    @endcan
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>
                                @endcan

                                @can('show-user')
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="javascript:;" id="inwardDropdown"
                                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <div class="parent-icon"><i class="bx bx-user"></i></div>
                                            <div class="menu-title">Users</div>
                                        </a>
                                        <ul class="dropdown-menu" aria-labelledby="inwardDropdown">
                                            @can('show-users')
                                                <li><a class="dropdown-item" href="{{ route('users.index') }}"><i
                                                            class="bx bx-list-ul me-2"></i>Show</a></li>
                                            @endcan
                                        </ul>
                                    </li>
                                @endcan

                                @can('add-inward')
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="javascript:;" id="inwardDropdown"
                                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <div class="parent-icon"><i class="bx bx-import"></i></div>
                                            <div class="menu-title">Inward</div>
                                        </a>
                                        <ul class="dropdown-menu" aria-labelledby="inwardDropdown">
                                            @can('add-inward')
                                                <li><a class="dropdown-item" href="{{ route('inward.create') }}"><i
                                                            class="bx bx-plus-circle me-2"></i>Create</a></li>
                                            @endcan
                                            @can('show-inward')
                                                <li><a class="dropdown-item" href="{{ route('inward.index') }}"><i
                                                            class="bx bx-list-ul me-2"></i>Show</a></li>
                                            @endcan
                                        </ul>
                                    </li>
                                @endcan

                                @can('add-plan')


                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="javascript:;" id="planDropdown"
                                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <div class="parent-icon"><i class="bx bx-notepad"></i></div>
                                            <div class="menu-title">Plan</div>
                                        </a>
                                        <ul class="dropdown-menu" aria-labelledby="planDropdown">
                                            @can('add-plan')
                                                <li><a class="dropdown-item" href="{{ route('plans.create') }}"><i
                                                            class="bx bx-plus-circle me-2"></i>Create</a></li>
                                            @endcan
                                            @can('show-plan')
                                                <li><a class="dropdown-item" href="{{ route('plans.index') }}"><i
                                                            class="bx bx-list-ul me-2"></i>Show</a></li>
                                                <li><a class="dropdown-item"
                                                        href="{{ route('plans.indexStatus', ['pending']) }}"><i
                                                            class="fadeIn animated bx bx-loader-circle"></i> Pending</a></li>
                                                <li><a class="dropdown-item"
                                                        href="{{ route('plans.indexStatus', ['approved']) }}"><i
                                                            class="fadeIn animated bx bx-check-circle"></i> Approved</a></li>
                                                <li><a class="dropdown-item"
                                                        href="{{ route('plans.indexStatus', ['Under Production']) }}"><i
                                                            class="fadeIn animated bx bx-hourglass"></i> Under Production</a>
                                                </li>
                                                <li><a class="dropdown-item"
                                                        href="{{ route('plans.indexStatus', ['Completed']) }}"><i
                                                            class="fadeIn animated bx bx-check-circle"></i> Completed</a></li>
                                            @endcan
                                        </ul>
                                    </li>
                                @endcan

                                @can('show-dispatch')
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="javascript:;" id="dispatchDropdown"
                                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <div class="parent-icon"><i class="fas fa-truck"></i></div>
                                            <div class="menu-title">Dispatch</div>
                                        </a>
                                        <ul class="dropdown-menu" aria-labelledby="dispatchDropdown">
                                            <li><a class="dropdown-item" href="{{ route('dispatches.index') }}"><i
                                                        class="bx bx-list-ul me-2"></i>Dispatch Index</a></li>
                                        </ul>
                                    </li>
                                @endcan

                                @can('show-scrap')
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="javascript:;" id="planDropdown"
                                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <div class="parent-icon"><i class="bx bx-recycle"></i></div>
                                            <div class="menu-title">Scrap</div>
                                        </a>
                                        <ul class="dropdown-menu" aria-labelledby="planDropdown">
                                            <li><a class="dropdown-item" href="{{ route('scrap.index') }}"><i
                                                        class="bx bx-plus-circle me-2"></i>Scrap Index</a></li>
                                            <li><a class="dropdown-item" href="{{ route('scrap.Dispatchindex') }}"><i
                                                        class="bx bx-plus-circle me-2"></i>Dispatched Scrap Index</a></li>
                                        </ul>
                                    </li>
                                @endcan



                                @can('show-summary')
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="javascript:;" id="summaryDropdown"
                                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <div class="parent-icon"><i class="fas fa-file-alt"></i></div>
                                            <div class="menu-title">Summary</div>
                                        </a>
                                        <ul class="dropdown-menu">

                                            <li>
                                                <a class="dropdown-item" href="{{ route('plans.summary') }}">
                                                    <i class="bx bxs-report me-2"></i>Plan Summary
                                                </a>
                                            </li>

                                        </ul>
                                    </li>
                                @endcan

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
                <!-- Main Content -->
                <div class="content">
                    @yield('content')
                </div>
                <!-- End Main Content -->
            </div>
        </div>
        <!--end page wrapper -->

        <!-- search modal -->
        <div class="modal" id="SearchModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-md-down">
                <div class="modal-content">
                    <div class="modal-header gap-2">
                        <div class="position-relative popup-search w-100">
                            <input class="form-control form-control-lg ps-5 border border-3 border-primary"
                                type="search" placeholder="Search">
                            <span
                                class="position-absolute top-50 search-show ms-3 translate-middle-y start-0 top-50 fs-4"><i
                                    class='bx bx-search'></i></span>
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
                                        class='bx bxl-angular fs-4'></i>Best Html Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class='bx bxl-vuejs fs-4'></i>Html5 Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class='bx bxl-magento fs-4'></i>Responsive Html5 Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class='bx bxl-shopify fs-4'></i>eCommerce Html Templates</a>
                            </div>
                            <p class="mb-1 mt-3">Web Design Company</p>
                            <div class="list-group">
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class='bx bxl-windows fs-4'></i>Best Html Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class='bx bxl-dropbox fs-4'></i>Html5 Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class='bx bxl-opera fs-4'></i>Responsive Html5 Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class='bx bxl-wordpress fs-4'></i>eCommerce Html Templates</a>
                            </div>
                            <p class="mb-1 mt-3">Software Development</p>
                            <div class="list-group">
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class='bx bxl-mailchimp fs-4'></i>Best Html Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class='bx bxl-zoom fs-4'></i>Html5 Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class='bx bxl-sass fs-4'></i>Responsive Html5 Templates</a>
                                <a href="javascript:;"
                                    class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
                                        class='bx bxl-vk fs-4'></i>eCommerce Html Templates</a>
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
        <!--Start Back To Top Button-->
        <a href="javascript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
        <!--End Back To Top Button-->
        <footer class="page-footer">
            <p class="mb-0">Copyright © 2017 | goldSQUIRREL Studio</p>
        </footer>
    </div>
    <!--end wrapper-->

    <!--start switcher-->
    <div class="switcher-wrapper">
        <div class="switcher-btn"><i class='bx bx-cog bx-spin'></i></div>
        <div class="switcher-body">
            <div class="d-flex align-items-center">
                <h5 class="mb-0 text-uppercase">Theme Customizer</h5>
                <button type="button" class="btn-close ms-auto close-switcher" aria-label="Close"></button>
            </div>
            <hr>
            <h6 class="mb-0">Theme Styles</h6>
            <hr>
            <div class="d-flex align-items-center justify-content-between">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="lightmode" checked>
                    <label class="form-check-label" for="lightmode">Light</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="darkmode">
                    <label class="form-check-label" for="darkmode">Dark</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="semidark">
                    <label class="form-check-label" for="semidark">Semi Dark</label>
                </div>
            </div>
            <hr>
            <div class="form-check">
                <input class="form-check-input" type="radio" id="minimaltheme" name="flexRadioDefault">
                <label class="form-check-label" for="minimaltheme">Minimal Theme</label>
            </div>
            <hr>
            <h6 class="mb-0">Header Colors</h6>
            <hr>
            <div class="header-colors-indigators">
                <div class="row row-cols-auto g-3">
                    <div class="col">
                        <div class="indigator headercolor1" id="headercolor1"></div>
                    </div>
                    <div class="col">
                        <div class="indigator headercolor2" id="headercolor2"></div>
                    </div>
                    <div class="col">
                        <div class="indigator headercolor3" id="headercolor3"></div>
                    </div>
                    <div class="col">
                        <div class="indigator headercolor4" id="headercolor4"></div>
                    </div>
                    <div class="col">
                        <div class="indigator headercolor5" id="headercolor5"></div>
                    </div>
                    <div class="col">
                        <div class="indigator headercolor6" id="headercolor6"></div>
                    </div>
                    <div class="col">
                        <div class="indigator headercolor7" id="headercolor7"></div>
                    </div>
                    <div class="col">
                        <div class="indigator headercolor8" id="headercolor8"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end switcher-->

    <!-- JavaScript -->
    <script src="{{ asset('assets/js/pace.min.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/simplebar/js/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/plugins/vectormap/jquery-jvectormap-2.0.2.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/vectormap/jquery-jvectormap-world-mill-en.js') }}"></script>
    <script src="{{ asset('assets/plugins/chartjs/js/chart.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script src="{{ asset('assets/js/index3.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
    <script src="{{ asset('assets/js/scripts.js') }}"></script>


    <script>
        window.addEventListener("load", function() {
            setTimeout(function() {
                document.getElementById("loader").classList.add("fade-out");
                setTimeout(() => {
                    document.getElementById("loader").style.display = "none";
                }, 500);
            }, 500);
        });
    </script>





</body>

</html>
