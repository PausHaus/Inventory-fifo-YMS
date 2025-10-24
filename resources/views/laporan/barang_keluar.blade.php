@extends('layout.master')

@section('title', 'Laporan Barang Keluar')

@section('content')
<div class="page-wrapper">
    <div class="page-content">
        
        <!-- Breadcrumb -->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="/dashboard"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('laporan.index') }}">Laporan</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Barang Keluar</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- End Breadcrumb -->

        <h6 class="mb-0 text-uppercase">Laporan Barang Keluar</h6>
        <hr>

        <!-- Filter Card -->
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Filter Laporan</h6>
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai') }}">
                    </div>
                    <div class="col-md-4">
                        <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="form-control" value="{{ request('tanggal_selesai') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class='bx bx-filter'></i> Filter
                            </button>
                            <button type="submit" name="cetak" value="1" class="btn btn-success">
                                <i class='bx bx-printer'></i> Cetak PDF
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Table Card -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal Keluar</th>
                                <th>Kode Keluar</th>
                                <th>Barang</th>
                                <th>Pelanggan</th>
                                <th>Keterangan</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($barangKeluar as $bk)
                                @foreach($bk->detailBarangKeluars as $detail)
                                <tr>
                                    <td>{{ $loop->parent->iteration }}.{{ $loop->iteration }}</td>
                                    <td>{{ date('d/m/Y', strtotime($bk->tanggal_keluar)) }}</td>
                                    <td>{{ $bk->kode_barang_keluar }}</td>
                                    <td>{{ $detail->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ $bk->pelanggan->nama ?? '-' }}</td>
                                    <td>{{ $detail->keterangan ?? ($bk->keterangan ?? '-') }}</td>
                                    <td>{{ number_format($detail->jumlah, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="8" class="text-end">Total Jumlah Keluar:</th>
                                <th>{{ number_format($barangKeluar->flatMap->detailBarangKeluars->sum('jumlah'), 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#example').DataTable({
        "responsive": true,
        "lengthChange": true,
        "autoWidth": false,
        "order": [[ 1, "desc" ]],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json"
        }
    });
});
</script>
@endsection