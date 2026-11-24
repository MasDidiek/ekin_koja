<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>e-kinerja | Puskesmas Kecamatan Cilincing</title>
<link href="<?php echo base_url();?>assets/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/master.css">
  <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<style>
.non-aktif
{
	color:#E34547
}
.aktif
{
	color:#217428
}
.cuti-hamil
{
	color:#D99109
}
.dropdown {
  position: relative;
  display: inline-block;
  cursor:pointer;
}

.dropdown-content a
{
	display:block;
	text-align:left;
	padding:8px 0;
	border-bottom:1px solid #EEE;
	font-size:14px;
}

.dropdown-content a:hover
{
	background:#EFEFEF;
}
.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f9f9f9;
  min-width: 160px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  padding: 12px 16px;
  z-index: 1;
  margin-left:-100px;
}

.dropdown:hover .dropdown-content {
  display: block;
}
</style>

</head>
<body>
<div class="sidebar">
	
    <div class="logo">eKinerja</div>
            
            <?php

					$nip 			= $this->session->userdata('nip');
					$nama 			= $this->session->userdata('nama');
					$usergroup 		= $this->session->userdata('usergroup');
					$id_user 		= $this->session->userdata('id_user');
					$link 			= $this->uri->segment(1);
					$funct 			= $this->uri->segment(2);
					$id_pegawai 	= $this->uri->segment(3);
					
					$bln 			= $this->session->userdata('bln');
					$bln_db  		= $this->session->userdata('bln_db');
					$tahun 			= $this->session->userdata('periode_tahun');
					$bulan 			= $this->session->userdata('periode_bulan');
					$id_validator_session	= $this->session->userdata('id_validator_session');
					
					
					$profilePegawai    = $this->Ekin_model->getEditPegawai($id_user);
					$photo 			   = $profilePegawai[0]->photo;
					$nama_jabatan 	   = $profilePegawai[0]->nama_jabatan;
					$nama_bulan = getBulan($bulan);
					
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
 
  <h3>Data Pegawai  &raquo; Input Sidik jari </h3>
  <hr>

  		<a href="<?php echo base_url();?>pegawai/add_new_sidik_jari/<?php echo $id_pegawai;?>" class="btn btn-primary pull-right"><i class="fa fa-plus"></i> Tambah Sidik Jari</a>
        
        <?php
		 $NIP = $data_pegawai[0]->nip;
		 $nama = $data_pegawai[0]->nama;
		 
		 $pin = substr($NIP, -4);
		
		
		echo '<h2>'.$nama.'</h2>';
		?>
        <p>&nbsp;</p>
         <form action="<?php echo base_url().'pegawai/simpan_sidik_jari/'.$id_pegawai;?>" class="form-horizontal" method='post' enctype="multipart/form-data">
              
              <div class="control-group">
                <label class="control-label">finger ID :</label>
                <div class="controls">
                  <input Name="finger_id" type="text" class="span11"  required>
                </div>
              </div>
              
               <div class="control-group">
                <label class="control-label">PIN :</label>
                <div class="controls">
                  <input Name="pin" type="text" class="span11" readonly value="<?php echo $pin;?>">
                </div>
              </div>
              
               <div class="control-group">
                <label class="control-label">Sidik Jari :</label>
                <div class="controls">
                  <textarea type="text" name="sidik_jari_tmp" style="width:100%; height:200px"></textarea>
                </div>
              </div>
              
              <button type="submit" class="btn btn-success">Simpan</button>
              
          </form>
      
  </div>
  
 
</div>


<p>&nbsp;</p>
</div>
    
 <p>&nbsp;</p>
</body>
</html>
