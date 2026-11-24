<?php

$id_pegawai = $detPegawai[0]->id_pegawai;

$nama = $detPegawai[0]->nama;

        $tahun         = $this->session->userdata('periode_tahun');
        $bulan         = $this->session->userdata('periode_bulan');
        $periode       = $tahun . '-' . $bulan;
        $tgl_dari      = $periode . '-01';
        $day           = date('t', strtotime($tgl_dari));
        $tgl_sampai    = $periode . '-' . $day;

        $totalInputan = $this->master_model->countTotalInputKinerja($id_pegawai, $tgl_dari, $tgl_sampai);
        $jamkerja    = $this->master_model->getTotalJamkerjaPerbulan($bulan, $tahun);

        $persen = round(($totalInputan / $jamkerja) * 100);
        if ($persen > 100) {
            $width_persen = 100;
        } else {
            $width_persen = $persen;
        }


        $aktifitas_disetujui = $this->master_model->countTotalInputKinerja($id_pegawai, $tgl_dari, $tgl_sampai, 1);

        if ($totalInputan == 0) {
            $persenApprove = 0;
        } else {
            $persenApprove = round(($aktifitas_disetujui / $totalInputan) * 100);
        }




?>
 <div class="animated fadeIn">
                <div class="row">

                    <div class="col-lg-4">

                        <div class="card">

                            <div class="card-body">

                                <div class="calender-cont widget-calender">
                                    <div id="calendar"></div>
                                </div>


                                <p>&nbsp;</p>
                                <div class="card-body">

                                    <div class="progress-box progress-2">
                                        <h4 class="por-title">Total Input Kinerja</h4>
                                        <div class="por-txt"><?php echo rupiah($totalInputan); ?> Menit (<?php echo $persen; ?>%)</div>
                                        <div class="progress mb-2" style="height: 5px;">
                                            <div class="progress-bar bg-flat-color-3" role="progressbar" style="width: <?php echo $width_persen; ?>%;" aria-valuenow="<?php echo $width_persen; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>

                                    <div class="progress-box progress-1">
                                        <h4 class="por-title">Aktifitas Disetujui</h4>
                                        <div class="por-txt"><?php echo rupiah($aktifitas_disetujui); ?> Menit (<?php echo $persenApprove; ?>%)</div>
                                        <div class="progress mb-2" style="height: 5px;">
                                            <div class="progress-bar bg-flat-color-1" role="progressbar" style="width: <?php echo $persenApprove; ?>%;" aria-valuenow="<?php echo $persenApprove; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>


                                    <!-- <div class="progress-box progress-2">
                                        <h4 class="por-title">Aktifitas Ditolak</h4>
                                        <div class="por-txt">99,658 Users (90%)</div>
                                        <div class="progress mb-2" style="height: 5px;">
                                            <div class="progress-bar bg-flat-color-4" role="progressbar" style="width: 90%;" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div> -->


                                    <h4> Absensi</h4>
                                    <br>
                                    <?php
                                    //print_array($data_absen);
                                    $tglCuti = '';


                                    if (!empty($data_absen)) {

                                        $num =  count($data_absen);
                                        $a = $num - 1;


                                        if ($num > 1) {

                                            $tglDari  = $data_absen[0]->tanggal;
                                            $tglSampai = $data_absen[$a]->tanggal;

                                            $tglCuti = '<strong>' . format_full($tglDari) . ' </strong> s/d <strong>' . format_full($tglSampai) . '</strong>';
                                        } else {
                                            $tglCuti = '<strong>' . format_full($data_absen[0]->tanggal) . '</strong> ';
                                        }

                                        echo '<span class="badge badge-info">CUTI</span> &nbsp; &nbsp; &nbsp; : 
                                        <span style="font-size:12px">' . $tglCuti . '</span>';
                                    }

                                    ?>
                                </div>


                            </div>
                        </div>
                    </div>


                    <div class="col-lg-8">
                        <div class="card">

                            <div class="card-body" id="data_aktifitas">

                                Pilih tanggal yang ingin divalidasi

                            </div>
                        </div>
                    </div>

                    <div class="modal fade none-border" id="event-modal">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                    <h4 class="modal-title"><strong>Detail Absensi</strong></h4>
                                </div>
                                <div class="modal-body"></div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-success save-event waves-effect waves-light">Create event</button>
                                    <button type="button" class="btn btn-danger delete-event waves-effect waves-light" data-dismiss="modal">Delete</button>
                                </div>
                            </div>
                        </div>
                    </div>




                </div>
            </div><!-- .animated -->

  