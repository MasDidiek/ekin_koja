<!DOCTYPE html>
<html lang="en">

<head>
    <?php $this->load->view('admin/layout/header'); ?>
     <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap4.min.css">
       <link rel="stylesheet" href="<?php echo base_url();?>new_assets/mdi/css/materialdesignicons.min.css">
       <link rel="stylesheet" href="<?php echo base_url();?>new_assets/typicons.font/font/typicons.css">

           <style media="screen">
              .mytable td{
                padding: 5px;
              }

              .title-tab{
                padding: 10px 2px;
              }
           </style>
</head>

<body>

    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->
        <?php $this->load->view('admin/layout/top-navbar'); ?>
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_settings-panel.html -->
            <?php $this->load->view('admin/layout/navbar'); ?>
            <!-- partial -->

            <?php
            $id_validator_session = $this->session->userdata('id_validator_session');
            $id_validator = $this->session->userdata('id_user');
            $usergroup = $this->session->userdata('usergroup');
           //  [id_pegawai] => 1
           // [nama] => Slamet Didik Agus Kurniawan
           // [NIP] => 10202719870805201802227
           // [jns_kel] => 1
           // [nik] => 1
           // [jabatan] => TU
           // [tgl_masuk] => 2018-02-01
           // [tmt] => 2018-02-01
           // [keterangan] =>
           // [status] => 2
           // [janda_duda] => 0
           // [pendidikan] => S1
           // [gaji_pokok] => 4571140
           // [npwp] => 259894889006000
           // [no_rekening] => 21523082942
           // [last_update] => 2021-02-01
           // [pengkalian] => 1.0
           // [status_kerja] => 1
           // [jabfung] =>
           // [id_pegawai_ekin] => 0
           // [pph21] => 197814
           // [bpjs] => 91423
           // [bpjs_tk] => 133789
           // [masa_kerja] => 4-6
           // [masa_kerja_detail] => 4-11-18
           // [tahun_anggaran] => 2022
           // [puskesmas] => PKC Cilincing
           // [nip] => 10202719870805201802227
           // [rumpun_kerja] => 0
           // [id_puskesmas] => 1
           // [id_bagian] => 1
           // [no_ktp] => 3172050508870006
           // [status_pernikahan] => 2
           // [kota_lahir] => Sragen
           // [tgl_lahir] => 1987-08-05
           // [alamat] => Jl. Lodan dalam 1 c RT. 10/008 No. 41. Ancol - Pademangan. Jakarta Utara
           // [password] => e10adc3949ba59abbe56e057f20f883e
           // [photo] => slamet-didik-agus-kurniawan-skom.jpg
           // [shift] => 0
           // [no_hp] => 085775709970
           // [email] =>
         #print_array($data_pegawai);
            $id_pegawai = $data_pegawai[0]->id_pegawai;
            $nip = $data_pegawai[0]->nip;
            $nama = $data_pegawai[0]->nama;
            $rumpun = $data_pegawai[0]->rumpun_kerja;
            $tgl_masuk = $data_pegawai[0]->tgl_masuk;
            $jabatan = $data_pegawai[0]->jabatan;
            $nama_jabatan = $data_pegawai[0]->jabatan;
            $puskesmas = $data_pegawai[0]->id_puskesmas;
            $jns_kel = $data_pegawai[0]->jns_kel;
            $kota_lahir = $data_pegawai[0]->kota_lahir;

            $status_pegawai = $data_pegawai[0]->status;

            $status_pernikahan = $data_pegawai[0]->status_pernikahan;
            $tgl_lahir = $data_pegawai[0]->tgl_lahir;
            $alamat = $data_pegawai[0]->alamat;

            $no_hp = $data_pegawai[0]->no_hp;
            $no_rekening = $data_pegawai[0]->no_rekening;
            $masa_kerja = $data_pegawai[0]->masa_kerja;



            $gaji_pokok = $data_pegawai[0]->gaji_pokok;
            $pengali = $data_pegawai[0]->pengkalian;
            $pph21 = $data_pegawai[0]->pph21;
            $bpjs = $data_pegawai[0]->bpjs;
            $bpjs_tk = $data_pegawai[0]->bpjs_tk;


            $no_ktp = $data_pegawai[0]->no_ktp;
            $npwp = $data_pegawai[0]->npwp;
            $puskesmas = $data_pegawai[0]->puskesmas;
            $pendidikan = $data_pegawai[0]->pendidikan;
            $email = $data_pegawai[0]->email;
            $status = $data_pegawai[0]->status;


            $kd_pegawai = substr($nip, -4);
            $cekM = '';
            $cekF = '';
            if ($jns_kel == 1) {
                $jns_kelamin = 'Laki-laki';
                $cekM = 'checked';
            } else {
                $jns_kelamin = 'Perempuan';
                $cekF = 'checked';
            }



            if ($status_pernikahan == 1) {
                $status_kawin = 'Belum Menikah';
            } else if ($status_pernikahan == 2) {
                $status_kawin = 'Menikah';
            } else {
                $status_kawin = 'Duda/Janda';
            }


            $photo     = $data_pegawai[0]->photo;

            if ($photo <> '') {
                $image = $photo;
            } else {
                $image = 'dummy.jpg';
            }



            $y = date('Y', strtotime($tgl_masuk));
            $m = date('m', strtotime($tgl_masuk));
            $d = date('d', strtotime($tgl_masuk));


            $year = date('Y');
            $month = date('m');
            $date = date('d');

            if ($year == $y) {
                $tahunKerja = 0;
                $bulanKerja =  $month - $m;
            } else {
                $tahunKerja = $year -  $y;



                if ($m == $month) {
                    $bulanKerja = 0;
                } else if ($m < $month) {
                    $bulanKerja =  $month - $m;
                } else {
                    $diff_a = 12 - $m;

                    $bulanKerja =  $diff_a + $month;
                    $tahunKerja =  $tahunKerja - 1;
                }
            }


            $update_profile = $this->session->flashdata('success_update');


            ?>

            <div class="main-panel">
                <div class="content-wrapper">
                      <div class="row">
                              <div class="col-12">
                                <div class="card">
                                  <div class="card-body">
                                    <div class="row">
                                      <div class="col-lg-4">
                                        <div class="border-bottom text-center pb-4">
                                          <img src="<?php echo base_url(); ?>uploads/photo/<?php echo $image; ?>" alt="profile" class="img-lg rounded-circle mb-3">
                                          <div class="mb-3">
                                            <h3><?php echo $nama; ?></h3>
                                            <div class="d-flex align-items-center justify-content-center">
                                              <h5 class="mb-0 me-2 text-muted"><?php echo $nip; ?></h5>
                                              <div class="br-wrapper br-theme-css-stars"><select id="profile-rating" name="rating" autocomplete="off" style="display: none;">
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="4">4</option>
                                                <option value="5">5</option>
                                              </select><div class="br-widget"><a href="#" data-rating-value="1" data-rating-text="1" class="br-selected br-current"></a><a href="#" data-rating-value="2" data-rating-text="2" class=""></a><a href="#" data-rating-value="3" data-rating-text="3" class=""></a><a href="#" data-rating-value="4" data-rating-text="4" class=""></a><a href="#" data-rating-value="5" data-rating-text="5"></a></div></div>
                                            </div>
                                          </div>
                                          <p class="w-75 mx-auto mb-3"><?php echo $nama_jabatan;?> @ <?php echo $puskesmas;?> </p>

                                        </div>

                                        <div class="border-bottom py-4">
                                          <div class="d-flex mb-3">
                                            <div class="progress progress-md flex-grow">
                                              <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="55" style="width: 55%" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                          </div>
                                          <div class="d-flex">
                                            <div class="progress progress-md flex-grow">
                                              <div class="progress-bar bg-success" role="progressbar" aria-valuenow="75" style="width: 75%" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                          </div>
                                        </div>
                                        <div class="py-4">
                                          <p class="clearfix">
                                            <span class="float-left">
                                              TMT
                                            </span>
                                            <span class="float-right text-primary">
                                              <?php echo format_semi($tgl_masuk);?>
                                            </span>
                                          </p>
                                          <p class="clearfix">
                                            <span class="float-left">
                                              Masa Kerja
                                            </span>
                                            <span class="float-right text-muted">
                                              <?php echo $masa_kerja;?> tahun
                                            </span>
                                          </p>
                                          <p class="clearfix">
                                            <span class="float-left">
                                              Phone
                                            </span>
                                            <span class="float-right text-muted">
                                              <?php echo$no_hp;?>
                                            </span>
                                          </p>
                                          <p class="clearfix">
                                            <span class="float-left">
                                              email
                                            </span>
                                            <span class="float-right text-muted">
                                              <?php echo $email;?>
                                            </span>
                                          </p>


                                        </div>
                                        <!-- <button class="btn btn-primary btn-block mb-2">Preview</button> -->
                                      </div>
                                      <div class="col-lg-8">
                                        <div >

                                            <a href="<?php echo base_url();?>profile/edit_profile"  class="btn btn-sm btn-outline-info ml-2" style="float:right">
                                              <i class="typcn typcn-edit"></i> Ubah Profile</a>
                                            <a href="<?php echo base_url();?>profile/edit_password" class="btn btn-sm  btn-outline-info" style="float:right">
                                              <i class="typcn typcn-lock-closed"></i>
                                              Ubah Password</a>

                                        </div>


                                        <br />
                                        <div class="profile-feed">

                                          <div class="title-tab">
                                             <h3>  <i class="typcn typcn-user-outline"></i> Data Diri</h3>
                                          </div>

                                           <table class="mytable">
                                              <tr>
                                                  <td width="250">Tempat tanggal lahir</td>
                                                  <td width="20">:</td>
                                                  <td class="fw-bold"> <?php echo $kota_lahir; ?>, <?php echo format_full($tgl_lahir); ?> </td>
                                              </tr>

                                              <tr>
                                                  <td width="250">Jenis Kelamin</td>
                                                  <td width="20">:</td>
                                                  <td class="fw-bold"> <?php echo $jns_kelamin; ?></td>
                                              </tr>



                                              <tr>
                                                  <td width="250">Alamat</td>
                                                  <td width="20">:</td>
                                                  <td class="fw-bold"> <?php echo $alamat; ?> </td>
                                              </tr>


                                              <tr>
                                                  <td width="250">Status Pernikahan</td>
                                                  <td width="20">:</td>
                                                  <td class="fw-bold"> <?php echo $status_kawin; ?> </td>
                                              </tr>
                                              <tr>
                                                  <td width="250">Pendidikan </td>
                                                  <td width="20">:</td>
                                                  <td class="fw-bold"><?= $pendidikan; ?> </td>
                                              </tr>

                                              <tr>
                                                  <td width="250">No KTP</td>
                                                  <td width="20">:</td>
                                                  <td class="fw-bold"> <?php echo $no_ktp; ?></td>
                                              </tr>
                                              <tr>
                                                  <td width="250">NPWP</td>
                                                  <td width="20">:</td>
                                                  <td class="fw-bold"> <?php echo $npwp; ?></td>
                                              </tr>
                                              <tr>
                                                  <td width="250">No Rekening</td>
                                                  <td width="20">:</td>
                                                  <td class="fw-bold"> <?php echo $no_rekening; ?></td>
                                              </tr>


                                          </table>


                                          <div class="title-tab mt-4">
                                             <h3>  <i class="typcn typcn-tags"></i> Data Penggajian</h3>
                                          </div>

                                           <table class="mytable">
                                              <tr>
                                                  <td width="250">Gaji Pokok</td>
                                                  <td width="20">:</td>
                                                  <td class="fw-bold">Rp. <?php echo rupiah($gaji_pokok); ?> </td>
                                              </tr>

                                              <tr>
                                                  <td>Pengali</td>
                                                  <td width="20">:</td>
                                                  <td class="fw-bold">x.  <?php echo $pengali; ?></td>
                                              </tr>


                                              <tr>
                                                  <td>Besaran Tunjangan Pokok</td>
                                                  <td width="20">:</td>
                                                  <td class="fw-bold"> Rp. <?php echo rupiah($gaji_pokok*$pengali); ?></td>
                                              </tr>
                                              <tr>
                                                  <td width="250">Potongan Pajak (PPh21)</td>
                                                  <td width="20">:</td>
                                                  <td class="fw-bold">Rp. <?php echo rupiah($pph21); ?> </td>
                                              </tr>

                                              <tr>
                                                  <td width="250">Potongan BPJS Kesehatan</td>
                                                  <td width="20">:</td>
                                                  <td class="fw-bold">Rp. <?php echo rupiah($bpjs); ?> </td>
                                              </tr>

                                              <tr>
                                                  <td width="250">Potongan BPJS Ketenagakerjaan</td>
                                                  <td width="20">:</td>
                                                  <td class="fw-bold">Rp. <?php echo rupiah($bpjs_tk); ?> </td>
                                              </tr>


                                            </table>






                                        </div><!--close- profile-feed-->
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>


                </div>
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                <footer class="footer">
                    <div class="d-sm-flex justify-content-center justify-content-sm-between">
                        <span class="text-center text-sm-left d-block d-sm-inline-block">Copyright © <a href="https://www.bootstrapdash.com/" target="_blank">bootstrapdash.com</a> 2020</span>
                        <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Free <a href="https://www.bootstrapdash.com/" target="_blank">Bootstrap dashboard </a>templates from Bootstrapdash.com</span>
                    </div>
                </footer>
                <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <?php $this->load->view('admin/layout/footer_js'); ?>
</body>

<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap4.min.js"></script>

     <script>
         $('#dataTable').dataTable();

         </script>

</html>
