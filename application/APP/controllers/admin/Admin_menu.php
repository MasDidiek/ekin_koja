<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Admin_menu  extends CI_Controller {
	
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
		
		$data['datalist_menu']  = $this->master_model->getMainMenu();
		$this->load->view('menu/main', $data);
	}
	
	function submenu($menu_id)
	{
		
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
	
		
		$data['datalist_menu']  = $this->master_model->getSubMenu($menu_id);
		$data['main_menu_name']  = $this->master_model->getMenuName($menu_id);
		$this->load->view('menu/submenu', $data);
	}
	
	
	
	function insert_process_main_menu()
	{
		$menu_name    = $this->input->post('menu_name');
		$menu_link = $this->input->post('menu_link');
		$menu_icon = $this->input->post('menu_icon');
		$Sort      = $this->input->post('sort');
		
		$data= array(
		  'menu_name' => $menu_name,
		  'menu_link' => $menu_link,
		  'menu_icon' => $menu_icon,
		  'sort' => $Sort,
		);
		
			
		$this->db->insert('mst_menu', $data);
		redirect('admin/admin_menu/index');
	}
	
	function insert_process_submenu($menu_id)
	{
		$menu_name    = $this->input->post('menu_name');
		$menu_link = $this->input->post('menu_link');
		$menu_icon = $this->input->post('menu_icon');
		$Sort      = $this->input->post('sort');
		
		$data= array(
		  'menu_name' => $menu_name,
		  'menu_link' => $menu_link,
		  'menu_icon' => $menu_icon,
		  'parent_id' => $menu_id,
		  'sort' => $Sort,
		);
		
			
		$this->db->insert('mst_menu', $data);
		redirect('admin/admin_menu/submenu/'.$menu_id);
	}
	
	
	function delete_main_menu($menu_id)
	{
		
		$this->db->where('menu_id', $menu_id);
		$this->db->delete('mst_menu');
		redirect('admin/admin_menu/index');
	}
	
	function update_sort()
	{
		
		//print_array($this->input->post());
		
		$menuID = $this->input->post('menu_id');
		$Sort = $this->input->post('sort');
		
		for($a=0; $a < count($menuID); $a++)
		{
			$this->db->where('menu_id', $menuID[$a]);
			$this->db->set('sort', $Sort[$a]);
			$this->db->update('mst_menu');
			
		}
		
		redirect('admin/admin_menu/index');
		
		
	}
	
	
	
	function update_sort_submenu($menu_id)
	{
		
		$menuID = $this->input->post('menu_id');
		$Sort   = $this->input->post('sort');
		
		for($a=0; $a < count($menuID); $a++)
		{
			$this->db->where('menu_id', $menuID[$a]);
			$this->db->set('sort', $Sort[$a]);
			$this->db->update('mst_menu');
			
		}
		
		redirect('admin/admin_menu/submenu/'.$menu_id);
			
	}
	
	
}



?>