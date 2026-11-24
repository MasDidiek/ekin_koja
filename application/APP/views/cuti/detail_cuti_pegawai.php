<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
                    <?php
                    

                            $jns_pegawai = $detail_pegawai_cuti[0]->jns_pegawai;
                            $id_cuti =$data_cuti[0]->id;
                            $tgl =$data_cuti[0]->tgl;
                            $tgl_dari =$data_cuti[0]->tgl_dari;
                            $tgl_sampai =$data_cuti[0]->tgl_sampai;
                            $id_pegganti =$data_cuti[0]->id_pengganti;
                            $status =$data_cuti[0]->status;
                            $hari_cuti =$data_cuti[0]->hari_cuti;

                            $alasan_cuti =$data_cuti[0]->alasan_cuti;
                            $jns_cuti =$data_cuti[0]->jns_cuti;
                            $alamat_cuti =$data_cuti[0]->alamat_cuti;
                            $no_tlp =$data_cuti[0]->no_tlp;


                            $cek_pengganti =$data_cuti[0]->cek_pengganti;
                            $check_kapuskel =$data_cuti[0]->check_kapuskel;
                            $check_ktu =$data_cuti[0]->check_ktu;
                            $check_kapuskec =$data_cuti[0]->check_kapuskec;

                            $nama_pengganti =$data_cuti[0]->nama_pengganti;
                            $nip_pengganti =$data_cuti[0]->nip_pengganti;
                            
                            
                            $Day_start = date('D', strtotime($tgl_dari));
                            $Day_end   = date('D', strtotime($tgl_sampai));

                            if($cek_pengganti==0){
                                $status_cuti = '<span class="badge badge-warning">Menunggu Approve Pengganti</span>';
                            }else{
                                if($check_kapuskel==0){
                                    
                                    if($jns_pegawai=='pns'){
                                        //klo PNS langsung di acc oleh KTU, cek status KTU
                                        if($check_ktu==0){
                                            $status_cuti = '<span class="badge badge-primary">Menunggu Approve KTU</span>';
                                        }else{
                                            if($check_kapuskec==0){
                                                $status_cuti = '<span class="badge badge-primary">Menunggu Approve Kapus Kec.</span>';
                                            }
                                        }
                                    }else{
                                        $status_cuti = '<span class="badge badge-primary">Menunggu Approve Kapus Kel.</span>';
                                    }
                                    
                                    
                                }else{

                                    if($check_ktu==0){
                                        $status_cuti = '<span class="badge badge-primary">Menunggu Approve KTU</span>';
                                    }else{
                                        if($check_kapuskec==0){
                                            $status_cuti = '<span class="badge bg-cyan">Menunggu Approve Kapus Kec.</span>';
                                        }
                                    }
                                }
                            }


                            if($status==1){
                                $status_cuti = '<span class="badge bg-success">Disetujui</span>';
                            }

                            
                            if($status==2){
                                $status_cuti = '<span class="badge bg-orange">Ditolak</span>';
                            }

                            
                            if($status==3){
                                $status_cuti = '<span class="badge bg-red">Dibatalkan</span>';
                            }
                            
                                
                            if($status==4){
                                $status_cuti = '<span class="badge bg-yellow">Ditangguhkan</span>';
                            }
                            
                        ?>



        <table class="table-cuti">
            <tr>
                <td class="text-muted text-right">Tanggal Pengajuan</td>
                <td><strong><?php echo format_full($tgl);?></strong></td>
            </tr>
            <tr>
                <td class="text-muted text-right">Jenis Cuti</td>
                <td><strong>
                    <?php 
                        switch ($jns_cuti) {
                            case 1:
                            echo 'Cuti Tahunan';
                            break;
                            case 2:
                                echo 'Cuti Besar';
                            break;
                            case 3:
                                echo 'Cuti Bersalin';
                            break;
                            case 4:
                                echo 'Cuti Alasan Penting';
                            break;
                            default:
                            echo 'Cuti Sakit';
                        } 
                    ?>
                    </strong>
                </td>
            </tr>
            <tr>
                <td class="text-muted text-right">Tanggal Cuti</td>
                <td>
                    Tanggal Mulai : <strong><?php echo format_full($tgl_dari);?> </strong><br>
                    Tanggal Akhir : <strong><?php echo format_full($tgl_sampai);?> </strong>
                </td>
            </tr>
            
            <tr>
                <td class="text-muted text-right">Lama Cuti</td>
                <td><strong><?php echo  $hari_cuti;?> hari </strong></td>
            </tr>
            <tr>
                <td class="text-muted text-right">Alasan Cuti</td>
                <td><strong><?php echo  $alasan_cuti;?> </strong></td>
            </tr>
            <tr>
                <td class="text-muted text-right">Alamat Selama Cuti</td>
                <td><strong><?php echo  $alamat_cuti;?> </strong></td>
            </tr>

            <tr>
                <td class="text-muted text-right">No Telp</td>
                <td><strong><?php echo  $no_tlp;?> </strong></td>
            </tr>
            <tr>
                <td class="text-muted text-right">Pengganti Selama Cuti</td>
                <td>
                <strong class="badge badge-light-primary" style="font-size:16px;"><?php echo  $nama_pengganti;?> -  <?php echo  $nip_pengganti;?></strong>

                </td>
            </tr>

            <tr>
                <td class="text-muted text-right">Status Pengajuan Cuti</td>
                <td><strong><?php echo  $status_cuti;?> </strong></td>
            </tr>
        </table>


</body>
</html>