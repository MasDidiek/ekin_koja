<style>
	.pagination{text-align:right; padding:20px 0 8px 0; font-family:Verdana, Geneva, sans-serif; font-size:10px; margin-right:20px}
	.pagination a{padding:5px 10px; color:#FFF; text-decoration:none; background:#312716; border:1px solid #FFF; margin-left:-3px; font-size:12px; border-radius:5px; border:none;}
	.pagination a.number{ text-decoration:none}
	.pagination a.current{background:#ff024f; color:#FFF !important;}
	.pagination a:hover, div.pagination a:active { color: #FFF; text-decoration:none; background:#ff024f;}
</style>

	<?php

        $this->load->view('admin/master/header');

        $this->load->view('admin/master/menu');

        $menuid = $this->uri->segment(4);

    ?>

    

    

    <script type="text/javascript" src="http://code.jquery.com/jquery-1.6.min.js"></script>

    <link type="text/css" href="<?php echo base_url();?>appinclude/jquery/datepicker/jquery.datepick.css" rel="stylesheet">

    <script type="text/javascript" src="<?php echo base_url();?>appinclude/jquery/datepicker/jquery.datepick.js"></script>

    <script type="text/javascript">

		$(function() {

			$('#popupDatepicker').datepick();

			$('#popupDatepicker1').datepick();

		});

		

		function showDate(date) {

			alert('The date chosen is ' + date);

		}

    </script>

    <script>
		$(function() {
			$(".invoice").click(function(){
				var id_pemesanan = $(this).attr('alt');
				//alert(id_pemesanan);
				//return false;
				
				$.ajax({
						url: "<?php echo base_url().'memberarea/invoice';?>",
						data: "id_pemesanan=" + id_pemesanan,                                             
						success: function(msg){
							$(".reveal-modal").html(msg);
						}
					});						  
			});
		});
	</script>

    



	

	

    <script type="text/javascript" src="<?php echo base_url();?>appinclude/js/jquery.reveal.js"></script>

	<script>

		$(function() {

			$(".edit").click(function(){

				var id = $(this).attr('alt');

				

					$.ajax({

							url: "<?php echo base_url().'admin/admin_transaction/confirm_payment/'.$menuid;?>",

							data: "id_konfirmasi=" + id,                                             

							success: function(msg){

								$(".reveal-modal").html(msg);

							}

						});						  

			});

		});

		

		$(function() {

			$(".kirim").click(function(){

				var id = $(this).attr('alt');

				//alert(id);

				//return false;

					

					$.ajax({

							url: "<?php echo base_url().'admin/admin_transaction/send_order/'.$menuid;?>",

							data: "id_pemesanan=" + id,                                             

							success: function(msg){

								$(".reveal-modal").html(msg);

							}

						});						  

			});

		});

	</script>


			<script>
				$(function() {
					$(".reminder").click(function(){
						var id_reminder = $(this).attr('alt');
						//alert(id_pemesanan);
						//return false;
						
						$.ajax({
								url: "<?php echo base_url().'admin/admin_transaction/reminder/'.$menuid;?>",
								data: "id_pemesanan=" + id_reminder,                                             
								success: function(msg){
									$(".reveal-modal").html(msg);
								}
							});						  
					});
				});
			</script>
            
    

			<div id="confirm_payment" style="display:none"></div>

    

        	<div class="content">

            

               	<div class="action-top">

                    <div class="left">
                        ADMIN LOG
                    </div>

                    <div class="right">
                    
                    </div>

                </div>

                <table style="margin-top:10px;">

                	<thead>

                    	<tr>

                        	<th>

                            	No

                            </th>

                            <th>

                            	Name

                            </th>

                            <th>

                            	Login

                            </th>

                            <th>

                            	Logout

                            </th>
                            
                            <th>

                            	Action

                            </th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php 
                       for($f=0; $f < count($DataLog); $f++)
                       {
                            $id = $DataLog[$f]['id'];
                            $id_admin	 = $DataLog[$f]['id_admin'];
                            $login	 	= $DataLog[$f]['login'];
							$logout	   = $DataLog[$f]['logout'];
							$UserID	   = $DataLog[$f]['UserID'];
							$nama	 	 = $DataLog[$f]['UserName'];
							

                           echo'

                           <tr>

                                <td>
									'.($f+1).'
                                </td>

								<td>

                                    '.$nama.'

                                </td>

                                <td>

									<font color="#999999">

                                    	'.$login.'

									</font>

                                </td>

                                <td class="text-blue">

									<font color="#999999">

                                        '.$logout.'

                                    </font>

								</td>
								
								<td align="center">
									<a href="'.base_url().'admin/useradmin/deleteLog/'.$menuid.'/'.$id.'" class="text-pink">
										<i class="fa fa-trash-o"></i>
									</a>
								</td>


                           </tr>';

                           }?>

                    </tbody>

                    

        		</table>

                

               

                <?php echo "<div class='pagination'".$this->pagination->create_links()."</div>";?>

		</div>

       

      	<?php $this->load->view('admin/master/footer'); ?>