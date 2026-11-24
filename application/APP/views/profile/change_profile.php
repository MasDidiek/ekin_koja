<?php

$nip = $data_pegawai[0]->nip;
$nama = $data_pegawai[0]->nama;
$rumpun = $data_pegawai[0]->rumpun;
$tgl_masuk = $data_pegawai[0]->tgl_masuk;
$jabatan = $data_pegawai[0]->jabatan;
$nama_jabatan = $data_pegawai[0]->nama_jabatan;
$puskesmas = $data_pegawai[0]->puskesmas;
$jns_kel = $data_pegawai[0]->jns_kel;
$kota_lahir = $data_pegawai[0]->kota_lahir;

$status_pegawai = $data_pegawai[0]->status_pegawai;

$status_pernikahan = $data_pegawai[0]->status_pernikahan;
$tgl_lahir = $data_pegawai[0]->tgl_lahir;
$alamat = $data_pegawai[0]->alamat;
$id_validator = $data_pegawai[0]->id_validator;
$no_hp = $data_pegawai[0]->no_hp;
$no_rekening = $data_pegawai[0]->no_rekening;

$gol_dar = $data_pegawai[0]->gol_dar;
$agama = $data_pegawai[0]->agama;
$kewarganegaraan = $data_pegawai[0]->kewarganegaraan;




$gaji_pokok = $data_pegawai[0]->gaji_pokok;
$pengali = $data_pegawai[0]->pengali;

$tkd = $gaji_pokok * $pengali;

$no_ktp = $data_pegawai[0]->no_ktp;
$npwp = $data_pegawai[0]->npwp;
$id_puskesmas = $data_pegawai[0]->id_puskesmas;
$pendidikan = $data_pegawai[0]->pendidikan;
$email = $data_pegawai[0]->email;
$status = $data_pegawai[0]->status;
$id_validator = $data_pegawai[0]->id_validator;

$detailValidator = $this->Pegawai_model->getDetailValidator($id_validator);
$nama_validator = $detailValidator[0]->nama;

$kd_pegawai = substr($nip, -4);
$cekM = '';
$cekF = '';
if ($jns_kel == 1) {
  $jns_kelamin = 'Laki-laki';
  $cekM = 'checked';
} else {
  $jns_kelamin = 'Perempuan';
  $cekF = 'checked';
}

if ($status_pegawai == 1) {
  $status_kepegawaian = 'PNS';
} else {
  $status_kepegawaian = 'NON PNS';
}

if ($status_pernikahan == 1) {
  $status_kawin = 'Belum Menikah';
} else if ($status_pernikahan == 2) {
  $status_kawin = 'Menikah';
} else {
  $status_kawin = 'Duda/Janda';
}


$photo     = $data_pegawai[0]->photo;

if ($photo <> '') {
  $image = $photo;
} else {
  $image = 'dummy.jpg';
}

$arrayPendididkan = array('', 'SD', 'SMP', 'SLTA', 'D III/D IV', 'S1', 'S2/dr/drg/Apoteker/Ners', 'S3/dr.Spesialis');

?>
<form method="post" name="add_validator" action="<?php echo EKIN; ?>profile/update_profile">

  <h2>Edit My Profile</h2>
  <a href="<?php echo PROFILE_PAGE; ?>my_profile " class="btn btn-secondary pull-right" style="margin-left: 5px;">Batal</a>
  <button type="submit" class="btn btn-success pull-right">Simpan</button>
  <div class="clearfix"></div>


  <div class="row">

    <div class="col-md-6" style="padding-right: 30px;">
      <label for="namaPegawai">Nama</label>
      <input type="text" class="form-control" name="name" id="namaPegawai" value="<?php echo $nama; ?>">

      <br>
      <label for="exampleInputEmail1">Jenis Kelamin </label>
      <div class="form-check">
        <label class="form-check-label">
          <input type="radio" name="jns_kel" <?php echo $cekM; ?> class="form-check-input" id="optionsRadios1" value="1">
          Laki-laki
          <i class="input-helper"></i></label>
      </div>
      <div class="form-check">
        <label class="form-check-label">
          <input type="radio" name="jns_kel" <?php echo $cekF; ?> class="form-check-input" id="optionsRadios2" value="2">
          Perempuan
          <i class="input-helper"></i></label>
      </div>
      <br>
      <label for="tempatLahir">Tempat lahir</label>
      <input type="text" class="form-control" id="tempatLahir" name="kota_lahir" value="<?php echo $kota_lahir; ?>">
      <br>
      <label for="tanggalLahir">Tanggal lahir</label>
      <input type="text" class="form-control" id="tanggalLahir" name="tgl_lahir" value="<?php echo format_view($tgl_lahir); ?>" style="width:150px;">
      <br>
      <label for="alamat"> Alamat </label>
      <div class="form-line">
        <textarea name="alamat" class="form-control" id="alamat" required><?php echo $alamat; ?></textarea>
      </div>

      <br>
      <label for="statusKawin">Status Perkawinan</label>
      <select name="status_pernikahan" class="form-control" id="statusKawin" style="width:250px;">
        <?php
        if ($status_pernikahan == 1) {
          echo '  <option value="1" selected>Lajang</option>  
                                                                            <option value="2">Menikah</option>  
                                                                            <option value="3">Duda/Janda</option>';
        } elseif ($status_pernikahan == 2) {
          echo '  <option value="1">Lajang</option>  
                                                                            <option value="2" selected>Menikah</option>  
                                                                            <option value="3">Duda/Janda</option>';
        } else {
          echo '  <option value="1">Lajang</option>  
                                                                            <option value="2">Menikah</option>  
                                                                            <option value="3" selected>Duda/Janda</option>';
        }
        ?>
      </select>
      <br>
      <label for="Pendidikan">Pendidikan Terakhir</label>
      <select name="pendidikan" id="Pendidikan" class="form-control" style="width:200px;">
        <?php
        for ($p = 0; $p < count($arrayPendididkan); $p++) {
          $pend = $arrayPendididkan[$p];
          if ($pend == $pendidikan) {
            $sel = 'selected="selected"';
          } else {
            $sel = '';
          }
          echo '<option value="' . $p . '" ' . $sel . '>' . $pend . '</option>';
        }
        ?>
      </select>

      <br>


      <label for="goldar">Golongan Darah</label>
      <input type="text" class="form-control" name="gol_dar" value="<?php echo $gol_dar; ?>" style="width:100px;">

      <br>
      <label for="agama">Agama</label>
      <input type="text" class="form-control" name="agama" value="<?php echo $agama; ?>" style="width:250px;">

      <br>
      <label for="agama">kewarganegaraan</label>
      <label for="kewarganegaraan"></label>
      <input type="text" class="form-control" name="warga_negara" value="<?php echo $kewarganegaraan; ?>" style="width:250px;">


    </div> <!-- col-md-6 -->


    <div class="col-md-5">

      <label for="NIP">NIP</label>
      <input type="text" name="nip" class="form-control" id="NIP" value="<?php echo $nip; ?>">

      <br>
      <label for="LokasiKerja">Lokasi Kerja</label>
      <select name="id_puskesmas" id="LokasiKerja" class="form-control">
        <option value="0">--Lokasi Kerja--</option>

        <?php

        for ($c = 0; $c < count($mst_puskesmas); $c++) {
          $idpuskes = $mst_puskesmas[$c]->id_puskesmas;
          $selectd1 = ($idpuskes == $id_puskesmas ? 'selected="selected"' : ""); // returns true
          echo ' <option value="' . $idpuskes . '" ' . $selectd1 . '>' . $mst_puskesmas[$c]->nama . '</option>';
        }
        ?>
      </select>

      <br>
      <label for="list_jabatan">Jabatan</label>
      <select name="jabatan" class="form-control" id="list_jabatan">
        <?php

        for ($a = 0; $a < count($mst_jabatan); $a++) {
          $id_jab = $mst_jabatan[$a]->id;
          $selectd = ($id_jab == $jabatan ? 'selected="selected"' : ""); // returns true

          echo ' <option value="' . $id_jab . '" ' . $selectd . '>' . $mst_jabatan[$a]->nama . '</option>';
        }
        ?>

      </select>

      <br><label for="penanggungJawab">Penanggung Jawab</label>

      <select name="id_pj" class="form-control" id="penanggungJawab">
        <?php

        for ($g = 0; $g < count($listValidator); $g++) {
          $id_validator_b = $listValidator[$g]->id_pegawai;
          $nama = $listValidator[$g]->nama;
          $selectq = ($id_validator == $id_validator_b ? 'selected="selected"' : ""); // returns true

          echo ' <option value="' . $id_validator . '" ' . $selectq . '>' . $nama . '</option>';
        }
        ?>

      </select>

      <br>
      <label for="NoKTP">No KTP</label>
      <input type="text" class="form-control" id="NoKTP" name="ktp" value="<?php echo $no_ktp; ?>" style="width:250px;">
      <br><label for="NoNPWP">No NPWP</label>
      <input type="text" class="form-control" id="NoNPWP" name="npwp" value="<?php echo $npwp; ?>" style="width:250px;">

      <br>
      <label for="noHp">No telepon /HP</label>
      <input type="text" name="hp" class="form-control" id="noHp" value="<?php echo $no_hp; ?>" style="width:250px;">
      <br>
      <label for="noHp">Email</label>
      <input type="email" name="email" class="form-control" id="noHp" value="<?php echo $email; ?>" style="width:250px;">
      <br> <br>



    </div> <!-- col-md-6 -->
  </div>

  <hr>
  <a href="<?php echo PROFILE_PAGE; ?>my_profile" class="btn btn-secondary pull-right" style="margin-left: 5px;">Batal</a>
  <button type="submit" class="btn btn-success pull-right">Simpan</button>

</form>