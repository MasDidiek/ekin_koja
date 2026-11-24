
<!DOCTYPE html>
<html lang="en">

<head>
	<?php $this->load->view('layout/header_meta');?>
    <style>

        .card {
            box-shadow: 0 2px 1px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            transition: box-shadow 0.2s ease-in-out;
            border-top: 3px solid #EEE;
            padding:10px 15px;
            font-family:'Inter Var', BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
        }

        .btn-round{
            border-radius:5px;
            font-size:14px;
            font-weight:600;
        }
        
        .btn-border{
            border:1px solid #DDD;
            background:#F8F8F8;
            color:#666;
           
        }
        .img-circle{
            border-radius:20%;
            height: 100px;
            width: 100px;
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
            $rumpun_kerja = $detail_pegawai[0]->rumpun_kerja;
            $id_validator = $detail_pegawai[0]->id_validator;

            $detValidtor = $this->master_model->getDetValidator($id_validator);
            $validator   = $detValidtor[0]->nama;
            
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

            $msg_update = $this->session->flashdata('success_update');
            $msg_upload = $this->session->flashdata('msg_upload');

           
            
            $class_alert = '';
            $msg_prefix = '';

            if($msg_upload <> ''){

                if($msg_upload=='success'){
                    $class_alert = 'alert-success2';
                    $msg_prefix = '<strong>Success!! </strong>';
                    $msg_upload = 'Photo profile berhasil diubah';
                }else{
                    $class_alert = 'alert-danger2';
                    $msg_prefix = '<strong>Gagal!! </strong>';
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

            if($status_pernikahan== 0){
                $status_kawin= 'Belum Menikah';
            }else if($status_pernikahan== 1){
                $status_kawin = 'Menikah';
            }
            else{
                $status_kawin = 'Duda/Janda';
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

         
            $sel = 'selected="selected"';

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
                    <div class="col-lg-12">
                        <div class="card">
                              <div class="card-header">
                              <h5>My Profile</h5> 

                            </div>
                             <div class="card-block">
                            
                                        <a href="<?php echo base_url();?>profile/my_profile" class="btn btn-round btn-border btn-sm">My Profile</a>
                                        <a href="#" class="btn btn-round btn-border  btn-sm">Data Capaian</a>
                                        <a href="<?php echo base_url();?>profile/uraian_tugas" class="btn btn-round btn-primary  btn-sm">Uraian Tugas</a>
                                        <a href="<?php echo base_url();?>profile/strsip" class="btn  btn-round btn-border  btn-sm">SIP/STR</a>


                                        <hr>

                                        <h5><?php echo $nama;?> <br>
                                        <small><?php echo $nip;?> | 
                                        <?php echo  $nama_jabatan;?> </small>@ <span class="text-primary"><?php echo $puskesmas;?></span>
                                        </h5>
                                     

                                     
                                       <hr>

                                         <h3>Uraian Tugas</h3>
                                         <a href="<?php echo base_url();?>profile/edit_uraian_tugas" class="btn   btn-outline-info">
                                                <i class="fa fa-edit"></i> Input / Edit Uraian Tugas</a>

                                                <a href="<?php echo base_url();?>profile/print_uraian_tugas" class="btn  btn-outline-secondary mr-2">
                                                <i class="fa fa-print"></i> Print Uraian Tugas</a>

                                                <a href="<?php echo base_url();?>profile/print_uraian_tugas2" class="btn  btn-outline-secondary mr-2">
                                                <i class="fa fa-print"></i> Print Uraian Tugas Halaman 2</a>


                                         <br>     <br>

                                         

                                       <div class="row">
                                            <div class="col-md-12">
                                                
                                                 <div class="mb-3">
                                                 <?php #print_array($detail_pegawai);?>


                                                            <h5>1. Tugas Pokok</h5>
                                                            <ol>
                                                                <?php
                                                                    for ($i=0; $i < count($uraian_kat1) ; $i++) { 
                                                                    echo '<li>'.$uraian_kat1[$i]->uraian.'</li>';
                                                                    }
                                                                ?>
                                                                

                                                            </ol>

                                                            <br>

                                                            <h5>2. Tugas Integrasi</h5>
                                                            <ol>
                                                            <?php
                                                                    for ($i=0; $i < count($uraian_kat2) ; $i++) { 
                                                                    echo '<li>'.$uraian_kat2[$i]->uraian.'</li>';
                                                                    }
                                                                ?>
                                                                
                                                            </ol>

                                                            <br>

                                                            <h5>3. Wewenang</h5>
                                                            <ol>
                                                            <?php
                                                                    for ($i=0; $i < count($uraian_kat3) ; $i++) { 
                                                                    echo '<li>'.$uraian_kat3[$i]->uraian.'</li>';
                                                                    }
                                                                ?>
                                                            </ol>

                                                            <h5>4. Tanggung Jawab</h5>

                                                            <ol>
                                                            <?php
                                                                    for ($a=0; $a < count($uraian_kat4) ; $a++) { 
                                                                    echo '<li>'.$uraian_kat4[$a]->uraian.'</li>';
                                                                    }
                                                                ?>
                                                            </ol>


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