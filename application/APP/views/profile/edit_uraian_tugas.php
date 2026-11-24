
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

            table tr td{
                padding: 10px !important;
                font-weight: bold;
            }


            .form-input img {
                width:200px;
                display:none;
                border:1px solid #CCC;
                padding:10px;
                margin-bottom:10px;
            }

            .form-input-uraian{
            
                width: 100%;
                height: 35px;
                margin-left: 30px;
                margin-bottom: 20px;
            }
            .uraian{
                padding:7px 10px;
                width: 80%;
                border: 1px solid #CCC;
            }

            .btn-submit-uraian{
                background-color: #5abf8b;
                padding:7px 10px;
                border:none;
                color: #FFF;
                border: 1px solid #50b581;
              
            }
            .btn-submit-uraian:hover{
                background-color: #50b581;
                border: 1px solid #50b581;
              
            }

            .kategori-tugas{
                padding: 20px;

            }
            .kategori1{
               border: 1px solid #67a0c1;
            } 
            .kategori2{
                border: 1px solid #4dce72;
            }
            .kategori3{
                border: 1px solid orange;
                margin-bottom: 20px;
            }
            .kategori4{
                border: 1px solid #F00;
            }
          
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
             
                .modal-box {
                    position: fixed;
                    left: 50%;
                    top:30%;
                    transform: translate(-50%, -50%);
                    box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
                }
                section.active .show-modal {
                    display: none;
                }
                .overlay {
                    position: fixed;
                    height: 100%;
                    width: 100%;
                    background: rgba(0, 0, 0, 0.3);
                    opacity: 0;
                    pointer-events: none;
                    left: 0;
                    top: 0;
                }
                section.active .overlay {
                    opacity: 1;
                    pointer-events: auto;
                }
                .modal-box {
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    max-width: 500px;
                    width: 100%;
                    padding: 30px 20px;
                    border-radius: 24px;
                    background-color: #fff;
                    opacity: 0;
                    pointer-events: none;
                    transition: all 0.3s ease;
                    transform: translate(-50%, -50%) scale(1.2);
                }
                section.active .modal-box {
                    opacity: 1;
                    pointer-events: auto;
                    transform: translate(-50%, -50%) scale(1);
                }
                .modal-box i {
                    font-size: 20px;
                   
                }
              

                .uraian_tugas{
                    width: 100%;
                    text-align: left;
                    margin-bottom: 20px;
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

         

            $message = $this->session->flashdata('message');

           
            
            $class_alert = '';
            $msg_prefix = '';

          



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

                        


                             <div class="col-xl-12 col-md-12">
                                    
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row align-items-center text-left">
                                            <div class="col-12">
                                                <h5>Uraian Tugas</h5>
                                                <hr>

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

                                                 
                                                <section class="section">
                                                 
                                                    <span class="overlay"></span>

                                                    <div class="modal-box">
                                                        <i class="fa-regular fa-circle-check"></i>

                                                        <div class="uraian_tugas">
                                                          <strong> Uraian Tugas : </strong> 
                                                            <span id="info_uraian" style="text-decoration:underline">sini</span> 

                                                        </div>


                                                        <h6>Apakah anda ingin menghapusnya ?</h6>

                                                       
                                                        <div style="width:100%; text-align: center; margin-top: 30px;">
                                                            <button class="close-btn btn  btn-danger">Batal</button>
                                                            <button class="btn  btn-primary" id="confirm_delete" value="">Iya, Hapus</button>
                                                        </div>
                                                        
                                                      
                                                    </div>
                                                    </section>
                                                <hr>

                                            
                                                    <div class="kategori-tugas kategori1">
                                                      <h5>1. Tugas Pokok</h5>
                                              
                                                        <div class="form-input-uraian">
                                                                <form action="<?php echo base_url();?>profile/insert_uraian_tugas" method="post" id="insert_kategori1">
                                                                    <input type="text" name="uraian_tugas" id="uraian_tugas" placeholder="ketik uraian tugas" class="uraian">
                                                                    <input type="hidden" name="kategori" value="1" class="uraian">
                                                                    <button type="submit" class="btn-submit-uraian">Simpan</button>

                                                                </form>
                                                        </div>
                                                   

                                                        <table class=" table-bordered table-sm" style="width:90%; margin-left:30px" id="kategori1">
                                                    
                                                          

                                                            <?php
                                                            $no = 0;
                                                                for ($i=0; $i < count($uraian_kat1) ; $i++) { 
                                                                    $no = $i+1;
                                                                    $id = $uraian_kat1[$i]->id;
                                                                echo '<tr>
                                                                       
                                                                        <td>'.$no.'.  '.$uraian_kat1[$i]->uraian.'</td>
                                                                        <td style="text-align:center">
                                                                            <button type="button" value="'.$id.'--++--'.$uraian_kat1[$i]->uraian.'" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                                                        </td>
                                                                      </tr>';
                                                                }
                                                            ?>

                                                        </table>
                                                    </div>

                                                    <br>
                                                    
                                                    <div class="kategori-tugas kategori2">
                                                    <h5>2. Tugas Integrasi</h5>

                                                    <div class="form-input-uraian">
                                                                <form action="<?php echo base_url();?>profile/insert_uraian_tugas" method="post" id="insert_kategori2">
                                                                    <input type="text" name="uraian_tugas" id="uraian_tugas2" class="uraian">
                                                                    <input type="hidden" name="kategori" value="2" class="uraian">
                                                                    <button type="submit" class="btn-submit-uraian">Simpan</button>

                                                                </form>
                                                        </div>

                                                        <table class="table-bordered table-sm" style="width:90%; margin-left:30px"  id="kategori2">
                                                    
                                                            <?php
                                                            $no = 0;
                                                                for ($i=0; $i < count($uraian_kat2) ; $i++) { 
                                                                    $no = $i+1;
                                                                echo '<tr>
                                                                    
                                                                        <td>'.$no.'.  '.$uraian_kat2[$i]->uraian.'</td>
                                                                        <td style="text-align:center">
                                                                        <button type="button" value="'.$uraian_kat2[$i]->id.'--++--'.$uraian_kat2[$i]->uraian.'" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                                                        </td>
                                                                    </tr>';
                                                                }
                                                            ?>

                                                        </table>
                                                        </div>
                                                    <br>
                                                    
                                                    <div class="kategori-tugas kategori3">
                                                        <h5>3. Wewenang</h5>

                                                        
                                                        <div class="form-input-uraian">
                                                                    <form action="<?php echo base_url();?>profile/insert_uraian_tugas" method="post" id="insert_kategori3">
                                                                        <input type="text" name="uraian_tugas" id="uraian_tugas3" class="uraian">
                                                                        <input type="hidden" name="kategori" value="3" class="uraian">
                                                                        <button type="submit" class="btn-submit-uraian">Simpan</button>

                                                                    </form>
                                                        </div>
                                                        <table class="table-bordered table-sm" style="width:90%; margin-left:30px"  id="kategori3">
                                                            <?php
                                                                $no = 0;
                                                                        for ($t=0; $t < count($uraian_kat3) ; $t++) { 
                                                                            $no = $t+1;
                                                                            echo '<tr>
                                                                                
                                                                            <td>'.$no.'.  '.$uraian_kat3[$t]->uraian.'</td>
                                                                            <td style="text-align:center">
                                                                            <button type="button" value="'.$uraian_kat3[$t]->id.'--++--'.$uraian_kat3[$t]->uraian.'" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                                                            </td>
                                                                        </tr>';
                                                                        }
                                                            ?>
                                                        </table>

                                                    </div>


                                                    <div class="kategori-tugas kategori4">
                                                    <h5>4. Tanggung Jawab</h5>

                                                    
                                                        <div class="form-input-uraian">
                                                                <form action="<?php echo base_url();?>profile/insert_uraian_tugas" method="post" id="insert_kategori4">
                                                                    <input type="text" name="uraian_tugas" id="uraian_tugas4" class="uraian">
                                                                    <input type="hidden" name="kategori" value="4" class="uraian">
                                                                    <button type="submit" class="btn-submit-uraian">Simpan</button>

                                                                </form>
                                                        </div>

                                                        <table class="table-bordered table-sm" style="width:90%; margin-left:30px"  id="kategori4">
                                                            <?php
                                                                $no = 0;
                                                                        for ($u=0; $u < count($uraian_kat4) ; $u++) { 
                                                                            $no = $u+1;
                                                                            echo '<tr>
                                                                                
                                                                            <td>'.$no.'.  '.$uraian_kat4[$u]->uraian.'</td>
                                                                            <td style="text-align:center">
                                                                            <button type="button" value="'.$uraian_kat4[$u]->id.'--++--'.$uraian_kat4[$u]->uraian.'" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                                                            </td>
                                                                        </tr>';
                                                                        }
                                                            ?>
                                                        </table>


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

    <script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
     
     
     <?php
                  if($message !=''){
                      
                      echo "toastr.success('".$message."');  ";
                  }
          ?>



        


            $(".btn-danger").click(function(){
                $(".section").addClass("active");

                var datamsg = $(this).val();
                var pecah   = datamsg.split("--++--");
                id      = pecah[0];
                var uraian  = pecah[1];

                $("#info_uraian").html(uraian);

            });

            $(".close-btn").click(function(){
                $(".section").removeClass("active");

            });

         


            

            $("#confirm_delete").click(function(){
                $(".modal-box").html("loading");
               

                $.ajax({
                    type: 'POST',
                    url: '<?php echo base_url();?>profile/delete_uraian_tugas',
                    data: 'id='+id,
                    success: function(response) {
                       location.reload();
                    }
                })
                return false;

            });



          $('#insert_kategori1').submit(function() {
            
            var tugas = $("#uraian_tugas").val();

                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: $(this).serialize(),
                    success: function(res) { 
                        $("#uraian_tugas").val("");
                       $("#kategori1").append(res);
                       
                    }
                })
                return false;
            });

            
          $('#insert_kategori2').submit(function() {
            
            var tugas = $("#uraian_tugas2").val();

                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: $(this).serialize(),
                    success: function(res) { 
                        $("#uraian_tugas2").val("");
                       $("#kategori2").append(res);
                       
                    }
                })
                return false;
            });

                
          $('#insert_kategori3').submit(function() {
            
            var tugas = $("#uraian_tugas3").val();

                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: $(this).serialize(),
                    success: function(res) { 
                        $("#uraian_tugas3").val("");
                       $("#kategori3").append(res);
                       
                    }
                })
                return false;
            });

                    
          $('#insert_kategori4').submit(function() {
            
            var tugas = $("#uraian_tugas4").val();

                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: $(this).serialize(),
                    success: function(res) { 
                        $("#uraian_tugas4").val("");
                       $("#kategori4").append(res);
                       
                    }
                })
                return false;
            });
    </script>

</body>

</html>