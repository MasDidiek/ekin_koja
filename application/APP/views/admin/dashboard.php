
<!doctype html>

<html lang="en">
  <head>
  <?php $this->load->view('admin/master/meta');?>
  <style>


        .month {
          padding: 10px 25px;
          width: 100%;
          background: #eef9fd;
          text-align: center;
        }

        .month ul {
          margin: 0;
          padding: 0;
        }

        .month ul li {
          color: #3997b8;
          font-size: 20px;
          text-transform: uppercase;
          letter-spacing: 3px;
          list-style: none;
        }

      
        .days {
          padding: 10px ;
          background: #FFF;
          margin: 0;
        }
        .date-now{
          background: #c47cd4;
          padding:4px 10px;
          color:#FFF;
          border-radius:25px;
        }


        .dayname{
          float:left;
          width: 14%;
          text-align: center;
          font-size:14px;
          color: #333;
          border:1px solid #F8F8F8;
          font-weight:bold;
          padding: 10px ;

        }


        .cuti_pertanggal{
          float:left;
          width: 14%;
          text-align: center;
          font-size:18px;
          color: #666;
          border:1px solid #F8F8F8;
          padding: 10px ;
          cursor: pointer;
        }
        .cuti_pertanggal:hover{
          background: #EEE;
          color: #348ed8;
        }

        .num{
          font-size:12px;
          color:#50b09a;
          margin-top:10px;
        }

        .bulan_lalu{
          color:#DDD;
        }

        .button-bulan{
          margin:20px 0;
          float:left;
        }

        .prev, .next{
          background: #FFF;
          width:150px;
          display: inline-block;
          font-size:16px;
          text-align:center;
          color:#2f6bb5;

        }

        .nama-bulan{
          width:150px;
          font-size:26px;
          color:#2f6bb5;
          float:right;
          color:
        }

        </style>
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
                  <span class="d-none d-sm-inline">
                    <a href="#" class="btn">
                      New view
                    </a>
                  </span>
                  <a href="#" class="btn btn-primary d-none d-sm-inline-block" data-bs-toggle="modal" data-bs-target="#modal-report">
                    <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                    Create new report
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

          <?php
          	$periode = '2023-10';
            $num     = $this->Presensi_model->countAbsenSesuai($periode);
            $total_pegawai = 271;
            $persen = ($num/$total_pegawai)*100;
            #print_array($data_cuti);
            $numCuti = count($data_cuti);

          ?>

          <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Check Absensi</div>
                      
                    </div>
                    <div class="h1 mb-3"><?php echo $num;?></div>
                    <div class="d-flex mb-2">
                      <div>Conversion rate</div>
                      <div class="ms-auto">
                        <span class="text-green d-inline-flex align-items-center lh-1">
                          <?php echo  ceil($persen);?>% <!-- Download SVG icon from http://tabler-icons.io/i/trending-up -->
                        
                        </span>
                      </div>
                    </div>
                    <div class="progress progress-sm">
                      <div class="progress-bar bg-primary" style="width: 75%" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" aria-label="75% Complete">
                        <span class="visually-hidden">75% Complete</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Pengajuan Cuti</div>
                      
                    </div>
                    <div class="d-flex align-items-baseline">
                      <div class="h1 mb-0 me-2"><?php echo  $numCuti;?></div>
                      <div class="me-auto">
                        <span class="text-green d-inline-flex align-items-center lh-1">
                          8% <!-- Download SVG icon from http://tabler-icons.io/i/trending-up -->
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 17l6 -6l4 4l8 -8" /><path d="M14 7l7 0l0 7" /></svg>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div id="chart-revenue-bg" class="chart-sm"></div>
                </div>
              </div>
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">New clients</div>
                      <div class="ms-auto lh-1">
                        <div class="dropdown">
                          <a class="dropdown-toggle text-secondary" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Last 7 days</a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item active" href="#">Last 7 days</a>
                            <a class="dropdown-item" href="#">Last 30 days</a>
                            <a class="dropdown-item" href="#">Last 3 months</a>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="d-flex align-items-baseline">
                      <div class="h1 mb-3 me-2">6,782</div>
                      <div class="me-auto">
                        <span class="text-yellow d-inline-flex align-items-center lh-1">
                          0% <!-- Download SVG icon from http://tabler-icons.io/i/minus -->
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l14 0" /></svg>
                        </span>
                      </div>
                    </div>
                    <div id="chart-new-clients" class="chart-sm"></div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-lg-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">Active users</div>
                      <div class="ms-auto lh-1">
                        <div class="dropdown">
                          <a class="dropdown-toggle text-secondary" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Last 7 days</a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item active" href="#">Last 7 days</a>
                            <a class="dropdown-item" href="#">Last 30 days</a>
                            <a class="dropdown-item" href="#">Last 3 months</a>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="d-flex align-items-baseline">
                      <div class="h1 mb-3 me-2">2,986</div>
                      <div class="me-auto">
                        <span class="text-green d-inline-flex align-items-center lh-1">
                          4% <!-- Download SVG icon from http://tabler-icons.io/i/trending-up -->
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 17l6 -6l4 4l8 -8" /><path d="M14 7l7 0l0 7" /></svg>
                        </span>
                      </div>
                    </div>
                    <div id="chart-active-users" class="chart-sm"></div>
                  </div>
                </div>
              </div>


              <?php

              #print_array($this->session->userdata);
                 $bulan = $this->session->userdata('periode_bulan');
                 $tahun = '2023';
                 $bulan_tahun  = $tahun.'-'.$bulan;
                 $tgl_terakhir = date('t', strtotime($bulan_tahun));

                 $prev_month = $bulan-1;
                 $next_month = $bulan+1;
                 

                 $namaBulan = getNamaBulan($bulan);

                 $awalBulan = $bulan_tahun.'-01';
                 $hariawalbulan = date('D', strtotime($awalBulan));
                 $tgl1 = date('N', strtotime($awalBulan));

                 $tgl_terakhir  = $tgl_terakhir +1;


                 $id_puskesmas = $this->session->userdata('id_puskesmas');

                 #print_array($mst_puskesmas);
               
                //  [id_puskesmas] => 4
                //  [nama] => Pustu  Rusun Marunda
                ?>
      
              <div class="col-12">
                <div class="row row-cards">
                  <div class="col-sm-12 col-lg-12">
                    <div class="card card-sm">
                      <div class="card-body">

                           <div class="row">
                                  <div class="col-lg-7 me-2 border p-4">
                                   <h3>Kalender Cuti</h3>
                                    <label for="puskesmas">Pilih Puskesmas :</label>
                                    <select name="id_puskesmas" id="id_puskesmas" class="form-control">
                                        <?php
                                              for ($i=0; $i <  count($mst_puskesmas); $i++) { 
                                                $id_pkm = $mst_puskesmas[$i]->id_puskesmas;
                                                $nama_pkm = $mst_puskesmas[$i]->nama;

                                                if($id_pkm==$id_puskesmas){
                                                  echo '<option value="'.$id_pkm.'" selected>'.$nama_pkm.'</option>';
                                                }else{
                                                  echo '<option value="'.$id_pkm.'">'.$nama_pkm.'</option>';
                                                }

                                                
                                              }
                                        ?>

                                    </select>
                                    <br><br>

                              
                                      <div class="button-bulan">
                                        <a href="<?php echo base_url();?>admin/dashboard/change_month/<?php echo $prev_month;?>"  class="prev"> &#10094;
                                        Prev Month
                                        </a>

                                        <a href="<?php echo base_url();?>admin/dashboard/change_month/<?php echo $next_month;?>" class="next">
                                              Next Month &#10095;
                                          </a>
                                      </div>

                                      
                                      <div class="nama-bulan">
                                          <?php echo $namaBulan ;?>  <span><?php echo $tahun ;?></span>
                                        </div>    
                                        
                                        <div class="clearfix"></div>


                                    <div class="weekdays">
                                      <div class="dayname">Mgg</div>
                                      <div class="dayname">Sen</div>
                                      <div class="dayname">Sel</div>
                                      <div class="dayname">Rab</div>
                                      <div class="dayname">Kam</div>
                                      <div class="dayname">Jum</div>
                                      <div class="dayname">Sab</div>
                                    
                                    </div>

                                    <div> 
                                      <!-- //li kosong supaya harinya sesuai  -->
                                      <?php
                                        for ($li=0; $li < $tgl1  ; $li++) { 
                                            echo '<div class="cuti_pertanggal bulan_lalu">31</div>';
                                        }
                                      ?>



                                      <?php
                                        $now = date('Y-m-d');
                                        for ($i=1; $i < $tgl_terakhir ; $i++) { 
                                            $tanggal = $bulan_tahun.'-'.$i;
                                            $tgl = format_db($tanggal);
                                        
                                            if($now == $tgl){
                                                $span = ' date-now';
                                            }else{
                                                $span = '';
                                            }

                                            $getCuti = $this->Cuti_model->kalenderCuti($tgl, $id_puskesmas);

                                            $num = count($getCuti);
                                            echo '<div class="cuti_pertanggal" id="'.$tgl.'">
                                              <span class=" '. $span.'"> '.$i.'</span>  <div class="num">'.$num .'</div>
                                             </div>';
                                        }
                                      ?>
                                      
                                    
                                    </div>


                                  </div>
                                  <div class="col-lg-4 ms-4 p-2">
                                      <div class="text-secondary" id="data_detail_cuti"> </div>
                                  </div>
                              
                                  
                           </div>
                              
                              
                         
                      </div>
                    </div>
                  </div>

                  
                </div>
              </div>
<!--             
              <div class="col-lg-6">
                <div class="row row-cards">
                  <div class="col-12">
                    <div class="card">
                      <div class="card-body">
                        <p class="mb-3">Using Storage <strong>6854.45 MB </strong>of 8 GB</p>
                        <div class="progress progress-separated mb-3">
                          <div class="progress-bar bg-primary" role="progressbar" style="width: 44%" aria-label="Regular"></div>
                          <div class="progress-bar bg-info" role="progressbar" style="width: 19%" aria-label="System"></div>
                          <div class="progress-bar bg-success" role="progressbar" style="width: 9%" aria-label="Shared"></div>
                        </div>
                        <div class="row">
                          <div class="col-auto d-flex align-items-center pe-2">
                            <span class="legend me-2 bg-primary"></span>
                            <span>Regular</span>
                            <span class="d-none d-md-inline d-lg-none d-xxl-inline ms-2 text-secondary">915MB</span>
                          </div>
                          <div class="col-auto d-flex align-items-center px-2">
                            <span class="legend me-2 bg-info"></span>
                            <span>System</span>
                            <span class="d-none d-md-inline d-lg-none d-xxl-inline ms-2 text-secondary">415MB</span>
                          </div>
                          <div class="col-auto d-flex align-items-center px-2">
                            <span class="legend me-2 bg-success"></span>
                            <span>Shared</span>
                            <span class="d-none d-md-inline d-lg-none d-xxl-inline ms-2 text-secondary">201MB</span>
                          </div>
                          <div class="col-auto d-flex align-items-center ps-2">
                            <span class="legend me-2"></span>
                            <span>Free</span>
                            <span class="d-none d-md-inline d-lg-none d-xxl-inline ms-2 text-secondary">612MB</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
             
                </div>
              </div>
             -->
         
        
              
         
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
            <h5 class="modal-title">New report</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" class="form-control" name="example-text-input" placeholder="Your report name">
            </div>
            <label class="form-label">Report type</label>
            <div class="form-selectgroup-boxes row mb-3">
              <div class="col-lg-6">
                <label class="form-selectgroup-item">
                  <input type="radio" name="report-type" value="1" class="form-selectgroup-input" checked>
                  <span class="form-selectgroup-label d-flex align-items-center p-3">
                    <span class="me-3">
                      <span class="form-selectgroup-check"></span>
                    </span>
                    <span class="form-selectgroup-label-content">
                      <span class="form-selectgroup-title strong mb-1">Simple</span>
                      <span class="d-block text-secondary">Provide only basic data needed for the report</span>
                    </span>
                  </span>
                </label>
              </div>
              <div class="col-lg-6">
                <label class="form-selectgroup-item">
                  <input type="radio" name="report-type" value="1" class="form-selectgroup-input">
                  <span class="form-selectgroup-label d-flex align-items-center p-3">
                    <span class="me-3">
                      <span class="form-selectgroup-check"></span>
                    </span>
                    <span class="form-selectgroup-label-content">
                      <span class="form-selectgroup-title strong mb-1">Advanced</span>
                      <span class="d-block text-secondary">Insert charts and additional advanced analyses to be inserted in the report</span>
                    </span>
                  </span>
                </label>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-8">
                <div class="mb-3">
                  <label class="form-label">Report url</label>
                  <div class="input-group input-group-flat">
                    <span class="input-group-text">
                      https://tabler.io/reports/
                    </span>
                    <input type="text" class="form-control ps-0"  value="report-01" autocomplete="off">
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="mb-3">
                  <label class="form-label">Visibility</label>
                  <select class="form-select">
                    <option value="1" selected>Private</option>
                    <option value="2">Public</option>
                    <option value="3">Hidden</option>
                  </select>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-lg-6">
                <div class="mb-3">
                  <label class="form-label">Client name</label>
                  <input type="text" class="form-control">
                </div>
              </div>
              <div class="col-lg-6">
                <div class="mb-3">
                  <label class="form-label">Reporting period</label>
                  <input type="date" class="form-control">
                </div>
              </div>
              <div class="col-lg-12">
                <div>
                  <label class="form-label">Additional information</label>
                  <textarea class="form-control" rows="3"></textarea>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">
              Cancel
            </a>
            <a href="#" class="btn btn-primary ms-auto" data-bs-dismiss="modal">
              <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
              Create new report
            </a>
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


            $(document).ready(function(){

              let date = new Date().toJSON().slice(0, 10);
              
                  $.ajax({
                                type:"POST",
                                dataType:"html",
                                url:"<?php echo base_url();?>admin/presensi/ajaxGetCutiPertanggal",
                                data:"tanggal="+date,
                                success:function(msg){                       
                                      $("#data_detail_cuti").html(msg);
                                }
                              
                          });

            });

            $(".cuti_pertanggal").click(function(){
                var tanggal = $(this).attr("id");

                
                      $.ajax({
                              type:"POST",
                              dataType:"html",
                              url:"<?php echo base_url();?>admin/presensi/ajaxGetCutiPertanggal",
                              data:"tanggal="+tanggal,
                              success:function(msg){                       
                                    $("#data_detail_cuti").html(msg);
                              }
                              
                          });

            });


            
            $("#id_puskesmas").change(function(){
                var id_puskesmas = $(this).val();

                      $.ajax({
                              type:"POST",
                              dataType:"html",
                              url:"<?php echo base_url();?>admin/dashboard/ajaxChangeSession",
                              data:"id_puskesmas="+id_puskesmas,
                              success:function(msg){                       
                                location.reload();
                              }
                              
                          });

            });


            



         </script>

    
  </body>
</html>