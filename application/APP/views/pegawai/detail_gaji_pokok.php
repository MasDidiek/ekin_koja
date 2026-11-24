<!doctype html>
<html lang="en">

<head>
    <?php $this->load->view('master/meta'); ?>
    <style>
        table {
            width: 100%;

        }

        tr th {
            border: 1px solid #CCC;
            padding: 5px;
            text-align: center;
        }

        tr td {
            border: 1px solid #CCC;
            padding: 5px;
            text-align: center;
        }

        .active-gaji {
            color: darkgreen;
            font-weight: bold;
            background-color: lightcyan;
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

            <div class="page-body">
                <div class="container-xl">
                    <div class="row row-deck row-cards">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Gaji Pegawai</h3>
                                </div>

                                <div class="row" style="padding: 20px;">
                                    <div class="col-md-12">
                                        <?php
                                        $id_pegawai     = $data_pegawai[0]->id_pegawai;
                                        $nama           = $data_pegawai[0]->nama;
                                        $nip            = $data_pegawai[0]->nip;
                                        $tgl_masuk      = $data_pegawai[0]->tgl_masuk;
                                        $id_pendidikan_pegawai     = $data_pegawai[0]->pendidikan;
                                        $gaji_pokok     = $data_pegawai[0]->gaji_pokok;



                                        $tahunKerja = date('Y', strtotime($tgl_masuk));
                                        $bulanKerja = date('n', strtotime($tgl_masuk));

                                        $tahun     = $this->session->userdata('periode_tahun');
                                        $bulan     = $this->session->userdata('periode_bulan');


                                        if ($tahun % 2 == 0) {
                                            $isEven = true;
                                        } else {
                                            $isEven = false;
                                        }

                                        $masa_kerja_pegawai = $tahun - $tahunKerja;
                                        $new_gaji_pokok = $this->Pegawai_model->getGajiPokokPegawai($masa_kerja_pegawai, $id_pendidikan_pegawai);




                                        ?>


                                        <h3>

                                            Nama : <?php echo $nama; ?> <br>
                                            NIP : <?php echo $nip; ?><br><br>
                                        </h3>
                                        <h4>
                                            TMT &nbsp; &nbsp; &nbsp; : <?php echo  format_full($tgl_masuk); ?> <br>
                                            Masa Kerja : <?php echo $masa_kerja_pegawai; ?> Tahun<br>

                                        </h4>

                                        <div style="font-size: 20px;">
                                            Gaji Pokok Saat ini : Rp. <strong><?php echo rupiah($gaji_pokok); ?></strong>
                                        </div>
                                        <br>



                                        <table>


                                            <tbody>

                                                <tr>
                                                    <th>Pendidikan</th>
                                                    <?php
                                                    $id_mk = array();
                                                    for ($i = 0; $i < count($masa_kerja); $i++) {
                                                        $id_masa_kerja = $masa_kerja[$i]->id;
                                                        $masaKerja = $masa_kerja[$i]->masa_kerja;
                                                        echo '<th>' . $masaKerja . '</th>';

                                                        $id_mk[] = array($id_masa_kerja);
                                                    }



                                                    ?>

                                                </tr>

                                                <?php


                                                for ($a = 0; $a < count($pendidikan); $a++) {
                                                    $id_pendidikan = $pendidikan[$a]->id;
                                                    $jenjang = $pendidikan[$a]->pendidikan;


                                                    echo '<tr>
                                                            <th>' . $jenjang . '</th>';
                                                    for ($l = 0; $l < count($id_mk); $l++) {
                                                        $id =  $id_mk[$l][0];
                                                        $gp = $this->master_model->getGajiPokok($id, $id_pendidikan);

                                                        if ($new_gaji_pokok == $gp) {
                                                            echo ' <td class="active-gaji">' . rupiah($gp) . '</td>';
                                                        } else {
                                                            echo ' <td>' . rupiah($gp) . '</td>';
                                                        }
                                                    }

                                                    echo '
                                                        </tr>';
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


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var options = {
                valueNames: ['sort-name', 'sort-tmt', 'sort-nik'],
                sortClass: 'table-sort',
                page: 20,
                pagination: true
            };

            var userList = new List('capaian', options);

        })
    </script>


</body>

</html>