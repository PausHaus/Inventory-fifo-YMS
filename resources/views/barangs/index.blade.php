@extends('layout.master')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="/dashboard"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Data Barang</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah</button>

                <!-- Modal Tambah -->
                <div class="modal fade" id="modalTambah" tabindex="-1">
                    <div class="modal-dialog">
                        <form method="POST" action="{{ route('barangs.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5>Tambah Barang</h5>
                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row mb-3">
                                        <label class="col-sm-3 col-form-label">Kode Barang</label>
                                        <div class="col-sm-9">
                                            <input type="text" value="{{ App\Models\Barang::generateNextId() }}" class="form-control" readonly style="background-color: #e9ecef; color: #6c757d;">
                                            <small class="text-muted">Kode ini akan otomatis digenerate saat data disimpan</small>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label class="col-sm-3 col-form-label">Supplier <span class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                            <select name="supplier_id" class="form-control" required>
                                                <option value="">-- Pilih Supplier --</option>
                                                @foreach($suppliers as $supplier)
                                                    <option value="{{ $supplier->id_supplier }}">{{ $supplier->nama_supplier }}</option>
                                                @endforeach
                                            </select>
                                            <small class="text-muted">Wajib memilih supplier</small>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label class="col-sm-3 col-form-label">Nama Barang <span class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                            <input type="text" name="nama_barang" class="form-control" required minlength="3" maxlength="100" placeholder="Masukkan nama barang">
                                            <small class="text-muted">Minimal 3 karakter, maksimal 100 karakter</small>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label class="col-sm-3 col-form-label">Satuan <span class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                            <input type="text" name="satuan" class="form-control" required maxlength="20" placeholder="Contoh: PCS, BOX, KG">
                                            <small class="text-muted">Satuan barang (contoh: PCS, BOX, KG)</small>
                                        </div>
                                    </div>
                                    <!-- Hidden input untuk stok dengan value 0 -->
                                    <input type="hidden" name="stok" value="0">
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
                                <th>Kode Barang</th>
                                <th>Supplier</th>
                                <th>Nama Barang</th>
                                <th>Satuan</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($barangs as $barang)
                            <tr>
                                <td>{{ $barang->kode_barang }}</td>
                                <td>{{ $barang->supplier->nama_supplier ?? '-' }}</td>
                                <td>{{ $barang->nama_barang }}</td>
                                <td>{{ $barang->satuan ?? '-' }}</td>
                                <td>{{ $barang->stok }}</td>
                                <td>
                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $barang->kode_barang }}">Edit</button>
                                    <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $barang->kode_barang }}" data-nama="{{ $barang->nama_barang }}">Hapus</button>

                                    <form id="form-delete-{{ $barang->kode_barang }}" method="POST" action="{{ route('barangs.destroy', $barang->kode_barang) }}" style="display:none">
                                        @csrf @method('DELETE')
                                    </form>

                                    <div class="modal fade" id="modalEdit{{ $barang->kode_barang }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form method="POST" action="{{ route('barangs.update', $barang->kode_barang) }}" enctype="multipart/form-data">
                                                @csrf @method('PUT')
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5>Edit Barang</h5>
                                                        <button class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row mb-3">
                                                            <label class="col-sm-3 col-form-label">Kode Barang</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" value="{{ $barang->kode_barang }}" class="form-control" readonly style="background-color: #f8f9fa;">
                                                                <small class="text-muted">Kode Barang tidak bisa diubah</small>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <label class="col-sm-3 col-form-label">Supplier <span class="text-danger">*</span></label>
                                                            <div class="col-sm-9">
                                                                <select name="supplier_id" class="form-control" required>
                                                                    <option value="">-- Pilih Supplier --</option>
                                                                    @foreach($suppliers as $supplier)
                                                                        <option value="{{ $supplier->id_supplier }}" 
                                                                            {{ $barang->supplier_id == $supplier->id_supplier ? 'selected' : '' }}>
                                                                            {{ $supplier->nama_supplier }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                <small class="text-muted">Wajib memilih supplier</small>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <label class="col-sm-3 col-form-label">Nama Barang <span class="text-danger">*</span></label>
                                                            <div class="col-sm-9">
                                                                <input type="text" name="nama_barang" class="form-control" value="{{ $barang->nama_barang }}" required minlength="3" maxlength="100">
                                                                <small class="text-muted">Minimal 3 karakter, maksimal 100 karakter</small>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <label class="col-sm-3 col-form-label">Satuan <span class="text-danger">*</span></label>
                                                            <div class="col-sm-9">
                                                                <input type="text" name="satuan" class="form-control" value="{{ $barang->satuan }}" required maxlength="20">
                                                                <small class="text-muted">Satuan barang (contoh: PCS, BOX, KG)</small>
                                                            </div>
                                                        </div>
                                                        <!-- Hidden input untuk mempertahankan stok yang ada -->
                                                        <input type="hidden" name="stok" value="{{ $barang->stok }}">                                                             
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

    // Validasi Form Barang
    $('form').on('submit', function(e) {
        let isValid = true;
        let errorMessages = [];

        // Validasi Supplier
        let supplier = $(this).find('select[name="supplier_id"]').val();
        if (!supplier) {
            isValid = false;
            errorMessages.push('Supplier wajib dipilih');
        }

        // Validasi Nama Barang
        let namaBarang = $(this).find('input[name="nama_barang"]').val().trim();
        if (!namaBarang) {
            isValid = false;
            errorMessages.push('Nama barang wajib diisi');
        } else if (namaBarang.length < 3) {
            isValid = false;
            errorMessages.push('Nama barang minimal 3 karakter');
        }

        // Validasi Satuan
        let satuan = $(this).find('input[name="satuan"]').val().trim();
        if (!satuan) {
            isValid = false;
            errorMessages.push('Satuan wajib diisi');
        }

        // Jika ada error, tampilkan alert dan prevent submit
        if (!isValid) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Data Tidak Lengkap!',
                html: '<ul style="text-align: left; padding-left: 20px;">' + 
                      errorMessages.map(msg => '<li>' + msg + '</li>').join('') + 
                      '</ul>',
                confirmButtonText: 'OK',
                confirmButtonColor: '#dc3545'
            });
        }
    });

    // Real-time validation untuk nama barang
    $('input[name="nama_barang"]').on('input', function() {
        let value = $(this).val().trim();
        if (value.length > 0 && value.length < 3) {
            $(this).addClass('is-invalid');
            if (!$(this).next('.invalid-feedback').length) {
                $(this).after('<div class="invalid-feedback">Nama barang minimal 3 karakter</div>');
            }
        } else {
            $(this).removeClass('is-invalid');
            $(this).next('.invalid-feedback').remove();
        }
    });
});
</script>
@endsection
