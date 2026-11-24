<!doctype html>
<html class="no-js" lang="">
<!--<![endif]-->
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">

<head>
    <title>ekinerja - Puskesmas Cilincing</title>
    <meta name="description" content="Ela Admin - HTML5 Admin Template">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">

    <style>
        body {
            background-color: #F8F8F8;
            font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
        }

        .btn {
            cursor: pointer;
        }

        .btn-success {
            background-color: #1cd45e;
            color: #FFF;
            border: none;
            padding: 5px;
            border-radius: 3px;
            font-size: 12px;
        }

        input[type="text"] {
            border: 1px solid #DDD;
            padding: 5px;
        }

        .delete {
            color: #f00;
        }

        .form-control {
            border: 1px solid #DDD;
            padding: 5px;
            color: #666;
            width: 100%;
        }

        .btn_edit_absen,
        .btn_edit_jam {
            background-color: #F8F8F8;
            color: #333;
            border: none;
            padding: 5px;
            border-radius: 3px;
            font-size: 12px;
            border: 1px solid #CCC;
        }

        .text-success {
            background-color: palegreen;
            color: darkgreen;
        }

        .text-warning {
            background-color: lightsalmon;
            color: firebrick;
        }

        .container {
            width: 90%;
            margin: 2% auto;
            padding: 20px;
            background-color: #FFF;
            border: 1px solid #CCC;
        }

        .left {
            width: 70%;
            float: left;
            padding: 10px 0;
        }

        .right {
            width: 27%;
            float: left;
            padding: 10px;
            margin-left: 20px;


        }

        .box-edit {
            border: 1px solid #DDD;
            padding: 10px;
            margin-bottom: 20px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        table tr th {
            padding: 10px;
            border: 1px solid #DDD;
            text-align: center;
            font-size: 12px;
            background-color: #F8F8F8;
            color: midnightblue;
        }

        table tr td {
            padding: 5px;
            border-bottom: 1px solid #DDD;
            text-align: center;
            font-size: 12px;

            color: #666;
        }

        .box-edit td {
            border: none;
            text-align: left;
        }

        .alert {
            padding: 10px;
        }

        .alert-success {
            color: #149643;
            background-color: #d6f7e2;
            border: 1px solid #a5f8c3;
        }
    </style>

</head>

<body>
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

    $dataCuti = $this->Absensi_model->getDataCutiPegawai($id_pegawai, $periode);
    $cekCuti = array();
    for ($d = 0; $d < count($dataCuti); $d++) {
        $tanggal_cuti   = $dataCuti[$d]->tanggal;
        array_push($cekCuti, $tanggal_cuti);
    }

    ?>




    <div class="container">


        <h1>Edit Data Absen</h1>
        <hr>

        <?php echo $this->session->flashdata('success'); ?>

        <strong style="color: darkblue;">
            <?php echo $nama_pegawai; ?> -
            <?php echo $nip; ?></strong>
        <br>

        <div class="left">
            <table class="table-absen">
                <thead style="text-align: center">
                    <tr>
                        <th>Tanggal</th>
                        <th>Hari</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
                        <th>Terlambat</th>
                        <th>P. Awal</th>
                        <th>Keterangan</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $totalTelat = 0;
                    $totalPC = 0;



                    for ($i = 0; $i < $lastDate; $i++) {
                        $keterangan = '';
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
                        $bg = $getJamKerja['bg'];
                        $jamMasuk = $getJamKerja['jam_masuk'];
                        $jamPulang = $getJamKerja['jam_pulang'];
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
                                        $id = $cekAbsenDL[0]->id;
                                        $jns_dl = $cekAbsenDL[0]->jns_dl;
                                        $keterangan = $cekAbsenDL[0]->keterangan;
                                        if ($jns_dl == 1) {
                                            $jam_masuk = '<span class="text-success"><strong>DL-AWAL</strong></span>  <a href="' . base_url() . 'absensi/hapus_absen_dl/' . $id . '/' . $id_pegawai . '/' . $nama . '" class="delete"><i class="fa fa-trash"></i> </a>';
                                            $telat = 0;
                                        } else if ($jns_dl == 3) {
                                            $jam_masuk = '<span class="text-success"><strong>DL-PENUH</strong></span> 
                                            <a href="' . base_url() . 'absensi/hapus_absen_dl/' . $id . '/' . $id_pegawai . '/' . $nama . '" class="delete"><i class="fa fa-trash"></i> </a>';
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
                                    //print_array($cekDlAkhir);

                                    if (!empty($cekDlAkhir)) {
                                        $id  = $cekDlAkhir[2];
                                        $cekStatusDL  = $cekDlAkhir[0];
                                        $keterangan  = $cekDlAkhir[1];

                                        if ($cekStatusDL) {
                                            $pc = 0;
                                            $jam_pulang = '<span class="text-success"><strong>DL-AKHIR</strong></span>  <a href="' . base_url() . 'absensi/hapus_absen_dl/' . $id . '/' . $id_pegawai . '/' . $nama . '" class="delete"><i class="fa fa-trash"></i> </a>';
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
                            } //close if weekdays or not


                        }




                        $totalTelat = $totalTelat + $telat;
                        echo '
            <tr style="background:' . $bg . '" class="row-table" id="' . $formatDate . '">
                    <td>' . $tgl . '</td>
                    <td>' . $hari . '</td>
                    <td>' . $jam_masuk . '</td>
                    <td>' . $jam_pulang . '</td>
                    <td>' . $telat . '</td>
                    <td>' . $pc . '</td>
                    <td>' . $keterangan . '</td>
                    <td>
                     <button type="button" class="btn btn_edit_absen" value="' . $formatDate . '"><i class="fa fa-pencil"></i> Absen</button>
                     <button type="button" class="btn btn_edit_jam" value="' . $formatDate . '"><i class="fa fa-pencil"></i>  Jam</button>
                    </td>
            </tr>';


                        $keterangan  = '';
                    }
                    ?>

                    <tr>
                        <td colspan="4"></td>
                        <td align="center"><strong><?php echo $totalTelat; ?></strong></td>
                        <td align="center"><strong><?php echo $totalPC; ?></strong></td>
                        <td colspan="3"></td>
                    </tr>

                </tbody>
            </table>
        </div>
        <div class="right">



            <div class="box-edit">
                <form method="post" action="<?php echo base_url() . 'absensi/insertAbsen/' . $id_pegawai . '/' . $nama; ?>">
                    <h3>Edit Kehadiran</h3>


                    <table>
                        <tr>
                            <td>Tanggal</td>
                            <td>:</td>
                            <td> <input type="text" id="tgl2" name="tgl" class="form-control" style="width: 100px;" required></td>
                        </tr>
                        <tr>
                            <td>Jenis Absensi</td>
                            <td>:</td>
                            <td>
                                <select name="jns_absen" class="form-control">
                                    <option value="0">--Pilih Jenis Absen--</option>
                                    <option value="1">DL-AWAL</option>
                                    <option value="2">DL-AKHIR</option>
                                    <option value="3">DL-PENUH</option>
                                    <option value="4">IZIN</option>
                                    <option value="5">SAKIT</option>
                                    <option value="6">ALPHA</option>

                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>Keterangan Absen</td>
                            <td>:</td>
                            <td> <input type="text" name="keterangan" class="form-control"></td>
                        </tr>

                        <tr>
                            <td colspan="2"></td>
                            <td>

                                <button type="submit" class="btn btn-success" style="margin-right:6px">Simpan</button>
                            </td>
                        </tr>
                    </table>




                </form>

            </div>




            <div class="box-edit">

                <form method="post" action="<?php echo base_url() . 'absensi/jam_absen_manual/' . $pin . '/' . $id_pegawai . '/' . $nama; ?>">
                    <h3>Edit Jam Absen</h3>

                    <table>
                        <tr>
                            <td>Tanggal</td>
                            <td>:</td>
                            <td><input type="text" id="tgl" name="tgl" class="form-control" style="width: 100px;" required></td>
                        </tr>
                        <tr>
                            <td>Jam Absen</td>
                            <td>:</td>
                            <td><input type="text" name="jam_masuk" class="form-control" style="width: 100px;"> &nbsp;&nbsp;
                                <input type="text" name="jam_pulang" class="form-control" style="width: 100px;">
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2"></td>
                            <td>

                                <button type="submit" class="btn btn-success" style="margin-right:6px">Simpan</button>
                            </td>
                        </tr>
                    </table>

                </form>

            </div>

            <div class="box-edit">
                <?php


                for ($b = 1; $b < 31; $b++) {
                    $tgl = $periode . '-' . $b;
                    $date = format_db($tgl);


                    $data = $this->Absensi_model->getRawAbensi($pin, $date);


                    echo '
                    <form method="post" action="' . base_url() . 'absensi/delete_select_absen/' . $pin . '/' . $nama . '">
                    
                    <div class="col-md-3 border mt-2"> 
                        <h3><div style="background:#EEE">' . format_slash($date) . '
                        <button type="submit" class="btn btn-danger float-right">Delete Selected</button></div> 
                        </h3><br>

                
                            <table class="table">';
                    for ($d = 0; $d < count($data); $d++) {
                        $id = $data[$d]->id;
                        $tanggal = $data[$d]->tanggal;
                        $status = $data[$d]->status;

                        if ($status == 0) {
                            $flag = '<span class="badge badge-success">MSK</span>';
                            $status_baru = 1;
                        } else {
                            $flag = '<span class="badge badge-warning">PLG</span>';
                            $status_baru = 0;
                        }


                        echo '<tr>
                                        <td>' . $tanggal . ' </td>
                                        <td>' . $flag . ' </td>
                                        <td><a href="' . base_url() . 'absensi/ubah_status_absen/' . $pin . '/' . $id . '/' . $status_baru . '/' . $nama . '" class="badge badge-info">Ubah</a> 
                                        <a href="' . base_url() . 'absensi/hapus_absen/' . $pin . '/' . $id . '/' . $nama . '" class="badge badge-danger">Hapus</a> </td>
                                        <td>
                                            <input type="checkbox" name="id_absen[]" value="' . $id . '">
                                        </td>

                                    </tr>';
                    }
                    echo
                    ' 
                   
                    </table>
                    </div>
                    </form>';
                }
                ?>
            </div>

        </div>
        <div style="clear: both;"></div>
    </div>

    <div style="clear: both;"></div>
    </div>
</body>

<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>
<script>
    $(document).ready(function() {

        $(".btn_edit_absen").click(function() {
            var tanggal = $(this).val();
            $("#tgl2").val(tanggal);

        });

        $(".btn_edit_jam").click(function() {
            var tanggal = $(this).val();
            $("#tgl").val(tanggal);

        });


    });
</script>

</html>