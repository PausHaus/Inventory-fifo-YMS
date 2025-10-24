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

                <!-- Modal Tambah -->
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
                                $totalJumlah = $keluar->detailBarangKeluars->sum('jumlah');
                            @endphp
                            <tr>
                                <td><strong>{{ $keluar->kode_barang_keluar }}</strong></td>
                                <td>
                                    @if($groupedDetails->count() > 0)
                                        @foreach($groupedDetails as $barangId => $details)
                                            @php
                                                $barang = $details->first()->barang;
                                                $totalPerBarang = $details->sum('jumlah');
                                            @endphp
                                            <div class="mb-1">
                                                <strong>{{ $barang->nama_barang ?? 'N/A' }}</strong>
                                                <small class="text-muted">({{ number_format($totalPerBarang) }} unit)</small>
                                            </div>
                                        @endforeach
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $keluar->pelanggan->nama_pelanggan ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ number_format($totalJumlah) }} Total</span>
                                    @if($groupedDetails->count() > 1)
                                        <br><small class="text-muted">{{ $groupedDetails->count() }} jenis barang</small>
                                    @endif
                                </td>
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
                                                        <table class="table table-sm">
                                                            <thead>
                                                                <tr>
                                                                    <th>Barang</th>
                                                                    <th>Jumlah</th>
                                                                    <th>Batch Info</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($keluar->detailBarangKeluars as $detail)
                                                                <tr>
                                                                    <td>{{ $detail->barang->nama_barang ?? 'N/A' }}</td>
                                                                    <td>{{ number_format($detail->jumlah) }}</td>
                                                                    <td><small class="text-muted">{{ $detail->keterangan ?? 'FIFO Batch' }}</small></td>
                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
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
// Update stok info saat barang dipilih
document.querySelector('select[name="barang_id"]').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const stok = selectedOption.dataset.stok || 0;
    
    // Update info stok (jika ada elemen untuk menampilkan)
    const stokInfo = document.querySelector('.stok-info');
    if (stokInfo) {
        stokInfo.textContent = `Stok tersedia: ${parseInt(stok).toLocaleString()}`;
    }
    
    // Update max value untuk input jumlah
    const jumlahInput = document.querySelector('input[name="jumlah_keluar"]');
    if (jumlahInput) {
        jumlahInput.max = stok;
        jumlahInput.setAttribute('title', `Maksimal: ${parseInt(stok).toLocaleString()}`);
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

// Form validation yang lebih ketat
document.querySelector('form').addEventListener('submit', function(e) {
    const barangSelect = this.querySelector('select[name="barang_id"]');
    const pelangganSelect = this.querySelector('select[name="pelanggan_id"]');
    const jumlahInput = this.querySelector('input[name="jumlah_keluar"]');
    
    // Validasi barang wajib dipilih
    if (barangSelect.value === '') {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Barang Wajib Dipilih',
            text: 'Silakan pilih barang terlebih dahulu'
        });
        barangSelect.focus();
        return;
    }
    
    // Validasi pelanggan wajib dipilih
    if (pelangganSelect.value === '') {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Pelanggan Wajib Dipilih',
            text: 'Silakan pilih pelanggan'
        });
        pelangganSelect.focus();
        return;
    }
    
    // Validasi jumlah keluar
    const jumlahKeluar = parseInt(jumlahInput.value || 0);
    if (jumlahKeluar <= 0) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Jumlah Tidak Valid',
            text: 'Jumlah keluar harus lebih dari 0 (nol)'
        });
        jumlahInput.focus();
        return;
    }
    
    // Validasi stok mencukupi
    const stokTersedia = parseInt(barangSelect.options[barangSelect.selectedIndex].dataset.stok || 0);
    if (jumlahKeluar > stokTersedia) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Stok Tidak Mencukupi',
            text: `Stok tersedia: ${stokTersedia.toLocaleString()}, diminta: ${jumlahKeluar.toLocaleString()}`
        });
        jumlahInput.focus();
        return;
    }
});

// Validasi real-time pada input jumlah
document.querySelector('input[name="jumlah_keluar"]').addEventListener('input', function() {
    const value = parseInt(this.value);
    
    // Cegah nilai negatif atau nol
    if (value <= 0) {
        this.setCustomValidity('Jumlah harus lebih dari 0');
        this.classList.add('is-invalid');
    } else {
        this.setCustomValidity('');
        this.classList.remove('is-invalid');
        
        // Cek stok jika barang sudah dipilih
        const barangSelect = document.querySelector('select[name="barang_id"]');
        if (barangSelect.value !== '') {
            const stokTersedia = parseInt(barangSelect.options[barangSelect.selectedIndex].dataset.stok || 0);
            if (value > stokTersedia) {
                this.setCustomValidity(`Melebihi stok tersedia (${stokTersedia})`);
                this.classList.add('is-invalid');
            }
        }
    }
    
    // Update tombol submit
    updateSubmitButton();
});

// Function untuk mengaktifkan/menonaktifkan tombol submit
function updateSubmitButton() {
    const barangSelect = document.querySelector('select[name="barang_id"]');
    const pelangganSelect = document.querySelector('select[name="pelanggan_id"]');
    const jumlahInput = document.querySelector('input[name="jumlah_keluar"]');
    const submitBtn = document.getElementById('submitBtn');
    
    const isValid = barangSelect.value !== '' && 
                   pelangganSelect.value !== '' && 
                   jumlahInput.value !== '' && 
                   parseInt(jumlahInput.value) > 0;
    
    if (isValid) {
        submitBtn.disabled = false;
        submitBtn.classList.remove('btn-secondary');
        submitBtn.classList.add('btn-primary');
    } else {
        submitBtn.disabled = true;
        submitBtn.classList.remove('btn-primary');
        submitBtn.classList.add('btn-secondary');
    }
}

// Event listeners untuk real-time validation
document.querySelector('select[name="barang_id"]').addEventListener('change', updateSubmitButton);
document.querySelector('select[name="pelanggan_id"]').addEventListener('change', updateSubmitButton);

// Reset form saat modal ditutup
document.getElementById('modalTambah').addEventListener('hidden.bs.modal', function () {
    this.querySelector('form').reset();
    updateSubmitButton();
    document.querySelector('.stok-info').textContent = 'Pilih barang terlebih dahulu untuk melihat stok';
});
</script>
@endsection
