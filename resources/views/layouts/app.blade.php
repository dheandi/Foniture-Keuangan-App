<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Keuangan</title>

    {{-- Bootstrap 5 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @yield('style')
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            📘 Sistem Keuangan
        </a>

        {{-- Button toggle mobile --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Menu Items --}}
        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

    {{-- DASHBOARD --}}
    <li class="nav-item">
        <a class="nav-link {{ request()->is('dashboard') ? 'active fw-bold' : '' }}"
           href="{{ route('dashboard') }}">
            Dashboard
        </a>
    </li>


    <li class="nav-item">
        <a class="nav-link {{ request()->is('products') ? 'active fw-bold' : '' }}"
           href="{{ route('products.index') }}">
            Data Barang
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ request()->is('transactions') ? 'active fw-bold' : '' }}"
           href="{{ route('transactions.index') }}">
           Transaksi Barang
        </a>
    </li>



    {{-- LAPORAN --}}
    <li class="nav-item">
        <a class="nav-link {{ request()->is('laporan') ? 'active fw-bold' : '' }}"
           href="{{ route('laporan.index') }}">
            Laporan
        </a>
    </li>

    {{-- LOGOUT --}}
    @auth
    <li class="nav-item">
        <form action="{{ route('logout') }}" method="POST" class="d-flex">
            @csrf
            <button type="submit" class="nav-link d-flex align-items-center" style="background: none; border: none; color: rgba(255,255,255,.55); cursor: pointer;">
                <i class="bi bi-box-arrow-right me-1"></i>
            </button>
        </form>
    </li>
    @endauth
</ul>


        </div>

    </div>
</nav>

<div class="container">
    @yield('content')
</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.querySelectorAll('form[action="{{ route('logout') }}"]').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // stop submit dulu
            Swal.fire({
                title: 'Konfirmasi Logout',
                text: "Apakah kamu yakin ingin logout?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Logout!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // baru submit kalau yakin
                }
            });
        });
    });
</script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

@stack('scripts')

</body>



</html>
