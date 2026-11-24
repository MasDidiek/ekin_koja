<?php
$id_validator_session = $this->session->userdata('id_validator_session');
$id_validator = $this->session->userdata('id_user');
$usergroup = $this->session->userdata('usergroup');
$tahun     = $this->session->userdata('periode_tahun');
$bulan     = $this->session->userdata('periode_bulan');
$day = date('d');
$month = $bulan;
$year = $tahun;

$bulanNow = date('m');
$now = date('Y-m-d');


$tgl_dari = $year . '-' . $month . '-01';

if ($usergroup == 4) {
    $id_validator_session = $id_validator;
}


if ($month < $bulanNow) {
    $day = date('t', strtotime($tgl_dari));
    // $tgl_sampai = $year.'-'.$month.'-'.$day;
}

$tgl_sampai = $year . '-' . $month . '-' . $day;

$arrayBulan = array_bulan();

?>


<div class="page-body">
    <div class="container-xl">
        <div class="row row-deck row-cards">

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Capaian Kinerja</h3>
                    </div>

                    <div class="row">
                        <div class="col-md-12 m-3">
                            <form method="post" name="search" action="<?php echo EKIN; ?>capaian_kinerja_pegawai/change_date">

                                <select name="periode_bulan" class="form-control" style="width:180px; float:left; margin:0 10px 0 0">
                                    <?php
                                    for ($b = 0; $b < 13; $b++) {
                                        if ($bulan == $b) {
                                            $slc = 'selected="selected"';
                                        } else {
                                            $slc = '';
                                        }
                                        echo ' <option value="' . $b . '" ' . $slc . '>' . $arrayBulan[$b] . '</option>';
                                    }
                                    ?>
                                </select>
                                <select name="periode_tahun" class="form-control" style="width:90px; float:left;  margin-right:5px">
                                    <?php
                                    for ($c = 2019; $c < 2025; $c++) {
                                        if ($tahun == $c) {
                                            $sl = 'selected="selected"';
                                        } else {
                                            $sl = '';
                                        }
                                        echo ' <option value="' . $c . '" ' . $sl . '>' . $c . '</option>';
                                    }
                                    ?>
                                </select>
                                <?php
                                // print_array($validator);

                                if ($id_validator == 355) //272 id pegawai (bu Nur)
                                {
                                ?>
                                    <select name="id_validator_session" class="form-control" style="width:300px; float:left;  margin-right:5px">
                                        <option value="0">Semua</option>
                                        <?php
                                        for ($i = 0; $i < count($validator); $i++) {

                                            $id_validator = $validator[$i]->id_pegawai;
                                            $nama_validator = $validator[$i]->nama;
                                            if ($id_validator == $id_validator_session) {
                                                $sl_val = 'selected="selected"';
                                            } else {
                                                $sl_val = '';
                                            }
                                            echo ' <option value="' . $id_validator . '" ' . $sl_val . '>' . $nama_validator . '</option>';
                                        }
                                        ?>
                                    </select>

                                <?php } ?>
                                <button type="submit" class="btn btn-info">
                                    Submit
                                </button>

                            </form>

                        </div>
                    </div>


                    <div class="table-responsive py-2">
                        <table class="table-custom" id="bootstrap-data-table-export">

                            <thead>
                                <tr>
                                    <th style="text-align:center">#</th>
                                    <th style="text-align:center">Nama</th>
                                    <th style="text-align:center">Cuti</th>
                                    <th style="text-align:center">Izin</th>
                                    <th style="text-align:center">Sakit</th>
                                    <th style="text-align:center">Telat</th>
                                    <th style="text-align:center">P. Awal</th>
                                    <th style="text-align:center">Alpa</th>

                                    <th style="text-align:center">Kinerja</th>
                                    <th style="text-align:center">Perilaku</th>
                                    <th style="text-align:center">Serapan</th>
                                    <th style="text-align:center">Total</th>

                                    <th style="text-align:center">Action</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php


                                for ($a = 0; $a < count($data_pegawai); $a++) {

                                    $nama = $data_pegawai[$a]->nama;

                                    $id_pegawai = $data_pegawai[$a]->id_pegawai;
                                    $nip = $data_pegawai[$a]->nip;
                                    $status_kerja = $data_pegawai[$a]->status_kerja;



                                    $rekap_tkd   = $this->master_model->getDataRekapTKD($id_pegawai, $bulan, $tahun);

                                    if (!empty($rekap_tkd)) {
                                        $nilai_aktifitas  = $rekap_tkd[0]->nilai_aktifitas;;
                                        $bobot_aktifitas  = $rekap_tkd[0]->bobot_aktifitas;
                                        $perilaku = $rekap_tkd[0]->perilaku;
                                        $serapan = $rekap_tkd[0]->serapan;
                                        $total = $rekap_tkd[0]->total;
                                        $pdp = $rekap_tkd[0]->pdp;
                                        $izin = $rekap_tkd[0]->izin;
                                        $p_awal = $rekap_tkd[0]->p_awal;
                                        $cuti = $rekap_tkd[0]->cuti;
                                        $sakit = $rekap_tkd[0]->sakit;
                                        $telat = $rekap_tkd[0]->telat;
                                        $alpa = $rekap_tkd[0]->alpa;
                                        $total_menit = $rekap_tkd[0]->total_menit;
                                    } else {
                                        $nilai_aktifitas  = 0;
                                        $bobot_aktifitas  = 0;
                                        $perilaku = 0;
                                        $serapan = 0;
                                        $total = 0;
                                        $pdp = 0;
                                        $izin = 0;
                                        $p_awal = 0;
                                        $cuti = 0;
                                        $sakit = 0;
                                        $telat = 0;
                                        $alpa = 0;
                                        $total_menit = 0;
                                    }

                                    $izinSakit = $izin + $sakit;


                                    //print_array($rekap_tkd);

                                    $pin             = substr($nip, -4);


                                    $detailPegawai   = $this->Absensi_model->detailPegawaiAbsen($pin);
                                    $id_pegawai2 = $detailPegawai[0]->id_pegawai; //id_pegawai dari database e-absensi

                                    if ($status_kerja == 3) {
                                        $cuti_nifas = '<span class="text-warning pull-right">CB</span>';
                                    } else {
                                        $cuti_nifas = '';
                                    }

                                    $td_style1 = '';
                                    if ($izin <> 0) {
                                        $td_style1 = 'font-weight:bold; color:#F00';
                                    }

                                    $td_style2 = '';
                                    if ($sakit <> 0) {
                                        $td_style2 = 'font-weight:bold; color:#F00';
                                    }

                                    if ($total > 95) {
                                        $classText = 'text-success';
                                    } else if ($total <= 95 && $total >= 80) {
                                        $classText = 'text-warning';
                                    } else {
                                        $classText = 'text-danger';
                                    }

                                    if ($alpa <> 0) {
                                        $classAlpa = 'color:#F00; font-weight:bold';
                                    } else {
                                        $classAlpa = '';
                                    }


                                    echo '
                                                            <tr>
                                                                <td  style="text-align:center;">' . ($a + 1) . '
                                                                <span id="status_update' . $id_pegawai . '"></span>
                                                                </td>

                                                                <td>
                                                                    <a href="' . base_url() . 'capaian_kinerja_pegawai/capaian_pegawai/' . $id_pegawai . '/' . url_title(strtolower($nama)) . '">' . $nama . '</a>
                                                                    ' . $cuti_nifas . '
                                                                </td>
                                                                <td style="text-align:center;"><strong>' .  $cuti . '</strong></td>
                                                                <td style="text-align:center; ' . $td_style1 . ' ">' . $izin . '</td>
                                                                <td style="text-align:center; ' . $td_style2 . '">' . $sakit . '</td>
                                            <td style="text-align:center"><a href="' . base_url() . 'absensi/lihat_absensi_pegawai/' . $id_pegawai . '/' . url_title($nama) . '">' . $telat . '</a></td>
                                            <td style="text-align:center">' . $p_awal . '</td>
                                                                <td style="text-align:center; ' . $classAlpa . '">' . $alpa . '</td>
                                                                
                                                                <td style="text-align:center">' . $bobot_aktifitas . '</td>
                                                                <td style="text-align:center">' . $perilaku . '</td>
                                                                <td style="text-align:center">' . $serapan . '</td>
                                                                <td  style="text-align:center" class="' . $classText . '"><strong>' . $total . '</strong></td>
                                                                <td style="text-align:center">
                                                                <a href="' . base_url() . 'capaian_kinerja_pegawai/updateSingleData/' . $id_pegawai . '/' . $id_pegawai2 . '/' . url_title(strtolower($nama)) . '" class="badge badge-success" style="color:#FFF">Update</a></td>
                                                            </tr>

                                                            ';
                                }

                                ?>
                            </tbody>
                        </table>

                    </div>


                </div>
            </div>
        </div>
    </div>
</div>