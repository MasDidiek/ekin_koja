<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Ekinerja-cilincing</title>
</head>
<style>

    *{
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
    }
    .container{
        width: 850px;
        height: auto;
        margin: 0 auto;
        border: 1px solid #FFF;
    }

    .no-document{
        width: 300px;
        height: auto;
        border: 1px solid #333;
        padding:6px 10px;
        font-size: 12px;
        float: right;
  
    }
    table {
        border-collapse: collapse;
        color: #000;
    }

    .cleaner{
        clear: both
    }

    .header{
        background-color: #FFF;
        height: 180px;
        padding: 20px;
        width: 100%;
        box-sizing: border-box;
        border-bottom: 5px solid #333;
    }
    
    .logo-jkt{
        background-color: #FFF;
        width: 100px;
        height: 110px;
        float: left;
    }
    .logo-jkt img{
        width: inherit;
        height: inherit;
    }

    .kop-surat{
        background-color: #FFF;
        width: 700px;
        height: 120px;
        float: right;
        text-align: center;
    }
    .title-kop{
        font-size: 20px;
    }

    .title-head{
        font-size: 20px;
        font-weight: bold;
    }
    .kodepos{
 
        width: 200px;
        height: 30px;
        float: right;
        text-align: right;
        margin-top: 10px;
    }
    .jakarta{
        font-size: 18px;
        letter-spacing: 10px
    }
    .main-content{
        border-top: 2px solid #333;
        margin-top: 4px;
    }

    .body-content{
        width: 100%;
        border: 1px solid #333;
        padding:10px 20px;
        box-sizing: border-box;
        margin-top: 50px;
    }
    .header-content{
        text-align: center;
        font-size: 17px;
    }
    .image-user{
        width: 180px;
        height: 250px;
        background-color: #EEE;
        margin: 50px auto;
    }

    .image-user img{
        width: inherit;
        height: inherit;
    }

    .body-content table td{
        padding:5px 10px;
        font-size: 17px;

    }

    .title-uraian-tugas{
        width: 300px;
        text-align: center;
        margin: 40px auto;
        font-weight: bold;
        text-decoration: underline;
        font-size: 20px;
    }
    .deskripsi-uraian, .deskripsi-uraian li{
        font-size: 17px;
        line-height: 25px;

    }
</style>

<body>

<div class="container">
    <div class="no-document">
        <table>
            <tr>
                <td  width="120">No. Dokumen</td>
                <td width="20">:</td>
                <td>FRM.070/PKC/ADMEN</td>
            </tr>
            <tr>
                <td>No. Revisi</td>
                <td>:</td>
                <td>00</td>
            </tr>
            <tr>
                <td>Tgl. Tertib</td>
                <td>:</td>
                <td>1 MARET 2019</td>
            </tr>
        </table>
    </div>
    <div class="cleaner"></div>
        
    <div class="header">
            <div class="logo-jkt">
              <img src="<?php echo base_url();?>assets/images/logo_dki_black_white.png">
            </div>
            <div class="kop-surat">
                <span class="title-kop">PEMERINTAH PROVINSI DAERAH KHUSUS IBUKOTA JAKARTA <br> DINAS KESEHATAN</span>  <br>
                <span class="title-head">PUSAT KESEHATAN MASYARAKAT KECAMATAN CILINCING</span>  <br>
                <span class="alamat">Jl. Sungai Landak No.26 RT.010/008 Kel. Cilincing Telp/Fax. 021-21484022 / 021-4418325</span><br>
                Faksimile : 021-21484022 &nbsp; Email: puskesmas.cilincing@jakarta.go.id <br>
                <div class="jakarta">JAKARTA</div>
        <div class="cleaner"></div>
               
            </div>

            <div class="kodepos">Kode Pos : 14120</div>

    </div><!--header-->
    <div class="main-content">
        <div class="body-content">
            <div class="header-content">
                TUGAS POKOK DAN FUNGSI<br>
                PUSAT KESEHATAN MASYARAKAT KECAMATAN CILINCING
               <br><br>
                    BERDASARKAN PERATURAN GUBERNUR PROVINSI DKI JAKARTA NOMOR 386 TAHUN  2016<BR>
                    TENTANG PEMBENTUKAN ORGANISASI DAN TATA KERJA PUSAT KESEHATAN MASYARAKAT
                
            </div>

            <?php
                    $photo = $detail_pegawai[0]->photo;
                    $nama = $detail_pegawai[0]->nama;
                    $shift = $detail_pegawai[0]->shift;

                    #print_array($detail_pegawai);
                    

                    $nama = strtolower($nama);
                    $nama = ucwords($nama);
                    $nama_jabatan = $detail_pegawai[0]->jabatan;
                    $id_jabatan = $detail_pegawai[0]->id_jabatan;

                    $imageProfile = base_url().'uploads/pp/'.$photo;
                    $tgl_masuk = $detail_pegawai[0]->tgl_masuk;
                    $puskesmas = $detail_pegawai[0]->puskesmas;
                    $pendidikan = $detail_pegawai[0]->pendidikan;
                    $jurusan = $detail_pegawai[0]->jurusan;
                    

                    
                    $nip = $detail_pegawai[0]->nip;

            
                    $imageProfile = base_url().'uploads/pp/'.$photo;

                    $existFile = false;
                    $fileImage_thumb 	= './uploads/pp/'.$photo;
                    if (file_exists($fileImage_thumb))
                    {
                        $existFile = true;
                    }
                    
                    
                    if($photo == '' || $existFile==false){
                        $imageProfile = base_url().'new_assets/images/doctor_male.png';
                    }




                    $jns_kel = $detail_pegawai[0]->jns_kel;
                
                    $status_pernikahan = $detail_pegawai[0]->status_pernikahan;

                
                    $tgl_lahir = $detail_pegawai[0]->tgl_lahir;
            ?>

            <div class="image-user">
                  <img src="<?php echo $imageProfile;?>">
            </div>

            <table>
                <tr>
                    <td width="200">Nama</td>
                    <td width="10">:</td>
                    <td><?php echo   $nama;?></td>
                </tr>
                <tr>
                    <td>NIP</td>
                    <td>:</td>
                    <td><?php echo   $nip;?></td>
                </tr>
              
                <tr>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td><?php echo   $detail_pegawai[0]->jabfung;?></td>
                </tr>
                <tr>
                    <td>Pendidikan</td>
                    <td>:</td>
                    <td><?php echo   $pendidikan;?> <?php echo   $jurusan;?></td>
                </tr>
                <tr>
                    <td>Tempat Tugas</td>
                    <td>:</td>
                    <td><?php echo   $puskesmas;?></td>
                </tr>
            </table>


            <div class="title-uraian-tugas">
                URAIAN TUGAS
            </div>


            <div class="deskripsi-uraian">
                    1.&nbsp;  Tugas Pokok  &nbsp; &nbsp; : 

                    <br>

                    <ol>
                                 <?php
                                    for ($i=0; $i < count($uraian_kat1) ; $i++) { 
                                        echo '<li>'.$uraian_kat1[$i]->uraian.'</li>';
                                    }
                                ?>

                    </ol>
            </div>
           
           
        </div>
    </div>



</div>
 
</body>

</html>