<?php

$id_pegawai = $this->session->userdata('id_user');
$usergroup = $this->session->userdata('usergroup');
$tahun         = $this->session->userdata('periode_tahun');
$bulan         = $this->session->userdata('periode_bulan');


$id             = $ts_kinerja[0]->id;
$jns_kegiatan   = $ts_kinerja[0]->jns_kegiatan;
$tgl            = $ts_kinerja[0]->tgl;
$newDate        = format_view($tgl);
$jam_mulai      = $ts_kinerja[0]->jam_mulai;
$jam_selesai    = $ts_kinerja[0]->jam_selesai;
$vol            = $ts_kinerja[0]->volume;
$ket            = $ts_kinerja[0]->ket;
$id_kegiatan    = $ts_kinerja[0]->id_kegiatan;

$time_start = substr($jam_mulai, 0, 5);
$time_end   = substr($jam_selesai, 0, 5);

if ($jns_kegiatan == 1) {
    $url_get_aktifitas = MAIN_URL . 'kinerja/search_aktifitas_pegawai';
} else {
    $url_get_aktifitas = MAIN_URL . 'kinerja/search_all_aktifitas';
}


$Aktifitas = $this->Ekin_model->select_in("mst_kegiatan", "nama_kegiatan, waktu", "WHERE id = $id_kegiatan");
$namaAktifitas =  $Aktifitas[0]->nama_kegiatan;
$waktuEfektif =  $Aktifitas[0]->waktu;

$jns = ($jns_kegiatan == 1 ? 'Kegiatan Utama' : 'Kegiatan Tambahan');
$class_jns = ($jns_kegiatan == 1 ? 'utama' : 'tambahan');


?>
<div class="title-page">Input Kinerja Utama</div>

<div class="info_date"> <?php echo format_hari($tgl); ?>, <?php echo format_full($tgl); ?></div>

<form method="post" action="<?php echo base_url(); ?>kinerja/edit_process_kinerja" id="post_input_kinerja">

    <div class="form-group">
        <input type="hidden" name="id_aktifitas" value="<?php echo $id; ?>">
        <input type="hidden" name="jns_kegiatan" value="<?php echo $jns_kegiatan; ?>">
        <input type="hidden" name="tanggal" id="tgl_input" value="<?php echo $newDate; ?>">
    </div>

    <div class="form-group">
        <label>Nama Kegiatan:</label>
        <label class="sr-only" for="inlineFormInputName2">Aktifitas</label>
        <input type="text" class="form-control form-control-sm" id="nama_aktifitas" autocomplete="off" value="<?php echo $namaAktifitas; ?>">
        <input type="hidden" name="id_aktifitas" id="id_aktifitas" value="<?php echo $id_kegiatan; ?>">
        <div class="list-aktifitas" id="list-aktifitas">
            <span class="loader2"> <i class="fa fa-spinner fa-spin fa-2x fa-fw"></i> </span>
        </div>
    </div>


    <div class="form-group">
        <label>Jam Mulai - Jam Selesai:</label>
        <br>
        <input class="time precisionTime5 form-control  form-control-sm mb-2 mr-sm-2" type="text" name="jam_mulai" id="jam_mulai" style="width:120px; float:left;" value="<?php echo $time_start; ?>">

        <input type="text" name="jam_selesai" id="jam_selesai" style="width:120px; float:left;" class="time durationNegativeMinMax  mb-2 mr-sm-2 form-control form-control-sm" value="<?php echo $time_end; ?>">
        <div style="clear:both"></div>
    </div>


    <div class="form-group">
        <label> Waktu Efektif ( <small>menit</small>) :</label>
        <input type="text" name="waktu_efektif" value="<?php echo $waktuEfektif; ?>" class="form-control form-control-sm mb-2 mr-sm-2" style="width:90px" id="waktu_efektif">
    </div>


    <div class="form-group">
        <label> Volume :</label>
        <input type="text" style="width:90px" class="form-control form-control-sm" name="volume" value="<?php echo $vol; ?>" id="volume">
        <span class="loader" style="display:none"> <img src="<?php echo PATH_IMAGE; ?>loading.gif"></span> <br>
    </div>

    <p>
        <label><b> Deskripsi Pekerjaan : </b> </label> <br>
        <input type="text" name="ket" class="form-control form-control-sm" value="<?php echo $ket; ?>" required><br>
    </p>

    <p>
        <button type="submit" class="btn btn-success">Simpan</button>
        <button type="button" class="btn btn-danger btn-cancel">Batal</button>
        <span class="loading_saving" style="display:none">
            <img src="<?php echo PATH_IMAGE; ?>new_loading.gif" width="50"> sedang menyimpan data. </span>
    </p>

    <span id="countdown" style="font-size:10px;"></span>
</form>





<script type="text/javascript">
    $(document).ready(function() {

        $('.required').clockTimePicker({
            required: true
        });
        $('.separatorTime').clockTimePicker({
            separator: '.'
        });
        $('.amPmTime').clockTimePicker({
            useAmPm: true
        });
        $('.precisionTime5').clockTimePicker({
            precision: 5
        });

        $('.duration').clockTimePicker({
            duration: true,
            maximum: '80:00'
        });
        $('.durationNegative').clockTimePicker({
            duration: true,
            durationNegative: true
        });
        $('.durationMinMax').clockTimePicker({
            duration: true,
            minimum: '1:00',
            maximum: '24:00'
        });
        $('.durationNegativeMinMax').clockTimePicker({
            duration: true,
            precision: 5
        });

    });

    $(document).ready(function(e) {


        $(".delete_btn").click(function(e) {
            $(".bg-modal").show();
            var id = $(this).val();
            $("#id_kinerja").val(id);


        });



        $(".btn-cancel").click(function(e) {
            $(".bg-modal").hide();

            var date_get = '<?php echo $tgl; ?>';
            var id_pegawai = '<?php echo $id_pegawai; ?>';
            $.ajax({
                type: 'POST',
                url: '<?php echo MAIN_URL; ?>kinerja/get_list_aktifitas',
                data: "tanggal=" + date_get + "&id_pegawai=" + id_pegawai,
                success: function(msg) {
                    $("#data_aktifitas").html(msg);
                }
            })

        });

        $("#nama_aktifitas").focus(function(e) {

            var keyword = '';

            $("#list-aktifitas").show();
            $.ajax({
                type: "POST",
                dataType: "html",
                url: "<?php echo MAIN_URL; ?>kinerja/ajaxGetAktifitasUtamaPegawai",
                data: "keyword=" + keyword,
                success: function(msg) {
                    $("#list-aktifitas").html(msg);
                }
            });
        });

        waktu_efektif = 0;

        $("#nama_aktifitas").keyup(function() {

            var keyword = $(this).val();
            if (keyword == '') {
                $("#list-aktifitas").hide();
            } else {
                $("#list-aktifitas").show();

                $.ajax({
                    type: "POST",
                    dataType: "html",
                    url: "<?php echo $url_get_aktifitas; ?>",
                    data: "keyword=" + keyword,
                    success: function(msg) {
                        $("#list-aktifitas").html(msg);
                    }
                });

            }

        });


        $('#post_input_kinerja').submit(function() {
            $(".loading_saving").show();

            var date_get = $("#tgl_input").val();
            var id_pegawai = '<?php echo $id_pegawai; ?>';

            $.ajax({
                type: 'POST',
                url: $(this).attr('action'),
                data: $(this).serialize(),
                success: function(msg) {
                    //$(".loading_saving").html(msg);

                    $.ajax({
                        type: 'POST',
                        url: '<?php echo MAIN_URL; ?>kinerja/get_list_aktifitas',
                        data: "tanggal=" + date_get + "&id_pegawai=" + id_pegawai,
                        success: function(msg) {
                            $("#data_aktifitas").html(msg);
                        }
                    })

                }
            })
            return false;
        });


        $("#jam_mulai").change(function() {
            var jam_mulai = $(this).val();
            // alert(jam_mulai);
            // var pecah = jam_mulai.split(":");
            // var jam_awal = pecah[0];
            // var menit_awal = pecah[1];
            // var resctr_jam =
            $("#jam_selesai").val(jam_mulai);
            $('.durationNegativeMinMax').clockTimePicker({
                duration: true,
                minimum: jam_mulai,
                maximum: '23:59',
                precision: 5
            });
            $("#jam_selesai").focus();
        });


        $("#jam_selesai").change(function() {
            waktu_efektif = $("#waktu_efektif").val();
            var jam_mulai = $("#jam_mulai").val();
            var jam_selesai = $(this).val();
            $(".loader").show();
            $.ajax({
                type: "POST",
                dataType: "html",
                url: "<?php echo MAIN_URL; ?>kinerja/hitung_volume",
                data: "waktu_efektif=" + waktu_efektif + "&jam_mulai=" + jam_mulai + "&jam_selesai=" + jam_selesai,
                success: function(msg) {
                    $("#volume").val(msg);
                    $(".loader").fadeOut();
                }
            });
        });



    });
</script>