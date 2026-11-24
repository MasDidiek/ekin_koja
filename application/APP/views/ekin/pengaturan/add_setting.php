<!DOCTYPE html>
<html>
  <head>
     <?php $this->load->view('ekin/master/meta');?>
      <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
         <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <style type="text/css">
  
    </style>
    
   
  
  </head>
<body>
	
    <?php $this->load->view('ekin/master/header');?>

    <div class="page-content">
      <div class="row">
      	<?php $this->load->view('ekin/master/left_menu');?>
    
         
     	 <div class="col-md-10">
               <div class="content-box-large">
                <div class="breadcrumb">
                    <a href="#" data-rel="collapse"><i class="glyphicon glyphicon-home"></i> &nbsp; Dashboard</a>
                     &nbsp; &rsaquo;  &nbsp;
                     Setting Absensi
                </div>
               <hr>
              <div class="panel-heading">
                <div class="panel-title"> Setting Hari kerja</div>
               </div>
              <div class="panel-body"  style="height:500px">
                <hr>
                <?php
				  $arrayBulan = array('--Bulan--','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
			
				?>
                <form method="post" name="search" action="<?php echo EKIN;?>pengaturan/insert_jamkerja">
                 <div class="col-xs-2" style="margin-left:-20px">
                            <label>Bulan</label>
                            <select name="periode_bulan" class="form-control">
                              <?php
                                for($b=0; $b < 13; $b++)
                                {
                                
                                    echo ' <option value="'.$b .'">'.$arrayBulan[$b] .'</option>';	
                                }
                              ?>
                             
                            </select>
                        </div>
                        <div class="col-xs-2" style="margin-left:-20px">
                            <label>Tahun</label>
                            <select name="periode_tahun" class="form-control">
                              <?php
                                for($c=2018; $c < 2025; $c++)
                                {
                                    echo ' <option value="'.$c .'">'.$c .'</option>';	
                                }
                              ?>
                            </select>
                        </div>
                        
                     
                     
                        <div class="cleaner"></div>
                          <p>&nbsp;</p>
                        	<label>Jumlah Hari</label>
                            <select name="jumlah_hari" class="form-control" style="width:130px">
                              <?php
                                for($d=10; $d < 31; $d++)
                                {
                                    echo ' <option value="'.$d .'">'.$d .'</option>';	
                                }
                              ?>
                            </select>
                      
                     <p>&nbsp;</p>
                      <button type="submit" class="btn btn-success">Simpan</button>
                      <a href="<?php echo EKIN;?>pengaturan/jam_kerja" class="btn btn-danger">Kembali</a>
                      
                      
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