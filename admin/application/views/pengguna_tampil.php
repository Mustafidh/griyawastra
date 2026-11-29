<div class="app-wrapper">
	    
	    <div class="app-content pt-3 p-md-3 p-lg-4">
		    <div class="container-xl">
			    
			    <div class="row g-3 mb-4 align-items-center justify-content-between">
				    <div class="col-auto">
			            <h1 class="app-page-title mb-0">Daftar Pengguna</h1>
				    </div>
				    <div class="col-auto">
					     <div class="page-utilities">
						    <div class="row g-2 justify-content-start justify-content-md-end align-items-center">
							    <div class="col-auto">
								    <form class="table-search-form row gx-1 align-items-center">
					                    <div class="col-auto">
					                        <input type="text" id="search-orders" name="searchorders" class="form-control search-orders" placeholder="Search">
					                    </div>
					                    <div class="col-auto">
					                        <button type="submit" class="btn app-btn-secondary">Search</button>
					                    </div>
					                </form>
					                
							    </div><!--//col-->
						    </div><!--//row-->
					    </div><!--//table-utilities-->
				    </div><!--//col-auto-->
			    </div><!--//row-->
				
				
				<div class="tab-content" id="orders-table-tab-content">
			        <div class="tab-pane fade show active" id="orders-all" role="tabpanel" aria-labelledby="orders-all-tab">
					    <div class="app-card app-card-orders-table shadow-sm mb-5">
						    <div class="app-card-body">
							    <div class="table-responsive">
							        <table class="table app-table-hover mb-0 text-center">
										<thead>
											<tr>
                                            <th class="cell">No</th>
                                            <th class="cell">Nama</th>
                                            <th class="cell">Email</th>
                                            <th class="cell">Alamat</th>
                                            <th class="cell">Kabupaten/Kota</th>
                                            <th class="cell">Opsi</th>
											</tr>
										</thead>
										<tbody>
                                        <?php foreach ($pengguna as $k => $v) : ?>
											<tr>
												<td class="cell"><?php echo $k+1; ?></td>
												<td class="cell"><?php echo $v['nama_pengguna']; ?></td>
												<td class="cell"><?php echo $v['email_pengguna']; ?></td>
												<td class="cell"><?php echo $v['alamat']; ?></td>
												<td class="cell"><?php echo $v['nama_kab_pengguna']; ?></td>
												<td class="cell">
													<a class="btn btn-sm btn-warning me-1 py-2 mb-1 px-3 fw-bold text-white" href="<?php echo base_url("pengguna/detail/".$v["id_pengguna"] )?>">Detail</a>
													<a class="btn btn-sm btn-danger py-2 px-3 mb-1 fw-bold text-white" href="<?php echo site_url("pengguna/hapus/".$v["id_pengguna"] )?>">Hapus</a>
												</td>
											</tr>
											<?php endforeach ?>
										</tbody>
									</table>
						        </div><!--//table-responsive-->
						       
						    </div><!--//app-card-body-->		
						</div><!--//app-card-->
						<nav class="app-pagination">
							<ul class="pagination justify-content-center">
								<li class="page-item disabled">
									<a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
							    </li>
								<li class="page-item active"><a class="page-link" href="#">1</a></li>
								<li class="page-item"><a class="page-link" href="#">2</a></li>
								<li class="page-item"><a class="page-link" href="#">3</a></li>
								<li class="page-item">
								    <a class="page-link" href="#">Next</a>
								</li>
							</ul>
						</nav><!--//app-pagination-->
						
			        </div><!--//tab-pane-->
			        
			        
				
			    
		    </div><!--//container-fluid-->
	    </div><!--//app-content-->