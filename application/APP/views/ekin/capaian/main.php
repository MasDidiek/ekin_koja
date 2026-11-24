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
  
    <link href="<?php echo EKIN_ASSETS;?>css/forms.css" rel="stylesheet">
	</head>
		
	 <?php $this->load->view('ekin/master/header');?>
    <div class="page-content">
    	<div class="row">
		  <?php $this->load->view('ekin/master/left_menu');?>
           <?php
		   $bln 	= $this->session->userdata('bln');
		   $bln_db  = $this->session->userdata('bln_db');
		   $bln_now = date('M-Y');
		   
		   if($bln=='')
		   {
			   $bln= $bln_now;
			   $bln_db = date('Y-m');
		   }
		    $date = $bln_db;
			
			$tgl = $date.'-01';
			$tgl_to = date('Y-m-t', strtotime($tgl));
			
		  ?>
          
		  <div class="col-md-10">
	  			<div class="row">
	  				<div class="col-md-12">
                   
                    <div class="content-box-large">
                    	<div class="breadcrumb">
                         <a href="#">Dashboard</a>  &raquo;  Capaian Kinerja Pegawai
                        
                        </div>
                            
                            <h4><strong>Capaian Kinerja Pegawai</strong></h4>
                          
                             <div class="panel-body">
                                <div class="row">
                                    <div class="col-xs-12">
                                        <!-- PAGE CONTENT BEGINS -->
                                        <div class="row">
                                            	
                                <h5><strong>Periode</strong> : 01 May - 31 Mey 2018</h5> 
                                  <div class="space"></div>
                                            
                                <?php 
									$id_pegawai = $this->session->userdata('id_user');
									
									$date = date('Y-m');
								
									$pending = $this->Ekin_model->getJumlahKinerja($date, $id_pegawai, 'nol', $date);
									$setujui = $this->Ekin_model->getJumlahKinerja($date, $id_pegawai, 1, $date);
									$tolak  = $this->Ekin_model->getJumlahKinerja($date, $id_pegawai, 2, $date);
									$total = $setujui+$tolak;
								?>
                                           
                          
                                        <br><br><br>   
             
                                                   <table class="table table-bordered table-striped table-hover">
                                                    <thead>
                                                        <tr>
                                                        
                                                            <th style="text-align:center">No.</th>
                                                            <th  width="100">Tanggal</th>           
                                                            <th>Laporan</th>
                                             
                                                            <th>Status</th>
                                                            <th>Waktu Efektif</th>
                                                            <th>Volume</th>
                                                            <th>Capaian</th>
                                                            
                                                        </tr>
                                                    </thead>
                                                    <tbody class="get_customer">
                                
                                                        <?php
                                //print_array($datalist);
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
                                
                                                                $Kegiatan = $this->Ekin_model->mst_data_edit('mst_kegiatan', $id_kegiatan);
                                                                $namaKegiatan = $Kegiatan[0]->nama_kegiatan;
                                                                $waktuKegiatan = $Kegiatan[0]->waktu;
                                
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
                                                                  $flag = '<div class="label label-success">Disetujuai</div>';
                                                                }else{
                                                                  $flag = '<div class="label label-danger">Ditolak</div>';
                                                                }
                                                                
                                                                $jam = date('H:i', strtotime($jam_mulai)).' - '.date('H:i', strtotime($jam_selesai));
                                                        ?>
                                
                                                        <tr>
                                                           
                                                            <td  style="text-align:center"><?php echo ($a+1);?></td>
                                                            <td><?php echo format_view($tgl);?>
                                                                <br> <?php echo $jam;?>
                                                            </td>
                                                             <td><strong>Kegiatan <?php echo $jns;?></strong> 
                                                              <br> <?php echo $namaKegiatan.' ('.$waktuKegiatan.')';?>
                                                             </td>
                                                            <td  style="text-align:center"><?php echo $volume;?></td>
                                                            <td><?php echo $ket;?></td>
                                                            <td><?php echo $flag;?></td>
                                                             <td style="text-align:center">
                                                             <?php
															  if($status==0)
															  {
																  echo ' <input type="checkbox" name="checkid[]" value="'.$id.'">';
															  }else{
																   echo ' <input type="checkbox" name="checkid[]" disabled>';
															  }
															 ?>
                                                            </td>
                                                            
                                                        </tr>
                                
                                                       <?php } ?>
                                
                                                    </tbody>
                                              </table>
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
