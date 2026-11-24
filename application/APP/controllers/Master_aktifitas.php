<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Master_aktifitas  extends CI_Controller {
public function __construct()
	{
		parent :: __construct();
		$this->load->model('Ekin_model');
		$this->load->model('master_model');
		$this->Ekin_model->cekSessionLogin();
  }

	function index()
	{

	  $id_user   = $this->session->userdata('id_user');
	  $usergroup = $this->session->userdata('usergroup');
	  $id_validator_session = $this->session->userdata('id_validator_session');
	  if($id_validator_session=='')
	  {
		  $id_validator_session = $id_user;
	  }
	  
	  $from   = $this->uri->segment(3);
		
	  if($from =='')
	  {
		$offset = 0;
	  }else{
		$offset = $from;
	  }
	  
	  $limit = 100;
	  $this->load->library('pagination');
	  $config['base_url']   = base_url().'master_aktifitas/index/';
	  $config['total_rows'] = $this->master_model->num_aktifitas();
	  $config['per_page']   = $limit;
	  
	  $DataListAktifitas		= $this->master_model->getDataListAktifitas($limit, $offset);
	  $data['ListAktifitas'] = $DataListAktifitas;
	  $data['page'] 		= $this->pagination->initialize($config);
	  $data['menu']         = $this->master_model->getMenu($usergroup);
	  $this->load->view('master_aktifitas/main', $data);

	}
	
	
	
	function insert_new_aktifitas()
	{
			$nama = $this->input->post('nama_aktifitas');
			$waktu = $this->input->post('waktu_efektif');
			
				$array = array(
	  		     'nama_kegiatan' =>$nama,
	  		     'waktu' =>$waktu,
	  		    );
	  		    
				
			$this->db->insert('mst_kegiatan', $array);
			
			
			redirect('master_aktifitas/index');
	}
	
	
	
	function ajaxSearchAktiftias()
	{
		$keyword = $this->input->post('keyword');
		$new_key = strtolower($keyword);
		if($keyword <> '')
		{
			$sql = "SELECT * FROM mst_kegiatan WHERE lower(nama_kegiatan) like '%$new_key%' ORDER BY nama_kegiatan ASC limit 10";
			$qry = $this->db->query($sql);
			$ListAktifitas = $qry->result();
			
			echo '
				<table class="table table-bordered table-hover">
					<thead>
						<tr>
							<th style="text-align:center">#</th>
							<th>Nama Aktivitas</th>
							<th style="text-align:center">Waktu Efektif</th>					
							<th style="text-align:center">Action</th>
						</tr>
					</thead>
					<tbody>';
					
			
					for ($i=0; $i < count($ListAktifitas); $i++) {
					
						$id 			= $ListAktifitas[$i]->id;
						$nama_kegiatan  = $ListAktifitas[$i]->nama_kegiatan;
						$waktu 		    = $ListAktifitas[$i]->waktu;
						
						
						echo '
							<tr>
							<td style="text-align:center">'.($i+1).'</td>
							<td style="text-align:left">'.$nama_kegiatan.'</td>
							<td style="text-align:center">'.$waktu.'</td>
							<td style="text-align:center">
							<a href="'.EKIN.'master_aktifitas/edit/'.$id.'" class="btn-nilai">Edit </a> 
							
							</td>
						</tr>';
					 }
					echo '</tbody>
				</table>';
			

		}else{
			
             echo 'data not found';

		}

	}
	
	
	
	function edit($id)
	{
	    
	  $id_user   = $this->session->userdata('id_user');
	  $usergroup = $this->session->userdata('usergroup');
	 
	  $data['ListAktifitas'] = $this->master_model->getDataEdit($id);
	  $data['menu']         = $this->master_model->getMenu($usergroup);
	  $this->load->view('master_aktifitas/edit', $data);
	}
	
	
	function save_edit($id)
	{
	  
	    	$nama = $this->input->post('nama');
	  		$waktu = $this->input->post('waktu');
	  		
	  		
	  		$array = array(
	  		     'nama_kegiatan' =>$nama,
	  		     'waktu' =>$waktu,
	  		    );
	  		    
	  		    $this->db->where('id', $id);
	  		    $this->db->update('mst_kegiatan', $array);
	  		    
	  		    
	  		    redirect('master_aktifitas/index');
	}
	
	

}




?>