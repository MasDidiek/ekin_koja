
<!DOCTYPE html>
<html lang="en">

<head>
	<?php $this->load->view('layout/header_meta');?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" integrity="sha512-5A8nwdMOWrSz20fDsjczgUidUBR8liPYU+WymTZP1lmY9G6Oc7HlZv156XqnsgNUzTyMefFTcsFH/tnJE/+xBg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
     

      .table-cuti{
        width:100%;
      }

      .table-cuti th{
        padding:5px;
        border:1px solid #DDD;
        background:#EEE;
      }
      .table-cuti td{
        padding:5px;
        text-align:left;
        font-size:14px;
      }

      .btn-border{
        border:1px solid #DDD;
        background:#F8F8F8;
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
									<h5 >Pengajuan Cuti</h5>
									
                  <hr>
                  <?php


                    $message_success = $this->session->flashdata('message_success');
                    
                  ?>

                   <div class="row px-2">
                    


                      <div class="col-md-12">
                         <h5>Permohonan Penggantian Cuti</h5>

                         <?php echo $message_success ;?>
                         <br>
                        
                         <?php
                              $tahun = 2023;
                             #print_array($data_cuti);
                           
                             $jns_pegawai = 'non_pns';
                              for($a =0; $a < count($data_cuti); $a++){
                                  
                                  $id_cuti = $data_cuti[$a]->id;
                                  $tgl = $data_cuti[$a]->tgl;
                                  $tgl_dari = $data_cuti[$a]->tgl_dari;
                                  $tgl_sampai = $data_cuti[$a]->tgl_sampai;
                                  $id_pegganti = $data_cuti[$a]->id_pengganti;
                                  $status = $data_cuti[$a]->status;
                                  $id_pegawai = $data_cuti[$a]->id_pegawai;
                                  $hari_cuti = $data_cuti[$a]->hari_cuti;


                                  $tahun_cuti = date('Y', strtotime($tgl));


                                  $alasan_cuti = $data_cuti[$a]->alasan_cuti;
                                  $jns_cuti = $data_cuti[$a]->jns_cuti;
                                  $alamat_cuti = $data_cuti[$a]->alamat_cuti;
                                  $no_tlp = $data_cuti[$a]->no_tlp;


                                  $cek_pengganti = $data_cuti[$a]->cek_pengganti;
                                  $check_kapuskel = $data_cuti[$a]->check_kapuskel;
                                  $check_ktu = $data_cuti[$a]->check_ktu;
                                  $check_kapuskec = $data_cuti[$a]->check_kapuskec;
                                  
                                  
                                  $Day_start = date('D', strtotime($tgl_dari));
                                  $Day_end   = date('D', strtotime($tgl_sampai));

                                  $detailPegawai = $this->Cuti_model->getPegawaiByID($id_pegawai);

                                  if($cek_pengganti==0){
                                      $status_cuti = '<span class="badge badge-warning">Menunggu Approve Pengganti</span>';
                                  }else{
                                      if($check_kapuskel==0){
                                          
                                          if($jns_pegawai=='pns'){
                                              //klo PNS langsung di acc oleh KTU, cek status KTU
                                              if($check_ktu==0){
                                                  $status_cuti = '<span class="badge badge-pending">Menunggu Approve KTU</span>';
                                              }else{
                                                  if($check_kapuskec==0){
                                                      $status_cuti = '<span class="badge badge-pending">Menunggu Approve Kapus Kec.</span>';
                                                  }
                                              }
                                          }else{
                                              $status_cuti = '<span class="badge badge-pending">Menunggu Approve Kapus Kel.</span>';
                                          }
                                          
                                        
                                      }else{

                                          if($check_ktu==0){
                                              $status_cuti = '<span class="badge badge-pending">Menunggu Approve KTU</span>';
                                          }else{
                                              if($check_kapuskec==0){
                                                  $status_cuti = '<span class="badge bg-cyan">Menunggu Approve Kapus Kec.</span>';
                                              }
                                          }
                                      }
                                  }


                                  if($status==1){
                                      $status_cuti = '<span class="badge bg-success">Disetujui</span>';
                                  }

                                  
                                  if($status==2){
                                      $status_cuti = '<span class="badge bg-orange">Ditolak</span>';
                                  }

                                  
                                  if($status==3){
                                      $status_cuti = '<span class="badge bg-red">Dibatalkan</span>';
                                  }
                                  
                                      
                                  if($status==4){
                                      $status_cuti = '<span class="badge bg-yellow">Ditangguhkan</span>';
                                  }
                                  

                                  if($tahun==$tahun_cuti && $status==0){
                            ?>

                                    <div class="border-bottom mb-3">
                                        <table class="table-cuti">
                                      
                                        <tr>
                                            <th width="200"> Nama Pengaju  </th>
                                            <th><?php echo $detailPegawai[0]->nama;?></th>
                                          </tr>
                                          <tr>
                                            <td width="200"> Tanggal Pengajuan  </td>
                                            <td><?php echo format_view($tgl);?></td>
                                          </tr>
                                          <tr>
                                            <td> Tanggal Cuti  </td>
                                          
                                            <td>
                                              <strong>
                                            <?php
                                                    if($hari_cuti==1){
                                                            echo $Day_start.', '.format_full($tgl_dari);
                                                    }else{

                                                      echo ' Tgl Mulai &nbsp; : '. $Day_start.', '.format_full($tgl_dari).'  <Br>
                                                      Tgl Selesai : '.$Day_end.', '.format_full($tgl_sampai).'';
                                                    }
                                            ?>
                                           
                                            
                                              </strong></td>
                                          </tr>
                                          <tr>
                                            <td width="200"> Jumlah hari  </td>
                                            <td><?php echo $hari_cuti;?> Hari</td>
                                          </tr>
                                          <tr>
                                            <td width="200"> Status  </td>
                                            <td><?php echo $status_cuti;?></td>
                                          </tr>
                                          <tr height="50">
                                            <td>Action</td>
                                            <td>
                                            <button type="button" value="<?php echo $id_cuti;?>" class="btn btn-sm btn-border lihat-detail"  data-bs-toggle="modal" data-bs-target="#modalDetailCuti">Lihat Detail</button>
                                            <button type="button" value="<?php echo $id_cuti;?>" class="btn btn-sm btn-success setujui_cuti" data-bs-toggle="modal" data-bs-target="#exampleModalPopovers">Setujui</button>
                                          
                                              
                                                
                                            </td>
                                          </tr>

                                          
                                        </table>
                                      
                                    </div>

                                    <?php }
                          
                                  }
                                  ?>

                      </div>

                     
                     
                   </div>

								</div>

                  <div class="card-body">
                    <div id="exampleModalPopovers" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalPopoversLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="exampleModalPopoversLabel">Approval Penggantian Cuti</h5>
                              <button type="button" class="close tutup-modal" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            </div>
                            <div class="modal-body">
                              <div class="alert alert-warning">
                                 Apakah anda ingin menyetujui sebagai pengganti untuk cuti pegawai tersebut?
                              </div>
              
                           
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn  btn-border tutup-modal" id="close_button" data-dismiss="modal">Tidak, Tutup</button>
                              <button type="button" class="btn  btn-success" id="approve" value="">Iya, Setujui</button>
                            </div>
                          </div>
                        </div>
                    </div>


                    <!--info detial cuti-->
                    <div class="card-body">
                        <div id="modalDetailCuti" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalPopoversLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title" id="exampleModalPopoversLabel">Detail Cuti</h5>
                                  <button type="button" class="close tutup-modal" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                </div>
                                <div class="modal-body">
                                
                                  <div id="detail_cuti"></div>
                              
                  
                              
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn tutup-modal btn-border" data-dismiss="modal">Tutup</button>
                                 
                                </div>
                              </div>
                            </div>
                    </div>
                    
                    <!--info detial cuti-->


								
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
  <script src="<?php echo DIST_PATH;?>js/tabler.min.js?1685973381" defer></script>
    

    <script src="<?php echo DIST_PATH;?>libs/litepicker/dist/litepicker.js?1685973381" defer></script>
    <script src="<?php echo DIST_PATH;?>libs/tom-select/dist/js/tom-select.base.min.js?1685973381" defer></script>


      
<script>
        $(".tutup-modal").click(function(){
           location.reload();
        });



        

        
        $(".setujui_cuti").click(function(){
            var id_cuti = $(this).val();
            $("#approve").val(id_cuti);


        });

        $("#approve").click(function(){
            $(this).hide();
            $("#close_button").html("Tutup");

          var id_cuti = $(this).val();

                $.ajax({

                    type: "POST",
                    dataType: "html",
                    url: "https://ekinerja-puskesmascilincing.jakarta.go.id/cuti/approve_pengganti_cuti/1/"+id_cuti,
                    data: "",
                    success: function(msg) {
                    
                        $(".modal-body").html(msg);
                    }

          });

        });



        $(".lihat-detail").click(function(){

            var id_cuti = $(this).val();

                  $.ajax({

                      type: "POST",
                      dataType: "html",
                      url: "https://ekinerja-puskesmascilincing.jakarta.go.id/cuti/detail_cuti",
                      data: "id_cuti=" + id_cuti,
                      success: function(msg) {
                          $("#detail_cuti").html(msg);
                      }

      });

 
});




   
 
</script>

</body>

</html>