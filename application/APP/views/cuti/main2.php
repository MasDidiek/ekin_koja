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
         
      				<form method="post" name="search" action="<?php echo EKIN;?>cuti/change_date">
    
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
                          
                          <?php
				
						for($b=0; $b < count($validator); $b++)
						{
							$id_validator = $validator[$b]->id_pegawai;
							$nama    = $validator[$b]->nama;
							
																			
							echo ' <a href="'.base_url().'cuti/index/'.$id_validator.'" class="link-puskesmas">'.$nama .'</a>';
						}
					
					
					
					$id_user_validator = $this->uri->segment(3);	
					if($id_user_validator=='')
					{
						$id_user_validator = 0;
					}
						
				?>
                         <div id="result_ajax"> 
                          <form method="post" name="update" action="<?php echo base_url();?>cuti/update_cuti/<?php echo $id_user_validator;?>">
                            <p>
                              <button type="submit" name="update" class="update-data-cuti">Update Data</button>
                            </p>
                                   <table>
                                       <tr>
                                        <th>No</th>
                                        <th>NIP</th>
                                        <th>Nama</th>
                                        
                                        <th>Sisa Cuti</th>
                                        <th>Cuti Tahunan</th>
                                        <th>Cuti Alasan Penting</th>
                                        <th>Cuti Bersama</th>
                                        <th>Total</th>
                                       
                                       </tr>
                                       
                                       <?php
                                      // print_array($data_pegawai);
                                         for($a=0; $a < count($data_pegawai); $a++)
                                         {
                                             
                                             $nama = $data_pegawai[$a]->nama;
                                             $nip = $data_pegawai[$a]->nip;
                                             $id_pegawai = $data_pegawai[$a]->id_pegawai;
                                             
                                             
                                             $cuti = $this->master_model->getMasterCutiPegawai($id_pegawai);
                                             if(!empty($cuti))
                                             {
                                                 $sisa_cuti = $cuti[0]->sisa_cuti;
                                                 $cuti_tah = $cuti[0]->cuti_tahunan;
                                                 $cuti_bersama = $cuti[0]->cuti_bersama;
                                                 $cap = $cuti[0]->cap;
                                                 $total = $cuti[0]->total;							 
                                             }else{
                                                 
                                                  $sisa_cuti = '-';
                                                  $cuti_tah = '-';
                                                  $cuti_bersama = '-';
                                                  $cap = '-';
                                                  $total = '-';
                                             }
                                             
                                             
                                             echo '
                                                    <tr>
                                                      <input type="hidden" name="id_pegawai[]" value="'.$id_pegawai.'">
                                                            
                                                            <td>'.($a+1).'</td>
                                                            <td>'.$nip.'</td>
                                                            <td style="text-align:left">'.$nama.'</td>
                                                            
                                                            <td><input type="text" style="width:50px; text-align:center;" name="sisa_cuti[]" value="'.$sisa_cuti.'"></td>
                                                            <td><input type="text" style="width:50px; text-align:center;" name="cuti_tah[]" value="'.$cuti_tah.'"></td>
                                                            <td><input type="text" style="width:50px; text-align:center;" name="cap[]" value="'.$cap.'"></td>
                                                            <td><input type="text" style="width:50px; text-align:center;" name="cuti_bersama[]" value="'.$cuti_bersama.'"></td>
                                                            <td>'.$total.'</td>
                                                       
                                                    
                                                    </tr>
                                             
                                             ';
                                         }
                                       ?>
                                   
                                 </table>
                                 
                                 </form>
           				</div>
 			 </div><!--maincontent-->
             
  <p>&nbsp;</p>
  
 
</div>

</body>
</html>
