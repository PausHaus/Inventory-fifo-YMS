<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Barang Keluar</title>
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
    <h3>Laporan Barang Keluar</h3>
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
                <th width="12%">Tanggal Keluar</th>
                <th width="15%">Kode Keluar</th>
                <th width="20%">Barang</th>
                <th width="18%">Pelanggan</th>
                <th width="20%">Keterangan</th>
                <th width="10%">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $bk)
                @foreach($bk->detailBarangKeluars as $detail)
                <tr>
                    <td class="text-center">{{ $loop->parent->iteration }}.{{ $loop->iteration }}</td>
                    <td>{{ date('d/m/Y', strtotime($bk->tanggal_keluar)) }}</td>
                    <td>{{ $bk->kode_barang_keluar }}</td>
                    <td>{{ $detail->barang->nama ?? '-' }}</td>
                    <td>{{ $bk->pelanggan->nama ?? '-' }}</td>
                    <td>{{ $detail->keterangan ?? ($bk->keterangan ?? '-') }}</td>
                    <td class="text-center">{{ number_format($detail->jumlah, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="8" class="text-right">Total Jumlah Keluar:</th>
                <th class="text-center">{{ number_format($data->flatMap->detailBarangKeluars->sum('jumlah'), 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
</body>
</html>
