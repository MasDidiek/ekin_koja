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
      
      	<?php $this->load->view('ekin/master/left_menu');
		$id_kat = $this->uri->segment(4);
		?>
         
     	 <div class="col-md-10">
           <div class="content-box-large">
         	<div class="breadcrumb">
                <a href="#" data-rel="collapse"><i class="glyphicon glyphicon-home"></i> &nbsp; Dashboard</a>
                 &nbsp; &rsaquo;  &nbsp;
                  <a href="#">Kategori</a>  &nbsp; &rsaquo;  &nbsp; <?php echo $dataKategori[0]->nama;?> 
            </div>
           <hr>
          <div class="panel-heading">
          <div class="panel-title">Pertanyaan Penilaian Perilaku
             ( <?php echo $dataKategori[0]->nama;?> )
          </div>
          
        </div>
          <div class="panel-body">
             <div class="col-md-6 add_data">
          		<form method="post" name="pertanyaan" action="<?php echo EKIN;?>pertanyaan/insert_process/<?=$id_kat;?>">
              

                         <div class="form-group">
                            <label>Jenis Item Pertanyaan</label> <br>
                            <select name="jns"  class="form-control">
                            <option value="1" selected>(+) Skor 1 menunjukkan nilai yang paling rendah</option>
                            <option value="2">(-) Skor 1 menunjukkan nilai yang paling tinggi</option>
                           

                            </select>
                        </div>
                        
                         <div class="form-group">
                            <label>Pertanyaan</label> <br>
                            <textarea name="pertanyaan" placeholder="tulis pertanyaan" class="form-control"></textarea>
                            
                        </div>
        
        
                  <p>&nbsp;</p>
                       <a class="btn btn-danger pull-left">Batal</a> 
                     <input type="submit" class="btn btn-success btn-fill pull-right" value="Simpan" id="save">
                
                </form>
          
          
                 
                 
            </div>     
            <div class="cleaner"></div>
            <hr>
              <br><br> 
            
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