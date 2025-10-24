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
                        <li class="breadcrumb-item active" aria-current="page">Data Barang Keluar</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Batch</button>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Data Barang Keluar</h6>
        <hr>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>Kode Keluar</th>
                                <th>Barang</th>
                                <th>Pelanggan</th>
                                <th>Jumlah Keluar</th>
                                <th>Tanggal Keluar</th>
                                <th>Dikeluarkan Oleh</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($barangKeluars as $keluar)
                            @php
                                // Group detail by barang untuk menghindari duplikasi tampilan
                                $groupedDetails = $keluar->detailBarangKeluars->groupBy('barang_id');
                                $totalJumlah = $keluar->detailBarangKeluars->sum('jumlah_keluar');
                            @endphp
                            <tr>
                                <td>{{ $keluar->kode_barang_keluar }}</td>
                                <td>
                                    @if($groupedDetails->count() == 1)
                                        @php $firstGroup = $groupedDetails->first(); @endphp
                                        <strong>{{ $firstGroup->first()->barang->nama_barang ?? 'N/A' }}</strong>
                                        <br><small class="text-muted">{{ $firstGroup->count() }} batch FIFO</small>
                                    @else
                                        <strong>Multiple Items</strong>
                                        <br><small class="text-muted">{{ $groupedDetails->count() }} jenis barang</small>
                                    @endif
                                </td>
                                <td>{{ $keluar->pelanggan->nama_pelanggan ?? 'N/A' }}</td>
                                <td>{{ number_format($totalJumlah) }}</td>
                                <td>{{ $keluar->tanggal_keluar->format('d/m/Y') }}</td>
                                <td>
                                    @if($keluar->user)
                                        <span class="badge bg-info">{{ $keluar->user->getNameWithRole() }}</span>
                                    @else
                                        <small class="text-muted">Sistem</small>
                                    @endif
                                </td>
                                <td>
                                    @if($keluar->keterangan)
                                        {{ $keluar->keterangan }}
                                    @else
                                        <small class="text-muted">FIFO: {{ $keluar->detailBarangKeluars->count() }} batch diambil</small>
                                    @endif
                                </td>
                                <td>
                                    <button class="btn btn-info btn-sm mb-1" data-bs-toggle="modal" data-bs-target="#detailModal{{ $keluar->kode_barang_keluar }}">
                                        <i class="bx bx-detail"></i> Detail
                                    </button>
                                    @if(Auth::user()->isAdmin())
                                    <button class="btn btn-danger btn-sm btn-delete" 
                                        data-id="{{ $keluar->kode_barang_keluar }}" 
                                        data-kode="{{ $keluar->kode_barang_keluar }}">Hapus</button>

                                    <form id="form-delete-{{ $keluar->kode_barang_keluar }}" method="POST" action="{{ route('barang-keluar.destroy', $keluar->kode_barang_keluar) }}" style="display:none">
                                        @csrf @method('DELETE')
                                    </form>
                                    @endif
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

<!-- Modal Tambah Batch -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Barang Keluar (Batch)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Form Input -->
                <form id="formTambahBarang">
                    <div class="row">
                        <!-- Preview Kode Barang Keluar -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kode Barang Keluar</label>
                            <input type="text" class="form-control bg-light" id="previewKode" readonly>
                            <small class="text-muted">Kode akan dibuat otomatis oleh sistem</small>
                        </div>

                        <!-- Tanggal Keluar -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Keluar <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_keluar" class="form-control" required readonly>
                            <small class="text-muted">Otomatis: hari ini</small>
                        </div>

                        <!-- Pelanggan -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pelanggan <span class="text-danger">*</span></label>
                            <select name="pelanggan_id" class="form-select" required>
                                <option value="">-- Pilih Pelanggan --</option>
                                @foreach($pelanggans as $pelanggan)
                                    <option value="{{ $pelanggan->kode_pelanggan }}">{{ $pelanggan->nama_pelanggan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Keterangan Global -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Keterangan Transaksi</label>
                            <textarea name="keterangan_transaksi" class="form-control" rows="2" placeholder="Keterangan untuk seluruh transaksi..."></textarea>
                        </div>
                    </div>

                    <hr>

                    <!-- Input Item Barang -->
                    <div class="row">
                        <h6>Detail Barang</h6>
                        
                        <!-- Barang -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Barang <span class="text-danger">*</span></label>
                            <select name="barang_id" class="form-select">
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs as $barang)
                                    <option value="{{ $barang->kode_barang }}" 
                                            data-nama="{{ $barang->nama_barang }}"
                                            data-stok="{{ $barang->stok_fifo ?? 0 }}">
                                        {{ $barang->nama_barang }} (Stok: {{ number_format($barang->stok_fifo ?? 0) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Jumlah Keluar -->
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Jumlah Keluar <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah_keluar" class="form-control" min="1" step="1">
                            <small class="text-muted stok-info">Pilih barang dulu</small>
                        </div>

                        <!-- Keterangan Item -->
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Keterangan Item</label>
                            <input type="text" name="keterangan_item" class="form-control" placeholder="Keterangan khusus item...">
                        </div>

                        <!-- Tombol Tambah -->
                        <div class="col-md-2 mb-3 d-flex align-items-end">
                            <button type="button" id="btnTambahKeList" class="btn btn-success w-100">
                                <i class="bx bx-plus"></i> Tambah
                            </button>
                        </div>
                    </div>
                </form>

                <hr>

                <!-- List Barang yang Akan Dikeluarkan -->
                <div id="listBarangContainer">
                    <h6>List Barang Keluar <span id="countItems" class="badge bg-primary">0</span></h6>
                    <div id="listBarang" class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                        <div class="text-center text-muted py-3">
                            <i class="bx bx-package bx-lg"></i>
                            <p>Belum ada barang ditambahkan</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btnSimpanSemua" class="btn btn-primary" disabled>
                    <i class="bx bx-save"></i> Simpan Semua (<span id="totalItems">0</span> item)
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Array untuk menyimpan list barang keluar
    let listBarangKeluar = [];

    // Update preview kode dan tanggal
    function updatePreviewKode() {
        $('#previewKode').val('{{ \App\Models\BarangKeluar::generateNextKode() }}');
        const today = new Date().toISOString().split('T')[0];
        $('input[name="tanggal_keluar"]').val(today);
    }

    // Fungsi validasi form
    function validateForm() {
        const errors = [];
        const pelangganId = $('select[name="pelanggan_id"]').val();
        const barangId = $('select[name="barang_id"]').val();
        const jumlahKeluar = parseInt($('input[name="jumlah_keluar"]').val());
        const stokTersedia = parseInt($('select[name="barang_id"] option:selected').data('stok') || 0);

        // Validasi pelanggan
        if (!pelangganId) {
            errors.push('Pelanggan harus dipilih');
        }

        // Validasi barang
        if (!barangId) {
            errors.push('Barang harus dipilih');
        }

        // Validasi jumlah
        if (!jumlahKeluar || jumlahKeluar < 1) {
            errors.push('Jumlah keluar harus diisi dan minimal 1');
        }

        // Validasi stok
        if (barangId && jumlahKeluar > stokTersedia) {
            errors.push(`Stok tidak mencukupi. Tersedia: ${stokTersedia.toLocaleString()}, diminta: ${jumlahKeluar.toLocaleString()}`);
        }

        // Cek duplikasi barang
        const existingItem = listBarangKeluar.find(item => item.barang_id === barangId);
        if (existingItem) {
            errors.push('Barang sudah ada dalam list. Silakan edit atau hapus item yang sudah ada.');
        }

        return {
            isValid: errors.length === 0,
            errorMessages: errors
        };
    }

    // Render list barang
    function renderListBarang() {
        const container = $('#listBarang');
        
        if (listBarangKeluar.length === 0) {
            container.html(`
                <div class="text-center text-muted py-3">
                    <i class="bx bx-package bx-lg"></i>
                    <p>Belum ada barang ditambahkan</p>
                </div>
            `);
            $('#btnSimpanSemua').prop('disabled', true);
        } else {
            let totalJumlah = 0;
            let tableHtml = `
                <table class="table table-sm table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th width="35%">Barang</th>
                            <th width="15%">Jumlah</th>
                            <th width="30%">Keterangan</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            listBarangKeluar.forEach((item, index) => {
                totalJumlah += item.jumlah_keluar;
                tableHtml += `
                    <tr>
                        <td>
                            <strong>${item.nama_barang}</strong>
                            <br><small class="text-muted">Stok: ${item.stok_tersedia.toLocaleString()}</small>
                        </td>
                        <td>
                            <span class="badge bg-primary">${item.jumlah_keluar.toLocaleString()}</span>
                        </td>
                        <td>
                            <small>${item.keterangan_item || '<em class="text-muted">-</em>'}</small>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm" onclick="hapusItem(${index})">
                                <i class="bx bx-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });

            tableHtml += `
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th>Total</th>
                            <th><span class="badge bg-success">${totalJumlah.toLocaleString()}</span></th>
                            <th colspan="2">${listBarangKeluar.length} item</th>
                        </tr>
                    </tfoot>
                </table>
            `;

            container.html(tableHtml);
            $('#btnSimpanSemua').prop('disabled', false);
        }

        // Update counters
        $('#countItems').text(listBarangKeluar.length);
        $('#totalItems').text(listBarangKeluar.length);
    }

    // Hapus item dari list
    function hapusItem(index) {
        Swal.fire({
            title: 'Hapus Item?',
            text: `Hapus ${listBarangKeluar[index].nama_barang} dari list?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                listBarangKeluar.splice(index, 1);
                renderListBarang();
                
                Swal.fire({
                    icon: 'success',
                    title: 'Item Dihapus!',
                    text: 'Item berhasil dihapus dari list',
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        });
    }

    // Reset form
    function resetForm() {
        $('select[name="barang_id"]').val('').trigger('change');
        $('input[name="jumlah_keluar"]').val('');
        $('input[name="keterangan_item"]').val('');
        $('.stok-info').text('Pilih barang dulu');
    }

    $(document).ready(function() {
        // Event: Perubahan barang
        $('select[name="barang_id"]').on('change', function() {
            const selectedOption = $(this).find('option:selected');
            const stok = parseInt(selectedOption.data('stok') || 0);
            const jumlahInput = $('input[name="jumlah_keluar"]');
            
            if ($(this).val()) {
                $('.stok-info').text(`Stok tersedia: ${stok.toLocaleString()}`);
                jumlahInput.attr('max', stok);
                jumlahInput.prop('disabled', false);
            } else {
                $('.stok-info').text('Pilih barang dulu');
                jumlahInput.prop('disabled', true);
                jumlahInput.val('');
            }
        });

        // Event: Tambah ke list
        $('#btnTambahKeList').off('click').on('click', function() {
            console.log('🔵 Button Tambah ke List diklik!');
            
            const validation = validateForm();
            
            if (!validation.isValid) {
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
                jumlah_keluar: parseInt($('input[name="jumlah_keluar"]').val()),
                stok_tersedia: parseInt($('select[name="barang_id"] option:selected').data('stok')),
                keterangan_item: $('input[name="keterangan_item"]').val() || null
            };

            // Tambah ke array
            listBarangKeluar.push(formData);

            // Re-render list
            renderListBarang();
            resetForm();

            // Notifikasi
            Swal.fire({
                icon: 'success',
                title: 'Item Ditambahkan!',
                text: `${formData.nama_barang} berhasil ditambahkan ke list`,
                timer: 1500,
                showConfirmButton: false
            });
        });

        // Event: Simpan semua
        $('#btnSimpanSemua').off('click').on('click', function() {
            // Validasi list tidak kosong
            if (listBarangKeluar.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'List Kosong!',
                    text: 'Tambahkan minimal 1 barang sebelum menyimpan',
                    confirmButtonText: 'OK'
                });
                return;
            }

            // Validasi pelanggan sudah dipilih
            const pelangganId = $('select[name="pelanggan_id"]').val();
            if (!pelangganId) {
                Swal.fire({
                    icon: 'error',
                    title: 'Pelanggan Belum Dipilih!',
                    text: 'Silakan pilih pelanggan terlebih dahulu',
                    confirmButtonText: 'OK'
                });
                return;
            }

            Swal.fire({
                title: 'Simpan Semua Data?',
                text: `Simpan ${listBarangKeluar.length} item barang keluar ke database?`,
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
                        url: '{{ route("barang-keluar.store") }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            pelanggan_id: $('select[name="pelanggan_id"]').val(),
                            tanggal_keluar: $('input[name="tanggal_keluar"]').val(),
                            keterangan_transaksi: $('textarea[name="keterangan_transaksi"]').val(),
                            batch_items: listBarangKeluar
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: `${listBarangKeluar.length} item barang keluar berhasil disimpan`,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                // Reset dan tutup modal
                                listBarangKeluar = [];
                                renderListBarang();
                                resetForm();
                                $('select[name="pelanggan_id"]').val('');
                                $('textarea[name="keterangan_transaksi"]').val('');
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
    });

    // Update preview saat modal dibuka
    $('#modalTambah').on('show.bs.modal', function () {
        updatePreviewKode();
        renderListBarang();
        resetForm();
    });

    // Real-time validation untuk jumlah keluar
    $('input[name="jumlah_keluar"]').on('input', function() {
        let value = parseInt($(this).val());
        const max = parseInt($(this).attr('max'));
        
        if (value < 1 && $(this).val() !== '') {
            $(this).val(1);
        }
        
        if (value > max) {
            $(this).val(max);
            Swal.fire({
                icon: 'warning',
                title: 'Melebihi Stok!',
                text: `Jumlah maksimal: ${max.toLocaleString()}`,
                timer: 2000,
                showConfirmButton: false
            });
        }
    });

    // Delete confirmation
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const kode = this.dataset.kode;

            Swal.fire({
                title: 'Yakin hapus transaksi?',
                text: `Kode: ${kode} - Stok akan dikembalikan`,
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