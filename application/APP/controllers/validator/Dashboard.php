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
		$this->load->model('Pegawai_model');
		$this->load->model('Kinerja_model');
		//$this->Ekin_model->cekSessionLogin();

	}

	function index()
	{

			$this->load->view('validator/dashboard');
		}
	}