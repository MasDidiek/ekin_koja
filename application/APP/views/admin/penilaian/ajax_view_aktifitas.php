<?php

$checkAll = true;
for ($i = 0; $i < count($datalist); $i++) {
    $status = $datalist[$i]->status;
    if ($status == 0) {
        $checkAll = false;
    }
    # code...
}


$nip = $detailPegawai[0]->nip;
$pin = substr($nip, -4);
$detailPegawaiAbsen = $this->Absensi_model->detailPegawaiAbsen($pin);
$id_pegawai_absen   = $detailPegawaiAbsen[0]->id_pegawai;


$jam_masuk  = $this->Absensi_model->getJamAbsenMasuk($pin, $tgl);
$jam_pulang = $this->Absensi_model->getJamAbsenPulang($pin, $tgl);

$jamAbsen = $jam_masuk . ' - ' . $jam_pulang;

if ($jam_masuk == '-') {
    $cekAbsenIzinSakit = $this->Absensi_model->cekAbsenIzin($id_pegawai_absen, $tgl);

    // print_array($cekAbsenIzinSakit);
    $jam_masuk = $cekAbsenIzinSakit[0];
    $jam_pulang = $cekAbsenIzinSakit[0];
    $telat     = $cekAbsenIzinSakit[1];
    $cekAbsenKeluar = $cekAbsenIzinSakit[2];  // true /  false. klo true berarti pc = 0 

    // Test if string contains the word 
    if (strpos($jam_masuk, 'IZIN') !== false) {
        $jamAbsen = 'IZIN';
    }

    if (strpos($jam_masuk, 'SAKIT') !== false) {
        $jamAbsen = 'SAKIT';
    }  // true /  false. klo true berarti pc = 0 

    $cekIsoman = $this->Absensi_model->cekAbsenIsoman($id_pegawai_absen, $tgl);
    if ($cekIsoman == true) {
        $jamAbsen = 'ISOLASI MANDIRI';
    }


    $tahun          = $this->session->userdata('periode_tahun');
    $bulan          = $this->session->userdata('periode_bulan');
    $periode        = $tahun . '-' . $bulan;
    $periode        = date('Y-m', strtotime($periode));
    $dataCuti = $this->Absensi_model->getDataCutiPegawai($id_pegawai_absen, $periode);
    $cekCuti = array();
    for ($d = 0; $d < count($dataCuti); $d++) {
        $tanggal_cuti   = $dataCuti[$d]->tanggal;
        array_push($cekCuti, $tanggal_cuti);
    }

    if (in_array($tgl, $cekCuti)) {
        $jamAbsen = 'CUTI';
    }
}

?>

<div style="font-weight: bold;"><?php echo $tanggal; ?>
    <br>


    <?php

    if ($checkAll == false) {
        echo ' <a href="' . PENILAIAN_KINERJA . 'apporve_kinerja_perhari/' . $id_pegawai.'/'.$id_pegawai_ekin. '/' . $tgl . '" class="btn btn-success pull-right btn-approve-all" value="' . format_db($tanggal) . '/' . $id_pegawai . '">
        <i class="fa fa-check-square-o" aria-hidden="true"></i> Setujui Semua</a>
        <div class="clearfix"></div>';
    }
    ?>



</div>

Jam Absen : <span class="text-warning"> <?php echo $jamAbsen; ?></span>
<div class="loading-validasi" style="display: none;"> <img src="https://ekinerja-puskesmascilincing.jakarta.go.id/new_assets/images/loading_baru.gif" width="100"> Loading...</div>

<hr>

<div id="datalistkinerja">
    <?php

    if (empty($datalist)) {
        echo '<div class="alert alert-warning">Tidak ada inputan aktifitas tanggal tersebut</div>';
    } else {
        //print_array($datalist);
        for ($a = 0; $a < count($datalist); $a++) {
            $tgl2 = $datalist[$a]->tgl;
            $id = $datalist[$a]->id;
            $jam_mulai = $datalist[$a]->jam_mulai;
            $jam_selesai = $datalist[$a]->jam_selesai;
            $volume = $datalist[$a]->volume;
            $ket = $datalist[$a]->ket;
            $status = $datalist[$a]->status;
            $nama_kegiatan = $datalist[$a]->nama_kegiatan;
            $waktu = $datalist[$a]->waktu;

            $jns_kegiatan = $datalist[$a]->jns_kegiatan;

            $jns = ($jns_kegiatan == 1 ? '<span class="badge badge-info">Kegiatan Utama</span>' : '<span class="badge badge-warning">Kegiatan Tambahan</span>');

            $disable_approve = '';
            $disable_reject = '';
            if ($status == 0) {
                $flag = '<span class="badge badge-warning">Belum divalidasi</span>';
            } elseif ($status == 1) {
                $flag = '<span class="badge badge-success">Disetujui</span>';
                $disable_approve = 'disabled';
            } else {
                $flag = '<span class="badge badge-danger">Ditolak</span>';
                $disable_reject = 'disabled';
            }

            $no = $a + 1;

            echo '<div style="font-size:12px">
                            Waktu : <strong> ' . date('H:i', strtotime($jam_mulai)) . ' - ' . date('H:i', strtotime($jam_selesai)) . ' </strong>
                            <div class="pull-right"> ' . $jns . ' </div><br><br>
                            Nama Kegiatan :  <strong> ' . $nama_kegiatan . ' (' . $waktu . ') </strong><br>
                            <i>"' . $ket  . '"</i><br><br>
                        
                            <div style="background:#F8F8F8; padding:10px">
                            <span style="color:#666">Status :  </span>  <span id="status' . $id . '"> ' . $flag . '</span>
                                <button type="button"  value="' . $id . '" class="btn btn-danger btn-sm pull-right btn-reject" ' . $disable_reject . ' id="reject_id' . $id . '" >Tolak</button>
                                <button type="button" class="btn btn-success btn-sm pull-right btn-approve"  style="margin-right:2px"' . $disable_approve . '  value="' . $id . '" id="approve_id' . $id . '">Setujui</button>
                                    <div class="clearfix"></div>
                            </div>
                    </div>
                
                    <HR>';
        }
    }
    ?>

</div>


<?php

    $link_penilaian = 'https://ekinerja-puskesmascilincing.jakarta.go.id/admin/penilaian_kinerja/';

?>


<script>
    $(document).ready(function(e) {
        $(".btn-approve").click(function() {
            var id = $(this).val();
            $(this).attr("disabled", true);
            $("#reject_id" + id).attr("disabled", false);

            $.ajax({
                type: 'POST',
                url: '<?php echo $link_penilaian; ?>change_status_approve',
                data: "id=" + id,
                success: function(msg) {
                    $("#status" + id).html(msg);
                }
            })

        });

        $(".btn-reject").click(function() {
            var id = $(this).val();

            $(this).attr("disabled", true);
            $("#approve_id" + id).attr("disabled", false);

            $.ajax({
                type: 'POST',
                url: '<?php echo $link_penilaian; ?>change_status_reject',
                data: "id=" + id,
                success: function(msg) {
                    $("#status" + id).html(msg);
                }
            })


        });

        $(".btn-approve-all").click(function() {
            var data_value = $(this).val();
            var id_pegawai = '<?php echo $id_pegawai; ?>';
            $(".loading-validasi").show();

        });






    });
</script>