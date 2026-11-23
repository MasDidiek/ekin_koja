<!DOCTYPE html>
<?php $theme = $this->session->userdata('theme'); ?>
<html lang="en" dir="ltr" data-bs-theme="<?php echo $theme; ?>" data-color-theme="Blue_Theme" data-layout="vertical">

<head>
  <?php $this->load->view('master/meta'); ?>
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/monthly.css">
</head>

<body>


  <div id="main-wrapper">
    <!-- Sidebar Start -->
    <aside class="left-sidebar with-vertical">
      <div><!-- ---------------------------------- -->
        <!-- Start Vertical Layout Sidebar -->
        <!-- ---------------------------------- -->


        <?php $this->load->view('layout/section/sidebar'); ?>

    </aside>

    <!--  Sidebar End -->
    <div class="page-wrapper">
      <!--  Header Start -->
      <?php $this->load->view('layout/section/header'); ?>
      <!--  Header End -->

      <?php

      $function = $this->uri->segment(3);
      $id_pegawai = $this->uri->segment(4);
      $message = $this->session->flashdata('message');


    
     
    
      $nama_pegawai = $pegawai[0]->nama;
      $nip = $pegawai[0]->nip;
      $jabatan = $pegawai[0]->jabatan;
      $puskesmas = $pegawai[0]->puskesmas;

    // $total_nilai_persen = $nilai_sikap[0]->total_nilai_persen ?? 0;

    $detail_pegawai = $pegawai[0];

    $jml_diatas = $rekap_penilaian_sikap->jml_diatas;
    $jml_sesuai = $rekap_penilaian_sikap->jml_sesuai;
    $jml_dibawah = $rekap_penilaian_sikap->jml_dibawah;
    $total_nilai_persen = $rekap_penilaian_sikap->total_nilai_persen;
    
    $message = $this->session->flashdata('success');
    $error = $this->session->flashdata('error');
    $penilaian_input = $this->session->flashdata('penilaian_tahunan_input');



      ?>


      <div class="body-wrapper">
        <div class="container-fluid">
          <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8"> Kinerja </h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="../main/index.html">Home / Penilaian Sikap</a>
                      </li>

                      <li> &nbsp; / &nbsp; </li>

                      <li class="breadcrumb-item active" aria-current="page">Penilaian Sikap</li>
                    </ol>
                  </nav>
                </div>
                <div class="col-3">
                  <div class="text-center mb-n5">

                  </div>
                </div>
              </div>
            </div>
          </div>


              <?php
               // print_array($rekap_penilaian_sikap);
               
              ?>


          <div class="card">
            <div class="card-body">
              <div class="row">
                <div class="col-12 mb-4">
                  <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 p-3 border rounded bg-white shadow-sm">
                    <div>
                      <h3 class="h5 fw-bold text-dark mb-1">Form Penilaian Perilaku Kerja (BerAKHLAK)</h3>
                      <p class="small text-muted mb-0">Periode penilaian: <?= $tw === 0 ? 'Tahunan' : 'TW' . $tw; ?> <?= (int) $tahun_renkin; ?>.</p>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2 bg-light px-3 py-2 rounded border">
                      <span class="small text-muted">Pegawai:</span>
                      <span class="small fw-bold text-dark"><?= $detail_pegawai->nama ?? 'Nama Pegawai'; ?> - <?= $detail_pegawai->jabatan ?? '-'; ?></span>
                      <span class="small text-muted">Hasil Penilaian:</span>
                      <span class="small fw-bold text-dark"><?= $total_nilai_persen; ?>%</span>
                    </div>
                  </div>
                </div>

                   <?php 
                
               ?>

       
              

                <!-- Alert Message -->
                <?php if($message != ''): ?>
                    <div class="p-4 alert alert-success">
                        <i data-lucide="check-circle" class="w-4 h-4 text-emerald-500"></i>
                        <span><?= html_escape($message); ?></span>
                    </div>
                <?php endif; ?>
                <?php if (!empty($error)): ?>
                    <div class="p-4 alert alert-danger">
                        <i data-lucide="circle-alert" class="w-4 h-4 text-rose-500"></i>
                        <span><?= html_escape($error); ?></span>
                    </div>
                <?php endif; ?>





                <div class="col-md-3">
                  <label for="periode">Tahun</label>
                  <input type="text" readonly class="periode" style="width: 150px;" id="periode" value="<?= html_escape($tahun_renkin); ?>">
                </div>
              </div>


              <div class="row">
                <div class="col-lg-10 d-flex align-items-stretch">
                  <div class="w-100 p-3">

                    <!-- FORM PENILAIAN -->
                    <form id="form-penilaian-sikap" action="<?= site_url('admin/renkin/simpan_penilaian_perilaku_tahunan'); ?>" method="POST">
                      <!-- Hidden Inputs -->
                      <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                      <input type="hidden" name="id_pegawai" value="<?= $detail_pegawai->id_pegawai ?? ''; ?>">
                      <input type="hidden" name="tahun" value="<?= html_escape($tahun_renkin); ?>">
                      <input type="hidden" name="tw" value="<?= $tw; ?>">

                      <div class="table-responsive border rounded bg-white shadow-sm mb-4">
                        <table class="table table-hover align-middle small text-secondary mb-0">
                          <thead class="table-light text-dark">
                            <tr>
                              <th class="py-3 px-3 text-center" style="width: 3rem;">No</th>
                              <th class="py-3 px-3" style="width: 11rem;">Nilai Dasar</th>
                              <th class="py-3 px-3">Panduan Perilaku & Ekspektasi Pimpinan</th>
                              <th class="py-3 px-3 text-center" style="width: 15rem;">Rating Evaluasi</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php if (!empty($indikator)): ?>
                              <?php foreach ($indikator as $index => $row):
                                // Ambil data nilai yang sudah ada sebelumnya (jika mode edit)
                                $val_ekspektasi = $existing_eval[$row->id]->ekspektasi_sesuai ?? 'sesuai';
                                $nilai_indikator = $this->Kinerja_model->get_nilai_indikator(
                                  $detail_pegawai->id_pegawai,
                                  $row->id,
                                  $periode,
                                  $jns_penilaian,
                                  $tw
                                );

                                $hasil_ekspektasi = !empty($nilai_indikator)
                                  ? $nilai_indikator->ekspektasi_sesuai
                                  : $val_ekspektasi;
                                if (isset($penilaian_input['ekspektasi'][$row->id]) && is_string($penilaian_input['ekspektasi'][$row->id])) {
                                  $hasil_ekspektasi = $penilaian_input['ekspektasi'][$row->id];
                                }
                                $catatan_pimpinan = $nilai_indikator->catatan_pimpinan ?? '';
                                if (isset($penilaian_input['catatan'][$row->id]) && is_string($penilaian_input['catatan'][$row->id])) {
                                  $catatan_pimpinan = $penilaian_input['catatan'][$row->id];
                                }
                              ?>
                                <tr>
                                  <td class="py-3 px-3 text-center fw-semibold text-muted align-top">
                                    <?= $index + 1; ?>
                                  </td>

                                  <!-- Nilai Dasar -->
                                  <td class="py-3 px-3 fw-bold text-dark align-top">
                                    <span class="d-block text-primary"><?= $row->sub_kategori; ?></span>
                                  </td>

                                  <!-- Panduan Perilaku & Ekspektasi -->
                                  <td class="py-3 px-3 align-top">
                                    <div class="mb-3">
                                      <span class="d-block small fw-semibold text-dark text-uppercase">Panduan Perilaku:</span>
                                      <div class="small text-muted mt-1" style="white-space: pre-line;"><?= trim($row->panduan_perilaku); ?></div>
                                    </div>
                                    <div class="bg-warning-subtle p-3 rounded border border-warning-subtle">
                                      <span class="d-block small fw-bold text-warning-emphasis">Ekspektasi Khusus Pimpinan:</span>
                                      <p class="small text-warning-emphasis fst-italic mt-1 mb-0"><?= $row->ekspektasi_pimpinan; ?></p>
                                    </div>
                                    <div class="mt-3">
                                      <label for="catatan-<?= (int) $row->id; ?>" class="form-label fw-semibold">Umpan Balik Pimpinan</label>
                                      <textarea class="form-control" id="catatan-<?= (int) $row->id; ?>" name="catatan[<?= (int) $row->id; ?>]" rows="3" placeholder="Tuliskan umpan balik untuk indikator ini (opsional)"><?= html_escape($catatan_pimpinan); ?></textarea>
                                    </div>
                                  </td>

                                  <!-- Opsi Pilihan Rating (Paling Kanan) -->
                                  <td class="py-3 px-3 align-top">
                                    <div class="bg-light p-2 rounded border">
                                      <label class="d-flex align-items-center gap-2 p-2 mb-1 rounded">
                                        <input type="radio" name="ekspektasi[<?= $row->id; ?>]" value="diatas"
                                          class="form-check-input m-0"
                                          <?= $hasil_ekspektasi === 'diatas' ? 'checked' : ''; ?> required>
                                        <span class="small fw-semibold text-success">Diatas Ekspektasi</span>
                                      </label>

                                      <label class="d-flex align-items-center gap-2 p-2 mb-1 rounded">
                                        <input type="radio" name="ekspektasi[<?= $row->id; ?>]" value="sesuai"
                                          class="form-check-input m-0"
                                          <?= $hasil_ekspektasi === 'sesuai' ? 'checked' : ''; ?>>
                                        <span class="small fw-semibold text-primary">Sesuai Ekspektasi</span>
                                      </label>

                                      <label class="d-flex align-items-center gap-2 p-2 mb-0 rounded">
                                        <input type="radio" name="ekspektasi[<?= $row->id; ?>]" value="dibawah"
                                          class="form-check-input m-0"
                                          <?= $hasil_ekspektasi === 'dibawah' ? 'checked' : ''; ?>>
                                        <span class="small fw-semibold text-danger">Dibawah Ekspektasi</span>
                                      </label>
                                    </div>
                                  </td>
                                </tr>
                              <?php endforeach; ?>
                            <?php endif; ?>
                          </tbody>
                        </table>
                      </div>

                      <!-- FOOTER / TOMBOL SIMPAN -->
                      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-2">
                        <a href="<?= site_url('admin/renkin/detail_renkin_pegawai?id_pegawai=' . (int) $detail_pegawai->id_pegawai . '&tahun=' . (int) $tahun_renkin . '&id_validator=' . (int) $id_validator . '&tw_perilaku=' . $tw . '#perilaku'); ?>" class="btn btn-light btn-sm fw-semibold">
                          Kembali
                        </a>

                        <button type="submit" id="btn-simpan" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-2 shadow-sm">
                          <i data-lucide="save" style="width: 1rem; height: 1rem;"></i>
                          <span>Simpan Penilaian Perilaku <?= $tw === 0 ? 'Tahunan' : 'TW' . $tw; ?></span>
                        </button>
                      </div>
                    </form>
                  </div>

                </div>
                <div class="col-lg-2 pt-4">


                  <!-- Ringkasan Nilai Perilaku -->
                  <?php
                  $total_indikator = (int) $jml_diatas + (int) $jml_sesuai + (int) $jml_dibawah;
                  $persen_diatas = $total_indikator > 0 ? round(((int) $jml_diatas / $total_indikator) * 100) : 0;
                  $persen_sesuai = $total_indikator > 0 ? round(((int) $jml_sesuai / $total_indikator) * 100) : 0;
                  $persen_dibawah = $total_indikator > 0 ? round(((int) $jml_dibawah / $total_indikator) * 100) : 0;
                  $total_nilai_persen = (float) $total_nilai_persen;
                  ?>
                  <div class="col-lg-12 col-md-12">
                    <div class="card border-0 shadow-sm">
                      <div class="card-body p-3">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                          <div>
                            <span class="text-muted small d-block mb-1">Ringkasan Penilaian</span>
                            <h3 class="fs-6 fw-bold mb-0">Nilai Perilaku (Berakhlak)</h3>
                          </div>
                          <span class="badge text-bg-primary rounded-pill px-3 py-2 fs-6">
                            <?= number_format($total_nilai_persen, 2, ',', '.') ?>%
                          </span>
                        </div>

                        <div class="progress mb-3" style="height: 8px;" aria-label="Distribusi nilai perilaku">
                          <div class="progress-bar bg-success" role="progressbar" style="width: <?= $persen_diatas ?>%" title="Diatas Ekspektasi: <?= $persen_diatas ?>%"></div>
                          <div class="progress-bar bg-primary" role="progressbar" style="width: <?= $persen_sesuai ?>%" title="Sesuai Ekspektasi: <?= $persen_sesuai ?>%"></div>
                          <div class="progress-bar bg-danger" role="progressbar" style="width: <?= $persen_dibawah ?>%" title="Dibawah Ekspektasi: <?= $persen_dibawah ?>%"></div>
                        </div>

                        <div class="d-grid gap-2">
                          <div class="d-flex align-items-center justify-content-between px-3 py-2 rounded bg-success-subtle text-success border border-success-subtle">
                            <span class="d-flex align-items-center gap-2 fw-semibold"><i data-lucide="trending-up" style="width: 1rem; height: 1rem;"></i> Diatas Ekspektasi</span>
                            <span class="d-flex align-items-baseline gap-1"><strong class="fs-5"><?= (int) $jml_diatas ?></strong><small><?= $persen_diatas ?>%</small></span>
                          </div>
                          <div class="d-flex align-items-center justify-content-between px-3 py-2 rounded bg-primary-subtle text-primary border border-primary-subtle">
                            <span class="d-flex align-items-center gap-2 fw-semibold"><i data-lucide="circle-check" style="width: 1rem; height: 1rem;"></i> Sesuai Ekspektasi</span>
                            <span class="d-flex align-items-baseline gap-1"><strong class="fs-5"><?= (int) $jml_sesuai ?></strong><small><?= $persen_sesuai ?>%</small></span>
                          </div>
                          <div class="d-flex align-items-center justify-content-between px-3 py-2 rounded bg-danger-subtle text-danger border border-danger-subtle">
                            <span class="d-flex align-items-center gap-2 fw-semibold"><i data-lucide="trending-down" style="width: 1rem; height: 1rem;"></i> Dibawah Ekspektasi</span>
                            <span class="d-flex align-items-baseline gap-1"><strong class="fs-5"><?= (int) $jml_dibawah ?></strong><small><?= $persen_dibawah ?>%</small></span>
                          </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between border-top mt-3 pt-2 text-muted small">
                          <span>Total indikator</span>
                          <strong class="text-body"><?= $total_indikator ?> indikator</strong>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- Ringkasan Nilai Perilaku -->

                </div>


              </div><!--row-->


              <script>
                function handleColorTheme(e) {
                  $("html").attr("data-color-theme", e);
                  $(e).prop("checked", !0);
                }
              </script>

              <?php $this->load->view('layout/section/theme-setting.php'); ?>

              <?php $this->load->view('master/request-cuti.php'); ?>

            </div>
            <div class="dark-transparent sidebartoggler"></div>
            <!-- Import Js Files -->

            <script src="<?php echo LIBS_JS_PATH; ?>jquery/dist/jquery.min.js"></script>
            <script src="<?php echo NEW_JS_PATH; ?>app.min.js"></script>
            <script src="../assets/js/app.init.js"></script>
            <script src="<?php echo LIBS_JS_PATH; ?>bootstrap/dist/js/bootstrap.bundle.min.js"></script>
            <script src="<?php echo LIBS_JS_PATH; ?>simplebar/dist/simplebar.min.js"></script>

            <script src="<?php echo NEW_JS_PATH; ?>sidebarmenu.js"></script>
            <script src="<?php echo NEW_JS_PATH; ?>theme.js"></script>
            <script src="<?php echo NEW_JS_PATH; ?>init.js"></script>

            <script src="<?php echo NEW_JS_PATH; ?>jquery.blockUI.js"></script>
            <script src="<?php echo NEW_JS_PATH; ?>block-ui.js"></script>


            <script src="<?php echo NEW_JS_PATH; ?>prettify.js"></script>
            <script src="<?php echo NEW_JS_PATH; ?>jquery.js"></script>
          

            <script src="<?php echo NEW_JS_PATH; ?>toastr-init.js"></script>


            <script>
              $(document).ready(function() {
                // Initialize any required JavaScript functionality here
              });
            </script>
</html>