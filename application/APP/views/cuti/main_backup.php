<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>e-kinerja | Puskesmas Kecamatan Cilincing</title>
<link href="<?php echo base_url();?>assets/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/css/master.css"rel="stylesheet">
<script src="<?php echo base_url();?>assets/js/jquery.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url();?>assets/css/monthly.css">
<script type="text/javascript" src="<?php echo base_url();?>assets/js/jquery.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>assets/js/monthly.js"></script>

        
        
   <style>
 #mycalendar {
	width:40%;

	max-width: 80em;
	border: 1px solid #666;
}


 .alert-confirm
 {
	 background:#FFF;
	 height:250px;
	 width:400px;
	 top:0;
	 position: absolute;
	 left:40%;
	 z-index:999;
 }
 .title-info
 {
	 background:#0F79C5;
	 color:#FFF;
	 padding:8px 5px;
	 text-align:center;
 }
 .footer-bottom
 {
	 padding-left:20px;
 }
 
 .content-detail
 {
	 
	 background:#FFF;
	 height:550px;
	 width:1000px;
	 top:10%;
	 position: absolute;
	 left:20%;
	 z-index:999;
	 padding:20px;
	 text-align:left;
	 
 }
 .calendar-date
 {
	 width:50px;
	 padding:10px;
	 height:40px;
	 float:left;
	 border:1px solid #CCC;
 }
 
 .dropdown {
  position: relative;
  display: inline-block;
}

.dropdown span
{
	cursor:pointer;
	background:#EDEDED;
	padding:5px;
}
.dropdown span:hover
{
	background:#C0C0C0;
}
.dropdown-content {
  display: none;
  position: absolute;
  background:#FFFFFF;
  min-width: 160px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  padding: 12px 5px;
  z-index: 1;
  text-align:left;
  right:10px;
}

.dropdown:hover .dropdown-content {
  display: block;
}

.btn-dropdown
{
	border:none;
	background:#FFF;
	color:#646464;
	font-size:14px;
	width:90%;
	padding:5px;
	text-align:left;
	border-bottom:1px solid #EEE;
	  display: inline-block;
	  cursor:pointer;
}
.btn-dropdown:hover
{
	background:#F8F8F8;
}
</style>

</head>
<body>


<div class="sidebar">
	
    <div class="logo">eKinerja</div>
            
            <?php
				  //print_array($this->session->userdata);
				  $nip = $this->session->userdata('nip');
				  $nama = $this->session->userdata('nama');
				  $usergroup = $this->session->userdata('usergroup');
				  $id_user = $this->session->userdata('id_user');
				  $link = $this->uri->segment(1);
				  $funct = $this->uri->segment(2);
					
					$profilePegawai    = $this->Ekin_model->getEditPegawai($id_user);
					$photo 			 = $profilePegawai[0]->photo;
					$nama_jabatan 	  = $profilePegawai[0]->nama_jabatan;
					
					// $fileImageName 	= './uploads/photo/'.$photo;
					if ($photo <> '')
					{
						$image = $photo;
					}else{
						$image = 'dummy.jpg';
					}
					
				?>
                
       
		<?php $this->load->view('master/sidemenu');?>
  <!--<a class="active" href="#home">Home</a>-->
 
</div>

<div class="content">


    <div class="header-content">
  		Ekinerja Puskesmas Kecamatan Cilincing
  	
     <div class="logout-button"><strong><?php echo $nama;?></strong>  &nbsp; |   &nbsp;  <a href="<?php echo  base_url();?>login/logout" class="logout-a"> <i class="fa fa-power-off"></i> &nbsp; Logout</a></div>
  </div><!--header-content-->
  
  
  <div class="maincontent">
 
  <h3>Cuti Pegawai </h3>
  <hr style="background:#DDD; border:none; height:1px">
 <?php
 
 $tahun = $this->session->userdata('periode_tahun');
		  $bulan = $this->session->userdata('periode_bulan');
		  $id_validator_session	= $this->session->userdata('id_validator_session');
		  $usergroup = $this->session->userdata('usergroup');
		  
		  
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
		  //print_array($dataCuti);
		
 ?>
  	
        <strong style="font-size:12px"> Filter : </strong>
         
      		<form method="post" name="search" action="<?php echo EKIN;?>penilaian/change_date">
    
                            <select name="periode_bulan" class="form-control" style="width:120px; float:left; margin:0 10px 0 0">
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
                            <select name="periode_tahun" class="form-control" style="width:90px; float:left;  margin-right:5px">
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
                          <br>
                     

     	<!-- <div class="monthly" id="mycalendar"></div>-->
       	<br>  <br>
       
          <table>
            <!-- <tr>
               <td>Nama</td>
              <?php
			   /* for($a=0; $a < 30; $a++)
				{
					$b = $a+1;
					echo '<td style="text-align:center">'.$b.'</td>';
				}*/
			  ?>
               
             </tr>
             -->
          
              <?php
			  /* for ($a=0; $a < count($dataCuti) ; $a++) { 
					
					$nama      	 = $dataCuti[$a]->nama;
					$tgl_dari    = $dataCuti[$a]->tgl_dari;
					$tgl_sampai  = $dataCuti[$a]->tgl_sampai;
					
					$dateSet 	 = date('d', strtotime($tgl_dari));
					$dateSet2 =  date('d', strtotime($tgl_sampai));
					
					
					if($dateSet < 10)
					{
						$dateSet = substr($dateSet, -1); 
					}
					
					
					
					
					
					
					echo '<tr>
							   <td>'.$nama.'</td>';
							   
							   $day = $dateSet;
							   
							   for($c=1; $c < 31; $c++)
								{
									
		
									if($day == $c )
									{
										$BG = '0';
									}else{
										$BG = '-';
									}
									
									
									echo '<td>'.$day.'</td>';
									
									$day = $day+1;
								}
							   
							  
							   
						echo'  </tr>';
				}*/
			  ?>
               
             
            
          </table>
            <div class="bg-modal">
            
            	  <div class="content-detail">
                 		 	
               	  </div>
             
                  <div class="alert-confirm">
                        <div class="title-info">Konfirmasi Pengajuan Cuti</div>
                     	
                        
                     	<form method="post" action="<?php echo base_url();?>cuti/konfirmasi_cuti" id="submit_konfirmasi">
                             <div style="padding:10px; background:#FFF; height:150px;">   
                                <h5>Konfirmasi Tolak pengajuan cuti pegawai</h5>
         
                                <input type="hidden" name="id_cuti" id="id_cuti_get" value="">
                          
                                <textarea name="alasan_tolak" class="form-control" id="alasan_tolak" placeholder="alasan ditolak" style="width:90%;"></textarea>
                                
                            </div>
                            
                            <div class="footer-bottom">
                                    <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
                                    <button type="button" name="batal" class="btn btn-danger batal">Batal</button>
                                    <span class="info-ajax"></span>
                            </div>
                       </form>     
                 </div>
                
            </div><!--modal-->

   
  						<div id="result_ajax">
                                  <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                    <thead>
                                      <tr>
                                        
                                        <th style="text-align:center">No.</th>
                                        <th style="text-align:center">Tanggal Pengajuan</th>
                                        <th>Nama</th>
                                        <th style="text-align:center">Tanggal Cuti</th>
                                        <th style="text-align:center">Alasan Cuti </th>
                                        <th style="text-align:center">Pengganti </th>
                                        <th style="text-align:center">Status </th>
                                        <th style="text-align:center" width="50">Action </th>
                                
                                       
                                    </tr>
                            </thead>
                           
                            <tbody>
                                 <?php
                
                                          for ($a=0; $a < count($dataCuti) ; $a++) { 
                                              # code...
                                       			$id      = $dataCuti[$a]->id;
                                                $id_pegawai      = $dataCuti[$a]->id_pegawai;
                                                $tgl      		 = $dataCuti[$a]->tgl;
												$nama      		 = $dataCuti[$a]->nama;
                                                $tgl_dari      		 = $dataCuti[$a]->tgl_dari;
                                                $tgl_sampai       = $dataCuti[$a]->tgl_sampai;
												$alamat_cuti       = $dataCuti[$a]->alamat_cuti;
												$no_tlp       = $dataCuti[$a]->no_tlp;
												$hari_cuti        = $dataCuti[$a]->hari_cuti ;
												$alasan        = $dataCuti[$a]->alasan_cuti ;
												$jns_cuti      = $dataCuti[$a]->jns_cuti ;
												$status        = $dataCuti[$a]->status ;
												$id_pengganti      = $dataCuti[$a]->id_pengganti;
												$check_pengganti        = $dataCuti[$a]->check_pengganti ;
												$check_ktu        = $dataCuti[$a]->check_ktu ;
												
                                               if($jns_cuti ==1)
                                               {
                                                   $cuti = 'Sisa Cuti';
                                                   
                                               }else if($jns_cuti ==2){
                                                    $cuti = 'Cuti Tahunan';
                                                   
                                               }else{
                                                   $cuti = 'Cuti Bersama';
                                               }
											   
											 
                                                
                                            	$detPengganti = $this->master_model->getDetPegawai($id_pengganti);
												$namaPengg    = $detPengganti[0]->nama;
												
												if($hari_cuti==1)
												{
													$tgl_Cuti   = '<small><strong>'.format_view($tgl_dari).'</strong></small>';
												}else{
													$tgl_Cuti   = '<small>Dari : <strong>'.format_view($tgl_dari).'</strong> <br> Sampai : <strong>'.format_view($tgl_sampai).'</strong></small>';
												}
												
												
												if($status==0)
												{
													$flag = '<div class="label label-warning" style="width:50px; text-align:center;" >Pending</div>';
												}elseif($status==1){
													$flag = '<div class="label label-success"  style="width:50px; text-align:center;">Disetujui</div>';
												}elseif($status==2){
													$flag = '<div class="label label-danger"  style="width:50px; text-align:center;">Ditolak</div>';
												}else{
													$flag = '<div class="label label-danger"  style="width:50px; text-align:center;">Batal</div>';
												}
												
                                        ?>
                                        
                                        <tr>
                                            
                                            <td style="text-align:center"><?php echo ($a+1);?></td>
                                           
                                            <td style="text-align:center"> <?php echo format_view($tgl);?></td>
                                            <td> <?php echo $nama ;?> </td>
                                            <td style="text-align:left"><?php echo $tgl_Cuti;?> &nbsp;(<?php echo $hari_cuti;?> hari) </td>   
                                            <td style="text-align:left"><?php echo $alasan;?></td>
                                     	    <td style="text-align:left"><?php echo $namaPengg;?></td>
                                            <td style="text-align:center"><?php echo $flag;?></td>
                                            <td style="text-align:center">
                                            		<div class="dropdown">
                                                      <span>Action</span>
                                                      <div class="dropdown-content">
                                                        <a href="<?php echo base_url();?>cuti/terima_pengajuan_cuti/<?php echo $id;?>" onClick="return confirm('setujui pengajuan cuti?');" class="btn-dropdown">Setujui</a><br>
                                                        <button type="button" value="<?php echo $id;?>" class="btn-dropdown  btn-tolak">Tolak</button>	<br>							
                                                        <button type="button" value="<?php echo $id;?>" class="btn-dropdown ">Lihat Detail</button><br>
                                                         <a href="<?php echo base_url();?>cuti/cancel_cuti/<?php echo $id;?>" onClick="return confirm('batalkan pengajuan cuti?');" class="btn-dropdown" style="background:#CF2E31; color:#FFF;">Batal</a><br>
                                                      </div>
                                                    </div> 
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
             
             <p>&nbsp;</p>
  
 
</div>

<script>
  $(document).ready(function(e) {
//id_cuti = 0;
 

     $(".btn-tolak").click(function() {
		 var id_cuti = $(this).val();
		
		 $(".content-detail").hide();
		 $(".bg-modal").show();
		 $(".alert-confirm").show();
         $(".alert-confirm").animate({top: '200px'});
		 $("#id_cuti_get").val(id_cuti);
		 
    });
	
	
	
	$(".konfirmasi").click(function() {
    	  
		 if(status == 1)
		 {
			 $("#alasan_tolak").hide();
		 }else{
			 $("#alasan_tolak").show();
		 }
		 
		
    });
	
	
     $(".btn-info").click(function() {
		 var id_cuti = $(this).val();
		 $(".bg-modal").show();
		 $(".alert-confirm").hide();
		 $(".content-detail").show();
		 
		 
		 $.ajax({
				
				dataType:"html",
				url:"<?php echo base_url();?>cuti/getDetCuti",
				data:"id_cuti="+id_cuti,
				success:function(msg){
				  $(".content-detail").html(msg);
				}
				
			});
			
		

    });
	
	  $(".batal").click(function() {
		
         $(".alert-confirm").animate({bottom: '200px'});
		  $(".bg-modal").hide(100);
    });
	
	
	

	
});
</script>

<?php
  
   $listCutiJson = '';             
  for ($a=0; $a < count($dataCuti) ; $a++) { 
	  # code...

		$nama      		 = $dataCuti[$a]->nama;
		$tgl_dari      		 = $dataCuti[$a]->tgl_dari;
		$tgl_sampai       = $dataCuti[$a]->tgl_sampai;
		$alasan        = $dataCuti[$a]->alasan_cuti ;
		$color        = $dataCuti[$a]->color ;
		
		$listCutiJson .= '     
				{
				"id": 1,
				"name": "'.$alasan.' ('.$nama .') '.$tgl_dari.' s/d '.$tgl_sampai.'",
				"startdate": "'.$tgl_dari.'",
				"enddate": "'.$tgl_sampai.'",
				"starttime": "01:00",
				"endtime": "23:00",
				"color": "'.$color.'",
				"url": ""
				},
		';
		
  }
  

												
?>
<script type="text/javascript">
		
			var sampleEvents = {
			"monthly": [
					<?php echo $listCutiJson;?>
				]
			};
		
			$(window).load( function() {
				$("#mycalendar").monthly({
					mode: "event",
					dataType: "json",
					events: sampleEvents
				});
			});
		</script>

</body>
</html>
