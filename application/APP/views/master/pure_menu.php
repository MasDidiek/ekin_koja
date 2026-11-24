 <?php
 			    $id_pegawai = $this->session->userdata('id_user');
				$tahun 		= $this->session->userdata('periode_tahun');
				$bulan 		= $this->session->userdata('periode_bulan');
				$nip = $this->session->userdata('nip');
				$nama = $this->session->userdata('nama');
 				
				$profilePegawai     = $this->Ekin_model->getEditPegawai($id_pegawai);
				$photo 			    = $profilePegawai[0]->photo;
				$nama_jabatan 			    = $profilePegawai[0]->nama_jabatan;
				
				
				if ($photo <> '')
				{
					$image = $photo;
				}else{
					$image = 'dummy.jpg';
				}
				
				//print_array($profilePegawai);
 ?>
 
    <div id="menu">
        <div class="pure-menu">
            <a class="pure-menu-heading" href="#" style="padding:0.6em">
             <i class="fa fa-bar-chart" aria-hidden="true"></i>  EKINERJA
            </a>

			<div class="left-profile">
           			 <img src="<?php echo base_url();?>uploads/photo/<?php echo $image;?>">
            <br>
            		<?php echo $nama;?><br>
                   <small> <?php echo $nip;?></small><br>
                   
                   <span style="font-size:12px; font-style:italic"><?php echo $nama_jabatan;?></span>
                    
            </div>

            <ul class="pure-menu-list">
                     
				<?php
                
                         $cont = $this->uri->segment(1);
                    
                         for($a=0; $a < count($menu); $a++)
                         {
                             $menu_id = $menu[$a]->menu_id;
                             $menu_name = $menu[$a]->menu_name;
                             $menu_link = $menu[$a]->menu_link;
                             $menu_icon = $menu[$a]->menu_icon;
                             
                             $expl = explode("/", $menu_link);
                             $link_menu = $expl[0];
                             
                             if($cont == $link_menu)
                             {
                                 $class= 'pure-menu-selected';
                             }else{
                                 $class= '';
                             }
                             
                            
							 echo ' <li class="pure-menu-item '.$class.'"><a href="'.base_url().$menu_link.'" class="pure-menu-link">
							 			<i class="fa '.$menu_icon.'"></i> &nbsp;  '.$menu_name.'</a>
									</li>';
                         }
                        
                        ?>
                        
                      
               
            </ul>
        </div>
    </div>