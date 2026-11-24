<!DOCTYPE html>
<html>
<title>ekinerja | Puskesmas Kecamatan Cilincing</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="<?php echo base_url();?>assets/css/w3.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
<link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro&display=swap" rel="stylesheet"> 
<link rel="stylesheet" href="http://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.4.0/css/font-awesome.min.css">

<style>
html,body,h1,h2,h3,h4,h5 {font-family: 'Source Sans Pro', sans-serif;}
.w3-theme {color:#b8c7ce !important; background-color:#222d32 !important}
.w3-text-theme {color:#222d32 !important}

table tr td, th
{
	font-family:'Source Sans Pro', sans-serif;
	font-size:13px;
	border:1px solid #DDD;
}
table tr td a
{
	text-decoration:none;
	color:#075D8E;
}

a:hover
{
	color:#17507A;
}

   .account-btn
   {
	   border:none;
	   padding:8px;
	   cursor:pointer;
   }
   
   .account-btn:hover
   {
	   background:#367fa9
   }
   .cleaner
   {
	   clear:both;
   }
   
   
</style>

<?php
		$id_pegawai = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$usergroup_id   = $this->uri->segment(4);
		$usergroup_title = $this->uri->segment(5);
		
		$usergroup_name = str_replace("-", " ", $usergroup_title);

 ?>
<body class="w3-light-grey">

        <!-- Sidenav/menu -->   
    <?php $this->load->view('master/sidemenu');?>
         
     <!-- Overlay effect when opening sidenav on small screens -->
     <div class="w3-overlay w3-hide-large w3-animate-opacity" onclick="w3_close()" style="cursor:pointer" title="close side menu"></div>

	<!-- !PAGE CONTENT! -->
<div class="w3-main" style="margin-left:230px;">
     <?php $this->load->view('master/top_menu');?>
	
   <div class="w3-container" style=" margin-top:30px;"> 

           <div class="w3-container w3-white">
            
               <h3>Usergroup / Hak Akses Menu</h3>
               <hr>
              	
        		
              
                
               	<h5>Group : <strong><?php echo $usergroup_name;?></strong></h5>
           
           <form method="post" name="update_usergroup_user" action="<?php echo base_url();?>admin/admin_usergroup/update_usergroup_user/<?php echo $usergroup_id;?>">
           
                 <a href="<?php echo base_url();?>admin/admin_usergroup/index" class="w3-btn w3-red"> Back </a>
                 <button type="submit" name="simpan" class="w3-btn w3-green">Save</button>
                 
                 <div class="cleaner"></div>
            	 <table class="w3-table w3-bordered w3-striped  w3-small" style="margin-top:10px;">
                        <thead>
                           <tr>
                                <th style="text-align:center">#</th>
                                <th style="text-align:center">NIP</th>
                                <th style="text-align:center">Nama</th>
                                <th style="text-align:center">Action</th>
                              
                            </tr>
                        </thead>
                        <tbody>
                        <?php
						//print_array($datalist);
						     for($a=0; $a < count($datalist); $a++)
							 {
								 $id_pegawai = $datalist[$a]->id_pegawai;
								 $nama       = $datalist[$a]->nama;
								 $nip        = $datalist[$a]->nip;
								 $usergroup        = $datalist[$a]->usergroup;
								
								
								 
							  echo '
								 <tr>
								   
									<td style="text-align:center">'.($a+1).'</td>
									<td style="text-align:center">'.$nip.'</td>
									<td>'.$nama.'</td>
							        <td style="text-align:center">
									 <input type="hidden" name="id_pegawai[]" value="'.$id_pegawai.'">
									  <select name="usergroup_id[]" class="w3-input w3-border usergroup_id">';
									     for($u=0; $u < count($usergroup_list); $u++)
										 {
											 $usergroup_id_pilih   = $usergroup_list[$u]->usergroup_id;
											 $usergroup_name = $usergroup_list[$u]->usergroup_name;
											 
											 if($usergroup==$usergroup_id_pilih)
											 {
												 $select = "selected";
											 }else{
												 $select = "";
											 }
											 
											 echo '<option value="'.$usergroup_id_pilih.'" '.$select .'> '.$usergroup_name.'</option>';
										 }
									     
									  echo '</select>
									</td>
									
								
								  </tr> ';
						  }
							  ?> 
                            
                        </tbody>
                     </table>
                     
                     <button type="submit" name="simpan" class="w3-btn w3-green">Save</button>
                     
                 </form>   
               <p>&nbsp;</p>
            </div>  
    </div>

  <!-- Footer -->
  <footer class="w3-container w3-padding-hor-16 w3-light-grey">
    <h4>FOOTER</h4>
    <p>Powered by <a href="default.asp.html" target="_blank">w3.css</a></p>
  </footer>

  <!-- End page content -->
</div>
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
// Script to open and close sidenav
function w3_open() {
    document.getElementsByClassName("w3-sidenav")[0].style.display = "block";
    document.getElementsByClassName("w3-overlay")[0].style.display = "block";
}


$(document).ready(function(e) {
     $("#openSubmenu").click(function(e) {
         $("#Submenu").slideToggle(300);
    });
	
});
 
function w3_close() {
    document.getElementsByClassName("w3-sidenav")[0].style.display = "none";
    document.getElementsByClassName("w3-overlay")[0].style.display = "none";
}
</script>

</body>
</html>
