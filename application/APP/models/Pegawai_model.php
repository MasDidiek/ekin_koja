<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Pegawai_model extends CI_Model
{
	function __construct()
	{
		parent::__construct();
		$this->db_gaji = $this->load->database('db_penggajian', TRUE);
	}


	function getListJabatan(){
		$qry = $this->db_gaji->get('mst_jabatan');
		$row = $qry->result();

		return $row;
	}

	function getListPendidikan(){
		$qry = $this->db_gaji->get('mst_pendidikan');
		$row = $qry->result();

		return $row;
	}

	
	function cekDataPegawaiGaji(){
		$sql ="SELECT * FROM mst_pegawai WHERE  tahun_anggaran = '2023'";
		$qry = $this->db_gaji->query($sql );
		$row = $qry->result();
		return $row;
	}

	function getListLaporanPegawai()
	{

		$sql = "SELECT a.id_pegawai, a.nip, a.status_kerja, tgl_masuk, a.nama, a.npwp, a.no_rekening, a.status_kerja, pph21, bpjs, bpjs_tk, gaji_pokok, pengali, a.jabatan AS id_jabatan, b.nama AS jabatan, a.tgl_masuk
		FROM mst_pegawai a
		LEFT JOIN mst_jabatan b ON a.jabatan=b.id
		WHERE status_pegawai = 2 AND status_kerja != 2 ORDER BY  id_jabatan ASC, tgl_masuk ASC";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}


	function updateProfilePictureName($nip, $ImageName_db){
		$this->db_gaji->where('nip', $nip);
		$this->db_gaji->set('photo', $ImageName_db);
		$this->db_gaji->update('mst_pegawai_detail');

		return true;
	}

	// public function getListPegawai($id_puskesmas, $rumpun_kerja)
	// {
	// 	$ta = '2023';
	// 	$this->db_gaji->order_by('nama', 'ASC');
	// 	$this->db_gaji->select('a.id_pegawai as id_pegawai_gaji, b.*, a.id_puskesmas, a.id_bagian, a.rumpun_kerja');
	// 	$this->db_gaji->join('mst_pegawai b', 'a.nip = b.nip', 'left');
	// 	$qry = $this->db_gaji->get_where('mst_pegawai_detail a', array('id_puskesmas'=> $id_puskesmas,'rumpun_kerja'=> $rumpun_kerja, 'tahun_anggaran'=> $ta, 'status_kerja <>' => 2));
	// 	$row = $qry->result();
	// 	return $row;
	// }
	public function getListPegawai($id_validator)
	{
		$ta = '2023';
		$this->db_gaji->order_by('nama', 'ASC');
		$this->db_gaji->select('a.id_pegawai as id_pegawai_gaji, b.*, a.id_puskesmas, a.id_bagian, a.rumpun_kerja');
		$this->db_gaji->join('mst_pegawai b', 'a.nip = b.nip', 'left');
		$qry = $this->db_gaji->get_where('mst_pegawai_detail a', array('id_validator'=> $id_validator, 'tahun_anggaran'=> $ta, 'status_kerja <>' => 2));
		$row = $qry->result();
		return $row;
	}

	function doLoginValidator($nip, $password){

		$qry = $this->db->get_where('mst_validator', array('nip' => $nip, 'password' => $password));
		$row = $qry->result();

	

		if (!empty($row)) {
			$usergroup = $row[0]->usergroup;
			$newdata = array(
				'nip'   => $row[0]->nip,
				'nama'   => $row[0]->nama,
				'usergroup'  => $row[0]->usergroup,
				'id_puskesmas'  => $row[0]->id_puskesmas,
				'jabatan'  => $row[0]->jabatan,
				'id_validator'  => $row[0]->id_validator,
				'update_absen'  => true,
				'logged_in'  => TRUE,
				'periode_bulan'  => date('m'),
				'periode_tahun'  => date('Y'),

			);

			$this->session->set_userdata($newdata);
			return true;
		}else{
			return false;
		}
	}


	//untuk databasen ekinerja
	function insertPegawaiEkin(){
		$tgl_masuk 	    = $this->input->post('tgl_masuk');
		$data = array(
			'nama' => $this->session->userdata('nama'),
			'nip' => $this->input->post('nip'),
			'rumpun' => 1,
			'jabatan' => $this->input->post('id_jabatan'),
			'tgl_masuk' => format_db($tgl_masuk),
			'status' => 1,
			'pendidikan' =>  $this->input->post('id_pendidikan'),

		);

		$this->db->insert('mst_pegawai', $data);
		return true;


	}

	function getlastIDPegawaiEkin(){
		$this->db->order_by('id_pegawai', 'DESC');
		$this->db->select('id_pegawai');
		$qry = $this->db->get('mst_pegawai', 1, 0);
		$row = $qry->result();

		$id_pegawai = $row[0]->id_pegawai;
		return $id_pegawai;
	}


	//untuk database penggajian
	function insertDataPegawai(){

	
		$tgl_masuk 	    = $this->input->post('tgl_masuk');
		$tmt 		    = $this->input->post('tgl_masuk');
		$tgl_lahir 		= $this->input->post('tgl_lahir');
		

		$data = array(
			'nama' => $this->session->userdata('nama'),
			'NIP' => $this->input->post('nip'),
			'jns_kel' =>  $this->input->post('jns_kel'),
			'nik' =>  $this->input->post('ktp'),
			'jabatan' => $this->input->post('id_jabatan'),
			'tgl_masuk' => format_db($tgl_masuk),
			'tmt' => format_db($tmt),
			'keterangan' => '',
			'status' => 4,
			'status_pajak' => 'TK',
			'ptkp' => 0,
			'janda_duda' =>0,
			'pendidikan' =>  $this->input->post('id_pendidikan'),
			'jurusan' =>  $this->input->post('jurusan'),
			'nama_sekolah' =>  $this->input->post('nama_sekolah'),
			'gaji_pokok' => 0,
			'npwp' => $this->input->post('npwp'),
			'no_rekening' =>  $this->input->post('no_rek'),
			'pengkalian' => 0,
			'status_kerja' => 1,
			'id_pegawai_ekin' => $this->getlastIDPegawaiEkin(),
			'id_validator' => 1,
			'pph21' => 0,
			'bpjs' => 0,
			'bpjs_benerin' => 0,
			'masa_kerja' => 1,
			'tahun_anggaran' => 2023

		);

		#print_array($data );
		#exit;

		$this->db_gaji->insert('mst_pegawai', $data);
		return true;

	}





	function insertDataDetail(){

		$tgl_lahir 		= $this->input->post('tgl_lahir');
		$password =  $this->session->userdata('password');

		$data = array(
			'id_pegawai' => $this->getlastIDPegawai(),
			'nip' => $this->input->post('nip'),
			'rumpun_kerja' =>  'ukp',
			'id_puskesmas' =>  $this->input->post('id_puskesmas'),
			'id_bagian' => 1,
			'no_ktp' => $this->input->post('ktp'),
			'status_pernikahan' =>  $this->input->post('status_kawin'),
			'kota_lahir' => $this->input->post('kota_lahir'),
			'tgl_lahir' => format_db($tgl_lahir),
			'alamat' =>  $this->input->post('alamat'),
			'password' => md5($password),
			'photo' => 'dummy.png',
			'no_hp' =>  $this->input->post('no_hp'),
			'email' =>  $this->session->userdata('email')

		);

		$this->db_gaji->insert('mst_pegawai_detail', $data);
		return true;
	}

	function getlastIDPegawai(){
		$this->db_gaji->order_by('id_pegawai', 'DESC');
		$this->db_gaji->select('id_pegawai');
		$qry = $this->db_gaji->get('mst_pegawai', 1, 0);
		$row = $qry->result();

		$id_pegawai = $row[0]->id_pegawai;
		return $id_pegawai;
	}

	// function updateDataBpjsPegawai($id_pegawai, $bpjs, $bpjs_tk){
	// 	$data = array(
	// 		'bpjs' => $bpjs,
	// 		'bpjs_tk' => $bpjs_tk
	// 	);

	// 	$this->db_gaji->where('id_pegawai', $id_pegawai);
	// 	$this->db_gaji->update('mst_pegawai', $data);

	// 	return true;

	// }

	function updateDataBpjsPegawai($nip, $bpjs_tk){
	
		$this->db_gaji->where('NIP', $nip);
		$this->db_gaji->set('bpjs_tk', $bpjs_tk);
		$update = $this->db_gaji->update('mst_pegawai');

		return $update;

	}




	function updateMyProfile($nip){
		$rumpun_kerja = $this->input->post('rumpun_kerja');
		$id_puskesmas = $this->input->post('id_puskesmas');
		$tgl_lahir 	  = $this->input->post('tgl_lahir');
		$id_validator 	  = $this->input->post('id_pj');

		
		$data = array(
			'nama' => $this->input->post('nama'),	
			'jabatan' => $this->input->post('id_jabatan'),
			'id_validator' => $id_validator,
			'jurusan' =>  $this->input->post('jurusan'),
			'nama_sekolah' =>  $this->input->post('nama_sekolah'),
			'no_rekening' =>  $this->input->post('no_rekening'),
			'npwp' => $this->input->post('npwp'),
		);


		$this->db_gaji->where('NIP', $nip);
		$this->db_gaji->update('mst_pegawai', $data);

				
		$data2 = array(
			'no_ktp' =>  $this->input->post('no_ktp'),
			'id_puskesmas' => $id_puskesmas,
			'no_hp' =>  $this->input->post('no_hp'),
			'email' =>  $this->input->post('email'),
			'alamat' =>  $this->input->post('alamat_ktp'),
			'alamat_domisili' =>  $this->input->post('alamat_domisili'),
			'kota_lahir' =>  $this->input->post('kota_lahir'),
			'tgl_lahir' =>  format_db($tgl_lahir),
			'shift' =>  $this->input->post('jam_kerja'),
			'rumpun_kerja' => $rumpun_kerja,

			
		);

		$this->db_gaji->where('nip', $nip);
		$this->db_gaji->update('mst_pegawai_detail', $data2);

		return true;
	}


	function getShiftKerjaPegawai($nip) {	
		$this->db_gaji->where('nip', $nip);
		$this->db_gaji->select('shift');
		$qry = $this->db_gaji->get('mst_pegawai_detail');
		$row = 	$qry->result();
		$shift = $row[0]->shift;
		return $shift;


	}
	function updateDataPegawai($id_pegawai){
		
		$rumpun_kerja = $this->input->post('rumpun_kerja');
		$id_puskesmas = $this->input->post('id_puskesmas');
		$id_validator = $this->getIDValidatorByPuskesmas($id_puskesmas, $rumpun_kerja);


		$tgl_masuk 	    = $this->input->post('tgl_masuk');
		$tmt 		    = $this->input->post('tmt');
		$tgl_lahir 		= $this->input->post('tgl_lahir');
		$nip 			= $this->input->post('nip');
		

		$data = array(
			'nama' => $this->input->post('nama'),
			'NIP' => $this->input->post('nip'),
			'jns_kel' =>  $this->input->post('jns_kel'),
			'pendidikan' =>  $this->input->post('id_pendidikan'),
			'npwp' => $this->input->post('npwp'),
			'jabatan' => $this->input->post('id_jabatan'),
			'jabfung' => $this->input->post('jabfung'),
			'tgl_masuk' => format_db($tgl_masuk),
			'tmt' => format_db($tmt),
			'id_validator' => $id_validator,
			'keterangan' => $this->input->post('ket_tmt'),
			'jurusan' =>  $this->input->post('jurusan'),
			'nama_sekolah' =>  $this->input->post('nama_sekolah'),
			'no_rekening' =>  $this->input->post('no_rekening')
		);

		$this->db_gaji->where('id_pegawai', $id_pegawai);
		$this->db_gaji->update('mst_pegawai', $data);

		

				
		$data2 = array(
			'no_ktp' =>  $this->input->post('ktp'),
			'id_puskesmas' => $id_puskesmas,
			'status_pernikahan' =>  $this->input->post('status_kawin'),
			'no_hp' =>  $this->input->post('no_hp'),
			'email' =>  $this->input->post('email'),
			'alamat' =>  $this->input->post('alamat'),
			'kota_lahir' =>  $this->input->post('kota_lahir'),
			'tgl_lahir' =>  format_db($tgl_lahir),
			'shift' =>  $this->input->post('jam_kerja'),
			'rumpun_kerja' => $rumpun_kerja,
			'id_bagian' => $this->input->post('id_bagian')
			
			
		);

		$this->db_gaji->where('nip', $nip);
		$this->db_gaji->update('mst_pegawai_detail', $data2);
		
		return true;

	}

	function update_staus_kerja($id_pegawai, $status){
		$this->db_gaji->where('id_pegawai', $id_pegawai);
		$this->db_gaji->set('status_kerja', $status);
		$this->db_gaji->update('mst_pegawai');
		return true;

	}

	function getIDValidatorByPuskesmas($id_puskesmas, $rumpun_kerja){
		if($id_puskesmas==1){
			//pegawai PKC, ada 3 bagian, ukp, ukm, ukp
			if($rumpun_kerja=='ukp'){
				$jabatan = 'kasatpel_ukp';
			}else if($rumpun_kerja=='ukm'){
				$jabatan = 'kasatpel_ukm';
			}else{
				$jabatan = 'ktu';
			}

			$query = $this->db->get_where('mst_validator', array('id_puskesmas' => $id_puskesmas, 'jabatan' => $jabatan));
		}else{
			$query = $this->db->get_where('mst_validator', array('id_puskesmas' => $id_puskesmas));
		}
		
		$row = $query->result();
		$id_validator = $row[0]->id_validator;

		return $id_validator;
	}

	function doLoginPegawai($nip, $password){

		$this->db_gaji->select('id_pegawai, photo');
		$qry = $this->db_gaji->get_where('mst_pegawai_detail', array('nip'=> $nip, 'password' => $password));
		$row2 = $qry->result();

		#print_array($row2);

		if (!empty($row2)) {

			$ta = date('Y');
			$qry = $this->db_gaji->get_where('mst_pegawai', array('nip' => $nip, 'tahun_anggaran'=> $ta));
		    $row = $qry->result();

			#print_array($row);
			$newdata = array(
				'nip'   => $nip,
				'nama'   => $row[0]->nama,
				'usergroup'  => 7,
				'photo_profile' => $row2[0]->photo,
				'id_user'  => $row[0]->id_pegawai, //ekin
				'id_pegawai_ekin'  => $row[0]->id_pegawai_ekin,
				'update_absen'  => true,
				'logged_in'  => TRUE,
				'periode_bulan'  => date('m'),
				'periode_tahun'  => date('Y'),

			);

			 $this->session->set_userdata($newdata);
#exit;
			
			return true;
		}else{
			return false;
		}

	}




	public function cekDataDetailPegawai($nip='')
	{
	    $this->db_gaji->select('id_pegawai');
		$qry = $this->db_gaji->get_where('mst_pegawai_detail', array('nip'=> $nip));
		$row = $qry->num_rows();

		return $row;
	}

	public function getPegawaiUnPJ()
	{

		 $qry = $this->db_gaji->get_where('mst_pegawai', array('id_validator'=> 0));
		 $row = $qry->result();
		 return $row;
	}

	public function getDataPenggajianPegawai($nip, $ta)
	{

		$qry = $this->db_gaji->get_where('mst_pegawai', array('nip'=> $nip,'tahun_anggaran'=> $ta));
		
		
		 $row = $qry->result();
		 return $row;
	}

	function select_in($tbl, $select, $option){
		#$this->db->order_by('id_pegawai', 'DESC');
		$this->db_gaji->select($select);
		$qry = $this->db_gaji->get($tbl);
		$row = $qry->result();

		return $row;


	}
	public function getDataPegawaiGajiByValidator($id_validator)
	{
		
		 $this->db_gaji->select('a.*, b.nama as nama_jabatan');
		 $this->db_gaji->order_by('a.nama', 'ASC');
		 $this->db_gaji->join('mst_jabatan b', 'a.jabatan = b.id', 'left');
		 $qry = $this->db_gaji->get_where('mst_pegawai a', array('tahun_anggaran'=> 2023, 'status_kerja !='=> 2, 'id_validator'=>$id_validator));
		 $row = $qry->result();
		 return $row;
	}


	public function getDataPegawaiGaji( $filter_by = 2)
	{
		$ta = 2023;
		#$filter_by = $this->session->userdata('filter_by');
		$this->db_gaji->select('a.*, b.nama as nama_jabatan');
		 $this->db_gaji->order_by('a.nama', 'ASC');
		 $this->db_gaji->join('mst_jabatan b', 'a.jabatan = b.id', 'left');

		 if($filter_by==0){
			$qry = $this->db_gaji->get_where('mst_pegawai a', array('tahun_anggaran'=> $ta));
		}else{
			$qry = $this->db_gaji->get_where('mst_pegawai a', array('tahun_anggaran'=> $ta, 'status_kerja !=' => $filter_by));
		}
		# $qry = $this->db_gaji->get_where('mst_pegawai a', array('tahun_anggaran'=> 2023, 'status_kerja !='=>2));

		 $row = $qry->result();
		 return $row;
	}

	

	public function getEditPegawai($id_pegawai)
	{
		 $this->db_gaji->select('a.id_pegawai as id_pegawai_gaji, a.*, b.*');
		 $this->db_gaji->join('mst_pegawai_detail b', 'a.nip = b.nip', 'left');
		 $qry = $this->db_gaji->get_where('mst_pegawai a', array('a.id_pegawai'=> $id_pegawai));

		// $qry = $this->db_gaji->get_where('mst_pegawai', array('id_pegawai_ekin'=> $id_pegawai));
		 $row = $qry->result();

		 #print_array($row);
		 return $row;
	}








	function getDetailDataPegawai2($id_pegawai)
	{

		$sql = "SELECT a.id_pegawai, a.nama, a.npwp, a.no_rekening, b.nama AS jabatan, a.tgl_masuk, c.*
		FROM mst_pegawai a
		LEFT JOIN mst_jabatan b ON a.jabatan=b.id
		LEFT JOIN perhitungan_tkd c ON a.id_pegawai = c.id_pegawai
		WHERE a.id_pegawai = $id_pegawai";

		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}

	function getDataPegawai_detail()
	{


		$this->db->select('*');
		$this->db->from('mst_pegawai_detail');
		$this->db->limit(100, 0);
		$query = $this->db->get();
		$row = $query->result();

		return $row;
	}

	function cekPegawaiShift($id_pegawai)
	{
		$this->db->select('shift');
		$this->db->from('mst_pegawai');
		$this->db->where('id_pegawai', $id_pegawai);
		$query = $this->db->get();
		$row = $query->result();
		$shift = $row[0]->shift;
		return $shift;
	}


	function numPegawaiPerPuskesmas($id_puskesmas){
			$sql = "SELECT a.nama, a.nip,b.id_puskesmas 
			FROM mst_pegawai a
			LEFT JOIN mst_pegawai_detail b ON a.NIP = b.nip 
			WHERE status_kerja <> 2 AND tahun_anggaran = '2023' AND b.id_puskesmas = $id_puskesmas
			ORDER BY `b`.`id_puskesmas` DESC ";
			$qry = $this->db_gaji->query($sql);
			$row = $qry->result();
			return $row;
	}




	function getDetailDataPegawai($id_pegawai)
	{

		$sql = "SELECT a. id_pegawai AS id_pegawai_gaji, a.*,  a.jabatan AS id_jabatan, a.pendidikan AS id_pendidikan,  b.nama AS jabatan, c.pendidikan, d.nama AS puskesmas, e.masa_kerja,  a.masa_kerja_detail, f.*
		FROM mst_pegawai a
		LEFT JOIN mst_jabatan b ON a.jabatan=b.id
		LEFT JOIN mst_pendidikan c ON a.pendidikan=c.id
		LEFT JOIN mst_pegawai_detail f ON a.NIP= f.nip
		LEFT JOIN mst_puskesmas d ON f.id_puskesmas = d.id_puskesmas
		LEFT JOIN mst_masa_kerja e ON a.masa_kerja =e.id
		WHERE a.id_pegawai = '$id_pegawai'";

		// $this->db_gaji->where('a.id_pegawai', $id_pegawai);
		// $this->db_gaji->join('mst_pegawai_detail b', 'a.NIP = b.nip', 'left');
		// $qry = $this->db_gaji->get('mst_pegawai a');
		$qry = $this->db_gaji->query($sql);
		$row = $qry->result();
		return $row;
	}

	function getDataEditPegawai($id_pegawai, $select = '*')
	{


		$this->db->select($select);
		$qry = $this->db_gaji->get_where('mst_pegawai', array('id_pegawai'=> $id_pegawai));
		$row = $qry->result();
		return $row;

	}

	function getStatusKerjaPegawai($id_pegawai){

		$ta = date('Y');
		$this->db_gaji->select('status_kerja');
		$qry = $this->db_gaji->get_where('mst_pegawai', array('id_pegawai'=> $id_pegawai, 'tahun_anggaran'=> $ta));
		$row = $qry->result();

		
		$status = $row[0]->status_kerja;
		return $status;

	}

	function cekPassword($nip, $password)
	{
		$query    = $this->db_gaji->get_where('mst_pegawai_detail', array('nip' => $nip, 'password' => $password), 1, 0);
		$row      = $query->result();
		$num_rows = $query->num_rows();

		if ($num_rows == 0) {
			return false;
		} else {
			return true;
		}
	}



	function updateImageName($nip, $imageName){

		$sql = "UPDATE mst_pegawai_detail SET photo = '$imageName' WHERE nip = '$nip'";	
		$qry = $this->db_gaji->query($sql);

		return true;
	}


	function getAnggotaKeluarga($id_pegawai, $status_anggota)
	{
		$query = $this->db->get_where('anggota_keluarga', array('id_pegawai' => $id_pegawai, 'status_anggota' => $status_anggota));
		$row = $query->result();

		return $row;
	}


	public function getPendidikanPegawai($id_pegawai, $jenjang)
	{
		$query = $this->db->get_where('pendidikan', array('id_pegawai' => $id_pegawai, 'jenjang' => $jenjang));
		$row = $query->result();


		if (!empty($row)) {
			$id = $row[0]->id;
			$tahun_mulai = $row[0]->tahun_mulai;
			$tahun_akhir = $row[0]->tahun_akhir;
			$institusi = $row[0]->institusi;
			$nilai_akhir = $row[0]->nilai_akhir;
			$ijazah = $row[0]->ijazah;
		} else {
			$id = 0;
			$tahun_mulai = '';
			$tahun_akhir = '';
			$institusi = '';
			$ijazah = '';
			$nilai_akhir = '';
		}

		$newData = array(
			'id' => $id,
			'tahun_mulai' => $tahun_mulai,
			'tahun_akhir' => $tahun_akhir,
			'institusi' => $institusi,
			'nilai_akhir' => $nilai_akhir,
			'ijazah' => $ijazah
		);

		return $newData;
	}


	function getDataPegawaiByNip($nip)
	{

		$this->db_gaji->order_by('tahun_anggaran', 'DESC');
		$this->db_gaji->where('NIP', $nip);
		$query = $this->db_gaji->get('mst_pegawai');
		$row = $query->result();
		return $row;
	}

	function getidPegawaiByNIP($nip)
	{

		// $this->db->select('id_pegawai');
		// $this->db->from('mst_pegawai');
		// $this->db->where('nip', $nip);
		// $query = $this->db->get();


		$ta = date('Y');
		$qry = $this->db_gaji->get_where('mst_pegawai', array('nip'=> $nip, 'tahun_anggaran'=> $ta));
		$row = $qry->result();

		return $row;
	}



	function getDataSelect($select = '*')
	{

		$this->db->select($select);
		$this->db->from('mst_pegawai');
		$this->db->where('status_pegawai', 2);
		$this->db->where('status_kerja !=', 2);
		$query = $this->db->get();
		$row = $query->result();

		return $row;
	}

	public function getDataPegawaiUpdate($bulan = 0)
	{

		$select = " id_pegawai, nip, nama, tgl_masuk, id_pegawai, pendidikan, gaji_pokok, pengali, bpjs, bpjs_tk ";

		if ($bulan == 0) {
			$where = "WHERE status_pegawai = 2 AND status_kerja <> 2";
		} else {
			$where = "WHERE status_pegawai = 2 AND status_kerja <> 2 AND month(tgl_masuk) = $bulan";
		}

		$sql = "SELECT $select FROM mst_pegawai  $where";
		$query = $this->db->query($sql);
		$row = $query->result();

		return $row;
	}

	public function getDetailValidator($id_validator)
	{
		$sql = "SELECT a.nama, a.nip, b.keterangan
		FROM mst_pegawai a LEFT JOIN validator b ON a.id_pegawai = b.id_pegawai
		WHERE a.id_pegawai = $id_validator";
		$query = $this->db->query($sql);
		$row = $query->result();

		return $row;
	}



	function getDataPegawaiByValidator($select = '*', $id_validator)
	{

		$this->db->select($select);
		$this->db->from('mst_pegawai');
		$this->db->where('status_pegawai', 2);
		$this->db->where('status_kerja !=', 2);
		$this->db->where('id_validator', $id_validator);
		//$this->db->limit(2);
		$query = $this->db->get();
		$row = $query->result();

		return $row;
	}

	function getPhotoPegawai($nip){

		
		$this->db_gaji->select('photo');
		$this->db_gaji->from('mst_pegawai_detail');
		$this->db_gaji->where('nip', $nip);
		$query = $this->db_gaji->get();
		$row = $query->result();

		if(!empty($row)){
			$photo = $row[0]->photo;
		}else{
			$photo = '';
		}


		return $photo;
	}


	function getPegawaiNonValidator()
	{

		$this->db->select('id_pegawai, nama, nip');
		$this->db->from('mst_pegawai');
		$this->db->where('status_pegawai', 2);
		$this->db->where('status_kerja !=', 2);
		$this->db->where('id_validator', 0);
		$query = $this->db->get();
		$row = $query->result();

		return $row;
	}


	function getMasaKerja($id_masa_kerja){


		$this->db_gaji->where('id', $id_masa_kerja);
		$query = $this->db_gaji->get('mst_masa_kerja');
		$row = $query->result();

		return $row;

	}

	function getIDPegawaiByNama($nama)
	{

		$this->db_gaji->select('id_pegawai, NIP');
		$this->db_gaji->from('mst_pegawai');
		$this->db_gaji->where('nama', $nama);
		$query = $this->db_gaji->get();
		$row = $query->result();

		return $row;
	}


	function getPegawaiPNS()
	{
		$this->db->select('id_pegawai, nama, nip');
		$this->db->from('mst_pegawai');
		$this->db->where('status_pegawai', 1);
		$query = $this->db->get();
		$row = $query->result();

		return $row;
	}



	function getGajiPokokPegawai($masa_kerja, $pendidikan)
	{
		$sql = "SELECT jumlah FROM mst_gaji WHERE id_masa_kerja = (SELECT id FROM `mst_masa_kerja` WHERE START = $masa_kerja) AND id_pendidikan = $pendidikan AND id_status = 4";
		$query = $this->db->query($sql);
		$row = $query->result();

		$jumlah = $row[0]->jumlah;

		return $jumlah;
	}


	function getListDataPegawai($limit = 100, $offset = 0)
	{
		$sql = "SELECT a.*, b.nama AS jabatan, c.pendidikan, d.nama AS puskesmas, e.masa_kerja,  a.masa_kerja_detail
		FROM mst_pegawai a
		LEFT JOIN mst_jabatan b ON a.jabatan=b.id
		LEFT JOIN mst_pendidikan c ON a.pendidikan=c.id
		LEFT JOIN mst_puskesmas d ON a.id_puskesmas =d.id_puskesmas
		LEFT JOIN mst_masa_kerja e ON a.masa_kerja =e.id
		WHERE nip <> '001' AND status_pegawai = 2
		GROUP BY a.nip
		order by a.jabatan ASC, tgl_masuk ASC  LIMIT $limit OFFSET $offset";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}


	public function getDataUraianTugasPegawai($nip, $kategori)
	{
		$query = $this->db->get_where('tbl_uraian_tugas', array('nip'=> $nip, 'kategori'=> $kategori ));
		$row = $query->result();

		return $row;
	}

	function getMstGaji($id_masa_kerja, $id_status, $id_pend)
	{

		$sql = "SELECT jumlah FROM mst_gaji WHERE id_masa_kerja = $id_masa_kerja AND id_status = $id_status AND id_pendidikan = $id_pend";
		$qry = $this->db_gaji->query($sql);
		$row = $qry->result();

		if (!empty($row)) {
			$jumlah = $row[0]->jumlah;
		} else {
			$jumlah = 0;
		}


		return $jumlah;
	}


	function getDataGaji($id_masa_kerja, $id_pendidikan){
		$this->db_gaji->select('jumlah');
		$qry = $this->db_gaji->get_where('mst_gaji', array('id_masa_kerja'=> $id_masa_kerja, 'id_pendidikan' => $id_pendidikan, 'id_status' => 4));
		$row = $qry->result();
		$jumlah = $row[0]->jumlah;
		return $jumlah;
	}
}
