<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Admin_usergroup  extends CI_Controller {
	
public function __construct()
	{
		parent :: __construct();
		$this->load->model('Ekin_model');
		//$this->db = $this->load->database('ekin', true);
		$this->load->model('Laporan_model');
		$this->load->model('master_model');
		$this->load->model('Absensi_model');
		$this->Ekin_model->cekSessionLogin();
		$this->load->helper('text');
    }
	
	function index()
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$data['datalist']  = $this->master_model->getListUserGroup();	
		$this->load->view('usergroup/main', $data);
	}
	
	function insert_process()
	{
		
		$ug_name    = $this->input->post('ug_name');
		$ket = $this->input->post('ket');
		
		$data= array(
		  'usergroup_name' => $ug_name,
		  'keterangan' => $ket
		);
		
			
		$this->db->insert('usergroup', $data);
		redirect('admin/admin_usergroup/index');
	}
	
	
	function edit_process()
	{
		
		
		$ug_name    = $this->input->post('ug_name');
		$ug_id    = $this->input->post('ug_id');
		$ket = $this->input->post('ket');
		
		$data= array(
		  'usergroup_name' => $ug_name,
		  'keterangan' => $ket
		);
		
		$this->db->where('usergroup_id', $ug_id);	
		$this->db->update('usergroup', $data);
		redirect('admin/admin_usergroup/index');
	}
	
	function hak_akses($usergroup_id, $usergroup_name)
	{
		
		$data['datalist_menu']  = $this->master_model->getAllMenu();
		$this->load->view('usergroup/hak_akses', $data);
		
		
	}
	
	function update_hak_akses($menu_id, $usergroup_id, $akses, $usergroup_name)
	{
	   	
		if($akses==1)
		{
			//dizinkan
				$data= array(
				  'id_menu' => $menu_id,
				  'id_group' => $usergroup_id,
				  'flag'=>1
				);
				
					
				$this->db->insert('usergroupmenu', $data);
				
		}else{
			//tidak dizinkan
			
			$this->db->where('id_menu', $menu_id);
			$this->db->where('id_group', $usergroup_id);	
			$this->db->delete('usergroupmenu');
			
		}
		
		redirect('admin/admin_usergroup/hak_akses/'.$usergroup_id.'/'.$usergroup_name);
	}
	
	
	function usergroup_user($usergroup_id)
	{
		
		$data['usergroup_list']  = $this->master_model->getListUserGroup();
		$data['datalist']  = $this->master_model->getUserInGroup($usergroup_id);
		$this->load->view('usergroup/usergroup_user', $data);
	}
	
	function update_usergroup_user($usergroup_id_url)
	{
		
		$usergroup_id = $this->input->post('usergroup_id');
		$id_pegawai   = $this->input->post('id_pegawai');
		
		for($a=0; $a < count($id_pegawai); $a++)
		{
			
			$id_group = $usergroup_id[$a];
			$this->db->where('id_pegawai', $id_pegawai[$a]);
			$this->db->set('usergroup', $id_group);	
			$this->db->update('mst_pegawai');

		}
		
		redirect('admin/admin_usergroup/usergroup_user/'.$usergroup_id_url);
		
	}
	
	
	
}

?>
