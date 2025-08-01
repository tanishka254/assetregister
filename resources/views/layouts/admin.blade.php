<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <!-- Responsive Meta -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- jQuery (required for Select2) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Optional Custom CSS -->
    <style>
        body {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>

    <!-- Admin Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <!-- <a class="navbar-brand fw-bold" href="#">Asset Register</a> -->
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Asset Register</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin" aria-controls="navbarAdmin" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarAdmin">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('vendor.registration') }}">Vendor Registration</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('purchase.processing') }}">Purchase Processing document</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('purchase.order') }}">Purchase Order</a>
                    </li>

                    
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('fixed.asset.register') }}">Fixed asset register</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('asset.code') }}">Asset Code</a>
                    </li>

                    

                    
                    <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="vendorDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        All Data
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="vendorDropdown">
                        <li><a class="dropdown-item" href="{{ route('vendors.index') }}">Vendor List</a></li>
                        <li><a class="dropdown-item" href="{{ route('asset_codes.index') }}">Asset Code List</a></li>
                        <li><a class="dropdown-item" href="{{ route('fixed_asset_register.index') }}">Fixed Asset Register List</a></li>
                        <li><a class="dropdown-item" href="{{ route('purchase-processing.index') }}">View Saved Documents</a></li>
                        <li><a class="dropdown-item" href="{{ route('purchase-order.index') }}">View Purchase Orders</a></li>
                    </ul>
                    </li>


                    

                </ul>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item" type="submit">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <div class="container mt-4">
        @yield('content')
    </div>

    

    <!-- Bootstrap 5 JS Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Optional Stack for Page-Specific Scripts -->
    @stack('scripts')

</body>
</html>
