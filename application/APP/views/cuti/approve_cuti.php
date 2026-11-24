<html>
	<head>
       <title>Detail Cuti</title>
    </head>

<style>
table
{
	border-collapse:collapse;
	width:100%;
}
 .mytable tr td{
	 text-align:left;
	 font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
	 padding:8px  12px;
	 font-size:14px;
	 border:1px solid #F8F8F8;
	 font-size:14px;
 }
 
  .mytable tr th{
	 text-align:left;
	 font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
	 padding:8px 12px;
	 font-size:14px;
	 border:1px solid #F8F8F8;
	 font-size:14px;
 }

 .action-btn{
    background:#EEE;
    color:#666 !important;
    border:1px solid #999;
    padding:5px 10px;
 }
.disetujui{
    background:#0dc34a;
    color:#FFF !important;
    border:1px solid #0eb947;
}

.ditolak{
    background:#ec3232;
    color:#FFF !important;
    border:1px solid #ea1c1c;
}
 .oke:hover{
    background:#0dc34a;
    color:#FFF !important;
    border:1px solid #0eb947;
 }

 .reject:hover{
    background:#ec3232;
    color:#FFF !important;
    border:1px solid #ea1c1c;
 }

</style>

  <body>
 


  <?php
			$id   = $detail_cuti[0]->id ;
			$tgl = $detail_cuti[0]->tgl ;
			$id_pegawai= $detail_cuti[0]->id_pegawai ;
			$jns_cuti= $detail_cuti[0]->jns_cuti ;
			$alasan_cuti= $detail_cuti[0]->alasan_cuti ;
			$tgl_dari= $detail_cuti[0]->tgl_dari ;
			$tgl_sampai= $detail_cuti[0]->tgl_sampai ;
			$alamat_cuti= $detail_cuti[0]->alamat_cuti ;
			$no_tlp= $detail_cuti[0]->no_tlp ;
			$hari_cuti= $detail_cuti[0]->hari_cuti ;
			$catatan= $detail_cuti[0]->catatan ; 
			$status= $detail_cuti[0]->status ;
			$id_pengganti= $detail_cuti[0]->id_pengganti ; 
			$check_pengganti= $detail_cuti[0]->check_pengganti ;
			$alasan_tolak= $detail_cuti[0]->alasan_tolak ; 
			$delegasi_tugas = $detail_cuti[0]->delegasi_tugas; 
			
			if($jns_cuti == 1)
			{
				$jenis_cuti = 'Sisa Cuti';
			}else if($jns_cuti == 2){
				$jenis_cuti = 'Cuti tahunan';
			}else if($jns_cuti == 5){
				$jenis_cuti = 'Cuti Melahirkan';
			}
			
			
			if($status==0)
			{
				$new_status = '<span class="badge badge-warning">Pending</span>';
				
			}else if($status==1){
				$new_status = '<span class="badge badge-success">disetujui</span>';
				
			}else if($status==2){
				$new_status = '<span class="badge badge-danger">ditolak</span>';
				
			}else{
				$new_status = '<span class="badge badge-danger">Dibatalka</span>';
			
			}
			
			
			$split = explode('<br>', $delegasi_tugas);
			
			$detPengaju      = $this->Ekin_model->getEditPegawai($id_pegawai);
			$namaPengaju     = $detPengaju[0]->nama;
			$nipPengaju      = $detPengaju[0]->nip;
			$nama_jabatan    = $detPengaju[0]->nama_jabatan;
			
			
			$detPengganti = $this->Ekin_model->getEditPegawai($id_pengganti);
			$nama_pengganti    = $detPengganti[0]->nama;
			$nipPengg     = $detPengganti[0]->nip;
			$nama_jabatanPengg     = $detPengganti[0]->nama_jabatan;
			
  ?>
    <form method="POST" action="<?php echo base_url();?>dashboard/approve_cuti_pegawai/<?php echo $id;?>">
     <table class="mytable">
     	<tr>
          <th>Tanggal Pengajuan</th>
          <td><?php echo format_semi($tgl);?></td>
        </tr>
        
        <tr>
          <th>Yang Mengajukan</th>
          <td>
			 <strong> <?php echo $namaPengaju;?> </strong>- 
              <?php echo $nama_jabatan;?>
          </td>
        </tr>
 
        <tr>
          <th>Jenis Cuti</th>
          <td><?php echo $jenis_cuti;?></td>
        </tr>
        <tr>
          <th>Tanggal Cuti</th>
          <td><?php 
		     if($hari_cuti == 1){
				 echo format_view($tgl_dari);
			 }else{
				 echo '<strong>'.format_semi($tgl_dari).'</strong> s/d <strong>'.format_semi($tgl_sampai).'</strong> &nbsp; (<strong>'.$hari_cuti.'</strong>) hari';
			 }
		  			
			?></td>
        </tr>
        <tr>
          <th>Alasan Cuti</th>
          <td><?php echo $alasan_cuti;?></td>
        </tr>
        <tr>
          <th>Alamat Selama Cuti</th>
          <td><?php echo $alamat_cuti;?></td>
        </tr>

        <tr>
          <th>Status</th>
          <td>
             <button type="button" class="action-btn oke" value="1"><i class="fa fa-check"></i> Setujui</button>
             <button type="button" class="action-btn reject" value="2"><i class="fa fa-times"></i> Tolak</button>

             <input type="hidden" name="flag_status" id="status_action" value="">

          </td>
        </tr>

        <tr>
          <th>Alasan tidak disetujui/tolak</th>
          <td>
              <textarea name="alasan_tolak" class="form-control"></textarea>
              <br>
              <button type="submit" class="btn btn-success">Submit</button>
          </td>
        </tr>

     </table>
      </form>

     <script src="http://www.ekinerja-cilincing.com/assets/js/material/vendor.bundle.base.js"></script>
         
        <script>
           $(document).ready(function(e) {
            $(".action-btn").click(function() {
                var action = $(this).val();
              
                $("#status_action").val(action);
                if(action==1){
                    $(".action-btn").removeClass("ditolak");
                    $(this).addClass('disetujui');
                }else{
                  $(".action-btn").removeClass("disetujui");
                    $(this).addClass('ditolak');
                }
              
            });
        });
	 
	 </script>
  
  </body>
</html>