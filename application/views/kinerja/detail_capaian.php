<!DOCTYPE html>
<html lang="id" dir="ltr" data-bs-theme="light" data-color-theme="Blue_Theme" data-layout="vertical">
<head>
  <?php $this->load->view('master/meta'); ?>
  <style>
    .custom-table{
        width: 100%;
    }
    .custom-table th, .custom-table td {
      vertical-align: middle;
      padding: 0.5rem;
      border: 1px solid #dee2e6;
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
        <?php $pegawai = $detail_pegawai[0]; ?>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
          <div>
            <h4 class="mb-1">Detail Capaian Kinerja</h4>
            <p class="text-muted mb-0">Periode <?= html_escape($nama_bulan . ' ' . $tahun); ?></p>
          </div>
          <a href="<?= site_url('kinerja/capaian'); ?>" class="btn btn-outline-primary">Kembali</a>
        </div>

        

  <!-- Informasi Pegawai (Aksen Border Kiri Biru) -->
        <div class="card border-start border-1 border-light shadow-sm mb-4">
          <div class="card-body">
            <h5 class="card-title text-primary fw-semibold mb-3">Informasi Pegawai</h5>
            <div class="row g-2">
              <div class="col-md-6">
                <span class="text-muted">Nama:</span> 
                <strong class="text-dark"><?= html_escape($pegawai->nama); ?></strong>
              </div>
              <div class="col-md-6">
                <span class="text-muted">NIP:</span> 
                <strong class="text-dark"><?= html_escape($pegawai->nip); ?></strong>
              </div>
              <div class="col-md-6">
                <span class="text-muted">Jabatan:</span> 
                <strong class="text-dark"><?= html_escape($pegawai->jabatan); ?></strong>
              </div>
              <div class="col-md-6">
                <span class="text-muted">Unit kerja:</span> 
                <strong class="text-dark"><?= html_escape($pegawai->puskesmas); ?></strong>
              </div>
            </div>
          </div>
        </div>

              <!-- Rekap Capaian (Kotak Warna Berbeda per Metrik) -->
        <div class="card shadow-sm mb-4">
          <div class="card-body">
            <h5 class="card-title fw-semibold mb-3">Rekap Capaian</h5>
            <div class="row g-3">
              <?php 
              $metrik_capaian = array(
                array('label' => 'Bobot aktivitas', 'nilai' => $detail->bobot_aktifitas, 'bg' => 'bg-primary-subtle', 'border' => 'border-primary', 'text' => 'text-primary'),
                array('label' => 'Perilaku', 'nilai' => $detail->perilaku, 'bg' => 'bg-info-subtle', 'border' => 'border-info', 'text' => 'text-info'),
                array('label' => 'Serapan', 'nilai' => $detail->serapan, 'bg' => 'bg-warning-subtle', 'border' => 'border-warning', 'text' => 'text-warning-emphasis'),
                array('label' => 'Total capaian', 'nilai' => $detail->total_capaian, 'bg' => 'bg-success-subtle', 'border' => 'border-success', 'text' => 'text-success')
              );
              foreach ($metrik_capaian as $m): ?>
                <div class="col-6 col-lg-3">
                  <div class="border <?= $m['border']; ?> <?= $m['bg']; ?> rounded-3 p-3 h-100">
                    <div class="small fw-medium text-muted mb-1"><?= html_escape($m['label']); ?></div>
                    <div class="fs-4 fw-bold <?= $m['text']; ?>"><?= html_escape($m['nilai']); ?>%</div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            <div class="alert alert-light border mt-3 mb-0 py-2 small text-muted">
              Rekap capaian dan TKD adalah nilai tersimpan; rincian transaksi di bawah dapat berubah setelah rekap dibuat.
            </div>
          </div>
        </div>

        <!-- Baris Absensi & Aktivitas -->
        <div class="row g-4 mb-4">
          <!-- Rekap Absensi (Aksen Warning/Kuning-Oranye) -->
          <div class="col-lg-6">
            <div class="card border-top border-1 border-warning shadow-sm h-100 mb-0">
              <div class="card-body">
                <h5 class="card-title text-warning-emphasis fw-semibold mb-3">Rekap Absensi</h5>
                <?php if (!empty($absensi)): $absen = $absensi[0]; ?>
                  <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                      <tbody>
                      <?php foreach (array('Telat (menit)' => 'telat', 'Pulang awal (menit)' => 'pulang_awal', 'Izin (hari)' => 'izin', 'Sakit (hari)' => 'sakit', 'Sakit dengan surat (hari)' => 'sakit_dgn_sk', 'Alpa (hari)' => 'alpha', 'Cuti (hari)' => 'cuti', 'Dinas luar penuh (hari)' => 'dl_penuh') as $label => $field): ?>
                        <?php $val = isset($absen->$field) ? $absen->$field : 0; ?>
                        <tr>
                          <td><?= html_escape($label); ?></td>
                          <td class="text-end fw-semibold <?= ($val > 0 && in_array($field, array('telat', 'pulang_awal', 'alpha'))) ? 'text-danger' : 'text-dark'; ?>">
                            <?= isset($absen->$field) ? html_escape($absen->$field) : '-'; ?>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                <?php else: ?><p class="text-muted mb-0">Belum ada rekap absensi untuk periode ini.</p><?php endif; ?>
              </div>
            </div>
          </div>

          <!-- Rekap Aktivitas (Aksen Info/Biru Muda) -->
          <div class="col-lg-6">
            <div class="card border-top border-1 border-info shadow-sm h-100 mb-0">
              <div class="card-body">
                <h5 class="card-title text-info fw-semibold mb-3">Rekap Aktivitas</h5>
                <div class="table-responsive">
                  <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-light">
                      <tr>
                        <th>Status</th>
                        <th class="text-end">Jumlah</th>
                        <th class="text-end">Menit</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php 
                    $status_warna = array(
                      'total_input' => 'text-dark fw-semibold',
                      'disetujui'   => 'text-success fw-semibold',
                      'pending'     => 'text-warning-emphasis fw-semibold',
                      'ditolak'     => 'text-danger fw-semibold'
                    );
                    foreach (array('Total input' => 'total_input', 'Disetujui' => 'disetujui', 'Menunggu' => 'pending', 'Ditolak' => 'ditolak') as $label => $prefix): ?>
                      <?php $jumlah = $prefix . '_jumlah'; $menit = $prefix . '_menit'; ?>
                      <tr>
                        <td class="<?= $status_warna[$prefix]; ?>"><?= html_escape($label); ?></td>
                        <td class="text-end fw-semibold"><?= html_escape($aktifitas->$jumlah); ?></td>
                        <td class="text-end text-muted"><?= html_escape($aktifitas->$menit); ?></td>
                      </tr>
                    <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>

               <!-- Data Cuti (Aksen Abu-abu / Secondary) -->
        <div class="card border-top border-1 border-secondary shadow-sm mb-4">
          <div class="card-body">
            <h5 class="card-title fw-semibold mb-3">Data Cuti</h5>
            <?php if (!empty($cuti)): ?>
              <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                  <thead class="table-light">
                    <tr>
                      <th>Jenis cuti</th>
                      <th>Mulai</th>
                      <th>Selesai</th>
                      <th>Lama pengajuan</th>
                      <th>Status</th>
                      <th>Alasan</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php foreach ($cuti as $item): ?>
                    <?php 
                    $st_cuti = strtolower($item->status_akhir);
                    $badge_cuti = 'bg-primary-subtle text-primary';
                    if (strpos($st_cuti, 'setuju') !== false || strpos($st_cuti, 'approve') !== false) {
                      $badge_cuti = 'bg-success-subtle text-success';
                    } elseif (strpos($st_cuti, 'tolak') !== false || strpos($st_cuti, 'reject') !== false) {
                      $badge_cuti = 'bg-danger-subtle text-danger';
                    } elseif (strpos($st_cuti, 'tunggu') !== false || strpos($st_cuti, 'pending') !== false) {
                      $badge_cuti = 'bg-warning-subtle text-warning-emphasis';
                    }
                    ?>
                    <tr>
                      <td class="fw-medium"><?= html_escape($item->jenis_cuti); ?></td>
                      <td><?= html_escape($item->tgl_mulai); ?></td>
                      <td><?= html_escape($item->tgl_selesai); ?></td>
                      <td><span class="badge bg-secondary-subtle text-secondary-emphasis"><?= html_escape($item->lama_cuti); ?> hari</span></td>
                      <td><span class="badge <?= $badge_cuti; ?>"><?= html_escape($item->status_akhir); ?></span></td>
                      <td><?= html_escape($item->alasan_cuti); ?></td>
                    </tr>
                  <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              <p class="text-muted small mb-0">Lama pengajuan adalah total hari cuti, termasuk hari di luar bulan ini jika ada.</p>
            <?php else: ?><p class="text-muted mb-0">Tidak ada pengajuan cuti pada periode ini.</p><?php endif; ?>
          </div>
        </div>

        <!-- Penilaian Perilaku (Aksen Biru / Primary) -->
        <div class="card border-top border-1 border-primary shadow-sm mb-4">
          <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
              <h5 class="card-title text-primary fw-semibold mb-0">Penilaian Perilaku</h5>
              <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Bobot dalam rekap capaian: <?= html_escape($detail->perilaku); ?>%</span>
            </div>
            <?php if (!empty($perilaku)): ?>
              <div class="table-responsive">
                <table class="custom-table table-bordered table-hover align-middle mb-0">
                  <thead class="table-primary">
                    <tr>
                      <th>Kategori</th>
                      <th>Pertanyaan</th>
                      <th>Jawaban</th>
                      <th class="text-center">Poin</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php foreach ($perilaku as $item): ?>
                    <tr>
                      <td class="fw-medium"><?= html_escape($item->kategori); ?></td>
                      <td><?= html_escape($item->pertanyaan); ?></td>
                      <td><?= html_escape($item->jawaban); ?></td>
                      <td class="text-center fw-bold text-primary"><?= html_escape($item->poin); ?></td>
                    </tr>
                  <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php else: ?><p class="text-muted mb-0">Belum ada penilaian perilaku untuk periode ini.</p><?php endif; ?>
          </div>
        </div>
        <!-- Penilaian BerAKHLAK (Aksen Ungu / Indigo) -->
        <div class="card border-top border-1 shadow-sm mb-4" style="border-top-color: #6610f2 !important;">
          <div class="card-body">
            <h5 class="card-title fw-semibold mb-2" style="color: #6610f2;">Penilaian BerAKHLAK</h5>
            <?php if (!empty($berakhlak)): ?>
              <?php if ($rekap_berakhlak->jml_diatas + $rekap_berakhlak->jml_sesuai + $rekap_berakhlak->jml_dibawah > 0): ?>
                <div class="d-flex flex-wrap gap-2 mb-3">
                  <span class="badge bg-dark">Nilai BerAKHLAK: <?= html_escape($rekap_berakhlak->total_nilai_persen); ?>%</span>
                  <span class="badge bg-success-subtle text-success border border-success-subtle">Di atas: <?= html_escape($rekap_berakhlak->jml_diatas); ?></span>
                  <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Sesuai: <?= html_escape($rekap_berakhlak->jml_sesuai); ?></span>
                  <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Di bawah: <?= html_escape($rekap_berakhlak->jml_dibawah); ?></span>
                </div>
              <?php endif; ?>
              <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>Nilai dasar</th>
                      <th>Ekspektasi</th>
                      <th>Catatan pimpinan</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php foreach ($berakhlak as $item): ?>
                    <tr>
                      <td class="fw-semibold"><?= html_escape($item->sub_kategori); ?></td>
                      <td>
                        <?php 
                        $eks = $item->ekspektasi_sesuai;
                        $badge_eks = 'bg-secondary-subtle text-secondary';
                        if (stripos($eks, 'atas') !== false) $badge_eks = 'bg-success-subtle text-success';
                        elseif (stripos($eks, 'sesuai') !== false) $badge_eks = 'bg-primary-subtle text-primary';
                        elseif (stripos($eks, 'bawah') !== false) $badge_eks = 'bg-danger-subtle text-danger';
                        ?>
                        <span class="badge <?= $badge_eks; ?>"><?= html_escape($eks ?: 'Belum dinilai'); ?></span>
                      </td>
                      <td class="text-muted"><?= html_escape($item->catatan_pimpinan ?: '-'); ?></td>
                    </tr>
                  <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php else: ?><p class="text-muted mb-0">Belum ada penilaian BerAKHLAK untuk periode ini.</p><?php endif; ?>
          </div>
        </div>

        <!-- Rekap TKD (Aksen Hijau / Success) -->
        <div class="card border-top border-1 border-success shadow-sm mb-4">
          <div class="card-body">
            <h5 class="card-title text-success fw-semibold mb-3">Rekap TKD</h5>
            <?php if (!empty($tkd)): $rekap_tkd = $tkd[0]; ?>
              <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                  <tbody>
                  <?php foreach (array('TKD pokok' => 'tkd_pokok', 'Bruto' => 'bruto', 'PPh 21' => 'pph21', 'BPJS kesehatan' => 'bpjs', 'BPJS ketenagakerjaan' => 'bpjs_tk', 'TKD diterima' => 'thp') as $label => $field): ?>
                    <?php 
                    $is_thp = ($field === 'thp');
                    $is_potongan = in_array($field, array('pph21', 'bpjs', 'bpjs_tk'));
                    ?>
                    <tr class="<?= $is_thp ? 'table-success fw-bold fs-6' : ''; ?>">
                      <td class="<?= $is_thp ? 'text-success py-2' : ''; ?>"><?= html_escape($label); ?></td>
                      <td class="text-end <?= $is_thp ? 'text-success py-2' : ($is_potongan ? 'text-danger' : 'fw-medium'); ?>">
                        <?= isset($rekap_tkd->$field) ? ($is_potongan && $rekap_tkd->$field > 0 ? '- ' : '') . 'Rp ' . html_escape(rupiah($rekap_tkd->$field)) : '-'; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                  <tr class="table-light">
                    <td class="fw-medium">Capaian pada rekap TKD</td>
                    <td class="text-end fw-bold text-primary"><?= isset($rekap_tkd->capaian) ? html_escape($rekap_tkd->capaian) . '%' : '-'; ?></td>
                  </tr>
                  </tbody>
                </table>
              </div>
            <?php else: ?><p class="text-muted mb-0">Belum ada rekap TKD untuk periode ini.</p><?php endif; ?>
          </div>
        </div>

      </div>
    </div>
    <?php $this->load->view('layout/section/theme-setting.php'); ?>
    <?php $this->load->view('master/request-cuti.php'); ?>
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
    $(e).prop("checked", true);
  }
</script>
</body>
</html>

