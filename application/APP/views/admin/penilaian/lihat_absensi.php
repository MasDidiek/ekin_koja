<!DOCTYPE html>
<html>
  <head>
      <title>Home</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@300&display=swap" rel="stylesheet">
  <style>
      .mytable{
        width: 800px;
        border-collapse: collapse;
      }

      .mytable th, td{
        font-family: 'Heebo', sans-serif;
        border: 1px solid #DDD;
        padding: 5px;
        text-align: center;
        font-size: 12px;
      }

      th{
        background-color: #EEE
      }
  </style>
  </head>

<body>


<?php

$bulan = $this->session->userdata('periode_bulan');
$tahun = $this->session->userdata('periode_tahun');

$id_pegawai = $detail_pegawai[0]->id_pegawai;

 if ($bulan == '') {
     $bulan   = date('m');
     $tahun   = date('Y');
 }

 $periode = $tahun . '-' . $bulan;

 echo 'Periode : '.$periode;

?>

<table class="mytable">

   <tr>
        <th>Hari</th>
        <th>Tanggal</th>
        <th>Jam Kerja</th>
        <th>Jam Absen <br />  (Masuk)</th>
        <th>Jam Absen <br />  (Keluar)</th>
        <th>Terlambat</th>
        <th>P. Awal</th>
   </tr>

  <?php


   $keterangan_absen = '';
       $lastDate = date('t', strtotime($periode)) + 1;

       for ($t = 1; $t < $lastDate; $t++) {

           $tanggal = $periode . '-' . $t;
           $date = date('Y-m-d', strtotime($tanggal));

           $absenMasuk  = $this->Absensi_model->getAbsenMasuk($pin, $date);
           $absenPulang = $this->Absensi_model->getAbsenPulang($pin, $date);


            $day = date('l', strtotime($tanggal));
            $day_no = date('N', strtotime($tanggal));

            $hari       = getNamahari($date);
            $harilibur  = $this->Absensi_model->hariLibur($tanggal);
            $telat =  0;
            $pc = 0;

            if($day_no < 6){
              if ($hari == 'Jumat') {
                   $shiftCode = 'REG-JUM';
                   $JamKerjaShift = $this->Absensi_model->getJamKerjaShift($shiftCode);
                   $jam_masuk_kerja =  $JamKerjaShift[0]->jam_masuk;
                   $jam_kerja =   $jam_masuk_kerja.' - '. $JamKerjaShift[0]->jam_pulang;

              } else {
                  $shiftCode = 'REG';
                  $JamKerjaShift = $this->Absensi_model->getJamKerjaShift($shiftCode);
                  $jam_masuk_kerja =  $JamKerjaShift[0]->jam_masuk;
                  $jam_kerja =   $jam_masuk_kerja.' - '. $JamKerjaShift[0]->jam_pulang;


              }

              if($absenMasuk == '-'){
                 $telat  = 300;
                 $izin   =  $this->Absensi_model->getIzin($id_pegawai, $date);
                 $sakit  =  $this->Absensi_model->getSakit($id_pegawai, $date);
                 $DLP    =  $this->Absensi_model->getAbsenDLP($id_pegawai, $date);

                 if($izin[0] == true){
                    $absenMasuk = $absenPulang = '<span class="text-warning">IZIN</span>';
                    $telat = 0;
                    $pc = 0;
                 }

                 if($sakit[0] == true){
                    $absenMasuk = $absenPulang = '<span class="text-warning">SAKIT</span>';
                    $telat = 0;
                    $pc = 0;
                 }


                 if($DLP[0] == true){
                    $absenMasuk = $absenPulang = '<span class="text-info">DL-PENUH</span>';
                    $telat = 0;
                    $pc = 0;
                 }


              }else{
                 $telat = hitungTelat($jam_masuk_kerja, $absenMasuk);
              }


            }else{
                $jam_kerja = '-';

            }



           if ($harilibur == '') {


           }else{

               $telat = 0;
               $pc = 0;
               $absenMasuk  = '<span class="text-info"><strong>'.$harilibur.'</strong></span>';
               $absenPulang = '<span class="text-info"><strong>'.$harilibur.'</strong></span>';
           }

           echo '
              <tr>
                <td> '.$hari.' </td>
                <td> '.format_view($date).' </td>
                <td> '.$jam_kerja.'  </td>
                <td> '.$absenMasuk.' </td>
                <td> '. $absenPulang.' </td>
                <td> '.$telat.' </td>
                <td> '.$pc.' </td>
              </tr>
           ';




       }

   ?>

</table>



 </body>
 </html>
