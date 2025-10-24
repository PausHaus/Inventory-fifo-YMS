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
                            <li class="breadcrumb-item active" aria-current="page">Master User</li>
                        </ol>
                    </nav>
                </div>
                <div class="ms-auto">
                    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah User</button>
                </div>
            </div>
            <!-- end breadcrumb -->

            <h6 class="mb-0 text-uppercase">Master User/Login</h6>
            <hr>

            <div class="card">
                <div class="card-body">
                                <div class="alert alert-warning">
                                    <i class="bx bx-info-circle"></i> 
                                    <strong>Catatan Admin:</strong> User dengan role <strong>Admin</strong> tidak dapat dihapus untuk menjaga keamanan sistem. Namun data admin tetap dapat diedit.
                                </div>
                        <table id="example" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Terdaftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->username }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="badge 
                                            @if($user->role === 'admin') bg-danger
                                            @elseif($user->role === 'manajer') bg-warning text-dark
                                            @elseif($user->role === 'sales') bg-info
                                            @else bg-secondary
                                            @endif">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($user->id === Auth::user()->id)
                                            <span class="badge bg-success">Anda</span>
                                        @else
                                            <span class="badge bg-secondary">User</span>
                                        @endif
                                    </td>
                                    <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $user->id }}">Edit</button>
                                        @if($user->id !== Auth::user()->id && $user->role !== 'admin')
                                            <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $user->id }}" data-nama="{{ $user->name }}">Hapus</button>
                                            <form id="form-delete-{{ $user->id }}" method="POST" action="{{ route('users.destroy', $user->id) }}" style="display: none;">
                                                @csrf @method('DELETE')
                                            </form>
                                        @elseif($user->role === 'admin' && $user->id !== Auth::user()->id)
                                            <span class="badge bg-info">Admin Protected</span>
                                        @endif
                                    </td>
                                </tr>

                                <!-- Modal Edit -->
                                <div class="modal fade" id="modalEdit{{ $user->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <form method="POST" action="{{ route('users.update', $user->id) }}">
                                            @csrf @method('PUT')
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5>Edit User</h5>
                                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row mb-3">
                                                        <label class="col-sm-3 col-form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                                        <div class="col-sm-9">
                                                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required maxlength="100">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-3 col-form-label">Username <span class="text-danger">*</span></label>
                                                        <div class="col-sm-9">
                                                            <input type="text" name="username" class="form-control" value="{{ $user->username }}" required maxlength="20">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-3 col-form-label">Email <span class="text-danger">*</span></label>
                                                        <div class="col-sm-9">
                                                            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required maxlength="100" placeholder="nama@domain.com">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-3 col-form-label">Role</label>
                                                        <div class="col-sm-9">
                                                            <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" readonly style="background-color: #f8f9fa; color: #6c757d;">
                                                            <small class="text-muted">Role tidak dapat diubah untuk menjaga keamanan sistem</small>
                                                            <!-- Hidden field untuk menjaga role tetap sama -->
                                                            <input type="hidden" name="role" value="{{ $user->role }}">
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-3 col-form-label">Password Baru</label>
                                                        <div class="col-sm-9">
                                                            <input type="password" name="password" class="form-control" minlength="6" id="edit_password_{{ $user->id }}">
                                                            <small class="text-muted">Kosongkan jika tidak ingin mengubah password. Minimal 6 karakter jika diisi.</small>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-3 col-form-label">Konfirmasi Password</label>
                                                        <div class="col-sm-9">
                                                            <input type="password" name="password_confirmation" class="form-control" minlength="6" id="edit_password_confirmation_{{ $user->id }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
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
                    <form method="POST" action="{{ route('users.store') }}">
                        @csrf
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5>Tambah User Baru</h5>
                                <button class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required maxlength="100">
                                        <small class="text-muted">Maksimal 100 karakter</small>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Username <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="text" name="username" class="form-control" value="{{ old('username') }}" required maxlength="20">
                                        <small class="text-muted">Username untuk login (unik) - Maksimal 20 karakter</small>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Email <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required maxlength="100" placeholder="nama@domain.com">
                                        <small class="text-muted">Format: nama@domain.com</small>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Role <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <select name="role" class="form-control" required>
                                            <option value="">Pilih Role</option>
                                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin - Full Access (Semua Fitur)</option>
                                            <option value="manajer" {{ old('role') == 'manajer' ? 'selected' : '' }}>Manajer - Dashboard + Laporan</option>
                                            <option value="sales" {{ old('role') == 'sales' ? 'selected' : '' }}>Sales - Dashboard + Barang Keluar</option>
                                        </select>
                                        <small class="text-muted">
                                            <strong>Admin:</strong> Akses penuh ke semua fitur<br>
                                            <strong>Manajer:</strong> Dashboard dan Laporan<br>
                                            <strong>Sales:</strong> Dashboard dan Transaksi Barang Keluar
                                        </small>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Password <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="password" name="password" class="form-control" required minlength="6" id="password">
                                        <small class="text-muted">Minimal 6 karakter</small>
                                        <div class="invalid-feedback" id="password-feedback">
                                            Password terlalu pendek. Minimal 6 karakter.
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-3 col-form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="password" name="password_confirmation" class="form-control" required minlength="6" id="password_confirmation">
                                        <small class="text-muted">Ulangi password yang sama</small>
                                        <div class="invalid-feedback" id="confirmation-feedback">
                                            Konfirmasi password tidak cocok.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-primary" type="submit">Tambah User</button>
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

@if ($errors->any())
<script>
    let errorMessages = [];
    @foreach ($errors->all() as $error)
        errorMessages.push('{{ $error }}');
    @endforeach
    
    Swal.fire({
        icon: 'error',
        title: 'Validation Error!',
        html: '<ul style="text-align: left; margin: 0; padding-left: 20px;">' + 
              errorMessages.map(msg => '<li style="margin-bottom: 5px;">' + msg + '</li>').join('') + 
              '</ul>',
        confirmButtonText: 'OK'
    });
</script>
@endif

<script>
    // Password validation for add form
    document.getElementById('password').addEventListener('input', function() {
        const password = this.value;
        const feedback = document.getElementById('password-feedback');
        
        if (password.length > 0 && password.length < 6) {
            this.classList.add('is-invalid');
            feedback.style.display = 'block';
        } else {
            this.classList.remove('is-invalid');
            feedback.style.display = 'none';
        }
    });

    // Password confirmation validation for add form
    document.getElementById('password_confirmation').addEventListener('input', function() {
        const password = document.getElementById('password').value;
        const confirmation = this.value;
        const feedback = document.getElementById('confirmation-feedback');
        
        if (confirmation.length > 0 && password !== confirmation) {
            this.classList.add('is-invalid');
            feedback.style.display = 'block';
        } else {
            this.classList.remove('is-invalid');
            feedback.style.display = 'none';
        }
    });

    // Email validation
    document.querySelector('input[type="email"]').addEventListener('input', function() {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (this.value && !emailRegex.test(this.value)) {
            this.classList.add('is-invalid');
        } else {
            this.classList.remove('is-invalid');
        }
    });

    // Form submission validation
    document.querySelector('form[action="{{ route('users.store') }}"]').addEventListener('submit', function(e) {
        const requiredFields = this.querySelectorAll('[required]');
        let hasError = false;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                hasError = true;
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        // Check password length
        const password = document.getElementById('password');
        if (password.value && password.value.length < 6) {
            password.classList.add('is-invalid');
            hasError = true;
        }
        
        // Check password confirmation
        const passwordConfirmation = document.getElementById('password_confirmation');
        if (password.value !== passwordConfirmation.value) {
            passwordConfirmation.classList.add('is-invalid');
            hasError = true;
        }
        
        if (hasError) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Form Tidak Valid!',
                text: 'Mohon periksa dan lengkapi semua field yang diperlukan.',
                confirmButtonText: 'OK'
            });
        }
    });

    // Delete confirmation
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const nama = this.dataset.nama;

            Swal.fire({
                title: 'Yakin hapus user?',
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