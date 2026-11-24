
<!DOCTYPE html>
<html lang="en">

<head>
	<?php $this->load->view('layout/header_meta');?>
    <style>
        .img-circle{
            border-radius:50%;
            height: 150px;
            width: 150px;
        }

        .form-upload-pp{
            background-color: #EEE;
            display: none;
        }

          .center {
                height:100%;
                display:flex;
                align-items:center;
                justify-content:center;

            }
           
            .form-input label {
                width:150px;
                padding:5px;
                background:#FFF;
                cursor: pointer;
                color:#3fbe9d;
                border-radius: 3px;
               
             
            }
            .form-input input {
             display:none;
            }



            .form-input img {
                width:200px;
                display:none;
                border:1px solid #CCC;
                padding:10px;
                margin-bottom:10px;
            }

                .alert{
                    background: #aeefc9;
                    padding: 20px 40px;
                    min-width: 420px;
                    position: absolute;
                    right: 0;
                    top: 10px;
                    border-radius: 4px;
                    border-left: 8px solid #54b77c;
                    overflow: hidden;
                    opacity: 0;
                    pointer-events: none;
                }

                .alert-success2{
                    background: #aeefc9;
                    border-left: 8px solid #54b77c;
                    color:#349341;
                }

                .alert-danger2{
                    background: #fde5e1;
                    border-left: 8px solid #eb9c90;
                    color:#900;
                }

                .alert .fa-exclamation-circle{
                    position: absolute;
                    left: 20px;
                    top: 50%;
                    transform: translateY(-50%);
                    font-size: 30px;
                }
                .alert .msg{
                    padding: 0 20px;
                    font-size: 14px;
                }
                .alert .close-btn{
                    position: absolute;
                    right: 0px;
                    top: 50%;
                    transform: translateY(-50%);
                    background: #f1bfb8;
                    padding: 20px 18px;
                    cursor: pointer;
                }
                .alert .close-btn:hover{
                 background: #ffc766;
                }
                .alert .close-btn .fas{
                    font-size: 22px;
                    line-height: 40px;
                }



                .alert.showAlert{
                    opacity: 1;
                    pointer-events: auto;
                }
                .alert.show{
                animation: show_slide 1s ease forwards;
                }
                @keyframes show_slide {
                0%{
                    transform: translateX(100%);
                }
                40%{
                    transform: translateX(-10%);
                }
                80%{
                    transform: translateX(0%);
                }
                100%{
                    transform: translateX(-10px);
                }
                }
                .alert.hide{
                 animation: hide_slide 1s ease forwards;
                }
                @keyframes hide_slide {
                0%{
                    transform: translateX(-10px);
                }
                40%{
                    transform: translateX(0%);
                }
                80%{
                    transform: translateX(-10%);
                }
                100%{
                    transform: translateX(100%);
                }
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

        <?php 

#print_array($detail_pegawai);
            $photo = $detail_pegawai[0]->photo;
            $nama = $detail_pegawai[0]->nama;
            $shift = $detail_pegawai[0]->shift;
          

            $nama = strtolower($nama);
            $nama = ucwords($nama);
            $nama_jabatan = $detail_pegawai[0]->jabatan;

            $imageProfile = base_url().'uploads/photo_profile/'.$photo;
            $tgl_masuk = $detail_pegawai[0]->tgl_masuk;
            $puskesmas = $detail_pegawai[0]->puskesmas;
            $nip = $detail_pegawai[0]->nip;

    
            $imageProfile = base_url().'uploads/photo_profile/'.$photo;

            $existFile = false;
            $fileImage_thumb 	= './uploads/photo_profile/'.$photo;
            if (file_exists($fileImage_thumb))
            {
                $existFile = true;
            }
            
            
            if($photo == '' || $existFile==false){
                $imageProfile = base_url().'new_assets/images/doctor_male.png';
            }

            $msg_password = $this->uri->segment(3);
            $class_alert = '';
            $msg_prefix = '';

            if($msg_password <> ''){

                if($msg_password=='success'){
                    $class_alert = 'alert-success2';
                    $msg_prefix = '<strong>Success!! </strong>';
                    $msg = 'Password baru berhasil update';
                }else if($msg_password=='error_pass'){
                  $class_alert = 'alert-danger2';
                  $msg_prefix = '<strong>Gagal!! </strong>';
                  $msg = 'Password lama salah';
                }else{
                    $class_alert = 'alert-danger2';
                    $msg_prefix = '<strong>Gagal!! </strong>';
                    $msg = 'Password baru tidak cocok';
                }
                
            }



            $masa_kerja_detail = $detail_pegawai[0]->masa_kerja_detail;
            $explod = explode("-", $masa_kerja_detail);
            $masa_kerja = $explod[0].' Tahun '.$explod[1].' bulan';

            $jns_kel = $detail_pegawai[0]->jns_kel;
            if($jns_kel== 1){
                $jns_kelamin= 'Laki-laki';
            }else{
                $jns_kelamin = 'Perempuan';
            }

            $status_pernikahan = $detail_pegawai[0]->status_pernikahan;

            if($status_pernikahan== 1){
                $status_kawin= 'Belum Menikah';
            }else{
                $status_kawin = 'Menikah';
            }

            $tgl_lahir = $detail_pegawai[0]->tgl_lahir;

            $gp = $detail_pegawai[0]->gaji_pokok;
            $pengkalian = $detail_pegawai[0]->pengkalian;
            $tkd =  $gp* $pengkalian;


            if($shift== 1){
                $jam_kerja = 'Shift';
            }else{
                $jam_kerja = 'Reguler';
            }

         

            ?>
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
								<li class="breadcrumb-item"><a href="#!">My Profile</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
			<!-- [ breadcrumb ] end -->
			<!-- [ Main Content ] start -->



			    <div class="row">

                            <div class="alert <?php echo $class_alert;?> hide">
                                    <span class="fas fa-exclamation-circle"></span>
                                    <span class="msg"><?php echo $msg_prefix;?>. <?php echo $msg;?></span>
                                    <div class="close-btn">
                                        <span class="fas fa-times"></span>
                                    </div>
                                </div>
                

                                 <div class="col-lg-4">

                                        <!-- user contact card left side start -->
                                        <div class="card">

                                            <div class="card-header contact-user">
                                                <center>
                                                     <img class="img-circle" src="<?php echo $imageProfile;?>" alt="contact-user"> <br><br>

                                                        
                                                    
      

                                                        <h4><?php echo $nama;?></h4>
                                                        <h5><?php echo $nip;?></h5> <br><br>

                                                        <?php echo  $nama_jabatan;?> @ <span class="text-primary"><?php echo $puskesmas;?></span>

                                                        <p>
                                                        Tanggal Masuk (TMT) : <br>
                                                            <strong><?php echo format_slash($tgl_masuk );?></strong>
                                                        </p>
                                                        

                                                </center>
                                            </div>
                                           
                                          
                                        </div>
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title">Data Penggajian/Tunjangan</h4>

                                            </div>
                                            <div class="card-block">
                                                <table class="table">
                                                    <tr>
                                                        <td> Gaji Pokok :</td>
                                                        <td align="right"><strong><?php echo rupiah($detail_pegawai[0]->gaji_pokok);?></strong></td>
                                                    </tr>
                                                    <tr>
                                                        <td> Pengkalian:</td>
                                                        <td align="right"><strong><?php echo $detail_pegawai[0]->pengkalian;?>x</strong></td>
                                                    </tr>

                                                    <tr>
                                                        <td> Tunjangan Pokok :</td>
                                                        <td align="right"><strong><?php echo rupiah($tkd);?></strong></td>
                                                    </tr>
                                                </table>
                                                
                                               <?php    
                                               
                               
                                        //{unlink($fileImage_thumb);}
                                        
                           
                                             ?>
                                            </div>
                                        </div>
                                        <!-- user contact card left side end -->
                                    </div>


                             <div class="col-xl-8 col-md-12">
                                    
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row align-items-center text-left">
                                            <div class="col-12">
                                                <h5>Change Password</h5>
                                                
                                                <hr>
                                                <form method="post" name="search" action="<?php echo EKIN;?>profile/change_password_process">
                                                    <label class="label">Password Saat ini</label>
                                                    <input type="password" name="password_old" class="form-control" autocomplete="off"  placeholder="masukkan password lama" required>
                                                    <br>
                                                      <label class="label">Password Baru</label>
                                                    <input type="password" name="password2" class="form-control"  placeholder="masukkan password baru" required>
                                                      <br>
                                                      <label class="label">Ulangi Password Baru</label>
                                                    <input type="password" name="password3" class="form-control"  placeholder="ulangi password baru" required>
                                                    <br><br>
                                                    <button type="submit" class="btn btn-success">Simpan</button>
                                                
                                              </form>
                                
                                                    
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

  
  <script>
     

            $(document).ready(function(){

                <?php

                        if( $msg_password <> ''){
                ?>

                        $('.alert').addClass("show");
                        $('.alert').removeClass("hide");
                        $('.alert').addClass("showAlert");


                        setTimeout(function(){
                            $('.alert').removeClass("show");
                            $('.alert').addClass("hide");
                        },5000);
                        });

                        
                        $('.close-btn').click(function(){
                        $('.alert').removeClass("show");
                        $('.alert').addClass("hide");

                <?php } ?>
            });
    </script>

</body>

</html>