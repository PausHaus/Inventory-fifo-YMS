@extends('layout.master')

@section('title', 'Laporan Persediaan')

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
                        <li class="breadcrumb-item active" aria-current="page">Persediaan</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <button type="submit" form="filterForm" name="cetak" value="1" class="btn btn-success">
                    <i class='bx bx-printer'></i> Cetak PDF
                </button>
            </div>
        </div>
        <!-- End Breadcrumb -->

        <h6 class="mb-0 text-uppercase">Laporan Persediaan (FIFO)</h6>
        <hr>

        <!-- Filter Form -->
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('laporan.persediaan') }}" id="filterForm">
                    <div class="row">
                        <div class="col-md-3">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" class="form-control" value="{{ request('tanggal_selesai') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Filter Supplier</label>
                            <select name="supplier_id" class="form-control">
                                <option value="">-- Semua Supplier --</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id_supplier }}" 
                                        {{ request('supplier_id') == $supplier->id_supplier ? 'selected' : '' }}>
                                        {{ $supplier->nama_supplier }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class='bx bx-search'></i> Filter
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Table Card -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive" style="overflow-x: auto;">
                    <table id="example" class="table table-striped table-bordered" style="width:100%; min-width: 1200px;">
                        <thead>
                            <tr>
                                <th rowspan="2">Tanggal</th>
                                <th rowspan="2">Kode Transaksi</th>
                                <th rowspan="2">Barang</th>
                                <th rowspan="2">Supplier</th>
                                <th colspan="2" class="text-center">Masuk</th>
                                <th colspan="2" class="text-center">Keluar</th>
                                <th colspan="2" class="text-center">Persediaan</th>
                            </tr>
                            <tr>
                                <th>Qty</th>
                                <th>Keterangan</th>
                                <th>Qty</th>
                                <th>Keterangan</th>
                                <th>Qty</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php 
                                $transaksi = collect();
                                
                                // Ambil data barang masuk dengan filter tanggal
                                foreach($barangs as $barang) {
                                    $queryMasuk = $barang->barangMasuks();
                                    
                                    // Filter tanggal untuk barang masuk
                                    if($tanggalMulai && $tanggalSelesai) {
                                        $queryMasuk->whereBetween('tanggal_masuk', [$tanggalMulai, $tanggalSelesai]);
                                    } elseif($tanggalMulai) {
                                        $queryMasuk->where('tanggal_masuk', '>=', $tanggalMulai);
                                    } elseif($tanggalSelesai) {
                                        $queryMasuk->where('tanggal_masuk', '<=', $tanggalSelesai);
                                    }
                                    
                                    foreach($queryMasuk->get() as $masuk) {
                                        $transaksi->push([
                                            'tanggal' => $masuk->tanggal_masuk,
                                            'kode' => $masuk->kode_barang_masuk,
                                            'type' => 'masuk',
                                            'qty' => $masuk->jumlah_masuk ?? $masuk->jumlah ?? 0,
                                            'keterangan' => $masuk->keterangan ?? 'Barang masuk',
                                            'barang' => $barang->nama_barang,
                                            'supplier' => $barang->supplier->nama_supplier ?? 'N/A'
                                        ]);
                                    }
                                }
                                
                                // Ambil data barang keluar dengan filter tanggal
                                $queryKeluar = \App\Models\BarangKeluar::with('detailBarangKeluars.barang');
                                
                                // Filter tanggal untuk barang keluar
                                if($tanggalMulai && $tanggalSelesai) {
                                    $queryKeluar->whereBetween('tanggal_keluar', [$tanggalMulai, $tanggalSelesai]);
                                } elseif($tanggalMulai) {
                                    $queryKeluar->where('tanggal_keluar', '>=', $tanggalMulai);
                                } elseif($tanggalSelesai) {
                                    $queryKeluar->where('tanggal_keluar', '<=', $tanggalSelesai);
                                }
                                
                                $barangKeluars = $queryKeluar->get();
                                
                                foreach($barangKeluars as $keluar) {
                                    foreach($keluar->detailBarangKeluars as $detail) {
                                        // Filter berdasarkan supplier jika ada barang yang dipilih
                                        $barangItem = $detail->barang;
                                        if($barangItem && in_array($barangItem->kode_barang, $barangs->pluck('kode_barang')->toArray())) {
                                            $transaksi->push([
                                                'tanggal' => $keluar->tanggal_keluar,
                                                'kode' => $keluar->kode_barang_keluar,
                                                'type' => 'keluar',
                                                'qty' => $detail->jumlah,
                                                'keterangan' => $detail->keterangan ?? $keluar->keterangan ?? 'Barang keluar',
                                                'barang' => $barangItem->nama_barang ?? 'Unknown',
                                                'supplier' => $barangItem->supplier->nama_supplier ?? 'N/A'
                                            ]);
                                        }
                                    }
                                }
                                
                                // Sort berdasarkan tanggal
                                $transaksi = $transaksi->sortBy('tanggal');
                                
                                // Hitung running stock
                                $runningStock = 0;
                            @endphp
                            
                            @foreach($transaksi as $item)
                                @php
                                    if($item['type'] == 'masuk') {
                                        $runningStock += $item['qty'];
                                    } else {
                                        $runningStock -= $item['qty'];
                                    }
                                @endphp
                                <tr>
                                    <td>{{ date('d-m-Y H:i', strtotime($item['tanggal'])) }}</td>
                                    <td>{{ $item['kode'] }}</td>
                                    <td>{{ $item['barang'] }}</td>
                                    <td>{{ $item['supplier'] }}</td>
                                    
                                    @if($item['type'] == 'masuk')
                                        <td class="text-center">{{ number_format($item['qty'], 0, ',', '.') }}</td>
                                        <td>{{ $item['keterangan'] }}</td>
                                        <td class="text-center">-</td>
                                        <td>-</td>
                                    @else
                                        <td class="text-center">-</td>
                                        <td>-</td>
                                        <td class="text-center">{{ number_format($item['qty'], 0, ',', '.') }}</td>
                                        <td>{{ $item['keterangan'] }}</td>
                                    @endif
                                    
                                    <td class="text-center">{{ number_format($runningStock, 0, ',', '.') }}</td>
                                    <td>{{ $item['barang'] }} - Stok {{ number_format($runningStock, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-success">
                                <th colspan="4" class="text-end">Total</th>
                                <th class="text-center">{{ number_format($transaksi->where('type', 'masuk')->sum('qty'), 0, ',', '.') }}</th>
                                <th></th>
                                <th class="text-center">{{ number_format($transaksi->where('type', 'keluar')->sum('qty'), 0, ',', '.') }}</th>
                                <th></th>
                                <th class="text-center">{{ number_format($runningStock, 0, ',', '.') }}</th>
                                <th>Sisa Akhir</th>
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
        "responsive": false,  // Disable responsive to show all columns
        "lengthChange": true,
        "autoWidth": false,
        "scrollX": true,      // Enable horizontal scrolling
        "order": [[ 0, "asc" ]],
        "pageLength": 50,
        "lengthMenu": [[25, 50, 100, -1], [25, 50, 100, "Semua"]],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json"
        },
        "columnDefs": [
            { "width": "120px", "targets": 0 },  // Tanggal
            { "width": "150px", "targets": 1 },  // Kode Transaksi
            { "width": "150px", "targets": 2 },  // Barang
            { "width": "120px", "targets": 3 },  // Supplier
            { "width": "80px", "targets": [4, 6, 8] },   // Qty columns
            { "width": "200px", "targets": [5, 7, 9] }   // Keterangan columns
        ]
    });
});
</script>
@endsection