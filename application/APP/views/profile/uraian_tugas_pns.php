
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
                <h2 class="page-title">
                  Account Settings
                </h2>
              </div>
            </div>
          </div>

        </div>

        <?php
        

        $id_pegawai    = $detail_pegawai[0]->id_pegawai;
        $photo_profile = $detail_pegawai[0]->photo_profile;


        $msg_update = $this->session->flashdata('message');
         
        
        ?>

        <!-- Page body -->
        <div class="page-body">
          <div class="container-fluid">
            <div class="card">
              <div class="row g-0">
                <div class="col-12 col-md-3 border-end">
                  <div class="card-body">
                    <h4 class="subheader">Business settings</h4>
                    <div class="list-group list-group-transparent">
                      <a href="<?php echo base_url();?>profile/my_profile_pns" class="list-group-item list-group-item-action d-flex align-items-center ">My Profile</a>
                      <a href="#" class="list-group-item list-group-item-action d-flex align-items-center">Diklat</a>
                      <a href="<?php echo base_url();?>profile/uraian_tugas_pns" class="list-group-item list-group-item-action d-flex align-items-center active">Uraian Tugas</a>
                      <a href="./settings-plan.html" class="list-group-item list-group-item-action d-flex align-items-center">SIP/STR</a>
                     
                    </div>
                  
                  </div>
                </div>


                <div class="col-12 col-md-9 d-flex flex-column">
                  <div class="card-body">
                    <h2 class="mb-4">Uraian Tugas</h2>
                    <hr>
                  
             

                     

                          <div class=" p-2 mt-2">
                            <form method="post" action="<?php echo base_url();?>profile/update_photo/<?php echo $id_pegawai;?>/pns"  enctype="multipart/form-data">
                            

                                   <?php echo $msg_update; ?>
                                                   <a href="<?php echo base_url();?>profile/print_uraian_tugas_pns" class="btn  float-end ms-2">
                                                <i class="fa fa-print"></i> Print Uraian Tugas</a>



                                                <a href="<?php echo base_url();?>profile/edit_uraian_tugas_pns" class="btn btn-primary float-end">
                                                <i class="fa fa-edit"></i> Input Uraian Tugas</a>

                                              

                                               
                                                <div class="clearfix"></div>
                                                <br> <br>



                                                    <?php #print_array($detail_pegawai);?>


                                                    <h3>1. Tugas Pokok</h3>
                                                    <ol>
                                                        <?php
                                                            for ($i=0; $i < count($uraian_kat1) ; $i++) { 
                                                               echo '<li>'.$uraian_kat1[$i]->uraian.'</li>';
                                                            }
                                                        ?>
                                                        
                                                  
                                                    </ol>

                                                    <br>
                                                    
                                                    <h3>2. Tugas Integrasi</h3>
                                                    <ol>
                                                      <?php
                                                            for ($i=0; $i < count($uraian_kat2) ; $i++) { 
                                                               echo '<li>'.$uraian_kat2[$i]->uraian.'</li>';
                                                            }
                                                        ?>
                                                        
                                                    </ol>

                                                    <br>
                                                    
                                                    <h3>3. Wewenang</h3>
                                                    <ol>
                                                    <?php
                                                            for ($i=0; $i < count($uraian_kat3) ; $i++) { 
                                                               echo '<li>'.$uraian_kat3[$i]->uraian.'</li>';
                                                            }
                                                        ?>
                                                    </ol>

                                                    <h3>4. Tanggung Jawab</h3>

                                                    <ol>
                                                    <?php
                                                            for ($a=0; $a < count($uraian_kat4) ; $a++) { 
                                                               echo '<li>'.$uraian_kat4[$a]->uraian.'</li>';
                                                            }
                                                        ?>
                                                    </ol>

                              </form>
                              


                    <Br>
                  


                    
                    
                  <Br>
                  <div class="card-footer bg-transparent mt-auto">
                    <div class="btn-list justify-content-end">
                    
                      <a href="#" class="btn btn-primary">
                        Update Data
                      </a>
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

    <script>
      $(".upload-pp").click(function(){
         $(".box-upload-file").removeClass('d-none');
        // $("#fileupload").trigger("click");

      });
    </script>

  </body>
</html>


