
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
                    $nip =$detail_pegawai[0]->NIP;
                    $tmt =$detail_pegawai[0]->tmt; // tmt 2 untuk jika ada perubahan tmt dikarenakan perubahan pendidikan
                    $keterangan =$detail_pegawai[0]->keterangan;
                    $no_ktp =$detail_pegawai[0]->no_ktp;
                    $npwp =$detail_pegawai[0]->npwp;
                    $no_hp =$detail_pegawai[0]->no_hp;
                    $status =$detail_pegawai[0]->status;
                    $id_puskesmas =$detail_pegawai[0]->id_puskesmas;
                    $kota_lahir =$detail_pegawai[0]->kota_lahir;
                    $tgl_lahir =$detail_pegawai[0]->tgl_lahir;
                    $alamat =$detail_pegawai[0]->alamat;
                    $jns_kel =$detail_pegawai[0]->jns_kel;
                    $status_pernikahan = $detail_pegawai[0]->status_pernikahan;
                    $status_kerja =$detail_pegawai[0]->status_kerja;
                    $id_bagian =$detail_pegawai[0]->id_bagian;
                    $email =$detail_pegawai[0]->email;
                    $jurusan =$detail_pegawai[0]->jurusan;
                    $sel = 'selected="selected"';

                    $rumpun_kerja =$detail_pegawai[0]->rumpun_kerja;
                    $no_rekening =$detail_pegawai[0]->no_rekening;
                    $photo =$detail_pegawai[0]->photo;
                    $id_validator =$detail_pegawai[0]->id_validator;

                    $nama_validator = $this->master_model-> getNamaValidator($id_validator);

                    $imagePhoto = base_url().'uploads/photo_profile/'.$photo;

                   

                    $sel2 = 'selected="selected"';

                    $gaji_pokok =$detail_pegawai[0]->gaji_pokok;
                    $pengkalian =$detail_pegawai[0]->pengkalian;
                    $pph21 =$detail_pegawai[0]->pph21;
                    $bpjs =$detail_pegawai[0]->bpjs;
                    $bpjs_tk =$detail_pegawai[0]->bpjs_tk;

                    $jumlah_tkd = $gaji_pokok*$pengkalian;
                    $msg_update = $this->session->flashdata('info_success');
            ?>


              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Profile Pegawai </h3>
                  </div>
               
                  <div class="table-responsive p-4">

             
                    <div class="clearfix"></div>

                       
                      <div class="row">
                        <div class="col-md-12">

                                <?php $this->load->view('admin/data_pegawai/menu_tab');?>

                            <div class="card mb-4">
                            <h2 class="card-header"><?php echo  $nama;?> <br>
                            <?php echo $nip;?></h2>
                            <!-- Account -->
                                <div class="card-body">
                                  <a href="<?php echo base_url();?>pegawai/print_uraian_tugas/<?php echo $id_pegawai.'/'.$nip ;?>" class="btn  float-end ms-2">
                                    <i class="fa fa-print"></i> Print Uraian Tugas
                                </a>         
                                               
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
                                                        </div>
                                                    
                                                    </div>
                                                    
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