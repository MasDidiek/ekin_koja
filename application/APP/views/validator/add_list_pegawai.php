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
                <strong class="card-title"> Add Pegawai to list</strong>
              </div>
              <div class="card-body">
                <form method="post" name="hapus" action="<?php echo base_url(); ?>validator/simpan_bawahan/<?php echo $id_validator; ?>">

                  <a href="<?php echo base_url(); ?>validator/list_bawahan/<?php echo $id_validator; ?>" class="btn btn-danger btn-sm "> Kembali</a>

                  <button type="submit" name="hapus" class="btn btn-success btn-sm" style="margin-left:5px;">Simpan</button>


                  <br><br>
                  <table class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th style="text-align:left">Nama</th>

                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      for ($i = 0; $i < count($data_pegawai); $i++) {
                        # code...
                        $id_pegawai   = $data_pegawai[$i]->id_pegawai;
                        $nama         = $data_pegawai[$i]->nama;
                        $nip       = $data_pegawai[$i]->nip;


                        echo '
                 <tr>
                    <td style="text-align:center">' . ($i + 1) . '</td>
                 
                    <td style="text-align:center">' . $nip . '</td>
                    <td><a href="' . base_url() . 'pegawai/detail/' . $id_pegawai . '">' . $nama . '</a> <input type="checkbox" name="check[]" value="' . $id_pegawai . '" style="float:right"> </td>
    
                    
                 </tr>	';
                      }
                      ?>

                    </tbody>
                  </table>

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