
        <!doctype html>

        <html lang="en">
          <head>
          <title>e-cuti - Puskesmas Cilincing</title>
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
          <style>

                table
                  {
                    border-collapse:collapse;
                    color:#000;
                  }
                  .coret{
                    text-decoration:line-through;
                  }
                  td{
                    font-size:17px;
                  }
          </style>
          </head>
          <body >

                      

                      <?php
                              $id_validator_session = $this->session->userdata('id_validator_session');
                              $day = date('d');
                              $year = date('Y');
                              $buln = date('m');
                              $bulanNow = getBulan($buln);

                              $tgl       = $detail_cuti[0]->tgl;
                              $id_cuti       = $detail_cuti[0]->id;
                              $id_pegawai       = $detail_cuti[0]->id_pegawai;
                              $tgl_dari         = $detail_cuti[0]->tgl_dari;
                              $tgl_sampai       = $detail_cuti[0]->tgl_sampai;
                              $hari_cuti = $detail_cuti[0]->hari_cuti;
                              $id_pengganti     = $detail_cuti[0]->id_pengganti;
                  
                  
                              $jns_cuti         = $detail_cuti[0]->jns_cuti;
                              $alasan_cuti         = $detail_cuti[0]->alasan_cuti;
                              $alamat_cuti         = $detail_cuti[0]->alamat_cuti;
                              $no_tlp         = $detail_cuti[0]->no_tlp;
                              $status         = $detail_cuti[0]->status;
                              $check_ktu   = $detail_cuti[0]->check_ktu;
                              $cek_pengganti   = $detail_cuti[0]->cek_pengganti;
                              $check_kapuskel = $detail_cuti[0]->check_kapuskel;
                              $check_kapuskec = $detail_cuti[0]->check_kapuskec;
                              $alasan_tolak = $detail_cuti[0]->alasan_tolak;
                              $tgl_cek = $detail_cuti[0]->tgl_cek; //tgl cek pengganti cuti


                             

                              $detail_pegawai = $this->Cuti_model->getPegawaiByID($id_pegawai);

                              #print_array($detail_pegawai);

                              $kapus_kec  = $this->Master_model->getKapuscam();
                              $nama_kapus = $kapus_kec[0]->nama;
                              $nip_kapus = $kapus_kec[0]->nip;


                              $nama_pengaju   = $detail_pegawai[0]->nama;
                              $rumpun   = $detail_pegawai[0]->rumpun;
                              $id_puskesmas   = $detail_pegawai[0]->id_puskesmas;
                              $nip_pengaju    = $detail_pegawai[0]->nip;
                              $sisa_cuti_n    = $detail_pegawai[0]->sisa_cuti_2022;
                              $sisa_cuti_n1   = $detail_pegawai[0]->sisa_cuti_2023;
                              $jns_pegawai   = $detail_pegawai[0]->jns_pegawai;
                              $jabatan     = $detail_pegawai[0]->jabatan;
                              $piket_cuber  = $detail_pegawai[0]->piket_cuber;
                            
                              //print_array($detValidator);
                              $namaValidator    = '';
                              $nipValidator     = '';
                              $keterangan       = '';


                              $puskesmas_unit_kerja = '';



                                                
                                $detPengganti      = $this->Cuti_model->getPegawaiByID($id_pengganti);
                                $nama_pengganti   = $detPengganti[0]->nama;
                                $nip_pengganti    = $detPengganti[0]->nip;
                                $jabatanPengganti     = $detPengganti[0]->jabatan;

                                $chekCutiTahunan = '';
                                $chekCutiMelahirkan = '';
                                if ($jns_cuti == 1) {
                                    $cuti = 'Tahunan';
                                    $chekCutiTahunan = '<i class="fa fa-check" aria-hidden="true"></i>';
                                    $kethari  = '(hari/<span class="coret"> bulan/tahun </span>)';
                                    $kethari2 = 'hari';
                                } else if ($jns_cuti == 2) {
                                    $cuti = 'Sisa Cuti';
                                } else if ($jns_cuti == 3) {
                                  $chekCutiMelahirkan = '<i class="fa fa-check" aria-hidden="true"></i>';
                                  $kethari  = '(<span class="coret">hari</span>/bulan / <span class="coret">tahun </span>)';
				                          $kethari2 = 'bulan';
                                } else {
                                    $cuti = 'Alasan Penting';
                                }


                                if($hari_cuti==1)
                                {
                                  $tgl_cuti = format_view($tgl_dari) ;
                                }else{
                                  $tgl_cuti = format_view($tgl_dari).' s/d '. format_view($tgl_sampai) ;
                                }
   
                                
                              $hariDari = getNamahari($tgl_dari);
                              $hariSampai = getNamahari($tgl_sampai);


                           
                      
                              ?>


                          <div style="width:1000px; height:auto; border:1px solid #EEE; margin:0 auto; padding:0 20px;">
                          <table  width="100%" cellpadding="5">
                              <td width="60%">&nbsp;</td>
                                  <td width="40%" style="font-size:18px">
                                    Lampiran II<br>
                                    Peraturan Gubernur Provinsi Daerah Khusus Ibukota Jakarta<br>
                                    Nomor 13 TAHUN 2018 <br>
                                    Tanggal 26 Februari 2019 <br>
                                    
                                    <p>
                                      Jakarta, <?php echo $day;?> <?php echo $bulanNow;?> <?php echo $year;?><br>
                                      Kepada :
                                      Yth. Kepala Puskesmas Cilincing<br>
                                      di<br>
                                      Tempat
                                    
                                    </p>
                                  </td>
                          </table>
                          

                                              
                      <table border="1" width="100%" cellpadding="5">
                                
                                <tr>
                                        <td align="center"  colspan="4"><strong>FORMULIR PERMINTAAN DAN PEMBERIAN CUTI</strong></td>
                                </tr>
                                
                                <tr>
                                        <td align="left" colspan="4"><strong>1. DATA PEGAWAI</strong></td>
                                </tr>
                                <tr>
                                        <td align="left"><strong>Nama</strong></td>
                                        <td align="left"><?php echo $nama_pengaju;?></td>
                                        <td align="left"><strong>NIP</strong></td>
                                        <td align="left"><?php echo $nip_pengaju;?></td>
                                </tr>
                                <tr>
                                        <td align="left"><strong>Jabatan</strong></td>
                                        <td align="left"><?php echo $jabatan;?></td>
                                        <td align="left"><strong>Masa Kerja</strong></td>
                                        <td align="left"></td>
                                </tr>
                                <tr>
                                        <td align="left"><strong>Unit Kerja</strong></td>
                                        <td align="left" colspan="3"><?php echo $puskesmas_unit_kerja;?></td>
                    
                                </tr>
                        
                        
                        </table>
                        
                      <br>
                        <table border="1" width="100%" cellpadding="5" style="font-size:16px">
                      
                                
                                <tr>
                                        <td align="left" colspan="4"><strong>II. JENIS CUTI YANG DIAMBIL</strong></td>
                                </tr>
                                <tr>
                                        <td align="left" width="300">1. Cuti Tahunan</td>
                                        <td align="center"><?php echo $chekCutiTahunan;?></td>
                                        <td align="left"  width="300">3. Cuti Sakit</td>
                                        <td align="center"></td>
                                </tr>
                                <tr>
                                        <td align="left">2. Cuti Besar</td>
                                        <td align="center"></td>
                                        <td align="left">4. Cuti Melahirkan</td>
                                        <td align="center"><?php echo $chekCutiMelahirkan;?></td>
                                </tr>
                                
                                <tr>
                                        <td align="left">5. Cuti Karena Alasan Penting</td>
                                        <td align="center"></td>
                                        <td align="left">6. Cuti di Luar Tanggungan Negara</td>
                                        <td align="center"></td>
                                </tr>
                                
                        
                        
                        </table>

                                                
                            <br>
                            <table border="1" width="100%" cellpadding="5">
                          
                                    
                                    <tr>
                                            <td align="left" colspan="4"><strong>III. ALASAN CUTI</strong></td>
                                    </tr>
                                    <tr>
                                            <td align="left" colspan="4"> <?php echo $alasan_cuti;?></td>    
                                    </tr>
                                  
                            </table>
                            
                            
                            <br>
                            <table border="1" width="100%" cellpadding="5">
                          
                                    
                                    <tr>
                                            <td align="left" colspan="6"><strong>IV. LAMANYA CUTI</strong></td>
                                    </tr>
                                    
                                    <tr>
                                            <td align="left">Selama</td>
                                            <td align="left"><strong><?php echo $hari_cuti .' '.$kethari2;?></strong> </td>
                                            <td align="left">Mulai Tanggal</td>
                                            <td align="left"><strong><?php echo format_slash($tgl_dari);?></strong></td>
                                            <td align="left">s/d</td>
                                            <td align="left"><strong><?php echo format_slash($tgl_sampai);?></strong></td>
                                    </tr>
                                  
                            </table>
                            
                            <br>
                            <table border="1" width="100%" cellpadding="5" style="font-size:16px">
                                <tr>
                                        <td align="left" colspan="6"><strong>V. CATATAN CUTI ***</strong></td>
                                </tr>
                                
                                <tr>
                                        <td align="left" colspan="3">1. CUTI TAHUNAN</td>
                                        <td align="left">2. CUTI BESAR </td>
                                        <td align="left" width="100"></td>
                      
                                </tr>
                                <tr>
                                        <td align="center">Tahun</td>
                                        <td align="center">Sisa </td>
                                        <td align="center">Keterangan</td>
                                        <td align="left">3. CUTI SAKIT </td>
                                        <td align="left"></td>
                      
                                </tr>
                                <tr>
                                        <td align="left">N-2</td>
                                        <td align="left"> </td>
                                        <td align="left"></td>
                                        <td align="left">4. CUTI MELAHIRKAN </td>
                                        <td align="left"></td>
                      
                                </tr>
                                <tr>
                                        <td align="left">N-1</td>
                                        <td align="center"><?php echo $sisa_cuti_n;?> </td>
                                        <td align="left"></td>
                                        <td align="left">5. CUTI KARENA ALASAN PENTING </td>
                                        <td align="left"></td>
                      
                                </tr>
                                <tr>
                                        <td align="left">N</td>
                                        <td align="center"><?php echo $sisa_cuti_n1;?></td>
                                        <td align="left"></td>
                                        <td align="left">6. CUTI DILUAR TANGGUNGAN NEGARA </td>
                                        <td align="left"></td>
                      
                                </tr>
                      
                        </table>
                        
                        <br>
                        <table border="1" width="100%" cellpadding="5">
                      
                                
                                <tr>
                                        <td align="left" colspan="6"><strong>VI. ALAMAT SELAMA MENJALANKAN CUTI</strong></td>
                                </tr>
                                
                                <tr>
                                        <td align="left" width="50%"><?php echo $alamat_cuti;?></td>
                                        <td align="left">TELP</td>
                                        <td align="left"><?php echo $no_tlp;?></td>
                                </tr>
                                <tr>
                                        <td align="center">
                                          Pengganti<br>
                                            <p>&nbsp;</p>
                                            
                                        
                                              <?php echo $nama_pengganti;?><br>
                                              <?php echo $nip_pengganti;?>
                                              <br>
                                        </td>
                                        <td align="center" colspan="2">  Hormat Saya<br>
                                             <p>&nbsp;</p>
                                              <?php echo $nama_pengaju;?><br>
                                                  <?php echo $nip_pengaju;?>
                                                  <br>
                                        </td>
                                </tr>
                              
                        </table>
                        
                        <br>

                        <table border="1" width="100%" cellpadding="5">
  
                                      
                            <tr>
                                    <td align="left" colspan="6"><strong>VII. PERTIMBANGAN ATASAN LANGSUNG **</strong></td>
                            </tr>
                            
                            <tr>
                                    <td align="left">TIDAK DISETUJUI ****</td>
                                    <td align="left">PERUBAHAN ****</td>
                                    <td align="left">DITANGGUHKAN ****</td>
                                    <td align="center" width="300">DISETUJUI </td>
                                  
                            </tr>
                            
                            <tr>
                                    <td align="left" colspan="3"><P>&nbsp;</P></td> 
                                    <td align="center">
                                        <P>&nbsp;</P>
                                        <br>
                                      <?php echo $namaValidator;?><br>
                                      <?php echo $nipValidator;?>
                                        
                                    </td>
                                  
                            </tr>
                          
                          </table>

                          <br>
                          <table border="1" width="100%" cellpadding="5">

                            
                            <tr>
                                    <td align="left" colspan="6"><strong>VIII. PERTIMBANGAN PEJABAT YANG BERWENANG MEMBERIKAN CUTI **</strong></td>
                            </tr>
                            
                            <tr>
                                    <td align="left">TIDAK DISETUJUI ****</td>
                                    <td align="left">PERUBAHAN ****</td>
                                    <td align="left">DITANGGUHKAN ****</td>
                                    <td align="center" width="300"> DISETUJUI </td>
                                  
                            </tr>

                            <tr>
                                    <td align="left" colspan="3"><P>&nbsp;</P></td> 
                                    <td align="center">
                                        <P>&nbsp;</P>
                                        <br>
                                        <?php echo $nama_kapus;?><br>
                                        NIP. <?php echo $nip_kapus;?>
                                        
                                    </td>
                                  
                            </tr>
                          
                          </table>
                        
             

                </div>
              </div>
            </div>
          </div>
        </div>

       

    
  </body>
</html>