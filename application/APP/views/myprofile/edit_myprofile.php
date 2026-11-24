    <div class="ibox-title">
            <h5>Edit My Profile</h5>
                   
                </div>
                        <div class="ibox-content">
								<?php
                                    $id_pegawai = $data_edit[0]->id_pegawai;
                                    $nama = $data_edit[0]->nama;
                                    $tgl_masuk = $data_edit[0]->tgl_masuk;
                                    $jabatan = $data_edit[0]->jabatan;
                                    $status = $data_edit[0]->status;
                                    $pendidikan = $data_edit[0]->pendidikan;
                                    $NIP = $data_edit[0]->nip;
									$nrk = $data_edit[0]->nrk;
                                    $no_ktp = $data_edit[0]->no_ktp;
                                    $npwp = $data_edit[0]->npwp;
                                    $no_hp = $data_edit[0]->no_hp;
                                    $status = $data_edit[0]->status;
                                    $id_puskesmas = $data_edit[0]->id_puskesmas;
                                    $kota_lahir = $data_edit[0]->kota_lahir;
                                    $tgl_lahir = $data_edit[0]->tgl_lahir;
                                    $alamat = $data_edit[0]->alamat;
                                    $jns_kel = $data_edit[0]->jns_kel;
                                    $status_pernikahan= $sp = $data_edit[0]->status_pernikahan;
                                    $status_pegawai = $data_edit[0]->status_pegawai;
                                    $rumpun = $data_edit[0]->rumpun;
									$sel = 'selected="selected"';
                                ?>
                       
                          <form method="post" name="add_validator" action="<?php echo EKIN;?>Master/edit_process_pegawai/<?php echo $id_pegawai;?>/profile">
                   
                           
                           		  <h2>Data Diri</h2>
                           
                                            <div class="body">
                                                <label for="Nama Pegawai">Nama</label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input  name="name"  class="form-control" value="<?php echo $nama;?>" type="text" id="input_nama">
                                                        </div>
                                                    </div>
                                                    <label for="Rumpun">Jenis Kelamin</label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                    
                                                        <div class="demo-radio-button">
                                                                <input name="jns_kel" id="radio_1" <?php if($jns_kel ==1){echo 'checked="checked"';}?> type="radio" value="1">
                                                                <label for="radio_1">Laki-laki</label>
                                                                <input name="jns_kel" id="radio_2" <?php if($jns_kel ==2){echo 'checked="checked"';}?> type="radio"  value="2">
                                                                <label for="radio_2">Perempuan</label>
                                                         </div>
                                                        </div>
                                                    </div>
                                                     <label for="Level">Kota Kelahiran </label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="kota_lahir"  value="<?php echo $kota_lahir;?>"class="form-control" required>
                                                       </div>
                                                    </div>
                                                    <label for="Level"> Tanggal Lahir </label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="date" name="tgl_lahir"  value="<?php echo $tgl_lahir;?>" class="form-control"  style="width:150px;" required>
                                                       </div>
                                                    </div>
                                                     <label for="Level"> Alamat </label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <textarea name="alamat" class="form-control"  required><?php echo $alamat;?></textarea>
                                                       </div>
                                                    </div>
                                                     <label for="Level"> Status </label>
                                                   			 <select name="status_pernikahan"  class="form-control">
                                                              <option value="0">Status Perkawinan</option>
                                                              <option value="1" <?php if($sp ==1){echo $sel;}?>>Lajang</option>
                                                              <option value="2" <?php if($sp ==2){echo $sel;}?>>Menikah</option>
                                                              <option value="3" <?php if($sp ==3){echo $sel;}?>>Duda</option>
                                                            </select>
                                                   <br>
                                                  <label for="Level"> No telepon /HP </label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="hp"  class="form-control"  value="<?php echo $no_hp;?>"   style="width:250px;" required>
                                                       </div>
                                                    </div>
                                                     <label for="Level"> Pendidikan </label>
                                                     <select name="pendidikan"  class="form-control">
                                                        <option value="1" <?php if($pendidikan ==1){echo $sel;}?>>SD</option>
                                                        <option value="2" <?php if($pendidikan ==2){echo $sel;}?>>SMP</option>
                                                        <option value="3" <?php if($pendidikan ==3){echo $sel;}?>>SLTA</option>
                                                        <option value="4" <?php if($pendidikan ==4){echo $sel;}?>>D III/D IV</option>
                                                        <option value="5" <?php if($pendidikan ==5){echo $sel;}?>>S1</option>
                                                        <option value="6" <?php if($pendidikan ==6){echo $sel;}?>>S2/dr/drg/Apoteker/Ners</option>
                                                        <option value="7" <?php if($pendidikan ==7){echo $sel;}?>>S3/dr.Spesialis</option>
                                                     </select>
                                                     <br>
                                                     <label for="Level"> No KTP </label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="ktp"  class="form-control"  value="<?php echo $no_ktp;?>" style="width:250px;" required>
                                                       </div>
                                                    </div>
                                                     <label for="Level"> NPWP </label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input type="text" name="npwp"  class="form-control"  value="<?php echo $npwp;?>"  style="width:250px;" required>
                                                       </div>
                                                    </div>
                                            </div>
                                    
                                    
                                      <h2>Data kepegawaian</h2>
                                            <div class="body">
                                                <label for="Nama Pegawai">NIP</label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                          <input type="text" name="nip" class="form-control" value="<?php echo $NIP;?>" >
                                                        </div>
                                                    </div>
                                                     <label for="Level">NRK</label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <div class="demo-radio-button">
                                                                   <input type="text" name="nrk" class="form-control" value="<?php echo $nrk;?>" >
                                                             </div>
                                                       </div>
                                                    </div>
                                                     <label for="Rumpun">Status Kepegawaian</label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                        <div class="demo-radio-button">
                                                                <input name="status_pegawai" id="radio_p" <?php if($status_pegawai ==1){echo 'checked="checked"';}?> type="radio" value="1">
                                                                <label for="radio_p">PNS</label>
                                                                <input name="status_pegawai" id="radio_k" <?php if($status_pegawai ==2){echo 'checked="checked"';}?> type="radio"  value="2">
                                                                <label for="radio_k">Kontrak</label>
                                                         </div>
                                                        </div>
                                                    </div>
                                                     <label for="Level">Lokasi Kerja</label>
                                                     <select name="id_puskesmas"  class="form-control " >
                                                            <option value="0">--Lokasi Kerja--</option>
                                                          <?php
                                                          for ($c=0; $c < count($mst_puskesmas) ; $c++) {
                                                                $idpuskes = $mst_puskesmas[$c]->id_puskesmas;
                                                                $selectd1 = ($idpuskes == $id_puskesmas ? 'selected="selected"' : ""); // returns true
                                                                echo ' <option value="'.$idpuskes.'" '.$selectd1.'>'.$mst_puskesmas[$c]->nama.'</option>';
                                                          }
                                                        ?>
                                                       </select>
                                                    <br>
                                                     <label for="Level">Jabatan</label>
                                                     <select name="jabatan"  class="form-control" id="list_jabatan">
                                                        <?php
														  for ($a=0; $a < count($mst_jabatan) ; $a++) {
																$id_jab = $mst_jabatan[$a]->id;
																$selectd = ($id_jab == $jabatan ? 'selected="selected"' : ""); // returns true
																echo ' <option value="'.$id_jab.'" '.$selectd.'>'.$mst_jabatan[$a]->nama.'</option>';
														  }
														?>
                                                    </select>
                                                     <br>
                                                  
                                                   <br>
                                                    <label for="Level">Rumpun Kerja</label>
                                                    <select name="rumpun"  class="form-control">
                                                      <option value="1" <?php if($rumpun ==1){echo $sel;}?>>Admen</option>
                                                        <option value="2" <?php if($rumpun ==2){echo $sel;}?>>UKP</option>
                                                        <option value="3" <?php if($rumpun ==3){echo $sel;}?>>UKM</option>
                                                    </select>
                                                  <br>
                                                     <label for="Level">TMT</label>
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <div class="demo-radio-button">
                                                                   <input type="date" name="tmt"  value="<?php echo $tgl_masuk;?>" class="form-control">
                                                             </div>
                                                       </div>
                                                    </div>
                                                  <p>&nbsp;</p>
                                                   <button type="submit" name="submit" class="btn btn-success">Simpan Perubahan</button>
                                                   <a href="<?php echo EKIN;?>Master/myprofile" class="btn btn-danger">Batal</a>
                                            </div>
                                   
                                    <div class="cleaner"></div>
                           </form>