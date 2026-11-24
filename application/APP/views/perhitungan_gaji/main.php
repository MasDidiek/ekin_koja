<!DOCTYPE html>
<html lang="en">
<head>
 <?php $this->load->view('master/meta'); ?>
 <style>
	
	.mybtn
	{
		padding:5px 10px;
		text-decoration:none;
		font-size:12px;
	}
	
	table tr td
	{
		padding:8px !important;
		font-size:14px !important;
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
			$id_pegawai = $this->session->userdata('id_user');
			$usergroup = $this->session->userdata('usergroup');
			$tahun 		= $this->session->userdata('periode_tahun');
			$bulan 		= $this->session->userdata('periode_bulan');
			$id_validator_session = $this->session->userdata('id_validator_session');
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
                    <h2>Laporan TKD</h2>
                    <p class="mb-md-0">Laporan TKD Pegawai</p>
                  </div>
                  <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Dashboard&nbsp;/&nbsp;</p>
                    <p class="text-primary mb-0 hover-cursor">Laporan TKD</p>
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
                  <p class="card-title">Laporan TKD</p>
				  
				  
				 	 <p>
						<form method="post" name="search" action="<?php echo EKIN;?>laporan/change_date">
					
							<select name="periode_bulan" class="form-control" style="width:120px; float:left; margin:0 10px 0 0">
							<?php
								for($b=0; $b < 13; $b++)
								{
									if($bulan==$b)
									{
										$slc = 'selected="selected"';
									}else{
										$slc = '';
									}
									echo ' <option value="'.$b .'" '.$slc.'>'.$arrayBulan[$b] .'</option>';
								}
							?>
							</select>
							<select name="periode_tahun" class="form-control" style="width:90px; float:left;  margin-right:5px">
							<?php
								for($c=2019; $c < 2025; $c++)
								{
									if($tahun==$c)
									{
										$sl = 'selected="selected"';
									}else{
										$sl = '';
									}
									echo ' <option value="'.$c .'" '.$sl.'>'.$c .'</option>';
								}
							?>
							</select>
						<button type="submit"  class="btn btn-primary">
							Submit
						</button>
					
						</form>
					</p>
					 
                     
         <p><a href="<?php echo base_url();?>perhitungan_gaji/update_all_data" class="btn btn-info" style="float:right">Re Update Data</a></p>
                    
                                                      
					<table id="example" class="display nowrap table-hover" style="width:100%">
                      <thead>
                        <tr>
                            <th>No</th>
                             <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Tgl Masuk</th>
                            <th>Masa Kerja</th>
                            <th>Status</th>
                            <th>Gaji Pokok</th>
                            <th>Pengali TKD</th>
                            <th>Jumlah</th>
                            <th>BPJS Kes</th>
                            <th>BPJS Kerja</th>
                            
                       </tr>
                    	</thead>
                       
                     <tbody>
                     	<?php
											
							 $today = date('Y-m-d');
						// print_array($data_pegawai);
								   for ($i=0; $i < count($data_pegawai); $i++) {
									 # code...
										$id_pegawai 	= $data_pegawai[$i]->id_pegawai;
										$nama 		    = $data_pegawai[$i]->nama;
										$nip 			= $data_pegawai[$i]->nip;
										$jabatan 		= $data_pegawai[$i]->jabatan;
										$id_jabatan 		= $data_pegawai[$i]->id_jabatan;
										$id_pendidikan 		= $data_pegawai[$i]->id_pendidikan;
										
										$tgl_masuk 	    = $data_pegawai[$i]->tgl_masuk;
									    $statusK 	    = $data_pegawai[$i]->status_k; #K0, K1,K2
										
										$tkd = $this->master_model->getPerhitunganTKD($id_pegawai);
										
										
										$DetailPegawai  = $this->Laporan_model->getDataDetailPegawai($id_pegawai);
										if(empty($DetailPegawai)){

											$this->Laporan_model->createDataDetailPegawai($id_pegawai, $nama, $nip, $id_jabatan, $tgl_masuk, 1, $id_pendidikan);
											$this->Laporan_model->createDataPerhitunganTKD($id_pegawai);
											
										}
										
										
										
										if($statusK==4)
										{
											$K = 'K0';
										}else if($statusK==3){
											$K = 'K1';
										}else if($statusK==2){
											$K = 'K2';
										}else{
											$K = 'K3';
										}
										
										
										if(!empty($tkd))
										{
											$gp = $tkd[0]->gaji_pokok;
											$pengali = $tkd[0]->pengali;
											$total = number_format($tkd[0]->total);
											$bpjs_kerja = $tkd[0]->bpjs_kerja;
											$bpjs_kes = $tkd[0]->bpjs_kes;
											
											
											if($bpjs_kes==0)
											{
												$bpjs_kes_val = 0;
											}else{
												$bpjs_kes_val = number_format($gp*0.02);
											}
											
											if($bpjs_kerja==0)
											{
												$bpjs_kerja_val = 0;
											}else{
												$bpjs_kerja_val = number_format($gp*0.03);
											}
											
											
											
											
											
										}else{
											$gp = 0;
											$pengali = 0;
											$total = 0;
											$bpjs_kerja_val = 0;
											$bpjs_kes_val = 0;
										}
									  
									   
										
										$masaKerja      = datediff('m',$tgl_masuk , $today); 
										
										if($masaKerja < 12)
										{
											$masa_kerja = $masaKerja.' bulan';
											$golMasaKerja  = '0 - 2';
										}else{
											$masa_kerja_thn = floor($masaKerja/12); 
											$masa_kerja_bulan = fmod($masaKerja, 12);
											
											$masa_kerja = $masa_kerja_thn.' Thn '.$masa_kerja_bulan.' Bln';
											
											$id_masa_kerja = getIdMasaKerja($masa_kerja_thn, $masa_kerja_bulan);
										
											$golMasaKerja  = $this->master_model->getGolonganMasaKerja($id_masa_kerja);
										
										}
										
										
										echo '
											<tr>
												<td style="text-align:center">'.($i+1).'</td>
												
												<td style="text-align:left">
												<a href="'.base_url().'perhitungan_gaji/editDataTKD/'.$id_pegawai.'">'.strtoupper($nama).' </a></td>
												<td style="text-align:left">'.$jabatan.'</td>
												<td>'.format_slash($tgl_masuk).'</td>
												
												<td style="text-align:center">'.$masa_kerja.' &nbsp; ('.$golMasaKerja.')</td>
												<td style="text-align:center">'.$K.'</td>
											
												<td style="text-align:center">'.number_format($gp).'</td>
												<td style="text-align:center">'.$pengali.'</td>
												<td style="text-align:center">'.$total.'</td>
												<td style="text-align:center">'.$bpjs_kes_val.'</td>
												<td style="text-align:center">'.$bpjs_kerja_val.'</td>
											
										   </tr>
										
										';
										
										
										
								   }
						?>
                    
             		 </tbody>
					</table>
                  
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
 
  <script src="<?php echo NEW_JS_PATH;?>jquery.dataTables.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>dataTables.bootstrap4.js"></script>
  <!-- End plugin js for this page-->
  <!-- inject:js -->
  <script src="<?php echo NEW_JS_PATH;?>Chart.min.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>off-canvas.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>hoverable-collapse.js"></script>

  <!-- Custom js for this page-->
  <script src="<?php echo base_url();?>assets/js/custom/dashboard.js"></script>
  <script src="<?php echo base_url();?>assets/js/custom/data-table.js"></script>
  <script src="<?php echo base_url();?>assets/js/custom/dataTables.bootstrap4.js"></script>
  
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
		"pageLength": 50,
		"dom": 'Bfrtip',
		"buttons": [
			'copy', 'csv', 'excel', 'pdf', 'print'
		]
    } );
} );
 </script>



</body>
</html>
