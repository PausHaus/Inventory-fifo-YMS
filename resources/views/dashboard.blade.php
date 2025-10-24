@extends('layout.master')
@section('content')
    <div class="page-wrapper">
			<div class="page-content">
				<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
                   <div class="col">
					 <div class="card radius-10 border-start border-0 border-4 border-info">
						<div class="card-body">
							<div class="d-flex align-items-center">
								<div>
									<p class="mb-0 text-secondary">Total Barang</p>
									<h4 class="my-1 text-info">{{ $totalBarang }}</h4>
									<p class="mb-0 font-13">Item dalam inventory</p>
								</div>
								<div class="widgets-icons-2 rounded-circle bg-gradient-blues text-white ms-auto"><i class='bx bx-package'></i>
								</div>
							</div>
						</div>
					 </div>
				   </div>
				   <div class="col">
					<div class="card radius-10 border-start border-0 border-4 border-danger">
					   <div class="card-body">
						   <div class="d-flex align-items-center">
							   <div>
								   <p class="mb-0 text-secondary">Total Stok</p>
								   <h4 class="my-1 text-danger">{{ number_format($totalStok) }}</h4>
								   <p class="mb-0 font-13">Unit tersedia</p>
							   </div>
							   <div class="widgets-icons-2 rounded-circle bg-gradient-burning text-white ms-auto"><i class='bx bx-cube-alt'></i>
							   </div>
						   </div>
					   </div>
					</div>
				  </div>
				  <div class="col">
					<div class="card radius-10 border-start border-0 border-4 border-success">
					   <div class="card-body">
						   <div class="d-flex align-items-center">
							   <div>
								   <p class="mb-0 text-secondary">Barang Masuk (Bulan Ini)</p>
								   <h4 class="my-1 text-success">{{ number_format($barangMasukBulanIni) }}</h4>
								   <p class="mb-0 font-13">Unit masuk bulan ini</p>
							   </div>
							   <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto"><i class='bx bx-import'></i>
							   </div>
						   </div>
					   </div>
					</div>
				  </div>
				  <div class="col">
					<div class="card radius-10 border-start border-0 border-4 border-warning">
					   <div class="card-body">
						   <div class="d-flex align-items-center">
							   <div>
								   <p class="mb-0 text-secondary">Barang Keluar (Bulan Ini)</p>
								   <h4 class="my-1 text-warning">{{ number_format($barangKeluarBulanIni) }}</h4>
								   <p class="mb-0 font-13">Unit keluar bulan ini</p>
							   </div>
							   <div class="widgets-icons-2 rounded-circle bg-gradient-orange text-white ms-auto"><i class='bx bx-export'></i>
							   </div>
						   </div>
					   </div>
					</div>
				  </div> 
				</div><!--end row-->

				<div class="row">
                   <div class="col-12 col-lg-8 d-flex">
                      <div class="card radius-10 w-100">
						<div class="card-header">
							<div class="d-flex align-items-center">
								<div>
									<h6 class="mb-0">Transaksi Inventory (7 Hari Terakhir)</h6>
								</div>
								<div class="dropdown ms-auto">
									<a class="dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown"><i class='bx bx-dots-horizontal-rounded font-22 text-option'></i>
									</a>
									<ul class="dropdown-menu">
										<li><a class="dropdown-item" href="javascript:;">Action</a>
										</li>
										<li><a class="dropdown-item" href="javascript:;">Another action</a>
										</li>
										<li>
											<hr class="dropdown-divider">
										</li>
										<li><a class="dropdown-item" href="javascript:;">Something else here</a>
										</li>
									</ul>
								</div>
							</div>
						</div>
						  <div class="card-body">
							<div class="d-flex align-items-center ms-auto font-13 gap-2 mb-3">
								<span class="border px-1 rounded cursor-pointer"><i class="bx bxs-circle me-1" style="color: #14abef"></i>Barang Masuk</span>
								<span class="border px-1 rounded cursor-pointer"><i class="bx bxs-circle me-1" style="color: #ffc107"></i>Barang Keluar</span>
							</div>
							<div class="chart-container-1">
								<canvas id="chart1"></canvas>
							  </div>
						  </div>
						  <div class="row row-cols-1 row-cols-md-3 row-cols-xl-3 g-0 row-group text-center border-top">
							<div class="col">
							  <div class="p-3">
								<h5 class="mb-0">{{ $totalSupplier }}</h5>
								<small class="mb-0">Total Supplier</small>
							  </div>
							</div>
							<div class="col">
							  <div class="p-3">
								<h5 class="mb-0">{{ $barangStokRendah }}</h5>
								<small class="mb-0">Barang Stok Rendah</small>
							  </div>
							</div>
							<div class="col">
							  <div class="p-3">
								<h5 class="mb-0">{{ number_format($totalStok) }}</h5>
								<small class="mb-0">Total Unit Stok</small>
							  </div>
							</div>
						  </div>
					  </div>
				   </div>
				   <div class="col-12 col-lg-4 d-flex">
                       <div class="card radius-10 w-100">
						<div class="card-header">
							<div class="d-flex align-items-center">
								<div>
									<h6 class="mb-0">Top 5 Barang Berdasarkan Stok</h6>
								</div>
								<div class="dropdown ms-auto">
									<a class="dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown"><i class='bx bx-dots-horizontal-rounded font-22 text-option'></i>
									</a>
									<ul class="dropdown-menu">
										<li><a class="dropdown-item" href="javascript:;">Action</a>
										</li>
										<li><a class="dropdown-item" href="javascript:;">Another action</a>
										</li>
										<li>
											<hr class="dropdown-divider">
										</li>
										<li><a class="dropdown-item" href="javascript:;">Something else here</a>
										</li>
									</ul>
								</div>
							</div>
						</div>
						   <div class="card-body">
							<div class="chart-container-2">
								<canvas id="chart2"></canvas>
							  </div>
						   </div>
						   <ul class="list-group list-group-flush">
							@foreach($topBarangByStok as $barang)
							<li class="list-group-item d-flex bg-transparent justify-content-between align-items-center border-top">
								{{ $barang->nama_barang }} 
								<span class="badge bg-primary rounded-pill">{{ number_format($barang->stok) }}</span>
							</li>
							@endforeach
						</ul>
					   </div>
				   </div>
				</div><!--end row-->

				 <div class="card radius-10">
					<div class="card-header">
						<div class="d-flex align-items-center">
							<div>
								<h6 class="mb-0">Transaksi Barang Masuk Terbaru</h6>
							</div>
							<div class="dropdown ms-auto">
								<a class="dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown"><i class='bx bx-dots-horizontal-rounded font-22 text-option'></i>
								</a>
								<ul class="dropdown-menu">
									<li><a class="dropdown-item" href="javascript:;">Action</a>
									</li>
									<li><a class="dropdown-item" href="javascript:;">Another action</a>
									</li>
									<li>
										<hr class="dropdown-divider">
									</li>
									<li><a class="dropdown-item" href="javascript:;">Something else here</a>
									</li>
								</ul>
							</div>
						</div>
					</div>
                         <div class="card-body">
						 <div class="table-responsive">
						   <table class="table align-middle mb-0">
							<thead class="table-light">
							 <tr>
							   <th>Nama Barang</th>
							   <th>Supplier</th>
							   <th>Jumlah</th>
							   <th>Harga</th>
							   <th>Tanggal Masuk</th>
							   <th>Status</th>
							 </tr>
							 </thead>
							 <tbody>
							 @foreach($barangMasukTerbaru as $masuk)
							 <tr>
							  <td>{{ $masuk->barang->nama_barang }}</td>
							  <td>{{ $masuk->barang->supplier->nama_supplier ?? 'N/A' }}</td>
							  <td><span class="badge bg-gradient-quepal text-white shadow-sm">{{ number_format($masuk->jumlah_masuk) }}</span></td>
							  <td>Rp {{ number_format($masuk->harga_beli, 0, ',', '.') }}</td>
							  <td>{{ \Carbon\Carbon::parse($masuk->tanggal_masuk)->format('d M Y') }}</td>
							  <td><span class="badge bg-gradient-quepal text-white shadow-sm w-100">Masuk</span></td>
							 </tr>
							 @endforeach
						    </tbody>
						  </table>
						  </div>
						 </div>
					</div>


					<div class="row">
						<div class="col-12 col-lg-6 d-flex">
						  <div class="card radius-10 w-100">
							<div class="card-header bg-transparent">
								<div class="d-flex align-items-center">
									<div>
										<h6 class="mb-0">Statistik Stok Barang</h6>
									</div>
								</div>
							   </div>
							 <div class="card-body">
								<div class="row">
								  <div class="col-lg-8 border-end">
									 <div class="p-3">
										<h4 class="mb-0 text-primary">{{ $totalBarang }}</h4>
										<p class="mb-2">Total Item Barang</p>
									 </div>
									 <div class="p-3">
										<h4 class="mb-0 text-success">{{ number_format($totalStok) }}</h4>
										<p class="mb-2">Total Unit Stok</p>
									 </div>
									 <div class="p-3">
										<h4 class="mb-0 text-warning">{{ $barangStokRendah }}</h4>
										<p class="mb-2">Barang Stok Rendah</p>
									 </div>
								  </div>
								  <div class="col-lg-4">
			                       
									<div class="mb-4">
									<p class="mb-2">Total Supplier: <span class="float-end font-weight-bold">{{ $totalSupplier }}</span></p>
									<div class="progress" style="height: 7px;">
										 <div class="progress-bar bg-primary progress-bar-striped" role="progressbar" style="width: 70%"></div>
									 </div>
									</div>
			   
									<div class="mb-4">
									 <p class="mb-2">Barang Masuk (Bulan Ini): <span class="float-end font-weight-bold">{{ number_format($barangMasukBulanIni) }}</span></p>
									 <div class="progress" style="height: 7px;">
										 <div class="progress-bar bg-success progress-bar-striped" role="progressbar" style="width: 85%"></div>
									 </div>
									</div>
			   
									<div class="mb-0">
									 <p class="mb-2">Barang Keluar (Bulan Ini): <span class="float-end font-weight-bold">{{ number_format($barangKeluarBulanIni) }}</span></p>
									 <div class="progress" style="height: 7px;">
										 <div class="progress-bar bg-danger progress-bar-striped" role="progressbar" style="width: 60%"></div>
									 </div>
									</div>

								  </div>
								</div>
							 </div>
						   </div>
						</div>
			   
						<div class="col-12 col-lg-6 d-flex">
							<div class="card w-100 radius-10">
						     <div class="card-header bg-transparent">
								<div class="d-flex align-items-center">
									<div>
										<h6 class="mb-0">Transaksi Barang Keluar Terbaru</h6>
									</div>
								</div>
							 </div>
							 <div class="card-body">
							  <div class="table-responsive">
								<table class="table table-sm">
								 <thead class="table-light">
								  <tr>
									<th>Barang</th>
									<th>Pelanggan</th>
									<th>Qty</th>
									<th>Tanggal</th>
								  </tr>
								 </thead>
								 <tbody>
								 @forelse($barangKeluarTerbaru as $keluar)
								 <tr>
								   <td>{{ $keluar->nama_barang }}</td>
								   <td>{{ $keluar->nama_pelanggan }}</td>
								   <td><span class="badge bg-danger">{{ number_format($keluar->jumlah_keluar) }}</span></td>
								   <td>{{ \Carbon\Carbon::parse($keluar->tanggal_keluar)->format('d M Y') }}</td>
								 </tr>
								 @empty
								 <tr>
								   <td colspan="4" class="text-center">Belum ada transaksi keluar</td>
								 </tr>
								 @endforelse
								</tbody>
							   </table>
							  </div>
							 </div>
							</div>
						</div>
					 </div><!--end row-->

			</div>
		</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Chart data dari controller
    var chartData = @json($chartData);
    
    // Chart 1 - Transaksi Inventory (7 Hari Terakhir)
    var ctx1 = document.getElementById('chart1').getContext('2d');
    var chart1 = new Chart(ctx1, {
        type: 'line',
        data: {
            labels: chartData.map(item => item.tanggal),
            datasets: [{
                label: 'Barang Masuk',
                data: chartData.map(item => item.masuk),
                borderColor: '#14abef',
                backgroundColor: 'rgba(20, 171, 239, 0.1)',
                borderWidth: 2,
                fill: true
            }, {
                label: 'Barang Keluar',
                data: chartData.map(item => item.keluar),
                borderColor: '#ffc107',
                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                borderWidth: 2,
                fill: true
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
    
    // Chart 2 - Top Stock Items (Doughnut)
    var topBarang = @json($topBarangByStok);
    var ctx2 = document.getElementById('chart2').getContext('2d');
    var chart2 = new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: topBarang.map(item => item.nama_barang),
            datasets: [{
                data: topBarang.map(item => item.stok),
                backgroundColor: [
                    '#14abef',
                    '#ffc107',
                    '#28a745',
                    '#dc3545',
                    '#6f42c1'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});
</script>
@endsection