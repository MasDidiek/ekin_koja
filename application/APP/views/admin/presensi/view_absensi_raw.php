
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
          <div class="container">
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
                          
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-report">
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





        <?php

            #$bulan  = $this->session->userdata('bulan');
            #$tahun  = $this->session->userdata('tahun');

            $bulan = '07';
            $tahun  = '2023';

            $periode    = $tahun . '-' . $bulan;
            $lastDate = date('t', strtotime($periode)) + 1;
            
            $id_pegawai = $data_pegawai[0]->id_pegawai;
            $pin = $data_pegawai[0]->pin;
            $nip = $data_pegawai[0]->nip;
            $nama_pegawai = $data_pegawai[0]->nama_pegawai;

            $message = $this->session->flashdata('message');
                




        ?>
        <!-- Page body -->
        <div class="page-body">
          <div class="container">
            <div class="row row-deck row-cards">
              
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Data Absensi Pegawai</h3>
                  </div>
                  <div class="card-body py-3">
                    <div class="d-flex">
                        Periode :  &nbsp;&nbsp;&nbsp;
                      <div class="text-secondary">
                          <?php echo date('F Y', strtotime($periode));?>
                      </div>
                    </div>
                  </div>
                  <div class="table-responsive p-4">

                  <?php
                 

                    // $jmasuk = '07:30:00';
                    // $jabsen = '07:31:00';


                    // echo $jmasuk.' --- '.$jabsen.'<br>';
                    // $hourDifference = getHourDifference($jmasuk, $jabsen, 'p.awal');
                    // echo "The difference is {$hourDifference} minutes.";

                    // exit;
                  ?>

                     <h3>
                        <?php echo $nama_pegawai ;?> - <?php echo $pin ;?> <br>
                        <small class="text-muted"><?php echo $nip ;?></small>
                     </h3> <br>


                     
                     <a href="<?php echo base_url();?>admin/presensi/lihat_absensi/<?php echo $pin.'/'.$id_pegawai;?>" class="btn  mb-3">
                        
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-reload" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                          <path d="M19.933 13.041a8 8 0 1 1 -9.925 -8.788c3.899 -1 7.935 1.007 9.425 4.747"></path>
                          <path d="M20 4v5h-5"></path>
                          </svg>
                            Back
                      </a>


                    <a href="<?php echo base_url();?>admin/presensi/sinkron_data/<?php echo $pin.'/'.$id_pegawai;?>" class="btn btn-info mb-3">
                        
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-refresh" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                          <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4"></path>
                          <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4"></path>
                        </svg>
                             Sinkron Data
                       </a>

              
                     

                       <div class="row">
                        <div class="col-md-4">
                            <table class="table table-center text-nowrap table-bordered">
                                    <thead>
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Status</th>
                                                <th>Action</th>

                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php 

                                           # print_array($absensi);


                                            $today = date('Y-m-d');

                                            //print_array($data_absensi);
                                            $initial_date = '';
                                            if (!empty($absensi)) {
                                                $initial_date = $absensi[0]->tanggal;

                                                $initial_date = format_view($initial_date);
                                            }

                                    echo ' <tr>
                                                    <td colspan="2" style="text-align:left" class="badge bg-indigo-lt"><strong>' . format_full($initial_date) . '</strong></td>
                                            </tr>';


                                                //  print_array($absensi);
                                                for ($b = 0; $b < count($absensi); $b++) {

                                                    $absen_for = $absensi[$b]->status;
                                                    $id       = $absensi[$b]->id;
                                                    $pin       = $absensi[$b]->pin;


                                                    if ($absen_for == 0) {
                                                        $flag = '<span class="badge bg-green">MSK</span>';
                                                        $change_to = 1;
                                                    } else {
                                                        $flag = '<span class="badge bg-red">KEL</span>';
                                                        $change_to = 0;
                                                    }


                                                    $date = $absensi[$b]->tanggal;
                                                    $tanggal = format_view($date);

                                                    if ($initial_date <> $tanggal) {
                                                        echo '
                                                                        <tr class="bg-light">
                                                                            <td colspan="2" style="text-align:left" class="badge bg-indigo-lt"><strong>' . format_full($tanggal) . '</strong>
                                                                    
                                                                        </td>
                                                                        </tr>';
                                                    }



                                                    // hapus_absen


                                                    echo '
                                                                <tr id="row' . $id . '">
                                                                    <td align="center">' . date('H:i:s', strtotime($absensi[$b]->tanggal)) . '</td>
                                                                    <td align="center" id="td_' . $id . '">' . $flag . '</td>
                                                                    <td align="center">
                                                                        <button type="button" value="' . $id . '" class="btn btn-sm btn-info">Ubah</button>
                                                                        <button type="button" value="' . $id . '" class="btn btn-sm btn-danger delete_raw_absen">Hapus</button>
                                                                </td>
                                                                
                                                                
                                                                </tr> ';

                                                    $initial_date = $tanggal;
                                                }
                                                ?>

                                            </tbody>
                                    </table>
                              </div>

                              <div class="col-md-6">
                                      <h3>Data Cuti</h3>

                                      
            
                                      <a href="#" class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#modal-cuti">
                                      <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                                      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                                      Input Cuti
                                    </a>
                                    
                                      <table class="table table-center text-nowrap table-bordered">
                                        <thead>
                                              <tr>
                                                  <th>Tanggal</th>
                                                  <th>Keterangan</th>
                                                  <th>Action</th>

                                              </tr>
                                          </thead>

                                          <tbody>

                                             <?php
                                                for ($c=0; $c < count($data_cuti) ; $c++) { 
                                           

                                                  $id_cuti = $data_cuti[$c]->id;
                                                  $tanggal = $data_cuti[$c]->tanggal;
                                                  $keterangan = $data_cuti[$c]->keterangan;

                                                  echo '
                                                      <tr>
                                                        <td>'.format_view($tanggal) .'</td>
                                                        <td class="text-start">'. $keterangan .'</td>
                                                        <td>
                                                          <a href="'.base_url().'admin/presensi/delete_cuti/'.$pin.'/'.$id_pegawai.'/'.$id_cuti.'">hapus</a>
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
          </div>
        </div>


        
          <div class="modal modal-blur fade" id="modal-report" tabindex="-1" role="dialog" aria-hidden="true">
              <div class="modal-dialog" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Import Data Absensi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <form method="post" action="<?php echo base_url(); ?>admin/presensi/import_absensi_pegawai">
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
            
            <div class="modal modal-blur fade" id="modal-cuti" tabindex="-1" role="dialog" aria-hidden="true">
              <div class="modal-dialog" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Import Data Absensi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <form method="post" action="<?php echo base_url(); ?>admin/presensi/input_cuti_manual/<?php echo $pin.'/'.$id_pegawai;?>">
                      <div class="modal-body">
                        <div class="mb-3">
                               <label> Tanggal : </label>
                              
                               <input type="date" name="tgl" class="form-control" style="width:150px">
                                                  <br>
                               <label> Alasan : </label>
                               <input type="text" name="alasan" class="form-control">
                               <br>
                            
                        </div>
                      
                      </div>
                      <div class="modal-footer">
                        <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                          Cancel
                        </a>
                        <button class="btn btn-primary" class="btn btn-success ms-auto"> Simpan  </button>
                      </div>

                  </form>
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
    <script src="<?php echo DIST_PATH;?>js/demo.min.js?1685973381" defer></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    

   
            
        <script>

  <?php
                  if($message !=''){
                      
                      echo "toastr.success('".$message."');  ";
                  }
          ?>


            $(".btn-info").click(function() {
                var id = $(this).val();

                $.ajax({
                    type: 'POST',
                    url: '<?php echo base_url(); ?>admin/presensi/ubah_status_absen',
                    data: 'id=' + id,
                    success: function(msg) {
                        $("#td_" + id).html(msg);
                    }
                })


            });

            $(".delete_raw_absen").click(function() {
                var id = $(this).val();

                $.ajax({
                    type: 'POST',
                    url: '<?php echo base_url(); ?>admin/presensi/delete_absensi_raw',
                    data: 'id=' + id,
                    success: function(msg) {
                        $("#td_" + id).html(msg);
                    }
                })


            });
        </script>
  </body>
</html>