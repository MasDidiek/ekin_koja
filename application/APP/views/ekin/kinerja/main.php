<!DOCTYPE html>
<html lang="en">
	<head>
     <?php $this->load->view('ekin/master/meta');?>
    <link href="//netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css" rel="stylesheet">
    <link href="<?php echo EKIN_ASSETS;?>vendors/form-helpers/css/bootstrap-formhelpers.min.css" rel="stylesheet">
    <link href="<?php echo EKIN_ASSETS;?>vendors/select/bootstrap-select.min.css" rel="stylesheet">
    <link href="<?php echo EKIN_ASSETS;?>vendors/tags/css/bootstrap-tags.css" rel="stylesheet">
  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
 <link rel="stylesheet" href="<?php echo base_url();?>assets/css/fullcalendar.min.css" />
     <link href="<?php echo ASSET;?>plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet" />
		<link href="<?php echo EKIN_ASSETS;?>css/forms.css" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/clockpicker/dist/bootstrap-clockpicker.min.css">
		<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/clockpicker/assets/css/github.min.css">
 
 
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link href="<?php echo EKIN_ASSETS;?>css/forms.css" rel="stylesheet">
	</head>
    <style>
	.footer-list
	{
		width:auto;
		border-top:1px solid #CCC;
		height:50px;
		margin-top:10px;
		padding-top:5px;
	}

	  .list_kegiatan
	  {
			width:100%;
			min-height:150px;
			background:#FFF;
			padding:10px 20px;
			border:1px solid #EEE;
			margin-top:20px;
			line-height:25px;
			font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
			color:#666;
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
		  width:280px;
		  background:#FFF;
		  color:#000;
		  padding:5px;
		  float:right;
		  text-align:center;
		  font-size:12px;
	  }
	   .detail-aktifitas
	   {
		   min-height:120px;
		   background:#FFF;
		   display:none;
	   }
	  .fc-center
	  {
		  margin:20px 0;
	  }
	  .fc-scroller
	  {
		  height:500px !important;
		  background:#CCC;
	  }
	  .kalender
	  {
		  margin-right:20px;
	  }
	  
	  .tablink
	  {
		  background:#63CCF8;
		  border:none;
		  padding:10px 20px;
		  color:#FFF;
		  margin-right:-3px;
	  }
	  
	  .option-activity
	  {
		  margin-bottom:10px;
	  }
	 
	 .backbtn {
	-moz-box-shadow:inset 0px 1px 0px 0px #f5978e;
	-webkit-box-shadow:inset 0px 1px 0px 0px #f5978e;
	box-shadow:inset 0px 1px 0px 0px #f5978e;
	background:-webkit-gradient(linear, left top, left bottom, color-stop(0.05, #f24537), color-stop(1, #c62d1f));
	background:-moz-linear-gradient(top, #f24537 5%, #c62d1f 100%);
	background:-webkit-linear-gradient(top, #f24537 5%, #c62d1f 100%);
	background:-o-linear-gradient(top, #f24537 5%, #c62d1f 100%);
	background:-ms-linear-gradient(top, #f24537 5%, #c62d1f 100%);
	background:linear-gradient(to bottom, #f24537 5%, #c62d1f 100%);
	filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#f24537', endColorstr='#c62d1f',GradientType=0);
	background-color:#f24537;
	-moz-border-radius:6px;
	-webkit-border-radius:6px;
	border-radius:6px;
	border:1px solid #d02718;
	display:inline-block;
	cursor:pointer;
	color:#ffffff;
	font-family:Arial;
	font-size:15px;
	font-weight:bold;
	padding:6px 24px;
	text-decoration:none;
	text-shadow:0px 1px 0px #810e05;
	margin-bottom:5px;
	width:300px;
	text-align:center;
}
.backbtn:hover {
	background:-webkit-gradient(linear, left top, left bottom, color-stop(0.05, #c62d1f), color-stop(1, #f24537));
	background:-moz-linear-gradient(top, #c62d1f 5%, #f24537 100%);
	background:-webkit-linear-gradient(top, #c62d1f 5%, #f24537 100%);
	background:-o-linear-gradient(top, #c62d1f 5%, #f24537 100%);
	background:-ms-linear-gradient(top, #c62d1f 5%, #f24537 100%);
	background:linear-gradient(to bottom, #c62d1f 5%, #f24537 100%);
	filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#c62d1f', endColorstr='#f24537',GradientType=0);
	background-color:#c62d1f;
	text-decoration:none;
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
		width:300px;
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
	text-decoration:none;
}
.myButton:active {
	position:relative;
	top:1px;
}


	  
	  @media only screen and (max-width: 600px) {
			body {
				background-color: lightblue;
			}
			
			 .kalender
	  {
		  margin-right:0;
	  }
			
		}


	</style>
<body class="theme-cyan">
    <script>
    function openCity(evt, cityName) {
      var i, x, tablinks;
      x = document.getElementsByClassName("city");
      for (i = 0; i < x.length; i++) {
          x[i].style.display = "none";
      }
      tablinks = document.getElementsByClassName("tablink");
      for (i = 0; i < x.length; i++) {
          tablinks[i].className = tablinks[i].className.replace(" w3-red", "");
      }
      document.getElementById(cityName).style.display = "block";
      evt.currentTarget.className += " w3-red";
    }
    </script>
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
	//$this->load->view('ekin/master/left_sidebar');
	
	$today = date('d-m-Y');
	?>
   
     <div class="col-xs-12 col-sm-12 col-md-8 col-lg-12">
     			 <div class="card">
                        <div class="header">
                            <h2>Data Pegawai </h2>
                       </div>
                       
                    
                        <div class="body">
                         <div class="panel-heading">
                                    <a href="<?php echo base_url();?>dashboard/index" class="backbtn"><i class="material-icons">dashboard</i> Kembali Ke dashboard</a>
                                    <a href="<?php echo base_url();?>Kinerja/input_kinerja_utama" class="myButton"><i class="material-icons">create</i> Input Aktifitas Utama</a>
                                    <a href="<?php echo base_url();?>Kinerja/input_kinerja_tambahan" class="myButton"> <i class="material-icons">add_box</i> Input Aktifitas Tambahan</a>
                                    
                                    <hr>
                                <div class="panel-title"><h3>List Kinerja Pegawai</h3></div>
                            </div>
                            
                            <div class="panel-body">
                                    <div class="row">
                                        <div class="col-xs-12">
                                            <!-- PAGE CONTENT BEGINS -->
                                            <div class="row">
                                                <div class="col-lg-4 kalender" style="background:#FFF; border:2px solid #CCC; min-height:550px">
                                                    <div class="space"></div>
                                                        <br>
                                                    <div id="calendar" ></div>
                                                </div>
                                         
                                                  <div class="col-md-7" style="background:#FFF; border:2px solid #CCC;">      
                                                    
                                                            <h3>List Kegiatan</h3>
                                                            <div class="widget-header">
                                                                <h6>Tanggal Aktif</h6>
                                                            </div>
                                                            <input type="text" name="tanggal" id="tgl"
                                                            value="<?php echo date('d M Y');?>" class="form-control" style="width:137px;">
                                                            
                                                            
                                                            <hr>
                                                       
                                                            
                                                             <div class="list_data_aktifitas"></div><!--list_data_atifitas-->
                                                  
                                                   </div>
                                                           
                                     
                                    </div><!-- /.row -->
                                </div><!-- /.page-content -->
                            </div>
                         </div>   
                  </div>               
           </div>
           
           </div>

<?php $this->load->view('ekin/master/footer');?>


		<!-- basic scripts -->
		<!--[if !IE]> -->
		<script src="<?php echo base_url();?>assets/js/jquery.2.1.1.min.js"></script>
        
      
		<!-- <![endif]-->
		<!--[if IE]>
        
        
        
<script src="<?php echo base_url();?>assets/js/jquery.1.11.1.min.js"></script>
<![endif]-->
		<!--[if !IE]> -->
		<script type="text/javascript">
			window.jQuery || document.write("<script src='<?php echo base_url();?>assets/js/jquery.min.js'>"+"<"+"/script>");
		</script>
		<!-- <![endif]-->
		<!--[if IE]>
<script type="text/javascript">
 window.jQuery || document.write("<script src='<?php echo base_url();?>assets/js/jquery1x.min.js'>"+"<"+"/script>");
</script>
<![endif]-->
		<script type="text/javascript">
			if('ontouchstart' in document.documentElement) document.write("<script src='<?php echo base_url();?>assets/js/jquery.mobile.custom.min.js'>"+"<"+"/script>");
		</script>
		<script src="<?php echo base_url();?>assets/js/bootstrap.min.js"></script>
		<!-- page specific plugin scripts -->

		<script src="<?php echo base_url();?>assets/js/moment.min.js"></script>
		<script src="<?php echo base_url();?>assets/js/fullcalendar.min.js"></script>


		<!-- inline scripts related to this page -->
		<script type="text/javascript">
		var test = moment().subtract(5, 'days').format('YYYY-MM-DD');
		//alert(test);
			jQuery(function($) {
/* initialize the external events
	-----------------------------------------------------------------*/
	$('#external-events div.external-event').each(function() {
		// create an Event Object (http://arshaw.com/fullcalendar/docs/event_data/Event_Object/)
		// it doesn't need to have a start or end
		var eventObject = {
			title: $.trim($(this).text()) // use the element's text as the event title
		};
		// store the Event Object in the DOM element so we can get to it later
		$(this).data('eventObject', eventObject);
		// make the event draggable using jQuery UI
		$(this).draggable({
			zIndex: 999,
			revert: true,      // will cause the event to go back to its
			revertDuration: 0  //  original position after the drag
		});
	});
	
	
	$(document).ready(function(e) {
		
		tgl_aktif = '<?php echo $today;?>';
         $.ajax({
					 type: "POST",
					 dataType: "html",
					 url: "<?php echo EKIN;?>kinerja/load_data_aktifitas_pegawai",
					 data:"tgl_aktif="+tgl_aktif,
					 success: function(msg){
						 $(".list_data_aktifitas").html(msg);
						 // $(".modal-footer").html('');
					 }
				  });
    });
	
	
		waktu_efektif = 0;
		
		$("#id_kegiatan").change(function(a) {
            var id_kegiatan = $(this).val();
				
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
						  $("#waktu_efektif").val(msg+" Menit");
						 //$(".list_data_aktifitas_tambahan").html(msg);
						 // $(".modal-footer").html('');
					 }
				  });
				  
				  
			}else{
				$(".lanjut_step2").hide();
			}
				
				//alert(nilai);
        });
		
		
	/* initialize the calendar
	-----------------------------------------------------------------*/
	var date = new Date();
	var d = date.getDate();
	var m = date.getMonth();
	var y = date.getFullYear();
	var calendar = $('#calendar').fullCalendar({
		//isRTL: true,
		 buttonHtml: {
			prev: '<i class="ace-icon fa fa-chevron-left"></i>',
			next: '<i class="ace-icon fa fa-chevron-right"></i>'
		},
		header: {
			left: 'prev,next today',
			center: 'title',
			right: 'month,agendaWeek,agendaDay'
		},
		events: <?php echo $dataJson;?>
		,
		editable: false,
		droppable: false, // this allows things to be dropped onto the calendar !!!
		drop: function(date, allDay) { // this function is called when something is dropped
			// retrieve the dropped element's stored Event Object
			var originalEventObject = $(this).data('eventObject');
			var $extraEventClass = $(this).attr('data-class');
			// we need to copy it, so that multiple events don't have a reference to the same object
			var copiedEventObject = $.extend({}, originalEventObject);
			// assign it the date that was reported
			copiedEventObject.start = date;
			copiedEventObject.allDay = allDay;
			if($extraEventClass) copiedEventObject['className'] = [$extraEventClass];
			// render the event on the calendar
			// the last `true` argument determines if the event "sticks" (http://arshaw.com/fullcalendar/docs/event_rendering/renderEvent/)
			$('#calendar').fullCalendar('renderEvent', copiedEventObject, true);
			// is the "remove after drop" checkbox checked?
			if ($('#drop-remove').is(':checked')) {
				// if so, remove the element from the "Draggable Events" list
				$(this).remove();
			}
		}
		,
		selectable: true,
		selectHelper: true,
		select: function(start, end, allDay) {
				var tgl = ubahformat(start);
				$("#tgl").val(tgl);
				$("#tgl_utama").val(tgl);
				$("#tgl_tambahan").val(tgl);
			    $(".list_data_aktifitas").html("<img src='<?php echo base_url();?>assets/images/loading.gif'>");
				var tgl_aktif = $("#tgl").val();
				 $.ajax({
					 type: "POST",
					 dataType: "html",
					 url: "<?php echo EKIN;?>kinerja/load_data_aktifitas_pegawai",
					 data:"tgl_aktif="+tgl_aktif,
					 success: function(msg){
						 $(".list_data_aktifitas").html(msg);
						 // $(".modal-footer").html('');
					 }
				  });
				/*	bootbox.prompt("What is your name?", function(result) {
					});
			calendar.fullCalendar('unselect');*/
		}
		,
		eventClick: function(calEvent, jsEvent, view) {
			//display a modal
			var modal =
			'<div class="modal fade">\
			  <div class="modal-dialog"  style="z-index:9999">\
			   <div class="modal-content">\
				 <div class="modal-body">\
				   <button type="button" class="close" data-dismiss="modal" style="margin-top:-10px;">&times;</button>\
				   <form class="no-margin">\
					  <label>Kegiatan  &nbsp;</label>\
					  ' + calEvent.title + '\
					 \
				   </form>\
				 </div>\
				 <div class="modal-footer">\
					<button type="button" class="btn btn-sm btn-danger" data-action="delete"><i class="ace-icon fa fa-trash-o"></i> Hapus</button>\
					<button type="button" class="btn btn-sm" data-dismiss="modal"><i class="ace-icon fa fa-times"></i> Cancel</button>\
				 </div>\
			  </div>\
			 </div>\
			</div>';
			var modal = $(modal).appendTo('body');
			modal.find('form').on('submit', function(ev){
				ev.preventDefault();
				calEvent.title = $(this).find("input[type=text]").val();
				calendar.fullCalendar('updateEvent', calEvent);
				modal.modal("hide");
			});
			modal.find('button[data-action=delete]').on('click', function() {
				calendar.fullCalendar('removeEvents' , function(ev){
			    var id_keg = calEvent.id_kegiatan;
				    $.ajax({
					 type: "POST",
					 dataType: "html",
					 url: "<?php echo EKIN;?>kinerja/ajax_delete_kegiatan",
					 data:"id_kegiatan="+id_keg,
					 success: function(msg){
					 }
				  });
					return (ev._id == calEvent._id);
				})
				modal.modal("hide");
			});
			modal.modal('show').on('hidden', function(){
				modal.remove();
			});
			//console.log(calEvent.id);
			//console.log(jsEvent);
			//console.log(view);
			// change the border color just for fun
			//$(this).css('border-color', 'red');
		}
	});
	function ubahformat(tgl)
	{
		var str = tgl.toString();
		var splitdata = str.split(" ");
		var ar1 = splitdata[1];
		var ar2 = splitdata[2];
		var ar3 = splitdata[3];
		var dateFormated = ar2+" "+ar1+" "+ar3;
		return dateFormated;
	}
})
		</script>
  

<script type="text/javascript" src="<?php echo base_url();?>assets/clockpicker/assets/js/bootstrap.min.js"></script>

<script type="text/javascript" src="<?php echo base_url();?>assets/clockpicker/assets/js/highlight.min.js"></script>
<script type="text/javascript">
hljs.configure({tabReplace: '    '});
hljs.initHighlightingOnLoad();
</script>
           <!-- Moment Plugin Js -->
    <script src="<?php echo ASSET;?>plugins/momentjs/moment.js"></script>
       <!-- Autosize Plugin Js -->
    <script src="<?php echo ASSET;?>plugins/autosize/autosize.js"></script>

    
	</body>
</html>
