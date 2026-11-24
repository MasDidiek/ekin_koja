<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Pengaturan extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Ekin_model');
		$this->load->model('master_model');
		//$this->db = $this->load->database('ekin', true);
		$this->Ekin_model->cekSessionLogin();
	}

	function index()
	{
		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}
		$data['detail_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);

		$data['menu']           = $this->master_model->getMenu($usergroup);
		$data['datalist'] 		= $this->Ekin_model->getListKinerjaPegawai($id_pegawai, $bulan, $tahun);
		$this->load->view('kinerja/main', $data);
	}

	function aktifitas()
	{
		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');

		$data['detail_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);
		$data['title_page']    = 'Pengaturan Aktifitas';

		$data['menu']           = $this->master_model->getMenu($usergroup);
		$data['list_kegiatan']  = $this->Ekin_model->select_in('mst_kegiatan', '*', "ORDER BY id DESC LIMIT 100");
		$data['data_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);
		$data['list_kegiatan_pegawai'] = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
		$this->load->view('pengaturan/aktifitas', $data);
	}

	function tambah_aktifitas_saya()
	{
		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');

		$data['detail_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);

		$data['menu']           = $this->master_model->getMenu($usergroup);

		$data['title_page']    = 'Pengaturan Aktifitas';
		$data['list_kegiatan']  = $this->Ekin_model->select_in('mst_kegiatan', '*', "ORDER BY id DESC LIMIT 1800");
		$data['data_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);
		$data['list_kegiatan_pegawai'] = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
		$this->load->view('pengaturan/tambah_aktifitas_saya', $data);
	}



	function add_aktifitas($aktifitas)
	{
		$id_pegawai   = $this->session->userdata('id_user');

		$table      = 'aktifitas_pegawai';
		//$cekKegiatan = $this->cekKegiatan($id_aktifitas, $id_pegawai);
		$data = array(
			'id_pegawai' => $id_pegawai,
			'id_aktifitas' =>  $aktifitas,
		);
		$this->db->insert($table, $data);

		echo 'Aktifitas berhasil ditambahkan.';
	}

	function hapus_aktifitas($id)
	{
		$id_pegawai   = $this->session->userdata('id_user');


		$this->db->where('id', $id);
		$this->db->delete('aktifitas_pegawai');

		redirect('pengaturan/aktifitas');
	}


	function searchAllKegiatan()
	{
		$keyword = $this->input->post('keyword');

		$data['list_kegiatan'] = $this->Ekin_model->select_in('mst_kegiatan', '*',  "where nama_kegiatan like '%$keyword%'");


		$this->load->view('pengaturan/view_ajax_search', $data);
	}


	function search_kegiatan()
	{
		$id_pegawai   = $this->session->userdata('id_user');

		$list_kegiatan_pegawai = $this->Ekin_model->getAktifitasPegawai($id_pegawai);

		$id_akt = "";
		for ($a = 0; $a < count($list_kegiatan_pegawai); $a++) {

			$id_aktifitas = $list_kegiatan_pegawai[$a]->id_aktifitas;
			$id_akt .=  "'$id_aktifitas', ";
		}

		$newId = substr(trim($id_akt), 0, -1);


		$keyword = $this->input->post('keyword');
		$data['list_kegiatan'] = $this->Ekin_model->select_in('mst_kegiatan', '*',  "where nama_kegiatan like '%$keyword%' AND id NOT IN ($newId )");

		$this->load->view('pengaturan/view_ajax_search', $data);
	}
}
