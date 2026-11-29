<div class="app-wrapper">
	    
	    <div class="app-content pt-3 p-md-3 p-lg-4">
		    <div class="container-xl">
			    
			    <div class="row g-3 mb-4 align-items-center justify-content-between">
				    <div class="col-auto">
			            <h1 class="app-page-title mb-0">Daftar Produk</h1>
				    </div>
				    <div class="col-auto">
					     <div class="page-utilities">
						    <div class="row g-2 justify-content-start justify-content-md-end align-items-center">
							    <div class="col-auto">
								<form class="table-search-form row gx-1 align-items-center" action="<?= base_url('inventaris/index'); ?>" method="get">
									<div class="col-auto">
										<input type="text" id="search-orders" name="query" class="form-control search-orders" placeholder="Search Produk" value="<?= $this->input->get('query'); ?>">
									</div>
									<div class="col-auto">
										<button type="submit" class="btn app-btn-secondary">Search</button>
									</div>
								</form>      
							    </div><!--//col-->
						
							    <div class="col-auto">						    
								    <a class="btn app-btn-secondary" href="<?php echo base_url("inventaris/tambah")?>">
									    Tambah Produk
									</a>
							    </div>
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
                                            <th class="cell">Harga Sewa</th>
                                            <th class="cell">Stok</th>
                                            <th class="cell">Berat produk</th>
                                            <th class="cell">Foto Produk</th>
                                            <th class="cell">Opsi</th>
											</tr>
										</thead>
										<tbody>
                                        <?php 
										foreach ($produk as $k => $v) : ?>
											<tr>
												<td class="cell"><?php echo $start_number + $k; ?></td> <!-- Nomor urut produk -->
												<td class="cell"><?php echo $v['nama_produk']; ?></td>
												<td class="cell">Rp. <?php echo number_format($v['harga_sewa']); ?></td>
												<td class="cell"><?php echo $v['stok']; ?></td>
												<td class="cell"><?php echo $v['berat_produk']; ?></td>
												<td class="cell"><img src="<?= $this->config->item('url_uploads'); ?><?= $v['foto_produk']; ?>" width="120"></td>
												<td class="cell">
													<a class="btn btn-sm btn-warning me-1 py-2 mb-1 px-3 fw-bold text-white" href="<?php echo base_url("inventaris/edit/".$v["id_produk"] )?>">Edit</a>
													<a class="btn btn-sm btn-danger py-2 px-3 mb-1 fw-bold text-white" href="<?php echo base_url("inventaris/hapus/".$v["id_produk"] )?>">Hapus</a>
												</td>
											</tr>
										<?php endforeach ?>
										</tbody>
									</table>
						        </div><!--//table-responsive-->
						       
						    </div><!--//app-card-body-->		
						</div><!--//app-card-->
						<?php echo $pagination; ?>




			        </div><!--//tab-pane-->
		    </div><!--//container-fluid-->
	    </div><!--//app-content-->