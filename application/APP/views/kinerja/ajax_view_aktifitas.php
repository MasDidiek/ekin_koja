<div class="loader" style="display: none;"></div>
<div id="datalistkinerja">
    <?php

                            
            $bulan = $this->session->userdata('bulan');
            $tahun = $this->session->userdata('tahun');

            if ($bulan == '') {
                $bulan   = date('m');
                $tahun   = date('Y');
            }

            $periode = $tahun . '-' . $bulan;


            $bulanNow  = date('m'); //bulan sekarang
            $bulanPast = $bulanNow-1; //bulan lalu

            $dateClose = '5'; //tgl tutup. terkahir tanggal 5, tgl 6 sudah tidak bisa diakses
            $dateNow   = date('d');

            $periodeClose = date('Y').'-'.$bulanPast;
            $periodeClose = strtotime($periodeClose);
            $class_hide = '';

            if($dateNow > $dateClose){
                    if(strtotime($periode) == $periodeClose){
                        $class_hide = 'class="d-none"';
                    }else{
                        $class_hide ='';
                    }
                    
            }

            echo '
            
            <div style="width: 100%; text-align:right; margin-bottom:30px;   padding:5px 10px" '.$class_hide.'>
            <button type="button" class="btn btn-info btn-sm" id="inputUtama" value="'.$tanggal.'">
              <i class="fa fa-pencil"></i> Aktifitas Utama</button>
            <button type="button" class="btn btn-outline-secondary btn-sm" id="inputTambahan" value="'.$tanggal.'"><i class="fa fa-pencil"></i> Aktifitas Tambahan</button>
          </div>
          ';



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
                $flag = '<span class="badge badge-warning">Belum divalidasi</span>';
            } elseif ($status == 1) {
                $flag = '<span class="badge badge-success">Disetujui</span>';
                $disable_approve = 'disabled';
            } else {
                $flag = '<span class="badge badge-danger">Ditolak</span>';
                $disable_reject = 'disabled';
            }


            $no = $a + 1;

            echo '<div style="font-size:12px" id="listbox' . $id . '">
                            Waktu : <strong> ' . date('H:i', strtotime($jam_mulai)) . ' - ' . date('H:i', strtotime($jam_selesai)) . ' </strong>

                            <button type="button"  value="' . $id . '" class="btn btn-sm btn-danger float-right btn-delete delete_id' . $id . '">Hapus</button>
                            <button type="button"  value="' . $id . '" class="btn btn-sm btn-success float-right btn-edit mr-2">Ubah</button>
                           
                           
                            
                            
                            <div class="pull-right"> ' . $jns . ' </div><br><br>
                            Nama Kegiatan :  <strong> ' . $nama_kegiatan . ' (' . $waktu . ') </strong><br>
                            <i>"' . $ket  . '"</i><br><br>
                        
                            <div style="padding:10px">
                             <span style="color:#666">Status :  </span>  <span id="status' . $id . '"> ' . $flag . '</span>
                             <br> <br>
                             
                           
                               
                            </div>
                  </div>
                
                    <HR>';
        }
    }
    ?>

</div>

<script>
    $(document).ready(function(e) {


        $("#inputUtama").click(function(e) {
            $("#datalistkinerja").html("<img scr='<?php echo base_url(); ?>assets/images/loading_blue.png'>");
            var tanggal = $(this).val();
            $.ajax({
                type: "POST",
                dataType: "html",
                url: "<?php echo MAIN_URL; ?>kinerja/ajax_input_aktifitas",
                data: "tanggal=" + tanggal + "&jns_kegiatan=1",
                success: function(msg) {
                    $("#datalistkinerja").html(msg);
                }
            });
        });


        $("#inputTambahan").click(function(e) {
            $("#datalistkinerja").html("<img scr='<?php echo base_url(); ?>assets/images/loading_blue.png'>");
            var tanggal = $(this).val();
            $.ajax({
                type: "POST",
                dataType: "html",
                url: "<?php echo MAIN_URL; ?>kinerja/ajax_input_aktifitas",
                data: "tanggal=" + tanggal + "&jns_kegiatan=2",
                success: function(msg) {
                    $("#datalistkinerja").html(msg);
                }
            });
        });





        $(".btn-edit").click(function(e) {

            var id = $(this).val();
            $.ajax({
                type: "POST",
                dataType: "html",
                url: "<?php echo MAIN_URL; ?>kinerja/ajaxGetDataEditKinerja",
                data: "id_kinerja=" + id,
                success: function(msg) {
                    $("#datalistkinerja").html(msg);
                }
            });
        });



        $(".btn-delete").click(function(e) {

            var id = $(this).val();
            $(this).prop('disabled', true); //disable 
            $(this).html("deleting...");

            $.ajax({
                type: "POST",
                dataType: "html",
                url: "<?php echo MAIN_URL; ?>kinerja/ajaxHapusKinerja",
                data: "id_kinerja=" + id,
                success: function(msg) {
                    $('.delete_id' + id).removeClass("btn-danger");
                    $("#listbox" + id).fadeOut(300);

                }
            });






        });









    });
</script>