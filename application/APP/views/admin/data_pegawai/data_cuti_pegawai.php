
<!doctype html>

<html lang="en">
  <head>
  <?php $this->load->view('admin/master/meta');?>
  <style>
    .form_edit_cuti_1, .form_edit_cuti_2, .form_edit_cuti_3{
      display: none;
    }

    .input_cuti{
      width:50px;
    }
  </style>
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


                    if($jns_pegawai== 'non_pns'){
                      $id_pegawai = $detail_pegawai[0]->id_pegawai_gaji;
                      $nama       = $detail_pegawai[0]->nama;
                      $NIP        = $detail_pegawai[0]->NIP;
                      $data_cuti           = $this->Cuti_model->getDetailPegawaiByNIP($NIP);
                      $id_pegawai_cuti =  $data_cuti[0]->id_pegawai;
                      
                    }else{

                      $id_pegawai =   $id_pegawai_cuti = $detail_pegawai[0]->id_pegawai;
                      $nama       = $detail_pegawai[0]->nama;
                      $NIP        = $detail_pegawai[0]->nip;
                      $data_cuti  = $detail_pegawai;

                    }


                    $riwayat_cuti        = $this->Cuti_model->getMyCuti($id_pegawai_cuti);
                   
                  

                 
                    
                   
                    $msg_update = $this->session->flashdata('info_success');

                
                    $sisa_cuti_n1 = $data_cuti[0]->sisa_cuti_n1;
                    $sisa_cuti_2022 = $data_cuti[0]->sisa_cuti_2022;
                    $sisa_cuti_2023 = $data_cuti[0]->sisa_cuti_2023;
                    $piket_cuber     = $data_cuti[0]->piket_cuber;
                    $id_pegawai_cuti = $data_cuti[0]->id_pegawai;

                    $log_2022   	 = $this->Cuti_model->getLogCuti($id_pegawai_cuti, '2022');
                    $log_2023   	 = $this->Cuti_model->getLogCuti($id_pegawai_cuti, '2023');
                    $getLogCuber   = $this->Cuti_model->getLogCuber($id_pegawai_cuti, '2023');
                    $digunakanTahun2022 = $sisa_cuti_n1-$sisa_cuti_2023;
                    $count2022 = count($log_2022); 
                    $count2023 = count($log_2023); 

                    if($sisa_cuti_n1 > 6){
                        $penyesuaian = 6;
                    }else{
                        $penyesuaian = $sisa_cuti_n1;
                    }

                    $log_cuber = count($getLogCuber);


                    $sisaCuber = $piket_cuber-$log_cuber ;
                    $pemakaian2023 = 0;
                    for ($i=0; $i < $count2023 ; $i++) { 
                       $jumlah_hari = $log_2023[$i]->jumlah_hari;
                       $pemakaian2023 = $pemakaian2023+$jumlah_hari;
                    }

                    $totalhakCuti = $sisa_cuti_2022+$sisa_cuti_2023+$piket_cuber;

                   
                    #print_array($log_2023);
            ?>


              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Data Cuti Pegawai </h3>
                  </div>
               
                  <div class="table-responsive p-4">

             
                    <div class="clearfix"></div>

                
                      <div class="row">
                            <div class="col-md-12">

                          <?php $this->load->view('admin/data_pegawai/menu_tab');?>
                          <?php echo $msg_update;?>

                                <div class="card mb-4">
                                  <h2 class="card-header"><?php echo  $nama;?> <br>
                                  <?php echo $NIP;?> 
                                  </h2>
                                </div>

                          <div>

                      
                                        
                                <div class="col-12">
                                    <div class="row row-cards ">

                                          
                                    <div class="col-lg-12">
                                      <a href="#" class="btn btn-primary  float-end" data-bs-toggle="modal" data-bs-target="#modal-report">
                                        <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M12 5l0 14"></path><path d="M5 12l14 0"></path></svg>
                                       Update data sisa cuti
                                      </a>
                                      
                                      </div>
                                      <div class="col-sm-6  col-lg-3 ">
                                        <div class="card card-sm ">
                                          <div class="card-body border-left-info">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <h3>Sisa Cuti</h3>
                                                    Tahun 2022 
                                                  
                                                </div>
                                                <div class="col-md-4 text-end">
                                                  <span style="font-size:25px; color:#1fa9d6"><strong><?php echo  $sisa_cuti_2022;?></strong></span><br>
                                                  <small>hari</small>
                                                </div>
                                            </div>
                                        
                                          </div>
                                        </div>
                                        <a href="<?php echo base_url();?>admin/cuti/log_cuti/sisacuti/<?php echo $data_cuti[0]->id_pegawai;?>" class="btn-default d-block text-end mt-2"> Lihat riwayat pemakaian  </a>
                                      </div>

                                      <div class="col-sm-6  col-lg-3">
                                        <div class="card card-sm">
                                          <div class="card-body border-radius border-left-green">
                                          <div class="row">
                                                <div class="col-md-8">
                                                    <h3>Sisa Cuti</h3>
                                                    Tahun 2023
                                                  
                                                </div>
                                                <div class="col-md-4 text-end">
                                                <span style="font-size:25px; color:#3ab77a"><strong><?php echo  $sisa_cuti_2023;?></strong></span><br>
                                                  <small>hari</small>
                                                </div>
                                            </div>
                                              
                                          </div>
                                        </div>
                                        <a href="<?php echo base_url();?>admin/cuti/log_cuti/tahunan/<?php echo $data_cuti[0]->id_pegawai;?>" class="btn-default d-block text-end mt-2"> Lihat riwayat pemakaian  </a>
                                      </div>

                                      <div class="col-sm-6  col-lg-3">
                                        <div class="card card-sm">
                                          <div class="card-body border-radius border-left-blue">
                                          <div class="row">
                                                <div class="col-md-8">
                                                    <h3>Sisa Cuti</h3>
                                                  Piket Cuber
                                                  
                                                </div>
                                                <div class="col-md-4 text-end">
                                                <span style="font-size:25px; color:#5198c7"><strong><?php echo $piket_cuber ;?></strong></span><br>
                                                  <small>hari</small>
                                                </div>
                                            </div>
                                              
                                          </div>
                                        </div>
                                        <a href="<?php echo base_url();?>admin/cuti/log_cuti/cuber/<?php echo $data_cuti[0]->id_pegawai;?>" class="btn-default d-block text-end mt-2"> Lihat riwayat pemakaian  </a>
                                      </div>

                                      <div class="col-sm-6  col-lg-3">
                                        <div class="card card-sm">
                                          <div class="card-body border-radius border-left-orange">
                                          <div class="row">
                                                <div class="col-md-9">
                                                    <h3>Total Cuti</h3>
                                                  yang dapat digunakan
                                                  
                                                </div>
                                                <div class="col-md-3 text-end">
                                                <span style="font-size:25px"><strong><?php echo $totalhakCuti ;?></strong></span><br>
                                                  <small>hari</small>
                                                </div>
                                            </div>
                                              
                                          </div>
                                        </div>
                                      </div>


                                      
                                    </div>
                                </div>
                                      

                                         
                                        <!-- Account -->
                                        
                                    </div>

                                    <div class="col-md-12 mt-4">
                                      <h4>Riwayat Cuti</h4>
                                      <table class="table  table-hover mt-2">
                                          <thead>
                                            <tr>
                                              
                                                <th class="text-center">Tanggal Pengajuan</th>
                                                <th class="text-center">Lama Cuti</th>
                                                <th class="text-center">Tgl Dari</th>
                                                <th class="text-center">Tgl Sampai</th>
                                                <th>Alasan Cuti</th>
                                                <th>Status Cuti</th>
                                              
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <?php



                                            #print_array($riwayat_cuti);
                                              for ($i=0; $i < count($riwayat_cuti) ; $i++) { 
                                                  
                                                    $id_cuti = $riwayat_cuti[$i]->id;
                                                    $tgl = $riwayat_cuti[$i]->tgl;
                                                    $tgl_dari = $riwayat_cuti[$i]->tgl_dari;
                                                    $tgl_sampai = $riwayat_cuti[$i]->tgl_sampai;
                                                    $id_pegganti = $riwayat_cuti[$i]->id_pengganti;
                                                    $status = $riwayat_cuti[$i]->status;
                                                    $hari_cuti = $riwayat_cuti[$i]->hari_cuti;

                                                    $alasan_cuti = $riwayat_cuti[$i]->alasan_cuti;


                                                    $cek_pengganti = $riwayat_cuti[$i]->cek_pengganti;
                                                    $check_kapuskel = $riwayat_cuti[$i]->check_kapuskel;
                                                    $check_ktu = $riwayat_cuti[$i]->check_ktu;
                                                    $check_kapuskec = $riwayat_cuti[$i]->check_kapuskec;

                                                    $thn_cuti = date('Y', strtotime($tgl_sampai));

                                                    #echo $tgl_sampai;

                                                        
                                                    if($status==0){
                                                        $status_cuti = '<span class="badge bg-warning">Pending</span>';
                                                    }else if($status==1){
                                                      $status_cuti = '<span class="badge bg-success">Disetujui</span>';
                                                    }else if($status==2){
                                                        $status_cuti = '<span class="badge bg-orange">Ditolak</span>';
                                                    }else if($status==3){
                                                        $status_cuti = '<span class="badge bg-red">Dibatalkan</span>';
                                                    }else{
                                                        $status_cuti = '<span class="badge bg-yellow">Ditangguhkan</span>';
                                                    }


                                                    if($thn_cuti==2023){


                                                      echo '
                                                      <tr>
                                                        <td style="text-align:center">'.date('d M Y', strtotime($tgl)).' '. $id_cuti.'</td>
                                                        <td style="text-align:center">'. $hari_cuti .' hari</td>
                                                        <td style="text-align:center">'.date('d M Y', strtotime($tgl_dari)).'</td>
                                                        <td style="text-align:center">'.date('d M Y', strtotime($tgl_sampai)).'</td>
                                                        <td>'.$alasan_cuti.'</td>
                                                        <td>'.$status_cuti.'</td>


                                                      </tr>';
                                                    }

                                              }
                                            ?>
                                        </tbody>
                                        
                                    </table>
                                    </div>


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
            <h5 class="modal-title">Update data sisa cuti</h5>
           
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
          
             <form action="<?php echo base_url();?>pegawai/update_sisa_cuti/<?php echo $id_pegawai.'/'.$id_pegawai_cuti;?>" method="post">
                
                    <table class="table">
                        <tr>
                          <th>Sisa tahun 2022</th>
                          <th>Sisa tahun 2023</th>
                          <th>Sisa Cuber</th>
                        </tr>
                        <tr>
                          <td><input type="number" name="2022" id="2022" value="<?php echo $sisa_cuti_2022;?>" class="form-control"></td>
                          <td><input type="number" name="2023" id="2023" value="<?php echo $sisa_cuti_2023;?>"  class="form-control"></td>
                          <td><input type="number" name="cuber" id="cuber" value="<?php echo $piket_cuber;?>"  class="form-control"></td>
                        </tr>
                    </table>

                    <button type="submit" class="btn btn-primary">Simpan</button>
              </form>
                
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

    <script>
      $("#edit_cuti1").click(function(){
        $(".data_cuti_1").hide();
        $(".form_edit_cuti_1").show();

      });

      $(".close1").click(function(){
        $(".form_edit_cuti_1").hide();
        $(".data_cuti_1").show();
      
      });

      $("#edit_cuti2").click(function(){
        $(".data_cuti_2").hide();
        $(".form_edit_cuti_2").show();

      });

      $(".close2").click(function(){
        $(".form_edit_cuti_2").hide();
        $(".data_cuti_2").show();
      
      });
      
     
    </script>
    
  </body>
</html>