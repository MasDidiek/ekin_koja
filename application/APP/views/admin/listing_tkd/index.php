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

  .modal{
    background: rgba(0,0,0,0.5);
  }

  .btn-close{
    border: none;
    color:#203c51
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

                <!-- Button trigger modal -->

<!-- Modal -->
<div class="modal "
     id="exampleModal"
     tabindex="-1"
     aria-labelledby="exampleModalLabel"
     aria-hidden="true"
     data-mdb-backdrop="true"
     data-mdb-keyboard="true">
  <div class="modal-dialog  modal-xl">
    <div class="modal-content ">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Detail Data Pegawai</h5>
        <button type="button" class="btn-close close-modal" data-mdb-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
      </div>
      <div class="modal-body">...</div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary close-modal" data-mdb-dismiss="modal">
          Close
        </button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>


                    <div class="row  mt-3">
                         <a href="<?php echo base_url(); ?>admin/listing_tkd/import_pajak" class="btn btn-info mb-2 ml-3">
                                                <i class="fa fa-upload"></i> Import Pajak</a>

                        <a href="<?php echo base_url(); ?>admin/listing_tkd/create_listing_tkd" target="_blank" class="btn btn-success mb-2 ml-2">
                        <i class="fa fa-money"></i> Create Listing TKD</a>


                        <div class="col-xl-12 d-flex grid-margin stretch-card">
                            
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex flex-wrap justify-content-between">
                                        <h4 class="card-title mb-3">Listing TKD</h4>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">


                                            <?php
                                            $id_validator_session = $this->session->userdata('id_validator_session');
                                            $id_validator = $this->session->userdata('id_user');
                                            $usergroup = $this->session->userdata('usergroup');
                                            $tahun     = $this->session->userdata('periode_tahun');
                                            $bulan     = $this->session->userdata('periode_bulan');
                                            $day = date('d');
                                            $month = $bulan;
                                            $year = $tahun;

                                            $bulanNow = date('m');
                                            $now = date('Y-m-d');


                                            $tgl_dari = $year . '-' . $month . '-01';

                                            if ($usergroup == 4) {
                                                $id_validator_session = $id_validator;
                                            }


                                            if ($month < $bulanNow) {
                                                $day = date('t', strtotime($tgl_dari));
                                                // $tgl_sampai = $year.'-'.$month.'-'.$day;
                                            }



                                            $tgl_sampai = $year . '-' . $month . '-' . $day;
                                            $arrayBulan = array_bulan();
                                            $msg_update = $this->session->flashdata('success');


                                            if ($msg_update <> '') {
                                                echo '
                                                <div class="alert alert-success">
                                                   <strong>Berhasil!!! </strong> ' . $msg_update . '
                                                </div>';
                                            }
                                            ?>





                                            <form method="post" name="search" action="<?php echo EKIN; ?>admin/listing_tkd/change_date">

                                                <select name="periode_bulan" class="form-control" style="width:180px; float:left; margin:0 10px 0 0">
                                                    <?php
                                                    for ($b = 0; $b < 13; $b++) {
                                                        if ($bulan == $b) {
                                                            $slc = 'selected="selected"';
                                                        } else {
                                                            $slc = '';
                                                        }
                                                        echo ' <option value="' . $b . '" ' . $slc . '>' . $arrayBulan[$b] . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                                <select name="periode_tahun" class="form-control" style="width:120px; float:left;  margin-right:5px">
                                                    <?php
                                                    for ($c = 2019; $c < 2025; $c++) {
                                                        if ($tahun == $c) {
                                                            $sl = 'selected="selected"';
                                                        } else {
                                                            $sl = '';
                                                        }
                                                        echo ' <option value="' . $c . '" ' . $sl . '>' . $c . '</option>';
                                                    }
                                                    ?>
                                                </select>

                                                <button type="submit" class="btn btn-info btn-sm">
                                                    Submit
                                                </button>
                                            </form>

                                            

                                            <a href="<?php echo base_url(); ?>admin/listing_tkd/updateDataListingTKD" class="btn btn-primary float-right mb-2">
                                                <i class="fa fa-refresh"></i> Update Data</a>

                                            <br>

                                            <table class="table table-bordered table-sm text-center" id="dataTable">
                                                <thead>
                                                    <tr>
                                                        <th>NO</th>
                                                        <th>NAME</th>
                                                        <th>TKD POKOK</th>
                                                        <th>CAPAIAN</th>
                                                        <th>TKD BRUTO</th>
                                                        <th>PPH21</th>
                                                        <th>BPJS </th>
                                                        <th>BPJS TK</th>
                                                        <th>TOTAL</th>
                                                        <th>#</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php

                                                    print_array($data_tkd);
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
                                                            <td class="sort-name" style="text-align:left !important">
                                                                <a href="<?php echo base_url();?>admin/listing_tkd/detail_capaian/<?php echo $data_tkd[$a]->id;?>" class="text-info">
                                                                    <?php echo ucwords(strtolower($nama)); ?></a>
                                                            </td>
                                                            <td class="sort-city" style="text-align:right !important"><?php echo rupiah($tkd_pokok); ?></td>
                                                            <td class="sort-type" style="text-align:center;  <?php echo  $color; ?>"><?php echo  $totalCapaian; ?> %</td>
                                                            <td class="sort-score" style="text-align:right !important"><?php echo rupiah($tkd_bruto); ?></td>
                                                            <td class="sort-date" style="text-align:right !important"><?php echo rupiah($pph21); ?></td>
                                                            <td class="sort-quantity" style="text-align:right !important"><?php echo rupiah($bpjs); ?></td>
                                                            <td class="sort-progress" style="text-align:right !important"> <?php echo rupiah($bpjs_tk); ?> </td>
                                                            <td class="sort-thp strong" style="text-align:right !important; font-weight:bold"> <?php echo rupiah($thp); ?> </td>
                                                            <td>  <a href="<?php echo base_url();?>admin/listing_tkd/add_pengurang_penambah/<?php echo $data_tkd[$a]->id;?>" class="text-warning">
                                                                 <i class="fa fa-edit"></i>   
                                                            </a></td>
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

            $(".lihat-detail").click(function(){
                  $(".modal").fadeIn(300);

            });

            
            $(".close-modal").click(function(){
                  $(".modal").fadeOut();

            });
            


         </script>

</html>
