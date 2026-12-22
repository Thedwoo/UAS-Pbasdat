<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Gudang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-light">

    <div class="container-fluid">
        <div class="row min-vh-100">

            <!-- SIDEBAR -->
            <div class="col-md-3 col-lg-2 bg-dark text-white p-3 d-flex flex-column justify-content-between">
                <div>
                    <h4 class="text-center text-white mb-4 py-2">
                        <i class="fas fa-warehouse text-primary"></i> GUDANG
                    </h4>
                    <hr class="border-secondary">

                    <ul class="nav nav-pills flex-column">
                        {{-- MENU TRANSAKSI --}}
                        <li class="nav-item mt-2 mb-1 px-3 text-uppercase small text-secondary fw-bold">Transaksi</li>
                        <li class="nav-item mb-1">
                            <a href="{{ url('/pengadaan') }}" class="nav-link {{ request()->is('pengadaan*') ? 'active bg-primary text-white' : 'text-light' }}">
                                <i class="fas fa-shopping-cart me-2"></i> Pengadaan (PO)
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ url('/penerimaan') }}" class="nav-link {{ request()->is('penerimaan*') ? 'active bg-primary text-white' : 'text-light' }}">
                                <i class="fas fa-boxes me-2"></i> Penerimaan Barang
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ url('/penjualan') }}" class="nav-link {{ request()->is('penjualan*') ? 'active bg-primary text-white' : 'text-light' }}">
                                <i class="fas fa-cash-register me-2"></i> Penjualan (Kasir)
                            </a>
                        </li>

                        {{-- MENU MASTER DATA --}}
                        <li class="nav-item mt-3 mb-1 px-3 text-uppercase small text-secondary fw-bold">Master Data</li>
                        <li class="nav-item mb-1">
                            <a href="{{ url('/barang') }}" class="nav-link {{ request()->is('barang*') ? 'active bg-primary text-white' : 'text-light' }}">
                                <i class="fas fa-box me-2"></i> Barang
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ url('/vendor') }}" class="nav-link {{ request()->is('vendor*') ? 'active bg-primary text-white' : 'text-light' }}">
                                <i class="fas fa-truck me-2"></i> Vendor
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ url('/satuan') }}" class="nav-link {{ request()->is('satuan*') ? 'active bg-primary text-white' : 'text-light' }}">
                                <i class="fas fa-balance-scale me-2"></i> Satuan
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ url('/margin') }}" class="nav-link {{ request()->is('margin*') ? 'active bg-primary text-white' : 'text-light' }}">
                                <i class="fas fa-percentage me-2"></i> Margin Penjualan
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ url('/user') }}" class="nav-link {{ request()->is('user*') ? 'active bg-primary text-white' : 'text-light' }}">
                                <i class="fas fa-users me-2"></i> User
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ url('/role') }}" class="nav-link {{ request()->is('role*') ? 'active bg-primary text-white' : 'text-light' }}">
                                <i class="fas fa-user-shield me-2"></i> Role
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <hr class="border-secondary">
                    <a href="{{ url('/logout') }}" class="nav-link text-danger px-3">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </div>
            </div>

            <!-- KONTEN UTAMA -->
            <div class="col-md-9 col-lg-10 p-0 d-flex flex-column">

                <nav class="navbar navbar-expand navbar-light bg-white border-bottom px-4 py-3 shadow-sm">
                    <span class="navbar-brand mb-0 h6 text-secondary">Sistem Pengelolaan Inventaris & Transaksi</span>
                    <div class="ms-auto">
                        <span class="fw-bold text-dark">
                            <i class="fas fa-user-circle me-1 text-primary"></i> {{ session('username', 'User') }}
                        </span>
                    </div>
                </nav>

                <div class="p-4 flex-grow-1">
                    @yield('content')
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
