<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Persediaan Barang (FIFO)</title>
    <style>
        body { font-family: sans-serif; font-size: 8px; margin: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 2px; text-align: left; font-size: 8px; }
        th { background-color: #f5f5f5; font-weight: bold; }
        h3 { margin-bottom: 5px; text-align: center; font-size: 14px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .filter-info { margin-bottom: 10px; font-size: 9px; }
        .total-row { background-color: #e8f5e8; font-weight: bold; }
        @page { margin: 15mm; }
    </style>
</head>
<body>
    <h3>Laporan Persediaan Barang (FIFO)</h3>
    <p class="text-center">Tanggal Cetak: {{ date('d/m/Y H:i') }}</p>
    
    @if($tanggalMulai || $tanggalSelesai)
        <div class="filter-info">
            <strong>Filter Periode:</strong> 
            @if($tanggalMulai && $tanggalSelesai)
                {{ date('d/m/Y', strtotime($tanggalMulai)) }} s/d {{ date('d/m/Y', strtotime($tanggalSelesai)) }}
            @elseif($tanggalMulai)
                Mulai {{ date('d/m/Y', strtotime($tanggalMulai)) }}
            @elseif($tanggalSelesai)
                Sampai {{ date('d/m/Y', strtotime($tanggalSelesai)) }}
            @endif
        </div>
    @endif
    
    <table>
        <thead>
            <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Tanggal</th>
                <th rowspan="2">Kode</th>
                <th rowspan="2">Barang</th>
                <th rowspan="2">Supplier</th>
                <th colspan="2" class="text-center">Masuk</th>
                <th colspan="2" class="text-center">Keluar</th>
                <th rowspan="2">Persediaan</th>
            </tr>
            <tr>
                <th>Qty</th>
                <th>Ket</th>
                <th>Qty</th>
                <th>Ket</th>
            </tr>
        </thead>
        <tbody>
            @php
                $no = 1;
                $transaksi = collect();
                $runningStock = 0;
                
                // Kumpulkan transaksi masuk dengan filter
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
                
                // Kumpulkan transaksi keluar dengan filter
                $queryKeluar = \App\Models\BarangKeluar::with('detailBarangKeluars.barang.supplier');
                
                if($tanggalMulai && $tanggalSelesai) {
                    $queryKeluar->whereBetween('tanggal_keluar', [$tanggalMulai, $tanggalSelesai]);
                } elseif($tanggalMulai) {
                    $queryKeluar->where('tanggal_keluar', '>=', $tanggalMulai);
                } elseif($tanggalSelesai) {
                    $queryKeluar->where('tanggal_keluar', '<=', $tanggalSelesai);
                }
                
                foreach($queryKeluar->get() as $keluar) {
                    foreach($keluar->detailBarangKeluars as $detail) {
                        $barangItem = $detail->barang;
                        if($barangItem && in_array($barangItem->kode_barang, $barangs->pluck('kode_barang')->toArray())) {
                            $transaksi->push([
                                'tanggal' => $keluar->tanggal_keluar,
                                'kode' => $keluar->kode_barang_keluar,
                                'type' => 'keluar',
                                'qty' => $detail->jumlah,
                                'keterangan' => $detail->keterangan ?? $keluar->keterangan ?? 'Barang keluar',
                                'barang' => $barangItem->nama_barang,
                                'supplier' => $barangItem->supplier->nama_supplier ?? 'N/A'
                            ]);
                        }
                    }
                }
                
                // Sort berdasarkan tanggal
                $transaksi = $transaksi->sortBy('tanggal');
                
                $totalMasuk = 0;
                $totalKeluar = 0;
            @endphp
            
            @foreach($transaksi as $item)
                @php
                    if($item['type'] == 'masuk') {
                        $runningStock += $item['qty'];
                        $totalMasuk += $item['qty'];
                    } else {
                        $runningStock -= $item['qty'];
                        $totalKeluar += $item['qty'];
                    }
                @endphp
                <tr>
                    <td class="text-center">{{ $no++ }}</td>
                    <td>{{ date('d/m/Y', strtotime($item['tanggal'])) }}</td>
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
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="5" class="text-center"><strong>TOTAL</strong></td>
                <td class="text-center"><strong>{{ number_format($totalMasuk, 0, ',', '.') }}</strong></td>
                <td></td>
                <td class="text-center"><strong>{{ number_format($totalKeluar, 0, ',', '.') }}</strong></td>
                <td></td>
                <td class="text-center"><strong>{{ number_format($runningStock, 0, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
