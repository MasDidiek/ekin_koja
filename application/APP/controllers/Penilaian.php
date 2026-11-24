<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Penilaian  extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Ekin_model');
		$this->load->model('master_model');
		$this->load->model('Absensi_model');
		$this->load->model('Kinerja_model');
		$this->Ekin_model->cekSessionLogin();
	}

	function index()
	{
		//print_array($this->session->userdata);
		$id_user   		  = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$id_validator_session = $this->session->userdata('id_validator_session');

		//$this->session->unset_userdata('id_pegawai_nilai');
		$id_pegawai_nilai   = $this->session->userdata('id_pegawai_nilai'); //id pegawai yang sedang dinilai

		if ($id_pegawai_nilai <> '') {
			$this->update_penilaian_pegawai($id_pegawai_nilai);
		}


		if ($id_validator_session == '') {
			$id_validator_session = $id_user;
		}

		$data['title_page']    = 'Penilaian Kinerja';
		//print_array($validator);
		$data['validator']    = $this->Ekin_model->getPJ();
		$data['data_pegawai'] = $this->master_model->getDataListPegawai($id_validator_session, 100, 0);
		$data['menu']         = $this->master_model->getMenu($usergroup);
		$this->load->view('penilaian/main', $data);
	}

	function update_data_penilaian_perilaku($id_pegawai)
	{
		$this->update_penilaian_pegawai($id_pegawai);

		redirect('penilaian/index');
	}

	function update_penilaian_pegawai($id_pegawai)
	{

		$id_user   		      = $this->session->userdata('id_user');
		$usergroup 			  = $this->session->userdata('usergroup');
		$id_validator_session = $this->session->userdata('id_validator_session');
		$tahun 				  = $this->session->userdata('periode_tahun');
		$bulan 				  = $this->session->userdata('periode_bulan');

		if ($id_validator_session == '') {
			$id_validator_session = $id_user;
		}

		if (strlen($bulan) == 1) {
			$bulan = '0' . $bulan;
		}

		$periode = $tahun . '-' . $bulan;

		$jumlah_aktifitas   = $this->Ekin_model->getJmlhKegiatanKinerja($id_pegawai, $periode);
		$setujui 			= $this->Ekin_model->getJmlhKegiatanKinerja($id_pegawai, $periode, 1);
		$ditolak 			= $this->Ekin_model->getJmlhKegiatanKinerja($id_pegawai, $periode, 2);
		$poinperilaku 		= $this->Ekin_model->getPoinPerilaku($id_pegawai, $bulan, $tahun);


		$cekData = $this->Ekin_model->cekDataRekap($id_pegawai, $periode);

		if ($cekData == 0) {
			//belum ada
			$data = array(
				'id_pegawai' => $id_pegawai,
				'periode' => $periode,
				'total_input' => $jumlah_aktifitas,
				'disetujui' => $setujui,
				'ditolak' => $ditolak,
				'total_perilaku' => $poinperilaku,
			);

			$this->db->insert('ts_rekap_penilaian_kinerja', $data);
		} else {
			//sudah ada

			$data = array(
				'id_pegawai' => $id_pegawai,
				'periode' => $periode,
				'total_input' => $jumlah_aktifitas,
				'disetujui' => $setujui,
				'ditolak' => $ditolak,
				'total_perilaku' => $poinperilaku,
			);

			$this->db->where('id', $cekData);
			$this->db->update('ts_rekap_penilaian_kinerja', $data);
		}

		return true;
	}

	function update_data_penilaian()
	{
		$id_user   		      = $this->session->userdata('id_user');
		$usergroup 			  = $this->session->userdata('usergroup');
		$id_validator_session = $this->session->userdata('id_validator_session');
		$tahun 				  = $this->session->userdata('periode_tahun');
		$bulan 				  = $this->session->userdata('periode_bulan');

		if ($id_validator_session == '') {
			$id_validator_session = $id_user;
		}

		if (strlen($bulan) == 1) {
			$bulan = '0' . $bulan;
		}

		$data_pegawai = $this->master_model->getDataListPegawai($id_validator_session, 100, 0);


		$periode = $tahun . '-' . $bulan;

		for ($i = 0; $i < count($data_pegawai); $i++) {

			$id_pegawai 		= $data_pegawai[$i]->id_pegawai;
			$jumlah_aktifitas   = $this->Ekin_model->getJmlhKegiatanKinerja($id_pegawai, $periode);
			$setujui 			= $this->Ekin_model->getJmlhKegiatanKinerja($id_pegawai, $periode, 1);
			$ditolak 			= $this->Ekin_model->getJmlhKegiatanKinerja($id_pegawai, $periode, 2);
			$poinperilaku 		= $this->Ekin_model->getPoinPerilaku($id_pegawai, $bulan, $tahun);

			$cekData = $this->Ekin_model->cekDataRekap($id_pegawai, $periode);
			if ($cekData == 0) {
				//belum ada
				$data = array(
					'id_pegawai' => $id_pegawai,
					'periode' => $periode,
					'total_input' => $jumlah_aktifitas,
					'disetujui' => $setujui,
					'ditolak' => $ditolak,
					'total_perilaku' => $poinperilaku,
				);

				$this->db->insert('ts_rekap_penilaian_kinerja', $data);
			} else {
				//sudah ada

				$data = array(
					'id_pegawai' => $id_pegawai,
					'periode' => $periode,
					'total_input' => $jumlah_aktifitas,
					'disetujui' => $setujui,
					'ditolak' => $ditolak,
					'total_perilaku' => $poinperilaku,
				);

				$this->db->where('id', $cekData);
				$this->db->update('ts_rekap_penilaian_kinerja', $data);
			}
		} //close loop

		redirect('penilaian/index');
	}

	function change_status_approve()
	{
		$id = $this->input->post('id');
		$this->db->where('id', $id);
		$this->db->set('status', 1);
		$this->db->update('ts_kinerja');

		echo '<span class="badge badge-success">Disetujui</span>';
		//return true;
	}

	function change_status_reject()
	{
		$id = $this->input->post('id');
		$this->db->where('id', $id);
		$this->db->set('status', 2);
		$this->db->update('ts_kinerja');

		echo '<span class="badge badge-danger">Ditolak</span>';
	}


	function apporve_kinerja_perhari($id_pegawai, $tanggal)
	{
		// $data_value = $this->input->post('data_value');
		// $explode = explode("/", $data_value);
		// $tanggal = $explode[0];
		// $id_pegawai = $explode[1];

		$datalist = $this->Ekin_model->getListKinerjaPegawaiPerhari($id_pegawai, $tanggal);
		for ($a = 0; $a < count($datalist); $a++) {
			$tgl2 = $datalist[$a]->tgl;
			$id = $datalist[$a]->id;

			$this->db->where('id', $id);
			$this->db->set('status', 1);
			$this->db->update('ts_kinerja');
		}

		$datalist = $this->Ekin_model->getListKinerjaPegawaiPerhari($id_pegawai, $tanggal);
		for ($a = 0; $a < count($datalist); $a++) {
			$tgl2 = $datalist[$a]->tgl;
			$id = $datalist[$a]->id;
			$jam_mulai = $datalist[$a]->jam_mulai;
			$jam_selesai = $datalist[$a]->jam_selesai;
			$volume = $datalist[$a]->volume;
			$ket = $datalist[$a]->ket;
			$status = $datalist[$a]->status;
			$nama_kegiatan = $datalist[$a]->nama_kegiatan;
			$waktu = $datalist[$a]->waktu;

			$jns_kegiatan = $datalist[$a]->jns_kegiatan;

			$jns = ($jns_kegiatan == 1 ? '<span class="badge badge-info">Kegiatan Utama</span>' : '<span class="badge badge-warning">Kegiatan Tambahan</span>');

			$disable_approve = '';
			$disable_reject = '';
			if ($status == 0) {
				$flag = '<span class="badge badge-warning">Belum divalidasi</span>';
			} elseif ($status == 1) {
				$flag = '<span class="badge badge-success">Disetujui</span>';
				$disable_approve = 'disabled';
			} else {
				$flag = '<span class="badge badge-danger">Ditolak</span>';
				$disable_reject = 'disabled';
			}


			$periode = date('m/Y', strtotime($tanggal));
			redirect('penilaian/aktivitas/' . $id_pegawai . '/' . $periode . '/' . $tanggal);
			$no = $a + 1;


			// echo '
			// 		Waktu : <strong> ' . date('H:i', strtotime($jam_mulai)) . ' - ' . date('H:i', strtotime($jam_selesai)) . ' </strong>
			// 		<div class="pull-right"> ' . $jns . ' </div><br><br>
			// 		Nama Kegiatan :  <strong> ' . $nama_kegiatan . ' (' . $waktu . ') </strong><br>
			// 		 <i>"' . $ket  . '"</i><br><br>

			// 		<div style="background:#F8F8F8; padding:10px">
			// 		<span style="color:#666">Status :  </span>  <span id="status' . $id . '"> ' . $flag . '</span>
			// 			<button type="button"  value="' . $id . '" class="btn btn-danger btn-sm pull-right ml-1 btn-reject" ' . $disable_reject . ' id="reject_id' . $id . '" >Tolak</button>
			// 			<button type="button" class="btn btn-success btn-sm pull-right btn-approve" ' . $disable_approve . '  value="' . $id . '" id="approve_id' . $id . '">Setujui</button>
			// 				<div class="clearfix"></div>
			// 		 </div>

			// <HR>';
		}
	}




	function ajax_load_totalkinerja()
	{
		$tahun 		= $this->session->userdata('periode_tahun');
		$bulan 		= $this->session->userdata('periode_bulan');
		$id_pegawai = $this->input->post('id_pegawai');

		$setujui 	= $this->Ekin_model->getJumlahKinerja($bulan, $tahun, $id_pegawai, 1);
		$ditolak 	= $this->Ekin_model->getJumlahKinerja($bulan, $tahun, $id_pegawai, 2);
		$total 		= $this->Ekin_model->getTotalInputKinerja($bulan, $tahun, $id_pegawai);

		if ($total > 0) {
			$persen = ($setujui / $total) * 100;
			$persen = round($persen);
		} else {
			$persen = 0;
		}



		echo '<span class="text-success">' . $setujui . '</span> /<span class="text-danger"> ' . $ditolak . ' </span>/<span class="text-info"> ' . $total . '</span>';

		/*echo $setujui.'/'.$total .'<br>
			<div class="progress">
			  <div class="progress-bar bg-success" role="progressbar" style="width: '.$persen.'%" aria-valuenow="'.$persen.'" aria-valuemin="0" aria-valuemax="100"></div>
			</div>';*/
		//echo $setujui.'/'.$total;
	}


	function updateDataRekapTKDPegawai($id_pegawai)
	{

		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		$totalJam        = $this->master_model->getTotalJamkerjaPerbulan($bulan, $tahun);
		$getRakapAbsensi = $this->Ekin_model->getRakapAbsensi($id_pegawai, $bulan, $tahun);
		if (!empty($getRakapAbsensi)) {
			$cuti 		       = $getRakapAbsensi[0]->cuti;
			$sakit 	           = $getRakapAbsensi[0]->sakit;
			$izin 		       = $getRakapAbsensi[0]->izin;
			$total_dl 		   = $getRakapAbsensi[0]->dl;
			$totalTelat 	   = $getRakapAbsensi[0]->terlambat;

			$totalJamPengurang = ($sakit * 300) + ($izin * 300) + $totalTelat;
			$totalJamPenambah  = ($cuti * 300);

			$totalWaktuEfektif = $totalJam - $totalJamPengurang;

			$total = $this->totalValidasi($id_pegawai, $bulan, $tahun);
			$totalKinerja = $total + $totalJamPenambah;
			if ($totalKinerja > $totalWaktuEfektif) {
				$persenAktifitas = ($totalWaktuEfektif / $totalJam) * 100;
			} else {
				$persenAktifitas = ($totalKinerja / $totalJam) * 100;
			}
			$capaian       = round($persenAktifitas, 2);
			$bobotAktifias =  round(($capaian * 70) / 100, 2);
			$perilaku      = $this->master_model->getPenilaianPerilaku($id_pegawai, $bulan, $tahun);

			$this->updateDataRekapTkd($bulan, $tahun, $id_pegawai, $capaian, $bobotAktifias, $perilaku);
		}

		return true;
	}


	function updateDataRekap($limit = 100, $offset = 0)
	{
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		$totalJam      = $this->master_model->getTotalJamkerjaPerbulan($bulan, $tahun);
		$data_pegawai = $this->master_model->getListLaporanTKD($limit, $offset);

		for ($i = 0; $i < count($data_pegawai); $i++) {
			$id_pegawai 	= $data_pegawai[$i]->id_pegawai;

			$getRakapAbsensi = $this->Ekin_model->getRakapAbsensi($id_pegawai, $bulan, $tahun);

			if (!empty($getRakapAbsensi)) {
				$cuti 		    = $getRakapAbsensi[0]->cuti;
				$sakit 	        = $getRakapAbsensi[0]->sakit;
				$izin 		    = $getRakapAbsensi[0]->izin;
				$total_dl 		= $getRakapAbsensi[0]->dl;
				$totalTelat 	= $getRakapAbsensi[0]->terlambat;

				$totalJamPengurang = ($sakit * 300) + ($izin * 300) + $totalTelat;
				$totalJamPenambah  = ($cuti * 300);
			} else {
				$cuti 		= 0;
				$sakit 	    = 0;
				$izin 		= 0;
				$total_dl 		= 0;
				$totalTelat 	= 0;

				$totalJamPengurang = 0;
				$totalJamPenambah  = 0;
			}


			$totalWaktuEfektif = $totalJam - $totalJamPengurang;
			$total = $this->totalValidasi($id_pegawai, $bulan, $tahun);
			$totalKinerja = $total + $totalJamPenambah;
			if ($totalKinerja > $totalWaktuEfektif) {
				$persenAktifitas = ($totalWaktuEfektif / $totalJam) * 100;
			} else {
				$persenAktifitas = ($totalKinerja / $totalJam) * 100;
			}
			$capaian       = round($persenAktifitas, 2);
			$bobotAktifias =  round(($capaian * 70) / 100, 2);
			$perilaku      = $this->master_model->getPenilaianPerilaku($id_pegawai, $bulan, $tahun);

			$this->updateDataRekapTkd($bulan, $tahun, $id_pegawai, $capaian, $bobotAktifias, $perilaku);

			echo $id_pegawai . '  Updated...<br>';
		}
	}


	function updateDataRekapTkd($bulan, $tahun, $id_pegawai, $nilaiAktifitas, $bobotAktifitas, $perilaku)
	{

		$serapan = SERAPAN;

		$totalKinerja  = $bobotAktifitas + $perilaku + $serapan;


		$sql = "UPDATE ts_rekap_tkd SET nilai_aktifitas  = $nilaiAktifitas, bobot_aktifitas = $bobotAktifitas, perilaku= $perilaku, serapan = $serapan, total=$totalKinerja
	  WHERE bulan = '$bulan' AND tahun = '$tahun' AND id_pegawai = $id_pegawai";
		$qry = $this->db->query($sql);


		$sql2 = "UPDATE ts_temp_tkd SET kinerja  = $bobotAktifitas, perilaku=$perilaku, serapan = $serapan, total_kinerja=$totalKinerja
	  WHERE bulan = '$bulan' AND tahun = '$tahun' AND id_pegawai = $id_pegawai";
		$qry2 = $this->db->query($sql2);



		return true;
	}



	function totalValidasi($id_pegawai, $bulan, $tahun)
	{

		$sql = "SELECT volume, id_kegiatan, b.waktu, (b.waktu*a.volume) as total FROM `ts_kinerja` a
			  LEFT JOIN mst_kegiatan b ON a.id_kegiatan  = b.id
			  WHERE id_pegawai = $id_pegawai AND year(tgl) ='$tahun' AND month(tgl) = '$bulan' AND status = 1";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		$totalKinerja = 0;
		for ($a = 0; $a < count($row); $a++) {
			$total = $row[$a]->total;
			$totalKinerja = $totalKinerja + $total;
		}

		return $totalKinerja;
	}


	function update_rekap_tkd($id_pegawai)
	{

		$nilai_aktifitas   		= $this->input->post('nilai_aktifitas');
		$bobot_aktifitas 		= $this->input->post('bobot_aktifitas');
		$nilai_perilaku   		= $this->input->post('nilai_perilaku');
		$serapan 		= $this->input->post('serapan');
		$total   		= $this->input->post('total');
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		$checkRekap = $this->master_model->cekRekapTKD($id_pegawai, $bulan, $tahun);

		if ($checkRekap == false) {
			$data = array(
				'id_pegawai' => $id_pegawai,
				'bulan' => $bulan,
				'tahun' => $tahun,
				'nilai_aktifitas' => $nilai_aktifitas,
				'bobot_aktifitas' => $bobot_aktifitas,
				'perilaku' => $nilai_perilaku,
				'serapan' => $serapan,
				'total' => $total,
			);

			$this->db->insert('ts_rekap_tkd', $data);
		} else {
			$data = array(
				'nilai_aktifitas' => $nilai_aktifitas,
				'bobot_aktifitas' => $bobot_aktifitas,
				'perilaku' => $nilai_perilaku,
				'serapan' => $serapan,
				'total' => $total,
			);

			$this->db->where('id', $checkRekap);
			$this->db->update('ts_rekap_tkd', $data);
		}



		redirect('penilaian/capaian_kinerja_pegawai/' . $id_pegawai);
	}



	function check_all($tgl, $id_pegawai)
	{
		$periode = '2021-03';
		$datalist = $this->Ekin_model->getKinerjaHarian($id_pegawai, $tgl);

		for ($a = 0; $a < count($datalist); $a++) {
			$id = $datalist[$a]->id;

			$this->db->where('id', $id);
			$this->db->set('status', 1);
			$this->db->update('ts_kinerja');
		}


		$jumlah_aktifitas   = $this->Ekin_model->getJmlhKegiatanKinerja($id_pegawai, $periode);
		$setujui 			= $this->Ekin_model->getJmlhKegiatanKinerja($id_pegawai, $periode, 1);
		$ditolak 			= $this->Ekin_model->getJmlhKegiatanKinerja($id_pegawai, $periode, 2);


		$cekData = $this->Ekin_model->cekDataRekap($id_pegawai, $periode);
		if ($cekData == 0) {
			//belum ada
			$data = array(
				'id_pegawai' => $id_pegawai,
				'periode' => $periode,
				'total_input' => $jumlah_aktifitas,
				'disetujui' => $setujui,
				'ditolak' => $ditolak,
				'total_perilaku' => 0,
			);

			$this->db->insert('ts_rekap_penilaian_kinerja', $data);
		} else {
			//sudah ada

			$data = array(
				'id_pegawai' => $id_pegawai,
				'periode' => $periode,
				'total_input' => $jumlah_aktifitas,
				'disetujui' => $setujui,
				'ditolak' => $ditolak,
			);

			$this->db->where('id', $cekData);
			$this->db->update('ts_rekap_penilaian_kinerja', $data);
		}


		$newDate = date('m/Y', strtotime($tgl));
		redirect('penilaian/aktivitas/' . $id_pegawai . '/' . $newDate);
	}



	public function getInfoCuti()
	{
		$tanggal    = $this->input->post('tanggal');
		$id_pegawai = $this->input->post('id_pegawai');

		//$formatDate = changeFormatDate($tanggal);

		$sql = $this->db->get_where('ts_absensi', array('tanggal' => $tanggal, 'id_pegawai' => $id_pegawai));
		$row = $sql->result();

		//$keterangan = $row[0]->keterangan;
		$keterangan = '';


		echo '<div class="alert alert-info">Alasan Cuti : <strong>' . $keterangan . '</strong></div>';
	}



	function ubah_periode($id_pegawai, $periode)
	{
		$explode = explode("-", $periode);
		$tahun   = $explode[0];
		$bulan   = $explode[1];

		$new_periode = str_replace("-", "/", $periode);

		$this->session->set_userdata('bulan', $bulan);
		$this->session->set_userdata('tahun', $tahun);

		redirect('penilaian/aktivitas/' . $id_pegawai . '/' . $new_periode);
		//redirect('kinerja/kinerja_pegawai');
	}

	public function aktivitas($id_pegawai, $bulan, $tahun)
	{


		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup    = $this->session->userdata('usergroup');

		$data['menu']         = $this->master_model->getMenu($usergroup);
		$data['title_page']    = 'Penilaian Aktifitas';
		$this->load->view('penilaian/aktifitas_pegawai', $data);
	}


	// function aktivitas($id_pegawai, $bulan, $tahun)
	// {
	// 	$id_user   = $this->session->userdata('id_user');
	// 	$usergroup = $this->session->userdata('usergroup');
	// 	$this->session->set_userdata('id_pegawai_nilai', $id_pegawai);
	// 	$periode = $tahun . '-' . $bulan;


	// 	$datainitjs = array();

	// 	for ($i = 0; $i < 30; $i++) {
	// 		$date = $i + 1;
	// 		$fullDate = $periode . '-' . $date;
	// 		$formatDate = format_db($fullDate);

	// 		$dataAktifitas =  $this->Ekin_model->getListKinerjaPegawaiPerhari($id_pegawai, $formatDate);


	// 		$totalVolume = 0;
	// 		if (!empty($dataAktifitas)) {
	// 			for ($c = 0; $c < count($dataAktifitas); $c++) {
	// 				$volume = $dataAktifitas[$c]->volume;
	// 				$waktu = $dataAktifitas[$c]->waktu;
	// 				$status = $dataAktifitas[$c]->status;
	// 				$total = $volume * $waktu;
	// 				$totalVolume = $totalVolume + $total;

	// 				if ($status == 1) {
	// 					$class_bg = 'bg-success';
	// 				} else if ($status == 2) {
	// 					$class_bg = 'bg-danger';
	// 				} else {
	// 					$class_bg = 'bg-warning';
	// 				}
	// 			}


	// 			$datainitjs[] = array(
	// 				'title' => $totalVolume,
	// 				'start' => $formatDate,
	// 				'end' => $formatDate,
	// 				'className' => $class_bg,
	// 			);
	// 		} //close if


	// 		//print_array($data_cuti);
	// 	}

	// 	$data_absen_cuti  = $this->master_model->getAbsensiTidakHadir($id_pegawai, $periode);
	// 	$data_absen_sakit  = $this->master_model->getAbsensiTidakHadir($id_pegawai, $periode, 'SAKIT');
	// 	$data_absen_izin  = $this->master_model->getAbsensiTidakHadir($id_pegawai, $periode, 'IZIN');


	// 	if (!empty($data_absen_cuti)) {


	// 		for ($i = 0; $i < count($data_absen_cuti); $i++) {

	// 			$datainitjs[] = array(
	// 				'title' => 'CUTI',
	// 				'start' => $data_absen_cuti[$i]->tanggal,
	// 				'end' => $data_absen_cuti[$i]->tanggal,
	// 				'className' => 'bg-info',
	// 			);
	// 		}
	// 	}



	// 	if (!empty($data_absen_sakit)) {


	// 		for ($i = 0; $i < count($data_absen_sakit); $i++) {

	// 			$datainitjs[] = array(
	// 				'title' => 'SAKIT',
	// 				'start' => $data_absen_sakit[$i]->tanggal,
	// 				'end' => $data_absen_sakit[$i]->tanggal,
	// 				'className' => 'bg-danger',
	// 			);
	// 		}
	// 	}



	// 	if (!empty($data_absen_izin)) {


	// 		for ($i = 0; $i < count($data_absen_izin); $i++) {

	// 			$datainitjs[] = array(
	// 				'title' => 'IZIN',
	// 				'start' => $data_absen_izin[$i]->tanggal,
	// 				'end' => $data_absen_izin[$i]->tanggal,
	// 				'className' => 'bg-danger',
	// 			);
	// 		}
	// 	}

	// 	$dataInputKinerja = json_encode($datainitjs);
	// 	$data['dataInputKinerja'] = $dataInputKinerja;


	// 	$data['menu']         = $this->master_model->getMenu($usergroup);
	// 	$data['detPegawai']   = $this->Ekin_model->select_in('mst_pegawai', 'nama, nip, id_pegawai', "WHERE id_pegawai = $id_pegawai ");
	// 	//$this->load->view('penilaian/aktifitas_harian', $data);
	// 	$this->load->view('penilaian/validasi_aktifitas', $data);
	// }

	function insert_data()
	{
		echo $this->input->post('test');
	}

	function perilaku($id_pegawai)
	{


		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');


		$cekPenilaian = $this->Ekin_model->cekPenilaianPegawai($id_pegawai, $bulan, $tahun);

		if ($cekPenilaian == false) {
			//klo belum pernah dinliai sama sekali
			$this->master_model->insertInitialPerilaku($id_pegawai, $bulan, $tahun);
		}



		$this->session->set_userdata('id_pegawaiOBJ', $id_pegawai);
		$data['datalist'] = $this->Ekin_model->select_in("mst_kategori_penilaian", "*", " ORDER BY id ASC");
		$data['data_pegawai'] = $this->Ekin_model->select_in('mst_pegawai', '*', "WHERE id_pegawai = $id_pegawai ");
		$data['detPegawai'] = $this->Ekin_model->select_in('mst_pegawai', 'nama, nip', "WHERE id_pegawai = $id_pegawai ");
		$usergroup = $this->session->userdata('usergroup');
		$data['menu']         = $this->master_model->getMenu($usergroup);
		$data['title_page'] = 'Penilaian Perilaku';


		//	print_array($this->session->userdata);
		$this->load->view('penilaian/penilaian_perilaku', $data);
	}

	function save_validasi($id_Pegawai)
	{

		$id_kinerja   	= $this->input->post('id_kinerja');
		$checkid 		= $this->input->post('checkid');
		$id_validator   = $this->session->userdata('id_user');
		$now            = date('Y-m-d H:i:s');




		for ($i = 0; $i < count($id_kinerja); $i++) {
			$id_ts = $id_kinerja[$i];

			$this->db->where('id', $id_ts);
			$this->db->set('status', 2);
			$this->db->update('ts_kinerja');
		}




		for ($a = 0; $a < count($checkid); $a++) {
			$id_aktifitas = $checkid[$a];
			$data = array(
				'status' => 1,
				'tgl_validasi' => $now,
				'id_validator' => $id_validator
			);
			$this->db->where('id', $id_aktifitas);
			$this->db->update('ts_kinerja', $data);
		}

		redirect('penilaian/aktivitas/' . $id_Pegawai . '/' . $bulan . '/' . $tahun);
	}

	function reset_validasi($tgl, $id_pegawai)
	{

		$this->db->where('tgl', $tgl);
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->set('status', 0);
		$this->db->update('ts_kinerja');


		$newDate = date('m/Y', strtotime($tgl));


		redirect('penilaian/aktivitas/' . $id_pegawai . '/' . $newDate);
	}



	function simpan_penilaian($id_pegawai)
	{
		$tgl = date('Y-m-d');
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		$dataPost = $this->input->post();
		if ($bulan == '') {
			$tahun = date('Y');
			$bulan = date('m');
		}

		//print_array($dataPost);
		for ($i = 0; $i < 25; $i++) {
			$a = $i + 1;
			$datajawaban = @$dataPost['jawaban' . $a];

			$explode = explode("_", $datajawaban);
			$value = @$explode[0];
			$id_item = @$explode[1];

			if ($id_item <> '') {


				if ($id_item == 3 || $id_item == 7 || $id_item == 10 || $id_item == 15 || $id_item == 20 || $id_item == 23 || $id_item == 25) {
					//jenis penilaian semakin kecil semakin baik
					$poin = getPoinPerilaku($value);
				} else {
					//jenis penilaian semakin besar semakin baik
					$poin = $value;
				}


				$id = $this->Ekin_model->cekJawaban($id_pegawai, $id_item, $bulan, $tahun);

				//echo $id.' -- '.$id_item.'-->'.$poin.'<br /> ';
				$this->db->where('id', $id);
				$this->db->set('jawaban',  $value);
				$this->db->set('poin',  $poin);
				$this->db->update('penilaian_perilaku');
			} //close if

			// echo $id_item.' -> jawaban : '.$value.'<br />';
		} //close loop


		$query = $this->db->get_where('penilaian_perilaku', array('id_pegawai' => $id_pegawai, 'periode_bulan' => $bulan, 'periode_tahun' => $tahun, 'poin' => 0), 25, 0);
		$row = $query->result();

		$info = '<strong>Warning!</strong> Terdapat pertanyaan yang belum dijawab. <h5>Kategori : </h5>';
		$error = false;
		for ($k = 0; $k < count($row); $k++) {
			$id_pertanyaan = $row[$k]->id_pertanyaan;

			$kategori = 	$this->Ekin_model->getKategoriPenilaianByIditem($id_pertanyaan);
			$info .= '- ' . $kategori . '<br />';
			if ($kategori <> '') {
				$error = true;
			}
		}

		if ($error) {
			$this->session->set_flashdata('info_error', $info);
		} else {
			$this->session->set_flashdata('info_success', '<strong>Success!</strong> Data penilaian berhasil disimpan.');
		}

		$this->update_penilaian_pegawai($id_pegawai);

		redirect('penilaian/perilaku/' . $id_pegawai);
	}

	function change_date()
	{
		$this->session->set_userdata($this->input->post());
		redirect('penilaian/index');
	}
	public function create_session_validator()
	{

		$id_validator = $this->input->post('id_validator');
		$this->session->set_userdata('id_validator_session', $id_validator);
		redirect('penilaian/index');
	}



	function admin_only($id_pegawai, $bulan, $tahun)
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$data['datalist'] = $this->Ekin_model->getListKinerjaPegawai($id_pegawai, $bulan, $tahun);
		$data['menu']         = $this->master_model->getMenu($usergroup);
		$data['detPegawai'] = $this->Ekin_model->select_in('mst_pegawai', 'nama, nip', "WHERE id_pegawai = $id_pegawai ");
		$this->load->view('penilaian/admin_only', $data);
	}

	function change_status($id_kegiatan, $status_validasi, $id_pegawai, $bulan, $tahun)
	{


		$this->db->where('id', $id_kegiatan);
		$this->db->set('status', $status_validasi);
		$this->db->update('ts_kinerja');

		redirect('penilaian/admin_only/' . $id_pegawai . '/' . $bulan . '/' . $tahun);
	}


	function capaian_kinerja_pegawai($id_pegawai)
	{

		$bln 	= $this->session->userdata('periode_bulan');
		$tahun  = $this->session->userdata('periode_tahun');
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');

		if ($bln == '') {
			$bln = date('m');
			$tahun = date('Y');
		}


		$checkRekap = $this->master_model->cekRekapTKD($id_pegawai, $bln, $tahun);


		if ($checkRekap == false) {
			$rekap_tkd = array();
		} else {
			$id = $checkRekap;
			$rekap_tkd = $this->master_model->getRekapTKD($id);
		}

		//print_array($rekap_tkd);

		$data['rekap_tkd']        = $rekap_tkd;
		$data['datalist']         = $this->Ekin_model->getDataKegiatan($id_pegawai, $tahun, $bln);
		$data['data_penambahan']  = $this->Ekin_model->select_in("mst_penambahan", "*", "");
		$data['data_pengurangan'] = $this->Ekin_model->select_in("mst_pengurangan", "*", "");
		$data['menu']             = $this->master_model->getMenu($usergroup);
		$this->load->view('penilaian/capaian_kinerja_pegawai', $data);
	}

	function ajaxSearchPegawai()
	{
		$id_user = $this->session->userdata('id_user');
		$id_validator_session = $this->session->userdata('id_validator_session');
		if ($id_validator_session == '') {
			$id_validator_session = $id_user;
		}

		$keyword = $this->input->post('keyword');
		$new_key = strtolower($keyword);
		if ($keyword <> '') {
			$sql = "SELECT nama, nip, id_pegawai FROM mst_pegawai WHERE status_pegawai = 2 AND id_validator = $id_validator_session
			AND lower(nama) like '$new_key%' ORDER BY nama ASC limit 10";
			$qry = $this->db->query($sql);
			$row = $qry->result();


			$data['data_pegawai'] = $row;
			$this->load->view('penilaian/ajax_result', $data);
		} else {
		}
	}

	function penginputanKinerja()
	{


		$periode = '2021-05';

		$sql = "SELECT a.*, b.nama, b.nip
	    FROM ts_rekap_penilaian_kinerja a
	    LEFT JOIN mst_pegawai b ON a.id_pegawai = b.id_pegawai
	    WHERE periode = '$periode' AND  b.status_kerja = 1 AND b.status_pegawai = 2 ORDER BY total_input ASC";

		$qry = $this->db->query($sql);
		$data['penginputan'] = $qry->result();

		$this->load->view('penilaian/data_penginputan', $data);
	}

	function get_list_aktifitas()
	{
		$tanggal    = $this->input->post('tanggal');
		$id_pegawai = $this->input->post('id_pegawai');

		//$formatDate = changeFormatDate($tanggal);
		$data['detailPegawai'] = $this->master_model->detailPegawai($id_pegawai);

		print_array($data['detailPegawai'] );
		$data['datalist']	   = $this->Ekin_model->getListKinerjaPegawaiPerhari($id_pegawai, $tanggal);
		$data['id_pegawai']    = $id_pegawai;
		$data['tanggal'] 	   = format_full($tanggal);

		$data['tgl'] 	       = $tanggal;


		$this->load->view('penilaian/ajax_view_aktifitas', $data);
	}


	function update_progress_bar()
	{
		$tahun         = $this->session->userdata('periode_tahun');
		$bulan         = $this->session->userdata('periode_bulan');
		$id_pegawai    = $this->input->post('id_pegawai');
		$periode       = $tahun . '-' . $bulan;
		$tgl_dari      = $periode . '-01';
		$day           = date('t', strtotime($tgl_dari));
		$tgl_sampai    = $periode . '-' . $day;

		$totalInputan = $this->master_model->countTotalInputKinerja($id_pegawai, $tgl_dari, $tgl_sampai);
		$aktifitas_disetujui = $this->master_model->countTotalInputKinerja($id_pegawai, $tgl_dari, $tgl_sampai, 1);
		$persenApprove = round(($aktifitas_disetujui / $totalInputan) * 100);


		echo '
		<h4 class="por-title">Aktifitas Disetujui</h4>
		<div class="por-txt">' . rupiah($aktifitas_disetujui) . ' Menit (' . $persenApprove . '%)</div>
		<div class="progress mb-2" style="height: 5px;">
			<div class="progress-bar bg-flat-color-1" role="progressbar" style="width: ' . $persenApprove . '%;" aria-valuenow="' . $persenApprove . '" aria-valuemin="0" aria-valuemax="100"></div>
		</div>';
	}

	function testapi()
	{
		ini_set("allow_url_fopen", 1);
		$url = 'http://api.plos.org/search?q=title:DNA';

		$this->xml_post($url);
	}

	function xml_post($url)
	{
		$user_agent = $_SERVER['HTTP_USER_AGENT'];

		$ch = curl_init();    // initialize curl handle
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_FAILONERROR, 1);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_TIMEOUT, 50);
		curl_setopt($ch, CURLOPT_USERAGENT, $user_agent);
		//  curl_setopt($ch, CURLOPT_PORT, $port);          

		$data = curl_exec($ch);
		$curl_errno = curl_errno($ch);
		$curl_error = curl_error($ch);
		if ($curl_errno > 0) {
			echo "cURL Error ($curl_errno): $curl_error\n";
		} else {
			echo "Data received\n";
		}
		curl_close($ch);

		echo $data;
	}


	function update_status_kinerja($id_pegawai)
	{
		$sql = "SELECT id FROM ts_kinerja WHERE id_pegawai = $id_pegawai AND month(tgl) = '01' AND year(tgl) = '2022' ORDER BY tgl ASC";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		for ($i = 0; $i < count($row); $i++) {
			$id = $row[$i]->id;

			$this->db->where('id', $id);
			$this->db->set('status', 1);
			$this->db->update('ts_kinerja');
		}


		echo 'selesai';
	}
}
