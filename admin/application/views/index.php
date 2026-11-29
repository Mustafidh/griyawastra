<div class="app-wrapper">
	    
	    <div class="app-content pt-3 p-md-3 p-lg-4">
		    <div class="container-xl">
			    
			    <h1 class="app-page-title">Dashboard</h1>
			    
			    <div class="container">
    <div class="app-card alert alert-dismissible shadow-sm mb-4 border-left-decoration" role="alert">
        <div class="inner">
            <div class="app-card-body p-3 p-lg-4">
                <h2 class="mb-3 fw-bold">Sugeng Rawuh, Admin!</h2>
                <div class="row gx-5 gy-3">
                    <div class="col-12 col-lg-9">
                        <div>Selamat datang dipanel admin Griya Wastra!, Kelola website anda disini! </div>
                    </div><!--//col-->
                    <div class="col-12 col-lg-3">
                    </div><!--//col-->
                </div><!--//row-->
            </div><!--//app-card-body-->
        </div><!--//inner-->
    </div><!--//app-card-->

    <!-- Statistik Cards -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-4">
            <div class="app-card app-card-stat shadow-sm h-100">
                <div class="app-card-body p-3 p-lg-5">
                    <h4 class="stats-type mb-1">Total Produk</h4>
                    <div class="stats-figure" id="total-produk"><?= $total_produk; ?></div>
                    <div class="stats-meta text-success">
                    </div>
                </div>
            </div>
        </div><!--//col-->

        <div class="col-12 col-md-4">
            <div class="app-card app-card-stat shadow-sm h-100">
                <div class="app-card-body p-3 p-lg-5">
                    <h4 class="stats-type mb-1">Total Pengguna</h4>
                    <div class="stats-figure" id="total-pengguna"><?= $total_pengguna; ?></div>
                    <div class="stats-meta text-success">
                    </div>
                </div>
            </div>
        </div><!--//col-->

        <div class="col-12 col-md-4">
            <div class="app-card app-card-stat shadow-sm h-100">
                <div class="app-card-body p-3 p-lg-5">
                    <h4 class="stats-type mb-1">Total Penyewaan</h4>
                    <div class="stats-figure" id="total-penyewaan"><?= $total_penyewaan; ?></div>
                </div>
            </div>
        </div><!--//col-->
    </div><!--//row-->
</div><!--//container-->

