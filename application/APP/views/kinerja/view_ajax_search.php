	
		<script>
		  $(document).ready(function(e) {
				$(".btn-pilih").click(function() {
					
					  var dataget   = $(this).attr('id');
					  var splitdata = dataget.split(" - ");
					  var nama_kegiatan = splitdata[0];
					  waktu_efektif = splitdata[1];
					 
					 $("#nama_aktifitas").val(dataget);
					 
					  $(".closemodal").trigger("click");
					  $("#waktu_efektif").html(waktu_efektif+" menit");
					  $("#jam_mulai").focus();
				  });
			})
		</script>
		
        <table>
          <tr>
             <th>No</th>
             <th>Nama Aktifitas</th>
            
          </tr>
      
        <?php
		for($a=0; $a < count($list_kegiatan); $a++)
		{
				$id 			= $list_kegiatan[$a]->id;
				$nama_kegiatan  = $list_kegiatan[$a]->nama_kegiatan;
				$waktu 			= $list_kegiatan[$a]->waktu;
				
					
				echo '<tr>
						 <td>'.($a+1).'</td>
						 <td> 
						 <a href="#" class="btn-pilih" id="'.$nama_kegiatan.' - '.$waktu.'">'.$nama_kegiatan.' &nbsp;
						 ( '.$waktu.' menit )
						 </a>
					   </td>
				   </tr>';
	    }
		
		?>
        
          </table>
