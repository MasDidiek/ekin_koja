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

   .text-green

   {

	   color:#279C38

   }

   

    .text-red

   {

	   color:#BB2E31;

   }

   .warning

   {

	   background:#E99B08;

   }

   .success

   {

	   background:#41A455;

   }

   .danger

   {

	   background:#E44141;

   }

   .grey

   {

	   background:#2A2727;

   }

   .text-grey

   {

	   color:#7E7E7E;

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

                    

                         <div id="result_ajax"> 

                          

                            	 <table>

                                          

                                       <tr>

                                             <th>No</th>

                                             <th>Tanggal</th>                       

                                             <th>Nama</th>

                                             <th colspan="2">Tanggal Cuti</th>

                                             <th>Lama Cuti</th>

                                             <th>Status</th>

                                             <th>Action</th>

                                             

                                                                                                          

                                       </tr>

                                         

                                             <div style=" margin:20px 0 50px 0"> 

                                                  

                                                  

                                           

                                                  <?php

                                            

                                        

                                                        for($m=0; $m < count($cuti); $m++)

                                                        {

                                                            $id       = $cuti[$m]->id;

                                                            $nama       = $cuti[$m]->nama;

                                                            $tgl   = $cuti[$m]->tgl;

                                                            $status   = $cuti[$m]->status;

                                                            $tgl_dari   = $cuti[$m]->tgl_dari;

                                                            $tgl_sampai = $cuti[$m]->tgl_sampai;	

                                                            $id_jabatan = $cuti[$m]->jabatan;

                                                            $hari_cuti  = $cuti[$m]->hari_cuti;													

                                                            $date_from  = date('d', strtotime($tgl_dari));

                                                            $date_to    = date('d', strtotime($tgl_sampai));

                                                            $on_cuti    = false;

                                                            

                                                            if($status==0)

                                                            {

                                                                $status_cuti = '<span class="label warning">Pending</a>';

                                                            }else if($status==1){

                                                                $status_cuti = '<span class="label success">disetujui</a>';

                                                            }elseif($status==2){

                                                                $status_cuti = '<span class="label danger">ditolak</a>';

                                                            }else{

                                                                $status_cuti = '<span class="label grey">batal</a>';

                                                            }

                                                        

                                                            $jabatan = $this->master_model->getNamaJabatan($id_jabatan);

															

                                                            

                                                            echo '

                                                            <tr>

                                                                <td align="center">'.($m+1).'</td>

                                                                <td align="center">'.format_view($tgl).'</td>

																

                                                                <td>'.$nama.' <br> <small>'.$jabatan.'</small></td>

																

                                                                <td align="center">'.format_semi($tgl_dari).'</td>

                                                                <td align="center"> '.format_semi($tgl_sampai).'</td>

                                                                <td align="center">'.$hari_cuti.'</td>

                                                                <td align="center">'.$status_cuti.'</td>

                                                                <td align="center">';

																

																	if($status==1)

																	{//sudah disetujui

																		echo ' <a href="#" class="text-grey">Setujui</a> &nbsp;  |  &nbsp;  ';

																	}else{

																		echo ' <a href="'.base_url().'cuti/confirm_cuti/'.$id.'/1" class="text-green">Setujui</a> &nbsp;  |  &nbsp;  ';

																	}

                                                                   

																   

																   

																	if($status==2)

																	{//sudah disetujui

																		echo ' <a href="#" class="text-grey">Tolak</a> ';

																	}else{

																		echo '  <a href="'.base_url().'cuti/confirm_cuti/'.$id.'/2" class="text-red">Tolak</a> ';

																	}

                                                                   

																   

                                                                echo ' </td>

                                                                

                                                                                                                              

                                                           </tr>';

                                                           

                                                        }

                                                    ?>

													 

                                                 

                                             </div>    

                                      

                                 	</table>

           				</div>

 			 </div><!--maincontent-->

             

  <p>&nbsp;</p>
  
  <?php
$day = date('d');
$year = date('Y');
$buln = date('m');
$bulanNow = getBulan($buln);

?>
<div style="width:1000px; height:auto;  margin:0 auto; font-size:20px; padding:0 10px;">
    
      <div style="width:35%; border:2px solid #666; padding:10px; font-family:Arial; font-size:16px; float:right;">
      	 <table>
              <tr>
                 <td width="110">No. Dokumen</td>
                 <td width="20">:</td>
                 <td>FRM.035/PKC/ADMEN</td>
              </tr>
              <tr>
                 <td>No. Revisi</td>
                 <td>:</td>
                 <td>00</td>
              </tr>
              <tr>
                 <td>Tgl. Terbit</td>
                 <td>:</td>
                 <td>2 Januari 2018</td>
              </tr>
            </table>
      
      </div>

<div style="clear:both"></div>

     <div style="width:130px; height:150px; padding-top:20px; padding-left:20px;  float:left">
        <img src="<?php echo base_url();?>assets/images/logo_dki_black_white.png" width="130">
     </div>
     
      <div style="width:800px; height:160px; background:#FFF; text-align:center; line-height:22px; font-size:20px; padding-top:30px; float:left">
        PEMERINTAH&nbsp;  PROVINSI &nbsp;DAERAH&nbsp; KHUSUS &nbsp;IBUKOTA&nbsp; JAKARTA<br>
        DINAS KESEHATAN<br>
        <strong>PUSAT KESEHATAN MASYARAKAT CILINCING</strong><br>
        <div style="font-family:Arial; font-size:20px; line-height:22px; padding-top:10px;">Jalan Sungai Landak No.26 Jakarta Utara &nbsp; Telepon 021-4418325<br>
        Faksimile : 021-21484022 &nbsp;Email : puskesmas.cilincing@yahoo.com</div>
     
        <div style="width:300px; margin:0 auto; font-weight:bold">J A K A R T A </div>
        <div style="width:150px; text-align:right; margin-top:1px; float:right; ">Kode Pos 14120</div>
     </div>
	
    	<div style="clear:both"></div>
		<hr style="border:2px solid #333">
    <br>
    
    <div style="width:100%; text-decoration:underline; height:50px; font-size:24px;  font-weight:bold; text-align:center;">
		SURAT PENDELEGASIAN TUGAS
	</div>




		<?php
			$id      = $detail_cuti[0]->id;
			$id_pegawai      = $detail_cuti[0]->id_pegawai;
			$tgl      		 = $detail_cuti[0]->tgl;
			
			
			
			$tgl_dari      		 = $detail_cuti[0]->tgl_dari;
			$tgl_sampai       = $detail_cuti[0]->tgl_sampai;
			$alamat_cuti       = $detail_cuti[0]->alamat_cuti;
			$no_tlp       = $detail_cuti[0]->no_tlp;
			$hari_cuti        = $detail_cuti[0]->hari_cuti ;
			$alasan        = $detail_cuti[0]->alasan_cuti ;
			$jns_cuti      = $detail_cuti[0]->jns_cuti ;
			$id_pengganti      = $detail_cuti[0]->id_pengganti;
			$delegasi_tugas   = $detail_cuti[0]->delegasi_tugas;
		
			$split = explode('<br>', $delegasi_tugas);

	
			
			$detPengaju      = $this->Ekin_model->getEditPegawai($id_pegawai);
			$namaPengaju     = $detPengaju[0]->nama;
			$nipPengaju      = $detPengaju[0]->nip;
			$nama_jabatan    = $detPengaju[0]->nama_jabatan;
			$id_validator    = $detPengaju[0]->id_validator;
			
			$jenis_cuti 		= $this->master_model->getNamaCuti($jns_cuti);
			$detPengganti = $this->Ekin_model->getEditPegawai($id_pengganti);
			$namaPengg    = $detPengganti[0]->nama;
			$nipPengg     = $detPengganti[0]->nip;
			$nama_jabatanPengg     = $detPengganti[0]->nama_jabatan;
			
			$detValidator = $this->master_model->getDetValidator($id_validator);
			
			//print_array($detValidator);
			$namaValidator    = $detValidator[0]->nama;
			$nipValidator    = $detValidator[0]->nip;
			$keterangan    = $detValidator[0]->keterangan;
			
		
			if($hari_cuti==1)
			{
				$tgl_cuti = format_view($tgl_dari) ;
			}else{
				$tgl_cuti = format_view($tgl_dari).' s/d '. format_view($tgl_sampai) ;
			}
			
			$sisaCuti  = $myCuti[0]->total;
?>

		<div style="width:85%; height:auto; margin:0 auto; line-height:24px; font-size:19px;">
            Yang bertanda tangan dibawah ini :<Br><br>
            <table>
              <tr>
                 <td width="210">Nama</td>
                 <td width="20">:</td>
                 <td><?php echo $namaPengaju;?></td>
              </tr>
              <tr>
                 <td>NIP</td>
                 <td>:</td>
                 <td><?php echo $nipPengaju;?></td>
              </tr>
               <tr>
                 <td>Unit Kerja</td>
                 <td>:</td>
                 <td>Puskesmas Kecamatan Cilincing</td>
              </tr>
       
              <tr>
                 <td>Jabatan</td>
                 <td>:</td>
                 <td><?php echo $nama_jabatan;?></td>
              </tr>
             
             
            </table>
            
           <p> 
            	Menyatakan tidak dapat melaksanakan tugas sebagai......<strong><?php echo $nama_jabatan;?></strong>...... pada: 
            </p>		
            
             <table>
             <tr>
                 <td width="210">Hari/Tanggal</td>
                 <td width="20">:</td>
                 <td><?php echo $tgl_cuti;?></td>
              </tr>
              <tr>
                 <td>Dikarenakan</td>
                 <td>:</td>
                 <td><?php echo $alasan;?></td>
              </tr>
             
              
              </table>
              
              
              <p>Demi Kelancaran pelaksanaan tugas tersebut, saya mendelegasikan pelaksanaan tugas beserta kewenangan kepada :</p>
              
              
             <table>
             <tr>
                 <td width="210">Nama</td>
                 <td width="20">:</td>
                 <td><?php echo $namaPengg;?></td>
              </tr>
              <tr>
                 <td>NIP</td>
                 <td>:</td>
                 <td><?php echo $nipPengg;?></td>
              </tr>
             <tr>
                 <td>Unit Kerja</td>
                 <td>:</td>
                 <td>Puskesmas Kecamatan Cilincing</td>
              </tr>
              <tr>
                 <td>Jabatan</td>
                 <td>:</td>
                 <td><?php echo $nama_jabatanPengg;?></td>
              </tr>
              
            
            </table>
            
           
            <p>
            Adapun tugas-tugas yang saya limpahkan tersebut adalah sebagai berikut
            </p>
            
            <ul>
            <?php
			 for($d=0; $d < count($split); $d++)
			 {
				 $tugas = $split[$d];
				 
				 if($tugas <> '')
				 {
					  echo '<li style="list-style:none"> '.($d+1).'. &nbsp; '. $split[$d].'</li>';
				 }
				
			 }
			 
			?>
           
            </ul> 
             <div style="clear:both"></div>
             
            <p>  Demikianlah surat pendelegasian ini saya buat dengan sungguh-sungguh. </p>
          
             <p>&nbsp;</p>
             
             <div style="width:30%;  text-align:center; height:auto; float:left;">
             <br>
             	<p>Penerima Delegasi	</p>
                
                
                <p>&nbsp;</p> <p>&nbsp;</p>
                <p>(&nbsp; <?php echo ucwords(strtolower($namaPengg));?> &nbsp;) </p>	
             
             </div>
             
             	<div style="width:37%; float:left;  text-align:center; height:auto; ">
                     <br>
                     <p>&nbsp;</p> <p>&nbsp;</p><p>&nbsp;</p>
                        <p>Mengetahui <?php echo $keterangan;?></p>
                        
                        
                    <p>&nbsp;</p> <p>&nbsp;</p>
                    <p>(&nbsp;.........................................................&nbsp;) </p>	
                 
                 </div>
             
             
              <div style="width:30%;  text-align:center; float:right; height:auto;">
              Jakarta, &nbsp;  <?php echo $day;?>  <?php echo getBulan($buln);?>  <?php echo $year;?>
             	<p>Yang Mendelegasikan	</p>
                
                
                <p>&nbsp;</p> <p>&nbsp;</p>
                <p>(&nbsp; <?php echo ucwords(strtolower($namaPengaju));?>&nbsp; ) </p>	
             
             </div>
             
             <div style="clear:both"></div>
             
           	<center>  
                     
             </center>
             
             
                <p>&nbsp;</p> 						   
			</div>

    
    
</div>

  

 

</div>



</body>

</html>

