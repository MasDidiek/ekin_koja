<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Master_model extends CI_Model
{
	function __construct()
	{
		parent::__construct();
	}

	function getDataCutiPerhari($tgl)
	{
		$tgl = format_db($tgl);

		$sql = "SELECT id FROM `ts_cuti` WHERE ('$tgl') between `tgl_dari` and `tgl_sampai` AND jns_cuti < 5 ORDER BY `ts_cuti`.`tgl_sampai` DESC ";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}

	function getDataCuti2($bln_tahun)
	{
		$sql = "SELECT * FROM `ts_cuti` WHERE tgl_dari like '$bln_tahun%' AND tgl_sampai like '$bln_tahun%' LIMIT 2  ";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}

	function getNipPegawai($id_pegawai)
	{
		$this->db->select('nip');
		$this->db->from('mst_pegawai');
		$this->db->where('id_pegawai', $id_pegawai);
		$query = $this->db->get();
		$row = $query->result();
		$nip = $row[0]->nip;
		return $nip;
	}

	function getDataListingTKD($no_rek, $periode){

		$this->db->select('id, nip, total_tkd, bpjs_kes');
		$query = $this->db->get_where('ts_listing_tkd', array('no_rekening'=> $no_rek, 'periode'=> $periode));
		$row = $query->result();
		return $row;
	}

	function masterQuery($select = '*', $table, $where, $id)
	{
		$this->db->select($select);
		$this->db->from($table);
		$this->db->where($where, $id);
		$query = $this->db->get();
		$row = $query->result();
		return $row;
	}


	// function getDetValidator($id_pegawai)
	// {

	// 	$sql = "SELECT a.nama, a.nip, b.keterangan
	// 	FROM mst_pegawai a LEFT JOIN validator b on a.id_pegawai = b.id_pegawai
	// 	WHERE a.id_pegawai = $id_pegawai";
	// 	$qry = $this->db->query($sql);
	// 	$row = $qry->result();
	// 	return $row;
	// }


	function getKapuscam(){
		$this->db->where('jabatan', 'kapuskec');
		$qry = $this->db->get('mst_validator');
		$row = $qry->result();
		
		return $row;
	}
	function getDetValidator($id_validator)
	{
		$this->db->where('id_validator', $id_validator);
		$qry = $this->db->get('mst_validator');
		$row = $qry->result();
		return $row;
	}



	function getListKinerjaPegawaiPerhari($id_pegawai, $tgl)
	{

		$sql = "SELECT a.*, b.nama_kegiatan, b.waktu
		FROM `ts_kinerja` a LEFT JOIN mst_kegiatan b on a.id_kegiatan = b.id
		WHERE `id_pegawai` = $id_pegawai and tgl = '$tgl' ORDER BY jam_mulai ASC";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}



	function getTotalJamkerjaPerbulan($bulan, $tahun)
	{

		$datajamKerja   = $this->Ekin_model->select_in('mst_hari_kerja', 'jumlah_hari, jam_kerja_perhari', "WHERE bulan = $bulan AND tahun = '$tahun' ");
		$jamKerja 	    = $datajamKerja[0]->jam_kerja_perhari;
		$jumlah_hari    = $datajamKerja[0]->jumlah_hari;
		$totalJam       = $jamKerja * $jumlah_hari;
		return $totalJam;
	}

	function getInputanPerbulan($id_pegawai, $periode)
	{

		$sql = "SELECT a.id_kegiatan, a.volume, b.waktu, (a.volume*b.waktu) as volume_harian
		FROM ts_kinerja a LEFT JOIN mst_kegiatan b ON a.id_kegiatan = b.id
		WHERE id_pegawai = $id_pegawai AND tgl LIKE '$periode%' ";

		$qry = $this->db->query($sql);
		$row = $qry->result();

		$total = 0;
		for ($a = 0; $a < count($row); $a++) {
			$volume_harian = $row[$a]->volume_harian;

			$total = $total + $volume_harian;
		}

		return $total;
	}

	function getNamaValidator($id_validator)
	{


		$this->db->select('nama');
		$this->db->from('mst_validator');
		$this->db->where('id_validator', $id_validator);
		$query = $this->db->get();
		$row = $query->result();
		$nama = $row[0]->nama;
		return $nama;
	}



	function getPegawaiByNip($nip)
	{
		$this->db->select('id_pegawai, nama');
		$this->db->from('mst_pegawai');
		$this->db->where('nip', $nip);
		$query = $this->db->get();
		$row = $query->result();

		return $row;
	}



	function getPegawaiByNama($nama)
	{
		$this->db->select('id_pegawai, nama');
		$this->db->from('mst_pegawai');
		$this->db->where('nama', $nama);
		$query = $this->db->get();
		$row = $query->result();

		return $row;
	}


	function getValidator()
	{


		$this->db->select('*');
		$this->db->from('validator');
		$this->db->where('id_puskesmas !=', 0);
		$this->db->order_by('id_puskesmas', 'ASC');
		$query = $this->db->get();
		$row = $query->result();
		return $row;
	}



	function getGajiPokok($id_masa_kerja, $pendidikan)
	{
		$sql = "SELECT jumlah FROM mst_gaji WHERE id_masa_kerja = $id_masa_kerja AND id_pendidikan = $pendidikan AND id_status = 4";
		$query = $this->db->query($sql);
		$row = $query->result();

		$jumlah = $row[0]->jumlah;

		return $jumlah;
	}


	function getNamaShift($shift)
	{
		$this->db->select('name');
		$this->db->from('mst_shift_kerja');
		$this->db->where('shift', $shift);
		$query = $this->db->get();
		$row = $query->result();
		$name = $row[0]->name;
		return $name;
	}


	function masa_kerja()
	{
		$this->db->select('*');
		$this->db->from('mst_masa_kerja');
		$query = $this->db->get();
		$row = $query->result();

		return $row;
	}


	function getGolonganMasaKerja($id)
	{
		$this->db->select('*');
		$this->db->from('mst_masa_kerja');
		$this->db->where('id', $id);
		$query = $this->db->get();
		$row = $query->result();
		$masa_kerja = $row[0]->masa_kerja;
		return $masa_kerja;
	}

	function getSidikJari($kode_peg)
	{

		$this->db->select('id');
		$this->db->from('mst_sidik_jari');
		$this->db->where('pin', $kode_peg);
		$query = $this->db->get();
		$row = $query->num_rows();
		return $row;
	}


	function getDataLaporan($bulan, $tahun, $sort_by = '')
	{
		$this->db->select('*');
		$this->db->from('ts_temp_tkd');
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);
		if ($sort_by != '') {
			$expl = explode('-', $sort_by);
			$sort = $expl[0];
			$by   = $expl[1];
			$this->db->order_by($sort, $by);
		}

		$query = $this->db->get();
		$row = $query->result();
		return $row;
	}

	function getPegawaiPerBagian($id_puskesmas, $id_bagian)
	{
		$this->db->select('id_pegawai, nama, nip');
		$query = $this->db->get_where('mst_pegawai', array('id_puskesmas' => $id_puskesmas, 'id_bagian' => $id_bagian), 100, 0);
		$row = $query->result();
		return $row;
	}


	function getRakapAbsensi($id_pegawai, $periode)
	{

		$db2 = $this->load->database('database2', TRUE);

		//$query = $this->db->get_where('ts_rekap_absensi', array('id_pegawai' => $id_pegawai, 'bulan' => $bulan, 'tahun' => $tahun), 200, 0);
		///$row   = $query->result();

		$qry = $db2->get_where('rekap_absensi', array('id_pegawai' => $id_pegawai, 'periode' => $periode));
		$row = $qry->result();


		if (!empty($row)) {
			$pc 		= $row[0]->pulang_awal;
			$alpa 		= $row[0]->alpha;
			$cuti 		= $row[0]->cuti;
			$sakit 	    = $row[0]->sakit;
			$izin 		= $row[0]->izin;

			$totalTelat 	  = $row[0]->telat;
			$positif_covid 	  = $row[0]->isoman;

			$menitSakit       = $sakit * 300;
			$menitIzin        = $izin * 300;

			$menitCuti   	  = $cuti * 300;
			$menitPDP   	  = $positif_covid * 300;

			$menitPenambah    = $menitCuti + $menitPDP;
			$menit_pengurang  = $menitSakit + $menitIzin + $pc + $totalTelat;
		} else {
			$pc 		= 0;
			$cuti 		= 0;
			$sakit 	    = 0;
			$izin 		= 0;

			$totalTelat 	= 0;
			$menit_pengurang  = 0;
			$alpa 		= 0;
			$positif_covid 		= 0;
			$menitPenambah = 0;
		}


		$newArray = array(
			'pc' => $pc,
			'cuti' => $cuti,
			'sakit' => $sakit,
			'izin' => $izin,
			'alpa' => $alpa,
			'pdp' => $positif_covid,
			'dl' => 0,
			'totalTelat' => $totalTelat,
			'menit_pengurang' => $menit_pengurang,
			'menit_penambah' => $menitPenambah,
		);
		return $newArray;
	}


	function getDatahariKerja()
	{

		$this->db->from('mst_hari_kerja');
		$this->db->order_by('id', 'DESC');
		$this->db->where('tahun', '2021');
		$query = $this->db->get();
		$row = $query->result();
		return $row;
	}


	function getDatahariLibur()
	{

		$this->db->from('ts_hari_libur');
		$this->db->order_by('id', 'DESC');
		$this->db->where('tgl >=', '2021-01-01');
		$query = $this->db->get();
		$row = $query->result();
		return $row;
	}

	function getDataSidikJari($id_pegawai)
	{


		$this->db->select('*');
		$this->db->from('mst_sidik_jari');
		$this->db->where('id_pegawai', $id_pegawai);
		$query = $this->db->get();
		$row = $query->result();
		return $row;
	}

	function cekStatusKerjaPegawai($id_pegawai)
	{

		$this->db->select('status_kerja');
		$this->db->from('mst_pegawai');
		$this->db->where('id_pegawai', $id_pegawai);
		$query = $this->db->get();
		$row = $query->result();

		$status_kerja = $row[0]->status_kerja;
		return $status_kerja;
	}
	function getListJabatan()
	{
		$sql = "SELECT a.jabatan as id_jabatan , b.nama
		FROM mst_pegawai a
		LEFt JOIN mst_jabatan b ON a.jabatan = b.id
		GROUP BY a.jabatan ORDER BY a.jabatan ASC";
		$query = $this->db->query($sql);
		$row = $query->result();
		return $row;
	}

	function getAllPegawai()
	{
		$sql = "SELECT id_pegawai, nama FROM mst_pegawai WHERE status_pegawai = 2 AND status_kerja != 2";
		$query = $this->db->query($sql);
		$row = $query->result();
		return $row;
	}

	function getDataPegNonValidator()
	{
		$sql = "SELECT a.nama, b.nama AS jabatan, a.id_pegawai, a.nip, a.tgl_masuk, a.id_puskesmas as puskesmas
		FROM mst_pegawai a
		LEFt JOIN mst_jabatan b ON a.jabatan = b.id
		WHERE id_validator = 0  AND status_pegawai = 2 AND status_kerja != 2
		GROUP BY a.jabatan ORDER BY a.jabatan ASC";
		$query = $this->db->query($sql);
		$row = $query->result();
		return $row;
	}


	function getCapaianPegawai($id_pegawai, $bulan, $tahun)
	{
		//echo 'bulan '.$bulan.' - '.$tahun;

		$this->db->select('*');

		$this->db->from('ts_temp_tkd');

		$this->db->where('bulan', $bulan);

		$this->db->where('tahun', $tahun);

		$this->db->where('id_pegawai', $id_pegawai);

		$query = $this->db->get();

		$row = $query->result();

		return $row;
	}



	function getListPendidikan()

	{

		$this->db->select('*');

		$this->db->from('mst_pendidikan');

		$this->db->order_by('id', 'ASC');

		$query = $this->db->get();

		$row = $query->result();

		return $row;
	}





	function getListPegawaiByJabatan($id_jabatan)

	{



		$this->db->select('nama, jabatan, nip, id_pegawai');

		$this->db->from('mst_pegawai');

		$this->db->where('jabatan', $id_jabatan);

		$this->db->where('status_pegawai', 2);

		$this->db->order_by('nama', 'ASC');

		$query = $this->db->get();

		$row = $query->result();

		return $row;
	}





	function getNamaPegawai($id_pegawai)
	{


		$this->db->select('nama');
		$this->db->from('mst_pegawai');
		$this->db->where('id_pegawai', $id_pegawai);
		$query = $this->db->get();
		$row = $query->result();
		$nama = $row[0]->nama;
		return $nama;
	}



	function getNamaPuskesmas($id_puskesmas)
	{

		$this->db->select('nama');
		$this->db->from('mst_puskesmas');
		$this->db->where('id_puskesmas', $id_puskesmas);
		$query = $this->db->get();
		$row = $query->result();
		$nama = $row[0]->nama;
		return $nama;
	}



	function getNamaJabatan($id_jabatan)
	{

		$this->db->select('nama');
		$this->db->from('mst_jabatan');
		$this->db->where('id', $id_jabatan);
		$query = $this->db->get();
		$row = $query->result();
		$nama = $row[0]->nama;
		return $nama;
	}

	function getListPegawai($offset)

	{

		$sql = "SELECT a.id_pegawai, a.photo,  a.nama, a.nip, a.rumpun, a.tgl_masuk, b.nama as jabatan, c.nama as puskesmas

			    FROM mst_pegawai a

				LEFT JOIN mst_jabatan b ON a.jabatan = b.id

				LEFT JOIN mst_puskesmas c ON a.id_puskesmas = c.id_puskesmas ORDER BY a.nama ASC LIMIT 25 OFFSET $offset";

		$qry = $this->db->query($sql);

		$row = $qry->result();

		return $row;
	}



	function getListPegawaiNonPNS($offset)

	{

		$sql = "SELECT a.id_pegawai, a.id_puskesmas, a.photo, a.jabatan as id_jabatan, a.pendidikan as id_pendidikan, a.status_k, a.nama, a.nip, a.rumpun, a.tgl_masuk, b.nama as jabatan, c.nama as puskesmas

			    FROM mst_pegawai a

				LEFT JOIN mst_jabatan b ON a.jabatan = b.id

				LEFT JOIN mst_puskesmas c ON a.id_puskesmas = c.id_puskesmas WHERE status_pegawai = 2 AND status_kerja <> 2  ORDER BY a.jabatan ASC LIMIT 1000 OFFSET $offset";

		$qry = $this->db->query($sql);

		$row = $qry->result();

		return $row;
	}



	function getDataPegawai($limit = 100, $offset = 0)

	{

		$sql = "SELECT a.*, b.nama AS jabatan, c.pendidikan, d.nama AS puskesmas, e.masa_kerja,  a.masa_kerja_detail
		FROM mst_pegawai a
		LEFT JOIN mst_jabatan b ON a.jabatan=b.id
		LEFT JOIN mst_pendidikan c ON a.pendidikan=c.id
		LEFT JOIN mst_puskesmas d ON a.id_puskesmas =d.id_puskesmas
		LEFT JOIN mst_masa_kerja e ON a.masa_kerja =e.id
		WHERE nip <> '001' AND status_pegawai = 2   AND status_kerja <>  2
		order by a.jabatan ASC, tgl_masuk ASC  LIMIT $limit OFFSET $offset";

		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}



	function detailPegawai($id_pegawai)
	{

		$sql = "SELECT a.*, b.nama as jabatan, c.nama as puskesmas, d.pendidikan
			    FROM mst_pegawai a
				LEFT JOIN mst_jabatan b ON a.jabatan = b.id
				LEFT JOIN mst_puskesmas c ON a.id_puskesmas = c.id_puskesmas
				LEFT JOIN mst_pendidikan d ON a.pendidikan=d.id
				WHERE id_pegawai = $id_pegawai";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}



	function getListLaporanTKD($limit = 100, $offset = 0)

	{



		$sql = "SELECT a.nama, a.nip, a.jabatan, a.no_ktp, a.npwp, a.no_rekening, b.nama AS jabatan, a.tgl_masuk, c.*

		FROM mst_pegawai a

		LEFT JOIN mst_jabatan b ON a.jabatan=b.id

		LEFT JOIN perhitungan_tkd c ON a.id_pegawai =c.id_pegawai

		WHERE nip <> '001' AND status_pegawai = 2  AND status_kerja <> 2

		GROUP BY a.nip

		order by a.jabatan ASC, a.tgl_masuk ASC  LIMIT $limit OFFSET $offset";



		//echo $sql;

		$qry = $this->db->query($sql);

		$row = $qry->result();

		return $row;
	}





	function dataDetailGajiTKD($id_pegawai)

	{



		$sql = "SELECT a.nama, a.nip, a.jabatan, a.no_ktp, a.npwp, a.no_rekening, b.nama AS jabatan, a.tgl_masuk, c.*

		FROM mst_pegawai a

		LEFT JOIN mst_jabatan b ON a.jabatan=b.id

		LEFT JOIN perhitungan_tkd c ON a.id_pegawai =c.id_pegawai

		WHERE  a.id_pegawai = $id_pegawai";



		//echo $sql;

		$qry = $this->db->query($sql);

		$row = $qry->result();

		return $row;
	}





	function getPenilaianPerilaku($id_pegawai, $bulan, $tahun)

	{



		$WHERE 			  = "WHERE id_pegawai = $id_pegawai AND periode_bulan = $bulan AND periode_tahun = $tahun";

		$getDataPenilaian = $this->Ekin_model->select_in('penilaian_perilaku', 'sum(poin) as total', $WHERE);

		$total_penilaian  = $getDataPenilaian[0]->total;



		if ($total_penilaian == '') {

			$perilaku = 0;
		} else {

			$perilaku = ($total_penilaian / 250) * 10; //perilaku

		}



		return $perilaku;
	}



	function countTotalInputKinerja($id_pegawai, $tgl_dari, $tgl_sampai, $status = 0)
	{
		if ($status == 0) {
			$AND = '';
		} else {
			$AND = "AND status = $status";
		}
		$sql = " SELECT a.volume, b.waktu FROM `ts_kinerja` a LEFT JOIN mst_kegiatan b ON a.id_kegiatan = b.id
		WHERE id_pegawai = $id_pegawai AND tgl >= '$tgl_dari' AND tgl <= '$tgl_sampai'  $AND ";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		$totalInput = 0;
		for ($a = 0; $a < count($row); $a++) {
			$vol         = $row[$a]->volume;
			$waktu       = $row[$a]->waktu;
			$volumeTotal = $vol * $waktu;
			$totalInput  = $totalInput + $volumeTotal;
		}
		return $totalInput;
	}



	function getPuskesmasRB()
	{

		$this->db->select('*');
		$this->db->from('mst_puskesmas');
		$this->db->where('rb', 1);
		$this->db->order_by('id_puskesmas', 'ASC');
		$query = $this->db->get();
		$row = $query->result();
		return $row;
	}



	function getAllMenu()
	{

		$this->db->select('*');
		$this->db->from('mst_menu');
		$this->db->order_by('sort', 'ASC');
		$query = $this->db->get();
		$row = $query->result();
		return $row;
	}



	function getMainMenu()
	{

		$this->db->select('*');
		$this->db->from('mst_menu');
		$this->db->where('parent_id', 0);
		$this->db->order_by('sort', 'ASC');
		$query = $this->db->get();
		$row = $query->result();
		return $row;
	}

	function getSubMenu($parent_id)
	{

		$this->db->select('*');
		$this->db->from('mst_menu');
		$this->db->where('parent_id', $parent_id);
		$this->db->order_by('sort', 'ASC');
		$query = $this->db->get();
		$row = $query->result();

		return $row;
	}





	function getMenuName($menu_id)
	{

		$this->db->select('*');
		$this->db->from('mst_menu');
		$this->db->where('menu_id', $menu_id);
		$query = $this->db->get();
		$row = $query->result();
		$menu_name = $row[0]->menu_name;
		return $menu_name;
	}

	function cekUserGroupAkses($menu_id, $usergroup_id)
	{
		$this->db->select('id');
		$this->db->from('usergroupmenu');
		$this->db->where('id_menu', $menu_id);
		$this->db->where('id_group', $usergroup_id);
		$query = $this->db->get();
		$row = $query->result();

		if (!empty($row)) {
			$id = $row[0]->id;
		} else {
			$id = 0;
		}
		return $id;
	}

	function getUserInGroup($usergroup_id)
	{

		$this->db->select('nama, nip, id_pegawai, usergroup');
		$this->db->from('mst_pegawai');
		$this->db->where('usergroup', $usergroup_id);
		$query = $this->db->get();
		$row = $query->result();
		return $row;
	}



	function getMenu($usergroup)
	{
		$sql = "SELECT a.id, b.*
				FROM usergroupmenu a
				LEFT JOIN mst_menu b ON a.id_menu = b.menu_id
				WHERE id_group = $usergroup AND parent_id = 0
				ORDER BY sort  ASC";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		//echo $sql;
		//print_array($row);

		return $row;
	}



	function getListUserGroup()
	{
		$this->db->select('*');
		$this->db->from('usergroup');
		$this->db->order_by('usergroup_id', 'ASC');
		$query = $this->db->get();
		$row = $query->result();

		return $row;
	}


	function getNilaiAktifitas($id_pegawai, $bulan, $tahun)
	{
		$dataKinerja = $this->Ekin_model->getListKinerjaPegawai($id_pegawai, $bulan, $tahun);
		$hasilTotal       = 0;
		$hasilTotalValid  = 0;
		$hasilTotalReject = 0;

		for ($a = 0; $a < count($dataKinerja); $a++) {
			$volume  = $dataKinerja[$a]->volume;
			$waktu   = $dataKinerja[$a]->waktu;
			$status  = $dataKinerja[$a]->status;
			$total_volume = $volume * $waktu;
			//yg disetujui
			if ($status == 1) {
				$totalValid = $volume * $waktu;
				$hasilTotalValid = $hasilTotalValid + $totalValid;
			}

			if ($status == 2) {
				$totalReject = $volume * $waktu;
				$hasilTotalReject = $hasilTotalReject + $totalReject;
			}

			$hasilTotal = $hasilTotal + $total_volume;
		}

		return $hasilTotalValid;
	}







	function getTotalJamKerja($bulan, $tahun)

	{

		$hariKerja  = $this->getJumlahHariKerja($bulan, $tahun);

		$jamKerja 	   = $hariKerja[0]->jam_kerja_perhari;

		$jumlah_hari   = $hariKerja[0]->jumlah_hari;

		$totalJam      = $jamKerja * $jumlah_hari;



		return $totalJam;
	}





	function getlastAbsen($id_pegawai)

	{

		$sql = "SELECT tanggal from ts_absensi where id_pegawai = '$id_pegawai' ORDER BY tanggal DESC";

		$qry = $this->db->query($sql);

		$row = $qry->result();



		if (count($row) == 0) {

			$tanggal = 0;
		} else {

			$tgl = $row[0]->tanggal;

			$jam = date('H:i:s', strtotime($tgl));





			$tanggal = format_semi($tgl) . ' &nbsp; ' . $jam;
		}

		return $tanggal;
	}







	function getJumlahPegawai()

	{

		$this->db->select('id_pegawai');

		$this->db->from('mst_pegawai');

		$this->db->where('status_pegawai', 2);

		$this->db->where('status_kerja < 2');



		$query = $this->db->get();

		$row = $query->num_rows();

		return $row;
	}



	function num_data($id_validator)

	{

		$this->db->select('id_pegawai');

		$this->db->from('mst_pegawai');

		$this->db->where('status_pegawai', 2);

		$this->db->where('id_validator', $id_validator);

		$query = $this->db->get();

		$row = $query->num_rows();

		return $row;
	}


	function getMasterDataEdit($table, $id)
	{
		$this->db->select('*');
		$this->db->from($table);
		$this->db->where('id', $id);
		$query = $this->db->get();
		$row = $query->result();
		return $row;
	}



	function getDataEdit($id)
	{
		$this->db->select('*');
		$this->db->from('mst_kegiatan');
		$this->db->where('id', $id);
		$query = $this->db->get();
		$row = $query->result();
		return $row;
	}


	
	function getDataEditValidator($id)
	{
		$this->db->from('mst_validator');
		$this->db->where('id_validator', $id);
		$query = $this->db->get();
		$row = $query->result();
		return $row;
	}




	function getTglMasukPegawai($id_pegawai)

	{

		$this->db->select('tgl_masuk');

		$this->db->from('mst_pegawai');

		$this->db->where('id_pegawai', $id_pegawai);

		$query = $this->db->get();

		$row = $query->result();



		$tgl_masuk = $row[0]->tgl_masuk;



		return $tgl_masuk;
	}





	function num_aktifitas()

	{

		$this->db->select('*');

		$this->db->from('mst_kegiatan');

		$query = $this->db->get();

		$row = $query->num_rows();

		return $row;
	}



	function getDataListAktifitas($limit, $offset)

	{

		$this->db->select('*');

		$this->db->from('mst_kegiatan');

		$this->db->limit($limit, $offset);

		$this->db->order_by('nama_kegiatan', 'ASC');

		$query = $this->db->get();

		$row = $query->result();



		return $row;
	}







	function getDataListPegawai($id_validator, $limit, $offset)
	{
		$this->db->select('nama, nip, id_pegawai');
		$this->db->from('mst_pegawai');
		$this->db->where('status_pegawai', 2);
		$this->db->where('status_kerja !=', 2);
		$this->db->where('id_validator', $id_validator);
		$this->db->limit($limit, $offset);
		$this->db->order_by('nama', 'ASC');
		$query = $this->db->get();
		$row = $query->result();

		return $row;
	}





	function insertTS_absensi($tanggal, $nip, $transaksi)

	{



		$data = array(

			'tanggal' => $tanggal,

			'id_pegawai' => $nip,

			'transaksi' =>  $transaksi,

			'tgl_upload' => date('Y-m-d H:i:s'),

			'status' => 1,

			'id_puskesmas' => 1,



		);





		$this->db->insert('ts_absensi', $data);



		return true;
	}



	function getIDPegawai($nama)

	{



		$sql = "SELECT id_pegawai FROM mst_pegawai WHERE nama like '%$nama%' limit 1";

		$query = $this->db->query($sql);

		$row = $query->result();

		return $row;
	}





	function getDataRekapLaporan($bulan = '', $tahun = '', $orderby = '')

	{

		$sql = "SELECT a.*, b.nama,b.nip, b.nip, tgl_masuk, no_rekening, gaji, npwp, c.nama as jabatan

				FROM ts_rekap_tkd a

				LEFT JOIN mst_pegawai b ON a.id_pegawai = b.id_pegawai

				LEFT JOIN mst_jabatan c ON b.jabatan = c.id

				WHERE bulan = '$bulan' AND tahun = '$tahun' order by b.jabatan ASC, b.tgl_masuk ASC";

		$query = $this->db->query($sql);

		$row = $query->result();

		return $row;
	}

	function cekIDRekap($id_pegawai, $bulan, $tahun)
	{
		$sql = "SELECT id FROM ts_rekap_tkd WHERE id_pegawai = $id_pegawai AND bulan = '$bulan' AND tahun = '$tahun'";

		//echo $sql;
		$query = $this->db->query($sql);
		$row = $query->result();
		return $row;
	}



	function getPerhitunganTKD($nip)
	{
		$this->db->select('*');
		$this->db->from('mst_gaji');
		$this->db->where('nip', $nip);
		$query = $this->db->get();
		$row = $query->result();
		return $row;
	}


	function getDetPegawai($id_pegawai)
	{
		$query    = $this->db->get_where('mst_pegawai', array('id_pegawai' => $id_pegawai), 1, 0);
		$row      = $query->result();
		return $row;
	}

	function getPoinPerilaku($id_pegawai, $bulan, $tahun)
	{

		if (strlen($bulan) == 1) {
			$bulan = '0' . $bulan;
		}

		$periode = $tahun . '-' . $bulan;

		echo 'id_pegawai = '.$id_pegawai.' - '.$periode;

		//echo $periode;

		$this->db->select('total_perilaku');
		$this->db->from('ts_rekap_penilaian_kinerja');
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('periode', $periode);

		$query            = $this->db->get();
		$row              = $query->result();

		if (count($row) == 0) {
			$total_penilaian = 0.0;
		} else {
			$total_penilaian  = $row[0]->total_perilaku;
		}


		return $total_penilaian;
	}




	function getPajakpph21($nip, $periode){

		$this->db->select('pph21');
		$query = $this->db->get_where('ts_listing_tkd', array('nip'=> $nip, 'periode'=> $periode));
		$row      = $query->result();
		if(!empty($row)){
			$pph21    = $row[0]->pph21;
		}else{
			$pph21    = 0;
		}
		

		return $pph21;
	}


	function getDataTKD($id_pegawai)
	{

		$this->db->select('*');
		$this->db->from('perhitungan_tkd');
		$this->db->where('id_pegawai', $id_pegawai);
		$query = $this->db->get();
		$row      = $query->result();
		return $row;
	}



	public function getListValidator()
	{
		#$this->db->get('mst_validator');
		$query = $this->db->get('mst_validator');
		$row = $query->result();
		return $row;
	} //end function

	public function getJumlahHariKerja($bulan, $tahun)

	{

		$query    = $this->db->get_where('mst_hari_kerja', array('bulan' => $bulan, 'tahun' => $tahun), 1, 0);
		$row = $query->result();
		return $row;
	} //end function



	function cekPassword($id_pegawai, $password)

	{

		$query    = $this->db->get_where('mst_pegawai', array('id_pegawai' => $id_pegawai, 'password' => $password), 1, 0);

		$row      = $query->result();

		$num_rows = $query->num_rows();



		if ($num_rows == 0) {

			return false;
		} else {

			return true;
		}
	}



	function getTotalCapaian($id_pegawai, $bulan, $tahun)

	{

		$sql = "SELECT `tgl`, `jns_kegiatan`, `id_kegiatan`, status, a.volume,  b.waktu, SUM(a.volume*b.waktu)as total

FROM ts_kinerja a LEFT JOIN mst_kegiatan b on a.id_kegiatan = b.id

WHERE id_pegawai = $id_pegawai AND year(tgl) = '$tahun' AND month(tgl) = '$bulan' AND status = 1";

		$qry = $this->db->query($sql);

		$row = $qry->result();

		$capaian = $row[0]->total;





		return $capaian;
	}



	function getNamaCuti($id)

	{



		$this->db->select('*');

		$this->db->from('mst_cuti');

		$this->db->where('id', $id);

		$query = $this->db->get();

		$row      = $query->result();





		$nama = $row[0]->nama;



		return $nama;
	}

	function getHistoryCutiPegawai($id_pegawai)
	{
		$this->db->order_by('tgl_dari', 'DESC');
		$this->db->from('ts_cuti');
		$this->db->where('id_pegawai', $id_pegawai);
		$query = $this->db->get();
		$row      = $query->result();
		return $row;
	}


	function getMasterCutiPegawai($id_pegawai)
	{
		$this->db->select('*');
		$this->db->from('mst_cuti_pegawai');
		$this->db->where('id_pegawai', $id_pegawai);
		$query = $this->db->get();
		$row      = $query->result();
		return $row;
	}


	function getCutiCancel()
	{
		$tahunIni = '2021-01-01';
		$this->db->select('id');
		$this->db->from('ts_cuti');
		$this->db->where('tgl_dari >=', $tahunIni);
		$this->db->where('status', 3);
		$query = $this->db->get();
		$row      = $query->result();
		return $row;
	}

	//AND b.id_validator = '$id_validator'

	function getPengajuanCuti($id_validator)
	{
		if ($id_validator == 355) {
			$AND_validator = "";
		} else {
			$AND_validator = " AND b.id_validator = '$id_validator'";
		}

		$today = '2021-01-01';
		$sql = "SELECT a.*, b. nama, b.jabatan
	            FROM ts_cuti a
	            LEFT JOIN mst_pegawai b ON a.id_pegawai = b.id_pegawai
				WHERE tgl_dari >= '$today' AND a.status = 0 $AND_validator
				ORDER BY a.tgl DESC";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}


	function getCutiValid($id_validator)
	{
		/*
		if($id_validator == 272)
		{
			$AND_validator = "";
		}else{
			$AND_validator = " AND b.id_validator = '$id_validator'";
		}
*/

		$AND_validator = "";
		$today = '2021-01-01';
		$sql = "SELECT a.*, b. nama, b.jabatan
	            FROM ts_cuti a
	            LEFT JOIN mst_pegawai b ON a.id_pegawai = b.id_pegawai
				WHERE tgl_dari >= '$today' AND a.status = 1 $AND_validator
				ORDER BY a.tgl DESC";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}



	function getDataListCutiCancel($id_validator)
	{

		if ($id_validator == 272) {
			$AND_validator = "";
		} else {
			$AND_validator = " AND b.id_validator = '$id_validator'";
		}

		$today = '2021-01-01';
		$sql = "SELECT a.*, b. nama, b.jabatan
	            FROM ts_cuti a
	            LEFT JOIN mst_pegawai b ON a.id_pegawai = b.id_pegawai
				WHERE tgl_dari >= '$today' AND a.status = 3 $AND_validator
				ORDER BY a.tgl DESC";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}





	function getDataCuti($id_validator)
	{
		if ($id_validator == 272) {
			$AND_validator = "";
		} else {
			$AND_validator = " AND b.id_validator = '$id_validator'";
		}



		$today = '2020-08-01';

		$sql = "SELECT a.*, b. nama, b.jabatan
	            FROM ts_cuti a
	            LEFT JOIN mst_pegawai b ON a.id_pegawai = b.id_pegawai
				WHERE tgl_dari >= '$today' AND a.status < 4 $AND_validator
				ORDER BY a.tgl DESC";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}



	function countCutiPending($id_validator)
	{

		$today = date('Y-m-d');
		$sql = "SELECT id  FROM ts_cuti WHERE tgl_dari >= '$today' AND status = 0 ";
		$qry = $this->db->query($sql);
		$row = $qry->num_rows();
		return $row;
	}

	function getDataCutiAll()
	{
		$sql = "SELECT a.*, b. nama
	            FROM ts_cuti a
	            LEFT JOIN mst_pegawai b ON a.id_pegawai = b.id_pegawai
				WHERE tgl >= '2019-11-01' ORDER BY a.id DESC";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}

	function getAbsenMasuk($kode_pegawai, $bulan, $tahun)
	{
		$sql = "SELECT tanggal FROM ts_absensi WHERE id_pegawai = '$kode_pegawai' AND month(tanggal) = '$bulan' AND year(tanggal) = '$tahun' ORDER BY tanggal ASC";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}

	function insertHitungTelat($id_pegawai, $date_absen)
	{
		$split = explode(" ", $date_absen);
		$tgl_absen   = $split[0];
		$jam_absen   = $split[1];
		$jam_masuk = '07:30:00';
		$cekAbsen = $this->cekAbsen($id_pegawai, $tgl_absen);

		if ($cekAbsen == 0) {
			$telat = $this->hitung_telat($jam_absen, 1);
			$dataInsert = array(
				'id_pegawai' => $id_pegawai,
				'tanggal_absen' => $tgl_absen,
				'jam_absen' => $jam_absen,
				'jam_masuk' => $jam_masuk,
				'telat' => $telat

			);
			$this->db->insert('hitung_telat', $dataInsert);
		}
	}

	function UpdateTotalTelat($id_pegawai, $bulan, $tahun, $totalTelat)
	{
		$sql = "UPDATE rekap_absensi SET terlambat = $totalTelat WHERE id_pegawai = '$id_pegawai' AND tahun = '$tahun' AND bulan = '$bulan'";
		$qry = $this->db->query($sql);
		return  true;
	}

	function cekAbsen($id_pegawai, $tgl_absen)
	{
		$sql = "SELECT id FROM hitung_telat WHERE id_pegawai = '$id_pegawai' AND tanggal_absen = '$tgl_absen'";
		$qry = $this->db->query($sql);
		$num = $qry->num_rows();
		return $num;
	}
	function getDataTelat($id_pegawai, $bulan, $tahun)
	{
		$sql = "SELECT sum(telat) as total_telat FROM hitung_telat WHERE id_pegawai = '$id_pegawai'
		 AND month(tanggal_absen) = '$bulan'
		 AND year(tanggal_absen) = '$tahun'";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		$telat = $row[0]->total_telat;
		return $telat;
	}
	function hitungPC($jamAbsen, $jamPulang)
	{
		$explod1 = explode(":", $jamAbsen);
		$explod2 = explode(":", $jamPulang);
		$jam01   = $explod1[0]; //jam
		$menit01 = $explod1[1]; //menit
		$jam02   = $explod2[0]; //jam
		$menit02 = $explod2[1]; //menit
		if ($jam01 < $jam02) // klo jam absen kurang dari jam pulang
		{

			$menit = 60 - $menit01;

			if ($jam01 == 15) {

				$pc = $menit;
			} elseif ($jam01 == 14) {

				$pc = 60 + $menit;
			} elseif ($jam01 == 13) {

				$pc = 120 + $menit;
			} elseif ($jam01 == 12) {

				$pc = 180 + $menit;
			} else {

				$pc = 300;
			}
		} else {

			$pc = 0;
		}

		return $pc;
	}

	function hitung_telat($jam_absen_masuk, $shift = 9)
	{
		//echo '<br> model:'.$jam_absen_masuk.'<p>&nbsp;</p>';
		$split = explode(":", $jam_absen_masuk);
		$jam   = $split[0];
		$menit = $split[1];
		$jamKerjaShift = $this->master_model->getJamKerjaShift($shift);
		$jamMasuk  = $jamKerjaShift[0];
		$jamKeluar = $jamKerjaShift[1];
		if ($jamMasuk == 'off') {

			$telat = 0;
		} else {

			$split2 = explode(":", $jamMasuk);
			$jam2   = $split2[0];
			$menit2 = $split2[1];
			$jamAman = $jam2 - 1; // untuk mendapatkan sebelum jam masuknya
			if ($jam > $jamAman) {
				$c = ($jam - $jam2) * 60 + $menit - $menit2;
				if ($c < 0) {
					$telat = 0;
				} else {
					$telat = $c;
				}
			} else {

				$telat = 0;
			}
		}
		return $telat;
	}

	function insertDataRekapTelat($id_pegawai, $bulan, $tahun, $terlambat)
	{
		$cekRekap = $this->cekRekapAbsen($id_pegawai, $bulan, $tahun);
		if ($cekRekap == false) {
			$dataInsert = array(
				'id_pegawai' => $id_pegawai,
				'terlambat' => $terlambat,
				'tahun' => $tahun,
				'bulan' => $bulan,
				'date_create' => date('Y-m-d H:i:s'),
			);
			$this->db->insert('rekap_absensi', $dataInsert);
		} else {
			$this->db->where('id', $cekRekap);
			$this->db->set('terlambat', $terlambat);
			$this->db->update('rekap_absensi');
		}
		return true;
	}
	function cekRekapAbsen($id_pegawai, $bulan, $tahun)
	{
		$sql = "SELECT id FROM rekap_absensi WHERE id_pegawai = '$id_pegawai'
		 AND tahun = '$tahun'
		 AND bulan = '$bulan'";
		$qry = $this->db->query($sql);
		$row = $qry->num_rows();

		if ($row == 0) {

			return false;
		} else {

			$id = $row[0]->id;

			return $id;
		}
	}


	function countDataKinerja($table, $id_pegawai, $tahun_bulan)
	{

		$sql = "SELECT COUNT(id) as jmlh FROM $table WHERE id_pegawai = $id_pegawai AND tgl like '$tahun_bulan%'";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		$num = $row[0]->jmlh;

		return $num;
	}

	function getDataKinerja($id_pegawai, $tahun_bulan, $table = 'ts_kinerja')
	{

		$sql = "SELECT a.*, b.nama_kegiatan, b.waktu 
		FROM ts_kinerja a
		LEFT JOIN mst_kegiatan b on a.id_kegiatan = b.id  
		WHERE id_pegawai = $id_pegawai AND tgl like '$tahun_bulan%'";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		return $row;
	}

	function getListKinerja($id_pegawai, $tahun_bulan)
	{

		$sql = "SELECT a.*, b.nama_kegiatan, b.waktu
		FROM `ts_kinerja` a LEFT JOIN mst_kegiatan b on a.id_kegiatan = b.id
		WHERE `id_pegawai` = $id_pegawai and tgl like '$tahun_bulan%' order by tgl ASC, jam_mulai ASC ";

		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}


	function getDataRekapTKD($id_pegawai, $bulan, $tahun)
	{

		$arrayWhere = array(
			'id_pegawai' => $id_pegawai,
			'bulan' => $bulan,
			'tahun' => $tahun,
		);

		
		$query = $this->db->get_where('ts_rekap_tkd', $arrayWhere, 500, 0); //limit 500 offset 0
		$row = $query->result();


		return $row;
	}


	function getJmlhPDP($id_pegawai, $bulan, $tahun)
	{
		$sql = "SELECT count(id) as jmlh_pdp FROM `absensi_harian` WHERE id_pegawai = $id_pegawai AND tahun = '$tahun' AND bulan = '$bulan' AND absen_masuk = 'PDP - POSITIF' ";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		$jmlh = $row[0]->jmlh_pdp;
		return $jmlh;
	}
	function cekRekapTKD($id_pegawai, $bulan, $tahun)
	{
		$sql = "SELECT id FROM ts_rekap_tkd WHERE id_pegawai = '$id_pegawai'  AND tahun = '$tahun' AND bulan = '$bulan'";
		$qry = $this->db->query($sql);
		$num = $qry->num_rows();
		if ($num == 0) {
			return false;
		} else {
			$row = $qry->result();
			$id = $row[0]->id;
			return $id;
		}
	}





	function getRekapTKD($id)

	{

		$sql = "SELECT * FROM ts_rekap_tkd WHERE id = $id";

		$qry = $this->db->query($sql);

		$row = $qry->result();



		return $row;
	}





	function getHariLiburMonth($year, $month)
	{

		$db2 = $this->load->database('database2', TRUE);
		$sql = "SELECT * FROM hari_libur WHERE year(tanggal) = '$year' AND month(tanggal)= '$month'";
		$qry = $db2->query($sql);
		$row = $qry->result();
		return $row;
	}





	function getHariLibur($tgl)
	{
		$query = $this->db->get_where('ts_hari_libur', array('tgl' => $tgl), 1, 0);
		$row   = $query->result();
		return $row;
	}


	function getDataRekap($id_pegawai, $bulan, $tahun)
	{
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('tahun', $tahun);
		$this->db->where('bulan', $bulan);
		$query = $this->db->get('rekap_absensi');
		return $query;
	}


	function cekJaga24Jam($id_pegawai, $bulan, $tahun)

	{

		if ($bulan < 10) {

			$bulan = '0' . $bulan;
		}

		$bulanTahun = $bulan . '-' . $tahun;





		$query = $this->db->get_where('petugas_24jam', array('id_pegawai' => $id_pegawai, 'bulan_tahun' => $bulanTahun), 1, 0);

		$row = $query->num_rows();



		if ($row == 0) {

			return false;
		} else {

			return true;
		}
	}



	function cekShiftKerja($id_pegawai, $bulanTahun, $tgl)
	{
		$query = $this->db->get_where('ts_shift_kerja ', array('id_pegawai' => $id_pegawai, 'bulan_tahun' => $bulanTahun, 'tanggal' => $tgl), 1, 0);
		$row = $query->result();
		return $row;
	}

	function cekTableIzin($id_pegawai, $tgl)
	{
		$query = $this->db->get_where('ts_absen_dl ', array('id_pegawai' => $id_pegawai, 'tanggal' => $tgl), 1, 0);
		$row = $query->result();
		return $row;
	}

	function getHariAbsenDL($tgl, $id_pegawai, $in_out)
	{

		$tgl = format_db($tgl);
		$sql = "SELECT * FROM ts_absen_dl WHERE id_pegawai = '$id_pegawai' AND tanggal = '$tgl'";
		$query = $this->db->query($sql);
		$row   = $query->result();
		return $row;
	}


	public function getShiftKerja()
	{
		$db2 = $this->load->database('database2', TRUE);
		$this->db->order_by('id', 'ASC');
		$qry = $db2->get('mst_shift_kerja');
		$row = $qry->result();
		return $row;
	}


	function detailShiftByKode($kode)
	{
		$db2 = $this->load->database('database2', TRUE);
		$qry = $db2->get_where('mst_shift_kerja', array('kode_shift' => $kode));
		$row = $qry->result();

		return $row;
	}


	function getShiftKerjaPegawai($id_pegawai, $h, $bulan, $tahun)
	{

		$bulanTahun = $bulan . '-' . $tahun;
		$sql = "SELECT b.name
		 FROM ts_shift_kerja  a
		 LEFT JOIN mst_shift_kerja b ON a.shift = b.shift
		 WHERE id_pegawai = '$id_pegawai'
		 AND tanggal = '$h' AND bulan_tahun = '$bulanTahun'";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		$num = $qry->num_rows();
		if ($num == 0) {
			$jadwal = '--';
		} else {
			$shift = $row[0]->name;
			$jadwal = $shift;
		}




		return $jadwal;
	}

	function insertDataSidikJari($id_peg, $kode_pegawai, $finger_id, $size, $template)
	{
		$dataIns = array(
			'id_pegawai' => $id_peg,
			'pin' => $kode_pegawai,
			'finger_id' => $finger_id,
			'size' => $size,
			'template' => $template
		);


		$this->db->insert('mst_sidik_jari', $dataIns);

		return true;
	}





	function insertAbsenDL($jns,  $id_pegawai, $tgl, $in_out, $keterangan, $getLastID)
	{

		$data = array(
			'jns_absensi' => $jns,
			'id_pegawai' => $id_pegawai,
			'id_cuti' => $getLastID,
			'tanggal' => $tgl,
			'in_out' => $in_out,
			'keterangan' => $keterangan,
			'date_in' => date('Y-m-d H:i:s')
		);
		$this->db->insert('ts_absen_dl', $data);
		return true;
	}



	function insertInitialPerilaku($id_pegawai, $bulan, $tahun)
	{
		$datalist = $this->Ekin_model->select_in("mst_kategori_penilaian", "*", " ORDER BY id ASC");
		$tgl = date('Y-m-d');

		for ($a = 0; $a < count($datalist); $a++) {
			$id_kat = $datalist[$a]->id;
			$daftar = $this->Ekin_model->select_in("daftar_pertanyaan", "*", "WHERE id_kategori = $id_kat");

			for ($i = 0; $i < count($daftar); $i++) {
				$id         = $daftar[$i]->id;
				$jns_item   = $daftar[$i]->jns_item;

				$this->master_model->insertPenilaianPerilaku($id_pegawai, $bulan, $tahun, $tgl, $id, $jns_item, 0, 0);
			}
		}

		return true;
	}

	function insertPenilaianPerilaku($id_pegawai, $bulan, $tahun, $tgl, $id_item, $jns_item, $jawaban, $poin)

	{

		$data = array(

			'id_pegawai' => $id_pegawai,
			'periode_bulan' => $bulan,
			'periode_tahun' => $tahun,
			'tgl_input' => $tgl,
			'id_pertanyaan' => $id_item,
			'jns_item' => $jns_item,
			'jawaban' => $jawaban,
			'poin' => $poin,

		);



		//print_array($data);

		$this->db->insert('penilaian_perilaku', $data);
	}





	function getDataMasterShift()

	{



		$this->db->select('*');
		$this->db->where('flag', 1);

		$this->db->from('mst_shift_kerja');

		$this->db->order_by('shift', 'ASC');

		$query = $this->db->get();

		$row = $query->result();

		return $row;
	}

	function getJamKerjaShift($shift)
	{
		if ($shift == 0) {
			$masuk  = 'off';
			$pulang = 'off';
		} else {
			$sql2 = "SELECT * FROM mst_shift_kerja WHERE shift = '$shift'";
			$qry2 = $this->db->query($sql2);
			$row2 = $qry2->result();
			$masuk  = $row2[0]->jam_masuk;
			$pulang = $row2[0]->jam_pulang;
		}
		return array($masuk, $pulang);
	}



	function insertPetugas24Jam($id_pegawai, $bulan_tahun, $tgl)
	{
		$getIdPuskes  = $this->Ekin_model->select_in('mst_pegawai', 'id_puskesmas', " WHERE id_pegawai = '$id_pegawai'");
		$id_puskesmas = $getIdPuskes[0]->id_puskesmas;
		$cekPetugas = $this->cekPetugas($id_pegawai, $bulan_tahun);
		if ($cekPetugas == 0) {

			$data = array(

				'id_pegawai' => $id_pegawai,

				'jns_layanan' => 1,

				'id_puskesmas' => $id_puskesmas,

				'bulan_tahun' => $bulan_tahun

			);

			$this->db->insert('petugas_24jam', $data);



			//buat shift

			$jmlh_hari = date('t', strtotime($tgl));

			for ($a = 0; $a < $jmlh_hari; $a++) {



				$tanggal = $a + 1;



				$this->Ekin_model->insert_jadwal_shift($tanggal, $id_pegawai, $shift = 1, $bulan_tahun);
			}
		}









		return true;
	}



	function cekPetugas($id_pegawai, $bulan_tahun)

	{

		$query = $this->db->get_where('petugas_24jam', array('id_pegawai' => $id_pegawai, 'bulan_tahun' => $bulan_tahun), 1, 0);

		$row   = $query->num_rows();



		return $row;
	}



	function cekCutiPegawai($id_pegawai)

	{

		$this->db->select('id');

		$this->db->from('mst_cuti_pegawai');

		$this->db->where('id_pegawai', $id_pegawai);

		$query = $this->db->get();

		$row = $query->num_rows();



		return $row;
	}


	function updateAbsensiHarian($id, $jns_absensi)
	{
		if ($jns_absensi == 1) {
			//DL-AWAL
			$data2 = array(
				'absen_masuk' => 'DL-AWAL',
				'terlambat' => 0,
			);
		} elseif ($jns_absensi == 2) {
			//DL-AKHIR
			$data2 = array(
				'absen_keluar' => 'DL-AKHIR',
				'pulang_cepat' => 0,
			);
		} elseif ($jns_absensi == 3) {
			//DL-PENUH
			$data2 = array(
				'absen_masuk' => 'DL-PENUH',
				'absen_keluar' => 'DL-PENUH',
				'pulang_cepat' => 0,
				'terlambat' => 0,
			);
		} elseif ($jns_absensi == 4) {
			//CUTI
			$data2 = array(
				'absen_masuk' => 'CUTI',
				'absen_keluar' => 'CUTI',
				'pulang_cepat' => 0,
				'terlambat' => 0,
			);
		} else if ($jns_absensi == 5) {
			//SAKIT
			$data2 = array(
				'absen_masuk' => 'SAKIT',
				'absen_keluar' => 'SAKIT',
				'pulang_cepat' => 0,
				'terlambat' => 0,
			);
		} else if ($jns_absensi == 6) {
			//IZIN
			$data2 = array(
				'absen_masuk' => 'IZIN',
				'absen_keluar' => 'IZIN',
				'pulang_cepat' => 0,
				'terlambat' => 0,
			);
		} else if ($jns_absensi == 7) {
			//WFH
			$data2 = array(
				'absen_masuk' => 'WFH',
				'absen_keluar' => 'WFH',
				'pulang_cepat' => 0,
				'terlambat' => 0,
			);
		} else if ($jns_absensi == 8) {
			//ODP
			$data2 = array(
				'absen_masuk' => 'ISOLASI MANDIRI',
				'absen_keluar' => 'ISOLASI MANDIRI',
				'pulang_cepat' => 0,
				'terlambat' => 0,
			);
		} else if ($jns_absensi == 9) {
			//ODP
			$data2 = array(
				'absen_masuk' => 'PDP - POSITIF',
				'absen_keluar' => 'PDP - POSITIF',
				'pulang_cepat' => 0,
				'terlambat' => 0,
			);
		} else {
			//PDP - POSITIF
			$data2 = array(
				'absen_masuk' => 'ALPHA',
				'absen_keluar' => 'ALPHA',
				'pulang_cepat' => 0,
				'terlambat' => 600,
			);
		}

		$this->db->where('id', $id);
		$this->db->update('absensi_harian', $data2);
		return true;
	}


	function getDataAbsensiPegawai($id_pegawai, $periode)
	{
		$sql = "SELECT * FROM ts_absensi WHERE id_pegawai  = $id_pegawai AND tanggal like '$periode%'";
		$query = $this->db->query($sql);
		$row   = $query->result();

		return $row;
	}


	function getAbsensiTidakHadir($id_pegawai, $periode, $status = 'CUTI')
	{

		$sql = "SELECT * FROM absensi_tidak_hadir WHERE id_pegawai  = $id_pegawai AND tanggal like '$periode%' AND jns_absen='$status' ";
		$query = $this->db->query($sql);
		$row   = $query->result();

		return $row;
	}

	function getAbsensiTidakHadirByDate($id_pegawai, $tanggal)
	{

		$sql = "SELECT * FROM absensi_tidak_hadir WHERE id_pegawai  = $id_pegawai AND tanggal = '$tanggal'";

		$query = $this->db->query($sql);
		$row   = $query->result();

		return $row;
	}



	function rollBackDataCuti($id_pegawai, $hari, $jns_cuti)
	{

		//mengembalikan sisa hak cuti kalau cuti dibatalkan/dihapus/ditolak
		$getCutiPegawai     = $this->getMasterCutiPegawai($id_pegawai);
		$cuti_tahunan 		= $getCutiPegawai[0]->cuti_tahunan;
		$sisa_cuti 			= $getCutiPegawai[0]->sisa_cuti;
		$total	 			= $getCutiPegawai[0]->total;
		if ($jns_cuti == 2) {
			$newCuti = $cuti_tahunan + $hari;
			$arrayUpdate = array(

				'cuti_tahunan' => $newCuti,

				'total' => $total + $hari,



			);
		} else {

			//sisa cuti tahunan

			$newCuti = $sisa_cuti + $hari;

			$arrayUpdate = array(

				'sisa_cuti' => $newCuti,

				'total' => $total + $hari,



			);
		}





		$this->db->where('id_pegawai', $id_pegawai);

		$this->db->update('mst_cuti_pegawai', $arrayUpdate);



		return true;
	}

	//kurangin
	function update_data_cuti_pegawai($id_pegawai, $hari)
	{
		$getCutiPegawai     = $this->getMasterCutiPegawai($id_pegawai);
		$sisaHari 			= $getCutiPegawai[0]->total;

		if ($sisaHari < $hari) {
			return false;
		} else {

			$newSisa = $sisaHari - $hari;
			$this->db->where('id_pegawai', $id_pegawai);
			$this->db->set('cuti_tahunan', $newSisa);
			$this->db->set('total', $newSisa);
			$this->db->update('mst_cuti_pegawai');

			return true;
		}
	}

	function roll_back_data_cuti($id_pegawai, $hari)
	{
		$getCutiPegawai     = $this->getMasterCutiPegawai($id_pegawai);
		$sisaHari 			= $getCutiPegawai[0]->total;

		if ($sisaHari < $hari) {
			return false;
		} else {

			$newSisa = $sisaHari + $hari;
			$this->db->where('id_pegawai', $id_pegawai);
			$this->db->set('cuti_tahunan', $newSisa);
			$this->db->set('total', $newSisa);
			$this->db->update('mst_cuti_pegawai');

			return true;
		}
	}

	function getDataCutiPegawai($id_pegawai)
	{
		$this->db->select('*');
		$this->db->from('ts_cuti');
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('tgl_sampai >=', '2020-12-31');
		$this->db->order_by('id', 'DESC');
		$query = $this->db->get();
		$row = $query->result();
		return $row;
	}


	function getDataCutiPegawaiValid($id_pegawai)
	{

		$this->db->select('*');
		$this->db->from('ts_cuti');
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('status', 1);
		$this->db->order_by('id', 'DESC');
		$query = $this->db->get();
		$row = $query->result();
		return $row;
	}

	function getDataPenambahan()
	{

		$tahun 		= $this->session->userdata('periode_tahun');
		$bulan 		= $this->session->userdata('periode_bulan');

		if ($bulan == '') {
			$bulan = date('m') - 1;
			$tahun = date('Y');
		}

		$bulan_tahun = $bulan . '-' . $tahun;

		$this->db->select('*');
		$this->db->from('ts_penambahan');
		$this->db->where('bulan_tahun', $bulan_tahun);
		$this->db->order_by('id', 'DESC');
		$query = $this->db->get();
		$row = $query->result();
		return $row;
	}

	function getDetCuti($id)
	{
		$this->db->select('ts_cuti.*, mst_pegawai.nama, nip, mst_jabatan.nama AS jabatan');
		$this->db->from('ts_cuti');
		$this->db->join('mst_pegawai', 'ts_cuti.id_pegawai = mst_pegawai.id_pegawai');
		$this->db->join('mst_jabatan', 'mst_pegawai.jabatan = mst_jabatan.id');
		$this->db->where('ts_cuti.id', $id);
		$query = $this->db->get();
		$row = $query->result();
		return $row;
	}

	function lastIDCuti()
	{
		$sql = "SELECT id FROM ts_cuti ORDER BY id DESC LIMIT 1 OFFSET 0";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		$id  = $row[0]->id;
		$last_id = $id + 1;
		return $last_id;
	}

	function insertLogCuti($id_pegawai, $deskripsi_cuti)
	{

		$logCuti = array(
			'id_pegawai'   => $id_pegawai,
			'keterangan'   => $deskripsi_cuti,
		);

		$this->db->insert('log_cuti', $logCuti);

		return true;
	}

	public function getJumlahHariCuti($date_from, $date_to)
	{
		$bulan_a = date('m', strtotime($date_from));
		$bulan_b = date('m', strtotime($date_to));

		$tgl_a   = date('d', strtotime($date_from));
		$tgl_b   = date('d', strtotime($date_to));

		//klo bulan sama
		if ($bulan_a == $bulan_b) {
			$hari = $tgl_b - $tgl_a + 1;
		} else {
			$hari = datediff('d', $date_from, $date_to) + 1;
		}


		$date_init = format_db($date_from);

		$jml_hari_cuti = 0;
		for ($i = 0; $i < $hari; $i++) {

			$dayName = date('l', strtotime($date_init));


			if ($dayName == 'Saturday' || $dayName == 'Sunday') {
			} else {
				$jml_hari_cuti = $jml_hari_cuti + 1;
			}

			$date_init = add_date($date_init, 1);
		}

		return $jml_hari_cuti;
	}


	
	function uploadImage($file_name_ktp, $path, $Image, $Image_temp,  $input_name)
	{
	 
		 $config['file_name']      = $file_name_ktp.'_temp';
		 $config['upload_path']    = './uploads/'.$path.'/';
		 $config['allowed_types']  = 'jpg|png|JPG|jpeg|';
		 $config['max_size']	      = '2000';
		 $config['max_width']      = '2000';
		 $config['max_height']     = '2000';
		 $this->upload->initialize($config);
		 
		 if(!$this->upload->do_upload($input_name)) 
		 {
			 $data = array('error' => $this->upload->display_errors('',''));	
			 $error = $data['error'];
			 //$this->session->set_flashdata('error_upload', $error);
			 
			 return $error;
			
		 }else{
			 #delete temp image
			 $fileImage_temp 	= './uploads/'.$path.'/'.$Image_temp;
			 if (file_exists($fileImage_temp)){unlink($fileImage_temp);}
			 #delete image exis
			 $fileImage 	= './uploads/'.$path.'/'.$Image;
			 if (file_exists($fileImage) && $Image!= ''){unlink($fileImage);}
			 #second upload with no error, not necessary to make a condition error upload image
			 $config['file_name']      = $file_name_ktp; // initialization new config file_name 
			 $this->upload->initialize($config);
			 $this->upload->do_upload($input_name);			
			 #close upload image =========================================================================		
		   
			 
			return 'success';
		 }
 }

		
	// Fungsi untuk melakukan proses upload file
	public function upload_file($filename){
		$this->load->library('upload'); // Load librari upload
		
		$config['upload_path'] = './uploads/import_excel/';
		$config['allowed_types'] = 'xlsx';
		$config['max_size']	= '2048';
		$config['overwrite'] = true;
		$config['file_name'] = $filename;
	
		$this->upload->initialize($config); // Load konfigurasi uploadnya
		if($this->upload->do_upload('file')){ // Lakukan upload dan Cek jika proses upload berhasil
		// Jika berhasil :
		$return = array('result' => 'success', 'file' => $this->upload->data(), 'error' => '');
		return $return;
		}else{
		// Jika gagal :
		$return = array('result' => 'failed', 'file' => '', 'error' => $this->upload->display_errors());
		return $return;
		}
	}
	

	public function getJumlahHariCutiShift($date_from, $date_to)
	{
		$bulan_a = date('m', strtotime($date_from));
		$bulan_b = date('m', strtotime($date_to));

		$tgl_a   = date('d', strtotime($date_from));
		$tgl_b   = date('d', strtotime($date_to));

		//klo bulan sama
		if ($bulan_a == $bulan_b) {
			$jml_hari_cuti = $tgl_b - $tgl_a + 1;
		} else {
			$jml_hari_cuti = datediff('d', $date_from, $date_to) + 1;
		}

		return $jml_hari_cuti;
	}
}
