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
            
               <h3>Main Menu</h3>
               <hr>
              
                 <!--modal untuk tambah menu-->     
                  <div id="id01" class="w3-modal ">
                    <div class="w3-modal-content w3-animate-top" style="width:500px">
                     
                            <header class="w3-container w3-cyan w3-text-white"> 
                                <span onclick="document.getElementById('id01').style.display='none'" 
                                   class="w3-btn w3-red w3-xlarge w3-display-topright">&times;</span>
                                     <h4>Add New Main Menu</h4>
                            </header>
                      
                            <div class="w3-container w3-padding">
                             <p>
                                <form method="post" name="add_main_menu" action="<?php echo base_url();?>admin/admin_menu/insert_process_main_menu"> 
                                
                                                                
                                    <p><label>Menu Name</label>
                                     <input class="w3-input w3-border" name="menu_name" type="text"></p>
                                    
                                     <p><label>Menu Link</label>
                                     <input class="w3-input w3-border" name="menu_link" type="text"></p>
                                    
                                                                        
                                      <p><label>Menu Icon</label>
                                      <input class="w3-input w3-border" name="menu_icon" type="text"></p>
                                    
                                      <p><label>Sort</label>
                                      <input class="w3-input w3-border" name="sort" type="text" style="width:50px;"></p>
                                    
                                    
                                	<button type="submit" class="w3-btn w3-green" style="margin-left:5px;">Save</button>
                                </form>
                             </p>
                            </div>
                      
                    </div>
                  </div>
                  
               
               <form method="post" name="update_sort" action="<?php echo base_url();?>admin/admin_menu/update_sort">
                  
                  <button type="submit" class="w3-btn w3-purple w3-right" style="margin-left:5px;"><i class="fa fa-refresh"></i> Update Sort</button>
                  <button type="button" class="w3-btn w3-light-blue w3-text-white w3-right" onclick="document.getElementById('id01').style.display='block'" ><i class="fa fa-plus"></i> Add Menu</button>
                   
                   
              
                <div class="cleaner"></div>
               
            	 <table class="w3-table w3-bordered w3-striped  w3-small" style="margin-top:10px;">
                        <thead>
                           <tr>
                                <th style="text-align:center">#</th>
                                <th style="text-align:center">Menu Name</th>
                                <th style="text-align:center">Menu Link</th>
                                <th style="text-align:center">Menu Icon</th>
                                <th style="text-align:center">Sort</th>
                                <th style="text-align:center">Action</th>
                              
                            </tr>
                        </thead>
                        <tbody>
                        <?php
						
						     for($a=0; $a < count($datalist_menu); $a++)
							 {
								 $menu_id = $datalist_menu[$a]->menu_id;
								 $menu_name = $datalist_menu[$a]->menu_name;
								 $menu_link = $datalist_menu[$a]->menu_link;
								 $menu_icon = $datalist_menu[$a]->menu_icon;
								 $parent_id = $datalist_menu[$a]->parent_id;
								 $sort = $datalist_menu[$a]->sort;
								 
							  echo '
								 <tr>
								   <input type="hidden" name="menu_id[]" value="'.$menu_id.'">
									<td style="text-align:center">'.($a+1).'</td>
									<td><a href="'.base_url().'admin/admin_menu/submenu/'.$menu_id.'">'.$menu_name.'</a></td>
									<td>'.$menu_link.'</td>
									<td>'.$menu_icon.'</td>
									<td style="text-align:center"><input type="text" name="sort[]" style="width:50px; text-align:center" value="'.$sort.'"></td>
									<td style="text-align:center">
										<a href="'.base_url().'admin/admin_menu/edit_main_menu/'.$menu_id.'" class="w3-text-green">Edit</a> &nbsp; | &nbsp; 
										<a href="'.base_url().'admin/admin_menu/delete_main_menu/'.$menu_id.'" onClick="return confirm(\'hapus menu ini?\');" class="w3-text-red">Delete</a>
									
									</td>
								  </tr> ';
						  }
							  ?> 
                            
                        </tbody>
                     </table>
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
