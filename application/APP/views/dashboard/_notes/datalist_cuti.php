
                               <table id="example" class="display nowrap" style="width:100%">
                                  <thead>
                                    <tr>
                                      <th style="text-align:center">No</th>
                                      <th style="text-align:center">Tanggal Pengajuan</th>
                                      <th>Nama</th>
                                      <th>Pengganti Cuti</th>
                                      <th style="text-align:center">Tanggal Cuti</th>
                                      <th>Alasan Cuti</th>
                                      <th style="text-align:center">Status</th>
                                      <th style="text-align:center" width="150">Action</th>
                                    </tr>
                                  </thead>
                                </thead>
                                <tbody>
                                     <?php

                                            for($i=0; $i < count($getPengajuanCuti); $i++)
                                            {
                                                
                                                
                                                    $id = $getPengajuanCuti[$i]->id;
                                                    $tgl = $getPengajuanCuti[$i]->tgl;
                                                    $id_pegawai = $getPengajuanCuti[$i]->id_pegawai;
                                                    $jns_cuti = $getPengajuanCuti[$i]->jns_cuti;
                                                    $alasan_cuti = $getPengajuanCuti[$i]->alasan_cuti;
                                                    $tgl_dari = $getPengajuanCuti[$i]->tgl_dari;
                                                    $tgl_sampai = $getPengajuanCuti[$i]->tgl_sampai;
                                                    $alamat_cuti = $getPengajuanCuti[$i]->alamat_cuti;
                                                    $no_tlp = $getPengajuanCuti[$i]->no_tlp;
                                                    $jmlh_hari = $getPengajuanCuti[$i]->hari_cuti;
                                                    $catatan = $getPengajuanCuti[$i]->catatan; 
                                                    $status = $getPengajuanCuti[$i]->status;
                                                    $id_pengganti = $getPengajuanCuti[$i]->id_pengganti;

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
                                                        $new_status = '<span class="badge badge-warning">Pending</span>';
                                                        $btn_action = '<a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/1" class="mybtn mybtn-success">Setujui</a>
                                                        <a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/2" class="mybtn mybtn-danger">Tolak</a>';
                                                    }else if($status==1){
                                                        $new_status = '<span class="badge badge-success">disetujui</span>';
                                                        $btn_action = ' <a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/0" class="mybtn mybtn-danger"> batalkan</a>';
                                                    }else{
                                                        $new_status = '<span class="badge badge-danger">ditolak</span>';
                                                        $btn_action = '<a class="mybtn btn-"">Setujui</a>
                                                        <a href="'.base_url().'dashboard/change_status_cuti/'.$id.'/3" class="mybtn mybtn-danger"> batalkan</a>';
                                                    }
                                                
                                                echo '
                                                <tr>
                                                    <td style="text-align:center">'.($i+1).'</td>
                                                    <td style="text-align:center"><a href="'.base_url().'dashboard/edit_cuti/'.$id.'" class="text-info" alt="'.$id.'">'.format_slash($tgl).'</a></td>
                                                  
                                                    <td style="text-align:left"><a href="'.base_url().'dashboard/edit_cuti/'.$id.'" style="color:#069">'.strtoupper($nama_pengaju).'</a></td>
                                                    <td>'.$nama_pengganti.'</td>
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
                                