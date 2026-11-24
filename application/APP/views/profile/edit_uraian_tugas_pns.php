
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


        $message = $this->session->flashdata('message');
         
        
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
                  
                    <h3>Input Uraian Tugas</h3>
             

                     

                          <div class=" p-2 mt-2">
                           
                        


                                              <div class="kategori-tugas kategori1 border-info border p-4">
                                                <h3>1. Tugas Pokok</h3>
                                        
                                                  <div class="form-input-uraian">
                                                          <form action="<?php echo base_url();?>profile/insert_uraian_tugas" method="post" id="insert_kategori1">
                                                              <input type="text" name="uraian_tugas" id="uraian_tugas" placeholder="ketik uraian tugas kemudian tekan enter untuk menyimpan" class="uraian  form-control">
                                                              <input type="hidden" name="kategori" value="1" class="uraian form-control">
                                                            

                                                          </form>
                                                  </div>
                                             

                                                  <table class="table table-borderless table-sm table mt-3 ms-2" id="kategori1">
                                              
                                                    

                                                      <?php
                                                      $no = 0;
                                                          for ($i=0; $i < count($uraian_kat1) ; $i++) { 
                                                              $no = $i+1;
                                                              $id = $uraian_kat1[$i]->id;
                                                          echo '<tr>
                                                                 
                                                                  <td>'.$no.'.  '.$uraian_kat1[$i]->uraian.'</td>
                                                                  <td style="text-align:right">
                                                                      <button type="button" value="'.$id.'--++--'.$uraian_kat1[$i]->uraian.'" class="btn btn-outline-warning"  data-bs-toggle="modal" data-bs-target="#modal-danger">Hapus</button>
                                                                  </td>
                                                                </tr>';
                                                          }
                                                      ?>

                                                  </table>
                                              </div>

                                              <br>
                                              
                                              <div class="kategori-tugas kategori2  border-info border p-4">
                                              <h3>2. Tugas Integrasi</h3>

                                              <div class="form-input-uraian">
                                                          <form action="<?php echo base_url();?>profile/insert_uraian_tugas" method="post" id="insert_kategori2">
                                                              <input type="text" name="uraian_tugas" id="uraian_tugas2"  placeholder="ketik uraian tugas kemudian tekan enter untuk menyimpan" class="uraian  form-control">
                                                              <input type="hidden" name="kategori" value="2" class="uraian">
                                                            

                                                          </form>
                                                  </div>

                                                  <table class="table table-borderless table-sm table mt-3 ms-2" id="kategori2">
                                              
                                                      <?php
                                                      $no = 0;
                                                          for ($i=0; $i < count($uraian_kat2) ; $i++) { 
                                                              $no = $i+1;
                                                          echo '<tr>
                                                              
                                                                  <td>'.$no.'.  '.$uraian_kat2[$i]->uraian.'</td>
                                                                  <td style="text-align:right">
                                                                  <button type="button" value="'.$uraian_kat2[$i]->id.'--++--'.$uraian_kat2[$i]->uraian.'" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modal-danger">Hapus</button>
                                                                  </td>
                                                              </tr>';
                                                          }
                                                      ?>

                                                  </table>
                                                  </div>
                                              <br>
                                              
                                              <div class="kategori-tugas kategori3  border-info border p-4">
                                                  <h3>3. Wewenang</h3>

                                                  
                                                  <div class="form-input-uraian">
                                                              <form action="<?php echo base_url();?>profile/insert_uraian_tugas" method="post" id="insert_kategori3">
                                                                  <input type="text" name="uraian_tugas" id="uraian_tugas3"  placeholder="ketik uraian tugas kemudian tekan enter untuk menyimpan" class="uraian  form-control">
                                                                  <input type="hidden" name="kategori" value="3" class="uraian">
                                                               

                                                              </form>
                                                  </div>
                                                  <table class="table table-borderless table-sm table mt-3 ms-2"  id="kategori3">
                                                      <?php
                                                          $no = 0;
                                                                  for ($t=0; $t < count($uraian_kat3) ; $t++) { 
                                                                      $no = $t+1;
                                                                      echo '<tr>
                                                                          
                                                                      <td>'.$no.'.  '.$uraian_kat3[$t]->uraian.'</td>
                                                                      <td style="text-align:right">
                                                                      <button type="button" value="'.$uraian_kat3[$t]->id.'--++--'.$uraian_kat3[$t]->uraian.'"  class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modal-danger">Hapus</button>
                                                                      
                                                                      </td>
                                                                  </tr>';
                                                                  }
                                                      ?>
                                                  </table>

                                              </div>


                                              <div class="kategori-tugas kategori4  border-info border p-4 mt-4">
                                              <h3>4. Tanggung Jawab</h3>

                                              
                                                  <div class="form-input-uraian">
                                                          <form action="<?php echo base_url();?>profile/insert_uraian_tugas" method="post" id="insert_kategori4">
                                                              <input type="text" name="uraian_tugas" id="uraian_tugas4"  placeholder="ketik uraian tugas kemudian tekan enter untuk menyimpan" class="uraian  form-control">
                                                              <input type="hidden" name="kategori" value="4" class="uraian">
                                                            

                                                          </form>
                                                  </div>

                                                  <table class="table table-borderless table-sm table mt-3 ms-2" id="kategori4">
                                                      <?php
                                                          $no = 0;
                                                                  for ($u=0; $u < count($uraian_kat4) ; $u++) { 
                                                                      $no = $u+1;
                                                                      echo '<tr>
                                                                          
                                                                      <td>'.$no.'.  '.$uraian_kat4[$u]->uraian.'</td>
                                                                      <td style="text-align:right">
                                                                      <button type="button" value="'.$uraian_kat4[$u]->id.'--++--'.$uraian_kat4[$u]->uraian.'" class="btn btn-outline-warning">Hapus</button>
                                                                    
                                                                      </td>
                                                                  </tr>';
                                                                  }
                                                      ?>
                                                  </table>

                    
                  <Br>
                 
                </div>
              </div>
            </div>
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
            <h3>Apakah anda ingin menghapus uraian tugas ini?</h3>
            <div class="text-secondary text-confirm">Do you really want to remove 84 files? What you've done cannot be undone.</div>
          </div>
          <div class="modal-footer">
            <div class="w-100">
              <div class="row">
                <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                    Cancel
                  </a></div>
                <div class="col"><a href="#" class="btn btn-danger w-100" id="confirm_delete">
                    Iya, Hapus
                  </a></div>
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
    <script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
     
     
     <?php
                  if($message !=''){
                      
                      echo "toastr.success('".$message."');  ";
                  }
          ?>


     $(".btn-outline-warning").click(function(){
             

                    var datamsg = $(this).val();
                    var pecah   = datamsg.split("--++--");
                    id      = pecah[0];
                    var uraian  = pecah[1];

                    $(".text-confirm").html(uraian);

                });

          


            

            $("#confirm_delete").click(function(){
                $(".modal-body").html("sedang menghapus data...");
               

                $.ajax({
                    type: 'POST',
                    url: '<?php echo base_url();?>profile/delete_uraian_tugas',
                    data: 'id='+id,
                    success: function(response) {
                       location.reload();
                    }
                })
                return false;

            });



          $('#insert_kategori1').submit(function() {
            
            var tugas = $("#uraian_tugas").val();

                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: $(this).serialize(),
                    success: function(res) { 
                        $("#uraian_tugas").val("");
                       $("#kategori1").append(res);
                       
                    }
                })
                return false;
            });

            
          $('#insert_kategori2').submit(function() {
            
            var tugas = $("#uraian_tugas2").val();

                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: $(this).serialize(),
                    success: function(res) { 
                        $("#uraian_tugas2").val("");
                       $("#kategori2").append(res);
                       
                    }
                })
                return false;
            });

                
          $('#insert_kategori3').submit(function() {
            
            var tugas = $("#uraian_tugas3").val();

                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: $(this).serialize(),
                    success: function(res) { 
                        $("#uraian_tugas3").val("");
                       $("#kategori3").append(res);
                       
                    }
                })
                return false;
            });

                    
          $('#insert_kategori4').submit(function() {
            
            var tugas = $("#uraian_tugas4").val();

                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: $(this).serialize(),
                    success: function(res) { 
                        $("#uraian_tugas4").val("");
                       $("#kategori4").append(res);
                       
                    }
                })
                return false;
            });
    </script>

  </body>
</html>


