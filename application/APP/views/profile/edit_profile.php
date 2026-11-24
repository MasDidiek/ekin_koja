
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

            .form-control{
              padding: 5px 10px;
              height: 40px;
              border:1px solid #CCC;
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
            $id_jabatan = $detail_pegawai[0]->id_jabatan;

            $imageProfile = base_url().'uploads/photo_profile/'.$photo;
            $tgl_masuk = $detail_pegawai[0]->tgl_masuk;
            $tmt = $detail_pegawai[0]->tmt;
            $puskesmas = $detail_pegawai[0]->puskesmas;
            $id_validator = $detail_pegawai[0]->id_validator;
            $id_pendidikan = $detail_pegawai[0]->id_pendidikan;
            $rumpun_kerja = $detail_pegawai[0]->rumpun_kerja;
       
            $detValidtor = $this->master_model->getDetValidator($id_validator);
            $validator   = $detValidtor[0]->nama;
            
            $nip = $detail_pegawai[0]->nip;

            $sel = 'selected="selected"';

    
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




            $jns_kel = $detail_pegawai[0]->jns_kel;
       
            $status_pernikahan = $detail_pegawai[0]->status_pernikahan;

        
            $tgl_lahir = $detail_pegawai[0]->tgl_lahir;

            $gp = $detail_pegawai[0]->gaji_pokok;
            $pengkalian = $detail_pegawai[0]->pengkalian;
            $tkd =  $gp* $pengkalian;


            $msg_update = $this->session->flashdata('success_update');

         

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

                                 <div class="col-lg-4">

                                        <!-- user contact card left side start -->
                                        <div class="card">

                                            <div class="card-header contact-user">
                                                <center>
                                                     <img class="img-circle" src="<?php echo $imageProfile;?>" alt="contact-user"> <br><br>

                                                        
                                                    
                                                      <form method="post" action="<?php echo base_url();?>profile/upload_image_profile/<?php echo $nip;?>" enctype="multipart/form-data">
                                                        <div class="form-input">
                                                             <div class="preview">
                                                                <img id="file-ip-1-preview">

                                                                <button type="submit" class="btn btn-sm btn-info mb-4" style="display: none;" id="btn_upload">
                                                             <i class="feather mr-2 icon-upload"></i>  Upload Photo</button>
                                                                <label for="file-ip-1"><i class="feather mr-2 icon-edit"></i> Change Photo</label>
                                                                <input type="file" name="imageUpload" id="file-ip-1" accept="image/*" onchange="showPreview(event);">
                                                            </div>

                                                           
                                                        </div>

                                                      </form>
                                                        
      

                                                        <div style="font-size:18px"><?php echo $nama;?></div>
                                                        <h5></h5><?php echo $nip;?></h5> <br><br>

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
                                                <h5 class="card-title">Data Penggajian/Tunjangan</h5>

                                            </div>
                                            <div class="card-block">
                                                <table class="table table-borderless">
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
                                                <h5>MY PROFILE &nbsp; / Edit Profile</h5>
                                               

                                          
                                                
                                                <hr>
                                      


                                     <form action="<?php echo base_url();?>profile/update_profile" method="post">
                                                <a href="<?php echo base_url();?>profile/my_profile" class="btn btn-sm btn-danger  float-left">
                                                <i class="fa fa-reply"></i> Kembali</a>

                                                <button type="submit" class="btn btn-success btn-sm  float-right"><i class="feather icon-check-square m-r-5"></i> Simpan Perubahan</button>
                                                <i class="fa fa-floppy-disk"></i> </button>
                                                <div class="clearfix"></div>


                                                <br> <br>

                                                  <input type="hidden" name="tgl_masuk" value="<?php echo $tgl_masuk;?>">
                                                  <input type="hidden" name="tmt" value="<?php echo $tgl_masuk;?>">

                                                    <table class="table table-sm table-borderless">
                                                        <tr>
                                                            <td width="200">Nama</td>
                                                            <td  width="20">:</td>
                                                            <td>
                                                              <input type="text" name="nama" class="form-control" value="<?php echo $nama;?>"></td>
                                                        </tr>
                                                        <tr>
                                                            <td width="200">NIP</td>
                                                            <td  width="20">:</td>
                                                            <td><input type="text" name="nip" readonly class="form-control" value="<?php echo $nip;?>"></td>
                                                        </tr>
                                                        <tr>
                                                            <td width="200">Jabatan</td>
                                                            <td  width="20">:</td>
                                                            <td>
                                                             <select name="id_jabatan"  class="form-control">
                                                              <?php
                                                                for ($j=0; $j < count($mst_jabatan) ; $j++) { 
                                                                  $id_jab = $mst_jabatan[$j]->id;
                                                                  $jabatan = $mst_jabatan[$j]->nama;

                                                                  if($id_jab==$id_jabatan){
                                                                    echo '<option value="'.$id_jab.'" selected>'.$jabatan.'</option>';
                                                                  }else{
                                                                    echo '<option value="'.$id_jab.'">'.$jabatan.'</option>';
                                                                  }

                                                                  
                                                                }
                                                              ?>

                                                             </select>  
                                                         </td>
                                                        </tr>

                                                        <tr>
                                                          <td>Rumpun Kerja</td>
                                                          <td>:</td>
                                                          <td>
                                                              
                                                                  <select name="rumpun_kerja" class="form-control">

                                                                      <option value="ukp" <?php if ($rumpun_kerja == 'ukp') {
                                                                                          echo $sel;
                                                                                      } ?>>UKP</option>
                                                                      <option value="ukm" <?php if ($rumpun_kerja == 'ukm') {
                                                                                          echo $sel;
                                                                                      } ?>>UKM</option>
                                                                      <option value="admen" <?php if ($rumpun_kerja == 'admen') {
                                                                                          echo $sel;
                                                                                      } ?>>ADMEN</option>


                                                              </select>
                                                          </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="200">Lokasi Kerja</td>
                                                            <td  width="20">:</td>
                                                            <td>
                                                            <select name="id_puskesmas"  class="form-control">
                                                              <?php
                                                                for ($j=0; $j < count($mst_puskesmas) ; $j++) { 
                                                                  $id_puskes = $mst_puskesmas[$j]->id_puskesmas;
                                                                  $nama_puskes = $mst_puskesmas[$j]->nama;

                                                                  if($puskesmas==$nama_puskes){
                                                                    echo '<option value="'.$id_puskes.'" selected>'.$nama_puskes.'</option>';
                                                                  }else{
                                                                    echo '<option value="'.$id_puskes.'">'.$nama_puskes.'</option>';
                                                                  }

                                                                  
                                                                }
                                                              ?>

                                                             </select>  
                                                            </td>
                                                        </tr>
                                                    
                                                        <tr>
                                                            <td width="200">Atasan/Validator</td>
                                                            <td  width="20">:</td>
                                                            <td>
                                                            <select name="id_validator"  class="form-control">
                                                              <?php
                                                                for ($j=0; $j < count($listValidator) ; $j++) { 
                                                                  $id_atasan = $listValidator[$j]->id_validator;
                                                                  $nama_atasan = $listValidator[$j]->nama;

                                                                  if($id_atasan==$id_validator){
                                                                    echo '<option value="'.$id_atasan.'" selected>'.$nama_atasan.'</option>';
                                                                  }else{
                                                                    echo '<option value="'.$id_atasan.'">'.$nama_atasan.'</option>';
                                                                  }

                                                                  
                                                                }
                                                              ?>

                                                             </select>    
                                                           </td>
                                                        </tr>

                                                        

                                                        <tr>
                                                            <td width="200">Jam Kerja</td>
                                                            <td  width="20">:</td>
                                                            <td>
                                                            
                                                            <?php


                                                              if($shift==0){
                                                                echo ' <input type="radio" name="jam_kerja" value="0" checked> Non Shift / Reguler
                                                                 &nbsp;&nbsp;&nbsp;&nbsp;
                                                                 <input type="radio" name="jam_kerja" value="1">  Shift';
                                                              }else{
                                                                echo ' <input type="radio" name="jam_kerja" value="0" > Non Shift / Reguler
                                                                &nbsp;&nbsp;&nbsp;&nbsp;
                                                                <input type="radio" name="jam_kerja" value="1" checked>  Shift';
                                                              }
                                                            ?>
                                                           
                                                           
                                                          </td>
                                                        </tr>

                                                        <tr>
                                                            <td width="200">Tempat Tanggal Lahir</td>
                                                            <td  width="20">:</td>
                                                            <td>
                                                            <input type="text" name="kota_lahir" class="form-control float-left mr-2" value="<?php echo $detail_pegawai[0]->kota_lahir;?>" style="width:40%">
                                                            <input type="text" name="tgl_lahir" class="form-control float-left" value="<?php echo format_view($tgl_lahir);?>" style="width:120px">
                                                            
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="200">Jenis Kelamin</td>
                                                            <td  width="20">:</td>
                                                            <td>
                                                               
                                                            <?php

                                                             
                                                                if($jns_kel==1){
                                                                  echo ' <input type="radio" name="jns_kel" value="1" checked> Laki-laki
                                                                  &nbsp;&nbsp;&nbsp;&nbsp;
                                                                  <input type="radio" name="jns_kel" value="2">  Perempuan';
                                                                }else{
                                                                  echo ' <input type="radio" name="jns_kel" value="1" > Laki-laki
                                                                  &nbsp;&nbsp;&nbsp;&nbsp;
                                                                  <input type="radio" name="jns_kel" value="2" checked>  Perempuan';
                                                                }
                                                                ?>  
                                                          </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="200">Pendidikan / Jurusan</td>
                                                            <td  width="20">:</td>
                                                            <td>
                                                               
                                                              <select name="id_pendidikan" readonly  class="form-control mr-2 float-left"  style="width:200px">
                                                                <?php
                                                                  for ($j=0; $j < count($list_pendidikan) ; $j++) { 
                                                                    $id_pend = $list_pendidikan[$j]->id;
                                                                    $nama_pend = $list_pendidikan[$j]->pendidikan;

                                                                    if($id_pendidikan==$id_pend){
                                                                      echo '<option value="'.$id_pend.'" selected>'.$nama_pend.'</option>';
                                                                    }else{
                                                                      echo '<option value="'.$id_pend.'">'.$nama_pend.'</option>';
                                                                    }

                                                                    
                                                                  }
                                                                ?>

                                                              </select>  

                                                              <input type="text" name="jurusan" class="form-control float-left" value="<?php echo $detail_pegawai[0]->jurusan;?>" style="width:300px" placeholder="cth: Akutansi, Keperawatan">
                                                              
                                                        </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="200">Nama Sekolah/Perguruan Tinggi Terakhir</td>
                                                            <td  width="20">:</td>
                                                            <td>
                                                              <input type="text" name="nama_sekolah" class="form-control" placeholder="Cth : Universitas Indonesia, SMAN 40 Jakarta" value="<?php echo $detail_pegawai[0]->nama_sekolah;?>"></td>
                                                        </tr>


                                                        <tr>
                                                            <td width="200">Status Perkawinan</td>
                                                            <td  width="20">:</td>
                                                            <td>
                                                         
                                                            <?php
                                                              if($status_pernikahan==0){
                                                                echo ' <input type="radio" name="status_kawin" value="0" checked> Belum Menikah
                                                                 &nbsp;&nbsp;&nbsp;&nbsp;
                                                                 <input type="radio" name="status_kawin" value="1">  Menikah  &nbsp;&nbsp;&nbsp;&nbsp;
                                                                 <input type="radio" name="status_kawin" value="2">  Duda/Janda
                                                                 ';
                                                                 
                                                              }else if($status_pernikahan==1){
                                                                echo ' <input type="radio" name="status_kawin" value="0"> Belum Kawin
                                                                &nbsp;&nbsp;&nbsp;&nbsp;
                                                                <input type="radio" name="status_kawin" value="1" checked>  Menikah  &nbsp;&nbsp;&nbsp;&nbsp;
                                                                <input type="radio" name="status_kawin" value="2">  Duda/Janda
                                                                ';
                                                              }else{
                                                                echo ' <input type="radio" name="status_kawin" value="0"> Belum Kawin
                                                                &nbsp;&nbsp;&nbsp;&nbsp;
                                                                <input type="radio" name="status_kawin" value="1">  Menikah  &nbsp;&nbsp;&nbsp;&nbsp;
                                                                <input type="radio" name="status_kawin" value="2" checked>  Duda/Janda
                                                                ';
                                                              }
                                                            ?>
                                                          </td>
                                                        </tr>

                                                        
                                                        <tr>
                                                            <td width="200">No KTP</td>
                                                            <td  width="20">:</td>
                                                            <td>
                                                            <input type="text" name="ktp" class="form-control" value="<?php echo $detail_pegawai[0]->no_ktp;?>">
                                                          </td>
                                                        </tr>

                                                        
                                                        <tr>
                                                            <td width="200">No NPWP</td>
                                                            <td  width="20">:</td>
                                                            <td>
                                                            <input type="text" name="npwp" class="form-control" value="<?php echo $detail_pegawai[0]->npwp;?>">
                                                          </td>
                                                        </tr>
                                                           
                                                        <tr>
                                                            <td width="200">No Rekening</td>
                                                            <td  width="20">:</td>
                                                            <td>
                                                            <input type="text" name="no_rekening" class="form-control" value="<?php echo $detail_pegawai[0]->no_rekening;?>"></td>
                                                        </tr>
                                                        <tr>
                                                            <td width="200">No Hanphone/Tlp</td>
                                                            <td  width="20">:</td>
                                                            <td>
                                                            <input type="text" name="no_hp" class="form-control" value="<?php echo $detail_pegawai[0]->no_hp;?>"></td>
                                                        </tr>
                                                        <tr>
                                                            <td width="200">Email</td>
                                                            <td  width="20">:</td>
                                                            <td>
                                                            <input type="text" name="email" class="form-control" value="<?php echo $detail_pegawai[0]->email;?>"></td>
                                                        </tr>
                                                    </table>

                                                    <?php #print_array($detail_pegawai);?>

                                                    <center>
                                            <button type="submit" class="btn btn-success">
                                              <i class="feather icon-check-square m-r-5"></i> Simpan Perubahan</button>
                                                <i class="fa fa-floppy-disk"></i></button>
                                            </center>
                                            </div>


                                       
                                          
                                            </form>    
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