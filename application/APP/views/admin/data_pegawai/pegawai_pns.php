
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
                 Data Pegawai
                </h2>
              </div>
              <!-- Page title actions -->
              <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                  <span class="d-none d-sm-inline">
                    <a href="<?php echo base_url();?>admin/data_pegawai/index" class="btn btn-warning">
                      Pegawai NON PNS
                    </a>
                    <a href="<?php echo base_url();?>admin/data_pegawai/pegawai_pns" class="btn btn-azure">
                      Pegawai PNS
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
                    $id_validator_session = $this->session->userdata('id_validator_session');
                    $id_validator = $this->session->userdata('id_user');
                    $usergroup = $this->session->userdata('usergroup');
                    $filter_by = $this->session->userdata('filter_by');

                    $msg_update = $this->session->flashdata('msg_update');
            ?>
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Data list Pegawai</h3>
                  </div>
               
                  <div class="table-responsive p-4">
                    FILTER DATA 
                    <select name="filter_pegawai" class="form-control" id="filter_pegawai" style="width:200px;">
                        <option value="0">Semua</option>
                        <option value="1">Aktif</option>
                        <option value="2">Non Aktif</option>
                        <option value="3">Cuti Melahirkan</option>
                    </select>

                    <div class="loading" style="display:none"> <img src="<?php echo base_url();?>assets/images/loading-sm.gif" width="50"> Loading...</div>

                    <br><br>
   

                    <?php echo  $msg_update;?>

                    <table class="table text-nowrap " id="dataTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>PP</th>
                                <th>NIP</th>
                                <th>NRK</th>
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th>Sisa Cuti thn 2022</th>
                                <th>Sisa Cuti thn 2023</th>
                                <th>Action</th>
                                
                            </tr>
                        </thead>
                        <tbody class="list">
                            <?php

                            #print_array($data_pegawai);
                            for ($i = 0; $i < count($data_pegawai); $i++) {
                                # code...
                                $id_pegawai   = $data_pegawai[$i]->id_pegawai;
                                $nama         = $data_pegawai[$i]->nama;
                                $nip       = $data_pegawai[$i]->nip;
                                $nrk       = $data_pegawai[$i]->nrk;
                                $jabatan     = $data_pegawai[$i]->jabatan;
                                $sisa_cuti_2022       = $data_pegawai[$i]->sisa_cuti_2022;
                                $sisa_cuti_2023       = $data_pegawai[$i]->sisa_cuti_2023;
                                $puskesmas     = '';
                              
                                $validator = $this->Ekin_model->getNameValidator($id_validator);
                                $shift         = '';

                        

                                $photo_pegawai = $this->Pegawai_model->getPhotoPegawai($nip);

                           

                                #nerja-puskesmascilincing.jakarta.go.id/uploads/photo_profile/10202719911119201604146.jpg


                                if ($photo_pegawai <> '') {
                                    $photo_profile =  base_url() . 'uploads/photo_profile/' . $photo_pegawai . '"';
                                } else {
                                    $photo_profile = base_url() . 'uploads/photo/dummy.jpg" width="50"';
                                }


                              
                                if ($shift == 0) {
                                    $checkOn = '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-x" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M18 6l-12 12"></path>
                                    <path d="M6 6l12 12"></path>
                                 </svg>';
                                } else {
                                    $checkOn = '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-square-rounded-check" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M9 12l2 2l4 -4"></path>
                                                <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z"></path>
                                            </svg>';
                                }



                                echo '
                                    <tr>
                                        <td style="text-align:center">' . ($i + 1) . '</td>
                                        <td>  <img src="'.$photo_profile.'" alt="user-avatar" class="avatar" height="50" width="50" /></td>
                                       
                                        <td> ' . $nip . '</td>
                                        <td> ' . $nrk . '</td>


                                        <td style="text-align:left">
                                            <a href="' . base_url() . 'admin/data_pegawai/data_cuti_pns/' .  $id_pegawai .'"  class="text-info">
                                            ' . $nama . '
                                            </a>

                                        </td>

                                        <td> ' . $jabatan . '</td>
                                     
                                        <td align="center"> ' . $sisa_cuti_2022 . ' </td>
                                        <td align="center"> ' . $sisa_cuti_2023. ' </td>
                                        <td align="center"> 
                                         <a href="'.base_url().'admin/data_pegawai/reset_password/pns/' . $nip . '">Reset password</a>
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


            $("#filter_pegawai").change(function(){
                       var id = $(this).val();

                       $.ajax({
                           type:"POST",
                           dataType:"html",
                           url:"<?php echo base_url();?>admin/data_pegawai/create_session_filter_pegawai",
                           data:"filter_by="+id,
                           success:function(msg){
                            location.reload();
                                
                           }
                           
                       });
                       
                   });
     

            


         </script>

    
  </body>
</html>