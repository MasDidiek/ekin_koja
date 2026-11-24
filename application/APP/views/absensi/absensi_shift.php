<?php
$id_pegawai = $this->session->userdata('id_user');


$nama = $this->uri->segment(4);
$nama_pegawai = str_replace("-", " ", $nama);

$usergroup = $this->session->userdata('usergroup');
$nip = $detail_pegawai[0]->NIP;
$pin       = substr($nip, -4);

$tahun          = $this->session->userdata('periode_tahun');
$bulan          = $this->session->userdata('periode_bulan');
$periode        = $tahun . '-' . $bulan;
$periode        = date('Y-m', strtotime($periode));
$lastDate       = date('t', strtotime($periode));
$firstDate      = $periode . '-01';

$dataCuti = $this->Absensi_model->getDataCutiPegawai($id_pegawai_absen, $periode);


$cekCuti = array();
for ($d = 0; $d < count($dataCuti); $d++) {
    $tanggal_cuti   = $dataCuti[$d]->tanggal;
    array_push($cekCuti, $tanggal_cuti);
}


$cekShiftKerja  = $this->Absensi_model->getShiftPegawai($id_pegawai_absen, $firstDate);


if ($cekShiftKerja == '') {
    $message_shift = '<div class="alert alert-warning"><strong>Warning!</strong> Shift Kerja Belum diatur, segera atur shift kerja anda. 
    <span class="closebtn" onclick="this.parentElement.style.display=\'none\';">&times;</span>  </div>';
    $alertShift = true;
} else {
    $message_shift = '';
    $alertShift = false;
}



?>






<br>
<?php
echo $message_shift;
echo $this->session->flashdata('success_update'); ?>


<div class="row">

    <div class="col-md-12 my-2">

        <a href="<?php echo base_url(); ?>absensi/print_absen" class="btn btn-primary float-right" target="_blank">
            <i class="fa fa-print"></i> &nbsp; Print Absen</a>

        <a href="<?php echo base_url(); ?>absensi/sinkron_absensi/<?php echo  $pin . '/' . $id_pegawai_absen . '/user'; ?>" class="btn btn-warning float-right mx-1">
            <i class="fa fa-download"></i> &nbsp; Sinkron Absen</a>

<!-- 
        <a href="<?php //echo base_url(); ?>absensi/edit_shift/<?php // echo  $pin . '/' . $id_pegawai_absen . '/user'; ?>" class="btn btn-success float-right">
            <i class="fa fa-pencil"></i> &nbsp; Edit Shift</a> -->

    </div>
</div>








<br><br>

<table  ellspacing="0" class="mytable table-sm table-bordered text-center">
    <thead style="text-align: center">
        <tr>
            <th>Tanggal</th>
            <th>Hari</th>
            <th>Shift</th>
            <th>Jam Kerja</th>
            <th>Masuk</th>
            <th>Keluar</th>
            <th>Terlambat</th>
            <th>P. Awal</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $totalTelat = 0;
        $totalPC = 0;


        $keterangan = '';
        for ($i = 0; $i < $lastDate; $i++) {

            $tgl = $i + 1;
            $fullDate    = $periode . '-' . $tgl;
            $formatDate  = format_db($fullDate);
            $day = date('D', strtotime($formatDate));
            $hari = format_hari($day);
            $jam_masuk   = $this->Absensi_model->getJamAbsenMasuk($pin, $formatDate);

         
            $jam_pulang  = $this->Absensi_model->getJamAbsenPulang($pin, $formatDate);

            $cekAbsenKeluar      = false;
            $shiftKerja          = $this->Absensi_model->getShiftPegawai($id_pegawai_absen, $formatDate);
            $jam_kerja_pegawai   = '-';
            $kode_shift          = '-';
            $jamMasuk            = '-';
            $jamPulang           = '-';
            $telat               =  300;
            $pc                  =  150;

            if ($shiftKerja <> '') {
                $JamKerjaShift = $this->master_model->detailShiftByKode($shiftKerja);
                if (empty($JamKerjaShift)) {
                    //masih pake sistem shift yang lama (SM-L), di sesuiakan yang baru
                    $kode_shift  = 'L-OFF'; //lepas OFF
                    $jamMasuk    = '00:00:00';
                    $jamPulang   = '07:30:00';

                    $jam_kerja_pegawai  = $jamMasuk . '-' . $jamPulang;
                } else {
                    $kode_shift  = $JamKerjaShift[0]->kode_shift;
                    $jamMasuk  = $JamKerjaShift[0]->jam_masuk;
                    $jamPulang  = $JamKerjaShift[0]->jam_pulang;

                    if ($kode_shift == 'OFF') {
                        $jam_kerja_pegawai   = $kode_shift;
                        $telat =  0;
                        $pc =  0;
                    } else {
                        $jam_kerja_pegawai  = $jamMasuk . '-' . $jamPulang;
                    }
                }
                $hitungTelat = true;
            } else {
                $telat =  300;
                $pc =  150;
                $hitungTelat = false;
            }


            if ($jam_masuk == '-') {
                if ($jam_kerja_pegawai == 'OFF') {
                    $telat = 0;
                } else {

                    if ($kode_shift == "L-OFF") {
                        $telat = 0;
                    } else {


                        $cekAbsenDL = $this->Absensi_model->cekAbsenDL($id_pegawai, $formatDate);
                        if (!empty($cekAbsenDL)) {
                            $jns_dl = $cekAbsenDL[0]->jns_dl;
                            $keterangan = $cekAbsenDL[0]->keterangan;
                            if ($jns_dl == 1) {
                                $jam_masuk = '<span class="text-success"><strong>DL-AWAL</strong></span>';
                                $telat = 0;
                            } else if ($jns_dl == 3) {
                                $jam_masuk = '<span class="text-success"><strong>DL-PENUH</strong></span>';
                                $jam_pulang = '<span class="text-success"><strong>DL-PENUH</strong></span>';
                                $telat = 0;
                                $cekAbsenKeluar = true; //klo true berarti pc = 0 
                            } else {
                                $telat = 300;
                            }
                        } else {



                            $cekAbsenIzinSakit = $this->Absensi_model->cekAbsenIzin($id_pegawai, $formatDate);

                            $jam_masuk  = $cekAbsenIzinSakit[0];
                            //$jam_pulang = $cekAbsenIzinSakit[0];
                            $telat     = 0;
                            $cekAbsenKeluar = $cekAbsenIzinSakit[2];  // true /  false. klo true berarti pc = 0 


                            if (strpos($jam_masuk, 'IZIN') !== false) {
                                $t_izin = $t_izin + 1;
                                $jam_pulang = $cekAbsenIzinSakit[0];
                            }

                            if (strpos($jam_masuk, 'SAKIT') !== false) {
                                $t_sakit = $t_sakit + 1;
                                $jam_pulang = $cekAbsenIzinSakit[0];
                            }
                        }

                        //$telat = 300;
                    }
                }
            } else {
                if ($jam_kerja_pegawai == 'OFF') {
                    $telat = 300;
                } else {
                    // echo $jam_kerja_pegawai;

                    if ($jam_kerja_pegawai == '' && $jamMasuk <> '-') {
                        $telat = 300;
                        $pc = 150;
                    } else {
                        $telat = hitungTelat($jamMasuk, $jam_masuk);
                    }
                }
            }


            if ($kode_shift == 'L-OFF' || $kode_shift == 'P' || $kode_shift == 'S' || $kode_shift == 'PS') {


                if ($jam_pulang == '-') {
                    $pc = 150;
                } else {
                    $pc = hitungPulangCepat($jamPulang, $jam_pulang);
                }
            } else {
                $pc = 0;
            }



            if ($hari == 'Minggu' || $hari == 'Sabtu') {
                $bg = '#fef5f5; color:#b33030';
            } else {
                $bg = '#FFF';
            }

            if (in_array($formatDate, $cekCuti)) {
                $jam_masuk  = '<span class="text-success"><strong>CUTI</strong></span>';
                $jam_pulang = '<span class="text-success"><strong>CUTI</strong></span>';
            }

            $cekIsoman = $this->Absensi_model->cekAbsenIsoman($id_pegawai_absen, $formatDate);

            if ($cekIsoman == true) {
                $jam_masuk  = '<span class="text-success"><strong>ISOMAN</strong></span>';
                $jam_pulang = '<span class="text-success"><strong>ISOMAN</strong></span>';
                $telat = 0;
                $pc = 0;
            }



            $totalTelat = $totalTelat + $telat;
            $totalPC    = $totalPC + $pc;


            echo '
                        <tr style="background:' . $bg . '">
                                <td>' . $tgl . '</td>
                                <td>' . $hari . '</td>
                                <td> ' . $kode_shift . '</td>      
                                <td>' . $jam_kerja_pegawai . '</td>
                                <td>' . $jam_masuk . '</td>
                                <td>' . $jam_pulang . '</td>
                                <td>' . $telat . '</td>
                                <td>' . $pc . '</td>
                                <td> </td>


                        </tr>';
        }
        ?>

        <tr>
            <td colspan="6"></td>
            <td align="center"><strong><?php echo $totalTelat; ?></strong></td>
            <td align="center"><strong><?php echo $totalPC; ?></strong></td>
            <td></td>
        </tr>

    </tbody>
</table>