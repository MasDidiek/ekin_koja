<!DOCTYPE html>
<html lang="en" dir="ltr" data-bs-theme="light" data-color-theme="Blue_Theme" data-layout="vertical">

<head>
<?php  $this->load->view('master/meta');?>
<style>


         .loading-image{
              background: rgba(255,255,255,0.8) ;
              width: 100%;
              height: 100%;
              position: absolute;
              z-index: 888;
              text-align: center;
              display: none;
            }


         </style>
</head>

<body>
  <!-- <div class="toast toast-onload align-items-center text-bg-primary border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-body hstack align-items-start gap-6">
      <i class="ti ti-alert-circle fs-6"></i>
      <div>
        <h5 class="text-white fs-3 mb-1">Welcome to Modernize</h5>
        <h6 class="text-white fs-2 mb-0">Easy to costomize the Template!!!</h6>
      </div>
      <button type="button" class="btn-close btn-close-white fs-2 m-0 ms-auto shadow-none" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div> -->
  <!-- Preloader -->

  <div id="main-wrapper">
    <!-- Sidebar Start -->
    <aside class="left-sidebar with-vertical">
      <div><!-- ---------------------------------- -->
      <!-- Start Vertical Layout Sidebar -->


      <?php $this->load->view('layout/section/sidebar');?>

    </aside>

    <!--  Sidebar End -->
    <div class="page-wrapper">
      <!--  Header Start -->
      <?php $this->load->view('layout/section/header');?>
      <!--  Header End -->


      <div class="body-wrapper">
        <div class="container-fluid">


              <div class="row">
                <div class="col-md-12 mb-4">

                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Raw Data Rekap Capaian</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="table-raw-rekap-capaian">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>ID</th>
                                            <th>Periode</th>
                                            <th>NIP</th>
                                            <th>Bobot Aktifitas</th>
                                            <th>Perilaku</th>
                                            <th>Serapan</th>
                                            <th>Total Capaian</th>
                                            <th>Aksi</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        if (!empty($rekap_capaian) && is_array($rekap_capaian)) {
                                            foreach ($rekap_capaian as $row) {
                                                if (is_object($row)) {
                                                    echo '<tr>';
                                                    echo '<td>' . $no++ . '</td>';
                                                    echo '<td>' . htmlspecialchars((string) $row->id) . '</td>';
                                                    echo '<td>' . htmlspecialchars((string) $row->periode) . '</td>';
                                                    echo '<td>' . htmlspecialchars((string) $row->nip) . '</td>';
                                                    echo '<td>' . htmlspecialchars((string) $row->bobot_aktifitas) . '</td>';
                                                    echo '<td>' . htmlspecialchars((string) $row->perilaku) . '</td>';
                                                    echo '<td>' . htmlspecialchars((string) $row->serapan) . '</td>';
                                                    echo '<td>' . htmlspecialchars((string) $row->total_capaian) . '</td>';
                                                    echo '<td><a href="' . base_url('kinerja/detail_capaian/' . $row->id) . '" class="btn btn-sm btn-primary">Detail</a></td>';
                                                    echo '</tr>';
                                                }
                                            }
                                        } else {
                                            echo '<tr><td colspan="10" class="text-center">Data tidak tersedia</td></tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                </div>
             </div>


      <script>
          function handleColorTheme(e) {
            $("html").attr("data-color-theme", e);
            $(e).prop("checked", !0);
          }
        </script>

        <?php $this->load->view('layout/section/theme-setting.php');?>

        <?php $this->load->view('master/request-cuti.php');?>

  </div>
  <div class="dark-transparent sidebartoggler"></div>
  <!-- Import Js Files -->

    <script src="<?php echo LIBS_JS_PATH;?>jquery/dist/jquery.min.js"></script>
    <script src="<?php echo NEW_JS_PATH;?>app.min.js"></script>
    <script src="../assets/js/app.init.js"></script>
    <script src="<?php echo LIBS_JS_PATH;?>bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo LIBS_JS_PATH;?>simplebar/dist/simplebar.min.js"></script>

    <script src="<?php echo NEW_JS_PATH;?>sidebarmenu.js"></script>
    <script src="<?php echo NEW_JS_PATH;?>theme.js"></script>
    <script src="<?php echo NEW_JS_PATH;?>init.js"></script>

    <script src="<?php echo NEW_JS_PATH;?>jquery.blockUI.js"></script>
    <script src="<?php echo NEW_JS_PATH;?>block-ui.js"></script>


    <script src="<?php echo NEW_JS_PATH;?>prettify.js"></script>
    <script src="<?php echo NEW_JS_PATH;?>jquery.js"></script>
    <script src="<?php echo NEW_JS_PATH;?>bootstrap-datepicker.js"></script>

    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap4.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>

</body>

<script>

    $("#change_periode").change(function(){
              var periode = $(this).val();
              var explod = periode.split("/");
              var bulan  = explod[0];
              var tahun = explod[1];
              $(".loading-image").show();

              // alert(tahun);
              // return false;

              $.ajax({

                          type:"POST",
                          dataType:"html",
                          url:"<?php echo base_url();?>dashboard/set_session_periode",
                          data:"bulan="+bulan+"&tahun="+tahun,
                          success:function(msg){
                            //return false;
                            window.location.reload();
                            //$("#modal-form").html(msg);
                            //console.log(msg);
                          }

                    });

            });

</script>


</html>
