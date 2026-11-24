<!DOCTYPE html>
<html lang="en">
	<head>
     <?php $this->load->view('ekin/master/meta');?>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <!-- Bootstrap Material Datetime Picker Css -->
    <link href="<?php echo ASSET;?>plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet" />
		<link href="<?php echo EKIN_ASSETS;?>css/forms.css" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/clockpicker/dist/bootstrap-clockpicker.min.css">
		<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/clockpicker/assets/css/github.min.css">
       
    <link href="<?php echo ASSET;?>css/forms.css" rel="stylesheet">
	</head>
    <style>
	  .list_kegiatan
	  {
			width:100%;
			height:160px;
			background:#FFF;
			padding:10px 20px;
			border:1px solid #EEE;
			margin-bottom:20px;
			line-height:25px;
			-webkit-box-shadow: 0px 2px 5px 0px rgba(209,209,209,1);
			-moz-box-shadow: 0px 2px 5px 0px rgba(209,209,209,1);
			box-shadow: 0px 2px 5px 0px rgba(209,209,209,1);
			color:#666;
	  }
		#jam_mulai, #jam_selesai
		{
			background: #FFF;
			padding: 5px;
			border: 1px solid #CCC;
		}
	    .list_kegiatan:hover
	  {
			-webkit-box-shadow: 0px 2px 5px 0px rgba(156,161,255,1);
			-moz-box-shadow: 0px 2px 5px 0px rgba(156,161,255,1);
			box-shadow: 0px 2px 5px 0px rgba(156,161,255,1);
			color:#666;
	  }
	  .jmlh
	  {
		  width:180px;
		  background:#D8F3E2;
		  color:#31802F;
		  padding:5px;
		  float:right;
		  text-align:center;
	  }
	  .infodate
	  {
		  font-size:18px;
		  margin:18%;
		  text-align:center;
		  width:auto;
	  }
	  .fc-center
	  {
		  margin:20px 0;
	  }
	</style>
<body class="theme-cyan">
    <!-- Page Loader -->
    <!-- #END# Page Loader -->
    <!-- Overlay For Sidebars -->
  <!--  <div class="overlay"></div>-->
    <!-- #END# Overlay For Sidebars -->
    <!-- Search Bar -->
    <div class="search-bar">
        <div class="search-icon">
            <i class="material-icons">search</i>
        </div>
        <input type="text" placeholder="START TYPING...">
        <div class="close-search">
            <i class="material-icons">close</i>
        </div>
    </div>
    <!-- #END# Search Bar -->
    <!-- Top Bar -->
    <?php 
	$this->load->view('ekin/master/navbar');
	$this->load->view('ekin/master/left_sidebar');
	
	  $id_pegawai = $this->uri->segment(3);
	  $id_aktifitas =$this->uri->segment(4);
		
		$tgl_kegiatan = $this->session->userdata('tgl_kegiatan');	
		
		if($tgl_kegiatan=='')
		{
			$tgl_kegiatan = date('d M Y');
		}
	  ?>
      
    
    <section class="content">
        <div class="container-fluid">
            <div class="block-header">
                <h2>Input Kinerja</h2>
            </div>
            <div class="row clearfix">
                <!-- Task Info -->
                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-12">
                    <div class="card">
                        <div class="header">
                            <h2>Input Aktifitas Utama</h2>
                       </div>
                        <div class="body">
                       
                            <div class="panel-body">
                                    <div class="row">
                                    <div class="col-xs-12">
                                    <!-- PAGE CONTENT BEGINS -->
                                    <div class="row">
                                    
										<form method="post" action="<?php echo base_url();?>kinerja/insert_kinerja">
                                           <input type="hidden" name="jns_kegiatan" value="1">            
                                                        
                                             <div class="col-sm-12">
                                              <label>Pilih Aktifitas</label>
                                                 <select name="id_kegiatan" class="form-control" id="id_kegiatan">
                                                    
                                                    <option value="0">--Pilih Aktifitas--</option>
                                                        <?php
                                                        
                                                        for($l=0; $l < count($aktifitas_pegawai); $l++)
                                                        {
                                                            
                                                            $id_aktifitas_list = $aktifitas_pegawai[$l]->id_aktifitas;
                                                            $nama_kegiatan_db = $aktifitas_pegawai[$l]->nama_kegiatan;
                                                            $waktu = $aktifitas_pegawai[$l]->waktu;
                                                                
                                                            echo '<option value="'.$id_aktifitas_list.'">'.$nama_kegiatan_db.' ('.$waktu.') </option>';
                                                            
                                                        
                                                        }
                                                        ?>
                                               </select>
                                          </div>
                                                             
                                                                          
                                                                        
                                                                <div class="lanjut_step2" style=" margin-top:10px;">  
                                                                 
                                                                 <div class="col-sm-4">
                                                                        <label>Tanggal</label>
                                                                          <input type="text" name="tanggal" id="tanggal" style="width:200px;" autocomplete="off" class="form-control" value="<?php echo $tgl_kegiatan;?>">
                                                                      
                                                                  </div>
                                                                           
                                                                          <div class="cleaner"></div>
                                                                          
                                                             <div class="col-sm-4">
                                                                   <label>Jam Mulai</label>
                                                                    <div class="input-group clockpicker" style="background:#EEE; border:1px solid #CCC;">
                                                                        <input type="text" class="form-control" name="jam_mulai" id="jam_mulai" value="00:00" style="padding:0 5px;">
                                                                        <span class="input-group-addon">
                                                                         <span class="glyphicon glyphicon-time"></span>
                                                                        </span>
                                                                    </div>
                                                              </div>
                                                              <div class="col-sm-4">
                                                                  <label>Jam Selesai</label>
                                                                  <div class="input-group clockpicker"  style="background:#EEE; border:1px solid #CCC; ">
                                                                    <input type="text" class="form-control" name="jam_selesai" id="jam_selesai" value="00:00" style="padding:0 5px;">
                                                                    <span class="input-group-addon">
                                                                        <span class="glyphicon glyphicon-time"></span>
                                                                    </span>
                                                                   </div>
                                                             </div>
                                                            <div class="cleaner"></div>
                                                             <div class="col-sm-3">
                                                               <label>Waktu Efektif</label>
                                                              
                                                                <div  class="form-control" style="border:none; color:#126C9E; font-weight:bold"  id="waktu_efektif">0</div>
                                                              
                                                            </div>
                                                            
                                                            <div class="col-sm-3">
                                                               <label>Volume</label>
                                                                <div class="form_select"> 0 </div>
                                                            </div>
                                                            <div class="cleaner"></div>
                                                            <div class="col-sm-10">
                                                               <label>Deskripsi Pekerjaan</label>
                                                           
                                                              
                                                              <input type="text" name="ket" class="form-control"  placeholder="Tuliskan detail kegiatan" required>
                                                           
                                                            </div>
                                                            
                                                                   <div class="cleaner"></div>
                                                                   
                                                                     <div class="col-sm-10">
                                                                        <button type="submit" class="btn btn-success">Simpan</button>
                                                                        <a href="<?php echo base_url();?>dashboard/index"  class="btn btn-danger">Batal </a>
                                                                      </div>  
                                                                  </div>
                                                               </form>    
                                                          </div>
                              </div>
                             
                      </div>
								<!-- PAGE CONTENT ENDS -->
							</div><!-- /.col -->
						</div><!-- /.row -->
					</div><!-- /.page-content -->
				</div>
			</div><!-- /.main-content -->
                        <div class="cleaner"></div>
                        <p>&nbsp;</p>
                        </div>
                    </div>
                </div>
                <!-- #END# Task Info -->
            </div>
        </div>
    </section>

    <script src="<?php echo ASSET;?>plugins/momentjs/moment.js"></script>
       <!-- Autosize Plugin Js -->
    <script src="<?php echo ASSET;?>plugins/autosize/autosize.js"></script>
        <script src="<?php echo ASSET;?>plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<script>
  waktu_efektif = 0;
		
		$("#id_kegiatan").change(function(a) {
            var id_kegiatan = $(this).val();
			$("#waktu_efektif").html('<img src="<?php echo base_url();?>assets/images/loading.gif">');	
				
			if(id_kegiatan !=0)
			{
				$(".lanjut_step2").show();
				
				 $.ajax({
					 type: "POST",
					 dataType: "html",
					 url: "<?php echo EKIN;?>Kinerja/getDataKegiatan",
					 data:"id_kegiatan="+id_kegiatan,
					 success: function(msg){
						 waktu_efektif =  msg;
						  $("#waktu_efektif").html(msg+" Menit");
						 //$(".list_data_aktifitas_tambahan").html(msg);
						 // $(".modal-footer").html('');
					 }
				  });
				  
				  
			}else{
				alert('aktifitas wajib dipilih');
			}
				
				//alert(nilai);
        });
		
		
$(document).ready(function(e) {
	
	
			//$.material.init();
    	$("#jam_selesai").change(function(e) {
			var jam_mulai = $("#jam_mulai").val();
			var jam_selesai = $(this).val();
           //alert(jam_mulai);
           $(".form_select").html(' <img src="<?php echo base_url();?>assets/images/loading.gif"> ');
		  
		  	 $.ajax({
					 type: "POST",
					 dataType: "html",
					 url: "<?php echo EKIN;?>Kinerja/cekTimeDiff",
					 data:"jam_mulai="+jam_mulai+"&jam_selesai="+jam_selesai,
					 success: function(msg){
						  jam_selesai = msg;
						  $("#jam_selesai").val(jam_selesai);
					 }
				  });
					$.ajax({
					 type: "POST",
					 dataType: "html",
					 url: "<?php echo EKIN;?>Kinerja/hitung_volume",
					 data:"waktu_efektif="+waktu_efektif+"&jam_mulai="+jam_mulai+"&jam_selesai="+jam_selesai,
					 success: function(msg){
					      $(".loader").fadeOut(100);
						  $(".form_select").html('  <select name="volume" class="form-control" id="volume"></select>');
						  $("select#volume").html(msg);
					 }
				  });
        });;
});
</script>
<script type="text/javascript" src="<?php echo base_url();?>assets/clockpicker/assets/js/bootstrap.min.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>assets/clockpicker/dist/bootstrap-clockpicker.min.js"></script>
<script type="text/javascript">
jam_mulai  = 0;
jam_selesai = 0;
waktu_efektif = 0;
$("#kegiatan").change(function(e) {
		var data = $(this).val();
var eplx = data.split("/");
var id = eplx[0];
waktu_efektif = eplx[1];
$(".waktu").html(waktu_efektif);
});
$('.clockpicker').clockpicker({
placement: 'top',
align: 'left',
donetext: 'Done'
});
$('.clockpicker').clockpicker()
		.find('input').change(function(){
				console.log(this.value);
jam_mulai = $(this).val();
 });
$('.clockpicker2').clockpicker({
placement: 'top',
align: 'left',
donetext: 'Done'
});
$('.clockpicker2').clockpicker()
		.find('input').change(function(){
				console.log(this.value);
jam_selesai = $(this).val();
$.ajax({
type: "POST",
dataType: "html",
url: "<?php echo EKIN;?>Kinerja/cekTimeDiff",
data:"jam_mulai="+jam_mulai+"&jam_selesai="+jam_selesai,
success: function(msg){
	jam_selesai = msg;
	$("#jam_selesai").val(jam_selesai);
}
});
$.ajax({
type: "POST",
dataType: "html",
url: "<?php echo EKIN;?>Kinerja/hitung_volume",
data:"waktu_efektif="+waktu_efektif+"&jam_mulai="+jam_mulai+"&jam_selesai="+jam_selesai,
success: function(msg){
 $("select#volume").html(msg);
}
});
 });
var input = $('#single-input').clockpicker({
		placement: 'bottom',
		align: 'left',
		autoclose: true,
		'default': 'now'
});
// Manually toggle to the minutes view
$('#check-minutes').click(function(e){
		// Have to stop propagation here
		e.stopPropagation();
		input.clockpicker('show')
						.clockpicker('toggleView', 'minutes');
});
if (/mobile/i.test(navigator.userAgent)) {
		$('input').prop('readOnly', true);
}
</script>
<script type="text/javascript" src="<?php echo base_url();?>assets/clockpicker/assets/js/highlight.min.js"></script>
<script type="text/javascript">
hljs.configure({tabReplace: '    '});
hljs.initHighlightingOnLoad();
</script>
           <!-- Moment Plugin Js -->


	</body>
</html>
