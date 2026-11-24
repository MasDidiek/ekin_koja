<?php
$id_pegawai = $this->uri->segment(3);
$nama = $this->uri->segment(4);
$nama_pegawai = str_replace("-", " ", $nama);

$usergroup = $this->session->userdata('usergroup');
$nip = $detailPegawai[0]->nip;
$pin       = substr($nip, -4);

$tahun          = $this->session->userdata('periode_tahun');
$bulan          = $this->session->userdata('periode_bulan');
$periode        = $tahun . '-' . $bulan;
$periode        = date('Y-m', strtotime($periode));
$lastDate       = date('t', strtotime($periode));
$arrayShift = array('OFF', 'P', 'S', 'PS', 'SM', 'SM-L', 'M', 'M-L', 'PSM', 'PSM-L', 'REG', 'REG-JUM');

$dataCuti = $this->Absensi_model->getDataCutiPegawai($id_pegawai, $periode);
$cekCuti = array();
for ($d = 0; $d < count($dataCuti); $d++) {
    $tanggal_cuti   = $dataCuti[$d]->tanggal;
    array_push($cekCuti, $tanggal_cuti);
}

?>


<?php echo $this->session->flashdata('msg_update'); ?>


<table class="table-absen">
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

            $cekAbsenKeluar = false;
            $shiftKerja  = $this->Absensi_model->getShiftPegawai($id_pegawai, $formatDate);

            $JamKerjaShift = getJamKerjaShift($shiftKerja);

            if ($JamKerjaShift == '-') {
                $jamMasuk = '-';
                $jamPulang = '-';
                $jam_kerja_pegawai = 'OFF';
                $telat =  0;
            } else {
                $xplod = explode("-", $JamKerjaShift);
                $jamMasuk = trim($xplod[0]);
                $jamPulang = trim($xplod[1]);

                $jam_kerja_pegawai =  $jamMasuk . '-' . $jamPulang;
            }


            if ($jam_masuk == '-') {
                if ($jam_kerja_pegawai == 'OFF') {
                    $telat = 0;
                } else {

                    $pos = strpos($shiftKerja, "-L");
                    if ($pos == true) {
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
                            $jam_pulang = $cekAbsenIzinSakit[0];
                            $telat     = $cekAbsenIzinSakit[1];
                            $cekAbsenKeluar = $cekAbsenIzinSakit[2];  // true /  false. klo true berarti pc = 0 
                        }

                        // $telat = 300;
                    }
                }
            } else {
                if ($jam_kerja_pegawai == 'OFF') {
                    $telat = 300;
                } else {
                    $telat = hitungTelat($jamMasuk, $jam_masuk);
                }
            }




            if ($jam_pulang == '-') {
                if ($jam_kerja_pegawai == 'OFF') {
                    $pc = 0;
                } else {

                    $cekDlAkhir = $this->Absensi_model->cekAbsenDLAkhir($id_pegawai, $formatDate);
                    $cekStatusDL  = $cekDlAkhir[0];
                    $keterangan  = $cekDlAkhir[1];


                    if ($cekStatusDL) {
                        $pc = 0;
                        $jam_pulang = '<span class="text-success"><strong>DL-AKHIR</strong></span>';
                    } else {
                        if ($cekAbsenKeluar) {
                            $jam_pulang = $jam_masuk;
                            $pc = 0;
                        } else {
                            $pc = 150;
                        }
                    }


                    $pos = strpos($shiftKerja, "-L");
                    if ($pos == false) {
                        $pc = 0;
                    } else {
                        $pc = 150;
                    }
                }
            } else {
                if ($jam_kerja_pegawai == 'OFF') {
                    $pc = 150;
                } else {
                    $pc = hitungPulangCepat($jamPulang, $jam_pulang);
                }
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



            $totalTelat = $totalTelat + $telat;
            $totalPC = $totalPC + $pc;
            echo '
            <tr style="background:' . $bg . '">
                    <td>' . $tgl . '</td>
                    <td>' . $hari . '</td>
                    <td>' . $shiftKerja . ' </td>      
                    <td>' . $jam_kerja_pegawai . '</td>
                    <td  class="row-table" id="' . $formatDate . '">' . $jam_masuk . '</td>
                    <td class="row-table" id="' . $formatDate . '">' . $jam_pulang . '</td>
                    <td>' . $telat . '</td>
                    <td>' . $pc . '</td>
                    <td>' . $keterangan . '</td>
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