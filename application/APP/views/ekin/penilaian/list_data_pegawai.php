<!DOCTYPE html>
<html>
<head>
	<?php $this->load->view('ekin/master/meta');?>
     <link href="<?php echo ASSET;?>plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css" rel="stylesheet">
      <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
</head>
<?php  $err= $this->uri->segment(3);?>
<style>
.photo-pegawai
{
	background:#F9D2D3;
	width:100px;
	height:120px;
	float:left;
}
.photo-pegawai img
{
	width:100px;
	height:120px;
}
.info-aktivitas
{
	float:left;
	width:auto;
	height:100px;
	margin-left:20px;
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




 <script>
		 $(document).ready(function(e) {
			 $("#change_validator").change(function(){
		      var id_val = $(this).val();
			 	$(".float_loader").show();
				$(".table-responsive").hide();
				
				
			  
				 $(".autocomplete").show();
				   $.ajax({
					 type: "POST",
					 dataType: "html",
					 url: "<?php echo EKIN;?>penilaian/create_session_validator",
					 data:"id_val="+id_val,
					 success: function(msg){
						  location.href = "<?php echo base_url();?>penilaian/index"; 
											  
					 }
				  });  
		    });
			
			
		 });
  	    
	            
 
 </script>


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
    <?php $this->load->view('ekin/master/left_sidebar');
		  $tahun = $this->session->userdata('periode_tahun');
		  $bulan = $this->session->userdata('periode_bulan');
		  $id_validator_session	= $this->session->userdata('id_validator_session');
		  if($bulan=='')
		  {
			  // print_array($data_pegawai);
			  $tahun = date('Y');
			  $bulan = date('m');
		  }
		  $arrayBulan = array('--Bulan--','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
		 ?>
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
                            <h2>Penilaian Kinerja</h2>
                       </div>
                       <br>
                        <form method="post" name="search" action="<?php echo EKIN;?>penilaian/change_date">
                            <select name="periode_bulan" class="form-control" style="width:150px; float:left; margin:0 10px">
                              <?php
                                for($b=0; $b < 13; $b++)
                                {
                                    if($bulan==$b)
                                    {
                                        $slc = 'selected="selected"';
                                    }else{
                                        $slc = '';
                                    }
                                    echo ' <option value="'.$b .'" '.$slc.'>'.$arrayBulan[$b] .'</option>';
                                }
                              ?>
                            </select>
                            <select name="periode_tahun" class="form-control" style="width:120px; float:left;  margin-right:5px">
                              <?php
                                for($c=2018; $c < 2025; $c++)
                                {
                                    if($tahun==$c)
                                    {
                                        $sl = 'selected="selected"';
                                    }else{
                                        $sl = '';
                                    }
                                    echo ' <option value="'.$c .'" '.$sl.'>'.$c .'</option>';
                                }
                              ?>
                            </select>
                         <button type="submit"  class="btn  btn-info">
                             Submit
                          </button>
                        </form>
                        <div class="cleaner"></div>
                        <br><br>
                        	<div class="body">
                            <h4> <?php echo 'Periode '.getBulan($bulan).' &nbsp;'.$tahun;?></h4>
                            <br><br>
                            
                            
                              <div class="float_loader">
                            		 <img src="<?php echo base_url();?>assets/images/giphy.gif" width="100">
                        	 </div>
							<?php
                            
                            $table = 'validator a LEFT JOIN mst_pegawai b ON a.id_pegawai = b.id_pegawai';
                            $dataVerifikator = $this->Ekin_model->select_in($table, "a.id_pegawai, nama, usergroup", "WHERE usergroup <> 0 ORDER BY usergroup");
                            
                            //print_array($dataVerifikator);
                            //print_array($this->session->userdata);
                            
                            $usergroup = $this->session->userdata('usergroup');
                            if($usergroup < 3)
                            {
                            ?>
                             <div style="width:30%">
                                 <p>
                                 <label>Verifikator</label>
                                  <select name="id_validator" class="form-control" id="change_validator">
                                  <?php
                                    for($a=0; $a < count($dataVerifikator); $a++)
                                    {
                                        $id_pegawai = $dataVerifikator[$a]->id_pegawai;
                                        $nama 	    = $dataVerifikator[$a]->nama;
                                        
                                        if($id_validator_session==$id_pegawai)
                                        {
                                            $select = 'selected="selected"';
                                        }else{
                                            $select = '';
                                        }
                                        echo '<option value="'.$id_pegawai.'" '.$select.'>'.$nama .'</option>';
                                    }
                                  ?>
                               </select>
                               
                              
                                
                                 </p>
                             </div>
                             <br><br>
                             
                             <?php } ?>
                             
                            
                              <div class="table-responsive">
                        		 <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                    <thead>
                                        <tr>
                                            <th style="text-align:center">#</th>
                                            <th>Nama</th>
                                            <th style="text-align:center">Aktivitas</th>
                                            <th style="text-align:center">Perilaku</th>
                                            <th>Capaian</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                         <?php
                                           for ($i=0; $i < count($data_pegawai); $i++) {
                                           	 # code...
												$id_pegawai =	$data_pegawai[$i]->id_pegawai;
												$nama =	$data_pegawai[$i]->nama;
												$nip =	$data_pegawai[$i]->nip;
												$jabatan =	$data_pegawai[$i]->jabatan;
												$puskesmas =	$data_pegawai[$i]->puskesmas;
												$photo =	$data_pegawai[$i]->photo;
												$aktifitas    = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
												$numAktifitas = count($aktifitas);
												if ($photo <> '')
												{
													$image = '<img src="'.base_url().'uploads/photo/'.$photo.'" width="80">';
												}else{
													$image = '<img src="'.base_url().'uploads/photo/dummy.jpg" width="80">';
												}
												$pending = $this->Ekin_model->getJumlahKinerja($bulan,$tahun, $id_pegawai, 'nol');
												$setujui = $this->Ekin_model->getJumlahKinerja($bulan,$tahun, $id_pegawai, 1);
												$tolak  = $this->Ekin_model->getJumlahKinerja($bulan,$tahun, $id_pegawai, 2);
												$total = $setujui+$tolak+$pending;
												$bln 			  = str_replace("0", "", $bulan);
												$WHERE 			  = "WHERE id_pegawai = $id_pegawai AND periode_bulan = $bln AND periode_tahun = $tahun";
												$getDataPenilaian = $this->Ekin_model->select_in('penilaian_perilaku', 'sum(poin) as total', $WHERE);
												$total_penilaian 			  = $getDataPenilaian[0]->total;
												 if($total_penilaian=='')
												  {
													  $perilaku = 'Belum dilakukan penilaian';
													  $class_bg = 'btn-warning';
												  }else{
													  $hasil = ($total_penilaian/250)*10;
													  $perilaku = ' Poin : <strong>'.$total_penilaian.'</strong> &nbsp;  Score :<strong> '.$hasil.'</strong>';
													  $class_bg = 'btn bg-light-green waves-effect';
												  }
                  ?>
                                                <tr>
                                                    <td style="text-align:center"><?php echo ($i+1);?></td>
                                                    <td><a href="<?php echo EKIN;?>master/detail_pegawai/<?php echo $id_pegawai.'/'.url_title($nama);?>"> <?php echo $nama ;?></a>
                                                                                                    <br><?php echo  $nip;?>
                                                                                        </td>
                                                    <td style="text-align:center">
                                                           <span class="label bg-green"><?php echo $setujui;?> disetujui</span>
                                                           <span class="label bg-red"> <?php echo $tolak;?> ditolak</span>
                                                           <span class="label bg-grey"><?php echo $pending;?> belum </span>
                                                          &nbsp;&nbsp;&nbsp;
                                                           <a  href="<?php echo EKIN;?>penilaian/aktivitas/<?php echo $id_pegawai;?>/<?=$bln;?>/<?=$tahun;?>"class="btn btn bg-blue waves-effect btn-xs"><?php echo $total;?> Total Aktifitas </a>
                                                      </td>
                                                    <td style="text-align:center"><a  href="<?php echo EKIN;?>penilaian/perilaku/<?php echo $id_pegawai;?>" class="btn <?php echo $class_bg;?> btn-xs">
                                            <?php echo $perilaku;?> </a></td>
                                              <td> <a  href="<?php echo EKIN;?>capaian/capaian_kinerja_pegawai/<?php echo $id_pegawai;?>" class="btn btn-info btn-xs">
                                           Detail </a></td>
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
                <!-- #END# Task Info -->
                </div>
            </div>
            </div>
        </div>
    </section>
<?php $this->load->view('ekin/master/footer');?>
</body>
</html>
