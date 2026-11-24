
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
           
                    $message = $this->session->flashdata('message');
                    if($message =='toast-success'){
                      $msg =  '<strong>Success.</strong> <br> Permohonan Pengganti cuti telah disetujui';
                      $icon = 'check-mark.png';
                    }else{
                      $msg = '<strong>Info.</strong> <br>  Permohonan Pengganti cuti ditolak';
                      $icon = 'x-mark.png';
                    }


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
                    <h3 class="card-title">Daftar Permohonan Pengganti Cuti</h3>
                  </div>
                  

                      
                      <div class="card-body py-3">

                          <div id="toast">
                              <div class="icon-toast"><br> <img src="<?php echo base_url();?>assets/images/<?php echo $icon;?>"> </div>
                              <div id="desc" class="py-4"> <?php echo $msg;   ?></div>
                          </div>

                          <div id="toast-confirm" class="toast-info">
                          <br>
                             <center>
                               <img src="<?php echo base_url();?>assets/images/alert.png" width="40">
                                <div class="text-secondary py-2" id="text-alert"></div>


                             </center>
                               
                          </div>

                          <table class="table  table-hover">
                                  <thead>
                                      <tr>
                                        
                                          <th class="text-center">Nama Pemohon</th>
                                          <th class="text-center">Lama Cuti</th>
                                          <th class="text-center">Tgl Dari</th>
                                          <th class="text-center">Tgl Sampai</th>
                                          <th>Alasan Cuti</th>
                                          <th>Action</th>
                                      </tr>
                                  </thead>
                                  <tbody>

                                    <?php

                                          $tahun = 2023;
                                          #print_array($data_cuti);

                                          $jns_pegawai = 'non_pns';
                                          for($a =0; $a < count($data_cuti); $a++){
                                              
                                              $id_cuti = $data_cuti[$a]->id;
                                              $tgl = $data_cuti[$a]->tgl;
                                              $tgl_dari = $data_cuti[$a]->tgl_dari;
                                              $tgl_sampai = $data_cuti[$a]->tgl_sampai;
                                              $id_pegganti = $data_cuti[$a]->id_pengganti;
                                              $status = $data_cuti[$a]->status;
                                              $id_pegawai = $data_cuti[$a]->id_pegawai;
                                              $hari_cuti = $data_cuti[$a]->hari_cuti;


                                              $tahun_cuti = date('Y', strtotime($tgl));


                                              $alasan_cuti = $data_cuti[$a]->alasan_cuti;
                                              $jns_cuti = $data_cuti[$a]->jns_cuti;
                                              $alamat_cuti = $data_cuti[$a]->alamat_cuti;
                                              $no_tlp = $data_cuti[$a]->no_tlp;


                                              
                                              
                                              $Day_start = date('D', strtotime($tgl_dari));
                                              $Day_end   = date('D', strtotime($tgl_sampai));

                                              $detailPegawai = $this->Cuti_model->getPegawaiByID($id_pegawai);

                                                

                                                echo '
                                                  <tr>
                                                    
                                                     <td>'.$detailPegawai[0]->nama.'</td>
                                                     <td style="text-align:center">'.$hari_cuti.' hari</td>
                                                     <td style="text-align:center">'. $Day_start.', '.format_view($tgl_dari).'</td>
                                                     <td style="text-align:center">'.$Day_end.', '.format_view($tgl_sampai).'</td>
                                                     <td>'.$alasan_cuti.'</td>
                                                   
                                                     <td style="text-align:center">
                                                        <button type="button" class="btn btn-danger text-center btn-sm confirm" value="2/'.$id_cuti.'/'.$id_pegganti.'">Tolak</button>
                                                        <button type="button" class="btn btn-success text-center btn-sm confirm" value="1/'.$id_cuti.'/'.$id_pegganti.'">Setujui</button>


                                                     </td>
                                                  </tr>
                                                ';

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



    


    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <!-- Tabler Core -->
    <script src="<?php echo DIST_PATH;?>js/tabler.min.js?1685973381" defer></script>
    

    <script src="<?php echo DIST_PATH;?>libs/litepicker/dist/litepicker.js?1685973381" defer></script>
    <script src="<?php echo DIST_PATH;?>libs/tom-select/dist/js/tom-select.base.min.js?1685973381" defer></script>


    <script>

      <?php

        if($message == 'toast-success'){ ?>
            launch_toast('show toast-success');
          <?php }else if($message == 'toast-warning'){ ?>
            launch_toast('show toast-danger');

         <?php } ?>


      

         function launch_toast(classToast) {
              var x = document.getElementById("toast")
              x.className = classToast;
              setTimeout(function(){ x.className = x.className.replace("show", ""); }, 8000);
          }

          $(".confirm").click(function(){
              $("#toast-confirm").addClass('show');
              var isi = $(this).val();
              var pecah = isi.split("/");
              var status = pecah[0];
             
           


              if(status==1){
                var textBtn = '<br><br><a class="btn text-muted">batal</a>&nbsp;&nbsp; <a href="<?php echo base_url();?>cuti/approve_pengganti_cuti/'+isi+'" class="btn btn-success">Iya, Setujui</a>';
                  $("#text-alert").html('Apakah anda yakin menyetujui sebagai pengganti cuti ini?'+textBtn);
              }else{
                var textBtn = '<br><br><a class="btn  text-muted">batal</a>&nbsp;&nbsp; <a href="<?php echo base_url();?>cuti/approve_pengganti_cuti/'+isi+'" class="btn btn-warning">Iya, Tolak</a>';
                 $("#text-alert").html('Apakah anda yakin menolak sebagai pengganti cuti ini?'+textBtn);
              }

              setTimeout(
                   function(){
                     $("#toast-confirm").removeClass('show');
                  }, 8000
                );
          });

          // function launch_toast_confirm(text_alert) {
          //     var x = document.getElementById("toast-confirm")
          //     x.className = 'show  toast-info';
          //     btnConfirm = '<br><a href="" class="btn btn-info">Iya</a>';
          //     document.getElementById("text-alert").innerHTML = text_alert+btnConfirm;
          //     setTimeout(function(){ x.className = x.className.replace("show", ""); }, 7000);
          // }
   
  </script>
    
  </body>
</html>