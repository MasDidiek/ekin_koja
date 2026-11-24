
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
                 Data Pegawai
                </h2>
              </div>
              <!-- Page title actions -->
              <!-- <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                  <span class="d-none d-sm-inline">
                    <a href="#" class="btn">
                      New view
                    </a>
                  </span>
                  <a href="#" class="btn btn-primary d-none d-sm-inline-block" data-bs-toggle="modal" data-bs-target="#modal-report">
                    <!-- Download SVG icon from http://tabler-icons.io/i/plus 
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                    Create new report
                  </a>
                  <a href="#" class="btn btn-primary d-sm-none btn-icon" data-bs-toggle="modal" data-bs-target="#modal-report" aria-label="Create new report">
                    <!-- Download SVG icon from http://tabler-icons.io/i/plus 
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                  </a>
                </div>
              </div>-->
            </div>
          </div>
        </div>
        <!-- Page body -->
        <div class="page-body">
          <div class="container-fluid">
            <div class="row row-deck row-cards">
              
            <?php
                    $id_pegawai =$detail_pegawai[0]->id_pegawai_gaji;
                    $nama =$detail_pegawai[0]->nama;
                    $tgl_masuk =$detail_pegawai[0]->tgl_masuk;
                    $jabatan =$detail_pegawai[0]->id_jabatan;
                    $status =$detail_pegawai[0]->status;
                    $pendidikan =$detail_pegawai[0]->id_pendidikan;
                    $NIP =$detail_pegawai[0]->NIP;
                    $tmt =$detail_pegawai[0]->tmt; // tmt 2 untuk jika ada perubahan tmt dikarenakan perubahan pendidikan
                    
                    $arrayStatus = array('TK - Tidak Kawin','K0 - Kawin','K1 - Kawin Anak 1','K2 - Kawin Anak 2','K3 - Kawin Anak 3');

                    $id_pegawai =$detail_pegawai[0]->id_pegawai_gaji;
                    $nama =$detail_pegawai[0]->nama;
                    $NIP =$detail_pegawai[0]->NIP;
                    $tgl_masuk =$detail_pegawai[0]->tgl_masuk;
                   

                    $gaji_pokok =$detail_pegawai[0]->gaji_pokok;
                    $pengkalian =$detail_pegawai[0]->pengkalian;
                    $pph21 =$detail_pegawai[0]->pph21;
                    $bpjs =$detail_pegawai[0]->bpjs;
                    $bpjs_tk =$detail_pegawai[0]->bpjs_tk;

                    $jumlah_tkd = $gaji_pokok*$pengkalian;
                    $msg_update = $this->session->flashdata('info_success');

                    $sel = 'selected="selected"';

                    $status =$detail_pegawai[0]->status;
                    $status_pajak =$detail_pegawai[0]->status_pajak;
                    $ptkp =$detail_pegawai[0]->ptkp;
                    $masa_kerja =$detail_pegawai[0]->masa_kerja;
                    $jabatan =$detail_pegawai[0]->jabatan;
                    $pendidikan =$detail_pegawai[0]->pendidikan;

                
                    $msg_update = $this->session->flashdata('info_success');    
                    $arayStatus = array('','K3 - Gapok+Nikah+2 Anak','K2 - Gapok+Nikah+1 Anak', 'K1 - Gapok+Nikah', 'K0 - Gapok');
            ?>


              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Data Penggajian </h3>
                  </div>
               
                  <div class="table-responsive p-4">

             
                    <div class="clearfix"></div>
                       <div class="row">
                        <div class="col-md-12">
                            <?php $this->load->view('admin/data_pegawai/menu_tab');?>
                             <div class="card mb-4">
                                <div class="row">
                                    <div class="col-md-5">
                                        <h3 class="card-header"><?php echo  $nama;?> <br>
                                            <?php echo $NIP;?> <br>
                                            <?php echo $jabatan;?>
                                        </h3>
                                    </div>
                                    <div class="col-md-5">
                                        <h3 class="card-header">Pendidikan : <?php echo  $pendidikan;?> <br>
                                            Tanggal Masuk :  <?php echo  format_view($tgl_masuk);?> <br>
                                            Masa Kerja : <?php echo $masa_kerja;?> tahun
                                        </h3>
                                    </div>
                                 </div>
                              
                                                    <!-- Account -->
                                        <hr class="my-0">
                                        <div class="card-body">
                                              <?php  echo $msg_update;?> 
                                              <form id="formAccountSettings" method="POST" action="<?php echo base_url();?>pegawai/update_data_penggajian_pegawai/<?php echo  $id_pegawai;?>">
                                                            <div class="row">
                                                                 
                                                                    <div class="mb-3 col-md-3">
                                                                        <label for="lastName" class="form-label">Gaji Pokok</label>
                                                                        <input class="form-control" type="text" name="gaji_pokok" id="gaji_pokok" value="<?php echo rupiah($gaji_pokok);?>" />
                                                                    </div>
                                                                    <div class="mb-3 col-md-3">
                                                                        <label for="email" class="form-label">Pengali TKD</label>
                                                                        <input class="form-control" type="text"  name="pengali" value="<?php echo $pengkalian;?>"/>
                                                                    </div>
                                                                    <div class="mb-3 col-md-3">
                                                                        <label for="lastName" class="form-label">Pajak PPH21</label>
                                                                        <input class="form-control" type="text" name="pph21" id="pph21" value="<?php echo rupiah($pph21);?>" />
                                                                    </div>
                                                                    <div class="mb-3 col-md-3">
                                                                        <label for="lastName" class="form-label">BPJS Kesehatan</label>
                                                                        <input class="form-control" type="text" name="bpjs" id="bpjs" value="<?php echo rupiah($bpjs);?>" />
                                                                    </div>
                                                                    <div class="mb-3 col-md-3">
                                                                        <label for="lastName" class="form-label">BPJS Ketenagakerjaan</label>
                                                                        <input class="form-control" type="text" name="bpjs_tk" id="bpjs_tk" value="<?php echo rupiah($bpjs_tk);?>" />
                                                                    </div>
                                                                    <div class="mb-3 col-md-3">
                                                                        <label for="lastName" class="form-label">Besaran PTKP</label>
                                                                        <input class="form-control" type="text" name="ptkp" id="ptkp" value="<?php echo rupiah($ptkp);?>" />
                                                                    </div>
                                                                    <div class="mb-3 col-md-3">
                                                                        <label for="lastName" class="form-label">Status Pegawai (Perencanaan)</label>
                                                                        <select name="status" class="form-control">
                                    	
                                                                                
                                                                                <?php

                                                                                            for ($a=0; $a < 5 ; $a++) { 
                                                                                                $status_kawin_r = $arayStatus[$a];

                                                                                                if($a==$status){
                                                                                                    $select2 = 'selected';
                                                                                                }else{
                                                                                                    $select2='';
                                                                                                }

                                                                                                echo '<option value="'.$a.'" '.$select2.'>'.$status_kawin_r.'</option> ';
                                                                                            }
                                                                                ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="mb-3 col-md-3">
                                                                        <label for="lastName" class="form-label">Status Pegawai  (Pajak)</label>
                                                                        <select name="status_pegawai_pajak" class="form-control">
                                                                            <?php
                                                                                 for ($k=0; $k < 5 ; $k++) { 
                                                                                    $status_kawin_pajak = $arrayStatus[$k];
                                                                                    if($k==$status_pajak){
                                                                                        $select = 'selected';
                                                                                    }else{
                                                                                        $select='';
                                                                                    }

                                                                                    echo '<option value="'.$k.'" '.$select.'>'.$status_kawin_pajak.'</option> ';
                                                                                 }
                                                                            ?>
                                                                                               
                                                                        </select>
                                                                        
                                                                    </div>
                                                                   
                                                            </div>
                                                <div class="mt-2">
                                                    <button type="submit" class="btn btn-primary me-2">Save changes</button>
                                                    <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                                                </div>
                                                </form>
                                            </div>
                                            <!-- /Account -->
                                            </div>
                                        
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
    <div class="modal modal-blur fade" id="modal-report" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Update data listing TKD</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <img src="<?php echo base_url();?>assets/images/loading_ring.gif">
                    Updating data listing TKD
           
          </div>
          <div class="modal-footer">
           
          </div>
        </div>
      </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <!-- Tabler Core -->
    <script src="<?php echo DIST_PATH;?>js/tabler.min.js?1685973381" defer></script>
    

    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>


    
  </body>
</html>