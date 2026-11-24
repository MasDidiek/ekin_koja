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
	  
	.autocomplete-items {
		  position: absolute;
		  border: 1px solid #d4d4d4;
		  border-bottom: none;
		  border-top: none;
		  z-index: 99;
		  /*position the autocomplete items to be the same width as the container:*/
		  top: 100%;
		  left: 0;
		  right: 0;
		}
		
		.autocomplete-items div {
		  padding: 10px;
		  cursor: pointer;
		  background-color: #fff; 
		  border-bottom: 1px solid #d4d4d4; 
		}
		
		.autocomplete-items div:hover {
		  /*when hovering an item:*/
		  background-color: #e9e9e9; 
		}
		
		.autocomplete-active {
		  /*when navigating through the items using the arrow keys:*/
		  background-color: DodgerBlue !important; 
		  color: #ffffff; 
		}
	</style>
<body class="theme-cyan">
<?php
  $tgl_kegiatan = $tgl= $this->session->userdata('tgl_kegiatan');
 ?>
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
	  $date = date('d M Y', strtotime($tgl_kegiatan));
	  
	  $tgl_format = format_db($tgl_kegiatan);
	  
	  ?>
    <section class="content">
       
            <div class="block-header">
                <h2>DASHBOARD</h2>
            </div>
            <div class="row clearfix">
                <!-- Task Info -->
                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-12">
                    <div class="card">
                        <div class="header">
                            <h2>Data Pegawai </h2>
                       </div>
                        <div class="body">
                         <div class="panel-heading">
                                <div class="panel-title">Input Kinerja ( Administrasi )</div>
                            </div>
                            <div class="panel-body">
                        <div class="row">
                            <div class="col-xs-12">
                                <!-- PAGE CONTENT BEGINS -->
                                <div class="row">
                                   
				</div>
			<div class="col-sm-7" style="padding:0">
                               <div id="Utama" class="w3-container w3-border city">
                                    <h3>Kegiatan Tambahan</h3>
                                   	<hr>
											<h5><b>Input Kegiatan Tambahan</b></h5>
                                             <br>
                                        <div class="widget-header">
                                             <label>Tanggal</label>
                                        </div>
                                     
                                         <br>
							 <form action="<?php echo EKIN;?>kinerja/insert_kinerja" method="post" name="input_kinerja">
                                          		<input type="hidden" name="jns_kegiatan" value="2">
                                           <input type="date" name="tanggal" id="tgl_utama" value="<?php echo $tgl_format;?>" style="padding:5px; background:#D3FCFF; border:1px solid #CCC">
                                           <br><br>
                                           
                                           
                                          
                                            <div class="row clearfix">
                                                    <div class="col-sm-12">
                                                      <label>Aktifitas</label>
                                                      <!--<input type="text" name="nama_kegiatan" id="nama_kegiatan" placeholder="cari aktifitas" class="form-control" autocomplete="off">
                                                        <div class="autocomplete" style="overflow:auto; width:40%; height:500px;"></div>
                                        				<input type="hidden" name="id_kegiatan" value="" id="id_kegiatan">-->
                                                        
                                                     
                                                            <input id="nama_kegiatan" type="text" name="nama_kegiatan" placeholder="Cari aktifitas"  autocomplete="off" style="width:100%; padding:5px; border:1px solid #CCC;">
                                                            <div class="autocomplete" style="width:90%; background:#CCCACA; display:block"></div>
                                                            <input type="hidden" name="id_kegiatan" value="" id="id_kegiatan">
                                                   
                                                    
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <label>Waktu Efektif</label> :
                                                        <div class="waktu_efektif"></div> 
                                                    </div>
                                                    <div class="cleaner"></div>
                                                     <div class="col-sm-3">
                                                        <label>Jam Mulai</label>
                                                        <div class="input-group clockpicker" style="width:120px;  background:#EEE">
                                                       		 <input type="text" class="form-control" name="jam_mulai" id="jam_mulai" value="00:00">
                                                            <span class="input-group-addon">
                                                           	 <span class="glyphicon glyphicon-time"></span>
                                                            </span>
                                                        </div>
                                                      </div>
                                                      <div class="col-sm-3">
                                                        <label>Jam Selesai</label>
                                                        <div class="input-group clockpicker"  style="width:120px; background:#EEE">
                                                        	<input type="text" class="form-control" name="jam_selesai" id="jam_selesai" value="00:00">
                                                            <span class="input-group-addon">
                                                           	 <span class="glyphicon glyphicon-time"></span>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="cleaner"></div>
                                                    <div class="col-sm-6">
                                                       <label>Volume</label>
                                                      <select name="volume" class="form-control" id="volume"></select>
                                                          <span class="loader" style="display:none">
                                                                <div class="preloader pl-size-xs">
                                                                        <div class="spinner-layer pl-red-grey">
                                                                            <div class="circle-clipper left">
                                                                                <div class="circle"></div>
                                                                            </div>
                                                                            <div class="circle-clipper right">
                                                                                <div class="circle"></div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                        </span>
                                                    </div>
                                                    <div class="cleaner"></div>
                                                    <div class="col-sm-10">
                                                       <label>Keterangan</label>
                                                      <textarea class="form-control" name="ket" placeholder="Tuliskan detail kegiatan" rows="3" required></textarea>
                                                    </div>
                                                      <div class="cleaner"></div>
                                                    <div class="col-sm-6">
                                                       <label>&nbsp;</label>
                                                       <button type="submit" class="btn btn-primary">
                                                            <i class="fa fa-save"></i>
                                                            Simpan
                                                        </button>
                                                    </div>
                                           </div>
                                        </div>
                                    </div>
                                          <div>
                                            </div>
                                        </form>
                              </div>
                               <div id="Tambahan" class="w3-container w3-border city" style="display:none">
                            	  <h3>Kegiatan Tambahan</h3>
                                 	  <a href="<?php echo EKIN;?>kinerja/tambah_aktifitas_tambahan" class="btn btn-info btn-sm pull-right">Tambah Laporan</a>
                                      <div class="cleaner"></div><br><br>
                                      <div class="list_data_aktifitas_tambahan"></div>
                                      <br>
                              </div>
                      </div>
								<!-- PAGE CONTENT ENDS -->
							</div><!-- /.col -->
						</div><!-- /.row -->
					</div><!-- /.page-content -->
				</div>
			
                        <div class="cleaner"></div>
                        <p>&nbsp;</p>
                        </div>
                    </div>
                </div>
                <!-- #END# Task Info -->
            </div>
        </div>
    </section>
<?php $this->load->view('ekin/master/footer');?>

 <script>
		 $(document).ready(function(e) {
			 $("#nama_kegiatan").keyup(function(){
		      var keyword = $(this).val();
			  
			
				 $(".autocomplete").show();
				   $.ajax({
					 type: "POST",
					 dataType: "html",
					 url: "<?php echo EKIN;?>Master/search_kegiatan",
					 data:"keyword="+keyword,
					 success: function(msg){
						  $(".autocomplete").html(msg);   
						 
						 
					 }
				  });  
		    });
			
			

    	$("#jam_selesai").change(function(e) {
			var jam_mulai = $("#jam_mulai").val();
			var jam_selesai = $(this).val();
           //alert(jam_mulai);
           $(".loader").show();
		 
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
    <script src="<?php echo ASSET;?>plugins/momentjs/moment.js"></script>
       <!-- Autosize Plugin Js -->
    <script src="<?php echo ASSET;?>plugins/autosize/autosize.js"></script>
	   <!-- Bootstrap Material Datetime Picker Plugin Js -->
    <script src="<?php echo ASSET;?>plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
	</body>
</html>
