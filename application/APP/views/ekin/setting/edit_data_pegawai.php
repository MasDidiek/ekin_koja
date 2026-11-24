<!DOCTYPE html>
<html>
  <head>
     <?php $this->load->view('ekin/master/meta');?>
  </head>
  <body>
    <?php $this->load->view('ekin/master/header');?>
	<?php
		$id_pegawai = $data_edit[0]->id_pegawai;
		$nama = $data_edit[0]->nama;
		$tgl_masuk = $data_edit[0]->tgl_masuk;
		$jabatan = $data_edit[0]->jabatan;
		$status = $data_edit[0]->status;
		$pendidikan = $data_edit[0]->pendidikan;

		$NIP = $data_edit[0]->nip;
		$no_ktp = $data_edit[0]->no_ktp;
		$npwp = $data_edit[0]->npwp;
		$no_hp = $data_edit[0]->no_hp;

		$status = $data_edit[0]->status;
		$id_puskesmas = $data_edit[0]->id_puskesmas;

		$kota_lahir = $data_edit[0]->kota_lahir;
		$tgl_lahir = $data_edit[0]->tgl_lahir;
		$alamat = $data_edit[0]->alamat;

		$jns_kel = $data_edit[0]->jns_kel;
		$status_pernikahan = $data_edit[0]->status_pernikahan;
		$status_pegawai = $data_edit[0]->status_pegawai;
		$rumpun = $data_edit[0]->rumpun;

	?>
    <div class="page-content">
      <div class="row">

      	<?php $this->load->view('ekin/master/left_menu');?>

     	 <div class="col-md-10">
           <div class="content-box-large">
         	<div class="breadcrumb">
                <a href="#" data-rel="collapse"><i class="glyphicon glyphicon-home"></i> &nbsp; Dashboard</a>
                	 &nbsp; &rsaquo;  &nbsp;
                 <a href="#" data-rel="collapse"> &nbsp;  Master Pegawai</a>
                   &nbsp; &rsaquo;  &nbsp;
                   Edit Data Pegawai
            </div>
           <hr>
          <div class="panel-heading" style="padding-left:45px">
              <div class="alert alert-success" style="font-size:18px">Edit Data Pegawai
              <a href="<?php echo EKIN;?>Setting/setting_aktifitas_bawahan" class="btn btn-danger pull-right" style="margin-right:5px;">Kembali</a>
              </div>
          </div>

              <div class="panel-body">
                  <div class="col-md-5">

                       <form action="<?php echo EKIN;?>Master/edit_process_pegawai/<?php echo $id_pegawai;?>/setting" method="post">
                            <div class="modal-body">
                         		<div class="alert alert-info"><strong>Data Diri</strong></div>

                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" name="name" value="<?php echo $nama;?>" class="form-control">
                                </div>

                                 <div class="form-group">
                                    <label>Jenis Kelamin</label> <br>
                                    <select name="jns_kel"  class="form-control">
                                        <option value="1">Laki-laki</option>
                                        <option value="2">Perempuan</option>

                                    </select>
                                </div>
                                 <div class="form-group">
                                    <label>Tempat / Tanggal Lahir  <span style="color:#f00;">(bln/tgl/tahun)</span></label> &nbsp;&nbsp;<div class="cleaner"></div>
                                    <input type="text" name="kota_lahir"  class="form-control" value="<?php echo $kota_lahir;?>" style="width:50%; float:left; margin-right:5px" >
                                    <input type="date" name="tgl_lahir" value="<?php echo $tgl_lahir;?>" class="form-control"  style="width:150px; float:left"><div class="cleaner"></div>
                                </div>
                                  <div class="form-group">
                                    <label>Alamat</label>
                                    <textarea name="alamat" class="form-control" ><?php echo $alamat;?></textarea>
                                </div>
                                 <div class="form-group">
                                    <label>Status</label>

                                    <?php
									  $arr_status1 = array('Status Perkawinan','Lajang','Menikah','Duda','Janda');
									?>
                                    <select name="status_pernikahan"  class="form-control">

                                    <?php
									  for($k=0; $k < 4; $k++)
									  {
										  $statusP = $arr_status1[$k];

										  if($status_pernikahan==$k)
										  {
											  $sel4 = 'selected="selected"';
										  }else{
											  $sel4 = '';
										  }

										  echo '  <option value="'.$k.'" '.$sel4 .'>'.$statusP .'</option>';

									  }

									?>

                                    </select>
                                </div>

                                  <div class="form-group">
                                    <label>No Telpon/Hp</label>
                                    <input type="text" name="hp" value="<?php echo $no_hp;?>" class="form-control">
                                </div>



                                <div class="form-group">
                                    <label>Pendidikan</label>
                                   <select name="pendidikan"  class="form-control">

                                      <?php

                                      for ($b=0; $b < count($mst_pendidikan) ; $b++) {
                                    		$id_pend = $mst_pendidikan[$b]->id;
											$selectd0 = ($id_pend == $pendidikan ? 'selected="selected"' : ""); // returns true
                                            echo ' <option value="'.$mst_pendidikan[$b]->id.'" '.$selectd0.'>'.$mst_pendidikan[$b]->pendidikan.'</option>';
                                      }
                                    ?>
                                   </select>
                                </div>

                                   <div class="form-group">
                                    <label>NO KTP</label> /   <label>NPWP</label><br>
                                    <input type="text" name="ktp" value="<?php echo $no_ktp;?>" class="form-control" style="width:50%; float:left; margin-right:5px;">
                                     <input type="text" name="npwp" value="<?php echo $npwp;?>" class="form-control"  style="width:48%; float:left">
                                </div>




                            </div>


                  </div>

                  <div class="col-md-6">
                  <br>
                  <div class="alert alert-info"><strong>Data Kepegawaian</strong></div>

                           <div class="form-group">
                                    <label>NIP</label></label><br>
                                    <input type="text" name="nip" value="<?php echo $NIP;?>"  class="form-control">

                           </div>
                         <div class="form-group">
                            <label>NRK</label>
                            <input type="text" name="nrk" value="" class="form-control">
                        </div>
                         <div class="form-group">
                            <label>Status Kepegawaian</label>
                            <select name="status_pegawai"  class="form-control">

                            <?php
							  if($status_pegawai==1)
							  {
								  echo '<option value="1" selected>PNS</option>
                                <option value="2">Kontrak</option>';
							  }else{
								    echo '<option value="1" >PNS</option>
									<option value="2" selected>Kontrak </option>';
							  }
							?>


                            </select>
                        </div>
                         <div class="form-group">
                            <label>Lokasi Kerja</label>
                           <select name="id_puskesmas"  class="form-control">

                              <?php

                              for ($c=0; $c < count($mst_puskesmas) ; $c++) {
							  		$idpuskes = $mst_puskesmas[$c]->id_puskesmas;
                            		$selectd1 = ($idpuskes == $id_puskesmas ? 'selected="selected"' : ""); // returns true
                                    echo ' <option value="'.$idpuskes.'" '.$selectd1.'>'.$mst_puskesmas[$c]->nama.'</option>';
                              }
                            ?>
                           </select>
                        </div>
                         <div class="form-group">
                                <label>Jabatan</label><br>
                               <select name="jabatan"  class="form-control pull-left" style="width:280px" id="list_jabatan">
                                  <?php

                                  for ($a=0; $a < count($mst_jabatan) ; $a++) {
                                		$id_jab = $mst_jabatan[$a]->id;
										$selectd = ($id_jab == $jabatan ? 'selected="selected"' : ""); // returns true

                                        echo ' <option value="'.$id_jab.'" '.$selectd.'>'.$mst_jabatan[$a]->nama.'</option>';
                                  }
                                ?>

                               </select>
                                <button type="button" name="button" class="btn btn-info btn-sm pull-right"  data-toggle="modal" data-target="#myModal">
                                   	 <i class="glyphicon glyphicon-plus"></i> Tambah Jabatan Baru</button>
                                <div class="cleaner"></div>
                            </div>
                            <br>
                            <div class="form-group">
                            <label>Rumpun Kerja</label>
                            <select name="rumpun"  class="form-control">


                            <?php
                							  if($rumpun==1)
                							  {
                								  echo '  <option value="1" selected>Admen</option>
                                                <option value="2">UKP</option>
                                                <option value="3">UKM</option>';
                							  }else if($rumpun==2){
                								   echo '  <option value="1">Admen</option>
                                                <option value="2" selected>UKP</option>
                                                <option value="3">UKM</option>';
                							  }else{
                								    echo '  <option value="1">Admen</option>
                                                <option value="2">UKP</option>
                                                <option value="3" selected>UKM</option>';
                							  }
                							?>






                            </select>
                        </div>

                              <div class="form-group">
                                    <label>TMT</label> <span style="color:#f00;">(bln/tgl/tahun)</span>
                                    <input type="date" name="tmt" class="form-control" value="<?php echo $tgl_masuk;?>">
                                </div>

                            <p>&nbsp;</p>
                         <input type="submit" class="btn btn-success btn-fill pull-right" value="Simpan" id="save">


                    </form>
                </div>
                </div>


            </div>



      </div>
    </div>
    </div>

    <footer>
         <div class="container">

            <div class="copy text-center">
               Copyright 2014 <a href='#'>Website</a>
            </div>

         </div>
      </footer>

      <!-- Modal -->
      <div class="modal fade" id="myModal" role="dialog">
        <div class="modal-dialog">
          <!-- Modal content-->
          <div class="modal-content">
          <form method="post" name="add_jabatan" action="<?php echo EKIN;?>setting/insert_new_jabatan" id="add_jabatan">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal">&times;</button>
              <h4 class="modal-title">Tambah Jabatan</h4>
            </div><!--modal-header-->
             <div class="modal-body">
              <p>

                  <div class="form-group">
                      <label>Nama Jabatan</label>
                      <input type="text" name="nama" class="form-control" id="input_jabatan">
                  </div>


              </p>

              <div class="alert alert-success info-add" style="display:none"><i class="glyphicon glyphicon-check"></i>   Jabatan berhasil ditambahkan </div>
            </div><!--modal-body-->
            <div class="modal-footer">
             <input type="submit" class="btn btn-info btn-fill pull-right" value="Simpan" id="save">
              <button type="button" class="btn btn-default" data-dismiss="modal" style="margin-right:5px;">Close</button>
            </div><!--modal-footer-->

          </div><!--modal-content-->
           </form>
        </div>
      </div>

   <link href="<?php echo EKIN_ASSETS;?>vendors/datatables/dataTables.bootstrap.css" rel="stylesheet" media="screen">


    <script src="https://code.jquery.com/jquery.js"></script>
	<script src="https://code.jquery.com/ui/1.10.3/jquery-ui.js"></script>
    <script src="<?php echo EKIN_ASSETS;?>bootstrap/js/bootstrap.min.js"></script>
 	<script src="<?php echo EKIN_ASSETS;?>vendors/datatables/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo EKIN_ASSETS;?>vendors/datatables/dataTables.bootstrap.js"></script>
    <script src="<?php echo EKIN_ASSETS;?>js/custom.js"></script>
	<script src="<?php echo EKIN_ASSETS;?>js/tables.js"></script>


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
