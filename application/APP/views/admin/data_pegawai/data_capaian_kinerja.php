
<!doctype html>

<html lang="en">
  <head>
  <?php $this->load->view('admin/master/meta');?>
  <style>
    .form_edit_cuti_1, .form_edit_cuti_2, .form_edit_cuti_3{
      display: none;
    }

    .input_cuti{
      width:50px;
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
                 Data Pegawai
                </h2>
              </div>
        
            </div>
          </div>
        </div>
        <!-- Page body -->
        <div class="page-body">
          <div class="container-fluid">
            <div class="row row-deck row-cards">
              
            <?php

                $id_pegawai = $detail_pegawai[0]->id_pegawai_gaji;
                $nama       = $detail_pegawai[0]->nama;
                $NIP        = $detail_pegawai[0]->NIP;
                $data_cuti           = $this->Cuti_model->getDetailPegawaiByNIP($NIP);
                $id_pegawai_cuti =  $data_cuti[0]->id_pegawai;
            


                print_array($data_rekap);
                    
   
            ?>


              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Data Cuti Pegawai </h3>
                  </div>
               
                  <div class="table-responsive p-4">

             
                    <div class="clearfix"></div>

                
                      <div class="row">
                            <div class="col-md-12">

                          <?php $this->load->view('admin/data_pegawai/menu_tab');?>
                       
                                <div class="card mb-4">
                                  <h2 class="card-header"><?php echo  $nama;?> <br>
                                  <?php echo $NIP;?> 
                                  </h2>
                                </div>

                          <div>

                      
                            
                                    <div class="col-md-12 mt-4">
                                      <h4>Riwayat Cuti</h4>
                                      <table class="table  table-hover mt-2">
                                          <thead>
                                            <tr>
                                              
                                                <th class="text-center">Tanggal Pengajuan</th>
                                                <th class="text-center">Lama Cuti</th>
                                                <th class="text-center">Tgl Dari</th>
                                                <th class="text-center">Tgl Sampai</th>
                                                <th>Alasan Cuti</th>
                                                <th>Status Cuti</th>
                                              
                                            </tr>
                                        </thead>
                                        <tbody>

                                           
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
    

    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>

  </body>
</html>