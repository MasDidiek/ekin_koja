<!DOCTYPE html>
<html lang="en">
    <style>
        .mybutton{
            width:80px;
            border:1px solid #DDD;
            padding:5px;
            display:inline-block;
            margin:2px;
            font-size:12px;
        }
        .text-red{
            border:1px solid red;
        }
        .text-cyan{
            border:1px solid #37c3b4;
        }

        .text-cyan:hover{
            border:1px solid #29a699;
            background:#e1fffc;
        }

        .text-orange{
            border:1px solid #f0a12b;
            background:#fbeedb;

        }


    </style>

<body>
    

<div class="modal-body">
       <div class="modal-title">Pilih Shift Kerja</div>

       <h3>Tanggal : <?php echo format_view($tanggal);?></h3>

         <div class="row">
            <div class="col-md-8">
            <?php
                          for ($s = 0; $s < count($data_shift_kerja); $s++) {

                                $kode = $data_shift_kerja[$s]->kode_shift;
                                $jam_masuk_shift = $data_shift_kerja[$s]->jam_masuk;
                                $jam_pulang_shift = $data_shift_kerja[$s]->jam_pulang;
                                $nama_shift = $data_shift_kerja[$s]->nama_shift;

                                if($kode=='OFF'){
                                    $btn_class=" badge-outline text-red";
                                }else{
                                    $btn_class=" badge-outline text-cyan";
                                }

                                if($kode== $kode_shift){
                                    $btn_class=" badge-outline text-orange";
                                }

                                $no = $s+1;
                                echo '
                                <tr>
                                    <td>
                                      <button type="button" class="mybutton '. $btn_class.' pilih-shift" value="'.$data_shift_kerja[$s]->id.'/'.$id_pegawai.'/'.$kode.'" id="'.$nama_shift.'/'.$jam_masuk_shift.' / '. $jam_pulang_shift.'">'.$kode.'</button>
                                    </td>
                                   
                            
                                </tr>   
                                ';

                          }
                    
                    ?>

            </div>
            <div class="col-md-4">
                <h5>Keterangan Shift</h5>
                <div id="keterangan_shift"></div>
            </div>
         </div>
          
</div>


<div class="modal-footer">
    <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Cancel</button>

</div>

<script>
    $(".pilih-shift").hover(function(){
        var data_val = $(this).attr("id");
        var expld = data_val.split("/");

        var nama_shift    = expld[0];
        var jam_masuk     = expld[1];
        var jam_pulang    = expld[2];

        $("#keterangan_shift").html("Nama Shift : <br> <strong>"+nama_shift+"</strong> <br> Jam Masuk Kerja :<strong> "+jam_masuk+" </strong><br> Jam Pulang Kerja : <strong>"+jam_pulang+"</strong>");



    });

    $(".pilih-shift").click(function(){
            var data_val = $(this).val();
            var expld = data_val.split("/");
            
            var id_shift  = expld[0];
            var id_pegawai = expld[1];
            var kode = expld[2];
            var tanggal = '<?php echo format_db($tanggal);?>';
            var list_no = '<?php echo $list_id;?>';
            $.ajax({
                type:"POST",
                dataType:"html",
                url:"<?php echo base_url();?>admin/presensi/insert_shift_kerja",
                data:"id_shift="+kode+"&tanggal="+tanggal+"&id_pegawai="+id_pegawai,
                success:function(msg){
                    $(".btn-link").trigger("click");
                        $("#tr_"+list_no).html(kode);
                        toastr.success('shift berhasil diubah'); 
                }
                
            });
            
        });
    

</script>


</body>
</html>