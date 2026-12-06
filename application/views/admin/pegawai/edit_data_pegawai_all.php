<!DOCTYPE html>
<html lang="en" dir="ltr" data-bs-theme="<?= html_escape($this->session->userdata('theme') ?: 'light'); ?>" data-color-theme="Blue_Theme" data-layout="vertical">
<head>
    <?php $this->load->view('master/meta'); ?>
</head>
<body>
<div id="main-wrapper">
    <aside class="left-sidebar with-vertical">
        <div><?php $this->load->view('layout/section/sidebar'); ?></div>
    </aside>
    <div class="page-wrapper">
        <?php $this->load->view('layout/section/header'); ?>
        <div class="body-wrapper">
            <div class="container-fluid">
                <div class="card bg-info-subtle shadow-none mb-4">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Edit Data Pegawai</h4>
                        <a href="<?= base_url('admin/pegawai/data_pegawai/' . ($jenis ?: 'non_pns')); ?>" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </div>

                <?php if ($success = $this->session->flashdata('edit_pegawai_success')) : ?>
                    <div class="alert alert-success" role="alert"><?= html_escape($success); ?></div>
                <?php endif; ?>
                <?php if ($error = $this->session->flashdata('edit_pegawai_error')) : ?>
                    <div class="alert alert-danger" role="alert"><?= html_escape($error); ?></div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <form method="get" action="<?= base_url('admin/pegawai/edit_data_pegawai_all'); ?>" class="row g-2 align-items-end mb-4">
                            <div class="col-12 col-md-4">
                                <label for="jenis-pegawai" class="form-label">Jenis Pegawai</label>
                                <select id="jenis-pegawai" name="jenis" class="form-select" required>
                                    <option value="">Pilih jenis pegawai</option>
                                    <?php foreach ($jenis_pegawai as $value => $label) : ?>
                                        <option value="<?= html_escape($value); ?>" <?= $jenis === $value ? 'selected' : ''; ?>><?= html_escape($label); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary">Tampilkan</button>
                            </div>
                        </form>

                        <?php if ($jenis !== '') : ?>
                            <?php
                            $pilihan = [
                                'id_jabatan' => [],
                                'jns_jabatan' => ['fungsional' => 'Fungsional', 'pelaksana' => 'Pelaksana'],
                                'klaster' => ['1' => 'Klaster 1', '2' => 'Klaster 2', '3' => 'Klaster 3', '4' => 'Klaster 4', '5' => 'Klaster 5'],
                                'id_puskesmas' => [],
                            ];
                            foreach ($list_jabatan as $jabatan) {
                                $pilihan['id_jabatan'][(string) $jabatan->id] = $jabatan->nama;
                            }
                            foreach ($list_puskesmas as $puskesmas) {
                                $pilihan['id_puskesmas'][(string) $puskesmas->id_puskesmas] = $puskesmas->nama;
                            }
                            $labels = [
                                'id_jabatan' => 'Jabatan',
                                'jns_jabatan' => 'Jenis Jabatan',
                                'klaster' => 'Klaster',
                                'id_puskesmas' => 'Puskesmas',
                            ];
                            ?>
                            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
                                <div>
                                    <h5 class="mb-1"><?= html_escape($jenis_pegawai[$jenis]); ?> (<?= count($pegawai); ?> pegawai)</h5>
                                    <small class="text-muted">Hanya data yang diubah akan disimpan.</small>
                                </div>
                                <div>
                                    <label for="cari-pegawai" class="form-label">Cari nama atau NIP</label>
                                    <input type="search" id="cari-pegawai" class="form-control" placeholder="Cari pegawai">
                                </div>
                            </div>

                            <noscript><div class="alert alert-danger">Aktifkan JavaScript untuk menyimpan perubahan.</div></noscript>
                            <form id="form-edit-pegawai" method="post" action="<?= base_url('admin/pegawai/simpan_data_pegawai_all'); ?>">
                                   <button type="submit" class="btn btn-primary mt-3 float-end">Simpan Semua Perubahan</button>
                                   <div class="clearfix"></div>
                                  <input type="hidden" name="edit_pegawai_all_token" value="<?= html_escape($this->session->userdata('edit_pegawai_all_token')); ?>">
                                    <?php if ($this->config->item('csrf_protection')) : ?>
                                    <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()); ?>" value="<?= html_escape($this->security->get_csrf_hash()); ?>">
                                <?php endif; ?>
                                <input type="hidden" name="jenis" value="<?= html_escape($jenis); ?>">
                                <input type="hidden" name="perubahan" id="perubahan-pegawai">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                               
                                                <th>NIP</th>
                                                <th>Nama Pegawai</th>
                                                <?php foreach ($labels as $label) : ?>
                                                    <th><?= html_escape($label); ?></th>
                                                <?php endforeach; ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($pegawai as $index => $peg) : ?>
                                                <tr data-id="<?= html_escape($peg->id_pegawai); ?>" data-cari="<?= html_escape($peg->nama . ' ' . $peg->nip); ?>">
                                                    <td><?= $index + 1; ?></td>
                                                   
                                                    <td class="fs-2"><?= html_escape($peg->nip ?? ''); ?></td>
                                                    <td  class="fs-2"><?= html_escape($peg->nama); ?></td>
                                                    <?php foreach ($labels as $field => $label) :
                                                        $current = (string) ($peg->$field ?? '');
                                                        $id = 'pegawai-' . $peg->id_pegawai . '-' . $field;
                                                    ?>
                                                        <td>
                                                            <select id="<?= html_escape($id); ?>" class="form-select form-select-sm" data-field="<?= html_escape($field); ?>" data-original="<?= html_escape($current); ?>" aria-label="<?= html_escape($label . ' - ' . $peg->nama); ?>">
                                                                <option value="" <?= $current === '' ? 'selected' : ''; ?>>-- Pilih --</option>
                                                                <?php if ($current !== '' && !array_key_exists($current, $pilihan[$field])) : ?>
                                                                    <option value="<?= html_escape($current); ?>" selected>Nilai saat ini: <?= html_escape($current); ?></option>
                                                                <?php endif; ?>
                                                                <?php foreach ($pilihan[$field] as $value => $option) : ?>
                                                                    <option value="<?= html_escape((string) $value); ?>" <?= $current === (string) $value ? 'selected' : ''; ?>><?= html_escape($option); ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </td>
                                                    <?php endforeach; ?>
                                                </tr>
                                            <?php endforeach; ?>
                                            <?php if (!$pegawai) : ?>
                                                <tr><td colspan="8" class="text-center">Data pegawai tidak ditemukan.</td></tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php if ($pegawai) : ?>
                                    <button type="submit" class="btn btn-primary mt-3">Simpan Semua Perubahan</button>
                                <?php endif; ?>
                            </form>
                        <?php else : ?>
                            <p class="text-muted mb-0">Pilih jenis pegawai, lalu klik Tampilkan.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php $this->load->view('layout/section/theme-setting.php'); ?>
            <?php $this->load->view('master/request-cuti.php'); ?>
        </div>
        <div class="dark-transparent sidebartoggler"></div>
    </div>
</div>
<script src="<?= LIBS_JS_PATH; ?>jquery/dist/jquery.min.js"></script>
<script src="<?= NEW_JS_PATH; ?>app.min.js"></script>
<script src="<?= LIBS_JS_PATH; ?>bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= LIBS_JS_PATH; ?>simplebar/dist/simplebar.min.js"></script>
<script src="<?= NEW_JS_PATH; ?>sidebarmenu.js"></script>
<script src="<?= NEW_JS_PATH; ?>theme.js"></script>
<script src="<?= NEW_JS_PATH; ?>init.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var form = document.getElementById('form-edit-pegawai');
        if (!form) return;

        var rows = Array.from(form.querySelectorAll('tr[data-id]'));
        var saving = false;
        function getChanges() {
            return rows.reduce(function(changes, row) {
                var fields = {};
                row.querySelectorAll('select[data-field]').forEach(function(select) {
                    if (select.value !== select.dataset.original) {
                        fields[select.dataset.field] = { lama: select.dataset.original, baru: select.value };
                    }
                });
                if (Object.keys(fields).length) {
                    changes.push({ id: row.dataset.id, fields: fields });
                }
                return changes;
            }, []);
        }

        document.getElementById('cari-pegawai').addEventListener('input', function() {
            var keyword = this.value.toLocaleLowerCase();
            rows.forEach(function(row) {
                row.hidden = !row.dataset.cari.toLocaleLowerCase().includes(keyword);
            });
        });
        form.addEventListener('submit', function(event) {
            var changes = getChanges();
            if (!changes.length) {
                event.preventDefault();
                alert('Tidak ada perubahan untuk disimpan.');
                return;
            }
            if (changes.some(function(row) {
                return Object.keys(row.fields).some(function(field) { return row.fields[field].baru === ''; });
            })) {
                event.preventDefault();
                alert('Pilihan yang diubah tidak boleh kosong.');
                return;
            }
            document.getElementById('perubahan-pegawai').value = JSON.stringify(changes);
            saving = true;
            var button = form.querySelector('button[type="submit"]');
            button.disabled = true;
            button.textContent = 'Menyimpan...';
        });
        window.addEventListener('beforeunload', function(event) {
            if (!saving && getChanges().length) {
                event.preventDefault();
                event.returnValue = '';
            }
        });
    });
</script>
</body>
</html>
