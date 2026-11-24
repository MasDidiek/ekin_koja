
<!doctype html>

<html lang="en">
  <head>
  <?php $this->load->view('admin/master/meta');?>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  
  </head>
  <body >

    <script src="<?php echo DIST_PATH;?>js/demo.min.js?1685973381"></script>
    <div class="page">
      <!-- Sidebar -->
      <aside class="navbar navbar-vertical navbar-expand-lg" style="background:#2b3d54">
        <div class="container-fluid">
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" style="color:#FFF" data-bs-target="#sidebar-menu" aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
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

            #print_array($this->session->userdata);
                    $this->load->view('cuti/header');

                    
                    $message_success = $this->session->flashdata('message_success');
                    $message_error = $this->session->flashdata('message_error');
                    $message = $this->session->flashdata('message');
                    $start_date = $this->session->userdata('start_date');
                    $end_date = $this->session->userdata('end_date');
                    $jns_cuti = $this->session->userdata('jns_cuti');

                    if($start_date == ''){
                        $start_date =  date('d-m-Y');
                        $end_date =  date('d-m-Y');
                    }
                  

                    $usergroup = $this->session->userdata('usergroup');
                  
                    if($usergroup==6){
                    
                      $this->load->view('cuti/menu');
                    }else if($usergroup==3){
                      //ktu , kasatpel. kapuskel
                      $this->load->view('admin/master/aside');
                    }else if($usergroup==7){
                      //pegawai non PNS
                      $this->load->view('cuti/menu_non_pns');
                    }


                    

                  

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
                  
                  <a href="#" class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#modal-report">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                        Buat Pengajuan Cuti
                  </a>

                  <a href="#" class="btn btn-default float-end me-2">
                    
                      Lihat Riwayat Cuti
                  </a>
             
                  
              </div>
              <!-- Page title actions -->
            
              <?php 
                  echo $message ;

                  #print_array( $my_cuti);

                  
                  $id_pegawai   = $detailPegawai[0]->id_pegawai;
                  $jns_pegawai = $detailPegawai[0]->jns_pegawai;
                  $sisa_cuti_2022 = $detailPegawai[0]->sisa_cuti_2022;
                  $sisa_cuti_2023 = $detailPegawai[0]->sisa_cuti_2023;
                  $piket_cuber     = $detailPegawai[0]->piket_cuber;

                  $numPengganti = count($pengganti);

                  $totalhakCuti = $sisa_cuti_2022+$sisa_cuti_2023+$piket_cuber;
               
                  
              ?>
            </div>
          </div>
        </div>
        <!-- Page body -->
        <div class="page-body">
          



          <div class="container-fluid">
              <div class="row row-deck row-cards">


                  <div class="col-12">
                      <div class="row row-cards ">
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

                          <a href="<?php echo base_url();?>cuti/log_cuti/sisacuti" class="btn-default d-block text-end mt-2"> Lihat riwayat pemakaian  </a>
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
                          <a href="<?php echo base_url();?>cuti/log_cuti/tahunan" class="btn-default d-block text-end mt-2"> Lihat riwayat pemakaian  </a>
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
                          <a href="<?php echo base_url();?>cuti/log_cuti/cuber" class="btn-default d-block text-end mt-2"> Lihat riwayat pemakaian  </a>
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
                        
                    <div class="col-12">
                        <div class="row row-cards">
                            <div class="col-sm-6  col-lg-12">
                              <div class="card card-sm">
                                <div class="card-body">



                                
                              
                                    <h3>Pengajuan Cuti</h3>  <br>
                                    <?php
                                     
                                    if(count($my_cuti)==0){
                                      echo '<div class="alert ">Belum ada pengajuan cuti</div>';
                                    }else{
                                      
                                      for ($a=0; $a < count($my_cuti) ; $a++) { 
                                            
                                            $id_cuti = $my_cuti[$a]->id;
                                            $tgl = $my_cuti[$a]->tgl;
                                            $tgl_dari = $my_cuti[$a]->tgl_dari;
                                            $tgl_sampai = $my_cuti[$a]->tgl_sampai;
                                            $id_pegganti = $my_cuti[$a]->id_pengganti;
                                            $status = $my_cuti[$a]->status;
                                            $hari_cuti = $my_cuti[$a]->hari_cuti;

                                            $alasan_cuti = $my_cuti[$a]->alasan_cuti;

                                            $penggantiCuti = $this->Cuti_model->getPegawaiByID($id_pegganti);
                                            $nama_pengganti = $penggantiCuti[0]->nama;

                                            $cek_pengganti = $my_cuti[$a]->cek_pengganti;
                                            $check_kapuskel = $my_cuti[$a]->check_kapuskel;
                                            $check_ktu = $my_cuti[$a]->check_ktu;
                                            $check_kapuskec = $my_cuti[$a]->check_kapuskec;

                                            if($cek_pengganti==0){
                                                      $status_cuti = '<span class="badge bg-orange-lt">Menunggu Approve Pengganti</span>';
                                              }else{
                                                  if($check_kapuskel==0){
                                                      
                                                      if($jns_pegawai=='pns'){
                                                          //klo PNS langsung di acc oleh KTU, cek status KTU
                                                            if($check_ktu==0){
                                                              $status_cuti = '<span class="badge bg-yellow-lt">Menunggu Approve KTU</span>';
                                                          }else{
                                                              if($check_kapuskec==0){
                                                                  $status_cuti = '<span class="badge bg-lime-lt">Menunggu Approve Kapus Kec.</span>';
                                                              }
                                                          }
                                                      }else{
                                                            $status_cuti = '<span class="badge bg-cyan-lt">Menunggu Approve Kapus Kel.</span>';
                                                      }
                                                      
                                                      
                                                  }else{
          
                                                      if($check_ktu==0){
                                                          $status_cuti = '<span class="badge bg-yellow-lt">Menunggu Approve KTU</span>';
                                                      }else{
                                                          if($check_kapuskec==0){
                                                              $status_cuti = '<span class="badge bg-cyan">Menunggu Approve Kapus Kec.</span>';
                                                          }
                                                      }
                                                  }
                                              }
                                        
                                      
                                      ?>
                                      
                                      
                                          <table class="mt-2 table">
                                              <tr>
                                                <td width="300">Tanggal Pengajuan
                                                  <br>  <div class="text-muted"><?php echo  date('d M Y', strtotime($tgl));?></div>
                                                    
                                                </td>

                                                <td>Status Pengajuan Cuti
                                                  <br>  <div class="text-muted"><?php echo $status_cuti;?></div>
                                                    
                                                </td>

                                              </tr>

                                              <tr height="80">
                                                <td>Tanggal Cuti
                                                  <br>  <div class="text-muted"><?php echo  date('d M Y', strtotime($tgl_dari));?> s/d <?php echo  date('d M Y', strtotime($tgl_sampai));?></div>
                                                    
                                                </td>
                                                <td>Lama Cuti
                                                  <br>  <div class="text-muted"><?php echo $hari_cuti;?> hari</div>
                                                    
                                                </td>
                                             </tr>

                                             <tr height="80">
                                                <td>Pengganti Selama Cuti
                                                  <br>  <div class="text-muted"><?php echo $nama_pengganti;?></div>
                                                    
                                                </td>
                                                <td>Alasan Cuti
                                                  <br>  <div class="text-muted"><?php echo $alasan_cuti ;?></div>

                                                  <div class="text-end">
                                                     <?php
                                                            if($status==0){
                                                              echo '   <a href="#" class="btn  btn-azure">Ubah</a>
                                                                <button type="button" value="'.$id_cuti.'" class="btn  btn-danger cancel_cuti" data-bs-toggle="modal" data-bs-target="#modal-danger">Batalkan</button>';
                                                              }else{
                                                              echo '   <a href="#" class="btn disabled">Ubah</a>
                                                                <button type="button" class="btn  disabled">Batalkan</button>';
                                                              }
                                                        ?>
                                                          
                                                    </div>
                                                </td>
                                             </tr>
                                          </table>



                                      <?php
                                      
                                     
                         

                                      }  //close loop
                                    
                                    } //close if 
                                    
                                    ?>
                                              
                                     
                                 
                              
                                </div>
                              </div>


                           
                          </div>

                          <div id="toast">
    

                            
                            <div id="desc">
                              <strong>Info!! </strong><br> Ada  <strong><?php echo $numPengganti;?></strong>  permohonan Pengganti Cuti
                              <br><br>
                              <a href="<?php echo base_url();?>cuti/permohonan_pengganti_cuti/<?php echo $id_pegawai;?>" class="btn btn-info">Lihat Semua</a></div>
                        </div>

                          
                          <div class="row mt-4 ">
                            <div class="card-body">
                            <div class="col-md-12">
                                <h3>Riwayat Cuti</h3>
                                  <a href="http://" class="btn btn-default">Pending</a>
                                  <a href="http://" class="btn btn-default">Disetujui</a>
                                  <a href="http://" class="btn btn-default">Ditolak</a>
                                  <a href="http://" class="btn btn-default">Batal</a>

                        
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
                    <a href="." class="link-secondary">Ekinerja </a>.
                    All rights reserved.
                  </li>
                  <li class="list-inline-item">
                    <a href="./changelog.html" class="link-secondary" rel="noopener">
                     
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </footer>
      </div>
    </div>



    <div class="modal modal-blur fade" id="modal-danger" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="modal-status bg-danger"></div>
          <div class="modal-body text-center py-4">
            <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10.24 3.957l-8.422 14.06a1.989 1.989 0 0 0 1.7 2.983h16.845a1.989 1.989 0 0 0 1.7 -2.983l-8.423 -14.06a1.989 1.989 0 0 0 -3.4 0z" /><path d="M12 9v4" /><path d="M12 17h.01" /></svg>
            <h3>Are you sure?</h3>
            <div class="text-secondary">Apakah Anda ingin membatalkan cuti ini?</div>
          </div>
          <div class="modal-footer">
            <div class="w-100">
              <div class="row">
                <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                    Cancel
                  </a></div>
                <div class="col">
                    <div class="link"></div>
                
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>



    
    



    <div class="modal modal-blur fade" id="modal-report" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Formulir Pengajuan Cuti</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form method="post" name="search" action="<?php echo base_url(); ?>cuti/check_date">
              <div class="modal-body  bg-white">
                 <div class="text-secondary">
                        Tanggal Cuti : 
                        <div class="mx-2">
                       

                                <div class="input-icon" style="width:140px; float:left; margin-right:5px">
                            
                                    <span class="input-icon-addon"><!-- Download SVG icon from http://tabler-icons.io/i/calendar -->
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z"></path><path d="M16 3v4"></path><path d="M8 3v4"></path><path d="M4 11h16"></path><path d="M11 15h1"></path><path d="M12 15v3"></path></svg>
                                    </span>
                                    <input class="form-control" name="start_date" placeholder="Select a date" id="datepicker-icon-prepend" value="<?php echo $start_date;?>">
                                </div>

                                <div class="input-icon" style="width:140px; float:left">
                            
                                    <span class="input-icon-addon"><!-- Download SVG icon from http://tabler-icons.io/i/calendar -->
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z"></path><path d="M16 3v4"></path><path d="M8 3v4"></path><path d="M4 11h16"></path><path d="M11 15h1"></path><path d="M12 15v3"></path></svg>
                                    </span>
                                    <input class="form-control" name="end_date"  placeholder="Select a date" id="datepicker-end" value="<?php echo $end_date ;?>">
                                </div>

                                <div class="clearfix"></div>
                                
<br>

                                <div class="mb-3">
                                    <div class="form-label">Jenis Cuti</div>
                                    <select class="form-select" name="jns_cuti">
                                        <option value="1">Cuti Tahunan</option>
                                        <option value="2">Cuti Besar  </option>
                                        <option value="3"> Cuti Bersalin</option>
                                        <option value="4">Cuti Alasan Penting  </option>
                                        <option value="5">Cuti Sakit  </option>
                                    </select>
                                </div>
                              
                              <div class="clearfix"></div>
                                    
                                    <br>
                            
                        </div>
              </div>
              <div class="modal-footer">
                <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                  Cancel
                </a>
                <button class="btn btn-primary" class="btn btn-primary ms-auto">
              
                 Selanjutnya
                </button>
              </div>

           </form>
        </div>
      </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <!-- Tabler Core -->
    <script src="<?php echo DIST_PATH;?>js/tabler.min.js?1685973381" defer></script>
    

    <script src="<?php echo DIST_PATH;?>libs/litepicker/dist/litepicker.js?1685973381" defer></script>
    <script src="<?php echo DIST_PATH;?>libs/tom-select/dist/js/tom-select.base.min.js?1685973381" defer></script>


    <script>
        document.addEventListener("DOMContentLoaded", function () {
                new Litepicker({
                    element: document.getElementById('datepicker-icon-prepend'),
                    format:"DD-MM-YYYY",
                    buttonText: {
                        previousMonth: `<!-- Download SVG icon from http://tabler-icons.io/i/chevron-left -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg>`,
                        nextMonth: `<!-- Download SVG icon from http://tabler-icons.io/i/chevron-right -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg>`,
                    },
                            setup: (picker) => {

                                picker.on('show', () => {
                                let date = picker.getDate();
                           
                                });

                            }
                    })

        });

        document.addEventListener("DOMContentLoaded", function () {
                new Litepicker({
                    element: document.getElementById('datepicker-end'),
    
                    format:"DD-MM-YYYY",
                    buttonText: {
                        previousMonth: `<!-- Download SVG icon from http://tabler-icons.io/i/chevron-left -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg>`,
                        nextMonth: `<!-- Download SVG icon from http://tabler-icons.io/i/chevron-right -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg>`,
                    },
                            setup: (picker) => {

                                picker.on('show', () => {
                                let date = picker.getDate();
                               
                                });

                            }
                    })

        });


        $(".cancel_cuti").click(function(){

          var id_cuti = $(this).val();
          var link    = '<a href="<?php echo base_url();?>cuti/cancel_pengajuan_cuti/'+id_cuti+'" class="btn btn-danger w-100"> Ya, Batalkan </a>';

          $(".link").html(link);

        });

        function goToDetail(id_cuti){
          location.href = '<?php echo base_url();?>cuti/detail_cuti_pns/'+id_cuti;
        }

        
        numPengganti = '<?php echo $numPengganti;?>';

        if(numPengganti > 0){
          launch_toast();
        }
       

        function launch_toast() {
          var x = document.getElementById("toast");
        
            x.className = "show toast-warning";
              setTimeout(function(){ x.className = x.className.replace("show", ""); }, 5000);
          }

   
  </script>
    
  </body>
</html>