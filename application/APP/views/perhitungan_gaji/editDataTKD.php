<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">

    <title>Ekinerja | Perhitungan Gaji</title>
  </head>
  <body>
      
   <div class="container">     
    <h1>Perhitungan Gaji</h1>
    
   
        <?php
        //print_array($tkd);
        
        $gaji_pokok = $tkd[0]->gaji_pokok;
        $pengali = $tkd[0]->pengali;
        $id_pegawai = $tkd[0]->id_pegawai;
        $bpjs_kes = $tkd[0]->bpjs_kes;
        $bpjs_kerja = $tkd[0]->bpjs_kerja;
        $keterangan = $tkd[0]->keterangan;
        
        $dataPegawai  = $this->Ekin_model->getEditPegawai($id_pegawai);
        $tgl_masuk  = $dataPegawai[0]->tgl_masuk;
        $nama  = $dataPegawai[0]->nama;
        $nip  = $dataPegawai[0]->nip;
        $nama_jabatan  = $dataPegawai[0]->nama_jabatan;
        $puskesmas  = $dataPegawai[0]->puskesmas;
        
        
        
        $rp_bpjs_kes = ($gaji_pokok*2)/100;
        $rp_bpjs_kerja = ($gaji_pokok*3)/100;
        
        
        
        if($bpjs_kes == 1){
            $cekListKes = 'checked';
        }else{
            $cekListKes = '';
        }
        
        
        if($bpjs_kerja == 1){
            $cekListTK = 'checked';
        }else{
            $cekListTK = '';
        }
        
        
        ?>
        
        <hr>
        <p>&nbsp;</p>
        <div class="col-md-4">
           <table class="table table-border">
               <tr>
                  <td>Nama</td>
                  <td><strong><?php echo $nama;?></strong></td>
        	  </tr>
               <tr>
                  <td>NIP</td>
                  <td><strong><?php echo $nip;?></strong></td>
        	  </tr>
               <tr>
                  <td>Jabatan</td>
                  <td><strong><?php echo $nama_jabatan;?></strong></td>
        	  </tr>
               <tr>
                  <td>Tanggal Masuk</td>
                  <td><strong><?php echo $tgl_masuk;?></strong></td>
        	  </tr>
        
           </table>
     </div>   
<p>&nbsp;</p>

<a href="<?php echo base_url();?>perhitungan_gaji/index" class="btn btn-danger">Back</a>

<form method="post" name="update_data" action="<?php echo base_url();?>perhitungan_gaji/updateDataTKD/<?php echo $id_pegawai;?>">
    <table  class="table table-border">
       <tr>
          <th>Gaji Pokok</th>
          <th>Pengali</th>
          <th>BPJS Kesehatan</th>
          <th>BPJS Ketagakerjaan</th>
          <th>Keterangan</th>
           <th>Save</th>
          
       </tr>
       
       <tr>
           <td> <input type="text" class="form-control" name="gaji_pokok" value="<?php echo rupiah($gaji_pokok);?>"></td>
           <td> <input type="text" class="form-control" name="pengali" style="width:50px" value="<?php echo $pengali;?>"></td>
           <td><input type="checkbox" name="bpjs_kes" <?php echo  $cekListKes;?>> &nbsp; <?php echo rupiah($rp_bpjs_kes);?></td>
           <td><input type="checkbox"  name="bpjs_kerja"  <?php echo  $cekListTK;?>>&nbsp; <?php echo rupiah($rp_bpjs_kerja);?></td>
           <td><input type="text" name="keterangan" class="form-control" value="<?php echo $keterangan;?>"></td>

 			<td><button type="submit" class="btn btn-success" name="btnsimpan">Simpan</button></td>       
       </tr>
       
       
    
    </table>



 
</form>

</div>

  
        

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.min.js" integrity="sha384-Atwg2Pkwv9vp0ygtn1JAojH0nYbwNJLPhwyoVbhoPwBhjQPR5VtM2+xf0Uwh9KtT" crossorigin="anonymous"></script>
    -->
  </body>
</html>