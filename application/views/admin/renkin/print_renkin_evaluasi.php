<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dokumen Evaluasi Kinerja Pegawai - Puskesmas Koja</title>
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

    .header-title {
      text-align: center;
      font-weight: bold;
      font-size: 12px;
      line-height: 1.4;
      margin-bottom: 12px;
    }

    .garuda-logo {
      width: 65px;
      height: auto;
      display: block;
      margin: 0 auto 8px auto;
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
      <img src="https://wikimedia.org" alt="Garuda" class="garuda-logo">
      DOKUMEN EVALUASI KINERJA PEGAWAI<br>
      PERIODE : <?= $periode ?>
    </div>

    <table>
      <tr>
        <td colspan="4" style="border-bottom: none;">
          <div style="display: flex; justify-content: space-between;">
            <div style="padding-top: 12px;">PUSKESMAS KOJA</div>
            <div>
              PERIODE PENILAIAN :<br>
              <?= $map_periode[$periode]['rentang'] ?>
            </div>
          </div>
        </td>
      </tr>

      <!-- 1. PEGAWAI YANG DINILAI -->
      <tr>
        <td rowspan="6" class="bg-cyan text-center v-middle" style="width: 30px;">1.</td>
        <td colspan="3" class="bg-cyan">PEGAWAI YANG DINILAI</td>
      </tr>
      <tr>
        <td style="width: 210px;">NAMA</td>
        <td style="width: 15px;" class="text-center">:</td>
        <td><?= $detail_pegawai[0]->nama ?></td>
      </tr>
      <tr>
        <td>NIP</td>
        <td class="text-center">:</td>
        <td><?= $detail_pegawai[0]->nip ?></td>
      </tr>
      <tr>
        <td>PANGKAT/GOL. RUANG</td>
        <td class="text-center">:</td>
        <td><?= $detail_pegawai[0]->golongan ?></td>
      </tr>
      <tr>
        <td>JABATAN</td>
        <td class="text-center">:</td>
        <td><?= $detail_pegawai[0]->jabatan ?></td>
      </tr>
      <tr>
        <td>UNIT KERJA</td>
        <td class="text-center">:</td>
        <td><?= $detail_pegawai[0]->puskesmas ?></td>
      </tr>

      <!-- 2. PEJABAT PENILAI KINERJA -->
      <tr>
        <td rowspan="6" class="bg-cyan text-center v-middle">2.</td>
        <td colspan="3" class="bg-cyan">PEJABAT PENILAI KINERJA</td>
      </tr>
      <tr>
        <td>NAMA</td>
        <td class="text-center">:</td>
        <td><?= $validator[0]->nama ?></td>
      </tr>
      <tr>
        <td>NIP</td>
        <td class="text-center">:</td>
        <td><?= $validator[0]->nip ?></td>
      </tr>
      <tr>
        <td>PANGKAT/GOL. RUANG</td>
        <td class="text-center">:</td>
        <td><?= $validator[0]->golongan ?></td>
      </tr>
      <tr>
        <td>JABATAN</td>
        <td class="text-center">:</td>
        <td><?= $validator[0]->jabatan ?></td>
      </tr>
      <tr>
        <td>UNIT KERJA</td>
        <td class="text-center">:</td>
        <td><?= $validator[0]->puskesmas ?></td>
      </tr>

      <!-- 3. ATASAN PEJABAT PENILAI KINERJA -->
      <tr>
        <td rowspan="6" class="bg-cyan text-center v-middle">3.</td>
        <td colspan="3" class="bg-cyan">ATASAN PEJABAT PENILAI KINERJA</td>
      </tr>
      <tr>
        <td>NAMA</td>
        <td class="text-center">:</td>
        <td>ANI RUSPITAWATI</td>
      </tr>
      <tr>
        <td>NIP</td>
        <td class="text-center">:</td>
        <td>196705081992122001</td>
      </tr>
      <tr>
        <td>PANGKAT/GOL. RUANG</td>
        <td class="text-center">:</td>
        <td>PEMBINA UTAMA MADYA/(IV/D)</td>
      </tr>
      <tr>
        <td>JABATAN</td>
        <td class="text-center">:</td>
        <td>KEPALA DINAS</td>
      </tr>
      <tr>
        <td>UNIT KERJA</td>
        <td class="text-center">:</td>
        <td>DINAS KESEHATAN</td>
      </tr>

      <!-- 4. EVALUASI KINERJA -->
      <tr>
        <td rowspan="3" class="bg-cyan text-center v-middle">4.</td>
        <td colspan="3" class="bg-cyan">EVALUASI KINERJA</td>
      </tr>
      <tr>
        <td>CAPAIAN KINERJA ORGANISASI</td>
        <td class="text-center">:</td>
        <td>BAIK</td>
      </tr>
      <tr>
        <td>PREDIKAT KINERJA PEGAWAI</td>
        <td class="text-center">:</td>
        <td>BAIK</td>
      </tr>

      <!-- 5. CATATAN/REKOMENDASI -->
      <tr>
        <td rowspan="2" class="bg-cyan text-center v-middle">5.</td>
        <td colspan="3" class="bg-cyan">CATATAN/REKOMENDASI</td>
      </tr>
      <tr>
        <td class="v-middle">MENTORING</td>
        <td class="text-center v-middle">:</td>
        <td style="height: 36px;">Pertahankan yang telah baik, tingkatkan yang perlu diperbaiki</td>
      </tr>
    </table>

    <div class="ttd-grid-2">
      <div class="ttd-box">
        Jakarta, 30 Juni 2026
        <div class="ttd-space"></div>
        MUH. SAEFUDDIN<br>
        NIP 198512282020121006
      </div>
      <div class="ttd-box">
        Jakarta, 30 Juni 2026
        <div class="ttd-space"></div>
        MURNIASI HUTAPEA<br>
        NIP 197605072006042006
      </div>
    </div>
  </div>

  <!-- TEMPELKAN KODE BAGIAN 2 DI BAWAH BARIS INI -->

    <!-- =========================================================
       HALAMAN 2 - SELESAI: LANDSCAPE (EVALUASI HASIL KERJA)
       ========================================================= -->
  <div class="page-landscape">
    <div class="header-title">
      EVALUASI KINERJA PEGAWAI<br>
      PENDEKATAN HASIL KERJA KUANTITATIF<br>
      BAGI PEJABAT ADMINISTRASI DAN PEJABAT FUNGSIONAL<br><br>
      PERIODE : TRIWULAN II
    </div>

    <div class="meta-bar">
      <div>PUSKESMAS KOJA</div>
      <div>PERIODE PENILAIAN : 1 April S.D. 30 Juni 2026</div>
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
        <td><?= $detail_pegawai[0]->nama ?></td>
        <td class="text-center">1</td>
        <td style="width: 140px;">NAMA</td>
        <td>MURNIASI HUTAPEA</td>
      </tr>
      <tr>
        <td class="text-center">2</td>
        <td>NIP</td>
        <td><?= $detail_pegawai[0]->nip ?></td>
        <td class="text-center">2</td>
        <td>NIP</td>
        <td>197605072006042006</td>
      </tr>
      <tr>
        <td class="text-center">3</td>
        <td>PANGKAT/GOL. RUANG</td>
        <td><?= $detail_pegawai[0]->golongan ?></td>
        <td class="text-center">3</td>
        <td>PANGKAT/GOL. RUANG</td>
        <td>PEMBINA/(IV/A)</td>
      </tr>
      <tr>
        <td class="text-center">4</td>
        <td>JABATAN</td>
        <td><?= $detail_pegawai[0]->jabatan ?></td>
        <td class="text-center">4</td>
        <td>JABATAN</td>
        <td>KEPALA SUKU DINAS</td>
      </tr>
      <tr>
        <td class="text-center">5</td>
        <td>UNIT KERJA</td>
        <td>PUSKESMAS KOJA</td>
        <td class="text-center">5</td>
        <td>UNIT KERJA</td>
        <td>SUKU DINAS KESEHATAN KOTA ADM. JAKARTA UTARA</td>
      </tr>
      <tr>
        <td colspan="6" class="bg-cyan">CAPAIAN KINERJA ORGANISASI*</td>
      </tr>
      <tr>
        <td colspan="6">BAIK</td>
      </tr>
      <tr>
        <td colspan="6" class="bg-cyan">POLA DISTRIBUSI :</td>
      </tr>
    </table>

    <!-- GRAFIK SVG POLA DISTRIBUSI -->
    <div class="chart-container">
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

        <!-- GARIS MERAH: STANDAR KINERJA (KURVA IDEAL) -->
        <polyline fill="none" stroke="#e05a5a" stroke-width="1.5" points="<?= $svg_polyline_merah; ?>" />
        <?php foreach ($svg_titik_merah as $tm): ?>
          <rect x="<?= $tm['x'] - 4; ?>" y="<?= $tm['y'] - 4; ?>" width="8" height="8" fill="#e05a5a"/>
        <?php endforeach; ?>

        <!-- GARIS BIRU: DATA KINERJA (AKUMULASI RIIL PEGAWAI) -->
        <polyline fill="none" stroke="#3b4cca" stroke-width="1.8" points="<?= $svg_polyline_biru; ?>" />
        <?php foreach ($svg_titik_biru as $tb): ?>
          <circle cx="<?= $tb['x']; ?>" cy="<?= $tb['y']; ?>" r="4" fill="#3b4cca"/>
        <?php endforeach; ?>

        <!-- Legenda Bawah -->
        <g transform="translate(325, 198)">
          <rect x="0" y="0" width="200" height="19" fill="#fff" stroke="#000" stroke-width="1"/>
          <line x1="8" y1="9.5" x2="22" y2="9.5" stroke="#e05a5a" stroke-width="1.5"/>
          <rect x="12" y="6.5" width="6" height="6" fill="#e05a5a"/>
          <text x="27" y="13" font-size="9.5">STANDAR KINERJA</text>

          <line x1="115" y1="9.5" x2="129" y2="9.5" stroke="#3b4cca" stroke-width="1.5"/>
          <circle cx="122" cy="9.5" r="3" fill="#3b4cca"/>
          <text x="134" y="13" font-size="9.5">DATA KINERJA</text>
        </g>
      </svg>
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


             <?php
                foreach ($list_renkin as $index => $renkin) {
                ?>
                <tr>
                    <td class="text-center v-middle"><?php echo $index + 1; ?></td>
                    <td><?php echo $renkin->renkin_atasan; ?></td>
                    <td><?php echo $renkin->rencana_hasil_kerja; ?></td>
                    <td>Kuantitas</td>
                    <td><?php echo $renkin->indikator; ?></td>
                    <td><?php echo $renkin->target_tahunan; ?> <?=$renkin->satuan; ?></td>
                    <td>100 persen sesuai rata-rata capaian rencana aksi dan indikator</td>
                    <td>Pimpinan : Terima kasih atas usaha yang sudah anda tunjukkan, dengan sebagian besar target indikator kinerja berhasil tercapai. Namun untuk beberapa indikator yang belum mencapai target, harus kita diskusikan Bersama untuk mengidentifikasi penyebabnya dan mencari solusinya</td>
                </tr>
                
                <?php
                }
                ?>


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
          <td colspan="8">SESUAI EKSPEKTASI</td>
        </tr>
      </tbody>
    </table>


    <?php

//print_array($perilaku_tahunan);
?>

      <!-- TABEL PERILAKU KERJA -->
        <table style="margin-top: 10px;">
            <colgroup>
                <col style="width: 3.5%;">
                <col style="width: 49.5%;">
                <col style="width: 47%;">
            </colgroup>
            <thead>
                <tr class="bg-header">
                    <th colspan="3" class="text-left">PERILAKU KERJA</th>
                    <th>UMPAN BALIK BERKELANJUTAN BERDASARKAN BUKTI DUKUNG</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($perilaku_tahunan)): ?>
                    <tr><td colspan="3">Belum ada data perilaku kerja untuk tahun ini.</td></tr>
                <?php else: ?>
                    <?php foreach ($perilaku_tahunan as $index => $perilaku): ?>
                        <tr>
                            <td rowspan="2" class="text-center v-middle"><?= $index + 1 ?></td>
                            <td class="font-bold"><?= html_escape($perilaku->sub_kategori) ?></td>
                            <td class="bg-header font-bold">Ekspektasi Khusus Pimpinan :</td>
                            <td class="bg-header font-bold">Umpan Balik :</td>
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



    <!-- =========================================================
         HALAMAN 7 - 8: TABEL PERILAKU KERJA & TANDA TANGAN AKHIR
         ========================================================= -->


</body>
</html>
