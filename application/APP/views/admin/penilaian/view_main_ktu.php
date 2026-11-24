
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
                    $id_validator_session = $this->session->userdata('id_validator_session');
                    $id_validator = $this->session->userdata('id_user');
                    $usergroup = $this->session->userdata('usergroup');


                    $tahun     = $this->session->userdata('periode_tahun');
                    $bulan     = $this->session->userdata('periode_bulan');
                    $day = date('d');
                    $month = $bulan;
                    $year = $tahun;

                    $bulanNow = date('m');
                    $now = date('Y-m-d');


                    $tgl_dari = $year . '-' . $month . '-01';

                    if ($usergroup == 4) {
                    $id_validator_session = $id_validator;
                    }


                    if ($month < $bulanNow) {
                    $day = date('t', strtotime($tgl_dari));
                    // $tgl_sampai = $year.'-'.$month.'-'.$day;
                    }



                    $tgl_sampai = $year . '-' . $month . '-' . $day;
                    $arrayBulan = array_bulan();
                    $msg_update = $this->session->flashdata('update_msg');


                    if ($msg_update <> '') {
                    echo '
                    <div class="alert alert-success">
                    <span class="closebtn"  onclick="this.parentElement.style.display=\'none\';">&times;</span>  
                    <strong>Success!</strong> Data Penilaian Kinerja Berhasil di Upadate
                    </div>';
                    }
            ?>
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Penilaian Kinerja</h3>
                  </div>
                  <div class="card-body py-3">
                    <div class="d-flex">
                      <div class="text-secondary">
                        Filter Data
                        <div class="mx-2 d-inline-block">
                        <form method="post" name="search" action="<?php echo EKIN; ?>admin/penilaian_kinerja/change_date">

                            <select name="periode_bulan" class="form-control" style="width:180px; float:left; margin:0 10px 0 0">
                                <?php
                                for ($b = 0; $b < 13; $b++) {
                                    if ($bulan == $b) {
                                        $slc = 'selected="selected"';
                                    } else {
                                        $slc = '';
                                    }
                                    echo ' <option value="' . $b . '" ' . $slc . '>' . $arrayBulan[$b] . '</option>';
                                }
                                ?>
                            </select>
                            <select name="periode_tahun" class="form-control" style="width:120px; float:left;  margin-right:5px">
                                <?php
                                for ($c = 2019; $c < 2025; $c++) {
                                    if ($tahun == $c) {
                                        $sl = 'selected="selected"';
                                    } else {
                                        $sl = '';
                                    }
                                    echo ' <option value="' . $c . '" ' . $sl . '>' . $c . '</option>';
                                }
                                ?>
                            </select>

                            <?php
                            // print_array($validator);

                            if ($usergroup == 1) //272 id pegawai (bu Nur)
                            {
                            ?>
                                <select name="id_validator_session" class="form-control" style="width:300px; float:left;  margin-right:5px">
                                    <option value="0">Semua</option>
                                    <?php
                                    for ($i = 0; $i < count($validator); $i++) {

                                        $id_validator = $validator[$i]->id_validator;
                                        $nama_validator = $validator[$i]->nama;
                                        if ($id_validator == $id_validator_session) {
                                            $sl_val = 'selected="selected"';
                                        } else {
                                            $sl_val = '';
                                        }
                                        echo ' <option value="' . $id_validator . '" ' . $sl_val . '>' . $nama_validator . '</option>';
                                    }
                                    ?>
                                </select>

                            <?php } ?>
                            <button type="submit" class="btn btn-success">
                                Submit
                            </button>
                            </form>


                       


                        </div>
                        
                      </div>
                    </div>
                  </div>
                  
                  <div class="table-responsive p-4">
                  <a href="<?php echo base_url(); ?>admin/penilaian_kinerja/update_data_penilaian" class="btn btn-info float-end mb-2">
                            <i class="fa fa-refresh"></i> Update Data</a>
                            <div class="clearfix"></div>

                    <table class="table table-center text-nowrap " id="dataTable">
                       <thead>
                            <tr>
                                <th style="text-align:center">#</th>

                                <th>Nama</th>
                                <th style="text-align:center">Inputan Kinerja</th>
                                <th style="text-align:center">Disetujui </th>
                                <th style="text-align:center">Ditolak </th>
                                <th style="text-align:center">Persentase </th>
                                <th style="text-align:center">Perilaku</th>
                                <th style="text-align:center">Action</th>

                            </tr>
                        </thead>
                        <tbody class="list">
                            <?php


                            if (strlen($bulan) == 1) {
                                $bulan = '0' . $bulan;
                            }

                            $id_peg_kosong = '';
                            $periode = $tahun . '-' . $bulan;
                            $periode = date('Y-m', strtotime($periode));

                            #print_array($data_pegawai);

                            $no = 0;
                            for ($i = 0; $i < count($data_pegawai); $i++) {

                                $id_pegawai =    $data_pegawai[$i]->id_pegawai;
                                $id_pegawai_ekin =    $data_pegawai[$i]->id_pegawai_ekin;

                            
                                $nama =    $data_pegawai[$i]->nama;
                                $nip                = $data_pegawai[$i]->NIP;

                                $url_title_name = url_title($nama);
                                

                                $newName             = upperCase($nama);
                                $penilaian    = $this->Ekin_model->getrekap_penilaian_kinerja($id_pegawai_ekin, $periode);

                                #print_array($penilaian);
                                $totalinput   = $penilaian['total_input'];
                                $disetujui    = $penilaian['disetujui'];

                                if ($disetujui == 0) {
                                    $persentase = 0;
                                } else {
                                    $persentase = round(($disetujui / $totalinput) * 100);
                                }

                                $no = $i + 1;

                                if ($totalinput == 0) {
                                    $id_peg_kosong .= $id_pegawai . ',';
                                }



                            ?>
                                <tr>
                                    <td style="text-align:center"><?php echo ($no); ?></td>

                                    <td  style="text-align:left">
                                        <?php echo $newName; ?>
                                    </td>


                                    <td style="text-align:right"> <?php echo rupiah($totalinput); ?></td>
                                    <td style="text-align:right ">
                                        <span class="text-success">
                                            <?php echo rupiah($disetujui); ?>
                                        </span>
                                    </td>
                                    <td style="text-align:right ">
                                        <span class="text-danger">
                                            <?php echo rupiah($penilaian['ditolak']); ?>
                                        </span>
                                    </td>
                                    <td style="text-align:center; font-weight:bold">
                                        <?php echo $persentase; ?>%
                                    </td>
                                    <td style="text-align:right">
                                        <?php
                                        if ($penilaian['total_perilaku'] < 1) {
                                            echo $penilaian['total_perilaku'];
                                        } else {
                                            echo '<span style="color:green; font-weight:bold ">' . $penilaian['total_perilaku'] . '</span>';
                                        }

                                        ?>

                                    </td>

                                    <td style="text-align:right ">
                                        <a href="<?php echo PENILAIAN_KINERJA; ?>aktivitas/<?php echo $id_pegawai.'/'. $id_pegawai_ekin . '/' . $bulan . '/' . $tahun; ?>" class="btn btn-sm btn-info" style="color:#FFF">
                                            <i class="fa fa-check"></i> Validasi 
                                        </a>

                                
                                        <a href="<?php echo PENILAIAN_KINERJA; ?>perilaku/<?php echo  $id_pegawai.'/'.$id_pegawai_ekin. '/' . $bulan . '/' . $tahun;; ?>" class="btn  btn-sm btn-warning" style="color:#FFF">
                                            <i class="fa fa-pencil"></i> Nilai Perilaku 
                                        </a>

                                        <a href="<?php echo PENILAIAN_KINERJA; ?>print/<?php echo $id_pegawai.'/'. $id_pegawai_ekin . '/' . $bulan . '/' . $tahun; ?>" class="btn btn-sm" target="_blank">
                                            <i class="fa fa-check"></i> Cetak 
                                        </a>

                                    </td>


                                </tr>
                            <?php } ?>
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




         </script>

    
  </body>
</html>