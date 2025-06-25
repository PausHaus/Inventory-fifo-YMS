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
						<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Pegawai</button>

                        <!-- Modal Tambah -->
                        <div class="modal fade" id="modalTambah" tabindex="-1">
                            <div class="modal-dialog">
                                <form method="POST" action="{{ route('pegawai.store') }}">
                                    @csrf
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5>Tambah Pegawai</h5>
                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="text" name="nama" class="form-control mb-2" placeholder="Nama Pegawai" required>
                                            <input type="text" name="nip" class="form-control mb-2" placeholder="NIP" required>
                                            <input type="text" name="jabatan" class="form-control mb-2" placeholder="Jabatan">
                                            <select name="divisi_id" class="form-control">
                                                <option value="">Pilih Divisi</option>
                                                @foreach ($divisi as $d)
                                                    <option value="{{ $d->id }}">{{ $d->nama_divisi }}</option>
                                                @endforeach
                                            </select>
                                            <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
                                            <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                                            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-primary" type="submit">Tambah</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
					</div>
				</div>
				<!--end breadcrumb-->
				<h6 class="mb-0 text-uppercase">Data Pegawai</h6>
                <hr>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example" class="table table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
                                        <th>Nama</th>
                                        <th>NIP</th>
                                        <th>Jabatan</th>
                                        <th>Divisi</th>
                                        <th>Aksi</th>
                                    </tr>
								</thead>
								<tbody>
                                    @foreach ($pegawai as $p)
                                    <tr>
                                        <td>{{ $p->nama }}</td>
                                        <td>{{ $p->nip }}</td>
                                        <td>{{ $p->jabatan }}</td>
                                        <td>{{ $p->divisi->nama_divisi ?? '-' }}</td>
                                        <td>
                                            <!-- Tombol Edit -->
                                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $p->id }}">Edit</button>

                                            <!-- Tombol Hapus -->
                                            <button class="btn btn-danger btn-sm btn-delete" 
                                                data-id="{{ $p->id }}" data-nama="{{ $p->nama }}">
                                                Hapus
                                            </button>

                                            <!-- Form Hapus -->
                                            <form id="form-delete-{{ $p->id }}" method="POST" action="{{ route('pegawai.destroy', $p->id) }}" style="display: none;">
                                                @csrf @method('DELETE')
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit -->
                                    <div class="modal fade" id="modalEdit{{ $p->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form method="POST" action="{{ route('pegawai.update', $p->id) }}">
                                                @csrf @method('PUT')
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5>Edit Pegawai</h5>
                                                        <button class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="text" name="nama" class="form-control mb-2" value="{{ $p->nama }}" required>
                                                        <input type="text" name="nip" class="form-control mb-2" value="{{ $p->nip }}" required>
                                                        <input type="text" name="jabatan" class="form-control mb-2" value="{{ $p->jabatan }}">
                                                        <select name="divisi_id" class="form-control">
                                                            @foreach ($divisi as $d)
                                                                <option value="{{ $d->id }}" {{ $p->divisi_id == $d->id ? 'selected' : '' }}>
                                                                    {{ $d->nama_divisi }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <input type="text" name="username" class="form-control mb-2" value="{{ $p->user->username }}" required>
                                                        <input type="password" name="password" class="form-control mb-2" placeholder="Biarkan kosong jika tidak ingin mengubah password">

                                                    </div>
                                                    <div class="modal-footer">
                                                        <button class="btn btn-primary" type="submit">Simpan</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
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
                title: 'Yakin hapus pegawai?',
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