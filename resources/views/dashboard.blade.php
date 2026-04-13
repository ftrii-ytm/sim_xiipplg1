<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-white bg-white">
    <div class="container">
        <span class="navbar-brand">Hotel Management</span>

        <div class="d-flex align-items-center">
            <span class="text-white me-3">
                {{ Auth::user()->name }} ({{ Auth::user()->role }})
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3 class="mb-4">Dashboard Admin</h3>

    <div class="row g-3">

        <!-- DATA KAMAR -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">Data Kamar</h5>
                    <p class="card-text">Kelola data kamar hotel</p>
                    <a href="{{ url('/datakamar') }}" class="btn btn-primary btn-sm">
                        Kelola Kamar
                    </a>
                </div>
            </div>
        </div>

        <!-- RESERVASI -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">Reservasi</h5>
                    <p class="card-text">Lihat dan kelola reservasi</p>
                    <a href="{{ url('/reservasi') }}" class="btn btn-primary btn-sm">
                        Data Reservasi
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
