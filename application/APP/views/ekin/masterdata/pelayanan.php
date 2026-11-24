	<?php 
        $this->load->view('spj/master/header');
		$modul=$this->uri->segment(3);
		$menuid=$this->uri->segment(4);
    ?>
   
        
	<div class="content-wrapper">
        <section class="content-header">
            <h1>
                Master Data
                <small>Jenis <?php echo ucwords($modul);?></small>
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
              <h3 class="box-title">Jenis <?php echo ucwords($modul);?></h3>
              <a class="btn btn-info btn-fill pull-right" style="margin-right:5px;"  data-toggle="modal" data-target="#myModal">
              <i class="fa fa-uplodas"></i> Add New </a>

            </div>
     
            <div class="box-body">
            
             <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Action</th>	
                        </tr>
                    </thead>
                    <tbody class="get_customer">
                        <?php

                          for ($a=0; $a < count($datalist) ; $a++) { 
                              # code...
                                $id      = $datalist[$a]->id_pelayanan;
                                $nama    = $datalist[$a]->name;
                        ?>
                        
                        <tr>
                            <td style="text-align:center"><?php echo ($a+1);?></td>
                           
                           
                           <form method="post" name="update" action="<?php echo SPJ;?>Master/update_pelayanan/<?php echo $id ;?>">
                             <td>
                                <input type="text" name="name" value="<?php echo $nama ;?>" />
                                <input type="hidden" name="id" value="<?php echo $id ;?>" />
                            </td>
                           
                   
                            <td style="text-align:center">
                               <button type="submit"  class="btn btn-success btn-xs">
                                    Update Name
                                </button>
                            </td>
                           </form>
                        </tr>
                       
                       <?php } ?> 
                        
                    </tbody>
                </table>
                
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
  
  <div class="modal fade" id="myModal" role="dialog">
        <div class="modal-dialog">
          <div class="modal-content" style="z-index:999">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal">&times;</button>
              <h4 class="modal-title">Tambah <?php echo ucwords($modul);?></h4>
            </div>
                <form action="<?php echo SPJ;?>Master/insert_layanan" method="post">
                    <div class="modal-body">
                    
                        <div class="form-group">
                            <label>Layanan</label>
                            <input type="text" name="name"  class="form-control">
                        </div>
                  
                    </div>
                    <div class="modal-footer">
                		<input type="submit" class="btn btn-info btn-fill pull-right" value="Simpan" id="save">
                    	<button type="button" class="btn btn-default" data-dismiss="modal" style="margin-right:5px;">Tutup</button>
                    </div>
                </form>
          </div>
        </div>
 	</div>
   
  
    <?php   $this->load->view('penggajian/master/footer'); ?>
