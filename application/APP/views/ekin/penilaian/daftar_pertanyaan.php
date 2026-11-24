<!DOCTYPE html>
<html lang="en">
	<head>
		
     <?php $this->load->view('ekin/master/meta');?>
     
    <link href="//netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css" rel="stylesheet">
    <link href="<?php echo EKIN_ASSETS;?>vendors/form-helpers/css/bootstrap-formhelpers.min.css" rel="stylesheet">
    <link href="<?php echo EKIN_ASSETS;?>vendors/select/bootstrap-select.min.css" rel="stylesheet">
    <link href="<?php echo EKIN_ASSETS;?>vendors/tags/css/bootstrap-tags.css" rel="stylesheet">
  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
  <link rel="stylesheet" href="<?php echo base_url();?>assets/css/fullcalendar.min.css" />
  
  <style>
    .list-pertanyaan
	{

		background:#F8F8F8;
		padding:10px 20px;
		margin-bottom:5px;
		margin-left:-30px;
		font-size:14px;
	}
	.ques
	{
		list-style:decimal;
		
	}
	
.container {
    display:inline-block;
    position: relative;
    padding-left: 25px;
    margin-bottom: 12px;
    cursor: pointer;
    font-size: 14px;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
	background:#FFF;
	width:70px;
	height:30px;
}
	
/* Hide the browser's default radio button */
.container input {
    position: absolute;
    opacity: 0;
    cursor: pointer;
}

/* Create a custom radio button */
.checkmark {
    position: absolute;
    top: 0;
    left: 0;
    height: 20px;
    width: 20px;
    background-color: #FFF;
    border-radius: 50%;
	border:1px solid #999;
}

/* On mouse-over, add a grey background color */
.container:hover input ~ .checkmark {
    background-color: #ccc;
}

/* When the radio button is checked, add a blue background */
.container input:checked ~ .checkmark {
    background-color: #FFF;
}

/* Create the indicator (the dot/circle - hidden when not checked) */
.checkmark:after {
    content: "";
    position: absolute;
    display: none;
}

/* Show the indicator (dot/circle) when checked */
.container input:checked ~ .checkmark:after {
    display: block;
}

/* Style the indicator (dot/circle) */
.container .checkmark:after {
 	top: 2px;
	left: 2px;
	width: 14px;
	height: 14px;
	border-radius: 50%;
	background:#18a689;
}
  </style>

    <link href="<?php echo EKIN_ASSETS;?>css/forms.css" rel="stylesheet">
	</head>
		
	 <?php $this->load->view('ekin/master/header');?>
    <div class="page-content">
    	<div class="row">
		  <?php $this->load->view('ekin/master/left_menu');?>
          
          <?php
		   $id_pegawai 	= $this->uri->segment(4);
		   
			$tahun = $this->session->userdata('periode_tahun');
			$bulan = $this->session->userdata('periode_bulan');
			
			if($bulan=='')
			{
			
				$tahun = date('Y');
				$bulan = date('m');
			}


		    $date = $bulan.'-'.$tahun;
			
			
			$bln = str_replace("0", "", $bulan);
			$WHERE = "WHERE id_pegawai = $id_pegawai AND periode_bulan = $bln AND periode_tahun = $tahun";
			
			$getDataPenilaian = $this->Ekin_model->select_in('penilaian_perilaku', 'sum(poin) as total', $WHERE);
			$total = $getDataPenilaian[0]->total;
			
			
		  ?>
		  <div class="col-md-10">


	  			<div class="row">
	  				<div class="col-md-12">
                   
                    <div class="content-box-large">
                    	<div class="breadcrumb">
                         <a href="#">Dashboard</a> &raquo;   Penilaian Perilaku 
                        
                        </div>
                            
                            <h4><strong>  Penilaian Perilaku </strong></h4>
                          	
                          	 <h5>
                             <?php echo $detPegawai[0]->nama;?> [  <strong><?php echo $detPegawai[0]->nip;?> </strong>]
                             </h5>
                          
                             <div class="panel-body">
                                <div class="row">
                                    <div class="col-xs-12">
                                        <!-- PAGE CONTENT BEGINS -->
                                        <div class="row">
                                            	
                                              
                                              <div class="space"></div>
                                              <div class="alert alert-danger">
                                              	<strong>Petunjuk Pengisian : </strong><br>
                                                <p>Anda akan menghadapi pernyataan yang berkaitan dengan perilaku rekan/bawahan Anda.<br>
                                                Pilihlah skor angka yang paling menggambarkan perilaku 
                                                rekan/bawahan Anda dalam melaksanakan tugasnya.
                                               </p>
                                               <p>
                                                Skor dimulai dari angka 1 sampai dengan angka 10<br>
                                                (+) : Skor 1 menunjukkan nilai yang paling rendah. 
                                                Sedangkan skor 10 menunjukkan nilai yang paling tinggi.<br>
                                                (-) : Skor 1 menunjukkan nilai yang paling tinggi. 
                                                Sedangkan skor 10 menunjukkan nilai yang paling rendah. </p>
                                              
                                              </div>
                                              
                                              <a href="<?php echo EKIN;?>penilaian/index" class="btn btn-danger btn-sm">
                                              <i class="glyphicon glyphicon-arrow-left"></i>  Kembali</a>
                                          
                                               <h3>
                                                     
                                                         <div class="col-xs-4"><strong>Periode</strong> :
                                                            <?php echo getBulan($bulan);?> <?php echo $tahun;?>
                                                         </div>
                                                   
                                               </h3>
                                               <div class="cleaner"></div>
                                               <br>
                                               <div class="alert alert-warning" role="alert">
                                                  <h4 class="alert-heading"><strong>Hasil Penilaian Perilaku</strong></h4>
                                                  <p>
                                                    <?php
													  if($total=='')
													  {
														  echo '<strong>Belum ada pernilaian perilaku untuk bulan 
														  '.getBulan($bulan). ' &nbsp;'.$tahun.' !!!</strong>';
													  }else{
														  $hasil = ($total/250)*10;
														  
														  echo  '<br><h4>Total Poin : <strong> '.$total.'</strong></h4> 
														  <br><h4 style="color:#1ab394">Total Penilaian : <strong> '.$hasil.'</strong></h4> ';
													  }
													?>
                                                  </p>
                                               
                                                </div>
                                              
                                            <form method="post" action="<?php echo EKIN;?>penilaian/simpan_penilaian/<?php echo $id_pegawai;?>" name="penilaian">  
                                              <?php
											    //print_array($penilaian);
												
												$alert = array('info','success','warning','danger','info');
												
											    for($a=0; $a < count($datalist); $a++)
												{
													 $id_kat = $datalist[$a]->id;
													 
													 
													
													 $daftar = $this->Ekin_model->select_in("daftar_pertanyaan", "*", "WHERE id_kategori = $id_kat");
													 
													 
													echo '
													  <div class="alert alert-'.$alert[$a].'">
													      <strong>'.$datalist[$a]->nama.'</strong>
													  </div>
													  <ul> ';
													  
													  for($i=0; $i < count($daftar); $i++)
													  {
														
													 
														  $pertanyaan = $daftar[$i]->pertanyaan;
														  $id         = $daftar[$i]->id;
														  $jns_item   = $daftar[$i]->jns_item;
														  
														  $getJawaban  = $this->Ekin_model->getJawaban($id_pegawai, $id );
														  
														  if($jns_item==1)
														  {
															  $jns = '(+)';
														  }else{
															   $jns = '(-)';
														  }
														  
														  
														  echo '<div class="list-pertanyaan"> 
														  
														  <li class="ques"> Pertanyaan : '.$pertanyaan .' <br>
														     Jenis Item &nbsp; :  '. $jns .'
														   
														  </li>
														  </div>';
														  for($p=1; $p < 11; $p++)
														  {
															  if($getJawaban ==$p)
															  {
																  $selec = 'checked="checked"';
															  }else{
																  $selec = '';
															  }
															  echo ' 
															  <label class="container"> '.$p.'
																  <input type="radio" name="jawaban'.$id.'" '.$selec.' value="'.$p.'">
																  <span class="checkmark"></span>
																</label>';
														  }
														 
														 
													  }
													  
													  echo '</ul>';
												}
											  ?>
                                             <p>&nbsp; </p> 
                                              <button type="submit" name="simpan data" class="btn btn-success">Simpan</button>
											</form>
                                        </div>
									</div>
								</div>
                                
                   
								<!-- PAGE CONTENT ENDS -->
							</div><!-- /.col -->
						</div><!-- /.row -->
					</div><!-- /.page-content -->
				</div>
			</div><!-- /.main-content -->
</div>

		</div><!-- /.main-container -->

	</body>
</html>
