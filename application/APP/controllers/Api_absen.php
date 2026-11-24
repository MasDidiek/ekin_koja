<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Api_absen extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Ekin_model');
		$this->load->model('master_model');
		$this->load->model('Absensi_model');

		//$this->Ekin_model->cekSessionLogin();
	}
	function upload_absensi_harian()
	{
		// untuk pertranasksi absen
		$content = file_get_contents("php://input");
		//Make sure that it is a POST request.
		if (strcasecmp($_SERVER['REQUEST_METHOD'], 'POST') != 0) {
			throw new Exception('Request method must be POST!');
		}

		//Make sure that the content type of the POST request has been set to application/json
		$contentType = isset($_SERVER["CONTENT_TYPE"]) ? trim($_SERVER["CONTENT_TYPE"]) : '';
		if (strcasecmp($contentType, 'application/json') != 0) {
			throw new Exception('Content type must be: application/json');
		}

		//Attempt to decode the incoming RAW post data from JSON.
		$decoded = json_decode($content, true);



		//print_array( $decoded);
		//If json_decode failed, the JSON is invalid.
		if (!is_array($decoded)) {
			throw new Exception('Received content contained invalid JSON!');
		}

		$PIN          = $decoded['pin'];
		$dataAbsen    = $decoded['data_absen'];

		//print_array($dataAbsen);

		$sql = "SELECT * FROM mst_pegawai WHERE nip like '%$PIN'";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		$id_pegawai = $row[0]->id_pegawai;
		$nama = $row[0]->nama;


		for ($i = 0; $i < count($dataAbsen); $i++) {


			$tanggal = $dataAbsen[$i]['tanggal'];

			$dataInsert = array(
				'id_pegawai' => $id_pegawai,
				'tanggal' => $tanggal,
				'jns_absen' => $dataAbsen[$i]['jns_absen'],
				'keterangan' => $dataAbsen[$i]['keterangan']

			);


			$this->deleteAbsensiHarian($id_pegawai, $tanggal);
			$this->db->insert('absensi_tidak_hadir', $dataInsert);
		}
	}

	function deleteAbsensiHarian($id_pegawai, $tanggal)
	{

		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('tanggal', $tanggal);
		$this->db->delete('absensi_tidak_hadir');

		return true;
	}

	function getDataPost()
	{
		$content = file_get_contents("php://input");

		//Make sure that it is a POST request.
		if (strcasecmp($_SERVER['REQUEST_METHOD'], 'POST') != 0) {
			throw new Exception('Request method must be POST!');
		}

		//Make sure that the content type of the POST request has been set to application/json
		$contentType = isset($_SERVER["CONTENT_TYPE"]) ? trim($_SERVER["CONTENT_TYPE"]) : '';
		if (strcasecmp($contentType, 'application/json') != 0) {
			throw new Exception('Content type must be: application/json');
		}

		//Attempt to decode the incoming RAW post data from JSON.
		$decoded = json_decode($content, true);


		//print_array( $decoded);
		//If json_decode failed, the JSON is invalid.
		if (!is_array($decoded)) {
			throw new Exception('Received content contained invalid JSON!');
		}



		$id_puskesmas = $decoded['id_puskesmas'];
		$tgl_absen = $decoded['tgl_absen'];
		$PIN          = $decoded['PIN'];
		$dataAbsen    = $decoded['data'];

		$id_pegawai = $this->getIDPegawai($PIN);

		$getDataAbsen = $this->getAbsensiHarian($tgl_absen, $id_pegawai);


		if (!empty($getDataAbsen)) {
			$id_absen  = $getDataAbsen[0]->id;
			$jam_kerja = $getDataAbsen[0]->jam_kerja;

			$date_now = date('Y-m-d H:i:s');
			for ($a = 0; $a < count($dataAbsen); $a++) {
				$kode_pegawai = $dataAbsen[$a]['kode_pegawai'];
				$tgl_jam      = $dataAbsen[$a]['tgl_jam'];
				$status       = $dataAbsen[$a]['status'];

				$explo        = explode(" ", $tgl_jam);
				$tanggal      = $explo[0];
				$jam_absen    = $explo[1];


				if ($status == 0) {
					$arraySave = array(
						'absen_masuk'  => $jam_absen,
						'id_puskesmas_upload' => $id_puskesmas,
						'date_upload' => $date_now

					);
				} else {
					$arraySave = array(
						'absen_keluar'  => $jam_absen,
						'id_puskesmas_upload' => $id_puskesmas,
						'date_upload' => $date_now

					);
				}


				$this->db->where('id', $id_absen);
				$this->db->update('absensi_harian', $arraySave);
			}
		}


		return true;
	}



	function getDataCuti()
	{
		$sql = "SELECT a.id as id_cuti, a.tgl as tgl_pengajuan, a.id_pegawai, a.jns_cuti, a.alasan_cuti, a.tgl_dari, a.tgl_sampai, a.alamat_cuti, b.nama, b.nip, d.nama as jabatan, e.nama as puskesmas, c.nama as nama_pengganti
               FROM `ts_cuti` a
               LEFT JOIN mst_pegawai b ON a.id_pegawai = b.id_pegawai
               LEFT JOIN mst_pegawai c ON a.id_pengganti = c.id_pegawai
               LEFT JOIN mst_jabatan d ON b.jabatan = d.id
               LEFT JOIN mst_puskesmas e ON b.id_puskesmas = e.id_puskesmas
               WHERE tgl_dari >= '2021-08-01' AND a.status = 0 ORDER BY a.`tgl_dari` ASC";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		$dataGet = array(
			'status' => 200,
			'data' => $row
		);


		echo json_encode($dataGet);
	}

	function receiveDataAbsen()
	{

		$content = file_get_contents("php://input");
		//Make sure that it is a POST request.
		if (strcasecmp($_SERVER['REQUEST_METHOD'], 'POST') != 0) {
			throw new Exception('Request method must be POST!');
		}
		//Make sure that the content type of the POST request has been set to application/json
		$contentType = isset($_SERVER["CONTENT_TYPE"]) ? trim($_SERVER["CONTENT_TYPE"]) : '';
		if (strcasecmp($contentType, 'application/json') != 0) {
			throw new Exception('Content type must be: application/json');
		}
		//Attempt to decode the incoming RAW post data from JSON.
		$decoded = json_decode($content, true);
		//print_array( $decoded);
		//If json_decode failed, the JSON is invalid.
		if (!is_array($decoded)) {
			throw new Exception('Received content contained invalid JSON!');
		}

		$periode = $decoded[0]['periode'];
		$nip = $decoded[0]['nip'];

		$xplode = explode("-", $periode);
		$bulan = $xplode[1];
		$tahun = $xplode[0];


		$id_pegawai  = $this->getIDPegawai($nip);
		$date_update = date('Y-m-d H:i:s');

		$cekRekap = $this->Absensi_model->cekRekapAbsen($id_pegawai, $bulan, $tahun);


		//print_array($cekRekap);

		$dataInsert = array(
			'id_pegawai' => $id_pegawai,
			'terlambat' => $decoded[0]['telat'],
			'sakit' => $decoded[0]['sakit'],
			'izin' => $decoded[0]['izin'],
			'cuti' => $decoded[0]['cuti'],
			'alpa' => $decoded[0]['alpha'],
			'dl' => 0,
			'positif_covid' => $decoded[0]['isoman'],
			'pc' => $decoded[0]['pulang_awal'],
			'bulan' => $bulan,
			'tahun' => $tahun,
			'date_update' => $date_update
		);


		if (empty($cekRekap)) {
			$this->db->insert('ts_rekap_absensi', $dataInsert);
			$info = 'data_inserted';
		} else {
			$id = $cekRekap[0]->id;
			$this->db->where('id', $id);
			$this->db->update('ts_rekap_absensi', $dataInsert);
			$info = 'data_updated';
		}

		$return = array(
			'status' => 200,
			'msg' => $info
		);

		echo json_encode($return);
	}








	function getDataPostPerbulan()
	{
		$content = file_get_contents("php://input");
		//Make sure that it is a POST request.
		if (strcasecmp($_SERVER['REQUEST_METHOD'], 'POST') != 0) {
			throw new Exception('Request method must be POST!');
		}
		//Make sure that the content type of the POST request has been set to application/json
		$contentType = isset($_SERVER["CONTENT_TYPE"]) ? trim($_SERVER["CONTENT_TYPE"]) : '';
		if (strcasecmp($contentType, 'application/json') != 0) {
			throw new Exception('Content type must be: application/json');
		}
		//Attempt to decode the incoming RAW post data from JSON.
		$decoded = json_decode($content, true);
		//print_array( $decoded);
		//If json_decode failed, the JSON is invalid.
		if (!is_array($decoded)) {
			throw new Exception('Received content contained invalid JSON!');
		}
		$id_puskesmas = $decoded['id_puskesmas'];
		$dataAbsen    = $decoded['data'];
		$date_now     = date('Y-m-d H:i:s');

		for ($a = 0; $a < count($dataAbsen); $a++) {
			$kode_pegawai = $dataAbsen[$a]['kode_pegawai'];
			$tgl_jam      = $dataAbsen[$a]['tgl_jam'];
			$status       = $dataAbsen[$a]['status'];
			$explo        = explode(" ", $tgl_jam);
			$tanggal      = $explo[0];
			$jam_absen    = $explo[1];
			$id = $this->cekTableUploadAbsensi($kode_pegawai, $tanggal);

			$getShift    = $this->cekDataPegawai($kode_pegawai);
			if ($getShift == 0) {
				//klo pegawai non shift
				$status = $this->cekJamAbsen($jam_absen);
			}


			if ($id == 0) {
				$this->insertAbsen($kode_pegawai, $tanggal, $jam_absen, $status);
			} else {
				$this->updateAbsen($id, $kode_pegawai, $tanggal, $jam_absen, $status);
			}
		}
		//print_array($dataAbsen);
		return true;
	}


	function cekDataPegawai($kode)
	{

		$sql = "SELECT shift FROM mst_pegawai WHERE nip LIKE '%$kode'";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		$shift = $row[0]->shift;

		return $shift;
	}

	function cekJamAbsen($jamAbsen)
	{
		$explode = explode(":", $jamAbsen);
		$jam = $explode[0];

		if ($jam < 12) {
			$status = 0;
		} else {
			$status = 1;
		}

		return $status;
	}



	function cekTableUploadAbsensi($pin, $tanggal)
	{

		$sql = "SELECT id FROM ts_upload_absensi WHERE pin = '$pin' AND tanggal = '$tanggal'";
		$qry = $this->db->query($sql);
		$row = $qry->result();


		if (!empty($row)) {
			$id = $row[0]->id;
		} else {
			$id = 0;
		}


		return $id;
	}



	function import_data()
	{

		$this->load->view('import_absen_text');
	}


	function do_import()
	{
		$data = $this->input->post('data');

		$skuList = explode(PHP_EOL, $data);

		for ($a = 0; $a < count($skuList); $a++) {

			$newData = $skuList[$a];

			$nip = substr($newData, 0, 5);
			$nip = rtrim($nip);
			$nipLg = strlen($nip);

			$tanggal   = substr($newData, 5, 10);
			$jam_absen = substr($newData, 16, 8);
			$status    = substr($newData, -2);

			if ($nipLg < 5 && $nip <> '') {

				$id = $this->cekTableUploadAbsensi($nip, $tanggal);
				if ($id == 0) {
					$this->insertAbsen($nip, $tanggal, $jam_absen, $status);
				} else {
					$this->updateAbsen($id, $nip, $tanggal, $jam_absen, $status);
				}
			}

			echo 'sukses';
			//echo 'Data : '.$newData.'<br>';
		}

		exit;
	}


	function insertAbsen($pin, $tanggal, $jam_absen, $status)
	{

		if ($status == 1) {
			//absen pulang
			$array = array(
				'pin' => $pin,
				'tanggal' => $tanggal,
				'jam_absen_masuk' => '00:00:00',
				'jam_absen_keluar' => $jam_absen
			);
		} else {
			$array = array(
				'pin' => $pin,
				'tanggal' => $tanggal,
				'jam_absen_masuk' => $jam_absen,
				'jam_absen_keluar' => '00:00:00'
			);
		}

		$this->db->insert('ts_upload_absensi', $array);

		return true;
	}

	public function updateAbsen($id, $pin, $tanggal, $jam_absen, $status)
	{
		if ($status == 1) {
			//absen pulang
			$array = array(
				'pin' => $pin,
				'tanggal' => $tanggal,
				'jam_absen_keluar' => $jam_absen
			);
		} else {
			$array = array(
				'pin' => $pin,
				'tanggal' => $tanggal,
				'jam_absen_masuk' => $jam_absen,
			);
		}

		$this->db->where('id', $id);
		$this->db->update('ts_upload_absensi', $array);

		return true;
	}

	function getIDPegawai($pin)
	{

		$sql = "SELECT id_pegawai FROM mst_pegawai WHERE nip like '%$pin'";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		$id_pegawai = $row[0]->id_pegawai;

		return $id_pegawai;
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
	function getDataRekapBulanan($nip = '')
	{
		$nip = trim($nip);
		$this->db->select('id_pegawai');
		$query = $this->db->get_where('mst_pegawai', array('nip' => $nip));
		$row  = $query->result();

		$id_pegawai = $row[0]->id_pegawai;


		$this->db->order_by('bulan', 'asc');
		$qry = $this->db->get_where('ts_rekap_absensi', array('id_pegawai' => $id_pegawai, 'tahun' => '2021', 'bulan <' => 8));
		$row  = $qry->result();

		$dataGet = array(
			'status' => 200,
			'data' => $row
		);


		echo json_encode($dataGet);
	}
}
