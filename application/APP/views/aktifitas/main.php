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
    
   

    <link href="<?php echo $asset_css;?>plugins/dataTables/datatables.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script>
        $(document).ready(function() {
             $('.btn-success').click(function() {
				 var id = $(this).val();
				 var explod = id.split('/');
				 var id_pegawai = explod[0];
				 var id_aktifitas = explod[1];
				 
				 $("#list_table_kegiatan").html('<img src="<?php echo base_url();?>assets2/img/lg.ajax-spinner-gif.gif" width="50">  ');
                 $.ajax({
                     type: 'POST',
                     url: '<?php echo EKIN;?>master/insert_aktifitas_rutin_pegawai',
                     data: "id_pegawai="+id_pegawai+"&id_aktifitas="+id_aktifitas,
                     success: function(msg) {
                      	  $(".info_add_aktifitas").show();
                          $("#"+id_aktifitas).fadeOut(500);
						  
						  setTimeout( function ( ) { $(".info_add_aktifitas").fadeOut(); }, 5000 ); //displays msg in 10 seconds
						 
						  $("#list_table_kegiatan").html(msg);
                     }
                 })
                 return false;
             });
			 $('.btn-warning').click(function() {
				 var id_aktifitas_hapus = $(this).val();
                 $.ajax({
                     type: 'POST',
                     url: '<?php echo EKIN;?>master/delete_aktifitas',
                     data: "id_aktifitas="+id_aktifitas_hapus,
                     success: function(msg) {
						  $(".info_remove_aktifitas").show();
                          $("."+id_aktifitas_hapus).fadeOut(500);
						  setTimeout( function ( ) { $(".info_remove_aktifitas").fadeOut(); }, 5000 ); //displays msg in 10 seconds
						 // alert('sukses');
                     }
                 })
                 return false;
             });
        });
  </script>
  

    
  <style>
  .info_add_aktifitas
  {
	  width:400px;
	  height:auto;
	  padding:15px 20px;
	  background:#333;
	  color:#FFF;
	  border:1px solid #999;
	  left:40%;
	  top:150px;
	  position:fixed;
	  z-index:999;
	  display:none;
  }
  
  
  .info_remove_aktifitas
  {
	  width:400px;
	  height:auto;
	  padding:15px 20px;
	  background:#E44649;
	  color:#FFF;
	  border:1px solid #999;
	  left:40%;
	  top:150px;
	  position:fixed;
	  z-index:999;
	  display:none;
  }
  
  
  
  </style>
</head>

<body>

    <div id="wrapper">

   

		<?php 
 			$this->load->view('master/sidemenu2');
		 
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
                            <a>Pengaturan Aktifitas</a>
                        </li>
                       
                    </ol>
                </div>
                <div class="col-lg-2">

                </div>
            </div>
        
        <p>&nbsp;</p>
        
             
        <div class="row">
            <?php
			
			//print_array($data_pegawai);
				# code...
				$id_pegawai =	$data_pegawai[0]->id_pegawai;
				$nama =	$data_pegawai[0]->nama;
				$nip =	$data_pegawai[0]->nip;
				$jabatan =	$data_pegawai[0]->nama_jabatan;
				$puskesmas =	$data_pegawai[0]->puskesmas;
				$photo = $data_pegawai[0]->photo;
				if ($photo <> '')
				{
					$image = '<img src="'.base_url().'uploads/photo/'.$photo.'" width="100" height="80" class="rounded-circle m-t-xs img-fluid" >';
				}else{
					$image = '<img src="'.base_url().'uploads/photo/dummy.jpg" width="100" height="80" class="rounded-circle m-t-xs img-fluid" >';
				}
				//$getNilaiAkt = $this->Ekin_model->getNilaiAktifitas($bulan, $tahun, $id_pegawai);
				
				
				
				
				
			?>
                    <div class="col-lg-12">
                        <div class="contact-box">
                           
                        
                            <div class="col-10">
                                <h3><strong><?php echo $nama;?></strong></h3>
                                <p><?php echo $nip;?></p>
                                <h3><?php echo $jabatan;?><br> <?php echo $puskesmas;?></h3>
                                
                            </div>
                           
                        
                        </div>
                    </div>
                           
                            
            </div>
            
            <div class="ibox-content">
  				<div class="row">
       				 <div class="col-7">
                     <h4>List Aktifitas</h4>
                     
                           	 <div class="table-responsive">
                                       <table class="table table-striped table-bordered table-hover dataTables-example" >
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Nama Aktifitas</th>
                                                      
                                                        <th>Action</th>
                                                    </tr>
                                                   </thead>
                                                  <tbody>
                                                    <?php
                                                     //print_array($list_kegiatan);
                                                      for ($a=0; $a < count($list_kegiatan) ; $a++) {
                                                            $id_aktifitas = $list_kegiatan[$a]->id;//id_aktifitas
                                                            $cekKegiatan = $this->Ekin_model->cekKegiatan($id_aktifitas, $id_pegawai);
                                                            $waktu = $list_kegiatan[$a]->waktu;//id_aktifitas
                                                            if($cekKegiatan==false)
                                                            {
                                                                 echo '
                                                                 <tr id="'.$id_aktifitas.'">
                                                                     <td style="text-align:center" width="11%">
                                                                       '.($a+1).'
                                                                     </td>
                                                                      <td>'.$list_kegiatan[$a]->nama_kegiatan.' (<span class="text-red">'.$list_kegiatan[$a]->waktu.' menit</span>)</td>
                                                                     
                                                                     <td style="text-align:center" width="11%">
                                                                         <button type="button" class="btn btn-success btn-xs" value="'.$id_pegawai.'/'.$id_aktifitas.'" data-placement-from="top" data-placement-align="center" data-animate-enter="" data-animate-exit="" data-color-name="bg-black">
                                                                             Tambahkan
                                                                        </button>
                                                                     </td>
                                                                </tr>';
                                                            }
                                                      }
                                                    ?>
                                                </tbody>
                                            </table>
            
        
       								 </div>
   
        			        </div>
                            
                            
                            
                           <div class="col-5">  
                            <h4>List Aktifitas Harian Pegawai</h4>
                                            </p>
                                            <table class="table table-bordered table-striped table-hover" id="list_table_kegiatan">
                                                <thead>
                                                    <tr>
                                                    	<th>No</th>
                                                        <th>Nama Aktifitas</th>
                                                        <th style="text-align:center">Waktu</th>
                                                        <th style="text-align:center">Action</th>
                                                    </tr>
                                                   </thead>
                                                  <tbody>
														<?php
                                                            for ($a=0; $a < count($list_kegiatan_pegawai) ; $a++) {
                                                                $id_aktifitas_pegawai   = $list_kegiatan_pegawai[$a]->id;
                                                                $waktu 			= $list_kegiatan_pegawai[$a]->waktu;
                                                                echo '
                                                                 <tr class="'.$id_aktifitas_pegawai.'">
                                                                    <td>'.($a+1).'</td>
                                                                     <td style="font-weight:100">'.$list_kegiatan_pegawai[$a]->nama_kegiatan.'</td>
                                                                     <td style="text-align:center; font-weight:100">'.$list_kegiatan_pegawai[$a]->waktu.' menit </td>
                                                                     <td style="text-align:center; font-weight:100">
                                                                       <button type="button" class="btn btn-warning btn-xs" value="'.$id_aktifitas_pegawai.'">
                                                                            Hapus
                                                                        </button>
                                                                     </td>
                                                                </tr>';
                                                          }
                                                        ?>
                                                 </tbody>
                                            </table>
                                            
                                  </div>          
                                            
        			  </div><!--row-->
        
                    </div>
                </div>

        
     

    <!-- Mainly scripts -->
    <script src="<?php echo $asset_js;?>jquery-3.1.1.min.js"></script>
    <script src="<?php echo $asset_js;?>popper.min.js"></script>
    <script src="<?php echo $asset_js;?>bootstrap.js"></script>
    <script src="<?php echo $asset_js;?>plugins/metisMenu/jquery.metisMenu.js"></script>
    <script src="<?php echo $asset_js;?>plugins/slimscroll/jquery.slimscroll.min.js"></script>

     <!-- Custom and plugin javascript -->
    <script src="<?php echo $asset_js;?>inspinia.js"></script>
    <script src="<?php echo $asset_js;?>plugins/pace/pace.min.js"></script>

      <script src="<?php echo $asset_js;?>plugins/dataTables/datatables.min.js"></script>
    <script src="<?php echo $asset_js;?>plugins/dataTables/dataTables.bootstrap4.min.js"></script>
    
    <script>
        $(document).ready(function(){
            $('.dataTables-example').DataTable({
                pageLength: 25,
                responsive: true,
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [
                    { extend: 'copy'},
                    {extend: 'print',
                     customize: function (win){
                            $(win.document.body).addClass('white-bg');
                            $(win.document.body).css('font-size', '10px');

                            $(win.document.body).find('table')
                                    .addClass('compact')
                                    .css('font-size', 'inherit');
                    }
                    }
                ]

            });

        });

    </script>

</body>

</html>
