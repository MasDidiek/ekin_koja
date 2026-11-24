<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian Pegawai</title>
    <style>
         table{
            width:100%;
            border-collapse:collapse;
            font-size:12px;
         }

         table tr th{
            padding:5px;
            border:1px solid #666;
            text-align:center;
            background: #EEE;

         }
         table tr td{
            padding:5px;
            border:1px solid #666;
            text-align:center;

         }


         .header td{
            padding:5px;
            border:none;
            text-align:left;
         }
    </style>
</head>
<body>





<?php
#print_array($data_kinerja);
$id_pegawai   = $this->uri->segment(4);
$tahun          = $this->session->userdata('periode_tahun');
$bulan          = $this->session->userdata('periode_bulan');
$periode        = $tahun . '-' . $bulan;
$periode        = date('F Y', strtotime($periode));


$detailPegawai =  $this->Pegawai_model->getDetailDataPegawai($id_pegawai);
$nip            =  $detailPegawai[0]->NIP;
$nama_pegawai   =  $detailPegawai[0]->nama;
$jabatan        = $detailPegawai[0]->jabatan;

$unit_kerja = $detailPegawai[0]->puskesmas;
$id_validator = $detailPegawai[0]->id_validator;

$detailValidator =  $this->master_model->getDetValidator($id_validator);
$nip_validator            =  $detailValidator[0]->nip;
$nama_validator   =  $detailValidator[0]->nama;
$jabatan_validator        = $detailValidator[0]->jabatan;
$ket_validator        = $detailValidator[0]->ket;

if($jabatan_validator=='kasatpel_ukp'){
    $jab = 'Kasatpel UKP';
}else if($jabatan_validator=='kasatpel_ukm'){
    $jab = 'Kasatpel UKM';
}elseif($jabatan_validator=='kapuskel'){
    $jab = 'Kepala Puskesmas Kelurahan';
}else{
    $jab = 'Kasubbag TU';
}

?>


        <h3>Penilaian Aktifitas Pegawai</h3>

        <table class="header" style="width:500px; float:left">
              <tr>
                <td>Nama</td>
                <td>:</td>
                <td><?php echo $nama_pegawai ;?></td>
              </tr>
              <tr>
                <td>NIP</td>
                <td>:</td>
                <td><?php echo $nip ;?></td>
              </tr>
              <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td><?php echo $jabatan ;?></td>
              </tr>
              <tr>
                <td>Unit Kerja</td>
                <td>:</td>
                <td><?php echo $unit_kerja ;?></td>
              </tr>
              <tr>
                <td>Periode</td>
                <td>:</td>
                <td><?php echo $periode;?></td>
              </tr>
        </table>

        <table class="header" style="width:500px; float:right">
              <tr>
                <td>Nama Validator</td>
                <td>:</td>
                <td><?php echo $nama_validator ;?></td>
              </tr>
              <tr>
                <td>NIP</td>
                <td>:</td>
                <td><?php echo $nip_validator ;?></td>
              </tr>
              <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td><?php echo $jab  ;?></td>
              </tr>
              <tr>
                <td>Unit Kerja</td>
                <td>:</td>
                <td><?php echo $ket_validator ;?></td>
              </tr>
            
        </table>
        <div style="clear:both"></div>

        <br>

        <table>
            <tr>
                <th>No</th>
                <th width="100">Tanggal</th>
                <th>Nama Aktifitas</th>
                <th width="150">Jam</th>
                <th>Waktu Efektif (menit)</th>
                <th>Volume</th>
                <th>Total (menit)</th>
                <th>Deskripsi</th>
                <th  width="150">Status</th>
                <th> Tanggal Validasi</th>
            </tr>
            <?php
                $intDate = $data_kinerja[0]->tgl;
                echo '<tr>
                <th colspan="10" style="text-align:left">'.format_view($intDate).'</th>  
              </tr>';

                $totalInput = 0;
                for ($i=0; $i < count($data_kinerja) ; $i++) { 

                    $tgl = $data_kinerja[$i]->tgl;
                    $jns_kegiatan = $data_kinerja[$i]->jns_kegiatan;
                    $id_kegiatan = $data_kinerja[$i]->id_kegiatan;
                    $jam_mulai = $data_kinerja[$i]->jam_mulai;
                    $volume = $data_kinerja[$i]->volume;
                    $ket = $data_kinerja[$i]->ket;
                    $status = $data_kinerja[$i]->status;
                    $nama_kegiatan = $data_kinerja[$i]->nama_kegiatan;
                    $waktu = $data_kinerja[$i]->waktu;
                    $total = $waktu*$volume;
                    $jam_mulai = $data_kinerja[$i]->jam_mulai;
                    $jam_selesai = $data_kinerja[$i]->jam_selesai;

                    $totalInput = $totalInput+  $total ;


                    if ($status == 0) {
                        $flag = '<span class="badge badge-warning">Belum divalidasi</span>';
                    } elseif ($status == 1) {
                        $flag = '<span class="badge badge-success">Disetujui</span>';
                        $disable_approve = 'disabled';
                    } else {
                        $flag = '<span class="badge badge-danger">Ditolak</span>';
                        $disable_reject = 'disabled';
                    }

                    $jns = ($jns_kegiatan == 1 ? 'Kegiatan Utama' : 'Kegiatan Tambahan');

                    if($intDate <> $tgl){
                        echo '<tr>
                                  <th colspan="10" style="text-align:left">'.format_view($tgl).'</th>  
                                </tr>';


                    }

                    echo ' <tr>
                                <td>'.($i+1).'</td>
                                <td>'.format_view($tgl).'</td>
                                <td style="text-align:left"> '.$jns .' -  '.$nama_kegiatan.'</td>
                                <td>'.$jam_mulai .'  - '.$jam_selesai .'</td>
                                <td>'.$waktu.'</td>
                                <td>'. $volume.'</td>
                                <td>'.$total.'</td>
                                <td  style="text-align:left">'.$ket.'</td>
                                <td>'.$flag .'</td>
                                <td></td>
                            </tr>';


                          
                            $intDate = $tgl;
                }

        ?>


   
</table>


<br><br><br>
        <table  class="header" style="width:200px; float:left">
            <tr>
                <td>Total Input Kinerja</td>
                <td><?php echo rupiah($totalInput);?>  menit</td>
            </tr>
        </table>

        <table class="header" style="width:500px; float:right">
              <tr  height="100">
                <td style="text-align:center">Mengetahui, atasan yang bersangkutan</td>
              
              
              </tr>
              <tr height="100">
               
                <td  style="text-align:center">
                <?php echo $nama_validator ;?> <br>
                    <?php echo $nip_validator ;?></td>
              </tr>
          
            
        </table>
        <div style="clear:both"></div>

        <br>
    
</body>
</html>