
<!doctype html>

<html lang="en">
  <head>
  <?php $this->load->view('admin/master/meta');?>
  <style>

.table-cuti{
    width:100%;
}
    .table-cuti td{
        border:1px solid #EEE;
        padding:5px 10px;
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
                 Pengajuan Cuti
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
                    <h3 class="card-title"> Detail Pengajuan Cuti</h3>

                     
                  </div>
                  <div class="card-body">
              

                      <?php
                              $id_validator_session = $this->session->userdata('id_validator_session');
                              $id_validator = $this->session->userdata('id_user');
                              $usergroup = $this->session->userdata('usergroup');
                              $message = $this->session->flashdata('message');
                            

                              $tgl       = $detail_cuti[0]->tgl;
                              $id_cuti       = $detail_cuti[0]->id;
                              $id_pegawai       = $detail_cuti[0]->id_pegawai;
                              $tgl_dari         = $detail_cuti[0]->tgl_dari;
                              $tgl_sampai       = $detail_cuti[0]->tgl_sampai;
                              $jumlah_hari_cuti = $detail_cuti[0]->hari_cuti;
                              $id_pengganti     = $detail_cuti[0]->id_pengganti;
                  
                  
                              $jns_cuti         = $detail_cuti[0]->jns_cuti;
                              $alasan_cuti         = $detail_cuti[0]->alasan_cuti;
                              $alamat_cuti         = $detail_cuti[0]->alamat_cuti;
                              $no_tlp         = $detail_cuti[0]->no_tlp;
                              $status         = $detail_cuti[0]->status;
                              $check_ktu   = $detail_cuti[0]->check_ktu;
                              $cek_pengganti   = $detail_cuti[0]->cek_pengganti;
                              $check_kapuskel = $detail_cuti[0]->check_kapuskel;
                              $check_kapuskec = $detail_cuti[0]->check_kapuskec;
                              $alasan_tolak = $detail_cuti[0]->alasan_tolak;
                              $tgl_cek = $detail_cuti[0]->tgl_cek; //tgl cek pengganti cuti


                             

                              $detail_pegawai = $this->Cuti_model->getPegawaiByID($id_pegawai);

                              $nama_pengaju   = $detail_pegawai[0]->nama;
                              $rumpun   = $detail_pegawai[0]->rumpun;
                              $id_puskesmas   = $detail_pegawai[0]->id_puskesmas;
                              $nip_pengaju    = $detail_pegawai[0]->nip;
                              $sisa_cuti_n    = $detail_pegawai[0]->sisa_cuti_2022;
                              $sisa_cuti_n1   = $detail_pegawai[0]->sisa_cuti_2023;
                              $jns_pegawai   = $detail_pegawai[0]->jns_pegawai;
                              $jabatan     = $detail_pegawai[0]->jabatan;
                              $piket_cuber  = $detail_pegawai[0]->piket_cuber;
                  


                                                
                                $detPengganti      = $this->Cuti_model->getPegawaiByID($id_pengganti);
                                $nama_pengganti   = $detPengganti[0]->nama;
                                $nip_pengganti    = $detPengganti[0]->nip;
                                $jabatanPengganti     = $detPengganti[0]->jabatan;


                                if ($jns_cuti == 1) {
                                    $cuti = 'Tahunan';
                                } else if ($jns_cuti == 2) {
                                    $cuti = 'Sisa Cuti';
                                } else if ($jns_cuti == 3) {
                                    $cuti = 'Melahirkan';
                                } else {
                                    $cuti = 'Alasan Penting';
                                }


                              $hariDari = getNamahari($tgl_dari);
                              $hariSampai = getNamahari($tgl_sampai);

                            if($cek_pengganti==0){
                                $status_cuti = '<span class="badge badge bg-yellow-lt">Belum Disetujui Pengganti</span>';
                                $tgl_approve_pengganti =  $status_cuti;
                            }else{

                                $tgl_approve_pengganti =  '<span class="badge badge bg-green-lt">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-checkbox" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M9 11l3 3l8 -8"></path>
                                    <path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9"></path>
                                    </svg>
                                    Disetujui</span> <br> &nbsp;&nbsp;'. format_full($tgl_cek); 
                               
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
                                        if($rumpun =='ukm'){
                                            $status_cuti = '<span class="badge badge bg-yellow-lt">Menunggu Approve Kasatpel UKM.</span>';
                                        }else if($rumpun =='ukp'){

                                            if($id_puskesmas==1){
                                                $status_cuti = '<span class="badge badge bg-yellow-lt">Menunggu Approve Kasatpel UKP.</span>';
                                            }else{
                                                $status_cuti = '<span class="badge badge bg-yellow-lt">Menunggu Approve Kapus Kel.</span>';
                                            }
                                           
                                        }else{
                                            $status_cuti = '<span class="badge badge bg-yellow-lt">Menunggu Approve KTU.</span>';
                                        }
                                         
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

                            
                              ?>


                            <h4>1. DATA PEGAWAI</h4>


                            <div class="row">
                                <div class="col-md-6">
                                        <table class="m-2 table-cuti">
                                            <tr>
                                                <td colspan="2" class="bg-azure-lt text-center">
                                                    <strong>Pegawai yang Mengajukan Cuti</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td width="200">Nama</td>
                                                <td><?php echo $nama_pengaju;?></td>
                                            </tr>
                                            <tr>
                                                <td>NIP</td>
                                                <td><?php echo $nip_pengaju;?></td>
                                            </tr>
                                            <tr>
                                                <td>Jabatan</td>
                                                <td><?php echo $jabatan;?></td>
                                            </tr>
                                            <tr>
                                                <td>Lokasi Kerja </td>
                                                <td>Puskesmas Kecamatan Cilincing</td>
                                            </tr>
                                            <tr>
                                                <td>Tanggal Pengajuan Cuti </td>
                                                <td><?php echo format_full($tgl);?></td>
                                            </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                        <table class="m-2 table-cuti">
                                            <tr>
                                                <td colspan="2" class="bg-azure-lt text-center">
                                                    <strong>Pegawai Pengganti Cuti</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td width="200">Nama</td>
                                                <td><?php echo $nama_pengganti;?></td>
                                            </tr>
                                            <tr>
                                                <td>NIP</td>
                                                <td><?php echo $nip_pengganti;?></td>
                                            </tr>
                                            <tr>
                                                <td>Jabatan</td>
                                                <td><?php echo $jabatanPengganti;?></td>
                                            </tr>
                                            <tr>
                                                <td>Lokasi Kerja </td>
                                                <td>Puskesmas Kecamatan Cilincing</td>
                                            </tr>
                                            <tr>
                                                <td> Approve Pengganti </td>
                                                <td>
                                                    <?php echo $tgl_approve_pengganti ;?>
                                                </td>
                                            </tr>
                                    </table>
                                </div>
                            </div>
                           



                            <br>
</span> 
                            <h4>2. JENIS CUTI :    &nbsp;  &nbsp; <span class="text-primary"><?php echo $cuti;?></span> 
                                </h4>
                             
                         
                            <br>

                            <h4>3. ALASAN  CUTI   : &nbsp;  &nbsp; <span class="text-primary"> <?php echo $alasan_cuti;?></h4></span> 
                           


                             <br>  <br>
                            <h4>4. LAMANYA CUTI</h4>
                            <table  class="m-2 table-cuti">
                                <tr>
                                    <td width="300">Jumlah Hari</td>
                                    <td> <?php echo  $jumlah_hari_cuti ;?> hari</td>
                                </tr>
                                <tr>
                                    <td width="150">Tanggal Mulai</td>
                                    <td> <?php echo  $hariDari ;?>, <?php echo  format_view($tgl_dari) ;?> </td>
                                </tr>
                                <tr>
                                    <td width="150">Tanggal Selesai</td>
                                    <td><?php echo  $hariSampai ;?>,  <?php echo  format_view($tgl_sampai) ;?></td>
                                </tr>
                            </table>

                            <br> 



                            <h5>Tanggal Cuti : </h5>
                            <?php
                                for ($i=0; $i < count($detail_hari_cuti); $i++) { 
                                    
                                    $tgl_cuti = $detail_hari_cuti[$i]->tanggal;

                                    echo ' &nbsp; - &nbsp;  '.format_hari($tgl_cuti).',  '.format_full($tgl_cuti).'<br> ';
                                }
                              
                            ?>
                            
                            <br>
                         
                        
                       

                        
             

                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="modal modal-blur fade" id="modal-report" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-sm" role="document">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Approval Cuti</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post" action="<?php echo base_url(); ?>admin/cuti/approval_cuti_ktu/<?php echo $id_cuti;?>">
                    <div class="modal-body">
                        <div class="mb-3">
                            <div id="confirm_cuti"></div>
                            <input type="hidden" name="status" value="" id="status_approve">
                            <center>                                 
                                  <button type="submit" class="btn btn-confirm-cuti btn-success">Iya</button>
                            </center> 
                            
                        </div>
                    
                    </div>
                    <div class="modal-footer">
                        <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                        Cancel
                        </a>
                        
                    </div>

                </form>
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
    <script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


    
  </body>
</html>