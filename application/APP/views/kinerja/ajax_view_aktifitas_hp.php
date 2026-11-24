<div style="font-weight: bold;"><?php echo $tanggal; ?>
    <br><br>

    <button type="button" class="btn btn-warning btn-sm pull-right" id="inputTambahan" value="<?php echo  format_db($tanggal); ?>">
        <i class="fa fa-plus"></i> Input Aktifitas Tambahan
    </button>

    <button type="button" class="btn btn-success btn-sm pull-right mr-1 btn-sm pull-right" id="inputUtama" value="<?php echo  format_db($tanggal); ?>">
        <i class="fa fa-pencil"></i> Input Aktifitas Utama
    </button>


    <div class="clearfix"></div>
</div>
<div class="loader" style="display: none;"></div>

<hr>

<div id="datalistkinerja">
    <?php

    if (empty($datalist)) {
        echo '<div class="alert alert-warning">Belum ada inputan aktifitas tanggal  <strong>' . $tanggal . '</strong> !! </div>';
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
                $flag = '<span class="badge badge-warning" style="width:100px">Belum divalidasi</span>';
            } elseif ($status == 1) {
                $flag = '<span class="badge badge-success" style="width:100px">Disetujui</span>';
                $disable_approve = 'disabled';
            } else {
                $flag = '<span class="badge badge-danger" style="width:100px">Ditolak</span>';
                $disable_reject = 'disabled';
            }


            $no = $a + 1;

            echo '<div style="font-size:14px">
                            Waktu : <strong> ' . date('H:i', strtotime($jam_mulai)) . ' - ' . date('H:i', strtotime($jam_selesai)) . ' </strong>
                            <div class="pull-right"> ' . $jns . ' </div><br><br>
                            Nama Kegiatan :  <strong> ' . $nama_kegiatan . ' (' . $waktu . ') </strong><br>
                            Uraian Kegiatan :  "' . $ket  . '"<br><br>
                        
                          
                            <span style="color:#666">Status :  </span>  <span id="status' . $id . '"> ' . $flag . '</span>

                            <div id="alert' . $id . '">
                               
                            </div>

                            <button type="button" value="' . $id . '" class="btn btn-danger btn-sm btn-delete  float-right" style="margin-left:3px">Hapus</button>
                            <button type="button" value="' . $id . '" class="btn btn-success btn-sm btn-edit float-right">Ubah</button>

                            <div class="clearfix"></div>
                          
                             
                </div>
                
                    <HR>';
        }
    }
    ?>

</div>

<script>
    $(document).ready(function(e) {


        $("#inputUtama").click(function(e) {

            var tanggal = $(this).val();
            $.ajax({
                type: "POST",
                dataType: "html",
                url: "<?php echo MAIN_URL; ?>kinerja/form_input_aktifitas_utama_hp",
                data: "tanggal=" + tanggal,
                success: function(msg) {
                    $(".modal-body").html(msg);
                }
            });
        });


    });
</script>