<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 5px; text-align: left; }
    </style>
</head>
<body>
    <h3>Laporan Data Peminjaman</h3>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Peminjam</th>
                <th>Status</th>
                <th>Barang</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $p)
                <tr>
                    <td>{{ $p->tanggal }}</td>
                    <td>{{ $p->pegawai->nama ?? '-' }}</td>
                    <td>{{ ucfirst($p->status) }}</td>
                    <td>
                        <ul>
                            @foreach($p->detail as $d)
                                <li>{{ $d->barang->nama }} ({{ $d->jumlah }})</li>
                            @endforeach
                        </ul>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
