<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>e-kinerja | Puskesmas Kecamatan Cilincing</title>
<link href="<?php echo base_url();?>assets/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/css/master.css"rel="stylesheet">
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<link rel="stylesheet" href="/resources/demos/style.css">
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

  <script>
  $( function() {
 
      from = $( "#from" )
        .datepicker({
          defaultDate: "+1w",
          changeMonth: true,
          dateFormat:"dd-mm-yy",
          numberOfMonths:1
        })
        .on( "change", function() {
          to.datepicker( "option", "minDate", getDate( this ) );
        }),
      to = $( "#to" ).datepicker({
        defaultDate: "+1w",
        changeMonth: true,
        dateFormat:"dd-mm-yy",
        numberOfMonths:1
      })
      .on( "change", function() {
        from.datepicker( "option", "maxDate", getDate( this ) );
      });
 
    function getDate( element ) {
      var date;
      try {
        date = $.datepicker.parseDate( dateFormat, element.value );
      } catch( error ) {
        date = null;
      }
 
      return date;
    }
  } );
  </script>

<style>
 .left-form
 {
	 height:auto;
	 width:55%;
	 padding:20px;
	 float:left;
	 margin-right:15px;
	 border:1px solid #CCC;
 }
 
 .right-form
 {
	 background:#EEF7FD;
	 height:500px;
	 width:45%;
	 padding:20px;
	 float:left;
	  border:1px solid #74B6D7;
 }
 
 .left-form table tr td
 {
	 padding:0;
	 border:none;
	 background:#FFF;
 }
 .form-control
 {
	 width:95%;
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
</style>
</head>
<body>

<div class="sidebar">
	
    <div class="logo">eKinerja</div>
            
            <?php
				  //print_array($this->session->userdata);
				  $nip = $this->session->userdata('nip');
				  $nama = $this->session->userdata('nama');
				  $usergroup = $this->session->userdata('usergroup');
				  $id_user = $this->session->userdata('id_user');
				  $link = $this->uri->segment(1);
				  $funct = $this->uri->segment(2);
					
				
					
				?>
                
       
		<?php $this->load->view('master/sidemenu');?>
  <!--<a class="active" href="#home">Home</a>-->
 
</div>

<div class="content">
  <div class="header-content">
  		Ekinerja Puskesmas Kecamatan Cilincing
  	
     <div class="logout-button"><strong><?php echo $nama;?></strong>  &nbsp; |   &nbsp;  <a href="<?php echo  base_url();?>login/logout" class="logout-a"> <i class="fa fa-power-off"></i> &nbsp; Logout</a></div>
  </div><!--header-content-->
  
  
  <div class="maincontent">
 
  <h3>Buat Pengajuan Cuti </h3>
  
  
  <hr>
  
  		<?php
  		
            $id_pegawai = $detailPegawai[0]->id_pegawai;
            $nama_jabatan = $detailPegawai[0]->nama_jabatan;
            $nama = $detailPegawai[0]->nama;
            $nip = $detailPegawai[0]->nip;
  		?>
        
         
       <form method="post" action="<?php echo base_url()?>cuti/insert_process_pengajuan_cuti/<?php echo $id_pegawai;?>" class="input-cuti">  
          <div class="left-form">
         	<span><strong>DATA PENGAJU CUTI</strong></span>
            <br><br>
            	<table>
                   <tr>
                      <td>Nama</td>
                      <td><input type="text" name="nama"  class="form-control" value="<?php echo $nama ;?>" readonly></td>
                   </tr>
                    <tr>
                      <td>NIP</td>
                      <td><input type="text" name="nip" class="form-control"  value="<?php echo $nip ;?>" readonly></td>
                   </tr>
                   <tr>
                      <td>Jabatan</td>
                      <td><input type="text" name="jabatan" class="form-control" value="<?php echo $nama_jabatan ;?>" readonly></td>
                   </tr>
                 </table>
               <p>&nbsp;</p>
               
             
            
         	   <p><strong>DATA PENGGANTI CUTI</strong></p>
            
                 <table>
                   <tr>
                      <td>Nama</td>
                      <td>
                      	<input type="text" name="nama_pengganti" id="nama_pengganti" autocomplete="off"  class="form-control" placeholder="cari nama">
                        <div class="list_pegawai"></div>
                      </td>
                   </tr>
                    <tr>
                      <td>NIP</td>
                      <td><input type="text" name="nip_pengganti" id="nip_pengganti" class="form-control"  value="" required></td>
                   </tr>
                   <tr>
                      <td>Jabatan</td>
                      <td><input type="text" name="jabatan_pengganti" id="jabatan_pengganti" class="form-control" value=""></td>
                   </tr>
                 </table>
               <p>&nbsp;</p>
                 <table>  
                    <tr>
                      <td>Jumlah (hari cuti) </td>
                      <td>
                           <select name="hari_cuti" class="form-control" id="hari_cuti"  style="width:80px;">
                              
                              <?php
                                for($c=1; $c < 16; $c++)
                                {
                                    echo ' <option value="'.$c.'">'.$c.'</option>';
                                }
                               ?>
                               
                         </select>
                      </td>
                   </tr>
                   
                     <tr>
                      <td>Tanggal </td>
                      <td>
                           <div class="form-group">
                                    <div class="form-line">                                   
                                         <input type="text" name="date_from" id="from" class="form-control"  style="width:150px;" placeholder="tanggal dari" required>
                                         <input  type="text" id="to" name="date_to"  class="form-control"  style="width:150px;"  placeholder="tanggal sampai" disabled>
                               </div>
                            </div>
                      </td>
                   </tr>
                   
                    <tr>
                      <td>Jenis Cuti </td>
                      <td>
                          <select name="jns_cuti" class="form-control" style="width:200px;">
						   <?php
                            for($a=0; $a < count($listCuti); $a++)
                            {
                                echo ' <option value="'.$listCuti[$a]->id.'">'.$listCuti[$a]->nama.'</option>';
                            }
                           ?>
                                              
                           </select>
                      </td>
                   </tr>
                   
                    <tr>
                      <td>Alasan Cuti  </td>
                      <td>
                           <textarea name="alasan" class="form-control" placeholder="tulis alasan cuti disini"  style="font-family:Arial; font-size:14px"  required></textarea>
                      </td>
                   </tr>
                   
                     <tr>
                      <td>Alamat Selama Cuti  </td>
                      <td>
                           <textarea name="alamat" class="form-control" placeholder="alamat selama cuti" style="font-family:Arial; font-size:14px" required></textarea>
                      </td>
                   </tr>
                   
                     <tr>
                      <td>No Telepon yang dapat dihubungi </td>
                      <td>
                          <input type="text" name="no_tlp"  class="form-control"   style="width:250px;" required>
                      </td>
                   </tr>
                   
                     <tr>
                      <td>&nbsp;</td>
                      <td>
                          
                          <button class="btn btn-primary" type="submit">Simpan</button>
                          <button class="btn btn-danger" type="reset">Cancel</button>
                      </td>
                   </tr>
                </table>
            
          
            
              
              
          </div> <!--left-form-->
         <div class="cleaner"></div>

          
    
       </form>
  </div>
  
 
</div>


<script>

   $(document).ready(function(e) {
		
	   $("#nama_pengganti").keydown(function(){
			$(".list_pegawai").show();
			var keyword = $(this).val();
			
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
		
		$("#from").change(function(){
			
			var hari_cuti = $("#hari_cuti").val();
			var tgl_from = $(this).val();
			
			$.ajax({
				
				type:"POST",
				dataType:"html",
				url:"<?php echo base_url();?>cuti/ajax_add_date",
				data:"hari_cuti="+hari_cuti+"&tgl_from="+tgl_from,
				success:function(msg){
				   $("#to").val(msg);
				}
				
			});
			
		});
		
		
		$("#hari_cuti").click(function(){
			
			var num = $(this).val();
			
			if(num == 1)
			{
				document.getElementById('to').disabled = true;
			}else{
				document.getElementById('to').disabled = false;
			}
			
		});
		
		
		
		
		
    
	});

</script>

</body>
</html>
