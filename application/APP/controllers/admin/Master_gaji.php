<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Master_gaji extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		
		$this->load->model('master_model');
		$this->load->model('Pegawai_model');
	
	}

	function index($id_masa_kerja=1)
	{

        $data['mst_pendidikan'] = $this->Pegawai_model->select_in('mst_pendidikan', '*', 'order by id ASC');
		$data['mst_status'] = $this->Pegawai_model->select_in('mst_status', '*', 'order by id ASC');
		$data['masa_kerja'] = $this->Pegawai_model->getMasaKerja($id_masa_kerja);
		$data['datalist_masa_kerja'] = $this->Pegawai_model->select_in('mst_masa_kerja', '*', 'order by id ASC');
		$this->load->view('admin/data_gaji_pegawai/master_gaji', $data);
	}


}


