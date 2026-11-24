<!doctype html>
<html lang="en">
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="A layout example with a side menu that hides on mobile, just like the Pure website.">    
    <title>Ekinerja &ndash; Puskesmas Kecamatan Cilincing</title>    
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/pure-min.css" integrity="sha384-" crossorigin="anonymous">
    <link href="<?php echo base_url();?>assets/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/side-menu.css">
      
</head>

<style>
   table tr td, th
   {
	   text-align:center;
   }
</style>
<body>

<div id="layout">
    <!-- Menu toggle -->
    <a href="#menu" id="menuLink" class="menu-link">
        <!-- Hamburger icon -->
        <span></span>
    </a>

	<?php
	  $this->load->view('master/pure_menu');

				$arrayBulan = array_bulan();
				$id_pegawai = $this->session->userdata('id_user');
				$tahun 		= $this->session->userdata('periode_tahun');
				$bulan 		= $this->session->userdata('periode_bulan');

				
				if($bulan=='')
				{
					$bulan= date('m');
					$tahun = date('Y');
				}
				
			
				$profilePegawai     = $this->Ekin_model->getEditPegawai($id_pegawai);
				$photo 			    = $profilePegawai[0]->photo;
				
				if ($photo <> '')
				{
					$image = $photo;
				}else{
					$image = 'dummy.jpg';
				}
				
			?>
      
    <div class="bg-modal">
        <div class="loading-process">
            <img src="<?php echo base_url();?>assets/images/loading_pin.gif" width="200">
         
        </div>
        
     </div> 
            
    <div id="main">
<?php
	  $this->load->view('master/top_menu');
	
		$day = date('d');
		$month =$bulan;
		$year = $tahun;

		
 ?>
         
     
        <div class="content">
           <h1>Shift Kerja</h1>
           <hr class="hr">
			
        
       			 <div class="cleaner"></div>
                <br>
       		 <p> 
               <a href="<?php echo base_url();?>shift_kerja/index" class="btn red">Kembali</a>
               <a href="<?php echo base_url();?>shift_kerja/add_master_shift_kerja" class="btn green">Tambah Shift kerja</a>
             </p>
               
                     <table class="table table-bordered table-hover" style="width:100%;">
                      <thead>
                           <tr>
                                <th style="text-align:center" width="20">#</th>
                                <th style="text-align:center">Shift ID</th>
                                <th style="text-align:center">Shift Name</th>
                                <th style="text-align:center">Jam Masuk</th>
                                <th style="text-align:center">Jam Pulang</th>
                                <th style="text-align:center">Keterangan</th>
                                <th style="text-align:center">Action</th>
                              
                              
                            </tr>
                            </thead>
                                 <tbody>
                             		<?php
									  for($a=0; $a < count($datalist); $a++)
									  {
										  $id = $datalist[$a]->id;
										  $shift_id = $datalist[$a]->shift;
										  $name = $datalist[$a]->name;
										  $jam_masuk = $datalist[$a]->jam_masuk;
										  $jam_pulang = $datalist[$a]->jam_pulang;
										  $keterangan = $datalist[$a]->keterangan;
										  
										  
										  echo '
										  <tr>
										     <td>'.($a+1).'</td>
											 <td>'.$shift_id.'</td>
											 <td>'.$name.'</td>
											 <td>'.$jam_masuk.'</td>
											 <td>'.$jam_pulang.'</td>
											 <td>'.$keterangan.'</td>
											 <td>
											    <a href="'.base_url().'shift_kerja/edit_master_shift/'.$id.'" class="btn green">ubah</a>
											 </td>
										  
										  </tr>';
									  }
									?>
                                </tbody>
                            </table>
                     
                </div>  <!--ajax result-->
         
         
    </div>
</div>

<script src="<?php echo base_url();?>assets/js/ui.js"></script>
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>

   $(document).ready(function(e) {

			
		$(".open-profile").click(function(){
			$(".info-account").toggle();
			
		});
		
				
		
	});
</script>


</body>
</html>