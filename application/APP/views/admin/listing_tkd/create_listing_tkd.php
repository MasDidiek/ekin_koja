
<!DOCTYPE html>
<html>
<head>
    <title>Datalist TKD</title>
<!-- base:css -->
<link rel="stylesheet" href="https://ekinerja-puskesmascilincing.jakarta.go.id/assets/calestial/font/typicons.css">
<link rel="stylesheet" href="https://ekinerja-puskesmascilincing.jakarta.go.id/assets/calestial/css/vendor.bundle.base.css">
<!-- endinject -->
<!-- plugin css for this page -->
<!-- End plugin css for this page -->
<!-- inject:css -->
<link rel="stylesheet" href="https://ekinerja-puskesmascilincing.jakarta.go.id/assets/calestial/css/style.css">
<!-- endinject -->
<link rel="shortcut icon" href="images/favicon.png" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap4.min.css">
 <style>
  .dt-button{
    background-color: #F8F8F8;
    border: 1px solid #EEE;
    padding: 8px 14px;
    display: inline-block;
    border-radius: 2px;
    color: #666;
  }

  .dt-button:hover{
    background-color: #EEE;
    border: 1px solid #999;
    color: #000;
  }

        *{
    margin:0;
    padding: 0;
    box-sizing: border-box;
}
html{
    height: 100%;
}
body{
    font-family: 'Segoe UI', sans-serif;;
    font-size: 1rem;
    line-height: 1.6;
    height: 100%;
}
.wrap {
    width: 95%;
    height: auto;
    margin:1% auto;
    border:1px solid #DDD;
    padding:20px;

  
}

table{
    width:100%;
    border-collapse:collapse;
}
table tr th, td{
     border:1px solid #EEE;
     padding:5px;
     font-size: 12px;
}

    </style>
</head>
<body>
    

        




    <div class="wrap">
      
            <div class="form-header">
                <h3>DATA LIST</h3>
               
            </div>

          
          
       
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

                            #print_array($data_tkd);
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
                                    <td class="sort-score" style="text-align:right !important"><?php echo noCommas($tkd_bruto); ?></td>
                                    <td class="sort-score" style="text-align:right !important"><?php echo noCommas($pegawai_baru); ?></td>
                                    <td class="sort-date" style="text-align:right !important"><?php echo noCommas($pph21); ?></td>
                                    <td class="sort-quantity" style="text-align:right !important"><?php echo noCommas($bpjs); ?></td>
                                    <td class="sort-progress" style="text-align:right !important"> <?php echo noCommas($bpjs_tk); ?> </td>
                                    <td class="sort-thp strong" style="text-align:right !important; font-weight:bold"> <?php echo noCommas($jumlahTotal); ?> </td>
                                    <td class="sort-thp strong" style="text-align:right !important; font-weight:bold"> <?php echo noCommas($lebih_bayar); ?> </td>
                                    <td class="sort-thp strong" style="text-align:right !important; font-weight:bold"> <?php echo noCommas($grandTotal); ?> </td>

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
         
          
                
    </div><!--/.wrap-->
</body>
   <!-- base:js -->
   <script src="https://ekinerja-puskesmascilincing.jakarta.go.id/assets/calestial/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page-->
  <!-- End plugin js for this page-->
  <!-- inject:js -->
  <script src="https://ekinerja-puskesmascilincing.jakarta.go.id/assets/calestial/js/off-canvas.js"></script>
  <script src="https://ekinerja-puskesmascilincing.jakarta.go.id/assets/calestial/js/hoverable-collapse.js"></script>
  <script src="https://ekinerja-puskesmascilincing.jakarta.go.id/assets/calestial/js/template.js"></script>
  <script src="https://ekinerja-puskesmascilincing.jakarta.go.id/assets/calestial/js/settings.js"></script>

  <!-- endinject -->

  <!-- End plugin js for this page -->
  <!-- Custom js for this page-->
  <script src="https://ekinerja-puskesmascilincing.jakarta.go.id/assets/calestial/js/dashboard.js"></script>
  <!-- End custom js for this page--></body>


<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap4.min.js"></script>
 <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>

 
     <script>
        //$('#dataTable').dataTable();

         $('#dataTable').dataTable( {

            dom: 'lBfrtip',
            lengthMenu: [
                [  50, -1 ],
                ['50', 'Show all' ]
            ],
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
            } );

         </script>
</html>