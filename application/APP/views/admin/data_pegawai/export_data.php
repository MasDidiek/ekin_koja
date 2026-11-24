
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
                                <th>No</th>
                               
                                <th>TMT</th>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Status</th>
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
                                $status     = $data_pegawai[$i]->status;
                                $tgl_masuk      = $data_pegawai[$i]->tgl_masuk;


                                $status_kerja     = $data_pegawai[$i]->status_kerja;
                          
                                $gaji_pokok   = $data_pegawai[$i]->gaji_pokok;
                                $pengali   = $data_pegawai[$i]->pengkalian;
                                $pph21   = $data_pegawai[$i]->pph21;

                                $bpjs   = $data_pegawai[$i]->bpjs;
                                $bpjs_tk   = $data_pegawai[$i]->bpjs_tk;

                                $tkd_pokok = $gaji_pokok * $pengali;

                                #nerja-puskesmascilincing.jakarta.go.id/uploads/photo_profile/10202719911119201604146.jpg

                                if($status==4){
                                    $statu_kawin = 'K0';
                                }else if($status==3){
                                    $statu_kawin = 'K1';
                                }else if($status==2){
                                    $statu_kawin = 'K2';
                                }else{
                                    $statu_kawin = 'K3';
                                }

                                echo '
                                    <tr>
                                        <td style="text-align:center">' . ($i + 1) . '</td>
                                      
                                        <td>' . format_semi($tgl_masuk) . '</td>
                                        <td> ' . $nip . '</td>

                                        <td style="text-align:left"> ' . $nama . ' </td>
                                        <td style="text-align:center">'.$statu_kawin  .'</td>

                                        <td>' . rupiah($gaji_pokok) . '</td>
                                        <td>' . $pengali . '</td>
                                        <td>' . rupiah($tkd_pokok) . '</td>
                                        <td>' . rupiah($pph21) . '</td>
                                        <td>' . rupiah($bpjs) . '</td>
                                        <td>' . rupiah($bpjs_tk) . '</td>
                                    


                                        </td>
                                        

                                    </tr>';
                            }
                            ?>

                        </tbody>
                            

              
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