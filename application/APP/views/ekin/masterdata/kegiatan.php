<!DOCTYPE html>
<html>
<head>
	<?php $this->load->view('ekin/master/meta');?>
     <link href="<?php echo ASSET;?>plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css" rel="stylesheet">
</head>
<?php  $err= $this->uri->segment(3);?>
 <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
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
                            <h2>MASTER KEGIATAN</h2>
                        </div>
                        <div class="body">
                                  <div style="width:100%; height:50px; padding:5px; background:#FFF;">
                                      <button type="button" class="btn btn-info waves-effect pull-right" data-toggle="modal" data-target="#mdModal">Tambah kegiatan</button>
                                  </div>
					                    <div class="table-responsive">
                                                <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                                    <thead>
                                                          <tr>
                                                                <th style="text-align:center">No.</th>
                                                                <th>Nama</th>
                                                                <th style="text-align:center">Satuan</th>
                                                                <th style="text-align:center">Waktu (<small>Menit</small>)</th>
                                                                <th style="text-align:center">Edit</th>
                                                                <th style="text-align:center">Delete</th>
                                                         </tr>
                                                    </thead>
                                                    <tbody>
                                                         <?php
                                                                  for ($a=0; $a < count($datalist) ; $a++) {
                                                                      # code...
                                                                        $id      = $datalist[$a]->id;
                                                                        $nama      = $datalist[$a]->nama_kegiatan;
                                                                        $satuan      = $datalist[$a]->satuan;
                                                                        $waktu      = $datalist[$a]->waktu;
                                                                ?>
                                                                <tr>
                                                                    <td style="text-align:center"><?php echo ($a+1);?></td>
                                                                    <td> <?php echo $nama;?></td>
                                                                    <td style="text-align:center"><?php echo $satuan ;?></td>
                                                                    <td style="text-align:center"><?php echo $waktu ;?></td>
                                                                    <td style="text-align:center">
                                                                        <button type="button" class="btn btn-success btn-xs" onClick="getDataEdit(<?php echo $id;?>);"  data-toggle="modal" data-target="#mdModal">Edit</button>
                                                                    </td>
                                                                    <td style="text-align:center">
                                                                     	<a href="<?php echo EKIN;?>master/delete_kegiatan/<?php echo $id;?>" class="btn btn-danger btn-xs" onClick="return confirm('Hapus kegiatan ini?');">Delete</a>
                                                                    </td>
                                                                </tr>
                                                               <?php } ?>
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
            </div>
            </div>
        </div>
    </section>
     <!-- For Material Design Colors -->
            <div class="modal fade" id="mdModal" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="defaultModalLabel">Tambah Kegiatan</h4>
                        </div>
                        <div class="modal-body">
                          <form method="post" name="add_kegiatan" action="<?php echo EKIN;?>Master/insert_kegiatan">
                            
                              <p>
                                    <div class="form-group">
                                        <label>Nama Kegiatan</label>
                                        <div class="form-line">
                                            <input type="text" name="nama"  class="form-control" required id="nama_kegiatan">
                                       </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Satuan</label>
                                        <div class="form-line">
                                            <input type="text" name="satuan"  class="form-control" required id="satuan">
                                       </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Waktu (<small>menit</small>)</label>
                                         <div class="form-line">
                                        <input type="text" name="waktu" class="form-control" style="width:80px" value="0" id="waktu">
                                        </div>
                                    </div>
                              </p>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success waves-effect">SIMPAN</button>
                            <button type="button" class="btn  waves-effect" data-dismiss="modal">CLOSE</button>
                        </div>
                         </form>
                    </div>
                </div>
            </div>
<?php $this->load->view('ekin/master/footer');?>
 <script>
        function getDataEdit(id)
		{
			  $.ajax({
                     type: 'POST',
                     url: '<?php echo EKIN;?>master/editKegiatan',
                     data: "id="+id,
                     success: function(msg) {
                        $(".modal-content").html(msg);
                     }
                 })
                 return false;
		}
  </script>
</body>
</html>
