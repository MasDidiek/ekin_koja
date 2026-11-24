<!doctype html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">


    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>e-kinerja | Puskesmas Kecamatan Cilincing</title>
    <style>
        body {
            font-family: Arial;
            font-size: 15px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        table tr th {
            border: 1px solid #666;
            padding: 10px;
            background: #DCDCDC;
        }


        table tr td {
            border: 1px solid #666;
            padding: 6px 5px;
            text-align: center;
            font-size: 12px;
        }


        .main {
            width: 1000px;
            height: auto;
            padding: 20px;
            margin: 1% auto;
        }
    </style>


</head>

<body>

    <?php

    $tahun          = $this->session->userdata('periode_tahun');
    $bulan          = $this->session->userdata('periode_bulan');
    $id_pegawai = $this->uri->segment(4);

    $prd = $tahun . '-' . $bulan;

    $periode = date('Y-m', strtotime($prd));

    //print_array($this->session->userdata);

    $nama_bulan = getBulan($bulan);

    ?>
    <div class="main">
        <h3>Edit Shift Kerja</h3>
        <h5>Periode : <?= $nama_bulan; ?> <?= $tahun; ?></h5>
        <form method="post" action="<?php echo base_url(); ?>absensi/insertShift/<?php echo $id_pegawai; ?>">
            <table>
                <tr>
                    <th>Tanggal</th>
                    <th>Hari</th>
                    <th>Shift</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                </tr>



                <?php

                $nip = $this->session->userdata('nip');

                $pin = substr($nip, -4);
                // $detailPegawai = $this->Absensi_model->detailPegawaiAbsen($pin);

                //$id_pegawai = $detailPegawai[0]->id_pegawai;

                $last_date           = date('t', strtotime($periode));

                for ($i = 0; $i < $last_date; $i++) {
                    # code...
                    $tgl =  $i + 1;
                    $fullDate = $periode . '-' . $tgl;
                    $formatDate = format_db($fullDate);
                    $day = date('D', strtotime($formatDate));
                    $hari = format_hari($day);

                    $jam_masuk  = $this->Absensi_model->getJamAbsenMasuk($pin, $formatDate);
                    $jam_pulang = $this->Absensi_model->getJamAbsenPulang($pin, $formatDate);

                 

                    $shiftKerja = $this->Absensi_model->getShiftPegawai($id_pegawai, $formatDate);

                    echo ' <tr>
                    <td width="60"><input type="hidden" readonly name="date[]" value="' . $tgl . '"> ' . $tgl . '</td>
                    <td width="120">' . $hari . '</td>
                   
                    <td>
                      <select name="shift[]">';

                    for ($s = 0; $s < count($arrayShift); $s++) {
                        $shift = $arrayShift[$s]->kode_shift;


                        if ($shift == $shiftKerja) {
                            $select2 = 'selected';
                        } else {
                            $select2 = '';
                        }


                        echo '<option value="' . $shift . '" ' . $select2 . '>' . $shift . '</option>';
                    }
                    echo ' </select>
                        </td>
                        <td>' . $jam_masuk . '</td>
                        <td>' . $jam_pulang . '</td>';

                    echo ' </tr>';
                }
                ?>
                <button type="submit">Simpan</button>



            </table>
        </form>

    </div>
</body>

</html>