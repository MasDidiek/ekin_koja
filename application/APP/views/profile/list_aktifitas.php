
<!DOCTYPE html>
<html lang="en">

<head>
	<title>e-kinerja - Puskesmas Kecamatan Cilincing</title>
<!-- HTML5 Shim and Respond.js IE11 support of HTML5 elements and media queries -->
<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
<!--[if lt IE 11]>
	<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
	<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
	<![endif]-->
<!-- Meta -->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="description" content="" />
<meta name="keywords" content="">
<meta name="author" content="Phoenixcoded" />
<!-- Favicon icon -->
<link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">
<link rel="stylesheet" href="<?php echo base_url();?>new_assets/css/user_css/style.css">
<link rel="stylesheet" href="<?php echo base_url();?>new_assets/css/notification.css">

<style>
     .table-aktifitas{
        width:100%;
     }
    .table-aktifitas th{
        padding:10px;
        border:1px solid #EEE;
        font-size:14px;
        text-align: center;
    }

    .table-aktifitas td{
        padding:10px;
        border:1px solid #EEE;
        font-size:14px;
        text-align: center;
    }
    #infoadd{
        display: none;
    }
</style>

</head>


<body class="">
	<!-- [ Pre-loader ] start -->
	<div class="loader-bg">
		<div class="loader-track">
			<div class="loader-fill"></div>
		</div>
	</div>

	<!-- [ Pre-loader ] End -->
	<!-- [ navigation menu ] start -->
	
    <?php $this->load->view('layout/nav_menu');?>
	<!-- [ Header ] start -->
	<?php $this->load->view('layout/header_topbar');?>

    <?php $msg = $this->session->flashdata('msg_delete');?>

	<!-- [ Main Content ] start -->
	<div class="pcoded-main-container">
		<div class="pcoded-content">
			<!-- [ breadcrumb ] start -->
			<div class="page-header">
				<div class="page-block">
					<div class="row align-items-center">
						<div class="col-md-12">
							<div class="page-header-title">
								<h5 class="m-b-10">Dashboard Analytics</h5>
							</div>
							<ul class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
								<li class="breadcrumb-item"><a href="#!">Dashboard Analytics</a></li>
							</ul>

						</div>
					</div>
				</div>
			</div>
			

			<div class="row">

				<div class="col-xl-12 col-md-12">
    
              
                    <div class="card">
						<div class="card-body">
							<div class="row align-items-center">
								<div class="col-12">
									<h5 class="text-secondary">DATA LIST AKTITFAS SAYA</h5>
									
                                    <hr>
                                    <?php
                            
                                        if($msg != ''){
                                            echo '<div class="alert alert-success"><strong>Success!!</strong> Data aktifitas berhasil dihapus</div>';
                                        }
                                    ?>

                                    <button type="button" class="btn  btn-primary float-right" data-toggle="modal" data-target="#exampleModalLive">Tambah Aktifitas</button>
                                    <div class="clearfix"></div>
                                    <br>
                                    <div id="exampleModalLive" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalLiveLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-xl" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLiveLabel">Tambah Aktifitas</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                </div>
                                                <div class="modal-body">
                                                   
                                                <input type="hidden" name="id_aktifitas" id="id_aktifitas" value="">
                                                <input type="text" class="form-control form-control-sm" id="nama_aktifitas" autocomplete="off" placeholder="ketik nama kegiatan kemudian tekan enter">
                                                 (Tekan tombol enter untuk melakukan pencarian)
                                                <br><br>
                                                 <div id="infoadd" class="alert alert-success"></div>
                                                
                                                    <div id="list_aktifitas" style="max-height:500px; overflow:scroll">
                                                     <span class="loader2" style="display:none"> <i class="fa fa-spinner fa-spin fa-2x fa-fw"></i> </span>
                                                    </div>
                                                    
                                                
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn  btn-secondary" data-dismiss="modal">Close</button>
                                                    <button type="button" class="btn  btn-primary">Save changes</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <table class="table table-bordered table-sm text-center" id="dataTable">
                                          <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Nama Kegiatan</th>
                                                        <th>Waktu Efektif</th>
                                                        <th>Hapus</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <?php

                                                # print_array($list_aktifitas);
                                           

                                                    for ($i = 0; $i < count($list_aktifitas); $i++) {
                                                        # code...
                                                        $id  = $list_aktifitas[$i]->id;
                                                        $id_aktifitas         = $list_aktifitas[$i]->id_aktifitas;
                                                        $nama_kegiatan       = $list_aktifitas[$i]->nama_kegiatan;
                                                        $waktu       = $list_aktifitas[$i]->waktu;
                                                     

                                                        echo '
                                                            <tr>
                                                                <td style="text-align:center">' . ($i + 1) . '</td>
                                                                <td align="left">'.$nama_kegiatan.'</td>
                                                                <td align="center">'.$waktu.'</td>
                                                                
                                                                <td align="center">
                                                                    <a href="'.base_url().'profile/delete_myaktifitas/'.$id.'"  class="btn btn-sm btn-table btn-danger">
                                                                        Hapus
                                                                    </a>
                                                                </td>

                                                            </tr>';
                                                    }
                                                    ?>

                                                </tbody>
                                            </table>
                                   
                                   

								</div>
								
							</div>
						</div>
					</div>
				</div>

                
              
				<!-- Latest Customers end -->
			</div>
			<!-- [ Main Content ] end -->
		</div>
	</div>


	</div>


	<!-- Warning Section Ends -->

	<!-- Required Js -->
	<script src="<?php echo base_url();?>new_assets/js/user_js/vendor-all.min.js"></script>
	<script src="<?php echo base_url();?>new_assets/js/user_js/plugins/bootstrap.min.js"></script>
	<script src="<?php echo base_url();?>new_assets/js/user_js/pcoded.js"></script>
       <!-- notification js -->
    <script type="text/javascript" src="<?php echo base_url();?>new_assets/js/bootstrap-growl.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url();?>new_assets/js/notification.js"></script>

        <script>
                $(document).ready(function(){
                    $("#nama_aktifitas").change(function() {
                        

                        $(".loader2").show();


                        var keyword = $(this).val();


                        if (keyword == '') {
                            $("#list-aktifitas").hide();
                        } else {
                                $("#list-aktifitas").show();

                                        $.ajax({
                                            type: "POST",
                                            dataType: "html",
                                            url: "<?php echo MAIN_URL; ?>profile/search_all_aktifitas",
                                            data: "keyword=" + keyword,
                                            success: function(msg) {

                                                        $('#list_aktifitas').html(msg);
                                                        //$('#add_details')[0].reset();
                                            }
                                        });

                              }

                        });


                });

        </script>
</body>

</html>
