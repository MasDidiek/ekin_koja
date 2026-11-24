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
    </style>
  </head>
  <body>
    <?php 
	
	$this->load->view('ekin/master/header');
	$id_jabatan = $this->uri->segment(4);
	$jabatan = $this->uri->segment(5);
	//$dataJabatan  = $this->Ekin_model->select_in("mst_jabatan", , $option);
	?>
    <div class="page-content">
      <div class="row">
     	 <?php $this->load->view('ekin/master/left_menu');?>
   
      <div class="col-md-10">
        <div class="content-box-large">
         	<div class="breadcrumb">
                <a href="#" data-rel="collapse"><i class="glyphicon glyphicon-home"></i> &nbsp; Dashboard</a>
                 &nbsp; &rsaquo;  &nbsp;
                 <a href="#" data-rel="collapse">&nbsp;  Data Kegiatan</a>
                 &nbsp; &rsaquo;  &nbsp;
                 <?php echo $jabatan;?>
            </div>
           <hr>
          <div class="panel-heading">
          <div class="panel-title">Data Kegiatan ( <?php echo str_replace("-", " ", $jabatan);?>)</div>
          
           
          <div class="panel-options">
           <a href="<?php echo EKIN;?>Master/kegiatan" class="btn btn-danger"><i class="glyphicon glyphicon-arrow-left"></i> &nbsp; Kembali</a>
             <a class="btn btn-info" data-toggle="modal" data-target="#myModal">
                 <i class="glyphicon glyphicon-plus"></i> Tambah Aktifitas
            </a>
            
          </div>
        </div>
          <div class="panel-body">
             <table class="table table-bordered">
                    <thead>
                        <tr>
                        <th style="text-align:center">No.</th>
                        <th  style="text-align:center">Kegiatan</th>
                        <th  style="text-align:center">Waktu ( <small>menit</small> )</th>
                        <th  style="text-align:center">Action</th>	
                        </tr>
                    </thead>
                    <tbody class="get_customer">
                    	
                        <?php

                          for ($a=0; $a < count($datalist) ; $a++) { 
                              # code...
                                $id       = $datalist[$a]->id;
                                $nama     = $datalist[$a]->nama_kegiatan;
								$waktu    = $datalist[$a]->waktu;
								

                        ?>
                      
                        <tr>
                            <td  style="text-align:center"><?php echo ($a+1);?></td>
                            <td><?php echo $nama ;?></td>
                            <td  style="text-align:center"><?php echo $waktu ;?></td>
                            <td  style="text-align:center">
                                <a class="btn btn-success btn-xs" onClick="editdata(<?php echo $id ;?>);" data-toggle="modal" data-target="#editModal">
                                	 <i class="glyphicon glyphicon-pencil"></i> ubah
                                </a>
                                <a class="btn btn-danger btn-xs" href="<?php echo EKIN;?>Master/delete_kegiatan/<?php echo $id ;?>">
                                	 <i class="glyphicon glyphicon-trash"></i> hapus
                                </a>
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
               Copyright 2014 <a href='#'>Website</a>
            </div>
            
         </div>
      </footer>

     
<div class="container">

  <!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
      <!-- Modal content-->
      <div class="modal-content">
      <form method="post" name="add_kegiatan" action="<?php echo EKIN;?>Master/insert_kegiatan/<?php echo $id_jabatan.'/'.$jabatan;?>">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Tambah Kegiatan</h4>
        </div><!--modal-header-->
         <div class="modal-body">
          <p>
           
               
                <div class="form-group">
                    <label>Nama Kegiatan</label>
                    <input type="text" name="nama" class="form-control">
                </div>   
                <div class="form-group">
                    <label>Waktu</label>
                    <input type="text" name="waktu" class="form-control" style="width:80px" value="0"> menit
                </div>   
        
          </p>
        </div><!--modal-body-->
        <div class="modal-footer">
         <input type="submit" class="btn btn-info btn-fill pull-right" value="Simpan" id="save">
          <button type="button" class="btn btn-default" data-dismiss="modal" style="margin-right:5px;">Close</button>
        </div><!--modal-footer-->
       
      </div><!--modal-content-->
       </form>   
    </div>
  </div>
  
  <div class="modal fade" id="editModal" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content">
      	Edit Model
      </div>
      	
    </div>
 </div>  
  
  
</div>
 
 <script>
   function editdata(id)
   {

		  $.ajax({
			 type: "POST",
			 dataType: "html",
			 url: "<?php echo EKIN;?>Master/editKegiatan",
			 data:"id="+id,
			 success: function(msg){
				  $(".modal-content").html(msg);  
										  
			 }
		  });
          
             	
   }
   function set_id_jabatan(id)
   {
	  $("#id_jabatan_keg").val(id);  
   }
 
 
 </script>
 		
 
   <link href="<?php echo EKIN_ASSETS;?>vendors/datatables/dataTables.bootstrap.css" rel="stylesheet" media="screen">
  
    <script src="https://code.jquery.com/jquery.js"></script>
	<script src="https://code.jquery.com/ui/1.10.3/jquery-ui.js"></script>  
    <script src="<?php echo EKIN_ASSETS;?>bootstrap/js/bootstrap.min.js"></script>  
 	<script src="<?php echo EKIN_ASSETS;?>vendors/datatables/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo EKIN_ASSETS;?>vendors/datatables/dataTables.bootstrap.js"></script>
    <script src="<?php echo EKIN_ASSETS;?>js/custom.js"></script>
	<script src="<?php echo EKIN_ASSETS;?>js/tables.js"></script>
    
  
  </body>
</html>