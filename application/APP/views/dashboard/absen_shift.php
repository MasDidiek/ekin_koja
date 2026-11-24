<div class="col-lg-12">
    <h4><strong>Absensi Kehadiran</strong> </h4>
    <hr>
    <?php

    $bulan_capaian   = $this->session->userdata('bulan_capaian');
    $tahun_capaian   = $this->session->userdata('tahun_capaian');

    $nama_bulan         = getBulan($bulan_capaian);
    $prd = $tahun_capaian . '-' . $bulan_capaian;

    $periode = date('Y-m', strtotime($prd));

    $last_date           = date('t', strtotime($periode));
    $isoman              = $this->Absensi_model->getDataIsoman($id_pegawai, $periode);


    echo 'Periode : <strong>' . $nama_bulan . ' ' . $tahun_capaian . '</strong>';
    ?>


    <a href="<?php echo  base_url() . 'absensi/print_absen/' . $pin . '/' . $id_pegawai; ?>" class="btn btn-info pull-right" target="_blank"><i class="fa fa-print"></i>
        Print</a>

    <a href="<?php echo  base_url() . 'absensi/edit_shift/' . $pin . '/' . $id_pegawai; ?>" class="btn btn-warning pull-right" target="_blank" style="margin-right:5px"><i class="fa fa-pencil"></i>
        Edit Shift</a>
    <br><br>


    <table class="table table-bordered table-sm">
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
            $today = date('Y-m-d');
            $arrayShift = array('OFF', 'P', 'S', 'PS', 'SM', 'SM-L', 'M', 'M-L', 'PSM', 'PSM-L', 'REG', 'REG-JUM');
            $sess_bulan = $this->session->userdata('bulan');
            $keteranganAbsen = '';


            $last_date           = date('t', strtotime($periode));
            $totalTelat  = 0;
            $totalPC     = 0;



            $isoman = $this->Absensi_model->getDataIsoman($id_pegawai, $periode);


            if (!empty($isoman)) {
                $tglDari    = $isoman[0]->tgl_dari;
                $tglSampai  = $isoman[0]->tgl_sampai;
                $tgl_dari   = strtotime($tglDari);
                $tgl_sampai = strtotime($tglSampai);
                $cekIsoman  = true;

                $totalIsoman = datediff('d', $tglDari, $tglSampai) + 1;
            } else {
                $tgl_dari   = '';
                $tgl_sampai   = '';
                $cekIsoman  = false;
                $totalIsoman = 0;
            }


            for ($a = 0; $a < $last_date; $a++) {

                $tgl = $a + 1;
                $fullDate = $periode . '-' . $tgl;
                $formatDate = format_db($fullDate);

                $day = date('D', strtotime($formatDate));
                $hari = format_hari($day);

                $jam_masuk  = $this->Absensi_model->getAbsenMasuk($pin, $formatDate);
                $jam_pulang = $this->Absensi_model->getAbsenPulang($pin, $formatDate);


                $DLP     = $this->Absensi_model->getAbsenDLP($id_pegawai, $formatDate);
                $DLakhir = $this->Absensi_model->getAbsenDLakhir($id_pegawai, $formatDate);
                $DLawal  = $this->Absensi_model->getAbsenDLawal($id_pegawai, $formatDate);
                $cuti    = $this->Absensi_model->getCuti($id_pegawai, $formatDate);
                $izin    = $this->Absensi_model->getIzin($id_pegawai, $formatDate);
                $sakit   = $this->Absensi_model->getSakit($id_pegawai, $formatDate);


                $shiftKerja = $this->Absensi_model->getShiftPegawai($id_pegawai, $formatDate);

                if ($hari == 'Minggu' || $hari == 'Sabtu') {
                    $bg = '#fef5f5; color:#b33030';
                } else {
                    $bg = '#FFF';
                }


                $JamKerjaShift = getJamKerjaShift($shiftKerja);
                if ($JamKerjaShift == '-') {
                    $jamMasuk = '-';
                    $jamPulang = '-';
                    $jam_kerja_pegawai = 'OFF';
                } else {
                    $xplod = explode("-", $JamKerjaShift);
                    $jamMasuk = $xplod[0];
                    $jamPulang = $xplod[1];

                    $jam_kerja_pegawai =  $jamMasuk . '-' . $jamPulang;
                }
                if ($shiftKerja == 'SM' || $shiftKerja == 'M' || $shiftKerja == 'P' || $shiftKerja == 'PS' || $shiftKerja == 'PSM' ||  $shiftKerja == 'REG') {
                    $countTelat = true;
                } else {
                    $countTelat = false;
                }

                if ($countTelat) {

                    if ($jam_masuk <> '-') {
                        $telat = hitungTelat($jamMasuk, $jam_masuk);
                    } else {
                        $telat = 300;
                    }
                } else {
                    $telat = 0;
                }

                if ($jam_kerja_pegawai <> 'OFF') {
                    $pc = hitungPulangCepat($jamPulang, $jam_pulang);
                } else {
                    $pc = 0;
                }


                if (strtotime($formatDate) >= strtotime($today)) {
                    $telat = 0;
                    $pc = 0;
                }


                if (!empty($DLP)) {
                    $jam_masuk  = ' <span class="text-success"> DL PENUH</span> ';
                    $jam_pulang  = ' <span class="text-success"> DL PENUH</span> ';

                    $telat = 0;
                    $pc = 0;
                    $keteranganAbsen = $DLP[1];
                }

                if (!empty($DLakhir)) {
                    $jam_pulang  = '<span class="text-success"> DL AKHIR</span> ';
                    $pc = 0;
                    $keteranganAbsen = $DLakhir[1];
                }

                if (!empty($DLawal)) {
                    $jam_masuk  = ' <span class="text-success"> DL AWAL</span> ';
                    $telat = 0;
                    $keteranganAbsen = $DLawal[1];
                }

                if (!empty($cuti)) {

                    $jam_masuk  = '<span class="text-primary">CUTI</span> ';
                    $jam_pulang  = '<span class="text-primary">CUTI</span> ';

                    $telat = 0;
                    $pc = 0;
                    $keteranganAbsen = $cuti[1];
                }

                if (!empty($izin)) {
                    $jam_masuk  = ' <span class="text-warning"> IZIN</span> ';
                    $jam_pulang  = ' <span class="text-warning"> IZIN</span> ';

                    $telat = 0;
                    $pc = 0;
                    $keteranganAbsen = $izin[1];
                }

                if (!empty($sakit)) {
                    $jam_masuk  = '<span class="text-warning"> SAKIT</span>';
                    $jam_pulang  = '<span class="text-warning"> SAKIT</span>';
                    $telat = 0;
                    $pc = 0;
                    $keteranganAbsen = $sakit[1];
                }


                $tgl_a = strtotime($formatDate);

                if ($cekIsoman == true) {
                    if ($tgl_a >= $tgl_dari && $tgl_a <= $tgl_sampai) {
                        $jam_masuk  = 'ISOMAN';
                        $jam_pulang = 'ISOMAN';
                        $telat = 0;
                        $pc = 0;
                    }
                }

                $totalTelat = $totalTelat + $telat;
                $totalPC =  $totalPC + $pc;

                echo '

                        <tr>
                        <td align="center">' . $tgl . ' <input type="hidden" name="tanggal[]" value="' . $formatDate . '"></td>
                        <td align="center">' . $hari . '</td>
                        <td align="center"> ' . $shiftKerja . ' </td>
                                
                     

                        <td align="center">' . $jam_kerja_pegawai . '</td>';

                if ($jam_masuk == '-') {
                    echo '<td align="center" class="add_absensi"> - </td>';
                } else {
                    echo '<td align="center">' . $jam_masuk . '</td>';
                }


                if ($jam_pulang == '-') {
                    echo '<td align="center" class="add_absensi"> - </td>';
                } else {
                    echo '<td align="center">' . $jam_pulang . '</td>';
                }

                echo '
                               <td align="center">' . $telat . '</td>
                                <td align="center">' . $pc . '</td>
                                <td align="left">' . $keteranganAbsen . '</td>
                           </tr>
                       ';

                $keteranganAbsen = '';
            } //end close loop

            ?>


        </tbody>


    </table>

</div>