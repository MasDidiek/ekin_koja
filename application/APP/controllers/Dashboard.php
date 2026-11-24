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
		$this->load->model('Cuti_model');
		$this->load->model('Kinerja_model');
		//$this->Ekin_model->cekSessionLogin();

	}

	function index()
	{

		//print_array($this->session->userdata);

		$id_user   			  = $id_pegawai = $this->session->userdata('id_user');
		if ($id_user == '') {
			redirect('login/index');
		}

		$usergroup 			  = $this->session->userdata('usergroup');
		$data['menu']         = $this->master_model->getMenu($usergroup);
		$data['data_pegawai'] = $this->Ekin_model->getDataPegawai(400);
		$tahun      = $this->session->userdata('periode_tahun');
		$bulan 		= $this->session->userdata('periode_bulan');

		if ($bulan == '') {
			$tahun = date('Y');
			$bulan = date('m');

			$bulan_lalu = $bulan - 1;
			if ($bulan_lalu == 0) {
				$bulan_lalu = 12;
			}


			$this->session->set_userdata('periode_bulan', $bulan);
			$this->session->set_userdata('periode_tahun', $tahun);
		}


		$bulan_lalu = $bulan - 1;
		$this->session->set_userdata('bulan_capaian', $bulan_lalu);
		$this->session->set_userdata('tahun_capaian', $tahun);


		if ($usergroup > 5) {
			$tahunLalu  = $tahun - 1;
			if ($bulan < 2) {
				$bulanLalu  = 12;
			} else {
				$bulanLalu  = $bulan - 1;
			}
			$getRekapTKD = $this->master_model->getDataRekapTKD($id_pegawai, $bulanLalu, $tahunLalu);
			$cekDataTKDPegawai = $this->Laporan_model->cekDataTKDPegawai($id_pegawai, $bulanLalu, $tahunLalu);
			if (empty($getRekapTKD)) {
				//$this->create_rekap_tkd($id_pegawai, $bulanLalu, $tahunLalu);

			}
			if ($cekDataTKDPegawai == false) {
				//$this->createDataTKDPegawai($id_pegawai, $bulanLalu, $tahunLalu);
			}



			redirect('dashboard/new_dashboard');
		} else if ($usergroup == 2) {
				$this->load->view('dashboard/dashboard_admin');
		} else {
			$uri_segment = $this->uri->segment(3);
			if ($uri_segment == '') {
				$offset = 0;
			} else {
				$offset = $uri_segment;
			}

			$id_validator = $this->session->userdata('id_user');
			$status  = $this->session->userdata('status_cuti');
			if ($status == '') {
				$status_cuti = 0;
			} else {
				$status_cuti = $status;
			}
			$id_validator		= $this->session->userdata('id_user');
			$usergroup 			= $this->session->userdata('usergroup');

			if (strlen($bulan) == 1) {
				$bulan_cuti = '0' . $bulan;
			} else {
				$bulan_cuti =  $bulan;
			}

			$periode    = $tahun . '-' . $bulan_cuti;
			$periode    = $periode . '%';

			$data['dataCuti'] = $this->Cuti_model->getDataCuti($id_validator, $periode, $status_cuti);
			$data['capaianTerendah']  = $this->Laporan_model->getCapaianTerendah($id_validator, $bulan_lalu, $tahun, $offset);
			$data['telatTertinggi']   = $this->Laporan_model->getTelatTertinggi($id_validator, $bulan_lalu, $tahun, $offset);
			$data['pcTertinggi']      = $this->Laporan_model->getTelatTertinggi($id_validator, $bulan_lalu, $tahun, $offset, 'pc');

			$this->load->view('dashboard/dashboard_pj_kel', $data);
		}
	}


	public function filter_periode()
	{
		$bulan = $this->input->post('bulan');
		$tahun = $this->input->post('tahun');

		$this->session->set_userdata('bulan_capaian', $bulan);
		$this->session->set_userdata('tahun_capaian', $tahun);

		redirect('dashboard/user_dashboard');
	}

	public function ajaxGetDataAbsensi()
	{
		$nip = $this->session->userdata('nip');
		$pin = substr($nip, -4);


		$detailPegawai = $this->Absensi_model->detailPegawaiAbsen($pin);


		$id_pegawai = $detailPegawai[0]->id_pegawai;
		$shift = $detailPegawai[0]->shift;

		//print_array($detailPegawai);

		$data['id_pegawai'] = $id_pegawai;
		$data['pin'] = $pin;


		if ($shift == 0) {
			$this->load->view('dashboard/absen_reguler', $data);
		} else {
			$this->load->view('dashboard/absen_shift', $data);
		}
	}


	function user_dashboard(){
		$id_pegawai   		= $this->session->userdata('id_user');

		#print_array($this->session->userdata);
		

		if ($id_pegawai == '') {
			  redirect('login/index');
		}

		$usergroup 			    = $this->session->userdata('usergroup');
		$data['menu']             = $this->master_model->getMenu($usergroup);

		$bulan 				      = $this->session->userdata('bulan_capaian');
		$tahun 				      = $this->session->userdata('tahun_capaian');

		if($bulan==''){
			$bulan = date('m')-1;
			$tahun = date('Y');
		}

		$periode 			      = $tahun . '-' . $bulan;


		$detail_pegawai   	= $this->Pegawai_model->getDetailDataPegawai($id_pegawai);
		$shift 				      = $detail_pegawai[0]->shift;
		$nip 				        = $detail_pegawai[0]->nip;
		$query              = $this->db->get_where('ts_rekap_absensi', array('tahun' => $tahun, 'bulan' => $bulan, 'id_pegawai' => $id_pegawai));

		$data['title_page']     = 'Dashboard';
		$data['detail_pegawai']   = $detail_pegawai;
       # $data['data_tkd']       = $this->Laporan_model->getDataPerhitunganTKDPegawai($nip, $periode);
	   $data['data_tkd']       = $this->Laporan_model->lastDataTKDPegawai($nip, $periode );
	

		$this->load->view('dashboard/user_dashboard', $data);
	}

	function new_dashboard()
	{
		$id_pegawai   		= $this->session->userdata('id_user');

		if ($id_pegawai == '') {
			  redirect('login/index');
		}

		# print_array($this->session->userdata);
		// exit;

		$usergroup 			    = $this->session->userdata('usergroup');
		$data['menu']       = $this->master_model->getMenu($usergroup);

		$bulan 				      = $this->session->userdata('bulan_capaian');
		$tahun 				      = $this->session->userdata('periode_tahun');
		
		$periode 			      = $tahun . '-' . $bulan;
	
		if($bulan==''){
			$bulan = date('m')-1;
			$tahun = date('Y');
		}


		$detail_pegawai   	= $this->Pegawai_model->getDetailDataPegawai($id_pegawai);
		#print_array($detail_pegawai);
		$nip 				        = $detail_pegawai[0]->NIP;

		#exit;
		$query              = $this->db->get_where('ts_rekap_absensi', array('tahun' => $tahun, 'bulan' => $bulan, 'id_pegawai' => $id_pegawai));

		$data['title_page']     = 'Dashboard';
		$data['detail_pegawai']   = $detail_pegawai;
       # $data['data_tkd']       = $this->Laporan_model->getDataPerhitunganTKDPegawai($nip, $periode);
	   $data['data_tkd']       = $this->Laporan_model->lastDataTKDPegawai($nip, $periode );

		$this->load->view('dashboard/user_dashboard', $data);
	}


	function create_session_capaian()
	{
		$bulan   		= $this->input->post('bulan');
		$tahun   		= $this->input->post('tahun');

		$this->session->set_userdata('bulan_capaian', $bulan);
		$this->session->set_userdata('tahun_capaian', $tahun);
		redirect('dashboard/new_dashboard');
	}

	public function updateAbsensi()
	{
	
		#print_array($this->session->userdata);
		#exit;
		$nip  		 = $this->session->userdata('nip');
        $pin		 = substr($nip, -4);
		$periode     = date('Y-m');

		$mesin_absensi = $this->Absensi_model->getDataMesinAbsensi($pin);
		if(!empty($mesin_absensi)){
			//jika pegawai tersebut terdaftar dipuskesmas yang mesin absensinya bisa diakses online
			$id_puskesmas = $mesin_absensi[0]->id_puskesmas;
			$ip_address = $mesin_absensi[0]->ip_address;

				$dataPresensi = $this->Absensi_model->getDataAbsenMesin($ip_address, $pin);
				$db2 = $this->load->database('database2', TRUE);
				#print_array($dataPresensi);

					for($a=0; $a < count($dataPresensi); $a++){
						$DateTime = $dataPresensi[$a]['DateTime'];
						$Status = $dataPresensi[$a]['Status'];
						$Verified = $dataPresensi[$a]['Verified'];

						$bulanThn = date('Y-m', strtotime($DateTime));

						if($bulanThn==$periode){
							#echo $pin.'->'.$DateTime.' - '.$Status.'<br>';

								$newData = array(
									'tanggal' => $DateTime,
									'pin' => $pin,
									'status' => $Status,
									'id_puskesmas' => $id_puskesmas
								);
					
								$db2->insert('absensi', $newData);


								$cekAbsen = $this->Absensi_model->cekAbsenExist($DateTime, $pin, $Status);
								if ($cekAbsen == true) {
					
									$newData = array(
										'tanggal' => $DateTime,
										'pin' => $pin,
										'status' => $Status
									);
					
									$db2->insert('ts_absensi', $newData);
								}


						}
						
					}

				#print_array($absensi);

			}

			$this->session->set_flashdata('success_update', 'Data absensi berhasil disinkron');
			redirect('dashboard/user_dashboard');
	}
	function dashboard_verifikator()

	{
	}

	function dashboard_administrator()

	{
	}

	function createSessionDashboard($tgl)

	{

		$this->session->set_userdata('tgl_dashboard', $tgl);

		redirect('dashboard/index');
	}

	public function create_session_dashboard($bulan, $tahun)

	{

		$this->session->set_userdata('periode_tahun', $tahun);

		$this->session->set_userdata('periode_bulan', $bulan);

		redirect('dashboard/index');
	}

	public function create_session_validator()

	{

		$id_validator = $this->input->post('id_val');

		$this->session->set_userdata('id_validator_session', $id_validator);

		redirect('dashboard/index');
	}
}
