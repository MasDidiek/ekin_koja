<?php ob_start();
defined('BASEPATH') or exit('No direct script access allowed');
class Presensi_model extends CI_Model
{
	function __construct()
	{
		parent::__construct();
		//	$this->db = $this->load->database('database2', true); //database e-absensi

	}

	function getNamaPuskesmas($id_puskesmas)
	{
		$this->db->where('id_puskesmas', $id_puskesmas);
		$qry = $this->db->get('mst_puskesmas');
		$row = $qry->result();
		$nama = $row[0]->nama;

		return $nama;
	}

	function getListPuskesmas()
	{

		$this->db->order_by('id_puskesmas', 'ASC');
		$qry = $this->db->get('mst_puskesmas');
		$row = $qry->result();
		return $row;
	}




	function insertDataPegawai()
	{


		$new_data = array(
			'nama_pegawai' => $this->input->post('nama'),
			'nip' => $this->input->post('nip'),
			'pin' => $this->input->post('pin'),
			'rumpun_kerja' => $this->input->post('rumpun_kerja'),
			'id_puskesmas' => $this->input->post('puskesmas'),
			'shift' => $this->input->post('shift'),
			'jns_pegawai' => 'reg',
			'status' => 1
		);

		#print_array($new_data );
		$this->db->insert('mst_pegawai', $new_data);

		return true;
	}


	function updateStatusAbsensiRekap($id_rekap)
	{
		$this->db->where('id', $id_rekap);
		$this->db->set('status', 1);
		$this->db->update('ts_rekap_absensi');

		return true;
	}


	function countAbsenSesuai($periode)
	{

		$qry = $this->db->get_where('ts_rekap_absensi', array('periode' => $periode, 'status' => 1));
		$row = $qry->num_rows();
		return $row;
	}


	function updateDataPegawai($id_pegawai)
	{


		$new_data = array(
			'nama_pegawai' => $this->input->post('nama'),
			'nip' => $this->input->post('nip'),
			'pin' => $this->input->post('pin'),
			'rumpun_kerja' => $this->input->post('rumpun_kerja'),
			'id_puskesmas' => $this->input->post('puskesmas'),
			'shift' => $this->input->post('shift'),
		);

		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->update('mst_pegawai', $new_data);

		return true;
	}

	function getIDPegawaiByNip($nip)
	{

		$qry = $this->db->get_where('mst_pegawai', array('nip' => $nip));
		$row = $qry->result();
		$id_pegawai = $row[0]->id_pegawai;
		return $id_pegawai;
	}



	function getListPegawai()
	{

		$qry = $this->db->get_where('mst_pegawai', array('jns_pegawai' => 'reg', 'status' => 1));
		$row = $qry->result();
		return $row;
	}

	function getListPegawaiUKP_UKM($rumpun_kerja)
	{

		$qry = $this->db->get_where('mst_pegawai', array('jns_pegawai' => 'reg', 'status' => 1, 'rumpun_kerja' => $rumpun_kerja));
		$row = $qry->result();
		return $row;
	}
	function getListPegawaiKelurahan($id_puskesmas)
	{

		$qry = $this->db->get_where('mst_pegawai', array('jns_pegawai' => 'reg', 'status' => 1, 'id_puskesmas' => $id_puskesmas));
		$row = $qry->result();
		return $row;
	}



	function getDataCutiPegawai($id_pegawai)
	{
		$this->db->order_by('tanggal', 'DESC');
		$qry = $this->db->get_where('absensi_cuti', array('id_pegawai' => $id_pegawai), 5, 0);
		$row = $qry->result();
		return $row;
	}
	function deleteAbsenCuti($id_cuti)
	{

		$this->db->where('id', $id_cuti);
		$this->db->delete('absensi_cuti');
		return true;
	}



	function cekCutiPegawai($id_pegawai, $tanggal)
	{

		$qry = $this->db->get_where('absensi_cuti', array('id_pegawai' => $id_pegawai, 'tanggal' => $tanggal));
		$row = $qry->result();
		return $row;
	}

	function cekHariLibur($tanggal)
	{

		$qry = $this->db->get_where('hari_libur', array('tanggal' => $tanggal));
		$row = $qry->result();
		return $row;
	}



	function cekIzinSakit($id_pegawai, $tanggal)
	{

		$qry = $this->db->get_where('absensi_izin', array('id_pegawai' => $id_pegawai, 'tanggal' => $tanggal));
		$row = $qry->result();
		return $row;
	}



	function cekDL($id_pegawai, $tanggal, $jns_dl)
	{

		$qry = $this->db->get_where('absensi_dl', array('id_pegawai' => $id_pegawai, 'tanggal' => $tanggal, 'jns_dl' => $jns_dl));
		$row = $qry->result();
		return $row;
	}

	function cekDataShift($id_pegawai, $tanggal)
	{

		$qry = $this->db->get_where('shift_kerja', array('id_pegawai' => $id_pegawai, 'tanggal' => $tanggal));
		$row = $qry->result();
		return $row;
	}

	function insertShiftPegawai($id_pegawai, $tanggal, $shift)
	{
		$array = array(
			'tanggal' => $tanggal,
			'id_pegawai' => $id_pegawai,
			'shift' => $shift
		);



		$this->db->insert('shift_kerja', $array);
		return true;
	}

	function updateShiftPegawai($id, $shift)
	{

		$this->db->where('id', $id);
		$this->db->set('shift', $shift);
		$this->db->update('shift_kerja');
		return true;
	}

	function getRawAbensi($pin, $tgl)
	{

		$this->db->where('pin', $pin);
		$this->db->order_by('tanggal', 'ASC');
		$this->db->like('tanggal', $tgl, 'after');
		$qry = $this->db->get('ts_absensi');
		$row = $qry->result();
		return $row;
	}

	function getRawAbensiDB($pin, $tgl)
	{

		$this->db->where('pin', $pin);
		$this->db->order_by('tanggal', 'ASC');
		$this->db->like('tanggal', $tgl, 'after');
		$qry = $this->db->get('absensi');
		$row = $qry->result();
		return $row;
	}


	function EditRawAbsen($id)
	{



		$sql = $this->db->get_where('ts_absensi', array('id' => $id));
		$row = $sql->result();

		$status = $row[0]->status;
		if ($status == 0) {
			$this->db->where('id', $id);
			$this->db->set('status', 1);
			$this->db->update('ts_absensi');
			echo '<span class="badge badge-danger">KEL</span>';
		} else {
			$this->db->where('id', $id);
			$this->db->set('status', 0);
			$this->db->update('ts_absensi');
			echo '<span class="badge badge-success">MSK</span>';
		}

		return true;
	}
	function deleteRawAbsensi($id)
	{

		$this->db->where('id', $id);
		$this->db->delete('ts_absensi');
		return true;
	}


	function deleteDataShift($id_pegawai, $periode)
	{
		$sql = "DELETE FROM `shift_kerja` WHERE tanggal like '$periode%' AND id_pegawai= $id_pegawai";

		$this->db->query($sql);
		return true;
	}

	function deleteAbsenDL($id)
	{

		$this->db->where('id', $id);
		$this->db->delete('absensi_dl');
		return true;
	}

	function deleteAbsenIzinSakit($id)
	{

		$this->db->where('id', $id);
		$this->db->delete('absensi_izin');
		return true;
	}


	function getDataRekapAbsensiPegawai($id_pegawai)
	{
		$sql = "SELECT * FROM `ts_rekap_absensi` WHERE id_pegawai = $id_pegawai AND periode >= '2023-01' ORDER BY periode ASC";
		$qry = $this->db->query($sql);

		return $qry->result();
	}

	function cekDataRekapAbsensi($id_pegawai, $periode)
	{
		$sql = $this->db->get_where('ts_rekap_absensi', array('id_pegawai' => $id_pegawai, 'periode' => $periode));
		$row = $sql->result();

		if (empty($row)) {
			return 0;
		} else {
			$id = $row[0]->id;
			return $id;
		}
	}


	function insertDataCuti($data_cuti)
	{

		$this->db->insert_batch('absensi_cuti', $data_cuti);
		return true;
	}


	function insertDataRekapAbsensi($id_pegawai, $periode, $data_post)
	{

		$explod = explode("/", $data_post);

		$newData = array(
			'id_pegawai' => $id_pegawai,
			'periode' => $periode,
			'telat' => $explod[0],
			'pulang_awal' => $explod[1],
			'izin' => $explod[2],
			'sakit' => $explod[3],
			'cuti' => $explod[4],
			'alpha' => 0,
			'isoman' => 0,
			'dl_penuh' => $explod[7],
			'dl_awal' => $explod[5],
			'dl_akhir' => $explod[6],
			'status' => 0
		);

		$this->db->insert('ts_rekap_absensi', $newData);
		return true;
	}


	function updateDataRekapAbsensi($id, $data_post)
	{

		$explod = explode("/", $data_post);

		print_array($explod);

		$newData = array(
			'telat' => $explod[0],
			'pulang_awal' => $explod[1],
			'izin' => $explod[2],
			'sakit' => $explod[3],
			'cuti' => $explod[4],
			'alpha' => 0,
			'isoman' => 0,
			'dl_penuh' => $explod[7],
			'dl_awal' => $explod[5],
			'dl_akhir' => $explod[6]
		);

		$this->db->where('id', $id);
		$this->db->update('ts_rekap_absensi', $newData);
		return true;
	}


	function getShiftKerja()
	{
		$this->db->where('status_kerja', 'non_pns');
		$this->db->order_by('jam_masuk', 'ASC');
		$qry = $this->db->get('mst_shift_kerja');
		$row = $qry->result();
		return $row;
	}

	function pengajuanDinasLuarPegawai($id_validator = 0, $status = '')
	{

		echo 'ke halaman ini';

		$periode_bulan = $this->session->userdata('periode_bulan');
		$periode_tahun = $this->session->userdata('periode_tahun');


		if ($periode_bulan == '') {
			$bulan = date('m');
			$tahun = date('Y');
		} else {
			$bulan = $periode_bulan;
			$tahun = $periode_tahun;
		}
		$periode = $tahun . '-' . $bulan;
		$periode = date('Y-m', strtotime($periode));



		echo $periode;
		#	print_array($this->session->userdata);
		if ($id_validator == 0) {
			$and = "";
		} else {
			$and = "AND b.id_validator = $id_validator";
		}

		if ($status == 'Pending') {
			$AND2 = "AND status = 0";
		} elseif ($status == 'Disetujui') {
			$AND2 = "AND status = 1";
		} elseif ($status == 'Ditolak') {
			$AND2 = "AND status = 2";
		} else {
			$AND2 = "";
		}
		// $sql = "SELECT a.*, b.nama
		// FROM pengajuan_dinas_luar a
		// LEFT JOIN mst_pegawai b ON a.id_pegawai = b.id_pegawai WHERE status = 0 AND tanggal >= '2024-02-01' $and ";

		$sql = "SELECT a.*, b.nama
		FROM pengajuan_dinas_luar a
		LEFT JOIN mst_pegawai b ON a.id_pegawai = b.id_pegawai WHERE  tanggal LIKE '$periode%' $and $AND2";
		$qry = $this->db->query($sql);
		$row = $qry->result();


		echo $sql;
		return $row;
	}


	function insertAbsensiCuti($tgl_cuti, $pin, $alasan)
	{

		$cekAbsenExist = $this->Presensi_model->cekAbsenExist($tgl_cuti, $pin);


		if ($cekAbsenExist == false) {
			$newArray = array(
				'pin' => $pin,
				'tanggal' => $tgl_cuti,
				'shift' => 'OFF',
				'jam_masuk' => '00:00:00',
				'jam_pulang' => '00:00:00',
				'masuk' => 'CUTI',
				'pulang' => 'CUTI',
				'telat' => 0,
				'p_awal' => 0,
				'keterangan' => $alasan
			);

			$this->db->insert('tbl_absensi', $newArray);
		} else {

			$newArray = array(
				'shift' => 'OFF',
				'jam_masuk' => '00:00:00',
				'jam_pulang' => '00:00:00',
				'masuk' => 'CUTI',
				'pulang' => 'CUTI',
				'telat' => 0,
				'p_awal' => 0,
				'keterangan' => $alasan
			);

			$this->db->where('pin', $pin);
			$this->db->where('tanggal', $tgl_cuti);
			$this->db->update('tbl_absensi', $newArray);
		}
		return true;
	}

	function getIpaddressByPuskesmas($id_puskesmas, $ket = '')
	{

		$qry = $this->db->get_where('tbl_mesin_absensi', array('id_puskesmas' => $id_puskesmas, 'ket' => $ket));
		$row = $qry->result();
		$ip  = $row[0]->ip_address;
		return $ip;
	}

	function getDetPegawai($pin)
	{

		$qry = $this->db->get_where('mst_pegawai', array('pin' => $pin));
		$row = $qry->result();
		return $row;
	}

	function getdetPegawaiBYNIP($nip)
	{

		$qry = $this->db->get_where('mst_pegawai', array('nip' => $nip));
		$row = $qry->result();
		return $row;
	}


	function getRekapAbsensiPegawai($id_pegawai, $periode)
	{



		$qry = $this->db->get_where('ts_rekap_absensi', array('id_pegawai' => $id_pegawai, 'periode' => $periode));
		$row = $qry->result();
		return $row;
	}

	public function getShiftPegawai($id_pegawai, $tgl)
	{


		$qry = $this->db->get_where('shift_kerja', array('id_pegawai' => $id_pegawai, 'tanggal' => $tgl));
		$row = $qry->result();
		if (!empty($row)) {
			$shift = $row[0]->shift;
			return $shift;
		} else {
			return '';
		}
	}


	function detailShiftByKode($kode)
	{
		$qry = $this->db->get_where('mst_shift_kerja', array('kode_shift' => $kode));
		$row = $qry->result();

		return $row;
	}


	public function getDataAbsenRaw($pin, $tanggal = '2023-08')
	{

		$sql = "SELECT * FROM ts_import_absensi WHERE tanggal like '$tanggal%' AND pin = '$pin'";
		# echo $sql;
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}

	function insertDataAbsen($pin)
	{

		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		$periode = $tahun . '-' . $bulan;
		$periode = date('Y-m', strtotime($periode));

		$absen = $this->getDataAbsenRaw($pin,  $periode);

		for ($i = 0; $i < count($absen); $i++) {

			$datetime = $absen[$i]->tanggal;
			$status = $absen[$i]->status;

			$this->insertAbsensi($datetime, $pin, $status);
		}
		return true;
	}


	function insertAbsensi($datetime, $pin, $status)
	{
		$newArray = array(
			'tanggal' => $datetime,
			'pin' => $pin,
			'status' => $status
		);

		$this->db->insert('ts_absensi', $newArray);
		return true;
	}

	public function getAbsenMasuk($pin, $tanggal)
	{
		$tgl = date('Y-m-d', strtotime($tanggal));

		$sql = "SELECT tanggal FROM ts_absensi WHERE tanggal like '$tgl%' AND pin = '$pin' AND status = 0";

		$qry = $this->db->query($sql);
		$row = $qry->result();

		if (empty($row)) {
			$jam = '-';
		} else {
			$tgl = $row[0]->tanggal;
			$jam = date('H:i:s', strtotime($tgl));

			return $jam;
		}
	}






	public function getAbsenPulang($pin, $tanggal)
	{
		$tgl = date('Y-m-d', strtotime($tanggal));

		$sql = "SELECT tanggal FROM ts_absensi WHERE tanggal like '$tgl%' AND pin = '$pin' AND status = 1";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		if (empty($row)) {
			$jam = '-';
		} else {
			$tgl = $row[0]->tanggal;
			$jam = date('H:i:s', strtotime($tgl));

			return $jam;
		}
	}



	public function insertAbsenDl($tanggal, $jns_absensi, $id_pegawai, $keterangan)
	{

		$newData = array(
			'tanggal' => format_db($tanggal),
			'jns_dl' => $jns_absensi,
			'id_pegawai' => $id_pegawai,
			'keterangan' => $keterangan,
			'date_in' => date('Y-m-d H:i:s'),
		);


		$this->db->insert('absensi_dl', $newData);
		return true;
	}

	function insertAbsenIzinSakit($tanggal, $jns_absensi, $id_pegawai, $keterangan)
	{
		$newData = array(
			'tanggal' => format_db($tanggal),
			'jns_absen' => $jns_absensi,
			'id_pegawai' => $id_pegawai,
			'date_in' => date('Y-m-d H:i:s'),
			'keterangan' => $keterangan,
		);
		$success =  $this->db->insert('absensi_izin', $newData);
		return true;
	}


	public function insertJamAbsen($tgl, $jam_absen, $pin, $status)
	{

		if (strpos($jam_absen, ':') !== false) {
			$tanggal_jam_absen = $tgl . ' ' . $jam_absen;
		} else {

			if (strpos($jam_absen, '.') !== false) {
				$full = str_replace(".", ":", $jam_absen);
			} else {
				$hour = substr($jam_absen, 0, 2);

				$min = substr($jam_absen, 2, 2);
				$sec = substr($jam_absen, 4, 2);
				$full = $hour . ':' . $min . ':' . $sec;
			}



			$tanggal_jam_absen = $tgl . ' ' . $full;
		}


		$newData = array(
			'pin' => $pin,
			'tanggal' => $tanggal_jam_absen,
			'status' => $status
		);


		$this->db->insert('ts_absensi', $newData);

		return true;
	}

	public function getListMesin()
	{
		$qry = $this->db->get('tbl_mesin_absensi');
		$row = $qry->result();
		return $row;
	}

	public function detailMesin($serial_number)
	{
		$this->db->where('serial_number', $serial_number);
		$qry = $this->db->get('tbl_mesin_absensi');
		$row = $qry->result();
		return $row;
	}



	function insertUpdateMesinAbsensi()
	{
		$nama_mesin  = $this->input->post('nama_mesin');
		$ip_addr     = $this->input->post('ip_address');
		$sn          = $this->input->post('sn');
		$action    = $this->input->post('action');

		if ($action == '') {
			$new_data = array(
				'nama_mesin' => $nama_mesin,
				'serial_number' => $sn,
				'id_puskesmas' => 0,
				'ip_address' => $ip_addr
			);

			$this->db->insert('tbl_mesin_absensi', $new_data);
		} else {
			$new_data = array(
				'nama_mesin' => $nama_mesin,
				'serial_number' => $sn,
				'ip_address' => $ip_addr
			);

			$this->db->where('serial_number', $sn);
			$this->db->update('tbl_mesin_absensi', $new_data);
		}




		return true;
	}

	function updateStatusMesinAbsensi($ip_address, $statusMesin)
	{

		$this->db->where('ip_address', $ip_address);
		$this->db->set('status', $statusMesin);
		$this->db->update('tbl_mesin_absensi');
		return true;
	}


	function insertDataAbsensiImport($datetime, $pin, $status, $id_puskesmas)
	{


		$newArray = array(
			'tanggal' => $datetime,
			'pin' => $pin,
			'status' => $status,
			'id_puskesmas' => $id_puskesmas
		);


		$this->db->insert('ts_import_absensi', $newArray);

		return true;
	}



	function insertImport($datetime, $pin, $status)
	{


		$newArray = array(
			'tanggal' => $datetime,
			'pin' => $pin,
			'status' => $status
		);


		$this->db->insert('ts_absensi', $newArray);

		return true;
	}

	function insertAbsenCuti($id_pegawai, $tgl, $keterangan)
	{


		$newArray = array(
			'tanggal' => format_db($tgl),
			'id_pegawai' => $id_pegawai,
			'jns_cuti' => 1,
			'keterangan' => $keterangan
		);


		$this->db->insert('absensi_cuti', $newArray);

		return true;
	}
}
