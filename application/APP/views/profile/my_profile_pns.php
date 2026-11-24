
<html lang="en">
  <head>
  <?php $this->load->view('admin/master/meta');?>
  <style>
    .alert-danger{
        background: #fdf1f1;
        color:#d73838
    }

    .alert-warning{
      background: #fcf7ef;
        color:#d7840b
    }

    .alert-success{
        background: #f3fdf4;
        color:#17691f
    }
    .font-sm{
        font-size:12px;
    }

  
    .border-bottom-info{
      border-bottom:5px solid #1da1f2;
    }
    
    .border-left-info{
      border-left:4px solid #1fa9d6;
    }
    

    .border-left-green{
      border-left:4px solid #3ab77a;
    }
    
    .border-left-blue{
      border-left:4px solid #5198c7;
    }

    .border-left-orange{
      border-left:4px solid #f6872e;
    }

  </style>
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
                <h2 class="page-title">
                  Account Settings
                </h2>
              </div>
            </div>
          </div>

        </div>

        <?php
        
        #print_array($detail_pegawai);
        // [id_pegawai] => 359
        // [nama] => dr. Sri Setyastuti 
        // [nip] => 198009242014032002
        // [nrk] => 184442
        // [golongan] => Penata Tk I (III/D)
        // [rumpun] => 1
        // [id_jabatan] => 22
        // [id_puskesmas] => 3
        // [id_poli] => 1
        // [password] => 69df035b72555aa9bbd9feea9bb03e70
        // [jns_pegawai] => pns
        // [jns_jam_kerja] => reg
        // [usergroup] => 5
        // [id_pj] => 538
        // [keterangan] => 
        // [sisa_cuti_n] => 0
        // [sisa_cuti_n1] => 4
        // [sisa_cuti_2022] => 0
        // [sisa_cuti_2023] => 11
        // [piket_cuber] => 0
        // [no_rekening] => 
        // [no_hp] => 
        // [email] => 
        // [notif] => 0
        // [photo_profile] => 
        // [pendidikan] => 
        // [jurusan] => 

          $id_pegawai    = $detail_pegawai[0]->id_pegawai;
          $photo_profile = $detail_pegawai[0]->photo_profile;


          $pathPP 	= base_url().'uploads/photo_profile/' . $photo_profile;

        
        
        ?>

        <!-- Page body -->
        <div class="page-body">
          <div class="container-fluid ">
            <div class="card">
              <div class="row g-0">
                <div class="col-12 col-md-3 border-end">
                  <div class="card-body">
                    <h4 class="subheader">Business settings</h4>
                    <div class="list-group list-group-transparent">
                      <a href="<?php echo base_url();?>profile/my_profile_pns" class="list-group-item list-group-item-action d-flex align-items-center active">My Profile</a>
                      <a href="#" class="list-group-item list-group-item-action d-flex align-items-center">Diklat</a>
                      <a href="<?php echo base_url();?>profile/uraian_tugas_pns" class="list-group-item list-group-item-action d-flex align-items-center">Uraian Tugas</a>
                      <a href="./settings-plan.html" class="list-group-item list-group-item-action d-flex align-items-center">SIP/STR</a>
                     
                    </div>
                  
                  </div>
                </div>


                <div class="col-12 col-md-9 d-flex flex-column">
                  <div class="card-body">
                    <h2 class="mb-4">My Account</h2>
                    <?php   echo  $message_success; ?>
                    <h3 class="card-title">Profile Details</h3>
                    <div class="row align-items-center">
                      <?php
                            if (file_exists($pathPP)) {

                              // echo $pathPP;
                              // echo 'ada photo profile';
                              // echo '<img src="'.$pathPP.'">';
                            }else{
                              // /echo 'ga ada photo profile';
                            }

                      ?>
                      <div class="col-auto"><span class="avatar avatar-xl" style="background-image: url(<?php echo base_url();?>assets/images/user-pp.png)"></span>
                      </div>

                      <div class="col-auto">
                          <button type="button" class="btn upload-pp">
                            Change avatar
                          </button>

                          <div class="border box-upload-file p-2 mt-2 d-none">
                            <form method="post" action="<?php echo base_url();?>profile/update_photo/<?php echo $id_pegawai;?>/pns"  enctype="multipart/form-data">
                              <h3>Upload Photo Profile</h3>

                              <div class="alert alert-warning mb-2  bg-yellow-lt">
                                    Maximum Ukuran File : 2 MB<br>
                                    Ukuran gambar : 1000px x 1000px
                                </div>
                                <input type="file" class="form-control" name="imageupload"> <br>
                                <button type="submit" class="btn btn-info float-end">Upload</button>
                                <div class="clearfix"></div>
                                
                              </div>

                              </form>
                              


                        </div>
                   
                    </div>
                  
                    <Br>

                    <form action="<?php echo base_url();?>profile/update_my_profile" method="post">
                    <div class="row g-3">

                      <div class="col-md">
                        <div class="form-label">Nama</div>
                        <input type="text" class="form-control" value="<?php echo $detail_pegawai[0]->nama;?>" name="nama" >
                      </div>

                      <div class="col-md">
                        <div class="form-label">NIP</div>
                        <input type="text" class="form-control" value="<?php echo $detail_pegawai[0]->nip;?>" name="nip" >
                      </div>

                        <div class="col-md">
                          <div class="form-label">NRK</div>
                          <input type="text" class="form-control" value="<?php echo $detail_pegawai[0]->nrk;?>" name="nrk" >
                        </div>
                      


                    </div>

                    <div class="row mt-2 g-3">

                         <div class="col-md">
                            <div class="form-label">Golongan</div>
                            <input type="text" class="form-control" value="<?php echo $detail_pegawai[0]->golongan;?>" name="golongan" >
                          </div>
                          <div class="col-md">
                            <div class="form-label">Rumpun Kerja</div>
                            <select name="rumpun_kerja" id="rumpun_kerja" class="form-control">

                                    <?php
                                       $rumpun =  $detail_pegawai[0]->rumpun;
                                       if($rumpun=='ukp'){
                                          echo '  <option value="ukp" selected>UKP</option>
                                          <option value="ukm">UKM</option>
                                          <option value="admen">ADMEN</option>';
                                       }else if($rumpun=='ukm'){
                                        echo '  <option value="ukp">UKP</option>
                                        <option value="ukm" selected>UKM</option>
                                        <option value="admen">ADMEN</option>';
                                       }else{
                                        echo '  <option value="ukp">UKP</option>
                                        <option value="ukm">UKM</option>
                                        <option value="admen" selected>ADMEN</option>';
                                       }

                                    ?>
                             

                            </select>
                           
                          
                          </div>

                          <div class="col-md">
                            <div class="form-label">Puskesmas</div>


                            <select name="id_puskesmas" id="id_puskesmas" class="form-control">
                              <?php
                                for ($i=0; $i < count($mst_puskesmas) ; $i++) { 

                                  if($detail_pegawai[0]->id_puskesmas == $mst_puskesma[$i]->id_puskesmas){
                                    echo ' <option value="'.$mst_puskesmas[$i]->id_puskesmas.'" selected>'.$mst_puskesmas[$i]->nama.'</option>';
                                  }else{
                                    echo ' <option value="'.$mst_puskesmas[$i]->id_puskesmas.'">'.$mst_puskesmas[$i]->nama.'</option>';
                                  }

                                  
                                }
                              ?>
                              
                           
                            </select>


                          </div>

                   </div>

                   <div class="row mt-2 g-3">
                          <div class="col-md">
                              <div class="form-label">No Telepon</div>
                                <input type="text" class="form-control" value="<?php echo $detail_pegawai[0]->no_hp;?>" name="no_hp" >
                            </div>
                    

                          <div class="col-md">
                            <div class="form-label">Email</div>
                            <input type="text" class="form-control" value="<?php echo $detail_pegawai[0]->email;?>" name="email" >
                          </div>
                      

                   </div>
                   
                    
                    
                  <Br>
                  <div class="card-footer bg-transparent mt-auto">
                    <div class="btn-list justify-content-end">
                    
                      <button type="submit" class="btn btn-primary">
                        Update Data
                      </button>
                    </div>
                  </div>
                </div>

                </form>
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

    <script>
      $(".upload-pp").click(function(){
         $(".box-upload-file").removeClass('d-none');
        // $("#fileupload").trigger("click");

      });
    </script>

  </body>
</html>


