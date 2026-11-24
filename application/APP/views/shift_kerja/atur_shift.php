
<style>

.calendar table{
	border:2px solid #72C0D8;
}

 .calendar tr th{
	 background:#E5F7FC;
	 color:#FFF;
	  padding:10px;
	   width:50px;
	 text-align:right;
	 border:1px solid #F3FCFF;
	 color:#217CAF;
 }
 
  .calendar tr td{
	 background:#FFF;
	 padding:5px 10px;
	 border:1px solid #E5F7FC;
	 width:50px;
	 height:60px;
	 text-align:right;
	 font-size:12px;
	 vertical-align:top;
 }
 
 
 .shiftname{
	 font-size:10px;
	 background:#51B8D3;
	 color:#FFF;
	 border:none;
	 padding:1px 8px;
	 border-radius:5px;
 }
td span{
	font-size:22px;
	font-weight:bold;
	color:#4B4949;
	text-align:right;
}
 .calendar{
	 width:95%;
	 height:100%;
	 background:#FFF;
	 margin:0 auto;
 }
 
 .right-div{
	 width:97%;
	 height:100%;
	 margin:0 auto;
 }

 .work-day{
	 cursor:pointer;
	 background: #1B62A4 !important;
	 color:#F9F8F8  !important;
	 border:none;
	 width:50px;
 }
 
.work-day:hover{
	 background: #42A0C7 !important;
 }
 
 
 .off-day{
	  background: #EB7274;
	  border:none;
	   color:#F9F8F8  !important;
	   width:50px;
 }
 
 
 
 .off-day:hover{
	  background: #E44A4C  !important;

 }
 .list-shift-master
 {
	 background:#FFF;
	 height:auto;
	 width:auto;
	 margin-top:10px;
	 margin-left:20px;
 }
 
 
 .shiftlist, .shiftlist_insert_new{
	background:#FFF;
	border:1px solid #F5B16D;
	display:inline-block;
	cursor:pointer;
	color:#E88C18 !important;
	font-family:Arial;
	font-size:16px;
	font-weight:bold;
	width:23%;
	padding:10px 24px;
	text-decoration:none;
	text-align:center;
	margin:5px;
	border-radius:2px;
 }
 
  .shiftlist:hover{
	  	 border:1px solid #308429;
	  background:#EAFFEC !important;
	  color:#32762B !important;
	
	  
  }
  
  .shift-active{
	  border:1px solid #308429;
	  background:#EAFFEC !important;
	  color:#32762B !important;
  }
  .shiftlist span{
	  font-size:11px;
	  color:#26782D;
  }
</style>


<?php
	
	$tahun 		= $this->session->userdata('periode_tahun');
	$bulan 		= $this->session->userdata('periode_bulan');
	
	if($bulan=='')
	{

		 $bulan = date('m');
		 $tahun = date('Y');
	}

	if(strlen($bulan) == 1)
	{
		$bulan = '0'.$bulan;
	}
	
	 
	 $tgl   = $tahun.'-'.$bulan.'-01';
	 
	 $day   = date('l', strtotime($tgl));
	 $lasDay = date('t', strtotime($tgl));
	 
	 $bulan_tahun = $bulan.'-'.$tahun;
	
	 switch ($day) {
	  case 'Sunday':
		$hari_ke =1;
		break;
	  case 'Monday':
		 $hari_ke =2;
		break;
	  case 'Tuesday':
		$hari_ke =3;
		break;
	  case 'Wednesday':
		$hari_ke =4;
		break;
	  case 'Thursday':
		$hari_ke =5;
		break;
	  case 'Friday':
		$hari_ke =6;
		break;
	  default:
		$hari_ke =7;
	} 


$detailPegawai = $this->Pegawai_model->getDetailDataPegawai($id_pegawai);

$nama = $detailPegawai[0]->nama;
$nip = $detailPegawai[0]->nip;
$jabatan = $detailPegawai[0]->jabatan;
$puskesmas = $detailPegawai[0]->puskesmas;


?>

<div class="calendar">
	
    <div class="detail-pegawai">
    <strong> <?php echo $nama;?></strong> <br><?php echo $nip;?> 
     <br><?php echo $jabatan;?> - <?php echo $puskesmas;?> 
    </div>
 
    <h3>
    <?php echo getBulan($bulan); ?> <?php echo $tahun;?>
    </h3>
    <br>
    <table width="100%">
    	<tr>
         <th>MIN</th>
            <th>SEN</th>
            <th>SEL</th>
            <th>RAB</th>
            <th>KAM</th>
            <th>JUM</th>
            <th>SAB</th>
           
        </tr>
        
      
        <tr>
        	<?php
			  $firstday = 0;
			  for($a=0; $a < 7; $a++)
			  {
				  $date = $a+1;
				  
				  
				  if($date >=$hari_ke){
					    $color = '#000';
					    $firstday = $firstday+1;
					    $shift = $this->Shift_model->getShiftPerhari($id_pegawai, $firstday, $bulan_tahun);
						
						 if($shift=='OFF'){
							   $class_color = 'off-day';
						  }else{
							   $class_color = 'work-day';
						  }
						  
						  
					    echo '<td><span style="color:'.$color.'">'.$firstday.'</span><br> 
						<button class="edit-shift '.$class_color.'" type="button" value="'.$shift.'/'.$firstday.'/'.$bulan_tahun.'">'.$shift.'</button></td>';
				  }else{
					   $color = '#CCC';
					    echo '<td><span style="color:'.$color.'"></span> </td>';
				  }
				 
			  }
			  
			 
			?>
             
        </tr>
        
         
        <tr>
        	<?php
			  $newDate = $firstday;
			  for($a=0; $a < 7; $a++)
			  {
				  $newDate = $newDate+1;
				  
				  $shift = $this->Shift_model->getShiftPerhari($id_pegawai, $newDate, $bulan_tahun);
				  
				 if($shift=='OFF'){
							   $class_color = 'off-day';
						  }else{
							   $class_color = 'work-day';
						  }
				  
				  echo '<td><span>'.$newDate.'</span> <br> <button  type="button" class="edit-shift '.$class_color.'" value="'.$shift.'/'.$newDate.'/'.$bulan_tahun.'">'.$shift.'</button></td>';
			  }
			  
			 
			?>
             
        </tr>
        
        
         <tr>
        	<?php
			  $newDate = $newDate;
			  for($a=0; $a < 7; $a++)
			  {
				  $newDate = $newDate+1;
				   $shift = $this->Shift_model->getShiftPerhari($id_pegawai, $newDate, $bulan_tahun);
				  if($shift=='OFF'){
							   $class_color = 'off-day';
						  }else{
							   $class_color = 'work-day';
						  }
				 echo '<td><span>'.$newDate.'</span> <br> <button  type="button" class="edit-shift '.$class_color.'" value="'.$shift.'/'.$newDate.'/'.$bulan_tahun.'">'.$shift.'</button></td>';
			  }
			  
			 
			?>
             
        </tr>
        
          <tr>
        	<?php
			   $newDate = $newDate;
			  for($a=0; $a < 7; $a++)
			  {
				  $newDate = $newDate+1;
				   $shift = $this->Shift_model->getShiftPerhari($id_pegawai, $newDate, $bulan_tahun);
				  if($shift=='OFF'){
							   $class_color = 'off-day';
						  }else{
							   $class_color = 'work-day';
						  }
				 echo '<td><span>'.$newDate.'</span> <br> <button  type="button" class="edit-shift '.$class_color.'" value="'.$shift.'/'.$newDate.'/'.$bulan_tahun.'">'.$shift.'</button></td>';
			  }
			  
			 
			?>
             
        </tr>
        
         <tr>
        	<?php
			 
			   $newDate = $newDate;
			  for($a=0; $a < 7; $a++)
			  {
				  $newDate = $newDate+1;
				   $shift = $this->Shift_model->getShiftPerhari($id_pegawai, $newDate, $bulan_tahun);
				  if($shift=='OFF'){
							   $class_color = 'off-day';
						  }else{
							   $class_color = 'work-day';
						  }
				 echo '<td><span>'.$newDate.'</span> <br> <button  type="button" class="edit-shift '.$class_color.'" value="'.$shift.'/'.$newDate.'/'.$bulan_tahun.'">'.$shift.'</button></td>';
			  }
			  
			 
			?>
             
        </tr>
        
    

    
    
    
    </table>
   

</div>

<div class="right-div">
	
    <div class="list-shift-master">
    <?php
	//print_array($master_shift);
	  /*for($i=0; $i < count($master_shift); $i++){
		  
		    $id = $master_shift[$i]->id;
			$shiftID = $master_shift[$i]->shift;
			$name = $master_shift[$i]->name;
			$jam_masuk = $master_shift[$i]->jam_masuk;
			$jam_pulang = $master_shift[$i]->jam_pulang;
			
		
		  
		  echo '<a class="shiftlist">
		  	'.$name.' <br>
			<span>'.$jam_masuk.' - '.$jam_pulang.'</span>
		  	</a>';
	  }*/
	?>
     		
    </div>

</div>

<script>

 $(document).ready(function(e) {
    $(".edit-shift").click(function(e) {
        var data_shift = $(this).val();
		var id_pegawai = '<?php echo $id_pegawai;?>';

		$(".list-shift-master").html('<img src="<?php echo base_url();?>assets/images/new_loading.gif" width="50">');

		$.ajax({
			type: "POST",
			dataType:"html",
			data: "data_shift="+data_shift+"&id_pegawai="+id_pegawai,
			url:"<?php echo base_url();?>shift_kerja/ajax_edit_shift_harian",
			success: function(msg){
				  $(".list-shift-master").html(msg);
					
				}
			
			
		});
		
    });
	
	
	
	
});
</script>