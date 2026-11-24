<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

   <title>e-kinerja | Puskesmas Kecamatan Cilincing</title>
	
    <?php 
	 $asset_css = base_url().'assets2/css/';
	 $asset_js = base_url().'assets2/js/';
	 $asset_img = base_url().'assets2/img/';
	?>
    <link href="<?php echo $asset_css;?>bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo base_url();?>assets2/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="<?php echo $asset_css;?>plugins/iCheck/custom.css" rel="stylesheet">
    <link href="<?php echo $asset_css;?>animate.css" rel="stylesheet">
    <link href="<?php echo $asset_css;?>style.css" rel="stylesheet">


</head>

<body>

    <div id="wrapper">
	<?php 
	
		 $this->load->view('master/sidemenu');
	
	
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
		  $from = $this->uri->segment(3);
		  if($from=='')
		  {
			  $offset = 0;
		  }else{
			  $offset = $from;
		  }
		  
		$listNamaPegawai ='';
		for($p=0; $p < count($datapegawai); $p++)
		{
			$namaPegawai = $datapegawai[$p]->nama;
		
			$listNamaPegawai .='"'.$namaPegawai.'",';
		}
		
		
		$pegawai =  rtrim($listNamaPegawai, ',');
		
		//echo $pegawai;
		 ?>
         
         
        <div id="page-wrapper" class="gray-bg">
        <div class="row border-bottom">
        <nav class="navbar navbar-static-top" role="navigation" style="margin-bottom: 0">
        <div class="navbar-header">
            <a class="navbar-minimalize minimalize-styl-2 btn btn-primary " href="#"><i class="fa fa-bars"></i> </a>
            <form role="search" class="navbar-form-custom" action="search_results.html">
                <div class="form-group">
                    <input type="text" placeholder="Search for something..." class="form-control" name="top-search" id="top-search">
                </div>
            </form>
        </div>
          
        </nav>
        </div>
            <div class="row wrapper border-bottom white-bg page-heading">
                <div class="col-lg-10">
                    <h2>Penilaian Kinerja</h2>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?php echo base_url();?>dashboard/index">Home</a>
                        </li>
                      
                        <li class="breadcrumb-item active">
                            <strong>Penilaian Kinerja</strong>
                        </li>
                    </ol>
                </div>
                <div class="col-lg-2">

                </div>
            </div>
        <div class="wrapper wrapper-content animated fadeInRight">
                        
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="ibox ">
                                    <div class="ibox-title">
                                        <h5>Penilaian Kinerja Pegawai </h5>
                                        
                                    </div>
                                    
                                   
                                    
                                    
                                    <div class="ibox-content">
            
            							 <form method="post" name="search" action="<?php echo EKIN;?>penilaian/change_date">
                                        <select name="periode_bulan" class="form-control" style="width:150px; float:left; ">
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
                                        <select name="periode_tahun" class="form-control" style="width:120px; float:left;  margin:0 5px">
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
                                    
                                    <div id="loader" style="float:left; width:200px; margin-top:20px; display:none">
                                    	<img src="<?php echo base_url();?>assets2/img/lg.ajax-spinner-gif.gif" width="50"><span style="font-size:20px; color:#CF0E62">Loading...</span>
                                     </div>
                                     
                                    <div style="float:right; width:300px;">
                                    	<input type="text" id="search_pegawai" name="nama_pegawai" autocomplete="off" placeholder="pencarian nama pegawai" data-provide="typeahead" data-source='[<?php echo $pegawai;?>]' class="form-control" />
                                     </div>
                                    <div style="clear:both"></div>
                                   
                                    <p>&nbsp;</p>
                                        
                                      <div id="result_ajax">
                                        
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                           <tr>
                                                <th style="text-align:center">#</th>
                                                <th>Nama</th>
                                                <th style="text-align:center">Aktivitas</th>
                                                <th style="text-align:center">Perilaku</th>
                                                <th style="text-align:center">Action</th>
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
																	  $class_bg = 'btn-w-m btn-warning';
																  }else{
																	  $hasil = ($total_penilaian/250)*10;
																	  $perilaku = ' Poin : <strong>'.$total_penilaian.'</strong> &nbsp;  Score :<strong> '.$hasil.'</strong>';
																	  $class_bg = 'btn-w-m btn-success';
																  }
													  ?>
													<tr>
                                                          <td style="text-align:center"><?php echo ($i+1+$offset );?></td>
                                                            <td><a href="<?php echo EKIN;?>master/detail_pegawai/<?php echo $id_pegawai.'/'.url_title($nama);?>"> <?php echo $nama ;?></a>
                                                                <br><?php echo  $nip;?>
                                                            </td>
                                                            <td style="text-align:left">
                                                                   <span class="badge badge-primary" style="width:90px;"><?php echo $setujui;?> disetujui</span>
                                                                   <span class="badge badge-danger" style="width:90px;"> <?php echo $tolak;?> ditolak</span>
                                                                   <span class="badge badge-warning" style="width:90px;"><?php echo $pending;?> belum </span>
                                                                  &nbsp;&nbsp;&nbsp;
                                                                   <a href="<?php echo EKIN;?>penilaian/aktivitas/<?php echo $id_pegawai;?>/<?=$bln;?>/<?=$tahun;?>"><?php echo $total;?> Total Aktifitas </a>
                                                              </td>
                                                            <td style="text-align:center">
                                                               <a  href="<?php echo EKIN;?>penilaian/perilaku/<?php echo $id_pegawai;?>" class="btn <?php echo $class_bg;?> btn-xs"  style="width:160px;">
                                                                <?php echo $perilaku;?> 
                                                               </a>
                                                           </td>
                                                           <td style="text-align:center"> 
                                                                <a  href="<?php echo EKIN;?>penilaian/capaian_kinerja_pegawai/<?php echo $id_pegawai;?>">  Capaian </a> | 
                                                                <a  href="<?php echo EKIN;?>penilaian/lihat_absensi/<?php echo $id_pegawai;?>" >  Absensi </a>
                                                           </td>
													</tr>
											 <?php } ?>
                                            </tbody>
                                        </table>
                                        
                                    
                                    
                                          <div class="pagination">
                                             <?php  echo $this->pagination->create_links(); ?>
                                          </div>
                          		     </div>  <!--ajax result-->
                                  
            
                                    </div>
                                </div>
                            </div>
                            
                                  
                                  
                        </div>
                    </div>
                </div>

        
     

    <!-- Mainly scripts -->
    <script src="<?php echo $asset_js;?>jquery-3.1.1.min.js"></script>
    <script src="<?php echo $asset_js;?>popper.min.js"></script>
    <script src="<?php echo $asset_js;?>bootstrap.js"></script>
    <script src="<?php echo $asset_js;?>plugins/metisMenu/jquery.metisMenu.js"></script>
    <script src="<?php echo $asset_js;?>plugins/slimscroll/jquery.slimscroll.min.js"></script>
  <!-- Typehead -->
    <script src="<?php echo $asset_js;?>plugins/typehead/bootstrap3-typeahead.min.js"></script>


    <script>
        $(document).ready(function(){
			
		 $("#search_pegawai").change(function(){
			var keyword = $(this).val();
			$("#loader").show();
		
			$.ajax({
				
				type:"POST",
				dataType:"html",
				url:"<?php echo base_url();?>penilaian/ajaxSearchPegawai",
				data:"keyword="+keyword,
				success:function(msg){
					$("#loader").hide();
				  $("#result_ajax").html(msg);
				}
				
			});
			
		});
		
		
		
        });
    </script>

</body>

</html>
