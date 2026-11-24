<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Data_gaji_pegawai extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		
		$this->load->model('master_model');
		$this->load->model('Pegawai_model');
	
	}

	function index()
	{

        $data['data_pegawai']= $this->Pegawai_model->getDataPegawaiGaji();
		$this->load->view('admin/data_gaji_pegawai/main', $data);
	}


}


