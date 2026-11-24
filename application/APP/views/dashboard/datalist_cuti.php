            <?php

                        
                        $tahun 		            = $this->session->userdata('periode_tahun');
                        $bulan 		            = $this->session->userdata('periode_bulan');
                        
                        
                        $periode = $tahun.'-'.$bulan;
                        $usergroup = $this->session->userdata('usergroup');

                        ?>
                        
                
            
                              <h4>Pengajuan Cuti</h4>
                             
                               <table class="tbl-cuti nowrap" style="width:100%">
                                  <thead>
                                    <tr>
                                      <th style="text-align:center">No</th>
                                      <th style="text-align:center">Tanggal</th>
                                      <th>Nama</th>
                                     
                                      <th style="text-align:center">Tanggal Cuti</th>
                                      <th>Alasan Cuti</th>
                                      <th style="text-align:center">Status</th>
                                      <th style="text-align:center" width="160">Action</th>
                                    </tr>
                                  </thead>
                                </thead>
                                <tbody>
                                     <?php

		
                                            for($i=0; $i < count($dataCuti); $i++)
                                            {
                                                                                                
                                                    $id = $dataCuti[$i]->id;
                                                    $tgl = $dataCuti[$i]->tgl;
                                                    $id_pegawai = $dataCuti[$i]->id_pegawai;
                                                    $jns_cuti = $dataCuti[$i]->jns_cuti;
                                                    $alasan_cuti = $dataCuti[$i]->alasan_cuti;
                                                    $tgl_dari = $dataCuti[$i]->tgl_dari;
                                                    $tgl_sampai = $dataCuti[$i]->tgl_sampai;
                                                    $alamat_cuti = $dataCuti[$i]->alamat_cuti;
                                                    $no_tlp = $dataCuti[$i]->no_tlp;
                                                    $jmlh_hari = $dataCuti[$i]->hari_cuti;
                                                    $catatan = $dataCuti[$i]->catatan; 
                                                    $check_kapus = $dataCuti[$i]->check_kapus;
                                                    $status = $dataCuti[$i]->status;
                                                    $id_pengganti = $dataCuti[$i]->id_pengganti;
													
													

                                                    $nama_pengaju     = $this->master_model->getNamaPegawai($id_pegawai);
                                                    $jenis_cuti 		= $this->master_model->getNamaCuti($jns_cuti);
                                                    $nama_pengganti     = $this->master_model->getNamaPegawai($id_pengganti);
                                                    
                                                    $bulan1 = date('m', strtotime($tgl_dari));
                                                    $bulan2 = date('m', strtotime($tgl_sampai));
                                                    
                                                    if($bulan1==$bulan2)
                                                    {
                                                        $tgl1 = date('d', strtotime($tgl_dari));
                                                        $tgl2 = date('d', strtotime($tgl_sampai));
                                                        $tahun = date('Y', strtotime($tgl_sampai));
                                                        
                                                        $tanggal_cuti = '<strong>'.$tgl1.'</strong> - <strong>'.$tgl2.'</strong> '.getBulan($bulan1);
                                                    }else{
                                                        $tanggal_cuti = '<strong>'.format_view($tgl_dari).'</strong>&nbsp;  s/d &nbsp;  <strong>'.format_view($tgl_sampai).'</strong>';
                                                    }
                                                    
                                                    if($jmlh_hari==1)
                                                    {
                                                        $tanggal_cuti = format_slash($tgl_dari);
                                                    }
                                                    
                                                    
                                                    
                                                    
                                                    if($status==0)
                                                    {
                                                       if($check_kapus==0){
                                                         $new_status = '<span class="mybadge badge-warning">Pending</span>';
                                                       }else{
                                                        $new_status = '<span class="mybadge badge-info">menunggu validasi Kapus Kecamatan</span>';
                                                       }
                                                       
                                                        $btn_action = '<button type="button" class="mybtn mybtn-primary" value="'.$id.'" data-toggle="modal" data-target="#exampleModal-4" data-whatever="@mdo"> <i class="fa fa-check-square-o"></i> Action </button>
                                                        <button type="button" class="mybtn mybtn-detail"  value="'.$id.'" data-toggle="modal" data-target="#exampleModal-4" data-whatever="@mdo"> <i class="fa fa-external-link-square"></i> Detail </button> ';
                                                    }else if($status==1){
                                                        $new_status = '<span class="mybadge badge-success">Disetujui</span>';
                                                        $btn_action = ' <a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/3/1" class="mybtn mybtn-warning"> Cancel</a>
                                                       ';
                                                    }else{
                                                        $new_status = '<span class="mybadge badge-danger">ditolak</span>';
                                                        $btn_action = '<a class="mybtn btn-"">Setujui</a>
                                                        <a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/1/2" class="mybtn mybtn-danger"> Setujui</a>';
                                                    }
                                                
                                                echo '
                                                <tr>
                                                    <td style="text-align:center">'.($i+1).'</td>
                                                    <td style="text-align:center"><a href="'.base_url().'dashboard/edit_cuti/'.$id.'" class="text-info" alt="'.$id.'">'.format_slash($tgl).'</a></td>
                                                  
                                                    <td style="text-align:left">
                                                    <a href="'.base_url().'dashboard/edit_cuti/'.$id.'" style="color:#069">'.strtoupper($nama_pengaju).'</a></td>
                                                   
                                                    <td style="text-align:center">'.$tanggal_cuti.'  &nbsp; ('.$jmlh_hari.' hari)</td>
                                                    <td>'.$alasan_cuti.'</td>
                                                
                                                    <td style="text-align:center" id="td_status'.$id.'">'.$new_status.'</td>
                                                    <td style="text-align:center">
                                                    '.$btn_action .'
                                                    </td>
                                                    
                                                </tr>
                                                
                                                ';
                                            }
                                            ?>
                                          </tbody>
                                      </table>
                                      
                                      <hr>
                                      <br><br>
                                       <h4>Kalender Cuti</h4>
                                       
                                       <table class="tbl-cuti" style="width:100%">
                                       
                                       <?php
                                       
                                       	$id_validator		= $this->session->userdata('id_user');
                                        $lastDate = date('t', strtotime($periode));
	    
                                	    for($a=0; $a < $lastDate; $a++){
                                	           $tgl = $a+1;
                                	        
                                	          $new_date = $periode.'-'.$tgl;
                                	          $formated_date = format_db($new_date);

                                            if($usergroup ==3){
                                              $datalist_cuti = $this->Cuti_model->getCutiPerhari($formated_date);
                                            }else{
                                               $datalist_cuti = $this->Cuti_model->getCutiPerhariOrderByValidator($formated_date, $id_validator);
                                            }
                                	         
                                	           
                                	             echo '<tr>
                                                            <th colspan="12" style="background:#EEE !important; color:#1954b8; text-align:left">
                                                              <strong>'.format_full($formated_date).'</strong>
                                                            </th>
                                            
                                                        </tr>
                                            
                                                        <tr>
                                                              <th>  No  </th>
                                                              <th>  Tanggal   </th>
                                                              <th>  Jenis Cuti   </th>
                                                              <th>  Nama Pegawai  </th>
                                                              <th>  Jabatan/bagian  </th>
                                                              <th>  Tempat Tugas  </th>
                                                              <th>  Tanggal Cuti  </th>
                                                              
                                                              <th>  Alasan  </th>
                                                              <th>  Action  </th>
                                                        </tr>';
                                            
                                            
                                                     //   print_array($datalist_cuti);
                                            
                                                   for ($c=0; $c < count( $datalist_cuti) ; $c++) {
                                            
                                                       $jns_cuti2  = $datalist_cuti[$c]->jns_cuti;
                                                       if($jns_cuti2==5){
                                                         $jenis_cuti = '<span class="cuti_melahirkan">Cuti Melahirkan</span>';
                                                       }else{
                                                         $jenis_cuti = '<span class="cuti_tahunan"> Cuti  Tahunan</span>';
                                                       }
                                            
                                                        $nama_pegawai_cuti = $datalist_cuti[$c]->nama;
                                                        $tgl_pengajuan     = $datalist_cuti[$c]->tgl_pengajuan;
                                                        $jns_cuti2         = $datalist_cuti[$c]->jns_cuti;
                                                        $id_cuti = $datalist_cuti[$c]->id_cuti;
                                            
                                                        
                                                        $tgl_dari2     = $datalist_cuti[$c]->tgl_dari;
                                                        $tgl_sampai2   = $datalist_cuti[$c]->tgl_sampai;
                                            
                                                  
                                            
                                                        $no = $c+1;
                                                        echo '<tr>
                                                                <td style="text-align:center">'.$no.' </td>
                                                                <td style="text-align:center">'.format_view($tgl_pengajuan).' </td>
                                                                <td style="text-align:center">'.$jenis_cuti.'</td>
                                                                <td><a href="'.base_url().'dashboard/edit_cuti/'.$datalist_cuti[$c]->id_cuti.'" style="color:#069">'.$nama_pegawai_cuti.' </a></td>
                                                                <td>'.$datalist_cuti[$c]->jabatan.' </td>
                                                                <td>'.$datalist_cuti[$c]->puskesmas.' </td>
                                                                <td>'.tanggalCuti($tgl_dari2, $tgl_sampai2).'</td>
                                                               
                                                                <td>'. $datalist_cuti[$c]->alasan_cuti.' </td>
                                                                <td>
                                                                <button type="button" class="mybtn mybtn-primary" value="'.$datalist_cuti[$c]->id_cuti.'" data-toggle="modal" data-target="#exampleModal-4" data-whatever="@mdo"> <i class="mdi mdi-check-all"></i> Action </button>
                                                                <button type="button" class="mybtn mybtn-detail"  value="'.$datalist_cuti[$c]->id_cuti.'" data-toggle="modal" data-target="#exampleModal-4" data-whatever="@mdo"> <i class="mdi mdi-image-filter-none"></i> Detail </button> 
                                                                </td>
                                                             </tr>';
                                                   }
                                	          
                                	         
                                	     }
                                       ?>
                                       
                                       </table>
                                

                                   <div class="modal fade" id="exampleModal-4" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
                                      <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title" id="ModalLabel">Detail Cuti</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                              <span aria-hidden="true">&times;</span>
                                            </button>
                                          </div>
                                          <div class="modal-body">
                                            <form>
                                              <div class="form-group">
                                                <label for="recipient-name" class="col-form-label">Recipient:</label>
                                                <input type="text" class="form-control" id="recipient-name">
                                              </div>
                                              <div class="form-group">
                                                <label for="message-text" class="col-form-label">Message:</label>
                                                <textarea class="form-control" id="message-text"></textarea>
                                              </div>
                                            </form>
                                          </div>
                                          <div class="modal-footer">
                                           
                                            <button type="button" class="btn btn-light" data-dismiss="modal">Close</button>
                                          </div>
                                        </div>
                                      </div>
                                    </div>