<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<style>


.content
{
	width:500px;
	border:1px solid #CCC;
	padding:20px;
}

table
  {
	  border-collapse:collapse;
	  border:1px solid #666;
	  width:100%;
	  font-family:Arial;
	  font-size:12px;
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
	  text-align:center;
  }
  
</style>
<body>


<div class="content">
	<p>
			<a href="<?php echo base_url();?>setting_aktifitas/add_aktifitas">Add Aktifitas</a>
            
            </p>

                    <table>
                            	<thead>
                                 <tr>
                                    <th style="text-align:center">#</th>
                                    <th style="text-align:center">Nama Kegiatan</th>                               
                                    <th style="text-align:center">Waktu</th>
                                  </tr>
                                </thead>
                                <tbody>
                                
                                	<?php
									
									   for($a=0; $a < count($list_kegiatan); $a++)
									   {
										   $id = $list_kegiatan[$a]->id;
										   $nama_kegiatan = $list_kegiatan[$a]->nama_kegiatan;
										   $waktu = $list_kegiatan[$a]->waktu;
										   
										   echo '
											    <tr>
													<td>'.($a+1).'</td>
													<td style="text-align:left">'.$nama_kegiatan.'</td>
													<td>'.$waktu.'</td>
											   </tr>
										   ';
										   
									   }
									?>
                                       
                                </tbody>
                                
                           </table>
                       </div>
</body>
</html>
