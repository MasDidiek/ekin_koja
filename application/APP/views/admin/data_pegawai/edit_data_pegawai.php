<!DOCTYPE html>
<html lang="en">

<head>
    <?php $this->load->view('admin/layout/header'); ?>
     <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap4.min.css">
     <style>
      .btn-table{
        padding: 5px 10px;
        border-radius: 3px;
        font-size: 12px
      }

      .form-control{
        border:1px solid #e1e8f1;
        padding: 8px;
        background-color: #f2f6fa;
        border-radius: 0;
        color: #333;
      }

      .btn-danger{
        background-color: #e95655;
        color: #FFF;
        border: 1px solid #de5150;
      }

      .disabled{
        background-color: #EEE;
      }
      .btn-warning{
        background-color: #ebc254;
        color: #FFF;
        border: 1px solid #e8bf50;
      }
      .btn-pilih-status{
        border: 1px solid #EEE;
      }
      .btn-pilih-status:hover{
        border: 1px solid #85bdda;
      }

      .status_terpilih{
          border: 1px solid #85bdda;
          background-color: #b3dcf1;
          color: #2b6583;
      }

      .btn-hitung-bpjs,   .btn-hitung-bpjs-tk{
        background-color: #EEE;
        padding: 8px;
        border: 1px solid #CCC;
        margin: 2px 5px
      }

      .btn-hitung-bpjs:hover{
          background-color: #678fba;
          border: 1px solid #557da9;
          color: #FFF;
      }
      .btn-hitung-bpjs-tk:hover{
          background-color: #5aae79;
          border: 1px solid #52a771;
          color: #FFF;
      }

     </style>
</head>

<body>

    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->
        <?php $this->load->view('admin/layout/top-navbar'); ?>
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_settings-panel.html -->
            <?php $this->load->view('admin/layout/navbar'); ?>
            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">

                    <div class="row  mt-3">
                        <div class="col-xl-12 d-flex grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex flex-wrap justify-content-between">
                                        <h4 class="card-title mb-3">Edit Data Pegawai</h4>

                                    </div>


                                        <?php
                                          print_array( $data_edit);

                                                $tahun     = $this->session->userdata('periode_tahun');
                                                $bulan     = $this->session->userdata('periode_bulan');
                                                $id_validator_session = $this->session->userdata('id_validator_session');
                                                $arrayBulan = array_bulan();

                                                $id_pegawai = $data_edit[0]->id_pegawai_gaji;
                                                $nama = $data_edit[0]->nama;
                                                $tgl_masuk = $data_edit[0]->tgl_masuk;
                                                $jabatan = $data_edit[0]->jabatan;
                                                $status = $data_edit[0]->status;
                                                $pendidikan = $data_edit[0]->pendidikan;
                                                $NIP = $data_edit[0]->NIP;
                                                $tmt = $data_edit[0]->tmt; // tmt 2 untuk jika ada perubahan tmt dikarenakan perubahan pendidikan
                                                $keterangan = $data_edit[0]->keterangan;
                                                $no_ktp = $data_edit[0]->no_ktp;
                                                $npwp = $data_edit[0]->npwp;
                                                $no_hp = $data_edit[0]->no_hp;
                                                $status = $data_edit[0]->status;
                                                $id_puskesmas = $data_edit[0]->id_puskesmas;
                                                $kota_lahir = $data_edit[0]->kota_lahir;
                                                $tgl_lahir = $data_edit[0]->tgl_lahir;
                                                $alamat = $data_edit[0]->alamat;
                                                $jns_kel = $data_edit[0]->jns_kel;
                                                $status_pernikahan = $sp = $data_edit[0]->status_pernikahan;
                                                $status_kerja = $data_edit[0]->status_kerja;
                                                $id_bagian = $data_edit[0]->id_bagian;
                                                $sel = 'selected="selected"';

                                                $rumpun_kerja = $data_edit[0]->rumpun_kerja;
                                                $no_rekening = $data_edit[0]->no_rekening;

                                                $chek = 'checked';

                                                $gaji_pokok = $data_edit[0]->gaji_pokok;
                                                $pengkalian = $data_edit[0]->pengkalian;
                                                $pph21 = $data_edit[0]->pph21;
                                                $bpjs = $data_edit[0]->bpjs;
                                                $bpjs_tk = $data_edit[0]->bpjs_tk;

                                                $jumlah_tkd = $gaji_pokok*$pengkalian;
                                                $msg_update = $this->session->flashdata('msg_update');



                                                ?>


                                      <hr />
                                        <form method="post" name="add_validator" action="<?php echo DATA_PEGAWAI; ?>update_data_pegawai/<?php echo $id_pegawai; ?>">
                                    <div class="row">



                                        <div class="col-lg-6">

                                          <div>
                                              &nbsp;&nbsp;&nbsp; <strong > <i class="fa fa-user"></i> DATA DIRI</strong>
                                          </div>


                                                                                <?php
                                                                                      if(  $msg_update  != ''){
                                                                                        echo '<div class="alert alert-success">
                                                                                         '.$msg_update.'
                                                                                        </div>';
                                                                                      }

                                                                                 ?>
                                           <table class="table table-borderless table-sm">
                                            <tr>
                                                <td width="200">Nama</td>
                                                <td width="20">:</td>
                                                <td> <input name="nama_pegawai" class="form-control" value="<?php echo  $nama;?>" type="text" id="input_nama"></td>
                                            </tr>
                                            <tr height="50">
                                                <td>Jenis Kelamin</td>
                                                <td>:</td>
                                                <td>
                                                    <div class="demo-radio-button">
                                                      <input name="jns_kel" id="radio_1" <?php if ($jns_kel == 1) {
                                                                                          echo 'checked="checked"';
                                                                                          } ?> type="radio" value="1">
                                                      Laki-laki &nbsp; &nbsp;
                                                      <input name="jns_kel" id="radio_2" <?php if ($jns_kel == 2) {
                                                                                          echo 'checked="checked"';
                                                                                          } ?> type="radio" value="2">
                                                      Perempuan
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr height="50">
                                                <td>TTL</td>
                                                <td>:</td>
                                                <td>
                                                    <input type="text" name="kota_lahir" class="form-control"  value="<?php echo $kota_lahir; ?>"  style="width:250px; float:left; margin-right:10px;" required>
                                                    <input type="date" name="tgl_lahir" class="form-control" value="<?php echo $tgl_lahir; ?>" style="width:150px; float:left" required>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>Alamat</td>
                                                <td>:</td>
                                                <td><textarea name="alamat" class="form-control" style="font-family:Arial; font-size:14px;" required><?php echo $alamat; ?></textarea></td>
                                            </tr>
                                            <tr height="50">
                                                <td>Status</td>
                                                <td>:</td>
                                                <td>
                                                    <select name="status_pernikahan" class="form-control">
                                                      <option value="0">Status Perkawinan</option>
                                                      <option value="1" <?php if ($sp == 1) {
                                                                          echo $sel;
                                                                      } ?>>Lajang</option>
                                                      <option value="2" <?php if ($sp == 2) {
                                                                          echo $sel;
                                                                      } ?>>Menikah</option>
                                                      <option value="3" <?php if ($sp == 3) {
                                                                          echo $sel;
                                                                      } ?>>Duda/Janda</option>
                                                    </select>
                                                </td>
                                            </tr>

                                            <tr height="50">
                                                <td>Pendidikan</td>
                                                <td>:</td>
                                                <td>
                                                    <select name="pendidikan" class="form-control">
                                                      <option value="1" <?php if ($pendidikan == 1) {
                                                                          echo $sel;
                                                                      } ?>>SD</option>
                                                      <option value="2" <?php if ($pendidikan == 2) {
                                                                          echo $sel;
                                                                      } ?>>SMP</option>
                                                      <option value="3" <?php if ($pendidikan == 3) {
                                                                          echo $sel;
                                                                      } ?>>SLTA</option>
                                                      <option value="4" <?php if ($pendidikan == 4) {
                                                                          echo $sel;
                                                                      } ?>>D III/D IV</option>
                                                      <option value="5" <?php if ($pendidikan == 5) {
                                                                          echo $sel;
                                                                      } ?>>S1</option>
                                                      <option value="6" <?php if ($pendidikan == 6) {
                                                                          echo $sel;
                                                                      } ?>>S2/dr/drg/Apoteker/Ners</option>
                                                      <option value="7" <?php if ($pendidikan == 7) {
                                                                          echo $sel;
                                                                      } ?>>S3/dr.Spesialis</option>
                                                    </select>

                                                </td>
                                            </tr>
                                            <tr>
                                                <td> No telepon /HP</td>
                                                <td>:</td>
                                                <td><input type="text" name="hp"  value="<?php echo $no_hp; ?>"  class="form-control" required></td>
                                            </tr>
                                            <tr height="50">
                                                <td>No KTP</td>
                                                <td>:</td>
                                                <td> <input type="text" name="ktp" value="<?php echo $no_ktp; ?>" class="form-control" required></td>
                                            </tr>
                                            <tr>
                                                <td>NPWP</td>
                                                <td>:</td>
                                                <td><input type="text" name="npwp" value="<?php echo $npwp; ?>"  class="form-control" required></td>
                                            </tr>

                                               <tr height="50">
                                                   <td>No Rekening</td>
                                                   <td>:</td>
                                                   <td> <input type="text" value="<?php echo $no_rekening; ?>" name="no_rekening" class="form-control" required></td>
                                               </tr>

                                          </table>

                                        </div> <!--col-md-6-->
                                        <div class="col-lg-6">
                                          <div>
                                              &nbsp;&nbsp;&nbsp; <strong > <i class="fa fa-id-card"></i> DATA KEPEGAWAIAN</strong>
                                          </div>
                                           <table class="table table-borderless table-sm">
                                             <tr>
                                                 <td width="200">NIP</td>
                                                 <td width="20">:</td>
                                                 <td> <input type="text" name="nip"  value="<?php echo $NIP; ?>" class="form-control"></td>
                                             </tr>

                                             <tr height="50">
                                                 <td>Lokasi Kerja</td>
                                                 <td>:</td>
                                                 <td>
                                                     <select name="id_puskesmas" class="form-control ">
                                                         <option value="0">--Lokasi Kerja--</option>
                                                         <?php
                                                         for ($c = 0; $c < count($mst_puskesmas); $c++) {
                                                         $idpuskes = $mst_puskesmas[$c]->id_puskesmas;
                                                         $selectd1 = ($idpuskes == $id_puskesmas ? 'selected="selected"' : ""); // returns true
                                                         echo ' <option value="' . $idpuskes . '" ' . $selectd1 . '>' . $mst_puskesmas[$c]->nama . '</option>';
                                                         }
                                                         ?>
                                                     </select>
                                                 </td>
                                             </tr>
                                             <tr>
                                                 <td>Jabatan</td>
                                                 <td>:</td>
                                                 <td>
                                                     <select name="jabatan" class="form-control" id="list_jabatan">
                                                         <?php
                                                         for ($a = 0; $a < count($mst_jabatan); $a++) {
                                                         $id_jab = $mst_jabatan[$a]->id;
                                                         $selectd = ($id_jab == $jabatan ? 'selected="selected"' : ""); // returns true
                                                         echo ' <option value="' . $id_jab . '" ' . $selectd . '>' . $mst_jabatan[$a]->nama . '</option>';
                                                         }
                                                         ?>
                                                     </select>
                                                 </td>
                                             </tr>
                                             <tr>
                                                 <td>Jabatan Fungsional</td>
                                                 <td>:</td>
                                                 <td>
                                                     <select name="jabfung" class="form-control">

                                                     </select>
                                                 </td>
                                             </tr>
                                             <tr height="50">
                                                 <td>Bagian</td>
                                                 <td>:</td>
                                                 <td>
                                                     <select name="id_bagian" class="form-control">

                                                         <?php
                                                         for ($a = 0; $a < count($mst_bagian); $a++) {
                                                         $id_bagian_kerja = $mst_bagian[$a]->id;
                                                         $selectd2 = ($id_bagian_kerja == $id_bagian ? 'selected="selected"' : ""); // returns true
                                                         echo ' <option value="' . $id_bagian_kerja . '" ' . $selectd2 . '>' . $mst_bagian[$a]->nama_bagian . '</option>';
                                                         }
                                                         ?>


                                                     </select>
                                                 </td>
                                             </tr>
                                             <tr height="50">
                                                 <td>Rumpun Kerja</td>
                                                 <td>: </td>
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
                                                 <td>TMT (tanggal masuk)</td>
                                                 <td>:</td>
                                                 <td>
                                                     <input type="date" name="tgl_masuk" value="<?php echo $tgl_masuk; ?>" class="form-control" style="width:200px">

                                                 </td>
                                             </tr>
                                             <tr>
                                                 <td>TMT 2 (tanggal masuk)</td>
                                                 <td>:</td>
                                                 <td>
                                                     <input type="date" name="tmt" value="<?php echo $tmt; ?>" class="form-control"  style="width:200px">

                                                 </td>
                                             </tr>

                                             <tr>
                                                 <td>Keterangan TMT 2</td>
                                                 <td>:</td>
                                                 <td>
                                                     <input type="text" name="ket_tmt" class="form-control"  value="<?php echo $keterangan; ?>" placeholder="ex : perubahan ijazah pendidikan">

                                                 </td>
                                             </tr>
                                             <tr>
                                                 <td>Janda</td>
                                                 <td>:</td>
                                                 <td>
                                                     <input type="checkbox" name="janda_duda" value="1"> Janda/Duda
                                                 </td>
                                             </tr>

                                             <tr>
                                                 <td>Status Kerja</td>
                                                 <td>:</td>
                                                 <td>


                                                      <input type="hidden" name="status_kerja" value="<?php echo $status_kerja;?>" id="status_kerja" />
                                                      <button type="button" name="pilih_status" class="btn btn-sm btn-pilih-status <?php if($status_kerja==1){echo 'status_terpilih';}?>" value="1">Aktif</button>
                                                      <button type="button" name="pilih_status" class="btn btn-sm btn-pilih-status <?php if($status_kerja==2){echo 'status_terpilih';}?>" value="2">Tidak Aktif</button>
                                                      <button type="button" name="pilih_status" class="btn btn-sm btn-pilih-status <?php if($status_kerja==3){echo 'status_terpilih';}?>" value="3">Cuti Melahirkan</button>


                                                 </td>
                                             </tr>
                                          </table>


                                        </div> <!--col-md-6-->

                                        <div class="col-lg-7 mt-4">
                                          <div>
                                              &nbsp;&nbsp;&nbsp; <strong > <i class="fa fa-money"></i> DATA PENGGAJIAN</strong>
                                          </div>
                                           <table class="table table-borderless table-sm">
                                             <tr>
                                                 <td width="300">Gaji Pokok</td>
                                                 <td width="20">:</td>
                                                 <td> <input type="text" name="gaji_pokok" id="gaji_pokok"  value="<?php echo rupiah($gaji_pokok); ?>"  class="form-control" style="width:200px"></td>
                                             </tr>

                                             <tr height="50">
                                                 <td>Pengali</td>
                                                 <td>:</td>
                                                 <td>
                                                     <input type="text" name="pengali" class="form-control" value="<?php echo $pengkalian; ?>" style="width:80px" />
                                                 </td>
                                             </tr>
                                             <tr>
                                                 <td>Jumlah TKD</td>
                                                 <td>:</td>
                                                 <td>
                                                     <input type="text" name="tkd" class="form-control" value="<?php echo rupiah($jumlah_tkd); ?>" style="width:200px">
                                                 </td>
                                             </tr>
                                             <tr>
                                                 <td>Jumlah Pajak PPh21</td>
                                                 <td>:</td>
                                                 <td>
                                                     <input type="text" name="pph21" class="form-control" value="<?php echo $pph21; ?>" style="width:200px">
                                                 </td>
                                             </tr>
                                             <tr>
                                                 <td>Jumlah BPJS Kesehatan</td>
                                                 <td>:</td>
                                                 <td>
                                                     <input type="text" name="bpjs" id="bpjs" class="form-control  float-left"  value="<?php echo $bpjs; ?>"  style="width:200px">
                                                     <button type="button" class="btn-hitung-bpjs float-left"> <i class="fa fa-calculator" aria-hidden="true"></i></button>
                                                 </td>
                                             </tr>
                                             <tr>
                                                 <td>Jumlah BPJS Ketenagakerjaan</td>
                                                 <td>:</td>
                                                 <td>
                                                     <input type="text" name="bpjs_tk" id="bpjs_tk" class="form-control float-left" value="<?php echo $bpjs_tk; ?>"  style="width:200px">
                                                     <button type="button" class="btn-hitung-bpjs-tk float-left"> <i class="fa fa-calculator" aria-hidden="true"></i></button>
                                                 </td>
                                             </tr>

                                          </table>

                                          <p>  &nbsp;</p>
                                          <p>  &nbsp;</p>
                                          <a href="<?php echo DATA_PEGAWAI;?>index" class="btn btn-danger float-right">Kembali</a>
                                          <button type="submit" class="btn btn-success float-right mr-2">Simpan</button>


                                        </div> <!--col-md-6-->

                                        <div class="col-md-6">

                                            <p>  &nbsp;</p>
                                            <p>  &nbsp;</p>


                                        </div>

                                      </form>
                                    </div>
                            </div>
                        </div>


                    </div>

                </div>
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                <footer class="footer">
                    <div class="d-sm-flex justify-content-center justify-content-sm-between">
                        <span class="text-center text-sm-left d-block d-sm-inline-block">Copyright © <a href="https://www.bootstrapdash.com/" target="_blank">bootstrapdash.com</a> 2020</span>
                        <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Free <a href="https://www.bootstrapdash.com/" target="_blank">Bootstrap dashboard </a>templates from Bootstrapdash.com</span>
                    </div>
                </footer>
                <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->

    </div>
    <!-- container-scroller -->
    <?php $this->load->view('admin/layout/footer_js'); ?>
</body>

<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap4.min.js"></script>

      <script>
         $('#dataTable').dataTable();

         function formatRupiah(angka){
    				var number_string = angka.replace(/[^,\d]/g, "").toString(),
    				split   		= number_string.split(","),
    				sisa     		= split[0].length % 3,
    				rupiah     		= split[0].substr(0, sisa),
    				ribuan     		= split[0].substr(sisa).match(/\d{3}/gi);

    				// tambahkan titik jika yang di input sudah menjadi angka ribuan
    				if(ribuan){
    					separator = sisa ? "." : "";
    					rupiah += separator + ribuan.join(".");
    				}

    				rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
    				return  rupiah;
  			}




          $(".btn-pilih-status").click(function(){

             var chose = $(this).val();
             $(".btn-sm").removeClass("status_terpilih");
             $(this).addClass("status_terpilih");
             $("#status_kerja").val(chose);


          });

          $(".btn-hitung-bpjs").click(function(){

             var gaji_pokok = $("#gaji_pokok").val();
             var gp =   gaji_pokok.replace(/\./g,'')

             var bpjs = gp*0.02;

              $("#bpjs").val(bpjs);

          });

          $(".btn-hitung-bpjs-tk").click(function(){

             var gaji_pokok = $("#gaji_pokok").val();
             var gp =   gaji_pokok.replace(/\./g,'')

             var bpjs = gp*0.03;

              $("#bpjs_tk").val(bpjs);

          });




         </script>

</html>
