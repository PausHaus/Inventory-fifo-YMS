@extends('layout.master')
@section('content')
    <div class="page-wrapper">
        <div class="page-content">

            <!-- breadcrumb -->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="/dashboard"><i class="bx bx-home-alt"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Data Pelanggan</li>
                        </ol>
                    </nav>
                </div>
                <div class="ms-auto">
                    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah</button>
                </div>
            </div>
            <!-- end breadcrumb -->

            <h6 class="mb-0 text-uppercase">Data Pelanggan</h6>
            <hr>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Kode Pelanggan</th>
                                    <th>Nama</th>
                                    <th>Perusahaan</th>
                                    <th>Nama Sales</th>
                                    <th>Email</th>
                                    <th>Telepon</th>
                                    <th>Alamat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pelanggans as $pelanggan)
                                <tr>
                                    <td>{{ $pelanggan->kode_pelanggan }}</td>
                                    <td>{{ $pelanggan->nama_pelanggan }}</td>
                                    <td>{{ $pelanggan->nama_perusahaan ?? '-' }}</td>
                                    <td>{{ $pelanggan->nama_sales ?? '-' }}</td>
                                    <td>{{ $pelanggan->email ?? '-' }}</td>
                                    <td>{{ $pelanggan->telepon ?? '-' }}</td>
                                    <td>{{ $pelanggan->alamat ?? '-' }}</td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $pelanggan->kode_pelanggan }}">Edit</button>
                                        <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $pelanggan->kode_pelanggan }}" data-nama="{{ $pelanggan->nama_pelanggan }}">Hapus</button>
                                        <form id="form-delete-{{ $pelanggan->kode_pelanggan }}" method="POST" action="{{ route('pelanggans.destroy', $pelanggan->kode_pelanggan) }}" style="display: none;">
                                            @csrf @method('DELETE')
                                        </form>
                                    </td>
                                </tr>

                                <!-- Modal Edit -->
                                <div class="modal fade" id="modalEdit{{ $pelanggan->kode_pelanggan }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <form method="POST" action="{{ route('pelanggans.update', $pelanggan->kode_pelanggan) }}">
                                            @csrf @method('PUT')
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5>Edit Pelanggan</h5>
                                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row mb-3">
                                                        <label class="col-sm-3 col-form-label">Kode Pelanggan</label>
                                                        <div class="col-sm-9">
                                                            <input type="text" value="{{ $pelanggan->kode_pelanggan }}" class="form-control" readonly style="background-color: #f8f9fa;">
                                                            <small class="text-muted">Kode Pelanggan tidak bisa diubah</small>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-3 col-form-label">Nama</label>
                                                        <div class="col-sm-9">
                                                            <input type="text" name="nama_pelanggan" class="form-control" value="{{ $pelanggan->nama_pelanggan }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-3 col-form-label">Perusahaan</label>
                                                        <div class="col-sm-9">
                                                            <input type="text" name="nama_perusahaan" class="form-control" value="{{ $pelanggan->nama_perusahaan }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-3 col-form-label">Alamat</label>
                                                        <div class="col-sm-9">
                                                            <textarea name="alamat" class="form-control" rows="3">{{ $pelanggan->alamat }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-3 col-form-label">Email</label>
                                                        <div class="col-sm-9">
                                                            <input type="email" name="email" class="form-control" value="{{ $pelanggan->email }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-3 col-form-label">Telepon</label>
                                                        <div class="col-sm-9">
                                                            <input type="text" name="telepon" class="form-control" value="{{ $pelanggan->telepon }}">
                                                        </div>
                                                    </div>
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

            <!-- Modal Tambah -->
            <div class="modal fade" id="modalTambah" tabindex="-1">
                <div class="modal-dialog">
                    <form method="POST" action="{{ route('pelanggans.store') }}">
                        @csrf
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5>Tambah Pelanggan</h5>
                                <button class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Kode Pelanggan</label>
                                    <div class="col-sm-9">
                                        <input type="text" value="{{ App\Models\Pelanggan::generateNextKode() }}" class="form-control" readonly style="background-color: #e9ecef; color: #6c757d;">
                                        <small class="text-muted">Kode ini akan otomatis digenerate saat data disimpan</small>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Nama</label>
                                    <div class="col-sm-9">
                                        <input type="text" name="nama_pelanggan" class="form-control" value="{{ old('nama_pelanggan') }}" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Perusahaan</label>
                                    <div class="col-sm-9">
                                        <input type="text" name="nama_perusahaan" class="form-control" value="{{ old('nama_perusahaan') }}">
                                    </div>
                                </div>
                                
                                @if(Auth::user()->role === 'admin')
                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Nama Sales</label>
                                    <div class="col-sm-9">
                                        <select name="user_id" class="form-control">
                                            <option value="">-- Pilih Sales (Opsional) --</option>
                                            @foreach($salesUsers as $sales)
                                                <option value="{{ $sales->id }}">{{ $sales->name }}</option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">Kosongkan jika tidak ada sales yang ditugaskan</small>
                                    </div>
                                </div>
                                @elseif(Auth::user()->role === 'sales')
                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Nama Sales</label>
                                    <div class="col-sm-9">
                                        <input type="text" value="{{ Auth::user()->name }}" class="form-control" readonly style="background-color: #e9ecef;">
                                        <small class="text-muted">Auto-terisi berdasarkan akun sales yang login</small>
                                    </div>
                                </div>
                                @endif
                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Alamat</label>
                                    <div class="col-sm-9">
                                        <textarea name="alamat" class="form-control" rows="3">{{ old('alamat') }}</textarea>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Email</label>
                                    <div class="col-sm-9">
                                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nama@email.com">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Telepon</label>
                                    <div class="col-sm-9">
                                        <input type="text" name="telepon" class="form-control" value="{{ old('telepon') }}" placeholder="08xxxxxxxxxx">
                                    </div>
                                </div>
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

@if (session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: '{{ session('error') }}',
        confirmButtonText: 'OK'
    });
</script>
@endif

<script>
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const nama = this.dataset.nama;

            Swal.fire({
                title: 'Yakin hapus pelanggan?',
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
