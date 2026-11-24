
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
                Mesin Absensi
                </h2>
              </div>
              <!-- Page title actions -->
              <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                  
                  <a href="#" class="btn btn-primary d-none d-sm-inline-block" data-bs-toggle="modal" data-bs-target="#modal-report">
                    <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                    Add New Mesin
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
                    <h3 class="card-title">List Mesin Absensi</h3>
                  </div>
                  <div class="card-body py-3">
                      <?php
                              $id_validator_session = $this->session->userdata('id_validator_session');
                              $id_validator = $this->session->userdata('id_user');
                              $message = $this->session->flashdata('message');
                              
                      
                              ?>



                 
                  </div>
                  <div class="table-responsive p-4">


                  <table class="table table-center text-nowrap " id="dataTable">
                            <thead style="text-align: center">
                                <tr>
                                    <th>Serial Number</th>
                                    <th>IP  Address</th>
                                    <th>Puskesmas</th>
                                    <th>Status</th>
                                    <th>Action </th>

                                </tr>
                            </thead>

                            <tbody>
                                <?php

                                // print_array($getDataCutiPegawai);

                                for ($i = 0; $i < count($mesin_absensi); $i++) {
                                    $serial_number = $mesin_absensi[$i]->serial_number;
                                    $nama_mesin = $mesin_absensi[$i]->nama_mesin;
                                    $ip_address = $mesin_absensi[$i]->ip_address;
                                    $cekStatusOnlineMesin = $mesin_absensi[$i]->status;

                                    #$cekStatusOnlineMesin = $this->Sinkron_model->cekKoneksi($ip_address);
                                    if($cekStatusOnlineMesin==1){
                                        $statusMesin = '<span class="badge badge-outline text-lime">Online</span>';
                                    }else{
                                        $statusMesin = '<span class="badge badge-outline text-orange">Offline</span>';
                                    }


                                    echo '
                                        <tr>
                                                <td style="text-align:center">' . $serial_number . '</td>
                                                <td style="text-align:center">
                                                <a href="'.base_url().'admin/mesin_absensi/list_user/'.$serial_number.'" class="text-info">' . $ip_address . '</a></td>
                                                <td style="text-align:left"> <a href="'.base_url().'admin/mesin_absensi/list_user/'.$serial_number.'" class="text-info">' . $nama_mesin . '</a></td>
                                                <td style="text-align:center">'.$statusMesin.'
                                                <a href="' . base_url() . 'admin/mesin_absensi/refresh_mesin/' . $ip_address . '" class="btn btn-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-refresh" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4"></path>
                                                <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4"></path>
                                             </svg>
                                                </a>
                                                </td>
                                                <td  style="text-align:center">
                                                 <button type="button"  data-bs-toggle="modal" data-bs-target="#modal-report" value="' . $serial_number . '" class="btn btn-sm btn-info edit-mesin">Edit</button>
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
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Add Mesin Absensi</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form method="post" action="<?php echo base_url(); ?>admin/mesin_absensi/insertUpdateMesin">
              <div class="modal-body">
                <div class="mb-3">
                      <label>Serial Number</label>
                      <input type="text" class="form-control" name="sn">
                     
                </div>
                <div class="mb-3">
                      <label>IP Address</label>
                      <input type="text" class="form-control" name="ip_address">
                     
                </div>
                <div class="mb-3">
                      <label>Nama Mesin</label>
                      <input type="text" class="form-control" name="nama_mesin">
                     
                </div>
              
              </div>
              <div class="modal-footer">
                <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                  Cancel
                </a>
                <button class="btn btn-primary" class="btn btn-primary ms-auto">
                  <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                  Simpan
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

    <script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
 
                
    <script>
        //$('#dataTable').dataTable();

        
        <?php
                  if($message !=''){
                      
                      echo "toastr.success('".$message."');  ";
                  }
          ?>


         $('#dataTable').dataTable( {
            lengthMenu: [
                [  50, -1 ],
                ['50', 'Show all' ]
            ]
            } );


            $(".edit-mesin").click(function(){

                var serial_no = $(this).val();

                $(".modal-title").html('Edit Mesin Absensi');

                $.ajax({
                        
                        type:"POST",
                            dataType:"html",
                            url:"<?php echo base_url();?>admin/mesin_absensi/edit_mesin",
                            data:"serial_no="+serial_no,
                            success:function(msg){
                                 $(".modal-body").html(msg);
                          }
                        
                    });

            });



         </script>

    
  </body>
</html>