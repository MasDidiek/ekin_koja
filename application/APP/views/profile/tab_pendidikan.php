<h3>Pendidikan Formal</h3>
<?php $id_pegawai = $this->session->userdata('id_user'); ?>
<table class="mytable table table-bordered">
    <tr>
        <th rowspan="2" valign="middle" style="text-align: center;">Jenjang</th>
        <th colspan="2" style="text-align: center;">Tahun</th>
        <th rowspan="2" valign="middle" style="text-align: center;">Nama institusi, Kota</th>
        <th rowspan="2" valign="middle" style="text-align: center;">Nilai Akhir</th>
        <th rowspan="2" valign="middle" style="text-align: center;">Ijazah</th>
        <th rowspan="2" valign="middle" style="text-align: center;">#</th>
    </tr>
    <tr>
        <th style="text-align: center;">Mulai</th>
        <th style="text-align: center;">Akhir</th>
    </tr>

    <?php
    $list_jenjang = array('', 'SD', 'SMP', 'SMA/SMK', 'D3', 'S1', 'S2/S3');

    for ($i = 1; $i < count($list_jenjang); $i++) {
        $jenjang = $i;
        $dataPendidikan = $this->Pegawai_model->getPendidikanPegawai($id_pegawai, $jenjang);

        echo '
        <tr>
            <td>' . $list_jenjang[$i] . '</td>
            <td style="text-align: center;">' . $dataPendidikan['tahun_mulai'] . '</td>
            <td style="text-align: center;">' . $dataPendidikan['tahun_akhir'] . '</td>
            <td>' . $dataPendidikan['institusi'] . '</td>
            <td style="text-align: center;">' . $dataPendidikan['nilai_akhir'] . '</td>
            <td style="text-align: center;">' . $dataPendidikan['ijazah'] . '</td>';

        if ($dataPendidikan['id'] == 0) {
            echo '  <td style="text-align: center;">
            <button type="button" class="btn-add-pendidikan" value="' . $i . '" data-bs-toggle="modal" data-bs-target="#modal-large">
                <i class="fa fa-plus"></i>
            </button>
            </td>';
        } else {
            echo '  <td style="text-align: center;">
                <button type="button" class="btn-edit-pendidikan" value="' . $i . '" data-bs-toggle="modal" data-bs-target="#modal-large">
                    <i class="fa fa-pencil"></i>
                </button>
                </td>';
        }


        echo '</tr>';
    }
    ?>



</table>