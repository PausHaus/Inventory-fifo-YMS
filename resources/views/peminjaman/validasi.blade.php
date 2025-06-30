@extends('layout.master')
@section('content')
    <div class="page-wrapper">
			<div class="page-content">
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="/dashboard"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Data Peminjaman</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
						
					</div>
				</div>
				<!--end breadcrumb-->
				<h6 class="mb-0 text-uppercase">Data Peminjaman</h6>
                    <a href="{{ route('peminjaman.export.excel') }}" class="btn btn-success btn-sm">Export Excel</a>
                    <a href="{{ route('peminjaman.export.pdf') }}" class="btn btn-danger btn-sm">Export PDF</a>
                <hr>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example" class="table table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
                                        <th>Tanggal</th>
                                        <th>Peminjam</th>
                                        <th>Barang</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
								</thead>
								<tbody>
                                     @forelse($pengajuan as $p)
                                        <tr>
                                            <td>{{ $p->tanggal }}</td>
                                            <td>{{ $p->pegawai->nama }}</td>
                                            <td>
                                                <ul>
                                                    @foreach($p->detail as $d)
                                                        <li>{{ $d->barang->nama }} ({{ $d->jumlah }})</li>
                                                    @endforeach
                                                </ul>
                                            </td>
                                            <td>
                                                @if($p->status == 'pending')
                                                    <span class="badge bg-warning">Pending</span>
                                                @elseif($p->status == 'acc')
                                                    <span class="badge bg-success">Disetujui</span>
                                                @else
                                                    <span class="badge bg-danger">Ditolak</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($p->status == 'pending')
                                                    <form method="POST" action="{{ route('validasi-peminjaman.acc', $p->id) }}" class="d-inline acc-form">
                                                        @csrf
                                                        <button class="btn btn-success btn-sm">ACC</button>
                                                    </form>
                                                    <form method="POST" action="{{ route('validasi-peminjaman.tolak', $p->id) }}" class="d-inline tolak-form">
                                                        @csrf
                                                        <button class="btn btn-danger btn-sm">Tolak</button>
                                                    </form>
                                                @endif
                                                
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="text-center">Tidak ada pengajuan</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
						</div>
					</div>
				</div>
				
			</div>
		</div>
@endsection
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if (session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Sukses!',
        text: '{{ session('success') }}',
        timer: 2000,
        showConfirmButton: false
    });
</script>
@endif
<script>
    // Konfirmasi ACC
    document.querySelectorAll('.acc-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'ACC Peminjaman?',
                text: 'Stok akan dikurangi berdasarkan LIFO!',
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Ya, ACC',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });

    // Konfirmasi Tolak
    document.querySelectorAll('.tolak-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Tolak Peminjaman?',
                text: 'Pengajuan akan ditolak.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Tolak',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });
</script>
@endsection