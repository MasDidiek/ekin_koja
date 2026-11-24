<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Register  extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Ekin_model');
		//$this->db = $this->load->database('ekin', true);
		$this->load->model('master_model');
		$this->load->model('Pegawai_model');
	}

	function index()
	{

		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');



		$this->load->view('register/main', $data);
	}

	function success_register()
	{
		$this->load->view('register/success_register');
	}


	function insert_process()
	{


		$tmt = $this->input->post('tmt');
		$jabatan = $this->input->post('jabatan');
		$pendidikan = $this->input->post('pendidikan');
		$id_puskesmas = $this->input->post('id_puskesmas');
		$tgl_lahir = $this->input->post('tgl_lahir');
		$alamat = $this->input->post('alamat');
		$tgl_masuk = format_db($tmt);
		$today = date('Y-m-d');
		$masaKerja = hitungMasaKerja($tgl_masuk, $today);
		$tahun = $masaKerja['tahun'];
		$bulan = $masaKerja['bulan'];
		$hari  = $masaKerja['hari'];
		//$cekMasaKerja = cekMasaKerja($tahun, $bulan, $hari);
		//$id_masa_kerja = $this->Ekin_model->masaKerja($tahun, $bulan, $hari);
		$id_masa_kerja = 11;
		$table = 'mst_pegawai';
		$id = $this->Ekin_model->mst_last_id_2($table, 'id_pegawai');
		$data = array(
			'id_pegawai' => $id,
			'nama' =>   $this->input->post('nama_pegawai'),
			'nip' => $this->input->post('nip'),
			'nrk' => $this->input->post('nrk'),
			'jabatan' => $jabatan,
			'tgl_masuk' => $tgl_masuk,
			'status_pegawai' =>	$this->input->post('status_pegawai'),
			'pendidikan' => $pendidikan,
			'masa_kerja' => $id_masa_kerja,
			'masa_kerja_detail' => $tahun . '-' . $bulan . '-' . $hari,
			'rumpun' =>  1,
			'no_ktp' =>  $this->input->post('ktp'),
			'npwp' =>  $this->input->post('npwp'),
			'no_hp' =>  $this->input->post('hp'),
			'kota_lahir' =>   $this->input->post('kota_lahir'),
			'tgl_lahir' =>  format_db($tgl_lahir),
			'alamat' =>  $alamat,
			'no_rekening' =>  $this->input->post('no_rekening'),
			'status_pernikahan' =>  $this->input->post('status_pernikahan'),
			'jns_kel' => $this->input->post('jns_kel'),
			'id_puskesmas' =>  $this->input->post('id_puskesmas'),
			'id_bagian' =>  $this->input->post('id_bagian'),
			'id_validator' =>  $this->input->post('id_pj'),
			'password' => md5(123456),
			'usergroup' => 0,
		);
		//print_array($data);
		//exit;
		$this->db->insert($table, $data);


		redirect('register/success_daftar');
	}

	public function success_daftar()
	{
		$this->load->view('register/success_register');
	}

	function login()
	{
		$this->load->view('register/login_form');
	}


	function do_login()
	{
		$nip        = $this->input->post('idpegawai');
		$pass       = $this->input->post('password');
		$password   = md5($pass);
		$chechLogin = $this->Ekin_model->getValidUserData($nip, $password);


		if ($chechLogin == false) {
			redirect('register/login/error');
		} else {
			$usergroup = $chechLogin[0]->usergroup;
			$nip = $chechLogin[0]->nip;
			$nama = $chechLogin[0]->nama;
			$id_user = $chechLogin[0]->id_pegawai;

			// if($usergroup==0)
			// {
			// 	$userLevel = $usergroup;
			// }else{
			// 	$userLevel = $this->Ekin_model->getValidatorLevel($id_user);
			// }



			$newdata = array(
				'nip'   => $nip,
				'nama'   => $nama,
				'usergroup'  => $usergroup,
				'id_user'  => $id_user,
				'update_absen'  => true,
				'logged_in'  => TRUE
			);

			$this->session->set_userdata($newdata);

			$timestamp = date('Y-m-d H:i:s');
			$this->db->where('id_pegawai', $id_user);
			$this->db->set('last_login', $timestamp);
			$this->db->update('mst_pegawai');

			redirect('dashboard/index/8');
		}
	}
}
