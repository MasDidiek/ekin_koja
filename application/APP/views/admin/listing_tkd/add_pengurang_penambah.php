<!DOCTYPE html>
<html lang="en">

<head>
    <?php $this->load->view('admin/layout/header'); ?>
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
  .input2{
  
    border:1px solid  #6793b4;
    text-align:right;
    color:#666;
    width:100px;
    padding:8px;
  }
 </style>
</head>

<body>

    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->
        <?php $this->load->view('admin/layout/top-navbar'); ?>
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_settings-panel.html -->
            <?php $this->load->view('admin/layout/navbar'); ?>
            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">

                    <div class="row  mt-3">
                     

                        <div class="col-xl-12 d-flex grid-margin stretch-card">
                            
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex flex-wrap justify-content-between">
                                        <h4 class="card-title mb-3">Add Penambah/Pengurang TKD</h4>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">

                                                <hr>
                                                <?php
                                                    $totalBruto = 0;
                                                    $totalpph = 0;
                                                    $totalthp = 0;
                                                        $id = $data_tkd[0]->id;
                                                        $nama = $data_tkd[0]->nama;
                                                        $tkd_pokok = $data_tkd[0]->tkd_pokok;
                                                        $totalCapaian = $data_tkd[0]->capaian;
                                                        $tkd_bruto = $data_tkd[0]->total_tkd;
                                                        $pph21 = $data_tkd[0]->pph21;
                                                        $bpjs = $data_tkd[0]->bpjs_kes;
                                                        $bpjs_tk = $data_tkd[0]->jamsostek;
                                                        $thp = $data_tkd[0]->thp;

                                                        $lebih_bayar = $data_tkd[0]->lebih_bayar;
                                                        $kurang_bayar = $data_tkd[0]->kurang_bayar;
                                                        $keterangan = $data_tkd[0]->keterangan;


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


                                                        echo '<h4>'.$nama.'</h4>';

                                                        $msg_update = $this->session->flashdata('success');


                                                        if ($msg_update <> '') {
                                                            echo '
                                                            <div class="alert alert-success">
                                                               <strong>Berhasil!!! </strong> ' . $msg_update . '
                                                            </div>';
                                                        }

                                                ?>
<br><br>

                                        <form method="post" action="<?php echo base_url();?>admin/listing_tkd/update_data_listing_tkd/<?php echo $id ;?>">
                                            <table class="table table-sm" style="width: 400px; float:left">
                                                        <tr>
                                                            <td>TKD POKOK</td>
                                                            <td align="right"><?php echo  rupiah($tkd_pokok);?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Capaian</td>
                                                            <td align="right"><?php echo  $totalCapaian;?>%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>TKD BRUTO</td>
                                                            <td align="right"><?php echo  rupiah($tkd_bruto);?>
                                                        
                                                            <input type="hidden" name="tkd_bruto" value="<?php echo $tkd_bruto;?>">
                                                        </td>
                                                        </tr>
                                                        <tr>
                                                            <td>PPH21</td>
                                                            <td align="right">
                                                                <input type="text" name="pph21" class="input2" value="<?php echo  rupiah($pph21);?>"></td>
                                                        </tr>
                                                        <tr>
                                                            <td>BPJS KES</td>
                                                            <td align="right">
                                                            <input type="text" name="bpjs" class="input2" value="<?php echo  rupiah($bpjs);?>">
                                                        </td>
                                                        </tr>
                                                        <tr>
                                                            <td>BPJS TK</td>
                                                            <td align="right">
                                                            <input type="text" name="bpjs_tk" class="input2" value="<?php echo  rupiah($bpjs_tk);?>"></td>
                                                        </tr>
                                                        <tr>
                                                            <td>TOTAL THP</td>
                                                            <td align="right"><strong><?php echo  rupiah($totalthp);?></strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td  align="right" colspan="2"> <button type="submit" class="btn btn-success btn-sm">Update</button></td>
                                                        </tr>


                                                    </table>

                                                   
                                                 </form>
                                           


                                            <table class="table table-sm" style="width: 500px; float:left; margin:0 40px">
                                                <tr>
                                                    <th colspan="2">Penambah/Pengurang</th>
                                                </tr>
                                                <tr>
                                                    <td>Lebih Bayar (pengurang TKD)</td>
                                                    <td align="right"><?php echo  rupiah($lebih_bayar);?></td>
                                                </tr>
                                                <tr>
                                                    <td>Kurang Bayar (Penambah TKD)</td>
                                                    <td align="right"><?php echo  rupiah($kurang_bayar);?></td>
                                                </tr>
                                                <tr>
                                                    <td>Keterangan</td>
                                                    <td align="right"><?php echo $keterangan;?></td>
                                                </tr>

                                            </table>

                                            <div class="clearfix"></div>

                                            
<br><br><br>
                                                    <div style="width: 600px;">
                                                    <h4>Form Penambah/Pengurang Pendapatan TKD</h4><br>

                                                    <form method="post" name="search" action="<?php echo EKIN; ?>admin/listing_tkd/save_pengurang_penambah/<?php echo  $data_tkd[0]->id;?>">
                                                            <label>Jenis</label> : <br>
                                                                <input type="radio" name="jns" value="1"> Pengurang &nbsp;&nbsp;&nbsp;
                                                                <input type="radio" name="jns" value="2"> Penambah <br><br>

                                                                <label>Jumlah</label>
                                                                <input type="text" name="jumlah" class="form-control my-2" style="width:200px">
                                                                
                                                                <label>keterangan</label>
                                                                <input type="text" name="keterangan" class="form-control my-2">

                                                                <button type="submit" class="btn btn-info btn-sm">
                                                                    Submit
                                                                </button>
                                                            </form>


                                                    </div>
                                            <br>


                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>


                </div>
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                <footer class="footer">
                    <div class="d-sm-flex justify-content-center justify-content-sm-between">
                        <span class="text-center text-sm-left d-block d-sm-inline-block">Copyright © <a href="https://www.bootstrapdash.com/" target="_blank">bootstrapdash.com</a> 2020</span>
                        <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Free <a href="https://www.bootstrapdash.com/" target="_blank">Bootstrap dashboard </a>templates from Bootstrapdash.com</span>
                    </div>
                </footer>
                <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <?php $this->load->view('admin/layout/footer_js'); ?>
</body>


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
