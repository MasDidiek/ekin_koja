
<?php

if($jns_pegawai== 'non_pns'){
   $id_pegawai =$detail_pegawai[0]->id_pegawai_gaji;
   
   $nip   = $detail_pegawai[0]->nip;
}else{
   $id_pegawai =$detail_pegawai[0]->id_pegawai;
   $nip   = $detail_pegawai[0]->nip;
}

 $class1="light";
 $class2="light";
 $class3="light";
 $class4="light";
 $class5="light";
 $class6="light";
 $class7="light";

$fun = $this->uri->segment(2);
 if($fun == 'profile_pegawai'){
    $class1="info";
 }else if($fun=='data_gaji'){
    $class2="info";
 }else if($fun=='uraian_tugas'){
   $class7="info";
}
?>

<ul class="nav nav-pills flex-column flex-md-row mb-3">
    <li class="nav-item"><a class="btn btn-<?php echo $class1;?> me-2" href="<?php echo base_url();?>pegawai/profile_pegawai/<?php echo $id_pegawai ;?>"><i class="bx bx-user me-1"></i> Account</a></li>
    <li class="nav-item"><a class="btn btn-<?php echo $class2;?> me-2" href="<?php echo base_url();?>pegawai/data_gaji/<?php echo $id_pegawai ;?>"><i class="bx bx-bell me-1"></i> Data Penggajian</a></li>
    <li class="nav-item"><a class="btn btn-<?php echo $class3;?> me-2" href="<?php echo base_url();?>pegawai/data_capaian_kinerja/<?php echo $id_pegawai ;?>"><i class="bx bx-link-alt me-1"></i> Data Capaian</a></li>
    <li class="nav-item"><a class="btn btn-<?php echo $class4;?> me-2" href="<?php echo base_url();?>pegawai/mutasi_kerja/<?php echo $id_pegawai ;?>"><i class="bx bx-link-alt me-1"></i> Mutasi Kerja</a></li>
    <li class="nav-item"><a class="btn btn-<?php echo $class7;?> me-2" href="<?php echo base_url();?>pegawai/uraian_tugas/<?php echo $id_pegawai.'/'.$nip ;?>"><i class="bx bx-link-alt me-1"></i> Uraian Tugas</a></li>
    <li class="nav-item"><a class="btn btn-<?php echo $class5;?> me-2" href="<?php echo base_url();?>pegawai/pelatihan/<?php echo $id_pegawai ;?>"><i class="bx bx-link-alt me-1"></i> Pelatihan</a></li>
    <li class="nav-item"><a class="btn btn-<?php echo $class6;?> me-2" href="<?php echo base_url();?>pegawai/sip-str/<?php echo $id_pegawai ;?>"><i class="bx bx-link-alt me-1"></i> SIP/STR</a></li>
    <li class="nav-item"><a class="btn btn-<?php echo $class6;?> me-2" href="<?php echo base_url();?>pegawai/data_cuti/<?php echo $id_pegawai ;?>"><i class="bx bx-link-alt me-1"></i> Data Cuti</a></li>
   </ul>

