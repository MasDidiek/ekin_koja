
<!doctype html>

<html lang="en">
  <head>
  <?php $this->load->view('admin/master/meta');?>
  <style>
    .alert-danger{
        background: #fdf1f1;
        color:#d73838
    }
    
    .alert-success{
        background: #f0fff3;
        color:#237730
    }


    #list_pegawai{
      border:1px solid #DDD;
      padding:5px;
      max-height:200px;
      overflow:scroll;
      display:none;
    }

    .choose_pegawai{
      background: #fffdf9;
      cursor: pointer;
      font-size:13px;
    }

    .choose_pegawai:hover{
      background: #f5f9fd;
      cursor: pointer;
      color:#0a4a96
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
                 Cuti
                </h2>
              </div>
              <!-- Page title actions -->
             
            </div>
          </div>
        </div>
        <!-- Page body -->
        <div class="page-body">
          <div class="container-fluid">
            <div class="row row-deck row-cards">
              
              <div class="col-8">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Ubah Data Cuti</h3>
                  </div>
                  <div class="card-body py-3">
                  

                  <?php
                    $message = $this->session->flashdata('message');
                    $start_date = $this->session->userdata('start_date');

                    $id_cuti =$data_cuti[0]->id;
                    $tgl =$data_cuti[0]->tgl;
                    $start_date =$data_cuti[0]->tgl_dari;
                    $end_date =$data_cuti[0]->tgl_sampai;
                    $id_pegganti =$data_cuti[0]->id_pengganti;
                    $status =$data_cuti[0]->status;
                    $hari_cuti =$data_cuti[0]->hari_cuti;

                    $alasan_cuti =$data_cuti[0]->alasan_cuti;
                    $jns_cuti =$data_cuti[0]->jns_cuti;
                    $alamat =$data_cuti[0]->alamat_cuti;
                    $tlp =$data_cuti[0]->no_tlp;


                    $cek_pengganti =$data_cuti[0]->cek_pengganti;
                    $check_kapuskel =$data_cuti[0]->check_kapuskel;
                    $check_ktu =$data_cuti[0]->check_ktu;
                    $check_kapuskec =$data_cuti[0]->check_kapuskec;

                    $nama_pengganti =$data_cuti[0]->nama_pengganti;
                    $nip_pengganti =$data_cuti[0]->nip_pengganti;


                    $list_hari_cuti = $this->Cuti_model->getListHariCuti($id_cuti);

                    #print_array($this->session->userdata);
                    echo $message;
                  ?>
                  


                    <div class="d-flex">
                    
                    
                    
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="150">Tanggal Dari</td>
                                <td width="20">:</td>
                                <td><?php echo  format_full($start_date);?></td>
                            </tr>
                            <tr>
                                  <td>Tanggal Sampai</td>
                                  <td>:</td>
                                  <td><?php echo format_full($end_date);?></td>
                            </tr>
                              <tr valign="top">
                                  <td>Lama Cuti</td>
                                  <td>:</td>
                                  <td><?php echo $hari_cuti.' Hari';
                                      if($jns_cuti != 3){
                                          echo '
                                                  <br>
                                                  <ol style="margin-left:20px; font-size:12px; margin-top:10px;"> ';
                                                      for ($i=0; $i < $hari_cuti; $i++) { 
                                                          $tgl_cuti = $list_hari_cuti[$i]->tanggal;
                                                          $hari = date('D', strtotime($tgl_cuti));
                                  
                                  
                                                      echo ' <li>'.format_hari($hari).', '.format_view($tgl_cuti).'</li>';
                                  
                                                      }
                                                  
                                                  echo '</ol>';
                                              }
                            
                                              ?>
                                  </td>
                              </tr>
                              <tr>
                                  <td>Jenis Cuti</td>
                                  <td>:</td>
                                  <td>
                                    <?php 
                                      switch ($jns_cuti) {
                                          case 1:
                                            echo 'Cuti Tahunan';
                                            break;
                                          case 2:
                                              echo 'Cuti Besar';
                                            break;
                                          case 3:
                                              echo 'Cuti Bersalin';
                                            break;
                                          case 4:
                                              echo 'Cuti Alasan Penting';
                                            break;
                                          default:
                                          echo 'Cuti Sakit';
                                        } 
                                      ?>
                                 </td>
                              </tr>
                            </table> 
                      
                    </div>
                  </div>

                  <hr>
                  <div class="px-4">
                       <form method="post" action="<?php echo base_url();?>cuti/update_cuti_pns/<?php echo $id_cuti;?>" id="create_session_pengajuan_cuti">
                                <div class="form-input">
                                <label>Pilih Pengganti Selama Cuti  <span class="text-danger">*</span>:</label><br>
                                
                                <input type="text" id="myInput" autocomplete="off" name="nama_pengganti" value="<?php echo $nama_pengganti ;?>" placeholder="cari nama pegawai" class="form-control" required autocomplete="off">
                                <div id="list_pegawai"></div>
                                </div>
                                <br>
                                <div class="form-input">
                                    <label for="from"> Alasan Cuti  <span class="text-danger">*</span></label> : <br>
                                    <input type="text" id="alasan_cuti" name="alasan_cuti" class="form-control" value="<?php echo $alasan_cuti ;?>" required autocomplete="off">
                                </div>
                                <br>
                                <div class="form-input">
                                    <label for="from"> No Telepon  <span class="text-danger">*</span> </label> : <br>
                                    <input type="text" id="tlp" name="tlp" class="form-control" required style="width: 250px;" value="<?php echo $tlp ;?>" autocomplete="off">
                                </div>
                                <br>

                                <div class="form-input">
                                    <label for="from"> Alamat Selama Cuti  <span class="text-danger">*</span></label> : <br>
                                    <textarea name="alamat" class="form-control"><?php echo $alamat ;?></textarea>
                                </div>
                               
                                <br>
                                <button type="submit" class="btn btn-success float-right">Simpan Perubahan</button>
                                <div class="clearfix"></div>
                            </form>
                            <br> <br>
                  </div>
           
             
                </div>
              </div>
              <div class="col-4">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Ubah Tanggal Cuti</h3>
                  </div>
                  <div class="card-body py-3">

                    <div class="d-flex">
                      <div class="text-secondary">
                        Tanggal Cuti : 
                        <div class="mx-2">
                         <form method="post" name="search" action="<?php echo base_url(); ?>cuti/change_tanggal_cuti/<?php echo $id_cuti;?>">

                                    <div class="input-icon" style="width:140px; float:left; margin-right:5px">
                              
                                        <span class="input-icon-addon"><!-- Download SVG icon from http://tabler-icons.io/i/calendar -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z"></path><path d="M16 3v4"></path><path d="M8 3v4"></path><path d="M4 11h16"></path><path d="M11 15h1"></path><path d="M12 15v3"></path></svg>
                                        </span>
                                        <input class="form-control" name="start_date" placeholder="Select a date" id="datepicker-icon-prepend" value="<?php echo $start_date;?>">
                                    </div>

                                    <div class="input-icon" style="width:140px; float:left">
                              
                                        <span class="input-icon-addon"><!-- Download SVG icon from http://tabler-icons.io/i/calendar -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z"></path><path d="M16 3v4"></path><path d="M8 3v4"></path><path d="M4 11h16"></path><path d="M11 15h1"></path><path d="M12 15v3"></path></svg>
                                        </span>
                                        <input class="form-control" name="end_date"  placeholder="Select a date" id="datepicker-end" value="<?php echo $end_date ;?>">
                                    </div>

                                    <div class="clearfix"></div>
                                    
<br>

                                <div class="mb-3">
                                    <div class="form-label">Jenis Cuti</div>
                                    <select class="form-select" name="jns_cuti">
                                        <option value="1">Cuti Tahunan</option>
                                        <option value="2">Cuti Besar  </option>
                                        <option value="3"> Cuti Bersalin</option>
                                        <option value="4">Cuti Alasan Penting  </option>
                                        <option value="5">Cuti Sakit  </option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-info float-end">
                                   Simpan Perubahan
                                </button>
                              <div class="clearfix"></div>
                                    
                                    <br>
                              </form>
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
    

    <script src="<?php echo DIST_PATH;?>libs/litepicker/dist/litepicker.js?1685973381" defer></script>
    <script src="<?php echo DIST_PATH;?>libs/tom-select/dist/js/tom-select.base.min.js?1685973381" defer></script>


    <script>
        document.addEventListener("DOMContentLoaded", function () {
                new Litepicker({
                    element: document.getElementById('datepicker-icon-prepend'),
                    format:"DD-MM-YYYY",
                    buttonText: {
                        previousMonth: `<!-- Download SVG icon from http://tabler-icons.io/i/chevron-left -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg>`,
                        nextMonth: `<!-- Download SVG icon from http://tabler-icons.io/i/chevron-right -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg>`,
                    },
                            setup: (picker) => {

                                picker.on('show', () => {
                                let date = picker.getDate();
                              
                                });

                            }
                    })

        });

        document.addEventListener("DOMContentLoaded", function () {
                new Litepicker({
                    element: document.getElementById('datepicker-end'),
    
                    format:"DD-MM-YYYY",
                    buttonText: {
                        previousMonth: `<!-- Download SVG icon from http://tabler-icons.io/i/chevron-left -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg>`,
                        nextMonth: `<!-- Download SVG icon from http://tabler-icons.io/i/chevron-right -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg>`,
                    },
                            setup: (picker) => {

                                picker.on('show', () => {
                                let date = picker.getDate();
                              
                                });

                            }
                    })

        });


        $("#myInput").keydown(function() {
                  var keyword = $(this).val();
                  $("#list_pegawai").show();
                  $.ajax({
                      type: "POST",
                      url: "<?php echo base_url();?>cuti/search_pegawai",
                      data: "keyword=" + keyword,
                      success: function(return_data) {
                          $("#list_pegawai").html(return_data);
                      }
                  });
              });

            

   
  </script>
    
  </body>
</html>