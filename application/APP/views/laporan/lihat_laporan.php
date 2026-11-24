<!DOCTYPE html>
<html lang="en">
<head>
<?php $this->load->view('master/meta'); ?>
     <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css">
     <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.4/css/buttons.dataTables.min.css">
 <style>
#example tr td, th
{
	padding:10px 14px !important;
	font-size:14px;
}

#example tr td a
{
	color:#1581B5;
}

.badge
{
	border-radius:5px;
	padding:3px 5px;
}
</style>
</head>
<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="navbar-brand-wrapper d-flex justify-content-center">
        <div class="navbar-brand-inner-wrapper d-flex justify-content-between align-items-center w-100">  
          <a class="navbar-brand brand-logo" href="index.html"><img src="<?php echo base_url();?>assets/images/new_image/new_logo.PNG" alt="logo"/></a>
          <a class="navbar-brand brand-logo-mini" href="index.html"><img src="<?php echo base_url();?>assets/images/new_image/logo-mini.svg" alt="logo"/></a>
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-sort-variant"></span>
          </button>
        </div>  
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <ul class="navbar-nav mr-lg-4 w-100">
          <li class="nav-item nav-search d-none d-lg-block w-100">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text" id="search">
                  <i class="mdi mdi-magnify"></i>
                </span>
              </div>
              <input type="text" class="form-control" placeholder="Search now" aria-label="search" aria-describedby="search">
            </div>
          </li>
        </ul>
        <?php
            $this->load->view('master/top_profile');
        ?>

        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="mdi mdi-menu"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
 
      <?php  $this->load->view('master/new_menu');?>
      
      <?php
					$id_validator_session = $this->session->userdata('id_user');
					$usergroup = $this->session->userdata('usergroup');
					$tahun 		= $this->session->userdata('periode_tahun');
					$bulan 		= $this->session->userdata('periode_bulan');
					$day = date('d');
					$month =$bulan;
					$year = $tahun;
					
					$bulanNow = date('m');
					$now = date('Y-m-d');
					
					
					$tgl_dari = $year.'-'.$month.'-01';
					
					
					if($month < $bulanNow)
					{
					$day = date('t', strtotime($tgl_dari));
					// $tgl_sampai = $year.'-'.$month.'-'.$day;
					}
					
					$tgl_sampai = $year.'-'.$month.'-'.$day;
			
					$arrayBulan = array_bulan();
					
			?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between flex-wrap">
                <div class="d-flex align-items-end flex-wrap">
                  <div class="mr-md-3 mr-xl-5">
                    <h2>Absensi Pegawai</h2>
                    <p class="mb-md-0">Your analytics dashboard template.</p>
                  </div>
                  <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Dashboard&nbsp;/&nbsp;</p>
                    <p class="text-primary mb-0 hover-cursor">Lihat Absensi</p>
                  </div>
                </div>
                <div class="d-flex justify-content-between align-items-end flex-wrap">
                 </div>
              </div>
            </div>
          </div>
		  
        
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  				   
                 
                    <br>  
                    
                          
				 	<table id="example" class="display nowrap table-hover" style="width:100%">
                      <thead>
                           <tr>
                                <th style="text-align:center" width="20">#</th>
                                <th style="text-align:center">Nama</th>
                                <th style="text-align:center">Jabatan</th>
                                <th style="text-align:center">NPWP</th>    
                                <th style="text-align:center">TKD Pokok</th>                                         
                                <th style="text-align:center" width="50">Total</th>
                                <th style="text-align:center">Total TKD</th>
                                <th style="text-align:center">PPH 21</th> 
                                
                                <th style="text-align:center">BPJS Kesehatan 2%</th>
                                <th style="text-align:center">Jamsostek 3%</th>
                                <th style="text-align:center">Jumlah Diterima</th>
                                <th style="text-align:center">Lain2</th>
                                <th style="text-align:center">THP (Netto)</th>             
                                
                                <th style="text-align:center">No Rekening</th>
                                <th style="text-align:center">Keterangan</th>
                              
                            </tr>
                        </thead>
                        <tbody>
                        <?php
			
								$tahun 	= $this->session->userdata('periode_tahun');
								$bulan 	= $this->session->userdata('periode_bulan');
								
								if(strlen($bulan) < 2)
								{
									$bulan = '0'.$bulan;
								}else{
									$bulan = $bulan;
								}
								
								$totalPPH = 0;
								$totalTKDBruto = 0;
								$totalTHP = 0;
								
								
								$totalTKDPegawai = 0;
								$totalPajak = 0;
								$bulanLalu = '2021-02-01';
								$keterangan = '';
								
								//print_array($data_tkd);
							  for($a=0; $a < count($data_tkd); $a++)
							  {
								   $id = $data_tkd[$a]->id;
								   $total_kinerja = $data_tkd[$a]->total_kinerja;
								   $id_pegawai = $data_tkd[$a]->id_pegawai;
								   
								   $tgl_masuk = $data_tkd[$a]->tgl_masuk;
								   
								   //$masaKerja = $data_tkd[$a]->masa_kerja;
								   $npwp = $data_tkd[$a]->npwp;
								   $no_rekening = $data_tkd[$a]->no_rekening;
								   $total_gp = $data_tkd[$a]->tkd_pokok;
								   $gp   = $data_tkd[$a]->gaji_pokok;
								   
								   $masaKerja         = datediff('m',$tgl_masuk , $bulanLalu); 
								   
				
									$namaPegawai = strtoupper(strtolower($data_tkd[$a]->nama));
								   
									$pph21      = 0.05;//pph21
									$bpjskes    = 0; //bpjskes
									$jamsostek  = 0; //jamsostek
						
									$getDataTKD = $this->master_model->getDataTKD($id_pegawai);
									
									//$gp   = $getDataTKD[0]->gaji_pokok;
									//$total_gp   = $getDataTKD[0]->total;// total stelah hitung pengali
									$bpjs_kerja = $getDataTKD[0]->bpjs_kerja;
									$bpjs_kes   = $getDataTKD[0]->bpjs_kes;
								
									if($masaKerja < 3)
									{
										$totalHitung  = $total_gp*0.75; 
										$totalTKD     = round(($totalHitung*$total_kinerja)/100); //total sebelum pemotongan
										$keterangan  .= 'masa kerja dibawah 3 bulan';
									}else{
										$totalTKD     = round(($total_gp*$total_kinerja)/100); //total sebelum pemotongan
										$keterangan = '';
									}
									
									
									if($id_pegawai==249)
									{
										$pajak_pph21      = 0; //karna gaji nya di bawah PTKP
									}else{
										$pajak_pph21      = round($totalTKD*$pph21);
									}
								
			
									if($bpjs_kes==1){
										//2% dari gaji pokok 
										$bpjskes = round($gp*0.02);	
									}
									
									if($bpjs_kerja==1){
										//3% dari gaji pokok 
										$jamsostek = round($gp*0.03);
									}
									
								  if($total_kinerja < 50){
									  $classCapaian = 'danger';
								  }else if($total_kinerja > 50 && $total_kinerja < 90){
									  $classCapaian = 'warning';
								  }else if($total_kinerja==50){
									  $keterangan .= 'cuti melahirkan';
									   $classCapaian = 'cuti';
								  }else{
									  $classCapaian = 'ok';
								  }
								  
								   
								   
								  $pengurangPajak =  $this->Laporan_model->getPengurangPajak($id_pegawai, $bulan, $tahun);
								  
								 // print_array($pengurangPajak);
								  if(!empty($pengurangPajak)){
									 	
										$jumlah_pengurang  = $pengurangPajak[0]->jumlah;
										//$keterangan        .= $pengurangPajak[0]->keterangan;
										$pajak_pph21_Final = $pajak_pph21-$jumlah_pengurang;
										$keterangan .= '';
										if($pajak_pph21_Final < 0){
											$pajak_pph21_Final = 0;
										}
								  }else{
									 
									   $keterangan .= '';
									   $jumlah_pengurang =  0;
									   $pajak_pph21_Final = $pajak_pph21;
								  }
								  
								  
								  
								  
								  
								  $jmhDiterima = $totalTKD-$pajak_pph21_Final-$bpjskes-$jamsostek;
								  
								  $dendaSTR =  $this->Laporan_model->getDendaSTR($id_pegawai, $bulan, $tahun);
								  
								  if(!empty($dendaSTR)){
									 	$jumlahDenda = round($jmhDiterima*0.1);
										$keterangan .= $dendaSTR[0]->keterangan;
										$jumlahDenda = '-'.$jumlahDenda;
										
										//print_array($dendaSTR);
										
								  }else{
									    $jumlahDenda = 0;
								  }
								  
								  
								 
								  
								  
								  $thp =  $jmhDiterima-$jumlahDenda; 
								  
								  $totalTKDPegawai =  $totalTKDPegawai+$thp;
								  $totalPajak = $totalPajak+$pajak_pph21_Final;
								  
								 
								  
								  echo '
								  <tr>
										<td>'.($a+1).'</td>
										<td style="text-align:left !important">'.$namaPegawai.'</td>
										<td  style="text-align:left !important">'.$data_tkd[$a]->Jabatan.'</td>
										<td  style="text-align:center !important">`'.$data_tkd[$a]->npwp.'</td> 
										<td style="text-align:right">'.$total_gp.'</td>
										<td style="font-weight:bold;">'.$total_kinerja.'</td>
										<td style="text-align:right"><strong>'.$totalTKD.'</strong></td>
										
										<td style="text-align:right"><strong>'.$pajak_pph21_Final.'</strong></td>
										<td style="text-align:right">'.$bpjskes.'</td>
										<td style="text-align:right">'.$jamsostek.'</td>
										<td style="text-align:right"><strong>'.$jmhDiterima.'</strong></td>
										<td style="text-align:right">'.$jumlahDenda.' </td>
										<td style="text-align:right"><strong>'.$thp.'</strong></td>
										<td style="text-align:center">'.$no_rekening.'</td>
										<td style="text-align:center">'.$keterangan.'</td>
										
					
										
										
									</tr>
								  ';
							  }
							?>
                            
                          
					
                    
					   </tbody>
					</table>
                    
                    
                 <strong> Total  Pajak: <?php echo  rupiah($totalPajak);?> <br>  
               Total : <?php echo  rupiah($totalTKDPegawai);?>
               </strong>
               
               <h3> Total Belanja : <?php echo  rupiah($totalTKDPegawai+$totalPajak);?></h3>
                </div>
              </div>
            </div>
        
          </div>
        
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2018 <a href="https://www.urbanui.com/" target="_blank">Urbanui</a>. All rights reserved.</span>
            <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Hand-crafted & made with <i class="mdi mdi-heart text-danger"></i></span>
          </div>
        </footer>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="<?php echo NEW_JS_PATH;?>vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page-->
  <script src="<?php echo NEW_JS_PATH;?>Chart.min.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>jquery.dataTables.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>dataTables.bootstrap4.js"></script>
  <!-- End plugin js for this page-->
  <!-- inject:js -->
  <script src="<?php echo NEW_JS_PATH;?>off-canvas.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>hoverable-collapse.js"></script>
    
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.4/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.4/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.4/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.4/js/buttons.print.min.js"></script>
 <script>
 $(document).ready(function() {
    $('#example').DataTable( {
       "scrollX": true,
		"pageLength": 350,
		"dom": 'Bfrtip',
		"buttons": [
			'copy', 'csv', 'excel', 'pdf', 'print'
		]
    } );
} );
 </script>


</body>
</html>
