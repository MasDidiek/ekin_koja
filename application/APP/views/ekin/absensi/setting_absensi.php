<!DOCTYPE html>
<html>
  <head>
     <?php $this->load->view('ekin/master/meta');?>
      <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
         <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <style type="text/css">
  
    </style>
    
      <script>
  $( function() {
    var dateFormat = "dd-mm-yy",
      from = $( "#from" )
        .datepicker({
          defaultDate: "+1w",
          changeMonth: true,
		  dateFormat: "dd-mm-yy",
          numberOfMonths:1
        })
        .on( "change", function() {
          to.datepicker( "option", "minDate", getDate( this ) );
        }),
      to = $( "#to" ).datepicker({
        defaultDate: "+1w",
        changeMonth: true,
		 dateFormat: "dd-mm-yy",
        numberOfMonths: 1
      })
      .on( "change", function() {
        from.datepicker( "option", "maxDate", getDate( this ) );
      });
 
    function getDate( element ) {
      var date;
      try {
        date = $.datepicker.parseDate( dateFormat, element.value );
      } catch( error ) {
        date = null;
      }
 
      return date;
    }
  } );
  </script>
  
  </head>
<body>
	
    <?php $this->load->view('ekin/master/header');?>

    <div class="page-content">
      <div class="row">
      
      <?php 
		    $this->load->view('ekin/master/left_menu');
			
			$arrayJamMasuk1 = array('06:00','06:30','07:00','07:30','08:00','08:30','09:00','09:30','10:00');
			$arrayJamMasuk2 = array('12:00','12:30','13:00','13:30','14:00','14:30','15:00','15:30','16:00','16:30' );
			$arrayJamMasuk3 = array('16:00','16:30','17:00','17:30','18:00','18:30','19:00' );
			
			$arrayJamPulang1 = array('13:00','13:30', '14:00','14:30', '15:00','15:30','16:00','16:30','17:00','17:30','18:00');
			$arrayJamPulang2 = array('22:00','22:30','23:00','23:30','00:00','00:30','01:00' );
			$arrayJamPulang3 = array('07:00','07:30','08:00','08:30','09:00','09:30','10:00');
			
			
			
		
		?>
        
        
         
     	 <div class="col-md-10">
               <div class="content-box-large">
                <div class="breadcrumb">
                    <a href="#" data-rel="collapse"><i class="glyphicon glyphicon-home"></i> &nbsp; Dashboard</a>
                     &nbsp; &rsaquo;  &nbsp;
                     Setting Absensi
                </div>
               <hr>
              <div class="panel-heading">
                <div class="panel-title"> Setting Absensi</div>
               </div>
              <div class="panel-body">
                <hr>
                <form method="post" name="setting" action="<?php echo EKIN;?>setting_absensi/save_setting">
                      <div class="form-row">
                        <div class="form-group col-md-2">
                          <label for="inputEmail4">From</label>
                          <input type="text" class="form-control" id="from" name="from" value="<?php echo date('d-m-Y');?>" >
                        </div>
                        <div class="form-group col-md-2">
                          <label for="inputPassword4">To</label>
                          <input type="text" class="form-control" id="to" name="to" value="<?php echo date('d-m-Y');?>" >
                        </div>
                        
                        
                        <div class="col-md-12">
                            <div style="margin:10px 0; padding:10px; height:35px; color:#FFF; width:100%; background:#4976B3">
                              <strong>SHIFT 1</strong>
                            </div>
                        
                        </div>
                        <div class="form-group col-md-2">
                          <label for="inputEmail4">Jam Masuk</label>
                          <select class="custom-select form-control" name="jam_masuk1">
                             
                             <?php
							    for($a=0; $a < count($arrayJamMasuk1); $a++)
								{
									echo ' <option value="'.$arrayJamMasuk1[$a].'">'.$arrayJamMasuk1[$a].'</option>';
								}
							  ?>
                             
                     
                            </select>
                        </div>
                        <div class="form-group col-md-2">
                          <label for="inputPassword4">Jam Pulang</label>
                           <select class="custom-select form-control" name="jam_pulang1">
                             
                             <?php
							    for($b=0; $b < count( $arrayJamPulang1); $b++)
								{
									echo ' <option value="'. $arrayJamPulang1[$b].'">'. $arrayJamPulang1[$b].'</option>';
								}
							  ?>
                             
                     
                            </select>
                        </div>
                        
                        
                           
                        <div class="col-md-12">
                            <div style="margin:10px 0; padding:10px; height:35px; color:#FFF; width:100%; background:#3AB85C">
                              <strong>SHIFT 2</strong>
                            </div>
                        
                        </div>
                        <div class="form-group col-md-2">
                          <label for="inputEmail4">Jam Masuk</label>
                          <select class="custom-select form-control" name="jam_masuk2">
                             
                             <?php
							    for($a=0; $a < count($arrayJamMasuk2); $a++)
								{
									echo ' <option value="'.$arrayJamMasuk2[$a].'">'.$arrayJamMasuk2[$a].'</option>';
								}
							  ?>
                             
                     
                            </select>
                        </div>
                        <div class="form-group col-md-2">
                          <label for="inputPassword4">Jam Pulang</label>
                           <select class="custom-select form-control" name="jam_pulang2">
                             
                             <?php
							    for($b=0; $b < count( $arrayJamPulang2); $b++)
								{
									echo ' <option value="'. $arrayJamPulang2[$b].'">'. $arrayJamPulang2[$b].'</option>';
								}
							  ?>
                             
                     
                            </select>
                        </div>
                        
                        
                           
                        <div class="col-md-12">
                            <div style="margin:10px 0; padding:10px; height:35px; color:#FFF; width:100%; background:#C9181B">
                              <strong>SHIFT 3</strong>
                            </div>
                        
                        </div>
                        <div class="form-group col-md-2">
                          <label for="inputEmail4">Jam Masuk</label>
                          <select class="custom-select form-control" name="jam_masuk3">
                             
                             <?php
							    for($a=0; $a < count($arrayJamMasuk3); $a++)
								{
									echo ' <option value="'.$arrayJamMasuk3[$a].'">'.$arrayJamMasuk3[$a].'</option>';
								}
							  ?>
                             
                     
                            </select>
                        </div>
                        <div class="form-group col-md-2">
                          <label for="inputPassword4">Jam Pulang</label>
                           <select class="custom-select form-control" name="jam_pulang3">
                             
                             <?php
							    for($b=0; $b < count( $arrayJamPulang3); $b++)
								{
									echo ' <option value="'. $arrayJamPulang3[$b].'">'. $arrayJamPulang3[$b].'</option>';
								}
							  ?>
                             
                     
                            </select>
                        </div>
                        
                       <div class="col-md-10">
                          <label for="keterangan">Keterangan</label>
                          <input type="text" name="keterangan" class="form-control">
                       </div>
                        
                      </div>
                      
                     <div class="cleaner"></div> 
                     <p>&nbsp;</p>
                      
                      &nbsp;&nbsp;&nbsp;&nbsp;
                      <button type="submit" class="btn btn-success">Simpan</button>
                      <a href="<?php echo EKIN;?>setting_absensi/index" class="btn btn-danger">Kembali</a>
                      
                      
                   </form>
                
                     
                
             </div>
           </div>
  	  </div>

    <footer>
         <div class="container">
         
            <div class="copy text-center">
               Copyright &copy; PKC Cilincing 2018 <a href='#'>Website</a>
            </div>
            
         </div>

      </footer>
      

  
   <link href="<?php echo EKIN_ASSETS;?>vendors/datatables/dataTables.bootstrap.css" rel="stylesheet" media="screen">
  

 
  
  </body>
</html>