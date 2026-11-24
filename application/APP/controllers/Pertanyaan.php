<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pertanyaan  extends CI_Controller {
public function __construct()
	{

		parent :: __construct();

		$this->load->model('Ekin_model');
		//$this->db = $this->load->database('ekin', true);
		$this->Ekin_model->cekSessionLogin();
  }


	function index()
	{
  
	  $id_user   = $this->session->userdata('id_user');
	  $usergroup = $this->session->userdata('usergroup');

	  $data['datalist'] = $this->Ekin_model->select_in("mst_kategori_penilaian", "*", "ORDER BY sort ASC");
	  $this->load->view('ekin/pertanyaan/kategori_pertanyaan', $data);
	}
	

	
	function list_pertanyaan($id_kategori)
	{
	  $data['datalist'] = $this->Ekin_model->select_in("daftar_pertanyaan", "*", "WHERE id_kategori = $id_kategori ORDER BY id ASC");
	  $data['dataKategori'] = $this->Ekin_model->select_in("mst_kategori_penilaian", "*", "WHERE id= $id_kategori");
	  $this->load->view('ekin/pertanyaan/pertanyaan', $data);
	}

	function tambah_pertanyaan($id_kategori)
	{
	  $data['dataKategori'] = $this->Ekin_model->select_in("mst_kategori_penilaian", "*", "WHERE id= $id_kategori");
	  $this->load->view('ekin/pertanyaan/add_pertanyaan', $data);
	}

	function insert_process($id_kategori)
	{
		$jns = $this->input->post('jns');
		$pertanyaan = $this->input->post('pertanyaan');
		
		$data = array(
		  'id_kategori' => $id_kategori,
		  'pertanyaan' => $pertanyaan,
		  'jns_item ' => $jns 
		  
		);
		
		$this->db->insert('daftar_pertanyaan', $data);
		
		redirect('ekin/pertanyaan/list_pertanyaan/'.$id_kategori);
		
	}



}
