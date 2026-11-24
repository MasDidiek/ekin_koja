
<!DOCTYPE html>
<html lang="en">

<head>
	<title>e-kinerja - Puskesmas Kecamatan Cilincing</title>

            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
            <meta http-equiv="X-UA-Compatible" content="IE=edge" />
            <meta name="description" content="" />
            <meta name="keywords" content="">
            <meta name="author" content="Phoenixcoded" />
            <!-- Favicon icon -->
            <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">
            <link rel="stylesheet" href="<?php echo base_url();?>new_assets/css/user_css/style.css">
            <link rel="stylesheet" href="<?php echo base_url();?>new_assets/css/notification.css">

            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Inter&family=Rubik&family=Schibsted+Grotesk&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<style>
    .table-absensi{
       width: 100%;
      
    }

    .table-absensi th{
            background: #EEE;
            color:#666;
            padding:7px;
            text-align:center;
            font-family: 'Inter', sans-serif;
            font-family: 'Rubik', sans-serif;
            font-family: 'Schibsted Grotesk', sans-serif;
            border:1px solid #DDD;
    }
    
    .table-absensi td{
            color:#333;
            padding:7px;
            text-align:center;
            font-family: 'Inter', sans-serif;
            border:1px solid #EEE;
    }
    .text-red{
        color:#c44646
    }

    .table-absensi td span{
            padding:5px;
            text-align:center;
            font-family: 'Inter', sans-serif;
    }
    .badge-outline{
        background: #ebfcf4;
        color:#0e7847
    }
    .bg-red-lt{
        background: #fcf3f3;
        color:#c44646
    }

    .bg-yellow-lt{
        background: #fefbf7;
        color:#dd8c1a
    }
    .bg-azure-lt{
        background:#eefefe;
        color:#118081
    }

    .bg-purple-lt{
        background:#fbf1fd;
        color:#7b268c
    }
    .bg-off{
        background:#fdebec;
        color:#900;
    }
    
    .header-rekap{
        background:#7b268c;
        color:#FFF;
        text-align:center;
    }
    .body-rekap{
        color:#7b268c;
        text-align:center;
    }

    .btn-sinkron{
        padding:10px 15px;
        background:#f4f3f0;
        color:#333;
        border-radius:3px;
        border:1px solid #DDD;
    }

    .btn-sinkron:hover{
      
        background:#f4f3f0;
        color:#a56106;

        border:1px solid #e9bd5d;
    }
</style>
</head>


<body class="">
	<!-- [ Pre-loader ] start -->
	<div class="loader-bg">
		<div class="loader-track">
			<div class="loader-fill"></div>
		</div>
	</div>

    <?php
 #print_array($detail_pegawai);
        $photo = $detail_pegawai[0]->photo;
        $nama = $detail_pegawai[0]->nama;
        $nama = strtolower($nama);
        $nama = ucwords($nama);
        $nama_jabatan = $detail_pegawai[0]->jabatan;

        $imageProfile = base_url().'uploads/photo/'.$photo;

        if($photo==''){
            $imageProfile = base_url().'new_assets/images/doctor_male.png';
        }
       

        #$imageProfile = base_url().'new_assets/images/doctor_male.png';
    ?>
	<!-- [ Pre-loader ] End -->
	<!-- [ navigation menu ] start -->
	
    <?php $this->load->view('layout/nav_menu');?>
	<!-- [ Header ] start -->
	<?php $this->load->view('layout/header_topbar');?>



	<!-- [ Main Content ] start -->
	<div class="pcoded-main-container">
		<div class="pcoded-content">
			<!-- [ breadcrumb ] start -->
			<div class="page-header">
				<div class="page-block">
					<div class="row align-items-center">
						<div class="col-md-12">
							<div class="page-header-title">
								<h5 class="m-b-10">Dashboard Analytics</h5>
							</div>
							<ul class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
								<li class="breadcrumb-item"><a href="#!">Data Absensi Pegawau</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
			<!-- [ breadcrumb ] end -->
			<!-- [ Main Content ] start -->


            <?php

                $list_bulan = array_bulan();
                $bulan = $this->session->userdata('periode_bulan');
                $tahun = $this->session->userdata('periode_tahun');

                $periode = $tahun . '-' . $bulan;
                $periode = date('Y-m', strtotime($periode));
                $lastDate = date('t', strtotime($periode)) + 1;

                $nip = $this->session->userdata('nip');

                $pin = substr($nip, -4);
                $detailPegawai = $this->Absensi_model->detailPegawaiAbsen($pin);

                $id_pegawai = $detailPegawai[0]->id_pegawai;
                $shift = $detailPegawai[0]->shift;

                $pin = $detailPegawai[0]->pin;
                $nip = $detailPegawai[0]->nip;
                $nama_pegawai = $detailPegawai[0]->nama_pegawai;
                $dataRekap = $this->Presensi_model->getRekapAbsensiPegawai($id_pegawai, $periode);
                #print_array($);
                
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
                }

                   $data['id_pegawai_absen'] = $id_pegawai;
                   $data['pin'] = $pin;

                ?>



                                
                              <div class="row">
                                 <div class="col-md-12">
                                     <div class="card">
                                            <div class="card-body">
                                                <div class="row">
                                           
                                                        <div class="col-md-5">
                                                            <h5>
                                                                <?php echo $nama_pegawai ;?> 
                                                            
                                                                <br>
                                                                <small class="text-muted"><?php echo $nip ;?></small>
                                                            </h5> 

                                                            <br>
                                                            <form method="post" action="<?php echo base_url(); ?>absensi/create_session_periode" id="from_capaian_kinerja" style="margin-bottom:20px">
                                                                <select name="periode_bulan" class="form-control" style="width: 150px; float:left">
                                                                    <?php
                                                                    for ($a = 0; $a < count($list_bulan); $a++) {

                                                                        if ($bulan == $a) {
                                                                            echo '<option value="' . $a . '" selected>' . $list_bulan[$a] . '</option>';
                                                                        } else {
                                                                            echo '<option value="' . $a . '">' . $list_bulan[$a] . '</option>';
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>

                                                                <select name="periode_tahun" class="form-control" style="width: 100px; float:left; margin:0 10px">
                                                                    <?php
                                                                    for ($t = 2021; $t < 2025; $t++) {

                                                                        if ($tahun == $t) {
                                                                            echo '<option value="' . $t . '" selected>' . $t . '</option>';
                                                                        } else {
                                                                            echo '<option value="' . $t . '">' . $t . '</option>';
                                                                        }
                                                                    }



                                                                    ?>


                                                                </select>

                                                                <button type="submit" class="btn btn-info">Submit</button>
                                                            </form>

                                                            
                                                                    <button type="button" value="<?php echo $pin.'/'.$id_pegawai;?>"  data-bs-toggle="modal" data-bs-target="#modal-loading" class="btn-sinkron d-sm-inline-block">
                                                                    <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-download" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2"></path>
                                                                        <path d="M7 11l5 5l5 -5"></path>
                                                                        <path d="M12 4l0 12"></path>
                                                                        </svg>
                                                                    Sinkron Data Absensi
                                                                </button>

                                                                <div class="loader d-none">
                                                                     <img src="<?php echo base_url();?>assets/images/loading-orange.gif" width="60">
                                                                     Sedang mensinkronkan...
                                                                </div>
                                                            


                                                       </div>
                                                       <div class="col-md-7">
                                                            <h5>Data Rekap Absensi  </h5> <br>
                                                            <table class="table table-bordered table-sm">
                                                                <tr>
                                                                    <th width="150">
                                                                       <span class="text-primary"> Telat</span> <br>  <span class="text-muted"> <?php echo  $telat;?> Menit</span>

                                                                    </th>
                
                                                                    <th  width="150">
                                                                    <span class="text-info">Pulang Awal </span><br> <span class="text-muted"><?php echo  $pulang_awal;?> menit</span>
                                                                    </th>

                                                                    
                                                                    <th  width="150">
                                                                    <span class="text-warning">Izin </span><br> <span class="text-muted"><?php echo  $sakit;?> hari</span>
                                                                    </th>

                                                                    
                                                                    <th  width="150">
                                                                    <span class="text-warning">Sakit</span><br> <span class="text-muted"><?php echo  $izin;?> hari</span>
                                                                    </th>
                                                                   
                                                                </tr>
                                                               
                                                                <tr>
                                                                     
                                                                <th  width="150">
                                                                    <span class="text-success">Cuti</span><br> <span class="text-muted"><?php echo  $cuti;?> hari</span>
                                                                    </th>
                                                                    <th width="150">
                                                                       <span class="text-info"> DL  Awal</span> <br>  <span class="text-muted"><?php echo  $dl_awal;?> hari</span>

                                                                    </th>
                
                                                                    <th  width="150">
                                                                    <span class="text-info">DL Akhir </span><br> <span class="text-muted"><?php echo  $dl_akhir;?> hari</span>
                                                                    </th>

                                                                    
                                                                    <th  width="150">
                                                                    <span class="text-info">DL Penuh </span><br> <span class="text-muted"><?php echo  $dl_penuh;?> hari</span>
                                                                    </th>

                                                                   
                                                                   
                                                                </tr>
                                                            </table>

                                                       </div>
                                                    </div>
                                            </div>
                                         
                                     </div>
                             </div>

                    </div>


			<div class="row">

				
				<div class="col-xl-12 col-md-12">
				
                    <div class="card">

                    
						<div class="card-body">
							<div class="row align-items-center">
								<div class="col-12">
									<h5 class="text-secondary">DATA ABSENSI</h5>
									
                                    <hr>

                                    

                                   
                                    
                                    <?php echo $this->session->flashdata('msg_sinkron');?>

                           <table class="table-absensi">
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
                                                $bg_btn = 'bg-off';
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





                                           $shift_kerja =  '<span class="badge badge-outline '.$bg_btn.'" value="'.$tanggal.'/'.$id_pegawai.'/'.$t.'" > '.$kode_shift.'</span>';

                                        }else{
                                            $shift_kerja  = '-';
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
                                                                   
                                                                }else{
                                                                    $telat = 0;

                                                                    if($cekIzinSakit[0]->jns_absen==4){
                                                                        $absenMasuk = '<span class="badge bg-yellow-lt">IZIN</span>';
                                                                        $totalIzin = $totalIzin+1;
                                                                     
                                                                       
                                                                    }else{
                                                                        $absenMasuk = '<span class="badge bg-orange-lt">SAKIT</span>';
                                                                        $totalSakit = $totalSakit+1;
                                                                        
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
                                                                    $btn_input = '<span class="badge badge-outline '.$bg_btn.' input-absen" value="'.$tanggal.'" data-bs-toggle="modal" data-bs-target="#modal-input"> Input</span>';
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
                                                        <td class="text-center">' . $t . '</td>
                                                        <td class="text-center">' . $hari . '</td>
                                                        <td id="tr_'.$t.'" class="text-center">'. $shift_kerja.' </td>
                                                        <td class="text-secondary text-center">'.$jamMasuk  .'</td>
                                                        <td class="text-secondary  text-center">'.$jamPulang.'</td>
                                                        <td class="text-center">'.$absenMasuk.'</td>
                                                        <td class="text-center">'.$absenPulang.'</td>
                                                        <td class="text-center">'.$telat.'</td>
                                                        <td class="text-center">'. $p_awal.'</td>
                                                        <td style="text-align:left">'. $keterangan.'</td>
                                                       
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
                              
                              
                            </tr>


                            <input type="hidden" name="data_rekap" id="data_rekap" value="<?php echo $totalTelat.'/'.$totalPawal.'/'.$totalIzin.'/'.$totalSakit.'/'.$totalCuti.'/'.$totalDLA.'/'.$totalDLAK.'/'.$totalDLP;?>">
                      </tbody>
                    </table>



                    <div class="border m-2 p-4">

                        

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

                           

                             $arrayShiftKerja = array('OFF', 'P', 'S', 'M', 'PS', 'SM', 'SM-RUS', 'P-RUS', 'PSM');
                             $arrayJamKerja   = array('-', '6,5','6,5', '11', '11', '17,5', '16', '6,5', '24' );
                             $jumlahShift     = array($off_total, $p_total, $s_total,  $m_total, $ps_total, $sm_total,$sm_rus_total, $prus_total, $psm_total );
                             $jumlahTotalShift= array(0, $totalJamPagi, $totalJamSore,  $totalJamMalam, $totalJamPagiSore, $totalJamSoreMalam,$totalJamSoreMalamRusun, $totalJamPagiRusun, $totalJamPagiSoreMalam );
                        
                        
                        ?>


                                    <?php 
                                        if( $totalJamKerja != 0){
                                    ?>

                                <h4>REKAP DATA SHIFT</h4> <br>
                                        <div class="row">
                                                <div class="col-md-12">
                                                    <table class="table-absensi">
                                                        <tr>
                                                            <th>Nama Shift</th>
                                                            <th>Jam Kerja</th>
                                                            <th>Jumlah Shift</th>
                                                            <th>Total Jam</th>
                                                        </tr>

                                                        
                                                                <?php
                                                                    for ($i=0; $i < count($arrayShiftKerja ); $i++) { 
                                                                        echo '<tr>
                                                                                    <td>'.$arrayShiftKerja[$i].'</td>
                                                                                    <td>'.$arrayJamKerja[$i].' jam </td>
                                                                                    <td>'.$jumlahShift[$i].' </td>
                                                                                    <td>'.$jumlahTotalShift[$i].' </td>
                                                                                </tr>';
                                                                    }

                                                                ?>
                                                                
                                                                <tr>
                                                                    <th colspan="3">Total</th>
                                                                    <th><?php echo $totalJamKerja ;?> jam</th>
                                                                </tr>

                                                    </table>

                                                    
                                                </div>

                                        </div>
                                    <?php } ?>


                          
                    </div>
                                   

								</div>
								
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


<!--                 
                <div class="mymodal d-none">
                     <div class="mymodal-content">

                    
                        
                         <div class="mymodal-body">
                            <center>
                            <img src="<?php echo base_url();?>new_assets/images/loading_baru.gif" width="100px">
                            <h3>Loading....</h3>
                            <h6>Mohon menunggu, sedang melakukan sinkronisasi data absensi</h6>
                            </center>
                           
                         </div>
                     </div>
                </div>
                
               -->
				<!-- Latest Customers end -->
			</div>
			<!-- [ Main Content ] end -->
		</div>
	</div>


	</div>


	<!-- Warning Section Ends -->

	<!-- Required Js -->
	<script src="<?php echo base_url();?>new_assets/js/user_js/vendor-all.min.js"></script>
	<script src="<?php echo base_url();?>new_assets/js/user_js/plugins/bootstrap.min.js"></script>
	<script src="<?php echo base_url();?>new_assets/js/user_js/pcoded.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    


        <script>
                $(document).ready(function(){
                    $(".btn-warning").click(function(e){
                        $(".mymodal").show();
                    });


                    $(".btn-sinkron").click(function(e){
                        $(".loader").removeClass("d-none");
                        $.ajax({
                            type:"POST",
                            dataType:"html",
                            url:"<?php echo base_url();?>absensi/sinkron_absensi",
                            data:"",
                            success:function(msg){
                                toastr.success('Data absensi berhasil rekap'); 
                            
                              
                                window.location.reload();
                            }
                            
                        });
                    });

                  

                });

        </script>

</body>

</html>