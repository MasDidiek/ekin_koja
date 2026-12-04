<!DOCTYPE html>
<html lang="en" dir="ltr" data-bs-theme="light" data-color-theme="Blue_Theme" data-layout="vertical">

<head>
<?php  $this->load->view('master/meta');?>
<style>
         
         
         .loading-image{
              background: rgba(255,255,255,0.8) ;
              width: 100%;
              height: 100%;
              position: absolute;
              z-index: 888;
              text-align: center;
              display: none;
            }


         </style>
</head>

<body>
  <!-- <div class="toast toast-onload align-items-center text-bg-primary border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-body hstack align-items-start gap-6">
      <i class="ti ti-alert-circle fs-6"></i>
      <div>
        <h5 class="text-white fs-3 mb-1">Welcome to Modernize</h5>
        <h6 class="text-white fs-2 mb-0">Easy to costomize the Template!!!</h6>
      </div>
      <button type="button" class="btn-close btn-close-white fs-2 m-0 ms-auto shadow-none" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div> -->
  <!-- Preloader -->

  <div id="main-wrapper">
    <!-- Sidebar Start -->
    <aside class="left-sidebar with-vertical">
      <?php $this->load->view('layout/section/sidebar');?>
    </aside>


    
              <?php 
                
                    
                $id_pegawai = $this->session->userdata('id_pegawai');
                $message = $this->session->flashdata('message'); 
               
              
                
                $nip = $detail_pegawai[0]->nip;
                $pin = substr($nip, -4);
                $jns_jam_kerja= $detail_pegawai[0]->jns_jam_kerja;
                $nama_pegawai = $detail_pegawai[0]->nama;
                $id_puskesmas = $detail_pegawai[0]->id_puskesmas;
                $puskesmas = $detail_pegawai[0]->puskesmas;
               

            ?>


    <!--  Sidebar End -->
    <div class="page-wrapper">
      <!--  Header Start -->
      <?php $this->load->view('layout/section/header');?>
      <!--  Header End -->


      <div class="body-wrapper">
        <div class="container-fluid">
         
                        
          <div class="row">
              <div class="col-md-12">
                  <div class="card">
                      <div class="card-body">

                          <h5 class="card-title mb-3">
                              Capaian Kinerja Tahun <?= $tahun; ?>
                          </h5>

                          <div class="table-responsive">
                              <table class="table table-bordered table-hover align-middle">
                                  <thead class="table-light text-center">
                                      <tr>
                                          <th width="50">No</th>
                                          <th>Periode</th>
                                          <th>Bobot Aktifitas</th>
                                          <th>Perilaku</th>
                                          <th>Serapan</th>
                                          <th width="200">Total Capaian</th>
                                          <th width="100">Aksi</th>
                                          
                                      </tr>
                                  </thead>

                                  <tbody>
                                      <?php if (!empty($capaian_pertahun)): ?>

                                          <?php $no = 1; ?>
                                          <?php foreach ($capaian_pertahun as $row): ?>

                                              <?php
                                              $bulan = date('m', strtotime($row->periode . '-01'));
                                              $nama_bulan = getBulan($bulan);
                                              ?>

                                              <tr>
                                                  <td class="text-center"><?= $no++; ?></td>

                                                  <td class="text-center">
                                                      <a href="<?= site_url('kinerja/detail_capaian/' . $row->id); ?>"
                                                        class="fw-semibold text-primary">
                                                          <?= $row->periode; ?>
                                                      </a>
                                                  </td>

                                                  <td class="text-center">
                                                      <?= $row->bobot_aktifitas; ?>
                                                  </td>

                                                  <td class="text-center">
                                                      <?= $row->perilaku; ?>
                                                  </td>

                                                  <td class="text-center">
                                                      <?=  $row->serapan; ?>
                                                  </td>
                                                 

                                                  <td class="text-center">
                                                       <a href="<?= site_url('kinerja/detail_capaian/' . $row->id); ?>"
                                                        class="fw-semibold text-success">
                                                         <?=$row->total_capaian; ?>
                                                      </a>    
                                                  </td>
                                                   <td class="text-center d-flex justify-content-center">
                                                      <a href="<?= site_url('kinerja/detail_capaian/' . $row->id); ?>" class="btn btn-sm btn-primary me-2">Detail</a>
                                                      <a href="<?= site_url('kinerja/cetak_capaian/' . $row->id); ?>" class="btn btn-sm btn-light">Cetak</a>
                                                  </td>
                                              </tr>

                                          <?php endforeach; ?>

                                      <?php else: ?>

                                          <tr>
                                              <td colspan="6" class="text-center text-muted py-3">
                                                  Belum ada data capaian kinerja tahun <?= $tahun; ?>.
                                              </td>
                                          </tr>

                                      <?php endif; ?>
                                  </tbody>
                              </table>
                          </div>

                      </div>
                  </div>
              </div>
          </div>


                   

      <script>
          function handleColorTheme(e) {
            $("html").attr("data-color-theme", e);
            $(e).prop("checked", !0);
          }
        </script>

        <?php $this->load->view('layout/section/theme-setting.php');?>

        <?php $this->load->view('master/request-cuti.php');?>

  </div>
  <div class="dark-transparent sidebartoggler"></div>
  <!-- Import Js Files -->

    <script src="<?php echo LIBS_JS_PATH;?>jquery/dist/jquery.min.js"></script>
    <script src="<?php echo NEW_JS_PATH;?>app.min.js"></script>
    <script src="../assets/js/app.init.js"></script>
    <script src="<?php echo LIBS_JS_PATH;?>bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo LIBS_JS_PATH;?>simplebar/dist/simplebar.min.js"></script>

    <script src="<?php echo NEW_JS_PATH;?>sidebarmenu.js"></script>
    <script src="<?php echo NEW_JS_PATH;?>theme.js"></script>
    <script src="<?php echo NEW_JS_PATH;?>init.js"></script>
    <script src="<?php echo NEW_JS_PATH;?>jquery.blockUI.js"></script>
    <script src="<?php echo NEW_JS_PATH;?>block-ui.js"></script>

    <script src="<?php echo NEW_JS_PATH;?>prettify.js"></script>
    <script src="<?php echo NEW_JS_PATH;?>jquery.js"></script>
    <script src="<?php echo NEW_JS_PATH;?>bootstrap-datepicker.js"></script>


</body>

<script>
   
</script>


</html>