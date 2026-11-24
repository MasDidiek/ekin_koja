<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Pegawai extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Ekin_model');
		$this->load->model('master_model');
		$this->load->model('Cuti_model');
		$this->load->model('Pegawai_model');
		$this->Ekin_model->cekSessionLogin();

	
		$this->db_gaji = $this->load->database('db_penggajian', TRUE);
	}

	function index()
	{


		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');


		$id_puskesmas = $this->session->userdata('id_puskesmas');
		$jabatan      = $this->session->userdata('jabatan');

		$data['title_page']    = 'Datalist Pegawai';
		$data['validator']    = $this->Ekin_model->getValidator($id_user);
		$data['menu'] = $this->master_model->getMenu($usergroup);
		$data['data_pegawai'] = $this->Ekin_model->getDataPegawai(400, 2, $id_puskesmas, $jabatan);
		//$data['datapegawai']= $this->Ekin_model->select_in('mst_pegawai', 'nama', "ORDER BY nama ASC");
		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');


		$this->load->view('pegawai/main', $data);
	}


	function add_new()
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		$data['menu']             = $this->master_model->getMenu($usergroup);
		$data['mst_bagian'] = $this->Ekin_model->select_in('mst_bagian_kerja', '*', 'order by id ASC');
		$data['listValidator']   = $this->master_model->getListValidator();
		$this->load->view('pegawai/add_pegawai', $data);
	}



	function insert_process()
	{

		//print_array($this->input->post());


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
			'usergroup' => 7,
			'gaji_pokok' =>   $this->input->post('gaji_pokok'),
			'pengali' => $this->input->post('pengali'),
			'pph21' => $this->input->post('pph21'),
			'bpjs' => $this->input->post('bpjs'),
			'bpjs_tk' => $this->input->post('bpjs_tk'),
			'jabatan' => $jabatan,
		);
		//print_array($data);
		//exit;
		$this->db->insert($table, $data);
		redirect('pegawai/index');
	}

	function uraian_tugas($id_pegawai, $nip){
		
		$usergroup = $this->session->userdata('usergroup');


		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		$data['mst_bagian'] = $this->Ekin_model->select_in('mst_bagian_kerja', '*', 'order by id ASC');
		$data['detail_pegawai']    	 = $this->Pegawai_model->getDetailDataPegawai($id_pegawai);

		$data['uraian_kat1'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 1);
		$data['uraian_kat2'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 2);
		$data['uraian_kat3'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 3);
		$data['uraian_kat4'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 4);
		

		$this->load->view('admin/data_pegawai/uraian_tugas', $data);
	}

	
	function print_uraian_tugas($id_pegawai, $nip){
	

		$data['detail_pegawai']    	 = $this->Pegawai_model->getDetailDataPegawai($id_pegawai);
		$data['uraian_kat1'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 1);
		$data['uraian_kat2'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 2);
		$data['uraian_kat3'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 3);
		$data['uraian_kat4'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 4);

		$this->load->view('profile/print_uraian_tugas', $data);
	}




	function profile_pegawai($id_pegawai)
	{

		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');


		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		$data['mst_bagian'] = $this->Ekin_model->select_in('mst_bagian_kerja', '*', 'order by id ASC');
		$data['detail_pegawai']    	 = $this->Pegawai_model->getDetailDataPegawai($id_pegawai);
		$data['listValidator']   = $this->master_model->getListValidator();
		$data['jns_pegawai']    	 = 'non_pns';

		$this->load->view('admin/data_pegawai/profile_pegawai', $data);
	}

	function accountDeactivation(){
		$id_pegawai = $this->input->post('id_pegawai');

		$this->Pegawai_model->update_staus_kerja($id_pegawai, 2);
		$this->session->set_flashdata('info_success', '<div class="alert alert-success"><strong>Success!</strong> Status pegawai berhasil diupdate.</div>');
		redirect('pegawai/profile_pegawai/'.$id_pegawai);
	}


	function data_capaian_kinerja($id_pegawai){

		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		$data['mst_bagian'] = $this->Ekin_model->select_in('mst_bagian_kerja', '*', 'order by id ASC');
		$data['detail_pegawai']    	 = $this->Pegawai_model->getDetailDataPegawai($id_pegawai);
		$data['jns_pegawai']    	 = 'non_pns';
		$data['data_rekap'] = $this->Ekin_model->getDataRekapAbsensi($id_pegawai);
		
		

		$this->load->view('admin/data_pegawai/data_capaian_kinerja', $data);
	}



	
	function data_gaji($id_pegawai){
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');


		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		$data['mst_bagian'] = $this->Ekin_model->select_in('mst_bagian_kerja', '*', 'order by id ASC');
		$data['detail_pegawai']    	 = $this->Pegawai_model->getDetailDataPegawai($id_pegawai);
		$data['listValidator']   = $this->master_model->getListValidator();
		

		$this->load->view('admin/data_pegawai/data_gaji', $data);
	}

	function print_data_pegawai()
	{

		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');

		$status       = $this->session->userdata('status_pegawai');
		$id_puskesmas = $this->session->userdata('id_puskesmas');
		$jabatan      = $this->session->userdata('jabatan');



		$data['menu'] = $this->master_model->getMenu($usergroup);
		$data['data_pegawai'] = $this->Ekin_model->getDataPegawai(400, 2, $id_puskesmas, $jabatan);
		//$data['datapegawai']= $this->Ekin_model->select_in('mst_pegawai', 'nama', "ORDER BY nama ASC");
		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');


		$this->load->view('pegawai/print_data_pegawai', $data);
	}

	function sidik_jari($id_pegawai)
	{

		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');

		$status       = $this->session->userdata('status_pegawai');
		$id_puskesmas = $this->session->userdata('id_puskesmas');
		$jabatan      = $this->session->userdata('jabatan');



		$data['menu'] = $this->master_model->getMenu($usergroup);

		$this->load->view('pegawai/sidik_jari_main', $data);
	}


	function sinkron_sidik_jari()
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$data['menu'] = $this->master_model->getMenu($usergroup);
		$sidik_jari   = $this->Ekin_model->select_in('sidik_jari', '*', 'order by kode_pegawai ASC');

		for ($a = 0; $a < count($sidik_jari); $a++) {
			$kode_pegawai = $sidik_jari[$a]->kode_pegawai;
			$finger_id = $sidik_jari[$a]->finger_id;
			$size = $sidik_jari[$a]->size;
			$template = $sidik_jari[$a]->template;

			$data_pegawai   = $this->Ekin_model->select_in('mst_pegawai', 'id_pegawai, nama, nip', "WHERE nip like '%$kode_pegawai'");
			print_array($data_pegawai);

			echo $kode_pegawai . '<br>';
		}

		//$this->load->view('pegawai/sinkron_sidik_jari', $data);
	}



	function change_status_kerja($id_pegawai, $status)
	{

		$this->Pegawai_model->update_staus_kerja($id_pegawai, $status);
		$this->session->set_flashdata('info_success', '<div class="alert alert-success"><strong>Success!</strong> Status pegawai berhasil diupdate.</div>');
		redirect('pegawai/profile_pegawai/'.$id_pegawai);
	}

	
	function data_cuti($id_pegawai){
		

		$data_pegawai = $this->Pegawai_model->getEditPegawai($id_pegawai);
		$jns_pegawai = 'non_pns';
		if(count($data_pegawai) == 0){
			$data_pegawai = $this->Cuti_model->getDetailPegawai($id_pegawai);
			$jns_pegawai = 'pns';
		}


		$data['jns_pegawai']    	 = $jns_pegawai;
		$data['detail_pegawai']    	 = $data_pegawai;
		
		#print_array($data['detail_pegawai']   );
	
		$this->load->view('admin/data_pegawai/data_cuti_pegawai', $data);
	}

	function profile_pegawai_pns($id_pegawai){
		$data['detail_pegawai']    	 = $this->Cuti_model->getPegawaiByID($id_pegawai);
		$this->load->view('admin/data_pegawai/profile_pegawai_pns', $data);
	}

	function update_cuti_pegawai($tahun, $nip, $id_pegawai){

		$jumlah  = $this->input->post('jumlah'); 
		if ($tahun==2022) {
			$colm = 'sisa_cuti_2022';
		}else if($tahun==2023){
			$colm = 'sisa_cuti_2023';
		}

		$update = $this->Cuti_model->updateSisaCutiByNip($nip, $jumlah, $colm);

		$this->session->set_flashdata('info_success', '<div class="alert alert-success"><strong>Success!</strong> Data cuti berhasil diupdate.</div>');
		redirect('pegawai/data_cuti/'.$id_pegawai);
	}






	// function edit_pegawai($id_pegawai)
	// {


	// 	$id_user   = $this->session->userdata('id_user');
	// 	$usergroup = $this->session->userdata('usergroup');

	// 	$data['menu'] = $this->master_model->getMenu($usergroup);

	// 	$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
	// 	$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
	// 	$data['mst_bagian'] = $this->Ekin_model->select_in('mst_bagian_kerja', '*', 'order by id ASC');
	// 	$data['data_edit']    	 = $this->Ekin_model->getEditPegawai($id_pegawai);
	// 	$data['listValidator']   = $this->master_model->getListValidator();

	// 	$this->load->view('pegawai/edit_data_pegawai', $data);
	// }

	

	function update_sisa_cuti($id_pegawai, $id_pegawai_cuti)
	{

		$sisa_cuti_2022 = $this->input->post('2022');
		$sisa_cuti_2023 = $this->input->post('2023');
		$piket_cuber = $this->input->post('cuber');

		$this->Cuti_model->updateSisaCuti($id_pegawai_cuti,  $sisa_cuti_2022, $sisa_cuti_2023, $piket_cuber);

		$this->session->set_flashdata('info_success', '<div class="alert alert-success"><strong>Success!</strong> Data pegawai berhasil diupdate.</div>');
		redirect('pegawai/data_cuti/'.$id_pegawai);
	}


	function update_data_pegawai($id_pegawai)
	{

		$nip = $this->input->post('nip');
		$this->Pegawai_model->updateDataPegawai($id_pegawai);
		$this->Cuti_model->updateDataPegawai($nip);
		
		$this->session->set_flashdata('info_success', '<div class="alert alert-success"><strong>Success!</strong> Data pegawai berhasil diupdate.</div>');
		redirect('pegawai/profile_pegawai/'.$id_pegawai);
	}

	function update_data_penggajian_pegawai($id_pegawai)
	{

		$new_update = array(
			'gaji_pokok' => clear_tags($this->input->post('gaji_pokok')),
			'pengkalian' => $this->input->post('pengali'),
			'pph21' => clear_tags($this->input->post('pph21')),
			'bpjs' => clear_tags($this->input->post('bpjs')),
			'bpjs_tk' => clear_tags($this->input->post('bpjs_tk')),
			'ptkp' => clear_tags($this->input->post('ptkp')),
			'status' => clear_tags($this->input->post('status')),
			'status_pajak' => clear_tags($this->input->post('status_pegawai_pajak')),

		);

		$this->db_gaji->where('id_pegawai', $id_pegawai);
		$this->db_gaji->update('mst_pegawai', $new_update);
		$this->session->set_flashdata('info_success', '<div class="alert alert-success"><strong>Success!</strong> Data pegawai berhasil diupdate.</div>');
		redirect('pegawai/data_gaji/'.$id_pegawai);
	}



	function delete_pegawai($id)
	{
		$this->db->where('id_pegawai', $id);
		$this->db->delete('mst_pegawai');
		redirect('pegawai/index');
	}

	function filter_jns_pegawai()
	{
		$jns_pegawai       = $this->input->post('jns_pegawai');
		$this->session->set_userdata('jns_pegawai', $jns_pegawai);
		return true;
	}

	function filter_status_pegawai()
	{
		$status_pegawai       = $this->input->post('status_pegawai');
		$this->session->set_userdata('status_pegawai', $status_pegawai);
		return true;
	}



	function filter_search()
	{

		$status       = $this->input->post('status');
		$id_puskesmas = $this->input->post('id_puskesmas');
		$jabatan      = $this->input->post('jabatan');


		$new_session = array(
			'status_pegawai' => $status,
			'id_puskesmas' => $id_puskesmas,
			'jabatan' => $jabatan,
		);

		$this->session->set_userdata($new_session);

		redirect('pegawai/index');
	}

	function updatePajak()
	{
		$data['data_pegawai'] = $this->Ekin_model->getDataPegawai(400, 2, 0, 0);
		$this->load->view('pegawai/update_data_pajak', $data);
	}

	function process_update_pajak()
	{
		//print_array($this->input->post());

		$id_peg = $this->input->post('id_pegawai');
		$pph21 = $this->input->post('pph21');


		$row = 0;

		for ($i = 0; $i < count($id_peg); $i++) {


			$row = $row + 1;
			$id_pegawai = $id_peg[$i];
			$pajak      = str_replace(".", "", $pph21[$i]);

			$this->db->where('id_pegawai', $id_pegawai);
			$this->db->set('pph21', $pajak);
			$this->db->update('mst_pegawai');
		}

		echo $row . ' Updated....';
	}

	function changeshift_pegawai($id_pegawai, $shift)
	{

		$this->db->where('id_pegawai', $id_pegawai);
		if ($shift == 1) {

			$this->db->set('shift', 0);
		} else {
			$this->db->set('shift', 1);
		}

		$this->db->update('mst_pegawai');

		redirect('pegawai/index');
	}

	function import_data()
	{
		echo form_open_multipart(base_url() . 'pegawai/do_import');
		echo form_fieldset('IMPORT FILE');
		echo '
			<label>Upload file (*.xls) : </label>
			<input name="userfile" type="file"><br>
			<br>
			<button type="submit" class="btn btn-sm btn-info" id="clickme">
				<i class="fa fa-external-link-square"></i> &nbsp; Import
			</button>';
		echo form_fieldset_close();
		echo form_close();
	}



	function do_import()
	{
		include_once(APPPATH . "libraries/excel_reader2.php");
		$data = new Spreadsheet_Excel_Reader($_FILES['userfile']['tmp_name']);
		$fileNm = $_FILES['userfile']['name'];
		$dataImport = $data->rowcount($sheet_index = 0);
		$dataHasil = array();

		$j = 0;
		for ($i = 1; $i <= ($data->rowcount($sheet_index = 0)); $i++) {

			$index1[$j]		   = $data->val($i, 1); // nama
			$index2[$j]		   = $data->val($i, 2); // npwp
			$index3[$j]		   = $data->val($i, 3); // rekening

			$no_rekening = $index1[$j];
			$dataHasil = array(

				'nama' =>	$index2[$j], //nama
				'gaji' => $index3[$j] //gaji

			);
			$j++;


			// print_array($dataHasil);
			//$this->db->where('no_rekening', $no_rekening);
			//$this->db->update('mst_pegawai', $dataHasil);
		}



		echo $j . '<br>';
		//	$this->Ekin_model->insertImportKegiatan($dataHasil);
		echo 'data insertd';
	}
	/*
	function do_import()
	{
		include_once(APPPATH . "libraries/excel_reader2.php");
		$data = new Spreadsheet_Excel_Reader($_FILES['userfile']['tmp_name']);
		$fileNm = $_FILES['userfile']['name'];
		$dataImport = $data->rowcount($sheet_index = 0);
		$dataHasil = array();

		$j = 0;
		for ($i = 1; $i <= ($data->rowcount($sheet_index = 0)); $i++) {

			$index1[$j]		   = $data->val($i, 1); // nama
			$index2[$j]		   = $data->val($i, 2); // npwp
			$index3[$j]		   = $data->val($i, 3); // rekening

			$no_rekening = $index1[$j];
			$dataHasil = array(

				'nama' =>	$index2[$j], //nama
				'gaji' => $index3[$j] //gaji

			);
			$j++;


			// print_array($dataHasil);
			$this->db->where('no_rekening', $no_rekening);
			$this->db->update('mst_pegawai', $dataHasil);
		}



		echo $j . '<br>';
		//	$this->Ekin_model->insertImportKegiatan($dataHasil);
		echo 'data insertd';
	}
*/
	public function export_pegawai()
	{


		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');


		$id_puskesmas = $this->session->userdata('id_puskesmas');
		$jabatan      = $this->session->userdata('jabatan');

		$data['title_page']    = 'Datalist Pegawai';
		$data['validator']    = $this->Ekin_model->getValidator($id_user);
		$data['menu'] = $this->master_model->getMenu($usergroup);
		$data['data_pegawai'] = $this->Ekin_model->getDataPegawai(400, 2, $id_puskesmas, $jabatan);
		//$data['datapegawai']= $this->Ekin_model->select_in('mst_pegawai', 'nama', "ORDER BY nama ASC");
		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');


		$this->load->view('pegawai/export_pegawai', $data);
	}


	public function update_gaji_pokok_pegawai($id_pegawai, $gaji_pokok)
	{
		$data_pegawai  = $this->Pegawai_model->getDataEditPegawai($id_pegawai, 'bpjs, bpjs_tk');

		$bpjs   = $data_pegawai[0]->bpjs;
		$bpjs_tk   = $data_pegawai[0]->bpjs_tk;

		if ($bpjs <> 0) {
			$new_bpjs = $gaji_pokok * 0.02;
		} else {
			$new_bpjs =  $bpjs;
		}

		if ($bpjs_tk <> 0) {
			$new_bpjs_tk = $gaji_pokok * 0.03;
		} else {
			$new_bpjs_tk = $bpjs_tk;
		}

		$newData = array(
			'gaji_pokok' => $gaji_pokok,
			'bpjs' => $new_bpjs,
			'bpjs_tk' => $new_bpjs_tk,
		);

		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->update('mst_pegawai', $newData);

		$this->session->set_flashdata('info_success', '<strong>Success!</strong> Data gaji pegawai berhasil diupdate.');
		redirect('pegawai/updateGajiPokok');
	}


	function change_date()
	{
		$this->session->set_userdata($this->input->post());
		redirect('pegawai/updateGajiPokok');
	}

	public function updateGajiPokok()
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$bulan     = $this->session->userdata('periode_bulan');
		$data['data_pegawai'] = $this->Pegawai_model->getDataPegawaiUpdate($bulan);
		$data['title_page']    = 'Datalist Pegawai';
		$data['menu'] = $this->master_model->getMenu($usergroup);
		$this->load->view('pegawai/update_gaji_pokok', $data);

		//print_array($data_pegawai);
	}

	public function detail_gaji_pokok($id_pegawai)
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$bulan     = $this->session->userdata('periode_bulan');
		$data['title_page']    = 'Datalist Pegawai';

		$data['menu'] = $this->master_model->getMenu($usergroup);
		$data['data_pegawai'] = $this->Pegawai_model->getDataEditPegawai($id_pegawai, '*');
		$data['masa_kerja'] = $this->master_model->masa_kerja();
		$data['pendidikan'] = $this->master_model->getListPendidikan();

		$this->load->view('pegawai/detail_gaji_pokok', $data);

		//print_array($data_pegawai);
	}
}
