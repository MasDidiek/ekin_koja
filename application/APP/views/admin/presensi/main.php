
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
                  
                  <a href="#" class="btn btn-primary d-none d-sm-inline-block" data-bs-toggle="modal" data-bs-target="#modal-report">
                    <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                    Import Data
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
                    <h3 class="card-title">Data Absensi Pegawai</h3>
                  </div>
                  <div class="card-body py-3">
                  <a href="#" class="btn btn-default float-end" data-bs-toggle="modal" data-bs-target="#modal-insert">
                    <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                  Add Pegawai
                  </a>

                      <?php
                              $id_validator_session = $this->session->userdata('id_validator_session');
                              $id_validator = $this->session->userdata('id_user');
                              $usergroup = $this->session->userdata('usergroup');
                              $tahun     = $this->session->userdata('periode_tahun');
                              $bulan     = $this->session->userdata('periode_bulan');
                              $day = date('d');
                              $month = $bulan;
                              $year = $tahun;

                              $bulanNow = date('m');
                              $now = date('Y-m-d');


                              $tgl_dari = $year . '-' . $month . '-01';

                              if ($usergroup == 4) {
                                  $id_validator_session = $id_validator;
                              }


                              if ($month < $bulanNow) {
                                  $day = date('t', strtotime($tgl_dari));
                                  // $tgl_sampai = $year.'-'.$month.'-'.$day;
                              }



                              $tgl_sampai = $year . '-' . $month . '-' . $day;
                              $arrayBulan = array_bulan();
                              $msg_update = $this->session->flashdata('success');

                              $periode = $tahun . '-' . $bulan;
                              $periode = date('Y-m', strtotime($periode));
                      
                              ?>



                    <div class="d-flex">
                      <div class="text-secondary">
                        Filter Data
                        <div class="mx-2">
                         <form method="post" name="search" action="<?php echo EKIN; ?>admin/presensi/change_date">

                              <select name="periode_bulan" class="form-control" style="width:180px; float:left; margin:0 10px 0 0">
                                  <?php
                                  for ($b = 0; $b < 13; $b++) {
                                      if ($bulan == $b) {
                                          $slc = 'selected="selected"';
                                      } else {
                                          $slc = '';
                                      }
                                      echo ' <option value="' . $b . '" ' . $slc . '>' . $arrayBulan[$b] . '</option>';
                                  }
                                  ?>
                              </select>
                              <select name="periode_tahun" class="form-control" style="width:120px; float:left;  margin-right:5px">
                                  <?php
                                  for ($c = 2019; $c < 2025; $c++) {
                                      if ($tahun == $c) {
                                          $sl = 'selected="selected"';
                                      } else {
                                          $sl = '';
                                      }
                                      echo ' <option value="' . $c . '" ' . $sl . '>' . $c . '</option>';
                                  }
                                  ?>
                              </select>

                              <button type="submit" class="btn btn-info">
                                  Submit
                              </button>
                              </form>
                        </div>
                        
                      </div>
                    </div>
                  </div>
                  <div class="table-responsive p-4">


                    <table class="table table-center text-nowrap " id="dataTable">
                      <thead>
                        <tr>
                         
                          <th>No</th>
                          <th>PIN</th>
                          <th>Nama</th>
                          <th>Telat</th>
                          <th>Pulang Awal</th>
                          <th>izin</th>
                          <th>Sakit</th>
                          <th>Cuti</th>
                          <th>Ket</th>
                        </tr>
                      </thead>
                      <tbody>

                      <?php

                          

                            for ($i=0; $i < count($data_pegawai) ; $i++) { 
                                $id_pegawai = $data_pegawai[$i]->id_pegawai;
                                $pin = $data_pegawai[$i]->pin;
                                $nama_pegawai = $data_pegawai[$i]->nama_pegawai;

                                $dataRekap = $this->Presensi_model->getRekapAbsensiPegawai($id_pegawai, $periode);
                                if (!empty($dataRekap)) {
                                    $telat = $dataRekap[0]->telat;
                                    $pulang_awal = $dataRekap[0]->pulang_awal;
                                    $cuti = $dataRekap[0]->cuti;
                                    $izin = $dataRekap[0]->izin;
                                    $sakit = $dataRekap[0]->sakit;
                                    $alpha = $dataRekap[0]->alpha;
                                    $status = $dataRekap[0]->status;
                                    if($status==0){
                                      $flag_status = '<span class="badge bg-orange">Belum Sesuai</span>';
                                    }else{
                                      $flag_status = '<span class="badge bg-green">Sudah Sesuai</span>';
                                    }

                                } else {
                                    $telat = '-';
                                    $pulang_awal = '-';
                                    $cuti = '-';
                                    $izin = '-';
                                    $alpha = '-';
                                    $sakit = '-';
                                    $flag_status = '<span class="badge bg-danger">Belum divalidasi</span>';
                                }
                                

                              
                                echo '<tr>
                                        <td>'.($i+1).'</td>
                                        <td>'.$pin.'</td>
                                        <td style="text-align:left" class="text-primary">
                                          <a href="'.base_url().'admin/presensi/lihat_absensi/'.$pin.'/'.$id_pegawai.'" class="text-reset" tabindex="-1">'.$nama_pegawai.'</a></td> 
                                        <td>'.$telat.'</td>
                                        <td>'.$pulang_awal.'</td>
                                        <td>0</td>
                                        <td>0</td>
                                        <td>0</td>
                                        <td>'.$flag_status.'</td>
                                     
                                     </tr>';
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


    <div class="modal modal-blur fade" id="modal-insert" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Add New User</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form method="post" action="<?php echo base_url(); ?>admin/presensi/insert_user">
              <div class="modal-body">
                <div class="mb-3">
                    <label>PIN</label>
                     <input type="text" name="pin" class="form-control" style="width:120px"> <br>

                    <label>NIP</label>
                    <input type="text" name="nip" class="form-control"  style="width:250px"> <br>

                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control"> <br>

                    <label>Rumpun Kerja</label> <br>
                    <input type="checkbox" name="rumpun_kerja" value="UKP" checked> UKP &nbsp; &nbsp; 
                    <input type="checkbox" name="rumpun_kerja" value="UKM"> UKM  &nbsp; &nbsp; 
                    <input type="checkbox" name="rumpun_kerja" value="ADMEN"> ADMEN<br><br>

                    <div class="form-label">Jam Kerja</div>
                    <input type="checkbox" name="shift" value="0" checked> Regular &nbsp; &nbsp; 
                    <input type="checkbox" name="shift" value="1"> Shift<br><br>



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
              <div class="modal-footer">
                <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                  Cancel
                </a>
                <button class="btn btn-primary" class="btn btn-primary ms-auto">
                 
                 Save
                </button>
              </div>

           </form>
        </div>
      </div>
    </div>


   
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <!-- Tabler Core -->
    <script src="<?php echo DIST_PATH;?>js/tabler.min.js?1685973381" defer></script>
    

    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>


 
                
    <script>
        //$('#dataTable').dataTable();

         $('#dataTable').dataTable( {
            lengthMenu: [
                [  50, -1 ],
                ['50', 'Show all' ]
            ]
            } );




         </script>

    
  </body>
</html>