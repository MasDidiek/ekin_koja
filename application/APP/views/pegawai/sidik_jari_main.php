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
 
  <h3>Data Pegawai  &raquo; Sidik jari </h3>
  

  		<a href="<?php echo base_url();?>pegawai/add_new" class="btn btn-primary pull-right"><i class="fa fa-plus"></i> Tambah Sidik Jari</a>
        
      
  
            <table>
               <tr>
                    <th>No</th>                
                    <th>PIN</th>
                    <th>Finger ID</th>
                    <th>Template</th>
                    <th>Action</th>
               </tr>
            
           
            
             </table>
  </div>
  
 
</div>


<p>&nbsp;</p>
</div>
    
 <p>&nbsp;</p>
</body>
</html>
