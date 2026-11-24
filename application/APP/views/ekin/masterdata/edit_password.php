<!DOCTYPE html>
<html>
  <head>
     <?php $this->load->view('ekin/master/meta');?>
    <style type="text/css">
       .dashboard-info
       {
         background:#F8F8F8;
         padding: 10px;
         border:1px solid #DDD;
       }
	   .autocomplete
	   {
		   width:100%;
		   border:1px solid #CCC;
		   padding:5px;
		   height:100px;
		   overflow:auto;
		   background:#FDFFDD;
		   display:none;
	   }
	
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
                 Master Validator
            </div>
           <hr>
          <div class="panel-heading">
          <div class="panel-title">Master Validator</div>
          
          <div class="panel-options">
             <a class="btn btn-info pull-right"><i class="glyphicon glyphicon-plus"></i> Tambah Validator</a> 
          </div>
          
        </div>
          <div class="panel-body">
             <div class="col-md-6 add_data" style="display:none">
          		<form method="post" name="add_validator" action="<?php echo EKIN;?>Master/insert_validator">
                 <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="name"  class="form-control" id="name" autocomplete="off">
                            <div class="autocomplete"></div>
                            <input type="hidden" name="id_pegawai" value="" id="id_pegawai">
                        </div>

                         <div class="form-group">
                            <label>Rumpun</label> <br>
                            <select name="rumpun"  class="form-control">
                            <option value="1" selected>Admen</option>
                            <option value="2">UKP</option>
                            <option value="3">UKM</option>

                            </select>
                        </div>
                        
                         <div class="form-group">
                            <label>Keterangan</label> <br>
                            <textarea name="ket" placeholder="puskesmas kel semper barat" class="form-control"></textarea>
                            
                        </div>
        
        
                  <p>&nbsp;</p>
                       <a class="btn btn-danger pull-left">Batal</a> 
                     <input type="submit" class="btn btn-success btn-fill pull-right" value="Simpan" id="save">
                
                </form>
          
          
                 
                 
            </div>     
            <div class="cleaner"></div>
            <hr>
              <br><br> 
             <div class="table-responsive">  
            
                          
             <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Rumpun</th>
                        <th>Keterangan</th>
                        <th>Action</th>	
                        </tr>
                    </thead>
                    <tbody class="get_customer">
                        <?php

                          for ($a=0; $a < count($datalist) ; $a++) { 
                              # code...
                                $id      = $datalist[$a]->id;
								$id_pegawai      = $datalist[$a]->id_pegawai;
								$rumpun      = $datalist[$a]->rumpun;
								$keterangan      = $datalist[$a]->keterangan;
								
								$getData = $this->Ekin_model->select_in("mst_pegawai", "nama", "WHERE id_pegawai=$id_pegawai");
                                $nama    = $getData[0]->nama;
								
								if($rumpun==1)
								{
									$nama_rumpun = 'Admen';
								}elseif($rumpun==2){
									$nama_rumpun = 'UKP';
								}else{
									$nama_rumpun = 'UKM';
								}
                        ?>
                        
                        <tr>
                            <td style="text-align:center"><?php echo ($a+1);?></td>
                             <td><a href="<?php echo EKIN;?>Master/list_bawahan/<?php echo $id_pegawai.'/'.url_title($nama);?>">
							 <?php echo $nama ;?></a>  </td>
                           
                   
                            <td style="text-align:center"> <?php echo $nama_rumpun;?></td>
                            <td style="text-align:left"> <?php echo $keterangan;?></td>
                            <td style="text-align:center">
                               <a href="<?php echo EKIN;?>master/delete_validator/<?php echo $id_pegawai;?>" class="btn btn-xs btn-danger" onClick="return confirm('Hapus validator ini?');">hapus</a>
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
    </div>

    <footer>
         <div class="container">
         
            <div class="copy text-center">
               Copyright &copy; PKC Cilincing 2018 <a href='#'>Website</a>
            </div>
            
         </div>
      </footer>
      

     
<div class="container">

  <!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Modal Header</h4>
        </div>
        <div class="modal-body">
          <p>Some text in the modal.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>
  
</div>

   <link href="<?php echo EKIN_ASSETS;?>vendors/datatables/dataTables.bootstrap.css" rel="stylesheet" media="screen">
  
   
    <script src="https://code.jquery.com/jquery.js"></script>
	<script src="https://code.jquery.com/ui/1.10.3/jquery-ui.js"></script>
    <script src="<?php echo EKIN_ASSETS;?>bootstrap/js/bootstrap.min.js"></script>
 	<script src="<?php echo EKIN_ASSETS;?>vendors/datatables/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo EKIN_ASSETS;?>vendors/datatables/dataTables.bootstrap.js"></script>
    <script src="<?php echo EKIN_ASSETS;?>js/custom.js"></script>
	<script src="<?php echo EKIN_ASSETS;?>js/tables.js"></script>
    
 
 <script>
   function detail(id)
   {

		  $.ajax({
			 type: "POST",
			 dataType: "html",
			 url: "<?php echo EKIN;?>Master/detail_pegawai",
			 data:"id="+id,
			 success: function(msg){
				  $(".modal-body").html(msg);   
										  
			 }
		  });             
             	
   }
   
   $(document).ready(function(e) {
	   
  	     $("#name").keyup(function(){
		      var keyword = $(this).val();
				$(".autocomplete").show();
				   $.ajax({
					 type: "POST",
					 dataType: "html",
					 url: "<?php echo EKIN;?>Master/search_by_nama",
					 data:"keyword="+keyword,
					 success: function(msg){
						  $(".autocomplete").html(msg);   
												  
					 }
				  });   
		  });
	            
		  $(".btn-info").click(function(){	
		  
			$(".add_data").show();
		   });
		   
		    $(".btn-danger").click(function(){	
		  
			$(".add_data").hide();
		   });
				
             	 
	});
 
 </script>
 		
 
  
  </body>
</html>