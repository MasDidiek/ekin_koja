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

		$data['data_rekap']   = $this->Absensi_model->getDataRekapAbsensi($id_validator_session, $bulan, $tahun);
		//$this->load->view('absensi/main2', $data);
		$this->load->view('absensi/main', $data);
	}

	function getDataAbsenPegawai()
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');


		$data['menu']         = $this->master_model->getMenu($usergroup);
		$data['validator']    = $this->Ekin_model->getValidator($id_user);


		$this->load->view('absensi/lihat_absen', $data);
	}




	function print_absensi()
	{
		$id_pegawai = $this->session->userdata('id_user');

		$data['detail_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);


		$this->load->view('absensi/print_absensi', $data);
	}




































	function reset_data_absensi($id_pegawai, $nama, $PIN)
	{
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}


		if (strlen($bulan) == 1) {

			$bulan = '0' . $bulan;
		}
		$bulan_tahun = $tahun . '-' . $bulan;

		$sql = "DELETE FROM ts_upload_absensi WHERE pin = '$PIN' AND tanggal like '$bulan_tahun%'";
		$this->db->query($sql);


		echo 'Data has been delete';
	}


	function checked_absensi($id_pegawai, $nama)
	{
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}

		$bulan_tahun = $bulan . '_' . $tahun;
		$arra = array(
			'id_pegawai' => $id_pegawai,
			'bulan_tahun' => $bulan_tahun
		);

		$this->db->insert('check_absen', $arra);

		redirect('absensi/lihat_absensi_beta/' . $id_pegawai . '/' . $nama);
	}

	function ajax_get_data_absensi()
	{
		$tahun      = $this->session->userdata('periode_tahun');
		$bulan      = $this->session->userdata('periode_bulan');
		$id_pegawai = $this->input->post('id_pegawai');
		$detail_pegawai   		= $this->Ekin_model->getEditPegawai($id_pegawai);
		$data['detail_pegawai'] = $detail_pegawai;

		$data['absensi_harian'] = $this->Absensi_model->getDataAbsenHarian($id_pegawai, $bulan, $tahun);

		$this->load->view('absensi/ajax_view_absensi', $data);
	}


	function lihat_absensi_pegawai($id_pegawai)
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}
		$data['menu']           = $this->master_model->getMenu($usergroup);
		$detail_pegawai   		= $this->Ekin_model->getEditPegawai($id_pegawai);
		$shift 					= $detail_pegawai[0]->shift;
		$data['detail_pegawai'] = $detail_pegawai;
		$data['absensi_harian'] = $this->Absensi_model->getDataAbsenHarian($id_pegawai, $bulan, $tahun);
		$data['rekap_absensi']  = $this->Absensi_model->getRakapAbsensi($id_pegawai, $bulan, $tahun);

		$this->load->view('absensi/detal_absensi_pegawai', $data);

		//$this->load->view('absensi/insert_isolasi_mandiri', $data);
	}



	function lihat_absensi_beta($id_pegawai)
	{

		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}
		$data['menu']           = $this->master_model->getMenu($usergroup);
		$detail_pegawai   		= $this->Ekin_model->getEditPegawai($id_pegawai);
		$shift 					= $detail_pegawai[0]->shift;
		$data['detail_pegawai'] = $detail_pegawai;
		$data['absensi_harian'] = $this->Absensi_model->getDataAbsenHarian($id_pegawai, $bulan, $tahun);

		$this->load->view('absensi/lihat_absensi_beta', $data);
	}


	function ajax_refresh_data_absensi()
	{
		$id_pegawai = $this->input->post('id_pegawai');
		$detail_pegawai   		= $this->Ekin_model->getEditPegawai($id_pegawai);
		$shift 					= $detail_pegawai[0]->shift;
		$this->Absensi_model->update_data_absensi_harian($id_pegawai, $shift);

		echo 'sukses';
	}

	function deleteAbsensiHarian($id_pegawai, $nama = '')
	{

		$sql = "DELETE FROM  `absensi_harian` WHERE `id_pegawai` = $id_pegawai AND `bulan` = 1 AND `tahun` = 2021";
		$this->db->query($sql);


		redirect('absensi/insert_isolasi_mandiri/' . $id_pegawai . '/' . $nama);
	}

	function update_absensi_harian($id_pegawai, $nama = '')
	{
		$detail_pegawai   		= $this->Ekin_model->getEditPegawai($id_pegawai);
		$shift 					= $detail_pegawai[0]->shift;


		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');


		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);
		$this->db->delete('absensi_harian');


		$this->Absensi_model->update_data_absensi_harian($id_pegawai, $shift);
		$this->Absensi_model->updateDataAllRekapAbsensi($id_pegawai, $bulan, $tahun);

		redirect('absensi/insert_isolasi_mandiri/' . $id_pegawai . '/' . $nama);
	}

	function refresh_data_absensi($id_pegawai, $nama = '')
	{
		$detail_pegawai   		= $this->Ekin_model->getEditPegawai($id_pegawai);
		$shift 					= $detail_pegawai[0]->shift;


		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');


		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);
		$this->db->delete('absensi_harian');


		$this->Absensi_model->update_data_absensi_harian($id_pegawai, $shift);
		$this->Absensi_model->updateDataAllRekapAbsensi($id_pegawai, $bulan, $tahun);

		redirect('absensi/lihat_absensi_pegawai/' . $id_pegawai . '/' . $nama);
	}

	function isCurl()
	{
		return function_exists('curl_version');
	}




	function insert_isolasi_mandiri($id_pegawai)
	{

		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		$detail_pegawai   		= $this->Ekin_model->getEditPegawai($id_pegawai);
		$shift 					= $detail_pegawai[0]->shift;
		$data['detail_pegawai'] = $detail_pegawai;
		$data['absensi_harian'] = $this->Absensi_model->getDataAbsenHarian($id_pegawai, $bulan, $tahun);
		$data['rekap_absensi']  = $this->Absensi_model->getRakapAbsensi($id_pegawai, $bulan, $tahun);

		$this->load->view('absensi/insert_isolasi_mandiri', $data);
	}

	function lihat_absensi_pegawai2($id_pegawai)
	{

		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		$detail_pegawai   		= $this->Ekin_model->getEditPegawai($id_pegawai);
		$shift 					= $detail_pegawai[0]->shift;
		$data['detail_pegawai'] = $detail_pegawai;
		$data['absensi_harian'] = $this->Absensi_model->getDataAbsenHarian($id_pegawai, $bulan, $tahun);
		$data['rekap_absensi']  = $this->Absensi_model->getRakapAbsensi($id_pegawai, $bulan, $tahun);

		$this->load->view('absensi/show_absensi', $data);
	}




	function insert_process_isolasi_mandiri($id_pegawai, $nama)
	{
		$date_from = $this->input->post('date_from');
		$date_to   = $this->input->post('date_to');
		$from = format_db($date_from);
		$to = format_db($date_to);

		$data = array(
			'id_pegawai' => $id_pegawai,
			'tgl_dari' => $from,
			'tgl_sampai' => $to
		);


		$this->db->insert('ts_isolasi_mandiri', $data);


		redirect('absensi/lihat_absensi_pegawai/' . $id_pegawai);
	}



	function data_absen_dl($id_pegawai)
	{
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		if ($bulan == '') {
			$tahun = date('Y');
			$bulan = date('m');
		}


		$data['cuti_pegawai'] = $this->Absensi_model->getCutiPertahun($id_pegawai, $tahun);
		$data['absensi_harian'] = $this->Absensi_model->getDataAbsenHarian($id_pegawai, $bulan, $tahun);
		$data['detail_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);
		$data['data_isoman'] = $this->Absensi_model->getDataIsoman($id_pegawai, $bulan);

		$this->load->view('absensi/data_absen_dl', $data);
	}


	function edit_jam_kerja_perbulan($id_pegawai, $nama, $kode_pin)
	{
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		if ($bulan == '') {
			$tahun = date('Y');
			$bulan = date('m');
		}


		$data['cuti_pegawai'] = $this->Absensi_model->getCutiPertahun($id_pegawai, $tahun);
		$data['absensi_harian'] = $this->Absensi_model->getDataAbsenHarian($id_pegawai, $bulan, $tahun);
		$data['detail_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);
		$data['data_isoman'] = $this->Absensi_model->getDataIsoman($id_pegawai, $bulan);

		$this->load->view('absensi/edit_jam_kerja_perbulan', $data);
	}

	function edit_process_absen_perbulan($id_pegawai, $nama, $kd_pegawai)
	{

		//print_array($this->input->post());

		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		$tgl = $this->input->post('tgl');
		$jam_masuk = $this->input->post('jam_masuk');
		$jam_pulang = $this->input->post('jam_pulang');

		if (strlen($bulan) == 1) {
			$bulan = '0' . $bulan;
		}

		$periode = $tahun . '-' . $bulan;

		$sql = "DELETE FROM `ts_upload_absensi` WHERE pin = '$kd_pegawai' AND tanggal like '$periode%' ";
		$this->db->query($sql);

		for ($i = 0; $i < count($tgl); $i++) {
			$date = $tgl[$i];
			$in = $jam_masuk[$i];
			$out = $jam_pulang[$i];

			$newDate = $tahun . '-' . $bulan . '-' . $date;
			$new_date = format_db($newDate);

			$this->Absensi_model->insertDataUpload($kd_pegawai, $in, $out, $new_date);
		}


		redirect('absensi/lihat_absensi_pegawai/' . $id_pegawai . '/' . $nama);
	}



	function hapus_isoman($id_pegawai, $id)
	{
		$this->db->where('id', $id);
		$this->db->delete('ts_isolasi_mandiri');

		redirect('absensi/data_absen_dl/' . $id_pegawai);
	}




	function edit_process_isoman($id, $id_pegawai, $nama)
	{


		$tgl_dari   = $this->input->post('date_from');
		$tgl_sampai = $this->input->post('date_to');

		$from = format_db($tgl_dari);
		$to = format_db($tgl_sampai);


		$this->db->where('id', $id);
		$this->db->set('tgl_dari', $from);
		$this->db->set('tgl_sampai', $to);
		$this->db->update('ts_isolasi_mandiri');

		redirect('absensi/lihat_absensi_pegawai/' . $id_pegawai . '/' . $nama);
	}


	#insert absensi utk DL, ALPHA, IZIN, SAKIT
	function insert_data_absen_dl($id_pegawai)
	{

		$jns_absensi = $this->input->post('id_jenis');
		$tanggal = $this->input->post('tanggal');
		$keterangan = $this->input->post('keterangan');


		$tgl = format_db($tanggal);

		$this->master_model->insertAbsenDL($jns_absensi,  $id_pegawai, $tgl, 1, $keterangan, $id_cuti = 0);



		redirect('absensi/insert_isolasi_mandiri/' . $id_pegawai);
		//redirect('absensi/update_absensi_harian/'.$id_pegawai);
	}



	function hapus_absen_dl($id_pegawai, $id_dl,  $nama)
	{

		$this->db->where('id', $id_dl);
		$this->db->delete('ts_absen_dl');


		redirect('absensi/data_absen_dl/' . $id_pegawai . '/' . $nama);
	}

	function update_status_check()
	{

		$id_pegawai  = $this->input->post('id_pegawai');
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);
		$this->db->set('status_cek', 'valid');
		$this->db->update('ts_rekap_absensi');

		echo '<i class="fas fa-check"></i> verified';
	}


	function edit_jam_absen($id_pegawai, $nama, $tgl)
	{
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		$detail_pegawai   		= $this->Ekin_model->getEditPegawai($id_pegawai);
		$shift 					= $detail_pegawai[0]->shift;
		$data['detail_pegawai'] = $detail_pegawai;
		$data['absensi_harian'] = $this->Absensi_model->getDataAbsenHarian($id_pegawai, $bulan, $tahun);

		$this->load->view('absensi/edit_jam_absen', $data);
	}


	function edit_proses_jam_absen($id_pegawai, $nama, $tgl, $kd_pegawai)
	{

		$jam_masuk  = $this->input->post('jam_masuk');
		$jam_pulang = $this->input->post('jam_pulang');

		$this->db->select('id');
		$this->db->where('pin', $kd_pegawai);
		$this->db->where('tanggal', $tgl);
		$qry = $this->db->get_where('ts_upload_absensi', array('pin' => $kd_pegawai, 'tanggal' => $tgl));
		$cek = $qry->num_rows();
		if ($cek == 0) {

			$arrayInsert = array(
				'pin' => $kd_pegawai,
				'jam_absen_masuk' => $jam_masuk,
				'jam_absen_keluar' => $jam_pulang,
				'tanggal' => $tgl,
			);

			$this->db->insert('ts_upload_absensi', $arrayInsert);
		} else {
			$this->db->where('pin', $kd_pegawai);
			$this->db->where('tanggal', $tgl);
			$this->db->set('jam_absen_masuk', $jam_masuk);
			$this->db->set('jam_absen_keluar', $jam_pulang);
			$this->db->update('ts_upload_absensi');
		}




		redirect('absensi/update_absensi_harian/' . $id_pegawai . '/' . $nama);
	}



	function save_pengaturan_shift($id_pegawai,  $nama)
	{

		$tgl      = $this->input->post('tgl');
		$id_shift = $this->input->post('id_shift');		//print_array($this->input->post());


		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		$bulan_tahun = '01-' . $bulan . '-' . $tahun;
		$blnthn = date('m-Y', strtotime($bulan_tahun));

		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('bulan_tahun', $blnthn);
		$this->db->delete('ts_shift_kerja');


		for ($a = 0; $a < count($tgl); $a++) {

			$tanggal = $tgl[$a];
			$shift   = $id_shift[$a];

			$this->Absensi_model->insert_jadwal_shift($tanggal, $id_pegawai, $shift, $blnthn);
		}




		redirect('absensi/insert_isolasi_mandiri/' . $id_pegawai . '/' . $nama);
	}









	function add_note_absensi()
	{
		$id = $this->input->post('id');
		$usergroup = $this->session->userdata('usergroup');
		$data['menu']           = $this->master_model->getMenu($usergroup);
		$data['data_edit'] = $this->Absensi_model->getDataEditAbsenHarian($id);

		$this->load->view('absensi/add_note_absensi', $data);
	}

	function add_note_absensi_admin()
	{
		$id = $this->input->post('id');
		$usergroup = $this->session->userdata('usergroup');
		$data['menu']           = $this->master_model->getMenu($usergroup);
		$data['data_edit'] = $this->Absensi_model->getDataEditAbsenHarian($id);

		$this->load->view('absensi/add_note_absensi_admin', $data);
	}


	function edit_absensi_harian($id)
	{


		$usergroup = $this->session->userdata('usergroup');
		$data['menu']           = $this->master_model->getMenu($usergroup);
		$data['data_edit'] = $this->Absensi_model->getDataEditAbsenHarian($id);

		$this->load->view('absensi/edit_absensi_harian', $data);
	}




	function insert_note_absen($id_pegawai)
	{
		$id 				= $this->input->post('id_absen'); //dl, cuti, izin, dll
		$jns_absensi 		= $this->input->post('id_pilihan'); //dl, cuti, izin, dll
		$keterangan 		= $this->input->post('keterangan');
		$tgl 				= $this->input->post('tanggal');
		$tgl				= format_db($tgl);

		$in_out = 1;
		if ($jns_absensi <> '') {


			$this->master_model->insertAbsenDL($jns_absensi,  $id_pegawai, $tgl, $in_out, $keterangan, $id_cuti = 0);
			$this->master_model->updateAbsensiHarian($id, $jns_absensi);
		} else {

			$detail_pegawai   	= $this->Ekin_model->getEditPegawai($id_pegawai);
			$nip 				= $detail_pegawai[0]->nip;
			$kd_pegawai 		= substr($nip, -4);
			$jam_masuk  		= $this->input->post('jam_masuk');
			$jam_keluar = $this->input->post('jam_keluar');

			if ($jam_masuk == '') {
				$jam_masuk = '-';
			}

			if ($jam_keluar == '') {
				$jam_keluar = '-';
			}


			$this->Absensi_model->insertTSUploadAbsensi($kd_pegawai, 0, $tgl, $jam_masuk);
			$this->Absensi_model->insertTSUploadAbsensi($kd_pegawai, 1, $tgl, $jam_keluar);


			$data = array(
				'absen_masuk' => $jam_masuk,
				'absen_keluar' => $jam_keluar,
				'terlambat' => 0,
				'pulang_cepat' => 0,
				'keterangan' => ''
			);



			$this->db->where('id', $id);
			$this->db->update('absensi_harian', $data);


			/*
			$this->update_absensi_harian($id_pegawai, $nama='');*/
		}

		redirect('absensi/lihat_absensi_pegawai/' . $id_pegawai);
	}

	function edit_absensi_masuk($id, $id_pegawai, $nip)
	{
		$data_edit = $this->Absensi_model->getDataEditAbsenHarian($id);

		$id = $data_edit[0]->id;
		$id_pegawai = $data_edit[0]->id_pegawai;
		$absen_masuk = $data_edit[0]->absen_masuk;
		$tgl = $data_edit[0]->tgl;
		$bulan = $data_edit[0]->bulan;
		$tahun = $data_edit[0]->tahun;
		if ($tgl < 10) {
			$tgl = '0' . $tgl;
		}
		if ($bulan < 10) {
			$bulan = '0' . $bulan;
		}

		$tanggal = $tgl . '-' . $bulan . '-' . $tahun;
		echo '

		   <h3>Edit Absen Masuk</h3>
		 	<form method="post" name="add_keterangan" action="' . base_url() . 'absensi/edit_process_absen_masuk/' . $id . '/' . $id_pegawai . '/' . $nip . '">
               <label>Tanggal :</label>
               <input type="text" name="tgl" class="form-tanggal" value="' . $tanggal . '">
               <br>

                <label>Absen Masuk :</label>
               <input type="text" name="absen_masuk"  class="form-tanggal" value="' . $absen_masuk . '">
               <br>
			   <label>&nbsp;</label>
			   <button type="submit" class="btn btn-success btn-float"> <i class="fa fa-check"></i> Simpan</button>
			</form> ';
	}

	function edit_absensi_keluar($id, $id_pegawai, $nip)
	{

		$data_edit = $this->Absensi_model->getDataEditAbsenHarian($id);

		$id = $data_edit[0]->id;
		$id_pegawai = $data_edit[0]->id_pegawai;
		$absen_keluar = $data_edit[0]->absen_keluar;
		$tgl = $data_edit[0]->tgl;
		$bulan = $data_edit[0]->bulan;
		$tahun = $data_edit[0]->tahun;
		if ($tgl < 10) {
			$tgl = '0' . $tgl;
		}
		if ($bulan < 10) {
			$bulan = '0' . $bulan;
		}

		$tanggal = $tgl . '-' . $bulan . '-' . $tahun;
		echo '
		 <h3>Edit Absen Pulang</h3>
		 	<form method="post" name="add_keterangan" action="' . base_url() . 'absensi/edit_process_absen_keluar/' . $id . '/' . $id_pegawai . '/' . $nip . '">
               <label>Tanggal :</label>
               <input type="text" name="tgl" class="form-tanggal" value="' . $tanggal . '">
               <br>

                <label>Absen Keluar :</label>
               <input type="text" name="absen_keluar"  class="form-tanggal" value="' . $absen_keluar . '">
               <br>
			   <label>&nbsp;</label>
			   <button  type="submit" class="btn btn-success btn-float"> <i class="fa fa-check"></i> Simpan</button>
			</form> ';
	}

	function process_edit_jam_absen()
	{


		$tgl 		 	 = $this->input->post('tgl');
		$jam_absen 		 = $this->input->post('jam_absen');
		$transaksi 		 = $this->input->post('transaksi');
		$nip 		 	 = $this->input->post('nip');
		$id_absen 		 = $this->input->post('id_absen');
		$id_pegawai 	 = $this->input->post('id_pegawai');


		$tgl 		     = format_db($tgl);
		$tanggal         = $tgl . ' ' . $jam_absen;

		$this->Absensi_model->insertTSUploadAbsensi($nip, $transaksi, $tgl, $jam_absen);

		$this->update_absensi_harian($id_pegawai, $nama = '');

		/*
		$telatMenit = $this->master_model->hitung_telat($absen_masuk, 9);
		$data2 = array(
			'absen_masuk' => $absen_masuk,
			'terlambat' => $telatMenit,
		);


		$this->db->where('id', $id);
		$this->db->update('absensi_harian', $data2);
		$nama = '';*/
		redirect('absensi/lihat_absensi_beta/' . $id_pegawai . '/' . $nama);
	}



	function edit_process_absen_masuk($id, $id_pegawai, $nip)
	{
		$tgl 		 = $this->input->post('tgl');
		$absen_masuk = $this->input->post('absen_masuk');
		$tgl 		 = format_db($tgl);

		$tanggal = $tgl . ' ' . $absen_masuk;
		$this->master_model->insertTS_absensi($tanggal, $nip, 0);
		$telatMenit = $this->master_model->hitung_telat($absen_masuk, 9);
		$data2 = array(
			'absen_masuk' => $absen_masuk,
			'terlambat' => $telatMenit,
		);


		$this->db->where('id', $id);
		$this->db->update('absensi_harian', $data2);
		$nama = '';
		redirect('absensi/lihat_absensi_beta/' . $id_pegawai . '/' . $nama);
	}




	function edit_process_absensi_harian($id, $id_pegawai)
	{


		//print_array($this->input->post());
		$tgl = $this->input->post('tgl');
		$jns_absen = $this->input->post('jns_absen');
		$keterangan = $this->input->post('keterangan');
		$tgl = format_db($tgl);
		$this->master_model->insertAbsenDL($jns_absen,  $id_pegawai, $tgl, 1, $keterangan, $id_cuti = 0);

		$nama = '';
		redirect('absensi/update_absensi_harian/' . $id_pegawai . '/' . $nama);
	}

	function delete_absen_dl($id_pegawai, $nama, $tgl, $kode_pegawai,  $id_absen, $id_absen_dl)
	{

		$this->db->where('id', $id_absen_dl);
		$this->db->delete('ts_absen_dl');

		$dataUpload = 	$this->Absensi_model->getTsUploadAbsensi($kode_pegawai, $tgl);
		if (!empty($dataUpload)) {
			$jam_masuk  = $dataUpload[0]->jam_absen_masuk;
			$jam_keluar = $dataUpload[0]->jam_absen_keluar;
		} else {
			$jam_masuk   = '-';
			$jam_keluar  = '-';
		}

		$dataArray = array(
			'absen_masuk'  =>  $jam_masuk,
			'absen_keluar' => $jam_keluar,
			'keterangan'   => '',
			'terlambat' => 0
		);

		$this->db->where('id', $id_absen);
		$this->db->update('absensi_harian', $dataArray);

		redirect('absensi/lihat_absensi_pegawai/' . $id_pegawai . '/' . $nama);
	}

	function hapus_absensi_dl($id_pegawai, $tgl)
	{

		$this->db->where('tanggal', $tgl);
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->delete('ts_absen_dl');


		$explode = explode("-", $tgl);
		$tahun   = $explode[0];
		$bulan   = $explode[1];
		$tanggal = $explode[2];

		$sql = "UPDATE absensi_harian SET absen_masuk = '', absen_keluar = '', terlambat = 0, pulang_cepat =0, keterangan = '' WHERE id_pegawai = $id_pegawai AND tgl = $tanggal AND bulan = $bulan AND tahun = '$tahun'";
		$this->db->query($sql);

		$nama = '';
		redirect('absensi/update_absensi_harian/' . $id_pegawai . '/' . $nama);
	}

	function lihat_data_absen($id_pegawai, $pin, $tgl)
	{

		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$data['menu']           = $this->master_model->getMenu($usergroup);
		$data['data_absen']     = $this->Absensi_model->getDataRaw($pin, $tgl);


		$this->load->view('absensi/lihat_data_absen', $data);
	}

	function hapus_data_raw($id, $id_pegawai, $pin, $tgl)
	{
		$this->db->where('id', $id);
		$this->db->delete('ts_absensi');

		redirect('absensi/lihat_data_absen/' . $id_pegawai . '/' . $pin . '/' . $tgl);
	}


	function delete_data_absensi($id_pegawai, $pin, $tgl)
	{

		$id_absen = $this->input->post('id_absen');
		for ($a = 0; $a < count($id_absen); $a++) {
			$id = $id_absen[$a];
			$this->db->where('id', $id);
			$this->db->delete('ts_absensi');
		}



		redirect('absensi/lihat_data_absen/' . $id_pegawai . '/' . $pin . '/' . $tgl);
	}



	function updateRekapAbsensiPerPegawai($id_pegawai)
	{

		$id_user   = $this->session->userdata('id_user');

		$id_validator_session = $this->session->userdata('id_validator_session');
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		if ($id_validator_session == '') {
			$id_validator_session = $id_user;
		}

		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}

		$this->Absensi_model->updateDataAllRekapAbsensi($id_pegawai, $bulan, $tahun);


		redirect('absensi/index');
	}





	function updateRakapAbsensi()
	{

		$id_user   = $this->session->userdata('id_user');

		$id_validator_session = $this->session->userdata('id_validator_session');
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		if ($id_validator_session == '') {
			$id_validator_session = $id_user;
		}

		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}




		$periode = $tahun . '-' . $bulan;
		$periode = date('Y-m', strtotime($periode));

		ini_set("allow_url_fopen", 1);
		$url = 'http://puskesmascilincing.id/e-absensi/api/getDataRekap/' . $periode;
		$ch = curl_init();
		// IMPORTANT: the below line is a security risk, read https://paragonie.com/blog/2017/10/certainty-automated-cacert-pem-management-for-php-software
		// in most cases, you should set it to true
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_URL, $url);
		$result = curl_exec($ch);
		curl_close($ch);

		$obj = json_decode($result);
		$data = $obj->data;

		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);
		$this->db->delete('ts_rekap_absensi');

		for ($a = 0; $a < count($data); $a++) {
			$telat = $data[$a]->telat;
			$pulang_awal = $data[$a]->pulang_awal;
			$cuti = $data[$a]->cuti;
			$izin = $data[$a]->izin;
			$sakit = $data[$a]->sakit;
			$alpha = $data[$a]->alpha;
			$isoman = $data[$a]->isoman;
			$nip = $data[$a]->nip;

			$id_pegawai = $this->Pegawai_model->getidPegawaiByNIP($nip);

			$date_update = date('Y-m-d');

			$dataInsert = array(
				'id_pegawai' => $id_pegawai,
				'terlambat' => $telat,
				'sakit' => $sakit,
				'izin' => $izin,
				'cuti' => $cuti,
				'dl' => 0,
				'positif_covid' => $isoman,
				'pc' => $pulang_awal,
				'bulan' => $bulan,
				'tahun' => $tahun,
				'date_update' => $date_update
			);

			$this->db->insert('ts_rekap_absensi', $dataInsert);
		}

		redirect('absensi/index');
	}


	function lihat_absensi_pegawai_shift($id_pegawai)
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$data['menu']         = $this->master_model->getMenu($usergroup);

		$detail_pegawai   = $this->Ekin_model->getEditPegawai($id_pegawai);
		$data['detail_pegawai'] = $detail_pegawai;



		$this->load->view('absensi/lihat_absensi_pegawai_shift', $data);
	}

	function my_absensi()
	{

		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');


		$data['menu']         = $this->master_model->getMenu($usergroup);
		$data['validator']    = $this->Ekin_model->getValidator($id_user);


		$this->load->view('absensi/lihat_absen', $data);
	}



	function testApi()
	{

		$url = 'https://puskesmascilincing.jakarta.go.id/';

		ini_set("allow_url_fopen", 1);

		$ch = curl_init();
		// IMPORTANT: the below line is a security risk, read https://paragonie.com/blog/2017/10/certainty-automated-cacert-pem-management-for-php-software
		// in most cases, you should set it to true
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_URL, $url);
		$result = curl_exec($ch);

		echo $result;
		curl_close($ch);

		$obj = json_decode($result);
	}





	public function update_data_absen_api($nip, $periode)
	{
		$new_periode = date('Y-m', strtotime($periode));
		$url = API_ABSEN . 'updateMyAbsensi/' . $nip . '/' . $new_periode;

		ini_set("allow_url_fopen", 1);

		$ch = curl_init();
		// IMPORTANT: the below line is a security risk, read https://paragonie.com/blog/2017/10/certainty-automated-cacert-pem-management-for-php-software
		// in most cases, you should set it to true
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_URL, $url);
		$result = curl_exec($ch);
		curl_close($ch);

		$obj = json_decode($result);



		redirect('absensi/my_absensi');
	}






	function print_absen_api()
	{
		$id_pegawai 		= $this->session->userdata('id_user');
		$usergroup 			= $this->session->userdata('usergroup');
		$tahun 				= $this->session->userdata('periode_tahun');
		$bulan 				= $this->session->userdata('periode_bulan');
		$update_absen       = $this->session->userdata('update_absen');
		$nip 		= $this->session->userdata('nip');


		$detail_pegawai   		= $this->Ekin_model->getEditPegawai($id_pegawai);

		if ($bulan == '') {
			$tahun = date('Y');
			$bulan = date('m');
		}

		if (strlen($bulan) == 1 &&  $bulan < 10) {
			$bulan = '0' . $bulan;
		}

		$periode = $tahun . '-' . $bulan;
		$data['menu']           = $this->master_model->getMenu($usergroup);
		$data['detail_pegawai'] = $detail_pegawai;



		$url = API_ABSEN . 'getApiAbsen/' . $nip . '/' . $periode;
		ini_set("allow_url_fopen", 1);

		$ch = curl_init();
		// IMPORTANT: the below line is a security risk, read https://paragonie.com/blog/2017/10/certainty-automated-cacert-pem-management-for-php-software
		// in most cases, you should set it to true
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_URL, $url);
		$result = curl_exec($ch);
		curl_close($ch);

		$obj = json_decode($result);
		$data['absensi_harian'] = $obj->data;

		$this->load->view('absensi/print_absensi', $data);
	}


	function atur_shift_api()
	{
		$id_pegawai 		= $this->session->userdata('id_user');
		$usergroup 			= $this->session->userdata('usergroup');
		$tahun 				= $this->session->userdata('periode_tahun');
		$bulan 				= $this->session->userdata('periode_bulan');
		$update_absen       = $this->session->userdata('update_absen');
		$nip 		= $this->session->userdata('nip');


		$detail_pegawai   		= $this->Ekin_model->getEditPegawai($id_pegawai);

		if ($bulan == '') {
			$tahun = date('Y');
			$bulan = date('m');
		}

		if (strlen($bulan) == 1 &&  $bulan < 10) {
			$bulan = '0' . $bulan;
		}


		$bulan_tahun = $bulan . '-' . $tahun;

		$data['menu']           = $this->master_model->getMenu($usergroup);
		$data['detail_pegawai'] = $detail_pegawai;
		//$data['absensi_harian'] = $this->Absensi_model->getDataAbsenHarian($id_pegawai, $bulan, $tahun);
		$data['cekShift'] 		= $this->Absensi_model->cekShift($id_pegawai, $bulan_tahun);

		$periode = $tahun . '-' . $bulan;
		$url = API_ABSEN . 'getApiAbsen/' . $nip . '/' . $periode;
		ini_set("allow_url_fopen", 1);

		$ch = curl_init();
		// IMPORTANT: the below line is a security risk, read https://paragonie.com/blog/2017/10/certainty-automated-cacert-pem-management-for-php-software
		// in most cases, you should set it to true
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_URL, $url);
		$result = curl_exec($ch);
		curl_close($ch);

		$obj = json_decode($result);
		$data['absensi_harian'] = $obj->data;

		$this->load->view('absensi/edit_shift_kerja', $data);
	}


	function save_atur_shift()
	{


		$nip 	       = $this->session->userdata('nip');
		$dataPost      = $this->input->post();
		$tahun 		   = $this->session->userdata('periode_tahun');
		$bulan 		   = $this->session->userdata('periode_bulan');
		$periode 	   = $tahun . '-' . $bulan;

		$url = API_ABSEN . 'updateShift/';
		//Initiate cURL.
		$ch = curl_init($url);

		//The JSON data.
		$jsonData = array('nip' => $nip, 'periode' => $periode, 'data_shift' => $dataPost);


		//Encode the array into JSON.
		$jsonDataEncoded = json_encode($jsonData);
		//Tell cURL that we want to send a POST request.
		curl_setopt($ch, CURLOPT_POST, 1);
		//Attach our encoded JSON string to the POST fields.
		curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDataEncoded);
		//Set the content type to application/json
		curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

		//Execute the request
		$result = curl_exec($ch);

		$obj = json_decode($result);

		redirect('absensi/my_absensi');
	}



	function getAbsensiHarian($tgl, $id_pegawai)
	{

		$tgl = date('d-m-Y', strtotime($tgl));

		$explod_date = explode("-", $tgl);
		$tahun = $explod_date[2];
		$bulan = $explod_date[1];
		$tanggal = $explod_date[0];

		$sql = "SELECT id, jam_kerja FROM absensi_harian WHERE id_pegawai = $id_pegawai AND tahun = $tahun AND bulan = $bulan AND tgl = $tanggal ";

		$qry = $this->db->query($sql);
		$row = $qry->result();

		return $row;
	}



	function update_data_my_absensi($id_pegawai = 0)
	{
		if ($id_pegawai == 0) {
			$id_pegawai 		= $this->session->userdata('id_user');
		}

		$detail_pegawai   	= $this->Ekin_model->getEditPegawai($id_pegawai);
		$shift 				= $detail_pegawai[0]->shift;


		$tahun 				= $this->session->userdata('periode_tahun');
		$bulan 				= $this->session->userdata('periode_bulan');
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);
		$this->db->delete('absensi_harian');


		$this->Absensi_model->update_data_absensi_harian($id_pegawai, $shift);
		$this->Absensi_model->updateDataAllRekapAbsensi($id_pegawai, $bulan, $tahun);



		$timestamp = date('Y-m-d');
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->set('last_update_absen', $timestamp);
		$this->db->update('mst_pegawai');

		echo '
			<div class="message-box success">
					<br> Success !! <br>
				   <P style="color:rgba(50,50,50,1.00); font-size:16px;"> Data absensi berhasil diupdate.</P>


					<a href="' . base_url() . 'absensi/my_absensi" class="btn btn-danger">Tutup</a>

				</div>';
	}


	function print_absen_pegawai($id_pegawai)
	{

		$usergroup 			= $this->session->userdata('usergroup');
		$tahun 				= $this->session->userdata('periode_tahun');
		$bulan 				= $this->session->userdata('periode_bulan');
		$update_absen       = $this->session->userdata('update_absen');


		if ($bulan == '') {
			$tahun = date('Y');
			$bulan = date('m');
		}
		$bulan_tahun = $bulan . '-' . $tahun;

		$data['menu']           = $this->master_model->getMenu($usergroup);
		//$data['detail_pegawai'] = $detail_pegawai;


		$this->load->view('absensi/print_absen_pegawai', $data);
	}


	function raw_data($id_pegawai, $nama, $kode_pegawai)
	{
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		if ($bulan == '') {
			$tahun = date('Y');
			$bulan = date('m');
		}

		$date = $tahun . '-' . $bulan . '-01 00:00:01';

		$data['data_row']  = $this->Ekin_model->select_in("ts_absensi", "*", "WHERE id_pegawai = '$kode_pegawai' AND tanggal >= '$date' ORDER BY tanggal ASC");
		$this->load->view('absensi/raw_data_absensi', $data);
	}


	function edit_raw_data($id_pegawai, $nama, $kode_pegawai)
	{

		$id = $this->input->post('id_absen');
		$status = $this->input->post('edit_transaski');

		$this->db->where('id', $id);
		$this->db->set('transaksi', $status);
		$this->db->update('ts_absensi');

		redirect('absensi/raw_data/' . $id_pegawai . '/' . $nama . '/' . $kode_pegawai);
	}

	function insert_keterangan_absen($id_pegawai_url = '')
	{
		if ($id_pegawai_url == '') {
			$id_pegawai = $this->session->userdata('id_user');
		} else {
			$id_pegawai = $id_pegawai_url;
		}
		$jns = $this->input->post('jns_absen'); //dl, cuti, izin, dll
		$keterangan = $this->input->post('keterangan');
		$tgl = $this->input->post('tanggal');
		$tgl = format_db($tgl);


		$in_out = 1;

		$this->master_model->insertAbsenDL($jns,  $id_pegawai, $tgl, $in_out, $keterangan, $id_cuti = 0);

		if ($id_pegawai_url == '') {
			redirect('absensi/my_absensi');
		} else {
			redirect('absensi/lihat_absensi_pegawai/' . $id_pegawai);
		}
	}

	function hapus_keterangan_absen($id_peg, $id)
	{

		$this->db->where('id', $id);
		$this->db->delete('ts_absen_dl');

		redirect('absensi/lihat_absensi_pegawai/' . $id_peg);
	}




	/*	function updateRekapAbsensi()
	{

		$id_pegawai = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
	//	$dataPegawai = $this->Ekin_model->select_in('mst_pegawai', 'id_pegawai, nip, nama', "WHERE status_pegawai = 2 ORDER BY id_pegawai ASC");
	//	print_array($dataPegawai);
exit;
	//	$data['menu']           = $this->master_model->getMenu($usergroup);
	//	$data['data_pegawai']= $this->Ekin_model->select_in('mst_pegawai', 'id_pegawai, nip, nama', "WHERE status_pegawai = 2 ORDER BY id_pegawai ASC");
		//$this->load->view('absensi/update_rekap_absensi', $data);
	}
*/

	function insertProcessAbsen()
	{
		$id_pegawai = 381;
		$jns_absen = 1;
		$tgl = '2019-10-04';
		$time   = '13:50:00';
		$datetime = $tgl . ' ' . $time;


		$detPegawai   = $this->master_model->getDetPegawai($id_pegawai);
		$nip 		  = $detPegawai[0]->nip;
		$id_puskesmas = $detPegawai[0]->id_puskesmas;
		$kd_pegawai = substr($nip, -4);

		$dataInsert = array(
			'tanggal' => $datetime,
			'id_pegawai' => $kd_pegawai,
			'transaksi' => $jns_absen,
			'id_puskesmas' => 1

		);



		$this->db->insert('ts_absensi', $dataInsert);
		echo 'oke';
		//print_array($dataInsert);

	}

	function insert_raw_data($id_pegawai, $nama, $Kode_peg)
	{
		$tanggal  = $this->input->post('tanggal');
		$jam      = $this->input->post('jam');
		$menit    = $this->input->post('menit');

		$tanggal  = format_db($tanggal);
		$datetime = $tanggal . ' ' . $jam . ':' . $menit . ':00';


		$status = $this->input->post('status');

		$dataInsert = array(
			'tanggal' => $datetime,
			'id_pegawai' => $Kode_peg,
			'transaksi' => $status,
			'id_puskesmas' => 1

		);



		$this->db->insert('ts_absensi', $dataInsert);

		redirect('absensi/raw_data/' . $id_pegawai . '/' . $nama . '/' . $Kode_peg . '/data_inserted');
	}

	function insert_absensi_manual($id_pegawai)
	{

		$tgl_get = $this->input->post('tgl_get');
		$expl = explode("|", $tgl_get);
		$jns_absen = $expl[0];
		$tgl = $expl[1];
		$jam     = $this->input->post('jam');

		$date   = format_db($tgl);
		$time   = $jam . ':00';
		$datetime = $date . ' ' . $time;

		$detPegawai   = $this->master_model->getDetPegawai($id_pegawai);
		$nip 		  = $detPegawai[0]->nip;
		$id_puskesmas = $detPegawai[0]->id_puskesmas;
		$kd_pegawai = substr($nip, -4);

		$dataInsert = array(
			'tanggal' => $datetime,
			'id_pegawai' => $kd_pegawai,
			'transaksi' => $jns_absen,
			'id_puskesmas' => 1

		);

		//print_array($dataInsert);
		//exit;

		$this->db->insert('ts_absensi', $dataInsert);

		//redirect('absensi/lihat_absensi_pegawai/'.$id_pegawai);

		//echo 'updated';

		//echo '<a href="'.base_url().'absensi/lihat_absensi_pegawai/'.$id_pegawai.'">back</a>';

	}




	function sinkronisasi_absensi()
	{
		$bulan = $this->input->post('bulan');
		$tahun = $this->input->post('tahun');

		$today = date('Y-m-d');

		$datapegawai = $this->Ekin_model->select_in('mst_pegawai', 'nip, id_pegawai', "WHERE usergroup = 0 ORDER BY nama ASC LIMIT 400 OFFSET 0");

		for ($a = 0; $a < count($datapegawai); $a++) {
			$nip        = $datapegawai[$a]->nip;
			$id_pegawai        = $datapegawai[$a]->id_pegawai;

			$kd_pegawai = substr($nip, -4);

			$checkRekap = $this->Ekin_model->cekRekapAbsen($id_pegawai, $bulan, $tahun);

			//print_array($checkRekap);
			if (!empty($checkRekap)) {
				$id = $checkRekap[0]->id;
				$date_update = $checkRekap[0]->date_update;


				$date1 = strtotime($date_update); //tgl_update
				$date2 = strtotime($today); //hari ini

				//update data rekap
				$this->Ekin_model->updateRekapAbsensi($id_pegawai, $nip, $bulan, $tahun, $id);
				echo 'update <br>';
			} else {

				$this->Ekin_model->insertRekapAbsensi($id_pegawai, $nip, $bulan, $tahun);
				echo 'insert <br>';
			}
		}
	}

	function sinkronDataAbsen($kd_pegawai)
	{
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}

		$bln_thn = $tahun . '-' . $bulan;

		$this->db->select('*');
		$this->db->from('ts_upload_absensi');
		$this->db->where('pin', $kd_pegawai);
		$this->db->like('tanggal', $bln_thn, 'after');
		$query = $this->db->get();
		$row = $query->result();

		print_array($row);
	}


	function atur_shift_pegawai($id_pegawai, $nama, $kd_pegawai)
	{
		$usergroup = $this->session->userdata('usergroup');
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}
		$data['menu']           = $this->master_model->getMenu($usergroup);
		$detail_pegawai   		= $this->Ekin_model->getEditPegawai($id_pegawai);
		$shift 					= $detail_pegawai[0]->shift;
		$data['detail_pegawai'] = $detail_pegawai;
		$data['absensi_harian'] = $this->Absensi_model->getDataAbsenHarian($id_pegawai, $bulan, $tahun);


		$data['mst_shift'] = $this->master_model->getDataMasterShift();

		$this->load->view('absensi/atur_shift_pegawai2', $data);
		//$this->load->view('absensi/atur_shift_pegawai', $data);
	}

	function save_edit_shift($id_pegawai, $nama, $kd_pegawai)
	{
		//print_array($this->input->post());
		//exit;

		$id_shift  = $this->input->post('id_shift');
		$tgl  = $this->input->post('tgl');
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		$id_absen  = $this->input->post('id_absen');

		if ($bulan == '') {
			$tahun = date('Y');
			$bulan = date('m');
		}

		if (strlen($bulan) == 1 &&  $bulan < 10) {
			$bulan = '0' . $bulan;
		}

		$bulan_tahun = $bulan . '-' . $tahun;
		//$cekDataShift = $this->Absensi_model->cekShift($id_pegawai, $bulan_tahun);
		//echo $cekDataShift;
		//exit;

		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('bulan_tahun', $bulan_tahun);
		$this->db->delete('ts_shift_kerja');

		for ($a = 0; $a < count($id_shift); $a++) {

			$shift = $id_shift[$a];
			$date  = $tgl[$a];
			$namaShfit = $this->master_model->getNamaShift($shift);

			$jamKerja  = $this->master_model->getJamKerjaShift($shift);
			$jamMasuk  = $jamKerja[0];
			$jamKeluar = $jamKerja[1];
			$jamKerja  = $jamMasuk . '-' . $jamKeluar;

			$this->Absensi_model->insert_jadwal_shift($date, $id_pegawai, $shift, $bulan_tahun);

			$id_absensi_harian = $id_absen[$a];
			$this->db->where('id', $id_absensi_harian);
			$this->db->set('shift', $namaShfit);
			$this->db->set('jam_kerja', $jamKerja);
			$this->db->update('absensi_harian');
		}

		redirect('absensi/atur_shift_pegawai/' . $id_pegawai . '/' . $nama . '/' . $kd_pegawai);
	}


	function atur_myshift()
	{
		$id_pegawai = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}
		$data['menu']           = $this->master_model->getMenu($usergroup);
		$detail_pegawai   		= $this->Ekin_model->getEditPegawai($id_pegawai);
		$shift 					= $detail_pegawai[0]->shift;
		$data['detail_pegawai'] = $detail_pegawai;
		$data['absensi_harian'] = $this->Absensi_model->getDataAbsenHarian($id_pegawai, $bulan, $tahun);
		$data['mst_shift'] = $this->master_model->getDataMasterShift();

		$this->load->view('absensi/atur_myshift', $data);
	}


	function save_atur_myshift()
	{
		$id_pegawai = $this->session->userdata('id_user');
		$id_shift  = $this->input->post('id_shift');
		$tgl  = $this->input->post('tgl');
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		if ($bulan == '') {
			$tahun = date('Y');
			$bulan = date('m');
		}

		if (strlen($bulan) == 1 &&  $bulan < 10) {
			$bulan = '0' . $bulan;
		}

		$bulan_tahun = $bulan . '-' . $tahun;
		$cekDataShift = $this->Absensi_model->cekShift($id_pegawai, $bulan_tahun);
		for ($a = 0; $a < count($id_shift); $a++) {

			$shift = $id_shift[$a];
			$date  = $tgl[$a];
			$namaShfit = $this->master_model->getNamaShift($shift);

			if ($cekDataShift == false) {
				$this->Absensi_model->insert_jadwal_shift($date, $id_pegawai, $shift, $bulan_tahun);
			} else {

				$id_shift_db = $this->Absensi_model->getIDShift($id_pegawai, $date, $bulan_tahun);
				$sql = "UPDATE ts_shift_kerja SET shift = $shift WHERE id = $id_shift_db";
				$this->db->query($sql);
			}
		}


		redirect('absensi/info_update_shift');
	}


	function info_update_shift()
	{
		$id_pegawai = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');

		$data['menu']           = $this->master_model->getMenu($usergroup);
		$this->load->view('absensi/info_update_shift', $data);
	}







	function update_shift_perhari()
	{
		$data_post  = $this->input->post('data_post');
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}

		if (strlen($bulan) == 1 &&  $bulan < 10) {
			$bulan = '0' . $bulan;
		}
		$id_pegawai = $this->session->userdata('id_user');

		$bulan_tahun = $bulan . '-' . $tahun;


		$eplo     = explode("_", $data_post);

		//print_array($eplo);
		$shift      = $eplo[0];
		$nama_shift =  $eplo[1];
		$tgl 		=  $eplo[2];
		$id_absen_harian 		=  $eplo[3];
		$jam_kerja 		=  $eplo[4];


		$sql = "UPDATE ts_shift_kerja SET shift = $shift WHERE id_pegawai = $id_pegawai AND tanggal = $tgl AND bulan_tahun = '$bulan_tahun'";
		$this->db->query($sql);


		$sql2 = "UPDATE absensi_harian SET shift = '$nama_shift', jam_kerja = '$jam_kerja ' WHERE id = $id_absen_harian";

		echo $sql2;
		$this->db->query($sql2);

		return true;

		//echo 'edited';



	}






















	function save_shift_absensi()
	{

		$jadwal_shift = $this->input->post('jadwal_shift');
		$id_pegawai = $this->session->userdata('id_user');
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}


		//print_array($jadwal_shift);

		$bulan_tahun = $bulan . '-' . $tahun;

		for ($a = 0; $a < count($jadwal_shift); $a++) {
			$tgl = $a + 1;
			$shift_kerja = $jadwal_shift[$a];


			$this->Ekin_model->insert_jadwal_shift($tgl, $id_pegawai, $shift_kerja, $bulan_tahun);
		}


		redirect('absensi/my_absensi');
	}


	function update_rekap_absensi()
	{
		/*$data['data_pegawai']= $this->Ekin_model->select_in('mst_pegawai', '*', "WHERE usergroup = 0  ORDER BY nama ASC");
		$data['datapegawai']= $this->Ekin_model->select_in('mst_pegawai', 'nama', "WHERE usergroup = 0 ORDER BY nama ASC");
		$this->load->view('absensi/update_rekap_absensi', $data);*/
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		//$id_pegawai = $this->input->post('id_pegawai');
		$id_pegawai = $this->uri->segment(3);
		if ($bulan == '') {
			$bulan = date('m');
			$tahun = date('Y');
		}

		$today = date('Y-m-d');
		$detail_pegawai   = $this->Ekin_model->getEditPegawai($id_pegawai);
		$nip = $detail_pegawai[0]->nip;

		$checkRekap = $this->Ekin_model->cekRekapAbsen($id_pegawai, $bulan, $tahun);


		if (!empty($checkRekap)) {
			$id = $checkRekap[0]->id;
			$date_update = $checkRekap[0]->date_update;

			$this->Ekin_model->updateRekapAbsensi($id_pegawai, $nip, $bulan, $tahun, $id);
		} else {

			$this->Ekin_model->insertRekapAbsensi($id_pegawai, $nip, $bulan, $tahun);
		}

		echo  '<div class="info-update"><i class="fa fa-info-circle"></i> updated...</div>';
		redirect('absensi/index');
	}

	function atur_shift()
	{

		$id_pegawai = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$tahun 				= $this->session->userdata('periode_tahun');
		$bulan 				= $this->session->userdata('periode_bulan');

		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}

		$data['detail_pegawai']   = $this->Ekin_model->getEditPegawai($id_pegawai);
		$data['menu']     		  = $this->master_model->getMenu($usergroup);
		$data['absensi_harian']   = $this->Absensi_model->getDataAbsenHarian($id_pegawai, $bulan, $tahun);
		$data['shift_kerja']	  = $this->Ekin_model->select_in('mst_shift_kerja', '*', "ORDER BY shift ASC");

		$this->load->view('shift/atur_shift', $data);
	}


	function save_data_shift()
	{

		$tgl 	 		 = $this->input->post('tgl');
		$jadwal_shift    = $this->input->post('jadwal_shift');
		$id_pegawai      = $this->session->userdata('id_user');
		$tahun 			 = $this->session->userdata('periode_tahun');
		$bulan 			 = $this->session->userdata('periode_bulan');

		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}
		if (strlen($bulan) == 1 &&  $bulan < 10) {
			$bulan = '0' . $bulan;
		}

		$bulan_tahun     = $bulan . '-' . $tahun;

		for ($a = 0; $a < count($tgl); $a++) {
			$date  = $tgl[$a];
			$shift = $jadwal_shift[$a];

			$explo = explode("_", $shift);
			$id_shift   = $explo[0];
			$nama_shift = $explo[1];
			$this->Ekin_model->insert_jadwal_shift($date, $id_pegawai, $id_shift, $bulan_tahun);
		}


		$this->Absensi_model->update_data_absensi_harian_shift($id_pegawai);
		redirect('absensi/my_absensi');
	}




	function edit_shift()
	{
		$id_pegawai 		= $this->session->userdata('id_user');
		$usergroup  		= $this->session->userdata('usergroup');
		$tahun 				= $this->session->userdata('periode_tahun');
		$bulan 				= $this->session->userdata('periode_bulan');

		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}

		$data['detail_pegawai']   = $this->Ekin_model->getEditPegawai($id_pegawai);
		$data['menu']     		  = $this->master_model->getMenu($usergroup);
		$data['absensi_harian']   = $this->Absensi_model->getDataAbsenHarian($id_pegawai, $bulan, $tahun);
		$data['shift_kerja']	  = $this->Ekin_model->select_in('mst_shift_kerja', '*', "ORDER BY shift ASC");

		$this->load->view('shift/edit_shift', $data);
	}



	function edit_process_shift()
	{



		$tgl 	 		 = $this->input->post('tgl');
		$jadwal_shift    = $this->input->post('jadwal_shift');
		$id_pegawai      = $this->session->userdata('id_user');
		$tahun 			 = $this->session->userdata('periode_tahun');
		$bulan 			 = $this->session->userdata('periode_bulan');
		/*
		if($bulan=='')
		{
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}
		if(strlen($bulan)==1 &&  $bulan < 10)
		{
			$bulan = '0'.$bulan;
		}
		$bulan_tahun     = $bulan.'-'.$tahun;

		for($a=0; $a < count($tgl); $a++)
		{
			$date  = $tgl[$a];
			$shift = $jadwal_shift[$a];

			$explo = explode("_", $shift);
			$id_shift   = $explo[0];
			$nama_shift = $explo[1];
			$sql = "UPDATE ts_shift_kerja SET shift = $id_shift WHERE tanggal = $date AND bulan_tahun = '$bulan_tahun' AND id_pegawai = $id_pegawai";

			$this->db->query($sql);
		}

		//$this->Absensi_model->update_data_absensi_harian($id_pegawai, 1);
		redirect('absensi/my_absensi');	*/
	}









	function updateAbsensiAllPegawai()
	{

		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		$id_validator_session = $this->session->userdata('id_validator_session');
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');


		if ($id_validator_session == '') {
			$id_validator_session = $id_user;
		}

		$id_puskesmas = $this->session->userdata('id_puskesmas');
		$jabatan      = $this->session->userdata('jabatan');

		$data['menu']  = $this->master_model->getMenu($usergroup);
		$data['data_pegawai'] = $this->Ekin_model->getDataPegawai(400, 2, $id_puskesmas, $jabatan);;
		$this->load->view('absensi/updateAbsensiAllPegawai', $data);
	}
































	function list_puskesmas()
	{

		$data['datalist'] = $this->Ekin_model->select_in('mst_puskesmas', '*', "ORDER BY id_puskesmas ASC");
		$this->load->view('absensi/list_puskesmas', $data);
	}

	function update_data_absensi_kelurahan($id_puskesmas)
	{
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}

		if ($bulan < 10) {
			$bulan = '0' . $bulan;
		}

		$periode = $tahun . '-' . $bulan;


		$url        = "e-rakanita.com/ekin/api/getData?bulan_tahun=$periode&id_puskesmas=$id_puskesmas";


		$result     = $this->Ekin_model->grabURL($url);
		//echo $result;
		$res        = json_decode($result);
		//print_array($res);
		//	exit;
		for ($a = 0; $a < count($res); $a++) {

			$lastID = $this->Ekin_model->mst_last_id('ts_absensi');

			$dataInsert = array(
				'id' => $lastID,
				'tanggal' => $res[$a]->tgl_absen,
				'id_pegawai' => $res[$a]->id_pegawai,
				'transaksi' => $res[$a]->jns_transaksi,
				'id_puskesmas' => $id_puskesmas

			);

			$this->db->insert('ts_absensi', $dataInsert);
		}

		echo 'sukses';

		echo '<a href="' . base_url() . 'absensi/list_puskesmas">Back</a>';
	}


	function rekap()
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$data['menu']  = $this->master_model->getMenu($usergroup);
		$this->load->view('absensi/rekap_absensi', $data);
	}


	function detail_absensi()
	{

		$this->load->view('ekin/absensi/data_absensi');
	}








	function rekap_absensi()
	{
		$data['data_pegawai'] = $this->Ekin_model->select_in('mst_pegawai', '*', "WHERE usergroup = 0  ORDER BY nama ASC");
		$data['datapegawai'] = $this->Ekin_model->select_in('mst_pegawai', 'nama', "WHERE usergroup = 0 ORDER BY nama ASC");
		$this->load->view('absensi/rekap_absensi', $data);
	}



	function import_absensi()
	{

		$this->load->view('ekin/absensi/import_absensi');
	}

	function do_import_absensi()
	{


		include_once(APPPATH . "libraries/excel_reader2.php");
		$data = new Spreadsheet_Excel_Reader($_FILES['importAbsen']['tmp_name']);

		$fileNm = $_FILES['importAbsen']['name'];
		if ($fileNm == '') {
			echo 'belum upload data ';
			exit;
		}


		$dateNow    = date('Ymd-Hi');
		$importCode = 'COLL-' . $dateNow;
		$today  = date('Y-m-d');
		$dataImport = $data->rowcount($sheet_index = 0);

		$dataHasil = array();
		//$lastID = $this->Ekin_model->mst_last_id('ts_absensi_pegawai');

		$j = 0;
		for ($i = 2; $i <= ($data->rowcount($sheet_index = 0)); $i++) {

			//$nip = $data->val($i, 1); //nip
			$id_pegawai = $data->val($i, 2);
			$tgl_jam = $data->val($i, 3);
			$transaksi = $data->val($i, 4);
			$id_pskes = $data->val($i, 5);
			$lastID = $this->Ekin_model->mst_last_id('ts_absensi');

			if (strlen($id_pegawai) == 3) {
				$kodePegawai = '0' . $id_pegawai;
			} else if (strlen($id_pegawai) == 2) {
				$kodePegawai = '00' . $id_pegawai;
			} else {
				$kodePegawai = $id_pegawai;
			}


			$dataInsert = array(
				'id' => $lastID,
				'tanggal' => $tgl_jam,
				'id_pegawai' => $kodePegawai,
				'transaksi' => $transaksi,
				'id_puskesmas' => $id_pskes

			);

			if ($tgl_jam <> '') {
				$this->db->insert('ts_absensi', $dataInsert);
			}

			print_array($dataInsert);

			$j++;
		}


		echo 'insert data :' . $j . ' rows';

		//redirect('ekin/absensi/import_absensi/'.$id_pegawai);

	}

	function shift_kerja()
	{
		$data['datalist'] = $this->Ekin_model->select_in('mst_shift_kerja', '*', "ORDER BY id ASC");
		$this->load->view('absensi/shift_kerja', $data);
	}


	function insert_new_shift()
	{
		$data = array(
			'shift' => $this->input->post('shift'),
			'jam_masuk' => $this->input->post('jam_masuk'),
			'jam_pulang' => $this->input->post('jam_pulang'),
		);
		$this->db->insert('mst_shift_kerja', $data);

		redirect('absensi/shift_kerja');
	}

	function edit_shift_kerja($id)
	{
		$data['data_edit'] = $this->Ekin_model->select_in('mst_shift_kerja', '*', "WHERE id = $id");
		$data['datalist'] = $this->Ekin_model->select_in('mst_shift_kerja', '*', "ORDER BY id ASC");
		$this->load->view('absensi/edit_shift_kerja', $data);
	}

	function absensi_pegawai()
	{
		$tahun = $this->session->userdata('tahun');
		$bulan = $this->session->userdata('bulan');

		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');

		$this->load->library('pagination');
		$config['base_url'] = base_url() . 'absensi/absensi_pegawai/';
		$config['total_rows'] = $this->master_model->num_data();
		$config['per_page'] = 25;
		$from = $this->uri->segment(3);

		if ($from == '') {
			$offset = 0;
		} else {
			$offset = $from;
		}
		$this->pagination->initialize($config);



		$data['data_pegawai'] = $this->master_model->getListPegawaiNonPNS($offset);
		$data['datapegawai'] = $this->Ekin_model->select_in('mst_pegawai', 'nama', "WHERE usergroup = 0  ORDER BY nama ASC");

		$this->load->view('absensi/datalist_pegawai', $data);



		/*if($bulan=='')
		  {
			  // print_array($data_pegawai);
			  $tahun = date('Y');
			  $bulan = date('m')+1;
		  }


		$bulan_tahun = $bulan.'-'.$tahun;

		$numData = $this->Ekin_model->select_in('mst_pegawai', 'id_pegawai', "");
		$num = count($numData);


		$this->load->library('pagination');
		$config['base_url'] = base_url().'absensi/absensi_pegawai/';
		$config['total_rows'] = $num;
		$config['per_page'] = 50;
		$from = $this->uri->segment(3);

		if($from =='')
		{
			$offset = 0;
		}else{
			$offset = $from;
		}
		$this->pagination->initialize($config);




		//$data['data_pegawai24jam']= $this->Ekin_model->getDataPegawai(20);

		$data['datalist']= $this->Ekin_model->select_in('mst_pegawai', 'id_pegawai, nip, nama', "ORDER BY nama ASC LIMIT 50 OFFSET $offset");
		//$data['data_shift']= $this->Ekin_model->select_in('mst_shift_kerja', 'id, shift', "ORDER BY shift");

		$this->load->view('absensi/absensi_pegawai', $data);*/
	}



	function ajaxSearchPegawai()
	{
		$keyword = $this->input->post('keyword');


		if ($keyword <> '') {
			$sql = "SELECT a.id_pegawai, a.photo,  a.nama, a.nip, a.rumpun, a.tgl_masuk, b.nama as jabatan, c.nama as puskesmas
					FROM mst_pegawai a
					LEFT JOIN mst_jabatan b ON a.jabatan = b.id
					LEFT JOIN mst_puskesmas c ON a.id_puskesmas = c.id_puskesmas
					WHERE a.nama = '$keyword' ORDER BY a.nama ASC LIMIT 25 OFFSET 0";
			$qry = $this->db->query($sql);
			$row = $qry->result();
			$data['data_pegawai'] = $row;
			$this->load->view('absensi/ajax_datalist', $data);
		} else {
			$sql = "SELECT a.id_pegawai, a.photo,  a.nama, a.nip, a.rumpun, a.tgl_masuk, b.nama as jabatan, c.nama as puskesmas
					FROM mst_pegawai a
					LEFT JOIN mst_jabatan b ON a.jabatan = b.id
					LEFT JOIN mst_puskesmas c ON a.id_puskesmas = c.id_puskesmas
					ORDER BY a.nama ASC LIMIT 25 OFFSET 0";
			$qry = $this->db->query($sql);
			$row = $qry->result();
			$data['data_pegawai'] = $row;

			//$this->load->view('penilaian/ajax_result', $data);
		}
	}



	function input_data($id_pegawai)
	{
		//input data cuti, izin, sakit, dll


		$tahun = $this->session->userdata('tahun');
		$bulan = $this->session->userdata('bulan');
		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m') - 1;
		}


		$data['data_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);
		$data['data_pengurangan'] = $this->Ekin_model->select_in("mst_pengurangan", "*", " WHERE id < 3");

		$this->load->view('absensi/input_data', $data);
	}



	function edit_absensi($id_pegawai)
	{


		$data['detail_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);
		$data['data_shift'] = $this->Ekin_model->select_in('mst_shift_kerja', '*', "ORDER BY id ASC");


		$this->load->view('absensi/edit_absensi', $data);
	}

	function ajax_edit_shift()
	{
		$val_shift  = $this->input->post('val_shift');
		$id_pegawai = $this->input->post('id_pegawai');

		$explo = explode("/", $val_shift);
		$shift = $explo[0];
		$tgl   = $explo[1];


		$explo_tgl  = explode("-", $tgl);
		$tahun      = $explo_tgl[0];
		$bulan      = $explo_tgl[1];
		$tanggal    = $explo_tgl[2];

		if ($bulan < 10) {
			$bulan = '0' . $bulan;
		}

		$bulan_tahun = $bulan . '-' . $tahun;




		//masukkan petugas ini di dalam table petufas_24 jam
		$this->master_model->insertPetugas24Jam($id_pegawai, $bulan_tahun, $tgl);

		$cekShift = $this->master_model->cekShiftKerja($id_pegawai, $bulan_tahun, $tanggal);

		if (count($cekShift) == 0) {
			$this->Ekin_model->insert_jadwal_shift($tanggal, $id_pegawai, $shift, $bulan_tahun);
		} else {
			$id_shift = $cekShift[0]->id;
			$this->Ekin_model->update_jadwal_shift($id_shift, $shift);
		}



		return true;
	}

	function edit_process_absensi($id_pegawai)
	{

		$jns = $this->input->post('jns_absen'); //dl, cuti, izin, dll
		$keterangan = $this->input->post('keterangan');
		$data_parse = $this->input->post('data_parse');

		$xpld 	= explode("/", $data_parse);

		$tgl    = $xpld[0];
		$in_out = $xpld[1];

		if ($jns > 2) {
			$this->master_model->insertAbsenDL($jns,  $id_pegawai, $tgl, 1, $keterangan);
			$this->master_model->insertAbsenDL($jns,  $id_pegawai, $tgl, 0, $keterangan);
		} else {
			$this->master_model->insertAbsenDL($jns,  $id_pegawai, $tgl, $in_out, $keterangan);
		}

		redirect('absensi/edit_absensi/' . $id_pegawai);
	}




	function pegawai24jam($jns)
	{
		//$jns = jenis layanan. 1. RB, 2, UGD
		if ($jns == 1) {
			$where = "rb=1";
		} else {
			$where = "ugd=1";
		}
		$data['datapuskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', " WHERE $where ORDER BY nama ASC");
		$data['datapegawai'] = $this->Ekin_model->select_in('mst_pegawai', 'nama', "ORDER BY nama ASC");
		$this->load->view('absensi/pegawai24jam', $data);
	}

	function insert_pegawai_24jam($jns)
	{
		$nama_pegawai = $this->input->post('nama_pegawai');
		$bulan = $this->input->post('bulan');
		$tahun = $this->input->post('tahun');
		$bulan_tahun = $bulan . '-' . $tahun;

		$getIdPeg  = $this->Ekin_model->select_in('mst_pegawai', 'id_pegawai', " WHERE nama = '$nama_pegawai'");
		$id_pegwai = $getIdPeg[0]->id_pegawai;

		$data = array(
			'id_pegawai' => $id_pegwai,
			'jns_layanan' => $jns,
			'id_puskesmas' => $this->input->post('id_puskesmas'),
			'bulan_tahun' => $bulan_tahun
		);
		$this->db->insert('petugas_24jam', $data);

		redirect('absensi/pegawai24jam/' . $jns);
	}

	function delete_petugas24($id, $jns)
	{
		$this->db->where('id', $id);
		$this->db->delete('petugas_24jam');
		redirect('absensi/pegawai24jam/' . $jns);
	}


	function pengaturan_shift($jns)
	{
		$tahun = $this->session->userdata('tahun');
		$bulan = $this->session->userdata('bulan');

		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m') + 1;
		}


		$bulan_tahun = $bulan . '-' . $tahun;

		$getListPetugas24  = $this->Ekin_model->getListPetugas24($id_puskesmas = 0, $jns = 0, $bulan_tahun);

		$data['data_pegawai24jam'] = $getListPetugas24;
		$data['data_shift'] = $this->Ekin_model->select_in('mst_shift_kerja', 'id, shift', "ORDER BY shift");

		$this->load->view('absensi/pengaturan_shift', $data);
	}

	function create_session_date($from)
	{

		$datapost =  $this->input->post();
		$this->session->set_userdata($datapost);

		redirect('absensi/' . $from . '/1');
	}


	function ajaxEditShift()
	{


		$id_tgl = $this->input->post('id_tgl');
		$explode = explode('/', $id_tgl);

		$id_petugas  = $explode[0];
		$bulan_tahun = $explode[1];

		$explode2 = explode('-', $bulan_tahun);
		$bulan   = $explode2[0];
		$tahun   = $explode2[1];


		$jmlh_hari = date('t', strtotime($bulan_tahun));

		$namaBulan    = getBulan($bulan);
		$detPegawai   = $this->Ekin_model->select_in('mst_pegawai', 'nama, nip', " WHERE id_pegawai = '$id_petugas'");

		$shiftPegawai = $this->Ekin_model->getShiftBulananPegawai($id_petugas, $bulan_tahun);

		$data_shift  = $this->Ekin_model->select_in('mst_shift_kerja', 'id, shift', "ORDER BY shift");

		echo '
		 <form method="post" name="search" action="' . EKIN . 'absensi/edit_shift_bulanan/' . $id_petugas . '">
			<div class="modal-dialog modal-lg">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span><span class="sr-only">Close</span></button>
						<h4 class="modal-title"> Edit Shift Pegawai 24 Jam</h4>
					</div>
					<div class="modal-body">

						<p>
						<h4>' . $detPegawai[0]->nama . '</h4>
						<h4>' . $detPegawai[0]->nip . '</h4>

						<h3>Periode : ' . $namaBulan . ' ' . $tahun . '</h3>';



		for ($a = 0; $a < count($shiftPegawai); $a++) {
			$id_shift = $shiftPegawai[$a]->id;
			$tgl = $shiftPegawai[$a]->tanggal;
			$shift = $shiftPegawai[$a]->shift;
			$bulan_tahun = $shiftPegawai[$a]->bulan_tahun;

			echo '<input type="hidden" name="id_shift" value="' . $id_shift . '">';

			$tanggal = $tgl . '-' . $bulan_tahun;

			$hari    = date('l', strtotime($tanggal));

			// echo '<strong>'.$hari.', '.$a.'</strong>';
			if ($hari == 'Sunday') {
				$bg_sunday = 'sunday';
			} else {
				$bg_sunday = '';
			}


			echo '<div class="box-date ' . $bg_sunday . '">
							  <strong style="font-size:20px">' . $tgl . '</strong><br> ' . $hari . '<br>

							  <select name="shift[]">  ';
			for ($s = 0; $s < count($data_shift); $s++) {
				$listShift = $data_shift[$s]->shift;
				if ($listShift == $shift) {
					$selc = 'selected="selected"';
				} else {
					$selc = '';
				}

				if ($listShift == 0) {
					$listShift = 'off';
				}

				echo ' <option value="' . $data_shift[$s]->id . '" ' . $selc . '>shift ' . $listShift . '</option>';
			}

			echo '</select>

							   </div>';

			if ($hari == 'Saturday') {
				echo '<div class="cleaner"></div>';
			}
		}

		echo '
						  </table>


						 </p>
					</div>




					<div class="modal-footer">
						<button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
						<button type="submit" class="btn btn-primary">Save</button>
					</div>
				</div>
			</div>
			</form>';
	}

	function get_detail_petugas()
	{
		$id_petugas = $this->input->post('id_petugas');
		$detPegawai = $this->Ekin_model->select_in('mst_pegawai', 'nama, nip', "WHERE id_pegawai = $id_petugas ");
		$nama = $detPegawai[0]->nama;
		$nip = $detPegawai[0]->nip;

		echo $nama . '/' . $nip;
	}



	/*
	function save_shift_absensi($id_pegawai)
	{

		$shift = $this->input->post('shift');//shift kerja
		$id = $this->input->post('id_shift');

		for($a=0; $a < count($shift); $a++)
		{
			$tgl = $a+1;
			$shift_kerja = $shift[$a];
			$id_shift = $id[$a];


			$this->Ekin_model->update_jadwal_shift($id_shift,$shift_kerja);

		}


		redirect('absensi/pengaturan_shift/1');
	}*/

	function change_date_absensi()
	{



		$this->session->set_userdata($this->input->post());


		redirect('absensi/my_absensi');
	}



	function change_date()
	{

		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');

		$bulan = $this->input->post('periode_bulan');
		$tahun = $this->input->post('periode_tahun');


		$getAllPegawai = $this->master_model->getAllPegawai();

		for ($a = 0; $a < count($getAllPegawai); $a++) {
			$id_pegawai = $getAllPegawai[$a]->id_pegawai;

			$checkRekap = $this->Ekin_model->cekRekapAbsen($id_pegawai, $bulan, $tahun);

			if (empty($checkRekap)) {

				$this->Absensi_model->insertRekapAbsensi($id_pegawai, $bulan, $tahun);
			}
		}

		$this->session->set_userdata($this->input->post());
		redirect('absensi/index');
	}

	function getDataEdit()
	{
		$id = $this->input->post('id');

		$getDataEdit = $this->Ekin_model->select_in('ts_absensi_pegawai', '*', "WHERE id = '$id'");
		//print_array($getDataEdit);
		$scanMasuk = $getDataEdit[0]->scan_masuk;
		$scanKeluar = $getDataEdit[0]->scan_pulang;
		$keterangan = $getDataEdit[0]->keterangan;

		echo '
		<input type="hidden" name="id_absen" value="' . $id . '">
		Scan Masuk : <input type="text" name="scan_masuk" value="' . $scanMasuk . '" class="form-control" style="width:100px"> <br>
		Scan Pulang : <input type="text" name="scan_keluar" value="' . $scanKeluar . '" class="form-control" style="width:100px"> <br>
		Keterangan : <input type="text" name="keterangan" value="' . $keterangan . '" class="form-control">
		';
	}


	public function ajaxPopUpAddAbsensi()
	{
		$id = $this->input->get('id'); //id, id_pegawai, nama pegawai

		$this->db->select('id_pegawai, tgl, bulan, tahun');
		$this->db->where('id', $id);
		$query = $this->db->get('absensi_harian');
		$datarow = $query->result();


		$tanggal = $datarow[0]->tahun . '-' . $datarow[0]->bulan . '-' . $datarow[0]->tgl;
		$new_date = format_view($tanggal);

		echo '
			<form method="post" name="add_data_absen" action="' . base_url() . 'absensi/insert_data_absensi/' . $id . '">


			   	<label style="font-weight:bold">Tanggal</label>	<br>
			    <input type="text" name="tanggal" value="' . $new_date . '" class="form-control" style="width:120px" readonly>
					<br>
						<label style="font-weight:bold">Jenis Absensi</label>
						<select name="jns_absensi" class="form-control"  style="width:150px">
							<option value="1">DL-AWAL</option>
							<option value="2">DL-AKHIR</option>
							<option value="3">DL-PENUH</option>
							<option value="-">---------</option>
							<option value="5">SAKIT</option>
							<option value="6">IZIN</option>
							<option value="9">ALPHA</option>

						</select>
						<br>
						<label  style="font-weight:bold">Keterangan</label>
						<input type="text" name="keterangan" class="form-control">

						<br>
						<button type="submit" class="btn btn-success">Simpan</button>

			</form>
			';
	}

	public function insert_data_absensi($id, $id_pegawai)
	{


		$jns_absensi = $this->input->post('jns_absensi');
		$tanggal		 = $this->input->post('tanggal');
		$keterangan  = $this->input->post('keterangan');

		$tgl = format_db($tanggal);

		$this->master_model->insertAbsenDL($jns_absensi,  $id_pegawai, $tgl, 1, $keterangan, $id_cuti = 0);
		$this->master_model->updateAbsensiHarian($id, $jns_absensi);



		redirect('absensi/lihat_absensi_pegawai/' . $id_pegawai . '/' . $nama);
	}










	/*function edit_absensi($id_pegawai)
	{
		$scan_masuk 	 = $this->input->post('scan_masuk');
		$scan_keluar 	= $this->input->post('scan_keluar');
		$keterangan 	 = $this->input->post('keterangan');
		$id_absen	   = $this->input->post('id_absen');

		$dataAbsen = $this->Ekin_model->select_in('ts_absensi_pegawai', '*', "WHERE id = '$id_absen'");

		$tanggal = $dataAbsen[0]->tanggal;
		$jam_masuk = $dataAbsen[0]->jam_masuk;

		$scan_masuk = $scan_masuk;


		$to_time 		= strtotime($tanggal." ".$scan_masuk);
		$from_time 	  = strtotime($tanggal." ".$jam_masuk);


		$terlambat =  round(abs($to_time - $from_time) / 60,2);
		$data = array(
				'scan_masuk' => $scan_masuk,
				'scan_pulang' => $scan_keluar,
				'keterangan' => $keterangan,
				'terlambat' => $terlambat
			);
		$this->db->where('id', $id_absen);
		$this->db->update("ts_absensi_pegawai", $data);

		redirect('ekin/absensi/import_absensi/'.$id_pegawai);

	}
	*/
	function rool_back($id_pegawai)
	{

		$tahun = $this->session->userdata('tahun');
		$bulan = $this->session->userdata('bulan');
		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m') - 1;
		}

		$sql = "DELETE FROM ts_absensi_pegawai WHERE id_pegawai = '$id_pegawai' AND year(tanggal) = '$tahun' AND month(tanggal) = '$bulan'";
		$this->db->query($sql);

		redirect('ekin/absensi/import_absensi/' . $id_pegawai);
	}

	function pengurang($id_pegawai)
	{
		$tahun = $this->session->userdata('tahun');
		$bulan = $this->session->userdata('bulan');
		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m') - 1;
		}

		$data['data_pengurangan'] = $this->Ekin_model->select_in('mst_pengurangan', '*', "ORDER BY id ASC");
		$this->load->view('ekin/absensi/pengurang', $data);
	}
	function penambah($id_pegawai)
	{
		$tahun = $this->session->userdata('tahun');
		$bulan = $this->session->userdata('bulan');
		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m') - 1;
		}

		$data['data_penambahan'] = $this->Ekin_model->select_in('mst_penambahan', '*', "ORDER BY id ASC");
		$this->load->view('ekin/absensi/penambah', $data);
	}

	function update_pengurang($id_pegawai)
	{

		//print_array($this->input->post());

		$id_jenis    = $this->input->post('id_jenis');
		$jumlah_hari = $this->input->post('jumlah_hari');
		$keterangan 	= $this->input->post('keterangan');


		$tahun = $this->session->userdata('tahun');
		$bulan = $this->session->userdata('bulan');

		//print_array($this->session->userdata);

		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}

		$periode = $bulan . '-' . $tahun;

		for ($a = 0; $a < count($id_jenis); $a++) {
			$cekRecord = $this->Ekin_model->cekRecord('ts_pengurangan', $id_jenis[$a], $id_pegawai, $periode);
			$ket  		= $keterangan[$a];
			$hari       = $jumlah_hari[$a];



			if (empty($cekRecord)) {
				//masih kosong

				$data = array(
					'id_pegawai' => $id_pegawai,
					'id_jns_absensi' => $id_jenis[$a],
					'jmlh_hari' => $jumlah_hari[$a],
					'keterangan' => $ket,
					'periode ' => $periode
				);

				if ($hari > 0) {
					$this->db->insert("ts_pengurangan", $data);
				}
			} else {
				//udah ada
				$id_ts = $this->Ekin_model->getIDTs('ts_pengurangan', $id_jenis[$a], $id_pegawai, $periode);
				$data = array(
					'jmlh_hari' => $jumlah_hari[$a],
					'keterangan' => $ket
				);

				if ($hari > 0) {
					$this->db->where("id", $id_ts);
					$this->db->update("ts_pengurangan", $data);
				} else {
					$this->db->where("id", $id_ts);
					$this->db->delete("ts_pengurangan");
				}
			}
		}

		// exit;
		redirect('absensi/input_data/' . $id_pegawai . '/updated');
	}

	function to_dashboard_pegawai($id_pegawai, $nama)
	{
		$this->session->set_userdata('id_user_pegawai', $id_pegawai);
		$usergroup             = $this->session->userdata('usergroup');

		//print_array( $this->session->userdata);
		$detail_pegawai   		= $this->Ekin_model->getEditPegawai($id_pegawai);
		$shift 					= $detail_pegawai[0]->shift;
		$tahun 					= $this->session->userdata('periode_tahun');
		$bulan 					= $this->session->userdata('periode_bulan');


		$this->rekapTKD($id_pegawai, $bulan, $tahun);


		$data['menu']  = $this->master_model->getMenu($usergroup);
		$data['absensi_harian'] = $this->Absensi_model->getDataAbsenHarian($id_pegawai, $bulan, $tahun);
		$data['capaian']        = $this->master_model->getCapaianPegawai($id_pegawai, $bulan, $tahun);


		$this->load->view('absensi/to_dashboard_pegawai', $data);
	}

	function rekapTKD($id_pegawai, $bulan, $tahun)
	{
		$totalAktifitas         = $this->Ekin_model->getTotalNilaiAktifitas($id_pegawai, $bulan, $tahun);
		$dataKehadiran          = $this->Ekin_model->getDataKehadiran($id_pegawai, $bulan, $tahun);
		$maxkinerja 		    = $totalAktifitas + $dataKehadiran['penambah'];
		$totalJam      		    = $this->master_model->getTotalJamkerjaPerbulan($bulan, $tahun);
		$kehadiran              = $totalJam - $dataKehadiran['pengurang'];

		$min              		= min($maxkinerja, $kehadiran);
		$capaian                = round(($min / $totalJam) * 100, 2);
		$AktifitasBobot         = round(($capaian * 70) / 100, 2);    //bobot aktifitas
		$perilaku 				= $this->master_model->getPenilaianPerilaku($id_pegawai, $bulan, $tahun);
		$checkRekap             = $this->master_model->cekRekapTKD($id_pegawai, $bulan, $tahun);


		$serapan = SERAPAN;
		$total   = $AktifitasBobot + $perilaku + $serapan;
		if ($checkRekap == false) {
			$data = array(
				'id_pegawai' => $id_pegawai,
				'bulan' => $bulan,
				'tahun' => $tahun,
				'nilai_aktifitas' => $capaian,
				'bobot_aktifitas' => $AktifitasBobot,
				'perilaku' => $perilaku,
				'serapan' => $serapan,
				'total' => $total,
			);

			$this->db->insert('ts_rekap_tkd', $data);
		} else {
			$data = array(
				'nilai_aktifitas' => $capaian,
				'bobot_aktifitas' => $AktifitasBobot,
				'perilaku' => $perilaku,
				'serapan' => $serapan,
				'total' => $total,
			);

			$this->db->where('id', $checkRekap);
			$this->db->update('ts_rekap_tkd', $data);
		}




		$this->Laporan_model->updateDataLaporanPerPegawai($id_pegawai);
		return true;
	}


	function update_penambah($id_pegawai)
	{

		//print_array($this->input->post());

		$id_jenis    = $this->input->post('id_jenis');
		$jumlah_hari = $this->input->post('jumlah_hari');
		$keterangan 	= $this->input->post('keterangan');


		$tahun = $this->session->userdata('tahun');
		$bulan = $this->session->userdata('bulan');
		$table = 'ts_penambahan';
		//print_array($this->session->userdata);

		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m') - 1;
		}

		$periode = $bulan . '-' . $tahun;

		for ($a = 0; $a < count($id_jenis); $a++) {
			$cekRecord = $this->Ekin_model->cekRecord($table, $id_jenis[$a], $id_pegawai, $periode);
			$ket  		= $keterangan[$a];
			$hari       = $jumlah_hari[$a];



			if (empty($cekRecord)) {
				//masih kosong

				$data = array(
					'id_pegawai' => $id_pegawai,
					'id_jns_absensi' => $id_jenis[$a],
					'jmlh_hari' => $jumlah_hari[$a],
					'keterangan' => $ket,
					'periode ' => $periode
				);

				if ($hari > 0) {
					$this->db->insert($table, $data);
				}
			} else {
				//udah ada
				$id_ts = $this->Ekin_model->getIDTs($table, $id_jenis[$a], $id_pegawai, $periode);
				$data = array(
					'jmlh_hari' => $jumlah_hari[$a],
					'keterangan' => $ket
				);

				if ($hari > 0) {
					$this->db->where("id", $id_ts);
					$this->db->update($table, $data);
				} else {
					$this->db->where("id", $id_ts);
					$this->db->delete($table);
				}
			}
		}

		// exit;
		redirect('ekin/absensi/penambah/' . $id_pegawai . '/updated');
	}




	function import_sql()
	{
		$data  = $this->Ekin_model->select_in('log_upload_absensi', '*', "WHERE id_puskesmas = 3 AND MONTH(tgl_absen) > 2 ORDER BY tgl_absen DESC");

		//print_array($data);

		for ($i = 0; $i < count($data); $i++) {


			$id_pegawai = $data[$i]->id_pegawai;
			$tgl_jam = $data[$i]->tgl_absen;
			$transaksi = $data[$i]->jns_transaksi;
			$id_pskes = $data[$i]->id_puskesmas;
			$lastID = $this->Ekin_model->mst_last_id('ts_absensi');

			$dataInsert = array(
				'id' => $lastID,
				'tanggal' => $tgl_jam,
				'id_pegawai' => $id_pegawai,
				'transaksi' => $transaksi,
				'id_puskesmas' => $id_pskes

			);

			$this->db->insert('ts_absensi', $dataInsert);
		}


		echo 'insert data :' . $i . ' rows';
	}


	function uploadAbsensi()
	{
		$this->load->view('ekin/absensi/upload_log_absen');
	}

	function sinkron_absen()
	{
		$data  = $this->Ekin_model->select_in('log_upload_absensi', '*', "ORDER BY tgl_absen ASC LIMIT 500 offset 2000");

		//print_array($data);
		for ($i = 0; $i < count($data); $i++) {

			$id_pegawai = $data[$i]->id_pegawai;
			$tgl_jam = $data[$i]->tgl_absen;
			$transaksi = $data[$i]->jns_transaksi;
			$id_pskes = $data[$i]->id_puskesmas;
			$lastID = $this->Ekin_model->mst_last_id('ts_absensi');


			$dataInsert = array(
				'id' => $lastID,
				'tanggal' => $tgl_jam,
				'id_pegawai' => $id_pegawai,
				'transaksi' => $transaksi,
				'id_puskesmas' => $id_pskes

			);

			//print_array($dataInsert);

			$this->db->insert('ts_absensi', $dataInsert);
		}

		echo $i;
		echo '<br>sukses';
	}

	function lihat_data_absensi_raw()
	{
		$bulan_tahun    = $this->input->post('bulan_tahun');
		$id_pegawai    = $this->input->post('id_pegawai');

		$where = "tanggal like '$bulan_tahun%' AND id_pegawai='$id_pegawai'";

		$this->db->where($where);
		$query = $this->db->get('ts_absensi');
		$row   = $query->result();
		for ($a = 0; $a < count($row); $a++) {

			echo $row[$a]->tanggal . ' - ' . $row[$a]->transaksi . '<br>';
		}
	}



	function updateDataLaporanPegawai($id_pegawai)
	{

		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		//$this->rekap_data_tkd_pegawai($id_pegawai);

		$bpjs_kes_val   = 0;
		$bpjs_kerja_val = 0;
		$today 			= date('Y-m-d');
		$pph21      	= 0.05; //pph21
		$bpjskes    	= 0; //bpjskes
		$jamsostek  	= 0; //jamsostek

		$totalMenit 	= 0;

		$totalPPH 		= 0;
		$totalBPJSKES   = 0;
		$totalTKDALL    = 0;
		$totalTKDPOKOK  = 0;
		$date_update    = date('Y-m-d H:i:s');

		$datajamKerja   = $this->Ekin_model->select_in('mst_hari_kerja', 'jumlah_hari, jam_kerja_perhari', "WHERE bulan = $bulan AND tahun = '$tahun' ");
		$jamKerja 	    = $datajamKerja[0]->jam_kerja_perhari;
		$jumlah_hari    = $datajamKerja[0]->jumlah_hari;
		$totalJam       = $jamKerja * $jumlah_hari;

		$data_pegawai   = $this->master_model->detailPegawai($id_pegawai);

		$nama 		    = $data_pegawai[0]->nama;
		$jabatan 		= $data_pegawai[0]->jabatan;
		$status_kerja 	= $data_pegawai[0]->status_kerja;

		$data_pegawai2   = $this->Laporan_model->getDataDetailPegawai($id_pegawai);
		$tgl_masuk 		 = $data_pegawai2[0]->tgl_masuk;
		$masaKerja       = datediff('m', $tgl_masuk, $today); //dalam hari

		$getRakapAbsensi = $this->Ekin_model->getRakapAbsensi($id_pegawai, $bulan, $tahun);
		if (!empty($getRakapAbsensi)) {
			$cuti 		= $getRakapAbsensi[0]->cuti;
			$sakit 	    = $getRakapAbsensi[0]->sakit;
			$izin 		= $getRakapAbsensi[0]->izin;

			$m1 		= $sakit * 300;
			$m2 		= $izin * 300;

			$total_dl 		= $getRakapAbsensi[0]->dl;
			$totalTelat 	= $getRakapAbsensi[0]->terlambat;
			$update 		= $getRakapAbsensi[0]->date_update;
			//total menit izin+sakit+telat;
			$totalMenit = $m1 + $m2 + $totalTelat;
		} else {
			$cuti 		= 0;
			$sakit 	    = 0;
			$izin 		= 0;

			$total_dl 		= 0;
			$totalTelat 	= 0;
			$update 		= '';
			$totalMenit = 0;
			$totalJamPengurang = 0;
		}



		$totalJamPengurang = $totalMenit;
		$totalAktifitas    = ceil(($totalJam - $totalJamPengurang) / $totalJam * 70);


		$getRakapTKD = $this->Ekin_model->getRakapTKD($id_pegawai, $bulan, $tahun);
		if (!empty($getRakapTKD)) {
			$nilaiAktifitas  = $getRakapTKD[0]->nilai_aktifitas;
			$bobot_aktifitas = $getRakapTKD[0]->bobot_aktifitas;
			$perilaku 		 = $getRakapTKD[0]->perilaku;
			$serapan 		 = $getRakapTKD[0]->serapan;
		} else {
			$nilaiAktifitas  = 0;
			$bobot_aktifitas = 0;
			$perilaku 		 = 0;
			$serapan 		 = 0;
		}


		if ($status_kerja == 1) {
			$total   = $bobot_aktifitas + $perilaku + $serapan; //total capaian
		} else if ($status_kerja == 2) {
			$total   = 0; //pegawai yang tidak aktif/keluar
		} else {
			$total   = 50; //pegawai yang hamil dapet 50%
		}



		$getDataTKD = $this->master_model->getDataTKD($id_pegawai);

		if (!empty($getDataTKD)) {
			$gp   = $getDataTKD[0]->gaji_pokok;
			$total_gp   = $getDataTKD[0]->total; // total stelah hitung pengali
			$bpjs_kerja = $getDataTKD[0]->bpjs_kerja;
			$bpjs_kes   = $getDataTKD[0]->bpjs_kes;


			if ($masaKerja < 3) {

				$totalHitung = $total_gp * 0.75;
				//total TKD
				$tkd_bruto     = ($totalHitung * $total) / 100; //total sebelum pemotongan
			} else {
				//total TKD
				$tkd_bruto     = ($total_gp * $total) / 100; //total sebelum pemotongan
			}

			$totalTKDPOKOK = $totalTKDPOKOK + $tkd_bruto;

			//5% dari total pengali TKD
			if ($id_pegawai == 249) {
				$pajak_pph21      = 0; //karna gaji nya di bawah PTKP
			} else {
				$pajak_pph21      = round($tkd_bruto * $pph21);
			}


			if ($bpjs_kes == 1) {
				//2% dari gaji pokok
				$bpjskes = round($gp * 0.02);
			}

			if ($bpjs_kerja == 1) {
				//3% dari gaji pokok
				$jamsostek = round($gp * 0.03);
			}

			$total_potongan = $pajak_pph21 + $bpjskes + $jamsostek;

			//penerimaan = total tkd-total potongan
			$totalPenerimaan = $tkd_bruto - $total_potongan;
		} else {
			$total_gp = 0;
			$total1   = 0;
			$pajak    = round($tkd_bruto * $pph21);
			$total_potongan = $pajak;
			$totalPenerimaan = $total_gp - $pajak;
		}




		$data = array(
			'id_pegawai' => $id_pegawai,
			'nama' => strtoupper($nama),
			'Jabatan' => $jabatan,
			'Cuti' => $cuti,
			'izin' => $izin,
			'sakit' => $sakit,
			'telat' => $totalTelat,
			'total' => $totalMenit,
			'tkd_pokok' => $total_gp,
			'kinerja' => $bobot_aktifitas,
			'perilaku' => $perilaku,
			'serapan' => $serapan,
			'total_kinerja' => $total,
			'total_tkd' => $tkd_bruto,
			'pph' => $pajak_pph21,
			'bpjs_kes' => $bpjskes,
			'jamsostek' => $jamsostek,
			'thp' => $totalPenerimaan,
			'masa_kerja' => $masaKerja,
			'bulan' => $bulan,
			'tahun' => $tahun,
			'date_update' => $date_update
		);

		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->update('ts_temp_tkd', $data);


		// print_array($data);
		return true;
	}





	function get_detail_cuti()
	{
		$id_cuti = $this->input->post('id');

		$data['detail_cuti'] = $this->master_model->getDetCuti($id_cuti);
		//print_array($data['detail_cuti']);
		$this->load->view('cuti/detail_cuti', $data);
	}


	function approve_cuti()
	{
		$id_cuti = $this->input->post('id');

		$data['detail_cuti'] = $this->master_model->getDetCuti($id_cuti);
		//print_array($data['detail_cuti']);
		$this->load->view('cuti/approve_cuti', $data);
	}




	function import_absen_text()
	{
		$data_absensi    = $this->input->post('data');
		$exp = explode("n", $data_absensi);

		print_array($exp);

		for ($a = 0; $a < count($exp); $a++) {

			$list = $exp[$a];
			$explode1 = explode(" ", $list);


			//$id_peg = trim($explode1[0]);

			/*if(strlen($id_peg)==3)
			{
			    $id_peg = '0'.$id_peg;
			}



			if($id_peg <> '')
			{
				$tgl_jam = trim($explode1[1]);
				$trans = trim($explode1[2]);

				$kd_pegawai =	$id_peg;


				$dataInsert = array(
				 //'id'=>$lastID,
				  'tanggal'=>$tgl_jam,
				  'id_pegawai'=>$kd_pegawai,
				  'transaksi'=>$trans,
				  'id_puskesmas'=>6

				);


	      	//$this->db->insert('ts_absensi', $dataInsert);
			echo 'row :'.$a.'--'.$kd_pegawai.'  <br>';*/
			// print_array($dataInsert);

			//}


		}
	}


	function change_month($bulan)
	{

		$this->session->set_userdata('periode_bulan', $bulan);
		$this->session->set_userdata('periode_tahun', '2021');

		redirect('absensi/summaryAbsensi/0');
	}
	function summaryAbsensi()
	{

		$row_now = $this->uri->segment(3);
		if ($row_now == '') {
			$offset = 0;
		} else {
			$offset = $row_now;
		}

		$dataPegawai = $this->Absensi_model->getListPegawai($offset);
		$data['getListPegawai'] = $dataPegawai[0];

		$this->load->library('pagination');

		$config['base_url'] = base_url() . 'absensi/summaryAbsensi/';
		$config['total_rows'] = $dataPegawai[1];
		$config['uri_segment'] = 3;
		$config['per_page'] = 50;

		$this->pagination->initialize($config);

		$data['page'] = $this->pagination->create_links();
		$this->load->view('absensi/summaryAbsensi', $data);
	}







	function updateDataSummaryAbsen($offset)
	{

		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}

		$dataPegawai     = $this->Absensi_model->getListPegawai($offset);
		$getListPegawai  = $dataPegawai[0];



		for ($a = 0; $a < count($getListPegawai); $a++) {
			$id_pegawai = $getListPegawai[$a]->id_pegawai;
			$nama = $getListPegawai[$a]->nama;


			$this->Absensi_model->insertSummaryAbsen($id_pegawai, $bulan, $tahun);
		}

		redirect('absensi/summaryAbsensi/' . $offset);
	}



	function absensi_format_baru()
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

		$data['list_pegawai']   = $this->Pegawai_model->getDataPegawaiByValidator('id_pegawai, nama', $id_validator_session);
		//$this->load->view('absensi/main2', $data);
		$this->load->view('absensi/absensi_format_baru', $data);
	}



	function dataPegawaiText()
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$id_validator_session = $this->session->userdata('id_validator_session');
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		if ($id_validator_session == '') {
			$id_validator_session = $id_user;
		}


		$data_rekap   = $this->Absensi_model->getDataRekapAbsensi($id_validator_session, $bulan, $tahun);

		for ($a = 0; $a < count($data_rekap); $a++) {

			$nama = $data_rekap[$a]->nama;
			$nip = $data_rekap[$a]->nip;

			echo   $nip . '/' . $nama . '<br>';
		}
	}

	public function getAbsensi()
	{
		ini_set("allow_url_fopen", 1);
		$url = 'https://puskesmascilincing.id/e-absensi/api/getDataAbsensi';
		//redirect($url);
	}



	function input_proses()
	{
		$data_absensi    = $this->input->post('data_absensi');

		//echo $data_absensi;


		$exp = explode("*", $data_absensi);
		//print_array($exp);


		for ($a = 0; $a < count($exp); $a++) {

			$list = $exp[$a];



			$explode1 = explode("|", $list);
			$id_peg = trim($explode1[0]);

			if (strlen($id_peg) == 3) {
				$id_peg = '0' . $id_peg;
			}



			if ($id_peg <> '') {
				$tgl_jam = trim($explode1[1]);
				$trans = trim($explode1[2]);

				//	$kd_pegawai = substr($id_peg,7,10);
				$kd_pegawai =	$id_peg;
				//$lastID = $this->Ekin_model->mst_last_id('ts_absensi');

				$dataInsert = array(
					//'id'=>$lastID,
					'tanggal' => $tgl_jam,
					'id_pegawai' => $kd_pegawai,
					'transaksi' => $trans,
					'id_puskesmas' => 6

				);


				$this->db->insert('ts_absensi', $dataInsert);
				echo 'row :' . $a . '--' . $kd_pegawai . '  <br>';
				// print_array($dataInsert);

			}
		}






		//print_array($exp);
		/*1. Puskesmas Kecamatan Cilincing
2. Puskesmas Kelurahan Cilincing
3. Puskesmas Kelurahan Marunda
4. Puskesmas Rusun Marunda
5. Puskesmas Kelurahan Sukapura
6. Puskesmas Kelurahan Kalibaru
7. Puskesmas Kelurahan Rorotan
8. Puskesmas Kelurahan Semper Timur
9. Puskesmas Kelurahan Semper Barat  1
10. Puskesmas Kelurahan Semper Barat  2
11. Puskesmas Kelurahan Semper Barat  3*/


		//echo $data_absensi;
	}
}
