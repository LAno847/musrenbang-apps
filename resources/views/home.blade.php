<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Musrenbang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Musrenbang</a>
            <div class="navbar-nav ms-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Dashboard</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-success">
                            <h5>Selamat datang, {{ Auth::user()->name }}!</h5>
                            <p class="mb-0">
                                @if(Auth::user()->hasRole('admin'))
                                    Anda login sebagai <strong>Administrator</strong> dengan email: {{ Auth::user()->email }}
                                @else
                                    Anda login sebagai <strong>User</strong> dengan NIK: {{ Auth::user()->nik }}
                                @endif
                            </p>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card bg-info text-white">
                                    <div class="card-body">
                                        <h5>Role Anda</h5>
                                        <p class="mb-0">
                                            @if(Auth::user()->roles->count() > 0)
                                                {{ Auth::user()->roles->pluck('name')->join(', ') }}
                                            @else
                                                User Biasa
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="card bg-success text-white">
                                    <div class="card-body">
                                        <h5>Status Login</h5>
                                        <p class="mb-0">Berhasil Login</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="card bg-warning text-white">
                                    <div class="card-body">
                                        <h5>Waktu Login</h5>
                                        <p class="mb-0">{{ now()->format('d/m/Y H:i:s') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        @if(Auth::user()->hasRole('admin'))
                        <div class="mt-4">
                            <h5>Menu Admin</h5>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="fas fa-users fa-2x mb-2"></i>
                                            <h6>Kelola User</h6>
                                            <a href="#" class="btn btn-primary btn-sm">Akses</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="fas fa-list fa-2x mb-2"></i>
                                            <h6>Kelola Kategori</h6>
                                            <a href="#" class="btn btn-primary btn-sm">Akses</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="fas fa-map fa-2x mb-2"></i>
                                            <h6>Kelola Wilayah</h6>
                                            <a href="#" class="btn btn-primary btn-sm">Akses</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="fas fa-clipboard-list fa-2x mb-2"></i>
                                            <h6>Kelola Usulan</h6>
                                            <a href="#" class="btn btn-primary btn-sm">Akses</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="mt-4">
                            <h5>Menu User</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="fas fa-plus fa-2x mb-2"></i>
                                            <h6>Buat Usulan</h6>
                                            <a href="#" class="btn btn-success btn-sm">Buat Usulan</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="fas fa-eye fa-2x mb-2"></i>
                                            <h6>Lihat Usulan Saya</h6>
                                            <a href="#" class="btn btn-info btn-sm">Lihat Usulan</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>
</body>
</html>