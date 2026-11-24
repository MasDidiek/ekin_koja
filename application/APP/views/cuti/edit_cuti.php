<!doctype html>
<html class="no-js" lang="">
<!--<![endif]-->
<?php $this->load->view('master2/meta'); ?>

<head>
</head>

<body>
    <!-- Left Panel -->
    <?php $this->load->view('master2/sidemenu'); ?>
    <!-- Left Panel -->
    <!-- Right Panel -->
    <div id="right-panel" class="right-panel">
        <?php $this->load->view('master2/topmenu'); ?>
        <!-- Header-->

        <div class="breadcrumbs">
            <div class="breadcrumbs-inner">
                <div class="row m-0">
                    <div class="col-sm-4">
                        <div class="page-header float-left">
                            <div class="page-title">
                                <h1>Cuti Pegawai</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-8">
                        <div class="page-header float-right">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Dashboard</a></li>
                                    <li><a href="#">Cuti</a></li>
                                    <li class="active">Cuti Pegawai</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="content">

            <?php echo $this->session->flashdata('info_status'); ?>


            <?php

            $id_cuti     = $this->uri->segment(3);
            $tgl_dari           = $detail_cuti[0]->tgl_dari;
            $id_pegawai           = $detail_cuti[0]->id_pegawai;
            $tgl_sampai       = $detail_cuti[0]->tgl_sampai;
            $alamat_cuti       = $detail_cuti[0]->alamat_cuti;
            $no_tlp       = $detail_cuti[0]->no_tlp;
            $hari_cuti        = $detail_cuti[0]->hari_cuti;
            $alasan        = $detail_cuti[0]->alasan_cuti;
            $jns_cuti      = $detail_cuti[0]->jns_cuti;
            $id_pengganti      = $detail_cuti[0]->id_pengganti;
            $delegasi_tugas   = $detail_cuti[0]->delegasi_tugas;
            $nama           = $detail_cuti[0]->nama;
            $jabatan           = $detail_cuti[0]->jabatan;
            $nip           = $detail_cuti[0]->nip;
            $split = explode('<br>', $delegasi_tugas);



            $detPengganti     = $this->Ekin_model->getEditPegawai($id_pengganti);
            if (!empty($detPengganti)) {
                $namaPengg    = $detPengganti[0]->nama;
                $nipPengg     = $detPengganti[0]->nip;
                $nama_jabatanPengg  = $detPengganti[0]->nama_jabatan;
            } else {
                $namaPengg    = '';
                $nipPengg     = '';
                $nama_jabatanPengg  = '';
            }

            ?>


            <div class="animated fadeIn">
                <form method="post" action="<?php echo base_url() ?>cuti/edit_process_pengajuan_cuti/<?php echo $id_pegawai . '/' . $id_cuti; ?>" class="input-cuti" id="edit_cuti">
                    <div class="row">

                        <input type="hidden" name="from_page" value="admin">

                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-header">
                                    <strong class="card-title">DATA PENGAJUAN CUTI</strong>
                                </div>
                                <div class="card-body">

                                    <p class="card-description">
                                        Data Pegawai yang Mengajukan Cuti
                                    </p>
                                    <div class="template-demo">
                                        <p><label><strong>Nama</strong></label>
                                            <input class="form-control" name="nama" value="<?php echo $nama; ?>" readonly type="text">
                                        </p>

                                        <p><label><strong>NIP</strong></label>
                                            <input class="form-control" name="nip" type="text" value="<?php echo $nip; ?>" readonly>
                                        </p>
                                        <p><label><strong>Jabatan</strong></label>
                                            <input class="form-control" name="jabatan" type="text" value="<?php echo $jabatan; ?>" readonly>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-header">
                                    <strong class="card-title">PENGGANTI CUTI</strong>
                                </div>
                                <div class="card-body">

                                    <p class="card-description">
                                        Data pegawai yang menggantikan pegawai yang sedang cuti
                                    </p>
                                    <div class="template-demo">

                                        <p><label><strong>Nama</strong></label>
                                            <input class="form-control" name="nama_pengganti" id="nama_pengganti" autocomplete="off" required value="<?php echo $namaPengg; ?>" type="text">
                                        <div class="list_pegawai"></div>
                                        </p>

                                        <p><label><strong>NIP</strong></label>
                                            <input class="form-control" name="nip_pengganti" id="nip_pengganti" autocomplete="off" required value="<?php echo $nipPengg; ?>">
                                        </p>
                                        <p><label><strong>Jabatan</strong></label>
                                            <input class="form-control" name="jabatan_pengganti" id="jabatan_pengganti" type="text" autocomplete="off" value="<?php echo $nama_jabatanPengg; ?>">
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <div class="col-md-6 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">KETERANGAN CUTI</h4>
                                    <p class="card-description">
                                        Detail data cuti
                                    </p>
                                    <div class="template-demo">

                                        <p><label><strong>Jenis Cuti</strong></label><br>

                                            <?php
                                            for ($a = 0; $a < count($listCuti); $a++) {
                                                if ($jns_cuti == $listCuti[$a]->id) {
                                                    $checked = 'checked';
                                                } else {
                                                    $checked = '';
                                                }

                                                echo ' <input type="radio" name="jns_cuti" class="jns_cuti" value="' . $listCuti[$a]->id . '" ' . $checked . '>
							               ' . $listCuti[$a]->nama . ' &nbsp; &nbsp;';
                                            }
                                            ?>

                                        </p>
                                        <br>

                                        <p><label><strong>Lama (hari cuti)</strong></label>
                                            <input type="number" class="form-control" name="hari_cuti" id="hari_cuti" style="width:80px;" value="<?php echo $hari_cuti; ?>">
                                        </p>
                                        <p><label><strong>Tanggal </strong> (tgl-bulan-tahun)</label><br>
                                            <input type="text" name="date_from" id="date_from" value="<?php echo format_view($tgl_dari); ?>" class="form-control" autocomplete="off" style="width:150px; margin-right:10px; display:inline-block" placeholder="tanggal dari" required>
                                            <input type="text" id="date_to" name="date_to" value="<?php echo format_view($tgl_sampai); ?>" class="form-control" autocomplete="off" style="width:150px; display:inline-block" placeholder="tanggal sampai" required>

                                        </p>


                                        <p><label><strong>Alasan</strong></label>
                                            <input class="form-control" name="alasan" autocomplete="off" type="text" value="<?php echo $alasan; ?>" required>
                                        </p>

                                        <p><label><strong>Alamat Selama Cuti </strong></label>
                                            <input class="form-control" name="alamat" autocomplete="off" type="text" value="<?php echo $alamat_cuti; ?>" required>
                                        </p>


                                        <p><label><strong>No Telepon yang dapat dihubungi </strong></label>
                                            <input class="form-control" style="width:30%;" name="no_tlp" autocomplete="off" value="<?php echo $no_tlp; ?>" type="text" required>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-6 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">PENDELEGASIAN TUGAS</h4>
                                    <p class="card-description">
                                        Tugas dan tanggung jawab yang akan dilimpahkan ke pegawai pengganti selama
                                        cuti (min 3)
                                    </p>
                                    <div class="template-demo">
                                        <table width="100%">

                                            <?php

                                            for ($d = 0; $d < count($split); $d++) {
                                                $tugas = $split[$d];
                                                $n = $d + 1;

                                                echo '<tr>
                                                     <td>' . $n . '.</td>
                                                     <td> <input class="form-control" name="tugas' . $n . '" value="' . $tugas . '" type="text"></td>
                                                  </tr>';
                                            }
                                            ?>


                                            <tr height="80">
                                                <td>&nbsp;</td>
                                                <td>
                                                    <button class="btn btn-success" type="submit">Simpan</button>
                                                    <a href="<?php echo base_url(); ?>cuti/detail_cuti_pegawai/<?php echo $id_pegawai; ?>" class="btn btn-danger">Kembali</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                </form>
            </div><!-- .animated -->
        </div><!-- .content -->

        <div class="clearfix"></div>


        <?php $this->load->view('master2/footer'); ?>

    </div><!-- /#right-panel -->

    <!-- Right Panel -->

    <!-- Scripts -->

    <script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.4/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-match-height@0.7.2/dist/jquery.matchHeight.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>


    <script>
        $(document).ready(function(e) {



            // Menu Trigger
            $('#menuToggle').on('click', function(event) {
                var windowWidth = $(window).width();
                if (windowWidth < 1010) {
                    $('body').removeClass('open');
                    if (windowWidth < 760) {
                        $('#left-panel').slideToggle();
                    } else {
                        $('#left-panel').toggleClass('open-menu');
                    }
                } else {
                    $('body').toggleClass('open');
                    $('#left-panel').removeClass('open-menu');
                }

            });


            $(".menu-item-has-children.dropdown").each(function() {
                $(this).on('click', function() {
                    var $temp_text = $(this).children('.dropdown-toggle').html();
                    $(this).children('.sub-menu').prepend('<li class="subtitle">' + $temp_text + '</li>');
                });
            });


            // Load Resize 
            $(window).on("load resize", function(event) {
                var windowWidth = $(window).width();
                if (windowWidth < 1010) {
                    $('body').addClass('small-device');
                } else {
                    $('body').removeClass('small-device');
                }

            });



            $("#nama_pengganti").keydown(function() {

                $(".list_pegawai").show();
                var keyword = $(this).val();


                $('#edit_cuti').submit(function() {
                    // alert("test");
                    $("#loading").show();
                    // $.ajax({
                    //     type: 'POST',
                    //     url: $(this).attr('action'),
                    //     data: $(this).serialize(),
                    //     success: function(data) {
                    //       //window.location.reload();
                    //     }
                    // })
                    // return false;
                    // });

                });



                $.ajax({

                    type: "POST",
                    dataType: "html",
                    url: "https://ekinerja-puskesmascilincing.jakarta.go.id/cuti/ajaxSearchPegawai",
                    data: "keyword=" + keyword,
                    success: function(msg) {
                        $(".list_pegawai").html(msg);
                    }

                });

            });



            $(".pilih").change(function() {
                var id_pegawai = $(this).val();
                $(".list_pegawai").hide();

            });



            $("#date_from").change(function() {

                var hari_cuti = $("#hari_cuti").val();
                var tgl_from = $(this).val();

                $.ajax({

                    type: "POST",
                    dataType: "html",
                    url: "https://ekinerja-puskesmascilincing.jakarta.go.id/cuti/ajax_add_date",
                    data: "hari_cuti=" + hari_cuti + "&tgl_from=" + tgl_from,
                    success: function(msg) {
                        $("#date_to").val(msg);
                    }

                });

            });


            $("#hari_cuti").click(function() {

                var num = $(this).val();

                if (num == 1) {
                    document.getElementById('date_to').disabled = true;
                } else {
                    document.getElementById('date_to').disabled = false;
                }

            });




        });
    </script>



</body>

</html>