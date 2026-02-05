<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>PinjamAlat | {{ $title }}</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('sbadmin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('sbadmin2/css/sb-admin-2.min.css') }}" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-dark sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-tools"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Pinjam Alat</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="fas fa-fw fa-home"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            @if(session('pengguna')->role == 'admin')
            <!-- Heading -->
            <div class="sidebar-heading">
                Menu Admin
            </div>

            <li class="nav-item {{ $menuAdminUser ?? '' }}">
                <a class="nav-link" href="{{ route('user') }}">
                    <i class="fas fa-fw fa-user"></i>
                    <span>Pengguna</span></a>
            </li>

            <!-- Nav Item - Kategori -->
            <li class="nav-item {{ $menuAdminKategori ?? '' }}">
                <a class="nav-link" href="{{ route('kategori') }}">
                    <i class="fas fa-fw fa-tags"></i>
                    <span>Kategori</span></a>
            </li>

            <!-- Nav Item - Alat -->
            <li class="nav-item {{ $menuAdminAlat ?? '' }}">
                <a class="nav-link" href="{{ route('alat') }}">
                    <i class="fas fa-fw fa-tools"></i>
                    <span>Alat</span></a>
            </li>

            <!-- Nav Item - Peminjaman -->
            <li class="nav-item {{ $menuAdminPeminjaman ?? '' }}">
                <a class="nav-link" href="{{ route('peminjaman') }}">
                    <i class="fas fa-fw fa-hand-holding"></i>
                    <span>Peminjaman</span></a>
            </li>

            <!-- Nav Item - Pengembalian -->
            <li class="nav-item {{ $menuAdminPengembalian ?? '' }}">
                <a class="nav-link" href="{{ route('pengembalian') }}">
                    <i class="fas fa-fw fa-undo"></i>
                    <span>Pengembalian</span></a>
            </li>

            <!-- Nav Item - Log Aktivitas -->
            <li class="nav-item {{ $menuAdminLog ?? '' }}">
                <a class="nav-link" href="{{ route('logAktivitas') }}">
                    <i class="fas fa-fw fa-history"></i>
                    <span>Log Aktivitas</span></a>
            </li>
            @endif

            @if(session('pengguna')->role == 'petugas')
            <div class="sidebar-heading">
                Menu Petugas
            </div>
                <li class="nav-item {{ $menuAdminPeminjaman ?? '' }}">
                    <a class="nav-link" href="{{ route('pengajuan') }}">
                        <i class="fas fa-fw fa-list"></i>
                        <span>Daftar Pengajuan</span></a>
                </li>
                <li class="nav-item {{ $menuPetugasPengembalian ?? '' }}">
                    <a class="nav-link" href="{{ route('petugasPengembalian') }}">
                        <i class="fas fa-fw fa-clipboard-check"></i>
                        <span>Daftar Pengembalian</span></a>
                </li>
                <li class="nav-item {{ $menuAdminLaporan ?? '' }}">
                <a class="nav-link" href="{{ route('laporanPeminjaman') }}">
                    <i class="fas fa-fw fa-file-alt"></i>
                    <span>Laporan Peminjaman</span></a>
            </li>
            <li class="nav-item {{ $menuPetugasLaporan ?? '' }}">
                <a class="nav-link" href="{{ route('laporanPengembalian') }}">
                    <i class="fas fa-fw fa-file-alt"></i>
                    <span>Laporan Pengembalian</span></a>
            </li>
            @endif

            @if(session('pengguna')->role == 'peminjam')
            <div class="sidebar-heading">
                Menu Peminjam
            </div>
                <li class="nav-item {{ $menuAdminPeminjaman ?? '' }}">
                    <a class="nav-link" href="{{ route('alatPeminjam') }}">
                        <i class="fas fa-fw fa-list"></i>
                        <span>Daftar Alat</span></a>
                </li>
                <li class="nav-item {{ $menuPeminjamPeminjaman ?? '' }}">
                    <a class="nav-link" href="{{ route('pinjamCreate') }}">
                        <i class="fas fa-fw fa-paper-plane"></i>
                        <span>Pengajuan Alat</span></a>
                </li>
                <li class="nav-item {{ $menuPeminjamanRiwayat ?? '' }}">
                    <a class="nav-link" href="{{ route('riwayatPinjam') }}">
                        <i class="fas fa-fw fa-undo"></i>
                        <span>Pengembalian Alat</span></a>
                </li>
            @endif

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ session('pengguna')->nama ?? 'Guest' }}</span>
                                <img class="img-profile rounded-circle"
                                    src="{{ asset('sbadmin2/img/undraw_profile.svg') }}">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#">
                                    @php
                                        $role = session('pengguna')->role ?? 'Guest';
                                        $badgeClass = match($role) {
                                            'admin' => 'badge-danger',
                                            'petugas' => 'badge-warning',
                                            'peminjam' => 'badge-success',
                                            default => 'badge-secondary'
                                        };
                                    @endphp
                                    <div class="badge {{ $badgeClass }} justify-content-center d-flex">
                                        {{ ucfirst($role) }}
                                    </div>
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    @yield('content')

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2020</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="{{ route('logout') }}">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('sbadmin2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/js/sb-admin-2.min.js') }}"></script>

</body>

</html>