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
      <div class="animated fadeIn">
        <div class="row">

          <div class="col-lg-12">
            <div class="card">
              <div class="card-header">
                <strong class="card-title">Cuti Pegawai</strong>
              </div>
              <div class="card-body">

                <?php echo $this->session->flashdata('info_status'); ?>
                <table id="bootstrap-data-table" class="table table-sm table-bordered">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Nama</th>
                      <th>Jabatan</th>
                      <th>Sisa Cuti</th>
                      <th>Cuti Tahunan</th>
                      <th>Cuti Alasan Penting</th>
                      <th>Cuti Bersama</th>
                      <th>Total</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php


                    for ($i = 0; $i < count($data_pegawai); $i++) {

                      $id_pegawai = $data_pegawai[$i]->id_pegawai;
                      $nama     = $data_pegawai[$i]->nama;
                      $nip     = $data_pegawai[$i]->nip;
                      $jabatan     = $data_pegawai[$i]->jabatan;

                      $newName   = upperCase($nama);

                      $cuti = $this->master_model->getMasterCutiPegawai($id_pegawai);
                      if (!empty($cuti)) {
                        $sisa_cuti = $cuti[0]->sisa_cuti;
                        $cuti_tah = $cuti[0]->cuti_tahunan;
                        $cuti_bersama = $cuti[0]->cuti_bersama;
                        $cap = $cuti[0]->cap;
                        $total = $cuti[0]->total;
                      } else {

                        $sisa_cuti = '-';
                        $cuti_tah = '-';
                        $cuti_bersama = '-';
                        $cap = '-';
                        $total = '-';
                      }


                      echo '<tr>
                  <form method="post" name="edit_cuti" action="' . base_url() . 'cuti/edit_proses_data_cuti/' . $id_pegawai . '">
                      <input type="hidden" name="id_pegawai[]" value="' . $id_pegawai . '">
                      <td  align="center">' . ($i + 1) . '</td>
                      <td style="text-align:left"><a href="' . base_url() . 'cuti/detail_cuti_pegawai/' . $id_pegawai . '" class="text-blue" id="' . $id_pegawai . '">' . $newName . '</a></td>
                      <td style="text-align:left">' . $jabatan . '</td>
                      <td align="center"><input type="text" name="sisa_cuti" value="' . $sisa_cuti . '" style="width:50px"></td>
                      <td align="center"><input type="text" name="cuti_tahunan" value="' . $cuti_tah . '"  style="width:50px"></td>
                      <td align="center">' . $cap . '</td>
                      <td align="center">' . $cuti_bersama . '</td>
                      <td align="center">' . $total . '</td>
                      <td align="center">
                        <button type="submit"  class="btn btn-info btn-sm"> Simpan</button>
                      </td>
                      </form>
                  </tr> ';
                    }


                    ?>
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
  <script src="<?php echo base_url(); ?>new_assets/js/lib/data-table/dataTables.buttons.min.js"></script>
  <script src="<?php echo base_url(); ?>new_assets/js/lib/data-table/buttons.bootstrap.min.js"></script>
  <script src="<?php echo base_url(); ?>new_assets/js/lib/data-table/jszip.min.js"></script>
  <script src="<?php echo base_url(); ?>new_assets/js/lib/data-table/vfs_fonts.js"></script>
  <script src="<?php echo base_url(); ?>new_assets/js/lib/data-table/buttons.html5.min.js"></script>
  <script src="<?php echo base_url(); ?>new_assets/js/lib/data-table/buttons.print.min.js"></script>
  <script src="<?php echo base_url(); ?>new_assets/js/lib/data-table/buttons.colVis.min.js"></script>
  <script src="<?php echo base_url(); ?>new_assets/js/init/datatables-init.js"></script>


  <script type="text/javascript">
    $(document).ready(function() {
      $('#bootstrap-data-table-export').DataTable({

        "pageLength": 50
      });
    });
  </script>


</body>

</html>