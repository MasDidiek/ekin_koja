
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

                
                    <div class="clearfix"></div>

                    <?php 

#print_array($detail_tkd);

                                                $info_update = $this->session->flashdata('info_success');

                                                $id_listing_tkd = $this->uri->segment(4);
                                                $periode = $detail_tkd[0]->periode;
                                                $nip = $detail_tkd[0]->nip;
                                                $nama = $detail_tkd[0]->nama;
                                                $jabatan = $detail_tkd[0]->jabatan;
                                                $npwp = $detail_tkd[0]->npwp;
                                                $tkd_bruto  = $detail_tkd[0]->total_tkd;
                                                $tkd_pokok = $detail_tkd[0]->tkd_pokok;
                                                $capaian = $detail_tkd[0]->capaian;
                                                $total_tkd = $detail_tkd[0]->total_tkd;
                                                $pph21 = $detail_tkd[0]->pph21;
                                                $bpjs_kes = $detail_tkd[0]->bpjs_kes;
                                                $jamsostek = $detail_tkd[0]->jamsostek;
                                                $masa_kerja = $detail_tkd[0]->masa_kerja;
                                                $thp = $detail_tkd[0]->thp;
                                                $tahun          = $this->session->userdata('periode_tahun');
                                                $bulan          = $this->session->userdata('periode_bulan');


                                                
                                                $lebih_bayar = $detail_tkd[0]->lebih_bayar;
                                                $kurang_bayar = $detail_tkd[0]->kurang_bayar;
                                                $keterangan = $detail_tkd[0]->keterangan;
                                                $lebih_bayar = $detail_tkd[0]->lebih_bayar;
                                



                                                $detail_pegawai = $this->Pegawai_model->getDataPenggajianPegawai($nip, $tahun);
                                                $id_pegawai     = $detail_pegawai[0]->id_pegawai;

                                                $getRakapTKD = $this->master_model->getDataRekapTKD($id_pegawai, $bulan, $tahun);
                                                #print_array($getRakapTKD);
                                                if (!empty($getRakapTKD)) {
                                                    $nilaiAktifitas  = $getRakapTKD[0]->nilai_aktifitas;
                                                    $bobot_aktifitas = $getRakapTKD[0]->bobot_aktifitas;
                                                    $perilaku 		 = $getRakapTKD[0]->perilaku;
                                                    $serapan 		 = $getRakapTKD[0]->serapan;
                                                    $cuti		     = $getRakapTKD[0]->cuti;
                                                    $izin 			 = $getRakapTKD[0]->izin;
                                                    $sakit 		 	 = $getRakapTKD[0]->sakit;
                                                    $telat 		 	 = $getRakapTKD[0]->telat;
                                                    $totalTelat 	 = $getRakapTKD[0]->total_menit;
                                                    $p_awal		     = $getRakapTKD[0]->p_awal;
                                                } else {
                                                    $nilaiAktifitas  = 0;
                                                    $bobot_aktifitas = 0;
                                                    $perilaku 		 = 0;
                                                    $serapan 		 = 0;
                                                    $cuti		     = 0;
                                                    $izin 			 = 0;
                                                    $sakit 		 	 = 0;
                                                    $telat 		 	 = 0;
                                                    $totalTelat 	 = 0;
                                                    $p_awal		     = 0;
                                                }

                                                
                                                $potongan = $bpjs_kes+$jamsostek+$pph21;
                                                
                                                if($masa_kerja < 120){
                                                    $pegawai_baru = round($tkd_bruto*75/100);
                                                    $jumlahTotal =  $pegawai_baru- $potongan;

                                                    
                                                }else{
                                                    $pegawai_baru = 0;
                                                    $jumlahTotal =  $tkd_bruto- $potongan;
                                                }
                                                

                                                ?>
                                                

                                    <div class="row">
                                        
                                    <div class="col-lg-7 mb-4 order-0">
                                                    <?php echo $info_update;?>
                                                    <div class="card">
                                                    <div class="d-flex align-items-end row">
                                                        <div class="col-sm-7">
                                                            <div class="card-body">
                                                                <h5 class="card-title text-primary"><?php echo $nama ;?>  </h5><?php echo $jabatan;?>
                                                                <p class="mb-4"><?php echo $nip;?>  </p>

                                                                <a href="<?php echo base_url();?>admin/listing_tkd/updateListingTKDperPegawai/<?php echo $nip.'/'.$id_listing_tkd;?>" class="btn  btn-primary">Update Data</a>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-5 text-center text-sm-left">
                                                            <div class="card-body pb-0 px-0 px-md-4">
                                                                <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template-free/demo/assets/img/illustrations/man-with-laptop-light.png" height="140" alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png" data-app-light-img="illustrations/man-with-laptop-light.png">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    </div>
                                                </div>
                                                
                                                
                                                <div class="col-lg-5 mb-4 order-0">
                                                  
                                                    <div class="card">
                                                      <div class="d-flex align-items-end row">
                                                        <div class="col-sm-12">
                                                             <div class="card-body">
                                                                    <div class="d-flex flex-sm-column flex-row align-items-start justify-content-between">
                                                                        <div class="card-title">
                                                                            <h5 class="text-nowrap mb-2">Jumlah THP</h5>
                                                                            <span class="badge bg-label-warning rounded-pill"><?php echo date('F Y', strtotime($periode));?></span>
                                                                        </div>
                                                                        <div class="mt-sm-auto">
                                                                            <h3 class="mb-0">Rp. <?php echo rupiah($thp) ;?></h3>
                                                                        </div>
                                                                    </div>
                                                          
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>    
                                                
                                             

                                    </div>
                    

                                    <div class="col-md-12 mb-4 order-0">
                                        RINCIAN

                                        <table class="table table-bordered text-center">
                                            <tr class="bg-light text-dark">
                                                <th rowspan="2">TKD POKOK</th>
                                                <th rowspan="2">Total Capaian</th>
                                                <th rowspan="2">TKD Bruto</th>
                                                <th rowspan="2">< 3 Bulan</th>
                                                <th colspan="4" class="text-center">Potongan</th>
                                            </tr>
                                            <tr>
                                                <th class="text-center">Pph21</th>
                                                <th class="text-center">BPJS Kes</th>
                                                <th class="text-center">BPJS TK</th>
                                                <th class="text-center">Lainnya</th>
                                            </tr>

                                            <tr>
                                                <td><?php echo rupiah($tkd_pokok);?></td>
                                                <td><?php echo $capaian;?> %</td>
                                                <td><?php echo rupiah($tkd_pokok);?></td>
                                                <td><?php echo rupiah($pegawai_baru );?></td>
                                                <td><?php echo rupiah($pph21);?></td>
                                                <td><?php echo rupiah($bpjs_kes);?></td>
                                                <td><?php echo rupiah($jamsostek);?></td>
                                                <td><?php echo rupiah($lebih_bayar);?></td>
                                              
                                            </tr>
                                        </table>
                                    </div>

                      <div class="clearfix"></div>
                    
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