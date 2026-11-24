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
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
       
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
		
		
		.popup_list
		{
			width:100%;
			height:100%;
			background:rgba(0,0,0,0.5);
			position:fixed;
			z-index:999;
			top:0;
			display:none;
		}
		
		.popup-data
		{
			width:50%;
			height:70%;
			background:#FFFFFF;
			margin:5% auto;
			z-index:999;
			padding:20px;

			
		}
		
		input[type="search"] {
			border:1px solid #999 !important;
			width:100%;
		}
		.pilih_item
		{
			cursor:pointer;
		}
		#nama_kegiatan
		{
			width:100%;
			padding:10px;
			border:1px solid #CCC !important;
			border-radius:5px;
		}
		
		 .myButton {
			-moz-box-shadow:inset 0px 1px 0px 0px #bbdaf7;
			-webkit-box-shadow:inset 0px 1px 0px 0px #bbdaf7;
			box-shadow:inset 0px 1px 0px 0px #bbdaf7;
			background:-webkit-gradient(linear, left top, left bottom, color-stop(0.05, #79bbff), color-stop(1, #378de5));
			background:-moz-linear-gradient(top, #79bbff 5%, #378de5 100%);
			background:-webkit-linear-gradient(top, #79bbff 5%, #378de5 100%);
			background:-o-linear-gradient(top, #79bbff 5%, #378de5 100%);
			background:-ms-linear-gradient(top, #79bbff 5%, #378de5 100%);
			background:linear-gradient(to bottom, #79bbff 5%, #378de5 100%);
			filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#79bbff', endColorstr='#378de5',GradientType=0);
			background-color:#79bbff;
			-moz-border-radius:6px;
			-webkit-border-radius:6px;
			border-radius:6px;
			border:1px solid #84bbf3;
			display:inline-block;
			cursor:pointer;
			color:#ffffff;
			font-family:Arial;
			font-size:15px;
			font-weight:bold;
			padding:6px 24px;
			text-decoration:none;
			text-shadow:0px 1px 0px #528ecc;
			margin-bottom:5px;
				width:200px;
			text-align:center;
		}
		.myButton:hover {
			background:-webkit-gradient(linear, left top, left bottom, color-stop(0.05, #378de5), color-stop(1, #79bbff));
			background:-moz-linear-gradient(top, #378de5 5%, #79bbff 100%);
			background:-webkit-linear-gradient(top, #378de5 5%, #79bbff 100%);
			background:-o-linear-gradient(top, #378de5 5%, #79bbff 100%);
			background:-ms-linear-gradient(top, #378de5 5%, #79bbff 100%);
			background:linear-gradient(to bottom, #378de5 5%, #79bbff 100%);
			filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#378de5', endColorstr='#79bbff',GradientType=0);
			background-color:#378de5;
		}
		  
	  @media only screen and (max-width: 600px) {
			.popup-data
			{
				width:90%;
				height:90%;
				background:#FFFFFF;
				margin:1% auto;
				z-index:99999;

				overflow:scroll;
				
			}
			
			 .myButton {
				 width:100%;
			 }
			
		}
	</style>
    
    
    <?php
	
	
	
		$tgl_kegiatan = $this->session->userdata('tgl_kegiatan');	
		
		if($tgl_kegiatan=='')
		{
			$tgl_kegiatan = date('d M Y');
		}
		
		
		?>
      <div class="popup_list">
         
         <div class="popup-data">
        				 <div class="table-responsive" style="padding:10px; height:auto;">
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                      <tr>
                                           
                                            <th>Nama Kegiatan</th>
                                     
                         
                                     </tr>
                                </thead>
                                <tbody>
                                     <?php
                                              for ($a=0; $a < count($datalist) ; $a++) {
                                                  # code...
                                                    $id      = $datalist[$a]->id;
                                                    $nama      = $datalist[$a]->nama_kegiatan;
                                                   
                                                    $waktu      = $datalist[$a]->waktu;
                                            ?>
                                            <tr>
                                               
                                                <td> <a class="pilih_item  w3-text-blue" onClick="pilih_item(<?php echo $id;?>);" ><?php echo $nama;?> (<?php echo $waktu ;?> menit)</a></td>
                                  
                                              
                                            </tr>
                                           <?php } ?>
                                </tbody>
                            </table>

       			 </div>
      
      </div>
      
   </div>
      
      
      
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
                            <h2>Input Aktifitas Tambahan</h2>
                       </div>
                        <div class="body">
                       
                            <div class="panel-body">
                                    <div class="row">
                                    <div class="col-xs-12">
                                    <!-- PAGE CONTENT BEGINS -->
                                    <div class="row">
                                    
                                
                                    
										<form method="post" action="<?php echo base_url();?>kinerja/insert_kinerja">
                                           <input type="hidden" name="jns_kegiatan" value="2">            
                                                        
                                          <div class="col-sm-12">
                                              
                                            <button  id="pilih_kegiatan"  class="myButton"><i class="fa fa-search"></i> Cari Aktifitas</button>
                                            <input type="hidden" name="id_kegiatan" value="" id="id_kegiatan">  
                                            <br><br>
                                               
                                              <label>Nama Kegiatan</label>  
                                             <div id="nama_kegiatan">-</div> 
                                               
                                               
                                          </div>
                                          
                                          
                                            
                                        <div class="lanjut_step2" style=" margin-top:10px;">  
                                         
                                         <div class="col-sm-4">
                                                <label>Tanggal</label>
                                                 <input type="text" name="tanggal" id="tanggal" style="width:200px;" autocomplete="off" class="form-control" value="<?php echo $tgl_kegiatan ;?>">
                                              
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
                                                      <textarea class="form-control" name="ket" placeholder="Tuliskan detail kegiatan" rows="3" required></textarea>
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
<?php $this->load->view('ekin/master/footer');?>
    <script src="<?php echo ASSET;?>plugins/momentjs/moment.js"></script>
       <!-- Autosize Plugin Js -->
    <script src="<?php echo ASSET;?>plugins/autosize/autosize.js"></script>
        <script src="<?php echo ASSET;?>plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<script>
  waktu_efektif = 0;
		
		
		
function pilih_item(id_kegiatan)
{
	
	 $.ajax({
		 type: "POST",
		 dataType: "html",
		 url: "<?php echo EKIN;?>Kinerja/getDataKegiatan2",
		 data:"id_kegiatan="+id_kegiatan,
		 success: function(msg){
			 
			 data_return = msg.split("-*-");
			 
			  waktu_efektif =  data_return[0];
			  nama_kegiatan =  data_return[1];
			  
			 // alert(nama_kegiatan);
			 
			   $(".popup_list").hide();
			 
			   $("#waktu_efektif").html(waktu_efektif+" Menit");
			   $("#nama_kegiatan").html(nama_kegiatan);
			   $("#id_kegiatan").val(id_kegiatan);
			   
			  
			 //$(".list_data_aktifitas_tambahan").html(msg);
			 // $(".modal-footer").html('');
		 }
	  });
}
		
$(document).ready(function(e) {
	
	$("#pilih_kegiatan").click(function(a) {
		
		$(".popup_list").show();        
    });
	
			
			$('#tanggal').bootstrapMaterialDatePicker
			({
				time: false,
				clearButton: true,
				maxDate : new Date()
			});
	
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
