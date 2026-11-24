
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
									<h5 >Pengajuan Cuti</h5>
									
                                            <hr>
                                            <?php



                                                $sisa_cuti_n1 = $detailPegawai[0]->sisa_cuti_n1;
                                                $sisa_cuti_2022 = $detailPegawai[0]->sisa_cuti_2022;
                                                $sisa_cuti_2023 = $detailPegawai[0]->sisa_cuti_2023;
                                                $piket_cuber= $detailPegawai[0]->piket_cuber;
                                                $message_error_pengganti = $this->session->flashdata('message_error_pengganti');
                                                $message_error = $this->session->flashdata('message_error');
                                                $message = $this->session->flashdata('message');
                                                $start_date = $this->session->userdata('start_date');
                                                $end_date = $this->session->userdata('end_date');
                                                $jns_cuti = $this->session->userdata('jns_cuti');
                                                $jumlh_hari_cuti = $this->session->userdata('jumlah_hari_cuti');
                                                $list_hari_cuti = $this->session->userdata('list_hari_cuti');

                                                $nama_pengganti = $this->session->userdata('nama_pengganti');
                                                $alasan_cuti = $this->session->userdata('alasan_cuti');
                                                $tlp = $this->session->userdata('tlp');
                                                $alamat = $this->session->userdata('alamat');

                                                
                                                if($start_date == ''){
                                                    $start_date =  date('d-m-Y');
                                                    $end_date =  date('d-m-Y');
                                                }


                                            ?>

                                            <div class="row px-2">
                                                


                                                <div class="col-md-8">
                                                  
                                                <table>
                                                        <tr>
                                                            <td width="150">Tanggal Dari</td>
                                                            <td width="20">:</td>
                                                            <td><?php echo  format_full($start_date);?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Tanggal Sampai</td>
                                                            <td>:</td>
                                                            <td><?php echo format_full($end_date);?></td>
                                                        </tr>
                                                        <tr valign="top">
                                                            <td>Lama Cuti</td>
                                                            <td>:</td>
                                                            <td><?php echo $jumlh_hari_cuti.' Hari';
                                                                if($jns_cuti != 3){
                                                                    echo '
                                                                            <br>
                                                                            <ol style="margin-left:20px; font-size:12px; margin-top:10px;"> ';
                                                                                for ($i=0; $i < $jumlh_hari_cuti; $i++) { 
                                                                                    $tgl_cuti = $list_hari_cuti[$i];
                                                                                    $hari = date('D', strtotime($tgl_cuti));
                                                            
                                                            
                                                                                echo ' <li>'.format_hari($hari).', '.format_view($tgl_cuti).'</li>';
                                                            
                                                                                }
                                                                            
                                                                            echo '</ol>';
                                                                        }
                                                        
                                                                        ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Jenis Cuti</td>
                                                            <td>:</td>
                                                            <td>
                                                                <?php 
                                                                switch ($jns_cuti) {
                                                                    case 1:
                                                                        echo 'Cuti Tahunan';
                                                                        break;
                                                                    case 2:
                                                                        echo 'Cuti Besar';
                                                                        break;
                                                                    case 3:
                                                                        echo 'Cuti Bersalin';
                                                                        break;
                                                                    case 4:
                                                                        echo 'Cuti Alasan Penting';
                                                                        break;
                                                                    default:
                                                                    echo 'Cuti Sakit';
                                                                    } 
                                                                ?>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td>Pengganti Cuti</td>
                                                            <td>:</td>
                                                            <td><?php echo  $nama_pengganti ;?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Alasan Cuti</td>
                                                            <td>:</td>
                                                            <td><?php echo  $alasan_cuti ;?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>No Telepon</td>
                                                            <td>:</td>
                                                            <td><?php echo  $tlp ;?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Alamat Selama Cuti</td>
                                                            <td>:</td>
                                                            <td><?php echo  $alamat ;?></td>
                                                        </tr>
                                                        
                                                        </table> 
                                            
                                            <hr>
                                         
                                            <h5>Pendelegasian Tugas</h5>
                
                                                <form method="post" action="<?php echo base_url();?>cuti/simpan_pengajuan_cuti" id="simpan_pengajuan_cuti">
                                                        

                                                        <div class="form-input">
                                                        <?php 
                                                            for ($i = 0; $i < 4; $i++) {
                                                                echo ' <div class="form-input">
                                                                                    <label for="from">Tugas ' . ($i + 1) . '</label> : <br>
                                                                                    <input type="text"  name="tugas[]" class="form-control" required> <br> 
                                                                                    </div>';
                                                            }

                                                            ?>
                                                        </div>
                                                    
                                                        <button type="submit" class="btn btn-success float-right">Simpan Pengajuan Cuti</button>
                                                        <div class="clearfix"></div>
                                                    </form>
                                                    <br>
                                           
                        </div>

                      <div class="col-md-4 border-left">
                      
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
                           
                           
                                <button class="btn btn-primary float-right">Ubah Tanggal </button>
                              

                          </form>
                              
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