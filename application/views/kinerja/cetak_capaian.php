<?php
$pegawai = $detail_pegawai[0];
$penilai = !empty($validator) ? $validator[0] : null;


$penilaian_per_aspek = array();
foreach ($berakhlak as $nilai) {
    $penilaian_per_aspek[$nilai->id][] = $nilai;
}



$jumlah_penilaian = $rekap_berakhlak->jml_diatas + $rekap_berakhlak->jml_sesuai + $rekap_berakhlak->jml_dibawah;
$tampil = function ($nilai) {
    return html_escape($nilai !== null && $nilai !== '' ? $nilai : '-');
};

//print_array($renkin);
$persen = function ($nilai) use ($tampil) {
    return $nilai !== null && $nilai !== '' ? $tampil($nilai) . '%' : '-';
};

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Evaluasi Kinerja <?= html_escape($nama_bulan . ' ' . $tahun); ?></title>
    <style>
        @page { size: A4 portrait; margin: 12mm; }
        * { box-sizing: border-box; }
        body { margin: 0; color: #000; font: 10px Arial, sans-serif; }
        .toolbar { max-width: 210mm; margin: 15px auto; text-align: right; }
        .toolbar button { padding: 8px 18px; cursor: pointer; }
        .sheet { width: 210mm; min-height: 297mm; margin: 0 auto 15px; padding: 12mm; background: #fff; }
        h1 { margin: 0 0 4px; font-size: 15px; text-align: center; }
        .period { margin: 0 0 12px; text-align: center; font-weight: bold; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { border: 1px solid #000; padding: 4px; vertical-align: top; overflow-wrap: anywhere; }
        th { text-align: center; background: #e8e8e8; }
        .identity { margin-bottom: 10px; }
        .identity td { border: 0; padding: 2px 3px; }
        .identity .identity-heading { border: 1px solid #000; text-align: center; background: #e8e8e8; font-weight: bold; padding: 5px; }
        .identity .divider { border-left: 1px solid #000; }
        .identity { border: 1px solid #000; }
        .label { width: 13%; }
        .section { margin: 10px 0 4px; font-size: 11px; }
        .center { text-align: center; }
        .number { text-align: right; white-space: nowrap; }
        .note { margin: 5px 0; font-size: 9px; }
        .description { white-space: pre-line; }
        .signatures { margin-top: 15px; }
        .signatures td { border: 0; text-align: center; width: 50%; }
        .signature-space { height: 55px; }
        tr { break-inside: avoid; page-break-inside: avoid; }
        thead { display: table-header-group; }
        @media screen { body { background: #eee; } .sheet { box-shadow: 0 0 5px #aaa; } }
        @media print { .toolbar { display: none; } .sheet { width: auto; min-height: 0; margin: 0; padding: 0; } }
    </style>
</head>
<body>
<div class="toolbar"><button type="button" onclick="window.print()">Cetak</button></div>
<main class="sheet">
    <h1>EVALUASI KINERJA PEGAWAI</h1>
    <p class="period">BULAN <?= html_escape(strtoupper($nama_bulan) . ' ' . $tahun); ?></p>

    <table class="identity">
        <colgroup><col class="label"><col style="width:37%"><col class="label"><col style="width:37%"></colgroup>
        <tr>
            <th colspan="2" class="identity-heading">PEGAWAI YANG DINILAI</th>
            <th colspan="2" class="identity-heading">PEJABAT PENILAI KINERJA</th>
        </tr>
        <tr>
            <td>Nama</td><td>: <?= $tampil($pegawai->nama); ?></td>
            <td class="divider">Nama</td><td>: <?= $tampil($penilai ? $penilai->nama : null); ?></td>
        </tr>
        <tr>
            <td>NIP</td><td>: <?= $tampil($pegawai->nip); ?></td>
            <td class="divider">NIP</td><td>: <?= $tampil($penilai ? $penilai->nip : null); ?></td>
        </tr>
        <tr>
            <td>Jabatan</td><td>: <?= $tampil($pegawai->jabatan); ?></td>
            <td class="divider">Jabatan</td><td>: <?= $tampil($penilai ? $penilai->jabatan : null); ?></td>
        </tr>
        <tr>
            <td>Unit kerja</td><td>: <?= $tampil($pegawai->puskesmas); ?></td>
            <td class="divider">Unit kerja</td><td>: <?= $tampil($penilai ? $penilai->puskesmas : null); ?></td>
        </tr>
    </table>

    <h2 class="section">A. HASIL KERJA</h2>

    <?php
            $total_persen_capaian = 0;
            $jumlah_capaian = 0;
              $rata_rata = 0;

            foreach ($renkin as $item) {

                $persen_capaian = 0;

                if (
                    (int) $item->status === 2 &&
                    $item->status_bulanan !== null &&
                    (int) $item->status_bulanan === 1 &&
                    $item->validasi !== null &&
                    $item->target_bulanan !== null &&
                    (float) $item->target_bulanan > 0
                ) {
                    $persen_capaian = (
                        (float) $item->validasi /
                        (float) $item->target_bulanan
                    ) * 100;

                    $total_persen_capaian += $persen_capaian;
                    $jumlah_capaian++;
                }

                // Simpan persentase masing-masing Renkin
                $item->persen_capaian = $persen_capaian;
            }

            // Rata-rata persentase capaian
            $rata_rata = $jumlah_capaian > 0
                ? $total_persen_capaian / $jumlah_capaian
                : 0;
            ?>
                <table>
                    <colgroup><col style="width:4%"><col style="width:38%"><col style="width:13%"><col style="width:13%"><col style="width:13%"><col style="width:11%"><col style="width:8%"></colgroup>
                    <thead><tr>
                        <th>No.</th><th>Indikator Kinerja Individu</th><th>Target Tahunan</th><th>Target Bulan Ini</th><th>Realisasi</th><th>Validasi</th><th>Capaian</th>
                    </tr></thead>
                    <tbody>
                    <?php if (empty($renkin)): ?>
                        <tr><td colspan="7" class="center">Belum ada Renkin untuk tahun ini.</td></tr>
                <?php else: foreach ($renkin as $index => $item): ?>
                <tr>
                    <td class="center">
                        <?= $index + 1; ?>
                    </td>

                    <td>
                        <?= $tampil($item->indikator); ?>

                        <?php if (!empty($item->rencana_hasil_kerja)): ?>
                            <br>
                            <small><?= $tampil($item->rencana_hasil_kerja); ?></small>
                        <?php endif; ?>

                        <?php if ((int) $item->status !== 2): ?>
                            <br>
                            <small>Renkin belum disetujui</small>
                        <?php endif; ?>
                    </td>

                    <td class="center">
                        <?= $tampil($item->target_tahunan); ?>
                        <?= $tampil($item->satuan); ?>
                    </td>

                    <td class="center">
                        <?= $tampil($item->target_bulanan); ?>
                    </td>

                    <td class="center">
                        <?= $tampil($item->realisasi); ?>
                    </td>

                    <td class="center">
                        <?= $item->status_bulanan !== null && (int) $item->status_bulanan === 1
                            ? $tampil($item->validasi)
                            : 'Belum divalidasi'; ?>
                    </td>

                    <td class="center">
                        <?= $item->persen_capaian > 0
                            ? $item->persen_capaian
                            : '-'; ?>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
        <tr><th colspan="6" style="text-align:right">Bobot aktivitas dalam rekap tersimpan</th><th><?= $total_persen_capaian; ?></th></tr>
        </tbody>
    </table>
    <p class="note">Capaian indikator = realisasi yang divalidasi / target bulanan. Tanda "-" berarti belum tersedia atau target nol.</p>

    <?php
   
    ?>
    <h2 class="section">Capaian Hasil Kerja Bulanan</h2>
    
        <table>
            <colgroup>
                <col style="width:5%">
                <col style="width:65%">
                <col style="width:18%">
                <col style="width:12%">
            </colgroup>

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Aspek Perilaku</th>
                    <th colspan="2">Nilai</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($berakhlak)): ?>

                    <tr>
                        <td colspan="4" class="center">
                            Data aspek BerAKHLAK belum tersedia.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php
                        $no = 1;
                        $total = 0;
                      
                        foreach ($berakhlak as $nb): 
                        if($nb->ekspektasi_sesuai=='sesuai'){
                            $nilai = 2;
                        }else if($nb->ekspektasi_sesuai=='diatas'){
                            $nilai = 3;
                        }else if($nb->ekspektasi_sesuai=='dibawah'){
                            $nilai = 1;
                        }else{
                            $nilai = 0;
                        }

                        $total += $nilai;
                        $rata_rata = $total / $no;
                        ?>

                        <tr>
                            <td class="center">
                                <?= $no++; ?>.
                            </td>

                            <td> <?= $tampil($nb->sub_kategori); ?> </td>
                            <td> <?= $nb->ekspektasi_sesuai; ?> ekspektasi </td>

                            <td style="text-align:center">
                                <?= $nilai; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                <tr>
                    <th colspan="3" style="text-align:right">
                        Capaian Perilaku Kerja Bulanan
                    </th>

                    <th style="text-align:center">

                        <?php if ($rata_rata === 0): ?>

                            Belum dinilai
                        <?php else: ?>

                            <?= round($rata_rata, 2); ?>

                        <?php endif; ?>

                    </th>
                </tr>

            </tbody>
        </table>

       

   
    <table class="signatures">
        <tr height="50">
            <td></td>
            <td>Tanggal: ........................................<br></td>
        </tr>
       


        <tr>
            <td>Pegawai yang dinilai</td>
            <td>Pejabat Penilai Kinerja</td>
          
        </tr>
        <tr>
            <td class="signature-space"></td>
            <td></td>
        </tr>
           <tr>
            
            <td><strong><?= $tampil($pegawai->nama); ?></strong><br>NIP. <?= $tampil($pegawai->nip); ?></td>
            <td><strong><?= $tampil($penilai ? $penilai->nama : null); ?></strong><br>NIP. <?= $tampil($penilai ? $penilai->nip : null); ?></td>
        </tr>
    </table>
</main>
</body>
</html>
