
<!DOCTYPE html>
<html lang="en">

<head>
	<?php $this->load->view('layout/header_meta');?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" integrity="sha512-5A8nwdMOWrSz20fDsjczgUidUBR8liPYU+WymTZP1lmY9G6Oc7HlZv156XqnsgNUzTyMefFTcsFH/tnJE/+xBg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>


<body class="">
	<!-- [ Pre-loader ] start -->
	<div class="loader-bg">
		<div class="loader-track">
			<div class="loader-fill"></div>
		</div>
	</div>

	<!-- [ Pre-loader ] End -->
	<!-- [ navigation menu ] start -->

    <?php $this->load->view('layout/nav_menu');?>
	<!-- [ Header ] start -->
	<?php $this->load->view('layout/header_topbar');?>

	<!-- [ Main Content ] start -->
	<div class="pcoded-main-container">
		<div class="pcoded-content">
			<!-- [ breadcrumb ] start -->
			<div class="page-header">
				<div class="page-block">
					<div class="row align-items-center">
						<div class="col-md-12">
							<div class="page-header-title">
								<h5 class="m-b-10">Dashboard User</h5>
							</div>
							<ul class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
								<li class="breadcrumb-item"><a href="#!">Dashboard User</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
			<!-- [ breadcrumb ] end -->
			<!-- [ Main Content ] start -->


            <?php

#print_array( $this->session->userdata);
                    $id_pegawai_ekin = $this->session->userdata('id_pegawai_ekin');
                    $id_pegawai =  $this->session->userdata('id_user');
                    $nama = $detail_pegawai[0]->nama;
                    $nip = $detail_pegawai[0]->NIP;
                    $pin = substr($nip, -4);
                   # print_array($detail_pegawai);

                #   print_array($data_tkd);
                    if(!empty($data_tkd)){
                        $nama = $data_tkd[0]->nama;
                        $tkd_pokok = $data_tkd[0]->tkd_pokok;
                        $totalCapaian = $data_tkd[0]->capaian;
                        $tkd_bruto = $data_tkd[0]->total_tkd;
                        $pph21 = $data_tkd[0]->pph21;
                        $bpjs = $data_tkd[0]->bpjs_kes;
                        $bpjs_tk = $data_tkd[0]->jamsostek;
                        $thp = $data_tkd[0]->thp;
    
                        $lebih_bayar = $data_tkd[0]->lebih_bayar;
                        $kurang_bayar = $data_tkd[0]->kurang_bayar;
                        $keterangan = $data_tkd[0]->keterangan;
                        $periode = $data_tkd[0]->periode;

    
                        $potonganTambahan = $pph21+$bpjs_tk+$bpjs+$lebih_bayar;
    
                       # $total_kd_yang_didapat = $thp + $kurang_bayar - $lebih_bayar;
                    }else{
                        $total_kd_yang_didapat = 0;
                        $tkd_pokok = 0;
                        $tkd_bruto = 0;
                        $pph21 =0;
                        $bpjs = 0;
                        $bpjs_tk = 0;
                        $thp = 0;
                        $lebih_bayar = 0;
                        $kurang_bayar  = 0;
                        $keterangan = '';
                        $potonganTambahan =  0;
                        $totalCapaian = 0;
                        $periode = date('F Y');
                    }
           
                   


                   # print_array($this->session->userdata);

                    // $tahun     = $this->session->userdata('periode_tahun');
                    // $bulan     = $this->session->userdata('periode_bulan');

                    // echo $bulan;

                    $bulan = date('m', strtotime($periode));
                    $tahun = date('Y', strtotime($periode));
                    $day = date('d');
                    $month = $bulan;
                    $year = $tahun;
        
                    $bulanNow = date('m');
                    $now = date('Y-m-d');
                  

              

                    $rekap_tkd   = $this->master_model->getDataRekapTKD($id_pegawai, $bulan, $tahun);
                  
                    if (!empty($rekap_tkd)) {
                        $nilai_aktifitas  = $rekap_tkd[0]->nilai_aktifitas;;
                        $bobot_aktifitas  = $rekap_tkd[0]->bobot_aktifitas;
                        $perilaku = $rekap_tkd[0]->perilaku;
                        $serapan = $rekap_tkd[0]->serapan;
                        $total = $rekap_tkd[0]->total;
                        $pdp = $rekap_tkd[0]->pdp;
                        $izin = $rekap_tkd[0]->izin;
                        $p_awal = $rekap_tkd[0]->p_awal;
                        $cuti = $rekap_tkd[0]->cuti;
                        $sakit = $rekap_tkd[0]->sakit;
                        $telat = $rekap_tkd[0]->telat;
                        $alpa = $rekap_tkd[0]->alpa;
                        $total_menit = $rekap_tkd[0]->total_menit;
                    } else {
                        $nilai_aktifitas  = 0;
                        $bobot_aktifitas  = 0;
                        $perilaku = 0;
                        $serapan = 0;
                        $total = 0;
                        $pdp = 0;
                        $izin = 0;
                        $p_awal = 0;
                        $cuti = 0;
                        $sakit = 0;
                        $telat = 0;
                        $alpa = 0;
                        $total_menit = 0;
                    }


                    $total_menit_cuti   = $cuti * 300;
                    $total_menit_isoman = $pdp * 300;

                    $MenitIzin  = $izin*300; 
                    $MenitSakit = $sakit*300;

                    
                    $menitPenambah     =  $total_menit_cuti + $total_menit_isoman;
                    $menitPengurang    = $telat+ $p_awal+$MenitIzin+ $MenitSakit;

                            
                    $hariKerja =  $this->master_model->getJumlahHariKerja($bulan, $tahun);
                    $jumlah_hari = $hariKerja[0]->jumlah_hari;

                    $totalMenitKerja  = $jumlah_hari * 300;
                    $menitEfektif     = $totalMenitKerja - $total_menit;

                   

                    
                    $data_kinerja = $this->Kinerja_model->getDataKinerja($id_pegawai_ekin, $bulan, $tahun);


                    $input_kinerja = $data_kinerja['input'];
                    $disetujui     = $data_kinerja['disetujui'];
                    $ditolak       = $data_kinerja['ditolak'];

                    $totalMenitCapaian = $disetujui + $menitPenambah;
                    $min               = min($totalMenitCapaian, $menitEfektif);
                    $capaian           = round(($min / $totalMenitKerja) * 100, 2);

                    $arrayBulan = array_bulan();
                   

                    $tgl_kemarin = reduce_date($now, 1);

                   
                    $absensiMasukHariIni  = $this->Absensi_model->getAbsenMasuk($pin, $now);
                    $absensiPulangHariIni  = $this->Absensi_model->getAbsenPulang($pin, $now);

                    $absensiMasukKemarin = $this->Absensi_model->getAbsenMasuk($pin, $tgl_kemarin);
                    $absensiPulangKemarin = $this->Absensi_model->getAbsenPulang($pin, $tgl_kemarin);


                    $msg_sinkron = $this->session->flashdata('success_update');
                 
                    
            ?>


			<div class="row">

                <div class="col-xl-12 col-md-12">
                        <div class="card">
                            <div class="card-header">

                                
                                <h4>Welcome Back, <?php echo $nama;?></h4>

                                <hr>
                              

                                 <h5> <i class="fa fa-clock"></i>  Absensi Terakhir</h5><br><br>
                                 &nbsp; &nbsp;  <h5>Absensi Hari ini</h5><br>
                                        &nbsp; &nbsp; <i class="fa fa-sign-in" aria-hidden="true"></i> Masuk :  &nbsp; &nbsp;  
                                        <strong class="text-primary"> <?php echo $absensiMasukHariIni;?> </strong>
                                        &nbsp; &nbsp;  &nbsp; &nbsp;<i class="fa fa-sign-out" aria-hidden="true"></i> Keluar :  &nbsp; &nbsp;
                                        <strong class="text-danger"><?php echo $absensiPulangHariIni;?></strong>

                                            <br><br><br>
                                     &nbsp; &nbsp;  <h5>Absensi Kemarin</h5><br>
                                        &nbsp; &nbsp; <i class="fa fa-sign-in" aria-hidden="true"></i> Masuk :  &nbsp; &nbsp; 
                                        <strong class="text-primary"><?php echo $absensiMasukKemarin;?></strong>
                                        &nbsp; &nbsp;  &nbsp; &nbsp;<i class="fa fa-sign-out" aria-hidden="true"></i> Keluar :  &nbsp; &nbsp; 
                                        <strong class="text-danger"><?php echo $absensiPulangKemarin;?></strong>


                                        <br> <br>


                                        <hr> <br>
                                    <a href="<?php echo base_url();?>kinerja/index" class="btn btn-info btn-sm">
                                        <i class="fa fa-edit"></i> Input Kinerja Harian</a>

                                        <a href="<?php echo base_url();?>absensi/my_absensi" class="btn btn-primary btn-sm">
                                        <i class="fa fa-calendar"></i> Lihat Absensi</a>


                                       
                                        <a href="<?php echo base_url();?>dashboard/updateAbsensi" class="btn btn-secondary btn-sm" id="update_absen"> 
                                        <i class="fa fa-refresh" aria-hidden="true"></i>&nbsp; Sinkron Absensi</a>

                            </div>
                           
                        </div>
                </div>
				
                   
				
           
				<div class="col-xl-8 col-md-12">
                    


					<div class="card">
						<div class="card-body">
							<div class="row align-items-center text-right">
								<div class="col-12">

                                                

                                    <form action="<?php echo base_url();?>dashboard/filter_periode" method="post">
                                        <label class="float-left"><strong>Filter Periode :</strong></label> 
                                        <div class="clearfix"></div>
                                    <select name="bulan"class="form-control float-left mr-2" style="width:150px">
                                    <?php
                                            for ($b = 0; $b < 13; $b++) {
                                                if ($bulan == $b) {
                                                    $slc = 'selected="selected"';
                                                } else {
                                                    $slc = '';
                                                }
                                                echo ' <option value="' . $b . '" ' . $slc . '>' . $arrayBulan[$b] . '</option>';
                                            }
                                            ?>
                                    </select>
                                    <select name="tahun"class="form-control float-left  mr-2" style="width:150px">
                                        <option value="2023">2023</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary float-left">Submit</button>
                                    <div class="clearfix"></div>
                                    </form><br>


                                    <h6>Periode : <strong><?php echo  date('F Y', strtotime($periode)) ;?></strong></h6>
									<h3 class="text-primary">Rp. <?php echo rupiah($thp);?> </h3>
									<h6 class="text-muted m-b-0">Jumlah Tunjangan (TKD)</h6>
                                   
                                    
                                    <hr>
                                    <div id="detail_perhitungan">
                                        <table width="100%" class=" table-borderless">
                                            <tr>
                                                <td width="350">Besaran TKD Pokok :</td>
                                                <td align="right">Rp. <strong style="color:#333"><?php echo rupiah($tkd_pokok);?></strong></td>
                                            </tr>
                                            <tr>
                                                <td> Total Capaian Kinerja :</td>
                                                <td  align="right"><strong style="color:#333"><?php echo $total;?></strong> % </td>
                                            </tr>
                                            <tr>
                                                <td>Total (<i>bruto</i>) :</td>
                                                <td  align="right">Rp. <strong style="color:#333"><?php echo rupiah($tkd_bruto);?></strong></td>
                                            </tr>
                                            <tr>
                                                <td>Potongan :</td>
                                                <td  align="right">
                                              
                                                </td>
                                            </tr>

                                            <tr>
                                                <td> &nbsp; &nbsp;&nbsp; -  PPH21 </td>
                                                <td  align="right"> Rp. <strong style="color:#333"><?php echo rupiah($pph21);?></strong></td>
                                            </tr>
                                            
                                            <tr>
                                                <td> &nbsp; &nbsp;&nbsp; -  BPJS Kes </td>
                                                <td  align="right"> Rp. <strong style="color:#333"><?php echo rupiah($bpjs);?></strong></td>
                                            </tr>
                                            
                                            <tr>
                                                <td> &nbsp; &nbsp;&nbsp; -  BPJS TK </td>
                                                <td  align="right"> Rp. <strong style="color:#333"><?php echo rupiah($bpjs_tk);?></strong></td>
                                            </tr>
                                              
                                            <tr>
                                                <td> &nbsp; &nbsp;&nbsp; -  Lainnya <small>(<?php echo $keterangan;?>)</small></td>
                                                <td  align="right"> Rp. <strong style="color:#333"><?php echo rupiah($lebih_bayar);?></strong></td>
                                            </tr>

                                            <tr>
                                                <td>Total Potongan :</td>
                                                <td  align="right" class="text-danger">
                                                  Rp. <strong style="color:#900"><?php echo rupiah($potonganTambahan);?></strong>
                                                </td>
                                            </tr>
                                           
                                        </table>
                                           
                                    </div>

								</div>
								
							</div>
						</div>
					</div>

                    <div class="card">
						<div class="card-body">
							<div class="row align-items-center text-right">
								<div class="col-12">
									<h5 class="text-info">PERHITUNGAN CAPAIAN KINERJA</h5>
									
                                    <hr>
                                    <div id="detail_perhitungan">
                                    <table width="100%" class=" table-borderless">
                                                  <tr>
                                                    <td width="400">Jumlah Hari Kerja <Br>
                                                        <small><i>( <?= $bulan . ' / ' . $tahun; ?>)</i></small>
                                                    </td>
                                                    <td width="20">:</td>
                                                    <td><span class="strong"><?= $jumlah_hari; ?></span> hari</td>
                                                </tr>

                                                <tr>
                                                    <td width="180">Jumlah Menit Kerja </td>
                                                    <td width="20">:</td>
                                                    <td><span class="strong"><?= rupiah($jumlah_hari * 300) ?></span> menit</td>
                                                </tr>


                                                <tr>
                                                    <td width="180">Total Menit Pengurang</td>
                                                    <td width="20">:</td>
                                                    <td><?= $total_menit; ?> menit</td>
                                                </tr>





                                                <tr height="40" style="background-color: #FFF;">
                                                    <td>Total Menit Efektif</td>
                                                    <td>:</td>
                                                    <td class="strong" style="color:darkgreen; font-size:18px">
                                                        <?php echo rupiah($menitEfektif); ?> menit</td>
                                                </tr>



                                                <tr height="50">
                                                    <th colspan="3" style="color:slateblue; background:#FFF">INPUT KINERJA</th>
                                                </tr>

                                                <tr>
                                                    <td width="180">Jumlah Input Kinerja</td>
                                                    <td width="20">:</td>
                                                    <td><span class="strong"><?= rupiah($input_kinerja); ?></span> menit</td>
                                                </tr>
                                                <tr>
                                                    <td width="180">Jumlah Disetujui</td>
                                                    <td width="20">:</td>
                                                    <td><span class="strong"><?= rupiah($disetujui); ?></span> menit</td>
                                                </tr>


                                                <tr>
                                                    <td width="180">Total Menit Penambah</td>
                                                    <td width="20">:</td>
                                                    <td><?= rupiah($menitPenambah); ?> menit</td>
                                                </tr>


                                                <tr>
                                                    <td width="180">Jumlah Menit Kegiatan</td>
                                                    <td width="20">:</td>
                                                    <td><span class="strong"><?= rupiah($disetujui + $menitPenambah); ?></span> menit</td>
                                                </tr>


                                                <tr height="50">
                                                    <th colspan="3" style="color:slateblue; background:#FFF">CAPAIAN KINERJA</th>
                                                </tr>

                                                <tr>
                                                    <td width="180">Nilai Aktifitas</td>
                                                    <td width="20">:</td>
                                                    <td><?= $capaian; ?> %</td>
                                                </tr>
                                                <tr>
                                                    <td width="180">Bobot Aktifitas</td>
                                                    <td width="20">:</td>
                                                    <td><?= $bobot_aktifitas; ?> %</td>
                                                </tr>


                                                <tr>
                                                    <td width="180">Perilaku</td>
                                                    <td width="20">:</td>
                                                    <td><?= $perilaku; ?> %</td>
                                                </tr>


                                                <tr>
                                                    <td width="180">Serapan</td>
                                                    <td width="20">:</td>
                                                    <td><?= $serapan; ?> %</td>
                                                </tr>


                                                <tr height="30">
                                                    <td>Total Capaian</td>
                                                    <td>:</td>
                                                    <td style="color: green;" class="strong"> <?php echo $totalCapaian; ?> %</td>
                                                </tr>

                                                </table>
                                    </div>

								</div>
								
							</div>
						</div>
					</div>
				</div>
                
                <div class="col-xl-4 col-md-12">
					<div class="card">
						<div class="card-body">
							<div class="row align-items-center  text-right">
								<div class="col-12">
									<h3 class="text-warning"><?php echo $menitPengurang ;?></h3>
									<h6 class="text-muted m-b-0">Menit Pengurang</h6>

                                    <hr>
                                    <div id="detail_pengurang">
                                        <table width="100%" class=" table-borderless">
                                            <tr>
                                                <td width="200">Terlambat :</td>
                                                <td align="right"><?php echo $telat;?> Menit</td>
                                            </tr>
                                            <tr>
                                                <td> Pulang Awal :</td>
                                                <td  align="right"><?php echo $p_awal;?> Menit</td>
                                            </tr>
                                            <tr>
                                                <td>Sakit :</td>
                                                <td  align="right"><?php echo $sakit;?> hari</td>
                                            </tr>
                                            <tr>
                                                <td>Izin :</td>
                                                <td  align="right"><?php echo $izin;?> hari</td>
                                            </tr>
                                        </table>
                                           
                                    </div>
                                    
								</div>
								
							</div>
						</div>
					</div>

                    <div class="card">
						<div class="card-body">
							<div class="row align-items-center text-right">
								<div class="col-12">
									<h3 class="text-success"><?php echo $menitPenambah;?></h3>
									<h6 class="text-muted m-b-0">Menit Penambah</h6>

                                    
                                    <hr>
                                    <div id="detail_penambah">
                                        <table width="100%" class=" table-borderless">
                                            <tr>
                                                <td width="200">Cuti :</td>
                                                <td align="right"><?php echo $cuti;?> Hari</td>
                                            </tr>
                                            <tr>
                                                <td> Isolasi Mandiri :</td>
                                                <td  align="right"><?php echo $pdp;?> Hari</td>
                                            </tr>
                                      
                                        </table>
                                           
                                    </div>
								</div>
								
							</div>
						</div>
					</div>
				</div>

				<!-- Latest Customers end -->
			</div>
			<!-- [ Main Content ] end -->
		</div>
	</div>
	</div>
	<!-- Warning Section Ends -->
	<!-- Required Js -->
	<script src="<?php echo base_url();?>new_assets/js/user_js/vendor-all.min.js"></script>
	<script src="<?php echo base_url();?>new_assets/js/user_js/plugins/bootstrap.min.js"></script>
	<script src="<?php echo base_url();?>new_assets/js/user_js/pcoded.js"></script>

    <script>

                    
            $(document).ready(function(){

                $(".btn-secondary").click(function(){
                    $(this).html(' <i class="fa fa-refresh fa-spin fa-fw"></i> loading sinkron...');

                });

            <?php

                    if( $msg_sinkron <> ''){
            ?>

            $('.alert').addClass("show");
            $('.alert').removeClass("hide");
            $('.alert').addClass("showAlert");


            setTimeout(function(){
                $('.alert').removeClass("show");
                $('.alert').addClass("hide");
            },5000);
            });


            $('.close-btn').click(function(){
            $('.alert').removeClass("show");
            $('.alert').addClass("hide");

            <?php } ?>
            });


        
    </script>

</body>

</html>