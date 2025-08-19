<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Dashboard | Seed LIMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="<?php echo e(asset('assets/logo/favicon.ico')); ?>">
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <?php echo $__env->yieldContent('styles'); ?> 

    <style>
        body {
            background-color: #f4f7f6;
        }
        .top-navbar {
            position: fixed;
            top: 0;
            left: 230px; /* Same as sidebar width */
            right: 0;
            background-color: #13B881;
            border-bottom: 1px solid #e0e0e0;
            z-index: 1030;
            height: 60px;
            transition: left 0.3s;
        }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 230px;
            background: #13b83842;
            z-index: 1040;
            transition: all 0.3s;
        }
        .sidebar .sidebar-header {
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #13B881;
        }
        .sidebar .logo-img { max-width: 60%; height: auto; }
        .sidebar .nav-link { color: #000; font-weight: 600; }
        /* .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #495057; color: #ffdf7e; } */
        .sidebar .submenu { padding-left: 1rem; }
        .sidebar .submenu .nav-link { font-size: 0.9rem; padding-left: 2.5rem; }

        .main-content {
            margin-left: 230px;
            margin-top: 60px; /* Space for top navbar */
            padding: 2rem;
            transition: margin-left 0.3s;
        }

        /* Styles for Toggled Sidebar */
        body.sidebar-toggled .sidebar {
            left: -230px; /* Hide sidebar */
        }
        body.sidebar-toggled .main-content {
            margin-left: 0;
        }
        body.sidebar-toggled .top-navbar {
            left: 0;
        }
        /* Submenu styles */
        .submenu {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: hidden;
            overflow-y: auto;
            white-space: nowrap;
            height: 450px;          /* fixed height */
            max-width: 100%;
            align-items: flex-start;
            padding-bottom: 0.5rem;

            scrollbar-width: thin;                 /* Firefox */
            scrollbar-color: #888 transparent;     /* Firefox */
        }

        /* Chrome, Edge, Safari */
        .submenu::-webkit-scrollbar {
            height: 6px;   /* thickness of scrollbar */
        }
        .submenu::-webkit-scrollbar-track {
            background: transparent;  /* track background */
        }
        .submenu::-webkit-scrollbar-thumb {
            background: #888;         /* scrollbar color */
            border-radius: 4px;       /* rounded edges */
        }
        .submenu::-webkit-scrollbar-thumb:hover {
            background: #555;         /* darker on hover */
        }

        .li-width{
            width: 225px;
        }
        .nav-pills .nav-link.active, .nav-pills .show>.nav-link {
            color: var(--bs-nav-pills-link-active-color);
            background-color: #13b881;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar d-flex flex-column">
        <div class="sidebar-header">
            <img src="<?php echo e(asset('assets/logo/nobg-logo.png')); ?>" class="logo-img" alt="Logo">
        </div>
        <ul class="nav nav-pills flex-column mb-auto mt-2">
            <li class="li-width"><a href="#" class="nav-link"><i class="fa fa-home me-2"></i>Home</a></li>
            <li class="li-width">
                <a href="#mastersSubmenu" data-bs-toggle="collapse" class="nav-link <?php echo e(request()->routeIs('lab-masters.*') ? 'active' : ''); ?>">
                    <i class="fa fa-flask me-2"></i>Masters
                </a>
                <ul class="collapse nav flex-column submenu <?php echo e(request()->routeIs('lab-masters.*') ? 'show' : ''); ?>" id="mastersSubmenu">
                    <li><a href="<?php echo e(route('lab-masters.index')); ?>" class="nav-link">
                        <i class="fa-solid fa-vial-virus me-2"></i> Lab Master</a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('year-masters.index')); ?>" class="nav-link <?php echo e(request()->routeIs('year-masters.*') ? 'active' : ''); ?>">
                         <i class="fa fa-calendar me-2"></i> Year Master 
                        </a>
                        <!-- <i class="fa fa-calendar me-2"></i> -->
                    </li>
                    <li>
                        <a href="<?php echo e(route('crop-masters.index')); ?>" class="nav-link <?php echo e(request()->routeIs('crop-masters.*') ? 'active' : ''); ?>">
                          <i class="fa-solid fa-seedling me-2"></i> Crop Master
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('customer-masters.index')); ?>" class="nav-link <?php echo e(request()->routeIs('customer-masters.*') ? 'active' : ''); ?>">
                          <i class="fa-solid fa-users me-2"></i> Customer Master
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link">
                            <i class="fa-solid fa-file me-2"></i> Personnel Master
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link">
                            <i class="fa fa-calendar me-2"></i> Role Title Master
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link">
                            <i class="fa fa-calendar me-2"></i> Activity Master
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link">
                        <i class="fa fa-calendar me-2"></i> RNR Master
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link">
                            <i class="fa fa-calendar me-2"></i> Test Master
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link">
                            <i class="fa fa-calendar me-2"></i> Test Method Master
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link">
                            <i class="fa fa-calendar me-2"></i> SLOC Master
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link">
                         <i class="fa fa-calendar me-2"></i> Box Master
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link">
                            <i class="fa fa-calendar me-2"></i> Location Master
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link">
                            <i class="fa fa-calendar me-2"></i> Section Master
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link">
                            <i class="fa fa-calendar me-2"></i> Equipment Master
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link">
                            <i class="fa fa-calendar me-2"></i> Format Number Master
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link">
                            <i class="fa fa-calendar me-2"></i> Series Sequence Master
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link">
                            <i class="fa fa-calendar me-2"></i> Rate Master
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-link">
                            <i class="fa fa-calendar me-2"></i> Document Repository Master
                        </a>
                    </li>
                </ul>
            </li>
            <li class="li-width"><a href="#" class="nav-link"><i class="fa fa-chart-bar me-2"></i>Reports</a></li>
            <li class="li-width"><a href="<?php echo e(route('logout')); ?>" class="nav-link"><i class="fa fa-sign-out-alt me-2"></i>Logout</a></li>
        </ul>
    </nav>

    <!-- Top Navbar -->
    <nav class="top-navbar d-flex justify-content-between align-items-center px-3">
        <!-- Left Side: Toggle Button & Search -->
        <div class="d-flex align-items-center">
            <button class="btn btn-light me-3" id="sidebarToggle"><i class="fa fa-bars"></i></button>
            <form class="d-none d-md-flex">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="fa fa-search"></i></span>
                    <input type="text" class="form-control border-0 bg-light" placeholder="Search...">
                </div>
            </form>
        </div>
        <!-- Right Side: Icons & User Profile -->
        <div class="d-flex align-items-center">
            <a href="#" class="btn btn-light rounded-circle me-2"><i class="fa fa-bell"></i></a>
            <a href="#" class="btn btn-light rounded-circle me-3"><i class="fa fa-cog"></i></a>
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                    <img src="<?php echo e(asset('assets/images/demouser.jpeg')); ?>" class="rounded-circle" alt="User" width="40" height="40">
                    <div class="d-none d-md-block ms-2">
                        <div class="fw-bold"><?php echo e(Auth::user()->user_name ?? 'Admin User'); ?></div>
                        <small class="text-muted">Super admin</small>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><a class="dropdown-item" href="#">Profile</a></li>
                    <li><a class="dropdown-item" href="#">Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('logout')); ?>">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <div class="main-content">
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <!-- Bootstrap 5 JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // JavaScript to toggle the sidebar
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.body.classList.toggle('sidebar-toggled');
        });
    </script>    
    <?php echo $__env->yieldPushContent('scripts'); ?> 

</body>
</html>
<?php /**PATH D:\codebase\vnr-lims\resources\views/dashboard.blade.php ENDPATH**/ ?>