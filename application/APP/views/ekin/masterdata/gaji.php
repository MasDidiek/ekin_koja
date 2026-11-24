	<?php 
        $this->load->view('penggajian/master/header');
		$modul=$this->uri->segment(3);
		$menuid=$this->uri->segment(4);
    $info=$this->uri->segment(5);
		
		$id_masa_kerja = $masa_kerja[0]->id;
		$masakerja = $masa_kerja[0]->masa_kerja;
    ?>
   <style>
.alert {
    padding: 20px;
    background-color: #6ABD6E;
    color: white;
}

.closebtn {
    margin-left: 15px;
    color: white;
    font-weight: bold;
    float: right;
    font-size: 22px;
    line-height: 20px;
    cursor: pointer;
    transition: 0.3s;
}

.closebtn:hover {
    color: black;
}
</style>
        
	<div class="content-wrapper">
        <section class="content-header">
            <h1>
                Master Data
                <small>Master  <?php echo ucwords($modul);?></small>
            </h1>
            <ol class="breadcrumb">
                <li><a href="<?php echo base_url();?>admin/home/index/8"><i class="fa fa-dashboard"></i> Home</a></li>
            </ol>
        </section>
                
  <section class="content">
      <div class="row">
      
        <div class="col-xs-12">
          
          <div class="box">
          
     		<div class="box-header">
              <h3 class="box-title">Master  <?php echo ucwords($modul);?></h3>
          
            </div>
        
            <div class="box-body">
               
            
            <?php

				  for ($a=0; $a < count($datalist_masa_kerja) ; $a++) { 
					  # code...
						$id_ms_kerja      = $datalist_masa_kerja[$a]->id;
						$masa_kerja    = $datalist_masa_kerja[$a]->masa_kerja;
				
						if($id_masa_kerja==$id_ms_kerja)
						{
							$class = 'btn-primary';
						}else{
							$class = 'btn-default';
						}
					 echo '<a href="'.PENGGAJIAN.'Master/gaji/'.$id_ms_kerja.'" class="btn '.$class.' btn-flat" style="margin:3px;">
							'.$masa_kerja.' &nbsp; tahun
					 </a>';
                        
             } ?> 


             <br>  <br>

             <?php if($info=='sukses'){?>
             <div class="alert">
              <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
              <strong>Sukses !! </strong> Data berhasil diupdate.
            </div> 
            <?php } ?>
            <form method="post" name="update" action="<?php echo PENGGAJIAN;?>Master/update_data_penggajian/<?php echo $id_masa_kerja;?>">
             
             <button type="submit" class="btn btn-success pull-right">Update</button>
             <br><br>
             <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                           
                            <th>STATUS</th>
                            <?php
							  for($p=0; $p < count($mst_pendidikan); $p++)
							  {
								 echo ' <th>'.strtoupper($mst_pendidikan[$p]->pendidikan).'</th> ';
							  }
							?>
                           <th>Ket</th>  	
                        </tr>
                       
                    </thead>
                     <tbody>
                     
                     
					 <?php
                          for($s=0; $s < count($mst_status); $s++)
                          {
                        	$id_status = $mst_status[$s]->id;
                        ?>
                     
                            <tr>
                            
                              <td><?php echo $mst_status[$s]->status;?></td>
                               <?php
                                  for($p=0; $p < count($mst_pendidikan); $p++)
                                  {
									  $id_pend = $mst_pendidikan[$p]->id;
									  
									  $Gaji = $this->Mastermodel->getMstGaji($id_masa_kerja, $id_status, $id_pend);
									  
                                     echo ' 
									 <td style="text-align:center">
									  <input type="hidden" name="id_all[]" value="'. $id_status.'/'.$id_pend.'">
									  <input type="text" name="nilai[]" value="'.number_format($Gaji).'" style="width:90px; padding:4px;"  onkeyup = "javascript:this.value=Comma(this.value);">
									  
									  </td> ';
                                  }
                                ?>
                              <td><?php echo $mst_status[$s]->ket;?></td>
                         
                            </tr>
                        
                      <?php  }  ?>
                        
                    </tbody>
                </table>
                </form>
          </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  
<script>

  function Comma(Num) { //function to add commas to textboxes
        Num += '';
        Num = Num.replace(',', ''); Num = Num.replace(',', ''); Num = Num.replace(',', '');
        Num = Num.replace(',', ''); Num = Num.replace(',', ''); Num = Num.replace(',', '');
        x = Num.split('.');
        x1 = x[0];
        x2 = x.length > 1 ? '.' + x[1] : '';
        var rgx = /(\d+)(\d{3})/;
        while (rgx.test(x1))
            x1 = x1.replace(rgx, '$1' + ',' + '$2');
        return x1 + x2;
    }
	
</script>
  
  
    <?php   $this->load->view('penggajian/master/footer'); ?>
