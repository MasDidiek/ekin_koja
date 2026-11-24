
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

		if(strlen($nip) < 20){
			#'pgawai PNS';
			#print_array($detail_pegawai);
            $nrk           =  $detail_pegawai[0]->nrk;
            $golongan      =  $detail_pegawai[0]->golongan;
            $photo_profile = $detail_pegawai[0]->photo_profile;
            $id_pegawai           =  $detail_pegawai[0]->id_pegawai;
            $rumpun           =  $detail_pegawai[0]->rumpun;
            $id_puskesmas = $detail_pegawai[0]->id_puskesmas;
            $pendidikan        = $detail_pegawai[0]->pendidikan;
            $jns_pegawai = 'pns';
            $id_validator   = $detail_pegawai[0]->id_pj;
          
            $disbled_input = '';


		}else{
			# 'pgawai NON PNS';
      
            // [photo] => 
            // [shift] => 0

            $jns_pegawai = 'non_pns';
            $id_pegawai    = $detail_pegawai[0]->id_pegawai;
            $photo_profile = $detail_pegawai[0]->photo;
            $nrk = 0;
            $golongan = '';
           
            $rumpun           =  $detail_pegawai[0]->rumpun_kerja;
            $pendidikan        = $detail_pegawai[0]->id_pendidikan;

            $jam_kerja        = $detail_pegawai[0]->shift;
            $id_validator   = $detail_pegawai[0]->id_validator;
            $disbled_input = 'disabled';


          

		}

  
        $id_jabatan = $detail_pegawai[0]->id_jabatan;
        $id_puskesmas     = $detail_pegawai[0]->id_puskesmas;
        $no_ktp           =  $detail_pegawai[0]->no_ktp;
        $no_rekening      =  $detail_pegawai[0]->no_rekening;
        $npwp             =  $detail_pegawai[0]->npwp;
        $kota_lahir        = $detail_pegawai[0]->kota_lahir;
        $tgl_lahir        = $detail_pegawai[0]->tgl_lahir;
      
        $jurusan           =  $detail_pegawai[0]->jurusan;
        $nama_sekolah      =  $detail_pegawai[0]->nama_sekolah;
       

        $alamat_ktp        = $detail_pegawai[0]->alamat;
        $alamat_domisili        = $detail_pegawai[0]->alamat_domisili;

          #print_array($detail_pegawai);

          $pathPP 	= base_url().'uploads/photo_profile/' . $photo_profile;

        
        
        ?>

    <div id="toast">  </div>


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


                            <div class="col-auto">
                                <button type="button" class="btn upload-pp btn-info mt-2">
                                <i class="fa-solid fa-pencil"></i>&nbsp;   Ganti Photo
                                </button>

                                    
                            </div>
                            <br>
                        

                            <h1><?php echo $detail_pegawai[0]->nama;?></h1>
                         
                
                          </center>


                    <div class="list-group list-group-transparent mt-4">

                        <a href="<?php echo base_url();?>profile/my_profile" class="tab-button tab-active"> <i class="fa-solid fa-user"></i>  &nbsp;&nbsp;    My Profile</a>
                        <a href="<?php echo base_url();?>profile/data_penggajian" class="tab-button"> <i class="fa-solid fa-money-bill-wave"></i> &nbsp;&nbsp;  Data Penggajian</a>

                        <a href="#"  class="tab-button"><i class="fa-solid fa-layer-group"></i>&nbsp;&nbsp;  Diklat</a>
                        <a href="<?php echo base_url();?>profile/uraian_tugas_pns" class="tab-button"><i class="fa-solid fa-file-lines"></i>&nbsp; &nbsp;  Uraian Tugas</a>
                        <a href="<?php echo base_url();?>profile/sip_str" class="tab-button"><i class="fa-solid fa-file-shield"></i> &nbsp; SIP/STR</a>
                        
                    </div>
                  
                  </div>
                </div>


                <div class="col-12 col-md-9 d-flex flex-column">
                  <div class="card-body">
                  <h3 class="card-title">Profile Details</h3>
          
                         <div class="border box-upload-file p-2 mt-2 d-none">
                                <form method="post" action="<?php echo base_url();?>profile/update_photo/<?php echo $id_pegawai.'/'.$nip.'/'.$jns_pegawai;?>"  enctype="multipart/form-data">
                                    <h3>Upload Photo Profile</h3>

                                    <div class="alert alert-warning mb-2  bg-yellow-lt">
                                        Maximum Ukuran File : 2 MB<br>
                                        Ukuran gambar : 1000px x 1000px
                                    </div>
                                    <input type="file" class="form-control" name="imageupload"> <br>
                                    
                                    <button type="submit" class="btn btn-info float-end"><i class="fa-solid fa-upload"></i> &nbsp; Upload</button>
                                    <button type="button" class="btn btn-danger float-end me-2  close-form"><i class="fa-solid fa-xmark"></i> &nbsp;  Batal</button>
                                    <div class="clearfix"></div>
                                </form>
                            </div>
                                                    
                    <Br>

                    <form action="<?php echo base_url();?>profile/update_my_profile/<?php echo $jns_pegawai;?>" method="post">
                    <div class="row g-3">

                      <div class="col-md">
                        <div class="form-label">Nama</div>
                        <input type="text" class="form-control" value="<?php echo $detail_pegawai[0]->nama;?>" name="nama" >
                      </div>

                      <div class="col-md">
                        <div class="form-label">NIP</div>
                        <input type="text" class="form-control" disabled value="<?php echo $detail_pegawai[0]->nip;?>" name="nip" >
                      </div>

                        <div class="col-md">
                          <div class="form-label">NRK</div>
                          <input type="text" class="form-control" value="<?php echo $nrk;?>" name="nrk" <?php echo  $disbled_input;?> >
                        </div>
                      


                    </div>
                   

                    <div class="row mt-2 g-3">

                         <div class="col-md">
                            <div class="form-label">Atasan Langsung/PJ</div>
                            <select name="id_pj" id="id_pj" class="form-control">

                                    <?php

                                    for ($g=0; $g < count($data_validator); $g++) { 
                                        $id_validator_db = $data_validator[$g]->id_validator;
                                        $nama_valid   = $data_validator[$g]->nama;


                                        if($id_validator == $id_validator_db){
                                            $pj_select = 'selected';
                                        }else{
                                            $pj_select = '';
                                        }

                                        echo ' <option value="'.$id_validator_db .'" '.$pj_select.'>'.$nama_valid .'</option>';
                                    }
                                    ?>
                            

                            </select>
                          </div>
                          <div class="col-md">
                            <div class="form-label">Rumpun Kerja</div>
                            <select name="rumpun_kerja" id="rumpun_kerja" class="form-control">

                                    <?php
                                     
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
                            <div class="form-label">Jenis Jam Kerja</div>
                            <select name="jam_kerja" id="jam_kerja" class="form-control">
                                <?php
                                    if($jam_kerja== 'shift'){  
                                        echo ' <option value="reg">Reguler</option>
                                        <option value="shift" checked>Shift</option>';
                                    }else{
                                        echo ' <option value="reg" checked>Reguler</option>
                                        <option value="shift">Shift</option>';
                                    }     

                                ?>
                                      
                              
                           
                            </select>
                          </div>

                   </div>

                   <div class="row mt-2 g-3">
                       <div class="col-md">
                              <div class="form-label">Jabatan</div>
                                <select name="id_jabatan" id="id_jabatan" class="form-control">
                                 <?php

                                   for ($i= 0; $i < count($mst_jabatan); $i++) {
                                        $id_jab = $mst_jabatan[$i]->id;
                                        $nama_jab = $mst_jabatan[$i]->nama;

                                        if ($id_jabatan ==$id_jab) {
                                            echo '  <option value="'.$id_jab.'" selected>'.$nama_jab.'</option>  ';
                                        }else{
                                            echo '  <option value="'.$id_jab.'">'.$nama_jab.'</option>  ';
                                        }
                                       

                                   }
                                

                                  ?>

                                </select>
                            </div>

                            <div class="col-md">
                            <div class="form-label">Puskesmas</div>
                            <select name="id_puskesmas" id="id_puskesmas" class="form-control">
                              <?php
                                for ($i=0; $i < count($mst_puskesmas) ; $i++) { 

                                  if($id_puskesmas== $mst_puskesmas[$i]->id_puskesmas){
                                    echo ' <option value="'.$mst_puskesmas[$i]->id_puskesmas.'" selected>'.$mst_puskesmas[$i]->nama.'</option>';
                                  }else{
                                    echo ' <option value="'.$mst_puskesmas[$i]->id_puskesmas.'">'.$mst_puskesmas[$i]->nama.'</option>';
                                  }

                                  
                                }
                              ?>
                              
                           
                            </select>
                          </div>

                          <div class="col-md">
                              <div class="form-label">No Telepon</div>
                                <input type="text" class="form-control" value="<?php echo $detail_pegawai[0]->no_hp;?>" name="no_hp" >
                            </div>
                    
                      

                   </div>

                   <div class="row mt-2 g-3">
                       <div class="col-md">
                            <div class="form-label">No KTP / NIK</div>
                            <input type="text" class="form-control" value="<?php echo $no_ktp;?>" name="no_ktp" >
                       </div>
                       <div class="col-md">
                            <div class="form-label">No Rekening</div>
                            <input type="text" class="form-control" value="<?php echo $no_rekening;?>" name="no_rekening" >
                       </div>
                       <div class="col-md">
                            <div class="form-label">NPWP</div>
                            <input type="text" class="form-control" value="<?php echo $npwp;?>" name="npwp" >
                       </div>

                  </div>
                  <div class="row mt-2 g-3">
                       <div class="col-md">
                            <div class="form-label">Pendidikan</div>
                            
                            <select name="id_pendidikan" id="id_pendidikan" class="form-control" disabled>
                                 <?php

                                   for ($i= 0; $i < count($list_pendidikan); $i++) {
                                        $id_pendidikan = $list_pendidikan[$i]->id;
                                        $nama_pendidikan = $list_pendidikan[$i]->pendidikan;

                                        if ($id_pendidikan == $pendidikan) {
                                            echo '  <option value="'.$id_pendidikan.'" selected>'.$nama_pendidikan.'</option>  ';
                                        }else{
                                            echo '  <option value="'.$id_pendidikan.'">'.$nama_pendidikan.'</option>  ';
                                        }
                                       

                                   }
                                

                                  ?>

                                </select>

                       </div>
                       <div class="col-md">
                            <div class="form-label">Jurusan</div>
                            <input type="text" class="form-control" value="<?php echo $jurusan;?>" name="jurusan" >
                       </div>
                       <div class="col-md">
                            <div class="form-label">Nama Sekolah / Universitas</div>
                            <input type="text" class="form-control" value="<?php echo $nama_sekolah;?>" name="nama_sekolah" >
                       </div>

                  </div>

                  <div class="row mt-2 g-3">
                       <div class="col-md">
                       <div class="form-label">Tempat/Kota Lahir</div>
                            <input type="text" class="form-control" value="<?php echo $kota_lahir;?>" name="kota_lahir" >
                           

                       </div>
                       <div class="col-md">
                            <div class="form-label">Tanggal Lahir</div>
                            <input type="date" class="form-control" value="<?php echo $tgl_lahir;?>" name="tgl_lahir" >
                       </div>
                      

                       <div class="col-md">
                            <div class="form-label">Email</div>
                            <input type="text" class="form-control" value="<?php echo $detail_pegawai[0]->email;?>" name="email" >
                          </div>

                  </div>

                  <div class="row mt-2 g-3">
                       <div class="col-md">
                            <div class="form-label">Alamat KTP</div>
                            <textarea name="alamat_ktp" id="alamat_ktp" class="form-control" cols="10" rows="5"><?php echo $alamat_ktp;?></textarea>
                       </div>
                       <div class="col-md">
                            <div class="form-label">Alamat Domisili</div>
                            <textarea name="alamat_domisili" id="alamat_domisili" class="form-control" cols="10" rows="5"><?php echo $alamat_domisili;?></textarea>
                       </div>
                      

                  </div>
                   
                    
                    
                  <Br>
                  <div class="card-footer bg-transparent mt-auto">
                    <div class="btn-list justify-content-end">
                    
                      <button type="submit" class="btn btn-primary">
                      <i class="fa-solid fa-floppy-disk"></i> &nbsp; Update Data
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
      $(".close-form").click(function(){
         $(".box-upload-file").addClass('d-none');
        // $("#fileupload").trigger("click");

      });


     
      launch_toast();
      
      function launch_toast() {
            var x = document.getElementById("toast");
            document.getElementById("toast").innerHTML = '<?php echo $message;?>' ;
            x.className = "show toast-success";
            setTimeout(function(){ x.className = x.className.replace("show", ""); }, 5000);
        }




    </script>

  </body>
</html>


