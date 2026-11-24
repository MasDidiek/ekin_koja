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
      $id_pegawai = $this->session->userdata('id_user');
	?>
      
    <div class="bg-modal">
        <div class="loading-process">
            <img src="<?php echo base_url();?>assets/images/loading_pin.gif" width="200">
         
        </div>
        
     </div> 
            
    <div id="main">
<?php
	  $this->load->view('master/top_menu');	
 ?>
         
     
        <div class="content">
           <h1>Shift Kerja</h1>
           <hr class="hr">
			
         		<h2>Tambah Master Shift Kerja</h2>
       			 <div class="cleaner"></div>
                <br>
       		 <p> 
               <a href="<?php echo base_url();?>shift_kerja/master_shift" class="btn red">Kembali</a>
               </p>
               
                 <form method="post" action="<?php echo base_url();?>shift_kerja/save_master_shift_kerja">
                    <label>Shift ID</label>
                    <input type="text" name="shift_id" class="input-text" style="width:100px;" value="0"><br>
                    
                    <label>Name</label>
                    <input type="text" name="shift_name" class="input-text" style="width:100px;"><br>
                    
                     <label>Jam Masuk</label>
                    <input type="text" name="jam_masuk" class="input-text" style="width:100px;" value="07:00:00"><br>
                    
                    
                     <label>Jam Pulang</label>
                    <input type="text" name="jam_pulang" class="input-text" style="width:100px;"  value="14:00:00"><br>
                    
                    
                     <label>Keterangan</label>
                    <input type="text" name="keterangan" class="input-text" style="width:300px;"><br>
                 	
                    <p>
                       <button type="submit" name="simpan" class="btn green">Simpan</button>
                    </p>
                 
                 </form>
               
                    
                     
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