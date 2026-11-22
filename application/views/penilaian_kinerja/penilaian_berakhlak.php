<!DOCTYPE html>
<?php $theme = $this->session->userdata('theme'); ?>
<html lang="en" dir="ltr" data-bs-theme="<?php echo $theme; ?>" data-color-theme="Blue_Theme" data-layout="vertical">

<head>
  <?php $this->load->view('master/meta'); ?>
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/monthly.css">
  <style type="text/css">
    .form-periode2 {
      display: none;
      width: 15em;
      height: 13em;
      background: #fff;
      position: absolute;
      border: 1px solid #ddd;
      border-radius: 3px;
      padding: 0;
      z-index: 999;
    }


    .pending {
      background:
        radial-gradient(closest-side, white 79%, transparent 80% 100%),
        conic-gradient(#ffae1f 62%, #EEE 0);
    }

    .approve {
      background:
        radial-gradient(closest-side, white 79%, transparent 80% 100%),
        conic-gradient(#13deb9 62%, #EEE 0);
    }

    .reject {
      background:
        radial-gradient(closest-side, white 79%, transparent 80% 100%),
        conic-gradient(#fa896b 62%, #EEE 0);
    }
  </style>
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
        $nm_bulan = getBulan($bulan);
    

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
                        <a class="text-muted text-decoration-none" href="../main/index.html">Home / Penilaian Kinerja</a>
                      </li>

                      <li> &nbsp; / &nbsp; </li>

                      <li class="breadcrumb-acive"> Penilaian Berakhlak</li>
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


          <div class="card">
            <div class="card-body">
                <h4>Penilaian Berakhlak</h4>
                <?php
                  $bulan_filter = isset($bulan) ? (int) $bulan : (int) date('n');
                  $tahun_filter = isset($tahun) ? (int) $tahun : (int) date('Y');
                  $nama_bulan = array(
                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                  );
                ?>
                <form method="get" action="<?php echo current_url(); ?>" class="row g-3 align-items-end mb-4">
                  <div class="col-md-4">
                    <label for="filter-bulan" class="form-label">Bulan</label>
                    <select id="filter-bulan" name="bulan" class="form-select">
                      <?php foreach ($nama_bulan as $nomor => $label) { ?>
                        <option value="<?php echo $nomor; ?>" <?php echo ($bulan_filter === $nomor) ? 'selected' : ''; ?>><?php echo $label; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label for="filter-tahun" class="form-label">Tahun</label>
                    <select id="filter-tahun" name="tahun" class="form-select">
                      <?php
                        $tahun_mulai = min((int) date('Y') - 5, $tahun_filter);
                        $tahun_selesai = max((int) date('Y'), $tahun_filter);
                        for ($tahun_option = $tahun_selesai; $tahun_option >= $tahun_mulai; $tahun_option--) {
                      ?>
                        <option value="<?php echo $tahun_option; ?>" <?php echo ($tahun_filter === $tahun_option) ? 'selected' : ''; ?>><?php echo $tahun_option; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label for="filter-id-validator" class="form-label">Validator</label>
                    <select id="filter-id-validator" name="id_validator" class="form-select">
                      <?php foreach ($validator as $val) { ?>
                        <option value="<?php echo $val->id_pegawai; ?>" <?php echo ($id_validator_filter === $val->id_pegawai) ? 'selected' : ''; ?>><?php echo $val->nama; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                  </div>
                  
                </form>
                

              </div>


              <div class="row">
                 <!-- Tombol Load List Pegawai di Kanan -->
                    <?php if (empty($list_penilaian)): ?>
                    <div>
                        <a href="<?= site_url('admin/penilaian_kinerja/inisiasiPenilaianBerakhlak/' . $periode) . '?id_validator=' . urlencode($id_validator); ?>" class="btn btn-info">
                            <i data-lucide="user-plus" class="w-4 h-4"></i> Load List Pegawai
                        </a>
                    </div>
                    <?php endif; ?> 
                <div class="col-lg-12">
                     <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-3 text-center w-12">No</th>
                                <th class="py-3 px-3">NIP & Nama Pegawai</th>
                                
                                <?php

                                    foreach ($indikator as $title) {
                                        echo '<th class="py-3 px-3 text-center text-amber-600 w-36">'.strtoupper($title->sub_kategori).'</th>';
                                    }
                                ?>
                                <th class="py-3 px-3 text-center w-36">Hasil Akhir (%)</th>
                                <th class="py-3 px-3 text-center w-24">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            <?php if (!empty($list_penilaian)): ?>
                                <?php foreach ($list_penilaian as $index => $row): 
                                    $jml_dibawah = (int) $row->jml_dibawah;
                                    $persen      = (float) $row->total_nilai_persen;

                                    if($persen==0){
                                        $span_class_persen='';
                                    }elseif($persen< 20){
                                        $span_class_persen='inline-block px-3 py-1 rounded-xl text-xs font-bold bg-amber-100 text-rose-800';
                                    }else{
                                        $span_class_persen='inline-block px-3 py-1 rounded-xl text-xs font-bold bg-emerald-100 text-emerald-800';
                                    }
                                    
                                ?>
                                    <tr class="hover:bg-slate-50/60 transition">
                                        <td class="py-3 px-3 text-center font-semibold text-slate-400"><?= $index + 1; ?></td>
                                        <td class="py-3 px-3">
                                            <a href="<?=site_url('admin/penilaian_kinerja/nilai_sikap/' . $row->id_pegawai); ?>" class="inline-block px-3 py-1  font-bold text-sky-600 hover:text-emerald-700 transition">
                                                <?= $row->nama; ?><br>
                                                <span class="text-[11px] text-slate-400 font-mono"><?= $row->nip ?? '-'; ?></span>
                                            </a>
                                        </td>
                                        <?php

                                                foreach ($indikator as $title) {
                                                    $id_indikator = $title->id;

                                                    $nilai_indikator = $this->Kinerja_model->get_nilai_indikator($row->id_pegawai, $id_indikator, $periode);
                                                    $hasil_ekspektasi = $nilai_indikator->ekspektasi_sesuai;

                                                    if($hasil_ekspektasi=='sesuai'){
                                                        $hasil_ekspektasi = 'Sesuai';
                                                        $span_class='inline-block px-3 py-1 rounded-xl text-xs font-bold bg-sky-100 text-sky-800';
                                                    }elseif($hasil_ekspektasi=='dibawah'){
                                                        
                                                    }elseif($hasil_ekspektasi=='diatas'){
                                                        $hasil_ekspektasi = 'Diatas';
                                                        $span_class='inline-block px-3 py-1 rounded-xl text-xs font-bold bg-emerald-100 text-emerald-800';
                                                    }else{
                                                        $hasil_ekspektasi = '-';
                                                        $span_class='';

                                                        if($nilai_indikator->status==0){
                                                            $hasil_ekspektasi = '-';
                                                            $span_class='inline-block px-3 py-1 rounded-xl text-xs font-bold bg-slate-100 text-slate-800';
                                                        }else{  
                                                            $hasil_ekspektasi = 'Dibawah';
                                                            $span_class='inline-block px-3 py-1 rounded-xl text-xs font-bold bg-rose-100 text-rose-800';
                                                        }
                                                    }
                                                    //print_array($nilai_indikator);





                                                    echo '<td class="py-3 px-3 text-center  text-slate-600">
                                                            <span class="' . $span_class . '">' . $hasil_ekspektasi . '</span>
                                                    </td>';

                                                }

                                        ?>



                                        <td class="py-3 px-3 text-center">
                                            <span class="<?=$span_class_persen;?>">
                                                <?= number_format($persen, 2, '.', ''); ?>%
                                            </span>
                                        </td>
                                        <td class="py-3 px-3 text-center">
                                            <a href="<?=site_url('admin/penilaian_kinerja/nilai_sikap?id_pegawai=' . $row->id_pegawai . '&bulan=' . $bulan . '&tahun=' . $tahun . '&id_validator=' . $id_validator_filter); ?>" class="btn btn-sm btn-info">
                                                Nilai
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-slate-400 italic">
                                        Belum ada data penilaian sikap pada periode <?= $periode; ?>.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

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
            <script src="<?php echo NEW_JS_PATH; ?>bootstrap-datepicker.js"></script>

            <script src="<?php echo NEW_JS_PATH; ?>toastr-init.js"></script>
            <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/monthly.js"></script>
            <script type="text/javascript" src="<?php echo base_url(); ?>assets/js/jquery-clock-timepicker.js"></script>
            <script type="text/javascript">
             
            </script>

</html>