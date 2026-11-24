<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Profile extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Ekin_model');
		//$this->db = $this->load->database('ekin', true);
		$this->load->model('master_model');
		$this->load->model('Cuti_model');
		$this->Ekin_model->cekSessionLogin();
		$this->load->model('Pegawai_model');
		$this->db_gaji = $this->load->database('db_penggajian', TRUE);
	}

	function index()
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$id_validator_session = $this->session->userdata('id_validator_session');

		if ($id_validator_session == '') {
			$id_validator_session = $id_user;
		}

		$data['data_pegawai'] = $this->Ekin_model->getDataPegawaiByValidator($id_validator_session);
		$data['validator']    = $this->Ekin_model->getValidator($id_user);

		$data['menu']         = $this->master_model->getMenu($usergroup);

		$this->load->view('profile/main', $data);
	}

	function my_profile()
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$nip       = $this->session->userdata('nip');

		if(strlen($nip) < 20){
			#'pgawai PNS';
			$data['detail_pegawai'] = $this->Cuti_model->getDetailPegawaiByNIP($nip);

		}else{
			# 'pgawai NON PNS';
			$data['detail_pegawai'] = $this->Pegawai_model->getDetailDataPegawai($id_user);

		}

	

		

		$data['menu']         = $this->master_model->getMenu($usergroup);
		
		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Pegawai_model->getListJabatan();
		$data['mst_bagian'] = $this->Ekin_model->select_in('mst_bagian_kerja', '*', 'order by id ASC');
		$data['listValidator']   = $this->master_model->getListValidator();
		$data['list_pendidikan'] = $this->Pegawai_model->getListPendidikan();
		$data['data_validator'] = $this->Ekin_model->getPJ();


		$this->load->view('profile/my_profile', $data);
	}

	function data_penggajian(){
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$nip       = $this->session->userdata('nip');
		$data['detail_pegawai'] = $this->Pegawai_model->getDetailDataPegawai($id_user);
		$data['menu']         = $this->master_model->getMenu($usergroup);

		$this->load->view('profile/data_penggajian', $data);
		
	}


	function sip_str(){
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$nip       = $this->session->userdata('nip');

		if(strlen($nip) < 20){
			#'pgawai PNS';
			$data['detail_pegawai'] = $this->Cuti_model->getDetailPegawaiByNIP($nip);

		}else{
			# 'pgawai NON PNS';
			$data['detail_pegawai'] = $this->Pegawai_model->getDetailDataPegawai($id_user);

		}

		$data['menu']         = $this->master_model->getMenu($usergroup);
		$data['data_sip'] = $this->Cuti_model->getDokumenSipStr($nip, 'SIP');
		$data['data_str'] = $this->Cuti_model->getDokumenSipStr($nip, 'STR');

		$this->load->view('profile/data_sip_str', $data);
	}

	function upload_sip_str($id_pegawai, $nip, $status_pegawai='non_pns'){

		$path = './uploads/sip_str/';
        
        $files = $_FILES['filedocs'];

        // print_array($_FILES);
        // exit;
        $config = array(
            'upload_path'   => $path,
            'allowed_types' => 'pdf',
            'overwrite'     => 1, 
            'max_size'     => '15000'             
        );


	
        $this->load->library('upload', $config);

        $images = array();

		$jns_dokumen = $this->input->post('jns_dokumen');
		$fileNamePdf = $nip.'_'.$jns_dokumen;
        foreach ($files['name'] as $key => $image) {
            $_FILES['filedocs[]']['name'] = $files['name'][$key];
            $_FILES['filedocs[]']['type']= $files['type'][$key];
            $_FILES['filedocs[]']['tmp_name']= $files['tmp_name'][$key];
            $_FILES['filedocs[]']['error']= $files['error'][$key];
            $_FILES['filedocs[]']['size']= $files['size'][$key];

            $fileName = $nip .'_'. $jns_dokumen;
            $images[] = $fileName;

            $nama_file =  $_FILES['filedocs[]']['name'] ;
            $namaFileCaption = substr($nama_file, 0, -4);
            $config['file_name'] = $fileName.'.pdf';


			
            $namaFilePDF =  $fileNamePdf.'.pdf' ;
            $namaFilePDF = str_replace(" ", "_", $namaFilePDF);


            $this->upload->initialize($config);

           # exit;
            if ($this->upload->do_upload('filedocs[]')) {
                $this->upload->data();


				$this->Cuti_model->insertDokumenStr($nip, $namaFilePDF);

                // $newarray = array(
                //     'id_ep' => $ep_id,
                //     'nama_file ' => $namaFilePDF,
                //     'jenis_dokumen' => $this->input->post('jenis_dok'),
                //     'caption' => $namaFileCaption,
                //     'upload_date' => date('Y-m-d'),
                //     'id_user' =>  $this->session->userdata('id_user')
                // );
                // $this->db->insert('mst_dokumen', $newarray);

                $message = '<div class="icon-toast"><i class="fa-solid fa-circle-check"></i></div><div id="desc"><strong>Success!! </strong><br> Dokumen SIP/STR Berhasil disimpan</div>';
                $this->session->set_flashdata('message', $message);
				$this->session->set_flashdata('status_upload', 'success');
					
                redirect('profile/sip_str');
            } else {
                $error = array('error' => $this->upload->display_errors());
                $err_msg = $error['error'];
                $error_message = '<div id="desc"><strong>Upload Gagal</strong>'.$err_msg.'</div>';
                $this->session->set_flashdata('message', $error_message);
				$this->session->set_flashdata('status_upload', 'error');
				
                redirect('profile/sip_str');


            }




        }


		

	}


	function delete_sip_str($id){
		$dataStr = $this->Cuti_model->getDataSipStr($id);
		$file    = $dataStr[0]->file_pdf;

		$fileImageName 	= './uploads/sip_str/' . $file;
		if (file_exists($fileImageName) && $file != '') {
			unlink($fileImageName);
		}


		$this->Cuti_model->deleteDataSipStr($id);

		$message = ' <div class="icon-toast"><i class="fa-solid fa-circle-check"></i></div><div id="desc"><strong>Success!! </strong><br> Dokumen SIP/STR Berhasil dihapus</div>';
			$this->session->set_flashdata('message', $message);
			$this->session->set_flashdata('status_upload', 'success');

			redirect('profile/sip_str');

	}



	// function my_profile_pns()
	// {
	// 	$nip   = $this->session->userdata('nip');
	// 	$usergroup = $this->session->userdata('usergroup');

	// 	// print_array($this->session->userdata);
	// 	// exit;
	// 	$data['detail_pegawai'] = $this->Cuti_model->getDetailPegawaiByNIP($nip);

		
	// 	$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
	// 	$data['mst_jabatan'] = $this->Pegawai_model->getListJabatan();
	// 	$data['mst_bagian'] = $this->Ekin_model->select_in('mst_bagian_kerja', '*', 'order by id ASC');
	// 	$data['listValidator']   = $this->master_model->getListValidator();

	// 	$this->load->view('profile/my_profile_pns', $data);
	// }

	function update_my_profile($jns_pegawai){
		$nip   = $this->session->userdata('nip');
		if($jns_pegawai=='pns'){
			$this->Cuti_model->updateDataPegawai($nip);
		}else{
			$this->Pegawai_model->updateMyProfile($nip);
		}
		

		$message = ' <div class="icon-toast"><i class="fa-solid fa-circle-check"></i></div><div id="desc"><strong>Success!! </strong><br> Data profile Berhasil diupdate</div>';
		$this->session->set_flashdata('message', $message);

		redirect('profile/my_profile');
	}
	
	function uraian_tugas_pns(){
		$nip = $this->session->userdata('nip');

		$data['detail_pegawai'] = $this->Cuti_model->getDetailPegawaiByNIP($nip);
		$data['uraian_kat1'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 1);
		$data['uraian_kat2'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 2);
		$data['uraian_kat3'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 3);
		$data['uraian_kat4'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 4);

		$this->load->view('profile/uraian_tugas_pns', $data);
	}
	
	function uraian_tugas(){
		$id_user   = $this->session->userdata('id_user');
		$nip = $this->session->userdata('nip');

		$data['detail_pegawai'] = $this->Pegawai_model->getDetailDataPegawai($id_user);
		$data['uraian_kat1'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 1);
		$data['uraian_kat2'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 2);
		$data['uraian_kat3'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 3);
		$data['uraian_kat4'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 4);

		$this->load->view('profile/uraian_tugas', $data);
	}


	function edit_uraian_tugas_pns(){
		#print_array($this->session->userdata);

		$nip = $this->session->userdata('nip');
	
		
		$data['detail_pegawai'] = $this->Cuti_model->getDetailPegawaiByNIP($nip);
		$data['uraian_kat1'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 1);
		$data['uraian_kat2'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 2);
		$data['uraian_kat3'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 3);
		$data['uraian_kat4'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 4);
		$this->load->view('profile/edit_uraian_tugas_pns', $data);
	}
	

	function edit_uraian_tugas(){
		#print_array($this->session->userdata);

		$nip = $this->session->userdata('nip');
		$id_user   = $this->session->userdata('id_user');
		
		$data['detail_pegawai'] = $this->Pegawai_model->getDetailDataPegawai($id_user);
		$data['uraian_kat1'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 1);
		$data['uraian_kat2'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 2);
		$data['uraian_kat3'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 3);
		$data['uraian_kat4'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 4);
		$this->load->view('profile/edit_uraian_tugas', $data);
	}
	

	function delete_uraian_tugas(){

		$id = $this->input->post('id');
		$this->db->where('id', $id);
		$this->db->delete('tbl_uraian_tugas');

		
		$this->session->set_flashdata('message','<strong>Success!!! </strong> Data uraian tugas  berhasil dihapus');
	}


	// function my_profile2()
	// {
	// 	$nip   = $this->session->userdata('nip');
	// 	$ta    = '2023';
	// 	$usergroup = $this->session->userdata('usergroup');

	// 	$this->db_gaji->select('id_pegawai');
	// 	$qry = $this->db_gaji->get_where('mst_pegawai', array('nip' => $nip, 'tahun_anggaran' => $ta));
	// 	$row = $qry->result();
	// 	$id_pegawai  = $row[0]->id_pegawai;


	// 	$data['detail_pegawai'] = $this->Pegawai_model->getDetailDataPegawai($id_pegawai);
	// 	$data['menu']         = $this->master_model->getMenu($usergroup);
	// 	$data['title_page']    = 'My Profile';
	// 	$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
	// 	$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
	// 	$data['mst_bagian'] = $this->Ekin_model->select_in('mst_bagian_kerja', '*', 'order by id ASC');
	// 	$data['listValidator']   = $this->master_model->getListValidator();
		

	// 	$this->load->view('profile/my_profile2', $data);
	// }

	function edit_profile()
	{
		$id_user   = $this->session->userdata('id_user');
		$nip   = $this->session->userdata('nip');
		$ta    = '2023';

		$this->db_gaji->select('id_pegawai');
		$qry = $this->db_gaji->get_where('mst_pegawai', array('nip' => $nip, 'tahun_anggaran' => $ta));
		$row = $qry->result();
		$id_pegawai  = $row[0]->id_pegawai;

		$data['detail_pegawai'] = $this->Pegawai_model->getDetailDataPegawai($id_user);

		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		$data['mst_bagian'] = $this->Ekin_model->select_in('mst_bagian_kerja', '*', 'order by id ASC');
		$data['listValidator']   = $this->master_model->getListValidator();
		$data['list_pendidikan'] = $this->Pegawai_model->getListPendidikan();



		$this->load->view('profile/edit_profile', $data);
	}

	function change_photo()
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$id_validator_session = $this->session->userdata('id_validator_session');

		if ($id_validator_session == '') {
			$id_validator_session = $id_user;
		}

		$data['data_pegawai'] = $this->Ekin_model->getDataPegawaiByValidator($id_validator_session);
		$data['validator']    = $this->Ekin_model->getValidator($id_user);

		$data['menu']         = $this->master_model->getMenu($usergroup);

		$this->load->view('profile/change_photo', $data);
	}

	function change_password()
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		
		$data['detail_pegawai'] = $this->Pegawai_model->getDetailDataPegawai($id_user);
		

		$this->load->view('profile/change_password', $data);
		#$this->load->view('profile/change_password', $data);
	}

	function change_password_process()
	{

		$id_pegawai   = $this->session->userdata('id_user');
		$nip   = $this->session->userdata('nip');

		$old_pass   = $this->input->post('password_old');
		$new_pass   = $this->input->post('password2');
		$c_new_pass   = $this->input->post('password3');


		$md5_old_pass = md5($old_pass);

		$cekDb = $this->Pegawai_model->cekPassword($nip, $md5_old_pass);

		if (!$cekDb) {
			redirect('profile/change_password/error_pass');
		} else {

			$md5_new_pass = md5($new_pass);
			$md5_c_pass = md5($c_new_pass);

			if ($md5_new_pass <> $md5_c_pass) {
				redirect('profile/change_password/error_pass_confirmpass');
			} else {
				$this->db->where('id_pegawai', $id_pegawai);
				$this->db->set('password', $md5_new_pass);
				$this->db->update('mst_pegawai');
				redirect('profile/change_password/success');
			}
		}
	}

	function update_photo($id_pegawai, $nip, $status_pegawai='non_pns')
	{

	
		$ImageName_temp = $nip . '_temp.' . substr($_FILES['imageupload']['name'], strrpos($_FILES['imageupload']['name'], '.') + 1);
		$ImageName_db   = $nip . '.' . substr($_FILES['imageupload']['name'], strrpos($_FILES['imageupload']['name'], '.') + 1);


		$upload    	   = $this->Ekin_model->do_upload($ImageName_temp);

		
		if ($upload == '') {
			#delete image exist
			$fileImageName 	= './uploads/photo_profile/' . $ImageName_db;
			if (file_exists($fileImageName) && $nip != '') {
				unlink($fileImageName);
			}
			#delete image temp
			$fileImageName 	= './uploads/photo_profile/' . $ImageName_temp;
			unlink($fileImageName);
			#upload new image
			$this->Ekin_model->do_upload($nip);

			if($status_pegawai=='non_pns'){
				$this->Pegawai_model->updateProfilePictureName($nip, $ImageName_db);
			}else{
			
				$this->Cuti_model->updatePhotoProfile($id_pegawai, $ImageName_db);
			}
			
		} else {
			echo '<script language="javascript">alert("' . $upload . '!");window.history.go(-1);</script>';
			exit();
		}

		redirect('profile/my_profile');
	}


	function update_profile()
	{
		$id_pegawai = $this->session->userdata('id_user');
		$name 				= $this->input->post('nama');
		$tgl_lahir 			= $this->input->post('tgl_lahir');

		
		$this->Pegawai_model->updateDataPegawai($id_pegawai);



		$this->session->set_flashdata('success_update', '<div class="alert alert-success"> <strong>Success!!</strong> Profile berhasil diupdate.</div>');
		redirect('profile/my_profile');
	}





	function form_add_keluarga()
	{

		$status = $this->input->post('status');
		$arrayPendididkan = arrayPendidikan();

		if ($status == 1) {
			$status_keluarga_title = 'Orang Tua';
		} else if ($status == 2) {
			$status_keluarga_title = 'Saudara Kandung';
		} else if ($status == 3) {
			$status_keluarga_title = 'Pasangan (suami/istri)';
		} else {
			$status_keluarga_title = 'Anak Kandung';
		}


		echo ' <form method="post" name="add_validator" action="' . PROFILE_PAGE . 'input_anggota_keluarga">

		<div class="modal-header">
			<h5 class="modal-title">Tambah Data Keluarga</h5>
			<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		</div>

		<input type="hidden" name="status_keluarga" id="status_keluarga" value="' . $status . '">

		<div class="modal-body" style="background: #FFF;">
			<label for="namaPegawai">Hubungan Keluarga :</label>
			<span id="status_keluarga_title">' . $status_keluarga_title . '</span>

			<br><br>
			<label for="namaPegawai">Nama</label>
			<input type="text" class="form-control" name="name" required>

			<br>
			<label for="exampleInputEmail1">Jenis Kelamin </label>
			<div class="form-check">
				<label class="form-check-label">
					<input type="radio" name="jns_kel" class="form-check-input" id="optionsRadios1" value="L">
					Laki-laki
					<i class="input-helper"></i></label>
			</div>
			<div class="form-check">
				<label class="form-check-label">
					<input type="radio" name="jns_kel" class="form-check-input" id="optionsRadios2" value="P">
					Perempuan
					<i class="input-helper"></i></label>
			</div>
			<br>

			<label for="tanggalLahir">Tanggal lahir</label>
			<input type="text" class="form-control" placeholder="25-01-1990" id="tanggalLahir" name="tgl_lahir" required style="width:150px;">
			<br>
			<label for="namaPegawai">Pendidikan</label>
			<select name="pendidikan" id="Pendidikan" class="form-control" style="width:250px;">';

		for ($p = 0; $p < count($arrayPendididkan); $p++) {
			$pend = $arrayPendididkan[$p];

			echo '<option value="' . $p . '">' . $pend . '</option>';
		}

		echo '</select>


			<br>
			<label for="namaPegawai">Pekerjaan</label>
			<input type="text" class="form-control" name="pekerjaan" required>

		</div>
		<div class="modal-footer">
			<button type="submit" class="btn btn-success pull-right">Simpan</button>
			<button type="button" class="btn  pull-right" data-bs-dismiss="modal">Close</button>


		</div>

	</form>';
	}

	public function input_anggota_keluarga()
	{

		$tgl_lahir = $this->input->post('tgl_lahir');
		$data = array(
			'id_pegawai' => $this->session->userdata('id_user'),
			'nama' =>  $this->input->post('name'),
			'jns_kelamin' => $this->input->post('jns_kel'),
			'pendidikan' => $this->input->post('pendidikan'),
			'pekerjaan' =>  $this->input->post('pekerjaan'),
			'tgl_lahir' =>  format_db($tgl_lahir),
			'status_anggota' => $this->input->post('status_keluarga')
		);

		$this->db->insert('anggota_keluarga', $data);
		$this->session->set_flashdata('success_update', '<div class="alert alert-success"> <strong>Success!!</strong> Data berhasil disimpan.</div>');
		redirect('profile/my_profile/success');
	}


	public function edit_process_anggota_keluarga()
	{
		$id = $this->input->post('id');
		$tgl_lahir = $this->input->post('tgl_lahir');
		$data = array(
			'nama' =>  $this->input->post('name'),
			'pendidikan' => $this->input->post('pendidikan'),
			'pekerjaan' =>  $this->input->post('pekerjaan'),
			'tgl_lahir' =>  format_db($tgl_lahir)
		);

		$this->db->where('id', $id);
		$this->db->update('anggota_keluarga', $data);
		$this->session->set_flashdata('success_update', '<div class="alert alert-success"> <strong>Success!!</strong> Data berhasil diupdate.</div>');
		redirect('profile/my_profile/success');
	}



	public function form_edit_keluarga()
	{
		$id = $this->input->post('id');
		$qry = $this->db->get_where('anggota_keluarga', array('id' => $id));
		$getOrangTua = $qry->result();

		$arrayPendididkan = arrayPendidikan();
		$nama       = $getOrangTua[0]->nama;
		$jns_kelamin     = $getOrangTua[0]->jns_kelamin;
		$tgl_lahir  = $getOrangTua[0]->tgl_lahir;
		$id_pendidikan = $getOrangTua[0]->pendidikan;
		$pendidikan = getPendidikan($id_pendidikan);

		$pekerjaan  = $getOrangTua[0]->pekerjaan;

		echo ' <form method="post" name="add_validator" action="' . PROFILE_PAGE . '/edit_process_anggota_keluarga">

			<div class="modal-header">
				<h5 class="modal-title">Tambah Data Keluarga</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>

			<input type="hidden" name="id" value="' . $id . '">

			<div class="modal-body" style="background: #FFF;">
				<label for="namaPegawai">Nama</label>
				<input type="text" class="form-control" value="' . $nama . '" name="name" required>


				<label for="tanggalLahir">Tanggal lahir</label>
				<input type="text" class="form-control" value="' . $tgl_lahir . '" name="tgl_lahir" required style="width:150px;">
				<br>
				<label for="namaPegawai">Pendidikan</label>
				<select name="pendidikan" id="Pendidikan" class="form-control" style="width:250px;">
					<option value="' . $id_pendidikan . '">' . $pendidikan . '</option>';

		for ($p = 0; $p < count($arrayPendididkan); $p++) {
			$pend = $arrayPendididkan[$p];

			echo '<option value="' . $p . '">' . $pend . '</option>';
		}

		echo '</select>


				<br>
				<label for="namaPegawai">Pekerjaan</label>
				<input type="text" class="form-control" name="pekerjaan" value="' . $pekerjaan . '" required>

			</div>
			<div class="modal-footer">
				<button type="submit" class="btn btn-success pull-right">Simpan</button>
				<button type="button" class="btn  pull-right" data-bs-dismiss="modal">Close</button>


			</div>

			</form>';
	}



	function form_add_pendidikan()
	{

		$jenjang = $this->input->post('jenjang');

		if ($jenjang == 1) {
			$jenjang_pendidikan = 'SD';
		} else if ($jenjang == 2) {
			$jenjang_pendidikan	=	'SMP';
		} else if ($jenjang == 3) {
			$jenjang_pendidikan = 'SLTA';
		} else if ($jenjang == 4) {
			$jenjang_pendidikan = 'D3';
		} else if ($jenjang == 5) {
			$jenjang_pendidikan = 'S1';
		} else {
			$jenjang_pendidikan = 'S2/S3';
		}


		echo ' <form method="post" name="add_validator" action="' . PROFILE_PAGE . 'input_pendidikan">

		<div class="modal-header">
			<h5 class="modal-title">Tambah Data Pendidikan</h5>
			<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		</div>

		<input type="hidden" name="jenjang" id="jenjang" value="' . $jenjang . '">

		<div class="modal-body" style="background: #FFF;">
			<label for="namaPegawai">Jenjang Pendidikan :</label>
			<span>' . $jenjang_pendidikan . '</span>

			<br><br>
			<label for="tahun">Tahun (mulai/akhir)</label><br>
			<input type="number" min="1980"  class="form-control" name="tahun_mulai" required style="width:100px; float:left; margin-right:10px">
			<input type="number" min="1990" class="form-control" name="tahun_akhir" required style="width:100px; float:left; margin-right:10px">
			<div class="clearfix"></div>

			<br>

			<label for="tanggalLahir">Nama Institusi, Kota</label>
			<input type="text" class="form-control" name="institusi" placeholder="SDN 05 Jakarta" required >
			<br>

			<label for="namaPegawai">Nilai Akhir</label>
			<input type="text" class="form-control" name="nilai" required placeholder="34.5">
			<br>
			<label for="namaPegawai">Ijazah (ada/tidak ada)</label>
			<input type="text" class="form-control" name="ijazah" required value="Ada" style="width:100px;">

		</div>
		<div class="modal-footer">
			<button type="submit" class="btn btn-success pull-right">Simpan</button>
			<button type="button" class="btn  pull-right" data-bs-dismiss="modal">Close</button>


		</div>

	</form>';
	}



	function form_edit_pendidikan()
	{

		$id = $this->input->post('id');
		$qry = $this->db->get_where('pendidikan', array('id' => $id));
		$pendidikan = $qry->result();

		$tahun_mulai = $pendidikan[0]->tahun_mulai;
		$tahun_akhir = $pendidikan[0]->tahun_akhir;
		$institusi = $pendidikan[0]->institusi;
		$nilai_akhir = $pendidikan[0]->nilai_akhir;
		$ijazah = $pendidikan[0]->ijazah;


		echo ' <form method="post" name="add_validator" action="' . PROFILE_PAGE . 'edit_pendidikan/' . $id . '">

		<div class="modal-header">
			<h5 class="modal-title">Edit Data Pendidikan</h5>
			<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		</div>

		<div class="modal-body" style="background: #FFF;">


			<br><br>
			<label for="tahun">Tahun (mulai/akhir)</label><br>
			<input type="number" min="1980"  class="form-control" value="' . $tahun_mulai . '" name="tahun_mulai" required style="width:100px; float:left; margin-right:10px">
			<input type="number" min="1990" class="form-control" value="' . $tahun_akhir . '" name="tahun_akhir" required style="width:100px; float:left; margin-right:10px">
			<div class="clearfix"></div>

			<br>

			<label for="tanggalLahir">Nama Institusi, Kota</label>
			<input type="text" class="form-control" name="institusi" value="' . $institusi . '"  required >
			<br>

			<label for="namaPegawai">Nilai Akhir</label>
			<input type="text" class="form-control" name="nilai" required  value="' . $nilai_akhir . '" >
			<br>
			<label for="namaPegawai">Ijazah (ada/tidak ada)</label>
			<input type="text" class="form-control" name="ijazah" required value="' . $ijazah . '" style="width:100px;">

		</div>
		<div class="modal-footer">
			<button type="submit" class="btn btn-success pull-right">Simpan</button>
			<button type="button" class="btn  pull-right" data-bs-dismiss="modal">Close</button>


		</div>

	</form>';
	}




	public function input_pendidikan()
	{


		$data = array(
			'id_pegawai' => $this->session->userdata('id_user'),
			'jenjang' =>  $this->input->post('jenjang'),
			'tahun_mulai' => $this->input->post('tahun_mulai'),
			'tahun_akhir' => $this->input->post('tahun_akhir'),
			'institusi' =>  $this->input->post('institusi'),
			'nilai_akhir' => $this->input->post('nilai'),
			'ijazah' => $this->input->post('ijazah')
		);

		$this->db->insert('pendidikan', $data);
		$this->session->set_flashdata('success_update', '<div class="alert alert-success"> <strong>Success!!</strong> Data berhasil disimpan.</div>');
		redirect('profile/my_profile/success');
	}

	public function edit_pendidikan($id)
	{
		$data = array(
			'tahun_mulai' => $this->input->post('tahun_mulai'),
			'tahun_akhir' => $this->input->post('tahun_akhir'),
			'institusi' =>  $this->input->post('institusi'),
			'nilai_akhir' => $this->input->post('nilai'),
			'ijazah' => $this->input->post('ijazah')
		);

		$this->db->where('id', $id);
		$this->db->update('pendidikan', $data);
		$this->session->set_flashdata('success_update', '<div class="alert alert-success"> <strong>Success!!</strong> Data berhasil diubah.</div>');
		redirect('profile/my_profile/success');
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
			$this->load->view('cuti/ajax_datalist', $data);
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

	function ajaxGetDetPegawai()
	{
		$nama_pegawai   = $this->input->post('nama_pegawai');
		$detailPegawai  = $this->Ekin_model->select_in('mst_pegawai', 'nip, id_pegawai, jabatan', "WHERE nama = '$nama_pegawai'");

		$id_pegawai = $detailPegawai[0]->id_pegawai;
		$id_jabatan = $detailPegawai[0]->jabatan;
		$nip 		= $detailPegawai[0]->nip;

		$getJab  = $this->Ekin_model->select_in('mst_jabatan', 'nama', "WHERE id = '$id_jabatan'");
		$jabatan = $getJab[0]->nama;

		echo  $id_pegawai . '/' . $nip . '/' . $jabatan;
	}













	public function upload_image_profile($nip)
	{
		// print_array($_FILES);
		// exit;
		$ext =  substr($_FILES['imageUpload']['name'], strrpos($_FILES['imageUpload']['name'], '.') + 1);

		$file_name  = $nip;
		$Image 		      = $file_name.'.'.$ext;
		$Image_temp       = $file_name.'_temp.'.$ext;
		$path             = 'pp/';

		$uploadStatus = $this->master_model->uploadImage($file_name, $path, $Image, $Image_temp,  'imageUpload');

		if($uploadStatus == 'success'){
			$this->Pegawai_model->updateImageName($nip, $Image);
			$this->session->set_flashdata('msg_upload', 'success');
			redirect('profile/my_profile');
		}else{
			
			$this->session->set_flashdata('msg_upload', $uploadStatus);
			redirect('profile/my_profile');
		}
	}

	public function insert_uraian_tugas()
	{
		$nip   = $this->session->userdata('nip');
		$uraian_tugas   = $this->input->post('uraian_tugas');
		$kategori      = $this->input->post('kategori');

		$new_array= array (
			'nip' => $nip,
			'uraian' => $uraian_tugas,
			'kategori' => $kategori
		);

		$this->db->insert('tbl_uraian_tugas', $new_array);
		

		$query = $this->db->get_where('tbl_uraian_tugas', array('nip'=> $nip, 'kategori'=> $kategori ));
		$num = $query->num_rows();

		echo '<tr><td>'.$num.'. '.$uraian_tugas.'</td><td></td></tr>';

	

		#print_array($new_array);

	}
	function welcome(){
		$this->load->view('welcome_message');
	}

	function print_uraian_tugas(){
		$id_user   = $this->session->userdata('id_user');
		$nip = $this->session->userdata('nip');

		$data['detail_pegawai'] = $this->Pegawai_model->getDetailDataPegawai($id_user);
		$data['uraian_kat1'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 1);
		$data['uraian_kat2'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 2);
		$data['uraian_kat3'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 3);
		$data['uraian_kat4'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 4);

		$this->load->view('profile/print_uraian_tugas', $data);
	}


	function print_uraian_tugas2(){
		$id_user   = $this->session->userdata('id_user');
		$nip = $this->session->userdata('nip');

		$data['detail_pegawai'] = $this->Pegawai_model->getDetailDataPegawai($id_user);
		$data['uraian_kat1'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 1);
		$data['uraian_kat2'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 2);
		$data['uraian_kat3'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 3);
		$data['uraian_kat4'] = $this->Pegawai_model->getDataUraianTugasPegawai($nip, 4);

		$this->load->view('profile/print_uraian_tugas2', $data);
	}


	public function list_aktifitas()
	{

		#print_array( $this->session->userdata);
		$id_pegawai   = $this->session->userdata('id_user');
		$id_pegawai_ekin   = $this->session->userdata('id_pegawai_ekin');
		
		$data['detail_pegawai'] = $this->Pegawai_model->getDetailDataPegawai($id_pegawai);
		$data['list_aktifitas'] = $this->Ekin_model->getAktifitasPegawai($id_pegawai_ekin);

		$this->load->view('profile/list_aktifitas', $data);
	}

	function insertAktifitas(){
		$id_pegawai_ekin   = $this->session->userdata('id_pegawai_ekin');
		$id_aktifitas   = $this->input->post('id_aktifitas');

		$new_array = array(
			'id_pegawai' => $id_pegawai_ekin,
			'id_aktifitas' => $id_aktifitas
		);

		$this->db->insert('aktifitas_pegawai', $new_array);

		return true;

	}

	function delete_myaktifitas($id){

		$this->db->where('id', $id);
		$this->db->delete('aktifitas_pegawai');
		$this->session->set_flashdata('msg_delete', 'success');
		redirect('profile/list_aktifitas');

	}

	
	function search_all_aktifitas()
	{
		$id_pegawai   = $this->session->userdata('id_user');


		echo '
		  <script>
		      $(".btn-info").click(function(){
				var id = $(this).val();
					
					$.ajax({
						type: "POST",
						dataType: "html",
						url: "'.MAIN_URL.'profile/insertAktifitas",
						data: "id_aktifitas=" + id,
						success: function(msg) {
							$("#infoadd").show().delay(5000).fadeOut(400);
							$("#infoadd").html("<strong>Successs!!</strong> aktifitas berhasil ditambahkan");
							$("#"+id).fadeOut(1000);

						}
					});
					
		      })
		       
		  </script>
		';

		$keyword = $this->input->post('keyword');
		$list_kegiatan = $this->Ekin_model->select_in('mst_kegiatan', '*',  "where nama_kegiatan like '%$keyword%'");
	

		echo ' 
	
		<table class="table-aktifitas table-sm">
				<thead>
					<th>No</th>
					<th  style="text-align:left">Nama Aktifitas</th>
					<th>Waktu Efektif</th>
					<th>Pilih</th>
				</thead>
				<tbody>';


				$no =0;

				for ($a = 0; $a < count($list_kegiatan); $a++) {
					$id 			= $list_kegiatan[$a]->id;
					$nama_kegiatan  = $list_kegiatan[$a]->nama_kegiatan;
					$waktu 			= $list_kegiatan[$a]->waktu;
					$no = $a+1;

					echo '

				
					<tr id='.$id.'>
						<td>'.$no.'</td>
						<td style="text-align:left">'.$nama_kegiatan .'</td>
						<td>'.$waktu .'</td>
						<td>
							<button type="button" class="btn btn-sm btn-info" value="'.$id.'">Tambahkan</button>
						</td>
					</tr>';

					
				}

		echo '</tbody>
		</table>';

	}

}
