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
 
    <!-- Bootstrap Material Datetime Picker Css -->
    <link href="<?php echo base_url();?>assets/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet" />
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
			min-height:250px;
			background:#FFF;
			padding:10px 20px;
			border:1px solid #EEE;
			margin-top:20px;
			line-height:25px;
			-webkit-box-shadow: 0px 2px 5px 0px rgba(209,209,209,1);
			-moz-box-shadow: 0px 2px 5px 0px rgba(209,209,209,1);
			box-shadow: 0px 2px 5px 0px rgba(209,209,209,1);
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
		  background:#16B066;
		  border:none;
		  padding:10px 20px;
		  border-radius:5px;
		  color:#FFF;
	  }
	  
	  .option-activity
	  {
		  margin-bottom:10px;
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
	?>
   
     <div class="col-xs-12 col-sm-12 col-md-8 col-lg-12">
     			 <div class="card">
                        <div class="header">
                            <h2>Data Pegawai </h2>
                       </div>
                        <div class="body">
                         <div class="panel-heading">
                         		
                                <a href="<?php echo base_url();?>dashboard/index" class="btn btn-danger">Kembali Ke dashboard</a>
                                <br> <br>
                         
                                <div class="panel-title">Input Kinerja ( Administrasi )</div>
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
                                                <div class="col-lg-7" style="padding:0">
                                                        <div class="w3-bar">
                                                        
                                                            <button class="tablink w3-red" onclick="openCity(event,'Utama')">Kegiatan Utama</button>
                                                            <button class="tablink" onclick="openCity(event,'Tambahan')">Kegiatan Tambahan</button>
                                                            
                                                            
                                                            
                                                          </div>
                                                      <br>
                                                      
                                                      
                                                       <div id="Utama" class="w3-container w3-border city">
                                                            <h3>Kegiatan Utama</h3>
                                                            <div class="widget-header">
                                                                <h6>Tanggal Aktif</h6>
                                                            </div>
                                                            <input type="text" name="tanggal" id="tgl"
                                                            value="<?php echo date('d M Y');?>" class="form-control" style="width:137px;">
                                                            
                                                            
                                                            <hr>
                                                          
                                                          <div class="option-activity">
                                                            <form method="post" action="<?php echo base_url();?>kinerja/input_kinerja_step1">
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
                                                                     
                                                                  
                                                                
                                                                <div class="lanjut_step2" style="display:none; margin-top:10px;">  
                                                                 <strong> Tanggal : </strong> <br> 
                                                                 <input type="text" name="tgl_kegiatan" autocomplete="off" id="datepicker" value="<?php echo date('d-m-Y');?>" class="form-control">
                                                                   <p>&nbsp;</p> 
                                                                   
                                                                  
                                                                    
                                                                <button type="submit" class="btn btn-success">Lanjut <i class="material-icons" style="font-size:12px">arrow_forward</i></button>
                                                                
                                                               </div>
                                                             </form> 
                                                          </div>
                                                          
                                                          
                                                            
                                                             <div class="list_data_aktifitas"></div><!--list_data_atifitas-->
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
	$(".aktifitas_tambahan").click(function(e) {
       			 $.ajax({
					 type: "POST",
					 dataType: "html",
					 url: "<?php echo EKIN;?>Kinerja/load_data_aktifitas_tambahan",
					 data:"",
					 success: function(msg){
						 $(".list_data_aktifitas_tambahan").html(msg);
						 // $(".modal-footer").html('');
					 }
				  });
    });
	
		
		$("#id_kegiatan").change(function(a) {
            	var id_kegiatan = $(this).val();
				
				if(id_kegiatan !=0)
				{
					$(".lanjut_step2").show();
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
        

	</body>
</html>
