<?php

$tahun          = $this->session->userdata('periode_tahun');
$bulan          = $this->session->userdata('periode_bulan');

$id_pegawai = $this->uri->segment(4);


if ($id_pegawai == '') {
    $nip          = $this->session->userdata('nip');
    $pin       = substr($nip, -4);
    $detailPegawai = $this->Absensi_model->detailPegawaiAbsen($pin);

    $id_pegawai   = $detailPegawai[0]->id_pegawai;
}

$periode        = $tahun . '-' . $bulan;
$periode        = date('Y-m', strtotime($periode));
$lastDate       = date('t', strtotime($periode));

$dataCuti = $this->Absensi_model->getDataCutiPegawai($id_pegawai, $periode);
$cekCuti = array();
for ($d = 0; $d < count($dataCuti); $d++) {
    $tanggal_cuti   = $dataCuti[$d]->tanggal;
    array_push($cekCuti, $tanggal_cuti);
}



if ($id_pegawai == '') {
    $nip = $detail_pegawai[0]->nip;
    $id_pegawai = $detail_pegawai[0]->id_pegawai;
    $detailPegawai = $this->Pegawai_model->getDataPegawaiByNip($nip);
    $nama = $detailPegawai[0]->nama;
} else {
    $detailPegawai = $this->Absensi_model->detailPegawaiById($id_pegawai);
    $shift = $detailPegawai[0]->shift;
    $nip = $detailPegawai[0]->nip;
    $nama = $detailPegawai[0]->nama_pegawai;
}


//print_array($detailPegawai);


$pin = substr($nip, -4);
//print_array($this->session->userdata) 
?>
<table>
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


        $keterangan = '';
        for ($i = 0; $i < $lastDate; $i++) {

            $tgl = $i + 1;
            $fullDate    = $periode . '-' . $tgl;
            $formatDate  = format_db($fullDate);
            $day   = date('D', strtotime($formatDate));
            $hari = format_hari($day);
            $telat = 0;
            $pc = 0;

            $jam_masuk   = $this->Absensi_model->getJamAbsenMasuk($pin, $formatDate);
            $jam_pulang  = $this->Absensi_model->getJamAbsenPulang($pin, $formatDate);
            $getHariLibur = $this->Absensi_model->hariLibur($formatDate);


            $getJamKerja = getJamKerjaPegawai($hari);

            // print_array($getJamKerja);
            $bg = $getJamKerja['bg'];



            if ($bulan == 4) {
                $jamMasuk    =  '08:00:00';
                $jamPulang   =  '15:00:00';
            } else {
                $jamMasuk = $getJamKerja['jam_masuk'];
                $jamPulang = $getJamKerja['jam_pulang'];
            }

            $weekday = $getJamKerja['weekday'];


            $jam_kerja_pegawai = $jamMasuk . ' - ' . $jamPulang;
            $cekAbsenKeluar = false;
            $cekDlAkhir = false;


            $cuti = false;
            if (in_array($formatDate, $cekCuti)) {
                $jam_masuk  = '<span class="text-success"><strong>CUTI</strong></span>';
                $jam_pulang = '<span class="text-success"><strong>CUTI</strong></span>';
                $cuti = true;
            }


            if ($getHariLibur <> '') {
                $jam_masuk  = '<span class="text-danger fw-bold">' . $getHariLibur . '</span>';
                $jam_pulang =  '<span class="text-danger fw-bold">' . $getHariLibur . '</span>';
                $telat = 0;
                $pc = 0;
            } else {


                if ($weekday == true) {
                    $telat  = 0;
                    $pc     = 0;
                } else {
                    if ($jam_masuk == '-') {



                        $cekAbsenDL = $this->Absensi_model->cekAbsenDL($id_pegawai, $formatDate);

                        if (!empty($cekAbsenDL)) {
                            $jns_dl = $cekAbsenDL[0]->jns_dl;
                            $keterangan = $cekAbsenDL[0]->keterangan;
                            if ($jns_dl == 1) {
                                $jam_masuk = '<span class="text-success"><strong>DL-AWAL</strong></span>';
                                $telat = 0;
                            } else if ($jns_dl == 3) {
                                $jam_masuk = '<span class="text-success"><strong>DL-PENUH</strong></span>';
                                $telat = 0;
                                $cekAbsenKeluar = true; //klo true berarti pc = 0 
                            } else {
                                $telat = 300;
                            }
                        } else {

                            $cekAbsenIzinSakit = $this->Absensi_model->cekAbsenIzin($id_pegawai, $formatDate);
                            $jam_masuk = $cekAbsenIzinSakit[0];
                            $telat     = $cekAbsenIzinSakit[1];
                            $cekAbsenKeluar = $cekAbsenIzinSakit[2];  // true /  false. klo true berarti pc = 0 


                        }
                    } else {
                        if ($cuti == false) {
                            $telat = hitungTelat($jamMasuk, $jam_masuk);
                        } else {
                            $telat = 0;
                            $pc = 0;
                        }
                    } // close if jam masuk

                    if ($jam_pulang == '-') {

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
                    }
                } //close if weekdays or not
            }


            $cekIsoman = $this->Absensi_model->cekAbsenIsoman($id_pegawai, $formatDate);


            if ($cekIsoman == true) {
                $jam_masuk  = '<span class="text-success"><strong>ISOMAN</strong></span>';
                $jam_pulang = '<span class="text-success"><strong>ISOMAN</strong></span>';
                $telat = 0;
                $pc = 0;
            }
            $totalTelat = $totalTelat + $telat;
            echo '
            <tr style="background:' . $bg . '" class="row-table" id="' . $formatDate . '">
                    <td>' . $tgl . '</td>
                    <td>' . $hari . '</td>
                    <td>' . $jam_kerja_pegawai . '</td>
                    <td>' . $jam_masuk . '</td>
                    <td>' . $jam_pulang . '</td>
                    <td>' . $telat . '</td>
                    <td>' . $pc . '</td>
                    <td>' . $keterangan . '</td>
            </tr>';


            $keterangan  = '';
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