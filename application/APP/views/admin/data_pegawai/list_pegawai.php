<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


<table class="table table-center text-nowrap " id="dataTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>TMT</th>
                                <th>NIK</th>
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

                            #print_array($data_pegawai);
                            for ($i = 0; $i < count($data_pegawai); $i++) {
                                # code...
                                $id_pegawai   = $data_pegawai[$i]->id_pegawai;
                                $nama         = $data_pegawai[$i]->nama;
                                $nip       = $data_pegawai[$i]->NIP;
                                $jabatan     = $data_pegawai[$i]->jabatan;
                                $puskesmas     = '';
                                $tgl_masuk      = $data_pegawai[$i]->tgl_masuk;


                                $status_kerja     = $data_pegawai[$i]->status_kerja;
                  
                                $shift         = '';
                                $gaji_pokok   = $data_pegawai[$i]->gaji_pokok;
                                $pengali   = $data_pegawai[$i]->pengkalian;
                                $pph21   = $data_pegawai[$i]->pph21;

                                $bpjs   = $data_pegawai[$i]->bpjs;
                                $bpjs_tk   = $data_pegawai[$i]->bpjs_tk;



                                $photo_pegawai = $this->Pegawai_model->getPhotoPegawai($nip);

                                $tkd_pokok = $gaji_pokok * $pengali;

                             
                          


                                echo '
                                    <tr>
                                        <td style="text-align:center">' . ($i + 1) . '</td>
                                        <td>' . format_semi($tgl_masuk) . '</td>
                                        <td>P ' . $nip . '</td>
                                        <td style="text-align:left">   ' . $nama . ' </td>
                                        <td>' . rupiah($gaji_pokok) . '</td>
                                        <td>' . $pengali . '</td>
                                        <td>' . rupiah($tkd_pokok) . '</td>
                                        <td>' . rupiah($pph21) . '</td>
                                        <td>' . rupiah($bpjs) . '</td>
                                        <td>' . rupiah($bpjs_tk) . '</td>
                        

                                    </tr>

                                                            ';
                            }
                            ?>

                        </tbody>
                    </table>
    
</body>
</html>