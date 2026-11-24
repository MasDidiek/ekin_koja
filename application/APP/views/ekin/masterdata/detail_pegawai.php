<!DOCTYPE html>
<html>
<head>
	<?php $this->load->view('ekin/master/meta');?>
</head>
<?php  $err= $this->uri->segment(3);?>
 <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
 <style>
 .emp-profile{
    padding: 3%;
    margin-top: 3%;
    margin-bottom: 3%;
    border-radius: 0.5rem;
    background: #fff;
}
.profile-img{
    text-align: center;
}
.profile-img img{
    width: 70%;
    height: 100%;
}
.profile-img .file {
    position: relative;
    overflow: hidden;
    margin-top: -20%;
    width: 70%;
    border: none;
    border-radius: 0;
    font-size: 15px;
    background: #212529b8;
}
.profile-img .file input {
    position: absolute;
    opacity: 0;
    right: 0;
    top: 0;
}
.profile-head h5{
    color: #333;
}
.profile-head h6{
    color: #0062cc;
}
.profile-edit-btn{
    border: none;
    border-radius: 1.5rem;
    width: 70%;
    padding: 2%;
    font-weight: 600;
    color: #6c757d;
    cursor: pointer;
}
.proile-rating{
    font-size: 12px;
    color: #818182;
    margin-top: 5%;
}
.proile-rating span{
    color: #495057;
    font-size: 15px;
    font-weight: 600;
}
.profile-head .nav-tabs{
    margin-bottom:5%;
}
.profile-head .nav-tabs .nav-link{
    font-weight:600;
    border: none;
}
.profile-head .nav-tabs .nav-link.active{
    border: none;
    border-bottom:2px solid #0062cc;
}
.profile-work{
    padding: 14%;
    margin-top: -15%;
}
.profile-work p{
    font-size: 12px;
    color: #818182;
    font-weight: 600;
    margin-top: 10%;
}
.profile-work a{
    text-decoration: none;
    color: #495057;
    font-weight: 600;
    font-size: 14px;
}
.profile-work ul{
    list-style: none;
}
.profile-tab label{
    font-weight: 600;
}
.profile-tab p{
    font-weight: 600;
    color: #0062cc;
}

.bulan_menu ul {
	    list-style-type: none;
	    margin: 0;
	    padding: 0;
	    overflow: hidden;
	    background-color: #00bcd4;
			margin-top: 10px;
			border: 1px solid #00a5ba;
	}
	.bulan_menu li {
	    float: left;
	}
	.bulan_menu li a {
	    display: block;
	    color: #FFF;
	    text-align: center;
	    padding: 8px 16px;
	    text-decoration: none;
			font-size: 12px;
			border-right:1px solid #00a5ba;
	}
	.bulan_menu li a:hover:not(.active) {
	    background-color: #00a5ba;
	}
	.aktif
	{
		background-color: #00a5ba;
	}
	.aktif2
	{
		background-color: #4caf50;
	}
	
	.float_loader
	{
		background:#757575;
		text-align:center;
		position:absolute;
		left:40%;
		display:none;
	}
 </style>
<body class="theme-red">
    <!-- Page Loader -->
 <div class="page-loader-wrapper">
        <div class="loader">
            <div class="preloader">
                <div class="spinner-layer pl-red">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
            </div>
            <p>Please wait...</p>
        </div>
    </div>
    <!-- #END# Page Loader -->
    <!-- Overlay For Sidebars -->
  <!--  <div class="overlay"></div>-->
    <!-- #END# Overlay For Sidebars -->
    <!-- Search Bar -->
    <div class="search-bar">
        <div class="search-icon">
            <i class="material-icons">search</i>
        </div>
        <input type="text" placeholder="START TYPING...">
        <div class="close-search">
            <i class="material-icons">close</i>
        </div>
    </div>
    <!-- #END# Search Bar -->
    <!-- Top Bar -->
    <nav class="navbar">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="javascript:void(0);" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse" aria-expanded="false"></a>
                <a href="javascript:void(0);" class="bars"></a>
                <a class="navbar-brand" href="index.html">E-KINERJA CILINCING</a>
            </div>
            <div class="collapse navbar-collapse" id="navbar-collapse">
                <ul class="nav navbar-nav navbar-right">
                    <!-- Call Search -->
                    <li><a href="javascript:void(0);" class="js-search" data-close="true"><i class="material-icons">search</i></a></li>
                    <!-- #END# Call Search -->
                
                    <!-- #END# Tasks -->
                    <li class="pull-right"><a href="javascript:void(0);" class="js-right-sidebar" data-close="true"><i class="material-icons">more_vert</i></a></li>
                </ul>
            </div>
        </div>
    </nav>
    <?php $this->load->view('ekin/master/left_sidebar');?>
    <section class="content">
        <div class="container-fluid">
            <div class="block-header">
                <h2>DASHBOARD</h2>
            </div>
     
            <div class="row clearfix">
                <!-- Task Info -->
                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-12">
                    <div class="card">
                        <div class="header">
                            <h2>DETAIL PEGAWAI</h2>
                        	<p>&nbsp;</p>
                                <hr>
                                <?php
								
										$tahun = $this->session->userdata('periode_tahun');
										$bulan = $this->session->userdata('periode_bulan');
										if($bulan=='')
										{
											// print_array($data_pegawai);
											$tahun = date('Y');
											$bulan = date('m');
										}
								
								//print_array($data_pegawai);
										$id_pegawai = $data_pegawai[0]->id_pegawai;
										$nama = $data_pegawai[0]->nama;
										$id_jabatan = $data_pegawai[0]->jabatan;
										$nama_jabatan = $data_pegawai[0]->nama_jabatan;
										$tgl_masuk = $data_pegawai[0]->tgl_masuk;
										$status_pegawai = $data_pegawai[0]->status_pegawai;
										$pendidikan = $data_pegawai[0]->pendidikan;
										$status_pernikahan = $data_pegawai[0]->status_pernikahan;
										
										$NIP = $data_pegawai[0]->nip;
										$no_ktp = $data_pegawai[0]->no_ktp;
										$jns_kel = $data_pegawai[0]->jns_kel;
										$npwp = $data_pegawai[0]->npwp;
										$no_hp = $data_pegawai[0]->no_hp;
										$alamat = $data_pegawai[0]->alamat;
										$photo = $data_pegawai[0]->photo;
										
										
										$kota_lahir = $data_pegawai[0]->kota_lahir;
										$tgl_lahir = $data_pegawai[0]->tgl_lahir;
										
										$ttl = $kota_lahir.', '.$tgl_lahir;
										$puskesmas = $data_pegawai[0]->puskesmas;
										
										$urlNama = strtolower($nama);
										$urlNama = url_title($urlNama);
										
										
										// $fileImageName 	= './uploads/photo/'.$photo;
										if ($photo <> '')
										{
											$image = '<img src="'.base_url().'uploads/photo/'.$photo.'" alt="" width="100">';
										}else{
											$image = '<img src="'.base_url().'uploads/photo/dummy.jpg"  alt="" width="100">>';
											
										}
										
										$today = date('Y-m-d');
										
										
										$masa_kerja_hari  = datediff('d', $tgl_masuk, $today);
										$masa_kerja_bulan = datediff('m', $tgl_masuk, $today);
										$masa_kerja_tahun = datediff('yyyy', $tgl_masuk, $today);
										
										
										
										
										if($masa_kerja_tahun > 0)
										{
											$masa_kerja = $masa_kerja_tahun.' Tahun';
										}else{
											
											$masa_kerja = $masa_kerja_bulan.' Bulan';
										}
										
										
										
										
								?>
                               
                                            <form method="post">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="profile-img">
                                                            <?php echo $image;?>
                                                           
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                       
                                                        <h1>
                                                           <?php echo $nama;?>
                                                        </h1>
                                                        <h3>
                                                            <?php echo $nama_jabatan;?>
                                                        </h3>
                                                        <h2><?php echo $NIP;?></h2>
                                                        <p class="proile-rating">RANKINGS : <span>8/10</span></p>
                                                            
                                                       
                                                    </div>
                                                    
                                                    
                                             <div class="row" style="width:50%; float:left;">
                                                   <br><br>
                                                   
                                                   <div class="title" style="margin-left:10px;">INFORMASI PEGAWAI</div>
                                                    
                                                     <hr><br>
                                                    <div class="col-md-8">
                                                        <div class="tab-content profile-tab" id="myTabContent">
                                                            
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <label>NIP</label>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <p><?php echo $NIP;?></p>
                                                                            </div>
                                                                        </div>
                                                                       
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <label>Jabatan</label>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <p><?php echo $nama_jabatan;?></p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <label>Tanggal Masuk</label>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <p><?php echo format_view($tgl_masuk);?></p>
                                                                            </div>
                                                                        </div>
                                                                       
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <label>Pendidikan</label>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <p><?php echo $pendidikan;?></p>
                                                                            </div>
                                                                        </div>
                                                            
                                                            
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <label>Masa Kerja</label>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <p><?php echo $masa_kerja;?></p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <label>Lokasi Puskesmas</label>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <p><?php echo $puskesmas;?></p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <label>Status Kepegawaian</label>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <p><?php echo ($status_pegawai == 1 ? 'PNS' : 'Kontrak');?></p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <label>No KTP</label>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <p><?php echo $no_ktp;?></p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <label>NPWP</label>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <p><?php echo $npwp;?></p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <label>No HP</label>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <p><?php echo $no_hp;?></p>
                                                                            </div>
                                                                        </div>
                                                              			 <div class="row">
                                                                            <div class="col-md-6">
                                                                                <label>Status Pernikahan</label>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <p><?php 
																				  if($status_pernikahan==1)
																				  {
																					  echo 'Lajang';
																				  }else if($status_pernikahan==2){
																					  echo 'Menikah';
																				  }else{
																					  echo 'Duda/Janda';
																				  }
																				?></p>
                                                                            </div>
                                                                        </div>
                                                                         <div class="row">
                                                                            <div class="col-md-6">
                                                                                <label>TTL</label>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <p><?php echo format_view($tgl_lahir);?></p>
                                                                            </div>
                                                                        </div>
                                                                         <div class="row">
                                                                            <div class="col-md-6">
                                                                                <label>Jenis Kelamin</label>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <p><?php echo ($jns_kel == 1 ? 'Laki-laki' : 'Perempuan');?></p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <label>Alamat</label>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <p><?php echo $alamat;?></p>
                                                                            </div>
                                                                        </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>      
                                                  
                                                </div>
                                                    
                                
                             <div class="cleaner"></div>
                             
                             
                                  	 <div class="header">
                                     <h2>CAPAIAN KINERJA PEGAWAI</h2>
                                    <div class="bulan_menu">
                                        <ul>
                                            <?php
                                            //	print_array($this->session->userdata);
                                              $arrayBulan = array_bulan();
                                              for ($i=1; $i < 13 ; $i++) {
                                                    if($i < 10)
                                                    {
                                                        $b = '0'.$i;
                                                    }else{
                                                        $b = $i;
                                                    }
                                                     if($bulan ==$b)
                                                     {
                                                         $class = 'class="aktif"';
                                                     }else{
                                                         $class = '';
                                                     }
                                                        echo '  <li '.$class.'><a href="'.EKIN.'dashboard/create_session_dashboard/'.$b.'/'.$tahun.'">'.$arrayBulan[$i].'</a></li>';
                                              }
                                             ?>
                                          <li style="float:right" class="aktif2"><a href="#about">2018</a></li>
                                        </ul>
                            	</div>
                                
                            
                        </div>
                                        
                        <div class="body">
                            <div class="table-responsive">
                                   <table class="table table-hover dashboard-task-infos">
                                            <thead>
                                                <tr>
                                                    <th>Kehadiran</th>
                                                   
                                                    <th>Aktifitas (bobot 70%) </th>
                                                    <th>Perilaku (bobot 10%)</th>
                                                    <th>Serapan (bobot 10%)</th>
                                                    <th>Total Persen</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                              <tr>
                                                <td>20 hari (3600 menit) 100%</td>
                                                <td>3200 menit (65%)</td>
                                                <td>98,9</td>
                                                <td>10</td>
                                                <td></td>
                                                <td></td>
                                              </tr>
                                            </tbody>
                                            
                                  </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- #END# Task Info -->
               
                
            </div>
        </div>
    </section>
    
    
<?php $this->load->view('ekin/master/footer');?>
</body>
</html>
