<!DOCTYPE html>
<html>

<head>
	<?php $this->load->view('ekin/master/meta');?>
     <link href="<?php echo ASSET;?>plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css" rel="stylesheet">
</head>
<?php  $id_kat = $this->uri->segment(3);?>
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
                            <h2>DAFTAR PERTANYAAN</h2>
                           
                            
                        </div>
                                        
                        <div class="body">
                           
                                                
                                  <div style="width:100%; height:50px; padding:5px; background:#FFF;">
                                      <button type="button" class="btn btn-info waves-effect pull-right" data-toggle="modal" data-target="#mdModal">Tambah Pertanyaan</button>
                                            
                                  </div> 
                                  
					                    <div class="table-responsive">
                                                <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                                     <thead>
                                                        <tr>
                                                            <th style="text-align:center">No.</th>
                                                            <th>Jenis Pertanyaan </th> 
                                                            <th>Pertanyaan </th>              
                                                            <th  style="text-align:center">Action</th>	
                                                        </tr>
                                                    </thead>
                                                    <tbody class="get_customer">
                                                       <?php
                                                                for ($i=0; $i < count($datalist); $i++) 
                                                                {
                                                                    # code...
                                                                    $id =	$datalist[$i]->id;
                                                                    $jns_item =	$datalist[$i]->jns_item;
                                                                    $nama =	$datalist[$i]->pertanyaan;
                                                                    
                                                                    if($jns_item==1)
                                                                    {
                                                                        $jns = '(+) Skor 1 menunjukkan nilai yang paling rendah';
                                                                    }else{
                                                                        $jns = '(-) Skor 1 menunjukkan nilai yang paling tinggi';
                                                                    }
                                                
                                                                    
                                                                  echo '
                                                                          <tr>
                                                                            <td style="text-align:center">'.($i+1).'</td>
                                                                            <td>'.$jns.'</td>  
                                                                            <td>'.$nama.'</td>            
                                                                            <td  style="text-align:center">
                                                                                <a href="#" class="btn btn-success btn-xs">Edit</a>
                                                                            </td>	
                                                                        </tr>
                                                                    ';
                                                                }
                                            
                                                              ?>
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
                            <h4 class="modal-title" id="defaultModalLabel">Tambah Data Jabatan</h4>
                        </div>
                        <div class="modal-body">
                        <form method="post" name="pertanyaan" action="<?php echo EKIN;?>pertanyaan/insert_process/<?=$id_kat;?>">
                              
                              <p>
                                                      
                           			 <div class="form-group">
                                        <label>Jenis Item Pertanyaan</label>
                                        <div class="form-line">                                   
                                              <select name="jns"  class="form-control">
                                                    <option value="1" selected>(+) Skor 1 menunjukkan nilai yang paling rendah</option>
                                                    <option value="2">(-) Skor 1 menunjukkan nilai yang paling tinggi</option>
                                                </select>
                                    
                                       </div>
                                    </div>
                                    
                            
                                    <div class="form-group">
                                        <label>Pertanyaan</label>
                                        <div class="form-line">                                   
                                          <textarea name="pertanyaan" placeholder="tulis pertanyaan" class="form-control"></textarea>
                                    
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
