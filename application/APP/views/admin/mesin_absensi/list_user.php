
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
                     Add New User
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
                    <h3 class="card-title">List User </h3>
                  </div>
                  <div class="card-body py-3">
                      <?php
                              $ip_address = $detail_mesin[0]->ip_address;
                              $serial_number = $detail_mesin[0]->serial_number;
                      
                              $msg_delete = $this->session->flashdata('msg_delete');
                              $msg_insert = $this->session->flashdata('msg_insert');

                              
                      
                              ?>



                 
                  </div>
                  <div class="table-responsive p-4">
                        <table>
                            <tr>
                                <td width="150">Puskesmas</td>
                                <td width="20">:</td>
                                <td><strong><?php echo $detail_mesin[0]->nama_mesin;?></strong></td>
                            </tr>
                            <tr>
                                <td>IP Address</td>
                                <td>:</td>
                                <td><strong><?php echo $detail_mesin[0]->ip_address;?></strong></td>
                            </tr>
                            <tr>
                                <td>Serial Number</td>
                                <td>:</td>
                                <td><strong><?php echo $detail_mesin[0]->serial_number;?></strong></td>
                            </tr>
                        </table>
                        <br>
                        <?php echo $msg_insert;?>

                        <a href="<?php echo base_url();?>mesin_absensi/index" class="btn btn-danger">Back</a>
                        <a href="<?php echo base_url();?>mesin_absensi/getDataPresensi/<?php echo $detail_mesin[0]->ip_address;?>" class="btn btn-warning float-right">Lihat Data Presensi</a>


                        <table id="dataTable" ellspacing="0" class="table table-absensi table-bordered table-sm">
                            <thead style="text-align: center">
                                <tr>
                                    <th>No</th>
                                    <th>PIN</th>
                                    <th>Nama</th>
                                    <th>Edit</th>

                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                        $no = 0;
                                        for ($i=0; $i < count($list_user) ; $i++) { 
                                            $pin = $list_user[$i]['pin'];
                                            $nama = $list_user[$i]['nama'];

                                            if($pin !== ''){
                                                $no = $no+1;
                                                echo '
                                                <tr>
                                                    <td style="text-align:center">'.$no.'</td>
                                                    <td style="text-align:center">'.$pin.'</td>
                                                    <td>
                                                    <a href="'.base_url().'admin/mesin_absensi/detail_user/'.$pin.'/'.$ip_address.'" class="text-info">
                                                     '.$nama.'
                                                    </a></td>
                                                    <td  style="text-align:center">
                                                    <a href="'.base_url().'admin/mesin_absensi/delete_user/'.$pin.'/'.$ip_address.'/'.$serial_number.'" class="btn btn-danger btn-sm" onClick="return confirm(\'Delete user ini?\');">
                                                     Delete User
                                                    </a>
                                                      </td>
                                                  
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
            <h5 class="modal-title">Add New User</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form method="post" action="<?php echo base_url(); ?>admin/mesin_absensi/insert_user/<?php echo $ip_address.'/'.$serial_number;?>">
              <div class="modal-body">
                
                    <label for="nama shift">PIN &nbsp;: </label> &nbsp;
                    <input type="text" name="pin" class="form-control" style="width: 150px;" required><br>

                    <br>
                    <label for="nama shift">Nama &nbsp;: </label> &nbsp;
                    <input type="text" name="nama" class="form-control" required><br><br>
              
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