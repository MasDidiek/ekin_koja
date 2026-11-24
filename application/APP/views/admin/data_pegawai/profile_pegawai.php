
<!doctype html>

<html lang="en">
  <head>
  <?php $this->load->view('admin/master/meta');?>
  </head>
  <body >

    <script src="<?php echo DIST_PATH;?>js/demo.min.js?1685973381"></script>
    <div class="page">
      <!-- Sidebar -->
      <?php $this->load->view('admin/master/aside');?>
      <!-- Navbar -->
     
      <?php $this->load->view('admin/master/header');?>
      <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
          <div class="container-fluid">
            <div class="row g-2 align-items-center">
              <div class="col">
                <!-- Page pre-title -->
                <div class="page-pretitle">
                  Overview
                </div>
                <h2 class="page-title">
                 Data Pegawai
                </h2>
              </div>
              <!-- Page title actions -->
              <!-- <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                  <span class="d-none d-sm-inline">
                    <a href="#" class="btn">
                      New view
                    </a>
                  </span>
                  <a href="#" class="btn btn-primary d-none d-sm-inline-block" data-bs-toggle="modal" data-bs-target="#modal-report">
                    <!-- Download SVG icon from http://tabler-icons.io/i/plus 
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                    Create new report
                  </a>
                  <a href="#" class="btn btn-primary d-sm-none btn-icon" data-bs-toggle="modal" data-bs-target="#modal-report" aria-label="Create new report">
                    <!-- Download SVG icon from http://tabler-icons.io/i/plus 
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                  </a>
                </div>
              </div>-->
            </div>
          </div>
        </div>
        <!-- Page body -->
        <div class="page-body">
          <div class="container-fluid">
            <div class="row row-deck row-cards">
              
            <?php

             #print_array($detail_pegawai);
                    $id_pegawai =$detail_pegawai[0]->id_pegawai_gaji;
                    $nama =$detail_pegawai[0]->nama;
                    $tgl_masuk =$detail_pegawai[0]->tgl_masuk;
                    $jabatan =$detail_pegawai[0]->id_jabatan;
                    $status =$detail_pegawai[0]->status;
                    $pendidikan =$detail_pegawai[0]->id_pendidikan;
                    $NIP =$detail_pegawai[0]->NIP;
                    $tmt =$detail_pegawai[0]->tmt; // tmt 2 untuk jika ada perubahan tmt dikarenakan perubahan pendidikan
                    $keterangan =$detail_pegawai[0]->keterangan;
                    $no_ktp =$detail_pegawai[0]->no_ktp;
                    $npwp =$detail_pegawai[0]->npwp;
                    $no_hp =$detail_pegawai[0]->no_hp;
                    $status =$detail_pegawai[0]->status;
                    $id_puskesmas =$detail_pegawai[0]->id_puskesmas;
                    $kota_lahir =$detail_pegawai[0]->kota_lahir;
                    $tgl_lahir =$detail_pegawai[0]->tgl_lahir;
                    $alamat =$detail_pegawai[0]->alamat;
                    $jns_kel =$detail_pegawai[0]->jns_kel;
                    $status_pernikahan = $detail_pegawai[0]->status_pernikahan;
                    $status_kerja =$detail_pegawai[0]->status_kerja;
                    $id_bagian =$detail_pegawai[0]->id_bagian;
                    $email =$detail_pegawai[0]->email;
                    $jurusan =$detail_pegawai[0]->jurusan;
                    $sel = 'selected="selected"';

                    $rumpun_kerja =$detail_pegawai[0]->rumpun_kerja;
                    $no_rekening =$detail_pegawai[0]->no_rekening;
                    $photo =$detail_pegawai[0]->photo;
                    $id_validator =$detail_pegawai[0]->id_validator;

                    $nama_validator = $this->master_model-> getNamaValidator($id_validator);

                    $imagePhoto = base_url().'uploads/photo_profile/'.$photo;

                   

                    $sel2 = 'selected="selected"';

                    $gaji_pokok =$detail_pegawai[0]->gaji_pokok;
                    $pengkalian =$detail_pegawai[0]->pengkalian;
                    $pph21 =$detail_pegawai[0]->pph21;
                    $bpjs =$detail_pegawai[0]->bpjs;
                    $bpjs_tk =$detail_pegawai[0]->bpjs_tk;

                    $jumlah_tkd = $gaji_pokok*$pengkalian;
                    $msg_update = $this->session->flashdata('info_success');
            ?>


              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Profile Pegawai </h3>
                  </div>
               
                  <div class="table-responsive p-4">

             
                    <div class="clearfix"></div>

                       
                    <div class="row">
                                                <div class="col-md-12">

                                                        <?php $this->load->view('admin/data_pegawai/menu_tab');?>

                                                    <div class="card mb-4">
                                                    <h2 class="card-header"><?php echo  $nama;?> <br>
                                                    <?php echo $NIP;?></h2>
                                                    <!-- Account -->
                                                    <div class="card-body">
                                                        <div class="d-flex align-items-start align-items-sm-center gap-4">
                                                        <img src="<?php echo $imagePhoto;?>" alt="user-avatar" class="d-block rounded" height="100" width="100" id="uploadedAvatar" />
                                                        <div class="button-wrapper">
                                                            <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                                                            <span class="d-none d-sm-block">Upload new photo</span>
                                                            <i class="bx bx-upload d-block d-sm-none"></i>
                                                            <input type="file" id="upload" class="account-file-input" hidden accept="image/png, image/jpeg" />
                                                            </label>
                                                            <button type="button" class="btn btn-outline-secondary account-image-reset mb-4">
                                                            <i class="bx bx-reset d-block d-sm-none"></i>
                                                            <span class="d-none d-sm-block">Reset</span>
                                                            </button>

                                                            <p class="text-muted mb-0">Allowed JPG, GIF or PNG. Max size of 800K</p>
                                                        </div>
                                                        </div>
                                                    </div>
                                                    <hr class="my-0">
                                                    <div class="card-body">
                                                        <?php  echo $msg_update;?>
                                                        <form id="formAccountSettings" method="POST" action="<?php echo base_url();?>pegawai/update_data_pegawai/<?php echo  $id_pegawai;?>">
                                                        <div class="row">
                                                            <div class="mb-3 col-md-6">
                                                            <label for="firstName" class="form-label">Nama Lengkap</label>
                                                            <input class="form-control" type="text" id="firstName"  name="nama" value="<?php echo  $nama;?>"  autofocus />
                                                            </div>
                                                            <div class="mb-3 col-md-6">
                                                            <label for="lastName" class="form-label">NIP</label>
                                                            <input class="form-control" type="text" name="nip" id="nip" value="<?php echo $NIP;?>" />
                                                            </div>
                                                            <div class="mb-3 col-md-6">
                                                                <label for="email" class="form-label">E-mail</label>
                                                                <input class="form-control" type="text" id="email" name="email" value="<?php echo $email;?>" placeholder="john.doe@example.com" />
                                                            </div>
                                                            <div class="mb-3 col-md-6">
                                                                <label for="organization" class="form-label">Lokasi Kerja</label>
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
                                                            </div>
                                                            <div class="mb-3 col-md-6">
                                                                <label class="form-label" for="phoneNumber">No Telp</label>
                                                                <div class="input-group input-group-merge">
                                                                    <span class="input-group-text">ID (+62)</span>
                                                                    <input type="text" id="phoneNumber" name="no_hp" class="form-control" value="<?php echo $no_hp;?>"/>
                                                                </div>
                                                            </div>
                                                            <div class="mb-3 col-md-6">
                                                                <label for="address" class="form-label">Validator</label>
                                                                <input type="text" class="form-control"  name="validator" readonly value="<?php echo $nama_validator ;?>" />
                                                            </div>

                                                            <div class="mb-3 col-md-6">
                                                                <label for="address" class="form-label">Alamat</label>
                                                                <input type="text" class="form-control" id="alamat" name="alamat" value="<?php echo $alamat ;?>" />
                                                            </div>
                                                   
                                                         
                                                            <div class="mb-3 col-md-6">
                                                                <label for="state" class="form-label">Tempat Tgl Lahir</label><br>
                                                                <input type="text" name="kota_lahir" class="form-control"  value="<?php echo $kota_lahir; ?>"  style="width:250px; float:left; margin-right:10px;" required>
                                                                <input type="date" name="tgl_lahir" class="form-control" value="<?php echo $tgl_lahir; ?>" style="width:150px; float:left" required>
                                                            </div>

                                                           
                                                            <div class="mb-3 col-md-6">
                                                                <label for="zipCode" class="form-label">Jenis Kelamin</label>
                                                                <select name="jns_kel" class="form-control">
                                                                    <option value="0">Jenis Kelamin</option>
                                                                        <option value="1" <?php if ($jns_kel == 1) {
                                                                                            echo $sel2;
                                                                                        } ?>>Laki-laki</option>
                                                                        <option value="2" <?php if ($jns_kel == 2) {
                                                                                            echo $sel2;
                                                                                        } ?>>Perempuan</option>
                                                                       
                                                                    </select>
                                                            </div>
                                                            <div class="mb-3 col-md-6">
                                                                <label class="form-label" for="country">Pendidikan</label>
                                                                <select name="id_pendidikan" class="form-control">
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
                                                            
                                                            </div>
                                                            <div class="mb-3 col-md-6">
                                                                <label for="language" class="form-label">Jurusan</label>
                                                                <input type="text" name="jurusan" value="<?php echo $jurusan; ?>" class="form-control" required>
                                                            </div>

                                                            <div class="mb-3 col-md-6">
                                                                <label for="language" class="form-label">Nama Sekolah/Perguruan Tinggi Terakhir</label>
                                                                <input type="text" name="nama_sekolah" class="form-control" placeholder="Cth : Universitas Indonesia, SMAN 40 Jakarta" value="<?php echo $detail_pegawai[0]->nama_sekolah;?>">
                                                            </div>

                                                            <div class="mb-3 col-md-6">
                                                                <label for="language" class="form-label">No KTP</label>
                                                                <input type="text" name="ktp" value="<?php echo $no_ktp; ?>" class="form-control" required>
                                                            </div>

                                                            <div class="mb-3 col-md-6">
                                                             <label for="timeZones" class="form-label">Status Pernikahan</label>
                                                                <select name="status_kawin" class="form-control">
                                                                        <option value="">Status Perkawinan</option>
                                                                        <option value="0" <?php if ($status_pernikahan == 0) {
                                                                                            echo $sel;
                                                                                        } ?>>Belum Menikah</option>
                                                                        <option value="1" <?php if ($status_pernikahan == 1) {
                                                                                            echo $sel;
                                                                                        } ?>>Menikah</option>
                                                                        <option value="2" <?php if ($status_pernikahan == 2) {
                                                                                            echo $sel;
                                                                                        } ?>>Duda/Janda</option>
                                                                    </select>
                                                            </div>

                                                            <div class="mb-3 col-md-6">
                                                                <label for="language" class="form-label">NPWP</label>
                                                                <input type="text" name="npwp" value="<?php echo $npwp; ?>"  class="form-control" required>
                                                            </div>

                                                           
                                                            
                                                            <div class="mb-3 col-md-6">
                                                                <label for="currency" class="form-label">Jabatan</label>
                                                                <select name="id_jabatan" class="form-control" id="list_jabatan">
                                                                    <?php
                                                                        for ($a = 0; $a < count($mst_jabatan); $a++) {
                                                                        $id_jab = $mst_jabatan[$a]->id;
                                                                        $selectd = ($id_jab == $jabatan ? 'selected="selected"' : ""); // returns true
                                                                        echo ' <option value="' . $id_jab . '" ' . $selectd . '>' . $mst_jabatan[$a]->nama . '</option>';
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </div>

                                                            <div class="mb-3 col-md-6">
                                                                <label for="language" class="form-label">No Rekening</label>
                                                                <input type="text" name="no_rekening" value="<?php echo $no_rekening; ?>"  class="form-control" required>
                                                            </div>


                                                              
                                                            <div class="mb-3 col-md-6">
                                                                <label for="currency" class="form-label">Bagian</label>
                                                                <select name="id_bagian" class="form-control">

                                                                <?php
                                                                for ($a = 0; $a < count($mst_bagian); $a++) {
                                                                    $id_bagian_kerja = $mst_bagian[$a]->id;
                                                                    $selectd2 = ($id_bagian_kerja == $id_bagian ? 'selected="selected"' : ""); // returns true
                                                                    echo ' <option value="' . $id_bagian_kerja . '" ' . $selectd2 . '>' . $mst_bagian[$a]->nama_bagian . '</option>';
                                                                }
                                                                ?>


                                                            </select>
                                                            </div>

                                                            <div class="mb-3 col-md-6">
                                                                <label for="language" class="form-label">TMT</label>
                                                                <input type="date" name="tgl_masuk" value="<?php echo $tgl_masuk; ?>" class="form-control" style="width:200px">
                                                            </div>

                                                            <div class="mb-3 col-md-6">
                                                                <label for="currency" class="form-label">Rumpun Kerja</label>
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
                                                            </div>

                                                            <div class="mb-3 col-md-6">
                                                                <label for="language" class="form-label">TMT 2</label>
                                                                <input type="date" name="tmt" value="<?php echo $tmt; ?>" class="form-control"  style="width:200px">
                                                            </div>


                                                            <div class="mb-3 col-md-6">
                                                                <label for="language" class="form-label">Keterangan TMT 2</label>
                                                                <input type="text" name="ket_tmt" class="form-control"  value="<?php echo $keterangan; ?>" placeholder="ex : perubahan ijazah pendidikan">

                                                            </div>

                                                            

                                                        </div>
                                                        <div class="mt-2">
                                                            <button type="submit" class="btn btn-primary me-2">Save changes</button>
                                                            <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                                                        </div>
                                                        </form>
                                                    </div>
                                                    <!-- /Account -->
                                                    </div>
                                                    <div class="card">
                                                        <h5 class="card-header">Change Status</h5>
                                                            <div class="card-body">
                                                                <div class="mb-3 col-12 mb-0">

                                                                Status Pegawai : 
                                                                <?php

                                                                        if($status_kerja==1){
                                                                            echo '<div class="badge bg-green">Aktif</div>
                                                                            &nbsp; &nbsp; &nbsp; &nbsp; 
                                                                              <a href="'.base_url().'pegawai/change_status_kerja/'.$id_pegawai.'/3" class="btn btn-warning">
                                                                              <i class="fa fa-edit"></i> Ubah status menjadi Cuti Bersalin</a>
                                                                            ';

                                                                        }else if($status_kerja==2){
                                                                            echo '<div class="badge bg-danger">Tidak Aktif</div>
                                                                            <a href="'.base_url().'pegawai/change_status_kerja/'.$id_pegawai.'/1" class="btn btn-success">
                                                                            <i class="fa fa-edit"></i> Ubah status menjadi Aktif</a>
                                                                            ';
                                                                        }else{
                                                                            echo '<div class="badge bg-warning">Cuti Bersalin</div>
                                                                            &nbsp; &nbsp; &nbsp; &nbsp; 
                                                                            <a href="'.base_url().'pegawai/change_status_kerja/'.$id_pegawai.'/1" class="btn btn-success">
                                                                            <i class="fa fa-edit"></i> Ubah status menjadi Aktif</a>
                                                                            ';
                                                                        }
                                                                ?>
                                                              

                                                               
                                                                
                                                                    <div class="alert alert-warning mt-3">
                                                                        <h6 class="alert-heading fw-bold mb-1">Are you sure you want to delete your account?</h6>
                                                                        <p class="mb-0">Once you delete your account, there is no going back. Please be certain.</p>
                                                                    </div>


                                                                </div>

                                                              
                                                                <form id="formAccountDeactivation" method="post" action="<?php echo base_url();?>pegawai/accountDeactivation">
                                                                    <div class="form-check mb-3">
                                                                        <input class="form-check-input" type="checkbox" name="accountActivation" id="accountActivation" />
                                                                        <label class="form-check-label" for="accountActivation">I confirm my account deactivation</label>
                                                                        <input type="hidden" name="id_pegawai" value="<?php echo $id_pegawai;?>">
                                                                    </div>
                                                                    <button type="submit" class="btn btn-danger deactivate-account">Deactivate Account</button>
                                                                </form>
                                                            </div>
                                                    </div>
                                                </div>
                                          </div>



                  </div>
             
                </div>
              </div>
            </div>
          </div>
        </div>
        <footer class="footer footer-transparent d-print-none">
          <div class="container-xl">
            <div class="row text-center align-items-center flex-row-reverse">
              <div class="col-lg-auto ms-lg-auto">
                <ul class="list-inline list-inline-dots mb-0">
                  <li class="list-inline-item"><a href="https://tabler.io/docs" target="_blank" class="link-secondary" rel="noopener">Documentation</a></li>
                  <li class="list-inline-item"><a href="./license.html" class="link-secondary">License</a></li>
                  <li class="list-inline-item"><a href="https://github.com/tabler/tabler" target="_blank" class="link-secondary" rel="noopener">Source code</a></li>
                  <li class="list-inline-item">
                    <a href="https://github.com/sponsors/codecalm" target="_blank" class="link-secondary" rel="noopener">
                      <!-- Download SVG icon from http://tabler-icons.io/i/heart -->
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon text-pink icon-filled icon-inline" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" /></svg>
                      Sponsor
                    </a>
                  </li>
                </ul>
              </div>
              <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                <ul class="list-inline list-inline-dots mb-0">
                  <li class="list-inline-item">
                    Copyright &copy; 2023
                    <a href="." class="link-secondary">Tabler</a>.
                    All rights reserved.
                  </li>
                  <li class="list-inline-item">
                    <a href="./changelog.html" class="link-secondary" rel="noopener">
                      v1.0.0-beta19
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </footer>
      </div>
    </div>
    <div class="modal modal-blur fade" id="modal-report" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Update data listing TKD</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <img src="<?php echo base_url();?>assets/images/loading_ring.gif">
                    Updating data listing TKD
           
          </div>
          <div class="modal-footer">
           
          </div>
        </div>
      </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <!-- Tabler Core -->
    <script src="<?php echo DIST_PATH;?>js/tabler.min.js?1685973381" defer></script>
    

    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>


    
  </body>
</html>