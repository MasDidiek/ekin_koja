<!DOCTYPE html>
<html>
<head>
	<?php $this->load->view('ekin/master/meta');?>
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
	<style>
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
</head>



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
					 url: "<?php echo EKIN;?>dashboard/create_session_validator",
					 data:"id_val="+id_val,
					 success: function(msg){
						  location.href = "<?php echo base_url();?>dashboard/index"; 
											  
					 }
				  });  
		    });
			
			
		 });
  	    
	            
 
 </script>



<?php  $err= $this->uri->segment(3);?>
<body class="theme-cyan">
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
    <div class="overlay"></div>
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
	$id_validator_session	= $this->session->userdata('id_validator_session');
	
			$tahun = $this->session->userdata('periode_tahun');
			$bulan = $this->session->userdata('periode_bulan');
			if($bulan=='')
			{
				// print_array($data_pegawai);
				$tahun = date('Y');
				$bulan = date('m');
			}
	 ?>
    <section class="content">
        <div class="container-fluid">
            <div class="block-header">
                <h2>DASHBOARD</h2>
            </div>
            <!-- Widgets -->
               <div class="row">
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <div class="info-box bg-pink hover-zoom-effect">
                        <div class="icon">
                            <i class="material-icons">swap_vertical_circle</i>
                        </div>
                        <div class="content">
                            <div class="text">New Activity</div>
                            <div class="number">15</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <div class="info-box bg-green hover-zoom-effect">
                        <div class="icon">
                            <i class="material-icons">assignment_turned_in</i>
                        </div>
                        <div class="content">
                            <div class="text">Total Serapan</div>
                            <div class="number">92%</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <div class="info-box bg-light-blue hover-zoom-effect">
                        <div class="icon">
                            <i class="material-icons">supervisor_account</i>
                        </div>
                        <div class="content">
                            <div class="text">Total Pegawai</div>
                            <div class="number"><?php echo count($data_pegawai);?></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <div class="info-box bg-cyan hover-zoom-effect">
                        <div class="icon">
                            <i class="material-icons">gps_fixed</i>
                        </div>
                        <div class="content">
                            <div class="text">Puskesmas</div>
                            <div class="number">PKC CILINCING</div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- #END# Widgets -->
            <div class="row clearfix">
                <!-- Task Info -->
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                    <div class="card">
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
                                      <li style="float:right" class="aktif2"><a href="#about"><?php echo $tahun;?></a></li>
                                    </ul>
                            </div>
                        </div>
                        
                        
                       
                        <div class="body">
                        
                         <div class="float_loader">
                             <img src="<?php echo base_url();?>assets/images/giphy.gif" width="100">
                         </div>
                        <?php
						
						$table = 'validator a LEFT JOIN mst_pegawai b ON a.id_pegawai = b.id_pegawai';
						$dataVerifikator = $this->Ekin_model->select_in($table, "a.id_pegawai, nama, usergroup", "WHERE usergroup <> 0 ORDER BY usergroup");
						
						//print_array($dataVerifikator);
						//print_array($this->session->userdata);
						
						$usergroup = $this->session->userdata('usergroup');
						if($usergroup ==1 || $usergroup ==2)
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
                                <table class="table table-hover dashboard-task-infos">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Nama</th>
											<th>Photo</th>
                                            <th>Nilai Aktifitas</th>
                                            <th>Aktifitas (bobot 70%) </th>
                                            <th>Perilaku (bobot 10%)</th>
                                            <th>Serapan (bobot 10%)</th>
                                            <th>Total Persen</th>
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
											$photo = $data_pegawai[$i]->photo;
											if ($photo <> '')
											{
											$image = '<img src="'.base_url().'uploads/photo/'.$photo.'" width="50">';
											}else{
											$image = '<img src="'.base_url().'uploads/photo/dummy.jpg" width="50">';
											}
											$getNilaiAkt = $this->Ekin_model->getNilaiAktifitas($bulan, $tahun, $id_pegawai);
                                        ?>
                                        <tr>
                                           <td style="text-align:center"><?php echo ($i+1);?></td>
                                            <td>
                                            	<?php echo $image;?>
                                            </td>
                                            <td>
                                           			 <a href="<?php echo EKIN;?>Master/list_bawahan/<?php echo $id_pegawai.'/'.url_title($nama);?>">
                                           			<?php echo $nama ;?>
                                            		</a> <br>
                                           		    <?php echo $nip;?>
                                            </td>
                                            <td style="text-align:center"><?php echo $getNilaiAkt;?></td>
                                            <td style="text-align:center">0</td>
                                            <td style="text-align:center">0</td>
                                            <td style="text-align:center">0</td>
                                            <td style="text-align:center">0</td>
                                        </tr>
                                       <?php } ?>
                                    </tbody>
                                </table>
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
