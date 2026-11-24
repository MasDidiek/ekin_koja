<!DOCTYPE html>
<html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Document</title>
      
            <style>
                table{
                    border-collapse:collapse;
                    
                }

                table tr th, td{
                    border:1px solid #CCC;
                    padding:5px;
                    font-family:Arial;
                    font-size:12px;
                }
            </style>
        </head>
    <body>

    <section>
       



        <main>

          
                <table class="pure-table pure-table-horizontal" border="1">

                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>NIP</th>
                                    <th>NAME</th>
                                    <th>TKD POKOK</th>
                                    <th>CAPAIAN</th>
                                    <th>TKD BRUTO</th>
                                    <th>PPH21</th>
                                    <th>BPJS </th>
                                    <th>BPJS TK</th>
                                    <th>TOTAL</th>
                                 
                                </tr>
                            </thead>
                            <tbody>
                                <?php

                                #print_array($data_tkd);
                                $totalBruto = 0;
                                $totalpph = 0;
                                $totalthp = 0;
                                for ($a = 0; $a < count($data_tkd); $a++) {
                                    $nama = $data_tkd[$a]->nama;
                                    $tkd_pokok = $data_tkd[$a]->tkd_pokok;
                                    $totalCapaian = $data_tkd[$a]->capaian;
                                    $tkd_bruto = $data_tkd[$a]->total_tkd;
                                    $pph21 = $data_tkd[$a]->pph21;
                                    $bpjs = $data_tkd[$a]->bpjs_kes;
                                    $bpjs_tk = $data_tkd[$a]->jamsostek;
                                    $thp = $data_tkd[$a]->thp;
                                    $nip = $data_tkd[$a]->nip;


                                    $color = "color: green";
                                    if ($totalCapaian < 95) {
                                        $color = "color: orange";
                                    }

                                    if ($totalCapaian < 90) {
                                        $color = "color: red";
                                    }
                                    $totalBruto = $totalBruto + $tkd_bruto;
                                    $totalpph = $totalpph + $pph21;
                                    $totalthp = $totalthp + $thp;

                                ?>
                                    <tr>
                                        <td class="sort-no" style="text-align:center"><?php echo ($a + 1); ?></td>
                                        <td class="sort-city" style="text-align:right !important">' <?php echo $nip; ?></td>
                                        <td class="sort-name" style="text-align:left !important">
                                           
                                                <?php echo ucwords(strtolower($nama)); ?>
                                        </td>
                                        <td class="sort-city" style="text-align:right !important"><?php echo rupiah($tkd_pokok); ?></td>
                                        <td class="sort-type" style="text-align:center;  <?php echo  $color; ?>"><?php echo  $totalCapaian; ?> %</td>
                                        <td class="sort-score" style="text-align:right !important"><?php echo rupiah($tkd_bruto); ?></td>
                                        <td class="sort-date" style="text-align:right !important"><?php echo rupiah($pph21); ?></td>
                                        <td class="sort-quantity" style="text-align:right !important"><?php echo rupiah($bpjs); ?></td>
                                        <td class="sort-progress" style="text-align:right !important"> <?php echo rupiah($bpjs_tk); ?> </td>
                                        <td class="sort-thp strong" style="text-align:right !important; font-weight:bold"> <?php echo rupiah($thp); ?> </td>
                                        
                                    </tr>

                                <?php } ?>

                            </tbody>

                            <tr>
                                <th colspan="4"> Total</th>

                                <th style="text-align:right !important"> <?php echo rupiah($totalBruto); ?></th>
                                <th style="text-align:right !important"><?php echo rupiah($totalpph); ?></th>
                                <th> </th>
                                <th> </th>
                                <th style="text-align:right !important"> <?php echo rupiah($totalthp); ?></th>
                            </tr>
                        </table>

                        </div>
        </main>
    </section>




          




            </body>


        <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
        <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>


 

</html>