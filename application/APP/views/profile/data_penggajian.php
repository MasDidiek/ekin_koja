
<html lang="en">
  <head>
  <?php $this->load->view('admin/master/meta');?>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
   
    .tab-button{
        margin: 2px 20px;
        padding:5px 10px;
        font-size: 14px;
        border: 1px solid #DDD;
        border-radius: 3px;
        color: #333;
    }

    .tab-button:hover{
        text-decoration: none;
        color: #f6995f;
        border: 1px solid #f6995f;
    }
    .tab-active{
        color: #d3360f;
        border: 1px solid #f6995f;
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
                  
                    echo $usergroup;
                    if($usergroup==6){
                    
                      $this->load->view('cuti/menu');
                    }else if($usergroup==7){
                      //pegawai non PNS
                      $this->load->view('cuti/menu_non_pns');
                    }else{
                        $this->load->view('admin/master/aside');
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
        
      

        $nip       = $this->session->userdata('nip');

		
			# 'pgawai NON PNS';
            // [id_pegawai_gaji] => 926
            // [id_pegawai] => 278
            // [nama] => Rika
            // [NIP] => 10202719960902201809240
            // [jns_kel] => 2
            // [nik] => 12
            // [jabatan] => Bidan Pelaksana
            // [tgl_masuk] => 2018-09-05
            // [tmt] => 2018-09-05
            // [keterangan] => 
            // [status] => 4
            // [status_pajak] => 0
            // [ptkp] => 4500000
            // [janda_duda] => 0
            // [pendidikan] => D III/D IV
            // [jurusan] => Kebidanan
            // [nama_sekolah] => 
            // [gaji_pokok] => 4285444
            // [npwp] => 827803792407000
            // [no_rekening] => 20523179442
            // [last_update] => 0000-00-00
            // [pengkalian] => 0.8
            // [status_kerja] => 1
            // [jabfung] => 
            // [id_pegawai_ekin] => 278
            // [id_validator] => 2
            // [pph21] => 132835
            // [bpjs] => 49018
            // [bpjs_tk] => 128563
            // [bpjs_benerin] => 0
            // [masa_kerja] => 4-6
            // [masa_kerja_detail] => 5-0-25
            // [tahun_anggaran] => 2023
            // [id_jabatan] => 12
            // [id_pendidikan] => 4
            // [puskesmas] => Puskesmas Cilincing
            // [nip] => 10202719960902201809240
            // [rumpun_kerja] => ukm
            // [id_puskesmas] => 1
            // [id_bagian] => 12
            // [no_ktp] => 3275034209960033
            // [status_pernikahan] => 1
            // [kota_lahir] => Jakarta
            // [tgl_lahir] => 1996-09-02
            // [alamat] => pondok ungu permai blok e17
            // [password] => e10adc3949ba59abbe56e057f20f883e
            // [photo] => 
            // [shift] => 0
            // [no_hp] => 0
            // [email] => 
            $jns_pegawai = 'non_pns';
            $id_pegawai    = $detail_pegawai[0]->id_pegawai;
            $photo_profile = $detail_pegawai[0]->photo;


            $bpjs_tk = $detail_pegawai[0]->bpjs_tk;
            $bpjs           =  $detail_pegawai[0]->bpjs;
            $pph21        = $detail_pegawai[0]->pph21;

            $tgl_masuk        = $detail_pegawai[0]->tgl_masuk;
            $masa_kerja_detail        = $detail_pegawai[0]->masa_kerja_detail;


            $jmlhTunjangan = $detail_pegawai[0]->gaji_pokok*$detail_pegawai[0]->pengkalian;

         

          #print_array($detail_pegawai);

          $pathPP 	= base_url().'uploads/photo_profile/' . $photo_profile;

        
        
        ?>

        <!-- Page body -->
        <div class="page-body">
          <div class="container-fluid ">
            <div class="card">
              <div class="row g-0">
                <div class="col-12 col-md-3 border-end">
                  <div class="card-body">
                    
                  <h3 class="card-title">Profile Picture</h3>
                         <center>
                           

                                <div class="col-auto"><span class="avatar avatar-xl" style="background-image: url(<?php echo $pathPP;?>)"></span> </div>
                                    <br>
                                   <h1><?php echo $detail_pegawai[0]->nama;?></h1>


                                   Join Date : <strong> <?php echo format_semi($tgl_masuk);?></strong><br>
                                   
                        
                          </center>


                    <div class="list-group list-group-transparent mt-4">

                        <a href="<?php echo base_url();?>profile/my_profile" class="tab-button"> <i class="fa-solid fa-user"></i>  &nbsp;&nbsp;    My Profile</a>
                        <a href="<?php echo base_url();?>profile/data_penggajian" class="tab-button  tab-active"> <i class="fa-solid fa-money-bill-wave"></i> &nbsp;&nbsp;  Data Penggajian</a>

                        <a href="#"  class="tab-button"><i class="fa-solid fa-layer-group"></i>&nbsp;&nbsp;  Diklat</a>
                        <a href="<?php echo base_url();?>profile/uraian_tugas_pns" class="tab-button"><i class="fa-solid fa-file-lines"></i>&nbsp; &nbsp;  Uraian Tugas</a>
                        <a href="<?php echo base_url();?>profile/sip_str" class="tab-button"><i class="fa-solid fa-file-shield"></i> &nbsp; SIP/STR</a>
                        
                    </div>
                  
                  </div>
                </div>


                <div class="col-12 col-md-9 d-flex flex-column">
                  <div class="card-body">
                  <h3 class="card-title">Profile Details</h3>
                
                

                    <form action="#" method="post">
                    <div class="row g-3">

                      <div class="col-md">
                        <div class="form-label">Gaji Pokok</div>
                        <input type="text" class="form-control" disabled value="<?php echo rupiah($detail_pegawai[0]->gaji_pokok);?>" name="gaji_pokok" >
                      </div>

                      <div class="col-md">
                        <div class="form-label">Pengali Tunjangan</div>
                        <input type="text" class="form-control" disabled value="<?php echo $detail_pegawai[0]->pengkalian;?>" name="pengkalian" >
                      </div>

                        <div class="col-md">
                          <div class="form-label">Jumlah Tunjangan Pokok</div>
                          <input type="text" class="form-control" value="<?php echo rupiah($jmlhTunjangan);?>" name="tkd" disabled >
                        </div>
                      


                    </div>
                   

                   

                   <div class="row mt-2 g-3">
                       <div class="col-md">
                            <div class="form-label">Pajak pph21</div>
                            <input type="text" class="form-control" value="<?php echo rupiah($pph21);?>" name="bpjs_tk" disabled>
                       </div>
                       <div class="col-md">
                            <div class="form-label">BPJS Kesehatan</div>
                            <input type="text" class="form-control" value="<?php echo rupiah($bpjs);?>" name="bpjs" disabled>
                       </div>
                       <div class="col-md">
                            <div class="form-label">BPJS Ketenagakerjaan</div>
                            <input type="text" class="form-control" value="<?php echo rupiah($bpjs_tk);?>" name="bpjs_tk" disabled>
                       </div>

                  </div>
               

                    
                    
                  <Br>
                  <div class="card-footer bg-transparent mt-auto">
                    <div class="btn-list justify-content-end">
                    
                    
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
      $(".close-form").click(function(){
         $(".box-upload-file").addClass('d-none');
        // $("#fileupload").trigger("click");

      });


     
    </script>

  </body>
</html>


