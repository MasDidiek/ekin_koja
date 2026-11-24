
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
        background: #f3fdf4;
        color:#17691f
    }
    .font-sm{
        font-size:12px;
    }
  </style>
  </head>
  <body >

    <script src="<?php echo DIST_PATH;?>js/demo.min.js?1685973381"></script>
    <div class="page">
      <!-- Sidebar -->
      <?php $this->load->view('admin/master/aside');?>
      <!-- Navbar -->
     
      
      <?php
                            $message_success = $this->session->flashdata('message_success');
                            $message = $this->session->flashdata('message');
                            $start_date = $this->session->userdata('start_date');
                            $end_date = $this->session->userdata('end_date');
                            $jns_cuti = $this->session->userdata('jns_cuti');

                            if($start_date == ''){
                                $start_date =  date('d-m-Y');
                                $end_date =  date('d-m-Y');
                            }



                    ?>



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
             

              <?php echo $message ;?>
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
                    <h3 class="card-title">Dashboard</h3>
                  </div>
                  
                  <div class="card-body py-3">

                  <a href="#" class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#modal-report">
                  
                    <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                   Buat Pengajuan Cuti
                    </a>
                    <br>
                  

                    <div class="">

                              
                            
                      <h4>Riwayat Pengajuan Cuti</h4>

                                <table class="table font-sm table-hover">
                                    <thead>
                                        <tr>
                                            <th class="text-center">No</th>
                                            <th class="text-center">Tanggal Pengajuan</th>
                                            <th class="text-center">Lama Cuti</th>
                                            <th class="text-center">Tgl Dari</th>
                                            <th class="text-center">Tgl Sampai</th>
                                            <th>Alasan Cuti</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                <?php
                                        
                                        #print_array($my_cuti);
                                        echo $message_success;

                                        $id_pegawai   = $this->session->userdata('id_pegawai');
                                        $jns_pegawai = $detailPegawai[0]->jns_pegawai;
                                        for($a =0; $a < count($my_cuti); $a++) {
                                            
                                            $id_cuti = $my_cuti[$a]->id;
                                            $tgl = $my_cuti[$a]->tgl;
                                            $tgl_dari = $my_cuti[$a]->tgl_dari;
                                            $tgl_sampai = $my_cuti[$a]->tgl_sampai;
                                            $id_pegganti = $my_cuti[$a]->id_pengganti;
                                            $status = $my_cuti[$a]->status;
                                            $hari_cuti = $my_cuti[$a]->hari_cuti;

                                            $alasan_cuti = $my_cuti[$a]->alasan_cuti;
                                            $jns_cuti = $my_cuti[$a]->jns_cuti;
                                            $alamat_cuti = $my_cuti[$a]->alamat_cuti;
                                            $no_tlp = $my_cuti[$a]->no_tlp;


                                            $cek_pengganti = $my_cuti[$a]->cek_pengganti;
                                            $check_kapuskel = $my_cuti[$a]->check_kapuskel;
                                            $check_ktu = $my_cuti[$a]->check_ktu;
                                            $check_kapuskec = $my_cuti[$a]->check_kapuskec;
                                            
                                            
                                            $Day_start = date('D', strtotime($tgl_dari));
                                            $Day_end   = date('D', strtotime($tgl_sampai));

                                            if($cek_pengganti==0){
                                                $status_cuti = '<span class="badge badge-pending">Menunggu Approve Pengganti</span>';
                                            }else{
                                                if($check_kapuskel==0){
                                                    
                                                    if($jns_pegawai=='pns'){
                                                        //klo PNS langsung di acc oleh KTU, cek status KTU
                                                         if($check_ktu==0){
                                                            $status_cuti = '<span class="badge badge-pending">Menunggu Approve KTU</span>';
                                                        }else{
                                                            if($check_kapuskec==0){
                                                                $status_cuti = '<span class="badge badge-pending">Menunggu Approve Kapus Kec.</span>';
                                                            }
                                                        }
                                                    }else{
                                                         $status_cuti = '<span class="badge badge-pending">Menunggu Approve Kapus Kel.</span>';
                                                    }
                                                    
                                                   
                                                }else{
        
                                                    if($check_ktu==0){
                                                        $status_cuti = '<span class="badge badge-pending">Menunggu Approve KTU</span>';
                                                    }else{
                                                        if($check_kapuskec==0){
                                                            $status_cuti = '<span class="badge bg-cyan">Menunggu Approve Kapus Kec.</span>';
                                                        }
                                                    }
                                                }
                                            }


                                            if($status==1){
                                                $status_cuti = '<span class="badge bg-success">Disetujui</span>';
                                            }

                                            
                                            if($status==2){
                                                $status_cuti = '<span class="badge bg-orange">Ditolak</span>';
                                            }

                                            
                                            if($status==3){
                                                $status_cuti = '<span class="badge bg-red">Dibatalkan</span>';
                                            }
                                            
                                                
                                            if($status==4){
                                                $status_cuti = '<span class="badge bg-yellow">Ditangguhkan</span>';
                                            }
                                            

                                            echo '
                                                <tr ondblclick = "goToDetail('.$id_cuti.')">
                                                    <td class="text-center"></td>
                                                    <td class="text-center">'.format_view($tgl).'</td>
                                                    <td class="text-center">'.$hari_cuti.' hari</td>
                                                    <td class="text-center">'. format_view($tgl_dari).'</td>
                                                    <td class="text-center">'. format_view($tgl_sampai).'</td>
                                                    <td>'.$alasan_cuti.'</td>
                                                    <td>'.$status_cuti.'</td>
                                                    <td> ';
                                                      if($status==0){
                                                        echo '   <a href="#" class="btn btn-sm btn-azure">Ubah</a>
                                                         <button type="button" value="'.$id_cuti.'" class="btn btn-sm btn-danger cancel_cuti" data-bs-toggle="modal" data-bs-target="#modal-danger">Batalkan</button>';
                                                      }else{
                                                        echo '   <a href="#" class="btn btn-sm disabled">Ubah</a>
                                                        <button type="button" class="btn btn-sm disabled">Batalkan</button>';
                                                      }

                                                       
                                                    
                                                   echo' </td>
                                                </tr>
                                            ';

                                        
                                        
                                        } ?>
                                    
                                    </table>
                      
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



    <div class="modal modal-blur fade" id="modal-danger" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="modal-status bg-danger"></div>
          <div class="modal-body text-center py-4">
            <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10.24 3.957l-8.422 14.06a1.989 1.989 0 0 0 1.7 2.983h16.845a1.989 1.989 0 0 0 1.7 -2.983l-8.423 -14.06a1.989 1.989 0 0 0 -3.4 0z" /><path d="M12 9v4" /><path d="M12 17h.01" /></svg>
            <h3>Are you sure?</h3>
            <div class="text-secondary">Apakah Anda ingin membatalkan cuti ini?</div>
          </div>
          <div class="modal-footer">
            <div class="w-100">
              <div class="row">
                <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                    Cancel
                  </a></div>
                <div class="col">
                    <div class="link"></div>
                
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>


    


    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <!-- Tabler Core -->
    <script src="<?php echo DIST_PATH;?>js/tabler.min.js?1685973381" defer></script>
    


    
  </body>
</html>