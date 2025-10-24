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
// Test dasar JavaScript
console.log('🔴 START: JavaScript mulai loading...');

$(document).ready(function() {
    console.log('🚀 DOM Ready - JavaScript loaded successfully!');
    console.log('📍 jQuery version:', $.fn.jquery);
    
    // Test apakah button ada
    setTimeout(function() {
        const btnExists = $('#btnTambahKeList').length > 0;
        const modalExists = $('#modalTambah').length > 0;
        const formExists = $('#formTambahBarang').length > 0;
        
        console.log('🎯 Button Tambah ke List found:', btnExists ? 'YES' : 'NO');
        console.log('📱 Modal Tambah found:', modalExists ? 'YES' : 'NO');
        console.log('📝 Form found:', formExists ? 'YES' : 'NO');
        
        if (btnExists) {
            console.log('✅ Button HTML:', $('#btnTambahKeList')[0].outerHTML);
        } else {
            console.error('❌ MASALAH: Button #btnTambahKeList tidak ditemukan!');
            console.log('📋 Semua button yang ada:');
            $('button').each(function(i, btn) {
                console.log(`Button ${i+1}:`, btn.outerHTML);
            });
            return;
        }
        
        // Event handler sederhana untuk test
        $('#btnTambahKeList').off('click').on('click', function(e) {
            e.preventDefault();
            console.log('🔵 KLIK BERHASIL! Button Tambah ke List diklik!');
            
            alert('Button berhasil diklik! Cek console untuk detail.');
            
            // Test ambil nilai form
            const barangId = $('select[name="barang_id"]').val();
            const jumlah = $('input[name="jumlah_masuk"]').val();
            const tanggal = $('input[name="tanggal_masuk"]').val();
            
            console.log('📦 Test data form:');
            console.log('- Barang ID:', barangId);
            console.log('- Jumlah:', jumlah);
            console.log('- Tanggal:', tanggal);
            
            if (!barangId) {
                alert('Pilih barang dulu!');
                return;
            }
            
            if (!jumlah || jumlah < 1) {
                alert('Isi jumlah yang valid!');
                return;
            }
            
            alert('Data valid! Siap ditambahkan ke list.');
        });
        
        console.log('✅ Event handler berhasil dipasang!');
        
    }, 1000); // Delay 1 detik untuk memastikan DOM lengkap
    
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
});

console.log('🔴 END: JavaScript selesai loading...');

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
</script>
@endsection
    
    console.log('📋 List barang masuk initialized:', listBarangMasuk);

    // Generate preview kode barang masuk
    function updatePreviewKode() {
        const today = new Date();
        const day = String(today.getDate()).padStart(2, '0');
        const month = String(today.getMonth() + 1).padStart(2, '0');
        const year = today.getFullYear();
        const previewKode = `IN${day}${month}${year}-x`;
        $('#preview_kode').val(previewKode);
    }

    // Reset form input
    function resetForm() {
        $('#formTambahBarang')[0].reset();
        $('#formTambahBarang .is-invalid').removeClass('is-invalid');
        $('input[name="tanggal_masuk"]').val(new Date().toISOString().split('T')[0]);
        updatePreviewKode();
    }

    // Render list barang
    function renderListBarang() {
        const container = $('#listBarang');
        const emptyState = $('#emptyState');
        const countItems = $('#countItems');
        const totalItems = $('#totalItems');
        const btnSimpanSemua = $('#btnSimpanSemua');
        const btnClearAll = $('#btnClearAll');

        if (listBarangMasuk.length === 0) {
            emptyState.show();
            btnSimpanSemua.prop('disabled', true);
            btnClearAll.hide();
        } else {
            emptyState.hide();
            btnSimpanSemua.prop('disabled', false);
            btnClearAll.show();

            let html = '<div class="table-responsive">';
            html += '<table class="table table-sm table-bordered mb-0">';
            html += '<thead class="table-light">';
            html += '<tr><th width="5%">#</th><th>Barang</th><th width="15%">Jumlah</th><th width="25%">Keterangan</th><th width="10%">Aksi</th></tr>';
            html += '</thead><tbody>';

            listBarangMasuk.forEach((item, index) => {
                html += `<tr>
                    <td>${index + 1}</td>
                    <td><strong>${item.nama_barang}</strong><br><small class="text-muted">${item.barang_id}</small></td>
                    <td><span class="badge bg-primary">${item.jumlah_masuk}</span></td>
                    <td>${item.keterangan || '<em class="text-muted">-</em>'}</td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm" onclick="hapusItem(${index})">
                            <i class="bx bx-trash"></i>
                        </button>
                    </td>
                </tr>`;
            });

            html += '</tbody></table></div>';
            
            const summary = `<div class="mt-2 p-2 bg-light rounded">
                <small><strong>Total Items:</strong> ${listBarangMasuk.length} | 
                <strong>Total Quantity:</strong> ${listBarangMasuk.reduce((sum, item) => sum + parseInt(item.jumlah_masuk), 0)}</small>
            </div>`;
            
            container.html(html + summary);
        }

        countItems.text(listBarangMasuk.length);
        totalItems.text(listBarangMasuk.length);
    }

    // Hapus item dari list
    window.hapusItem = function(index) {
        Swal.fire({
            title: 'Hapus Item?',
            text: `Hapus "${listBarangMasuk[index].nama_barang}" dari list?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                listBarangMasuk.splice(index, 1);
                renderListBarang();
                Swal.fire({
                    icon: 'success',
                    title: 'Item dihapus!',
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        });
    };

    // Validasi form input
    function validateForm() {
        let isValid = true;
        let errorMessages = [];

        // Reset previous validation
        $('#formTambahBarang .is-invalid').removeClass('is-invalid');

        // Validasi Barang
        const barangId = $('select[name="barang_id"]').val();
        const namaBarang = $('select[name="barang_id"] option:selected').data('nama');
        
        if (!barangId) {
            isValid = false;
            errorMessages.push('Barang wajib dipilih');
            $('select[name="barang_id"]').addClass('is-invalid');
        } else {
            // Cek apakah barang sudah ada di list
            const existingItem = listBarangMasuk.find(item => item.barang_id === barangId);
            if (existingItem) {
                isValid = false;
                errorMessages.push(`Barang "${namaBarang}" sudah ada di list`);
                $('select[name="barang_id"]').addClass('is-invalid');
            }
        }

        // Validasi Jumlah Masuk
        const jumlahMasuk = parseInt($('input[name="jumlah_masuk"]').val());
        if (!jumlahMasuk || jumlahMasuk < 1) {
            isValid = false;
            errorMessages.push('Jumlah masuk minimal 1');
            $('input[name="jumlah_masuk"]').addClass('is-invalid');
        }

        // Validasi Tanggal
        const tanggalMasuk = $('input[name="tanggal_masuk"]').val();
        if (!tanggalMasuk) {
            isValid = false;
            errorMessages.push('Tanggal masuk wajib diisi');
            $('input[name="tanggal_masuk"]').addClass('is-invalid');
        }

        return { isValid, errorMessages };
    }

    // Initialize saat DOM ready
    updatePreviewKode();
    renderListBarang();
    
    // Event: Modal shown - reset form dan update preview
    $('#modalTambah').on('shown.bs.modal', function() {
        console.log('📤 Modal Tambah dibuka');
        resetForm();
        updatePreviewKode();
        renderListBarang();
        $('select[name="barang_id"]').focus();
    });

    // Event: Tambah ke list
    $('#btnTambahKeList').on('click', function() {
        console.log('🔵 Button Tambah ke List diklik!');
        
        const validation = validateForm();
        console.log('🔍 Validation result:', validation);
        
        if (!validation.isValid) {
            console.log('❌ Validation failed:', validation.errorMessages);
            Swal.fire({
                icon: 'error',
                title: 'Data Tidak Valid!',
                html: '<ul style="text-align: left; padding-left: 20px;">' + 
                      validation.errorMessages.map(msg => '<li>' + msg + '</li>').join('') + 
                      '</ul>',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Ambil data dari form
        const formData = {
            barang_id: $('select[name="barang_id"]').val(),
            nama_barang: $('select[name="barang_id"] option:selected').data('nama'),
            jumlah_masuk: parseInt($('input[name="jumlah_masuk"]').val()),
            tanggal_masuk: $('input[name="tanggal_masuk"]').val(),
            keterangan: $('textarea[name="keterangan"]').val().trim() || null,
        };

        console.log('📦 Form data:', formData);

        // Tambah ke list
        listBarangMasuk.push(formData);
        console.log('📋 List sekarang:', listBarangMasuk);
        
        // Render ulang list
        renderListBarang();
        
        // Reset form
        resetForm();
        
        // Success notification
        Swal.fire({
            icon: 'success',
            title: 'Item Ditambahkan!',
            text: `"${formData.nama_barang}" berhasil ditambahkan ke list`,
            timer: 1500,
            showConfirmButton: false
        });

        // Focus ke select barang
        $('select[name="barang_id"]').focus();
    });

    // Event: Reset form
    $('#btnResetForm').on('click', function() {
        resetForm();
    });

    // Event: Clear all items
    $('#btnClearAll').on('click', function() {
        if (listBarangMasuk.length === 0) return;

        Swal.fire({
            title: 'Hapus Semua Item?',
            text: `Hapus semua ${listBarangMasuk.length} item dari list?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus semua!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc3545'
        }).then((result) => {
            if (result.isConfirmed) {
                listBarangMasuk = [];
                renderListBarang();
                resetForm();
                Swal.fire({
                    icon: 'success',
                    title: 'Semua Item Dihapus!',
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        });
    });

    // Event: Simpan semua ke database  
    $('#btnSimpanSemua').on('click', function() {
        if (listBarangMasuk.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'List Kosong!',
                text: 'Tambahkan minimal satu item ke list terlebih dahulu',
                confirmButtonText: 'OK'
            });
            return;
        }

        Swal.fire({
            title: 'Simpan Semua Data?',
            text: `Simpan ${listBarangMasuk.length} item barang masuk ke database?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, simpan!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#198754'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Menyimpan Data...',
                    text: 'Mohon tunggu sebentar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Submit data via AJAX
                $.ajax({
                    url: '{{ route("barang-masuk.store") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        batch_items: listBarangMasuk
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: `${listBarangMasuk.length} item barang masuk berhasil disimpan`,
                            confirmButtonText: 'OK'
                        }).then(() => {
                            // Reset dan tutup modal
                            listBarangMasuk = [];
                            renderListBarang();
                            resetForm();
                            $('#modalTambah').modal('hide');
                            
                            // Refresh halaman
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        let errorMessage = 'Terjadi kesalahan saat menyimpan data';
                        
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Menyimpan!',
                            text: errorMessage,
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    });

    // Update preview saat modal dibuka
    $('#modalTambah').on('show.bs.modal', function () {
        const today = new Date().toISOString().split('T')[0];
        $('input[name="tanggal_masuk"]').val(today);
        updatePreviewKode();
        renderListBarang();
        resetForm();
    });

    // Real-time validation untuk jumlah masuk
    $('input[name="jumlah_masuk"]').on('input', function() {
        let value = parseInt($(this).val());
        if (value < 1 && $(this).val() !== '') {
            $(this).val(1);
            $(this).addClass('is-invalid');
            setTimeout(() => {
                $(this).removeClass('is-invalid');
            }, 2000);
        } else {
            $(this).removeClass('is-invalid');
        }
    });

    // Handle form hapus
    document.querySelectorAll('.form-hapus').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Hapus Data?',
                text: "Data tidak bisa dikembalikan!",
                icon: 'warning',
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

});

console.log('🔴 END: JavaScript selesai loading...');
</script>
@endsection
