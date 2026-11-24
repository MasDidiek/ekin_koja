<!DOCTYPE html>
<html lang="en">
	<head>
     <?php $this->load->view('ekin/master/meta');?>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <!-- Bootstrap Material Datetime Picker Css -->
    <link href="<?php echo ASSET;?>plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet" />
		<link href="<?php echo EKIN_ASSETS;?>css/forms.css" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/clockpicker/dist/bootstrap-clockpicker.min.css">
		<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/clockpicker/assets/css/github.min.css">
    <link href="<?php echo ASSET;?>css/forms.css" rel="stylesheet">
	</head>
    <style>
	  table tr td
	  {
		  border:1px solid #CCC;
		  padding:5px;
		  font-size:12px;
	  }
	  
	    tr:nth-child(even) {
  		  background-color: #F8F8F8
		}
		.pagination
		{
			background:#FFF;
		}
		.pagination a
		{
			background:#00bcd4;
			margin:0 1px;
			padding:5px 8px;
			color:#FFF;
			font-size:12px;
		}
		
		.current
		{
			background:#E10F13 !important;
		}
		.loader
		{
			background:#F1FFEA;
			color:#2F7C13;
			float:right;
			padding:10px;
			display:none;
		}
		
	</style>
    
    

   
 <script>
   function open_loader()
   {
	   $(".btn-success").hide();
	 	$(".loader").show();
   }
 
 </script>
 
 
<body class="theme-cyan">
<?php
  $tgl_kegiatan = $tgl= $this->session->userdata('tgl_kegiatan');
 ?>
    <!-- Page Loader -->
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
    <?php 
	$this->load->view('ekin/master/navbar');
	$this->load->view('ekin/master/left_sidebar');
	
	 

	  $halaman =$this->uri->segment(3);
	  if($halaman=='')
	  {
		  $halaman = 0;
	  }
	  $date = date('d M Y', strtotime($tgl_kegiatan));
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
                                <h2>Data Pegawai </h2>
                           </div>
                            <div class="body">
                             <div class="panel-heading">
                                    <div class="panel-title">Edit Cuti Pegawai</div>
                                </div>
                                <div class="panel-body">
                                        <div class="row">
                                            <div class="col-xs-12">
                                                
                                           <form method="post" name="update_cuti" action="<?php echo EKIN;?>cuti/update_data_cuti/<?php echo $halaman;?>" enctype="multipart/form-data">
                                            <div class="loader">
                                            	Sedang menyimpan
                                                <img src="<?php echo EKIN;?>assets/images/giphy.gif" width="30">
                                            </div>
                                            
                                            <a href="<?php echo EKIN;?>cuti/index" class="btn btn-danger">Kembali</a>
                                              <button type="submit" class="btn btn-success pull-right" onClick="open_loader();">Simpan </button>
                                              <div class="cleaner"></div>
                                              <p>&nbsp;</p>
                                              
                     
                                              <div class="pagination">
                                                <?php echo $page;?>
                                              </div>
                                                
                                                <p>&nbsp;</p> 
                                                <table width="100%">
                                                    <thead>
                                                          <tr>
                                                                <th>No.</th>
                                                              
                                                                <th>Nama</th>
                                                                <th>Sisa Cuti</th>
                                                                <th>Cuti Tahunan</th>
                                                                <th>Cuti bersama </th>
                                                                <th>CAP </th>
                                                                <th>Total </th>
                                                             
                                                               
                                                         </tr>
                                                    </thead>
                                                   
                                                    <tbody>
                                                         <?php
                                        
                                                                  for ($a=0; $a < count($datalist) ; $a++) { 
                                                                      # code...
                                                               
                                                                        $id_pegawai      = $datalist[$a]->id_pegawai;
                                                                        $nama      = $datalist[$a]->nama;
                                                                        $nip      = $datalist[$a]->nip;
                                                                        
                                                                        $dataCuti= $this->Ekin_model->select_in('mst_cuti_pegawai', '*', "WHERE id_pegawai = $id_pegawai");
                                                                        
                                                                        if(!empty($dataCuti))
                                                                        {
                                                                            $sisa_cuti = $dataCuti[0]->sisa_cuti;
                                                                            $cuti_tahunan = $dataCuti[0]->cuti_tahunan;
                                                                            $cuti_bersama = $dataCuti[0]->cuti_bersama;
                                                                            $cap = $dataCuti[0]->cap;
                                                                        }else{
                                                                            $sisa_cuti =  0;
                                                                            $cuti_tahunan = 0;
                                                                            $cuti_bersama = 0;
                                                                            $cap = 0;
                                                                        }
                                                                        
                                                                        $jmlh = $sisa_cuti+$cuti_tahunan+$cuti_bersama+$cap;
                                                                   
                                                                    
                                                                ?>
                                                                
                                                                <tr>
                                                                    <td style="text-align:center"><?php echo ($a+1+$offset);?></td>
                                                                    <input type="hidden" name="id_pegawai[]" value="<?php echo $id_pegawai;?>">
                                                                   
                                                                    <td> <?php echo $nama ;?></td>
                                                                    <td><input type="text" name="sisa_cuti[]" value="<?php echo $sisa_cuti;?>" style="width:50px; text-align:center"></td>
                                                                    <td><input type="text" name="tahunan[]"  value="<?php echo $cuti_tahunan;?>" style="width:50px; text-align:center"></td>
                                                                    <td><input type="text" name="bersama[]"  value="<?php echo $cuti_bersama;?>" style="width:50px; text-align:center"></td>
                                                                    <td><input type="text" name="cap[]"  value="<?php echo $cap;?>" style="width:50px; text-align:center"></td>
                                                                    <td><?php echo $jmlh;?></td>
                                                           
                                                                </tr>
                                                               
                                                               <?php } ?> 
                                                    </tbody>
                                                </table>
                                                
                                                </form>
                                                    
                                             </div>
                                        </div>
                                  
                                </div>
                            </div>
                            </div><!-- /.main-content -->
                        <div class="cleaner"></div>
                        <p>&nbsp;</p>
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
