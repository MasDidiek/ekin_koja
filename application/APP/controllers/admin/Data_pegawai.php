<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Data_pegawai  extends CI_Controller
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
		$this->load->model('Cuti_model');

		$this->db_gaji = $this->load->database('db_penggajian', TRUE);
		$this->Ekin_model->cekSessionLogin();
		$this->load->helper('text');
	}


	function benerin_bpjs(){
		$data_pegawai  = $this->Pegawai_model->getDataPegawaiGaji();

		for ($i=0; $i < count($data_pegawai) ; $i++) { 

			$id_pegawai = $data_pegawai[$i]->id_pegawai;
			$bpjs = $data_pegawai[$i]->bpjs;
			$bpjs_tk = $data_pegawai[$i]->bpjs_tk;

			$this->db_gaji->where('id_pegawai', $id_pegawai);
			$this->db_gaji->set('bpjs', $bpjs_tk);
			$this->db_gaji->set('bpjs_tk', $bpjs);
			$this->db_gaji->update('mst_pegawai');
		}


		echo 'SELESAI';
		#print_array($data_pegawai);
	}


	function listDataPegawai(){
		$data['data_pegawai']= $this->Pegawai_model->getDataPegawaiGaji();
		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		$this->load->view('admin/data_pegawai/list_pegawai', $data);
	}


	public function index()
	{

		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$id_puskesmas = $this->session->userdata('id_puskesmas');
		$jabatan      = $this->session->userdata('jabatan');
		
		$data['menu'] = $this->master_model->getMenu($usergroup);
		//$data['data_pegawai'] = $this->Ekin_model->getDataPegawai(400, 2, $id_puskesmas, $jabatan);

		$data['data_pegawai']= $this->Pegawai_model->getDataPegawaiGaji();
		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		$this->load->view('admin/data_pegawai/main', $data);
	}


	function export_data(){
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$id_puskesmas = $this->session->userdata('id_puskesmas');
		$jabatan      = $this->session->userdata('jabatan');
		
		$data['menu'] = $this->master_model->getMenu($usergroup);
		//$data['data_pegawai'] = $this->Ekin_model->getDataPegawai(400, 2, $id_puskesmas, $jabatan);

		$data['data_pegawai']= $this->Pegawai_model->getDataPegawaiGaji();
		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		$this->load->view('admin/data_pegawai/export_data', $data);
	
	}

	function pegawai_pns(){

		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$id_puskesmas = $this->session->userdata('id_puskesmas');
		$jabatan      = $this->session->userdata('jabatan');
		
		$data['menu'] = $this->master_model->getMenu($usergroup);
		//$data['data_pegawai'] = $this->Ekin_model->getDataPegawai(400, 2, $id_puskesmas, $jabatan);

		$data['data_pegawai']= $this->Cuti_model->getDataPegawaiPNS();
		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		$this->load->view('admin/data_pegawai/pegawai_pns', $data);
	}


	function data_cuti_pns($id_pegawai){

		$jns_pegawai = 'pns';

		$data['jns_pegawai']    	 = $jns_pegawai;
		$data['detail_pegawai']    	 = $this->Cuti_model->getDetailPegawai($id_pegawai);
		
		#print_array($data['detail_pegawai']   );
	
		$this->load->view('admin/data_pegawai/data_cuti_pegawai', $data);
	}

	function reset_password($jns_pegawai='non_pns', $nip){
		$this->Cuti_model->resetPass($nip);

		
		$this->session->set_flashdata('msg_update', 'Password berhasil di reset');

		redirect(DATA_PEGAWAI.'pegawai_pns');
	}
	

	function create_session_filter_pegawai(){

		$filter_by 				= $this->input->post('filter_by');
		$this->session->set_userdata('filter_by', $filter_by);

		return true;
	}

	public function data_plain()
	{

		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$id_puskesmas = $this->session->userdata('id_puskesmas');
		$jabatan      = $this->session->userdata('jabatan');
		
		$data['menu'] = $this->master_model->getMenu($usergroup);
		//$data['data_pegawai'] = $this->Ekin_model->getDataPegawai(400, 2, $id_puskesmas, $jabatan);

		$data['data_pegawai']= $this->Pegawai_model->getDataPegawaiGaji();
		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		$this->load->view('admin/data_pegawai/data_plain', $data);
	}




	public function updateIDPegawai()
	{
		$data_pegawai = $this->Pegawai_model->getDataPegawaiGaji();

		echo '<table>
		          <tr>
				    <th>NIP</th>
					<th>Nama</th>
					<th>ID Pegawai Gaji</th>
					<th>ID Pegawai Ekin</th>
					<th>Status</th>
				  </tr>';

		for ($i=0; $i < count($data_pegawai) ; $i++) { 
			$id_pegawai_gaji = $data_pegawai[$i]->id_pegawai;
			$nama = $data_pegawai[$i]->nama;
			$nip = $data_pegawai[$i]->NIP;
			$id_pegawai_ekin = $data_pegawai[$i]->id_pegawai_ekin;

			if($id_pegawai_ekin==0){
				$status = 'Belum update';
			}else{
				$status = 'Updated';
			}


			$id_pegawai_ekin2 = $this->Pegawai_model->getidPegawaiByNIP($nip);

			// $this->db_gaji->where('id_pegawai', $id_pegawai_gaji);
			// $this->db_gaji->set('id_pegawai_ekin', $id_pegawai_ekin2 );
			// $this->db_gaji->update('mst_pegawai');


			echo '
			<tr>
				<td>'.$nip.'</td>
				<td>'.$nama.'</td>
				<td>'.$id_pegawai_gaji.'</td>
				<td>'.$id_pegawai_ekin2.'</td>
				<td>'.$status.'</td>
			</tr>';
		}

		echo '</table>';

	}


	public function edit_all_pegawai()
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$id_puskesmas = $this->session->userdata('id_puskesmas');
		$jabatan      = $this->session->userdata('jabatan');

		$data['title_page']    = 'Datalist Pegawai';
		$data['validator']    = $this->Ekin_model->getValidator($id_user);
		$data['menu'] = $this->master_model->getMenu($usergroup);
		$data['data_pegawai'] = $this->Ekin_model->getDataPegawai(400, 2, $id_puskesmas, $jabatan);

		$this->load->view('admin/data_pegawai/edit_all_pegawai', $data);
	}

	public function update_all()
	{

		$id_peg = $this->input->post('id_pegawai');
		$gp = $this->input->post('gp');
		$pengali = $this->input->post('pengali');


		for ($i = 0; $i < count($id_peg); $i++) {
			$id_pegawai = $id_peg[$i];
			$pengali_db = $pengali[$i];
			$gaji_pokok = $gp[$i];

			$jadi_pokok2 = str_replace(".", "", $gaji_pokok);

			$new_array = array(
				'gaji_pokok' => $jadi_pokok2,
				'pengali' => $pengali_db,

			);


			$this->db->where('id_pegawai', $id_pegawai);
			$this->db->update('mst_pegawai', $new_array);
		}

		echo 'data updated.....';
	}


	public function edit_pegawai($id_pegawai, $nama)
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');

		$data['menu'] = $this->master_model->getMenu($usergroup);

		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		$data['mst_bagian'] = $this->Ekin_model->select_in('mst_bagian_kerja', '*', 'order by id ASC');
		$data['data_edit']    	 = $this->Pegawai_model->getEditPegawai($id_pegawai);
		$data['listValidator']   = $this->master_model->getListValidator();

		$this->load->view('admin/data_pegawai/edit_data_pegawai', $data);
	}

	 

	function update_data_pegawai($id_pegawai)
	{

	    $nip 				= $this->input->post('nip');
		$jns_kel 				= $this->input->post('jns_kel');
		$kota_lahir 				= $this->input->post('kota_lahir');
		$tgl_lahir 				= $this->input->post('tgl_lahir');
		$alamat 				= $this->input->post('alamat');


		$status_kerja 	= $this->input->post('status_kerja');
		$tgl_masuk 			= $this->input->post('tgl_masuk'); //
		$tmt 				    = $this->input->post('tmt'); //tmt adalah tgl masuk, jika pegawai upgrade pendidikan maka tmt disesuaikan dengan yang baru

		$tgl_masuk 			= format_db($tgl_masuk);
		$tmt 		       	= format_db($tmt);
		$jabatan = $this->input->post('jabatan');

		$janda_duda = $this->input->post('janda_duda');
		if($janda_duda==1){
			$status_janda_duda = 1;
		}else{
			$status_janda_duda = 0;
		}

		$gaji_pokok = $this->input->post('gaji_pokok');
		$pph21 = $this->input->post('pph21');
		$bpjs = $this->input->post('bpjs');
		$bpjs_tk = $this->input->post('bpjs_tk');


		$gaji_pokok = str_replace(".", "", $gaji_pokok);
		$gaji_pokok = str_replace(",", "", $gaji_pokok);
		$pph21 = str_replace(".", "", $pph21);

		$bpjs      = $this->input->post('bpjs');
		$bpjs_tk   = $this->input->post('bpjs_tk');


		$data = array(
			'nama' =>   $this->input->post('nama_pegawai'),
			'NIP' => $this->input->post('nip'),
			'jns_kel' => $jns_kel,
			'jabatan' => $jabatan,
			'tgl_masuk' => $tgl_masuk,
			'tmt' => $tmt,
			'keterangan' => $this->input->post('ket_tmt'),
			'janda_duda' => $status_janda_duda,
			'pendidikan' => $this->input->post('pendidikan'),
			'gaji_pokok' =>  $gaji_pokok,
			'npwp'=>  $this->input->post('npwp'),
			'no_rekening' =>  $this->input->post('no_rekening'),
			'pengkalian' => $this->input->post('pengali'),
			'status_kerja' =>  $this->input->post('status_kerja'),
			'jabfung' =>  $this->input->post('jabfung'),
			'pph21' => $pph21,
			'bpjs' => round($bpjs),
			'bpjs_tk' => round($bpjs_tk),
		);


		$this->db_gaji->where('id_pegawai', $id_pegawai);
	  $this->db_gaji->update('mst_pegawai', $data);

		$cekData = $this->Pegawai_model->cekDataDetailPegawai($nip);
// echo $cekData;
// exit;

		if($cekData==1){
			$data_detail  = array(
				'rumpun_kerja' => $this->input->post('rumpun_kerja'),
				'id_puskesmas' =>  $this->input->post('id_puskesmas'),
				'id_bagian' =>  $this->input->post('id_bagian'),
				'no_ktp' =>  $this->input->post('ktp'),
				'status_pernikahan' =>  $this->input->post('status_pernikahan'),
				'kota_lahir' =>   $this->input->post('kota_lahir'),
				'tgl_lahir' =>  format_db($tgl_lahir),
				'no_hp' =>  $this->input->post('hp'),
				'alamat' =>  $alamat,
			 );


			 	$this->db_gaji->where('nip', $nip);
				$this->db_gaji->update('mst_pegawai_detail', $data_detail);

		}else{
			$data_detail  = array(
				'id_pegawai' => $id_pegawai,
				'nip' => $nip,
				'password' => md5(123456),
				'rumpun_kerja' => $this->input->post('rumpun_kerja'),
				'id_puskesmas' =>  $this->input->post('id_puskesmas'),
				'id_bagian' =>  $this->input->post('id_bagian'),
				'no_ktp' =>  $this->input->post('ktp'),
				'status_pernikahan' =>  $this->input->post('status_pernikahan'),
				'kota_lahir' =>   $this->input->post('kota_lahir'),
				'tgl_lahir' =>  format_db($tgl_lahir),
				'no_hp' =>  $this->input->post('hp'),
				'alamat' =>  $alamat,
			 );

			 $this->db_gaji->insert('mst_pegawai_detail', $data_detail);
		}




   		$nama = $this->input->post('nama_pegawai');

		$this->session->set_flashdata('msg_update', 'Data Berhasil diupdate');

		redirect(DATA_PEGAWAI.'edit_pegawai/'. $id_pegawai.'/'.url_title($nama));
	}

	function cekDataGaji(){

		$getData = $this->Pegawai_model->cekDataPegawaiGaji();


		$data['data_gaji'] = $getData ;

		$this->load->view('admin/data_pegawai/view_cek_gaji', $data);


	}
	
	function updateDataBpjs(){
		$data_pegawai  = $this->Pegawai_model->getDataPegawaiGaji();

		for ($i = 0; $i < count($data_pegawai); $i++) {
			$id_pegawai   = $data_pegawai[$i]->id_pegawai;
			$nama         = $data_pegawai[$i]->nama;
			$gaji_pokok         = $data_pegawai[$i]->gaji_pokok;
			$jabatan         = $data_pegawai[$i]->jabatan;
			$bpjs         = $data_pegawai[$i]->bpjs;
			$pengkalian         = $data_pegawai[$i]->pengkalian;

			if($jabatan== 2){
				$pengkalian = 1.6;

				echo $nama.'<br>';
				$new_val_bpjs_kes = $gaji_pokok*0.01;
					$newUpdate = array(
						'pengkalian' => $pengkalian,
						'gaji_pokok' => $gaji_pokok,
						'bpjs' => $new_val_bpjs_kes
					);

					$this->db_gaji->where('id_pegawai', $id_pegawai);
					$this->db_gaji->update('mst_pegawai', $newUpdate);
			}

			

			#print_array($newUpdate);
			
		}

		echo 'Data updated';
	
	}


	function rekapPajak(){
		$data['data_pegawai']= $this->Pegawai_model->getDataPegawaiGaji(0);
		$this->load->view('admin/data_pegawai/rekap_pajak', $data);
	}
	function kinerjaPegawai(){
		$data['data_pegawai']= $this->Pegawai_model->getDataPegawaiGaji(2);
		$this->load->view('admin/data_pegawai/kinerja_pegawai', $data);
	}
}
