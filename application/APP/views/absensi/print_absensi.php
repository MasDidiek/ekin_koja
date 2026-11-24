<!doctype html>
<html class="no-js" lang="">

<head>
    <!--<![endif]-->
    <?php $this->load->view('master2/meta'); ?>
    <style>
        body {
            padding: 20px;
        }

        #box-absen {
            background-color: #FFF;
            width: 1000px;
            margin: 0 auto;
            border: 1px solid #EEE;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table tr th {
            padding: 10px;
            font-size: 14px;
            border: 1px solid #666;
        }

        table tr td {
            padding: 5px 8px !important;
            font-size: 14px;
            border: 1px solid #666;
            text-align: center;
        }

        #table-header table tr td {
            border: none;
            padding: 5px;
        }
    </style>

</head>

<body>


    <div id="box-absen">

        <?php


        $nip = $this->uri->segment(3);
        $id_pegawai = $this->uri->segment(4);


      


        // echo $nip;


        if ($nip == '') {
            $nip          = $detail_pegawai[0]->nip;
            $id_pegawai   = $detail_pegawai[0]->id_pegawai;
        }

        //echo $id_pegawai;

        $detailPegawai = $this->Pegawai_model->getDataPegawaiByNip($nip);


      //  print_array($detailPegawai);

        $shift = $detailPegawai[0]->shift;
        $nip = $detailPegawai[0]->nip;
        $nama = $detailPegawai[0]->nama;
        $id_validator = $detailPegawai[0]->id_validator;

        $detailValidator = $this->Pegawai_model->getDetailValidator($id_validator);
        $nip_validator = $detailValidator[0]->nip;
        $nama_validator = $detailValidator[0]->nama;
        $keterangan = $detailValidator[0]->keterangan;

        $bulan = $this->session->userdata('periode_bulan');
        $tahun = $this->session->userdata('periode_tahun');

        $periode = $tahun . '-' . $bulan;

        $today = date('d F Y');


        ?>

        <center>
            <h4>DAFTAR KEHADIRAN</h4>
        </center>

        <br>


        <div id="table-header">
            <table>
                <tr>
                    <td width="130" style="text-align:left ;">Nama</td>
                    <td width="30" style="text-align:left ;"> : </td>
                    <td style="text-align:left ;"><strong><?php echo $nama; ?></strong></td>
                </tr>
                <tr>
                    <td style="text-align:left ;">NIP</td>
                    <td style="text-align:left ;"> : </td>
                    <td style="text-align:left ;"><strong><?php echo $nip; ?></strong></td>
                </tr>
                <tr>
                    <td style="text-align:left ;">Periode</td>
                    <td style="text-align:left ;"> : </td>
                    <td style="text-align:left ;"><strong><?php echo date('F Y', strtotime($periode)); ?></strong></td>
                </tr>

            </table>
        </div>




        <br>
        <?php
        //print_array($this->session->userdata);
        // $nip = $this->session->userdata('nip');

        // $pin = substr($nip, -4);


        if ($shift == 0) {
            $this->load->view('absensi/admin/print_absensi_reguler');
        } else {
            $this->load->view('absensi/admin/print_absensi_shift');
        }


        ?>




        <div style="width:400px; margin-top:40px; background:#FFF; height:130px; float:left; text-align:center;">

            Dibuat Oleh, <br>

            <p>&nbsp;</p>
            <p>&nbsp;</p>
            <p>&nbsp;</p>
            <br>
            <h6>
                <?php echo  $nama; ?><br>
                NIP. <?php echo $nip; ?>
            </h6>
        </div>


        <div style="width:400px; background:#FFF; margin-top:20px; height:130px; float:right; text-align:center;">
            Jakarta, <?php echo format_full($today); ?><br><br>

            Mengetahui, <br>
            <?php echo $keterangan; ?>

            <p>&nbsp;</p>
            <p>&nbsp;</p>
            <h6><?php echo $nama_validator; ?> <br>
                NIP. <?php echo $nip_validator; ?></h6>
        </div>

    </div>
    <!--ajax result-->
    </div><!-- /#right-panel -->

    </div>

</body>

</html>