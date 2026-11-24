<!doctype html>
<html class="no-js" lang="">
<!--<![endif]-->
<?php $this->load->view('master2/meta'); ?>
<style>
  .form-control {
    padding: 5px;
    border: 1px solid #CCC;
    display: inline-block;
    width: 200px;
  }

  td a {
    color: dodgerblue;
  }
</style>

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
                <h1> Validator</h1>
              </div>
            </div>
          </div>
          <div class="col-sm-8">
            <div class="page-header float-right">
              <div class="page-title">
                <ol class="breadcrumb text-right">
                  <li><a href="#">Dashboard</a></li>
                  <li class="active"> Validator</li>
                </ol>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="animated fadeIn">
        <div class="row">

          <div class="col-lg-12">
            <div class="card">
              <div class="card-header">
                <strong class="card-title"> Validator</strong>
              </div>
              <div class="card-body">


                <a href="<?php echo base_url(); ?>validator/add_validator" class="btn btn-primary float-right btn-icon-text"><i class="fa fa-plus "></i> Tambah Validator</a>
                <br><br>

                <table id="bootstrap-data-table-export" class="table table-striped">
                  <thead>
                    <tr height="50">
                      <th style="text-align:center">#</th>
                      <th>Puskesmas</th>
                      <th>NIP</th>
                      <th>Nama</th>
                      <th>Rumpun</th>
                      <th>Level</th>

                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php

                    for ($a = 0; $a < count($datalist); $a++) {
                      # code...
                      $id      = $datalist[$a]->id;
                      $id_pegawai      = $datalist[$a]->id_pegawai;
                      $rumpun      = $datalist[$a]->rumpun;

                      $level      = $datalist[$a]->level;
                      $id_puskesmas      = $datalist[$a]->id_puskesmas;

                      $getData = $this->Ekin_model->select_in("mst_pegawai", "nama, nip", "WHERE id_pegawai=$id_pegawai");
                      $nama    = $getData[0]->nama;

                      if ($rumpun == 1) {
                        $nama_rumpun = 'Admen';
                      } elseif ($rumpun == 2) {
                        $nama_rumpun = 'UKP';
                      } else {
                        $nama_rumpun = 'UKM';
                      }


                      if ($level == 1) {
                        $nama_level = 'Kepala Puskesmas Kecamatan';
                      } elseif ($level == 2) {
                        $nama_level = 'Kepala Tata Usaha';
                      } elseif ($level == 3) {
                        $nama_level = 'KAPUS Kel  / Kepala Program (UKM/UKP)';
                      } else {
                        $nama_level = 'KAPUS Kel / Kepala Program (UKM/UKP) Non PNS';
                      }


                      $nama_puskes = $this->master_model->getNamaPuskesmas($id_puskesmas);



                    ?>

                      <tr>
                        <td style="text-align:center"><?php echo ($a + 1); ?></td>
                        <td> <?php echo $nama_puskes; ?></td>
                        <td> <?php echo $getData[0]->nip; ?></td>
                        <td><a href="<?php echo EKIN; ?>validator/list_bawahan/<?php echo $id_pegawai . '/' . url_title($nama); ?>"> <?php echo $nama; ?></a></td>
                        <td> <?php echo $nama_rumpun; ?></td>
                        <td style="text-align:left">
                          <?php echo '<strong> &nbsp; Level ' . $level . '</strong> &nbsp; &nbsp; - &nbsp; &nbsp; ' . $nama_level; ?>


                        </td>


                        <td style="text-align:center">
                          <a href="<?php echo EKIN; ?>validator/edit_validator/<?php echo $id_pegawai; ?>" class="badge badge-success" style="color:#FFF">Edit</a>
                          <a href="<?php echo EKIN; ?>validator/delete_validator/<?php echo $id_pegawai; ?>" class="badge badge-danger" style="color:#FFF" onClick="return confirm('apakah anda ingin menghapus validatator ini?');">Hapus</a>
                        </td>

                      </tr>

                    <?php } ?>

                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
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
  <script src="<?php echo base_url(); ?>new_assets/js/main.js"></script>


  <script src="<?php echo base_url(); ?>new_assets/js/lib/data-table/datatables.min.js"></script>
  <script src="<?php echo base_url(); ?>new_assets/js/lib/data-table/dataTables.bootstrap.min.js"></script>

  <script src="<?php echo base_url(); ?>new_assets/js/init/datatables-init.js"></script>




</body>

</html>