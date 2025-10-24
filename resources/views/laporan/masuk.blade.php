<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Barang Masuk</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 5px; text-align: left; }
        th { background-color: #f5f5f5; }
        h3 { margin-bottom: 0; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <h3>Laporan Barang Masuk</h3>
    <p class="text-center">
        @if(request('tanggal_mulai') && request('tanggal_selesai'))
            Periode: {{ date('d/m/Y', strtotime(request('tanggal_mulai'))) }} - {{ date('d/m/Y', strtotime(request('tanggal_selesai'))) }}
        @else
            Semua Data
        @endif
    </p>
    
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Nama Barang</th>
                <th width="18%">Supplier</th>
                <th width="15%">Kode Barang Masuk</th>
                <th width="12%">Tanggal Masuk</th>
                <th width="10%">Jumlah Masuk</th>
                <th width="20%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $bm)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $bm->barang->nama_barang }}</td>
                    <td>{{ $bm->barang->supplier->nama_supplier ?? ($bm->supplier->nama_supplier ?? '-') }}</td>
                    <td>{{ $bm->kode_barang_masuk }}</td>
                    <td>{{ date('d/m/Y', strtotime($bm->tanggal_masuk)) }}</td>
                    <td class="text-center">{{ number_format($bm->jumlah_masuk ?? $bm->jumlah ?? 0, 0, ',', '.') }}</td>
                    <td>{{ $bm->keterangan ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
