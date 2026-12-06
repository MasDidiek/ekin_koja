<?php
$pegawai = $detail_pegawai[0];
$penilai = $validator[0] ?? null;

//print_array($kapus);
$atasan = $atasan_penilai[0] ?? null;
$rating_labels = ['diatas' => 'DI ATAS EKSPEKTASI', 'sesuai' => 'SESUAI EKSPEKTASI', 'dibawah' => 'DI BAWAH EKSPEKTASI'];
$predikat_labels = ['SB' => 'SANGAT BAIK', 'B' => 'BAIK', 'BP' => 'BUTUH PERBAIKAN', 'K' => 'KURANG', 'KS' => 'SANGAT KURANG'];
$kode_hasil = $rekap_evaluasi->rating_hasil_kerja ?? '';
$kode_perilaku = $rekap_evaluasi->rating_perilaku_kerja ?? '';
$kode_predikat = $rekap_evaluasi->predikat_kinerja ?? '';
$rating_hasil = $rating_labels[$kode_hasil] ?? ($kode_hasil === '' ? 'Belum diisi' : 'Kode tidak dikenal: ' . $kode_hasil);
$rating_perilaku = $rating_labels[$kode_perilaku] ?? ($kode_perilaku === '' ? 'Belum diisi' : 'Kode tidak dikenal: ' . $kode_perilaku);
$predikat = $predikat_labels[$kode_predikat] ?? ($kode_predikat === '' ? 'Belum diisi' : 'Kode tidak dikenal: ' . $kode_predikat);
$tanggal_cetak = format_full(date('Y-m-d'));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dokumen Evaluasi Kinerja Pegawai - <?= html_escape($pegawai->puskesmas ?: '-'); ?></title>
  <style>
    @page portrait-page {
      size: A4 portrait;
      margin: 12mm;
    }
    @page landscape-page {
      size: A4 landscape;
      margin: 10mm;
    }

    * {
      box-sizing: border-box;
      -webkit-print-color-adjust: exact !important;
      print-color-adjust: exact !important;
    }

    body {
      font-family: Arial, Helvetica, sans-serif;
      font-size: 11px;
      color: #000;
      margin: 0;
      padding: 0;
      background-color: #f0f0f0;
    }

    .page-portrait {
      page: portrait-page;
      width: 210mm;
      min-height: 297mm;
      padding: 12mm;
      margin: 10px auto;
      background: #fff;
      box-shadow: 0 0 5px rgba(0,0,0,0.1);
      break-after: page;
      page-break-after: always;
    }

    .page-landscape {
      page: landscape-page;
      width: 297mm;
      padding: 10mm;
      margin: 10px auto;
      background: #fff;
      box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }

    @media print {
      body { background: none; }
      .page-portrait, .page-landscape {
        width: 100%;
        min-height: auto;
        padding: 0;
        margin: 0;
        box-shadow: none;
      }
      thead { display: table-header-group; }
      tr {
        break-inside: avoid;
        page-break-inside: avoid;
      }
    }

    .text-uppercase{
      text-transform: uppercase;
    }

    .header-title {
      text-align: center;
      font-weight: bold;
      font-size: 12px;
      line-height: 1.4;
      margin-bottom: 12px;
    }

    .meta-bar {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      margin-bottom: 4px;
      font-size: 11px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 10px;
    }

    th, td {
      border: 1px solid #000;
      padding: 5px 6px;
      vertical-align: top;
      text-align: left;
      line-height: 1.35;
    }

    .bg-cyan {
      background-color: #82eeee !important;
      font-weight: bold;
    }

    .text-center { text-align: center !important; }
    .font-bold { font-weight: bold; }
    .v-middle { vertical-align: middle !important; }

    .ttd-grid-2 {
      display: flex;
      justify-content: space-between;
      margin-top: 25px;
      padding: 0 20px;
      text-align: center;
    }
    .ttd-box { width: 240px; }
    .ttd-space { height: 65px; }

    .ttd-right-wrapper {
      display: flex;
      justify-content: flex-end;
      margin-top: 20px;
      padding-right: 40px;
      break-inside: avoid;
    }

    .chart-container {
      border: 1px solid #000;
      border-top: none;
      padding: 10px;
      text-align: center;
      margin-bottom: 15px;
    }

    ul.perilaku-list {
      margin: 3px 0 0 0;
      padding-left: 14px;
    }
    ul.perilaku-list li { margin-bottom: 2px; }
  </style>
</head>
<body>

  <!-- HALAMAN 1: PORTRAIT -->
  <div class="page-portrait">
    <div class="header-title">
      <img src="<?php echo base_url();?>assets/images/garuda.png" alt="garuda" width="100"><br>
      DOKUMEN EVALUASI KINERJA PEGAWAI<br>
      PERIODE : <?= html_escape($map_periode[$periode]['judul']) ?>
    </div>

    <table>
      <tr>
        <td colspan="4" style="border-bottom: none;">
          <div style="display: flex; justify-content: space-between;">
            <div style="padding-top: 12px;"><?= html_escape($pegawai->puskesmas ?: '-'); ?></div>
            <div>
              PERIODE PENILAIAN :<br>
              <?= html_escape($map_periode[$periode]['rentang']) ?>
            </div>
          </div>
        </td>
      </tr>

      
      <?php

      //print_array($kapus);
      $jns_jabatan = $pegawai->jns_jabatan;
      if($jns_jabatan == 'fungsional') {
          $nama_atasan = $kapus->nama;
          $nip_atasan  = $kapus->nip;
          $golongan_atasan = $kapus->golongan ?? '';
          $jabatan_atasan = $kapus->jabatan ?? 'KEPALA PUSKESMAS';
          $puskesmas_atasan = $kapus->puskesmas ?? 'PUSKESMAS KOJA';

          $nama_atasan_penilai = 'MURNIASI HUTAPEA';
          $nip_atasan_penilai = '197605072006042006'; // Replace with the actual NIP if available
          $golongan_atasan_penilai = 'PEMBINA/(IV/A)'; // Replace with the actual golongan if available
          $jabatan_atasan_penilai = 'KEPALA SUKU DINAS'; // Replace with the actual jabatan if available
          $puskesmas_atasan_penilai = 'SUKU DINAS KESEHATAN KOTA ADM. JAKARTA UTARA'; // Replace with the actual puskesmas if available
      }else{
          $nama_atasan = $penilai->nama;
          $nip_atasan  = $penilai->nip;
          $golongan_atasan = $penilai->golongan ?? '';
          $jabatan_atasan = $penilai->jabatan ?? '';
          $puskesmas_atasan = $penilai->puskesmas ?? '';

          $nama_atasan_penilai =  $kapus->nama;
          $nip_atasan_penilai =  $kapus->nip; // Replace with the actual NIP if available
          $golongan_atasan_penilai = $kapus->golongan ?? ''; // Replace with the actual golongan if available
          $jabatan_atasan_penilai = 'KEPALA PUSKESMAS'; // Replace with the actual jabatan if available
          $puskesmas_atasan_penilai = 'PUSKESMAS KOJA'; // Replace with the actual puskesmas if available


      }

?>

      <!-- 1. PEGAWAI YANG DINILAI -->
      <tr>
        <td rowspan="6" class="bg-cyan text-center v-middle" style="width: 30px;">1.</td>
        <td colspan="3" class="bg-cyan">PEGAWAI YANG DINILAI</td>
      </tr>
      <tr>
        <td style="width: 210px;">NAMA</td>
        <td style="width: 15px;" class="text-center">:</td>
        <td class="text-uppercase"><?= html_escape($pegawai->nama ?: '-'); ?></td>
      </tr>
      <tr>
        <td>NIP</td>
        <td class="text-center">:</td>
        <td><?= html_escape($pegawai->nip ?: '-'); ?></td>
      </tr>
      <tr>
        <td>PANGKAT/GOL. RUANG</td>
        <td class="text-center">:</td>
        <td><?= html_escape($pegawai->golongan ?: '-'); ?></td>
      </tr>
      <tr>
        <td>JABATAN</td>
        <td class="text-center">:</td>
        <td  class="text-uppercase"><?= html_escape($pegawai->jabatan ?: '-'); ?></td>
      </tr>
      <tr>
        <td>UNIT KERJA</td>
        <td class="text-center">:</td>
        <td  class="text-uppercase"><?= html_escape($pegawai->puskesmas ?: '-'); ?></td>
      </tr>

      <!-- 2. PEJABAT PENILAI KINERJA -->
      <tr>
        <td rowspan="6" class="bg-cyan text-center v-middle">2.</td>
        <td colspan="3" class="bg-cyan">PEJABAT PENILAI KINERJA</td>
      </tr>
      <tr>
        <td>NAMA</td>
        <td class="text-center">:</td>
        <td  class="text-uppercase"><?= html_escape($nama_atasan); ?></td>
      </tr>
      <tr>
        <td>NIP</td>
        <td class="text-center">:</td>
        <td  class="text-uppercase"><?= html_escape($nip_atasan); ?></td>
      </tr>
      <tr>
        <td>PANGKAT/GOL. RUANG</td>
        <td class="text-center">:</td>
        <td  class="text-uppercase"><?= html_escape($golongan_atasan); ?></td>
      </tr>
      <tr>
        <td>JABATAN</td>
        <td class="text-center">:</td>
        <td  class="text-uppercase"><?= html_escape($jabatan_atasan); ?></td>
      </tr>
      <tr>
        <td>UNIT KERJA</td>
        <td class="text-center">:</td>
        <td  class="text-uppercase"><?= html_escape($puskesmas_atasan); ?></td>
      </tr>

      <!-- 3. ATASAN PEJABAT PENILAI KINERJA -->
      <tr>
        <td rowspan="6" class="bg-cyan text-center v-middle">3.</td>
        <td colspan="3" class="bg-cyan">ATASAN PEJABAT PENILAI KINERJA</td>
      </tr>
      <tr>
        <td>NAMA</td>
        <td class="text-center">:</td>
        <td  class="text-uppercase"><?= html_escape($nama_atasan_penilai); ?></td>
      </tr>
      <tr>
        <td>NIP</td>
        <td class="text-center">:</td>
        <td  class="text-uppercase"><?= html_escape($nip_atasan_penilai); ?></td>
      </tr>
      <tr>
        <td>PANGKAT/GOL. RUANG</td>
        <td class="text-center">:</td>
        <td  class="text-uppercase"><?= html_escape($golongan_atasan_penilai); ?></td>
      </tr>
      <tr>
        <td>JABATAN</td>
        <td class="text-center">:</td>
        <td  class="text-uppercase"><?= html_escape($jabatan_atasan_penilai); ?></td>
      </tr>
      <tr>
        <td>UNIT KERJA</td>
        <td class="text-center">:</td>
        <td  class="text-uppercase"><?= html_escape($puskesmas_atasan_penilai); ?></td>
      </tr>

      <!-- 4. EVALUASI KINERJA -->
      <tr>
        <td rowspan="3" class="bg-cyan text-center v-middle">4.</td>
        <td colspan="3" class="bg-cyan">EVALUASI KINERJA</td>
      </tr>
      <tr>
        <td>CAPAIAN KINERJA ORGANISASI</td>
        <td class="text-center">:</td>
        <td  class="text-uppercase">Belum tersedia</td>
      </tr>
      <tr>
        <td>PREDIKAT KINERJA PEGAWAI</td>
        <td class="text-center">:</td>
        <td  class="text-uppercase"><?= html_escape($predikat); ?></td>
      </tr>

      <!-- 5. CATATAN/REKOMENDASI -->
      <tr>
        <td rowspan="2" class="bg-cyan text-center v-middle">5.</td>
        <td colspan="3" class="bg-cyan">CATATAN/REKOMENDASI</td>
      </tr>
      <tr>
        <td class="v-middle">MENTORING</td>
        <td class="text-center v-middle">:</td>
        <td style="height: 36px; white-space: pre-line;"><?= html_escape($rekap_evaluasi->catatan_mentoring ?? '') ?: '-'; ?></td>
      </tr>
    </table>

    <div class="ttd-grid-2">
      <div class="ttd-box">
        Jakarta, <?= html_escape($tanggal_cetak); ?><br>
        Pegawai yang dinilai
        <div class="ttd-space"></div>
         <span  class="text-uppercase"><?= html_escape($pegawai->nama ?: '-'); ?></span>  <br>
        NIP <span  class="text-uppercase"><?= html_escape($pegawai->nip ?: '-'); ?></span>
      </div>
      <div class="ttd-box">
        Jakarta, <?= html_escape($tanggal_cetak); ?><br>
        Pejabat penilai kinerja
        <div class="ttd-space"></div>
        <span  class="text-uppercase"><?= html_escape($nama_atasan); ?></span><br>
        NIP <span  class="text-uppercase"><?= html_escape($nip_atasan); ?></span> 
       
      </div>
    </div>
  </div>

    <!-- =========================================================
       HALAMAN 2 - SELESAI: LANDSCAPE (EVALUASI HASIL KERJA)
       ========================================================= -->
  <div class="page-landscape">
    <div class="header-title">
      EVALUASI KINERJA PEGAWAI<br>
      PENDEKATAN HASIL KERJA KUANTITATIF<br>
      BAGI PEJABAT ADMINISTRASI DAN PEJABAT FUNGSIONAL<br><br>
      PERIODE : <?= html_escape($map_periode[$periode]['judul']); ?>
    </div>

    <div class="meta-bar">
      <div><?= html_escape($pegawai->puskesmas ?: '-'); ?></div>
      <div>PERIODE PENILAIAN : <?= html_escape($map_periode[$periode]['rentang']); ?></div>
    </div>

    <!-- TABEL IDENTITAS ATAS & GRAFIK POLA DISTRIBUSI (HALAMAN 2) -->
    <table style="margin-bottom: 0;">
      <tr class="bg-cyan text-center">
        <th style="width: 30px;" class="text-center">NO</th>
        <th colspan="2" class="text-center" style="width: 47%;">PEGAWAI YANG DINILAI</th>
        <th style="width: 30px;" class="text-center">NO</th>
        <th colspan="2" class="text-center">PEJABAT PENILAI KINERJA</th>
      </tr>
      <tr>
        <td class="text-center">1</td>
        <td style="width: 140px;">NAMA</td>
        <td><?= html_escape($pegawai->nama ?: '-'); ?></td>
        <td class="text-center">1</td>
        <td style="width: 140px;">NAMA</td>
        <td><?= html_escape($nama_atasan); ?></td>
      </tr>
      <tr>
        <td class="text-center">2</td>
        <td>NIP</td>
        <td><?= html_escape($pegawai->nip ?: '-'); ?></td>
        <td class="text-center">2</td>
        <td>NIP</td>
        <td><?= html_escape($nip_atasan); ?></td>
      </tr>
      <tr>
        <td class="text-center">3</td>
        <td>PANGKAT/GOL. RUANG</td>
        <td><?= html_escape($pegawai->golongan ?: '-'); ?></td>
        <td class="text-center">3</td>
        <td>PANGKAT/GOL. RUANG</td>
        <td><?= html_escape($golongan_atasan ?? '-'); ?></td>
      </tr>
      <tr>
        <td class="text-center">4</td>
        <td>JABATAN</td>
        <td><?= html_escape($pegawai->jabatan ?: '-'); ?></td>
        <td class="text-center">4</td>
        <td>JABATAN</td>
        <td><?= html_escape($jabatan_atasan ?? '-'); ?></td>
      </tr>
      <tr>
        <td class="text-center">5</td>
        <td>UNIT KERJA</td>
        <td><?= html_escape($pegawai->puskesmas ?: '-'); ?></td>
        <td class="text-center">5</td>
        <td>UNIT KERJA</td>
        <td><?= html_escape($puskesmas_atasan ?: '-'); ?></td>
      </tr>
      <tr>
        <td colspan="6" class="bg-cyan">CAPAIAN KINERJA ORGANISASI*</td>
      </tr>
      <tr>
        <td colspan="6">Belum tersedia</td>
      </tr>
      <tr>
        <td colspan="6" class="bg-cyan">POLA DISTRIBUSI :</td>
      </tr>
    </table>

    <!-- GRAFIK SVG POLA DISTRIBUSI -->
    <div class="chart-container">
      <?php if ($total_distribusi === 0): ?>
        <p>Belum ada data predikat kinerja untuk periode ini.</p>
      <?php else: ?>
      <p>Distribusi predikat seluruh pegawai pada periode ini (<?= (int) $total_distribusi; ?> pegawai).</p>
      <svg width="100%" height="225" viewBox="0 0 850 225">
        <!-- Garis Bantu Horizontal Tipis (Grid) -->
        <line x1="60" y1="15" x2="820" y2="15" stroke="#e5e7eb" stroke-dasharray="3,3" stroke-width="1"/>
        <line x1="60" y1="52.5" x2="820" y2="52.5" stroke="#e5e7eb" stroke-dasharray="3,3" stroke-width="1"/>
        <line x1="60" y1="90" x2="820" y2="90" stroke="#e5e7eb" stroke-dasharray="3,3" stroke-width="1"/>
        <line x1="60" y1="127.5" x2="820" y2="127.5" stroke="#e5e7eb" stroke-dasharray="3,3" stroke-width="1"/>

        <!-- Sumbu Y & Sumbu X Utama -->
        <line x1="60" y1="15" x2="60" y2="165" stroke="#333" stroke-width="1"/>
        <line x1="60" y1="165" x2="820" y2="165" stroke="#333" stroke-width="1"/>

        <!-- Label Angka Sumbu Y -->
        <text x="52" y="19" text-anchor="end" font-size="11">100</text>
        <text x="52" y="56" text-anchor="end" font-size="11">75</text>
        <text x="52" y="94" text-anchor="end" font-size="11">50</text>
        <text x="52" y="131" text-anchor="end" font-size="11">25</text>
        <text x="52" y="169" text-anchor="end" font-size="11">0</text>

        <!-- Label Kategori Sumbu X -->
        <g font-size="11" text-anchor="middle">
          <line x1="150" y1="165" x2="150" y2="170" stroke="#333"/>
          <text x="150" y="184">Sangat Kurang</text>

          <line x1="300" y1="165" x2="300" y2="170" stroke="#333"/>
          <text x="300" y="184">Kurang (Misconduct)</text>

          <line x1="450" y1="165" x2="450" y2="170" stroke="#333"/>
          <text x="450" y="184">Butuh Perbaikan</text>

          <line x1="600" y1="165" x2="600" y2="170" stroke="#333"/>
          <text x="600" y="184">Baik</text>

          <line x1="750" y1="165" x2="750" y2="170" stroke="#333"/>
          <text x="750" y="184">Sangat Baik</text>
        </g>

        <!-- GARIS BIRU: DATA KINERJA (AKUMULASI RIIL PEGAWAI) -->
        <polyline fill="none" stroke="#3b4cca" stroke-width="1.8" points="<?= $svg_polyline_biru; ?>" />
        <?php foreach ($svg_titik_biru as $tb): ?>
          <circle cx="<?= $tb['x']; ?>" cy="<?= $tb['y']; ?>" r="4" fill="#3b4cca"/>
        <?php endforeach; ?>

        <!-- Legenda Bawah -->
        <g transform="translate(360, 198)">
          <line x1="0" y1="9.5" x2="14" y2="9.5" stroke="#3b4cca" stroke-width="1.5"/>
          <circle cx="7" cy="9.5" r="3" fill="#3b4cca"/>
          <text x="20" y="13" font-size="9.5">DATA KINERJA</text>
        </g>
      </svg>
      <?php endif; ?>
      <p>Standar kinerja belum tersedia karena capaian kinerja organisasi belum diisi.</p>
    </div>


    <!-- =========================================================
         HALAMAN 3 - 6: TABEL HASIL KERJA UTAMA & TAMBAHAN
         ========================================================= -->
    <table style="page-break-before: always; break-before: page;">
      <thead>
        <tr>
          <th colspan="8" class="bg-cyan">A. KINERJA UTAMA</th>
        </tr>
        <tr>
          <th colspan="8" class="bg-cyan">HASIL KERJA</th>
        </tr>
        <tr class="bg-cyan text-center">
          <th style="width: 30px;" class="text-center v-middle">NO</th>
          <th style="width: 15%;" class="text-center v-middle">RENCANA HASIL KERJA ATASAN YANG DIINTERVENSI</th>
          <th style="width: 14%;" class="text-center v-middle">RENCANA HASIL KINERJA</th>
          <th style="width: 65px;" class="text-center v-middle">ASPEK</th>
          <th style="width: 17%;" class="text-center v-middle">INDIKATOR KINERJA INDIVIDU</th>
          <th style="width: 75px;" class="text-center v-middle">TARGET</th>
          <th style="width: 14%;" class="text-center v-middle">REALISASI BERDASARKAN BUKTI DUKUNG</th>
          <th class="text-center v-middle">UMPAN BALIK BERKELANJUTAN BERDASARKAN BUKTI DUKUNG</th>
        </tr>
        <tr class="bg-cyan text-center">
          <th class="text-center">(1)</th>
          <th class="text-center">(2)</th>
          <th class="text-center">(3)</th>
          <th class="text-center">(4)</th>
          <th class="text-center">(5)</th>
          <th class="text-center">(6)</th>
          <th class="text-center">(7)</th>
          <th class="text-center">(8)</th>
        </tr>
      </thead>
      <tbody>


             <?php if (empty($list_renkin)): ?>
                <tr><td colspan="8">Belum ada rencana hasil kerja untuk tahun ini.</td></tr>
             <?php else: ?>
             <?php foreach ($list_renkin as $index => $renkin):
                $detail_periode = $detail_evaluasi[$renkin->id];
                $catatan = [];
                $jumlah_validasi = 0;
                foreach ($detail_periode as $detail) {
                    if ((int) $detail->status === 1) {
                        $jumlah_validasi++;
                    }
                    if (isset($detail->catatan) && trim((string) $detail->catatan) !== '') {
                        $catatan[] = getBulan((int) $detail->bulan) . ': ' . trim($detail->catatan);
                    }
                }
             ?>
                <tr>
                    <td class="text-center v-middle"><?= $index + 1; ?></td>
                    <td><?= html_escape($renkin->renkin_atasan ?: '-'); ?></td>
                    <td><?= html_escape($renkin->rencana_hasil_kerja ?: '-'); ?></td>
                    <td><?= html_escape(($renkin->aspek ?? '') ?: '-'); ?></td>
                    <td><?= html_escape($renkin->indikator); ?></td>
                    <td><?= $detail_periode ? html_escape($renkin->target_periode . ' ' . $renkin->satuan) : 'Belum tersedia'; ?></td>
                    <td>
                      <?php if ($detail_periode): ?>
                        <?= html_escape($renkin->realisasi_periode . ' ' . $renkin->satuan); ?><br>
                        <small>Validasi: <?= $jumlah_validasi; ?>/<?= count($detail_periode); ?> bulan</small>
                      <?php else: ?>
                        Belum tersedia
                      <?php endif; ?>
                    </td>
                    <td style="white-space: pre-line;"><?= html_escape($catatan ? implode("\n", $catatan) : 'Belum tersedia'); ?></td>
                </tr>
             <?php endforeach; ?>
             <?php endif; ?>


        <!-- B. KINERJA TAMBAHAN -->
        <tr>
          <td colspan="8" class="bg-cyan">B. KINERJA TAMBAHAN</td>
        </tr>
        <tr style="height: 24px;">
          <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
        </tr>

        <!-- RATING HASIL KERJA -->
        <tr>
          <td colspan="8" class="bg-cyan">RATING HASIL KERJA*</td>
        </tr>
        <tr>
          <td colspan="8"><?= html_escape($rating_hasil); ?></td>
        </tr>
      </tbody>
    </table>


      <!-- TABEL PERILAKU KERJA -->
        <table style="margin-top: 10px;">
            <colgroup>
                <col style="width: 3.5%;">
                <col style="width: 20.5%;">
                <col style="width: 26%;">
            </colgroup>
            <thead>
                <tr class="bg-header">
                    <th colspan="3" class="text-left">PERILAKU KERJA</th>
                    <th>UMPAN BALIK BERKELANJUTAN BERDASARKAN BUKTI DUKUNG</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($perilaku_belum_lengkap): ?>
                    <tr>
                      <td colspan="4">Penilaian perilaku <?= html_escape($periode); ?> belum ada atau belum lengkap.</td></tr>
                <?php endif; ?>
                <?php if (!empty($perilaku_tahunan)): ?>
                    <?php foreach ($perilaku_tahunan as $index => $perilaku): ?>
                        <tr>
                            <td rowspan="2" class="text-center v-middle"><?= $index + 1 ?></td>
                            <td class="font-bold" width="40.5%"><?= html_escape($perilaku->sub_kategori) ?></td>
                            <td class="bg-header font-bold" width="30.5%">Ekspektasi Khusus Pimpinan :</td>
                            <td class="bg-header font-bold" width="30.5%">Umpan Balik :</td>
                        </tr>
                        <tr>
                            <td style="white-space: pre-line;"><?= html_escape($perilaku->panduan_perilaku ?: '-') ?></td>
                            <td style="white-space: pre-line;"><?= html_escape($perilaku->ekspektasi_pimpinan ?: '-') ?></td>
                            <td style="white-space: pre-line;"><?= html_escape($perilaku->umpan_balik ?: '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>


        <table>

        <!-- RATING Perilaku kerja -->
        <tr>
          <td colspan="8" class="bg-cyan">RATING PERILAKU KERJA*</td>
        </tr>
        <tr>
          <td colspan="8"><?= html_escape($rating_perilaku); ?></td>
        </tr>
    </table>
     <table>

        <!-- RATING Perilaku kerja -->
        <tr>
          <td colspan="8" class="bg-cyan">PREDIKAT KERJA PEGAWAI*</td>
        </tr>
        <tr>
          <td colspan="8"><?= html_escape($predikat); ?></td>
        </tr>
    </table>



    <div class="ttd-grid-2">
      <div class="ttd-box"></div>
      <div class="ttd-box">
        Jakarta, <?= html_escape($tanggal_cetak); ?><br>
        Pejabat penilai kinerja
        <div class="ttd-space"></div>
        <?= html_escape($nama_atasan ?? '-'); ?><br>
        NIP <?= html_escape($nip_atasan ?? '-'); ?>
      </div>
    </div>

  </div>

</body>
</html>
