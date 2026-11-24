							<table class="table table-bordered table-striped table-hover js-basic-example dataTable">
												<thead>
												  <tr>
													
													<th style="text-align:center">No.</th>
													<th style="text-align:center">NIP</th>
													<th>Nama</th>
													<th style="text-align:center">Tanggal Masuk</th>
													<th style="text-align:center">Sisa Cuti</th>
													<th style="text-align:center">Cuti Tahunan</th>
													<th style="text-align:center">Cuti bersama </th>
													<th style="text-align:center">CAP </th>
													<th style="text-align:center">Total </th>
													<th style="text-align:center">Action</th>
												   
												</tr>
										</thead>
									   
										<tbody>
											 <?php
							
												
												   
															$id_pegawai      = $data_pegawai[0]->id_pegawai;
															$nama      = $data_pegawai[0]->nama;
															$nip      = $data_pegawai[0]->nip;
															$tgl_masuk      = $data_pegawai[0]->tgl_masuk;
															
															$dataCuti = $this->Ekin_model->select_in('mst_cuti_pegawai', '*', "WHERE id_pegawai = $id_pegawai");
															
															if(count($dataCuti)==0)
															{
																$sisa_cuti = '-';
																$cuti_tahunan = '-';
																$cuti_bersama = '-';
																$cap = '-';
																
																$jmlh = '-';
															}else{
																$sisa_cuti = $dataCuti[0]->sisa_cuti;
																$cuti_tahunan = $dataCuti[0]->cuti_tahunan;
																$cuti_bersama = $dataCuti[0]->cuti_bersama;
																$cap = $dataCuti[0]->cap;
																
																$jmlh = $sisa_cuti+$cuti_tahunan+$cuti_bersama+$cap;
															}
															
															
														
													?>
													
													<tr>
														
														<td style="text-align:center">1</td>
													   
														<td style="text-align:center"> <a href="<?php echo EKIN;?>master/detail_pegawai/<?php echo $id_pegawai;?>"> <?php echo $nip;?></a></td>
														<td> <a href="<?php echo EKIN;?>cuti/detail_cuti_pegawai/<?php echo $id_pegawai;?>"><?php echo $nama ;?> </a> </td>
														<td style="text-align:center"><?php echo format_semi($tgl_masuk);?></td>
														<td style="text-align:center"><?php echo $sisa_cuti;?></td>
														<td style="text-align:center"><?php echo $cuti_tahunan;?></td>
														<td style="text-align:center"><?php echo $cuti_bersama;?></td>
														<td style="text-align:center"><?php echo $cap;?></td>
														<td style="text-align:center"><?php echo $jmlh;?></td>
														<td style="text-align:center">
															<button type="button" value="<?php echo $id_pegawai;?>" class="btn btn-primary btn-xs edit_cuti" data-toggle="modal" data-target="#myModal4">
																<i class="fa fa-pencil"></i> Atur														
															</button>
                                                            
                                                             <a href="#" class="btn btn btn-primary "><i class="fa fa-pencil"></i> input cuti</a>
                                                            
                                                            
                                                            
															</td>
											   
													</tr>
												   
												  
										</tbody>
											</table>