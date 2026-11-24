<!DOCTYPE html>
<html>
<head>
	<?php $this->load->view('ekin/master/meta');?>
</head>
<?php  $err= $this->uri->segment(3);?>
 <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
 
  <script>
        $(document).ready(function() {
             $('#input_nama').keyup(function() {
				 var keyword = $(this).val();
				
                 $.ajax({
                     type: 'POST',
                     url: '<?php echo EKIN;?>master/search_by_nama',
                     data: "keyword="+keyword,
                     success: function(msg) {
                        $(".autocomplete").show(); 
						$(".autocomplete").html(msg); 
                        
                     }
                 })
                 return false;
             });
        });
  </script>
  <style>
  
  .autocomplete
{
	background:#F3F1C6;
	position:fixed;
	padding:10px;
	z-index:999;
	width:500px;
	display:none;
	margin-top:-140px;
}
  
  .info
  {
	  background:#E6F1FF;
	  color:#2C6BA6;
	  border:1px solid #74A4DF;
	  padding:10px;
	  margin:20px;
  }
  </style>
<body class="theme-red">
    <!-- Page Loader -->
 <div class="page-loader-wrapper">
        <div class="loader">
            <div class="preloader">
                <div class="spinner-layer pl-red">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
            </div>
            <p>Please wait...</p>
        </div>
    </div>
    <!-- #END# Page Loader -->
    <!-- Overlay For Sidebars -->
  <!--  <div class="overlay"></div>-->
    <!-- #END# Overlay For Sidebars -->
    <!-- Search Bar -->
    <div class="search-bar">
        <div class="search-icon">
            <i class="material-icons">search</i>
        </div>
        <input type="text" placeholder="START TYPING...">
        <div class="close-search">
            <i class="material-icons">close</i>
        </div>
    </div>
    <!-- #END# Search Bar -->
    <!-- Top Bar -->
   
    <?php 
	$this->load->view('ekin/master/navbar');
	$this->load->view('ekin/master/left_sidebar');
	
	$id_pegawai = $this->session->userdata('id_user');
	
	$sisa_cuti = $dataCuti[0]->sisa_cuti;
	$cuti_tahunan = $dataCuti[0]->cuti_tahunan;
	$cuti_bersama = $dataCuti[0]->cuti_bersama;
	$cap = $dataCuti[0]->cap;
	$jmlh = $sisa_cuti+$cuti_tahunan+$cuti_bersama+$cap;
	
	?>
    <section class="content">
        <div class="container-fluid">
            <div class="block-header">
                <h2>DASHBOARD</h2>
            </div>
            <div class="row clearfix">
                <!-- Task Info -->
                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-12">
                    <div class="card">
                        <div class="header">
                            <h2>Form Pengajuan Cuti</h2>
						
                        </div>
                        <div class="body">
                          <form method="post" name="add_validator" action="<?php echo EKIN;?>cuti/kirim_pengajuan_cuti/<?php echo $id_pegawai;?>">
                              	<!--<a href="<?php echo EKIN;?>Master/pegawai" class="btn btn-danger pull-right" style="margin-left:10px;">Kembali</a>
                        	   <button type="submit" name="submit" class="btn btn-success pull-right">Simpan Perubahan</button>-->
                                    <div class="col-xs-6">
                                    
                                    		<div class="info">
                                            	Total Sisa Cuti : <strong><?php echo $jmlh;?> hari</strong>
                                            </div>
                                            
                                          
                                            <div class="body">
                                                <label for="Nama Pegawai">Jenis Cuti</label>
                                                    <div class="form-group">
                                                        
                                                            <select name="jenis_cuti"  class="form-control" style="border:1px solid #CCC">
                                                              <option value="1">Cuti Tahunan</option>
                                                              <option value="2">Cuti Sakit</option>
                                                              <option value="3">Cuti Karena Alasan Penting</option>
                                                              <option value="4">Cuti Besar</option>
                                                              <option value="5">Cuti Melahirkan</option>
                                                            </select>
                                                       
                                                    </div>
                                                    <label for="Level"> Alasan </label>
                                                    <div class="form-group">
                                                        
                                                            <textarea name="alasan" class="form-control" style="border:1px solid #CCC; padding:5px;" ></textarea>
                                                      
                                                    </div>
                                                  
                                                   
                                                    <label for="Level"> Tanggal Mulai </label>
                                                    <div class="form-group">
                                                       
                                                            <input type="date" name="tgl_mulai"  class="form-control"  style="width:150px;border:1px solid #CCC; padding:5px;" required>
                                                       
                                                    </div>
                                                    
                                                     <label for="Level"> Tanggal Sampai </label>
                                                    <div class="form-group">
                                                       
                                                            <input type="date" name="tgl_sampai"  class="form-control"  style="width:150px;border:1px solid #CCC; padding:5px;" required>
                                                      
                                                    </div>
                                                     <label for="Level"> Alamat </label>
                                                    <div class="form-group">
                                                        <textarea name="alamat" class="form-control" style="border:1px solid #CCC; padding:5px;" placeholder="alamat saat cuti" ></textarea>
                                                    </div>
                                                    
                                                     <label for="Level"> No Handphone/Tlp </label>
                                                      <div class="form-group">
                                                   	 <input type="text" name="tlp"  class="form-control"  style="width:250px;border:1px solid #CCC; padding:5px;" required>
                                                     </div>
                                                     
                                                      <label for="Level"> Pengganti </label>
                                                     <div class="form-group">
                                                        <input type="text" name="nama_pengganti"  class="form-control"  id="input_nama" style="border:1px solid #CCC; padding:5px;" required autocomplete="off">
                                                         <div class="autocomplete"></div>
                                                         <input type="hidden" name="id_pegawai_pengganti"  class="form-control"  id="id_pegawai">
                                                        
                                                    </div>
                                                    
                                                    <br>
                                                    
                                                  
                                                  <p>&nbsp;</p>
                                                   <button type="submit" name="submit" class="btn btn-success">Kirim</button>
                                                   <a href="<?php echo EKIN;?>Master/myprofile" class="btn btn-danger">Batal</a>
                                            </div>
                                    </div>
                                    <div class="cleaner"></div>
                           </form>
                        </div>
                    </div>
                </div>
    
            </div>
        </div>
    </section>
<?php $this->load->view('ekin/master/footer');?>
  <script>
        $(document).ready(function() {
             $('#add_jabatan').submit(function() {
                 $.ajax({
                     type: 'POST',
                     url: $(this).attr('action'),
                     data: $(this).serialize(),
                     success: function(data) {
                          $(".info-add").show();
                          $("#input_jabatan").val('');
                         $('select#list_jabatan').html(data);
                     }
                 })
                 return false;
             });
        });
  </script>
</body>
</html>
