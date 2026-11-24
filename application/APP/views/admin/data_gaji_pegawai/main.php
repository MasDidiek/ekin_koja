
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


                     if ($msg_update <> '') {
                         echo '
                         <div class="alert alert-success">
                         <strong>Berhasil!!! </strong> ' . $msg_update . '
                         </div>';
                     }
            ?>


              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Listing TKD </h3>
                  </div>
               
                  <div class="table-responsive p-4">

                <a href="<?php echo base_url(); ?>admin/listing_tkd/updateDataListingTKD" class="btn btn-primary float-end mb-2" id="update_data"  data-bs-toggle="modal" data-bs-target="#modal-report">
                      <i class="fa fa-refresh"></i> Update Data</a>

                      <div class="clearfix"></div>
                            
                            <table class="table table-center text-nowrap " id="dataTable">
                                 <thead>
                                <tr>
                                    <th>No</th>
                                    <th>TMT</th>
                                    <th>Masa Kerja</th>
                                    <th>Masa Kerja Gaji</th>
                                    <th>Nama</th>
                                    <th>Pendidikan</th>
                                    <th>Gaji Pokok</th>
                                    <th>Status</th>
                                    <th> PTKP</th>
                                    
            
                    
                                </tr>
                            </thead>
                            <tbody class="list">
                                <?php

                                #print_array($data_pegawai);
                                for ($i = 0; $i < count($data_pegawai); $i++) {
                                    # code...
                                    $id_pegawai   = $data_pegawai[$i]->id_pegawai;
                                    $nama         = $data_pegawai[$i]->nama;
                                    $nip       = $data_pegawai[$i]->NIP;
                                    $jabatan     = $data_pegawai[$i]->jabatan;
                                    $puskesmas     = '';
                                    $tgl_masuk      = $data_pegawai[$i]->tgl_masuk;


                                    $status_kerja     = $data_pegawai[$i]->status_kerja;
                                    
                                    $shift         = '';
                                    $gaji_pokok   = $data_pegawai[$i]->gaji_pokok;
                                    
                                

                                    


                                    $id_pend   = $data_pegawai[$i]->pendidikan;
                                    $pendidikan = getPendidikan($id_pend);

                                

                                    $calculate = calculateMasakerja($tgl_masuk);
                                    $xplode    = explode('-', $calculate);
                                    $masa_kerja = $xplode[0].' Tahun '.$xplode[1].' Bulan '.$xplode[2].' hari';

                                    $masa_kerja2 = getMasaKerja( $xplode[0],  $xplode[1]);

                                    $id_masa_kerja = getIdMasaKerja($xplode[0],  $xplode[1]);
                                    $jumlahGajiPokok = $this->Pegawai_model->getDataGaji($id_masa_kerja, $id_pend);

                                    if($gaji_pokok != $jumlahGajiPokok){
                                        $alertGaji = '<span class="text-danger">Not Match</span>';
                                    }else{
                                        $alertGaji = '';
                                    }
                                    
                                    
                                    echo '
                                        <tr>
                                            <td style="text-align:center">' . ($i + 1) . '</td>
                                            <td>' . format_semi($tgl_masuk) . '</td>
                                            <td>'.$masa_kerja .'</td>
                                            <td>'.$masa_kerja2 .' ('.$id_masa_kerja .')</td>

                                            <td style="text-align:left">
                                            <a href="' . base_url() . 'pegawai/profile_pegawai/' .  $id_pegawai .'"  class="text-info">
                                            ' . $nama . '
                                            </a>
                                            <td>'.$pendidikan .' ('.$id_pend.')</td>

                                            </td>

                                            <td>' . rupiah($gaji_pokok) . ' (' . $alertGaji . ') '. $jumlahGajiPokok.'</td>
                                            <td></td>
                                            <td></td>
                                            


                                            </td>
                                            

                                        </tr>

                                                                ';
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