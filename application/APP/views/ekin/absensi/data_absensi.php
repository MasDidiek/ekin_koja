<!DOCTYPE html>

<html>

  <head>

      <?php $this->load->view('ekin/master/meta');?>

    <style type="text/css">

      @font-face {

				 font-family: 'Opensans';

				 src: url(<?php echo base_url();?>assets/fonts/OpenSans-Regular.ttf);

				 font-weight: normal;

				 font-style: normal;
				 list-style:decimal

		}

    </style>

  </head>

  <body>

    <?php $this->load->view('ekin/master/header');?>

    <div class="page-content">

      <div class="row">

     	 <?php

		   $this->load->view('ekin/master/left_menu');

		  $tahun = $this->session->userdata('tahun');

		  $bulan = $this->session->userdata('bulan');

		  if($bulan=='')

		  {

			  // print_array($data_pegawai);

			  $tahun = date('Y');

			  $bulan = date('m');

		  }

		 ?>

      <div class="col-md-10">

        <div class="content-box-large">

         	<div class="breadcrumb">

                <a href="#" data-rel="collapse"><i class="glyphicon glyphicon-home"></i> &nbsp; Dashboard</a>

                 &nbsp; &rsaquo;  &nbsp;

                 	

                 Absensi Pegawai

            </div>

           <hr>

     <div class="panel-body table-detail">

          <div class="cleaner"></div>

            <div class="col-md-12">

              <h4>Absensi Pegawai</h4>

				<br>  <br>

                <?php

				  $arrayBulan = array('--Bulan--','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');

				  

				 // $arrayTahun = array('2018','2019','2020','2021','2022','2022'); 

				?>

				<div class="col-xs-2">

                

                <form method="post" name="search" action="<?php echo EKIN;?>penilaian/change_date">

                

                	<label>Bulan</label>

                    <select name="bulan" class="form-control">

                      <?php

					    for($b=0; $b < 13; $b++)

						{

							if($bulan==$b)

							{

								$slc = 'selected="selected"';

							}else{

								$slc = '';

							}

							echo ' <option value="'.$b .'" '.$slc.'>'.$arrayBulan[$b] .'</option>';	

						}

					  ?>

                     

                    </select>

                </div>

                <div class="col-xs-2" style="margin-left:-20px">

                    <label>Tahun</label>

                    <select name="tahun" class="form-control">

                      <?php

					    for($c=2018; $c < 2025; $c++)

						{

							

							if($tahun==$c)

							{

								$sl = 'selected="selected"';

							}else{

								$sl = '';

							}

							echo ' <option value="'.$c .'" '.$sl.'>'.$c .'</option>';	

						}

					  ?>

                    </select>

                </div>

                 <div class="col-xs-2" style="margin-left:-20px">

                 <br>

                 <button type="submit" style="margin-top:5px;"  class="btn  btn-info">

                 	   Submit

                  </button>

                 </div>

                

                </form>

                

                <div class="cleaner"></div>

                <br>  <br>

                

                  <div class="panel-options">

                  	<!--<div class="alert alert-success">Profile Detail Bulan Mei 2018</div>-->

                 	<table class="table table-bordered">

                  <thead>

                    <tr>

                      <th scope="col" style="text-align:center">No</th>

                      <th scope="col" style="text-align:center">Tanggal</th>

                      <th scope="col" style="text-align:center">Shift</th>

                      <th scope="col" style="text-align:center">Jam Masuk</th>

                      <th scope="col" style="text-align:center">Jam Pulang</th>

                      <th scope="col" style="text-align:center">Keterangan</th>

                      <th scope="col" style="text-align:center">Action</th>

                    </tr>

                  </thead>

                  <tbody>

                  

                  </tbody>

                  </table>

                  </div>

               <div class="cleaner"></div>

             	 <p>&nbsp;</p>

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

<div class="container">

  <!-- Modal -->

  <div class="modal fade" id="myModal" role="dialog">

    <div class="modal-dialog">

      <!-- Modal content-->

      <div class="modal-content">

      <form method="post" name="add_kegiatan" action="<?php echo EKIN;?>Master/insert_aktifitas_rutin_pegawai/<?php echo $id_pegawai;?>">

        <div class="modal-header">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <div class="alert alert-info"><strong>Tambah Aktifitas Rutin Pegawai</strong></div>

          <h5><strong><?php echo $nama;?> - <?php echo $nama_jabatan;?></strong></h5>

        </div><!--modal-header-->

         <div class="modal-body" style="overflow:auto; height:300px;">

        </div><!--modal-body-->

        <div class="modal-footer">

         <input type="submit" class="btn btn-success btn-fill pull-right" value="Simpan" id="save">

          <button type="button" class="btn btn-default" data-dismiss="modal" style="margin-right:5px;">Tutup</button>

        </div><!--modal-footer-->

      </div><!--modal-content-->

       </form>

    </div>

  </div>

  

   <!-- Modal -->

  <div class="modal fade" id="myModal2" role="dialog">

    <div class="modal-dialog">

      <!-- Modal content-->

      <div class="modal-content">

      <form method="post" name="add_kegiatan" action="<?php echo EKIN;?>setting/insert_aktifitas_rutin_pegawai">

        <div class="modal-header">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <div class="alert alert-info"><strong>Tambah Aktifitas Rutin Pegawai</strong></div>

        <input type="hidden" name="id_pegawai" value="" id="id_pegawai">

          

        </div><!--modal-header-->

         <div class="modal-body list_kegiatan" style="overflow:auto; height:300px;">

           

        </div><!--modal-body-->

        <div class="modal-footer">

         <input type="submit" class="btn btn-success btn-fill pull-right" value="Simpan" id="save">

          <button type="button" class="btn btn-default" data-dismiss="modal" style="margin-right:5px;">Tutup</button>

        </div><!--modal-footer-->

       

      </div><!--modal-content-->

       </form>   

    </div>

  </div>

  

   <!-- Modal -->

  <div class="modal fade" id="modalAktifitas" role="dialog">

    <div class="modal-dialog">

      <!-- Modal content-->

      <div class="modal-content">

           <div class="modal-header">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <div class="alert alert-info"><strong>Aktifitas Rutin Pegawai</strong></div>

        <input type="hidden" name="id_pegawai" value="" id="id_pegawai">

          

        </div><!--modal-header-->

         <div class="modal-body list_kegiatan" style="overflow:auto; height:300px;">

           

        </div><!--modal-body-->

        <div class="modal-footer">

         <input type="submit" class="btn btn-success btn-fill pull-right" value="Simpan" id="save">

          <button type="button" class="btn btn-default" data-dismiss="modal" style="margin-right:5px;">Tutup</button>

        </div><!--modal-footer-->

       </div>

    </div>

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

   

		   function listKegiatan(idPegawai)

		   {

			   $("#id_pegawai").val(idPegawai);

			  $.ajax({

					 type: "POST",

					 dataType: "html",

					 url: "<?php echo EKIN;?>Master/listKegiatan",

					 data:"id_pegawai="+idPegawai,

					 success: function(msg){

						

						  $(".list_kegiatan").html(msg);  

												  

					 }

				  });

				  

						

		   }

		   

		     function aktifitas_pegawai(idPegawai)

		   {

			   $("#id_pegawai").val(idPegawai);

			  $.ajax({

					 type: "POST",

					 dataType: "html",

					 url: "<?php echo EKIN;?>Master/listKegiatanPegawai",

					 data:"id_pegawai="+idPegawai,

					 success: function(msg){

						

						  $(".list_kegiatan").html(msg);  

												  

					 }

				  });

				  

				

				  

						

		   }

		   

		   

	

 </script>

  </body>

</html>

