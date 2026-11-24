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
		 
			$tahun 			= $this->session->userdata('periode_tahun');
			$bulan 			= $this->session->userdata('periode_bulan');

			if($bulan=='')

			{

				$tahun = date('Y');

				$bulan = date('m')-1;

			}

		    $date = $bulan.'-'.$tahun;

			$bln = str_replace("0", "", $bulan);

			
			 $arrayBulan =array_bulan();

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
                    <h2>Dashboard</h2>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="index.html">Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            <a>Dashboard</a>
                        </li>
                       
                    </ol>
                </div>
                <div class="col-lg-2">

                </div>
            </div>
        
        <p>&nbsp;</p>
        
        
        <form method="post" name="search" action="<?php echo EKIN;?>dashboard/change_date">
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
                    
                    <p>&nbsp;</p>                   
        <div class="row">
            <?php
			  
			   for ($i=0; $i < count($data_pegawai); $i++) {
				# code...
				$id_pegawai =	$data_pegawai[$i]->id_pegawai;
				$nama =	$data_pegawai[$i]->nama;
				$nip =	$data_pegawai[$i]->nip;
				$jabatan =	$data_pegawai[$i]->jabatan;
				$puskesmas =	$data_pegawai[$i]->puskesmas;
				$photo = $data_pegawai[$i]->photo;
				if ($photo <> '')
				{
				$image = '<img src="'.base_url().'uploads/photo/'.$photo.'" width="100" height="80" class="rounded-circle m-t-xs img-fluid" >';
				}else{
				$image = '<img src="'.base_url().'uploads/photo/dummy.jpg" width="100" height="80" class="rounded-circle m-t-xs img-fluid" >';
				}
				//$getNilaiAkt = $this->Ekin_model->getNilaiAktifitas($bulan, $tahun, $id_pegawai);
				
				$totalAktifitas = $this->Ekin_model->getJumlahKinerja($bulan,$tahun, $id_pegawai, 'semua');
				
				
				
			?>
                <div class="col-lg-4">
                    <div class="contact-box">
                        <a class="row" href="profile.html">
                        <div class="col-4">
                            <div class="text-center">
                            <?php echo $image ;?>
                               
                                <div class="m-t-xs font-bold"><?php echo $jabatan ;?></div>
                            </div>
                        </div>
                        <div class="col-8">
                            <h3><strong><?php echo $nama;?></strong></h3>
                            <p><?php echo $nip;?></p>
                            
                        </div>
                        </a>
                        
                        <address>
                                <strong><?php echo $puskesmas;?></strong><br><br>
                                <a href="<?php echo EKIN;?>penilaian/aktivitas/<?php echo $id_pegawai;?>/<?=$bln;?>/<?=$tahun;?>" class="btn btn-primary btn-xs"><?php echo $totalAktifitas ;?> Aktifitas </a>
                                <a href="<?php echo EKIN;?>penilaian/capaian_kinerja_pegawai/<?php echo $id_pegawai;?>" class="btn btn-warning btn-xs">Capaian </a> 
                                <a href="<?php echo EKIN;?>penilaian/perilaku/<?php echo $id_pegawai;?>" class="btn btn-success btn-xs">Perilaku </a> 
                                
                            </address>
                    </div>
                </div>
                
                <?php } ?>
                
                
            </div>
            
        
        
        
        
        
                    </div>
                </div>

        
     

    <!-- Mainly scripts -->
    <script src="<?php echo $asset_js;?>jquery-3.1.1.min.js"></script>
    <script src="<?php echo $asset_js;?>popper.min.js"></script>
    <script src="<?php echo $asset_js;?>bootstrap.js"></script>
    <script src="<?php echo $asset_js;?>plugins/metisMenu/jquery.metisMenu.js"></script>
    <script src="<?php echo $asset_js;?>plugins/slimscroll/jquery.slimscroll.min.js"></script>

	  <script src="<?php echo $asset_js;?>plugins/iCheck/icheck.min.js"></script>
         <!-- jQuery UI -->
    <script src="<?php echo $asset_js;?>plugins/jquery-ui/jquery-ui.min.js"></script>
     <!-- Custom and plugin javascript -->
    <script src="<?php echo $asset_js;?>inspinia.js"></script>
    <script src="<?php echo $asset_js;?>plugins/pace/pace.min.js"></script>

  
    <script>
        $(document).ready(function(){
            $('.i-checks').iCheck({
                checkboxClass: 'icheckbox_square-green',
                radioClass: 'iradio_square-green',
            });
        });
    </script>

</body>

</html>
