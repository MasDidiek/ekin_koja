
<!doctype html>

<html lang="en">
  <head>
  <?php $this->load->view('admin/master/meta');?>
  <style>
    .alert-danger{
        background: #fdf1f1;
        color:#d73838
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
              
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Pengajuan Cuti</h3>
                  </div>
                  <div class="card-body py-3">
                  

                          <?php
                            $message = $this->session->flashdata('message_error');
                            $start_date = $this->session->userdata('start_date');
                            $end_date = $this->session->userdata('end_date');
                            $jns_cuti = $this->session->userdata('jns_cuti');
                            $jumlh_hari_cuti = $this->session->userdata('jumlah_hari_cuti');
                            $list_hari_cuti = $this->session->userdata('list_hari_cuti');

                            $nama_pengganti = $this->session->userdata('nama_pengganti');
                            $alasan_cuti = $this->session->userdata('alasan_cuti');
                            $tlp = $this->session->userdata('tlp');
                            $alamat = $this->session->userdata('alamat');

                            if($start_date == ''){
                                $start_date =  date('d-m-Y');
                                $end_date =  date('d-m-Y');
                            }


                            $id_pegawai    = $this->session->userdata('id_pegawai');
                            $detailPegawai = $this->Cuti_model->getDataEditPegawai($id_pegawai);
                            $sisa_cuti_2022 = $detailPegawai[0]->sisa_cuti_2022;
                            $sisa_cuti_2023 = $detailPegawai[0]->sisa_cuti_2023;
                            $piket_cuber     = $detailPegawai[0]->piket_cuber;

                            $total = $sisa_cuti_2022+$sisa_cuti_2023+$piket_cuber;

                            #print_array($this->session->userdata);
                            echo $message;


                            if($message != ''){
                               
                                $form_action   = 'cuti/check_date';
                                $btn_action1 = ' <button type="submit" class="btn btn-success float-right">Simpan perubahan</button></form>';
                                $btn_action2 = '';
                            }else{
                             
                               $form_action   = 'cuti/create_session_pengajuan_cuti';
                               $btn_action1 = '';
                               $btn_action2 = '<button type="submit" class="btn btn-success float-right">Selanjutnya</button>';
                            }
                          ?>
                          

                         
                       

                          <div class="row">
                              <div class="col-md-5">
                            
                              <form method="post" name="search" action="<?php echo base_url().$form_action; ?>">
                                    <table class="table table-borderless">
                                     <tr>
                                            <td>Tanggal Mulai <br>
                                            
                                                <div class="input-icon" style="width:140px; float:left; margin-right:5px">
                                                    
                                                    <span class="input-icon-addon"><!-- Download SVG icon from http://tabler-icons.io/i/calendar -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z"></path><path d="M16 3v4"></path><path d="M8 3v4"></path><path d="M4 11h16"></path><path d="M11 15h1"></path><path d="M12 15v3"></path></svg>
                                                    </span>
                                                    <input class="form-control" name="start_date" placeholder="Select a date" id="datepicker-icon-prepend" value="<?php echo $start_date;?>">
                                                </div>
                                            </td>
                                            <td>Tanggal Selesai <br>
                                                  <div class="input-icon" style="width:140px; float:left">
                              
                                                    <span class="input-icon-addon"><!-- Download SVG icon from http://tabler-icons.io/i/calendar -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z"></path><path d="M16 3v4"></path><path d="M8 3v4"></path><path d="M4 11h16"></path><path d="M11 15h1"></path><path d="M12 15v3"></path></svg>
                                                    </span>
                                                    <input class="form-control" name="end_date"  placeholder="Select a date" id="datepicker-end" value="<?php echo $end_date ;?>">
                                                </div>
                                          </td>
                                      </tr>
                                    
                                      <tr>
                                        <td>Jumlah Hari <br>
                                          <input type="text" name="jumlah_hari" value="<?php echo $jumlh_hari_cuti;?>" readonly class="form-control" style="width:100px"> </td>
                                          <td>Jenis Cuti <br>
                                       
                                              <select class="form-control" name="jns_cuti">
                                                          <option value="1">Cuti Tahunan</option>
                                                          <option value="2">Cuti Besar  </option>
                                                          <option value="3"> Cuti Bersalin</option>
                                                          <option value="4">Cuti Alasan Penting  </option>
                                                          <option value="5">Cuti Sakit  </option>
                                            </select>
                                          </td>
                                        </tr>
                                 
                                    </table>

                                  <?php echo   $btn_action1 ;?>


                              </div>
                              <div class="col-md-7">
                                 <div class="form-input">
                                      <label>Pilih Pengganti Selama Cuti  <span class="text-danger">*</span>:</label><br>
                                      
                                      <input type="text" id="myInput" name="nama_pengganti" value="<?php echo $nama_pengganti ;?>" placeholder="cari nama pegawai" class="form-control" required autocomplete="off">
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
                                      <?php echo   $btn_action2;?>
                                     
                                      <div class="clearfix"></div>
                               

                                 </div>
                          </div>
                          
                  </div>

                  <hr>


              
             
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