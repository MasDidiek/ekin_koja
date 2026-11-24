
<!doctype html>

<html lang="en">
  <head>
  <?php $this->load->view('admin/master/meta');?>
  <style>
    table tr td{
      padding:10px;
        color:#333
    }

  

  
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
                    <h3 class="card-title">Detail Pengajuan Cuti</h3>
                  </div>
                  
                  <div class="card-body py-3">

                  <a href="<?php echo base_url();?>cuti/edit_cuti_pns/<?php echo $data_cuti[0]->id;?>" class="btn btn-primary float-end">
                  
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-edit" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
   <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
   <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"></path>
   <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"></path>
   <path d="M16 5l3 3"></path>
</svg>
                      Ubah Cuti
                    </a>
                    <br>
                  

                    <div class="">

                  

                      <?php
                    

                          $jns_pegawai = $detail_pegawai_cuti[0]->jns_pegawai;
                          $id_cuti =$data_cuti[0]->id;
                          $tgl =$data_cuti[0]->tgl;
                          $tgl_dari =$data_cuti[0]->tgl_dari;
                          $tgl_sampai =$data_cuti[0]->tgl_sampai;
                          $id_pegganti =$data_cuti[0]->id_pengganti;
                          $status =$data_cuti[0]->status;
                          $hari_cuti =$data_cuti[0]->hari_cuti;

                          $alasan_cuti =$data_cuti[0]->alasan_cuti;
                          $jns_cuti =$data_cuti[0]->jns_cuti;
                          $alamat_cuti =$data_cuti[0]->alamat_cuti;
                          $no_tlp =$data_cuti[0]->no_tlp;


                          $cek_pengganti =$data_cuti[0]->cek_pengganti;
                          $check_kapuskel =$data_cuti[0]->check_kapuskel;
                          $check_ktu =$data_cuti[0]->check_ktu;
                          $check_kapuskec =$data_cuti[0]->check_kapuskec;

                          $nama_pengganti =$data_cuti[0]->nama_pengganti;
                          $nip_pengganti =$data_cuti[0]->nip_pengganti;
                          
                          
                          $Day_start = date('D', strtotime($tgl_dari));
                          $Day_end   = date('D', strtotime($tgl_sampai));

                          if($cek_pengganti==0){
                              $status_cuti = '<span class="badge bg-yellow">Menunggu Approve Pengganti</span>';
                          }else{
                              if($check_kapuskel==0){
                                  
                                  if($jns_pegawai=='pns'){
                                      //klo PNS langsung di acc oleh KTU, cek status KTU
                                      if($check_ktu==0){
                                          $status_cuti = '<span class="badge bg-azure">Menunggu Approve KTU</span>';
                                      }else{
                                          if($check_kapuskec==0){
                                              $status_cuti = '<span class="badge bg-cyan">Menunggu Approve Kapus Kec.</span>';
                                          }
                                      }
                                  }else{
                                      $status_cuti = '<span class="badge bg-primary">Menunggu Approve Kapus Kel.</span>';
                                  }
                                  
                                  
                              }else{

                                  if($check_ktu==0){
                                      $status_cuti = '<span class="badge bg-azure">Menunggu Approve KTU</span>';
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
                          
                      ?>


                      <table class="table-cuti">
                          <tr>
                              <td class="text-muted text-right">Tanggal Pengajuan</td>
                              <td><strong><?php echo format_full($tgl);?></strong></td>
                          </tr>
                          <tr>
                              <td class="text-muted text-right">Jenis Cuti</td>
                              <td><strong>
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
                                  </strong>
                              </td>
                          </tr>
                          <tr>
                              <td class="text-muted text-right">Tanggal Cuti</td>
                              <td>
                                  Tanggal Mulai : <strong><?php echo format_full($tgl_dari);?> </strong><br>
                                  Tanggal Akhir : <strong><?php echo format_full($tgl_sampai);?> </strong>
                              </td>
                          </tr>
                          
                          <tr>
                              <td class="text-muted text-right">Lama Cuti</td>
                              <td><strong><?php echo  $hari_cuti;?> hari </strong></td>
                          </tr>
                          <tr>
                              <td class="text-muted text-right">Alasan Cuti</td>
                              <td><strong><?php echo  $alasan_cuti;?> </strong></td>
                          </tr>
                          <tr>
                              <td class="text-muted text-right">Alamat Selama Cuti</td>
                              <td><strong><?php echo  $alamat_cuti;?> </strong></td>
                          </tr>

                          <tr>
                              <td class="text-muted text-right">No Telp</td>
                              <td><strong><?php echo  $no_tlp;?> </strong></td>
                          </tr>
                          <tr>
                              <td class="text-muted text-right">Pengganti Selama Cuti</td>
                              <td>
                              <strong class="badge badge-light-primary" style="font-size:16px;"><?php echo  $nama_pengganti;?> -  <?php echo  $nip_pengganti;?></strong>

                              </td>
                          </tr>

                          <tr>
                              <td class="text-muted text-right">Status Pengajuan Cuti</td>
                              <td><strong><?php echo  $status_cuti;?> </strong></td>
                          </tr>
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