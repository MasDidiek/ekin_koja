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


    <?php

    $url_nama   = $this->uri->segment(4);
    $usergroup = $this->session->userdata('usergroup');
    $id_validator = $this->uri->segment(3);

    ?>
    <div class="content">
      <div class="animated fadeIn">
        <div class="row">

          <div class="col-lg-12">
            <div class="card">
              <div class="card-header">
                <strong class="card-title"> Add New Validator</strong>
              </div>
              <div class="card-body">
                <form method="post" name="add_validator" action="<?php echo EKIN; ?>validator/insert_validator">
                  <div class="form-group">
                    <label for="exampleInputUsername1">Nama Pegawai</label>
                    <select name="id_pegawai" class="form-control ">

                      <?php

                      for ($c = 0; $c < count($data_pegawai); $c++) {
                        $id_pegawai = $data_pegawai[$c]->id_pegawai;

                        echo ' <option value="' . $id_pegawai . '">' . $data_pegawai[$c]->nama . ' / ' . $data_pegawai[$c]->nip . '</option>';
                      }
                      ?>
                    </select>
                  </div>

                  <div class="form-group">
                    <label for="exampleInputUsername1">Userlevel </label>
                    <select name="level" class="form-control ">
                      <?php

                      for ($i = 0; $i < count($data_usergroup); $i++) {
                        $usergroup_id = $data_usergroup[$i]->usergroup_id;
                        $usergroup_name = $data_usergroup[$i]->usergroup_name;

                        echo ' <option value="' . $usergroup_id . '">' . $usergroup_name . '</option>';
                      }
                      ?>
                    </select>
                  </div>

                  <div class="form-group">
                    <label for="exampleInputUsername1">Puskesmas</label>
                    <select name="id_puskesmas" class="form-control ">


                      <?php

                      for ($c = 0; $c < count($mst_puskesmas); $c++) {
                        $idpuskes = $mst_puskesmas[$c]->id_puskesmas;
                        $selectd1 = ($idpuskes == $id_puskesmas ? 'selected="selected"' : ""); // returns true
                        echo ' <option value="' . $idpuskes . '" ' . $selectd1 . '>' . $mst_puskesmas[$c]->nama . '</option>';
                      }
                      ?>
                    </select>
                  </div>

                  <div class="form-group">
                    <label for="exampleInputUsername1">Rumpun Kerja</label>
                    <select name="rumpun" class="form-control">
                      <option value="1" selected>Admen</option>
                      <option value="2">UKP</option>
                      <option value="3">UKM</option>
                    </select>
                  </div>



                  <div class="form-group">
                    <label for="exampleInputUsername1">Keterangan</label>
                    <input type="text" name="ket" class="form-control">
                  </div>




                  <p>&nbsp;</p>
                  <button type="submit" name="submit" class="btn btn-success">Simpan</button>
                  <a href="<?php echo EKIN; ?>Master/pegawai" class="btn btn-danger">Batal</a>

                </form>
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