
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
        border:1px solid #DDD;
        background:#EEE;
      }
      .table-cuti td{
        padding:5px;
        text-align:left;
      }

     
      
      .btn-border{
        border:1px solid #DDD;
        background:#F8F8F8;
      }


      
      .btn-border:hover{
        border:1px solid #666;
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



                    $sisa_cuti_n1 = $detailPegawai[0]->sisa_cuti_n1;
                    $sisa_cuti_2022 = $detailPegawai[0]->sisa_cuti_2022;
                    $sisa_cuti_2023 = $detailPegawai[0]->sisa_cuti_2023;
                    $piket_cuber= $detailPegawai[0]->piket_cuber;
                    $message_error = $this->session->flashdata('message_error');
                    $message_success = $this->session->flashdata('message_success');
                    

                    $start_date = $this->session->userdata('start_date');
                    $end_date = $this->session->userdata('end_date');
                    $jns_cuti = $this->session->userdata('jns_cuti');

                    if($start_date == ''){
                        $start_date =  date('d-m-Y');
                        $end_date =  date('d-m-Y');
                    }
                  ?>

                   <div class="row px-2">
                    


                      <div class="col-md-8">
                         <h5>List Pengajuan Cuti</h5>

                         <?php echo $message_success ;?>
                         <br>
                        
                         <?php
                              $tahun = 2023;
                             # print_array($my_cuti);
                           
                             $jns_pegawai = $detailPegawai[0]->jns_pegawai;
                              for($a =0; $a < count($my_cuti); $a++){
                                  
                                  $id_cuti = $my_cuti[$a]->id;
                                  $tgl = $my_cuti[$a]->tgl;
                                  $tgl_dari = $my_cuti[$a]->tgl_dari;
                                  $tgl_sampai = $my_cuti[$a]->tgl_sampai;
                                  $id_pegganti = $my_cuti[$a]->id_pengganti;
                                  $status = $my_cuti[$a]->status;
                                  $hari_cuti = $my_cuti[$a]->hari_cuti;


                                  $tahun_cuti = date('Y', strtotime($tgl));


                                  $alasan_cuti = $my_cuti[$a]->alasan_cuti;
                                  $jns_cuti = $my_cuti[$a]->jns_cuti;
                                  $alamat_cuti = $my_cuti[$a]->alamat_cuti;
                                  $no_tlp = $my_cuti[$a]->no_tlp;


                                  $cek_pengganti = $my_cuti[$a]->cek_pengganti;
                                  $check_kapuskel = $my_cuti[$a]->check_kapuskel;
                                  $check_ktu = $my_cuti[$a]->check_ktu;
                                  $check_kapuskec = $my_cuti[$a]->check_kapuskec;
                                  
                                  
                                  $Day_start = date('D', strtotime($tgl_dari));
                                  $Day_end   = date('D', strtotime($tgl_sampai));

                                  if($cek_pengganti==0){
                                      $status_cuti = '<span class="badge badge-warning">Menunggu Approve Pengganti</span>';
                                  }else{
                                      if($check_kapuskel==0){
                                          
                                          if($jns_pegawai=='pns'){
                                              //klo PNS langsung di acc oleh KTU, cek status KTU
                                              if($check_ktu==0){
                                                  $status_cuti = '<span class="badge badge-primary">Menunggu Approve KTU</span>';
                                              }else{
                                                  if($check_kapuskec==0){
                                                      $status_cuti = '<span class="badge badge-primary">Menunggu Approve Kapus Kec.</span>';
                                                  }
                                              }
                                          }else{
                                              $status_cuti = '<span class="badge badge-primary">Menunggu Approve Kapus Kel.</span>';
                                          }
                                          
                                        
                                      }else{

                                          if($check_ktu==0){
                                              $status_cuti = '<span class="badge badge-primary">Menunggu Approve KTU</span>';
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
                                            <th width="200"> Tanggal Pengajuan  </th>
                                            <th><?php echo format_view($tgl);?></th>
                                          </tr>
                                          <tr>
                                            <td> Tanggal Cuti  </td>
                                            <td>Tgl Mulai &nbsp; : <?php echo format_view($tgl_dari);?>  <Br>
                                          Tgl Selesai : <?php echo format_view($tgl_sampai);?></td>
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
                                                <?php 
                                                  if($status==0){
                                                    echo '   <a href="'.base_url().'cuti/edit_cuti/'.$id_cuti.'" class="btn btn-sm btn-border">Ubah</a>
                                                    <button type="button" value="'.$id_cuti.'" class="btn btn-sm btn-border lihat-detail"  data-bs-toggle="modal" data-bs-target="#modalDetailCuti">Lihat Detail</button>
                                                    <button type="button" value="'.$id_cuti.'" class="btn btn-sm btn-danger cancel_cuti float-right" data-bs-toggle="modal" data-bs-target="#exampleModalPopovers">Batalkan</button>';
                                                  }else{
                                                    echo '   <a href="#" class="btn btn-sm disabled">Ubah</a>
                                                    <a href="#" class="btn btn-sm btn-primary">Lihat Detail</a>
                                                    <button type="button" class="btn btn-sm disabled">Batalkan</button>';
                                                  }
                                              ?>
                                              
                                                
                                            </td>
                                          </tr>

                                          
                                        </table>
                                      
                                    </div>

                                    <?php }
                          
                                  }
                                  ?>

                      </div>

                      

                      <div class="col-md-4 border-left">
                      <h5>Buat Pengajuan Cuti</h5>
                          <form method="post" name="search" action="<?php echo base_url(); ?>cuti/check_date">
                          <?php echo $message_error;?>
                                <div> <br>
                                     
                                        <div class="my-2">
                                      

                                                <div class="input-icon" style="width:150px; float:left; margin-right:5px">
                                                      Tanggal Mulai :
                                                    <input class="form-control" name="start_date" placeholder="Select a date" id="datepicker-icon-prepend" value="<?php echo $start_date;?>">
                                                </div>

                                                <div class="input-icon" style="width:150px; float:left">
                                                Tanggal Akhir :
                                                    <input class="form-control" name="end_date"  placeholder="Select a date" id="datepicker-end" value="<?php echo $end_date ;?>">
                                                </div>

                                                <div class="clearfix"></div>

                                                <br>

                                                <div class="mb-3">
                                                    <div class="form-label">Jenis Cuti</div>
                                                    <select class="form-control" name="jns_cuti">
                                                        <option value="1">Cuti Tahunan</option>
                                                        <option value="2">Cuti Besar  </option>
                                                        <option value="3"> Cuti Bersalin</option>
                                                        <option value="4">Cuti Alasan Penting  </option>
                                                        <option value="5">Cuti Sakit  </option>
                                                    </select>
                                                </div>
                                              
                                              <div class="clearfix"></div>
                                                    
                                                
                                            
                                        </div>
                           
                           
                                <button class="btn btn-primary float-right">Selanjutnya </button>
                              

                          </form>
                              
                      </div>
                     
                   </div>

								</div>

                

                  <div class="card-body">
                    <div id="exampleModalPopovers" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalPopoversLabel" aria-hidden="true">
                    
                          <div class="modal-dialog" role="document">
                                  <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalPopoversLabel">Pembatalan Cuti</h5>
                                        <button type="button" class="close tutup-modal" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                      </div>
                                      <div class="modal-body">
                                        <h5>Apakah anda ingin melakukan pembatalan cuti ini?</h5>
                                    
                                    <input type="hidden" name="id_cuti" value="" id="id_cuti">
                                    
                                      </div>
                                        <div class="modal-footer">
                                          <button type="button" class="btn  btn-border tutup-modal" data-dismiss="modal">Tidak, Tutup</button>
                                         <div id="btn_link"></div>
                                        </div>
                                  </div>
  
                       
                        </form>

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
                                  <button type="button" class="btn  btn-border tutup-modal" data-dismiss="modal">Tutup</button>
                                 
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
        document.addEventListener("DOMContentLoaded", function () {
                new Litepicker({
                    element: document.getElementById('datepicker-icon-prepend'),
                    format:"DD-MM-YYYY",
                    buttonText: {
                        previousMonth: `<!-- Download SVG icon from http://tabler-icons.io/i/chevron-left -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg>`,
                        nextMonth: `<!-- Download SVG icon from http://tabler-icons.io/i/chevron-right -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg>`,
                    },
                            setup: (picker) => {

                                picker.on('show', () => {
                                let date = picker.getDate();
                                
                                });

                            }
                    })

        });

        document.addEventListener("DOMContentLoaded", function () {
                new Litepicker({
                    element: document.getElementById('datepicker-end'),
    
                    format:"DD-MM-YYYY",
                    buttonText: {
                        previousMonth: `<!-- Download SVG icon from http://tabler-icons.io/i/chevron-left -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg>`,
                        nextMonth: `<!-- Download SVG icon from http://tabler-icons.io/i/chevron-right -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg>`,
                    },
                            setup: (picker) => {

                                picker.on('show', () => {
                                let date = picker.getDate();
                                if (date) {
                                    date.setMonth(date.getMonth() - 1);
                                    picker.gotoDate(date);
                                }
                                });

                            }
                    })

        });


        $(".cancel_cuti").click(function(){

          var id_cuti = $(this).val();
          var link    = '<a href="<?php echo base_url();?>cuti/cancel_cuti/'+id_cuti+'" class="btn btn-danger w-100"> Ya, Batalkan </a>';

          $("#btn_link").html(link);

        });

        function goToDetail(id_cuti){
          location.href = '<?php echo base_url();?>cuti/detail_cuti/'+id_cuti;
        }

        $(".tutup-modal").click(function(){
           location.reload();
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