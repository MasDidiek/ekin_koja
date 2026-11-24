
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

    .status-cencel{
        background-color: #ec3e4d;
        color: #FFF;
        padding: 10px;border-radius: 5px;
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

                                $arrJnsCuti = array('Cuti Tahunan', 'Cuti Besar', 'Cuti Bersalin', 'Cuti Alasan Penting', 'Cuti Sakit ');
                                $checkCutiTahunan = '';
                                $checkCutiBersalin = '';
                                $checkCutiBesar = '';
                                $checkCutiSakit = '';
                                $checkCutiAlasanPenting = '';

                                if ($jns_cuti == 1) {
                                    $cuti = 'Tahunan';
                                    $checkCutiTahunan = 'checked';
                                } else if ($jns_cuti == 2) {
                                    $cuti = 'Besar';
                                    $checkCutiBesar= 'checked';
                                } else if ($jns_cuti == 3) {
                                    $cuti = 'Melahirkan';
                                    $checkCutiBersalin = 'checked';
                                } else if ($jns_cuti == 4) {
                                    $cuti = ' Alasan Penting';
                                    $checkCutiAlasanPenting = 'checked';
                                } else {
                                    $cuti = 'Alasan Sakit';
                                    $checkCutiSakit = 'checked';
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

                            

                            
                                    if($status==0){
                                        $flag_status = '<span class="badge bg-orange">Pending</span>&nbsp; '.$status_cuti ;
                                    }else if($status==1){
                                        $flag_status = '<span class="badge bg-cyan">Disetujui</span>';
                                    }else if($status==2){
                                        $flag_status = '<span class="badge bg-red">Tolak</span>';
                                    }else{
                                        $flag_status = '<span class="badge bg-red">Batal</span>';
                                    }
                            
                              ?>



                            <h4>1. DATA PEGAWAI</h4>

                            <?php

                                    if($status== 3){

                                        echo ' <div class="status-cencel">
                                        <strong>Warning!!</strong> Cuti ini telah dibatalkan 
                                    </div>';
                                    }
                            ?>
                           

                            <span class="dropdown float-end">
                              <button class="btn dropdown-toggle align-text-top" data-bs-boundary="viewport" data-bs-toggle="dropdown" aria-expanded="false">Actions</button>
                              <div class="dropdown-menu dropdown-menu-end" style="">
                            

                                <a href="<?php echo base_url();?>admin/cuti/print_cuti/<?php echo $id_cuti ;?>"  class="dropdown-item">
                                <img src="<?php echo base_url();?>new_assets/icon/printer.png" width="20"> &nbsp;
                                Cetak  Cuti</a>
                                <a href="<?php echo base_url();?>admin/cuti/ubah_cuti/<?php echo $id_cuti ;?>" class="dropdown-item">
                                <img src="<?php echo base_url();?>new_assets/icon/pencil.png" width="20"> &nbsp; Ubah Cuti</a>
                                <a href="<?php echo base_url();?>admin/cuti/detail_hari_cuti/<?php echo $id_cuti ;?>"  class="dropdown-item">
                                <img src="<?php echo base_url();?>new_assets/icon/calendar-event.png" width="20"> &nbsp; Hari Cuti</a>
                                <a href="<?php echo base_url();?>admin/cuti/pembatalan_cuti/<?php echo $id_cuti ;?>" class="dropdown-item text-danger" onclick="return confirm('apakah anda ingin membatalkan cuti?');">
                                <img src="<?php echo base_url();?>new_assets/icon/browser-x.png" width="20"> &nbsp; Pembatalan Cuti</a>

                               
                              </div>
                            </span>


                            
                            <div class="clearfix"></div>

                          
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

                            <h4>2. JENIS CUTI</h4>
                              <div class="form-selectgroup-boxes row mb-3">
                                        <div class="col-lg-3">
                                            <label class="form-selectgroup-item">
                                            <input type="checkbox" name="report-type" value="1" class="form-selectgroup-input" disabled="" <?php echo $checkCutiTahunan;?>>
                                            <span class="form-selectgroup-label d-flex align-items-center p-2">
                                                <span class="me-3">
                                                <span class="form-selectgroup-check"></span>
                                                </span>
                                                <span class="form-selectgroup-label-content">
                                                <span class="form-selectgroup-title strong mb-1">Cuti Tahunan</span>
                                            
                                                </span>
                                            </span>
                                            </label>
                                        </div>
                                        <div class="col-lg-3">
                                            <label class="form-selectgroup-item">
                                            <input type="checkbox" name="report-type" value="1" class="form-selectgroup-input"  disabled="" <?php echo $checkCutiBersalin;?>>
                                            <span class="form-selectgroup-label d-flex align-items-center p-2">
                                                <span class="me-3">
                                                <span class="form-selectgroup-check"></span>
                                                </span>
                                                <span class="form-selectgroup-label-content">
                                                <span class="form-selectgroup-title strong mb-1">Cuti Bersalin</span>
                                                
                                                </span>
                                            </span>
                                            </label>
                                        </div>
                                        <div class="col-lg-3">
                                            <label class="form-selectgroup-item">
                                            <input type="checkbox" name="report-type" value="1" class="form-selectgroup-input"  disabled="" <?php echo $checkCutiBesar;?>>
                                            <span class="form-selectgroup-label d-flex align-items-center p-2">
                                                <span class="me-3">
                                                <span class="form-selectgroup-check"></span>
                                                </span>
                                                <span class="form-selectgroup-label-content">
                                                <span class="form-selectgroup-title strong mb-1">Cuti Besar</span>
                                                
                                                </span>
                                            </span>
                                            </label>
                                        </div>
                                        <div class="col-lg-3">
                                            <label class="form-selectgroup-item">
                                            <input type="checkbox" name="report-type" value="1" class="form-selectgroup-input"  disabled="" <?php echo $checkCutiSakit;?>>
                                            <span class="form-selectgroup-label d-flex align-items-center p-2">
                                                <span class="me-3">
                                                <span class="form-selectgroup-check"></span>
                                                </span>
                                                <span class="form-selectgroup-label-content">
                                                <span class="form-selectgroup-title strong mb-1">Cuti Sakit</span>
                                                
                                                </span>
                                            </span>
                                            </label>
                                        </div>

                                </div>

                                
                            <br>

                            <h4>3. ALASAN  CUTI</h4>
                             &nbsp;  &nbsp;  <?php echo $alasan_cuti;?>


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
                            <h4>5. SISA CUTI</h4>

                                <table  class="m-2 table-cuti">
                                <tr>
                                    <td width="300">Sisa Cuti Tahun Lalu (2022)</td>
                                    <td> <?php echo  $sisa_cuti_n ;?> hari</td>

                                    <td width="300">Sisa Piket Cuti Bersama </td>
                                    <td> <?php echo  $piket_cuber ;?> hari</td>

                                </tr>
                                <tr>
                                    <td >Sisa Cuti Tahunan  (2023)</td>
                                    <td><?php echo  $sisa_cuti_n1 ;?> hari  </td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td >Sisa Cuti Setelah digunakan</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </table>


                            <br> 
                            <h4>6. ALAMAT SELAMA MENJALANKAN CUTI</h4>

                            
                            <table  class="m-2 table-cuti">
                                <tr>
                                    <td width="300">Alamat</td>
                                    <td> <?php echo $alamat_cuti ;?></td>
                                </tr>
                                <tr>
                                    <td>No Telepon</td>
                                    <td><?php echo  $no_tlp ;?>  </td>
                                </tr>
                               
                            </table>


                            <br> 

                            <h4>7. PERSETUJUAN  CUTI (<span class="text-secondary"> Pertimbangan Atasan Langsung  </span>)</h4>
                          
                            <?php
                                $jabatan   = $this->session->userdata('jabatan');
                                if($jabatan=='ktu'){

                                      $disabled_1 = '';
                                      $disabled_2 = '';
                                      $disabled_3 = '';
                                      $bg1 = '';
                                      $bg2 = '';

                                      $tgl_check_ktu = $detail_cuti[0]->tgl_check_ktu;
                                      $bg3 = '';
                                    
                                        if($check_ktu==0){
                                                //pending
                                        }else if($check_ktu==1){
                                            //setujui
                                            $disabled_1 = 'disabled=""';
                                            $bg1 = ' bg-green-lt';

                                        }else if($check_ktu==2){
                                            //tolak
                                            $disabled_2 = 'disabled=""';
                                            $bg2 = ' bg-red-lt';
                                        }else{
                                            //ditangguhkan
                                            $disabled_3 = 'disabled=""';
                                            $bg3 = ' bg-yellow-lt';

                                        }
                                        
                                    
                                        if($check_kapuskel==1){
                                            echo '&nbsp; &nbsp;  <span class="badge bg-green"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-checkbox" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                            <path d="M9 11l3 3l8 -8"></path>
                                                            <path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9"></path>
                                                            </svg> &nbsp; Cuti Disetujui</span> &nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;Tanggal Approval :  
                                                            '.format_view($detail_cuti[0]->tgl_check).'<Br><Br>';
                                        }else if($check_kapuskel==2){
                                            echo '&nbsp; &nbsp;  <span class="badge bg-danger"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-checkbox" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                            <path d="M9 11l3 3l8 -8"></path>
                                                            <path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9"></path>
                                                            </svg> &nbsp; Cuti Ditolak</span> &nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp; Tanggal Approval :  
                                                            '.format_view($detail_cuti[0]->tgl_check).'<Br><Br>
                                                            Alasan : '.$alasan_tolak.'<Br><Br>';

             

                                        }else{

                                            
                                            echo '&nbsp; &nbsp;  <span class="badge bg-warning">
                                             &nbsp; Cuti Belum diperiksa</span> <Br><Br>';
                                        }


                                        echo ' <h4>8. PERTIMBANGAN PEJABAT YANG BERWENANG MEMBERIKAN CUTI  (<span class="text-secondary"> Kepala TU Puskesmas Cilincing  </span>)</h4>
                          


                                        


                                        <div class="form-selectgroup-boxes row mb-3">
                                                <div class="col-lg-4">
                                                    <label class="form-selectgroup-item">
                                                    <input type="radio" name="report-type" value="1" class="form-selectgroup-input approve_cuti" '.$disabled_1.' data-bs-toggle="modal" data-bs-target="#modal-report" aria-label="Approval cuti">
                                                    <span class="form-selectgroup-label d-flex align-items-center p-3 '.$bg1.'">
                                                        <span class="me-3">
                                                           <span class="form-selectgroup-check"></span>
                                                        </span>
                                                        ';

                                                        if($check_ktu==1){
                                                            echo ' <br>
                                                                    <span class="badge bg-cyan"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-checkbox" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                                        <path d="M9 11l3 3l8 -8"></path>
                                                                        <path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9"></path>
                                                                        </svg> &nbsp;  Cuti telah disetujui </span> &nbsp;&nbsp;&nbsp; Approve Date = '.format_view($tgl_check_ktu).'';
                                                        }else{
                                                            echo ' <span class="form-selectgroup-label-content">
                                                            <span class="form-selectgroup-title strong mb-1 text-muted">Setujui Cuti</span>
                                                       </span>';

                                                        }
                                                       
                                                        
                                                   echo ' </span>

                                                    
                                                    </label>

                                                  
                                                </div>
                                                <div class="col-lg-4">
                                                    <label class="form-selectgroup-item ">
                                                    <input type="radio" name="report-type" value="2" class="form-selectgroup-input approve_cuti" '.$disabled_2.' data-bs-toggle="modal" data-bs-target="#modal-report" aria-label="Approval cuti">
                                                    <span class="form-selectgroup-label d-flex align-items-center p-3 '.$bg2.'">
                                                        <span class="me-3">
                                                        <span class="form-selectgroup-check"></span>
                                                        </span>
                                                       ';

                                                                if($check_ktu==2){
                                                                    echo ' <span class="form-selectgroup-label-content">
                                                                                cuti ditolak <br>
                                                                                Approve Date = '.format_view($tgl_check_ktu).'
                                                                            </span>';
                                                                }else{
                                                                    echo ' <span class="form-selectgroup-label-content">
                                                                    <span class="form-selectgroup-title strong mb-1 text-muted">Tidak Disetujui </span>
                                                            </span>';

                                                                }
                                                            
                                                                
                                                        echo ' </span>

                                                        
                                                    </label>
                                                </div>
                                                <div class="col-lg-4">
                                                    <label class="form-selectgroup-item">
                                                    <input type="radio" name="report-type" value="3" class="form-selectgroup-input approve_cuti" '.$disabled_3.' data-bs-toggle="modal" data-bs-target="#modal-report" aria-label="Approval cuti">
                                                    <span class="form-selectgroup-label d-flex align-items-center p-3 '.$bg3.'">
                                                    <span class="me-3">
                                                        <span class="form-selectgroup-check"></span>
                                                        </span>  ';

                                                                if($check_ktu==3){
                                                                    echo ' <span class="form-selectgroup-label-content">
                                                                                cuti ditangguhkan <br>
                                                                                Approve Date = '.format_view($tgl_check_ktu).'
                                                                            </span>';
                                                                }else{
                                                                    echo ' <span class="form-selectgroup-label-content">
                                                                    <span class="form-selectgroup-title strong mb-1 text-muted">Tangguhkan </span>
                                                            </span>';

                                                                }
                                                            
                                                                
                                                        echo ' </span> </label>
                                                </div>
                                                
        
                                        </div>  ';
                                }else{

                               
                            ?>

                            <div class="form-selectgroup-boxes row mb-3">
                                        <div class="col-lg-4">
                                            
                                        <?php
                                            if($check_kapuskel == 0){
                                                $check_approve = '<input type="radio" name="approve_atasan" value="1" class="form-selectgroup-input approve_atasan">';
                                                $tgl_approve_kapuskel = '';
                                                $check_approve2 = '<input type="radio" name="approve_atasan" value="2" class="form-selectgroup-input approve_atasan">';
                                                $tgl_tolak_kapuskel = '';
                                                
                                            }else{
                                                if($check_kapuskel==1){
                                                    $check_approve = '';
                                                    $check_approve2 = '<input type="radio" name="approve_atasan" value="2" class="form-selectgroup-input approve_atasan">';
                                                    $tgl_tolak_kapuskel = '';
                                                    $tgl_approve_kapuskel = 'tanggal  :  <strong>'.format_view($detail_cuti[0]->tgl_check).'</strong>';
                                                }else if($check_kapuskel==2){
                                                    $check_approve = '<input type="radio" name="approve_atasan" value="1" class="form-selectgroup-input approve_atasan">';
                                                    $tgl_approve_kapuskel = '';
                                                    $check_approve2 = '';
                                                   
                                                    $tgl_tolak_kapuskel = 'tanggal  :  <strong>'.format_view($detail_cuti[0]->tgl_check).'</strong> <br>
                                                    Alasan : '.$alasan_tolak;

                                                }
                                               
                                            }
                                        ?>
                                        
                                            <label class="form-selectgroup-item">
                                                <?php echo $check_approve;?>

                                          
                                            <span class="form-selectgroup-label d-flex align-items-center p-3  bg-green-lt">
                                                <span class="me-3">
                                                <span class="form-selectgroup-check"></span>
                                                </span>
                                                <span class="form-selectgroup-label-content">
                                                    
                                                <?php
                                                    if($check_kapuskel==1){
                                                            echo '<span class="badge bg-green"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-checkbox" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                            <path d="M9 11l3 3l8 -8"></path>
                                                            <path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9"></path>
                                                            </svg> &nbsp; Cuti Disetujui</span> <Br>
                                                            '.$tgl_approve_kapuskel;
                                                    }else{
                                                        echo '  <span class="form-selectgroup-title strong mb-1 text-green">Setujui</span> ';

                                                    }
                                                ?>
                                           

                                            


                                                </span>

                                            </span>
                                            
                                            </label>

                                            <div class="confirm-approval mt-2 bg-azure-lt p-2 border d-none">
                                                <center>
                                                        <span class=" text-dark">Apakah anda ingin menyetujui cuti ini?</span>   <br><br><br>

                                                        <button type="button" class="btn btn-default btn-cancel text-dark">Tidak</button>
                                                        <a href="<?php echo base_url();?>admin/cuti/approval_cuti/1/<?php echo $id_cuti;?>" class="btn btn-primary">Iya, Setujui</a>
                                                </center>
                                                     
                                            </div>


                                        </div>
                                        <div class="col-lg-4">
                                            <label class="form-selectgroup-item">

                                            <?php echo $check_approve2;?>

                                            <span class="form-selectgroup-label d-flex align-items-center p-3">
                                                <span class="me-3">
                                                <span class="form-selectgroup-check"></span>
                                                </span>
                                                <span class="form-selectgroup-label-content">
                                                <span class="form-selectgroup-title strong mb-1 text-danger">Tolak </span> <Br> <?php echo $tgl_tolak_kapuskel ;?>
                                                
                                                
                                                </span>
                                            </span>
                                            </label>

                                            <div class="confirm-tolak mt-2 bg-danger-lt p-2 border  d-none">
                                                <form method="post" name="approvalpengajuan" action="<?php echo base_url();?>admin/cuti/approval_cuti/2/<?php echo $id_cuti;?>">
                                                      <span class=" text-dark"> Alasan</span>   <br><br>
                                                      <textarea name="alasan_tolak" class="form-control text-dark" placeholder="Tulis Alasan Cuti ditolak" required></textarea>
                                                    <button type="submit" class="btn btn-danger mt-2 float-end">Kirim</button>
                                                    <div class="clearfix"></div>

                                                </form>
                                                   
                                            </div>
                                        </div>
                                      
                                        

                                </div>
                      
                            <br> 
                            
                            <h4>8. PERTIMBANGAN PEJABAT YANG BERWENANG MEMBERIKAN CUTI  (<span class="text-secondary"> Kasubbag TU Puskesmas Cilincing  </span>)</h4>

                                
                          

                                <div class="form-selectgroup-boxes row mb-3">
                                        <div class="col-lg-4">
                                            <label class="form-selectgroup-item">
                                            <input type="checkbox" name="report-type" value="1" class="form-selectgroup-input"  disabled="">
                                            <span class="form-selectgroup-label d-flex align-items-center p-3">
                                                <span class="me-3">
                                                <span class="form-selectgroup-check"></span>
                                                </span>
                                                <span class="form-selectgroup-label-content">
                                                <span class="form-selectgroup-title strong mb-1 text-muted">Setujui Cuti</span> 
                                            
                                                </span>
                                            </span>
                                            </label>
                                        </div>
                                        <div class="col-lg-4">
                                            <label class="form-selectgroup-item">
                                            <input type="checkbox" name="report-type" value="1" class="form-selectgroup-input"  disabled="">
                                            <span class="form-selectgroup-label d-flex align-items-center p-3">
                                                <span class="me-3">
                                                <span class="form-selectgroup-check"></span>
                                                </span>
                                                <span class="form-selectgroup-label-content">
                                                <span class="form-selectgroup-title strong mb-1  text-muted">Tidak Disetujui </span>
                                                
                                                </span>
                                            </span>
                                            </label>
                                        </div>
                                        <div class="col-lg-4">
                                            <label class="form-selectgroup-item">
                                            <input type="checkbox" name="report-type" value="1" class="form-selectgroup-input"  disabled="">
                                            <span class="form-selectgroup-label d-flex align-items-center p-3">
                                                <span class="me-3">
                                                <span class="form-selectgroup-check"></span>
                                                </span>
                                                <span class="form-selectgroup-label-content">
                                                <span class="form-selectgroup-title strong mb-1  text-muted">Tangguhkan</span>
                                                
                                                </span>
                                            </span>
                                            </label>
                                        </div>
                                        

                                </div>

                                <?php } ?>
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

    <script>
          <?php
                  if($message !=''){
                      
                      echo "toastr.success('".$message."');  ";
                  }
          ?>



        $(".approve_atasan").click(function(){
            var status = $(this).val();

            if(status==1){
                $(".confirm-approval").removeClass('d-none');
                $(".confirm-tolak").addClass('d-none');
                $(".confirm-tangguh").addClass('d-none');
            }else if(status==2){
                $(".confirm-tolak").removeClass('d-none');
                $(".confirm-approval").addClass('d-none');
                $(".confirm-tangguh").addClass('d-none');
            }else{
                $(".confirm-tangguh").removeClass('d-none');
                $(".confirm-approval").addClass('d-none');
                $(".confirm-tolak").addClass('d-none');
            }

            //alert(status);

        });



        $(".approve_cuti").click(function(){
            var status = $(this).val();

          
                   $("#status_approve").val(status);

                    if(status==1){
                        $("#confirm_cuti").html('<div class="alert alert-success">Apakah anda ingin menyetujui cuti ini?</div>');
                        $(".btn-confirm-cuti").html("Iya, setujui");
                    
                    }else if(status==2){
                        $("#confirm_cuti").html('<div class="alert alert-danger"> Tulis alasan tolak <br> <textarea name="alasan" class="form-control"></textarea></div>');
                        $(".btn-confirm-cuti").html("Submit");
                    }else{
                        $("#confirm_cuti").html('<div class="alert alert-warning">Tulis alasan penangguhan <br> <textarea name="alasan" class="form-control"></textarea></div>');
                        $(".btn-confirm-cuti").html("Submit");
                       
                    }


        });
       
    </script>

    
  </body>
</html>