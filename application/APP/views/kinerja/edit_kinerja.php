<!DOCTYPE html>
<html lang="en">
<head>
  <?php $this->load->view('master/meta'); ?>
 
 <style>
	.cleaner
	{
	  	 clear:both;
	}
	
	
	.list-aktifitas
	{
			background:#FFF;
			padding:12px 8px;
			width:99%;
			margin-top:1px;
			border-bottom:1px solid #DDD;
			border-left:1px solid #DDD;
			border-right:1px solid #DDD;
			display:none;
			max-height:200px;
			overflow:auto;
	}
	
	.datalistaktifitas
	{
		display:block;
		cursor:pointer;
		color:#4E4E4E;
		font-size:14px;
		border-bottom:1px solid #EEE;
		padding:5px;
	}
	.datalistaktifitas:hover
	{
		display:block;
		cursor:pointer;
		color:#175988;
		background:#F8F8F8;
	}
	
	.info_date
	{
		background:#FFF;
		color:#2A4E78;
		padding:10px 0;
		margin-bottom:10px;
		font-weight:bold;
	}
	.utama
	{
		background:#EAF6FF;
		color:#176E9E !important;
		padding:10px;
	}
	
	.tambahan
	{
		background:#FFF3E1;
		color:#A25911 !important;
		padding:10px;
	}
	
	.mybtn
	{
		padding:5px 8px;
		border:none;
		display:inline-block;
	}
	table tr td
	{
	  padding:8px !important;
	  font-size:12px !important;
	  border:1px solid #DDD;
	}
	
	.bg-modal
	{
		width:100%;
		height:100%;
		background:rgba(0,0,0,0.5);
		top:0;
		left:0;
		position:fixed;
		z-index:999;
		display:none;
	}
	
	
	.confirm
	{
		width:400px;
		height:200px;
		background:#FFF;
		margin:10% auto;
		border-radius:5px;
	}
	
	.header-modal
	{
		background:#EEE;
		color:#333;
		font-weight:bold;
		padding:10px;
	}
	
	.body-modal
	{
		width:100%;
		margin:0 auto;
		text-align:center;
		padding-top:20px;
	}
	
	.btn-confirm
	{
		color:#FFF;
		border:none;
		background:#139DE0;
		padding:8px 16px;
		border-radius:3px;
	}
	
	.btn-confirm:hover
	{
		background:#0B72B4;
	}
	.btn-cancel
	{
		color:#FFF;
		border:none;
		background:#E44346;
		padding:8px 16px;
		border-radius:3px;
	}
	
	.btn-cancel:hover
	{
		background:#CF3437;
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
		
		
		$id = $ts_kinerja[0]->id;
		$jns_kegiatan = $ts_kinerja[0]->jns_kegiatan;	
		$tgl = $ts_kinerja[0]->tgl;
		$newDate = format_view($tgl);
		$jam_mulai = $ts_kinerja[0]->jam_mulai;
		$jam_selesai = $ts_kinerja[0]->jam_selesai;
		$vol = $ts_kinerja[0]->volume;
		$ket = $ts_kinerja[0]->ket;
		$id_kegiatan = $ts_kinerja[0]->id_kegiatan;
		
		$Aktifitas = $this->Ekin_model->select_in("mst_kegiatan", "nama_kegiatan, waktu", "WHERE id = $id_kegiatan");
		$namaAktifitas =  $Aktifitas[0]->nama_kegiatan;
		$waktuEfektif =  $Aktifitas[0]->waktu;
		
		$jns = ($jns_kegiatan == 1 ? 'Kegiatan Utama' : 'Kegiatan Tambahan');
		$class_jns = ($jns_kegiatan == 1 ? 'utama' : 'tambahan');
				
		
 ?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between flex-wrap">
                <div class="d-flex align-items-end flex-wrap">
                  <div class="mr-md-3 mr-xl-5">
                    <h2>Ubah Kinerja Harian</h2>
                    <p class="mb-md-0">Input aktifitas harian pegawai non PNS</p>
                  </div>
                  <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Dashboard&nbsp;/&nbsp;</p>
                    <p class="text-primary mb-0 hover-cursor">Kinerja</p> &nbsp;/&nbsp;
                    <p class="text-primary mb-0 hover-cursor">Ubah <?php echo $jns;?></p>
                  </div>
                </div>
                <div class="d-flex justify-content-between align-items-end flex-wrap">
                 
                 
                </div>
              </div>
            </div>
          </div>
		  
        
        <div class="row">
            <div class="col-md-5 grid-margin stretch-card">
                      <div class="card">
                        <div class="card-body">
                     
                          <h4 class="card-title <?php echo $class_jns;?>">Ubah <?php echo $jns;?></h4>
                       
                          <div class="info_date"> <?php echo format_hari($newDate);?>,  <?php echo format_full($newDate);?></div>
                          			
                            <form method="post" action="<?php echo base_url();?>kinerja/edit_process_kinerja/<?php echo $id;?>" id="post_input_kinerja">
    
                                 <div class="form-group">
                                  <input type="hidden" name="jns_kegiatan" value="<?php echo $jns_kegiatan;?>">  
                                  
                                  </div>
                                        
                                <div class="form-group">
                                   <label>Nama Kegiatan:</label>
                                    <label class="sr-only" for="inlineFormInputName2">Aktifitas</label>
                                    <input type="text" class="form-control form-control-sm" id="nama_aktifitas" autocomplete="off" value="<?php echo $namaAktifitas;?>">
                                    <input type="hidden" name="id_aktifitas" id="id_aktifitas" value="<?php echo $id_kegiatan ;?>">
                                        <div class="list-aktifitas" id="list-aktifitas">
                                            <span class="loader2"> <i class="fa fa-spinner fa-spin fa-2x fa-fw"></i> </span>
                                        </div>
                                  </div>
                                  
                                  
                                   <div class="form-group">
                                    <label>Jam Mulai - Jam Selesai:</label>
                                    <br>
                                    <input class="time precisionTime5 form-control  form-control-sm mb-2 mr-sm-2" type="text" name="jam_mulai" id="jam_mulai" style="width:120px; float:left;" value="<?php echo format_jam($jam_mulai);?>">
                                    
                                    <input type="text"  name="jam_selesai" id="jam_selesai" style="width:120px; float:left;"  class="time durationNegativeMinMax  mb-2 mr-sm-2 form-control form-control-sm" value="<?php echo format_jam($jam_selesai);?>">
                                    <div style="clear:both"></div>
                                  </div>
                                  
                                  
                                
                                  
                                    <div class="form-group">
                                    <label> Waktu Efektif ( <small>menit</small>) :</label>
                                    <input type="text" name="waktu_efektif" value="<?php echo $waktuEfektif;?>" class="form-control form-control-sm mb-2 mr-sm-2" style="width:90px" id="waktu_efektif">   
                                  </div>
                                        
                                 
                                  <div class="form-group">
                                    <label> Volume :</label>
                                    <input type="text" style="width:90px" class="form-control form-control-sm" name="volume" value="<?php echo $vol;?>" id="volume"> 
                                        <span class="loader" style="display: none"> <img src="<?php echo base_url();?>assets/images/loading.gif"></span> <br>
                                  </div>

                                     <p>
                                        <label><b> Deskripsi Pekerjaan : </b> </label> <br>
                                         <input type="text" name="ket" class="form-control form-control-sm" value="<?php echo $ket;?>" required><br>
                                     </p>
                                     
                                     <p>
                                            <button type="submit" class="btn btn-success mb-2">Simpan</button>
                                            <a href="<?php echo base_url();?>kinerja/index"  class="btn btn-danger mb-2">Kembali </a>
                                            <span class="loading_saving" style="display:none"> 
                                            <img src="<?php echo base_url();?>assets/images/new_loading.gif" width="50"> sedang menyimpan data. </span>
                                     </p>
                                     
                                     <span id="countdown" style="font-size:10px;"></span>
                                    </form>    
                                                
                            </div>
                          </div>
                        </div>
                        
                        <div class="bg-modal">
                           <div class="confirm">
                           		<div class="header-modal">Konfirmasi hapus aktifitas</div>
                                <div class="body-modal">
                                	Hapus data ini? <br><br>
                                   <form method="post" name="hapus_data" id="hapus_data_kinerja" action="<?php echo base_url();?>kinerja/ajaxHapusKinerja">
										<input type="hidden" name="id_kinerja" id="id_kinerja" value="">
                                       <button type="submit" name="btn_confirm" class="btn-confirm">Iya, hapus</button>
                                       <button type="button" name="btn_cancel" class="btn-cancel">Tidak</button>
                                   
                                   </form> 
                                    
                                </div>
                                
                           </div>
                        
                        </div>
                        
                        <?php
						  $listAsktifitas = $this->Ekin_model->getListKinerjaPegawaiPerhari($id_pegawai, format_db($newDate));
						  $totalPerhari = 0;
						  for($n=0; $n < count($listAsktifitas); $n++)
						  {
							  $vol = $listAsktifitas[$n]->volume;
							  $waktu = $listAsktifitas[$n]->waktu;
							  
							  $totalVolume = $vol+$waktu;
							  $totalPerhari = $totalPerhari +$totalVolume;
						  }
						?>
                        
                        <div class="col-md-7 grid-margin stretch-card">
                          <div class="card">
                            <div class="card-body">
                              <h4 class="card-title">List Aktifitas harian</h4>
                               <?php
							     echo '<h5>Total Input : '.$totalPerhari.' menit</h5>';
							   ?>
                               <br>
                               <div id="datalist_kinerja"> 
									  <?php
                                      
                                        
                                        for($i=0; $i < count($listAsktifitas); $i++){
                                                $jam_mulai = $listAsktifitas[$i]->jam_mulai;
                                                $jam_selesai = $listAsktifitas[$i]->jam_selesai;
                                                $volume = $listAsktifitas[$i]->volume;
                                                $ket = $listAsktifitas[$i]->ket;
                                                $status = $listAsktifitas[$i]->status;
                                                $nama_kegiatan = $listAsktifitas[$i]->nama_kegiatan;
                                                $waktu = $listAsktifitas[$i]->waktu;
                                                $jns_kegiatan = $listAsktifitas[$i]->jns_kegiatan;
                                                $totalHarian = $waktu*$volume;
												$id = $listAsktifitas[$i]->id;
                                                
                                                $jns = ($jns_kegiatan == 1 ? 'Kegiatan Utama' : 'Kegiatan Tambahan');
												
                                      ?> 
                                   
                                  <table class="table table-bordered" id="table_<?php echo $id;?>">
                                     <tr>
                                         <td width="130">Jam Kegiatan</td>
                                         <td style="font-weight:bold"><?php echo date('H:i', strtotime($jam_mulai)).' - '.date('H:i', strtotime($jam_selesai));?></td>
                                      </tr>
                                      
                                      <tr>
                                         <td>Jenis Kegiatan</td>
                                         <td style="color:#1D6AB1; font-weight:bold"><?php echo $jns ;?></td>
                                      </tr>
                                      
                                      <tr>
                                         <td>Nama Kegiatan</td>
                                         <td><?php echo $nama_kegiatan ;?></td>
                                      </tr>
                                
                                      <tr>
                                         <td>Waktu Efektif</td>
                                         <td><?php echo $waktu ;?> Menit</td>
                                      </tr>
                                      
                                      <tr>
                                         <td>Volume</td>
                                         <td><?php echo $volume ;?></td>
                                      </tr>
                                      
                                       
                                      <tr>
                                         <td>Deskripsi Kegiatan</td>
                                         <td><?php echo $ket ;?></td>
                                      </tr>
                                      
                                       <tr>
                                         <td>Total Volume</td>
                                         <td><strong><?php echo $totalHarian ;?></strong> </td>
                                      </tr>
                                      
                                        <tr>
                                         <td>&nbsp;</td>
                                         <td>
                                         		<a href="<?php echo base_url();?>kinerja/edit_kinerja/" class="mybtn btn-success"><i class="mdi mdi-pencil"></i> Ubah</a>
                                                <button type="button" value="<?php echo $id;?>" class="mybtn btn-danger delete_btn"><i class="mdi mdi-delete-forever"></i> Hapus</button>
                                         </td>
                                      </tr>
                                      
                                      
                                      
                                   </table>
                                   <p>&nbsp;</p>
                                   <?php } ?>
                               </div><!--datalist kinerja-->
                            </div>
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
  <script src="<?php echo NEW_JS_PATH;?>template.js"></script>
  <!-- endinject -->
  
 <script type="text/javascript" src="<?php echo base_url();?>assets/js/jquery-clock-timepicker.js"></script>
    
    <script type="text/javascript">
		$(document).ready(function() {
				$('.standard').clockTimePicker();
				$('.required').clockTimePicker({required:true});
				$('.separatorTime').clockTimePicker({separator:'.'});
				$('.amPmTime').clockTimePicker({useAmPm:true});
				$('.precisionTime5').clockTimePicker({precision:5});
				
				$('.duration').clockTimePicker({duration:true, maximum:'80:00'});
				$('.durationNegative').clockTimePicker({duration:true, durationNegative:true});
				$('.durationMinMax').clockTimePicker({duration:true, minimum:'1:00', maximum:'24:00'});
				$('.durationNegativeMinMax').clockTimePicker({duration:true,  precision:5});
				
		});
	$(document).ready(function(e) {
   
  
     $(".delete_btn").click(function(e) {
        	$(".bg-modal").show();
			var id = $(this).val();
			$("#id_kinerja").val(id);
				
			
     });
	 
	  $(".btn-cancel").click(function(e) {
        	$(".bg-modal").hide();
     });
	 
	 
	 
   
	$("#nama_aktifitas").focus(function(e) {
		
		var keyword = '';
		
        $("#list-aktifitas").show();
			$.ajax({
					type: "POST",
					dataType: "html",
					url: "<?php echo EKIN;?>kinerja/ajaxGetAllAktifitas",
					data:"keyword="+keyword,
					success: function(msg){
						 $("#list-aktifitas").html(msg);
					}
				});
			});
	
	waktu_efektif = 0;	
		
		$("#nama_aktifitas").keyup(function(){
		    
		    var keyword = $(this).val();
		    if(keyword=='')
		    {
		         $("#list-aktifitas").hide();
		    }else{
				 $("#list-aktifitas").show();
				 
				 $.ajax({
						type: "POST",
						dataType: "html",
						url: "<?php echo EKIN;?>kinerja/search_aktifitas_pegawai",
						data:"keyword="+keyword,
						success: function(msg){
							 $("#list-aktifitas").html(msg);
						}
					});
            			   
		    }
		  
		});
		
		
			$('#hapus_data_kinerja').submit(function() { 
                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: $(this).serialize(),
                    success: function(msg) {
						$(".body-modal").html(msg);
						setTimeout(function(){location.reload()}, 1000);
                    }
                })
                return false;
            });
			
		
		$('#post_input_kinerja').submit(function() {
				 $(".loading_saving").show();
                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: $(this).serialize(),
                    success: function(msg) {
						$(".loading_saving").html(msg);
						
						var timeleft =3;
						var downloadTimer = setInterval(function(){
						  if(timeleft <= 0){
							clearInterval(downloadTimer);
							document.getElementById("countdown").innerHTML = "Finished";
						  } else {
							document.getElementById("countdown").innerHTML = timeleft + " to refresh";
						  }
						  timeleft -= 1;
						}, 1000)
						
						
						setTimeout(function(){location.reload()}, 3000);
						
						
						
                    }
                })
                return false;
            });
			
		
		
		
		
	 $("#jam_mulai").change(function() {
		  var jam_mulai = $(this).val();
		// alert(jam_mulai);
		 // var pecah = jam_mulai.split(":");
		 // var jam_awal = pecah[0];
		 // var menit_awal = pecah[1];
		 // var resctr_jam = 
		 $("#jam_selesai").val(jam_mulai);
		 $('.durationNegativeMinMax').clockTimePicker({duration:true, minimum:jam_mulai, maximum:'23:59', precision:5});
		 $("#jam_selesai").focus();
     });
	 
	 
	 $("#jam_selesai").change(function() {
		 waktu_efektif = $("#waktu_efektif").val();
		 var jam_mulai = $("#jam_mulai").val();
		 var jam_selesai = $(this).val();
		 $(".loader").show();
		 $.ajax({
				type: "POST",
				dataType: "html",
				url: "<?php echo EKIN;?>Kinerja/hitung_volume",
				data:"waktu_efektif="+waktu_efektif+"&jam_mulai="+jam_mulai+"&jam_selesai="+jam_selesai,
				success: function(msg){
					 $("#volume").val(msg);
					 $(".loader").fadeOut();
				}
			});
     });
	 
	 
	
});
</script>
</body>
</html>
