
<!doctype html>

<html lang="en">
  <head>
  <?php $this->load->view('admin/master/meta');?>
  </head>
  <body >

    <script src="<?php echo DIST_PATH;?>js/demo.min.js?1685973381"></script>
    <div class="page">
      <!-- Sidebar -->
      <?php $this->load->view('admin/master/aside');?>
      <!-- Navbar -->
     
      <?php $this->load->view('admin/master/header');?>
      <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
          <div class="container-fluid">
            <div class="row g-2 align-items-center">
              <div class="col">
                <!-- Page pre-title -->
                <div class="page-pretitle">
                  Overview
                </div>
                <h2 class="page-title">
                 Data Pegawai
                </h2>
              </div>
              <!-- Page title actions -->
              <!-- <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                  <span class="d-none d-sm-inline">
                    <a href="#" class="btn">
                      New view
                    </a>
                  </span>
                  <a href="#" class="btn btn-primary d-none d-sm-inline-block" data-bs-toggle="modal" data-bs-target="#modal-report">
                    <!-- Download SVG icon from http://tabler-icons.io/i/plus 
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                    Create new report
                  </a>
                  <a href="#" class="btn btn-primary d-sm-none btn-icon" data-bs-toggle="modal" data-bs-target="#modal-report" aria-label="Create new report">
                    <!-- Download SVG icon from http://tabler-icons.io/i/plus 
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                  </a>
                </div>
              </div>-->
            </div>
          </div>
        </div>
        <!-- Page body -->
        <div class="page-body">
          <div class="container-fluid">
            <div class="row row-deck row-cards">
              
            <?php

             #print_array($detail_pegawai);
                    $id_pegawai =$detail_pegawai[0]->id_pegawai;
                    $nama =$detail_pegawai[0]->nama;
                    $NIP =$detail_pegawai[0]->nip;
                  

                    $data_cuti = $this->Cuti_model->getDetailPegawaiByNIP($NIP);
                    $msg_update = $this->session->flashdata('info_success');

                
                    $sisa_cuti_n1 = $data_cuti[0]->sisa_cuti_n1;
                    $sisa_cuti_2022 = $data_cuti[0]->sisa_cuti_2022;
                    $sisa_cuti_2023 = $data_cuti[0]->sisa_cuti_2023;
                    $piket_cuber = $data_cuti[0]->piket_cuber;
                    $id_pegawai_cuti = $data_cuti[0]->id_pegawai;
                    $piket_cuber = $data_cuti[0]->piket_cuber;

                    $log_2022   	 = $this->Cuti_model->getLogCuti($id_pegawai_cuti, '2022');
                    $log_2023   	 = $this->Cuti_model->getLogCuti($id_pegawai_cuti, '2023');


                    $total_cuti2022 = 0;
                    for ($i=0; $i < count($log_2022) ; $i++) { 
                        $id_cuti_log = $log_2022[$i]->id_cuti;
                        $jumlah_hari_log = $log_2022[$i]->jumlah_hari;
                        
                        $total_cuti2022 = $total_cuti2022+$jumlah_hari_log;

                    }

                    $total_cuti2023 = 0;
                    for ($i=0; $i < count($log_2023) ; $i++) { 
                        $id_cuti_log = $log_2023[$i]->id_cuti;
                        $jumlah_hari_log = $log_2023[$i]->jumlah_hari;
                        
                        $total_cuti2023 = $total_cuti2023+$jumlah_hari_log;

                    }

                   

                    $count2023 = count($log_2023); 

                    if($sisa_cuti_n1 > 6){
                        $penyesuaian = 6;
                    }else{
                        $penyesuaian = $sisa_cuti_n1;
                    }




               
                 
            ?>


              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Profile Pegawai </h3>
                  </div>
               
                  <div class="table-responsive p-4">

             
                    <div class="clearfix"></div>

                    <div class="row">
                                    <div class="col-md-12">

                                      

                                    <div class="card mb-4">
                                            <h2 class="card-header"><?php echo  $nama;?> <br>
                                                <?php echo $NIP;?> 
                                            </h2>  
                                    </div>

                                        <div>

                                           <h4>Hak Cuti : </h4>

                                            <table class="table table-bordered text-center">
                                              <thead>
                                                <tr>
                                                  <th>Jenis Cuti</th>
                                                  <th>Jumlah</th>
                                                  <th>Digunakan</th>
                                                  <th>Sisa</th>
                                                  <th>Action</th>
                                                </tr>
                                              </thead>
                                              <tbody>
                                                <tr>
                                                  <td style="text-align:left">Cuti Tahun lalu 2022</td>
                                                  <td ><?php echo $sisa_cuti_n1;?></td>
                                                  <td>-</td>
                                                  <td>-</td>
                                                  <td>-</td>
                                                </tr>
                                                <tr>
                                                  <td style="text-align:left">Penyesuaian Tahun Lalu</td>
                                                  <td><?php echo $penyesuaian;?></td>
                                                  <td><?php echo $total_cuti2022;?></td>
                                                  <td><?php echo $sisa_cuti_2022 ;?></td>
                                                  <td><button type="button" class="btn btn-sm btn-info">Edit</button></td>
                                                </tr>
                                                <tr>
                                                  <td style="text-align:left"> Cuti  Tahun 2023</td>
                                                  <td>12</td>
                                                  <td><?php echo $total_cuti2023 ;?></td>
                                                  <td><?php echo $sisa_cuti_2023 ;?></td>
                                                  <td><button type="button" class="btn btn-sm btn-info">Edit</button></td>
                                                </tr>
                                                <tr>
                                                  <td style="text-align:left">Cuti Cuber</td>
                                                  <td><?php echo  $piket_cuber ;?></td>
                                                  <td></td>
                                                  <td></td>
                                                  <td><button type="button" class="btn btn-sm btn-info">Edit</button></td>
                                                </tr>
                                              </tbody>


                                           </table>

                                         
                                        <!-- Account -->
                                        
                                    </div>

                                    <div class="col-md-12 mt-4">
                                      <h4>Riwayat Cuti 2022</h4>
                                         <table class="table table-bordered" style="margin:10px;">
                                         <tr class="bg-dark">
                                                  <th>Tanggal Pengajuan</th>
                                                  <th>Tanggal Cuti (dari)</th>
                                                  <th>Tanggal Cuti (sampai)</th>
                                                  <th>Lama Cuti</th>
                                                  <th>Alasan Cuti</th>
                                                  <th>action</th>
                                              </tr>

                                                      <?php
                                                                $total_cuti = 0;
                                                            for ($i=0; $i < count($log_2022) ; $i++) { 
                                                                $id_cuti_log = $log_2022[$i]->id_cuti;
                                                                $jumlah_hari_log = $log_2022[$i]->jumlah_hari;
                                                                $create_at = $log_2022[$i]->created_at;

                                                                $detail_cuti= $this->Cuti_model->getDetailCuti($id_cuti_log);
                                                                $tgl_pengajuan = $detail_cuti[0]->tgl;

                                                                $total_cuti =  $total_cuti +$jumlah_hari_log;

                                                                echo ' <tr>
                                                                            <td>'.format_view($tgl_pengajuan).'</td>
                                                                            <td>'.format_full($detail_cuti[0]->tgl_dari).'</td>
                                                                            <td>'.format_full($detail_cuti[0]->tgl_sampai).'</td>
                                                                            <td>'.$jumlah_hari_log.'</td>
                                                                            <td style="text-align:left">'.$detail_cuti[0]->alasan_cuti.'</td>
                                                                            <td><a href="'.base_url().'pegawai/delete_log_cuti/'.$id_cuti_log.'" onClick="return confirm(\'Hapus log cuti ini?\')">Hapus</a></td>
                                                                        </tr> ';

                                                            }
                                                    echo '
                                                            <td colspan="3">Jumlah cuti yang sudah digunakan</td>
                                                            <td>'.$total_cuti .'</td>
                                                            <td></td>';

                                                    ?>
                                              </table>
                                   

                                    </div>

                                    <div class="col-md-12 mt-4">
                                    <h4>Riwayat Cuti 2023</h4>

                                         <table class="table table-bordered" style="margin:10px;">
                                              <tr class="bg-dark">
                                                  <th>Tanggal Pengajuan</th>
                                                  <th>Tanggal Cuti (dari)</th>
                                                  <th>Tanggal Cuti (sampai)</th>
                                                  <th>Lama Cuti</th>
                                                  <th>Alasan Cuti</th>
                                                  <th>action</th>
                                              </tr>

                                                      <?php
                                                                $total_cuti = 0;
                                                            for ($i=0; $i < count($log_2023) ; $i++) { 
                                                                $id_cuti_log = $log_2023[$i]->id_cuti;
                                                                $jumlah_hari_log = $log_2023[$i]->jumlah_hari;
                                                                $create_at = $log_2023[$i]->created_at;

                                                                $detail_cuti= $this->Cuti_model->getDetailCuti($id_cuti_log);
                                                                $tgl_pengajuan = $detail_cuti[0]->tgl;

                                                                $total_cuti =  $total_cuti +$jumlah_hari_log;

                                                                echo ' <tr>
                                                                            <td>'.format_view($tgl_pengajuan).'</td>
                                                                            <td>'.format_view($detail_cuti[0]->tgl_dari).'</td>
                                                                            <td>'.format_view($detail_cuti[0]->tgl_sampai).'</td>
                                                                            <td>'.$jumlah_hari_log.'</td>
                                                                            <td style="text-align:left">'.$detail_cuti[0]->alasan_cuti.'</td>
                                                                            <td><a href="'.base_url().'pegawai/delete_log_cuti/'.$id_cuti_log.'" onClick="return confirm(\'Hapus log cuti ini?\')">Hapus</a></td>
                                                                        </tr> ';

                                                            }
                                                    echo '
                                                            <td colspan="3">Jumlah cuti yang sudah digunakan</td>
                                                            <td>'.$total_cuti .'</td>
                                                            <td></td>';

                                                    ?>
                                              </table>
                                   

                                    </div>


                              </div>

                </div>
              </div>
            </div>
          </div>
        </div>
        <footer class="footer footer-transparent d-print-none">
          <div class="container-xl">
            <div class="row text-center align-items-center flex-row-reverse">
              <div class="col-lg-auto ms-lg-auto">
                <ul class="list-inline list-inline-dots mb-0">
                  <li class="list-inline-item"><a href="https://tabler.io/docs" target="_blank" class="link-secondary" rel="noopener">Documentation</a></li>
                  <li class="list-inline-item"><a href="./license.html" class="link-secondary">License</a></li>
                  <li class="list-inline-item"><a href="https://github.com/tabler/tabler" target="_blank" class="link-secondary" rel="noopener">Source code</a></li>
                  <li class="list-inline-item">
                    <a href="https://github.com/sponsors/codecalm" target="_blank" class="link-secondary" rel="noopener">
                      <!-- Download SVG icon from http://tabler-icons.io/i/heart -->
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon text-pink icon-filled icon-inline" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" /></svg>
                      Sponsor
                    </a>
                  </li>
                </ul>
              </div>
              <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                <ul class="list-inline list-inline-dots mb-0">
                  <li class="list-inline-item">
                    Copyright &copy; 2023
                    <a href="." class="link-secondary">Tabler</a>.
                    All rights reserved.
                  </li>
                  <li class="list-inline-item">
                    <a href="./changelog.html" class="link-secondary" rel="noopener">
                      v1.0.0-beta19
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </footer>
      </div>
    </div>
    <div class="modal modal-blur fade" id="modal-report" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Update data listing TKD</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <img src="<?php echo base_url();?>assets/images/loading_ring.gif">
                    Updating data listing TKD
           
          </div>
          <div class="modal-footer">
           
          </div>
        </div>
      </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <!-- Tabler Core -->
    <script src="<?php echo DIST_PATH;?>js/tabler.min.js?1685973381" defer></script>
    

    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>


    
  </body>
</html>