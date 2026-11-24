<?php
  
		 $tahun = $this->session->userdata('periode_tahun');
		  $bulan = $this->session->userdata('periode_bulan');  
		  if($bulan=='')
		  {
		
			  $tahun = date('Y');
			  $bulan = date('m');
		  }

?>

<table class="table table-bordered table-hover">
<thead>
<tr>
    <th style="text-align:center">#</th>
    <th>Nama</th>
    <th style="text-align:center">Aktivitas</th>
    <th style="text-align:center">Perilaku</th>
    <th style="text-align:center">Action</th>
</tr>
</thead>
<tbody>
     <?php
       $offset = $this->uri->segment(3);
       if($offset=='')
       {
           $offset = 0;
       }
       
       for ($i=0; $i < count($data_pegawai); $i++) {
         # code...
            $id_pegawai =	$data_pegawai[$i]->id_pegawai;
            $nama =	$data_pegawai[$i]->nama;
            $nip =	$data_pegawai[$i]->nip;
        
            $aktifitas    = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
            $numAktifitas = count($aktifitas);
            $setujui = $this->Ekin_model->getJumlahKinerja($bulan,$tahun, $id_pegawai, 1);
                                                        
            $total = $this->Ekin_model->getTotalInputKinerja($bulan,$tahun, $id_pegawai);

            $belum =  '-';
            
            $perilaku = '-';
            $class_bg = '-';
  
            $getDataPenilaian = $this->master_model->getPoinPerilaku($id_pegawai, $bulan, $tahun);
             
        
            $total_penilaian = $getDataPenilaian[0]->total;
            $hasil = ($total_penilaian/250)*10;
            
            if($total_penilaian=='')
            {
                $perilaku = 'Belum dilakukan penilaian';
                $class_bg = 'btn-warning';
            }else{
                $perilaku = ' Poin : <strong>'.$total_penilaian.'</strong> &nbsp;  Score :<strong> '.$hasil.'</strong>';
                $class_bg = 'btn-success';
            }
                 
                 
        if($total==0)
        {
            $persen = 0;
            $class_act='badge-danger';
        }else{
            $persen = round(($setujui/$total)*100);	
        
            if($persen < 10)
            {
                $class_act='badge-danger';
            }else if($persen >= 10 && $persen < 70){
                $class_act='badge-warning';
            }else{
                $class_act='badge-success';
            }
        }
        
                    
                     
          ?>
        <tr>
              <td style="text-align:center"><?php echo ($i+1+$offset );?></td>
                <td><a href="<?php echo EKIN;?>penilaian/capaian_kinerja_pegawai/<?php echo $id_pegawai.'/'.url_title($nama);?>"> <?php echo $nama ;?></a>
                    <br><?php echo  $nip;?>
                </td>
                <td style="text-align:center">
    
                    <span class="badge <?php echo $class_act;?>"> <?php echo $setujui;?>/ <?php echo $total;?></span>
                      
                  </td>
                <td style="text-align:center">
                   <a  href="<?php echo EKIN;?>penilaian/perilaku/<?php echo $id_pegawai;?>" class="btn <?php echo $class_bg;?>  btn-mini"  style="width:160px;">
                    <?php echo $perilaku;?> 
                   </a>
               </td>
               <td style="text-align:center">
                   <a href="<?php echo EKIN;?>penilaian/aktivitas/<?php echo $id_pegawai;?>/<?=$bulan;?>/<?=$tahun;?>" class="btn-nilai">Validasi AKtifitas </a> 
                    <a  href="<?php echo EKIN;?>penilaian/capaian_kinerja_pegawai/<?php echo $id_pegawai;?>"  class="btn-capaian">  Capaian </a> 
                 
               </td>
        </tr>
 <?php } ?>
</tbody>
</table>
