<!DOCTYPE html>
<html lang="en">
<head>
 <?php $this->load->view('master/meta'); ?>
<style>


   .list_pegawai
 {
	 width: 400px;
	 height:auto;
	 background:#FCFBE5;
	 position:absolute;
	 margin-top:-10px;
	 border-left:1px solid #EFDECB;
	 border-bottom:1px solid #EFDECB;
	 border-right:1px solid #EFDECB;
	 padding:8px;
	 z-index:99;
	 display:none;
 }
 
 .pilih
 {
	 display:block;
	 cursor:pointer;
	 font-size:14px;
	 color:#8F5E0F;
	 padding-bottom:5px;
 }
 .jns-add{
	 background:#7ED19D;
	 padding:5px 10px;
	 border-radius:5px;
 }
  
  
 @media (max-width:600px){
	 
			  
		  input[type="text"], .form-control
		  {
			  padding:5px 10px;
			  border:1px solid #CCC;
			  width:100%;
		  }
		  
	 }
   
</style>
</head>
<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="navbar-brand-wrapper d-flex justify-content-center">
        <div class="navbar-brand-inner-wrapper d-flex justify-content-between align-items-center w-100">  
          <a class="navbar-brand brand-logo" href="index.html"><img src="<?php echo base_url();?>assets/images/new_image/new_logo.PNG" alt="logo"/></a>
          <a class="navbar-brand brand-logo-mini" href="index.html"><img src="<?php echo base_url();?>assets/images/new_image/logo-mini.svg" alt="logo"/></a>
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-sort-variant"></span>
          </button>
        </div>  
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <ul class="navbar-nav mr-lg-4 w-100">
          <li class="nav-item nav-search d-none d-lg-block w-100">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text" id="search">
                  <i class="mdi mdi-magnify"></i>
                </span>
              </div>
              <input type="text" class="form-control" placeholder="Search now" aria-label="search" aria-describedby="search">
            </div>
          </li>
        </ul>
        <?php
            $this->load->view('master/top_profile');
        ?>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="mdi mdi-menu"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
 
      <?php  
	  		$this->load->view('master/new_menu');
			
			$tahun 		= $this->session->userdata('periode_tahun');
			$bulan 		= $this->session->userdata('periode_bulan');
			$day = date('d');
			$month =$bulan;
			$year = $tahun;
			
			$arrayBulan = array_bulan();
		
	?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between flex-wrap">
                <div class="d-flex align-items-end flex-wrap">
                  <div class="mr-md-3 mr-xl-5">
                    <h2>Penambahan/Pengurang</h2>
                    <p class="mb-md-0">Your analytics dashboard template.</p>
                  </div>
                  <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Dashboard&nbsp;/&nbsp;</p>
                    <p class="text-primary mb-0 hover-cursor">Data pegawai</p>
                  </div>
                </div>
                <div class="d-flex justify-content-between align-items-end flex-wrap">
                </div>
              </div>
            </div>
          </div>
		  
        
     <div class="row">
            <div class="col-lg-8 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Data list</h4>
                	 <form method="post" name="search" action="<?php echo EKIN;?>rekap_terlambat/change_date">
            
                            <select name="periode_bulan" class="form-control" style="width:120px; float:left; margin:0 10px 0 0">
                              <?php
                                for($b=0; $b < 13; $b++)
                                {
                                    if($bulan==$b)
                                    {
                                        $slc = 'selected="selected"';
                                    }else{
                                        $slc = '';
                                    }
                                    echo ' <option value="'.$b .'" '.$slc.'>'.$arrayBulan[$b] .'</option>';
                                }
                              ?>
                            </select>
                            <select name="periode_tahun" class="form-control" style="width:90px; float:left;  margin-right:5px">
                              <?php
                                for($c=2019; $c < 2025; $c++)
                                {
                                    if($tahun==$c)
                                    {
                                        $sl = 'selected="selected"';
                                    }else{
                                        $sl = '';
                                    }
                                    echo ' <option value="'.$c .'" '.$sl.'>'.$c .'</option>';
                                }
                              ?>
                            </select>
                            
                          <button type="submit"  class="btn btn-info">
                             Submit
                          </button>
                      
                </form> 
                  
                <br><br>
                  <div class="table-responsive">
                   <table id="example" class="display nowrap table-hover" style="width:100%">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Nama</th>
                          <th>Jumlah</th>
                          <th>Jenis</th>
                          <th>Keterangan</th>
                          <th>Periode</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                      
                      <?php
					    for($a=0; $a < count($datalist); $a++){
							
							$id = $datalist[$a]->id;
							$id_pegawai = $datalist[$a]->id_pegawai;
							$debet_kredit = $datalist[$a]->debet_kredit;
							$jumlah = $datalist[$a]->jumlah;
							$keterangan = $datalist[$a]->keterangan;
							$bulan_tahun = $datalist[$a]->bulan_tahun;
							
							$namaPegawai = $this->master_model->getNamaPegawai($id_pegawai);
							
							if($debet_kredit==1){
								$type = '<label class="jns-add">Penambahan</label>';
							}else{
								$type = '<label class="jns-min">Pengurang</label>';
							}
								
								echo ' <tr>
										  <td>'.($a+1).'</td>
										  <td>'.$namaPegawai.'</td>
										  <td>'.rupiah($jumlah).'</td>
										  <td>'.$type.'</td>
										  <td>'.$keterangan.'</td>
										  <td>'.$bulan_tahun.'</td>
										  <td>
											
											<a href="'.base_url().'rekap_terlambat/hapus/'.$id.'" class="btn btn-danger btn-sm">Hapus</a>
										  </td>
										</tr>
								   ';
						}
					  
					  ?>
                       
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-4 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Input Data Penambahan/potongan</h4>
              			<div class="template-demo">
                        	<form method="post" action="<?php echo base_url('rekap_terlambat/insert_process/7');?>" name="input_data">
                              <p><label><strong>Nama</strong></label>
                              <input class="form-control" name="nama_pengganti" id="nama_pengganti" autocomplete="off" required="" placeholder="cari nama" type="text">
                               </p><div class="list_pegawai"></div>
                               <p></p>
                            
                          
                              <input class="form-control" name="id_pegawai" id="id_pegawai" type="hidden" value=""></p>
                                                         
                                <p><label><strong>Jumlah</strong></label>
                              <input class="form-control" name="jmlah" style="width:200px;" autocomplete="off" required=""></p>
                               
                                 
                              <div class="form-check">
                                <label class="form-check-label">
                                  <input type="radio" class="form-check-input" name="type" id="optionsRadios2" value="1" checked="">
                                  Penambah
                                <i class="input-helper"></i></label>
                              </div>
                              
                                <div class="form-check">
                                <label class="form-check-label">
                                  <input type="radio" class="form-check-input" name="type" id="optionsRadios2" value="2">
                                  Pengurang
                                <i class="input-helper"></i></label>
                              </div>
                              
                              
                               <p><label><strong>Bulan Tahun</strong></label>
                              <input class="form-control" name="bln_tahun" style="width:200px;" autocomplete="off" value="<?php echo '01-'.date('Y');?>"></p>
                              
                              
                              <p><label><strong>Keterangan</strong></label>
                              <input class="form-control" name="keterangan" </p>
                              
                              
                              <br>
                              <p>
                              
                              	<button type="submit" name="simpan" class="btn btn-success">Simpan</button>
                              </p>
                              
                              </form>
                          </div>
                
                </div>
              </div>
            </div>
          </div>
        
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2018 <a href="https://www.urbanui.com/" target="_blank">Urbanui</a>. All rights reserved.</span>
            <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Hand-crafted & made with <i class="mdi mdi-heart text-danger"></i></span>
          </div>
        </footer>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="<?php echo NEW_JS_PATH;?>vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page-->
 
  <script src="<?php echo NEW_JS_PATH;?>jquery.dataTables.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>dataTables.bootstrap4.js"></script>
  <!-- End plugin js for this page-->
  <!-- inject:js -->
  <script src="<?php echo NEW_JS_PATH;?>Chart.min.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>off-canvas.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>hoverable-collapse.js"></script>

  <!-- Custom js for this page-->
  <script src="<?php echo base_url();?>assets/js/custom/dashboard.js"></script>
  <script src="<?php echo base_url();?>assets/js/custom/data-table.js"></script>
  <script src="<?php echo base_url();?>assets/js/custom/dataTables.bootstrap4.js"></script>



 <script>
 $(document).ready(function() {

	$("#nama_pengganti").keydown(function(){
		   
			$(".list_pegawai").show();
			var keyword = $(this).val();
			$.ajax({
				
				type:"POST",
				dataType:"html",
				url:"<?php echo base_url();?>rekap_terlambat/ajaxSearchPegawai",
				data:"keyword="+keyword,
				success:function(msg){
				   $(".list_pegawai").html(msg);
				}
				
			});
			
		});


  $('#example').DataTable( {
           "scrollX": true,
            "pageLength": 50,
            "dom": 'Bfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        } );
	
		
} );
 </script>
</body>
</html>
