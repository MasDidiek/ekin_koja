
<!doctype html>

<html lang="en">
  <head>
  <?php $this->load->view('admin/master/meta');?>
  </head>
  <body >

    <script src="<?php echo DIST_PATH;?>js/demo.min.js?1685973381"></script>
    <div class="page">
      <!-- Sidebar -->
      <?php $this->load->view('admin/master/aside');?>
      <!-- Navbar -->
     
      <?php $this->load->view('admin/master/header');?>
      <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
          <div class="container-fluid">
            <div class="row g-2 align-items-center">
              <div class="col">
                <!-- Page pre-title -->
                <div class="page-pretitle">
                  Overview
                </div>
                <h2 class="page-title">
                 Absensi
                </h2>
              </div>
              <!-- Page title actions -->
              <!-- <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                  <span class="d-none d-sm-inline">
                    <a href="#" class="btn">
                      New view
                    </a>
                  </span>
                  <a href="#" class="btn btn-primary d-none d-sm-inline-block" data-bs-toggle="modal" data-bs-target="#modal-report">
                    <!-- Download SVG icon from http://tabler-icons.io/i/plus 
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                    Create new report
                  </a>
                  <a href="#" class="btn btn-primary d-sm-none btn-icon" data-bs-toggle="modal" data-bs-target="#modal-report" aria-label="Create new report">
                    <!-- Download SVG icon from http://tabler-icons.io/i/plus 
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                  </a>
                </div>
              </div>-->
            </div>
          </div>
        </div>
        <!-- Page body -->
        <div class="page-body">
          <div class="container-fluid">
            <div class="row row-deck row-cards">
              
            <?php
                     $id_validator_session = $this->session->userdata('id_validator_session');
                     $id_validator = $this->session->userdata('id_user');
                     $usergroup = $this->session->userdata('usergroup');
                     $tahun     = $this->session->userdata('periode_tahun');
                     $bulan     = $this->session->userdata('periode_bulan');

                     $periode = $tahun.'-'.$bulan;
                     $periode = date('Y-m', strtotime($periode));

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


              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Listing TKD </h3>
                  </div>
               
                  <div class="table-responsive p-4">

                    <a href="<?php echo base_url(); ?>admin/listing_tkd/import_pajak" class="btn btn-info  float-end  mb-2 ms-2">
                        <i class="fa fa-upload"></i> Import Pajak
                    </a>

                    <a href="<?php echo base_url(); ?>admin/listing_tkd/create_listing_tkd" target="_blank" class="btn btn-success  float-end  mb-2 ml-2">
                    <i class="fa fa-money"></i> Create Listing TKD
                    </a>
   
                    <div class="clearfix"></div>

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

                                <button type="submit" class="btn btn-info">
                                    Submit
                                </button>
                                <div class="clearfix"></div>
                            </form>
                            


                <a href="<?php echo base_url(); ?>admin/listing_tkd/updateDataListingTKD" class="btn btn-primary float-end mb-2" id="update_data"  data-bs-toggle="modal" data-bs-target="#modal-report">
                      <i class="fa fa-refresh"></i> Update Data</a>

                      <div class="clearfix"></div>
                            
                    <table class="table table-center text-nowrap " id="dataTable">
                        <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>NAME</th>
                                    <th>TKD POKOK</th>
                                    <th>CAPAIAN</th>
                                    <th>TELAT</th>
                                    <th>P.AWAL</th>
                                    <th>SAKIT</th>
                                    <th>IZIN</th>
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
                                    $masa_kerja = $data_tkd[$a]->masa_kerja;
                                    $nip = $data_tkd[$a]->nip;

                                    $id_pegawai= $this->Presensi_model->getIDPegawaiByNip($nip);
                                    $dataRekap = $this->Presensi_model->getRekapAbsensiPegawai($id_pegawai, $periode);
                                    if (!empty($dataRekap)) {
                                      $telat = $dataRekap[0]->telat;
                                      $pulang_awal = $dataRekap[0]->pulang_awal;
                                      $izin = $dataRekap[0]->izin;
                                      $sakit = $dataRekap[0]->sakit;
                                    
              
                                  } else {
                                      $telat = '-';
                                      $pulang_awal = '-';
                                      $izin = '-';
                                      $sakit = '-';
                   
                                  }


                                    if($masa_kerja < 120){
                                        $tkd_bruto = $tkd_bruto*75/100;
                                    }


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
                                                <?php echo ucwords(strtolower($nama)); ?> (<?php echo $id_pegawai;?>)</a>
                                        </td>
                                        <td class="sort-city" style="text-align:right !important"><?php echo rupiah($tkd_pokok); ?></td>
                                        <td class="sort-type" style="text-align:center;  <?php echo  $color; ?>"><?php echo  $totalCapaian; ?> %</td>
                                        <td><?php echo  $telat;?></td>
                                        <td><?php echo  $pulang_awal;?></td>
                                        <td><?php echo  $sakit;?></td>
                                        <td><?php echo  $izin;?></td>
                                        <td class="sort-score" style="text-align:right !important"><?php echo rupiah($tkd_bruto); ?></td>
                                        <td class="sort-date" style="text-align:right !important"><?php echo rupiah($pph21); ?></td>
                                        <td class="sort-quantity" style="text-align:right !important"><?php echo rupiah($bpjs); ?></td>
                                        <td class="sort-progress" style="text-align:right !important"> <?php echo rupiah($bpjs_tk); ?> </td>
                                        <td class="sort-thp strong" style="text-align:right !important; font-weight:bold"> <?php echo rupiah($thp); ?> </td>
                                        <td>  <a href="<?php echo base_url();?>admin/listing_tkd/add_pengurang_penambah/<?php echo $data_tkd[$a]->id;?>" class="text-warning">
                                            Input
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
        <footer class="footer footer-transparent d-print-none">
          <div class="container-xl">
            <div class="row text-center align-items-center flex-row-reverse">
              <div class="col-lg-auto ms-lg-auto">
                <ul class="list-inline list-inline-dots mb-0">
                  <li class="list-inline-item"><a href="https://tabler.io/docs" target="_blank" class="link-secondary" rel="noopener">Documentation</a></li>
                  <li class="list-inline-item"><a href="./license.html" class="link-secondary">License</a></li>
                  <li class="list-inline-item"><a href="https://github.com/tabler/tabler" target="_blank" class="link-secondary" rel="noopener">Source code</a></li>
                  <li class="list-inline-item">
                    <a href="https://github.com/sponsors/codecalm" target="_blank" class="link-secondary" rel="noopener">
                      <!-- Download SVG icon from http://tabler-icons.io/i/heart -->
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon text-pink icon-filled icon-inline" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" /></svg>
                      Sponsor
                    </a>
                  </li>
                </ul>
              </div>
              <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                <ul class="list-inline list-inline-dots mb-0">
                  <li class="list-inline-item">
                    Copyright &copy; 2023
                    <a href="." class="link-secondary">Tabler</a>.
                    All rights reserved.
                  </li>
                  <li class="list-inline-item">
                    <a href="./changelog.html" class="link-secondary" rel="noopener">
                      v1.0.0-beta19
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </footer>
      </div>
    </div>
    <div class="modal modal-blur fade" id="modal-report" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Update data listing TKD</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <img src="<?php echo base_url();?>assets/images/loading_ring.gif">
                    Updating data listing TKD
           
          </div>
          <div class="modal-footer">
           
          </div>
        </div>
      </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <!-- Tabler Core -->
    <script src="<?php echo DIST_PATH;?>js/tabler.min.js?1685973381" defer></script>
    

    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>


 
                
    <script>
        //$('#dataTable').dataTable();

         $('#dataTable').dataTable( {
            lengthMenu: [
                [  50, -1 ],
                ['50', 'Show all' ]
            ]
            } );


            $("#update_data").click(function(){
                       
                  $.ajax({
                      type:"POST",
                      dataType:"html",
                      url:"<?php echo base_url();?>admin/listing_tkd/updateDataListingTKD",
                      data:"",
                      success:function(msg){
                             $(".modal-body").html("Data berhasil diupdate");
                           
                      }
                      
                  });
                  
              });



         </script>

    
  </body>
</html>