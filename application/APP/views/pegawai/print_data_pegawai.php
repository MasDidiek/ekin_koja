<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<style>
  table
  {
	  border-collapse:collapse;
	  border:1px solid #666;
	  width:100%
  }
  
  table tr th
  {
	  border:1px solid #666;
	  padding:5px;
  }
  
   table tr td
  {
	  border:1px solid #666;
	  padding:5px;
  }
  
</style>
<body>


<table>
               <tr>
                    <th>No</th>
                    
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Puskesmas</th>
                    <th>Validator</th>
        
               </tr>
            
           
            
            <?php
            
            
                   for ($i=0; $i < count($data_pegawai); $i++) {
                     # code...
                        $id_pegawai 	= $data_pegawai[$i]->id_pegawai;
                        $nama 		    = $data_pegawai[$i]->nama;
                        $nip 			= $data_pegawai[$i]->nip;
                        $jabatan 		= $data_pegawai[$i]->jabatan;
                        $puskesmas 		= $data_pegawai[$i]->puskesmas;
                        $tgl_masuk	    = $data_pegawai[$i]->tgl_masuk;	
						$id_validator 			= $data_pegawai[$i]->id_validator;		
						
						$validator = $this->Ekin_model->getNameValidator($id_validator);
						
						echo '
							<tr>
								<td style="text-align:center">'.($i+1).'</td>
								
								<td>'.$nama.'</td>
								<td>'.$jabatan.'</td>
								<td>'.$puskesmas.'</td>
								<td>'.$validator.'</td>
								
							
						   </tr>
						
						';
						
						
						
				   }
            ?>
             </table>
</body>
</html>
