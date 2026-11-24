<!DOCTYPE html>
<html lang="en">
<head>
   <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Puskesmas Kecamatan Cilincing</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
  <script src="https://kit.fontawesome.com/a076d05399.js"></script>


<style>
table  tr td, th
{
	padding:10px 14px !important;
	font-size:14px;
    border: 1px solid #CCC;

}
.loader {
  border: 8px solid #f3f3f3;
  border-radius: 50%;
  border-top: 8px solid #3498db;
  width: 20px;
  height: 20px;
  -webkit-animation: spin 2s linear infinite; /* Safari */
  animation: spin 2s linear infinite;
}

.loading{
    text-align:center;
}

/* Safari */
@-webkit-keyframes spin {
  0% { -webkit-transform: rotate(0deg); }
  100% { -webkit-transform: rotate(360deg); }
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}


</style>
</head>
<body>
    
    
    
    <div class="container">
        
        
        <h2 class="mt-4">Update data capaian</h2>
            <button type="button" class="btn btn-primary" id="start_upload">Start</button>
            <br> <br>
                        
            
            <table class="table table-bordered">
                <thead>
                    
                         <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Status</th>
                        </tr>
                        
                        
                </thead>
               
            
            <?php
             for($a=0; $a < count($datalist); $a++){
             
               $id_pegawai = $datalist[$a]->id_pegawai;
                $nama = $datalist[$a]->nama;
            
                            
                    $dataLoop[] = array(
                        'id_pegawai'=>$id_pegawai,
                        'nama_pegawai'=>$nama
                    
                    );
                                                
             
             echo ' <tr>
                      
                        <td>'.$datalist[$a]->id_pegawai.'</td>
                        <td>'.$datalist[$a]->nama.'</td>
                        <td id="loader'.$id_pegawai.'" class="loading" ></td>
                    </tr> ';
                    
             }
            
            ?>
            
            </table>
    
    </div>
    
    
 </body>
 
 
   <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
 <script>
 $(document).ready(function() {


    $("#start_upload").click(function(e) {
        
         var data = <?php echo json_encode($dataLoop)?>;
         
         $(".loading").html('<i class="fas fa-circle-notch"></i>');
         
         
				numRows= data.length;
				numData = 1;
				
				
			
			    for (var x in data) {

						var id_pegawai 	= data[x].id_pegawai;
						var nama 		= data[x].nama_pegawai;
						
					
						
						 $.ajax({
							 	
								type: 'POST',
								url: '<?php echo base_url();?>capaian_kinerja_pegawai/updateSingleData',
								data: "id_pegawai="+id_pegawai,
								success: function(msg) {
									
									 //$("#loader"+msg).html('data updated');
								}
								
						 });
						 
						 		
			//	return false;
				  
						  numData = numData+1;
						 
			   }
			   
			   alert(numData+"  updated");
				
				
	    });




} );
 </script>
 
 
 </html>
        