<?php
$id_pegawai = $this->session->userdata('id_user');


$nama = $this->uri->segment(4);
$nama_pegawai = str_replace("-", " ", $nama);

$usergroup = $this->session->userdata('usergroup');
$nip = $detail_pegawai[0]->nip;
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


?>



<br>
<?php echo $this->session->flashdata('success_update'); ?>

<form action="<?php echo base_url(); ?>" method="post">
    <a href="<?php echo base_url(); ?>absensi/print_absen" class="btn btn-primary  btn-sm float-right" target="_blank">
        <i class="fa fa-print"></i> Print Absen</a>

        <a href="<?php echo base_url();?>absensi/sinkron_absensi" class="btn btn-warning btn-sm float-right  mx-1"  data-type="success" data-from="top" data-align="right">
                        <i class="fa fa-download"></i> Sinkron Data Absen
                    </a>
    <!-- 
    <a href="<?php //echo base_url(); 
                ?>absensi/sinkron_data_absen/<?php //echo  $pin . '/' . $id_pegawai_absen . '/user'; 
                                                ?>" class="btn btn-sm btn-warning pull-right mx-1">
        <i class="fa fa-download"></i> Sinkron Absen</a> -->




    <br><br>

    <table  ellspacing="0" class="mytable table-sm table-bordered text-center">
        <thead style="text-align: center">
            <tr>
                <th>Tanggal</th>
                <th>Hari</th>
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


            $t_izin = 0;
            $t_sakit = 0;
            $t_cuti = 0;
            $t_dl_penuh = 0;
            $t_dl_awal = 0;
            $t_dl_akhir = 0;
            $t_alpha = 0;


            $keterangan = '';
            for ($i = 0; $i < $lastDate; $i++) {

                $tgl = $i + 1;
                $fullDate    = $periode . '-' . $tgl;
                $formatDate  = format_db($fullDate);
                $day = date('D', strtotime($formatDate));
                $hari = format_hari($day);
                $jam_masuk   = $this->Absensi_model->getJamAbsenMasuk($pin, $formatDate);


                $jam_pulang  = $this->Absensi_model->getJamAbsenPulang($pin, $formatDate);

               #echo $formatDate.'- '. $jam_pulang;

                $cekAbsenKeluar      = false;
                $telat =  0;
                $pc =  0;


                if ($hari == 'Minggu' || $hari == 'Sabtu') {
                    $bg = '#fef5f5; color:#b33030';
                    $JamKerjaShift = $this->master_model->detailShiftByKode('OFF');
                    $jam_kerja_pegawai = '-';
                } else {
                    $bg = '#FFF';



                    if ($hari == 'Jumat') {
                        $JamKerjaShift = $this->master_model->detailShiftByKode('REG-JUM');
                    } else {
                        $JamKerjaShift = $this->master_model->detailShiftByKode('REG');
                    }

                    $keterangan = '';
                    $getHariLibur = $this->Absensi_model->hariLibur($formatDate);
                    if ($getHariLibur <> '') {
                        $jam_masuk = '<span class="text-danger fw-bold">Libur Nasional</span>';
                        $jam_pulang =  '<span class="text-danger fw-bold">Libur Nasional</span>';
                        $telat = 0;
                        $pc = 0;
                        $jam_kerja_pegawai = '-';
                    } else {

                        if ($bulan == 4) {
                            $jamMasuk    =  '08:00:00';
                            $jamPulang   =  '15:00:00';
                        } else {
                            $jamMasuk    = $JamKerjaShift[0]->jam_masuk;
                            $jamPulang   = $JamKerjaShift[0]->jam_pulang;
                        }

                        $jam_kerja_pegawai  = $jamMasuk . '-' . $jamPulang;

                        if ($jam_masuk == '-') {
                            $telat = 300;

                            $cekAbsenDL = $this->Absensi_model->cekAbsenDL($id_pegawai_absen, $formatDate);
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


                                // echo $id_pegawai;
                                $cekAbsenIzinSakit = $this->Absensi_model->cekAbsenIzin($id_pegawai_absen, $formatDate);

                                // print_array($cekAbsenIzinSakit);
                                $jam_masuk = $cekAbsenIzinSakit[0];
                        
                                $telat     = $cekAbsenIzinSakit[1];
                                $cekAbsenKeluar = $cekAbsenIzinSakit[2];  // true /  false. klo true berarti pc = 0 

                                // Test if string contains the word 
                                if (strpos($jam_masuk, 'IZIN') !== false) {
                                    $t_izin = $t_izin + 1;
                                }

                                if (strpos($jam_masuk, 'SAKIT') !== false) {
                                    $t_sakit = $t_sakit + 1;
                                }  // true /  false. klo true berarti pc = 0 


                            }
                        } else {
                            $telat = hitungTelat($jamMasuk, $jam_masuk);
                        }



                        if ($jam_pulang == '-') {

                            $cekDlAkhir = $this->Absensi_model->cekAbsenDLAkhir($id_pegawai_absen, $formatDate);

                            if ($cekDlAkhir) {

                                $isDL = $cekDlAkhir[0];
                                $keterangan = $cekDlAkhir[1];
                                $idDL = $cekDlAkhir[2];

                                if ($isDL == true) {
                                    $pc = 0;
                                    $jam_pulang = '<span class="text-success"><strong>DL-AKHIR</strong></span>';
                                } else {
                                    $pc = 150;
                                }
                            } else {
                                if ($cekAbsenKeluar) {
                                    $jam_pulang = $jam_masuk;
                                    $pc = 0;
                                } else {
                                    $pc = 150;
                                }
                            }
                        }
                    }
                }




                $cekIsoman = $this->Absensi_model->cekAbsenIsoman($id_pegawai_absen, $formatDate);


                if ($cekIsoman == true) {
                    $jam_masuk  = '<span class="text-success"><strong>ISOMAN</strong></span>';
                    $jam_pulang = '<span class="text-success"><strong>ISOMAN</strong></span>';
                    $telat = 0;
                    $pc = 0;
                }


                if (in_array($formatDate, $cekCuti)) {
                    $jam_masuk  = '<span class="text-success"><strong>CUTI</strong></span>';
                    $jam_pulang = '<span class="text-success"><strong>CUTI</strong></span>';
                    $telat = 0;
                    $pc = 0;
                }



                $totalTelat = $totalTelat + $telat;
                $totalPC    = $totalPC + $pc;


                echo '
                        <tr style="background:' . $bg . '">
                                <td>' . $tgl . '</td>
                                <td>' . $hari . '</td>
                                <td>' . $jam_kerja_pegawai . '</td>
                                <td>' . $jam_masuk . '</td>
                                <td>' . $jam_pulang . '</td>
                                <td>' . $telat . '</td>
                                <td>' . $pc . '</td>
                                <td>' . $keterangan . '</td>
                        </tr>';
            }
            ?>

            <tr>
                <td colspan="5"></td>
                <td align="center"><strong><?php echo $totalTelat; ?></strong></td>
                <td align="center"><strong><?php echo $totalPC; ?></strong></td>
                <td></td>
            </tr>

        </tbody>
    </table>

</form>