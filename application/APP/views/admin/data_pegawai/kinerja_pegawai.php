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
                                <th>Terlambat</th>
                                <th>Sakit</th>  
                                <th>Izin</th> 
                                 <th>Cuti</th> 
                               
                                <th>Cuti bersalin</th>
                                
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
                                      

                                        
                                        $totalTelat = $this->Ekin_model->getDataCapaian($id_pegawai, '2023', 'telat');
                                        $totalIzin = $this->Ekin_model->getDataCapaian($id_pegawai, '2023', 'izin');
                                        $totalCuti = $this->Ekin_model->getDataCapaian($id_pegawai, '2023', 'cuti');
                                        
                                        

                                        echo ' <td style="text-align:right">' .$totalTelat. '</td>
                                        <td style="text-align:right">' .$totalIzin. '</td>
                                        <td></td>
                                        <td style="text-align:right">' .$totalCuti. '</td>
                                     

                                      
                                   </tr>
                                
                                ';




                         
                            }
                            ?>

                        </tbody>
                    </table>
</body>
</html>