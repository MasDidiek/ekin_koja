
<!DOCTYPE html>
<html lang="en">

<head>
	<?php $this->load->view('layout/header_meta');?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" integrity="sha512-5A8nwdMOWrSz20fDsjczgUidUBR8liPYU+WymTZP1lmY9G6Oc7HlZv156XqnsgNUzTyMefFTcsFH/tnJE/+xBg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
      
      .alert-danger{
        background: #fdf1f1;
        color:#d73838
    }

    #list_pegawai{
      border:1px solid #DDD;
      padding:5px;
      max-height:200px;
      overflow:scroll;
      display:none;
    }

    .choose_pegawai{
      background: #fffdf9;
      cursor: pointer;
      font-size:13px;
    }

    .choose_pegawai:hover{
      background: #f5f9fd;
      cursor: pointer;
      color:#0a4a96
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
								        	<h5 >Ubah Pengajuan Cuti</h5>
									
                                            <hr>
                                            <?php

                                                $id_cuti =$data_cuti[0]->id;
                                                $tgl =$data_cuti[0]->tgl;
                                                $tgl_dari =$data_cuti[0]->tgl_dari;
                                                $tgl_sampai =$data_cuti[0]->tgl_sampai;
                                                $id_pegganti =$data_cuti[0]->id_pengganti;
                                                $status =$data_cuti[0]->status;
                                                $hari_cuti =$data_cuti[0]->hari_cuti;

                                                $alasan_cuti =$data_cuti[0]->alasan_cuti;
                                                $jns_cuti =$data_cuti[0]->jns_cuti;
                                                $alamat_cuti =$data_cuti[0]->alamat_cuti;
                                                $no_tlp =$data_cuti[0]->no_tlp;


                                                $cek_pengganti =$data_cuti[0]->cek_pengganti;
                                                $check_kapuskel =$data_cuti[0]->check_kapuskel;
                                                $check_ktu =$data_cuti[0]->check_ktu;
                                                $check_kapuskec =$data_cuti[0]->check_kapuskec;

                                                $nama_pengganti =$data_cuti[0]->nama_pengganti;
                                                $nip_pengganti =$data_cuti[0]->nip_pengganti;
                                                $message_error = $this->session->flashdata('message_error');

                                                echo  $message_error ;


                                            ?>

                                         
                                        <form method="post" action="<?php echo base_url();?>cuti/update_data_cuti/<?php echo $id_cuti;?>" id="create_session_pengajuan_cuti"> 
                                                
                                              <div class="col-md-6">                                                         
                                                    <div class="input-icon" style="width:150px; float:left; margin-right:5px">
                                                          Tanggal Mulai :
                                                        <input class="form-control" name="start_date" placeholder="Select a date" id="datepicker-icon-prepend" value="<?php echo $tgl_dari ;?>">
                                                    </div>

                                                    <div class="input-icon" style="width:150px; float:left">
                                                    Tanggal Akhir :
                                                        <input class="form-control" name="end_date"  placeholder="Select a date" id="datepicker-end" value="<?php echo $tgl_sampai ;?>">
                                                    </div>

                                                    <div class="clearfix"></div>

                                                    <br>

                                                    <div class="mb-3">
                                                        <div class="form-label">Jenis Cuti</div>
                                                        <select class="form-control" name="jns_cuti" style="width:300px;">
                                                          <?php 
                                                                    switch ($jns_cuti) {
                                                                        case 1:
                                                                        echo ' <option value="1">Cuti Tahunan</option>';
                                                                        break;
                                                                        case 2:
                                                                            echo '<option value="2">Cuti Besar  </option>';
                                                                        break;
                                                                        case 3:
                                                                            echo '<option value="3"> Cuti Bersalin</option>';
                                                                        break;
                                                                        case 4:
                                                                            echo ' <option value="4">Cuti Alasan Penting  </option>';
                                                                        break;
                                                                        default:
                                                                        echo ' <option value="5">Cuti Sakit  </option>';
                                                                    } 
                                                                ?>
                                                            <option value="1">Cuti Tahunan</option>
                                                            <option value="2">Cuti Besar  </option>
                                                            <option value="3"> Cuti Bersalin</option>
                                                            <option value="4">Cuti Alasan Penting  </option>
                                                            <option value="5">Cuti Sakit  </option>
                                                        </select>
                                                    </div>
                                           
                                         
                                                </div>
                                          <div class="col-md-6">
                                                <div class="form-input">
                                                <label>Pilih Pengganti Selama Cuti  <span class="text-danger">*</span>:</label><br>
                                                
                                                <input type="text" id="myInput" autocomplete="off" name="nama_pengganti" value="<?php echo $nama_pengganti ;?>" placeholder="cari nama pegawai" class="form-control" required autocomplete="off">
                                                <div id="list_pegawai"></div>
                                                </div>
                                                <br>
                                                <div class="form-input">
                                                    <label for="from"> Alasan Cuti  <span class="text-danger">*</span></label> : <br>
                                                    <input type="text" id="alasan_cuti" name="alasan_cuti" class="form-control" value="<?php echo $alasan_cuti ;?>" required autocomplete="off">
                                                </div>
                                                <br>
                                                <div class="form-input">
                                                    <label for="from"> No Telepon  <span class="text-danger">*</span> </label> : <br>
                                                    <input type="text" id="tlp" name="tlp" class="form-control" required style="width: 250px;" value="<?php echo $no_tlp ;?>" autocomplete="off">
                                                </div>
                                                <br>

                                                <div class="form-input">
                                                    <label for="from"> Alamat Selama Cuti  <span class="text-danger">*</span></label> : <br>
                                                    <textarea name="alamat" class="form-control"><?php echo $alamat_cuti ;?></textarea>
                                                </div>
                                            
                                                <br>
                                                <button type="submit" class="btn btn-success float-right">Simpan Perubahan</button>
                                                <div class="clearfix"></div>

                                    </div>
                                </form>
                                <br> <br>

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
                                if (date) {
                                    date.setMonth(date.getMonth() - 1);
                                    picker.gotoDate(date);
                                }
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


        $("#myInput").keydown(function() {
                  var keyword = $(this).val();
                  $("#list_pegawai").show();
                  $.ajax({
                      type: "POST",
                      url: "<?php echo base_url();?>cuti/search_pegawai",
                      data: "keyword=" + keyword,
                      success: function(return_data) {
                          $("#list_pegawai").html(return_data);
                      }
                  });
              });

   
  </script>

</body>

</html>