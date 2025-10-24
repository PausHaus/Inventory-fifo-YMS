<!doctype html>
<html lang="en">

<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="assets/images/favicon-32x32.png" type="image/png" />
	<!--plugins-->
	<link href="{{ asset('assets/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet" />
	<link href="{{ asset('assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet" />
	<link href="{{ asset('assets/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet" />
	<!-- loader-->
	<link href="{{ asset('assets/css/pace.min.css') }}" rel="stylesheet" />
	<script src="{{ asset('assets/js/pace.min.js') }}"></script>
	<!-- Bootstrap CSS -->
	<link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
	<link href="{{ asset('assets/css/bootstrap-extended.css') }}" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&amp;display=swap" rel="stylesheet">
	<link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
	<link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">
	<style>
		.is-valid {
			border-color: #28a745 !important;
		}
		.is-invalid {
			border-color: #dc3545 !important;
		}
		.invalid-feedback {
			display: block !important;
			color: #dc3545;
			font-size: 0.875em;
			margin-top: 0.25rem;
		}
		.valid-feedback {
			display: block !important;
			color: #28a745;
			font-size: 0.875em;
			margin-top: 0.25rem;
		}
	</style>
	<title>Daftar Akun - PT. YAKIN MAJU SENTOSA BANDUNG</title>
</head>

<body class="">
	<!--wrapper-->
	<div class="wrapper">
		<div class="section-authentication-cover">
			<div class="">
				<div class="row g-0">

					<div class="col-12 col-xl-7 col-xxl-8 auth-cover-left align-items-center justify-content-center d-none d-xl-flex">
                        <div class="card shadow-none bg-transparent shadow-none rounded-0 mb-0">
							<div class="card-body">
                                 <img src="assets/images/login-images/login-cover.svg" class="img-fluid auth-img-cover-login" width="650" alt=""/>
							</div>
						</div>
					</div>

					<div class="col-12 col-xl-5 col-xxl-4 auth-cover-right align-items-center justify-content-center">
						<div class="card rounded-0 m-3 shadow-none bg-transparent mb-0">
							<div class="card-body p-sm-5">
								<div class="">
									<div class="mb-3 text-center">
										<img src="{{ asset('logo.png') }}" width="60" alt="">
									</div>
									<div class="text-center mb-4">
										<h5 class="">Daftar Akun Sales</h5>
										<p class="mb-0">Buat akun baru untuk akses sistem inventory</p>
									</div>
									<div class="form-body">
                                        @if ($errors->any())
                                            <div class="alert alert-danger">
                                                <ul class="mb-0">
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        <form class="row g-3" method="POST" action="{{ route('register.post') }}">
                                            @csrf
                                            
											<div class="col-12">
												<label for="inputName" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
												<input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                       id="inputName" 
                                                       name="name" 
                                                       value="{{ old('name') }}"
                                                       placeholder="Masukkan nama lengkap" 
                                                       required>
											</div>

											<div class="col-12">
												<label for="inputEmail" class="form-label">Email <span class="text-danger">*</span></label>
												<input type="email" class="form-control @error('email') is-invalid @enderror" 
                                                       id="inputEmail" 
                                                       name="email" 
                                                       value="{{ old('email') }}"
                                                       placeholder="nama@email.com" 
                                                       pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}"
                                                       title="Format email: nama@domain.com"
                                                       required>
                                                <small class="text-muted">Username akan dibuat otomatis dari email</small>
                                                <div id="email-feedback" class="invalid-feedback"></div>
											</div>

											<div class="col-12">
												<label for="inputPassword" class="form-label">Password <span class="text-danger">*</span></label>
												<div class="input-group" id="show_hide_password">
													<input type="password" class="form-control border-end-0 @error('password') is-invalid @enderror" 
                                                           name="password" 
                                                           id="inputPassword" 
                                                           placeholder="Minimal 6 karakter"
                                                           required> 
                                                    <a href="javascript:;" class="input-group-text bg-transparent">
                                                        <i class="bx bx-hide"></i>
                                                    </a>
												</div>
											</div>

											<div class="col-12">
												<label for="inputPasswordConfirm" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
												<div class="input-group" id="show_hide_password_confirm">
													<input type="password" class="form-control border-end-0 @error('password_confirmation') is-invalid @enderror" 
                                                           name="password_confirmation" 
                                                           id="inputPasswordConfirm" 
                                                           placeholder="Ulangi password"
                                                           required> 
                                                    <a href="javascript:;" class="input-group-text bg-transparent">
                                                        <i class="bx bx-hide"></i>
                                                    </a>
												</div>
											</div>

                                            <div class="col-12">
                                                <div class="alert alert-info">
                                                    <i class="bx bx-info-circle"></i>
                                                    <strong>Info:</strong> Akun akan didaftarkan dengan role <strong>Sales</strong>
                                                </div>
                                            </div>

											<div class="col-12">
												<div class="d-grid">
													<button type="submit" class="btn btn-primary">Daftar Akun</button>
												</div>
											</div>

											<div class="col-12">
												<div class="text-center">
													<p class="mb-0">Sudah punya akun? 
														<a href="{{ route('login') }}" class="text-primary">Login disini</a>
													</p>
												</div>
											</div>
											
										</form>
									</div>
								</div>
							</div>
						</div>
					</div>

				</div>
				<!--end row-->
			</div>
		</div>
	</div>
	<!--end wrapper-->
	
	<!-- Bootstrap JS -->
	<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
	<!--plugins-->
	<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
	<script src="{{ asset('assets/plugins/simplebar/js/simplebar.min.js') }}"></script>
	<script src="{{ asset('assets/plugins/metismenu/js/metisMenu.min.js') }}"></script>
	<script src="{{ asset('assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js') }}"></script>
	
	<!--Password show & hide js -->
	<script>
		$(document).ready(function () {
			// Toggle password visibility
			$("#show_hide_password a").on('click', function (event) {
				event.preventDefault();
				if ($('#show_hide_password input').attr("type") == "text") {
					$('#show_hide_password input').attr('type', 'password');
					$('#show_hide_password i').addClass("bx-hide");
					$('#show_hide_password i').removeClass("bx-show");
				} else if ($('#show_hide_password input').attr("type") == "password") {
					$('#show_hide_password input').attr('type', 'text');
					$('#show_hide_password i').removeClass("bx-hide");
					$('#show_hide_password i').addClass("bx-show");
				}
			});

			// Toggle password confirmation visibility
			$("#show_hide_password_confirm a").on('click', function (event) {
				event.preventDefault();
				if ($('#show_hide_password_confirm input').attr("type") == "text") {
					$('#show_hide_password_confirm input').attr('type', 'password');
					$('#show_hide_password_confirm i').addClass("bx-hide");
					$('#show_hide_password_confirm i').removeClass("bx-show");
				} else if ($('#show_hide_password_confirm input').attr("type") == "password") {
					$('#show_hide_password_confirm input').attr('type', 'text');
					$('#show_hide_password_confirm i').removeClass("bx-hide");
					$('#show_hide_password_confirm i').addClass("bx-show");
				}
			});

			// Form validation
			$('form').on('submit', function(e) {
				var email = $('#inputEmail').val();
				var password = $('#inputPassword').val();
				var passwordConfirm = $('#inputPasswordConfirm').val();

				// Validasi format email
				if (!isValidEmail(email)) {
					e.preventDefault();
					$('#inputEmail').addClass('is-invalid');
					$('#email-feedback').text('Format email tidak valid. Contoh: nama@domain.com');
					alert('Format email tidak valid!');
					return false;
				} else {
					$('#inputEmail').removeClass('is-invalid');
					$('#email-feedback').text('');
				}

				if (password !== passwordConfirm) {
					e.preventDefault();
					alert('Password dan konfirmasi password tidak cocok!');
					return false;
				}

				if (password.length < 6) {
					e.preventDefault();
					alert('Password minimal 6 karakter!');
					return false;
				}
			});

			// Real-time email validation
			$('#inputEmail').on('input blur', function() {
				var email = $(this).val();
				if (email.length > 0) {
					if (isValidEmail(email)) {
						$(this).removeClass('is-invalid').addClass('is-valid');
						$('#email-feedback').text('');
					} else {
						$(this).removeClass('is-valid').addClass('is-invalid');
						$('#email-feedback').text('Format email tidak valid. Contoh: nama@domain.com');
					}
				} else {
					$(this).removeClass('is-valid is-invalid');
					$('#email-feedback').text('');
				}
			});

			// Fungsi validasi email
			function isValidEmail(email) {
				// Regex pattern untuk validasi email yang lebih ketat
				// Valid: nama@domain.com, user123@company.co.id, test@gmail.com
				// Invalid: nama@, @domain.com, nama.domain.com, nama@domain
				var emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
				return emailRegex.test(email);
			}
		});
	</script>
	
	<!--app JS-->
	<script src="{{ asset('assets/js/app.js') }}"></script>
</body>

</html>