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
						<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah</button>

                        <!-- Modal tambah peminjaman -->
                        <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <form method="POST" action="{{ route('peminjaman.store') }}">
                                    @csrf
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Form Peminjaman Barang</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label>Tanggal Peminjaman</label>
                                                <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                                            </div>

                                            <div class="mb-3">
                                                <label>Daftar Barang</label>
                                                <div id="barang-list">
                                                    <div class="row mb-2 barang-item">
                                                        <div class="col-md-6">
                                                            <select name="barang_id[]" class="form-control" required>
                                                                <option value="">Pilih Barang</option>
                                                                @foreach($barangs as $barang)
                                                                    <option value="{{ $barang->id }}">{{ $barang->nama }} (Stok: {{ $barang->stok }})</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <input type="number" name="jumlah[]" class="form-control" placeholder="Jumlah" required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <button type="button" class="btn btn-danger btn-remove">X</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <button type="button" class="btn btn-secondary btn-sm mt-2" id="btn-tambah-barang">+ Tambah Barang</button>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button class="btn btn-primary">Ajukan</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
					</div>
				</div>
				<!--end breadcrumb-->
				<h6 class="mb-0 text-uppercase">Data Barang</h6>
                <hr>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example" class="table table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th>Jumlah Item</th>
                                        <th>Detail</th>
                                    </tr>
								</thead>
								<tbody>
                                    @foreach($peminjaman as $p)
                                        <tr>
                                            <td>{{ $p->tanggal }}</td>
                                            <td>
                                                @if($p->status == 'pending')
                                                    <span class="badge bg-warning">Pending</span>
                                                @elseif($p->status == 'acc')
                                                    <span class="badge bg-success">Disetujui</span>
                                                @else
                                                    <span class="badge bg-danger">Ditolak</span>
                                                @endif
                                            </td>
                                            <td>{{ $p->detail->count() }} barang</td>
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
    // Tambah baris input barang
    document.getElementById('btn-tambah-barang').addEventListener('click', function () {
        let item = document.querySelector('.barang-item');
        let clone = item.cloneNode(true);
        clone.querySelector('select').value = '';
        clone.querySelector('input').value = '';
        document.getElementById('barang-list').appendChild(clone);
    });

    // Hapus baris barang
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('btn-remove')) {
            if (document.querySelectorAll('.barang-item').length > 1) {
                e.target.closest('.barang-item').remove();
            }
        }
    });
</script>
@endsection