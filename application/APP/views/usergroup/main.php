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
            
               <h3>Usergroup</h3>
               <hr>
              
                 <!--modal untuk tambah menu-->     
                  <div id="id01" class="w3-modal ">
                    <div class="w3-modal-content w3-animate-top" style="width:500px">
                     
                            <header class="w3-container w3-cyan w3-text-white"> 
                                <span onclick="document.getElementById('id01').style.display='none'" 
                                   class="w3-btn w3-red w3-xlarge w3-display-topright">&times;</span>
                                     <h4>Add New Usergroup</h4>
                            </header>
                      
                            <div class="w3-container w3-padding">
                             <p>
                                <form method="post" name="add_main_menu" action="<?php echo base_url();?>admin/admin_usergroup/insert_process"> 
                                
                                                                
                                    <p><label>Usergroup Name</label>
                                     <input class="w3-input w3-border" name="ug_name" type="text"></p>
                                    
                                     <p><label>Keterangan</label>
                                     <input class="w3-input w3-border" name="ket" type="text"></p>
                                    
                                     
                                	<button type="submit" class="w3-btn w3-green" style="margin-left:5px;">Save</button>
                                </form>
                             </p>
                            </div>
                      
                    </div>
                  </div>
                  
                  
                  <!--modal untuk tambah menu-->     
                  <div id="id02" class="w3-modal ">
                    <div class="w3-modal-content w3-animate-top" style="width:500px">
                     
                            <header class="w3-container w3-cyan w3-text-white"> 
                                <span onclick="document.getElementById('id02').style.display='none'" 
                                   class="w3-btn w3-red w3-xlarge w3-display-topright">&times;</span>
                                     <h4>Edit Usergroup</h4>
                            </header>
                      
                            <div class="w3-container w3-padding">
                             <p>
                                <form method="post" name="edit_usergroup" action="<?php echo base_url();?>admin/admin_usergroup/edit_process"> 
                                	<p><label>Usergroup ID</label>
                                     <input class="w3-input w3-border" readonly style="width:70px" value="" name="ug_id" id="ug_id" type="text"></p>
                                                                
                                     <p><label>Usergroup Name</label>
                                     <input class="w3-input w3-border" name="ug_name" value=""  id="ug_name" type="text"></p>
                                    
                                     <p><label>Keterangan</label>
                                     <input class="w3-input w3-border" name="ket" value=""  id="ket" type="text"></p>
                                    
                                     
                                	<button type="submit" class="w3-btn w3-green" style="margin-left:5px;">Save</button>
                                </form>
                             </p>
                            </div>
                      
                    </div>
                  </div>




                  <button type="button" class="w3-btn w3-light-blue w3-text-white w3-right" onclick="document.getElementById('id01').style.display='block'" >
                  <i class="fa fa-plus"></i> Add Usergroup</button>
                   
                   
              
                <div class="cleaner"></div>
               
            	 <table class="w3-table w3-bordered w3-striped  w3-small" style="margin-top:10px;">
                        <thead>
                           <tr>
                                <th style="text-align:center">#</th>
                                <th style="text-align:center">Usergroup Name</th>
                                <th style="text-align:center">Keterangan</th>
                                <th style="text-align:center">Action</th>
                              
                            </tr>
                        </thead>
                        <tbody>
                        <?php
						
						     for($a=0; $a < count($datalist); $a++)
							 {
								 $usergroup_id   = $datalist[$a]->usergroup_id;
								 $usergroup_name = $datalist[$a]->usergroup_name;
								 $keterangan     = $datalist[$a]->keterangan;
								 
								 $url_title = url_title($usergroup_name);
					
								 
							  echo '
								 <tr>
								   
									<td style="text-align:center">'.($a+1).'</td>
									<td>
									<a href="'.base_url().'admin/admin_usergroup/hak_akses/'.$usergroup_id.'/'.$url_title.'">'.$usergroup_name.'</a>
										<a href="'.EKIN.'admin/admin_usergroup/usergroup_user/'.$usergroup_id.'" class="w3-text-orange">
										  <i class="fa fa-users" aria-hidden="true" style="float:right"></i>  
										</a>
									</td>
									<td>'.$keterangan.'</td>
									<td style="text-align:center">
										<a href="#" id="'.$usergroup_id.'/'.$usergroup_name.'/'.$keterangan.'" onclick="document.getElementById(\'id02\').style.display=\'block\'" class="w3-text-green">Edit</a> &nbsp; | &nbsp; 
										<a href="'.base_url().'admin/admin_usergroup/delete/'.$usergroup_id.'" onClick="return confirm(\'hapus usergroup ini?\');" class="w3-text-red">Delete</a>
									
									</td>
								  </tr> ';
						  }
							  ?> 
                            
                        </tbody>
                     </table>
                   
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
	
	
	$(".w3-text-green").click(function(){
	    var data_parse  = $(this).attr("id");
		var explod      = data_parse.split("/");
		var ug_id    = explod[0];
		var ug_name  = explod[1];
		var ket  		= explod[2];

		$("#ug_id").val(ug_id);
		$("#ug_name").val(ug_name);
		$("#ket").val(ket);


	});
	
	
	
});
 
function w3_close() {
    document.getElementsByClassName("w3-sidenav")[0].style.display = "none";
    document.getElementsByClassName("w3-overlay")[0].style.display = "none";
}
</script>

</body>
</html>
