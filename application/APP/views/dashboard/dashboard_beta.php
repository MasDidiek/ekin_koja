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
 			$this->load->view('master/sidemenu2');
		 
			$tahun 			= $this->session->userdata('periode_tahun');
			$bulan 			= $this->session->userdata('periode_bulan');
			$nama = $this->session->userdata('nama');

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
         <div class="wrapper wrapper-content">
        <div class="row">
                    <div class="col-lg-3">
                        <div class="ibox ">
                            <div class="ibox-title">
                                <span class="label label-success float-right">April</span>
                                <h5>Income</h5>
                            </div>
                            <div class="ibox-content">
                                <h1 class="no-margins">0</h1>
                                <div class="stat-percent font-bold text-success">98% <i class="fa fa-bolt"></i></div>
                                <small>Total Kinerja</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="ibox ">
                            <div class="ibox-title">
                                <span class="label label-info float-right">Annual</span>
                                <h5>Orders</h5>
                            </div>
                            <div class="ibox-content">
                                <h1 class="no-margins">0</h1>
                                <div class="stat-percent font-bold text-info">20% <i class="fa fa-level-up"></i></div>
                                <small>Absensi</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="ibox ">
                            <div class="ibox-title">
                                <span class="label label-primary float-right">Today</span>
                                <h5>visits</h5>
                            </div>
                            <div class="ibox-content">
                                <h1 class="no-margins">0</h1>
                                <div class="stat-percent font-bold text-navy">44% <i class="fa fa-level-up"></i></div>
                                <small>Capaian</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="ibox ">
                            <div class="ibox-title">
                                <span class="label label-danger float-right">Low value</span>
                                <h5>User activity</h5>
                            </div>
                            <div class="ibox-content">
                                <h1 class="no-margins">80,600</h1>
                                <div class="stat-percent font-bold text-danger">38% <i class="fa fa-level-down"></i></div>
                                <small>In first month</small>
                            </div>
                        </div>
            </div>
        </div>
        <div class="row">
                    <div class="col-lg-12">
                        <div class="ibox ">
                            <div class="ibox-title">
                                <h5>Orders</h5>
                                <div class="float-right">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-xs btn-white active">Today</button>
                                        <button type="button" class="btn btn-xs btn-white">Monthly</button>
                                        <button type="button" class="btn btn-xs btn-white">Annual</button>
                                    </div>
                                </div>
                            </div>
                            <div class="ibox-content">
                                <div class="row">
                                <div class="col-lg-9">
                                  <h1>Hi , <?php echo $nama;?></h1>
                                  <p>&nbsp;</p>
                                     <h2>SELAMAT DATANG DI APLIKASI EKINERJA NON PNS</h2>
                                     <H1><strong>PUSKESMAS KECAMATAN CILINCING</strong></H1>
                                </div>
                                <div class="col-lg-3">
                                    <ul class="stat-list">
                                        <li>
                                            <h2 class="no-margins">0</h2>
                                            <small>Total Kinerja yang sudah divalidasi</small>
                                            <div class="stat-percent">0% <i class="fa fa-level-up text-navy"></i></div>
                                            <div class="progress progress-mini">
                                                <div style="width: 0%;" class="progress-bar"></div>
                                            </div>
                                        </li>
                                        <li>
                                            <h2 class="no-margins ">0</h2>
                                            <small>Total Kinerja yang diterima</small>
                                            <div class="stat-percent">0% <i class="fa fa-level-down text-navy"></i></div>
                                            <div class="progress progress-mini">
                                                <div style="width: 0%;" class="progress-bar"></div>
                                            </div>
                                        </li>
                                        <li>
                                            <h2 class="no-margins ">0</h2>
                                            <small>Total Kinerja yang sudah ditolak</small>
                                            <div class="stat-percent">0% <i class="fa fa-bolt text-navy"></i></div>
                                            <div class="progress progress-mini">
                                                <div style="width: 0%;" class="progress-bar"></div>
                                            </div>
                                        </li>
                                        </ul>
                                    </div>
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

	  <script src="<?php echo $asset_js;?>plugins/iCheck/icheck.min.js"></script>
      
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
