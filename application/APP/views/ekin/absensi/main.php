<!DOCTYPE html>
<html>
  <head>
     <?php $this->load->view('ekin/master/meta');?>
      <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
         <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    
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
                <div class="panel-title"> Setting Absensi</div>
                
               </div>
              <div class="panel-body">
               <a href="<?php echo EKIN;?>setting_absensi/add_setting" class="btn btn-info pull-right">Tambah</a>
               <div class="cleaner"></div>
               <p>&nbsp;</p>
               <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th scope="col" style="text-align:center">No</th>
                      <th scope="col" style="text-align:center">Tanggal</th>
                      <th scope="col" style="text-align:center">Shift</th>
                      <th scope="col" style="text-align:center">Jam Masuk</th>
                      <th scope="col" style="text-align:center">Jam Pulang</th>
                      <th scope="col" style="text-align:center">Keterangan</th>
                      <th scope="col" style="text-align:center">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php
				    
					  for($a=0; $a < count($datalist); $a++)
					  {
						  	$id = $datalist[$a]->id;
							$tgl_from = $datalist[$a]->tgl_from;
							$tgl_to = $datalist[$a]->tgl_to;
							$shift = $datalist[$a]->shift;
							$jam_masuk = $datalist[$a]->jam_masuk;
							$jam_pulang = $datalist[$a]->jam_pulang;
							$keterangan = $datalist[$a]->keterangan;
							
							if($shift==1){
								$bg = ' #ddecff; color:#537aa9';
							}elseif($shift==2){
								$bg = ' #dff7e0; color: #5b925d';
							}else{
								$bg = ' #f3ccc4; color:#a53821';
							}
							
							echo '
								 <tr style="background:'.$bg.'">
									  <th style="text-align:center">'.($a+1).'</th>
									  <td style="text-align:center">'.format_slash($tgl_from).' -'.format_slash($tgl_to).' </td>
									  <td style="text-align:center">'.$shift.'</td>
									  <td style="text-align:center">'.$jam_masuk.'</td>
									  <td style="text-align:center">'.$jam_pulang.'</td>
									  <td style="text-align:center">'.$keterangan.'</td>
									  <td style="text-align:center">
									  	 <a href="'.EKIN.'setting_absensi/delete_setting/'.$tgl_from.'/'.$tgl_to.'" class="btn btn-danger btn-xs">Hapus</a>
									  </td>
									</tr>
								';
							  
					  }
					  
					
				  ?>
                   
                    
                    
                   </tbody>
                 </table>
                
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