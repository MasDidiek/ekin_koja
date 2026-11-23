<!DOCTYPE html>
<?php $theme = $this->session->userdata('theme'); ?>
<html lang="id" dir="ltr" data-bs-theme="<?= html_escape($theme); ?>" data-color-theme="Blue_Theme" data-layout="vertical">
<head>
  <?php $this->load->view('master/meta'); ?>
  <link rel="stylesheet" href="<?= base_url('assets/css/renkin-status.css'); ?>">
  <style>
    .table-custom {
      width: 100%;
      border-collapse: collapse;
    }
    .table-custom-0 th,
    .table-custom-0 td {
      border: 1px solid #dee2e6;
      padding: 0.5rem;
      color: #4b5056;
      font-size: 0.775rem; /* 12px */
      font-family: Arial, sans-serif;
      text-align: center;
    }
  </style>
  
</head>
<body>
  <div id="main-wrapper">
    <aside class="left-sidebar with-vertical">
      <?php $this->load->view('layout/section/sidebar'); ?>
    </aside>
    <div class="page-wrapper">
      <?php $this->load->view('layout/section/header'); ?>
      <div class="body-wrapper">
        <div class="container-fluid">
          <div class="card bg-info-subtle shadow-none mb-4">
            <div class="card-body">
              <h4 class="fw-semibold mb-0">Detail Renkin Pegawai</h4>
            </div>
          </div>
          <div class="card">
            <div class="card-body">
              <?php
                $query = 'id_pegawai=' . (int) $id_pegawai . '&tahun=' . (int) $tahun_renkin . '&id_validator=' . (int) $id_validator;
                $pegawai = $detail_pegawai[0];
                $status_list = $this->rm->get_status_list();
                $status_classes = [
                  Renkin_model::STATUS_DRAFT => 'bg-light text-dark',
                  Renkin_model::STATUS_DIAJUKAN => 'renkin-status-amber',
                  Renkin_model::STATUS_DISETUJUI => 'renkin-status-emerald',
                  Renkin_model::STATUS_DITOLAK => 'bg-danger-subtle text-dark',
                  Renkin_model::STATUS_REVISI => 'bg-warning-subtle text-dark',
                ];
                $periode_validasi = strtotime('first day of previous month');
                $bulan_validasi = (int) date('n', $periode_validasi);
                $tahun_validasi = (int) date('Y', $periode_validasi);
                $success = $this->session->flashdata('renkin_success');
                $error = $this->session->flashdata('renkin_error');
              ?>
              <div class="d-flex flex-wrap justify-content-between gap-2 mb-4">
                <a class="btn btn-secondary" href="<?= site_url('admin/renkin/renkin_pegawai?tahun=' . (int) $tahun_renkin . '&id_validator=' . (int) $id_validator); ?>">
                  <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <div class="d-flex flex-wrap gap-2">
                  <a class="btn btn-outline-secondary" href="<?= site_url('admin/renkin/print_renkin?id_pegawai=' . (int) $id_pegawai . '&tahun=' . (int) $tahun_renkin); ?>" target="_blank" rel="noopener">
                    <i class="ti ti-printer"></i> Print SKP
                  </a>
                 <div class="btn-group">
                    <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="ti ti-printer"></i> Print Evaluasi
                    </button>
                    <ul class="dropdown-menu">
                      <li>
                        <a class="dropdown-item" href="<?= site_url('admin/renkin/print_renkin?id_pegawai=' . (int) $id_pegawai . '&tahun=' . (int) $tahun_renkin . '&jns=evaluasi&periode=TW1'); ?>" target="_blank" rel="noopener">
                          Triwulan I (Jan - Mar)
                        </a>
                      </li>
                      <li>
                        <a class="dropdown-item" href="<?= site_url('admin/renkin/print_renkin?id_pegawai=' . (int) $id_pegawai . '&tahun=' . (int) $tahun_renkin . '&jns=evaluasi&periode=TW2'); ?>" target="_blank" rel="noopener">
                          Triwulan II (Apr - Jun)
                        </a>
                      </li>
                      <li>
                        <a class="dropdown-item" href="<?= site_url('admin/renkin/print_renkin?id_pegawai=' . (int) $id_pegawai . '&tahun=' . (int) $tahun_renkin . '&jns=evaluasi&periode=TW3'); ?>" target="_blank" rel="noopener">
                          Triwulan III (Jul - Sep)
                        </a>
                      </li>
                      <li>
                        <a class="dropdown-item" href="<?= site_url('admin/renkin/print_renkin?id_pegawai=' . (int) $id_pegawai . '&tahun=' . (int) $tahun_renkin . '&jns=evaluasi&periode=TW4'); ?>" target="_blank" rel="noopener">
                          Triwulan IV (Okt - Des)
                        </a>
                      </li>
                      <li><hr class="dropdown-divider"></li>
                      <li>
                        <a class="dropdown-item fw-bold" href="<?= site_url('admin/renkin/print_renkin?id_pegawai=' . (int) $id_pegawai . '&tahun=' . (int) $tahun_renkin . '&jns=evaluasi&periode=TAHUNAN'); ?>" target="_blank" rel="noopener">
                          Tahunan (Jan - Des)
                        </a>
                      </li>
                    </ul>
                  </div>

                </div>
              </div>
              <div class="card bg-light shadow-none">
                <div class="card-body">
                  <h5><?= html_escape($pegawai->nama); ?></h5>
                  <div>NIP: <?= html_escape($pegawai->nip); ?></div>
                  <div><?= html_escape($pegawai->jabatan); ?> &mdash; <?= html_escape($pegawai->puskesmas); ?></div>
                  <div>Tahun: <?= (int) $tahun_renkin; ?></div>
                </div>
              </div>

              <ul class="nav nav-tabs" id="detail-renkin-tabs" role="tablist">
                <li class="nav-item" role="presentation"><button class="nav-link active" id="tab-kinerja" data-bs-toggle="tab" data-bs-target="#kinerja-utama" type="button" role="tab" aria-controls="kinerja-utama" aria-selected="true">Kinerja Utama</button></li>
                <li class="nav-item" role="presentation"><button class="nav-link" id="tab-perilaku" data-bs-toggle="tab" data-bs-target="#perilaku" type="button" role="tab" aria-controls="perilaku" aria-selected="false">Penilaian Perilaku</button></li>
                <li class="nav-item" role="presentation"><button class="nav-link" id="tab-lampiran" data-bs-toggle="tab" data-bs-target="#lampiran" type="button" role="tab" aria-controls="lampiran" aria-selected="false">Lampiran</button></li>
                <li class="nav-item" role="presentation"><button class="nav-link" id="tab-rating" data-bs-toggle="tab" data-bs-target="#rating" type="button" role="tab" aria-controls="rating" aria-selected="false">Rating Kinerja Pegawai</button></li>
              </ul>

              <div class="tab-content pt-4">
                <div class="tab-pane fade show active" id="kinerja-utama" role="tabpanel" aria-labelledby="tab-kinerja">
                  <h5 class="mb-3">Kinerja Utama</h5>
                  <?php if ($success): ?><div class="alert alert-success" role="alert"><?= html_escape($success); ?></div><?php endif; ?>
                  <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= html_escape($error); ?></div><?php endif; ?>
                  <p class="text-muted">Validasi bulanan tersedia untuk <?= html_escape(getBulan($bulan_validasi)); ?> <?= $tahun_validasi; ?> dan hanya dapat disimpan sekali.</p>
                  <?php if (!$can_access_perilaku): ?><div class="alert alert-warning">Validasi hanya dapat dilakukan oleh atasan penilai atau administrator.</div><?php endif; ?>
                  <?php if (empty($list_renkin)): ?>
                    <div class="alert alert-light border">Belum ada Renkin untuk tahun <?= (int) $tahun_renkin; ?>.</div>
                  <?php else: ?>
                    <div class="table-responsive">
                      <table class="table table-bordered align-middle">
                        <thead><tr><th>No</th><th>Indikator</th><th>Target Tahunan</th><th>Satuan</th><th>Status</th><th>Aksi</th></tr></thead>
                        <tbody>
                          <?php foreach ($list_renkin as $index => $renkin): ?>
                            <?php
                              $bulanan = [];
                              foreach ($detail_bulanan[$renkin->id] as $detail) {
                                $bulanan[(int) $detail->bulan] = $detail;
                              }
                              $periode_detail = $tahun_renkin === $tahun_validasi && isset($bulanan[$bulan_validasi]) ? $bulanan[$bulan_validasi] : null;
                            ?>
                            <tr>
                              <td><?= $index + 1; ?></td>
                              <td>
                                <?= html_escape($renkin->indikator); ?>
                                <div><button type="button" class="btn btn-link btn-sm p-0" data-bs-toggle="collapse" data-bs-target="#bulanan-<?= (int) $renkin->id; ?>" aria-expanded="false" aria-controls="bulanan-<?= (int) $renkin->id; ?>">Detail bulanan</button></div>
                              </td>
                              <td><?= html_escape($renkin->target_tahunan); ?></td>
                              <td><?= html_escape($renkin->satuan); ?></td>
                              <td><span class="badge renkin-status <?= isset($status_classes[(int) $renkin->status]) ? $status_classes[(int) $renkin->status] : 'bg-light text-dark'; ?>"><?= isset($status_list[(int) $renkin->status]) ? html_escape($status_list[(int) $renkin->status]['label']) : 'Status tidak diketahui'; ?></span></td>
                              <td>
                                <?php if ($can_access_perilaku && (int) $renkin->status === Renkin_model::STATUS_DIAJUKAN): ?>
                                  <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modal-validasi-target" data-id="<?= (int) $renkin->id; ?>" data-indikator="<?= html_escape($renkin->indikator); ?>">Validasi</button>
                                <?php elseif ($can_access_perilaku && (int) $renkin->status === Renkin_model::STATUS_DISETUJUI && $periode_detail && (int) $periode_detail->status !== 1): ?>
                                  <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modal-validasi-bulanan" data-id="<?= (int) $renkin->id; ?>" data-indikator="<?= html_escape($renkin->indikator); ?>" data-target="<?= html_escape($periode_detail->target); ?>" data-realisasi="<?= html_escape($periode_detail->realisasi); ?>" data-satuan="<?= html_escape($renkin->satuan); ?>">Validasi</button>
                                <?php elseif ((int) $renkin->status === Renkin_model::STATUS_DISETUJUI && $periode_detail && (int) $periode_detail->status === 1): ?>
                                  <span class="text-success"><?= html_escape(getBulan($bulan_validasi)); ?> sudah divalidasi</span>
                                <?php else: ?>
                                  <span class="text-muted">-</span>
                                <?php endif; ?>
                              </td>
                            </tr>
                            <tr class="collapse" id="bulanan-<?= (int) $renkin->id; ?>">
                              <td colspan="6">
                                <div class="table-responsive">
                                  <table class="table-custom table-custom-0 mb-0">
                                    <thead><tr><th>Bulan</th><th>Target</th><th>Realisasi</th><th>Validasi</th><th>Capaian</th><th>Status</th></tr></thead>
                                    <tbody>
                                      <?php $total_target = 0; $total_realisasi = 0; $total_validasi = 0; ?>
                                      <?php for ($bulan = 1; $bulan <= 12; $bulan++): ?>
                                        <?php $detail = isset($bulanan[$bulan]) ? $bulanan[$bulan] : null; ?>
                                        <tr>
                                          <td><?= html_escape(getBulan($bulan)); ?></td>
                                          <?php if ($detail): ?>
                                            <?php $total_target += (float) $detail->target; $total_realisasi += (float) $detail->realisasi; $total_validasi += (float) $detail->validasi; ?>
                                            <?php $capaian = (float) $detail->realisasi > 0 ? round((float) $detail->validasi / (float) $detail->realisasi * 100) : 0; ?>
                                            <td><?= html_escape($detail->target); ?></td>
                                            <td><?= html_escape($detail->realisasi); ?></td>
                                            <td><?= html_escape($detail->validasi); ?></td>
                                            <td><?= $capaian; ?>%</td>
                                            <td><span class="badge rounded-pill <?= (int) $detail->status === 1 ? 'bg-success' : 'bg-warning text-dark'; ?>"><?= (int) $detail->status === 1 ? 'Sudah divalidasi' : 'Belum divalidasi'; ?></span></td>
                                          <?php else: ?>
                                            <td colspan="5" class="text-muted">Data bulanan tidak tersedia.</td>
                                          <?php endif; ?>
                                        </tr>
                                      <?php endfor; ?>
                                    </tbody>
                                    <tfoot>
                                      <?php $total_capaian = $total_realisasi > 0 ? round($total_validasi / $total_realisasi * 100) : 0; ?>
                                      <tr>
                                        <th>Total Tahunan</th>
                                        <th><?= html_escape($total_target); ?></th>
                                        <th><?= html_escape($total_realisasi); ?></th>
                                        <th><?= html_escape($total_validasi); ?></th>
                                        <th><?= $total_capaian; ?>%</th>
                                        <th>-</th>
                                      </tr>
                                    </tfoot>
                                  </table>
                                </div>
                              </td>
                            </tr>
                          <?php endforeach; ?>
                        </tbody>
                      </table>
                    </div>
                  <?php endif; ?>
                </div>

                <div class="tab-pane fade" id="perilaku" role="tabpanel" aria-labelledby="tab-perilaku">
                  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h5 class="mb-0">Penilaian Perilaku</h5>
                    <?php if ($can_access_perilaku): ?>
                      <a href="<?= site_url('admin/renkin/penilaian_perilaku_tahunan?' . $query . '&tw=' . $tw_perilaku); ?>" class="btn btn-info btn-sm">Nilai <?= $tw_perilaku === 0 ? 'Tahunan' : 'TW' . $tw_perilaku; ?></a>
                    <?php endif; ?>
                  </div>
                  <?php if (!$can_access_perilaku): ?>
                    <div class="alert alert-warning">Penilaian perilaku tidak tersedia untuk akun ini atau pegawai belum memiliki atasan penilai.</div>
                  <?php else: ?>
                    <nav class="nav nav-pills flex-wrap gap-2 mb-3" aria-label="Periode penilaian perilaku">
                      <?php foreach ([1 => 'TW1', 2 => 'TW2', 3 => 'TW3', 4 => 'TW4', 0 => 'Tahunan'] as $tw => $label_periode): ?>
                        <a class="nav-link <?= $tw_perilaku === $tw ? 'active' : ''; ?>"
                           <?= $tw_perilaku === $tw ? 'aria-current="page"' : ''; ?>
                           href="<?= site_url('admin/renkin/detail_renkin_pegawai?' . $query . '&periode=' . $periode_rating . '&tw_perilaku=' . $tw . '#perilaku'); ?>"><?= $label_periode; ?></a>
                      <?php endforeach; ?>
                    </nav>
                    <?php if (empty($perilaku_renkin)): ?>
                      <div class="alert alert-light border">Belum ada data penilaian perilaku <?= $tw_perilaku === 0 ? 'tahunan' : 'TW' . $tw_perilaku; ?>.</div>
                    <?php else: ?>
                    <div class="table-responsive">
                      <table class="table align-middle">
                        <thead><tr><th>Nilai Dasar</th><th>Panduan dan Ekspektasi</th><th>Penilaian</th><th>Umpan Balik</th></tr></thead>
                        <tbody>
                          <?php foreach ($perilaku_renkin as $perilaku): ?>
                            <?php
                              $rating = ['diatas' => 'Di atas ekspektasi', 'sesuai' => 'Sesuai ekspektasi', 'dibawah' => 'Di bawah ekspektasi'];
                              $label = (int) $perilaku->status === 0 ? 'Belum dinilai' : ($rating[$perilaku->ekspektasi_sesuai] ?? 'Belum dinilai');
                            ?>
                            <tr>
                              <td><?= html_escape($perilaku->sub_kategori); ?></td>
                              <td><div style="white-space: pre-line;"><?= html_escape($perilaku->panduan_perilaku); ?></div><div class="mt-2"><strong>Ekspektasi:</strong> <?= html_escape($perilaku->ekspektasi_pimpinan); ?></div></td>
                              <td><?= html_escape($label); ?></td>
                              <td style="white-space: pre-line; color: #6c757d;"><?= html_escape($perilaku->catatan_pimpinan ?: '-'); ?></td>
                            </tr>
                          <?php endforeach; ?>
                        </tbody>
                      </table>
                    </div>
                    <?php endif; ?>
                  <?php endif; ?>
                </div>

                <div class="tab-pane fade" id="lampiran" role="tabpanel" aria-labelledby="tab-lampiran">
                  <h5>Lampiran</h5>
                  <?php
                    $jenis_lampiran = ['dukungan' => 'Dukungan Sumber Daya', 'pertanggungjawaban' => 'Skema Pertanggung Jawaban', 'konsekuensi' => 'Konsekuensi'];
                    $lampiran_by_jenis = array_fill_keys(array_keys($jenis_lampiran), []);
                    foreach ($lampiran_renkin as $lampiran) {
                      if (isset($lampiran_by_jenis[$lampiran->jenis])) {
                        $lampiran_by_jenis[$lampiran->jenis][] = $lampiran->isi;
                      }
                    }
                  ?>
                  <?php foreach ($jenis_lampiran as $jenis => $label): ?>
                    <div class="card border shadow-none mb-3">
                      <div class="card-body">
                        <h6><?= html_escape($label); ?></h6>
                        <?php if (empty($lampiran_by_jenis[$jenis])): ?>
                          <span class="text-muted">Belum ada data.</span>
                        <?php else: ?>
                          <ul class="mb-0">
                            <?php foreach ($lampiran_by_jenis[$jenis] as $isi): ?>
                              <li style="white-space: pre-line;"><?= html_escape($isi); ?></li>
                            <?php endforeach; ?>
                          </ul>
                        <?php endif; ?>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>

                <div class="tab-pane fade" id="rating" role="tabpanel" aria-labelledby="tab-rating">
                  <h5>Rating Kinerja Pegawai</h5>
                  <?php if (!$can_access_perilaku): ?>
                    <div class="alert alert-warning">Rating kinerja hanya tersedia untuk atasan penilai atau administrator.</div>
                  <?php else: ?>
                    <?php
                      $rating_success = $this->session->flashdata('rating_success');
                      $rating_error = $this->session->flashdata('rating_error');
                      $rating_input = $this->session->flashdata('rating_input');
                      $rating_values = [];
                      foreach (['rating_hasil_kerja', 'rating_perilaku_kerja', 'predikat_kinerja', 'catatan_mentoring'] as $field) {
                        $value = is_array($rating_input) && array_key_exists($field, $rating_input)
                          ? $rating_input[$field] : ($rekap_predikat ? $rekap_predikat->$field : '');
                        $rating_values[$field] = is_string($value) ? $value : '';
                      }
                      $pilihan_rating = ['diatas' => 'Di atas ekspektasi', 'sesuai' => 'Sesuai ekspektasi', 'dibawah' => 'Di bawah ekspektasi'];
                      $pilihan_predikat = ['SB' => 'Sangat Baik', 'B' => 'Baik', 'BP' => 'Butuh Perbaikan', 'K' => 'Kurang', 'KS' => 'Sangat Kurang'];
                    ?>
                    <?php if ($rating_success): ?><div class="alert alert-success" role="alert"><?= html_escape($rating_success); ?></div><?php endif; ?>
                    <?php if ($rating_error): ?><div class="alert alert-danger" role="alert"><?= html_escape($rating_error); ?></div><?php endif; ?>
                    <nav class="nav nav-pills flex-wrap gap-2 mb-3" aria-label="Periode rating kinerja">
                      <?php foreach (['TW1' => 'TW1', 'TW2' => 'TW2', 'TW3' => 'TW3', 'TW4' => 'TW4', 'TAHUNAN' => 'Tahunan'] as $key => $label): ?>
                        <a class="nav-link <?= $periode_rating === $key ? 'active' : ''; ?>"
                           <?= $periode_rating === $key ? 'aria-current="page"' : ''; ?>
                           href="<?= site_url('admin/renkin/detail_renkin_pegawai?' . $query . '&periode=' . $key . '&tw_perilaku=' . $tw_perilaku . '#rating'); ?>"><?= $label; ?></a>
                      <?php endforeach; ?>
                    </nav>
                    <p class="text-muted">Periode rating: <?= $periode_rating === 'TAHUNAN' ? 'Tahunan' : html_escape($periode_rating); ?> <?= (int) $tahun_renkin; ?></p>
                    <?php if (!$rekap_predikat && !$rating_input): ?>
                      <div class="alert alert-light border">Belum ada rating kinerja untuk periode ini.</div>
                    <?php endif; ?>
                    <form action="<?= site_url('admin/renkin/simpan_rating_kinerja'); ?>" method="post">
                      <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                      <input type="hidden" name="id_pegawai" value="<?= (int) $id_pegawai; ?>">
                      <input type="hidden" name="tahun" value="<?= (int) $tahun_renkin; ?>">
                      <input type="hidden" name="periode" value="<?= html_escape($periode_rating); ?>">
                      <input type="hidden" name="tw_perilaku" value="<?= $tw_perilaku; ?>">
                      <div class="row g-3">
                        <?php foreach (['rating_hasil_kerja' => 'Rating Hasil Kerja', 'rating_perilaku_kerja' => 'Rating Perilaku Kerja'] as $field => $label): ?>
                          <div class="col-md-6">
                            <label for="<?= $field; ?>" class="form-label"><?= $label; ?></label>
                            <select class="form-select" id="<?= $field; ?>" name="<?= $field; ?>">
                              <option value="">Belum diisi</option>
                              <?php foreach ($pilihan_rating as $key => $option): ?>
                                <option value="<?= $key; ?>" <?= $rating_values[$field] === $key ? 'selected' : ''; ?>><?= $option; ?></option>
                              <?php endforeach; ?>
                            </select>
                          </div>
                        <?php endforeach; ?>
                        <div class="col-md-6">
                          <label for="predikat_kinerja" class="form-label">Predikat Kinerja</label>
                          <select class="form-select" id="predikat_kinerja" name="predikat_kinerja">
                            <option value="">Belum diisi</option>
                            <?php foreach ($pilihan_predikat as $key => $option): ?>
                              <option value="<?= $key; ?>" <?= $rating_values['predikat_kinerja'] === $key ? 'selected' : ''; ?>><?= $option; ?></option>
                            <?php endforeach; ?>
                          </select>
                        </div>
                        <div class="col-12">
                          <label for="catatan_mentoring" class="form-label">Catatan Mentoring</label>
                          <textarea class="form-control" id="catatan_mentoring" name="catatan_mentoring" rows="4"><?= html_escape($rating_values['catatan_mentoring']); ?></textarea>
                        </div>
                        <div class="col-12"><button type="submit" class="btn btn-primary">Simpan Rating <?= $periode_rating === 'TAHUNAN' ? 'Tahunan' : html_escape($periode_rating); ?></button></div>
                      </div>
                    </form>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
          <div class="modal fade" id="modal-validasi-target" tabindex="-1" aria-labelledby="modal-validasi-target-label" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <form action="<?= site_url('admin/renkin/validasi_kinerja_utama'); ?>" method="post">
                  <div class="modal-header"><h5 class="modal-title" id="modal-validasi-target-label">Validasi Target Renkin</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                  <div class="modal-body">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="jenis" value="target">
                    <input type="hidden" name="id_pegawai" value="<?= (int) $id_pegawai; ?>">
                    <input type="hidden" name="tahun" value="<?= (int) $tahun_renkin; ?>">
                    <input type="hidden" name="id_renkin">
                    <p class="indikator-modal fw-semibold"></p>
                    <div class="mb-3">
                      <label class="form-check"><input class="form-check-input" type="radio" name="tindakan" value="setuju" checked> Setuju</label>
                      <label class="form-check"><input class="form-check-input" type="radio" name="tindakan" value="revisi"> Revisi</label>
                    </div>
                    <label class="form-label" for="catatan-target">Alasan revisi</label>
                    <textarea class="form-control" id="catatan-target" name="catatan" rows="3"></textarea>
                  </div>
                  <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan Validasi</button></div>
                </form>
              </div>
            </div>
          </div>
          <div class="modal fade" id="modal-validasi-bulanan" tabindex="-1" aria-labelledby="modal-validasi-bulanan-label" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <form action="<?= site_url('admin/renkin/validasi_kinerja_utama'); ?>" method="post">
                  <div class="modal-header"><h5 class="modal-title" id="modal-validasi-bulanan-label">Validasi Bulanan</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                  <div class="modal-body">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="jenis" value="bulanan">
                    <input type="hidden" name="id_pegawai" value="<?= (int) $id_pegawai; ?>">
                    <input type="hidden" name="tahun" value="<?= (int) $tahun_renkin; ?>">
                    <input type="hidden" name="bulan" value="<?= $bulan_validasi; ?>">
                    <input type="hidden" name="id_renkin">
                    <p class="indikator-modal fw-semibold"></p>
                    <p><?= html_escape(getBulan($bulan_validasi)); ?> <?= $tahun_validasi; ?></p>
                    <p>Target: <strong id="modal-target"></strong><br>Realisasi: <strong id="modal-realisasi"></strong></p>
                    <label for="angka-validasi" class="form-label">Angka Validasi</label>
                    <input type="number" class="form-control" id="angka-validasi" name="validasi" min="0" step="any" required>
                  </div>
                  <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan Validasi</button></div>
                </form>
              </div>
            </div>
          </div>
          <?php $this->load->view('layout/section/theme-setting.php'); ?>
          <?php $this->load->view('master/request-cuti.php'); ?>
        </div>
      </div>
    </div>
  </div>
  <div class="dark-transparent sidebartoggler"></div>
  <script src="<?= LIBS_JS_PATH; ?>jquery/dist/jquery.min.js"></script>
  <script src="<?= NEW_JS_PATH; ?>app.min.js"></script>
  <script src="<?= LIBS_JS_PATH; ?>bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= LIBS_JS_PATH; ?>simplebar/dist/simplebar.min.js"></script>
  <script src="<?= NEW_JS_PATH; ?>sidebarmenu.js"></script>
  <script src="<?= NEW_JS_PATH; ?>theme.js"></script>
  <script src="<?= NEW_JS_PATH; ?>init.js"></script>
  <script>
    function handleColorTheme(e) {
      $("html").attr("data-color-theme", e);
      $(e).prop("checked", !0);
    }

    var tabs = {
      '#kinerja-utama': 'tab-kinerja',
      '#perilaku': 'tab-perilaku',
      '#lampiran': 'tab-lampiran',
      '#rating': 'tab-rating'
    };
    if (Object.prototype.hasOwnProperty.call(tabs, window.location.hash)) {
      bootstrap.Tab.getOrCreateInstance(document.getElementById(tabs[window.location.hash])).show();
    }

    var targetModal = document.getElementById('modal-validasi-target');
    targetModal.addEventListener('show.bs.modal', function(event) {
      var form = targetModal.querySelector('form');
      form.reset();
      form.elements.id_renkin.value = event.relatedTarget.dataset.id;
      targetModal.querySelector('.indikator-modal').textContent = event.relatedTarget.dataset.indikator;
      form.elements.catatan.required = false;
    });
    targetModal.addEventListener('change', function() {
      var form = targetModal.querySelector('form');
      form.elements.catatan.required = form.elements.tindakan.value === 'revisi';
    });

    var bulananModal = document.getElementById('modal-validasi-bulanan');
    bulananModal.addEventListener('show.bs.modal', function(event) {
      var button = event.relatedTarget;
      var form = bulananModal.querySelector('form');
      form.reset();
      form.elements.id_renkin.value = button.dataset.id;
      bulananModal.querySelector('.indikator-modal').textContent = button.dataset.indikator;
      document.getElementById('modal-target').textContent = button.dataset.target + ' ' + button.dataset.satuan;
      document.getElementById('modal-realisasi').textContent = button.dataset.realisasi + ' ' + button.dataset.satuan;
    });
  </script>
</body>
</html>
