<!DOCTYPE html>
<html lang="en">
<head>
 <?php $this->load->view('master/meta'); ?>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
  <style>
 table tr td
  {
	  border:none;
	  font-size:14px;
  }
  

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
			$id_pegawai = $this->session->userdata('id_user');
			$usergroup = $this->session->userdata('usergroup');
			$tahun 		= $this->session->userdata('periode_tahun');
			$bulan 		= $this->session->userdata('periode_bulan');
			
			$id_cuti 		= $this->uri->segment(3);
      $status_edit 		= $this->uri->segment(4);
			
	

			$id_pegawai = $detailPegawai[0]->id_pegawai;
			$nama_jabatan = $detailPegawai[0]->nama_jabatan;
			$nama = $detailPegawai[0]->nama;
			$nip = $detailPegawai[0]->nip;
			
			$tgl_dari      		 = $detail_cuti[0]->tgl_dari;
			$tgl_sampai       = $detail_cuti[0]->tgl_sampai;
			$alamat_cuti       = $detail_cuti[0]->alamat_cuti;
			$no_tlp       = $detail_cuti[0]->no_tlp;
			$hari_cuti        = $detail_cuti[0]->hari_cuti ;
			$alasan        = $detail_cuti[0]->alasan_cuti ;
			$jns_cuti      = $detail_cuti[0]->jns_cuti ;
			$id_pengganti      = $detail_cuti[0]->id_pengganti;
			$delegasi_tugas   = $detail_cuti[0]->delegasi_tugas;
			$split = explode('<br>', $delegasi_tugas);
			
		
			
			$detPengganti 		= $this->Ekin_model->getEditPegawai($id_pengganti);
			$namaPengg    = $detPengganti[0]->nama;
			$nipPengg     = $detPengganti[0]->nip;
			$nama_jabatanPengg  = $detPengganti[0]->nama_jabatan;
			
		

	?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="d-flex justify-content-between flex-wrap">
                <div class="d-flex align-items-end flex-wrap">
                  <div class="mr-md-3 mr-xl-5">
                    <h2>Edit Pengajuan Cuti</h2>
                    <p class="mb-md-0">Your analytics dashboard template.</p>
                  </div>
                  <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Dashboard&nbsp;/&nbsp;</p>
                    <p class="text-primary mb-0 hover-cursor">Cuti Saya</p>
                  </div>
                </div>
                <div class="d-flex justify-content-between align-items-end flex-wrap">
                                   
                </div>
              </div>
            </div>

            <?php
              if($status_edit=='success'){
                echo '  <div class="col-md-12">
                <div class="alert alert-success">
                  <strong>Success</strong>! Data cuti berhasil dirubah
                </div>
              </div>';

              }
            ?>
          

          </div>
		  
        <form method="post" action="<?php echo base_url()?>dashboard/edit_process_pengajuan_cuti/<?php echo $id_pegawai.'/'.$id_cuti;?>" class="input-cuti" id="edit_cuti">  
          <div class="row">
           
          	<div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">DATA PENGAJUAN CUTI</h4>
                  <p class="card-description">
                    Data Pegawai yang Mengajukan Cuti
                  </p>
                  <div class="template-demo">
                        <p><label><strong>Nama</strong></label>
                        <input class="form-control" name="nama" value="<?php echo $nama ;?>" readonly type="text"></p>
                        
                        <p><label><strong>NIP</strong></label>
                        <input class="form-control"  name="nip" type="text" value="<?php echo $nip ;?>" readonly></p>
                        <p><label><strong>Jabatan</strong></label>
                        <input class="form-control"  name="jabatan" type="text" value="<?php echo $nama_jabatan ;?>" readonly></p>
                  </div>
                </div>
              </div>
            </div>
            
            	<div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">PENGGANTI CUTI</h4>
                  <p class="card-description">
                    Data diri pegawai yang menggantikan pegawai yang sedang cuti
                  </p>
                  <div class="template-demo">
                
                      <p><label><strong>Nama</strong></label>
                      <input class="form-control" name="nama_pengganti" id="nama_pengganti" autocomplete="off" required value="<?php echo $namaPengg;?>" type="text">
                       <div class="list_pegawai"></div>
                       </p>
                    
                      <p><label><strong>NIP</strong></label>
                      <input class="form-control"  name="nip_pengganti" id="nip_pengganti"  autocomplete="off" required value="<?php echo $nipPengg;?>"></p>
                       <p><label><strong>Jabatan</strong></label>
                      <input class="form-control" name="jabatan_pengganti" id="jabatan_pengganti" type="text"  autocomplete="off"  value="<?php echo $nama_jabatanPengg;?>"></p>
                  </div>
                </div>
              </div>
            </div>
            
          <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">KETERANGAN CUTI</h4>
                  <p class="card-description">
                    Detail data cuti
                  </p>
                  <div class="template-demo">
                   
                      <p><label><strong>Jenis Cuti</strong></label><br>
                       
					   <?php
                        for($a=0; $a < count($listCuti); $a++)
                        {
                          if($jns_cuti == $listCuti[$a]->id)
                          {
                            $checked = 'checked';
                          }else{
                            $checked = '';
                          }
							
                            echo ' <input type="radio" name="jns_cuti" class="jns_cuti" value="'.$listCuti[$a]->id.'" '.$checked.'>
							               '.$listCuti[$a]->nama.' &nbsp; &nbsp;';
                        }
                       ?>
                       
                      </p>
                      <br>
                    
                      <p><label><strong>Lama (hari cuti)</strong></label>
                      <input type="number" class="form-control" name="hari_cuti"  id="hari_cuti"  style="width:80px;" value="<?php echo $hari_cuti;?>"></p>
                       <p><label><strong>Tanggal </strong> (tgl-bulan-tahun)</label><br>
                            <input type="text" name="date_from" id="date_from" value="<?php echo format_view($tgl_dari);?>" class="form-control" autocomplete="off" style="width:150px; margin-right:10px; display:inline-block" placeholder="tanggal dari" required>
                            <input  type="text" id="date_to" name="date_to"  value="<?php echo format_view($tgl_sampai);?>"  class="form-control" autocomplete="off" style="width:150px; display:inline-block"  placeholder="tanggal sampai" required>
                      
                      </p>
                      
                      
                      <p><label><strong>Alasan</strong></label>
                      <input class="form-control" name="alasan" autocomplete="off" type="text" value="<?php echo $alasan;?>" required></p>
                      
                      <p><label><strong>Alamat Selama Cuti </strong></label>
                      <input class="form-control" name="alamat" autocomplete="off" type="text" value="<?php echo $alamat_cuti;?>" required></p>
                      
                      
                      <p><label><strong>No Telepon yang dapat dihubungi  </strong></label>
                      <input class="form-control" style="width:30%;" name="no_tlp" autocomplete="off" value="<?php echo $no_tlp;?>" type="text" required></p>
                  </div>
                </div>
              </div>
            </div>
            
            
           <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">PENDELEGASIAN TUGAS</h4>
                  <p class="card-description">
                    Tugas dan tanggung jawab yang akan dilimpahkan ke pegawai pengganti selama cuti (min 3)
                  </p>
                  <div class="template-demo">
                  <table width="100%">
                  
								         <?php
                                  
                                   for($d=0; $d < count($split); $d++)
                                     {
                                         $tugas = $split[$d];
                                         $n = $d+1;
                                         
                                         echo '<tr>
                                                     <td>'.$n.'.</td>
                                                     <td> <input class="form-control" name="tugas'.$n.'" value="'.$tugas.'" type="text"></td>
                                                  </tr>';
                                         
                                     }
                                  ?>
                                       
                                  
                                  <tr height="80">
                                     <td>&nbsp;</td>
                                     <td>  
                                     <button class="btn btn-success" type="submit">Simpan</button>
                                      <button class="btn btn-light" type="reset">Cancel</button></td>
                                  </tr>
                               </table>
                          </div>
                    </div>
                  </div>
                </div>
                  
            </form>
        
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
  <script src="<?php echo NEW_JS_PATH;?>off-canvas.js"></script>
  <script src="<?php echo NEW_JS_PATH;?>hoverable-collapse.js"></script>
  
    
  <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <script>
  $( function() {
  	 $( "#date_from" ).datepicker({ minDate: "-1M -10D", maxDate: "+3M +10D", dateFormat:'dd-mm-yy' });
	 $( "#date_to" ).datepicker({ minDate:"-1M -10D", maxDate: "+3M +10D", dateFormat:'dd-mm-yy'  });
  } );




   $(document).ready(function(e) {
		
	   $("#nama_pengganti").keydown(function(){
		   
			$(".list_pegawai").show();
			var keyword = $(this).val();


      $('#edit_cuti').submit(function() {
       // alert("test");
            $("#loading").show();
                  // $.ajax({
                  //     type: 'POST',
                  //     url: $(this).attr('action'),
                  //     data: $(this).serialize(),
                  //     success: function(data) {
                  //       //window.location.reload();
                  //     }
                  // })
                  // return false;
             // });

        });
			
			
              
			$.ajax({
				
				type:"POST",
				dataType:"html",
				url:"<?php echo base_url();?>cuti/ajaxSearchPegawai",
				data:"keyword="+keyword,
				success:function(msg){
				   $(".list_pegawai").html(msg);
				}
				
			});
			
		});
		
		
		
		$(".pilih").change(function(){	
			var id_pegawai = $(this).val();
			$(".list_pegawai").hide();
			
		});



		$("#date_from").change(function(){
        
        var hari_cuti = $("#hari_cuti").val();
        var tgl_from  = $(this).val();
        
        $.ajax({
            
            type:"POST",
            dataType:"html",
            url:"<?php echo base_url();?>cuti/ajax_add_date",
            data:"hari_cuti="+hari_cuti+"&tgl_from="+tgl_from,
            success:function(msg){
              $("#date_to").val(msg);
            }
          
        });
			
		});
		
		
		$("#hari_cuti").click(function(){
			
			var num = $(this).val();
			
			if(num == 1)
			{
				document.getElementById('date_to').disabled = true;
			}else{
				document.getElementById('date_to').disabled = false;
			}
			
		});
		
		


	});	
	
</script>

</body>
</html>
