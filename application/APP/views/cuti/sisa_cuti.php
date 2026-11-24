
<!doctype html>

<html lang="en">
  <head>
  <?php $this->load->view('admin/master/meta');?>
  <style>
    .alert-danger{
        background: #fdf1f1;
        color:#d73838
    }

    .alert-success{
        background: #f3fdf4;
        color:#17691f
    }
    .font-sm{
        font-size:12px;
    }
  </style>
  </head>
  <body >

    <script src="<?php echo DIST_PATH;?>js/demo.min.js?1685973381"></script>
    <div class="page">
      <!-- Sidebar -->
      <aside class="navbar navbar-vertical navbar-expand-lg" style="background:#2b3d54">
        <div class="container-fluid">
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <h1 class="navbar-brand">
            <a href=".">
              <img src="<?php echo base_url();?>new_assets/images/logo-ekin-baru.png" width="150">
            </a>
          </h1>
          <div class="navbar-nav flex-row d-lg-none">
            <div class="nav-item d-none d-lg-flex me-3">
              <div class="btn-list">
                <a href="https://github.com/tabler/tabler" class="btn" target="_blank" rel="noreferrer">
                  <!-- Download SVG icon from http://tabler-icons.io/i/brand-github -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 19c-4.3 1.4 -4.3 -2.5 -6 -3m12 5v-3.5c0 -1 .1 -1.4 -.5 -2c2.8 -.3 5.5 -1.4 5.5 -6a4.6 4.6 0 0 0 -1.3 -3.2a4.2 4.2 0 0 0 -.1 -3.2s-1.1 -.3 -3.5 1.3a12.3 12.3 0 0 0 -6.2 0c-2.4 -1.6 -3.5 -1.3 -3.5 -1.3a4.2 4.2 0 0 0 -.1 3.2a4.6 4.6 0 0 0 -1.3 3.2c0 4.6 2.7 5.7 5.5 6c-.6 .6 -.6 1.2 -.5 2v3.5" /></svg>
                  Source code
                </a>
                <a href="https://github.com/sponsors/codecalm" class="btn" target="_blank" rel="noreferrer">
                  <!-- Download SVG icon from http://tabler-icons.io/i/heart -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon text-pink" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" /></svg>
                  Sponsor
                </a>
              </div>
            </div>

           
           
          <?php
            //user biasa
                    $this->load->view('cuti/header');
                    $message_success = $this->session->flashdata('message_success');
                    $message_error = $this->session->flashdata('message_error');
                    $message = $this->session->flashdata('message');
                    $start_date = $this->session->userdata('start_date');
                    $end_date = $this->session->userdata('end_date');
                    $jns_cuti = $this->session->userdata('jns_cuti');
                    $case = $this->uri->segment(3);

                    if($start_date == ''){
                        $start_date =  date('d-m-Y');
                        $end_date =  date('d-m-Y');
                    }
                  
                    $totalHariSisaCuti = 0;
                    for($i =0; $i < count($log_cuti); $i++) {
                      $jumlah_hari  = $log_cuti[$i]->jumlah_hari;
                      $totalHariSisaCuti =  $totalHariSisaCuti +$jumlah_hari;
                    }



                    $usergroup      = $this->session->userdata('usergroup');
                   
                    $sisa_cuti_2022 = $detail_pegawai[0]->sisa_cuti_2022;

                    $totalSisaCuti = $totalHariSisaCuti+ $sisa_cuti_2022; //total sisa cuti tahun lalu

                    $sisa_cuti_2023 = $detail_pegawai[0]->sisa_cuti_2023;
                    $piket_cuber    = $detail_pegawai[0]->piket_cuber;

           
                    if($case=='tahunan'){
                      $hakCuti = 12;
                    }else if($case=='sisacuti'){
                      $hakCuti = $detail_pegawai[0]->sisa_cuti_n1;
                    }else{
                      $hakCuti = 1;
                    }


                  
                    if($usergroup==6){
                    
                      $this->load->view('cuti/menu');
                    }else if($usergroup==7){
                      //pegawai non PNS
                      $this->load->view('cuti/menu_non_pns');
                    }else{
                      $this->load->view('admin/master/aside');
                    }



                    $sisaCuti = $totalSisaCuti-$totalHariSisaCuti;


                  

            ?>



          
        </div>
      </aside>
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
                 Cuti
                </h2>
              </div>
              <!-- Page title actions -->
             

            </div>
          </div>
        </div>
        <!-- Page body -->
        <div class="page-body">
          <div class="container-fluid">
            <div class="row row-deck row-cards">

              
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Log Penggunaan  <?php echo $title_cuti;?></h3>
                  </div>


                  
                    <div class="card-body py-3">

                          <a href="<?php echo base_url();?>cuti/index" class="text-danger"> 
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-back-up" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M9 14l-4 -4l4 -4"></path>
                            <path d="M5 10h11a4 4 0 1 1 0 8h-1"></path>
                          </svg>
                          Kembali</a>


                          <div class="row">
                            <div class="col-md-3 border m-2 p-2 text-primary">Hak <?php echo $title_cuti;?> : <strong><?php echo  $hakCuti;?> hari </strong></div>
                            <div class="col-md-3 border m-2 p-2 text-warning">Cuti Terpakai : <strong id="info-total"></strong></div>
                            <div class="col-md-3 border m-2 p-2 text-success">Sisa Cuti : <strong id="info-sisa"><?php echo $sisaCuti;?></strong></div>
                          </div>
                      
                          <table class="table table-bordered mt-2">
                              <thead>
                                  <tr>
                                      <th class="text-center">No</th>
                                      <th class="text-center">Tanggal Approve</th>
                                      <th class="text-center">Lama Cuti</th>
                                      <th class="text-center">Tgl Dari</th>
                                      <th class="text-center">Tgl Sampai</th>
                                      <th>Alasan Cuti</th>
                                   
                                  </tr>
                              </thead>
                          <?php


                              $total = 0;
                              for($a =0; $a < count($log_cuti); $a++) {
                                  $id_cuti = $log_cuti[$a]->id_cuti;
                                  $hari_cuti = $log_cuti[$a]->jumlah_hari;
                                  $detail_cuti = $this->Cuti_model->getDataDetailCuti($id_cuti);

                                  $tgl = $detail_cuti[0]->tgl;
                                  $tgl_dari = $detail_cuti[0]->tgl_dari;
                                  $tgl_sampai = $detail_cuti[0]->tgl_sampai;
                                  $alasan = $detail_cuti[0]->alasan_cuti;
                                  $tgl_check_ktu = $detail_cuti[0]->tgl_check_ktu;
                                  #$hari_cuti = $detail_cuti[0]->hari_cuti;
                                  $total = $total +$hari_cuti;

                                echo '
                                <tr>
                                    <td class="text-center">'.($a+1).'</td>
                                    <td class="text-center">'.format_view($tgl_check_ktu).'</td>
                                    <td class="text-center">'.$hari_cuti.' hari</td>
                                    <td class="text-center">'. format_view($tgl_dari).'</td>
                                    <td class="text-center">'. format_view($tgl_sampai).'</td>
                                    <td>'.$alasan.'</td> 
                                </tr>';


                              }
                           
                      
                          
                        ?>


                            <input type="hidden" name="total" value="<?php echo $total ;?>" id="total_cuti">
                            <tr>
                            <td></td>
                              <td  class="text-center">Total</td>
                              <td  class="text-center"><?php echo $total ;?> hari</td>
                              <td></td>
                            </tr>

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


    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <!-- Tabler Core -->
    <script src="<?php echo DIST_PATH;?>js/tabler.min.js?1685973381" defer></script>
    

    <script src="<?php echo DIST_PATH;?>libs/litepicker/dist/litepicker.js?1685973381" defer></script>
    <script src="<?php echo DIST_PATH;?>libs/tom-select/dist/js/tom-select.base.min.js?1685973381" defer></script>


    <script>

        var total_cuti = $("#total_cuti").val();
        var sisa = 12-total_cuti;

        $("#info-total").html(total_cuti+" hari");
       // $("#info-sisa").html(sisa+" hari");
      
                            
   
  </script>
    
  </body>
</html>