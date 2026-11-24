
    
    <script>
 
   $(document).ready(function(e) {
      		$(".btn-choose").click(function(e) {
					var id = $(this).val();
					$("#pilihan"+id).html("sedang menyimpan...");
					
						$.ajax({
							type: "POST",
							dataType: "html",
							url: "<?php echo MAIN_URL ;?>pengaturan/add_aktifitas",
							data:"id_aktifitas="+id,
							success: function(msg){
								$("#pilihan"+id).html(msg);
								$("#pilihan"+id).removeClass("btn-choose");
								$("#pilihan"+id).addClass("info_sukses");
								//$(this).addClass("btn-inverse-success");
								//$(this).html(msg);
								
							}
						});
				
                });
		
	});
 </script>
    
    
    <table id="recent-purchases-listing" class="table">
      <thead>
       <tr>
             <th>No</th>
             <th>Nama Aktifitas</th>
             <th>Action</th>
        </tr>
      </thead>
      <tbody id="data_search">
		
		<?php	 
		for($a=0; $a < count($list_kegiatan); $a++)
		{
				$id = $list_kegiatan[$a]->id;
				$nama_kegiatan = $list_kegiatan[$a]->nama_kegiatan;
				$waktu = $list_kegiatan[$a]->waktu;
			
				echo '
				  
				   <tr>
					<td>'.($a+1).'</td>
					<td> '.$nama_kegiatan .' ('.$waktu.')</td>
					<td style="text-align:center">
					   <button type="button" name="pilihan" id="pilihan'.$id.'" class="btn btn-info btn-choose" value="'.$id.'">Tambahkan</button>
					</td>
				  </tr>';
		}?>
        </tbody>
   </table>