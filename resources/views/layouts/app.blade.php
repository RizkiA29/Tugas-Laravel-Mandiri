<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sistem Kepegawaian</title>

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

    <!-- Font Awesome -->
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        rel="stylesheet"
    />

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap"
        rel="stylesheet"
    />

    <!-- MDB -->
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css"
        rel="stylesheet"
    />

    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>

</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm">
  <div class="container">

    <!-- Logo -->
    <a class="navbar-brand me-2" href="#">
      <img
        src="https://cdn-icons-png.flaticon.com/512/639/639365.png"
        height="24"
        alt="Logo"
        loading="lazy"
        style="margin-top: -3px;"
      />
      <strong class="ms-2">Sistem Kepegawaian</strong>
    </a>

    <!-- Toggle -->
    <button
      data-mdb-collapse-init
      class="navbar-toggler"
      type="button"
      data-mdb-target="#navbarMenu"
      aria-controls="navbarMenu"
      aria-expanded="false"
      aria-label="Toggle navigation"
    >
      <i class="fas fa-bars"></i>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse" id="navbarMenu">

      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        {{-- Unified Data Master dropdown visible to all --}}
        <li class="nav-item dropdown">
            <a
              data-mdb-dropdown-init
              class="nav-link dropdown-toggle"
              href="#"
              id="menuMaster"
              role="button"
              data-mdb-toggle="dropdown"
              aria-expanded="false"
            >
              Data Master
            </a>
            <ul class="dropdown-menu" aria-labelledby="menuMaster">
              @if (Auth::check() && Auth::user()->role == 'admin')
                <li><a class="dropdown-item" href="{{ route('admin.employees.index') }}">Data Pegawai</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.positions.index') }}">Data Jabatan</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.departments.index') }}">Data Departemen</a></li>
              @else
                <li><span class="dropdown-item text-muted">Data Pegawai (admin)</span></li>
                <li><span class="dropdown-item text-muted">Data Jabatan (admin)</span></li>
                <li><span class="dropdown-item text-muted">Data Departemen (admin)</span></li>
              @endif
            </ul>
        </li>

        {{-- ADMIN --}}
        @if (Auth::check() && Auth::user()->role == 'admin')

            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.reports.index') }}">Laporan</a>
            </li>

        {{-- STAFF --}}
        @elseif (Auth::check() && Auth::user()->role == 'staff')

            <li class="nav-item">
                <a class="nav-link" href="{{ route('staff.attendance.index') }}">Presensi</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('staff.leave.index') }}">Pengajuan Cuti</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('staff.profile') }}">Profil</a>
            </li>

        {{-- GUEST --}}
        @else
            <!-- other guest menu items (kept minimal) -->
        @endif

      </ul>

      <!-- Right Button -->
      <div class="d-flex align-items-center">
        @if (Auth::check())
            <div class="dropdown">
              <a
                class="btn btn-link dropdown-toggle d-flex align-items-center"
                href="#"
                id="userMenu"
                role="button"
                data-mdb-toggle="dropdown"
                aria-expanded="false"
              >
                <img
                  src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D8ABC&color=fff"
                  class="rounded-circle"
                  height="30"
                  alt="Avatar"
                  loading="lazy"
                />
                <span class="ms-2">{{ Auth::user()->name }}</span>
              </a>

              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                @if(Auth::user()->role === 'staff')
                  <li><a class="dropdown-item" href="{{ route('staff.profile') }}">Profil</a></li>
                @endif
                <li>
                  <form id="logout-form" method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="dropdown-item" onclick="return confirm('Anda yakin ingin logout?')">
                      Logout
                    </button>
                  </form>
                </li>
              </ul>
            </div>
        @else
            <a href="{{ route('login') }}" class="btn btn-link px-3 me-2">
                Login
            </a>
            <a href="{{ route('register') }}" class="btn btn-primary me-3">
                Sign Up
            </a>
        @endif
      </div>

    </div>
  </div>
</nav>
<!-- /Navbar -->

@yield('content')

<!-- Script -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@stack('script')

</body>
</html>
