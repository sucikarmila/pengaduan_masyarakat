<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pengaduan Masyarakat | @yield('title')</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

  <style>
    :root {
      --primary-coklat: #8B5E3C;
      --secondary-coklat: #A67B5B;
      --dark-coklat: #4A3621;
      --bg-light: #FDFCFB;
    }

    body {
      font-family: 'Poppins', sans-serif;
    }

    /* Styling Navbar Atas */
    .main-header {
      background-color: var(--dark-coklat) !important;
      border-bottom: none !important;
      padding: 0.5rem 1rem;
    }

    .navbar-nav .nav-link {
      color: #D7CCC8 !important;
      font-weight: 400;
      transition: 0.3s;
      padding: 0.5rem 1rem !important;
      border-radius: 5px;
    }

    .navbar-nav .nav-link:hover {
      color: #fff !important;
      background-color: rgba(255, 255, 255, 0.1);
    }

    .navbar-nav .nav-link.active {
      color: #fff !important;
      background-color: var(--primary-coklat) !important;
    }

    .brand-text-header {
      color: #fff !important;
      font-weight: bold;
      letter-spacing: 1px;
      margin-right: 20px;
      display: flex;
      align-items: center;
    }

    .btn-logout-nav {
      background-color: #B71C1C;
      color: #fff !important;
      border-radius: 5px;
      margin-left: 10px;
    }

    .btn-logout-nav:hover {
      background-color: #e53935 !important;
    }

    /* Penyesuaian agar konten tidak tertutup */
    .content-wrapper {
      background-color: var(--bg-light) !important;
      margin-left: 0 !important; /* Karena tidak ada sidebar */
    }

    /* Hilangkan margin-left pada header jika tanpa sidebar */
    body:not(.sidebar-mini) .main-header {
        margin-left: 0 !important;
    }
  </style>
</head>

<body class="hold-transition layout-top-nav"> <div class="wrapper">
    
    <nav class="main-header navbar navbar-expand-md navbar-dark">
  <div class="container-fluid">
    
    <a href="/dashboard" class="navbar-brand">
      <i class="fas fa-landmark mr-2"></i>
      <span class="brand-text font-weight-bold">PENMAS</span>
    </a>

    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarCollapse">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item">
          <a href="/dashboard" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-pie mr-1"></i> Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a href="/pengaduan" class="nav-link {{ request()->is('pengaduan*') ? 'active' : '' }}">
            <i class="fas fa-file-signature mr-1"></i> Laporan
          </a>
        </li>

        @if(auth()->user()->level == 'admin')
          <li class="nav-item">
            <a href="/data-petugas" class="nav-link {{ request()->is('data-petugas*') ? 'active' : '' }}">
              <i class="fas fa-user-shield mr-1"></i> Petugas
            </a>
          </li>
          <li class="nav-item">
            <a href="/laporan" class="nav-link {{ request()->is('laporan*') ? 'active' : '' }}">
              <i class="fas fa-receipt mr-1"></i> Cetak
            </a>
          </li>
        @endif
      </ul>

      <ul class="navbar-nav ml-auto">
        <li class="nav-item">
          <a class="nav-link btn-logout-nav px-3" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-power-off mr-1"></i> Keluar
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
          </form>
        </li>
      </ul>
    </div>
    
  </div>
</nav>

    <div class="content-wrapper">
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0 font-weight-bold">@yield('title')</h1>
            </div>
          </div>
        </div>
      </div>

      <div class="content">
        <div class="container-fluid">
          @yield('content')
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>

</html>