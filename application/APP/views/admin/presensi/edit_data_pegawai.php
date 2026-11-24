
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
                <!-- Page pre-title -->
                <div class="page-pretitle">
                  Overview
                </div>
                <h2 class="page-title">
                 Absensi
                </h2>
              </div>
              <!-- Page title actions -->
              <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                  
                  <a href="" class="btn btn-primary d-none d-sm-inline-block">
                    <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                    Sinkron Data Cuti
                  </a>
                  <a href="#" class="btn btn-primary d-sm-none btn-icon" data-bs-toggle="modal" data-bs-target="#modal-report" aria-label="Create new report">
                    <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                  </a>
                </div>
              </div>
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
                    <h3 class="card-title">Edit Data Pegawai</h3>
                  </div>
                  <div class="card-body py-3">
                              <?php
                              $id_validator_session = $this->session->userdata('id_validator_session');
                              $id_validator = $this->session->userdata('id_user');
                              $usergroup = $this->session->userdata('usergroup');

                              #print_array($data_pegawai);

                              $id_puskesmas = $data_pegawai[0]->id_puskesmas;
                              $id_pegawai = $data_pegawai[0]->id_pegawai;
                              $pin = $data_pegawai[0]->pin;
                              $rumpun_kerja = $data_pegawai[0]->rumpun_kerja;
                              $shift = $data_pegawai[0]->shift;
                              $message = $this->session->flashdata('message');
                      
                              ?>

                        <form action="<?php echo base_url();?>admin/presensi/update_data_pegawai/<?php echo  $pin.'/'.$id_pegawai;?>" method="post">
                            <div class="col-md-6 col-xl-6">
                         
                                <div class="mb-3">
                                    <label class="form-label">Nama</label>
                                    <input type="text" class="form-control" name="nama" value="<?php echo $data_pegawai[0]->nama_pegawai;?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">NIP</label>
                                    <input type="text" class="form-control" name="nip" value="<?php echo $data_pegawai[0]->nip;?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">PIN</label>
                                    <input type="text" class="form-control" name="pin" value="<?php echo $data_pegawai[0]->pin;?>" style="width:100px">
                                </div>
                                
                           
                            <div class="mb-3">
                              <div class="form-label">Jam Kerja</div>
                                <?php
                                  if($shift==0){
                                      echo ' 
                                          <input type="checkbox" name="shift" value="0" checked> Regular &nbsp; &nbsp; 
                                          <input type="checkbox" name="shift" value="1"> Shift ';
                                  }else{
                                      echo ' 
                                          <input type="checkbox" name="shift" value="0" checked> Regular&nbsp; &nbsp; 
                                          <input type="checkbox" name="shift" value="1"> Shift ';
                                  }

                                ?>
                                
                            
                            </div>
                            
                            <div class="mb-3">
                              <div class="form-label">Rumpun Kerja</div>
                                <?php
                                  if($rumpun_kerja=='UKP'){
                                      echo ' 
                                          <input type="checkbox" name="rumpun_kerja" value="UKP" checked> UKP &nbsp; &nbsp; 
                                          <input type="checkbox" name="rumpun_kerja" value="UKM"> UKM  &nbsp; &nbsp; 
                                          <input type="checkbox" name="rumpun_kerja" value="ADMEN"> ADMEN ';
                                  }else if($rumpun_kerja=='UKM'){
                                    echo ' 
                                    <input type="checkbox" name="rumpun_kerja" value="UKP"> UKP &nbsp; &nbsp; 
                                    <input type="checkbox" name="rumpun_kerja" value="UKM" checked> UKM &nbsp; &nbsp; 
                                    <input type="checkbox" name="rumpun_kerja" value="ADMEN"> ADMEN  ';
                                  }else{
                                      echo ' 
                                          <input type="checkbox" name="rumpun_kerja" value="UKP"> UKP &nbsp; &nbsp; 
                                          <input type="checkbox" name="rumpun_kerja" value="UKM"> UKM  &nbsp; &nbsp; 
                                          <input type="checkbox" name="rumpun_kerja" value="ADMEN" checked> ADMEN  ';
                                  }

                                ?>
                                
                            
                            </div>
                            <div class="mb-3">
                              <div class="form-label">Puskesmas</div>
                              <select class="form-select" name="puskesmas">
                              <?php
                              for($a=0; $a < count($puskesmas); $a++){
                                  $nama_puskes = $puskesmas[$a]->nama;
                                  $id_puskesmas_db = $puskesmas[$a]->id_puskesmas;
                                  if($id_puskesmas==$id_puskesmas_db){
                                    echo ' <option value="'.$id_puskesmas_db.'" selected>'.$nama_puskes.'</option>';
                                  }else{
                                    echo ' <option value="'.$id_puskesmas_db.'">'.$nama_puskes.'</option>';
                                  }
                                 
                              }
                              ?>
                            
                              </select>
                            </div>
                            <div class="mb-3">
                                <a href="<?php echo base_url();?>admin/presensi/lihat_absensi/<?php echo  $pin.'/'.$id_pegawai;?>" class="btn btn-danger">Kembali</a>
                                 <button type="submit" class="btn btn-success">Simpan</button>
                            </div>



                           
                           
                          </div>

                          </form>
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
            <h5 class="modal-title">Import Data Absensi</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form method="post" action="<?php echo base_url(); ?>admin/presensi/import_process">
              <div class="modal-body">
                <div class="mb-3">
                      <label>Import Data Absensi</label>
                      <textarea class="form-control" name="data_import" rows="15"></textarea><br>
                     
                </div>
              
              </div>
              <div class="modal-footer">
                <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                  Cancel
                </a>
                <button class="btn btn-primary" class="btn btn-primary ms-auto">
                  <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                  Start upload
                </button>
              </div>

           </form>
        </div>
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

</script>
    

  </body>
</html>