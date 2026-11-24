<!DOCTYPE html>
<html>
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>e-kinerja | Puskesmas Kecamatan Cilincing</title>
<link href="<?php echo base_url();?>assets/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/css/master.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<!-- Remember to include jQuery :) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.0.0/jquery.min.js"></script>

<style>
 
	 
	/* Style the tab */
	.tab {
	  overflow: hidden;
	  background-color: #3E6FAA;
	 
	}
	
	/* Style the buttons inside the tab */
	.tab button {
	  background-color: inherit;
	  float: left;
	  border: none;
	  outline: none;
	  cursor: pointer;
	  padding: 14px 16px;
	  transition: 0.3s;
	  font-size: 17px;
	   color:#FFF;
	}
	
	/* Change background color of buttons on hover */
	.tab button:hover {
	  background-color: #EB911E;
	}
	
	/* Create an active/current tablink class */
	.tab button.active {
	  background-color: #EB911E;
	}
	
	/* Style the tab content */
	.tabcontent {
	  display: none;
	  padding: 6px 12px;
	  border: 1px solid #ccc;
	  border-top: none;
	}

  
</style>

</head>
<body>

<div class="menu-mobile">
  	   <i class="fa fa-bars"  style="color:#FFF; "></i> &nbsp; <small>Menu</small>
</div>
  
  
 
            <?php
				  //print_array($this->session->userdata);
				  $nip = $this->session->userdata('nip');
				  $nama = $this->session->userdata('nama');
				  $usergroup = $this->session->userdata('usergroup');
				  $id_user = $this->session->userdata('id_user');
				  $link = $this->uri->segment(1);
				  $funct = $this->uri->segment(2);
				  $id_pegawai = $this->uri->segment(3);
					
					$profilePegawai    = $this->Ekin_model->getEditPegawai($id_user);
					$photo 			 = $profilePegawai[0]->photo;
					$nama_jabatan 	  = $profilePegawai[0]->nama_jabatan;
					
					// $fileImageName 	= './uploads/photo/'.$photo;
					if ($photo <> '')
					{
						$image = $photo;
					}else{
						$image = 'dummy.jpg';
					}
					
				?>


              
<div class="sidebar">
	
    <div class="logo">eKinerja</div>
          
     
		<?php $this->load->view('master/sidemenu');?>
  <!--<a class="active" href="#home">Home</a>-->
 
</div>

<div class="content">


  <div class="header-content">
  	 <span>Ekinerja Puskesmas Kecamatan Cilincing</span>
  	
     <div class="logout-button"><strong><?php echo $nama;?></strong>  &nbsp; |   &nbsp;  <a href="<?php echo  base_url();?>login/logout" class="logout-a"> <i class="fa fa-power-off"></i> &nbsp; Logout</a></div>
  </div><!--header-content-->
  
  
  <div class="maincontent">
  
      <h4>Lihat Absensi</h4>
      <hr style="background:#DDD; border:none; height:1px">
        <?php
     
     
			$id_validator_session	= $this->session->userdata('id_validator_session');
			
			$id_pegawai   =  $this->uri->segment(3);
			$tahun = $this->session->userdata('periode_tahun');
			$bulan = $this->session->userdata('periode_bulan');
			if($bulan=='')
			{
				// print_array($data_pegawai);
				$tahun = date('Y');
				$bulan = date('m');
			}
	
			$arrayBulan = array_bulan();
			
			$array_bagian = array('UGD Cilincing', 'UGD Rusun Marunda', 'RB Cilincing', 'RB Kalibaru', 'RB Rorotan', 'RB Semper Barat 1', 'RB Sukapura');
			
            
			
			print_array($data_shift);
         ?>
 				
                <div id="result_ajax">
                 
               
                    <form method="post" name="search" action="<?php echo EKIN;?>absensi/change_date_absensi">
    
                    <select name="periode_bulan" class="form-control" style="width:120px; float:left; margin:0 10px 0 0">
                      <?php
                        for($b=0; $b < 13; $b++)
                        {
                            if($bulan==$b)
                            {
                                $slc = 'selected="selected"';
                            }else{
                                $slc = '';
                            }
                            echo ' <option value="'.$b .'" '.$slc.'>'.$arrayBulan[$b] .'</option>';
                        }
                      ?>
                    </select>
                    <select name="periode_tahun" class="form-control" style="width:90px; float:left;  margin-right:5px">
                      <?php
                        for($c=2018; $c < 2025; $c++)
                        {
                            if($tahun==$c)
                            {
                                $sl = 'selected="selected"';
                            }else{
                                $sl = '';
                            }
                            echo ' <option value="'.$c .'" '.$sl.'>'.$c .'</option>';
                        }
                      ?>
                    </select>
                                       
                	 <button type="submit"  class="btn  btn-success">
                     Submit
                     </button>
                   
                </form>
               
               		
                  <div class="cleaner"></div>
                          
                            <p>&nbsp;</p>
                            
                            
                                                        
                            <div class="tab">
                              <button class="tablinks active" onclick="openCity(event, 'ugd')">UGD</button>
                              <button class="tablinks" onclick="openCity(event, 'rb')">RB</button>
                             
                            </div>
                            
                                                        
                            <div id="ugd" class="tabcontent" style="display:block">
                             
                              <h3>UGD - CILINCING</h3>
                              <p>
                                <a href="<?php echo base_url();?>shift/add_pegawai_shift/1/1" class="btn btn-info"><i class="fa fa-plus"></i>  Tambah Pegawai Shift</a>
                              
                                <table style="font-size:10px">
                                   <tr>
                                   		<th>Nama</th>
                                        <?php
										  for($i=0; $i < 31; $i++)
										  {
											  $tgl = $i+1;
											  echo '<th>'.$tgl.'</th>';
										  }
										
										?>
                                        
                                   </tr>
                                   
                                  
                                   <tr>
                                     <td>Khusnul Wulandari</td>
                                     <?php
										  for($i=0; $i < 31; $i++)
										  {
											  $tgl = $i+1;
											  echo '<td>'.$tgl.'</td>';
										  }
										
										?>
                                   </tr>
                                </table>
                              </p>
                              
                              
                              <hr style=" height:1px; border:1px solid #FFF; background:#CCC">
                              <h3>UGD - Rusun</h3>
                              <p>
                              <a href="<?php echo base_url();?>shift/add_pegawai_shift/1/4" class="btn btn-info"><i class="fa fa-plus"></i>  Tambah Pegawai Shift</a>
                                <table style="font-size:10px">
                                   <tr>
                                   		<th>Nama</th>
                                        <?php
										  for($i=0; $i < 31; $i++)
										  {
											  $tgl = $i+1;
											  echo '<th>'.$tgl.'</th>';
										  }
										
										?>
                                        
                                   </tr>
                                   
                                   <tr>
                                     <td>Khusnul Wulandari</td>
                                     <?php
										  for($i=0; $i < 31; $i++)
										  {
											  $tgl = $i+1;
											  echo '<td>'.$tgl.'</td>';
										  }
										
										?>
                                   </tr>
                                  </table>
                                  
                                 </p>
                              
                              
                              
                            </div>
                            
                            <div id="rb" class="tabcontent">
                              
                              <h3>RB - CILINCING</h3>
                              <p>
                              
                              	 <a href="<?php echo base_url();?>shift/add_pegawai_shift/2/1" class="btn btn-info"><i class="fa fa-plus"></i>  Tambah Pegawai Shift</a>
                              	
                                <table style="font-size:10px">
                                   <tr>
                                   		<th>Nama</th>
                                        <?php
										  for($i=0; $i < 31; $i++)
										  {
											  $tgl = $i+1;
											  echo '<th>'.$tgl.'</th>';
										  }
										
										?>
                                        
                                   </tr>
                                   
                                 
                                </table>
                              </p>
                              
                              
                               <h3>RB - Kalibaru</h3>
                              <p>
                              
                              <a href="<?php echo base_url();?>shift/add_pegawai_shift/2/6" class="btn btn-info"><i class="fa fa-plus"></i>  Tambah Pegawai Shift</a>
                              
                                <table style="font-size:10px">
                                   <tr>
                                   		<th>Nama</th>
                                        <?php
										  for($i=0; $i < 31; $i++)
										  {
											  $tgl = $i+1;
											  echo '<th>'.$tgl.'</th>';
										  }
										
										?>
                                        
                                   </tr>
                                  
                                </table>
                              </p>
                              
                                <h3>RB - Semper Barat 1</h3>
                              <p>
                              
                              <a href="<?php echo base_url();?>shift/add_pegawai_shift/2/9" class="btn btn-info"><i class="fa fa-plus"></i>  Tambah Pegawai Shift</a>
                              
                                <table style="font-size:10px">
                                   <tr>
                                   		<th>Nama</th>
                                        <?php
										  for($i=0; $i < 31; $i++)
										  {
											  $tgl = $i+1;
											  echo '<th>'.$tgl.'</th>';
										  }
										
										?>
                                        
                                   </tr>
                                  
                                </table>
                              </p>
                              
                                <h3>RB - Sukapura</h3>
                              <p>
                              
                              <a href="<?php echo base_url();?>shift/add_pegawai_shift/2/5" class="btn btn-info"><i class="fa fa-plus"></i>  Tambah Pegawai Shift</a>
                              
                                <table style="font-size:10px">
                                   <tr>
                                   		<th>Nama</th>
                                        <?php
										  for($i=0; $i < 31; $i++)
										  {
											  $tgl = $i+1;
											  echo '<th>'.$tgl.'</th>';
										  }
										
										?>
                                        
                                   </tr>
                                  
                                </table>
                              </p>
                              
                                <h3>RB - Rorotan</h3>
                              <p>
                              
                              <a href="<?php echo base_url();?>shift/add_pegawai_shift/2/7" class="btn btn-info"><i class="fa fa-plus"></i>  Tambah Pegawai Shift</a>
                              
                                <table style="font-size:10px">
                                   <tr>
                                   		<th>Nama</th>
                                        <?php
										  for($i=0; $i < 31; $i++)
										  {
											  $tgl = $i+1;
											  echo '<th>'.$tgl.'</th>';
										  }
										
										?>
                                        
                                   </tr>
                                  
                                </table>
                              </p>
                              
                            </div>
                            
                        

                      
                    
                    
                     
                </div>  <!--ajax result-->
 	</div>
 
 	<p>&nbsp;</p>
  
 
</div>

<script>
function openCity(evt, cityName) {
  var i, tabcontent, tablinks;
  tabcontent = document.getElementsByClassName("tabcontent");
  for (i = 0; i < tabcontent.length; i++) {
    tabcontent[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("tablinks");
  for (i = 0; i < tablinks.length; i++) {
    tablinks[i].className = tablinks[i].className.replace(" active", "");
  }
  document.getElementById(cityName).style.display = "block";
  evt.currentTarget.className += " active";
}
</script>
   


</body>
</html>



