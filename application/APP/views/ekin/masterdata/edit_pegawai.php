<!DOCTYPE html>
<html>

<head>
	<?php $this->load->view('ekin/master/meta');?>
</head>
<?php  $err= $this->uri->segment(3);?>

 <script src="https://code.jquery.com/jquery-1.12.4.js"></script>

<body class="theme-red">
    <!-- Page Loader -->
 <div class="page-loader-wrapper">
        <div class="loader">
            <div class="preloader">
                <div class="spinner-layer pl-red">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
            </div>
            <p>Please wait...</p>
        </div>
    </div>
    <!-- #END# Page Loader -->
    <!-- Overlay For Sidebars -->
  <!--  <div class="overlay"></div>-->
    <!-- #END# Overlay For Sidebars -->
    <!-- Search Bar -->
    <div class="search-bar">
        <div class="search-icon">
            <i class="material-icons">search</i>
        </div>
        <input type="text" placeholder="START TYPING...">
        <div class="close-search">
            <i class="material-icons">close</i>
        </div>
    </div>
    <!-- #END# Search Bar -->
    <!-- Top Bar -->
    <nav class="navbar">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="javascript:void(0);" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse" aria-expanded="false"></a>
                <a href="javascript:void(0);" class="bars"></a>
                <a class="navbar-brand" href="index.html">E-KINERJA CILINCING</a>
            </div>
            <div class="collapse navbar-collapse" id="navbar-collapse">
                <ul class="nav navbar-nav navbar-right">
                    <!-- Call Search -->
                    <li><a href="javascript:void(0);" class="js-search" data-close="true"><i class="material-icons">search</i></a></li>
                    <!-- #END# Call Search -->

                    <!-- #END# Tasks -->
                    <li class="pull-right"><a href="javascript:void(0);" class="js-right-sidebar" data-close="true"><i class="material-icons">more_vert</i></a></li>
                </ul>
            </div>
        </div>
    </nav>
    <?php $this->load->view('ekin/master/left_sidebar');?>



    <section class="content">
        <div class="container-fluid">
            <div class="block-header">
                <h2>DASHBOARD</h2>
            </div>


            <div class="row clearfix">
                <!-- Task Info -->
                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-12">
                    <div class="card">
                        <div class="header">
                            <h2>EDIT DATA  PEGAWAI</h2>

								<?php
                                    $id_pegawai = $data_edit[0]->id_pegawai;
                                    $nama = $data_edit[0]->nama;
                                    $tgl_masuk = $data_edit[0]->tgl_masuk;
                                    $jabatan = $data_edit[0]->jabatan;
                                    $status = $data_edit[0]->status;
                                    $pendidikan = $data_edit[0]->pendidikan;

                                    $NIP = $data_edit[0]->nip;
									$nrk = $data_edit[0]->nrk;
                                    $no_ktp = $data_edit[0]->no_ktp;
                                    $npwp = $data_edit[0]->npwp;
                                    $no_hp = $data_edit[0]->no_hp;

                                    $status = $data_edit[0]->status;
                                    $id_puskesmas = $data_edit[0]->id_puskesmas;

                                    $kota_lahir = $data_edit[0]->kota_lahir;
                                    $tgl_lahir = $data_edit[0]->tgl_lahir;
                                    $alamat = $data_edit[0]->alamat;

                                    $jns_kel = $data_edit[0]->jns_kel;
                                    $status_pernikahan= $sp = $data_edit[0]->status_pernikahan;
                                    $status_pegawai = $data_edit[0]->status_pegawai;
                                    $rumpun = $data_edit[0]->rumpun;

									$sel = 'selected="selected"';

                                ?>


                        </div>

                        <div class="body">

                          <form method="post" name="add_validator" action="<?php echo EKIN;?>Master/edit_process_pegawai/<?php echo $id_pegawai;?>">

                              	<!--<a href="<?php echo EKIN;?>Master/pegawai" class="btn btn-danger pull-right" style="margin-left:10px;">Kembali</a>
                        	   <button type="submit" name="submit" class="btn btn-success pull-right">Simpan Perubahan</button>-->


                                    <div class="col-xs-6">

                                            <div class="header">

                                                <div class="alert alert-info">
                                                    DATA DIRI
                                                 </div>

                                            </div>
                                            <div class="body">
                                                <label for="Nama Pegawai">Nama</label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input  name="name"  class="form-control" value="<?php echo $nama;?>" type="text" id="input_nama">


                                                        </div>
                                                    </div>

                                                    <label for="Rumpun">Jenis Kelamin</label>
                                                    <div class="form-group">
                                                        <div class="form-line">


                                                        <div class="demo-radio-button">
                                                                <input name="jns_kel" id="radio_1" <?php if($jns_kel ==1){echo 'checked="checked"';}?> type="radio" value="1">
                                                                <label for="radio_1">Laki-laki</label>
                                                                <input name="jns_kel" id="radio_2" <?php if($jns_kel ==2){echo 'checked="checked"';}?> type="radio"  value="2">
                                                                <label for="radio_2">Perempuan</label>

                                                         </div>
                                                        </div>
                                                    </div>

                                                     <label for="Level">Kota Kelahiran </label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="kota_lahir"  value="<?php echo $kota_lahir;?>"class="form-control" required>

                                                       </div>
                                                    </div>

                                                    <label for="Level"> Tanggal Lahir </label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="date" name="tgl_lahir"  value="<?php echo $tgl_lahir;?>" class="form-control"  style="width:150px;" required>
                                                       </div>
                                                    </div>


                                                     <label for="Level"> Alamat </label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <textarea name="alamat" class="form-control"  required><?php echo $alamat;?></textarea>
                                                       </div>
                                                    </div>

                                                     <label for="Level"> Status </label>
                                                   			 <select name="status_pernikahan"  class="form-control">
                                                              <option value="0">Status Perkawinan</option>
                                                              <option value="1" <?php if($sp ==1){echo $sel;}?>>Lajang</option>
                                                              <option value="2" <?php if($sp ==2){echo $sel;}?>>Menikah</option>
                                                              <option value="3" <?php if($sp ==3){echo $sel;}?>>Duda</option>
                                                            </select>

                                                   <br>
                                                  <label for="Level"> No telepon /HP </label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="hp"  class="form-control"  value="<?php echo $no_hp;?>"   style="width:250px;" required>
                                                       </div>
                                                    </div>


                                                     <label for="Level"> Pendidikan </label>
                                                     <select name="pendidikan"  class="form-control">
                                                        <option value="1" <?php if($pendidikan ==1){echo $sel;}?>>SD</option>
                                                        <option value="2" <?php if($pendidikan ==2){echo $sel;}?>>SMP</option>
                                                        <option value="3" <?php if($pendidikan ==3){echo $sel;}?>>SLTA</option>
                                                        <option value="4" <?php if($pendidikan ==4){echo $sel;}?>>D III/D IV</option>
                                                        <option value="5" <?php if($pendidikan ==5){echo $sel;}?>>S1</option>
                                                        <option value="6" <?php if($pendidikan ==6){echo $sel;}?>>S2/dr/drg/Apoteker/Ners</option>
                                                        <option value="7" <?php if($pendidikan ==7){echo $sel;}?>>S3/dr.Spesialis</option>
                                                     </select>

                                                     <br>
                                                     <label for="Level"> No KTP </label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="ktp"  class="form-control"  value="<?php echo $no_ktp;?>" style="width:250px;" required>
                                                       </div>
                                                    </div>
                                                     <label for="Level"> NPWP </label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="npwp"  class="form-control"  value="<?php echo $npwp;?>"  style="width:250px;" required>
                                                       </div>
                                                    </div>

                                            </div>

                                    </div>

                                    <div class="col-xs-6">

                                            <div class="header">
                                             <div class="alert alert-info">
                                                DATA KEPEGAWAIAN
                                             </div>


                                            </div>
                                            <div class="body">
                                                <label for="Nama Pegawai">NIP</label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                          <input type="text" name="nip" class="form-control" value="<?php echo $NIP;?>" >
                                                        </div>
                                                    </div>

                                                     <label for="Level">NRK</label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <div class="demo-radio-button">
                                                                   <input type="text" name="nrk" class="form-control" value="<?php echo $nrk;?>" >
                                                             </div>
                                                       </div>
                                                    </div>

                                                     <label for="Rumpun">Status Kepegawaian</label>
                                                    <div class="form-group">
                                                        <div class="form-line">

                                                        <div class="demo-radio-button">
                                                                <input name="status_pegawai" id="radio_p" <?php if($status_pegawai ==1){echo 'checked="checked"';}?> type="radio" value="1">
                                                                <label for="radio_p">PNS</label>
                                                                <input name="status_pegawai" id="radio_k" <?php if($status_pegawai ==2){echo 'checked="checked"';}?> type="radio"  value="2">
                                                                <label for="radio_k">Kontrak</label>

                                                         </div>
                                                        </div>
                                                    </div>

                                                     <label for="Level">Lokasi Kerja</label>
                                                     <select name="id_puskesmas"  class="form-control " >
                                                            <option value="0">--Lokasi Kerja--</option>

                                                          <?php

                                                          for ($c=0; $c < count($mst_puskesmas) ; $c++) {
                                                                $idpuskes = $mst_puskesmas[$c]->id_puskesmas;
                                                                $selectd1 = ($idpuskes == $id_puskesmas ? 'selected="selected"' : ""); // returns true
                                                                echo ' <option value="'.$idpuskes.'" '.$selectd1.'>'.$mst_puskesmas[$c]->nama.'</option>';
                                                          }
                                                        ?>
                                                       </select>

                                                    <br>

                                                     <label for="Level">Jabatan</label>

                                                     <select name="jabatan"  class="form-control" id="list_jabatan">
                                                        <?php

														  for ($a=0; $a < count($mst_jabatan) ; $a++) {
																$id_jab = $mst_jabatan[$a]->id;
																$selectd = ($id_jab == $jabatan ? 'selected="selected"' : ""); // returns true

																echo ' <option value="'.$id_jab.'" '.$selectd.'>'.$mst_jabatan[$a]->nama.'</option>';
														  }
														?>

                                                    </select>
                                                     <br>
                                                     <button type="button" name="button" class="btn btn-info btn-sm pull-right"  data-toggle="modal" data-target="#defaultModal">
                                                              <i class="material-icons">add_box</i> Tambah Jabatan Baru</button>
                                                        <div class="cleaner"></div>
                                                   <br>

                                                    <label for="Level">Rumpun Kerja</label>
                                                    <select name="rumpun"  class="form-control">

                                                      <option value="1" <?php if($rumpun ==1){echo $sel;}?>>Admen</option>
                                                        <option value="2" <?php if($rumpun ==2){echo $sel;}?>>UKP</option>
                                                        <option value="3" <?php if($rumpun ==3){echo $sel;}?>>UKM</option>
                                                    </select>
                                                  <br>


                                                     <label for="Level">TMT</label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <div class="demo-radio-button">
                                                                   <input type="date" name="tmt"  value="<?php echo $tgl_masuk;?>" class="form-control">
                                                             </div>
                                                       </div>
                                                    </div>

                                                  <p>&nbsp;</p>
                                                   <button type="submit" name="submit" class="btn btn-success">Simpan Perubahan</button>
                                                   <a href="<?php echo EKIN;?>Master/pegawai" class="btn btn-danger">Batal</a>

                                            </div>

                                    </div>
                                    <div class="cleaner"></div>

                           </form>

                        </div>
                    </div>
                </div>
                <!-- #END# Task Info -->



               <div class="modal fade" id="defaultModal" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="defaultModalLabel">Tambah Jabatan Baru</h4>
                        </div>
                        <div class="modal-body">
                        <form method="post" name="add_validator" action="<?php echo EKIN;?>setting/insert_new_jabatan" id="add_jabatan">


                                     <div class="form-group">
                                       <div class="form-line">
                                        <label>Input Jabatan</label> <br>
                                        <input type="text" name="nama" class="form-control" id="input_jabatan">
                                       </div>
                                    </div>


                              <p>&nbsp;</p>

                                <div class="alert alert-success info-add" style="display:none"><i class="glyphicon glyphicon-check"></i>   Jabatan berhasil ditambahkan </div>
                        </div>
                        <div class="modal-footer">

                            <button type="submit" class="btn btn-success waves-effect">SAVE</button>
                            <button type="button" class="btn btn-danger waves-effect" data-dismiss="modal">CLOSE</button>
                        </div>

                        </form>
                    </div>
                </div>
            </div>

            </div>
        </div>
    </section>


<?php $this->load->view('ekin/master/footer');?>

  <script>
        $(document).ready(function() {
             $('#add_jabatan').submit(function() {

                 $.ajax({
                     type: 'POST',
                     url: $(this).attr('action'),
                     data: $(this).serialize(),
                     success: function(data) {
                          $(".info-add").show();
                          $("#input_jabatan").val('');
                         $('select#list_jabatan').html(data);
                     }
                 })
                 return false;
             });
        });
  </script>
</body>

</html>
