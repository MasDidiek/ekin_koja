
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
         
                    $message = $this->session->flashdata('message');
                    $status_upload = $this->session->flashdata('status_upload');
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



                    if ($status_upload=='success') {
                       $class= 'toast-success';
                    }else{
                        $class= 'toast-danger';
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
                        $photo_profile = $detail_pegawai[0]->photo_profile;
                        $id_pegawai           =  $detail_pegawai[0]->id_pegawai;
                        $disbled_input = '';
                        $tgl_masuk        = $detail_pegawai[0]->tmt;
                        $jns_pegawai = 'pns';

                    }else{
                    
                        $jns_pegawai = 'non_pns';
                        $id_pegawai    = $detail_pegawai[0]->id_pegawai;
                        $photo_profile = $detail_pegawai[0]->photo;

                        $tgl_masuk        = $detail_pegawai[0]->tgl_masuk;

                    }

                    #print_array($detail_pegawai);

                    $pathPP 	= base_url().'uploads/photo_profile/' . $photo_profile;

                    $pathDokumen = base_url().'uploads/sip_str/';

                    
                    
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
                                    <br>
                                   <h1><?php echo $detail_pegawai[0]->nama;?></h1>
                                   Join Date : <strong> <?php echo format_semi($tgl_masuk);?></strong><br>
                                   
                        
                          </center>


                    <div class="list-group list-group-transparent mt-4">

                        <a href="<?php echo base_url();?>profile/my_profile" class="tab-button"> <i class="fa-solid fa-user"></i>  &nbsp;&nbsp;    My Profile</a>
                        <a href="<?php echo base_url();?>profile/data_penggajian" class="tab-button "> <i class="fa-solid fa-money-bill-wave"></i> &nbsp;&nbsp;  Data Penggajian</a>

                        <a href="#"  class="tab-button"><i class="fa-solid fa-layer-group"></i>&nbsp;&nbsp;  Diklat</a>
                        <a href="<?php echo base_url();?>profile/uraian_tugas_pns" class="tab-button"><i class="fa-solid fa-file-lines"></i>&nbsp; &nbsp;  Uraian Tugas</a>
                        <a href="<?php echo base_url();?>profile/sip_str" class="tab-button  tab-active"><i class="fa-solid fa-file-shield"></i> &nbsp; SIP/STR</a>
                        
                    </div>
                  
                  </div>
                </div>


                <div class="col-12 col-md-9 d-flex flex-column">
                  <div class="card-body">
                  <h3 class="card-title">SIP / STR </h3>
                  <hr>

                  <div class="border box-upload-file p-4 mt-2 d-none text-dark  bg-info-lt">
                                <form method="post" action="<?php echo base_url();?>profile/upload_sip_str/<?php echo $id_pegawai.'/'.$nip.'/'.$jns_pegawai;?>"  enctype="multipart/form-data">
                                    <h3>Upload Dokumen <span class="jns_upload"></span></h3>

                                    <div class="alert alert-info mb-2  bg-warning-lt">
                                        Maximum Ukuran File : 10 MB<br>
                                        Jenis File : pdf
                                    </div>
                                    <input type="file" class="form-control" name="filedocs[]" multiple> <br>

                                    <label for="no">No <span class="jns_upload"></span></label>
                                    <input type="text" name="no_sip_str" id="no_sip_str" class="form-control" required style="width:200px"><br>

                                    <input type="hidden" name="jns_dokumen" id="jns_dokumen" value="">

                                    <label for="no">Tanggal Terbit</label>
                                    <input type="date" name="tgl_terbit" id="tgl_terbit" class="form-control" required style="width:200px"><br>
                                    

                                    <label for="no">Tanggal Kadaluarsa</label>
                                    <input type="date" name="tgl_exp" id="tgl_exp" class="form-control" required style="width:200px">
                                    
                                    
                                    <button type="submit" class="btn btn-success float-end"><i class="fa-solid fa-upload"></i> &nbsp; Upload</button>
                                    <button type="button" class="btn btn-danger float-end me-2  close-form"><i class="fa-solid fa-xmark"></i> &nbsp;  Batal</button>
                                    <div class="clearfix"></div>
                                </form>
                            </div>

                    <table class="table">
                        <tr>
                            <th>Dokumen</th>
                            <th>No SIP/STR</th>
                            <th>Tanggal Terbit</th>
                            <th>Tanggal Akhir</th>
                            <th>Action</th>
                        </tr>

                        <tr>
                            <?php
                                if(!empty($data_sip)){
                                    $file_sip = $data_sip[0]->file_pdf;

                                    echo '<td>   <a href="'.$pathDokumen.$file_sip.'" class="btn" title="Unduh file" target="_blank"> 
                                    <i class="fa-regular fa-file-pdf"></i> &nbsp; '.$file_sip.' </a> </td>
                                            <td>'.$data_sip[0]->no_dokumen.'</td>
                                            <td>'.format_semi($data_sip[0]->tgl_terbit).'</td>
                                            <td>'.format_semi($data_sip[0]->tgl_akhir).'</td>
                                            <td>
                                            <a href="'.base_url().'profile/delete_sip_str/'.$data_sip[0]->id.'" class="btn btn-danger">
                                             <i class="fa-regular fa-trash-can"></i> &nbsp; Hapus </a>
                                            </td>';
                                }else{
                                    echo '<td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>
                                        <button type="button" class="btn upload-sip btn-info">
                                        <i class="fa-solid fa-file-arrow-up"></i>&nbsp;  Upload SIP
                                        </button>
                                    </td>';
                                }
                            ?>
                            
                            
                        </tr>
                        <tr>
                            <?php

      
                                if(!empty($data_str)){
                                    $file_str = $data_str[0]->file_pdf;

                                    echo '<td>   <a href="'.$pathDokumen.$file_str.'" class="btn" title="Unduh file" target="_blank">
                                    <i class="fa-regular fa-file-pdf"></i>&nbsp;  '.$file_str.' </a> </td>
                                            <td>'.$data_str[0]->no_dokumen.'</td>
                                            <td>'.format_semi($data_str[0]->tgl_terbit).'</td>
                                            <td>'.format_semi($data_str[0]->tgl_akhir).'</td>
                                            <td>
                                            <a href="'.base_url().'profile/delete_sip_str/'.$data_str[0]->id.'" class="btn btn-danger">
                                             <i class="fa-regular fa-trash-can"></i> &nbsp; Hapus </a>
                                            </td>';

                                }else{
                                    echo '<td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>
                                                        
                                            <button type="button" class="btn upload-str btn-info">
                                            <i class="fa-solid fa-file-arrow-up"></i>&nbsp;  Upload STR
                                            </button>
                                            
                                    </td>';
                                }

                            ?>
                            
                        </tr>
                    </table>



                        
                



                  

                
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
      $(".upload-sip").click(function(){
         $(".box-upload-file").removeClass('d-none');
         $(".jns_upload").html(" SIP");
        // $("#fileupload").trigger("click");
        $("#jns_dokumen").val('SIP');

      });

      $(".upload-str").click(function(){
         $(".box-upload-file").removeClass('d-none');
         $(".jns_upload").html(" STR");
        // $("#fileupload").trigger("click");
        $("#jns_dokumen").val('STR');

      });


      $(".close-form").click(function(){
         $(".box-upload-file").addClass('d-none');
        // $("#fileupload").trigger("click");

      });


       launch_toast();
      
        function launch_toast() {
              var x = document.getElementById("toast");
              document.getElementById("toast").innerHTML = '<?php echo $message;?>' ;
              x.className = "show <?php echo  $class;?>";
              setTimeout(function(){ x.className = x.className.replace("show", ""); }, 5000);
          }


     
    </script>

  </body>
</html>


