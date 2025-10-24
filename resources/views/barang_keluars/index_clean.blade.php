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
                <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah</button>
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
                                // Ambil total jumlah dari detail
                                $totalJumlah = $keluar->detailBarangKeluars->sum('jumlah');
                                $firstDetail = $keluar->detailBarangKeluars->first();
                            @endphp
                            <tr>
                                <td>{{ $keluar->kode_barang_keluar }}</td>
                                <td>
                                    @if($firstDetail && $firstDetail->barang)
                                        <strong>{{ $firstDetail->barang->nama_barang }}</strong>
                                        <br><small class="text-muted">{{ $keluar->detailBarangKeluars->count() }} batch FIFO</small>
                                    @else
                                        <em class="text-muted">Data barang tidak tersedia</em>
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

                                    <!-- Modal Detail FIFO -->
                                    <div class="modal fade" id="detailModal{{ $keluar->kode_barang_keluar }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Detail FIFO - {{ $keluar->kode_barang_keluar }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-sm table-bordered">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th>Barang</th>
                                                                    <th>Jumlah</th>
                                                                    <th>Batch Info</th>
                                                                    <th>Keterangan</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($keluar->detailBarangKeluars as $detail)
                                                                <tr>
                                                                    <td>
                                                                        <strong>{{ $detail->barang->nama_barang ?? 'N/A' }}</strong>
                                                                        <br><small class="text-muted">{{ $detail->barang_id }}</small>
                                                                    </td>
                                                                    <td>
                                                                        <span class="badge bg-primary">{{ number_format($detail->jumlah) }}</span>
                                                                    </td>
                                                                    <td>
                                                                        @if($detail->batch_info['is_fifo'])
                                                                            <small class="text-success">
                                                                                <i class="bx bx-check-circle"></i> FIFO
                                                                                <br>{{ $detail->batch_info['batch_code'] }}
                                                                            </small>
                                                                        @else
                                                                            <small class="text-muted">Manual</small>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        <small>{{ $detail->keterangan ?? '-' }}</small>
                                                                    </td>
                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                            <tfoot class="table-light">
                                                                <tr>
                                                                    <th>Total</th>
                                                                    <th><span class="badge bg-success">{{ number_format($keluar->detailBarangKeluars->sum('jumlah')) }}</span></th>
                                                                    <th colspan="2">{{ $keluar->detailBarangKeluars->count() }} batch record(s)</th>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                    
                                                    <div class="mt-3">
                                                        <h6>Informasi Transaksi:</h6>
                                                        <ul class="list-unstyled">
                                                            <li><strong>Pelanggan:</strong> {{ $keluar->pelanggan->nama_pelanggan ?? 'N/A' }}</li>
                                                            <li><strong>Tanggal:</strong> {{ $keluar->tanggal_keluar->format('d/m/Y H:i') }}</li>
                                                            <li><strong>Dikeluarkan oleh:</strong> {{ $keluar->user->getNameWithRole() ?? 'Sistem' }}</li>
                                                            @if($keluar->keterangan)
                                                            <li><strong>Keterangan:</strong> {{ $keluar->keterangan }}</li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                </div>
                                            </div>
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

        <!-- Modal Tambah Single Item -->
        <div class="modal fade" id="modalTambah" tabindex="-1">
            <div class="modal-dialog">
                <form method="POST" action="{{ route('barang-keluar.store') }}">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5>Tambah Barang Keluar</h5>
                            <button class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <!-- Preview Kode Barang Keluar (Auto-generated) -->
                            <div class="row mb-3">
                                <label class="col-sm-4 col-form-label">Kode Keluar</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control bg-light" 
                                           value="{{ \App\Models\BarangKeluar::generateNextKode() }}" 
                                           readonly>
                                    <small class="text-muted">Kode akan dibuat otomatis oleh sistem</small>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <label class="col-sm-4 col-form-label">Barang <span class="text-danger">*</span></label>
                                <div class="col-sm-8">
                                    <select name="barang_id" class="form-control @error('barang_id') is-invalid @enderror" required>
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach($barangs as $barang)
                                            <option value="{{ $barang->kode_barang }}" 
                                                    data-stok="{{ $barang->stok_fifo ?? 0 }}"
                                                    {{ old('barang_id') == $barang->kode_barang ? 'selected' : '' }}>
                                                {{ $barang->nama_barang }} (Stok: {{ number_format($barang->stok_fifo ?? 0) }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('barang_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-4 col-form-label">Pelanggan <span class="text-danger">*</span></label>
                                <div class="col-sm-8">
                                    <select name="pelanggan_id" class="form-control @error('pelanggan_id') is-invalid @enderror" required>
                                        <option value="">-- Pilih Pelanggan --</option>
                                        @foreach($pelanggans as $pelanggan)
                                            <option value="{{ $pelanggan->kode_pelanggan }}" {{ old('pelanggan_id') == $pelanggan->kode_pelanggan ? 'selected' : '' }}>
                                                {{ $pelanggan->nama_pelanggan }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('pelanggan_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-4 col-form-label">Jumlah Keluar <span class="text-danger">*</span></label>
                                <div class="col-sm-8">
                                    <input type="number" name="jumlah_keluar" 
                                           class="form-control @error('jumlah_keluar') is-invalid @enderror" 
                                           min="1" max="999999" step="1" 
                                           value="{{ old('jumlah_keluar') }}" 
                                           oninput="this.value = Math.abs(this.value)" 
                                           onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                           required>
                                    <small class="text-muted stok-info">Pilih barang terlebih dahulu untuk melihat stok</small>
                                    @error('jumlah_keluar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-4 col-form-label">Tanggal Keluar <span class="text-danger">*</span></label>
                                <div class="col-sm-8">
                                    <input type="date" name="tanggal_keluar" 
                                           class="form-control @error('tanggal_keluar') is-invalid @enderror" 
                                           value="{{ date('Y-m-d') }}" 
                                           max="{{ date('Y-m-d') }}" required readonly>
                                    <small class="text-muted">Tanggal otomatis: hari ini ({{ date('d/m/Y') }})</small>
                                    @error('tanggal_keluar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-4 col-form-label">Keterangan</label>
                                <div class="col-sm-8">
                                    <textarea name="keterangan" 
                                              class="form-control @error('keterangan') is-invalid @enderror" 
                                              rows="3" maxlength="255" 
                                              placeholder="Keterangan opsional...">{{ old('keterangan') }}</textarea>
                                    <small class="text-muted">Maksimal 255 karakter (opsional)</small>
                                    @error('keterangan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                                <i class="bx bx-save"></i> Simpan Transaksi
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Real-time stock validation when barang is selected
    $('select[name="barang_id"]').on('change', function() {
        const selectedOption = $(this).find('option:selected');
        const stok = parseInt(selectedOption.data('stok') || 0);
        const jumlahInput = $('input[name="jumlah_keluar"]');
        
        if ($(this).val()) {
            $('.stok-info').text(`Stok tersedia: ${stok.toLocaleString()}`);
            jumlahInput.attr('max', stok);
            jumlahInput.prop('disabled', false);
            
            // Enable submit button if all required fields are filled
            validateForm();
        } else {
            $('.stok-info').text('Pilih barang terlebih dahulu untuk melihat stok');
            jumlahInput.prop('disabled', true);
            jumlahInput.val('');
            $('#submitBtn').prop('disabled', true);
        }
    });

    // Real-time validation for all required fields
    $('select[name="barang_id"], select[name="pelanggan_id"], input[name="jumlah_keluar"]').on('change input', function() {
        validateForm();
    });

    // Validate jumlah input tidak melebihi stok
    $('input[name="jumlah_keluar"]').on('input', function() {
        const value = parseInt($(this).val());
        const max = parseInt($(this).attr('max'));
        
        if (value > max && max > 0) {
            $(this).val(max);
            Swal.fire({
                icon: 'warning',
                title: 'Melebihi Stok!',
                text: `Jumlah maksimal: ${max.toLocaleString()}`,
                timer: 2000,
                showConfirmButton: false
            });
        }
        
        validateForm();
    });

    function validateForm() {
        const barangId = $('select[name="barang_id"]').val();
        const pelangganId = $('select[name="pelanggan_id"]').val();
        const jumlahKeluar = parseInt($('input[name="jumlah_keluar"]').val());
        
        const isValid = barangId && pelangganId && jumlahKeluar > 0;
        $('#submitBtn').prop('disabled', !isValid);
    }

    // Delete confirmation
    $('.btn-delete').on('click', function() {
        const id = $(this).data('id');
        const kode = $(this).data('kode');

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
                $(`#form-delete-${id}`).submit();
            }
        });
    });
});
</script>
@endsection