<?php ob_start();
defined('BASEPATH') or exit('No direct script access allowed');
class Absensi_model extends CI_Model
{
	function __construct()
	{
		parent::__construct();
		//$this->db = $this->load->database('ekin', true);
	}


	function getDataAbsenDB($dateFrom, $dateTo, $pin)
	{

		// Load database
		$db2 = $this->load->database('database2', TRUE);


		$startDate = date('Y-m-d', strtotime($dateFrom));
		$endDate = date('Y-m-d', strtotime($dateTo));
		$date1 = $startDate . ' 00:01:01';
		$date2 = $endDate . ' 23:59:01';

		$sql = "SELECT * FROM absensi WHERE pin='$pin' AND tanggal > '$date1' AND tanggal < '$date2' order by tanggal ASC";
		$qry = $db2->query($sql);
		$row = $qry->result();
		return $row;
	}


	public function getAbsenMasuk($pin, $tgl)
	{
		$db2 = $this->load->database('database2', TRUE);

		$sql = "SELECT * FROM absensi WHERE pin='$pin' AND tanggal like '$tgl%' AND status = 0";
		$qry = $db2->query($sql);
		$row = $qry->result();

		if (!empty($row)) {
			$tanggal = $row[0]->tanggal;
			$explo = explode(" ", $tanggal);
			$jam = $explo[1];
		} else {
			$jam = '-';
		}

		return $jam;
	}


	public function getAbsenPulang($pin, $tgl)
	{
		$db2 = $this->load->database('database2', TRUE);

		$sql = "SELECT * FROM absensi WHERE pin='$pin' AND tanggal like '$tgl%' AND status = 1";
		$qry = $db2->query($sql);
		$row = $qry->result();
		if (!empty($row)) {
			$tanggal = $row[0]->tanggal;
			$explo = explode(" ", $tanggal);
			$jam = $explo[1];
		} else {
			$jam = '-';
		}

		return $jam;
	}

	public function getIzin($id_pegawai, $tgl)
	{
		$db2 = $this->load->database('database2', TRUE);
		$qry = $db2->get_where('absensi_izin', array('id_pegawai' => $id_pegawai, 'tanggal' => $tgl, 'jns_absen' => 4));
		$row = $qry->result();
		if (!empty($row)) {
			return array(true, $row[0]->keterangan, $row[0]->id);
		} else {
			return false;
		}
	}

	public function getSakit($id_pegawai, $tgl)
	{
		$db2 = $this->load->database('database2', TRUE);
		$qry = $db2->get_where('absensi_izin', array('id_pegawai' => $id_pegawai, 'tanggal' => $tgl, 'jns_absen' => 5));
		$row = $qry->result();
		if (!empty($row)) {
			return array(true, $row[0]->keterangan, $row[0]->id);
		} else {
			return false;
		}
	}

	public function getAbsenDLP($id_pegawai, $tgl)
	{
		$db2 = $this->load->database('database2', TRUE);
		$qry = $db2->get_where('absensi_dl', array('id_pegawai' => $id_pegawai, 'tanggal' => $tgl, 'jns_dl' => 3));
		$row = $qry->result();
		if (!empty($row)) {
			return array(true, $row[0]->keterangan, $row[0]->id);
		} else {
			return false;
		}
	}

	public function getAbsenDLakhir($id_pegawai, $tgl)
	{
		$db2 = $this->load->database('database2', TRUE);
		$qry = $db2->get_where('absensi_dl', array('id_pegawai' => $id_pegawai, 'tanggal' => $tgl, 'jns_dl' => 2));
		$row = $qry->result();
		if (!empty($row)) {
			return array(true, $row[0]->keterangan, $row[0]->id);
		} else {
			return false;
		}
	}

	public function getAbsenDLawal($id_pegawai, $tgl)
	{
		$db2 = $this->load->database('database2', TRUE);
		$qry = $db2->get_where('absensi_dl', array('id_pegawai' => $id_pegawai, 'tanggal' => $tgl, 'jns_dl' => 1));
		$row = $qry->result();
		if (!empty($row)) {
			return array(true, $row[0]->keterangan, $row[0]->id);
		} else {
			return false;
		}
	}

	function hariLibur($tgl)
	{
		$db2 = $this->load->database('database2', TRUE);
		$qry = $db2->get_where('hari_libur', array('tanggal' => $tgl));
		$row = $qry->result();

		if (!empty($row)) {
			$note = $row[0]->keterangan;
		} else {
			$note = '';
		}
		return $note;
	}

	public function getCuti($id_pegawai, $tgl)
	{
		$db2 = $this->load->database('database2', TRUE);
		$qry = $db2->get_where('absensi_cuti', array('id_pegawai' => $id_pegawai, 'tanggal' => $tgl));
		$row = $qry->result();
		if (!empty($row)) {
			return array(true, $row[0]->keterangan, $row[0]->id);
		} else {
			return false;
		}
	}

	function detailPegawaiAbsen($pin)
	{
		$db2 = $this->load->database('database2', TRUE);
		$qry = $db2->get_where('mst_pegawai', array('pin' => $pin));
		$row = $qry->result();
		return $row;
	}


	public function getShiftPegawai($id_pegawai, $tgl)
	{
		$db2 = $this->load->database('database2', TRUE);
		$qry = $db2->get_where('shift_kerja', array('id_pegawai' => $id_pegawai, 'tanggal' => $tgl));
		$row = $qry->result();
		if (!empty($row)) {
			$shift = $row[0]->shift;
			return $shift;
		} else {
			return '';
		}
	}



























	function getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, $jns_absen)
	{
		$this->db->select('id');
		$query = $this->db->get_where('absensi_harian', array('id_pegawai' => $id_pegawai, 'bulan' => $bulan, 'tahun' => $tahun, 'absen_masuk' => $jns_absen));
		$num = $query->num_rows();
		return $num;
	}

	function getDataAbsensiHarian($id_pegawai)
	{
		$this->db->select('id, absen_masuk');
		$query = $this->db->get_where('ts_absensi', array('id_pegawai' => $id_pegawai, 'bulan' => $bulan, 'tahun' => $tahun));
		$row = $query->result();
		return $row;
	}


	public function insertDataUpload($kd_pegawai, $jam_masuk, $jam_pulang, $tgl)
	{


		$arrayInsert = array(
			'pin' => $kd_pegawai,
			'tanggal' => $tgl,
			'jam_absen_masuk' => $jam_masuk,
			'jam_absen_keluar' => $jam_pulang,

		);
		//	print_array($arrayInsert);
		$this->db->insert('ts_upload_absensi', $arrayInsert);

		return true;
	}

	function hitung_pulang_cepat($id_pegawai, $bulan, $tahun)
	{
		$sql = "SELECT SUM(pulang_cepat) as pulang_cepat FROM `absensi_harian` WHERE `id_pegawai` = $id_pegawai AND `bulan` = $bulan AND `tahun` = $tahun ";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		$pc = $row[0]->pulang_cepat;
		return $pc;
	}

	function getDataAbsensiHarianByJenis($id_pegawai, $bulan, $tahun, $jns_absen)
	{
		$this->db->order_by('tgl', 'asc');
		$query = $this->db->get_where('absensi_harian', array('id_pegawai' => $id_pegawai, 'bulan' => $bulan, 'tahun' => $tahun, 'absen_masuk' => $jns_absen));
		$num = $query->result();
		return $num;
	}





	function getTotalTelat($id_pegawai, $bulan, $tahun)
	{
		$sql = "SELECT SUM(terlambat) as terlambat FROM `absensi_harian` WHERE `id_pegawai` = $id_pegawai AND `bulan` = $bulan AND `tahun` = $tahun ";
		$qry = $this->db->query($sql);
		$row = $qry->result();


		$pc = $row[0]->terlambat;
		return $pc;
	}





	function getNumAbsen($periode_bulan, $periode_tahun, $id_pegawai, $jns)
	{
		$sql = "SELECT id FROM ts_absen_dl WHERE id_pegawai = $id_pegawai AND month(tanggal) = '$periode_bulan' AND year(tanggal) = '$periode_tahun' AND jns_absensi = $jns GROUP  BY tanggal";
		$qry = $this->db->query($sql);
		$num = $qry->num_rows();
		return $num;
	}

	function getCheckAbsen($id_pegawai, $periode_bulan, $periode_tahun)
	{
		$bulan_tahun = $periode_bulan . '_' . $periode_tahun;

		$sql = "SELECT id FROM check_absen WHERE id_pegawai = $id_pegawai AND bulan_tahun =  '$bulan_tahun'";
		$qry = $this->db->query($sql);
		$num = $qry->num_rows();

		return $num;
	}



	function getTelatTerbanyak($bulan, $tahun)
	{

		$sql = "SELECT a.*, b.id AS id_jabatan
		FROM ts_temp_tkd a
		LEFT JOIN mst_jabatan b ON a.Jabatan = b.nama
		LEFT JOIN mst_pegawai c ON a.id_pegawai = c.id_pegawai
		WHERE bulan = '$bulan' AND tahun = '$tahun'  AND c.status_kerja  = 1
		GROUP BY a.nama
		ORDER BY telat DESC
		LIMIT 20 OFFSET 0";

		$query = $this->db->query($sql);
		$row = $query->result();
		return $row;
	}


	function getKinerjaTertinggi($bulan, $tahun)
	{

		$sql = "SELECT a.*, b.id AS id_jabatan
		FROM ts_temp_tkd a
		LEFT JOIN mst_jabatan b ON a.Jabatan = b.nama
		LEFT JOIN mst_pegawai c ON a.id_pegawai = c.id_pegawai
		WHERE bulan = '$bulan' AND tahun = '$tahun'  AND c.status_kerja  = 1
		GROUP BY a.nama
		ORDER BY total_kinerja DESC
		LIMIT 20 OFFSET 0";

		$query = $this->db->query($sql);
		$row = $query->result();
		return $row;
	}

	function getKinerjaBelumDicek($bulan, $tahun)
	{

		$sql = "SELECT a.*, b.id AS id_jabatan
		FROM ts_temp_tkd a
		LEFT JOIN mst_jabatan b ON a.Jabatan = b.nama
		LEFT JOIN mst_pegawai c ON a.id_pegawai = c.id_pegawai
		WHERE bulan = '$bulan' AND tahun = '$tahun'  AND c.status_kerja  = 1 AND kinerja = 0
		GROUP BY a.nama
		ORDER BY kinerja DESC
		LIMIT 20 OFFSET 0";

		$query = $this->db->query($sql);
		$row = $query->result();
		return $row;
	}


	function getLowestKinerja($bulan, $tahun)
	{

		$sql = "SELECT a.*, b.id AS id_jabatan
		FROM ts_temp_tkd a
		LEFT JOIN mst_jabatan b ON a.Jabatan = b.nama
		LEFT JOIN mst_pegawai c ON a.id_pegawai = c.id_pegawai
		WHERE bulan = '$bulan' AND tahun = '$tahun'  AND c.status_kerja  = 1  AND kinerja > 0
		GROUP BY a.nama
		ORDER BY kinerja ASC
		LIMIT 20 OFFSET 0";

		$query = $this->db->query($sql);
		$row = $query->result();
		return $row;
	}

	function getCheckAbsenAll($bulan, $tahun)
	{

		if (strlen($bulan) == 1) {

			$bulan_tahun_1 = $bulan . '_' . $tahun;
			$bulan_tahun_2 = '0' . $bulan . '_' . $tahun;
		} else {
			$bulan_tahun_1 = $bulan . '_' . $tahun;
			$bulan_tahun_2 = $bulan . '_' . $tahun;
		}

		$sql = "SELECT * FROM `check_absen` WHERE bulan_tahun = '$bulan_tahun_1' OR bulan_tahun = '$bulan_tahun_2' GROUP BY id_pegawai";

		$qry = $this->db->query($sql);
		$row = $qry->num_rows();
		return $row;
	}


	function getListPetugas24()
	{

		$sql = "SELECT a.*, b.nama AS jabatan, c.pendidikan, d.nama AS puskesmas, e.masa_kerja,  a.masa_kerja_detail
		FROM mst_pegawai a
		LEFT JOIN mst_jabatan b ON a.jabatan=b.id
		LEFT JOIN mst_pendidikan c ON a.pendidikan=c.id
		LEFT JOIN mst_puskesmas d ON a.id_puskesmas =d.id_puskesmas
		LEFT JOIN mst_masa_kerja e ON a.masa_kerja =e.id
		WHERE shift = 1
		GROUP BY a.nip
		order by a.nama ASC ";

		//echo $sql;
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}


	function insert_jadwal_shift($tanggal, $id_pegawai, $shift, $bulan_tahun)
	{
		$data = array(
			'tanggal' => $tanggal,
			'id_pegawai' => $id_pegawai,
			'shift' => $shift,
			'bulan_tahun' => $bulan_tahun
		);


		$this->db->insert('ts_shift_kerja', $data);

		return true;
	}

	function getDataRekapAbsensi($id_user, $bulan, $tahun)
	{
		if ($id_user == 0) //272 id pegawai (bu Nur)
		{
			$andWhere = '';
		} else {
			$andWhere = "AND id_validator = $id_user";
		}

		$sql = "SELECT a.nama, a.id_pegawai, a.nip, a.status_kerja , b.*
				FROM mst_pegawai a
				LEFT JOIN ts_rekap_absensi b ON a.id_pegawai = b.id_pegawai
				WHERE status_pegawai = 2 AND status_kerja != 2 AND b.bulan ='$bulan' AND b.tahun='$tahun'  $andWhere
				ORDER BY a.nama  ASC";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}

	function getRakapAbsensi($id_pegawai, $bulan, $tahun)
	{

		$qry = $this->db->get_where('ts_rekap_absensi', array('id_pegawai' => $id_pegawai, 'bulan' => $bulan,  'tahun' => $tahun));
		$row = $qry->result();

		return $row;
	}

	function cekRekapAbsen($id_pegawai, $bulan, $tahun)
	{
		$sql = "SELECT * FROM ts_rekap_absensi WHERE id_pegawai = $id_pegawai AND bulan = '$bulan' AND tahun = '$tahun'";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}

	function updateRekapanAbsensi($datapegawai, $bulan, $tahun)
	{


		for ($a = 0; $a < count($datapegawai); $a++) {
			$nip        = $datapegawai[$a]->nip;
			$id_pegawai        = $datapegawai[$a]->id_pegawai;

			$kd_pegawai = substr($nip, -4);

			$checkRekap = $this->Ekin_model->cekRekapAbsen($id_pegawai, $bulan, $tahun);

			//print_array($checkRekap);
			if (!empty($checkRekap)) {
				$id = $checkRekap[0]->id;
				$date_update = $checkRekap[0]->date_update;



				echo 'insert';
				//update data rekap
				// $this->Ekin_model->updateRekapAbsensi($id_pegawai, $nip, $bulan, $tahun, $id);

			} else {

				echo 'update';
				// $this->Ekin_model->insertRekapAbsensi($id_pegawai, $nip, $bulan, $tahun);

			}
		}

		exit;
		return true;
	}




	function insertRekapAbsensi($id_pegawai, $bulan, $tahun)
	{

		$date_update = date('Y-m-d');

		$data = array(
			'id_pegawai' => $id_pegawai,
			'terlambat' => 0,
			'sakit' => 0,
			'izin' => 0,
			'cuti' => 0,
			'dl' => 0,
			'bulan' => $bulan,
			'tahun' => $tahun,
			'date_update' => $date_update
		);


		$this->db->insert('ts_rekap_absensi', $data);

		return true;
	}


	function updateRekapAbsensi($id_pegawai, $nip, $bulan, $tahun, $id)
	{


		$numDlAwal  = $this->getNumAbsen($bulan, $tahun, $id_pegawai, 1);
		$numDlAkhir = $this->getNumAbsen($bulan, $tahun, $id_pegawai, 2);
		$numDlPenuh = $this->getNumAbsen($bulan, $tahun, $id_pegawai, 3);
		$cuti 		= $this->getNumAbsen($bulan, $tahun, $id_pegawai, 4);
		$sakit 	    = $this->getNumAbsen($bulan, $tahun, $id_pegawai, 5);
		$izin 		= $this->getNumAbsen($bulan, $tahun, $id_pegawai, 6);
		$alpa 		= $this->getNumAbsen($bulan, $tahun, $id_pegawai, 10);

		$total_dl = $numDlAwal + $numDlAkhir + $numDlPenuh;

		$terlambat = $this->countTelat($id_pegawai, $bulan, $tahun);

		$date_update = date('Y-m-d');

		$data = array(
			'terlambat' => $terlambat,
			'sakit' => $sakit,
			'izin' => $izin,
			'cuti' => $cuti,
			'dl' => $total_dl,
			'alpa' => $alpa,
			'bulan' => $bulan,
			'tahun' => $tahun,
			'date_update' => $date_update
		);


		$this->db->where('id', $id);
		$this->db->update('ts_rekap_absensi', $data);

		return true;
	}


	function countTelat($id_pegawai, $bulan, $tahun)
	{
		$absensi_harian = $this->Absensi_model->getDataAbsenHarian($id_pegawai, $bulan, $tahun);
		$totalTelat    = 0;
		$totalPC 	   = 0;
		$totalJamKerja = 0;

		for ($a = 0; $a < count($absensi_harian); $a++) {
			$telatMenit = $absensi_harian[$a]->terlambat;
			$totalTelat = $totalTelat + $telatMenit;
		}


		return $totalTelat;
	}



	function getTelatPerbulan($nip, $id_pegawai, $bulan, $tahun)
	{
		$kd_pegawai = substr($nip, -4);
		$today = date('Y-m-d');
		$date = $tahun . '-' . $bulan . '-01';
		$jmlh_hari = date('t', strtotime($date));
		$totalTelat = 0;


		for ($a = 0; $a < $jmlh_hari; $a++) {
			$h = $a + 1;

			$tgl_kerja = $tahun . '-' . $bulan . '-' . $h;

			$absenMasuk  =  $this->Ekin_model->getAbsesnsiPerhari($kd_pegawai, $tgl_kerja, 0);
			$getHariAbsenDLMasuk  = array();

			$telat_menit  = 0;

			if ($absenMasuk <> 0) {
				$masuk  = date('H:i:s', strtotime($absenMasuk));
				$hitung_telat = $this->master_model->hitung_telat($masuk, 1);
			} else {
				$hitung_telat   = 300;
				$getHariAbsenDLMasuk  = $this->master_model->getHariAbsenDL($tgl_kerja, $id_pegawai, 1);
			}

			if (!empty($getHariAbsenDLMasuk)) {
				$hitung_telat   = 0;
			}


			$tgl_format_db = format_db($tgl_kerja);

			$date1 = strtotime($tgl_format_db);
			$date2 = strtotime($today);
			if ($date1  > $date2) {
				$hitung_telat = 0;
				$btn_add_ket = '';
			}
			$hari = format_hari($tgl_kerja);

			if ($hari == 'Sabtu' || $hari == 'Minggu') {
				$hitung_telat = 0;
			}

			$telat_menit = $hitung_telat;
			$totalTelat  = $totalTelat + $telat_menit;
		}

		return $totalTelat;
	}




	function update_jadwal_shift($id_shift, $shift_kerja)
	{


		$this->db->where('id', $id_shift);
		$this->db->set('shift', $shift_kerja);
		$this->db->update('ts_shift_kerja');

		return true;
	}


	function getDataRaw($pin, $tgl)
	{
		$sql = "SELECT * FROM ts_absensi WHERE id_pegawai = $pin AND tanggal like '$tgl%'  ORDER BY tanggal";

		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}

	function getShiftBulananPegawai($id_pegawai, $bulan_tahun)
	{
		$sql = "SELECT * FROM ts_shift_kerja WHERE id_pegawai = $id_pegawai AND bulan_tahun = '$bulan_tahun'  ORDER BY tanggal";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}

	function getDataKegiatanharian($id_user, $tgl)
	{

		$tglKegiatan = date('Y-m-d', strtotime($tgl));
		$sql = "SELECT a.*, b.nama_kegiatan, b.waktu
		 FROM ts_kinerja a
		 LEFT JOIN mst_kegiatan b on a.id_kegiatan = b.id
		 WHERE id_pegawai = $id_user AND  tgl ='$tglKegiatan' ORDER BY jam_mulai ASC";
		//echo $sql.'<br>';
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}



	function insertSettingAbsensi($tgl_from, $tgl_to, $shift, $jam_masuk, $jam_pulang, $keterangan)
	{
		$data = array(
			'tgl_from' => format_db($tgl_from),
			'tgl_to' => format_db($tgl_to),
			'shift' => $shift,
			'jam_masuk' => $jam_masuk . ':00',
			'jam_pulang' => $jam_pulang . ':00',
			'keterangan' => $keterangan
		);
		$this->db->insert('setting_absensi', $data);
		return true;
	}

	function insertDataAbsen()
	{

		//$this->print_array($_POST);



		$userId     = $_POST['userId'];
		$DateTime   = $_POST['DateTime'];
		$Status	 = $_POST['Status'];
		$tgl = date('Y-m-d H:i:s');


		for ($a = 0; $a < count($userId); $a++) {
			$UID 		    = $userId[$a];
			$jam 			= $DateTime[$a];
			$masuk_pulang  = $Status[$a];

			$tgl_input = date('Y-m-d', strtotime($jam));

			if ($UID <> '') {
				$cekTgl = $this->cekTglInput($tgl_input, $UID, $masuk_pulang);

				// echo $cekTgl.'<br>';
				if ($cekTgl == 0) {

					$sql = "INSERT INTO ts_absensi (tanggal, id_pegawai, transaksi, tgl_upload)
									   values ('" . $jam . "',
										'" . $UID . "','" . $masuk_pulang . "',
										'" . $tgl . "' )";

					$result = $this->db->query($sql);
				}
			}
		}

		return true;
	}


	function getDataEditAbsenHarian($id)
	{

		$this->db->select('*');
		$this->db->from('absensi_harian');
		$this->db->where('id', $id);
		$query  = $this->db->get();
		$data   = $query->result();

		return $data;
	}


	function getDataIsoman($id_pegawai, $periode = '')
	{
		$sql = "SELECT * FROM ts_isolasi_mandiri WHERE id_pegawai = $id_pegawai AND (tgl_dari like '$periode%'  OR tgl_sampai like '$periode%') ";  // Produces: WHERE `title` LIKE '%match%' ESCAPE '!'
		$query  = $this->db->query($sql);
		$data   = $query->result();

		return $data;
	}

	function getDataEditIsoman($id)
	{

		$this->db->select('*');
		$this->db->from('ts_isolasi_mandiri');
		$this->db->where('id', $id);
		$query  = $this->db->get();
		$data   = $query->result();

		return $data;
	}


	public function getTotalMenitPengurang($id_pegawai, $bulan, $tahun)
	{

		$telat 		 = $this->getTotalTelat($id_pegawai, $bulan, $tahun);
		$pc 		   = $this->hitung_pulang_cepat($id_pegawai, $bulan, $tahun);

		$izin 		 = $this->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'IZIN');
		$sakit 		 = $this->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'SAKIT');
		$alpa 		 = $this->Absensi_model->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'ALPHA');


		$totalMenitIzin  = $izin * 300;
		$totalMenitSakit = $sakit * 300;
		$totalMenitAlpa  = $alpa * 600;


		$pengurang = $totalMenitIzin + $totalMenitSakit + $totalMenitAlpa + $telat + $pc;
		return $pengurang;
	}



	public function getTotalMenitPenambah($id_pegawai, $bulan, $tahun)
	{

		$pdp 		   = $this->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'PDP - POSITIF');
		$cuti 		 = $this->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'CUTI');

		$totalMenitCuti  = $cuti * 300;
		$totalMenitPDP   = $pdp * 300;


		$penambah  = $totalMenitCuti + $totalMenitPDP;
		return $penambah;
	}






	function getDataAbsenShift($tgl, $id_pegawai, $bulan_tahun)
	{

		$newBLN = '01-' . $bulan_tahun;
		$blnthn = date('m-Y', strtotime($newBLN));
		$sql = "SELECT a.*, b.shift, b.name FROM `ts_shift_kerja` a
		 LEFT JOIN mst_shift_kerja b ON a.shift = b.shift
		 WHERE `id_pegawai` = $id_pegawai AND `bulan_tahun` LIKE '$blnthn' AND tanggal = $tgl";

		$qry = $this->db->query($sql);
		$row = $qry->result();

		return $row;
	}




	function getAbsenPerhari($id_pegawai, $bulan, $tahun)
	{

		$this->db->select('absen_masuk, absen_keluar');
		$this->db->order_by('tgl', 'ASC');
		$query  = $this->db->get_where('absensi_harian', array('id_pegawai' => $id_pegawai, 'bulan' => $bulan, 'tahun' => $tahun));
		$data   = $query->result();


		return $data;
	}


	function getDataAbsenHarian($id_pegawai, $bulan, $tahun)
	{

		$this->db->select('*');
		$this->db->from('absensi_harian');
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);
		$this->db->order_by('tgl', 'ASC');
		$query  = $this->db->get();
		$data   = $query->result();


		return $data;
	}

	function getIDShift($id_pegawai, $tgl, $bulan_tahun)
	{


		$this->db->select('id');
		$this->db->from('ts_shift_kerja');
		$this->db->where('tanggal', $tgl);
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('bulan_tahun', $bulan_tahun);
		$query = $this->db->get();
		$row   = $query->result();
		$id    = $row[0]->id;
		return $id;
	}


	function cekShift($id_pegawai, $bulan_tahun)
	{


		$this->db->select('id');
		$this->db->from('ts_shift_kerja');
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('bulan_tahun', $bulan_tahun);

		$query = $this->db->get();
		$num   = $query->num_rows();

		if ($num == 0) {
			return false;
		} else {
			return true;
		}
	}


	function getIDDataAbsenHarian($id_pegawai, $tgl, $bulan, $tahun)
	{

		$this->db->select('id');
		$this->db->from('absensi_harian');
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('tgl', $tgl);
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);

		$query  = $this->db->get();
		$data   = $query->result();
		$id     = $data[0]->id;

		return $id;
	}

	function getListPegawai($offset)
	{
		$sql = "SELECT nama, id_pegawai, nip FROM mst_pegawai WHERE status_kerja = 1 AND status_pegawai = 2 ORDER BY nama ASC limit 50 OFFSET $offset";
		$qry = $this->db->query($sql);
		$row = $qry->result();


		$sql2 = "SELECT id_pegawai FROM mst_pegawai WHERE status_kerja = 1 AND status_pegawai = 2";
		$qry2 = $this->db->query($sql2);
		$row2 = $qry2->num_rows();


		return array($row, $row2);
	}

	function getDataSummary($id_pegawai, $bulan, $tahun, $jenis = '')
	{

		if ($jenis == 'hari_kerja') {
			$WHERE = "AND absen_masuk <> 'CUTI' AND absen_masuk <> '-' AND absen_masuk <> 'LIBUR NASIONAL' AND absen_masuk <> 'IZIN'  AND absen_masuk <> 'SAKIT' AND absen_masuk <> 'PDP - POSITIF' AND absen_masuk <> 'ISOLASI MANDIRI'";
		} else if ($jenis == 'cuti') {
			$WHERE = "AND absen_masuk = 'CUTI'";
		} else if ($jenis == 'izin') {
			$WHERE = "AND absen_masuk = 'IZIN'";
		} else if ($jenis == 'sakit') {
			$WHERE = "AND absen_masuk = 'SAKIT'";
		} else if ($jenis == 'positif') {
			$WHERE = "AND absen_masuk = 'PDP - POSITIF'";
		} else if ($jenis == 'isoman') {
			$WHERE = "AND absen_masuk = 'ISOLASI MANDIRI'";
		} else {
			$WHERE = "AND absen_masuk = 'DL-AWAL' OR  absen_masuk = 'DL-AKHIR' OR  absen_masuk = 'DL-PENUH' ";
		}


		$sql = "SELECT *  FROM `absensi_harian` WHERE `id_pegawai` = $id_pegawai AND `bulan` = $bulan AND `tahun` = $tahun   $WHERE";
		$qry = $this->db->query($sql);
		$row = $qry->num_rows();

		return $row;
	}

	function insertSummaryAbsen($id_pegawai, $bulan, $tahun)
	{



		$hari_kerja = $this->getDataSummary($id_pegawai, $bulan, $tahun, 'hari_kerja');



		$new_array = array(
			'id_pegawai' => $id_pegawai,
			'bulan' => $bulan,
			'tahun' => $tahun,
			'hari_kerja' => $hari_kerja,
			'sakit' => $this->getDataSummary($id_pegawai, $bulan, $tahun, 'sakit'),
			'izin' => $this->getDataSummary($id_pegawai, $bulan, $tahun, 'izin'),
			'cuti' => $this->getDataSummary($id_pegawai, $bulan, $tahun, 'cuti'),
			'terlambat' => 0,
			'isoman' => $this->getDataSummary($id_pegawai, $bulan, $tahun, 'isoman'),
			'positif' => $this->getDataSummary($id_pegawai, $bulan, $tahun, 'positif'),
			'dinas_luar' => 0,
		);




		$this->db->insert('rekap_absensi', $new_array);
		return true;
	}

	function getJumlahHariKerjaPegawai($id_pegawai, $bulan, $tahun)
	{

		$sql = "SELECT *  FROM `rekap_absensi` WHERE `id_pegawai` = $id_pegawai AND `bulan` = $bulan AND `tahun` = $tahun";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		if (!empty($row)) {
			$hari_kerja =  $row[0]->hari_kerja;
			$sakit =  $row[0]->sakit;
			$izin =  $row[0]->izin;
			$cuti =  $row[0]->cuti;
			$terlambat =  $row[0]->terlambat;
			$isolasi_mandiri =  $row[0]->isoman;
			$positif =  $row[0]->positif;
			$dinas_luar =  $row[0]->dinas_luar;
		} else {

			$hari_kerja =  0;
			$sakit =  0;
			$izin = 0;
			$cuti =  0;
			$terlambat =  0;
			$isolasi_mandiri = 0;
			$positif =  0;
			$dinas_luar = 0;
		}


		$new_array = array(
			'hari_kerja' => $hari_kerja,
			'sakit' => $sakit,
			'izin' => $izin,
			'cuti' => $cuti,
			'terlambat' => $terlambat,
			'isolasi_mandiri' => $isolasi_mandiri,
			'positif' => $positif,
			'dinas_luar' => $dinas_luar,
		);
		return $new_array;
	}




	function getAbsenHarianMasuk($id_pegawai, $tgl)
	{
		$sql = "SELECT tanggal FROM ts_absensi WHERE id_pegawai = '$id_pegawai' AND date(tanggal) = '$tgl' ORDER BY tanggal ASC limit 1";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		if (count($row) > 0) {
			$tanggal  = $row[0]->tanggal;
			$newDate  = $this->cekJamMasuk($tanggal);

			return $newDate;
		} else {
			return 0;
		}
	}

	function getAbsenHarianPulang($id_pegawai, $tgl)
	{
		$sql = "SELECT tanggal FROM ts_absensi WHERE id_pegawai = '$id_pegawai' AND date(tanggal) = '$tgl' ORDER BY tanggal DESC limit 1";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		if (count($row) > 0) {
			$tanggal  = $row[0]->tanggal;
			$newDate  = $this->cekJamKeluar($tanggal);
			return $newDate;
		} else {
			return 0;
		}
	}


	function getDataShift($id_pegawai, $tgl, $bln_tahun)
	{
		$sql = "SELECT b.*, a.id AS id_ts_shift
		 FROM ts_shift_kerja a
		 LEFT JOIN mst_shift_kerja b
		 ON a.shift = b.shift
		 WHERE id_pegawai = '$id_pegawai' AND tanggal = '$tgl' AND bulan_tahun = '$bln_tahun' ORDER BY id ASC LIMIT 1 OFFSET 0";
		$qry = $this->db->query($sql);
		$row = $qry->result();


		if (!empty($row)) {
			$shiftName  = $row[0]->name;
			$inTime     = $row[0]->jam_masuk;
			$outTime    = $row[0]->jam_pulang;
		} else {
			$shiftName  = 'OFF';
			$inTime     = '00:00:00';
			$outTime    = '00:00:00';
		}


		$newArray = array(
			'name' => $shiftName,
			'jam_masuk' => $inTime,
			'jam_pulang' => $outTime,
		);
		return $newArray;
	}






	function cekJamMasuk($date)
	{
		$expl = explode(":", $date);
		$time = $expl[0];

		$time = substr($time, 11, 2);


		if ($time > 13) {
			$newTime = '';
		} else {
			$newTime = $date;
		}

		if ($date == '') {
			$newTime = 0;
		}

		return $newTime;
	}

	function cekJamKeluar($date)
	{


		$expl = explode(":", $date);
		$time = $expl[0];
		$time = substr($time, 11, 2);

		if ($time < 13) {
			$newTime = '';
		} else {
			$newTime = $date;
		}

		if ($date == '') {
			$newTime = 0;
		}

		return $newTime;
	}




	function cekKegPeg($id_peg, $id_akt)
	{

		$sql = "SELECT id FROM aktifitas_pegawai WHERE id_pegawai = '$id_peg' AND id_aktifitas = $id_akt";
		$qry = $this->db->query($sql);
		$row = $qry->num_rows();

		if ($row == 0) {
			return false;
		} else {
			return true;
		}
	}

	function updateDataAllRekapAbsensi($id_pegawai, $bulan, $tahun)
	{
		$totalPulangCepat  = $this->getTotalTerPulangCepat($id_pegawai, $bulan, $tahun);
		$terlambat  = $this->getTotalTerlambat($id_pegawai, $bulan, $tahun);
		$izin       = $this->getIzinSakitCuti($id_pegawai, $bulan, $tahun, 'IZIN');
		$sakit      = $this->getIzinSakitCuti($id_pegawai, $bulan, $tahun, 'SAKIT');
		$cuti       = $this->getIzinSakitCuti($id_pegawai, $bulan, $tahun, 'CUTI');
		$alpa       = $this->getIzinSakitCuti($id_pegawai, $bulan, $tahun, 'ALPHA');
		$pdp_positif       = $this->getIzinSakitCuti($id_pegawai, $bulan, $tahun, 'PDP - POSITIF');


		$this->updateDataRekapAbsensi($id_pegawai, $bulan, $tahun, $izin, $sakit, $terlambat, $cuti, $alpa, $totalPulangCepat, $pdp_positif);

		return true;
	}

	function getAbsenHarian($where, $absen = 'absen_masuk')
	{
		$qry = $this->db->get_where('absensi_harian', $where);
		$row = $qry->result();
		if ($absen == 'absen_masuk') {
			$data_return = $row[0]->absen_masuk;
		} else {
			$data_return = $row[0]->absen_keluar;
		}
		return $data_return;
	}


	function generateTerlambat($id_pegawai, $bulan, $tahun)
	{
		$cekDataAbsensiharian = $this->cekAbsensiHarian($id_pegawai, $bulan, $tahun);
		#perhitungan dan update keterlambatan dan pulang cepat
		for ($a = 0; $a < count($cekDataAbsensiharian); $a++) {

			$id_absen 		= $cekDataAbsensiharian[$a]->id;
			$tgl 	  		= $cekDataAbsensiharian[$a]->tgl;
			$tahun 	  		= $cekDataAbsensiharian[$a]->tahun;
			$bulan 	  		= $cekDataAbsensiharian[$a]->bulan;
			$shiftName 	    = $cekDataAbsensiharian[$a]->shift;
			$jam_kerja 	    = $cekDataAbsensiharian[$a]->jam_kerja;
			$absen_masuk 	= $cekDataAbsensiharian[$a]->absen_masuk;
			$absen_keluar 	= $cekDataAbsensiharian[$a]->absen_keluar;

			$xplode 	= explode("-", $jam_kerja);
			$inTime     = $xplode[0];
			$outTime    = $xplode[1];

			$tgl_kerja  = $tahun . '-' . $bulan . '-' . $tgl;


			//---------------------------------------------------------------------------------------------------
			if (strpos($absen_masuk, ":") !== false) {
				$terlambat =  hitungTelat($inTime,  $absen_masuk);
			} else {

				$cekShiftAbsen = cekShift($shiftName);
				$cekAbsenMasuk = cekAbsenMasuk($absen_masuk);

				if ($cekShiftAbsen == true || $cekAbsenMasuk == true) {
					$terlambat = 0;
				} else {
					$terlambat = 300;
				}
			}

			//---------------------------------------------------------------------------------------------------


			if ($outTime <> '00:00:00') {
				//-------------hitung pulang cepat----------------
				if (strpos($absen_keluar, ":") !== false) {
					// klo ada absen
					$plng_cepat =  hitungPulangCepat($tgl_kerja, $outTime,  $absen_keluar);
				} else {
					//klo absen keluar izin, cuti, sakit, dl
					$cekShiftMasuk  = cekShiftMasuk($shiftName);
					$cekAbsenKeluar = cekAbsenKeluar($absen_keluar);
					if ($jam_kerja == '-' || $cekAbsenKeluar == true || $cekShiftMasuk == true) {
						$plng_cepat = 0;
					} else {
						$plng_cepat = '150';
					}
				}
			} else {
				$plng_cepat = 0;
			}
			//---------------------------------------------------------------------------------------------------


			if ($absen_masuk == 'DL-PENUH') {
				$data = array(
					'terlambat' => 0,
					'pulang_cepat' => 0,
				);
			} else if ($absen_masuk == 'ALPHA') {
				$data = array(
					'terlambat' => 0,
					'pulang_cepat' => 0,
				);
			} else {
				$data = array(
					'terlambat' => $terlambat,
					'pulang_cepat' => $plng_cepat,
				);
			}




			//	print_array($data );
			$this->db->where('id', $id_absen);
			$this->db->update('absensi_harian', $data);
		}

		return true;
	}



	function sinkronDataAbsen($id_pegawai, $kd_pegawai, $id_pegawai_shift, $bulan, $tahun)
	{

		$bln_thn = $tahun . '-' . $bulan;
		$periode = $tahun . '-' . $bulan . '-01';

		$this->db->select('*');
		$this->db->from('ts_upload_absensi');
		$this->db->where('pin', $kd_pegawai);
		$this->db->like('tanggal', $bln_thn, 'after');
		$query = $this->db->get();
		$row = $query->result();

		$cekDataAbsensiharian = $this->cekAbsensiHarian($id_pegawai, $bulan, $tahun);
		//print_array($cekDataAbsensiharian);
		//exit;

		if (empty($cekDataAbsensiharian)) {
			$this->insertDataAbsensiHarian($id_pegawai, $kd_pegawai, $id_pegawai_shift, $bulan, $tahun);
		} else {

			$absenDL = $this->getTSAbsenDLHarian($id_pegawai, $periode);


			for ($a = 0; $a < count($absenDL); $a++) {

				$id_absen_dl 	= $absenDL[$a]->id;
				$jns_absensi 	= $absenDL[$a]->jns_absensi;
				$tanggal 		= $absenDL[$a]->tanggal;
				$keterangan 	= $absenDL[$a]->keterangan;

				$expl = explode("-", $tanggal);
				$tgl_a = $expl[2];
				$bln_a = $expl[1];
				$thn_a = $expl[0];

				$this->db->select('id');
				$query = $this->db->get_where('absensi_harian', array('id_pegawai' => $id_pegawai, 'tgl' => $tgl_a, 'bulan' => $bln_a, 'tahun' => $thn_a));
				$get = $query->result();

				$id_absen = $get[0]->id;

				$dataArray = getJenisAbsensi($jns_absensi, $id_absen_dl, $keterangan);

				$this->db->where('id', $id_absen);
				$this->db->update('absensi_harian', $dataArray);
			}
		} //close if

		return true;
	}





	function update_data_absensi_harian($id_pegawai, $shift_pegawai)
	{
		$tahun     = $this->session->userdata('periode_tahun');
		$bulan     = $this->session->userdata('periode_bulan');

		if ($bulan == '') {
			$tahun = date('Y');
			$bulan = date('m');
		}

		if (strlen($bulan) == 1 &&  $bulan < 10) {
			$bulan = '0' . $bulan;
		}


		$bln_thn = $bulan . '-' . $tahun;


		if ($shift_pegawai == 0) {
			$id_pegawai_shift = 1;
		} else {
			$id_pegawai_shift = $id_pegawai;
		}


		$NIP_Pegawai = $this->master_model->getNipPegawai($id_pegawai);
		$kd_pegawai  =  substr($NIP_Pegawai, -4);


		//$this->sinkronDataAbsen($id_pegawai, $kd_pegawai, $id_pegawai_shift, $bulan, $tahun);
		$this->insertDataAbsensiHarian($id_pegawai, $kd_pegawai, $id_pegawai_shift, $bulan, $tahun);
	}


	#pertama kali
	function insertDataAbsensiHarian($id_pegawai, $kd_pegawai, $id_pegawai_shift, $bulan, $tahun)
	{

		$date 	= $tahun . '-' . $bulan . '-01';
		$jmlh_hari_bulan  		= date('t', strtotime($date));
		$tgl = 0;
		$bln_thn = $bulan . '-' . $tahun;

		for ($a = 0; $a < $jmlh_hari_bulan; $a++) {

			$tgl =  $tgl + 1;

			$full_date       = $tgl . '-' . $bln_thn;
			$fdb_format_date = format_db($full_date);
			$day_off_week = date('N', strtotime($fdb_format_date)); #N 	ISO-8601 numeric representation of the day of the week



			//echo $fdb_format_date.' , '.$day_off_week;
			#get data shift
			$getShift   = $this->Absensi_model->getDataShift($id_pegawai_shift, $tgl, $bln_thn);	 //id_pegawai = 1, slamet didiek
			$shiftName  = $getShift['name'];
			$inTime     = $getShift['jam_masuk'];
			$outTime    = $getShift['jam_pulang'];
			$tgl_kerja  = $tahun . '-' . $bulan . '-' . $tgl;
			$hari       = format_hari($tgl_kerja);

			$jamKerja   = $inTime . ' - ' . $outTime;
			if ($jamKerja == '00:00:00 - 00:00:00') {
				$jamKerja = '-';
			}

			$dataUploadAbsen = $this->getTsUploadAbsensi2($kd_pegawai, $tgl_kerja);
			$absen_masuk     = $dataUploadAbsen['absen_masuk'];
			$absen_keluar    = $dataUploadAbsen['absen_keluar'];

			$keterangan = '';


			if ($id_pegawai_shift == 1) {
				//jam kerja reguler



				if ($day_off_week < 6) {
					// cari data cuti jika hari != sabtu atau minggu (6 atau 7)
					$getCutiPerhari = $this->getCutiPerhari($id_pegawai, $fdb_format_date);
					$isolasi_mandiri = $this->getIsolasiMandiriPerhari($id_pegawai, $fdb_format_date);
					if ($day_off_week  == 5) { //hari jumat


						/*
							    if($tgl < 12){
									$shiftName  	= 'REG-JUM-RAMADHAN';
									$jamKerja       = '07:00:00 - 14:30:00';
								}else{
									$shiftName  	= 'REG-JUM';
									$jamKerja       = '07:30:00 - 15:30:00';
								}*/

						$shiftName  	 = 'REG-JUM';
						$jamKerja       = '07:30:00 - 15:30:00';
					} else {
						// senin, selasa, rabu, kamis

						/*if($tgl < 12){
									 $shiftName  	= 'REG';
									 $jamKerja      = '07:00:00 - 14:00:00';
								 }else{
									 $shiftName  	= 'REG';
									 $jamKerja      = '07:30:00 - 15:00:00';
								 }
								 */

						$shiftName  	= 'REG';
						$jamKerja      = '07:30:00 - 15:00:00';
					}


					if (!empty($getCutiPerhari)) {
						$keterangan     = $getCutiPerhari[0]->alasan_cuti;
						$absen_masuk    = 'CUTI';
						$absen_keluar   = 'CUTI';

						$shiftName  	= 'OFF';
						$jamKerja      = '-';
					}

					if ($isolasi_mandiri) {
						$keterangan     = 'isolasi mandiri';
						$absen_masuk    = 'PDP - POSITIF';
						$absen_keluar   = 'PDP - POSITIF';

						$shiftName  	= 'OFF';
						$jamKerja      = '-';
					}
				} else {
					//lebih dari 5 (6 dan 7)
					$shiftName  	= 'OFF';
					$jamKerja      = '-';
				}



				$getHariLibur   = $this->getHariLibur($fdb_format_date);
				if (!empty($getHariLibur)) {
					$keterangan = $getHariLibur[0]->keterangan;
					$absen_masuk  = 'LIBUR NASIONAL';
					$absen_keluar = 'LIBUR NASIONAL';

					$shiftName  	= 'OFF';
					$jamKerja      = '-';
				}
			} else {
				//jam kerja shift

				$getCutiPerhari = $this->getCutiPerhari($id_pegawai, $fdb_format_date);


				if (!empty($getCutiPerhari)) {
					$keterangan = $getCutiPerhari[0]->alasan_cuti;
					$absen_masuk  = 'CUTI';
					$absen_keluar = 'CUTI';

					$shiftName  	= 'OFF';
					$jamKerja      = '-';
				}


				$isolasi_mandiri = $this->getIsolasiMandiriPerhari($id_pegawai, $fdb_format_date);
				if ($isolasi_mandiri) {
					$keterangan     = 'isolasi mandiri';
					$absen_masuk    = 'PDP - POSITIF';
					$absen_keluar   = 'PDP - POSITIF';

					$shiftName  	= 'OFF';
					$jamKerja      = '-';
				}
			} //close if pegawai shift or reguler




			//print_array($getHariLibur);
			$data = array(
				'id_pegawai' => $id_pegawai,
				'shift' => $shiftName,
				'id_absen_dl' => 0,
				'tgl' => $tgl,
				'bulan' => $bulan,
				'tahun' => $tahun,
				'hari' => $hari,
				'jam_kerja' => $jamKerja,
				'absen_masuk' => $absen_masuk,
				'absen_keluar' => $absen_keluar,
				'terlambat' => 0,
				'pulang_cepat' => 0,
				'total_jam' => 0,
				'keterangan' => $keterangan
			);

			//	print_array($data);
			$this->db->insert('absensi_harian', $data);
		} //end loop
		$periode = date('Y-m', strtotime($date));
		$absenDL = $this->getTSAbsenDL($id_pegawai, $periode);
		for ($a = 0; $a < count($absenDL); $a++) {

			$id_absen_dl 	= $absenDL[$a]->id;
			$jns_absensi 	= $absenDL[$a]->jns_absensi;
			$tanggal 		= $absenDL[$a]->tanggal;
			$keterangan 	= $absenDL[$a]->keterangan;

			$expl = explode("-", $tanggal);
			$tgl_a = $expl[2];
			$bln_a = $expl[1];
			$thn_a = $expl[0];

			$this->db->select('id');
			$query = $this->db->get_where('absensi_harian', array('id_pegawai' => $id_pegawai, 'tgl' => $tgl_a, 'bulan' => $bln_a, 'tahun' => $thn_a));
			$get = $query->result();

			$id_absen = $get[0]->id;

			$dataArray = getJenisAbsensi($jns_absensi, $id_absen_dl, $keterangan);

			$this->db->where('id', $id_absen);
			$this->db->update('absensi_harian', $dataArray);
		}

		$this->generateTerlambat($id_pegawai, $bulan, $tahun);

		return true;
	}


	function insertHariLibur($DataAbsensiharian)
	{
		for ($a = 0; $a < count($DataAbsensiharian); $a++) {
			$id_absen = $DataAbsensiharian[$a]->id;
			$tgl 	  = $DataAbsensiharian[$a]->tgl;
			$tahun 	  = $DataAbsensiharian[$a]->tahun;
			$bulan 	  = $DataAbsensiharian[$a]->bulan;

			$tgl_kerja  = $tahun . '-' . $bulan . '-' . $tgl;


			$cekHariLibur = $this->getHariLibur($tgl_kerja);

			if (!empty($cekHariLibur)) {
				$absenName   = 'LIBUR NASIONAL';
				$tanggal     = $cekHariLibur[0]->tgl;
				$keterangan  = $cekHariLibur[0]->keterangan;


				$data = array(
					'absen_masuk'  => $absenName,
					'absen_keluar' => $absenName,
					'keterangan'   => $keterangan,
					'terlambat' => 0,
					'pulang_cepat' => 0,
				);

				$this->db->where('id', $id_absen);
				$this->db->update('absensi_harian', $data);
			}
		}


		return true;
	}



	function getCutiPertahun($id_pegawai, $thn = '2021')
	{

		$sql = "SELECT * FROM `ts_cuti` WHERE `id_pegawai` = $id_pegawai AND year(tgl_dari) = '$thn' ";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		return $row;
	}

	function getCutiPerbulan($id_pegawai, $bulan, $thn = '2021')
	{

		$sql = "SELECT * FROM `ts_cuti` WHERE `id_pegawai` = $id_pegawai AND year(tgl_dari) = '$thn' ";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		return $row;
	}


	function getCutiPerhari($id_pegawai, $tgl)
	{


		$sql = "SELECT alasan_cuti FROM `ts_cuti` WHERE `id_pegawai` = $id_pegawai AND '$tgl' BETWEEN tgl_dari AND tgl_sampai  AND status = 1";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		return $row;
	}


	function getIsolasiMandiriPerhari($id_pegawai, $tgl)
	{


		$sql = "SELECT id FROM `ts_isolasi_mandiri` WHERE `id_pegawai` = $id_pegawai AND '$tgl' BETWEEN tgl_dari AND tgl_sampai ";


		$qry = $this->db->query($sql);
		$row = $qry->num_rows();

		if ($row == 0) {

			return false;
		} else {
			return true;
		}
	}


	function getDataCutiPegawai($id_pegawai, $tahun)
	{


		$sql = "SELECT * FROM `ts_cuti` WHERE `id_pegawai` = $id_pegawai AND tgl_sampai like '$tahun%' AND status = 1 ";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		return $row;
	}
	function updateDataRekapCuti($id_pegawai, $bulan, $tahun)
	{

		$isPegawaiShift = $this->cekPegawaiShift($id_pegawai);
		if ($isPegawaiShift == 1) {
			$this->updateDataRekapCutiPegawaiShift($id_pegawai, $bulan, $tahun);
		} else {

			$thn_bulan = $tahun . '-' . $bulan;
			$row = $this->getDataCutiPegawai($id_pegawai, $tahun);

			for ($a = 0; $a < count($row); $a++) {

				$tgl_dari = $row[$a]->tgl_dari;
				$tgl_sampai = $row[$a]->tgl_sampai;
				//$jmlh_hari = $row[$a]->hari_cuti;
				$keterangan = $row[$a]->alasan_cuti;


				$jmlhHari = datediff('d', $tgl_dari, $tgl_sampai, $using_timestamps = false);

				$dateFrom = $tgl_dari;
				for ($i = 0; $i < ($jmlhHari + 1); $i++) {

					$tgl_cuti = $dateFrom;
					$weekend = isWeekend($tgl_cuti);


					if ($weekend == false) {
						$pos = strpos($tgl_cuti, $thn_bulan);
						$tgl = date('d', strtotime($tgl_cuti));



						if ($pos !== false) {
							$cek = $this->cekDataAbsensi($id_pegawai, $tgl, $bulan, $tahun);
							if ($cek <> '' && $pos == 0) {


								$id_absensi_harian = $cek[0]->id;
								$absen_masuk = $cek[0]->absen_masuk;

								$cekHariLibur = $this->getHariLibur($tgl_cuti);
								if (empty($cekHariLibur)) {
									$data = array(
										'absen_masuk' => 'CUTI',
										'absen_keluar' => 'CUTI',
										'terlambat' => 0,
										'pulang_cepat' => 0,
										'keterangan' => $keterangan
									);


									$this->db->where('id', $id_absensi_harian);
									$this->db->update('absensi_harian', $data);
								}
							} //close if $cek
						} //close if $pos
					} //close if $weekend

					$dateFrom = datePlus($tgl_cuti, 1);
				} //close for lev 2
			} //close for lev 1
		} // close if pagawai shift
		return true;
	}


	function updateDataRekapCutiPegawaiShift($id_pegawai, $bulan, $tahun)
	{


		$thn_bulan = $tahun . '-' . $bulan;

		$row = $this->getDataCutiPegawai($id_pegawai, $tahun);

		for ($a = 0; $a < count($row); $a++) {

			$tgl_dari = $row[$a]->tgl_dari;
			$tgl_sampai = $row[$a]->tgl_sampai;
			//$jmlh_hari = $row[$a]->hari_cuti;
			$keterangan = $row[$a]->alasan_cuti;


			$jmlhHari = datediff('d', $tgl_dari, $tgl_sampai, $using_timestamps = false);

			$dateFrom = $tgl_dari;
			for ($i = 0; $i < ($jmlhHari + 1); $i++) {

				$tgl_cuti = $dateFrom;
				$pos = strpos($tgl_cuti, $thn_bulan);
				$tgl = date('d', strtotime($tgl_cuti));


				if ($pos !== false) {
					$cek = $this->cekDataAbsensi($id_pegawai, $tgl, $bulan, $tahun);
					if ($cek <> '' && $pos == 0) {


						$id_absensi_harian = $cek[0]->id;
						$absen_masuk = $cek[0]->absen_masuk;

						$data = array(
							'absen_masuk' => 'CUTI',
							'absen_keluar' => 'CUTI',
							'terlambat' => 0,
							'pulang_cepat' => 0,
							'keterangan' => $keterangan
						);


						$this->db->where('id', $id_absensi_harian);
						$this->db->update('absensi_harian', $data);
					} //close if $cek
				} //close if $pos


				$dateFrom = datePlus($tgl_cuti, 1);
			} //close for lev 2
		} //close for lev 1

		return true;
	}

	function updateDataRekapAbsensi($id_pegawai, $bulan, $tahun, $izin, $sakit, $terlambat, $cuti, $alpa, $pc, $pdp_positif)
	{
		$cekRekap = $this->cekRekapAbsen($id_pegawai, $bulan, $tahun);


		if (!empty($cekRekap)) {
			$id_rekap = $cekRekap[0]->id;
			$dataUpdate = array(
				'terlambat' => $terlambat,
				'pc' => $pc, #pulang cepat
				'sakit' => $sakit,
				'alpa' => $alpa,
				'izin' => $izin,
				'cuti' => $cuti,
				'positif_covid' => $pdp_positif,
				'date_update' => date('Y-m-d')

			);


			//print_array($dataUpdate);
			//exit;
			$this->db->where('id', $id_rekap);
			$this->db->update('ts_rekap_absensi', $dataUpdate);
		}

		return true;
	}

	function updateDataRekapTKD($id_pegawai, $bulan, $tahun, $izin, $sakit, $terlambat, $cuti, $alpa)
	{

		$menitizin       = $izin * 300;
		$menitsakit      = $sakit * 300;
		$menitAlpa       = $alpa * 600;
		$covid           = 0;
		$pc              = 0;

		$totalPengurang  = $menitizin + $menitsakit + $menitAlpa;
		$total_menit     = $terlambat + $totalPengurang;


		$checkRekap             = $this->master_model->cekRekapTKD($id_pegawai, $bulan, $tahun);

		if ($checkRekap == true) {

			$data = array(
				'pc' => $pc,
				'positif_covid' => $covid,
				'cuti' => $cuti,
				'izin' => $izin,
				'alpa' => $alpa,
				'sakit' => $sakit,
				'telat' => $terlambat,
				'total_menit' => $total_menit,
			);

			$id_rekap = $checkRekap;
			$this->db->where('id', $checkRekap);
			$this->db->update('ts_rekap_tkd', $data);
		}


		return true;
	}







	function getTSAbsenDLHarian($id_pegawai, $periode)
	{
		$sql = "SELECT * FROM `ts_absen_dl` WHERE `id_pegawai` = $id_pegawai AND tanggal = '$periode'";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		return $row;
	}

	function getTSAbsenDL($id_pegawai, $periode)
	{
		$sql = "SELECT * FROM `ts_absen_dl` WHERE `id_pegawai` = $id_pegawai AND tanggal like '$periode%' ORDER BY tanggal ASC";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		return $row;
	}


	function insertTSUploadAbsensi($kode_pegawai, $status, $tanggal, $jam_absen)
	{
		$id = $this->cekTableUploadAbsensi($kode_pegawai, $tanggal);
		if ($id == 0) {

			if ($status == 1) {
				//absen pulang
				$array = array(
					'pin' => $kode_pegawai,
					'tanggal' => $tanggal,
					'jam_absen_masuk' => '00:00:00',
					'jam_absen_keluar' => $jam_absen
				);
			} else {
				$array = array(
					'pin' => $kode_pegawai,
					'tanggal' => $tanggal,
					'jam_absen_masuk' => $jam_absen,
					'jam_absen_keluar' => '00:00:00'
				);
			}

			$this->db->insert('ts_upload_absensi', $array);
		} else {

			if ($status == 1) {
				//absen pulang
				$array = array(
					'pin' => $kode_pegawai,
					'tanggal' => $tanggal,
					'jam_absen_keluar' => $jam_absen
				);
			} else {
				$array = array(
					'pin' => $kode_pegawai,
					'tanggal' => $tanggal,
					'jam_absen_masuk' => $jam_absen,
				);
			}

			$this->db->where('id', $id);
			$this->db->update('ts_upload_absensi', $array);
		}



		return true;
	}


	function getTotalTerlambat($id_pegawai, $bulan, $tahun)
	{
		$sql 	= "SELECT SUM(terlambat) AS totalTelat FROM absensi_harian WHERE id_pegawai = '$id_pegawai' AND bulan = '$bulan' AND tahun = '$tahun'";
		$qry 	= $this->db->query($sql);
		$row 	= $qry->result();

		$total = $row[0]->totalTelat;

		return $total;
	}


	function getTotalTerPulangCepat($id_pegawai, $bulan, $tahun)
	{
		$sql 	= "SELECT SUM(pulang_cepat) AS totalPulangCepat FROM absensi_harian WHERE id_pegawai = '$id_pegawai' AND bulan = '$bulan' AND tahun = '$tahun'";
		$qry 	= $this->db->query($sql);
		$row 	= $qry->result();

		$total = $row[0]->totalPulangCepat;

		return $total;
	}

	function getDataAbsen($id_pegawai, $tgl, $status = 'CUTI')
	{
		$sql 	= "SELECT jam_absen_masuk FROM ts_absensi WHERE id_pegawai = '$id_pegawai' AND tanggal = '$tgl' AND jam_absen_masuk = '$status'";
		$qry 	= $this->db->query($sql);
		$row 	= $qry->result();

		return $row;
	}


	function getIzinSakitCuti($id_pegawai, $bulan, $tahun, $ket = 'IZIN')
	{
		$sql 	= "SELECT COUNT(id) AS totalIzin FROM absensi_harian WHERE id_pegawai = '$id_pegawai' AND bulan = '$bulan' AND tahun = '$tahun' AND absen_masuk = '$ket'";
		$qry 	= $this->db->query($sql);
		$row 	= $qry->result();

		$totalIzin = $row[0]->totalIzin;

		return $totalIzin;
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


	function getTsUploadAbsensi($pin, $tgl)
	{

		$query = $this->db->get_where('ts_upload_absensi', array('pin' => $pin, 'tanggal' => $tgl), 1, 0);
		$row   = $query->result();

		return $row;
	}

	function getTsUploadAbsensi2($pin, $tgl)
	{

		//echo $pin.' - '.$tgl;
		$query = $this->db->get_where('ts_upload_absensi', array('pin' => $pin, 'tanggal' => $tgl), 1, 0);
		$row   = $query->result();




		if (count($row) == 0) {
			$absen_masuk  = '-';
			$absen_keluar = '-';
		} else {
			$absen_masuk  = $row[0]->jam_absen_masuk;
			$absen_keluar = $row[0]->jam_absen_keluar;
			if ($absen_masuk == '00:00:00') {
				$absen_masuk  = '-';
			}

			if ($absen_keluar == '00:00:00') {
				$absen_keluar  = '-';
			}
		}


		$newArray = array(
			'absen_masuk' => $absen_masuk,
			'absen_keluar' => $absen_keluar

		);

		return $newArray;
	}



	function cekAbsensiHarian($id_pegawai, $bulan, $tahun)
	{
		$this->db->select('id, absen_masuk, hari, tgl, absen_keluar, bulan, tahun, shift, jam_kerja');
		$query = $this->db->get_where('absensi_harian', array('id_pegawai' => $id_pegawai, 'bulan' => $bulan, 'tahun' => $tahun), 40, 0);


		$row   = $query->result();

		return $row;
	}


	function cekDataAbsensi($id_pegawai, $tgl, $bulan, $tahun)
	{
		$sql = "SELECT id, absen_masuk FROM absensi_harian WHERE id_pegawai = '$id_pegawai' AND tgl = '$tgl' AND bulan = '$bulan' AND tahun = '$tahun'";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}

	function getHariLibur($tgl)
	{
		$sql = "SELECT * FROM ts_hari_libur WHERE tgl = '$tgl'";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;;
	}





	/*

	 function insertJamMasukAbsenHarian($id_pegawai, $kd_pegawai, $year_month)
	 {
		 $absenMasuk 	= $this->getabsenMasuk($kd_pegawai, $year_month, 0);

		// print_array($absenMasuk );

		$initDate = '';

		 for($a=0; $a < count($absenMasuk); $a++)
		 {
			 $tanggal  = $absenMasuk[$a]->tanggal; //2020-04-02 07:23:27
			 $xplod    = explode(" ", $tanggal);
			 $date     = $xplod[0];
			 $time     = $xplod[1];


			 $xplod2   = explode("-", $date);
			 $tahun    = $xplod2[0];
			 $bulan    = $xplod2[1];
			 $tgl      = $xplod2[2];


			 if($tgl != $initDate)
			 {
				 $id_absensi     = $this->Absensi_model->getIDDataAbsenHarian($id_pegawai, $tgl, $bulan, $tahun);

				 $this->db->where('id', $id_absensi);
				 $this->db->set('absen_masuk', $time);
				 $this->db->update('absensi_harian');


			 }

			 $initDate = $tgl;

		 }


		  return true;

	 }
	 function insertJamKeluarAbsenHarian($id_pegawai, $kd_pegawai, $year_month)
	 {
		 $absenMasuk 	= $this->getabsenKeluar($kd_pegawai, $year_month, 1);

		 for($a=0; $a < count($absenMasuk); $a++)
		 {
			 $tanggal  = $absenMasuk[$a]->tanggal; //2020-04-02 07:23:27
			 $xplod    = explode(" ", $tanggal);
			 $date     = $xplod[0];
			 $time     = $xplod[1];

			 $xplod2   = explode("-", $date);
			 $tahun    = $xplod2[0];
			 $bulan    = $xplod2[1];
			 $tgl      = $xplod2[2];

			 $id_absensi     = $this->Absensi_model->getIDDataAbsenHarian($id_pegawai, $tgl, $bulan, $tahun);

			 $this->db->where('id', $id_absensi);
			 $this->db->set('absen_keluar', $time);
			 $this->db->update('absensi_harian');

		 }

		 return true;
	 }
	 */
	function insertDataHariLibur($id_pegawai, $year, $month)
	{
		$freeDay 	= $this->master_model->getHariLiburMonth($year, $month);
		$absenName = 'LIBUR NASIONAL';
		for ($a = 0; $a < count($freeDay); $a++) {
			$tanggal     = $freeDay[$a]->tgl;
			$keterangan  = $freeDay[$a]->keterangan; //2020-04-02 07:23:27

			$xplod2   = explode("-", $tanggal);
			$tahun    = $xplod2[0];
			$bulan    = $xplod2[1];
			$tgl      = $xplod2[2];

			$id_absensi     = $this->Absensi_model->getIDDataAbsenHarian($id_pegawai, $tgl, $bulan, $tahun);

			$data = array(
				'absen_masuk'  => $absenName,
				'absen_keluar' => $absenName,
				'keterangan'   => $keterangan,
			);

			$this->db->where('id', $id_absensi);
			$this->db->update('absensi_harian', $data);
		}

		return true;
	}


	function insertAbstainAbsenHarian($id_pegawai, $year, $month)
	{
		$abstain 	= $this->getDataAbstain($id_pegawai, $year, $month);

		//print_array($abstain);
		//$rest = substr("abcdef", -3, 1); // returns "d"
		$Numizin = 0;
		$Numsakit = 0;
		$Numdl = 0;
		$Numcuti = 0;

		for ($a = 0; $a < count($abstain); $a++) {
			$tanggal       = $abstain[$a]->tanggal;
			$jns_absensi   = $abstain[$a]->jns_absensi;
			$keterangan    = $abstain[$a]->keterangan;
			$id_absen_dl   = $abstain[$a]->id;

			$tgl           = substr($tanggal, -2); // returns "d"

			$id_absensi     = $this->Absensi_model->getIDDataAbsenHarian($id_pegawai, $tgl, $month, $year);
			if ($jns_absensi == 1) {
				//DL-AWAL

				$data = array(
					'absen_masuk'  => 'DL-AWAL',
					'id_absen_dl'  => $id_absen_dl,
					'keterangan'   => $keterangan,
				);


				$Numdl = $Numdl + 1;
			} elseif ($jns_absensi == 2) {
				//DL-AKHIR
				$data = array(
					'absen_keluar'  => 'DL-AKHIR',
					'id_absen_dl'  => $id_absen_dl,
					'keterangan'   => $keterangan,
				);
				$Numdl = $Numdl + 1;
			} elseif ($jns_absensi == 3) {
				//DL-PENUH
				$data = array(
					'absen_masuk'  => 'DL-PENUH',
					'absen_keluar' => 'DL-PENUH',
					'id_absen_dl'  => $id_absen_dl,
					'keterangan'   => $keterangan,
				);

				$Numdl = $Numdl + 1;
			} elseif ($jns_absensi == 4) {
				//CUTI
				$data = array(
					'absen_masuk'  => 'CUTI',
					'absen_keluar' => 'CUTI',
					'id_absen_dl'  => $id_absen_dl,
					'keterangan'   => $keterangan,
				);

				$Numcuti = $Numcuti + 1;
			} else if ($jns_absensi == 5) {
				//SAKIT
				$data = array(
					'absen_masuk'  => 'SAKIT',
					'absen_keluar' => 'SAKIT',
					'id_absen_dl'  => $id_absen_dl,
					'keterangan'   => $keterangan,
				);

				$Numsakit = $Numsakit + 1;
			} else {
				//IZIN
				$data = array(
					'absen_masuk'  => 'IZIN',
					'absen_keluar' => 'IZIN',
					'id_absen_dl'  => $id_absen_dl,
					'keterangan'   => $keterangan,
				);

				$Numizin = $Numizin + 1;
			}

			$this->db->where('id', $id_absensi);
			$this->db->update('absensi_harian', $data);
		} //close looping


		$data = array(
			'cuti' => $Numcuti,
			'izin' => $Numizin,
			'sakit' => $Numsakit,
		);


		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('bulan', $month);
		$this->db->where('tahun', $year);
		$this->db->update('ts_rekap_tkd', $data);


		$checkRekap = $this->Ekin_model->cekRekapAbsen($id_pegawai, $month, $year);
		$date_update = date('Y-m-d');
		if (!empty($checkRekap)) {
			$id			 = $checkRekap[0]->id;
			$data2 = array(
				'dl' => $Numdl,
				'cuti' => $Numcuti,
				'izin' => $Numizin,
				'sakit' => $Numsakit
			);


			$this->db->where('id', $id);
			$this->db->update('ts_rekap_absensi', $data2);
		} else {
			$data = array(
				'id_pegawai' => $id_pegawai,
				'terlambat' => 0,
				'sakit' => $Numsakit,
				'izin' => $Numizin,
				'cuti' => $Numcuti,
				'dl' => $Numdl,
				'bulan' => $month,
				'tahun' => $year,
				'date_update' => $date_update
			);


			$this->db->insert('ts_rekap_absensi', $data);
		} //close if

		return true;
	}

	function updateDataTerlambat($id_pegawai, $month, $year)
	{
		$this->db->select('id, jam_kerja, absen_masuk, absen_keluar, shift');
		$this->db->from('absensi_harian');
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('tahun', $year);
		$this->db->where('bulan', $month);
		$query = $this->db->get();
		$row = $query->result();


		$totalTelat = 0;
		// print_array($row);
		for ($a = 0; $a < count($row); $a++) {
			$id             = $row[$a]->id;
			$jam_kerja      = $row[$a]->jam_kerja;
			$shift          = $row[$a]->shift;
			$absen_masuk    = $row[$a]->absen_masuk;
			$absen_keluar   = $row[$a]->absen_keluar;

			if ($jam_kerja <> '-') {
				$explo     = explode(' - ', $jam_kerja);
				$jamMasuk  = $explo[0];
				$jamPulang = $explo[1];

				if (strpos($absen_masuk, ":") !== false) {
					$Telat =  hitungTelat($jamMasuk,  $absen_masuk);
				} else {
					if ($absen_masuk == '-' && $jamMasuk != '-') {

						if (strpos($shift, "M") !== false && $absen_keluar != '-') {
							$Telat =  0;
						} else {
							$Telat =  300;
						}
					} else {
						$Telat =  0;
					}
				}


				$this->db->where('id', $id);
				$this->db->set('terlambat', $Telat);
				$this->db->update('absensi_harian');
				//echo $jamMasuk .'-- '.$absen_masuk .'--'.$Telat.'<br>';

				$totalTelat = $totalTelat + $Telat;
			}


			$getTotalPengurang = $this->countTotalPengurang($id_pegawai, $month, $year);
			$totalMenit = $totalTelat + $getTotalPengurang;

			$date_update = date('Y-m-d H:i:s');

			$date_update = date('Y-m-d');
			$this->db->where('id_pegawai', $id_pegawai);
			$this->db->where('bulan', $month);
			$this->db->where('tahun', $year);
			$this->db->set('terlambat', $totalTelat); //hanya keterlambatan harian
			$this->db->update('ts_rekap_absensi');



			$this->db->where('id_pegawai', $id_pegawai);
			$this->db->where('bulan', $month);
			$this->db->where('tahun', $year);
			$this->db->set('telat', $totalTelat); //hanya keterlambatan harian
			$this->db->set('total_menit', $totalTelat);  // total terlambat + total izin, sakit
			$this->db->set('date_in', $date_update);
			$this->db->update('ts_rekap_tkd');
		}
		return true;
	}

	function countTotalPengurang($id_pegawai, $bulan, $tahun)
	{
		$sql = "SELECT izin, sakit FROM `ts_temp_tkd` WHERE id_pegawai = $id_pegawai AND tahun = '$tahun' AND bulan= '$bulan' ";

		// echo $sql;
		// exit;
		$qry = $this->db->query($sql);
		$row = $qry->result();

		if (!empty($row)) {
			$izin  		  = $row[0]->izin;
			$sakit  		  = $row[0]->sakit;

			$menitizin       = $izin * 300;
			$menitsakit      = $sakit * 300;

			$totalPengurang  = $menitizin + $menitsakit;
		} else {
			$totalPengurang  =  0;
		}


		return $totalPengurang;
	}




	function getDataAbstain($id_pegawai, $year, $month)
	{

		$sql = "SELECT * FROM `ts_absen_dl` WHERE id_pegawai = $id_pegawai AND year(tanggal) = '$year' AND month(tanggal)= '$month' ";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}

	function cekPegawaiShift($id_pegawai)
	{

		$sql = "SELECT shift FROM mst_pegawai WHERE id_pegawai = $id_pegawai";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		$shift = $row[0]->shift;

		return $shift;
	}





	function update_data_absensi_harian_shift($id_pegawai)
	{

		$detail_pegawai   		= $this->Ekin_model->getEditPegawai($id_pegawai);
		$tahun 					= $this->session->userdata('periode_tahun');
		$bulan 					= $this->session->userdata('periode_bulan');

		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}
		if (strlen($bulan) == 1 &&  $bulan < 10) {
			$bulan = '0' . $bulan;
		}

		$date 		= $tahun . '-' . $bulan . '-01';
		$jmlh_hari  = date('t', strtotime($date));
		$nip 		= $detail_pegawai[0]->nip;
		$kd_pegawai = $nip = substr($nip, -4);

		$today      = date('Y-m-d');
		$totalTelat = 0;


		for ($a = 0; $a < $jmlh_hari; $a++) {
			$keterangan = '';
			$h = $tgl = $a + 1;

			$id_absen_dl  = 0;
			$tgl_kerja         = $tahun . '-' . $bulan . '-' . $h;
			$date_format_db    = format_db($tgl_kerja);
			$hari              = format_hari($tgl_kerja);

			$bln_thn = $bulan . '-' . $tahun;

			$absenMasuk  =  $this->Absensi_model->getAbsesnsiPerhari($kd_pegawai, $tgl_kerja, 0);
			$absenPulang =  $this->Absensi_model->getAbsesnsiPerhari($kd_pegawai, $tgl_kerja, 1);

			$getShift       = $this->Absensi_model->getDataShift($id_pegawai, $h, $bln_thn);

			if (!empty($getShift)) {
				$id_shift  = $getShift[0]->id_ts_shift;
				$inTime    = $getShift[0]->jam_masuk;
				$outTime   = $getShift[0]->jam_pulang;
				$shiftName = $getShift[0]->name;
				$shift     = $getShift[0]->shift;

				$jamMasuk   	= date('H:i', strtotime($inTime));
				$jamPulang 	= date('H:i', strtotime($outTime));
			} else {
				$jamMasuk   	= '-';
				$jamPulang 	= '-';
				$shift        = '9';
				$shiftName    = '-';
			}



			if ($absenMasuk <> 0) {
				$masuk  = date('H:i:s', strtotime($absenMasuk));
				$dateIn = format_view($absenMasuk);
				$telatMenit = $this->master_model->hitung_telat($masuk,  $shift);
			} else {
				$masuk                = '-';
				$dateIn               = '-';

				//shift 5 = SM, 10 = SM-rusun
				if ($shift == 5 || $shift == 10) {
					$telatMenit         = 0;
				} else {
					$telatMenit         = 300;
				}
			}

			if ($absenPulang <> 0) {
				$keluar  = date('H:i:s', strtotime($absenPulang));
				$dateOut = format_view($absenPulang);
				$pulangAwal = 0;
			} else {
				$keluar  = '-';
				$dateOut  = '-';

				if ($shift == 5) {
					$pulangAkhir         = 0;
				} else {
					$pulangAkhir         = 300;
				}
			}

			$getHariAbsenDLMasuk  = $this->master_model->getHariAbsenDL($tgl_kerja, $id_pegawai, 1);

			//print_array($getHariAbsenDLMasuk);

			if (!empty($getHariAbsenDLMasuk)) {

				//print_array($getHariAbsenDLMasuk);
				$id  = $getHariAbsenDLMasuk[0]->id;
				$keterangan      = $getHariAbsenDLMasuk[0]->keterangan;
				$jns_absensi  = $getHariAbsenDLMasuk[0]->jns_absensi;
				$id_absen_dl     = $getHariAbsenDLMasuk[0]->id;


				if ($jns_absensi == 1) {
					//DL-AWAL
					$absenMasuk   = 'DL-AWAL';
					$telatMenit   = 0;
					$absenPulang = date('H:i:s', strtotime($absenPulang));
				} elseif ($jns_absensi == 2) {
					//DL-AKHIR
					$absenPulang = 'DL-AKHIR';
					$PulangCepat  = 0;

					$absenMasuk = date('H:i:s', strtotime($absenMasuk));
				} elseif ($jns_absensi == 3) {
					//DL-PENUH
					$absenMasuk  = 'DL-PENUH';
					$absenPulang = 'DL-PENUH';
					$telatMenit   = 0;
					$PulangCepat  = 0;
				} elseif ($jns_absensi == 4) {
					//CUTI
					$absenMasuk  = 'CUTI';
					$absenPulang = 'CUTI';
					$telatMenit   = 0;
					$PulangCepat  = 0;
				} else if ($jns_absensi == 5) {
					//SAKIT
					$absenMasuk  = 'SAKIT';
					$absenPulang = 'SAKIT';
					$telatMenit   = 0;
					$PulangCepat  = 0;
				} else {
					//IZIN
					$absenMasuk  = 'IZIN';
					$absenPulang = 'IZIN';
					$telatMenit   = 0;
					$PulangCepat  = 0;
				}
			} else {

				$jns_absenMasuk  = '';
				$keterangan = '';

				if ($absenMasuk == '') {
					$absenMasuk =  '-';
				} else {
					$absenMasuk = date('H:i:s', strtotime($absenMasuk));
				}

				if ($absenPulang == '') {
					$absenPulang = '-';
				} else {
					$absenPulang = date('H:i:s', strtotime($absenPulang));
				}
			}


			if ($shiftName == 'OFF') {
				$telatMenit = 0;
				$pulangAkhir = 0;
				$jamMasuk = 'OFF';
				$jamPulang = 'OFF';
			}


			if ($shiftName == 'M') {
				if ($absenMasuk <> 0) {
					$pulangAkhir = 0;
				} else {
					$telatMenit = 0;
				}
			}


			$totalTelat  = $totalTelat + $telatMenit;


			$jamKerja = $jamMasuk . ' -' . $jamPulang;
			$PulangCepat = 0;



			$data = array(
				'id_pegawai' => $id_pegawai,
				'shift' => $shiftName,
				'id_absen_dl' => $id_absen_dl,
				'tgl' => $tgl,
				'bulan' => $bulan,
				'tahun' => $tahun,
				'hari' => $hari,
				'jam_kerja' => $jamKerja,
				'absen_masuk' => $absenMasuk,
				'absen_keluar' => $absenPulang,
				'terlambat' => $telatMenit,
				'pulang_cepat' => $PulangCepat,
				'total_jam' => 0,
				'keterangan' => $keterangan
			);

			//print_array($data);


			$cek = $this->Absensi_model->cekDataAbsensi($id_pegawai, $tgl, $bulan, $tahun);


			if ($cek == false) {
				$this->db->insert('absensi_harian', $data);
			} else {
				$id = $this->Absensi_model->getIDDataAbsenHarian($id_pegawai, $tgl, $bulan, $tahun);

				$this->db->where('id', $id);
				$this->db->update('absensi_harian', $data);
			}
		}

		$checkRekap = $this->Ekin_model->cekRekapAbsen($id_pegawai, $bulan, $tahun);
		if (!empty($checkRekap)) {
			$id = $checkRekap[0]->id;
			$date_update = $checkRekap[0]->date_update;

			$this->Absensi_model->updateRekapAbsensi($id_pegawai, $nip, $bulan, $tahun, $id);
		} else {

			$this->Absensi_model->insertRekapAbsensi($id_pegawai, $nip, $bulan, $tahun);
		}


		return true;
	} //close function



}
