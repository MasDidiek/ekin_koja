<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>e-kinerja | Puskesmas Kecamatan Cilincing</title>
<link href="<?php echo base_url();?>assets/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/css/master.css"rel="stylesheet">


</head>
<body>

<div class="sidebar">
	
    <div class="logo">eKinerja</div>
            
            <?php
				  //print_array($this->session->userdata);
				  $nip = $this->session->userdata('nip');
				  $nama = $this->session->userdata('nama');
				  $usergroup = $this->session->userdata('usergroup');
				  $id_user = $this->session->userdata('id_user');
				  $link = $this->uri->segment(1);
				  $id_validator = $this->uri->segment(3);
					
					$profilePegawai    = $this->Ekin_model->getEditPegawai($id_user);
					$photo 			 = $profilePegawai[0]->photo;
					$nama_jabatan 	  = $profilePegawai[0]->nama_jabatan;
					
					// $fileImageName 	= './uploads/photo/'.$photo;
					if ($photo <> '')
					{
						$image = $photo;
					}else{
						$image = 'dummy.jpg';
					}
					
				?>
        
<?php $this->load->view('master/sidemenu');?>
  <!--<a class="active" href="#home">Home</a>-->
 
</div>

<div class="content">
   <div class="header-content">
  	Ekinerja Puskesmas Kecamatan Cilincing
  	
     <div class="logout-button"><strong><?php echo $nama;?></strong>  &nbsp; |   &nbsp;  <a href="<?php echo  base_url();?>login/logout" class="logout-a"> <i class="fa fa-power-off"></i> &nbsp; Logout</a></div>
  </div><!--header-content-->
  
  <div class="maincontent">
 
  <h3>Data Pegawai </h3>
  
  
  <form method="post" name="hapus" action="<?php echo base_url();?>shift/simpan_petugas24jam">
  
  	
        
      <button type="submit" name="simpan" class="btn btn-edit pull-right" style="margin-left:5px;">Simpan</button>
      <a href="<?php echo base_url();?>shift/index" class="btn btn-danger "><i class="fa fa-plus"></i> Kembali</a> &nbsp;
        <p>
           Total Pegawai :<strong> <?php echo  count($data_pegawai);?></strong>
        </p>
  
            <table>
               <tr>
                    <th>No</th>
                   
                    <th>NIP</th>
                    <th style="text-align:left">Nama</th>
                    <th style="text-align:left">Jabatan</th>
                    <th style="text-align:left">Puskesmas</th>
          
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
						
						echo '
							<tr>
								<td style="text-align:center">'.($i+1).'</td>
							
								<td style="text-align:center">'.$nip.'</td>
								<td><a href="'.base_url().'pegawai/detail/'.$id_pegawai.'">'.$nama.'</a> <input type="checkbox" name="check[]" value="'.$id_pegawai.'" style="float:right"> </td>
								<td>'.$jabatan.'</td>
								<td>'.$puskesmas.'</td>
								
								
						   </tr>
						
						';
						
						
						
				   }
            ?>
             </table>
             
        </form>
  </div>
  
 
</div>

</body>
</html>
