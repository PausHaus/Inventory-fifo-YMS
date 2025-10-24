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
                        <li class="breadcrumb-item active" aria-current="page">Data Barang Masuk</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah</button>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Data Barang Masuk</h6>
        <hr>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>Kode Barang Masuk</th>
                                <th>Barang</th>
                                <th>Jumlah Masuk</th>
                                <th>Sisa</th>
                                <th>Tanggal Masuk</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($barangMasuks as $bm)
                                <tr>
                                    <td><strong>{{ $bm->kode_barang_masuk }}</strong></td>
                                    <td>{{ $bm->barang->nama_barang ?? 'N/A' }}</td>
                                    <td>{{ $bm->jumlah_masuk }}</td>
                                    <td>{{ $bm->sisa }}</td>
                                    <td>{{ $bm->tanggal_masuk }}</td>
                                    <td>{{ $bm->keterangan ?? '-' }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('barang-masuk.destroy', $bm->kode_barang_masuk) }}" class="d-inline form-hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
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

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Barang Masuk (Batch)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Form Input -->
                <form id="formTambahBarang">
                    <div class="row">
                        <!-- Preview Kode Barang Masuk -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><strong>Kode Barang Masuk</strong></label>
                            <input type="text" id="preview_kode" class="form-control bg-light" readonly 
                                   placeholder="Akan dibuat otomatis" 
                                   style="background-color: #f8f9fa; border: 1px solid #dee2e6;">
                            <small class="text-muted">Kode akan dibuat otomatis oleh sistem</small>
                        </div>

                        <!-- Tanggal Masuk -->
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_masuk" class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_masuk" class="form-control" 
                                   value="{{ date('Y-m-d') }}" readonly
                                   style="background-color: #f8f9fa; border: 1px solid #dee2e6;">
                            <small class="text-muted">Tanggal otomatis diisi hari ini</small>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Barang Selection -->
                        <div class="col-md-6 mb-3">
                            <label for="barang_id" class="form-label">Barang <span class="text-danger">*</span></label>
                            <select name="barang_id" class="form-control" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs as $barang)
                                    <option value="{{ $barang->kode_barang }}" data-nama="{{ $barang->nama_barang }}" data-stok="{{ $barang->stok ?? 0 }}">
                                        {{ $barang->nama_barang }} (Stok: {{ $barang->stok ?? 0 }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Barang wajib dipilih</div>
                        </div>

                        <!-- Jumlah Masuk -->
                        <div class="col-md-6 mb-3">
                            <label for="jumlah_masuk" class="form-label">Jumlah Masuk <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah_masuk" class="form-control" 
                                   min="1" step="1" required placeholder="Masukkan jumlah barang">
                            <div class="invalid-feedback">Jumlah masuk minimal 1</div>
                        </div>
                    </div>

                    <!-- Keterangan -->
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan <span class="text-muted">(Opsional)</span></label>
                        <textarea name="keterangan" class="form-control" rows="2" 
                                  placeholder="Masukkan keterangan barang masuk (opsional)"></textarea>
                    </div>

                    <div class="d-flex gap-2 mb-3">
                        <button type="button" class="btn btn-success" id="btnTambahKeList" onclick="testClick()">
                            <i class="bx bx-plus"></i> Tambah ke List
                        </button>
                        <button type="button" class="btn btn-secondary" id="btnResetForm">
                            <i class="bx bx-refresh"></i> Reset Form
                        </button>
                    </div>
                </form>

                <hr>

                <!-- List Barang yang akan disimpan -->
                <div id="listBarangContainer">
                    <h6 class="mb-3">
                        <i class="bx bx-list-ul"></i> List Barang Masuk 
                        <span class="badge bg-primary" id="countItems">0</span>
                    </h6>
                    
                    <div id="listBarang" class="border rounded p-3" style="background-color: #f8f9fa; min-height: 100px;">
                        <div class="text-center text-muted" id="emptyState">
                            <i class="bx bx-inbox fs-1"></i>
                            <p class="mb-0">Belum ada barang yang ditambahkan</p>
                            <small>Isi form di atas dan klik "Tambah ke List"</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="btnClearAll" style="display: none;">
                    <i class="bx bx-trash"></i> Hapus Semua
                </button>
                <button type="button" class="btn btn-primary" id="btnSimpanSemua" disabled>
                    <i class="bx bx-save"></i> Simpan Semua (<span id="totalItems">0</span>)
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
console.log('🔴 START: JavaScript mulai loading...');

$(document).ready(function() {
    console.log('🚀 DOM Ready - JavaScript loaded successfully!');
    console.log('📍 jQuery version:', $.fn.jquery);
    
    // Handle session messages
    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Sukses!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false
        });
    @endif

    @if (session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}',
            confirmButtonText: 'OK'
        });
    @endif

    @if ($errors->any())
        let errorMessages = [];
        @foreach ($errors->all() as $error)
            errorMessages.push('{{ $error }}');
        @endforeach
        
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal!',
            html: '<ul style="text-align: left; padding-left: 20px;">' + 
                  errorMessages.map(msg => '<li>' + msg + '</li>').join('') + 
                  '</ul>',
            confirmButtonText: 'OK',
            confirmButtonColor: '#dc3545'
        });
    @endif
    
    // Test apakah button ada setelah DOM ready
    setTimeout(function() {
        const btnExists = $('#btnTambahKeList').length > 0;
        console.log('🎯 Button Tambah ke List found:', btnExists ? 'YES' : 'NO');
        
        if (btnExists) {
            console.log('✅ Button HTML:', $('#btnTambahKeList')[0].outerHTML);
        } else {
            console.error('❌ MASALAH: Button #btnTambahKeList tidak ditemukan!');
        }
    }, 1000);
});

// Fungsi test sederhana
window.testClick = function() {
    console.log('🎉 TEST BERHASIL! Function testClick() dipanggil!');
    alert('Button berhasil diklik!\n\nSekarang kita tahu button berfungsi.\nCek console browser untuk detail lebih lanjut.');
    
    // Test form elements
    const barangSelect = document.querySelector('select[name="barang_id"]');
    const jumlahInput = document.querySelector('input[name="jumlah_masuk"]');
    
    console.log('🔍 Form elements test:');
    console.log('- Barang select found:', barangSelect ? 'YES' : 'NO');
    console.log('- Jumlah input found:', jumlahInput ? 'YES' : 'NO');
    
    if (barangSelect) {
        console.log('- Barang options count:', barangSelect.options.length);
        console.log('- Selected value:', barangSelect.value);
    }
    
    if (jumlahInput) {
        console.log('- Jumlah value:', jumlahInput.value);
    }
};

console.log('🔴 END: JavaScript selesai loading...');
</script>
@endsection