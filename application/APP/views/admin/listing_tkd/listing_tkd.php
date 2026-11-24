<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


<table id="dataTable" class="table table-sm table-striped">
					<thead>
						<tr>
							<th style="text-align:center" width="20">#</th>
							<th style="text-align:center">Nama</th>
							<th style="text-align:center">Jabatan</th>
							<th style="text-align:center">NPWP</th>
							<th style="text-align:center">TKD Pokok</th>
							<th style="text-align:center" width="50">Capaian</th>
							<th style="text-align:center">TKD Brutto</th>
                            <th style="text-align:center">< 3 bulan</th>
							<th style="text-align:center">PPH 21</th>
							<th style="text-align:center">BPJS Kesehatan 2%</th>
							<th style="text-align:center">Jamsostek 3%</th>
							<th style="text-align:center">Total</th>
                            <th style="text-align:center">Potongan</th>
                            <th style="text-align:center">Jumlah Diterima</th>
							<th style="text-align:center">No Rekening</th>
                            <th style="text-align:center">Note</th>



						</tr>
					</thead>

					<tbody>
              
                            <?php

                            print_array($data_tkd);
                            $totalBruto = 0;
                            $totalpph = 0;
                            $totalthp = 0;
                            $note = '';
                           
                            for ($a = 0; $a < count($data_tkd); $a++) {
                                $nama = $data_tkd[$a]->nama;
                                $tkd_pokok = $data_tkd[$a]->tkd_pokok;
                                $totalCapaian = $data_tkd[$a]->capaian;
                                $tkd_bruto  = $data_tkd[$a]->total_tkd;
                                $pph21      = $data_tkd[$a]->pph21;
                                $bpjs       = $data_tkd[$a]->bpjs_kes;
                                $bpjs_tk    = $data_tkd[$a]->jamsostek;
                                $thp        = $data_tkd[$a]->thp;
                                $masa_kerja = $data_tkd[$a]->masa_kerja;
                                $lebih_bayar = $data_tkd[$a]->lebih_bayar;
                                

                                $potongan = $bpjs+$bpjs_tk+$pph21;
                                
                                if($masa_kerja < 120){
                                    $pegawai_baru = round($tkd_bruto*75/100);
                                    $jumlahTotal =  $pegawai_baru- $pph21 - $bpjs - $bpjs_tk;

                                    
                                }else{
                                    $pegawai_baru = 0;
                                    $jumlahTotal =  $tkd_bruto- $pph21 - $bpjs - $bpjs_tk;
                                }
                                

                                $grandTotal = $jumlahTotal- $lebih_bayar;

                                $color = "color: green";
                                if ($totalCapaian < 95) {
                                    $color = "color: orange";
                                }

                                if ($totalCapaian < 90) {
                                    $color = "color: red";
                                }
                                $masa_kerja = $data_tkd[$a]->masa_kerja;

                              




                            ?>
                                <tr>
                                    <td class="sort-no" style="text-align:center"><?php echo ($a + 1); ?></td>
                                    <td class="sort-name" style="text-align:left !important">
                                      
                                            <?php echo ucwords(strtolower($nama)); ?>
                                    </td>
                                    <td class="sort-city" style="text-align:right !important"><?php echo $data_tkd[$a]->jabatan; ?></td>
                                    <td class="sort-city" style="text-align:right !important"><?php echo $data_tkd[$a]->npwp; ?></td>
                                    <td class="sort-city" style="text-align:right !important"><?php echo $tkd_pokok; ?></td>
                                    <td class="sort-type" style="text-align:center;  <?php echo  $color; ?>"><?php echo  $totalCapaian; ?> </td>
                                    <td class="sort-score" style="text-align:right !important"><?php echo rupiah($tkd_bruto); ?></td>
                                    <td class="sort-score" style="text-align:right !important"><?php echo rupiah($pegawai_baru); ?></td>
                                    <td class="sort-date" style="text-align:right !important"><?php echo rupiah($pph21); ?></td>
                                    <td class="sort-quantity" style="text-align:right !important"><?php echo rupiah($bpjs); ?></td>
                                    <td class="sort-progress" style="text-align:right !important"> <?php echo rupiah($bpjs_tk); ?> </td>
                                    <td class="sort-thp strong" style="text-align:right !important; font-weight:bold"> <?php echo rupiah($jumlahTotal); ?> </td>
                                    <td class="sort-thp strong" style="text-align:right !important; font-weight:bold"> <?php echo rupiah($lebih_bayar); ?> </td>
                                    <td class="sort-thp strong" style="text-align:right !important; font-weight:bold"> <?php echo rupiah($grandTotal); ?> </td>

                                    <td class="sort-city" style="text-align:right !important"><?php echo $data_tkd[$a]->no_rekening; ?></td>
                                    <td><?php echo $note ; ?></td>
                                </tr>

                            <?php } ?>

                      

                        </tbody>

                        
                        <tr>
                                <th colspan="6"> Total</th>

                                <th style="text-align:right !important"> <?php echo $totalBruto; ?></th>
                                <th style="text-align:right !important"><?php echo $totalpph; ?></th>
                                <th> </th>
                                <th> </th>
                                <th style="text-align:right !important"> <?php echo $totalthp; ?></th>
                                <th></th>
                            </tr>
                            

              
          </table>
    
</body>
</html>