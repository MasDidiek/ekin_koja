<table class="table">
    <thead>
        <tr>
            <th>No</th>
            <th>TMT</th>
            <th>NIK</th>
            <th>Nama</th>
            <th>Puskesmas</th>
            <th>Validator</th>
            <th>Gaji Pokok</th>
            <th>Pengali</th>
            <th>Besaran TKD</th>
            <th>Besaran PPh21</th>
            <th>BPJS </th>
            <th>BPJS TK</th>

        </tr>
    </thead>
    <tbody class="list">
        <?php

        //print_array($data_pegawai);
        for ($i = 0; $i < count($data_pegawai); $i++) {
            # code...
            $id_pegawai   = $data_pegawai[$i]->id_pegawai;
            $nama         = $data_pegawai[$i]->nama;
            $nip       = $data_pegawai[$i]->nip;
            $jabatan     = $data_pegawai[$i]->jabatan;
            $puskesmas     = $data_pegawai[$i]->puskesmas;
            $tgl_masuk      = $data_pegawai[$i]->tgl_masuk;
            $id_validator   = $data_pegawai[$i]->id_validator;
            $img_pegawai  = $data_pegawai[$i]->photo;
            $status_kerja     = $data_pegawai[$i]->status_kerja;
            $validator = $this->Ekin_model->getNameValidator($id_validator);
            $shift         = $data_pegawai[$i]->shift;
            $gaji_pokok   = $data_pegawai[$i]->gaji_pokok;
            $pengali   = $data_pegawai[$i]->pengali;
            $pph21   = $data_pegawai[$i]->pph21;

            $bpjs   = $data_pegawai[$i]->bpjs;
            $bpjs_tk   = $data_pegawai[$i]->bpjs_tk;



            $tkd_pokok = $gaji_pokok * $pengali;
            if ($img_pegawai <> '') {
                $photo_profile = '<img src="' . base_url() . 'uploads/photo/' . $img_pegawai . '" width="50">';
            } else {
                $photo_profile = '<img src="' . base_url() . 'uploads/photo/dummy.jpg" width="50">';
            }


            if ($status_kerja == 1) {
                $status   = '<span class="badge badge-success">aktif</span>'; //total capaian
                $btnChange = '<a href="' . base_url() . 'pegawai/change_status/3/' . $id_pegawai . '">Change Status</a>';
            } else if ($status_kerja == 2) {
                $status   = '<span class="badge badge-danger">non aktif</span>'; //pegawai yang tidak aktif/keluar
                $btnChange = '';
            } else {
                $status   = '<span class="badge badge-warning">cuti hamil</span>'; //pegawai yang hamil dapet 50%
                $btnChange = '<a href="' . base_url() . 'pegawai/change_status/1/' . $id_pegawai . '">Change Status</a>';
            }

            if ($shift == 0) {
                $checkOn = '<i class="fa fa-times " style="font-size:14px; color:#CCC"></i';
            } else {
                $checkOn = '<i class="fa fa-check"  style="font-size:14px; color:#069"></i>';
            }



            echo '
                                <tr>
                                    <td style="text-align:center">' . ($i + 1) . '</td>
                                    <td class="sort-tmt">' . format_semi($tgl_masuk) . '</td>
                                    <td class="sort-nik">` ' . $nip . '</td>
                                  
                                    <td class="sort-name"> ' . $nama . '
                                    </td>
                                    <td>' . $puskesmas . '</td>
                                    <td>' . $validator . '</td>
                                    <td>' . rupiah($gaji_pokok) . '</td>
                                    <td>' . $pengali . '</td>
                                    <td>' . rupiah($tkd_pokok) . '</td>
                                    <td>' . rupiah($pph21) . '</td>
                                    <td>' . rupiah($bpjs) . '</td>
                                    <td>' . rupiah($bpjs_tk) . '</td>
                                   
                                            
                                </tr>

                                ';
        }
        ?>

    </tbody>
</table>