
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
                Pengajuan Cuti 
                </h2>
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
                    <h3 class="card-title">Data Pengajuan Cuti Pegawai</h3>
                  </div>
                  <div class="card-body py-3">
                      <?php

                      #print_array($this->session->userdata);

                        $jabatan   = $this->session->userdata('jabatan');
    
                        if($jabatan=='kasatpel_ukm'){
                            $atasan = 'Kasatpel UKM';
                        }else if($jabatan=='kasatpel_ukp'){
                          $atasan = 'Kasatpel UKP';
                        }else if($jabatan=='kapuskel'){
                          $atasan = 'Kapus. Kel';
                        }else{
                            //ktu
                            $atasan = 'Atasan';
                        }


                              $id_validator_session = $this->session->userdata('id_validator_session');
                              $id_validator = $this->session->userdata('id_user');
                              $usergroup = $this->session->userdata('usergroup');
                              $tahun     = $this->session->userdata('periode_tahun');
                              $bulan     = $this->session->userdata('periode_bulan');
                              $status_filter = $this->uri->segment(4);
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
                              $msg_update = $this->session->flashdata('success');

                              $periode = $tahun . '-' . $bulan;
                              $periode = date('Y-m', strtotime($periode));
                      
                              ?>



                    <div class="d-flex">
                      <div class="text-secondary">
                        Filter Data
                        <div class="mx-2">
                         <form method="post" name="search" action="<?php echo EKIN; ?>admin/cuti/change_date">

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

                              <button type="submit" class="btn btn-info">
                                  Submit
                              </button>
                              </form>
                        </div>

                      </div>
                      
                    </div>
                  </div>
                  <div class="table-responsive p-4">


                  <?php
            //echo  $status_pilih ;
                  ?>

                  <a href="<?php echo base_url();?>admin/cuti/pengajuan_cuti/all" class="btn btn-primary">Semua</a>
                  <a href="<?php echo base_url();?>admin/cuti/pengajuan_cuti/0" class="btn btn-outline-primary">Pending</a>
                  <a href="<?php echo base_url();?>admin/cuti/pengajuan_cuti/1" class="btn btn-outline-primary">Disetujui</a>
                  <a href="<?php echo base_url();?>admin/cuti/pengajuan_cuti/2" class="btn btn-outline-primary">Ditolak</a>
                 
<br><br>


                    <table class="table table-center  table-hover " id="dataTable">
                      <thead>
                        <tr>
                         
                          <th>No</th>
                          <th>Tanggal Pengajuan</th>
                          <th>Jenis Cuti</th>
                          <th>Nama</th>
                          <th>Tanggal Dari</th>
                          <th>Tanggal Sampai</th>    
                          <th>Hari Cuti</th>    
                          <th>Status</th>
                          <th width="400">Alasan</th>
                        </tr>
                      </thead>
                      <tbody>

                      <?php

                          #print_array($data_cuti);

                          for ($i=0; $i < count($data_cuti) ; $i++) { 
                            $alasan_cuti = $data_cuti[$i]->alasan_cuti;
                            $jns_cuti = $data_cuti[$i]->jns_cuti;
                            $alamat_cuti = $data_cuti[$i]->alamat_cuti;

                            $no_tlp = $data_cuti[$i]->no_tlp;
                            $nama = $data_cuti[$i]->nama;
                            $nip = $data_cuti[$i]->nip;
                            $tgl  = $data_cuti[$i]->tgl;
                            $tgl_dari = $data_cuti[$i]->tgl_dari;
                            $tgl_sampai = $data_cuti[$i]->tgl_sampai;
                            $hari_cuti = $data_cuti[$i]->hari_cuti;
                            


                            $cek_pengganti = $data_cuti[$i]->cek_pengganti;
                            $check_kapuskel = $data_cuti[$i]->check_kapuskel;
                            $check_ktu = $data_cuti[$i]->check_ktu;
                            $check_kapuskec = $data_cuti[$i]->check_kapuskec;
                            $jns_pegawai = $data_cuti[$i]->jns_pegawai;
                            $status = $data_cuti[$i]->status;
                            
                          
                            
                            $Day_start = date('D', strtotime($tgl_dari));
                            $Day_end   = date('D', strtotime($tgl_sampai));
                            
                            if($status==0){
                               if($cek_pengganti==0){
                                $status_cuti = '<span class="">Menunggu Approve Pengganti</span>';
                            }else{
                                if($check_kapuskel==0){
                                    
                                    if($jns_pegawai=='pns'){
                                        //klo PNS langsung di acc oleh KTU, cek status KTU
                                         if($check_ktu==0){
                                            $status_cuti = '<span class="badge bg-cyan-lt">Menunggu Approve KTU</span>';
                                        }else{
                                            if($check_kapuskec==0){
                                                $status_cuti = '<span class="badge bg-success-lt">Menunggu Approve Kapus Kec.</span>';
                                            }
                                        }
                                    }else{
                                         $status_cuti = '<span class="badge bg-warning-lt">Menunggu Approve '.$atasan.'</span>';
                                    }
                                    
                                   
                                }else{

                                    if($check_ktu==0){
                                        $status_cuti = '<span class="badge bg-cyan-lt"></span>';
                                    }else{
                                        if($check_kapuskec==0){
                                            $status_cuti = '<span class="badge bg-success-lt">Menunggu Approve Kapus Kec.</span>';
                                        }
                                    }
                                }
                            }
                              $flag_status = '<span class="badge bg-orange">Pending</span><br>'.$status_cuti ;

                            }else if($status==1){
                              
                                $flag_status = '<span class="badge bg-success">Disetujui</span>';
                            }else if($status==2){
                                $flag_status = '<span class="badge bg-red">Tolak</span>';
                            }else{
                                $flag_status = '<span class="badge bg-red">Batal</span>';
                            }

                                if ($jns_cuti == 1) {
                                    $cuti = '<span class="badge bg-cyan-lt">Tahunan</span>';
                                } else if ($jns_cuti == 2) {
                                    $cuti = '<span class="badge bg-cyan-lt">Sisa Cuti</span>';
                                } else if ($jns_cuti == 3) {
                                    $cuti = '<span class="badge bg-yellow-lt">Melahirkan</span>';
                                } else {
                                    $cuti = '<span class="badge bg-warning-lt">Alasan Penting</span>';
                                }

                                

                                echo '
                                  <tr onClick="goToDetail('.$data_cuti[$i]->id.');" style="cursor:pointer">
                                    <td>'.($i+1).'</td>
                                    <td><a href="'.base_url().'admin/cuti/detail_cuti/'.$data_cuti[$i]->id.'">'.format_view($tgl).'</a></td>
                                    <td style="text-align:center">'.$cuti.'</td>
                                    <td style="text-align:left">'.$nama.'</td>
                                    
                                    <td>'.format_view($tgl_dari).'</td>
                                    <td>'.format_view($tgl_sampai).'</td>
                                    <td>'.$hari_cuti.'</td>
                   
                                    <td>'.$flag_status.'</td>
                                    <td style="text-align:left">'.$alasan_cuti.'</td>
                                  </tr>
                                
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
    

    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>


 
                
    <script>
        //$('#dataTable').dataTable();

         $('#dataTable').dataTable( {
            lengthMenu: [
                [  20, -1 ],
                ['50', 'Show all' ]
            ]
            } );



            function goToDetail(id){
              window.location.href = "https://ekinerja-puskesmascilincing.jakarta.go.id/admin/cuti/detail_cuti/"+id;
            }


         </script>

    
  </body>
</html>