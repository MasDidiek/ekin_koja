		  					<table class="w3-table w3-bordered  w3-hoverable">
                                       <tr>
                                            <th>No</th>
                                            <th>NIP</th>
                                            <th>Nama</th>    
                                            <th>Sisa Cuti</th>
                                            <th>Cuti Tahunan</th>
                                            <th>Cuti Alasan Penting</th>
                                            <th>Cuti Bersama</th>
                                            <th>Total</th>
                                       
                                       </tr>
                                       
                                       <?php
                                      // print_array($data_pegawai);
                                         for($a=0; $a < count($list_pegawai); $a++)
                                         {
                                       
												 $nama = $list_pegawai[$a]->nama;
												 $nip = $list_pegawai[$a]->nip;
												 $id_pegawai = $list_pegawai[$a]->id_pegawai;
													
													
												 $cuti = $this->master_model->getMasterCutiPegawai($id_pegawai);
												 if(!empty($cuti))
												 {
													 $sisa_cuti = $cuti[0]->sisa_cuti;
													 $cuti_tah = $cuti[0]->cuti_tahunan;
													 $cuti_bersama = $cuti[0]->cuti_bersama;
													 $cap = $cuti[0]->cap;
													 $total = $cuti[0]->total;							 
												 }else{
													 
													  $sisa_cuti = '-';
													  $cuti_tah = '-';
													  $cuti_bersama = '-';
													  $cap = '-';
													  $total = '-';
												 }
												 
													
												 echo '<tr>
														  <input type="hidden" name="id_pegawai[]" value="'.$id_pegawai.'">
																
																<td  align="center">'.($a+1).'</td>
																<td  align="center">'.$nip.'</td>
																<td style="text-align:left">'.$nama.'</td>
																<td align="center">'.$sisa_cuti.'</td>
																<td align="center">'.$cuti_tah.'</td>
																<td align="center">'.$cap.'</td>
																<td align="center">'.$cuti_bersama.'</td>
																<td align="center">'.$total.'</td>
				
														</tr> ';
											 
										 }
									   
									   
									   ?>
                                             
                                 
                                 	</table>