<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Dashboard extends CI_Controller
{
	public function __construct()
	{

		parent::__construct();

		$this->load->model('Ekin_model');
		$this->load->model('master_model');
		$this->load->model('Laporan_model');
		$this->load->model('Absensi_model');
		$this->load->model('Cuti_model');
		$this->load->model('Pegawai_model');
		$this->load->model('Presensi_model');
		//$this->Ekin_model->cekSessionLogin();

	}

	function index()
	{

		$nip   = $this->session->userdata('nip');
        $id_pegawai   = $this->session->userdata('id_validator');
        $jabatan   = $this->session->userdata('jabatan');
        $usergroup = $this->session->userdata('usergroup');
        $id_puskesmas = $this->session->userdata('id_puskesmas');

		$status=0;
        if($jabatan=='kasatpel_ukm'){
            $datacuti = $this->Cuti_model->getDataCutiPegawaiPerRumpun('ukm');
        }else if($jabatan=='kasatpel_ukp'){
            $datacuti = $this->Cuti_model->getDataCutiPegawaiPerRumpun('ukp');
        }else if($jabatan=='kapuskel'){
            $datacuti = $this->Cuti_model->getDataCutiPegawaiKelurahan($id_puskesmas);
        }else{
            //ktu
            $datacuti = $this->Cuti_model->getDataCutiPegawaiPerRumpun('admen', 'ktu', $status);
        }

		$data['data_cuti'] = $datacuti; 
		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$this->load->view('admin/dashboard', $data);
	}



	

	function ajaxChangeSession(){
		$id_puskesmas = $this->input->post('id_puskesmas');
		$this->session->set_userdata('id_puskesmas', $id_puskesmas);
		return true;
	}

	function change_month($bulan){
		$this->session->set_userdata('periode_bulan', $bulan);
		redirect('admin/dashboard/index');
	}
}
	