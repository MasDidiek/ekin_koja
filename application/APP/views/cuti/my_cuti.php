
<!DOCTYPE html>
<html lang="en">

<head>
	<?php $this->load->view('layout/header_meta');?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" integrity="sha512-5A8nwdMOWrSz20fDsjczgUidUBR8liPYU+WymTZP1lmY9G6Oc7HlZv156XqnsgNUzTyMefFTcsFH/tnJE/+xBg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
      .sisa-cuti{
        margin-left:-50px;
      }
      .sisa-cuti li{
        padding:10px;
        border-bottom:1px solid #EEE;
        list-style: none;
        background:#F8F8F8;

      }

      .sisa-cuti li span{
        font-weight:bold;
      }

      .sisa-cuti li:hover{

        background:#87d293;
       

      }

      .table-cuti{
        width:100%;
      }

      .table-cuti th{
        padding:5px;
        border:1px solid #EEE;
        background:#9feaab;
      }
      .table-cuti td{
        padding:5px;
        border:1px solid #EEE;
        text-align:center;
      }

      tr:nth-child(even) {
  background-color: #f2f2f2;
}
    </style>

  </head>


<body class="">
	<!-- [ Pre-loader ] start -->
	<div class="loader-bg">
		<div class="loader-track">
			<div class="loader-fill"></div>
		</div>
	</div>

	<!-- [ Pre-loader ] End -->
	<!-- [ navigation menu ] start -->

    <?php $this->load->view('layout/nav_menu');?>
	<!-- [ Header ] start -->
	<?php $this->load->view('layout/header_topbar');?>

	<!-- [ Main Content ] start -->
	<div class="pcoded-main-container">
		<div class="pcoded-content">
			<!-- [ breadcrumb ] start -->
			<div class="page-header">
				<div class="page-block">
					<div class="row align-items-center">
						<div class="col-md-12">
							<div class="page-header-title">
								<h5 class="m-b-10">Dashboard User</h5>
							</div>
							<ul class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
								<li class="breadcrumb-item"><a href="#!">Dashboard User</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>


			<div class="row">

             
				<div class="col-xl-12 col-md-12">
                    

         <div class="card">
						<div class="card-body">
							<div class="row align-items-center ">
								<div class="col-12">
									<h5 >Sisa Cuti</h5>
									
                  <hr>
                  <?php



                    $sisa_cuti_n1 = $detailPegawai[0]->sisa_cuti_n1;
                    $sisa_cuti_2022 = $detailPegawai[0]->sisa_cuti_2022;
                    $sisa_cuti_2023 = $detailPegawai[0]->sisa_cuti_2023;
                    $piket_cuber= $detailPegawai[0]->piket_cuber;

                   $total =  $sisa_cuti_2022 + $sisa_cuti_2023+ $piket_cuber;
                  ?>

                   <div class="row px-2">
                      <div class="col-md-3 border-right p-2 m-2">
                        <h5>Sisa Cuti</h5>
                         <ul class="sisa-cuti">
                            <li> <a href="<?php echo base_url();?>cuti/my_cuti/n1" class="text-dark"><svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="9 18 15 12 9 6"></polyline></svg> Sisa Cuti Tahun Lalu <span>(<?php echo  $sisa_cuti_n1 ;?>)</span> </a></li>
                            <li> <a href="<?php echo base_url();?>cuti/my_cuti/2022" class="text-dark"> <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="9 18 15 12 9 6"></polyline></svg> Sisa Cuti Tahun 2022  <span>(<?php echo $sisa_cuti_2022  ;?>)</span> </a></li>
                            <li> <a href="<?php echo base_url();?>cuti/my_cuti/2023" class="text-dark"><svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="9 18 15 12 9 6"></polyline></svg> Sisa Cuti Tahun 2023 <span>(<?php echo  $sisa_cuti_2023 ;?>)</span> </a></li>
                            <li> <a href="<?php echo base_url();?>cuti/my_cuti/cuber" class="text-dark"> <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="9 18 15 12 9 6"></polyline></svg> Sisa Cuti Bersama <span>(<?php echo  $piket_cuber ;?>)</span> </a></li>
                         </ul>
                      
                         Total Sisa Cuti  :  <strong><?php echo   $total;?></strong>
                      </div>
                      <div class="col-md-8  p-2 m-2">
                        <h5>Riwayat Cuti</h5>

                        <table class="table-cuti" style="margin:10px;">
                            <tr>
                                <th>Tanggal Pengajuan</th>
                                <th>Tanggal Cuti (dari)</th>
                                <th>Tanggal Cuti (sampai)</th>
                                <th>Lama Cuti</th>
                                <th>Alasan Cuti</th>
                            </tr>

                                    <?php
                                              $total_cuti = 0;
                                          for ($i=0; $i < count($dataLog) ; $i++) { 
                                              $id_cuti_log = $dataLog[$i]->id_cuti;
                                              $jumlah_hari_log = $dataLog[$i]->jumlah_hari;
                                              $create_at = $dataLog[$i]->created_at;

                                              $detail_cuti= $this->Cuti_model->getDetailCuti($id_cuti_log);
                                              $tgl_pengajuan = $detail_cuti[0]->tgl;

                                              $total_cuti =  $total_cuti +$jumlah_hari_log;

                                              echo ' <tr>
                                                          <td>'.format_view($tgl_pengajuan).'</td>
                                                          <td>'.format_full($detail_cuti[0]->tgl_dari).'</td>
                                                          <td>'.format_full($detail_cuti[0]->tgl_sampai).'</td>
                                                          <td>'.$jumlah_hari_log.'</td>
                                                          <td style="text-align:left">'.$detail_cuti[0]->alasan_cuti.'</td>
                                                      </tr> ';

                                          }
                                  echo '
                                          <td colspan="3">Jumlah cuti yang sudah digunakan</td>
                                          <td>'.$total_cuti .'</td>
                                          <td></td>';

                                  ?>
                          </table>

                          
                      </div>
                     
                   </div>

								</div>
								
							</div>
						</div>
					</div>
				</div>
  

				<!-- Latest Customers end -->
			</div>
			<!-- [ Main Content ] end -->
		</div>
	</div>
	</div>
	<!-- Warning Section Ends -->
	<!-- Required Js -->
	<script src="<?php echo base_url();?>new_assets/js/user_js/vendor-all.min.js"></script>
	<script src="<?php echo base_url();?>new_assets/js/user_js/plugins/bootstrap.min.js"></script>
	<script src="<?php echo base_url();?>new_assets/js/user_js/pcoded.js"></script>



</body>

</html>