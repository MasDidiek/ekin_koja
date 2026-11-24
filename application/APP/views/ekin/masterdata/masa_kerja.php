	<?php 
        $this->load->view('penggajian/master/header');
		$modul=$this->uri->segment(3);
		$menuid=$this->uri->segment(4);
    ?>
   
        
	<div class="content-wrapper">
        <section class="content-header">
            <h1>
                Master Data
                <small>Master <?php echo ucwords($modul);?></small>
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
              <h3 class="box-title">Master <?php echo ucwords($modul);?></h3>

            </div>
           
        
            <div class="box-body">
             <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                        <th>No.</th>
                        <th>Masa Kerja</th>
                        <th>Action</th>	
                        </tr>
                    </thead>
                    <tbody class="get_customer">
                        <?php

                          for ($a=0; $a < count($datalist) ; $a++) { 
                              # code...
                                $id      = $datalist[$a]->id;
                                $nama    = $datalist[$a]->masa_kerja;
              
      

                        ?>
                        <tr>
                            <td><?php echo ($a+1);?></td>
                            <td> <?php echo $nama ;?> &nbsp; tahun</td>
                            <td>
                               <a href="<?php echo PENGGAJIAN;?>edit_data/jabatan<?php echo $id ;?>">
                                    Edit
                                </a>
                            </td>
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

  
  
    <?php   $this->load->view('penggajian/master/footer'); ?>
