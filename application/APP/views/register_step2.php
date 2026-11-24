<!doctype html>
<!--
* Tabler - Premium and Open Source dashboard template with responsive and high quality UI.
* @version 1.0.0-beta19
* @link https://tabler.io
* Copyright 2018-2023 The Tabler Authors
* Copyright 2018-2023 codecalm.net Paweł Kuna
* Licensed under MIT (https://github.com/tabler/tabler/blob/master/LICENSE)
-->
<html lang="en">
  <head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title>Sign up - Tabler - Ekinerja Puskesmas Kecamatan Cilincing.</title>
    <script defer data-api="/stats/api/event" data-domain="preview.tabler.io" src="/stats/js/script.js"></script>
    <meta name="msapplication-TileColor" content=""/>
    <meta name="theme-color" content=""/>
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent"/>
    <meta name="apple-mobile-web-app-capable" content="yes"/>
    <meta name="mobile-web-app-capable" content="yes"/>
    <meta name="HandheldFriendly" content="True"/>
    <meta name="MobileOptimized" content="320"/>
    <link rel="icon" href="./favicon.ico" type="image/x-icon"/>
    <link rel="shortcut icon" href="./favicon.ico" type="image/x-icon"/>
    <meta name="description" content="Tabler comes with tons of well-designed components and features. Start your adventure with Tabler and make your dashboard great again. For free!"/>
    <meta name="canonical" content="https://preview.tabler.io/sign-up.html">
    <meta name="twitter:image:src" content="https://preview.tabler.io/static/og.png">
    <meta name="twitter:site" content="@tabler_ui">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="Tabler: Premium and Open Source dashboard template with responsive and high quality UI.">
    <meta name="twitter:description" content="Tabler comes with tons of well-designed components and features. Start your adventure with Tabler and make your dashboard great again. For free!">
    <meta property="og:image" content="https://preview.tabler.io/static/og.png">
    <meta property="og:image:width" content="1280">
    <meta property="og:image:height" content="640">
    <meta property="og:site_name" content="Tabler">
    <meta property="og:type" content="object">
    <meta property="og:title" content="Tabler: Premium and Open Source dashboard template with responsive and high quality UI.">
    <meta property="og:url" content="https://preview.tabler.io/static/og.png">
    <meta property="og:description" content="Tabler comes with tons of well-designed components and features. Start your adventure with Tabler and make your dashboard great again. For free!">
   <!-- CSS files -->
   <link href="<?php echo base_url();?>assets/css/tabler.min.css?1685973381" rel="stylesheet"/>
    <link href="<?php echo base_url();?>assets/css/tabler-flags.min.css?1685973381" rel="stylesheet"/>
    <link href="<?php echo base_url();?>assets/css/tabler-payments.min.css?1685973381" rel="stylesheet"/>
    <link href="<?php echo base_url();?>assets/css/tabler-vendors.min.css?1685973381" rel="stylesheet"/>
    <link href="<?php echo base_url();?>assets/css/demo.min.css?1685973381" rel="stylesheet"/>
    <style>
      @import url('https://rsms.me/inter/inter.css');
      :root {
      	--tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
      }
      body {
      	font-feature-settings: "cv03", "cv04", "cv11";
      }
      .alert-danger{
        background: #fdebeb;
      }
    </style>
  </head>
  <body >
    <script src="./dist/js/demo-theme.min.js?1685973381"></script>
    <div>
      <div class="container p-4">
        <div class="text-center mb-4">
          <a href="." class="navbar-brand navbar-brand-autodark">
          <center><img src="<?php echo base_url();?>new_assets/images/logo-ekin-baru.png" width="150"></center> <Br><Br>
          </a>
        </div>

        
        <form class="card card-md-12" action="<?php echo EKIN; ?>login/submit_register" method="post" autocomplete="off" novalidate>
          <div class="card-body">
            <h2 class="card-title mb-4">Create new account</h2>
            <hr>

            <?php
                $nama = $this->session->userdata('nama');
                $email = $this->session->userdata('email');
            ?>
            <h3>DATA DIRI</h3>

                <div class="row">

                         <div class="col-md-4 mb-3">
                          <label class="form-label">Nama Lengkap</label>
                          <input type="text" class="form-control  <?= form_error('nama') ? 'is-invalid' : '' ?>"  value="<?php echo $nama; ?>"  name="nama" placeholder="Enter name">
                         <span class="invalid-feedback"><?php echo form_error('nama'); ?> </span>
                       </div>


                       <div class="col-md-3 mb-3">
                          <label class="form-label">Tempat/Kota Lahir</label>
                           <input type="text" class="form-control  <?= form_error('kota_lahir') ? 'is-invalid' : '' ?>"  value="<?php echo set_value('kota_lahir'); ?>"  name="kota_lahir" placeholder="kota lahir">
                           <span class="invalid-feedback"><?php echo form_error('kota_lahir'); ?> </span>
                       </div>

                       <div class="col-md-2 mb-3">
                   
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control  <?= form_error('tgl_lahir') ? 'is-invalid' : '' ?>"  value="<?php echo set_value('tgl_lahir'); ?>"  name="tgl_lahir" placeholder="Enter name">
                            <span class="invalid-feedback"><?php echo form_error('tgl_lahir'); ?> </span>
                
                       </div>
                 

                        <div class="col-md-3 mb-3">
                              <label class="form-label">Jenis Kelamin</label>
                            <select name="jns_kel" class="form-control">
                                <option value="1">Laki-laki</option>
                                <option value="2">Perempuan</option>

                            </select>
                        
                         </div>
            
                         <div class="col-md-4 mb-3">
                          <label class="form-label">Status Kawin</label>
                              <label class="form-check form-check-inline">
                                <input class="form-check-input" name="status_kawin" value="0" type="radio" name="radios-inline">
                                <span class="form-check-label">Belum Menikah</span>
                              </label>

                              <label class="form-check form-check-status_kawin">
                                <input class="form-check-input" name="status_kawin" value="1" type="radio" name="radios-inline">
                                <span class="form-check-label">Menikah</span>
                              </label>

                              
                              <label class="form-check form-check-inline">
                                <input class="form-check-input" name="status_kawin" value="2" type="radio" name="radios-inline">
                                <span class="form-check-label">Janda/duda</span>
                              </label>
                         </div>

                       <div class="col-md-4 mb-3">
                          <label class="form-label">Pendidikan</label>
                          <select name="id_pendidikan"  class="form-control mr-2 float-left">
                            <?php
                                for ($j=0; $j < count($list_pendidikan) ; $j++) { 
                                    $id_pend = $list_pendidikan[$j]->id;
                                    $nama_pend = $list_pendidikan[$j]->pendidikan;
                                    echo '<option value="'.$id_pend.'">'.$nama_pend.'</option>';
                              
                                }
                            ?>

                            </select>  

                       </div>

                       <div class="col-md-4 mb-3">
                   
                            <label class="form-label">Jurusan</label>
                            <input type="text" class="form-control  <?= form_error('jurusan') ? 'is-invalid' : '' ?>"  value="<?php echo set_value('jurusan'); ?>"  name="jurusan" placeholder="Masukkan jurusan">
                            <span class="invalid-feedback"><?php echo form_error('jurusan'); ?> </span>
                
                       </div>

                       <div class="col-md-4 mb-3">
                   
                            <label class="form-label">Nama Sekolah/Perguruan Tinggi</label>
                            <input type="text" class="form-control  <?= form_error('nama_sekolah') ? 'is-invalid' : '' ?>"  value="<?php echo set_value('nama_sekolah'); ?>"  name="nama_sekolah" placeholder="Masukkan nama sekolah">
                            <span class="invalid-feedback"><?php echo form_error('nama_sekolah'); ?> </span>
                
                       </div>
                 
                       
                       <div class="col-md-4 mb-3">
                   
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control  <?= form_error('email') ? 'is-invalid' : '' ?>"  value="<?php echo $email; ?>"  name="email" placeholder="Masukkan Email">
                            <span class="invalid-feedback"><?php echo form_error('email'); ?> </span>
                
                       </div>
              
                       <div class="col-md-4 mb-3">
                          <label class="form-label">No Handphone</label>
                           <input type="text" class="form-control  <?= form_error('no_hp') ? 'is-invalid' : '' ?>"  value="<?php echo set_value('no_hp'); ?>"  name="no_hp" placeholder="Masukkan No Hanphone">
                           <span class="invalid-feedback"><?php echo form_error('no_hp'); ?> </span>
                       </div>
                       
                       <div class="col-md-4 mb-3">
                   
                            <label class="form-label">No KTP</label>
                            <input type="text" class="form-control  <?= form_error('ktp') ? 'is-invalid' : '' ?>"  value="<?php echo set_value('ktp'); ?>"  name="ktp" placeholder="Masukkan No KTP">
                            <span class="invalid-feedback"><?php echo form_error('ktp'); ?> </span>
                
                       </div>

                       <div class="col-md-4 mb-3">
                    
                            <label class="form-label">NPWP</label>
                            <input type="text" class="form-control  <?= form_error('npwp') ? 'is-invalid' : '' ?>"  value="<?php echo set_value('npwp'); ?>"  name="npwp" placeholder="Masukkan No npwp">
                            <span class="invalid-feedback"><?php echo form_error('npwp'); ?> </span>
                
                        </div>
                        <div class="col-md-4 mb-3">
                            
                            <label class="form-label">No Rekening</label>
                            <input type="text" class="form-control  <?= form_error('no_rek') ? 'is-invalid' : '' ?>"  value="<?php echo set_value('no_rek'); ?>"  name="no_rek" placeholder="Masukkan No Rekening Bank DKI">
                            <span class="invalid-feedback"><?php echo form_error('no_rek'); ?> </span>
                
                        </div>

                        <div class="col-md-4 mb-3">
                            
                            <label class="form-label">Alamat</label>
                                <textarea name="alamat" class="form-control"></textarea>
                        </div>

                
                    
              </div><!--row-->

              <br>
              <h3>DATA KEPEGAWAIAN</h3>

              <div class="row">
                    <div class="col-md-2 mb-3">
                        
                        <label class="form-label">Tanggal Masuk</label>
                        <input type="date" class="form-control  <?= form_error('tgl_masuk') ? 'is-invalid' : '' ?>"  value="<?php echo set_value('tgl_masuk'); ?>"  name="tgl_masuk" placeholder="Enter Tanggal Masuk">
                        <span class="invalid-feedback"><?php echo form_error('tgl_masuk'); ?> </span>
            
                    </div>

                    <div class="col-md-3 mb-3">
                    <label class="form-label">NIP (Nomor Induk Pegawai)</label>
                    <input type="text" class="form-control  <?= form_error('nip') ? 'is-invalid' : '' ?>"  value="<?php echo set_value('nip'); ?>"  name="nip" placeholder="Enter NIP">
                    <span class="invalid-feedback"><?php echo form_error('nip'); ?> </span>
                    </div>


                    <div class="col-md-3 mb-3">
                    <label class="form-label">Jabatan</label>
                        <select name="id_jabatan"  class="form-control">
                            <?php
                            for ($j=0; $j < count($mst_jabatan) ; $j++) { 
                            $id_jab = $mst_jabatan[$j]->id;
                            $jabatan = $mst_jabatan[$j]->nama;
                                    echo '<option value="'.$id_jab.'">'.$jabatan.'</option>';
                            }
                            ?>

                        </select> 
                    </div>
                    
                    <div class="col-md-4 mb-3">
                    <label class="form-label">Lokasi Kerja</label>
                        <select name="id_puskesmas"  class="form-control">
                            <?php
                                for ($j=0; $j < count($mst_puskesmas) ; $j++) { 
                                    $id_puskes = $mst_puskesmas[$j]->id_puskesmas;
                                    $nama_puskes = $mst_puskesmas[$j]->nama;

                                    echo '<option value="'.$id_puskes.'">'.$nama_puskes.'</option>';
                                   
                                    
                                }
                            ?>

                        </select> 
                    </div>
                              
              </div><!--row-->

                <br>


            <div class="mb-3">
              <label class="form-check">
                <input type="checkbox" class="form-check-input"/>
                <span class="form-check-label">Agree the <a href="./terms-of-service.html" tabindex="-1">terms and policy</a>.</span>
              </label>
            </div>
            <div class="form-footer">
              <button type="submit" class="btn btn-primary w-100">Simpan</button>
            </div>
          </div>
        </form>
        <div class="text-center text-secondary mt-3">
          Already have account? <a href="<?php echo base_url();?>login/index" tabindex="-1">Sign in</a>
        </div>
      </div>
    </div>
    <!-- Libs JS -->
    <!-- Tabler Core -->
    <script src="<?php echo base_url();?>assets/js/tabler.min.js?1685973381" defer></script>
    <script src="<?php echo base_url();?>assets/js/demo.min.js?1685973381" defer></script>
  </body>
</html>