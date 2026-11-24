<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Absensi  extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Ekin_model');
		//$this->db = $this->load->database('ekin', true);
		$this->load->model('Laporan_model');
		$this->load->model('master_model');
		$this->load->model('Absensi_model');
		$this->load->model('Pegawai_model');
		$this->load->model('Presensi_model');

		$this->Ekin_model->cekSessionLogin();
		$this->load->helper('text');
	}

	function index()
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$id_validator_session = $this->session->userdata('id_validator_session');
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		if ($id_validator_session == '') {
			$id_validator_session = $id_user;
		}

		$data['menu']         = $this->master_model->getMenu($usergroup);
		$data['validator']    = $this->Ekin_model->getValidator($id_user);
		//$data['data_pegawai'] = $this->Ekin_model->getDataPegawaiByValidator($id_validator_session);
		if ($usergroup == 6) {
			$detail_pegawai = $this->Ekin_model->getEditPegawai($id_user);
			$id_validator_session = $detail_pegawai[0]->id_validator;
			//print_array($detail_pegawai);


		}
		$data['list_pegawai']   = $this->Pegawai_model->getDataPegawaiByValidator('id_pegawai, nama,nip', $id_validator_session);
		//$this->load->view('absensi/main2', $data);
		$this->load->view('absensi/main', $data);
	}


	function my_absensi()
	{
		
		$id_user   			    = $this->session->userdata('id_user');
		$usergroup 				= $this->session->userdata('usergroup');

		
		$data['detail_pegawai']  = $this->Pegawai_model->getDetailDataPegawai($id_user);
		
	

		$this->load->view('absensi/lihat_absen', $data);
	}

	public function sinkron_absensi()
	{
		$id_user = $this->session->userdata('id_user');
		$nip     = $this->session->userdata('nip');
		$pin     = substr($nip, -4);
		
		#print_array( $this->session->userdata);
		$bulan = $this->session->userdata('periode_bulan');
		$tahun = $this->session->userdata('periode_tahun');

		$periode = $tahun.'-'.$bulan;

		$detail_pegawai =  $this->Pegawai_model->getDetailDataPegawai($id_user);
		$shift = $detail_pegawai[0]->shift;


		$dataMesinPegawai = $this->Absensi_model->getDataMesinPegawai($pin);


		if(!empty($dataMesinPegawai)){
			$periode = date('Y-m', strtotime($periode));
			$id_puskesmas = $dataMesinPegawai[0]->id_puskesmas;
			$ip_address = $dataMesinPegawai[0]->ip_address;
			$dataPresensi = $this->Absensi_model->getDataAbsenMesin($ip_address, $pin);
			$db2 = $this->load->database('database2', TRUE);

			for($a=0; $a < count($dataPresensi); $a++){
				$DateTime = $dataPresensi[$a]['DateTime'];
				$Status = $dataPresensi[$a]['Status'];
				$Verified = $dataPresensi[$a]['Verified'];

				$bulanThn = date('Y-m', strtotime($DateTime));

				if($bulanThn==$periode){
				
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
						}//close if cekAbsen
					
				}//close if bulanThn
			}
		}else{

			for ($i=0; $i < 31 ; $i++) { 
				$tgl = $i+1;
	
				$full_date   = $periode.'-'.$tgl;
				$format_date = format_db($full_date);
	
				$raw_absen = $this->Absensi_model->getRawAbensi($pin, $format_date);
	
				$jam_masuk  = '10:00:00';
			
				if(!empty($raw_absen)){
					
					for ($b=0; $b < count($raw_absen) ; $b++) { 
						$tanggal =  $raw_absen[$b]->tanggal;
						$status  =  $raw_absen[$b]->status;
	
						$tgl_aja = format_db($tanggal);
						$jamMasuk = $tgl_aja.' '.$jam_masuk;
	
						//klo shiftnya reguler, cek jam absenya,
						#klo absenya di bawah jam 10 pagi, artinya  dia absen masuk, sebaliknya absen keluar
						if($shift==0){
							$jam0    =  strtotime($jamMasuk);
							$jam     =  strtotime($tanggal);
		
							if($jam < $jam0){
								//pasti absen masuk
								$status = 0; //'Absen masuk';
							}else{
								$status = 1; // 'Absen Pulang';
							}
		
						}
						
						
						$cekExistAbsen = $this->Absensi_model->cekAbsensiExist($pin, $tgl_aja, $status);
	
						if($cekExistAbsen==0){
							//belum ada absen
							$this->Absensi_model->insertAbsensi($pin, $tanggal, $status, $tgl_aja, $jam);
	
						}
	
					
	
					}
					
				}
	
				
				#echo $format_date.'<br>';
				#print_array($raw_absen);
			}
		}//close if dataMesinPegawai
	
	

		

		$this->session->set_flashdata('msg_sinkron', ' <div class="alert alert-success"><strong>Berhasil</strong> Absensi telah berhasil disinkron
		<span class="closebtn" onclick="this.parentElement.style.display=\'none\';">&times;</span> </div>');
		redirect('absensi/my_absensi');
		
	}


	function print_absen()
	{
		$id_pegawai = $this->session->userdata('id_user');

		$data['detail_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);
		$this->load->view('absensi/print_absensi', $data);
	}
	public function edit_shift($pin, $id_pegawai)
	{
		$data['arrayShift'] = $this->master_model->getShiftKerja();
		$this->load->view('absensi/edit_shift', $data);
	}

	function sinkron_data_absen($pin, $id_pegawai, $nama = 'user')
	{

		$tahun          = $this->session->userdata('periode_tahun');
		$bulan          = $this->session->userdata('periode_bulan');
		$periode        = $tahun . '-' . $bulan;
		$periode        = date('Y-m', strtotime($periode));
		$dataAbsensiMasuk = '';
		$data_absensi = $this->Absensi_model->getAbsensi($pin, $periode);
		//print_array($data_absensi);
		//exit;
		$tanggalInit   = '';
		$tanggalInit2  = '';

		$dataRekapMasuk = array();
		$dataRekapPulang = array();

		for ($c = 0; $c < count($data_absensi); $c++) {
			$tanggal   = $data_absensi[$c]->tanggal;
			$date      = date('Y-m-d', strtotime($tanggal));
			$time      = date('H:i', strtotime($tanggal));
			$status    = $data_absensi[$c]->status;

			if ($status == 0) {
				// $jamMasuk = '08:00:00';
				if ($tanggalInit <> $date) {
					$tanggalInit =  $date;
					array_push($dataRekapMasuk, $tanggal);
				}
			}


			if ($status == 1) {

				if ($tanggalInit2 <> $date) {
					$tanggalInit2 =  $date;
					array_push($dataRekapPulang, $tanggal);
				}
			}
		}


		$this->Absensi_model->deleteTempAbsen($pin, $periode);

		$randomCode = $this->Absensi_model->getRandomString(6);

		// print_array($dataAbsensiMasuk);
		// exit;
		$this->Absensi_model->insertTempAbsen($pin, $dataRekapMasuk, $randomCode, 0); //absen masuk
		$this->Absensi_model->insertTempAbsen($pin, $dataRekapPulang, $randomCode, 1); //absen pulang

		$this->session->set_flashdata('success_update', '<div class="alert alert-success"> <strong>Success!!</strong> Data berhasil disinkronkan.</div>');



		if ($nama == 'user') {
			redirect('absensi/my_absensi');
		} else {
			redirect('absensi/lihat_absensi_pegawai/' . $id_pegawai . '/' . $nama);
		}
	}


	public function edit_data_absensi($id_pegawai, $url_nama)
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');


		$data['menu']         = $this->master_model->getMenu($usergroup);
		$data['validator']    = $this->Ekin_model->getValidator($id_user);
		$data['detailPegawai'] = $this->Absensi_model->detailPegawaiById($id_pegawai);

		$this->load->view('superadmin/edit_data_absensi', $data);
	}

	function lihat_absensi_pegawai($id_pegawai, $url_nama)
	{

		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');


		$data['menu']         = $this->master_model->getMenu($usergroup);
		$data['validator']    = $this->Ekin_model->getValidator($id_user);
		$data['detailPegawai'] = $this->Absensi_model->detailPegawaiById($id_pegawai);

		$this->load->view('absensi/admin/lihat_absen', $data);
	}

	public function filter_data()
	{

		$this->session->set_userdata($this->input->post());

		redirect('absensi/index');
	}

	public function create_session_periode()
	{
		$this->session->set_userdata($this->input->post());

		redirect('absensi/my_absensi');
	}


	function insertShift($id_pegawai)
	{
		$tanggal = $this->input->post('date');
		$shift = $this->input->post('shift');


		// print_array($this->input->post());
		// exit;
		$tahun          = $this->session->userdata('periode_tahun');
		$bulan          = $this->session->userdata('periode_bulan');
		$prd = $tahun . '-' . $bulan;
		//$periode = date('Y-m', strtotime($prd));

		#klo udah pernah diatur shiftnya
		for ($a = 0; $a < count($tanggal); $a++) {
			$tgl         = $tanggal[$a];
			$shift_kerja = $shift[$a];

			$fullDate = $prd . '-' . $tgl;
			$newDate  = format_db($fullDate);

			$id_shift = $this->Absensi_model->cekShiftExist($id_pegawai, $newDate);

			if ($id_shift > 0) {
				$this->Absensi_model->updateShift($id_pegawai, $newDate, $shift_kerja, $id_shift);
			} else {
				$this->Absensi_model->insertShift($id_pegawai, $newDate, $shift_kerja);
			}
		} //close for


		$this->session->set_flashdata('success_update', '<div class="alert alert-success"><strong>Success!!</strong> Data shift pegawai berhasil diupdate.   <span class="closebtn" onclick="this.parentElement.style.display=\'none\';">&times;</span>  </div>');
		redirect('absensi/my_absensi');
	}


	public function raw_absensi($pin)
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');

		$data['menu']         = $this->master_model->getMenu($usergroup);
		//$data['data_absensi'] = $this->Absensi_model->getRawAbensi($pin);
		$this->load->view('absensi/admin/raw_absensi', $data);
	}

	public function hapus_absen($pin, $id, $url_nama)
	{
		$db2 = $this->load->database('database2', TRUE);
		$db2->where('id', $id);
		$db2->delete('absensi');

		redirect('absensi/raw_absensi/' . $pin . '/' . $url_nama);
	}

	function hapus_absen_dl($id, $id_pegawai, $nama)
	{
		$db2 = $this->load->database('database2', TRUE);
		$db2->where('id', $id);
		$db2->delete('absensi_dl');

		redirect('absensi/edit_data_absensi/' . $id_pegawai . '/' . $nama);
	}

	function hapus_absen_izin($id, $id_pegawai, $nama)
	{
		$db2 = $this->load->database('database2', TRUE);
		$db2->where('id', $id);
		$db2->delete('absensi_izin');

		redirect('absensi/edit_data_absensi/' . $id_pegawai . '/' . $nama);
	}


	public function delete_select_absen($pin, $url_nama)
	{
		$db2 = $this->load->database('database2', TRUE);
		$datapost = $this->input->post('id_absen');
		for ($i = 0; $i < count($datapost); $i++) {
			$id = $datapost[$i];


			$db2->where('id', $id);
			$db2->delete('absensi');
		}

		redirect('absensi/raw_absensi/' . $pin . '/' . $url_nama);
	}


	public function insert_isoman($pin, $id_pegawai, $nama)
	{
		$start_date =  $this->input->post('tanggal_dari');
		$end_date =  $this->input->post('tanggal_sampai');


		$db2 = $this->load->database('database2', TRUE);
		$newData = array(
			'id_pegawai' => $id_pegawai,
			'tgl_dari' => format_db($start_date),
			'tgl_sampai' => format_db($end_date)
		);


		$db2->insert('absensi_isoman', $newData);

		redirect('absensi/lihat_absensi_pegawai/' . $id_pegawai . '/' . $nama);
	}
	public function insertAbsen($id_pegawai, $url_nama)
	{

		$tanggal = $this->input->post('tgl');
		$jns_absensi = $this->input->post('jns_absen');
		$keterangan = $this->input->post('keterangan');

		$db2 = $this->load->database('database2', TRUE);


		if ($jns_absensi < 4) {

			$newData = array(
				'tanggal' => format_db($tanggal),
				'jns_dl' => $jns_absensi,
				'id_pegawai' => $id_pegawai,
				'keterangan' => $keterangan,
				'date_in' => date('Y-m-d H:i:s'),
			);

			$success = $db2->insert('absensi_dl', $newData);
		} else {
			$newData = array(
				'tanggal' => format_db($tanggal),
				'jns_absen' => $jns_absensi,
				'id_pegawai' => $id_pegawai,
				'date_in' => date('Y-m-d H:i:s'),
				'keterangan' => $keterangan,
			);
			$success =  $db2->insert('absensi_izin', $newData);
		}

		$this->session->set_flashdata('success', '<div class="alert alert-success"><strong>Success!!</strong> Data absen berhasil diinput.   <span class="closebtn" onclick="this.parentElement.style.display=\'none\';">&times;</span>  </div>');
		redirect('absensi/edit_data_absensi/' . $id_pegawai . '/' . $url_nama);
	}



	public function update_absensi_pegawai($pin, $id_pegawai, $nama)
	{

		$bulan = $this->session->userdata('periode_bulan');
		$tahun = $this->session->userdata('periode_tahun');

		$periode = $tahun . '-' . $bulan;

		$telat = $this->input->post('telat');
		$pc = $this->input->post('pc');
		$isoman = $this->input->post('isoman');
		$izin = $this->input->post('izin');
		$cuti = $this->input->post('cuti');
		$sakit = $this->input->post('sakit');
		$alpha = $this->input->post('alpha');

		$periode = date('Y-m', strtotime($periode));


		$db2 = $this->load->database('database2', TRUE);
		$data_update = array(
			'telat' => $telat,
			'pulang_awal' => $pc,
			'cuti' => $cuti,
			'izin' => $izin,
			'sakit' => $sakit,
			'alpha' => $alpha,
			'isoman' => $isoman,
			'jml_hari_kerja' => 0,
			'date_update' => date('Y-m-d H:i:s')
		);


		// print_array($data_update);
		// echo $periode;
		// exit;
		$db2->where('id_pegawai', $id_pegawai);
		$db2->where('periode', $periode);
		$update = $db2->update('rekap_absensi', $data_update);

		if (!$update) {
			$data_insert = array(
				'id_pegawai' => $id_pegawai,
				'periode' => $periode,
				'telat' => $telat,
				'pulang_awal' => $pc,
				'cuti' => $cuti,
				'izin' => $izin,
				'sakit' => $sakit,
				'alpha' => $alpha,
				'isoman' => $isoman,
				'jml_hari_kerja' => 0,
				'date_update' => date('Y-m-d H:i:s')
			);

			$update = $db2->insert('rekap_absensi', $data_insert);
		}


		$this->session->set_flashdata('msg_update', '<div class="alert alert-success">Data berhasil diupdate!</div>');

		redirect('absensi/lihat_absensi_pegawai/' . $id_pegawai . '/' . $nama);
	}

	function jam_absen_manual($pin, $id_pegawai, $url_nama)
	{

		$tanggal  = $this->input->post('tgl');
		$jam_masuk = $this->input->post('jam_masuk');
		$jam_pulang = $this->input->post('jam_pulang');

		//echo $jam_pulang;

		if ($jam_masuk != '') {

			$this->Absensi_model->insertJamAbsen($tanggal, $jam_masuk, $pin, 0);
		} // if jam masuk != ''

		if ($jam_pulang != '') {
			$this->Absensi_model->insertJamAbsen($tanggal, $jam_pulang, $pin, 1);
		} // if jam pulang != ''



		$tahun          = $this->session->userdata('periode_tahun');
		$bulan          = $this->session->userdata('periode_bulan');
		$periode        = $tahun . '-' . $bulan;
		$periode        = date('Y-m', strtotime($periode));
		$dataAbsensiMasuk = '';
		$data_absensi = $this->Absensi_model->getAbsensi($pin, $periode);
		//print_array($data_absensi);
		//exit;
		$tanggalInit   = '';
		$tanggalInit2  = '';

		$dataRekapMasuk = array();
		$dataRekapPulang = array();

		for ($c = 0; $c < count($data_absensi); $c++) {
			$tanggal   = $data_absensi[$c]->tanggal;
			$date      = date('Y-m-d', strtotime($tanggal));
			$time      = date('H:i', strtotime($tanggal));
			$status    = $data_absensi[$c]->status;

			if ($status == 0) {
				// $jamMasuk = '08:00:00';
				if ($tanggalInit <> $date) {
					$tanggalInit =  $date;
					array_push($dataRekapMasuk, $tanggal);
				}
			}


			if ($status == 1) {

				if ($tanggalInit2 <> $date) {
					$tanggalInit2 =  $date;
					array_push($dataRekapPulang, $tanggal);
				}
			}
		}


		$this->Absensi_model->deleteTempAbsen($pin);

		$randomCode = $this->Absensi_model->getRandomString(6);

		// print_array($dataAbsensiMasuk);
		// exit;
		$this->Absensi_model->insertTempAbsen($pin, $dataRekapMasuk, $randomCode, 0); //absen masuk
		$this->Absensi_model->insertTempAbsen($pin, $dataRekapPulang, $randomCode, 1); //absen pulang


		$this->session->set_flashdata('success', '<div class="alert alert-success"><strong>Success!!</strong> Jam absen berhasil diinput.   <span class="closebtn" onclick="this.parentElement.style.display=\'none\';">&times;</span>  </div>');
		redirect('absensi/edit_data_absensi/' . $id_pegawai . '/' . $url_nama);
	}

	function ubah_status_absen($pin, $id, $status, $nama)
	{

		$db2 = $this->load->database('database2', TRUE);
		$db2->where('id', $id);
		$db2->set('status', $status);
		$db2->update('absensi');


		redirect('absensi/raw_absensi/' . $pin . '/' . $nama);
	}
}
