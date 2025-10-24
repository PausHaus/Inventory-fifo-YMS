@extends('layout.master')

@section('title', 'Laporan')

@section('content')
<div class="page-wrapper">
    <div class="page-content">
        
        <!-- Breadcrumb -->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="/dashboard"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Laporan</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- End Breadcrumb -->

        <h6 class="mb-0 text-uppercase">Menu Laporan</h6>
        <hr>

        <!-- Laporan Cards -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3">
            <div class="col">
                <div class="card radius-10 border-start border-0 border-3 border-info">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Laporan</p>
                                <h4 class="my-1 text-info">Barang Masuk</h4>
                                <p class="mb-0 font-13">Data barang yang masuk ke gudang</p>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto">
                                <i class='bx bx-download'></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('laporan.barang-masuk') }}" class="btn btn-info btn-sm">
                                <i class='bx bx-show'></i> Lihat Laporan
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card radius-10 border-start border-0 border-3 border-success">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Laporan</p>
                                <h4 class="my-1 text-success">Barang Keluar</h4>
                                <p class="mb-0 font-13">Data barang yang keluar dari gudang</p>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto">
                                <i class='bx bx-upload'></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('laporan.barang-keluar') }}" class="btn btn-success btn-sm">
                                <i class='bx bx-show'></i> Lihat Laporan
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card radius-10 border-start border-0 border-3 border-warning">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Laporan</p>
                                <h4 class="my-1 text-warning">Persediaan</h4>
                                <p class="mb-0 font-13">Laporan persediaan dengan metode FIFO</p>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-burning text-white ms-auto">
                                <i class='bx bx-package'></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('laporan.persediaan') }}" class="btn btn-warning btn-sm">
                                <i class='bx bx-show'></i> Lihat Laporan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Laporan Cards -->

        <!-- Informasi Sistem -->
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-lg-6">
                        <h5 class="card-title">
                            <i class='bx bx-chart-line me-1'></i>
                            Sistem Laporan Inventory FIFO
                        </h5>
                        <p class="card-text">Sistem laporan menggunakan metode <strong>FIFO (First In, First Out)</strong> untuk mengelola persediaan barang dengan akurat dan transparan.</p>
                        
                        <h6 class="mt-3">Fitur Laporan:</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class='bx bx-check-circle text-success me-2'></i>
                                <strong>Laporan Barang Masuk:</strong> Data lengkap barang masuk dengan supplier dan batch
                            </li>
                            <li class="mb-2">
                                <i class='bx bx-check-circle text-success me-2'></i>
                                <strong>Laporan Barang Keluar:</strong> Tracking barang keluar dengan informasi pelanggan
                            </li>
                            <li class="mb-2">
                                <i class='bx bx-check-circle text-success me-2'></i>
                                <strong>Laporan Persediaan:</strong> Nilai persediaan real-time berdasarkan FIFO
                            </li>
                        </ul>
                    </div>
                    <div class="col-12 col-lg-6">
                        <h6>Keunggulan Metode FIFO:</h6>
                        <div class="alert alert-light-info border-0 bg-light-info alert-dismissible">
                            <div class="text-info">
                                <i class='bx bx-info-circle fs-5'></i>
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-0 text-info">Informasi FIFO</h6>
                                <div class="text-info">
                                    Barang yang masuk pertama akan keluar terlebih dahulu, sehingga:
                                    <ul class="mt-2 mb-0">
                                        <li>Nilai persediaan lebih akurat</li>
                                        <li>Mengurangi risiko expired/rusak</li>
                                        <li>Pelaporan sesuai standar akuntansi</li>
                                        <li>Tracking batch yang detail</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3 mt-3">
                            <div class="text-center">
                                <h5 class="mb-0 text-primary">{{ \App\Models\BarangMasuk::count() }}</h5>
                                <small class="text-muted">Total Transaksi Masuk</small>
                            </div>
                            <div class="text-center">
                                <h5 class="mb-0 text-success">{{ \App\Models\BarangKeluar::count() }}</h5>
                                <small class="text-muted">Total Transaksi Keluar</small>
                            </div>
                            <div class="text-center">
                                <h5 class="mb-0 text-warning">{{ \App\Models\Barang::count() }}</h5>
                                <small class="text-muted">Total Item Barang</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Informasi Sistem -->

    </div>
</div>
@endsection