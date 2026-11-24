<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
        <table class="table">
            <tr>
                <th>Tanggal Dari</th>
                <th>Tanggal Sampai</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php

                for ($i=0; $i < count($data_cuti); $i++) { 
                    $id_cuti = $data_cuti[$i]->id;
                   
                    $tgl_dari = $data_cuti[$i]->tgl_dari;
                    $tgl_sampai = $data_cuti[$i]->tgl_sampai;
                    $tgl_sampai = $data_cuti[$i]->tgl_sampai;

                    
                    $cek_pengganti = $data_cuti[$i]->cek_pengganti;
                    $check_kapuskel = $data_cuti[$i]->check_kapuskel;
                    $check_ktu = $data_cuti[$i]->check_ktu;
                    $check_kapuskec = $data_cuti[$i]->check_kapuskec;
                    $status = $data_cuti[$i]->status;
                    
                    
                    $Day_start = date('D', strtotime($tgl_dari));
                    $Day_end   = date('D', strtotime($tgl_sampai));
                    

                    if($cek_pengganti==0){
                        $status_cuti = '<span class="badge badge-pending">Menunggu Approve Pengganti</span>';
                    }else{
                        if($check_kapuskel==0){
                                $status_cuti = '<span class="badge badge-pending">Menunggu Approve Kapus Kel.</span>';
                        }else{

                            if($check_ktu==0){
                                $status_cuti = '<span class="badge badge-pending">Menunggu Approve KTU</span>';
                            }else{
                                if($check_kapuskec==0){
                                    $status_cuti = '<span class="badge bg-cyan">Menunggu Approve Kapus Kec.</span>';
                                }
                            }
                        }
                    }


                    if($status==0){
                        $flag_status = '<span class="badge bg-orange">Pending</span>&nbsp; '.$status_cuti ;
                    }else if($status==1){
                        $flag_status = '<span class="badge bg-cyan">Disetujui</span>';
                    }else if($status==2){
                        $flag_status = '<span class="badge bg-red">Tolak</span>';
                    }else{
                        $flag_status = '<span class="badge bg-red">Batal</span>';
                    }
                   
                    echo '  <tr>
                                <td> <strong> '.format_view($tgl_dari).'</strong> </td>
                                <td> <strong> '.format_view($tgl_sampai).'</strong> </td>
                                <td>'.$flag_status .' </td>
                                <td>
                                 <a href="'.base_url().'admin/presensi/send_data_cuti/'.$pin.'/'.$id_pegawai.'/'.$id_cuti.'" class="btn btn-sm btn-success">Kirim</a>
                                </td>
                            </tr>';
                }

            ?>
          

        </table>

</body>
</html>