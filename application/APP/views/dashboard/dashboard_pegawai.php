<!doctype html>
<html lang="en">

<head>
    <?php $this->load->view('master/meta'); ?>
    <style>
        #dashboard table tr td {
            background-color: #FFF;
            padding: 3px 5px;
            color: #333;
        }


        #pendapatan table tr td {

            padding: 3px 5px;
            color: #444;
        }


        #absensi table tr td {

            padding: 3px 5px;
            color: #666;
        }
    </style>
</head>

<body class=" layout-fluid">
    <div class="page">
        <?php $this->load->view('master/aside'); ?>

        <div class="page-wrapper">
            <div class="container-xl">

                <!-- Page title -->
                <div class="page-header d-print-none">
                    <div class="row g-2 align-items-center">
                        <div class="col">
                            <!-- Page pre-title -->
                            <div class="page-pretitle">
                                Overview
                            </div>
                            <h2 class="page-title">
                                <?php echo $title_page; ?>
                            </h2>
                        </div>
                        <!-- Page title actions -->

                    </div>
                </div>
            </div>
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


            if ($month < $bulanNow) {
                $day = date('t', strtotime($tgl_dari));
                // $tgl_sampai = $year.'-'.$month.'-'.$day;
            }

            $tgl_sampai = $year . '-' . $month . '-' . $day;
            $arrayBulan = array_bulan();


            //echo $bulan . ' - ' . $tahun;
            //print_array($data_pegawai);

            $id_pegawai = $data_pegawai[0]->id_pegawai;
            $nama = $data_pegawai[0]->nama;
            $nip = $data_pegawai[0]->nip;
            $nama_jabatan = $data_pegawai[0]->nama_jabatan;
            $tgl_masuk = $data_pegawai[0]->tgl_masuk;
            $gaji_pokok = $data_pegawai[0]->gaji_pokok;
            $pengali = $data_pegawai[0]->pengali;



            #print_array($data_tkd);


            if(!empty($data_tkd)){
              $tkd_pokok = $data_tkd[0]->tkd_pokok;

              $pph21 = $data_tkd[0]->pph21;
              $bpjs = $data_tkd[0]->bpjs_kes;
              $bpjs_tk = $data_tkd[0]->jamsostek;
            }else{
              $tkd_pokok = 0;
              $pph21 = 0;
              $bpjs = 0;
              $bpjs_tk = 0;
            }





            $totalCapaian = $this->Laporan_model->getTotalCapaian($id_pegawai, $bulan, $tahun);
            $tkd_bruto    = ($tkd_pokok * $totalCapaian) / 100;
            $totalPotongan = $pph21 + $bpjs + $bpjs_tk;
            $thp = $tkd_bruto - $totalPotongan;


            $data_kinerja = $this->Kinerja_model->getDataKinerja($id_pegawai, $bulan, $tahun);


            $input_kinerja = $data_kinerja['input'];
            $disetujui = $data_kinerja['disetujui'];
            $ditolak = $data_kinerja['ditolak'];


            $hariKerja =  $this->master_model->getJumlahHariKerja($bulan, $tahun);
            $jumlah_hari = $hariKerja[0]->jumlah_hari;

            $rekap_tkd   = $this->master_model->getDataRekapTKD($id_pegawai, $bulan, $tahun);
            //print_array($rekap_tkd);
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


            $totalMenitKerja    = $jumlah_hari * 300;
            $total_menit_cuti   = $cuti * 300;
            $total_menit_isoman = $pdp * 300;

            $menitEfektif     = $totalMenitKerja - $total_menit;

            $menitPenambah     =  $total_menit_cuti + $total_menit_isoman;
            $totalMenitCapaian = $disetujui + $menitPenambah;
            $min               = min($totalMenitCapaian, $menitEfektif);
            $capaian           = round(($min / $totalMenitKerja) * 100, 2);



            ?>


            <div class="page-body">
                <div class="container-xl">
                    <div class="row row-deck row-cards">
                        <div class="col-12">
                            <div class="card">


                                <div class="row p-4">
                                    <div class="col-md-12" id="dashboard">
                                        <table>
                                            <tr>
                                                <td width="100">Nama</td>
                                                <td width="20">:</td>
                                                <td class="strong"><?php echo $nama; ?></td>
                                            </tr>
                                            <tr>
                                                <td>NIP</td>
                                                <td>:</td>
                                                <td><?php echo $nip; ?></td>
                                            </tr>
                                            <tr>
                                                <td>Jabatan</td>
                                                <td>:</td>
                                                <td><?php echo $nama_jabatan; ?></td>
                                            </tr>
                                            <tr>
                                                <td>TMT</td>
                                                <td>:</td>
                                                <td><?php echo format_full($tgl_masuk); ?></td>
                                            </tr>

                                            <tr height="100">
                                                <td colspan="3">
                                                    <a href="<?php echo base_url(); ?>kinerja/kinerja_pegawai" class="btn btn-secondary">
                                                        Input Aktifitas
                                                    </a>
                                                    <a href="<?php echo base_url(); ?>absensi/my_absensi" class="btn btn-secondary">
                                                        Lihat Absensi
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>



                                    <hr>


                                    <div class="col-md-12 mb-2">


                                        <h3>PERHITUNGAN TUNJANGAN KINERJA (TKD)</h3>


                                        <form method="post" name="search" action="<?php echo EKIN; ?>dashboard/change_date" style="margin-bottom:20px">

                                            <select name="periode_bulan" class="form-control" style="width:140px; float:left; margin:0 10px 0 0">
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

                                            <button type="submit" class="btn btn-info">
                                                Submit
                                            </button>



                                        </form>

                                    </div>


                                    <div class="col-md-4" id="pendapatan">
                                        <table width="100%">


                                            <tr height="30">
                                                <th colspan="3" style="color: #214482; background:#d9e7ff; text-align:center">
                                                    PENDAPATAN</th>
                                            </tr>
                                            <tr>
                                                <td width="180">Gaji Pokok</td>
                                                <td width="20">:</td>
                                                <td align="right">Rp. <?php echo rupiah($gaji_pokok); ?></td>
                                            </tr>
                                            <tr>
                                                <td>Pengali</td>
                                                <td>:</td>
                                                <td align="right"><?php echo $pengali; ?> x</td>
                                            </tr>
                                            <tr>
                                                <td>TKD Pokok</td>
                                                <td>:</td>
                                                <td align="right">Rp. <?php echo rupiah($tkd_pokok); ?></td>
                                            </tr>

                                            <tr>
                                                <td>Total Capaian</td>
                                                <td>:</td>
                                                <td class="strong" align="right"><?php echo $totalCapaian; ?>%</td>
                                            </tr>

                                            <tr>
                                                <td>TKD Bruto<br> <small><i>( TKD Pokok x Total Capaian)</i></small></td>
                                                <td>:</td>
                                                <td class="strong" style="color:#333;" align="right">Rp. <?php echo rupiah($tkd_bruto); ?></td>
                                            </tr>
                                            <tr height="30">
                                                <th colspan="3" style="color: chocolate; background:#FFF"><br>POTONGAN</th>
                                            </tr>


                                            <tr>
                                                <td>PPH21</td>
                                                <td>:</td>
                                                <td align="right">Rp. <?php echo rupiah($pph21); ?></td>
                                            </tr>
                                            <tr>
                                                <td>BPJS Kesehatan</td>
                                                <td>:</td>
                                                <td align="right">Rp. <?php echo rupiah($bpjs); ?></td>
                                            </tr>

                                            <tr>
                                                <td>BPJS Ketenagakerjaan</td>
                                                <td>:</td>
                                                <td align="right">Rp. <?php echo rupiah($bpjs_tk); ?></td>
                                            </tr>

                                            <tr>
                                                <td>Total Potongan</td>
                                                <td>:</td>
                                                <td style="color: chocolate;" class="strong" align="right">Rp. <?php echo rupiah($totalPotongan); ?></td>
                                            </tr>


                                            <tr height="80" style="background-color: #f2fff3; ">
                                                <td style="color:darkgreen; font-size:14px">THP (Take Home Pay)<br> <small><i>( TKD Bruto - Total Potongan)</i></small></td>
                                                <td>:</td>
                                                <td class="strong" style="color:darkgreen; font-size:18px" align="right">Rp. <?php echo rupiah($thp); ?></td>
                                            </tr>

                                        </table>

                                    </div>




                                    <div class="col-md-4" id="absensi">
                                        <table width="100%">
                                            <tr height="30">
                                                <th colspan="3" style="color: #214482; background:#d9e7ff; text-align:center">
                                                    DATA ABSENSI</th>
                                            </tr>


                                            <tr>
                                                <td width="180">Terlambat</td>
                                                <td width="20">:</td>
                                                <td><?= $telat; ?> menit</td>
                                            </tr>
                                            <tr>
                                                <td width="180">Pulang Awal</td>
                                                <td width="20">:</td>
                                                <td><?= $p_awal; ?> menit</td>
                                            </tr>



                                            <tr height="30">
                                                <th colspan="3" style="color:orangered; background:#FFF"><br>Menit Pengurang</th>
                                            </tr>
                                            <tr>
                                                <td width="180">Terlambat</td>
                                                <td width="20">:</td>
                                                <td><?= $telat; ?> menit</td>
                                            </tr>
                                            <tr>
                                                <td width="180">Pulang Awal</td>
                                                <td width="20">:</td>
                                                <td><?= $p_awal; ?> menit</td>
                                            </tr>

                                            <tr>
                                                <td width="180">Izin</td>
                                                <td width="20">:</td>
                                                <td><?= $izin; ?> x 300 menit</td>
                                            </tr>
                                            <tr>
                                                <td width="180">Sakit</td>
                                                <td width="20">:</td>
                                                <td><?= $sakit; ?> x 300 menit</td>
                                            </tr>


                                            <tr>
                                                <td>Total Menit</td>
                                                <td>:</td>
                                                <td style="color: chocolate;" class="strong"> <?php echo rupiah($total_menit); ?> menit</td>
                                            </tr>

                                            <tr height="30">
                                                <th colspan="3" style="color:green; background:#FFF"><br>Menit Penambah</th>
                                            </tr>
                                            <tr>
                                                <td width="180">Cuti</td>
                                                <td width="20">:</td>
                                                <td><?= $cuti; ?> x 300 menit</td>
                                            </tr>

                                            <tr>
                                                <td width="180">Isolasi Mandiri</td>
                                                <td width="20">:</td>
                                                <td><?= $pdp; ?> x 300 menit</td>
                                            </tr>


                                            <tr height="30">
                                                <td>Total Menit</td>
                                                <td>:</td>
                                                <td style="color: green;" class="strong"> <?php echo rupiah($menitPenambah); ?> menit</td>
                                            </tr>


                                        </table>


                                    </div>

                                    <div class="col-md-4" id="absensi">
                                        <table width="100%">



                                            <tr height="30">
                                                <th colspan="3" style="color: #214482; background:#d9e7ff; text-align:center">
                                                    PERHITUNGAN CAPAIAN KINERJA</th>
                                            </tr>

                                            <tr>
                                                <td width="180">Jumlah Hari Kerja <Br>
                                                    <small><i>( <?= $bulan . ' / ' . $tahun; ?>)</i></small>
                                                </td>
                                                <td width="20">:</td>
                                                <td><span class="strong"><?= $jumlah_hari; ?></span> hari</td>
                                            </tr>

                                            <tr>
                                                <td width="180">Jumlah Menit Kerja </td>
                                                <td width="20">:</td>
                                                <td><span class="strong"><?= rupiah($jumlah_hari * 300) ?></span> menit</td>
                                            </tr>


                                            <tr>
                                                <td width="180">Total Menit Pengurang</td>
                                                <td width="20">:</td>
                                                <td><?= $total_menit; ?> menit</td>
                                            </tr>





                                            <tr height="40" style="background-color: #FFF;">
                                                <td>Total Menit Efektif</td>
                                                <td>:</td>
                                                <td class="strong" style="color:darkgreen; font-size:18px">
                                                    <?php echo rupiah($menitEfektif); ?> menit</td>
                                            </tr>



                                            <tr height="50">
                                                <th colspan="3" style="color:slateblue; background:#FFF">INPUT KINERJA</th>
                                            </tr>

                                            <tr>
                                                <td width="180">Jumlah Input Kinerja</td>
                                                <td width="20">:</td>
                                                <td><span class="strong"><?= rupiah($input_kinerja); ?></span> menit</td>
                                            </tr>
                                            <tr>
                                                <td width="180">Jumlah Disetujui</td>
                                                <td width="20">:</td>
                                                <td><span class="strong"><?= rupiah($disetujui); ?></span> menit</td>
                                            </tr>


                                            <tr>
                                                <td width="180">Total Menit Penambah</td>
                                                <td width="20">:</td>
                                                <td><?= rupiah($menitPenambah); ?> menit</td>
                                            </tr>


                                            <tr>
                                                <td width="180">Jumlah Menit Kegiatan</td>
                                                <td width="20">:</td>
                                                <td><span class="strong"><?= rupiah($disetujui + $menitPenambah); ?></span> menit</td>
                                            </tr>


                                            <tr height="50">
                                                <th colspan="3" style="color:slateblue; background:#FFF">CAPAIAN KINERJA</th>
                                            </tr>

                                            <tr>
                                                <td width="180">Nilai Aktifitas</td>
                                                <td width="20">:</td>
                                                <td><?= $capaian; ?> %</td>
                                            </tr>
                                            <tr>
                                                <td width="180">Bobot Aktifitas</td>
                                                <td width="20">:</td>
                                                <td><?= $bobot_aktifitas; ?> %</td>
                                            </tr>


                                            <tr>
                                                <td width="180">Perilaku</td>
                                                <td width="20">:</td>
                                                <td><?= $perilaku; ?> %</td>
                                            </tr>


                                            <tr>
                                                <td width="180">Serapan</td>
                                                <td width="20">:</td>
                                                <td><?= $serapan; ?> %</td>
                                            </tr>


                                            <tr height="30">
                                                <td>Total Capaian</td>
                                                <td>:</td>
                                                <td style="color: green;" class="strong"> <?php echo $totalCapaian; ?> %</td>
                                            </tr>

                                        </table>


                                    </div>

                                </div>
                                <!--row-->




                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <?php $this->load->view('master/footer'); ?>
        </div>
    </div>

    <!-- Libs JS -->
    <script src="<?php echo base_url(); ?>assets/tabler/dist/libs/list.js/dist/list.min.js" defer></script>
    <!-- Tabler Core -->
    <script src="<?php echo DIST_PATH; ?>js/tabler.min.js" defer></script>
    <script src="<?php echo DIST_PATH; ?>js/demo.min.js" defer></script>



</body>

</html>
