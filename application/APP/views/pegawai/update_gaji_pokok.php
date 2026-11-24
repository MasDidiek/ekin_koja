<!doctype html>
<html lang="en">

<head>
    <?php $this->load->view('master/meta'); ?>
    <style>
        table {
            width: 100%;

        }

        tr td {
            padding: 5px;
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
                                        $tahun     = $this->session->userdata('periode_tahun');
                                        $bulan     = $this->session->userdata('periode_bulan');


                                        if ($tahun % 2 == 0) {
                                            $isEven = true;
                                        } else {
                                            $isEven = false;
                                        }

                                        $arrayBulan = array_bulan();

                                        if ($this->session->flashdata('info_success') <> '') {
                                            echo '<div class="alert alert-success">'  . $this->session->flashdata('info_success') . '   </div>';
                                        }

                                        ?>

                                        <form method="post" name="search" action="<?php echo base_url(); ?>pegawai/change_date">

                                            <select name="periode_bulan" class="form-control" style="width:180px; float:left; margin:0 10px 0 0">
                                                <option value="0">Semua</option>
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

                                        <p>&nbsp;</p>
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>TMT</th>
                                                    <th>Masa Kerja</th>
                                                    <th>Nama</th>
                                                    <th>Gaji Pokok</th>
                                                    <th>Gaji Pokok Baru</th>
                                                    <th>Pengali</th>
                                                    <th>Besaran TKD</th>
                                                    <th>BPJS </th>
                                                    <th>BPJS TK</th>
                                                    <th>Update</th>

                                                </tr>
                                            </thead>
                                            <tbody class="list">


                                                <?php


                                                //print_array($data_pegawai);
                                                $no = 0;
                                                for ($i = 0; $i < count($data_pegawai); $i++) {
                                                    # code...
                                                    $id_pegawai     = $data_pegawai[$i]->id_pegawai;
                                                    $nama           = $data_pegawai[$i]->nama;
                                                    $nip            = $data_pegawai[$i]->nip;
                                                    $tgl_masuk      = $data_pegawai[$i]->tgl_masuk;
                                                    $pendidikan            = $data_pegawai[$i]->pendidikan;


                                                    $gaji_pokok   = $data_pegawai[$i]->gaji_pokok;
                                                    $pengali   = $data_pegawai[$i]->pengali;


                                                    $bpjs   = $data_pegawai[$i]->bpjs;
                                                    $bpjs_tk   = $data_pegawai[$i]->bpjs_tk;

                                                    $tkd_pokok = $gaji_pokok * $pengali;


                                                    $tahunKerja = date('Y', strtotime($tgl_masuk));
                                                    $bulanKerja = date('n', strtotime($tgl_masuk));


                                                    if ($tahunKerja % 2 == 0) {
                                                        $isEven2 = true;
                                                    } else {
                                                        $isEven2 = false;
                                                    }


                                                    $masa_kerja = $tahun - $tahunKerja;
                                                    if ($isEven == $isEven2) {


                                                        $new_gaji_pokok = $this->Pegawai_model->getGajiPokokPegawai($masa_kerja, $pendidikan);
                                                        if ($new_gaji_pokok >  $gaji_pokok) {
                                                            $classTD = 'class="text-success"';
                                                        } else if ($new_gaji_pokok <  $gaji_pokok) {
                                                            $classTD = 'class="text-danger"';
                                                        } else {
                                                            $classTD = '';
                                                        }

                                                        $no = $no + 1;
                                                        echo '
                                                                <tr>
                                                                    <td style="text-align:center">' . $no . '</td>
                                                                    <td class="sort-tmt">' . format_semi($tgl_masuk) . '</td>
                                                                    <td class="sort-name">' . $masa_kerja . ' thn</td>
                                                                    <td class="sort-name"> 
                                                                    <a href="' . base_url() . 'pegawai/detail_gaji_pokok/' . $id_pegawai . '">' . $nama . '</a> </td>
                                                                    
                                                                    <td>' . rupiah($gaji_pokok) . '</td>
                                                                    <td ' . $classTD . '>' . rupiah($new_gaji_pokok) . '</td>
                                                                    <td>' . $pengali . '</td>
                                                                    <td>' . rupiah($tkd_pokok) . '</td>
                                                                    <td>' . rupiah($bpjs) . '</td>
                                                                    <td>' . rupiah($bpjs_tk) . '</td>
                                                                    <td><a href="' . base_url() . 'pegawai/update_gaji_pokok_pegawai/' . $id_pegawai . '/' . $new_gaji_pokok . '"" class="btn btn-sm btn-success">Update</a></td>
                                                                    
                                                                </tr>
                                
                                                                ';
                                                    }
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