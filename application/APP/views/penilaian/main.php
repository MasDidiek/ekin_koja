<!doctype html>
<html lang="en">

<head>
    <?php $this->load->view('master/meta'); ?>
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
                                    <h3 class="card-title">Penilaian Kinerja Pegawai oke</h3>
                                </div>

                                <div class="row">
                                    <div class="col-md-12 m-3">
                                        <form method="post" name="search" action="<?php echo EKIN; ?>penilaian/change_date">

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

                                            <a href="<?php echo base_url(); ?>penilaian/update_data_penilaian" class="btn btn-secondary">
                                                <i class="fa fa-refresh"></i> &nbsp; Update Data</a>

                                        </form>

                                    </div>
                                </div>


                                <div id="capaian" style="padding: 20px;">

                                    <div class="border-bottom py-2">
                                        <div class="d-flex">
                                            <div class="ms-auto text-muted">
                                                Search:
                                                <div class="ms-2 d-inline-block">
                                                    <input type="text" class="form-control form-control-sm search" aria-label="Search invoice">
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th style="text-align:center">#</th>

                                                <th><button class="table-sort" data-sort="sort-name">Nama</button></th>
                                                <th style="text-align:center">Inputan Kinerja</th>
                                                <th style="text-align:center">Disetujui </th>
                                                <th style="text-align:center">Ditolak </th>
                                                <th style="text-align:center">Persentase </th>
                                                <th style="text-align:center">Perilaku</th>
                                                <th style="text-align:center">Action</th>

                                            </tr>
                                        </thead>
                                        <tbody class="list">
                                            <?php


                                            if (strlen($bulan) == 1) {
                                                $bulan = '0' . $bulan;
                                            }

                                            $id_peg_kosong = '';
                                            $periode = $tahun . '-' . $bulan;
                                            $periode = date('Y-m', strtotime($periode));


                                            $no = 0;
                                            for ($i = 0; $i < count($data_pegawai); $i++) {
                                                # code...
                                                $id_pegawai =    $data_pegawai[$i]->id_pegawai;
                                                $nama =    $data_pegawai[$i]->nama;
                                                $nip                = $data_pegawai[$i]->nip;
                                                $newName             = upperCase($nama);
                                                $penilaian    = $this->Ekin_model->getrekap_penilaian_kinerja($id_pegawai, $periode);
                                                $totalinput   = $penilaian['total_input'];
                                                $disetujui    = $penilaian['disetujui'];

                                                if ($disetujui == 0) {
                                                    $persentase = 0;
                                                } else {
                                                    $persentase = round(($disetujui / $totalinput) * 100);
                                                }

                                                $no = $i + 1;

                                                if ($totalinput == 0) {
                                                    $id_peg_kosong .= $id_pegawai . ',';
                                                }



                                            ?>
                                                <tr>
                                                    <td style="text-align:center"><?php echo ($no); ?></td>

                                                    <td class="sort-name">
                                                        <?php echo $newName; ?>
                                                    </td>


                                                    <td style="text-align:right"> <?php echo rupiah($totalinput); ?></td>
                                                    <td style="text-align:right ">
                                                        <span class="text-success">
                                                            <?php echo rupiah($disetujui); ?>
                                                        </span>
                                                    </td>
                                                    <td style="text-align:right ">
                                                        <span class="text-danger">
                                                            <?php echo rupiah($penilaian['ditolak']); ?>
                                                        </span>
                                                    </td>
                                                    <td style="text-align:center; font-weight:bold">
                                                        <?php echo $persentase; ?>%
                                                    </td>
                                                    <td style="text-align:right">
                                                        <?php
                                                        if ($penilaian['total_perilaku'] < 1) {
                                                            echo $penilaian['total_perilaku'];
                                                        } else {
                                                            echo '<span style="color:green; font-weight:bold ">' . $penilaian['total_perilaku'] . '</span>';
                                                        }

                                                        ?>

                                                    </td>

                                                    <td style="text-align:right ">
                                                        <a href="<?php echo EKIN; ?>penilaian/aktivitas/<?php echo $id_pegawai . '/' . $bulan . '/' . $tahun; ?>" class="badge badge-info" style="color:#FFF">
                                                            <i class="fa fa-pencil"></i> Validasi Kinerja
                                                        </a>

                                                        &nbsp;
                                                        <a href="<?php echo EKIN; ?>penilaian/perilaku/<?php echo $id_pegawai; ?>" class="badge badge-warning" style="color:#FFF">
                                                            <i class="fa fa-pencil"></i> Nilai Perilaku
                                                        </a>

                                                    </td>


                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>

                                    <div class="card-footer d-flex align-items-center">
                                        <p class="m-0 text-muted">Showing <span>1</span> to <span>8</span> of <span>
                                                <?php
                                                echo count($data_pegawai);
                                                ?>
                                            </span> entries</p>
                                        <ul class="pagination m-0 ms-auto" style="height: 30px; ">

                                        </ul>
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
                valueNames: ['sort-name', 'sort-telat', 'sort-total'],
                sortClass: 'table-sort',
                page: 20,
                pagination: true
            };

            var userList = new List('capaian', options);

        })
    </script>


</body>

</html>