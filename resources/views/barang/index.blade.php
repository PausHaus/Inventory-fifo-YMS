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
								<li class="breadcrumb-item active" aria-current="page">Data Pegawai</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
						<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah</button>

                        <!-- Modal Tambah -->
                        <div class="modal fade" id="modalTambah" tabindex="-1">
                            <div class="modal-dialog">
                                <form method="POST" action="{{ route('barang.store') }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5>Tambah Barang</h5>
                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row mb-3">
                                                <label class="col-sm-3 col-form-label">Kode</label>
                                                <div class="col-sm-9">
                                                    <input type="text" name="kode" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-3 col-form-label">Nama</label>
                                                <div class="col-sm-9">
                                                    <input type="text" name="nama" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-3 col-form-label">Stok</label>
                                                <div class="col-sm-9">
                                                    <input type="number" name="stok" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-3 col-form-label">Satuan</label>
                                                <div class="col-sm-9">
                                                    <input type="text" name="satuan" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-3 col-form-label">Keterangan</label>
                                                <div class="col-sm-9">
                                                    <textarea name="keterangan" class="form-control mb-2"></textarea>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-3 col-form-label">Foto</label>
                                                <div class="col-sm-9">
                                                    <input type="file" name="foto" class="form-control" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-primary">Tambah</button>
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
                                        <th>Kode</th>
                                        <th>Nama</th>
                                        <th>Stok</th>
                                        <th>Satuan</th>
                                        <th>Keterangan</th>
                                        <th>Foto</th>
                                        <th>Aksi</th>
                                    </tr>
								</thead>
								<tbody>
                                    @foreach ($barang as $b)
                                    <tr>
                                        <td>{{ $b->kode }}</td>
                                        <td>{{ $b->nama }}</td>
                                        <td>{{ $b->stok }}</td>
                                        <td>{{ $b->satuan }}</td>
                                        <td>{{ $b->keterangan }}</td>
                                        <td>
                                            @if($b->foto)
                                                <img src="{{ asset('storage/' . $b->foto) }}" width="60">
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $b->id }}">Edit</button>
                                            <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $b->id }}" data-nama="{{ $b->nama }}">Hapus</button>

                                            <form id="form-delete-{{ $b->id }}" method="POST" action="{{ route('barang.destroy', $b->id) }}" style="display:none">
                                                @csrf @method('DELETE')
                                            </form>

                                            <div class="modal fade" id="modalEdit{{ $b->id }}" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <form method="POST" action="{{ route('barang.update', $b->id) }}" enctype="multipart/form-data">
                                                        @csrf @method('PUT')
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5>Edit Barang</h5>
                                                                <button class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="row mb-3">
                                                                    <label class="col-sm-3 col-form-label">Kode</label>
                                                                    <div class="col-sm-9">
                                                                        <input type="text" name="kode" class="form-control" value="{{ $b->kode }}" required>
                                                                    </div>
                                                                </div>
                                                                <div class="row mb-3">
                                                                    <label class="col-sm-3 col-form-label">Nama</label>
                                                                    <div class="col-sm-9">
                                                                        <input type="text" name="nama" class="form-control" value="{{ $b->nama }}" required>
                                                                    </div>
                                                                </div>
                                                                <div class="row mb-3">
                                                                    <label class="col-sm-3 col-form-label">Stok</label>
                                                                    <div class="col-sm-9">
                                                                        <input type="number" name="stok" class="form-control" value="{{ $b->stok }}" required>
                                                                    </div>
                                                                </div>
                                                                <div class="row mb-3">
                                                                    <label class="col-sm-3 col-form-label">Satuan</label>
                                                                    <div class="col-sm-9">
                                                                        <input type="text" name="satuan" class="form-control" value="{{ $b->satuan }}" required>
                                                                    </div>
                                                                </div>
                                                                <div class="row mb-3">
                                                                    <label class="col-sm-3 col-form-label">Keterangan</label>
                                                                    <div class="col-sm-9">
                                                                        <textarea name="keterangan" class="form-control mb-2">{{ $b->keterangan }} </textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="row mb-3">
                                                                    <label class="col-sm-3 col-form-label">Foto</label>
                                                                    <div class="col-sm-9">
                                                                        <input type="file" name="foto" class="form-control" required>
                                                                        @if($b->foto)
                                                                            <img src="{{ asset('storage/' . $b->foto) }}" width="80">
                                                                        @endif
                                                                    </div>
                                                                </div>                                                                
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button class="btn btn-primary">Simpan</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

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
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const nama = this.dataset.nama;

            Swal.fire({
                title: 'Yakin hapus barang?',
                text: `Nama: ${nama}`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-delete-' + id).submit();
                }
            });
        });
    });
</script>
@endsection