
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
                    <h3 class="card-title">Data Rekap Absensi Pegawai</h3>
                  </div>
                  <div class="card-body py-3">
                          <?php
                              $id_validator_session = $this->session->userdata('id_validator_session');
                              $id_validator = $this->session->userdata('id_user');
                              $usergroup = $this->session->userdata('usergroup');

                              $pin = $data_pegawai[0]->pin;
                              $nip = $data_pegawai[0]->nip;
                              $nama_pegawai = $data_pegawai[0]->nama_pegawai;

                              #print_array($rekap_absensi);

                              $arrayBulan = array();
                              $arrayTelat = array();
                              $arrayCuti  = array();
                              $totalTelat = 0;

                              for ($h=0; $h < count($rekap_absensi) ; $h++) { 
      
                                  $periode = $rekap_absensi[$h]->periode;
                                  $telat = $rekap_absensi[$h]->telat;
                                  $pulang_awal = $rekap_absensi[$h]->pulang_awal;
                                  $izin = $rekap_absensi[$h]->izin;
                                  $sakit = $rekap_absensi[$h]->sakit;
                                  $cuti = $rekap_absensi[$h]->cuti;

                                  $bulan = date('M', strtotime($periode));

                                  array_push($arrayBulan, $periode);
                                  array_push($arrayTelat, $telat);
                                  array_push($arrayCuti, $cuti);

                                  $totalTelat = $totalTelat+$telat;

                             }
                            
                    
                               $alltelat = json_encode($arrayTelat);

                          
                            ?>





                      <div class="col-md-12 alert alert-info me-4">
                            <h3>
                              <?php echo $nama_pegawai ;?> 
                              
                              <br>
                              <small class="text-muted"><?php echo $nip ;?></small>
                          </h3> <br>


                      </div>

                      <div class="row">
                          <div class="col-lg-6 col-xl-6">
                                <div class="card">
                                  <div class="card-body">
                                    <div id="chart-completion-tasks-4"></div>
                                    <label for="">Data Terlambat</label>
                                    
                                  </div>

                                    <div class="p-4">
                                        <h3>Total Telat = <?php echo  $totalTelat;?> menit</h3>
                                    </div>
                                      
                                </div>
                            </div>
                                
                            <div class="col-lg-6 col-xl-6">
                                <div class="card">
                                  <div class="card-body">
                                    <div id="chart-completion-tasks-5"></div>
                                  
                                  </div>

                                    <div class="p-4">
                                        <h3>Total Cuti </h3>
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
   
    <!-- Tabler Core -->


    <script src="<?php echo base_url();?>assets/js/tabler.min.js" defer></script>
    <script src="<?php echo base_url();?>assets/js/demo.min.js" defer></script>
    <script src="<?php echo base_url();?>assets/js/jquery-1.10.2.js"></script>
    <!-- Libs JS -->
    <script src="<?php echo base_url();?>assets/js/apexcharts.min.js?1685973381" defer></script>

    <script>
      // @formatter:off
      document.addEventListener("DOMContentLoaded", function () {
      	window.ApexCharts && (new ApexCharts(document.getElementById('chart-completion-tasks-4'), {
      		chart: {
      			type: "bar",
      			fontFamily: 'inherit',
      			height: 240,
      			parentHeightOffset: 0,
      			toolbar: {
      				show: false,
      			},
      			animations: {
      				enabled: false
      			},
      		},
      		fill: {
      			opacity: 1,
      		},
      		stroke: {
      			width: 2,
      			lineCap: "round",
      			curve: "straight",
      		},
      		series: [{
      			name: "Tasks completion",
      			data: <?php echo $alltelat;?>
      		}],
      		tooltip: {
      			theme: 'dark'
      		},
      		grid: {
      			padding: {
      				top: -20,
      				right: 0,
      				left: -4,
      				bottom: -4
      			},
      			strokeDashArray: 4,
      		},
      		xaxis: {
      			labels: {
      				padding: 0,
      			},
      			tooltip: {
      				enabled: false
      			},
      			type: 'datetime',
      		},
      		yaxis: {
      			labels: {
      				padding: 4
      			},
      		},
      		labels: <?php echo json_encode($arrayBulan);?>,
      		colors: [tabler.getColor("primary")],
      		legend: {
      			show: false,
      		},
      	})).render();
      });

      document.addEventListener("DOMContentLoaded", function () {
      	window.ApexCharts && (new ApexCharts(document.getElementById('chart-completion-tasks-5'), {
      		chart: {
      			type: "bar",
      			fontFamily: 'inherit',
      			height: 240,
      			parentHeightOffset: 0,
      			toolbar: {
      				show: false,
      			},
      			animations: {
      				enabled: false
      			},
      		},
      		fill: {
      			opacity: 1,
      		},
      		stroke: {
      			width: 2,
      			lineCap: "round",
      			curve: "straight",
      		},
      		series: [{
      			name: "Tasks completion",
      			data: <?php echo json_encode($arrayCuti);?>
      		}],
      		tooltip: {
      			theme: 'dark'
      		},
      		grid: {
      			padding: {
      				top: -20,
      				right: 0,
      				left: -4,
      				bottom: -4
      			},
      			strokeDashArray: 4,
      		},
      		xaxis: {
      			labels: {
      				padding: 0,
      			},
      			tooltip: {
      				enabled: false
      			},
      			type: 'datetime',
      		},
      		yaxis: {
      			labels: {
      				padding: 4
      			},
      		},
      		labels: <?php echo json_encode($arrayBulan);?>,
      		colors: [tabler.getColor("warning")],
      		legend: {
      			show: false,
      		},
      	})).render();
      });
      // @formatter:on
    </script>

    
  </body>
</html>


