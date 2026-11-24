
<!doctype html>

<html lang="en">
  <head>
  <?php $this->load->view('admin/master/meta');?>
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/calendar.css">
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
                 Data Absensi Mesin
                </h2>
              </div>
              <!-- Page title actions -->
                                
                    <?php

                    $bulan = $this->session->userdata('periode_bulan');
                    $tahun = $this->session->userdata('periode_tahun');

                    if ($bulan == '') {
                        $bulan   = date('m');
                        $tahun   = date('Y');
                    }



                    $periode = $tahun . '-' . $bulan;
                    $periode = date('Y-m', strtotime($periode));
                  

                    ?>
              
            </div>
          </div>
        </div>
       
        <div class="page-body">
          <div class="container-fluid">
            <div class="row row-deck row-cards">
              
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title"> Data Absensi Mesin</h3>
                  </div>
                  <div class="card-body">


                     <div class="col-md-5">
                  
              
                                  <table class="table table-sm table-bordered">
                                                        <thead style="text-align: center">
                                                            <tr>
                                                            
                                                                <th>PIN</th>
                                                                <th>Date Time</th>
                                                                <th>Status</th>

                                                            </tr>
                                                        </thead>

                                                        <tbody>
                                                            <?php
                                                                
                                                                for($a=0; $a < count($dataPresensi); $a++){
                                                                    $DateTime = $dataPresensi[$a]['DateTime'];
                                                                    $Status = $dataPresensi[$a]['Status'];
                                                                    $Verified = $dataPresensi[$a]['Verified'];
                                                                    $pin = $dataPresensi[$a]['pin'];

                                                                    if($Status==0){
                                                                        $new_status = '<span class="badge bg-green">Masuk</span>';
                                                                    }else{
                                                                        $new_status = '<span class="badge bg-red">Keluar</span>';
                                                                    }
                                                                
                                                    
                                                                    $bulanThn = date('Y-m', strtotime($DateTime));
                                                                    if($bulanThn==$periode){
                                                                    echo '<tr>
                                                                                <td style="text-align:center">'.$pin.'</td>
                                                                                <td style="text-align:center">'.$DateTime.'</td>
                                                                                <td style="text-align:center">'.$new_status.'</td>
                                                                            
                                                                            
                                                                            </tr>';

                                                                    }



                                                                }
                                            
                                                        

                                                            ?>
                                                        </tbody>

                                                    </table>
                                                    <br>       <br>            
                                                    <h3>RAW ABSENSI</h3>

                                                    <table class="table table-sm table-bordered">
                                                        <thead style="text-align: center">
                                                            <tr>
                                                            
                                                                <th>PIN</th>
                                                                <th>Date Time</th>
                                                                <th>Status</th>
                                                                <th>Ver</th>

                                                            </tr>
                                                        </thead>

                                                        <tbody>
                                                            <?php

                                                            
                                                                
                                                                for($a=0; $a < count($dataPresensi); $a++){
                                                                    $DateTime = $dataPresensi[$a]['DateTime'];
                                                                    $Status = $dataPresensi[$a]['Status'];
                                                                    $Verified = $dataPresensi[$a]['Verified'];
                                                                    $pin = $dataPresensi[$a]['pin'];

                                                                 
                                                    
                                                                    $bulanThn = date('Y-m', strtotime($DateTime));
                                                                    if($bulanThn==$periode){
                                                                    echo '<tr>
                                                                                <td style="text-align:center">'.$pin.'</td>
                                                                                <td style="text-align:center">'.$DateTime.'</td>
                                                                                <td style="text-align:center">'.$Status.'</td>
                                                                                <td style="text-align:center">'.$Verified.'</td>
                                                                                <td style="text-align:center">1</td>
                                                                            
                                                                            
                                                                            </tr>';

                                                                    }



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
                      <!-- Download SVG icon from https://tabler-icons.io/i/heart -->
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

    
  </body>
</html>