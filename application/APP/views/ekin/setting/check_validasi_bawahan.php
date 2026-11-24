<!DOCTYPE html>
<html>
  <head>
      <?php $this->load->view('ekin/master/meta');?>

        <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
      <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
      <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
   <script>
   $(document).ready(function(){

    $(".monthPicker").datepicker({ 
		dateFormat: 'MM yy',
		changeMonth: true,
	    changeYear: true,
	    showButtonPanel: true,

	    onClose: function(dateText, inst) {  
            var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val(); 
            var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val(); 
            $(this).datepicker('setDate', new Date(year, month, 1)); 
        }
	});
	
	$(".monthPicker").focus(function () {
		$(".ui-datepicker-calendar").hide();
		$("#ui-datepicker-div").position({
			  my: "center top",
			  at: "center bottom",
			  of: $(this)
			});
		
	});
    
});
   </script>
  </head>
  <body>

    <?php $this->load->view('ekin/master/header');?>
    <div class="page-content">
      <div class="row">
     	 <?php $this->load->view('ekin/master/left_menu');?>
         
         <?php
		   //print_array($this->session->userdata);
		   $bln 	= $this->session->userdata('bln');
		   $bln_db  = $this->session->userdata('bln_db');
		   $bln_now = date('M-Y');
		   
		   if($bln=='')
		   {
			   $bln= $bln_now;
			   $bln_db = date('Y-m');
		   }
		   
		 ?>

      <div class="col-md-10">
        <div class="content-box-large">
         	<div class="breadcrumb">
                <a href="#" data-rel="collapse"><i class="glyphicon glyphicon-home"></i> &nbsp; Dashboard</a>
                 &nbsp; &rsaquo;  &nbsp;
                 Check Validasi Bawahan
            </div>
           <hr>
         
          	<h4>Check Validasi Bawahan</h4>
        
       
          <div class="cleaner"></div>
            <br>
            <form method="post" action="<?php echo EKIN;?>Setting/validasi_by_month" name="validasi">
			<input type="text" name="bulan" class="form-control monthPicker" value="<?php echo $bln;?>" style="width:140px; float:left">
             <button type="submit" class="btn btn-info" style=" margin-left: 5px; float:left">submit</button>
            </form>
             <div class="cleaner"></div>
            <br><br>

             <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                        <th style="text-align:center">No.</th>
                        <th  width="100">NIP</th>
                        <th>Nama Pegawai</th>
                        <th>Jumlah Aktifitas</th>                     
                        <th>Jumlah Sudah Validasi</th>
                        <th>Jumlah Belum Validasi</th>
                       
                        <th  style="text-align:center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="get_customer">

                        <?php
						  
						  $date = $bln_db;
						  
                          for ($a=0; $a < count($datalist) ; $a++) {
                                $id_pegawai     = $datalist[$a]->id_pegawai;
                                $nama    = $datalist[$a]->nama;
                                $nip      = $datalist[$a]->nip;
								
								$all = $this->Ekin_model->getJumlahKinerja($date, $id_pegawai, 'semua', $date);
							    $pending = $this->Ekin_model->getJumlahKinerja($date, $id_pegawai, 'nol', $date);
								$setujui = $this->Ekin_model->getJumlahKinerja($date, $id_pegawai, 1, $date);
								$tolak  = $this->Ekin_model->getJumlahKinerja($date, $id_pegawai, 2, $date);
								$total = $setujui+$tolak;
                               

                        ?>

                        <tr>

                            <td  style="text-align:center"><?php echo ($a+1);?></td>                          
                            <td> <?php echo   '<strong>'.$nip.'</strong><br>';?></td>                           
                            <td  style="text-align:left"><?php echo $nama;?></td>
                            <td  style="text-align:center; font-weight:bold"><?php echo $all;?></td>
                            <td  style="text-align:center; font-weight:bold"><?php echo $total;?></td>
                            <td  style="text-align:center; font-weight:bold"><?php echo $pending;?></td>
                            <td  style="text-align:center">
                             <a href="<?php echo EKIN;?>setting/list_aktifitas/<?php echo $id_pegawai;?>" class="btn btn-xs btn-success">Validasi</a>
                            </td>
                        	
                        </tr>

                       <?php } ?>

                    </tbody>
              </table>
          </div>
        </div>
	  </div>
    </div>
   </div>
   
    <footer>
         <div class="container">

            <div class="copy text-center">
               Copyright 2018 <a href='#'>PKC Cilincing</a>
            </div>

         </div>
      </footer>

     <?php $this->load->view('ekin/master/footer');?>

  </body>
</html>
