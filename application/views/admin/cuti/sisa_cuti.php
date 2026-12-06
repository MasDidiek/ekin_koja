<!DOCTYPE html>
<?php $theme = $this->session->userdata('theme'); ?>
<html lang="en" dir="ltr" data-bs-theme="<?php echo $theme; ?>" data-color-theme="Blue_Theme" data-layout="vertical">

<head>
    <?php $this->load->view('master/meta'); ?>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap5.min.css">

</head>

<body>

    <!-- Preloader -->

    <div id="main-wrapper">
        <!-- Sidebar Start -->
        <aside class="left-sidebar with-vertical">
            <div><!-- ---------------------------------- -->
                <!-- Start Vertical Layout Sidebar -->

                <?php $this->load->view('layout/section/sidebar'); ?>


        </aside>

        <!--  Sidebar End -->
        <div class="page-wrapper">
            <!--  Header Start -->
            <?php $this->load->view('layout/section/header'); ?>
            <!--  Header End -->


            <div class="body-wrapper">
                <div class="container-fluid">
                    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
                        <div class="card-body px-4 py-3">
                            <div class="row align-items-center">
                                <div class="col-9">
                                    <h4 class="fw-semibold mb-8">Cuti Pegawai</h4>
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item">
                                                <a class="text-muted text-decoration-none" href="../main/index.html">Home</a>
                                            </li>

                                            <li> &nbsp; / &nbsp; </li>

                                            <li class="breadcrumb-acive">Sisa Cuti Pegawai</li>
                                        </ol>
                                    </nav>
                                </div>
                                <div class="col-3">
                                    <div class="text-center mb-n5">

                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                    <?php


                    $jns_pegawai = $this->uri->segment(4);
                    $usergroup = $this->session->userdata('usergroup');
                    $id_pj_sess = $this->session->userdata('id_pj');


                    $message = $this->session->flashdata('message');
                    $link = base_url() . 'admin/penilaian_kinerja/';


                    $listBulan = array_bulan();


                    ?>

                    <div class="card">
                        <div class="card-body">
                            <?php if ($hakCutiSuccess = $this->session->flashdata('hak_cuti_success')) : ?>
                                <div class="alert alert-success" role="alert"><?= html_escape($hakCutiSuccess); ?></div>
                            <?php endif; ?>
                            <?php if ($hakCutiError = $this->session->flashdata('hak_cuti_error')) : ?>
                                <div class="alert alert-danger" role="alert"><?= html_escape($hakCutiError); ?></div>
                            <?php endif; ?>
                            <div class="row">

                                <h5>Sisa Cuti Pegawai</h5>
                                <div class="table-responsive mt-3">
                                    <?php $this->load->view('admin/cuti/filter_sisa_cuti', ['tahun' => $tahun, 'jenisCuti' => $jenisCuti]); ?>

                                    <?php if (in_array((string) $usergroup, ['0', '1', '2'], true)) : ?>
                                        <button type="button" class="flat-btn btn-info px-3 py-2 fs-3 ms-4" data-bs-toggle="modal" data-bs-target="#modal-hak-cuti">+ Hak Cuti</button>
                                    <?php endif; ?>

                                    <div class="clearfix"></div> <br>


                                    <table class="table table-sm mb-0 table-bordered" id="table-sisa-cuti">
                                        <thead>
                                            <tr>
                                                <th class="text-center">No</th>
                                                <th>Nama</th>
                                                <th>Jabatan</th>
                                                <th class="text-center bg-warning-lighten">Hak Cuti</th>
                                                <th class="text-center bg-warning-lighten">Terpakai</th>
                                                <th class="text-center bg-warning-lighten">Dalam Proses</th>
                                                <th class="text-center bg-warning-lighten">Sisa Cuti</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <?php $no = 1;
                                            foreach ($list as $row) :
                                                $sisa_cuti = (int) $row->hak_total - (int) $row->hak_terpakai - (int) $row->hak_reserved; ?>
                                                <tr>
                                                    <td class="text-center"><?= $no++; ?></td>
                                                    <td><?= html_escape($row->nama); ?></td>
                                                    <td><?= html_escape($row->nama_jabatan ?? ''); ?></td>
                                                    <td class="text-center text-primary"><?= $row->hak_total; ?></td>
                                                    <td class="text-center <?php echo ($row->hak_terpakai > 0) ? 'text-dark fw-bold' : 'text-muted'; ?>"><?= $row->hak_terpakai; ?></td>
                                                    <td class="text-center"><?= $row->hak_reserved; ?></td>
                                                    <td class="text-center  <?php echo ($sisa_cuti > 0) ? 'text-success fw-bold' : 'text-muted'; ?>"><?= $sisa_cuti; ?></td>


                                                    <td class="text-center">
                                                        <?php if (in_array((string) $usergroup, ['0', '1', '2'], true)) : ?>
                                                            <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modal-edit-sisa-cuti"
                                                                data-id="<?= html_escape($row->id_pegawai); ?>"
                                                                data-nama="<?= html_escape($row->nama); ?>"
                                                                data-ada="<?= $row->tahun !== null ? '1' : '0'; ?>"
                                                                data-hak="<?= (int) $row->hak_total; ?>"
                                                                data-terpakai="<?= (int) $row->hak_terpakai; ?>"
                                                                data-proses="<?= (int) $row->hak_reserved; ?>">
                                                                Edit Sisa Cuti <?= $tahun; ?>
                                                            </button>
                                                        <?php endif; ?>

                                                        <a href="<?= base_url('admin/cuti/info_detail/' . $row->id_pegawai); ?>" class="btn btn-sm btn-info mt-1">
                                                            Detail
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>

                                        </tbody>
                                    </table>
                                </div>
                            </div>


                            <?php if (in_array((string) $usergroup, ['0', '1', '2'], true)) : ?>
                            <div class="modal modal-blur fade" id="modal-hak-cuti" tabindex="-1" aria-labelledby="modal-hak-cuti-title" aria-hidden="true">
                                <div class="modal-dialog modal-sm">
                                    <div class="modal-content">
                                        <form action="<?= base_url('admin/cuti/simpanHakCutiBaru'); ?>" method="post">
                                            <input type="hidden" name="hak_cuti_token" value="<?= html_escape($this->session->userdata('hak_cuti_token')); ?>">
                                            <?php if ($this->config->item('csrf_protection')) : ?>
                                                <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
                                            <?php endif; ?>
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modal-hak-cuti-title">Input Hak Cuti Baru</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="tahun-hak-cuti" class="form-label">Tahun</label>
                                                    <select name="tahun" id="tahun-hak-cuti" class="form-select" required>
                                                        <?php for ($th = 2025; $th <= (int) date('Y') + 1; $th++) : ?>
                                                            <option value="<?= $th; ?>" <?= ((int) $tahun === $th) ? 'selected' : ''; ?>><?= $th; ?></option>
                                                        <?php endfor; ?>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="jenis-hak-cuti" class="form-label">Jenis Cuti</label>
                                                    <select name="jenis_cuti" id="jenis-hak-cuti" class="form-select" required>
                                                        <option value="">Pilih jenis cuti</option>
                                                        <option value="tahunan">Cuti Tahunan</option>
                                                        <option value="bersama">Cuti Bersama</option>
                                                    </select>
                                                </div>
                                                <small class="text-muted">Untuk semua pegawai non-PNS. Hak yang sudah ada tidak diubah. Tahunan: 12 hari; bersama: 0 hari.</small>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary ms-auto">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if (in_array((string) $usergroup, ['0', '1', '2'], true)) : ?>
                            <div class="modal modal-blur fade" id="modal-edit-sisa-cuti" tabindex="-1" aria-labelledby="modal-edit-sisa-cuti-title" aria-hidden="true">
                                <div class="modal-dialog modal-sm" role="document">
                                    <div class="modal-content">
                                        <form action="<?= base_url('admin/cuti/simpanSisaCuti'); ?>" method="post">
                                            <input type="hidden" name="hak_cuti_token" value="<?= html_escape($this->session->userdata('hak_cuti_token')); ?>">
                                            <?php if ($this->config->item('csrf_protection')) : ?>
                                                <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
                                            <?php endif; ?>
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modal-edit-sisa-cuti-title">Edit Sisa Cuti <?= $tahun; ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="tahun" value="<?= $tahun; ?>">
                                                <input type="hidden" name="id_pegawai" id="edit-id-pegawai">
                                                <input type="hidden" name="ada_sebelumnya" id="edit-ada-sebelumnya">
                                                <input type="hidden" name="sebelumnya_hak_total" id="edit-sebelumnya-hak">
                                                <input type="hidden" name="sebelumnya_hak_terpakai" id="edit-sebelumnya-terpakai">
                                                <input type="hidden" name="sebelumnya_hak_reserved" id="edit-sebelumnya-proses">

                                                <div class="mb-2">
                                                    <label for="edit-nama-pegawai">Nama Pegawai</label>
                                                    <input type="text" id="edit-nama-pegawai" class="form-control" readonly>
                                                </div>
                                                <div class="mb-2">
                                                    <label for="edit-hak-cuti">Hak Cuti</label>
                                                    <input type="number" name="hak_total" id="edit-hak-cuti" class="form-control" min="0" max="2147483647" step="1" required>
                                                </div>
                                                <div class="mb-2">
                                                    <label for="edit-cuti-terpakai">Cuti Terpakai</label>
                                                    <input type="number" name="hak_terpakai" id="edit-cuti-terpakai" class="form-control" min="0" max="2147483647" step="1" required>
                                                </div>
                                                <div class="mb-2">
                                                    <label for="edit-cuti-proses">Cuti Dalam Proses</label>
                                                    <input type="number" name="hak_reserved" id="edit-cuti-proses" class="form-control" min="0" max="2147483647" step="1" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary ms-auto">Simpan</button>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>



                        </div>
                        <script>
                            function handleColorTheme(e) {
                                $("html").attr("data-color-theme", e);
                                $(e).prop("checked", !0);
                            }
                        </script>

                        <?php $this->load->view('layout/section/theme-setting.php'); ?>

                        <?php $this->load->view('master/request-cuti.php'); ?>

                    </div>
                    <div class="dark-transparent sidebartoggler"></div>
                    <!-- Import Js Files -->

                    <script src="<?php echo LIBS_JS_PATH; ?>jquery/dist/jquery.min.js"></script>
                    <script src="<?php echo NEW_JS_PATH; ?>app.min.js"></script>
                    <script src="../assets/js/app.init.js"></script>
                    <script src="<?php echo LIBS_JS_PATH; ?>bootstrap/dist/js/bootstrap.bundle.min.js"></script>
                    <script src="<?php echo LIBS_JS_PATH; ?>simplebar/dist/simplebar.min.js"></script>

                    <script src="<?php echo NEW_JS_PATH; ?>sidebarmenu.js"></script>
                    <script src="<?php echo NEW_JS_PATH; ?>theme.js"></script>
                    <script src="<?php echo NEW_JS_PATH; ?>init.js"></script>

                    <script src="<?php echo NEW_JS_PATH; ?>jquery.blockUI.js"></script>
                    <script src="<?php echo NEW_JS_PATH; ?>block-ui.js"></script>


                    <script src="<?php echo NEW_JS_PATH; ?>prettify.js"></script>
                    <script src="<?php echo NEW_JS_PATH; ?>bootstrap-datepicker.js"></script>

                    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
                    <script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap5.min.js"></script>

                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            var modal = document.getElementById('modal-edit-sisa-cuti');
                            if (modal) {
                                modal.addEventListener('show.bs.modal', function(event) {
                                    var data = event.relatedTarget.dataset;
                                    document.getElementById('edit-id-pegawai').value = data.id;
                                    document.getElementById('edit-nama-pegawai').value = data.nama;
                                    document.getElementById('edit-ada-sebelumnya').value = data.ada;
                                    document.getElementById('edit-hak-cuti').value = data.hak;
                                    document.getElementById('edit-cuti-terpakai').value = data.terpakai;
                                    document.getElementById('edit-cuti-proses').value = data.proses;
                                    document.getElementById('edit-sebelumnya-hak').value = data.hak;
                                    document.getElementById('edit-sebelumnya-terpakai').value = data.terpakai;
                                    document.getElementById('edit-sebelumnya-proses').value = data.proses;
                                });
                            }
                            $('#table-sisa-cuti').DataTable({
                                order: [],
                                columnDefs: [{ orderable: false, targets: -1 }]
                            });
                        });
                    </script>

</body>



</html>