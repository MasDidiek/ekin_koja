<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Validator extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Ekin_model');
		$this->load->model('master_model');
		$this->load->model('pegawai_model');


		//$this->Ekin_model->cekSessionLogin();
	}

	function index()
	{


		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$status       = $this->session->userdata('status_pegawai');

		$data['menu']         = $this->master_model->getMenu($usergroup);
		$data['datalist'] = $this->Ekin_model->select_in('validator', '*', ' WHERE level > 0 order by id ASC');



		$this->load->view('validator/main', $data);
	}

	function list_bawahan($id_validator)
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$data['data_pegawai'] = $this->Ekin_model->getDataPegawaiByValidator($id_validator);

		//print_array($data['data_pegawai']);
		$data['menu']         = $this->master_model->getMenu($usergroup);
		$this->load->view('validator/list_bawahan', $data);
	}

	#fungsi untuk mengeluarkan pegawai dari bawahn tersebut
	function hapus_bawahan($id_validator)
	{

		$check = $this->input->post('check');

		for ($a = 0; $a < count($check); $a++) {
			$id = $check[$a];

			$this->db->where('id_pegawai', $id);
			$this->db->set('id_validator', 0);
			$this->db->update('mst_pegawai');
		}

		redirect('validator/list_bawahan/' . $id_validator);
	}


	#fungsi untuk menambahkan pegawai ke bawahn tersebut
	function simpan_bawahan($id_validator)
	{

		$check = $this->input->post('check');

		for ($a = 0; $a < count($check); $a++) {
			$id = $check[$a];

			$this->db->where('id_pegawai', $id);
			$this->db->set('id_validator', $id_validator);
			$this->db->update('mst_pegawai');
		}

		redirect('validator/list_bawahan/' . $id_validator);
	}




	function tambah_bawahan($id_validator)
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');

		$data['data_pegawai'] = $this->pegawai_model->getPegawaiNonValidator();
		$data['menu']         = $this->master_model->getMenu($usergroup);
		$this->load->view('validator/add_list_pegawai', $data);
	}


	function change_level_access($id_pegawai)
	{

		$data['menu'] = $this->Ekin_model->select_in('mst_menu', '*', "ORDER BY menu_id ASC ");
		$this->load->view('validator/change_level_access', $data);
	}

	function add_validator()
	{

		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');

		$data['data_pegawai'] = $this->pegawai_model->getPegawaiPNS();
		$data['data_usergroup'] = $this->Ekin_model->select_in('usergroup', '*', "ORDER BY usergroup_id ASC ");
		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', "ORDER BY id_puskesmas ASC ");

		$data['menu']         = $this->master_model->getMenu($usergroup);
		$this->load->view('validator/add_validator', $data);
	}


	function insert_validator()
	{
		$id_pegawai = $this->input->post('id_pegawai');
		$data = array(
			'id' => $this->Ekin_model->mst_last_id('validator'),
			'id_pegawai' => $id_pegawai,
			'level' => $this->input->post('level'),
			'rumpun' => $this->input->post('rumpun'),
			'keterangan' => $this->input->post('ket'),
			'id_puskesmas' => $this->input->post('id_puskesmas'),
		);
		$this->db->insert('validator', $data);

		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->set('usergroup', '2');
		$this->db->update('mst_pegawai');


		redirect('validator/index');
	}


	function delete_validator($id_validator)
	{
		$this->db->where('id_pegawai', $id_validator);
		$this->db->set('usergroup', '2');
		$this->db->update('mst_pegawai');
		$this->db->where('id_pegawai', $id_validator);
		$this->db->delete('validator');
		redirect('validator/index');
	}

	function filter_search()
	{

		$status       = $this->input->post('status');
		$id_puskesmas = $this->input->post('id_puskesmas');
		$jabatan      = $this->input->post('jabatan');


		$new_session = array(
			'status_pegawai' => $status,
			'id_puskesmas' => $id_puskesmas,
			'jabatan' => $jabatan,
		);

		$this->session->set_userdata($new_session);

		redirect('pegawai/index');
	}
}
