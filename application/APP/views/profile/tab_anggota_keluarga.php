Nama; menggunakan nama lengkap <br>
- Tgl lahir; format penulisan ( dd-mm-yyyy )<br><br>


<?php $id_pegawai = $data_pegawai[0]->id_pegawai; ?>

<table class="mytable table table-bordered">
    <tr>
        <th>Nama Keluarga</th>
        <th style="text-align: center;">L/P</th>
        <th style="text-align: center;">Tgl Lahir</th>
        <th align="center">Pendidikan</th>
        <th>Pekerjaan</th>
        <th style="text-align: center;">#</th>
    </tr>

    <tr>
        <th colspan="6">A. Orang Tua (<small style="font-weight: 100;">1. Ayah, 2 Ibu</small>)</th>
    </tr>


    <?php
    $getOrangTua = $this->Pegawai_model->getAnggotaKeluarga($id_pegawai, 1);

    // print_array($getOrangTua);


    $nama_ayah = '';
    $tgl_lahir_ayah = '';
    $pendidikan_ayah = '';
    $pekerjaan_ayah = '';
    $nama_ibu = '';
    $tgl_lahir_ibu = '';
    $pendidikan_ibu = '';
    $pekerjaan_ibu = '';


    if (!empty($getOrangTua)) {
        if (count($getOrangTua) == 1) {
            $nama_ayah = $getOrangTua[0]->nama;
            $tgl_lahir_ayah = $getOrangTua[0]->tgl_lahir;
            $pendidikan_ayah = $getOrangTua[0]->pendidikan;
            $pekerjaan_ayah = $getOrangTua[0]->pekerjaan;
        } else {
            $nama_ayah = $getOrangTua[0]->nama;
            $tgl_lahir_ayah = $getOrangTua[0]->tgl_lahir;
            $pendidikan_ayah = $getOrangTua[0]->pendidikan;
            $pekerjaan_ayah = $getOrangTua[0]->pekerjaan;

            $nama_ibu = $getOrangTua[1]->nama;
            $tgl_lahir_ibu = $getOrangTua[1]->tgl_lahir;
            $pendidikan_ibu = $getOrangTua[1]->pendidikan;
            $pekerjaan_ibu = $getOrangTua[1]->pekerjaan;
        }
    }

    //print_array($getOrangTua);
    ?>
    <tr>
        <td>1. <?php echo $nama_ayah; ?></td>
        <td align="center">L</td>
        <td align="center"><?php echo format_view($tgl_lahir_ayah); ?></td>
        <td><?php echo getPendidikan($pendidikan_ayah); ?></td>
        <td><?php echo $pekerjaan_ayah; ?></td>
        <td style="text-align: center;">
            <?php
            if ($nama_ayah == '') {
                echo ' <button type="button"  title="add new" class="btn-add" value="1" data-bs-toggle="modal" data-bs-target="#modal-large">
                                                                   <i class="fa fa-user-plus"></i>
                                                               </button>';
            } else {
                echo ' <button type="button" class="btn-edit"  title="edit data" value="' . $getOrangTua[0]->id . '" data-bs-toggle="modal" data-bs-target="#modal-large">
                                                                        <i class="fa fa-pencil"></i>
                                                                    </button>';
            }
            ?>
        </td>
    </tr>
    <tr>
        <td>2. <?php echo $nama_ibu; ?></td>
        <td align="center">P</td>
        <td align="center"><?php echo format_view($tgl_lahir_ibu); ?></td>
        <td><?php echo getPendidikan($pendidikan_ibu); ?></td>
        <td><?php echo $pekerjaan_ibu; ?></td>


        <td style="text-align: center;">
            <?php
            if ($nama_ibu == '') {
                echo ' <button type="button"  title="add new" class="btn-add" value="1" data-bs-toggle="modal" data-bs-target="#modal-large">
                                                                   <i class="fa fa-user-plus"></i>
                                                               </button>';
            } else {
                echo ' <button type="button" title="edit data" class="btn-edit" value="' . $getOrangTua[1]->id . '" data-bs-toggle="modal" data-bs-target="#modal-large">
                                                                        <i class="fa fa-pencil"></i>
                                                                    </button>';
            }
            ?>


        </td>
    </tr>

    <tr>
        <th colspan="6">B. Saudara Kandung</th>
    </tr>


    <?php
    $getSaudaraKandung = $this->Pegawai_model->getAnggotaKeluarga($id_pegawai, 2);

    // print_array($getSaudaraKandung);


    for ($i = 0; $i < count($getSaudaraKandung); $i++) {

        $id_saudara      = $getSaudaraKandung[$i]->id;
        $jns_kelamin      = $getSaudaraKandung[$i]->jns_kelamin;
        $nama_saudara      = $getSaudaraKandung[$i]->nama;
        $tgl_lahir_saudara  = $getSaudaraKandung[$i]->tgl_lahir;
        $pendidikan_saudara = $getSaudaraKandung[$i]->pendidikan;
        $pekerjaan_saudara = $getSaudaraKandung[$i]->pekerjaan;

        $no = $i + 1;

        echo '<tr>
                                                                        <td>' . $no . '. ' . $nama_saudara . ' </td>
                                                                        <td  align="center">' . $jns_kelamin . '</td>
                                                                        <td align="center">' . format_view($tgl_lahir_saudara) . '</td>
                                                                        <td>' . getPendidikan($pendidikan_saudara) . '</td>
                                                                        <td>' . $pekerjaan_saudara . '</td>
                                                                        <td style="text-align: center;">
                                                                        <button type="button" title="edit data" class="btn-edit" value="' . $id_saudara . '" data-bs-toggle="modal" data-bs-target="#modal-large">
                                                                                <i class="fa fa-pencil"></i>
                                                                            </button>
                                                                        </td>
                                                                    </tr>';
    }




    ?>

    <tr>
        <td>#</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td style="text-align: center;"><button type="button" class="btn-add" value="2" data-bs-toggle="modal" data-bs-target="#modal-large">
                <i class="fa fa-user-plus"></i>
            </button>
        </td>
    </tr>


    <tr>
        <th colspan="6">C. Pasangan (istri/suami)</th>
    </tr>

    <?php

    $pasangan = $this->Pegawai_model->getAnggotaKeluarga($id_pegawai, 3);

    if (!empty($pasangan)) {

        $id_pasangan = $pasangan[0]->id;
        $nama_pasangan = $pasangan[0]->nama;
        $tgl_lahir_pasangan = $pasangan[0]->tgl_lahir;
        $pendidikan_pasangan = $pasangan[0]->pendidikan;
        $pekerjaan_pasangan = $pasangan[0]->pekerjaan;
        $jns_kelamin = $pasangan[0]->jns_kelamin;

        echo '<tr>
                                                                <td>1. ' . $nama_pasangan . ' </td>
                                                                <td  align="center">' . $jns_kelamin . '</td>
                                                                <td align="center">' . format_view($tgl_lahir_pasangan) . '</td>
                                                                <td>' . getPendidikan($pendidikan_pasangan) . '</td>
                                                                <td>' . $pekerjaan_pasangan . '</td>
                                                                <td style="text-align: center;">
                                                                <button type="button" title="edit data" class="btn-edit" value="' . $id_pasangan . '" data-bs-toggle="modal" data-bs-target="#modal-large">
                                                                        <i class="fa fa-pencil"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>';
    } else {


        echo ' <tr>
                                                                        <td>1</td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td style="text-align: center;"><button type="button" class="btn-add" value="3" data-bs-toggle="modal" data-bs-target="#modal-large">
                                                                                <i class="fa fa-user-plus"></i>
                                                                            </button>
                                                                        </td>
                                                                    </tr>';
    }

    ?>

    <tr>
        <th colspan="6">D. Anak Kandung</th>
    </tr>


    <?php
    $getAnak = $this->Pegawai_model->getAnggotaKeluarga($id_pegawai, 4);

    // print_array($getSaudaraKandung);


    for ($i = 0; $i < count($getAnak); $i++) {

        $id_anak      = $getAnak[$i]->id;
        $jns_kelamin      = $getAnak[$i]->jns_kelamin;
        $nama_anak      = $getAnak[$i]->nama;
        $tgl_lahir_anak  = $getAnak[$i]->tgl_lahir;
        $pendidikan_anak = $getAnak[$i]->pendidikan;
        $pekerjaan_anak = $getAnak[$i]->pekerjaan;

        $no = $i + 1;

        echo '<tr>
                                                                        <td>' . $no . '. ' . $nama_anak . ' </td>
                                                                        <td  align="center">' . $jns_kelamin . '</td>
                                                                        <td align="center">' . format_view($tgl_lahir_anak) . '</td>
                                                                        <td>' . getPendidikan($pendidikan_anak) . '</td>
                                                                        <td>' . $pekerjaan_anak . '</td>
                                                                        <td style="text-align: center;">
                                                                        <button type="button" title="edit data" class="btn-edit" value="' . $id_anak . '" data-bs-toggle="modal" data-bs-target="#modal-large">
                                                                                <i class="fa fa-pencil"></i>
                                                                            </button>
                                                                        </td>
                                                                    </tr>';
    }




    ?>


    <tr>
        <td>#</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td style="text-align: center;"><button type="button" class="btn-add" value="4" data-bs-toggle="modal" data-bs-target="#modal-large">
                <i class="fa fa-user-plus"></i>
            </button>
        </td>
    </tr>


</table>