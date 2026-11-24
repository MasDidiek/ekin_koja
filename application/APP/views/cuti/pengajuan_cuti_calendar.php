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
   input[type="text"]
   {
	   padding:2px;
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
        
         <div class="logout-button"><strong><?php echo $nama;?></strong>  &nbsp; |
            &nbsp;  <a href="<?php echo  base_url();?>login/logout" class="logout-a"> <i class="fa fa-power-off"></i> &nbsp; Logout</a></div>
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
                         <div id="result_ajax"> 
                          
                            
                                          
                                          <?php
                                            //print_array($validator);
                                            for($v=0; $v < count($validator); $v++)
                                            {
                                                
                                                $id_pegawai = $validator[$v]->id_pegawai;
                                                $keterangan = $validator[$v]->keterangan;
                                                $id_puskesmas = $validator[$v]->id_puskesmas;
                                                
                                                $nama_validator = $this->master_model->getNamaPegawai($id_pegawai);
                                                $nama_puskesmas = $this->master_model->getNamaPuskesmas($id_puskesmas);
                                                
                                                $cuti = $this->master_model->getDataCuti($id_pegawai);
                                                
                                                echo '<p style="background:#EEE">'.$nama_validator.' - <small>'.$keterangan.'</small> </p>';
                                                
                                          ?>
                                           <div style=" margin:20px 0 50px 0"> 
                                                   <table>
                                                       <tr>
                                                             <th>Nama</th>
                                                             <?php 
                                                              for($a=0; $a < 31; $a++)
                                                                    {
                                                                        $d = $a+1;
                                                                        echo '<th>'.$d.'</th>';
                                                                    }			
                                                                ?>
                                                             
                                                       </tr>
                                                   
                                                          <?php
                                                    
                                                
                                                                for($m=0; $m < count($cuti); $m++)
                                                                {
                                                                    $nama       = $cuti[$m]->nama;
                                                                    $tgl_dari   = $cuti[$m]->tgl_dari;
                                                                    $tgl_sampai = $cuti[$m]->tgl_sampai;													
                                                                    $date_from  = date('d', strtotime($tgl_dari));
                                                                    $date_to    = date('d', strtotime($tgl_sampai));
                                                                    $on_cuti    = false;
                                                                    echo '
                                                                     <tr>
                                                                         <td style="text-align:left">'.$nama.'</td>';
                                                                         
                                                                           for($c=1; $c < 32; $c++)
                                                                            {
                                                                                if($c >= $date_from ){$on_cuti = true;}
                                                                                if($c > $date_to){	$on_cuti = false;}
                                                                                if($on_cuti==true ){
                                                                                    echo '<td style="background:#E59495">'.$c.'</td>';
                                                                                }else{
                                                                                    echo '<td></td>';
                                                                                }	
                                                                            } 
                                                                      echo' </tr>';
                                                                }
                                              				?>
													 
                                                 </table>
                                                 </div>    
                                       <?php } ?>
                                 	
           				</div>
 			 </div><!--maincontent-->
             
  <p>&nbsp;</p>
  
 
</div>

</body>
</html>
