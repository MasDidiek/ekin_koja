<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pajak</title>

    <style>
        table{
            width: 100%;
            border-collapse: collapse
        }

        tr th, td{
            border: 1px solid #CCC;
            padding: 5px;
        }
    </style>
</head>
<body>
    


<h3>Data Pajak</h3>

                    <table class="table table-center text-nowrap " id="dataTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIP</th>
                                <th>Nama</th>
                                <?php
                                        for ($i=1; $i < 13; $i++) { 

                                            echo ' <th>'.$i.'</th>';
                                        }

                                ?>
                               
            
                                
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
                             

                              

                                echo '
                                 <tr>
                                         <td style="text-align:center">' . ($i + 1) . '</td>
                                         <td>' . $nip . '</td>
                                         <td style="text-align:left"> ' . $nama . '</td>';
                                         for ($b=1; $b < 13; $b++) { 

                                            $prd     = '2023-'.$b;
                                            $periode = date('Y-m', strtotime($prd));

                                            $rekapPajak = $this->Ekin_model->getDataPajak($nip, $periode);
                                            if(!empty($rekapPajak)){
                                                $pjk = rupiah($rekapPajak[0]->pph21);
                                            }else{
                                                $pjk = '-';
                                            }

                                            echo ' <td style="text-align:right">' .$pjk . '</td>';
                                           
                                        }

                                      
                                 echo '</tr>
                                
                                ';




                         
                            }
                            ?>

                        </tbody>
                    </table>
</body>
</html>