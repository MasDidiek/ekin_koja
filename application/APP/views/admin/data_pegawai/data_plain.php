<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pegawai</title>
</head>
<body>

<table border="1">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>No Rekening</th>
                                                        <th>Nama</th>

                                                        <th>Gaji Pokok</th>
                                                        <th>Pengali</th>
                                                        <th> TKD</th>
                                                        <th> PPh21</th>
                                                        <th>BPJS </th>
                                                        <th>BPJS TK</th>
                                                      
                                                      
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <?php

                                                    //print_array($data_pegawai);
                                                    $periode = '2023-02';
                                                    for ($i = 0; $i < count($data_pegawai); $i++) {
                                                        # code...
                                                        $id_pegawai   = $data_pegawai[$i]->id_pegawai;
                                                        $nama         = $data_pegawai[$i]->nama;
                                                        $nip       = $data_pegawai[$i]->NIP;
                                                        $no_rekening       = $data_pegawai[$i]->no_rekening;
                                                        $jabatan     = $data_pegawai[$i]->jabatan;
                                                        $puskesmas     = '';
                                                        $tgl_masuk      = $data_pegawai[$i]->tgl_masuk;


                                                        $status_kerja     = $data_pegawai[$i]->status_kerja;
                                                    
                                                        $shift         = '';
                                                        $gaji_pokok   = $data_pegawai[$i]->gaji_pokok;
                                                        $pengali   = $data_pegawai[$i]->pengkalian;

                                                        $pph21   = $this->master_model->getPajakpph21($nip, $periode);
                                                        #$pph21   = $data_pegawai[$i]->pph21;

                                                        $bpjs   = $data_pegawai[$i]->bpjs;
                                                        $bpjs_tk   = $data_pegawai[$i]->bpjs_tk;



                                                        $tkd_pokok = $gaji_pokok * $pengali;
                                                     
                                                        echo '
                                                                <tr>
                                                                    <td style="text-align:center">' . ($i + 1) . '</td>
                                                                    <td>' . $no_rekening . '</td>
                                                                 
                                                                    <td style="text-align:left"> ' . $nama . ' </td>

                                                                    <td>' . rupiah($gaji_pokok) . '</td>
                                                                    <td>' . $pengali . '</td>
                                                                    <td>' . rupiah($tkd_pokok) . '</td>
                                                                    <td>' . rupiah($pph21) . '</td>
                                                                    <td>' . rupiah($bpjs) . '</td>
                                                                    <td>' . rupiah($bpjs_tk) . '</td>
                                                                    

                                                                </tr>';
                                                    }
                                                    ?>

                                                </tbody>
                                            </table>

    
</body>
</html>