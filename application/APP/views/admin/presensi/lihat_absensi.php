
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
          <div class="container">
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

              <?php
                        
                        #print_array($data_pegawai);

                        

                        $tahun     = $this->session->userdata('periode_tahun');
                        $bulan     = $this->session->userdata('periode_bulan');
                        $periode = $tahun . '-' . $bulan;
                        $periode = date('Y-m', strtotime($periode));
                        
                        $lastDate = date('t', strtotime($periode)) + 1;
                        


                        $id_pegawai = $data_pegawai[0]->id_pegawai;
                        $pin = $data_pegawai[0]->pin;
                        $nip = $data_pegawai[0]->nip;
                        $shift = $data_pegawai[0]->shift;
                        $nama_pegawai = $data_pegawai[0]->nama_pegawai;
                        $id_puskesmas = $data_pegawai[0]->id_puskesmas;
                        $message = $this->session->flashdata('message');
                
                        $puskesmas = $this->Presensi_model->getNamaPuskesmas($id_puskesmas);

                        $detail_pegawai_gaji = $this->Pegawai_model->getidPegawaiByNIP($nip);
                        $id_pegawai_gaji = $detail_pegawai_gaji[0]->id_pegawai;
                        #print_array($detail_pegawai_gaji);

                    ?>
              <!-- Page title actions -->
              <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">

                
                <a href="<?php echo base_url();?>admin/presensi/data_rekap/<?php echo $pin.'/'.$id_pegawai;?>"   class="btn btn-light d-none d-sm-inline-block">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-chart-dots" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M3 3v18h18"></path>
                    <path d="M9 9m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                    <path d="M19 7m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                    <path d="M14 15m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                    <path d="M10.16 10.62l2.34 2.88"></path>
                    <path d="M15.088 13.328l2.837 -4.586"></path>
                    </svg>
                    Data Rekap
                </a>
               


                <button type="button"  value="<?php echo $pin.'/'.$id_pegawai;?>"  data-bs-toggle="modal"  data-bs-target="#modal-loading" class="btn btn-yellow d-none d-sm-inline-block" id="data_cuti">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-calendar-heart" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M11.5 21h-5.5a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v4"></path>
                        <path d="M16 3v4"></path>
                        <path d="M8 3v4"></path>
                        <path d="M4 11h16"></path>
                        <path d="M18 22l3.35 -3.284a2.143 2.143 0 0 0 .005 -3.071a2.242 2.242 0 0 0 -3.129 -.006l-.224 .22l-.223 -.22a2.242 2.242 0 0 0 -3.128 -.006a2.143 2.143 0 0 0 -.006 3.071l3.355 3.296z"></path>
                        </svg>
                    Data Cuti
                </button>
               

                <button type="button"  value="<?php echo $pin.'/'.$id_pegawai;?>"  data-bs-toggle="modal"  data-bs-target="#modal-loading" class="btn btn-azure d-none d-sm-inline-block">
                    <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-eye-code" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"></path>
                    <path d="M11.11 17.958c-3.209 -.307 -5.91 -2.293 -8.11 -5.958c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6c-.21 .352 -.427 .688 -.647 1.008"></path>
                    <path d="M20 21l2 -2l-2 -2"></path>
                    <path d="M17 17l-2 2l2 2"></path>
                    </svg>
                     Lihat Data Absensi Mesin 
                </button>
               
               
                    <button type="button" value="<?php echo $pin.'/'.$id_pegawai;?>"  data-bs-toggle="modal" data-bs-target="#modal-loading" class="btn btn-cyan d-none d-sm-inline-block">
                    <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-download" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2"></path>
                        <path d="M7 11l5 5l5 -5"></path>
                        <path d="M12 4l0 12"></path>
                        </svg>
                     Tarik Data Absensi 
                  </button>
               
                </div>
              </div>
            </div>
          </div>
        </div>

     
        <!-- Page body -->
        <div class="page-body">
          <div class="container">
            <div class="row row-deck row-cards">
              
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Data Absensi Pegawai</h3>
                  </div>
                 
                  
                  <div class="table-responsive p-4">

                  <?php
            
                    // $jmasuk = '07:30:00';
                    // $jabsen = '07:31:00';


                    // echo $jmasuk.' --- '.$jabsen.'<br>';
                    // $hourDifference = getHourDifference($jmasuk, $jabsen, 'p.awal');
                    // echo "The difference is {$hourDifference} minutes.";

                    // exit;

                    #print_array($dataRekap);

                    if (!empty($dataRekap)) {
                        $telat = $dataRekap[0]->telat;
                        $pulang_awal = $dataRekap[0]->pulang_awal;
                        $cuti = $dataRekap[0]->cuti;
                        $izin = $dataRekap[0]->izin;
                        $sakit = $dataRekap[0]->sakit;
                        $alpha = $dataRekap[0]->alpha;
                        $dl_penuh = $dataRekap[0]->dl_penuh;
                        $dl_awal = $dataRekap[0]->dl_awal;
                        $dl_akhir = $dataRekap[0]->dl_akhir;
                        $status = $dataRekap[0]->status;
                        $id_rekap = $dataRekap[0]->id;

                        if($status==0){
                            $checkStatus = ' <a href="'.base_url().'admin/presensi/check_ok/'.$pin.'/'.$id_pegawai.'/'.$id_rekap.'" class="btn btn-default">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-check" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M5 12l5 5l10 -10"></path>
                            </svg> Check Sesuai</a>';
                        }else{
                            $checkStatus = ' <a href="#" class="btn btn-success">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-checkbox" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M9 11l3 3l8 -8"></path>
                            <path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9"></path>
                         </svg> Absen sudah Sesuai</a>';
                        }
                      

                    } else {
                        $telat = '-';
                        $pulang_awal = '-';
                        $cuti = '-';
                        $izin = '-';
                        $alpha = '-';
                        $sakit = '-';
                        $dl_penuh = '-';
                        $dl_awal = '-';
                        $dl_akhir = '-';
                        $status = '-';
                        $id_rekap = 0;
                        $checkStatus = '';
                    }
                  ?>

                  

                     <div class="row">
                            <div class="col-md-12 text-end mb-2">
                                  <?php echo $checkStatus;?>
                            </div>
                       

                        <div class="col-md-5 alert alert-info me-4">
                             <h3>
                                <?php echo $nama_pegawai ;?> 
                                <a href="<?php echo base_url();?>admin/presensi/edit_data_pegawai/<?php echo $pin.'/'.$id_pegawai;?>" class="text-primary" title="edit data pegawai" > <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-edit" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"></path>
                                <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"></path>
                                <path d="M16 5l3 3"></path>
                                </svg></a>
                                <br>
                                <small class="text-muted"><?php echo $nip ;?></small>

                            </h3> 
                            
                            <small><?php echo $puskesmas;?></small>
                            <?php
                                if($shift ==1){
                                    echo '<span class="badge bg-azure">Shift</span>';
                                }
                            ?>
 <br>
                            Periode : <strong> <?php echo date('F Y', strtotime($periode));?> </strong>

                        </div>
                        <div class="col-md-3">
                                <div class="card">
                                    <div class="card-body">
                                             <div class="d-flex align-items-center">
                                                  <table>
                                                        <tr>
                                                            <td  width="80">Telat</td>
                                                            <td width="30">:</td>
                                                            <td><?php echo  $telat;?> menit</td>
                                                        </tr>
                                                        <tr>
                                                            <td>P. Awal</td>
                                                            <td>:</td>
                                                            <td><?php echo  $pulang_awal;?> menit</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Sakit</td>
                                                            <td>:</td>
                                                            <td><?php echo  $sakit;?> hari</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Izin</td>
                                                            <td>:</td>
                                                            <td><?php echo  $izin;?> hari</td>
                                                        </tr>
                                                    
                                                    </table>
                                            
                                        </div>
                                    </div>                       
                                </div>

                        </div>

                        <div class="col-md-3">
                                 <div class="card">
                                    <div class="card-body">
                                         <div class="d-flex align-items-center">
                                            <table>
                                                <tr>
                                                    <td  width="80">DL  Awal</td>
                                                    <td width="30">:</td>
                                                    <td><?php echo  $dl_awal;?> hari</td>
                                                </tr>
                                                <tr>
                                                    <td>DL Akhir</td>
                                                    <td>:</td>
                                                    <td><?php echo  $dl_akhir;?> hari</td>
                                                </tr>
                                                <tr>
                                                    <td>DL Penuh</td>
                                                    <td>:</td>
                                                    <td><?php echo  $dl_penuh;?> hari</td>
                                                </tr>

                                                <tr>
                                                    <td>Cuti</td>
                                                    <td>:</td>
                                                    <td><?php echo  $cuti;?> hari</td>
                                                </tr>
                                                
                                            </table>
                                            </div>
                                    </div>                       
                                </div>

                        </div>


                     </div>


                     
                            
                     <a href="<?php echo base_url();?>admin/presensi/lihat_absensi/<?php echo $pin.'/'.$id_pegawai;?>" class="btn btn-outline-success   mb-3">
                                    
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-reload" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M19.933 13.041a8 8 0 1 1 -9.925 -8.788c3.899 -1 7.935 1.007 9.425 4.747"></path>
                        <path d="M20 4v5h-5"></path>
                        </svg>
                            Refresh
                    </a>

                    <a href="<?php echo base_url();?>admin/presensi/generate_shift/<?php echo $pin.'/'.$id_pegawai;?>" class="btn btn-outline-primary  mb-3" id="generate_shift">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-align-box-left-stretch" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M3 5a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-14z"></path>
                            <path d="M9 17h-2"></path>
                            <path d="M13 12h-6"></path>
                            <path d="M11 7h-4"></path>
                            </svg>
                                Generate Shift 
                        </a>
                        <a href="<?php echo base_url();?>admin/presensi/delete_shift/<?php echo $pin.'/'.$id_pegawai;?>" class="btn btn-outline-danger  mb-3" id="generate_shift">
                             <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M4 7l16 0"></path>
                                <path d="M10 11l0 6"></path>
                                <path d="M14 11l0 6"></path>
                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"></path>
                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"></path>
                                </svg>
                                Delete Shift 
                        </a>

                        <button type="button" class="btn btn-light float-end mb-3" id="update_rekap">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-refresh" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4"></path>
                            <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4"></path>
                            </svg>
                            Update Rekap
                        </button> 
                     <a href="<?php echo base_url();?>admin/presensi/absensi_raw/<?php echo $pin.'/'.$id_pegawai;?>" class="btn btn-light float-end mb-3 me-2">
                        
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-calendar-cog" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M12 21h-6a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v5"></path>
                                <path d="M16 3v4"></path>
                                <path d="M8 3v4"></path>
                                <path d="M4 11h16"></path>
                                <path d="M19.001 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                                <path d="M19.001 15.5v1.5"></path>
                                <path d="M19.001 21v1.5"></path>
                                <path d="M22.032 17.25l-1.299 .75"></path>
                                <path d="M17.27 20l-1.3 .75"></path>
                                <path d="M15.97 17.25l1.3 .75"></path>
                                <path d="M20.733 20l1.3 .75"></path>
                            </svg>
                            Absensi RAW
                    </a>


                        <table class="table table-center text-nowrap table-bordered">
                                <thead>
                                    <tr>
                                        <th width="50" rowspan="2">Tanggal</th>
                                        <th width="100" rowspan="2">Hari</th>
                                        <th width="100" rowspan="2">Shift</th>
                                        <th width="160" colspan="2">Jam Kerja</th>
                                        <th width="160" colspan="2">Jam Absen</th>
                             
                                        <th width="100"  rowspan="2">Telat</th>
                                        <th width="100"  rowspan="2">P Awal</th>
                                        <th  rowspan="2">Keterangan</th>
                                        <th  rowspan="2">Action</th>
                                    </tr>

                                    <tr>
                                        <th width="100">  Masuk</th>
                                        <th width="100"> Pulang</th>
                                        <th width="100"> Masuk</th>
                                        <th width="100"> Pulang</th>
                                    </tr>
                                </thead>
                              <tbody>

                                <?php
                                   $keterangan = '';
                                   $totalTelat = 0;
                                   $totalPawal = 0;
                                   $totalIzin = 0;
                                   $totalSakit = 0;
                                   $totalCuti = 0;
                                   $totalDLA = 0;
                                   $totalDLAK = 0;
                                   $totalDLP = 0;
                                   $btn_input = '';
                                   $p_total = 0;
                                   $s_total = 0;
                                   $m_total = 0;
                                   $ps_total = 0;
                                   $sm_total = 0;
                                   $sm_rus_total = 0;
                                   $off_total = 0;
                                   $psm_total = 0;

                                   $prus_total = 0;
                                   $srus_total = 0;

                                    for ($t = 1; $t < $lastDate; $t++) {
                                        $tanggal = $periode . '-' . $t;
                                        $formatDate = date('Y-m-d', strtotime($tanggal));
                                        $day = date('l', strtotime($tanggal));


                                        $absenMasuk = $this->Presensi_model->getAbsenMasuk($pin, $tanggal);
                                        $absenPulang = $this->Presensi_model->getAbsenPulang($pin, $tanggal);

                                        $hari = getNamahari($tanggal);

                                        $shiftKerja  = $this->Presensi_model->getShiftPegawai($id_pegawai, $tanggal);
                                    
                                        $bg_btn = '';
                                        $JamKerjaShift = $this->Presensi_model->detailShiftByKode($shiftKerja);
                                        if(!empty($JamKerjaShift )){
                                            $kode_shift  = $JamKerjaShift[0]->kode_shift;
                                            $jamMasuk  = $JamKerjaShift[0]->jam_masuk;
                                            $jamPulang  = $JamKerjaShift[0]->jam_pulang;

                                            if($kode_shift=='OFF'){
                                                $jamMasuk  = '';
                                                $jamPulang  = '';
                                                $bg_btn = 'text-red';
                                                $off_total =    $off_total +1 ;
                                            }else{
                                                $bg_btn = 'text-cyan';
                                            }

                                            if($jamPulang =='00:00:00'){
                                                $jamPulang  = '';
                                            }

                                            if($jamMasuk =='00:00:00'){
                                                $jamMasuk  = '';
                                            }
                                            
                                         
                                            if($kode_shift=='P-RUS'){
                                                $prus_total = $prus_total+1;
                                            }


                                         
                                            if($kode_shift=='S-RUS'){
                                                $srus_total = $srus_total+1;
                                            }

                                            if($kode_shift=='P'){
                                                $p_total = $p_total+1;
                                            }

                                            if($kode_shift=='S'){
                                                $s_total = $s_total+1;
                                            }
                                            if($kode_shift=='M'){
                                                $m_total = $m_total+1;
                                            }
                                            if($kode_shift=='PS'){
                                                $ps_total = $ps_total+1;
                                            }
                                            if($kode_shift=='SM'){
                                                $sm_total = $sm_total+1;
                                            }



                                            if($kode_shift=='SM-RUS'){
                                                $sm_rus_total = $sm_rus_total+1;
                                            }

                                            if($kode_shift=='PSM'){
                                                $psm_total = $psm_total+1;
                                            }





                                           $shift_kerja =  '<button type="button" class="badge badge-outline '.$bg_btn.' edit-shift" value="'.$tanggal.'/'.$id_pegawai.'/'.$t.'"  data-bs-toggle="modal"   data-bs-target="#modal-small"> '.$kode_shift.'</button>';

                                        }else{
                                            $shift_kerja  = ' <button type="button" class="btn btn-sm btn-warning atur_shift" value="'.$formatDate.'" id="'.$t.'" data-bs-toggle="modal" data-bs-target="#modal-small"> Pilih </button>';
                                            $jamMasuk  = '';
                                            $jamPulang  =  '';
                                            $jam_kerja_pegawai  =  '';

                                        }
                                       

                                        if($jamMasuk != '' ){
                                            if($absenMasuk==''){

                                                $telat = 300;

                                                $cekCuti = $this->Presensi_model->cekCutiPegawai($id_pegawai, $tanggal);
                                                if(empty($cekCuti)){
                                                    //klo cutinya ga ada

                                                    $cekLibur = $this->Presensi_model->cekHariLibur($tanggal);
                                                    if(empty($cekLibur)){
                                                        //cari DL Penuh
                                                        $cekDLAwal = $this->Presensi_model->cekDL($id_pegawai, $tanggal, 1);
                                                        if(empty($cekDLAwal)){
                                                            $cekDLPenuh = $this->Presensi_model->cekDL($id_pegawai, $tanggal, 3);

                                                            if(empty($cekDLPenuh)){

                                                                $cekIzinSakit = $this->Presensi_model->cekIzinSakit($id_pegawai, $tanggal);
                                                                if(empty($cekIzinSakit)){
                                                                    $telat = 300;
                                                                    $absenMasuk = '<span class="badge bg-red-lt">ALPHA</span>';
                                                                    $btn_input = '<button type="button" class="badge badge-outline '.$bg_btn.' input-absen" value="'.$tanggal.'" data-bs-toggle="modal" data-bs-target="#modal-input"> Input</button>';
                                                                }else{
                                                                    $telat = 0;

                                                                    if($cekIzinSakit[0]->jns_absen==4){
                                                                        $absenMasuk = '<span class="badge bg-yellow-lt">IZIN</span>';
                                                                        $totalIzin = $totalIzin+1;
                                                                        $btn_input = '<a href="'.base_url().'admin/presensi/delete_absensi_izin_sakit/'.$cekIzinSakit[0]->id.'/'.$pin.'/'.$id_pegawai.'" class="badge badge-outline text-red">Delete</a>';
                                                                       
                                                                    }else{
                                                                        $absenMasuk = '<span class="badge bg-orange-lt">SAKIT</span>';
                                                                        $totalSakit = $totalSakit+1;
                                                                        $btn_input = '<a href="'.base_url().'admin/presensi/delete_absensi_izin_sakit/'.$cekIzinSakit[0]->id.'/'.$pin.'/'.$id_pegawai.'" class="badge badge-outline text-red">Delete</a>';
                                                                    }
                                                                   
                                                                }


                                                                
                                                            }else{
                                                                 $telat = 0;
                                                                 $keterangan = $cekDLPenuh[0]->keterangan;
                                                                 $absenMasuk = '<span class="badge bg-azure-lt">DL-PENUH</span>';
                                                                 $totalDLP =  $totalDLP+1;
                                                                 $btn_input = '<a href="'.base_url().'admin/presensi/delete_absensi_dl/'.$cekDLPenuh[0]->id.'/'.$pin.'/'.$id_pegawai.'" class="badge badge-outline text-red">Delete</a>';
                                                            }

                                                        }else{
                                                            $telat = 0;
                                                            $keterangan = $cekDLAwal[0]->keterangan;
                                                            $absenMasuk = '<span class="badge bg-azure-lt">DL-AWAL</span>';
                                                            $totalDLA = $totalDLA+1;
                                                            $btn_input = '<a href="'.base_url().'admin/presensi/delete_absensi_dl/'.$cekDLAwal[0]->id.'">Delete</a>';
                                                        }


                                                    }else{
                                                        $telat = 0;
                                                        $absenMasuk = '<span class="badge bg-purple-lt">LIBUR NASIONAL</span>';
                                                    }
                                                    
                                                }else{
                                                    $telat = 0;
                                                    $absenMasuk = '<span class="badge bg-green-lt">CUTI</span>';
                                                    $totalCuti= $totalCuti+1;
                                                }

                                               # print_array($cekCuti);
                                                
                                            }else{
                                                $telat = getHourDifference($jamMasuk, $absenMasuk);
                                            }
                                        }else{

                                            $telat = 0;
                                        }

                                        if($jamPulang != '' ){
                                            $p_awal = 150;
                                            if($absenPulang==''){
                                                $cekCuti = $this->Presensi_model->cekCutiPegawai($id_pegawai, $tanggal);
                                                if(empty($cekCuti)){
                                                    //klo cutinya ga ada
                                                    $cekLibur = $this->Presensi_model->cekHariLibur($tanggal);
                                                    if(empty($cekLibur)){
                                                        $cekDLAkhir = $this->Presensi_model->cekDL($id_pegawai, $tanggal, 2);
                                                        if(empty($cekDLAkhir)){
                                                            $cekDLPenuh = $this->Presensi_model->cekDL($id_pegawai, $tanggal, 3);
                                                            if(empty($cekDLPenuh)){

                                                                $cekIzinSakit = $this->Presensi_model->cekIzinSakit($id_pegawai, $tanggal);
                                                                if(empty($cekIzinSakit)){
                                                                    $p_awal = 150;
                                                                    $absenPulang = '<span class="badge bg-red-lt">ALPHA</span>';
                                                                    $btn_input = '<button type="button" class="badge badge-outline '.$bg_btn.' input-absen" value="'.$tanggal.'" data-bs-toggle="modal" data-bs-target="#modal-input"> Input</button>';
                                                                }else{
                                                                    $p_awal = 0;

                                                                    if($cekIzinSakit[0]->jns_absen==4){
                                                                        $absenPulang = '<span class="badge bg-yellow-lt">IZIN</span>';
                                                                    }else{
                                                                        $absenPulang = '<span class="badge bg-orange-lt">SAKIT</span>';
                                                                    }


                                                                   
                                                                }


                                                                
                                                            }else{
                                                                $keterangan = $cekDLPenuh[0]->keterangan;
                                                                 $p_awal = 0;
                                                                 $absenPulang = '<span class="badge bg-azure-lt">DL-PENUH</span>';
                                                            }

                                                        }else{
                                                            $keterangan = $cekDLAkhir[0]->keterangan;
                                                            $p_awal = 0;
                                                            $totalDLAK = $totalDLAK+1;
                                                            $absenPulang = '<span class="badge bg-azure-lt">DL-AKHIR</span>';
                                                            $btn_input = '<a href="'.base_url().'admin/presensi/delete_absensi_dl/'.$cekDLAkhir[0]->id.'/'.$pin.'/'.$id_pegawai.'" class="badge badge-outline text-red">Delete</a>';
                                                        }
                                                    }else{
                                                        $p_awal = 0;
                                                        $absenPulang = '<span class="badge bg-purple-lt">LIBUR NASIONAL</span>';
                                                    }


                                                   

                                                }else{
                                                    $p_awal = 0;
                                                    $absenPulang = '<span class="badge bg-green-lt">CUTI</span>';
                                                }

                                               
                                            }else{
                                                $p_awal = getHourDifference($jamPulang, $absenPulang, 'p.awal');
                                            }
                                        }else{
                                                $p_awal = 0;   
                                           
                                        }


                                        $totalTelat = $totalTelat+$telat;
                                        $totalPawal = $totalPawal+$p_awal;

                                      
                                      

                                        echo '  <tr>
                                                        <td>' . $t . '</td>
                                                        <td>' . $hari . '</td>
                                                        <td id="tr_'.$t.'">'. $shift_kerja.' </td>
                                                        <td class="text-primary">'.$jamMasuk  .'</td>
                                                        <td class="text-primary">'.$jamPulang.'</td>
                                                        <td>'.$absenMasuk.'</td>
                                                        <td>'.$absenPulang.'</td>
                                                        <td>'.$telat.'</td>
                                                        <td>'. $p_awal.'</td>
                                                        <td style="text-align:left">'. $keterangan.'</td>
                                                        <td>
                                                          '.$btn_input.'
                                                        </td>
                                            </tr>';

                                            $keterangan = '';
                                            $btn_input = '';

                                    }

                                ?>



                            <tr>
                                <td colspan="7"></td>
                                <td><?php echo $totalTelat ;?></td>
                                <td><?php echo $totalPawal ;?></td>
                                <td></td>
                                <td></td>
                              
                            </tr>


                            <input type="hidden" name="data_rekap" id="data_rekap" value="<?php echo $totalTelat.'/'.$totalPawal.'/'.$totalIzin.'/'.$totalSakit.'/'.$totalCuti.'/'.$totalDLA.'/'.$totalDLAK.'/'.$totalDLP;?>">
                      </tbody>
                    </table>



                    <div class="border m-2 p-4">

                          <h4>REKAP DATA SHIFT</h4> <br>

                          <?php
                            $totalJamPagi           = $p_total*6.5;
                            $totalJamPagiRusun      = $prus_total*6.5;
                            $totalJamSore           = $s_total*6.5;
                            $totalJamMalam          = $m_total*11;
                            $totalJamPagiSore       = $ps_total*11;
                            $totalJamPagiSoreRusun  = 0;
                            $totalJamSoreRusun      = $srus_total*6.5;
                            $totalJamSoreMalam      = $sm_total*17.5;
                            $totalJamSoreMalamRusun = $sm_rus_total*16;
                            $totalJamPagiSoreMalam  = $psm_total*24;


                            $totalJamKerja = $totalJamPagi +$totalJamPagiRusun   
                            +$totalJamSore  +$totalJamMalam  +  $totalJamPagiSore  +
                             $totalJamPagiSoreRusun +$totalJamSoreRusun + $totalJamSoreMalam  +$totalJamSoreMalamRusun+ $totalJamPagiSoreMalam;

                           

                          ?>

                          <div class="row">
                            <div class="col-md-5">
                                 <table class="table  table-sm table-bordered text-right">
                                 <tr>
                                        <td>OFF (OFF)</td>
                                        <td>:</td>
                                        <td><strong><?php echo $off_total;?></strong></td>
                                    </tr>
                                    <tr>
                                        <td width="120">Pagi (P)</td>
                                        <td width="20">:</td>
                                        <td><strong><?php echo $p_total;?></strong></td>
                                        <td>6.5 Jam</td>
                                        <td><strong><?php echo $totalJamPagi;?></strong> jam</td>
                                    </tr>
                                    <tr>
                                        <td>Sore (S)</td>
                                        <td>:</td>
                                        <td><strong><?php echo $s_total;?></strong></td>
                                        <td>6.5 Jam</td>
                                        <td><strong><?php echo $totalJamSore;?></strong> jam</td>
                                    </tr>

                                    <tr>
                                        <td>Malam (M)</td>
                                        <td>:</td>
                                        <td><strong><?php echo $m_total;?></strong></td>
                                        <td>11 Jam</td>
                                        <td><strong><?php echo $totalJamMalam;?></strong> jam</td>
                                    </tr>
                                    <tr>
                                        <td>Pagi Sore (PS)</td>
                                        <td>:</td>
                                        <td><strong><?php echo $ps_total;?></strong></td>
                                        <td>11 Jam</td>
                                        <td><strong><?php echo $totalJamPagiSore;?></strong> jam</td>
                                    </tr>

                                </table>
                          
                            </div>
                            <div class="col-md-5">
                            <table  class="table table-sm table-bordered">
                                    <tr>
                                        <td  width="250">Pagi Rusun (P-RUS)</td>
                                        <td width="20">:</td>
                                        <td><strong><?php echo $prus_total;?></strong></td>
                                        <td>6.5 Jam</td>
                                        <td><strong><?php echo $totalJamPagiRusun;?></strong> jam</td>
                                        
                                    </tr>
                                    <tr>
                                        <td>Sore Rusun(S-RUS)</td>
                                        <td>:</td>
                                        <td><strong><?php echo $srus_total;?></strong></td>
                                        <td>6.5 Jam</td>
                                        <td><strong><?php echo $totalJamSoreRusun;?></strong> jam</td>
                                    </tr>

                                    <tr>
                                        <td>Sore Malam Rusun (SM-RUS)</td>
                                        <td>:</td>
                                        <td><strong><?php echo $sm_rus_total;?></strong></td>
                                        <td>16 Jam</td>
                                        <td><strong><?php echo $totalJamSoreMalamRusun;?></strong> jam</td>
                                    </tr>
                                    
                                    <tr>
                                        <td>Sore Malam (SM)</td>
                                        <td>:</td>
                                        <td><strong><?php echo $sm_total;?></strong></td>
                                        <td>17.5 Jam</td>
                                        <td><strong><?php echo $totalJamSoreMalam;?></strong> jam</td>
                                    </tr>
                                    
                                    <tr>
                                        <td>Pagi Sore Malam (PSM)</td>
                                        <td>:</td>
                                        <td><strong><?php echo $psm_total;?></strong></td>
                                        <td>24 Jam</td>
                                        <td><strong><?php echo $totalJamPagiSoreMalam;?></strong> jam</td>
                                    </tr>

                                   
                                </table>


                            </div>
                            <div class="col-md-2">

                              <h2>Total :<?php echo $totalJamKerja ;?> jam</h2>
                            </div>
                          </div>
                          
                    </div>

                  </div>
             
                </div>
              </div>
            </div>
          </div>
        </div>




        <div class="modal modal-blur fade" id="modal-small" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog  modal-dialog-centered" role="document">
                <div class="modal-content">
                <div class="modal-body">
                    <div class="modal-title">Pilih Shift Kerja</div>
                     
                    <table  class="table table-sm table-center text-nowrap table-bordered">
                        <tr>
                            <th>Kode Shift</th>
                            <th>Jam Kerja</th>
                            <th>Keterangan</th>
                        </tr>
                   

                    <?php
                          for ($s = 0; $s < count($data_shift_kerja); $s++) {

                                $kode = $data_shift_kerja[$s]->kode_shift;
                                $jam_masuk_shift = $data_shift_kerja[$s]->jam_masuk;
                                $jam_pulang_shift = $data_shift_kerja[$s]->jam_pulang;

                                if($kode=='OFF'){
                                    $btn_class=" btn-danger";
                                }else{
                                    $btn_class="btn-success";
                                }

                                $no = $s+1;
                                echo '
                                <tr>
                                    <td>
                                      <button type="button" class="btn '.$btn_class.' pilih-shift" value="'.$data_shift_kerja[$s]->id.'/'.$id_pegawai.'/'.$kode.'">'.$kode.'</button>
                                    </td>
                                    <td>'.$jam_masuk_shift.'&nbsp; - &nbsp; '.$jam_pulang_shift .'</td>
                                    <td>'.$data_shift_kerja[$s]->nama_shift.'</td>
                                </tr>   
                                ';

                          }
                    
                    ?>

                    </table>


                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Cancel</button>
                    
                    </div>
                </div>
            </div>
        </div>

        <div class="modal modal-blur fade" id="modal-input" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog  modal-dialog-centered" role="document">
                <div class="modal-content">
                   <div class="modal-body">
                    <form method="post" action="<?php echo base_url();?>admin/presensi/insert_absen/<?php echo $pin.'/'.$id_pegawai;?>">
                      <div class="modal-title">Input Absen</div>
                     
                        <span class="label"> Tanggal :</span>
                            <input type="text" id="tgl_absen" name="tgl" class="form-control" style="width: 150px;" required>

                            <br>

                          
                                <span class="label"> Jenis Absen :</span>

                                <select name="jns_absen" class="form-control">
                                    <option value="0">--Pilih Jenis Absen--</option>
                                    <option value="1">DL-AWAL</option>
                                    <option value="2">DL-AKHIR</option>
                                    <option value="3">DL-PENUH</option>
                                    <option value="4">IZIN</option>
                                    <option value="5">SAKIT</option>
                                    <option value="6">ALPHA</option>

                                </select>
                                <br>
                                <span class="label"> Keterangan Absen :</span>
                                <input type="text" name="keterangan" class="form-control">
                                <br>


                        

                               <span class="label"> Input Jam Absen </span>

                                <div class="row alert-info">
                                    <div class="col-md-3">
                                    Jam Masuk :  <br>
                                    <input type="text" name="jam_masuk" style="width:100px;" class="form-control">
                                    </div>
                                    <div class="col-md-3">
                                    Jam Pulang : <br>
                                        <input type="text" name="jam_pulang" style="width:100px;" class="form-control">
                                    </div>
                                </div>

                                <div class="modal-footer">
                                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-success">Simpan</button>
                            
                            </div>

                            </form>

                    </div>
                    
                </div>
            </div>
            </div>


            <div class="modal modal-blur fade" id="modal-loading" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Import Data Absensi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                  
                        <div class="modal-body bg-white" id="update_info">
                           
                                <center>
                                    <img src="<?php echo base_url();?>assets/images/loading_animation.gif" width="200">
                                    <span style="font-size:20px; color:#4abbdc">Loading....</span>
                                </center>
                              
                        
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
    <script src="<?php echo DIST_PATH;?>js/demo.min.js?1685973381" defer></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    
    
    <script>

            <?php
                  if($message !=''){
                      
                      echo "toastr.success('".$message."');  ";
                  }
          ?>


            $(document).ready(function(e) {

                
                $("#update_rekap").click(function(){
                    var data_post = $("#data_rekap").val();
                    var id_pegawai =  '<?php echo $id_pegawai;?>';
                    $(this).html('<img src="<?php echo base_url();?>assets/images/loading-sm.gif" width="30"> updating data...');
                    $.ajax({
                            type:"POST",
                            dataType:"html",
                            url:"<?php echo base_url();?>admin/presensi/update_rekap_absensi",
                            data:"id_pegawai="+id_pegawai+"&data_post="+data_post,
                            success:function(msg){
                                toastr.success('Data absensi berhasil rekap'); 
                                $(this).hide();
                                console.log(msg);
                                window.location.reload();
                            }
                            
                        });

                 });

               
                $("#generate_shift").click(function(){
                    $(this).html('<img src="<?php echo base_url();?>assets/images/loading-sm.gif" width="30"> generating data...');
                 });


                $(".input-absen").click(function(){
                    var tanggal_input = $(this).val();
                    $("#tgl_absen").val(tanggal_input);
                 });


                 $(".edit-shift").click(function(){
                    $(".modal-body").html('<img src="<?php echo base_url();?>assets/images/loading-sm.gif" width="60"> loading...');
                        var data_val = $(this).val();
                        var expld = data_val.split("/");
                        
                        var tanggal    = expld[0];
                        var id_pegawai = expld[1];
                        var list_id    = expld[2];
                        var kode_shift    = expld[3];
                        $.ajax({
                            type:"POST",
                            dataType:"html",
                            url:"<?php echo base_url();?>admin/presensi/edit_shift_kerja",
                            data:"list_id="+list_id+"&tanggal="+tanggal+"&id_pegawai="+id_pegawai+"&kode_shift="+kode_shift,
                            success:function(msg){
                               
                                $(".modal-content").html(msg);
                            }
                            
                        });
                 });



                     $(".input-absen").click(function(){
                    
                           var tanggal_input = $(this).val();

                           $("#tgl_absen").val(tanggal_input);
                    
                        });


                    list_no = '';
                    
                        $(".atur_shift").click(function(){
                            list_no = $(this).attr("id");
                            tanggal = $(this).val();

                    
                        });

                
                        $(".pilih-shift").click(function(){
                            var data_val = $(this).val();
                            var expld = data_val.split("/");
                            
                            var id_shift  = expld[0];
                            var id_pegawai = expld[1];
                            var kode = expld[2];
                            $.ajax({
                                type:"POST",
                                dataType:"html",
                                url:"<?php echo base_url();?>admin/presensi/insert_shift_kerja",
                                data:"id_shift="+kode+"&tanggal="+tanggal+"&id_pegawai="+id_pegawai,
                                success:function(msg){
                                    $(".btn-link").trigger("click");
                                     $("#tr_"+list_no).html(kode);
                                }
                                
                            });
                            
                        });
                    
                    
                    
                        $(".btn-cyan ").click(function(){
                            var data_val = $(this).val();
                            var expld = data_val.split("/");
                            
                            var pin  = expld[0];
                            var id_pegawai = expld[1];
              
                            $.ajax({
                                type:"POST",
                                dataType:"html",
                                url:"<?php echo base_url();?>admin/presensi/update_absensi",
                                data:"pin="+pin+"&id_pegawai="+id_pegawai,
                                success:function(msg){                       
                                     $("#update_info").html(msg);
                                }
                                
                            });
                            
                        });
                    

                        
                        $(".btn-azure").click(function(){
                            var data_val = $(this).val();
                            var expld = data_val.split("/");
                            
                            var pin  = expld[0];
                            var id_pegawai = expld[1];
              
                            $.ajax({
                                type:"POST",
                                dataType:"html",
                                url:"<?php echo base_url();?>admin/presensi/lihat_data_absensi_mesin",
                                data:"pin="+pin+"&id_pegawai="+id_pegawai,
                                success:function(msg){                       
                                     $("#update_info").html(msg);
                                }
                                
                            });
                            
                        });
                    
                        $("#data_cuti").click(function(){
                            var data_val = $(this).val();
                            var expld = data_val.split("/");
                            
                            var pin  = expld[0];
                            var id_pegawai = expld[1];
              
                            $.ajax({
                                type:"POST",
                                dataType:"html",
                                url:"<?php echo base_url();?>admin/presensi/getDataCutiPegawai",
                                data:"pin="+pin+"&id_pegawai="+id_pegawai,
                                success:function(msg){                       
                                     $("#update_info").html(msg);
                                }
                                
                            });
                            
                        });

                        
                    
                    
                
                });
            </script>
    
  </body>
</html>