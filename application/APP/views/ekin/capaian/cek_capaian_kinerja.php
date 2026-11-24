<!DOCTYPE html>
<html>
<head>
	<?php $this->load->view('ekin/master/meta');?>
     <link href="<?php echo ASSET;?>plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css" rel="stylesheet">
</head>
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
	
	
		 	   $bln 	= $this->session->userdata('bln');
			   $bln_db  = $this->session->userdata('bln_db');
			   $id_pegawai = $this->session->userdata('id_user');
			   $bln_now = date('M Y');
			   
			   if($bln=='')
			   {
				   $bln= $bln_now;
				   $bln_db = date('Y-m');
			   }
				$date = $bln_db;
				
				$tgl = $date.'-01';
				$tgl_to = date('Y-m-t', strtotime($tgl));
				
				
				$expl  = explode('-', $bln_db);
				$tahun = $expl[0];
				$bulan = $expl[1];
				
				$waktuEfektif = 0;
				$jumlah_hari  = 0;
				$jam_kerja_perhari = 0;
				
				$getDataHariKerja = $this->Ekin_model->select_in("mst_hari_kerja", "*", "WHERE bulan = $bulan AND tahun  = $tahun");
				
				if(!empty($getDataHariKerja))
				{
					$jumlah_hari = $getDataHariKerja[0]->jumlah_hari;
            		$jam_kerja_perhari = $getDataHariKerja[0]->jam_kerja_perhari;
					$waktuEfektif = $jumlah_hari*$jam_kerja_perhari;
				}
				//print_array($getDataHariKerja);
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
                            <h2>Cek Capaian Kinerja</h2>
                       </div>
         
                        
                        	<div class="body">
                                <div class="title-bg">
                                    <h4>Pencapaian Aktifitas Anda bulan <?php echo $bln;?></h4>
                                 </div>
                                 
                                 <br><br>
                                     
                                            <table class="table table-bordered table-striped table-hover">
                                                <thead>
                                                    <tr>
                                                    	<th style="text-align:center">Action</th>
                                                        <th style="text-align:center">No.</th>
                                                        <th  width="140"  style="text-align:center">Tanggal</th>           
                                                        <th>Nama Kegiatan </th>
                                                        <th>Laporan</th>                                     
                                                        <th>Status</th>
                                                        <th>Waktu Efektif</th>
                                                        <th>Volume</th>
                                                        <th>Capaian</th>
                                                        
                                                    </tr>
                                                </thead>
                                                    <tbody class="get_customer">
                                
                                                        <?php
                       
					   									  $total_capaian = 0;
                                                          for ($a=0; $a < count($datalist) ; $a++) {
                                                              # code...
                                                                
                                                                $id             = $datalist[$a]->id;
                                                              
                                                                $tgl    = $datalist[$a]->tgl;
                                                                $jns_kegiatan      = $datalist[$a]->jns_kegiatan;
                                                                $id_kegiatan    = $datalist[$a]->id_kegiatan;
                                                                $jam_mulai     = $datalist[$a]->jam_mulai;
                                                                $jam_selesai    = $datalist[$a]->jam_selesai;
                                                                $volume    = $datalist[$a]->volume;
                                                                $ket    = $datalist[$a]->ket;
                                                                $status    = $datalist[$a]->status;
                                                                $date_in    = $datalist[$a]->date_in;
                                
                                                               
                                                                $namaKegiatan = $datalist[$a]->nama_kegiatan;
                                                                $waktuKegiatan = $datalist[$a]->waktu;
                                
                                                                if($jns_kegiatan==1)
                                                                {
                                                                  $jns = "Utama";
                                                                }else{
                                                                  $jns = "Tambahan";
                                                                }
                                
                                                                if($status==0)
                                                                {
                                                                  $flag = '<div class="label label-warning">Belum Divalidasi</div>';
                                                                }elseif($status==1){
                                                                  $flag = '<div class="label label-success">valid</div>';
                                                                }else{
                                                                  $flag = '<div class="label label-danger">tidak valid</div>';
                                                                }
                                                                
                                                                $jam = '<strong>'. date('H:i', strtotime($jam_mulai)).'</strong> 
																     - <strong>'.date('H:i', strtotime($jam_selesai)).'</strong>';
																	 
																 if($status==1)
																 {
																	 $capaian = $volume*$waktuKegiatan;
																 }else{
																	 $capaian = 0;
																 }
																 
																 $total_capaian = $total_capaian +$capaian;
                                                        ?>
                                
                                                        <tr>
                                                           <td  style="text-align:center">
                                                           
                                                           <?php
														   if($status==0) { ?>
                                                              <a href="<?php echo base_url();?>Kinerja/edit_aktifitas/<?php echo $id;?>" class="text-green">Ubah</a> &nbsp; |  &nbsp;  
                                                              <a href="<?php echo base_url();?>Kinerja/delete_aktifitas/<?php echo $id;?>"  class="text-red" onClick="return confirm('Apakah anda ingin menghapus kegiatan ini?');">Hapus</a>
                                                              <?php }else{
																  
																  echo '<span style="color:#999">Ubah</span>&nbsp; |  &nbsp;  <span style="color:#999">Hapus</span>';
															  }
															  
															  ?>
                                                           
                                                           </td>
                                                           
                                                            <td  style="text-align:center"><?php echo ($a+1);?></td>
                                                            <td  style="text-align:center"><?php echo format_semi($tgl);?>
                                                                <br> <?php echo $jam;?>
                                                            </td>
                                                             <td><strong>Kegiatan <?php echo $jns;?></strong> 
                                                              <br> <?php echo $namaKegiatan.' ('.$waktuKegiatan.')';?>
                                                             </td>
                                                             <td><?php echo $ket;?></td>
                                                              <td><?php echo $flag;?></td>
                                                            <td  style="text-align:center"><?php echo $waktuKegiatan;?></td>
                                                            <td style="text-align:center"><?php echo $volume ;?></td>
                                                           
                                                             <td style="text-align:center">
                                                                 <?php echo $capaian;?>
                                                            </td>
                                                            
                                                        </tr>
                                
                                                       <?php } ?>
                                                       
                                                       <tr>
                                                        
                                                         <td colspan="7" style="text-align:center"><strong>TOTAL CAPAIAN WAKTU EFEKTIF</strong></td>
                                                         <td style="text-align:center"><strong><?php echo $total_capaian;?></strong></td>
                                                       </tr>
                                                       <tr>
                                                        
                                                         <td colspan="7"  style="background:#FFF; text-align:center">
                                                         <strong>TOTAL INPUT WAKTU EFEKTIF</strong></td>
                                                         <td style="text-align:center; background:#FFF"><strong>0</strong></td>
                                                       </tr>
                                
                                                    </tbody>
                                              </table>
                                   <p>&nbsp;</p>        
                                    <hr>      
                                    <p>&nbsp;</p>                
                                            <div class="title-bg">
                                                <h5>Penambahan Capaian Waktu Efektif</h5>
                                             </div>
                                               <br>
                                               <div class="col-xs-8">
                                               	  <div class="row">
                                                   <table class="table table-bordered table-striped table-hover">
                                                        <thead>
                                                            <tr>
                                                            
                                                                <th style="text-align:center">No.</th>
                                                                <th>Jenis Absensi</th>           
                                                                <th>Jumlah Hari</th>
                                                                <th>Menit Penambah</th>
                                                                <th>Total Waktu Efektif</th>
                                                                <th>Input Aktifitas</th>
                                                                
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        <?php
														  for($c=0; $c < count($data_penambahan); $c++)
														  {
															  $menit = $data_penambahan[$c]->menit_penambahan;
															  echo '<tr>
																	<td>'.($c+1).'. </td>
																	<td>'.$data_penambahan[$c]->jenis_absensi.'</td>
																	<td> <a> 0 hari</a> </td>
																	<td>'.$menit.' menit</td>
																	<td>0 menit</td><td><span class="text-danger">Dilarang input</span></td>
																</tr>';
															  }
														?>
                                                        	
                                                          
                                                         </tbody>
                                                      </table>
                                                  </div>
                                               </div>
                                               
                                                <div class="col-xs-3" style="margin-left:20px;">
                                               	  <div class="row">
                                                    <div class="alert alert-success"  role="alert">
                                                       <strong>TOTAL CAPAIAN WAKTU EFEKTIF :
                                                       <br><br>
                                                         <h4><strong><?php echo $total_capaian;?> +0 = <?php echo $total_capaian;?></strong>  </h4>
                                                        </strong>
                                                     </div>
                                                  </div>
                                                </div>
                                                
                                            <div class="cleaner"></div>    
                                              <div class="title-bg">
                                                <h5>Pengurangan Batas Maksimal Waktu Efektif</h5>
                                             </div>
                                               <br>
                                               <div class="col-xs-8">
                                               	  <div class="row">
                                                   <table class="table table-bordered table-striped table-hover">
                                                        <thead>
                                                            <tr>
                                                            
                                                                <th style="text-align:center">No.</th>
                                                                <th>Jenis Absensi</th>           
                                                                <th>Jumlah Hari</th>
                                                                <th>Menit Penambah</th>
                                                                <th>Total Waktu Efektif</th>
                                                                <th>Input Aktifitas</th>
                                                                
                                                            </tr>
                                                        </thead>
                                                        <tbody>
															<?php
                                                              for($c=0; $c < count($data_pengurangan); $c++)
                                                              {
                                                                  $menit = $data_pengurangan[$c]->menit_penambahan;
                                                                  echo '<tr>
                                                                        <td>'.($c+1).'. </td>
                                                                        <td>'.$data_pengurangan[$c]->jenis_absensi.'</td>
                                                                        <td> <a> 0 hari</a> </td>
                                                                        <td>'.$menit.' menit</td>
                                                                        <td>0 menit</td><td><span class="text-danger">Dilarang input</span></td>
                                                                    </tr>';
                                                                  }
                                                            ?>
                                                                
                                                           
                                                           <tr>
                                                            	<td colspan="4"><strong>Total </strong></td>
                                                             
                                                                <td><strong>60 menit</strong></td>
                                                                <td></td>
                                                            </tr>
                                                         </tbody>
                                                      </table>
                                                  </div>
                                               </div>
                                               
                                                <div class="col-xs-3" style="margin-left:20px;">
                                               	  <div class="row">
                                                    <div class="alert alert-danger"  role="alert">
                                                       <strong>TOTAL BATAS MAKSIMAL WAKTU EFEKTIF :  </strong>
                                                       <br>
                                                       <h4>
                                                         <strong> = 6.300-0 = 6.300</strong>
                                                       </h4>
                                                     </div>
                                                  </div>
                                                </div>
                                                
                                                
                                             <div class="cleaner"></div>
                                             <div class="title-bg">
                                                <h5>Metode Perhitungan Pencapaian Kinerja Anda</h5>
                                             </div>
                                               <br>
                                               <div class="col-xs-12">
                                               	  <div class="row">
                                                     <div class="col-sm-6 b-r">
                                                        <div class="alert alert-warning" role="alert">
                                                             <a class="alert-link">
                                                                 <table class="" border="0">
                                                                  <tbody>
                                                                    <tr>
                                                                        <td rowspan="2" valign="middle" align="center">Nilai Aktifitas = &nbsp;&nbsp;</td>
                                                                        <td style="border-bottom:3px solid;" align="center">Min [ capaian , batas max ]</td>
                                                                        <td rowspan="2" valign="middle" align="center">&nbsp; x 100 %</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td align="center">Waktu Efektif bulan <?php echo $bln ;?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td rowspan="2" valign="middle" align="right"><br> = &nbsp;&nbsp;</td>
                                                                        <td align="center"><span style="border-bottom:3px solid;"><br>Min [ 0 , 5.400 ]</span></td>
                                                                        <td rowspan="2" valign="middle" align="center"><br>&nbsp; x 100 %</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td align="center"><?php echo $waktuEfektif;?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td rowspan="2" valign="middle" align="right"><br> = &nbsp;&nbsp;</td>
                                                                        <td align="center"><span style="border-bottom:3px solid;"><br>0</span></td>
                                                                        <td rowspan="2" valign="middle" align="center"><br>&nbsp; x 100 %</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td align="center"><?php echo $waktuEfektif;?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td rowspan="2" valign="bottom" align="right"><br> = &nbsp;&nbsp;</td>
                                                                        <td valign="bottom" align="center">0 %</td>
                                                                    </tr>
                
                                                                </tbody>
                                                              </table>
                                                          </a>
                                                          <a class="alert-link">
                
                                                          </a>
                                                        </div>
                                                        <div class="alert alert-info" role="alert">
                                                          <a class="alert-link">
                                                             <table class="" border="0">
                                                                 <tbody>
                                                                    <tr>
                                                                        <td width="37%" valign="top"><small>Min [ capaian , batas max ] = &nbsp;</small></td>
                                                                        <td><small>Mengambil nilai minimal/terkecil antara capaian dan batas maksimal waktu efektif.</small></td>
                                                                    </tr>
                                                                </tbody>
                                                              </table>
                                                          </a>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 b-r">
                                                        <div class="alert alert-warning" role="alert">
                                                          <a class="alert-link">
                                                              <table class="" border="0">
                                                                   <tbody>
                                                                    <tr>
                                                                        <td align="left"><small>Capaian = Waktu efektif x Volume</small></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td align="left"><small>Batas Max = ( Hari Kerja x Jam Kerja ) - Pengurang Absen</small></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td align="left"><small>Waktu Efektif bulan Mei = ( Hari Kerja x Jam Kerja )</small></td>
                                                                    </tr>
                                                                </tbody>
                                                              </table>
                                                          </a>
                                                        </div>
                                                        <div class="alert alert-info" role="alert">
                                                          <a class="alert-link">
                                                                <table class="" border="0">
                                                                    <tbody><tr>
                                                                        <td align="left"><small>Hari Kerja bulan Mei : <?php echo $jumlah_hari;?> hari</small></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td align="left"><small>Jam Kerja per Hari : <?php echo $jam_kerja_perhari;?> menit</small></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td align="left"><small>Batas Maximal Jam Kerja bulan Mei : <?php echo $waktuEfektif;?> menit</small></td>
                                                                    </tr>
                                                                </tbody></table>
                                                          </a>
                                                        </div>
                                                        <!-- ============================== -->
                                                        <!-- ============================== -->
                
                                                        <div class="alert alert-warning" role="alert">
                                                          <a class="alert-link">
                                                                <p>Apabila Prestasi Kerja Efektif kurang dari 50% , maka 1 bulan tidak mendapatkan TKD pada bulan bersangkutan.</p>
                                                                <table class="" style="font-size: 11px" border="0">
                                                                    <tbody><tr>
                                                                        <td rowspan="2" valign="middle" align="center">Prestasi Kerja Efektif = &nbsp;&nbsp;</td>
                                                                        <td rowspan="2" valign="middle" align="center">&nbsp;  70 % &nbsp;  x &nbsp; </td>
                                                                        <td style="border-bottom:3px solid;" align="center">Capaian</td>
                                                                        <td rowspan="2" valign="middle" align="center">&nbsp; + 10 % x Perilaku</td>
                                                                        <td rowspan="2" valign="middle" align="center">&nbsp; + 20 % x Serapan</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td align="center">Batas Max</td>
                                                                    </tr>
                                                                 </tbody>
                                                              </table>
                                                          </a>
                                                        </div>
                                                    </div>
                                                </div>
                                                </div>
                                                 
                                                 <div class="cleaner"></div>
                                                 
                                                 <div class="ibox float-e-margins">
                                                        <div class="title-bg">
                                                            <h5>Rekap Nilai Capaian Kinerja bulan Mei 2018</h5>
                                                         </div>
                                                           <br>
                                                        <div class="ibox-content">
                                                            <div class="row">
                                                                <div class="col-sm-12 b-r">
                                                                    <table class="table table-hover table-bordered" width="100%">
                            
                                                                        <thead>
                                                                            <tr>
                                                                                <th align="center">No.</th>
                                                                                <th align="center">Nilai Aktifitas</th>
                                                                                <th align="center">Aktifitas (bobot 70%) <br> <small class="text-success" style="border-top:1px solid">(0%  x  70%)</small></th>
                                                                                <th align="center">Perilaku (bobot 10%)</th>
                                                                                <th align="center">Serapan (bobot 20%)</th>
                                                                                <th align="center">Total Persen</th>
                                                                                <!-- <th>TKD</th> -->
                                                                                <!-- <th>Perkiraan TKD</th> -->
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td width="1%" align="center">1.</td>
                                                                                <td width="10%" align="center">0 %</td>
                                                                                <td width="11%" align="center">0 %</td>
                                                                                <td width="11%" align="center">0 %</td>
                                                                                <td width="11%" align="center">0 %</td>
                                                                                <td width="11%" align="center">0 %</td>
                                                                                <!-- <td width="13%" align="right"></td> -->
                                                                                <!-- <td width="13%" align="right"></td> -->
                                                                            </tr>
                                                                         </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    
                            
                            
                            <div style="clear:both"></div>
                            
                             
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
    </section>
    
<?php $this->load->view('ekin/master/footer');?>
 
</body>
</html>
