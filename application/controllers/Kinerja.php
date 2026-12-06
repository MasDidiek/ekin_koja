<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Kinerja extends MY_Controller
{
	public function __construct()
	{

		parent::__construct();
		$this->Auth_model->cekAuthLogin();
		$this->load->model('Laporan_model');
		$this->load->model('Renkin_model', 'rm');
		$this->load->helper('form');
	}

	function index()
	{
		$id_pegawai = $this->session->userdata('id_pegawai');

		$periode_bulan = $this->session->userdata('periode_bulan');
		$periode_tahun = $this->session->userdata('periode_tahun');

		if ($periode_bulan == '') {
			$bulan = date('m');
			$tahun = date('Y');
			$this->session->set_userdata('periode_bulan', $bulan);
			$this->session->set_userdata('periode_tahun', $tahun);
		} else {
			$bulan = $periode_bulan;
			$tahun = $periode_tahun;
		}


		$data['dataAktifitasPegawai'] = $this->Kinerja_model->getAktifitasPegawai($id_pegawai);


		redirect('kinerja/kalender');

		//$this->load->view('kinerja/main', $data);
	}


	function input_aktifitas(){
		$bulan = $this->input->get('bulan') ?: date('m');
		$tahun = $this->input->get('tahun') ?: date('Y');


		$id_pegawai = $this->session->userdata('id_pegawai');

		// timestamp awal bulan
		$firstDay = strtotime($tahun . '-' . $bulan . '-01');

		$data['bulan'] = $bulan;
		$data['tahun'] = $tahun;
		$data['jumlah_hari'] = date('t', $firstDay);
		$data['hari_pertama'] = date('N', $firstDay); // 1 (Senin) - 7 (Minggu)

		// prev & next
		$data['prev_bulan'] = date('m', strtotime('-1 month', $firstDay));
		$data['prev_tahun'] = date('Y', strtotime('-1 month', $firstDay));
		$data['next_bulan'] = date('m', strtotime('+1 month', $firstDay));
		$data['next_tahun'] = date('Y', strtotime('+1 month', $firstDay));

		// ambil data kinerja
		$awal  = sprintf('%04d-%02d-01', $tahun, $bulan);
		$akhir = date('Y-m-t', strtotime($awal));
		$this->db->select('
				tgl,
				SUM(total) AS total_menit,
				MAX(status) AS status_max,
				MIN(status) AS status_min
			');
		$this->db->from('ts_kinerja');
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('tgl >=', $awal);
		$this->db->where('tgl <=', $akhir);
		$this->db->group_by('tgl');


		$query = $this->db->get()->result();

		// ubah jadi array [tanggal => total]
		$kinerja = [];

		foreach ($query as $row) {

			// default hijau
			$bg = 'bg-success';

			if ($row->status_max == 2) {
				$bg = 'bg-danger';
			} elseif ($row->status_min == 0) {
				$bg = 'bg-warning';
			}

			$kinerja[$row->tgl] = [
				'total' => $row->total_menit,
				'bg'    => $bg
			];
		}


		$periode = date('Y-m', strtotime($akhir));

		$totalInput   = $this->Kinerja_model->getSummaryInput($id_pegawai, $periode);
		$disetujui    = $this->Kinerja_model->getSummaryDisetujui($id_pegawai, $periode);

		if (!empty($totalInput)) {
			$jumlahinput =  $totalInput->jumlah;
			$menitinput =  $totalInput->menit;
		} else {
			$jumlahinput =  0;
			$menitinput =  0;
		}


		if (!empty($disetujui)) {
			$jumlahDisetujui =  $disetujui->jumlah;
			$menitDisetujui =  $disetujui->menit;
		} else {
			$jumlahDisetujui =  0;
			$menitDisetujui =  0;
		}

		$data['summary'] = [
			'total_input' => [
				'jumlah' => $jumlahinput,
				'menit'  => $menitinput
			],
			'disetujui' => [
				'jumlah' =>  $jumlahDisetujui,
				'menit'  =>  $menitDisetujui
			]
		];

		$data['kinerja'] = $kinerja;

		$this->load->view('kinerja/kalender', $data);
	}
	function kalender()
	{
		$bulan = $this->input->get('bulan') ?: date('m');
		$tahun = $this->input->get('tahun') ?: date('Y');
		$id_pegawai = $this->session->userdata('id_pegawai');

		// timestamp awal bulan
		$firstDay = strtotime($tahun . '-' . $bulan . '-01');

		$data['bulan'] = $bulan;
		$data['tahun'] = $tahun;
		$data['jumlah_hari'] = date('t', $firstDay);
		$data['hari_pertama'] = date('N', $firstDay); // 1 (Senin) - 7 (Minggu)

		// prev & next
		$data['prev_bulan'] = date('m', strtotime('-1 month', $firstDay));
		$data['prev_tahun'] = date('Y', strtotime('-1 month', $firstDay));
		$data['next_bulan'] = date('m', strtotime('+1 month', $firstDay));
		$data['next_tahun'] = date('Y', strtotime('+1 month', $firstDay));

		// ambil data kinerja
		$awal  = sprintf('%04d-%02d-01', $tahun, $bulan);
		$akhir = date('Y-m-t', strtotime($awal));
		$this->db->select('
				tgl,
				SUM(total) AS total_menit,
				MAX(status) AS status_max,
				MIN(status) AS status_min
			');
		$this->db->from('ts_kinerja');
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('tgl >=', $awal);
		$this->db->where('tgl <=', $akhir);
		$this->db->group_by('tgl');


		$query = $this->db->get()->result();

		// ubah jadi array [tanggal => total]
		$kinerja = [];

		foreach ($query as $row) {

			// default hijau
			$bg = 'bg-success';

			if ($row->status_max == 2) {
				$bg = 'bg-danger';
			} elseif ($row->status_min == 0) {
				$bg = 'bg-warning';
			}

			$kinerja[$row->tgl] = [
				'total' => $row->total_menit,
				'bg'    => $bg
			];
		}


		$periode = date('Y-m', strtotime($akhir));

		$totalInput   = $this->Kinerja_model->getSummaryInput($id_pegawai, $periode);
		$disetujui    = $this->Kinerja_model->getSummaryDisetujui($id_pegawai, $periode);

		if (!empty($totalInput)) {
			$jumlahinput =  $totalInput->jumlah;
			$menitinput =  $totalInput->menit;
		} else {
			$jumlahinput =  0;
			$menitinput =  0;
		}


		if (!empty($disetujui)) {
			$jumlahDisetujui =  $disetujui->jumlah;
			$menitDisetujui =  $disetujui->menit;
		} else {
			$jumlahDisetujui =  0;
			$menitDisetujui =  0;
		}

		$data['summary'] = [
			'total_input' => [
				'jumlah' => $jumlahinput,
				'menit'  => $menitinput
			],
			'disetujui' => [
				'jumlah' =>  $jumlahDisetujui,
				'menit'  =>  $menitDisetujui
			]
		];

		$data['kinerja'] = $kinerja;

		$this->load->view('kinerja/kalender', $data);
	}

	public function view_form_input_aktifitas()
	{
		$data['tgl'] = $this->input->post('tgl');
		$this->load->view('kinerja/form_input', $data);
	}

	public function view_list_input_aktifitas()
	{
		$tgl = $this->input->post('tgl');
		$this->db->select('a.*, b.nama_kegiatan as indikator');
		$this->db->where('tgl', $tgl);
		$this->db->where('id_pegawai', $this->session->userdata('id_pegawai'));
		$this->db->from('ts_kinerja a');
		$this->db->join('mst_indikator_kegiatan b', 'a.id_indikator = b.id', 'left');

		$data['list'] = $this->db->get()->result();

		$data['tgl'] = $tgl;


		$this->load->view('kinerja/list', $data);
	}



	function getInputanAktifitas()
	{
		$id_pegawai = $this->session->userdata('id_pegawai');
		$tgl        = $this->input->post('tanggal');

		$detail_pegawai   = $this->Pegawai_model->getDataEditPegawai($id_pegawai);
		$nip = $detail_pegawai[0]->nip;
		$pin = substr($nip, -4);


		$tanggal = format_db($tgl);
		$data['dataAktifitas'] = $this->Kinerja_model->getDataInputAktifitas($id_pegawai, $tanggal);
		$data['absensiHarian'] = $this->Presensi_model->getDataAbsensi($pin, $tanggal);
		$data['tanggal'] = $tanggal;

		$this->load->view('kinerja/view_inputan_aktifitas', $data);
	}

	function getDataEditAktifitas()
	{

		$id = $this->input->post('id');

		$data['dataAktifitas'] = $this->Kinerja_model->getDataEditAktifitas($id);
		$this->load->view('kinerja/view_edit_aktifitas', $data);
	}

	function cekTanggalAktifitas()
	{
		$tanggal        = $this->input->post('tanggal');
		//echo 'allowed';
		$bulanNow       = date('m');
		$bulanAktifitas = date('m', strtotime($tanggal));
		//echo 'allowed';

		//print_array($this->session->userdata());

		$id_pegawai = $this->session->userdata('id_pegawai');

		$tanggal = format_db($tanggal);
		$cekCuti       = $this->Cuti_model->cekCutiPegawai($tanggal, $id_pegawai);

		$cekIzinSakit  = $this->Cuti_model->cekIzinSakitPegawai($tanggal, $id_pegawai);


		if (count($cekCuti) > 0) {
			echo 'restricted3';
			exit;
		}

		if (count($cekIzinSakit) > 0) {
			echo 'restricted4';
			exit;
		}

		$tgl_now = date('d');

		if ($bulanAktifitas < $bulanNow) {
			if ($tgl_now < 6) {
				echo 'allowed';
			} else {
				echo 'allowed';
			}
		} else {
			echo 'allowed';
		}
	}



	function ajaxSearchIndikator()
	{
		$keyword = $this->input->post('keyword');
		$sql = "Select kode_subkegiatan, nama_kegiatan, satuan FROM mst_indikator_kegiatan WHERE nama_kegiatan like '%$keyword%' AND kode_subkegiatan != 0";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		for ($i = 0; $i < count($row); $i++) {
			$nama_kegiatan = $row[$i]->nama_kegiatan;
			$satuan = $row[$i]->satuan;
			$kode_subkegiatan = $row[$i]->kode_subkegiatan;
			echo '<div class="list-indikator" id="' . $kode_subkegiatan . '-+-' . $nama_kegiatan . '"> ' . $nama_kegiatan . ' <br>  Satuan : <strong>' . $satuan . '</strong> </div>';
		}

		echo '<script>

				$(".list-indikator").click(function(){
					$("#ajaxlist_indikator").hide();
					var data_indikator = $(this).attr("id");
					var pecah = data_indikator.split("-+-");
					var kode = pecah[0];
					var nama_indikator = pecah[1];
					$("#indikator").val(nama_indikator);
				});


		  </script>';
	}

	function ajaxGetKeteranganAktifitas()
	{
		$id_pegawai = $this->session->userdata('id_pegawai');
		$sql = "Select ket FROM ts_kinerja WHERE id_pegawai = '$id_pegawai' GROUP BY ket";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		for ($i = 0; $i < count($row); $i++) {
			$ket = $row[$i]->ket;

			echo '<div class="list-keterangan" id="' . $ket . '"> ' . $ket . '</div>';
		}

		echo '<script>

				$(".list-keterangan").click(function(){
					$("#list_keterangan").hide();
					var keterangan = $(this).attr("id");

					$("#keterangan").val(keterangan);


				});


		  </script>';
	}

	function ajaxGetFrequentAktifitas()
	{
		$id_pegawai = $this->session->userdata('id_pegawai');
		$sql = "Select nama_kegiatan, waktu_efektif FROM ts_kinerja WHERE id_pegawai = '$id_pegawai' GROUP BY nama_kegiatan ";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		for ($i = 0; $i < count($row); $i++) {
			$nama_kegiatan = $row[$i]->nama_kegiatan;
			$waktu = $row[$i]->waktu_efektif;

			echo '<div class="list-aktifitas" id="' . $nama_kegiatan . '--+--' . $waktu . '"> ' . $nama_kegiatan . ' <br>  waktu : <strong>' . $waktu . '</strong> menit</div>';
		}

		echo '<script>

				$(".list-aktifitas").click(function(){
					$("#ajaxlist_aktifitas").hide();
					var data_aktifitas = $(this).attr("id");
					var pecah = data_aktifitas.split("--+--");
					var nama_aktifitas = pecah[0];
					var waktu_efektif = pecah[1];
					$("#aktifitas").val(nama_aktifitas);
					$("#waktu_efektif").val(waktu_efektif);

					$("#jam_mulai").focus();

				});


		  </script>';
	}

	function ajaxSearchAktifitas()
	{

		$keyword = $this->input->post('keyword');
		$sql = "Select nama_kegiatan, waktu FROM mst_kegiatan WHERE nama_kegiatan like '%$keyword%'";
		$qry = $this->db->query($sql);
		$row = $qry->result();

		for ($i = 0; $i < count($row); $i++) {
			$nama_kegiatan = $row[$i]->nama_kegiatan;
			$waktu = $row[$i]->waktu;

			echo '<div class="list-aktifitas" id="' . $nama_kegiatan . '--+--' . $waktu . '"> ' . $nama_kegiatan . ' <br>  waktu : <strong>' . $waktu . '</strong> menit</div>';
		}

		echo '<script>

				$(".list-aktifitas").click(function(){
					$("#ajaxlist_aktifitas").hide();
					var data_aktifitas = $(this).attr("id");
					var pecah = data_aktifitas.split("--+--");
					var nama_aktifitas = pecah[0];
					var waktu_efektif = pecah[1];
					$("#aktifitas").val(nama_aktifitas);
					$("#waktu_efektif").val(waktu_efektif);

					$("#jam_mulai").focus();

				});


		  </script>';
	}

	// function insert_aktifitas()
	// {
	// 	$action = $this->input->post('action');
	// 	$id_aktifitas = $this->input->post('id_aktifitas');


	// 	if ($id_aktifitas == '') {
	// 		$this->Kinerja_model->insertAktifitas();
	// 		echo 'aktifitas berhasil disimpan';
	// 	} else {
	// 		$this->Kinerja_model->updateAktifitas($id_aktifitas);
	// 		echo 'aktifitas berhasil diubah';
	// 	}

	// 	$tgl        = $this->input->post('tanggal');
	// 	$periode    = date('Y-m', strtotime($tgl));
	// 	$id_pegawai = $this->session->userdata('id_pegawai');
	// 	$jmlhInput  = $this->Kinerja_model->getJumlahInputPerBulan($id_pegawai, $periode);

	// 	$cekRekapInput = $this->Kinerja_model->rekap_input_kinerja($id_pegawai, $periode);
	// 	if ($cekRekapInput == 0) {
	// 		$newData = array(
	// 			'id_pegawai' => $id_pegawai,
	// 			'periode' => $periode,
	// 			'total_input' => $jmlhInput,
	// 			'disetujui' => 0,
	// 			'ditolak' => 0
	// 		);

	// 		$this->db->insert('rekap_input_kinerja', $newData);
	// 	} else {
	// 		$id = $cekRekapInput;
	// 		$this->db->where('id', $id);
	// 		$this->db->set('total_input',  $jmlhInput);
	// 		$this->db->update('rekap_input_kinerja');
	// 	}
	// }

	public function insert_aktifitas()
	{
		$id_pegawai = $this->session->userdata('id_pegawai');
		$tgl        = $this->input->post('tanggal');
		$periode    = date('Y-m', strtotime($tgl));

		$id_aktifitas = $this->input->post('id_aktifitas');

		if ($id_aktifitas == '') {
			$this->Kinerja_model->insertAktifitas();
		} else {
			$this->Kinerja_model->updateAktifitas($id_aktifitas);
		}

		// 🔹 total per tanggal (buat kalender)
		$totalTanggal = $this->Kinerja_model
			->getTotalMenitPerTanggal($id_pegawai, $tgl);

		// 🔹 summary bulan
		$totalInput = $this->Kinerja_model
			->getSummaryInput($id_pegawai, $periode);

		$disetujui = $this->Kinerja_model
			->getSummaryDisetujui($id_pegawai, $periode);

		echo json_encode([
			'status' => true,
			'tgl' => $tgl,
			'calendar' => [
				'total_menit' => $totalTanggal
			],
			'summary' => [
				'total_input' => [
					'jumlah' => isset($totalInput->jumlah) ? $totalInput->jumlah : 0,
					'menit'  => isset($totalInput->menit) ? $totalInput->menit : 0

				],
				'disetujui' => [
					'jumlah' => isset($disetujui->jumlah) ? $disetujui->jumlah : 0,
					'menit'  => isset($disetujui->menit) ? $disetujui->menit : 0

				]
			]
		]);
	}



	function ajaxDeleteAktifitas()
	{
		$id_aktifitas = $this->input->post('id');

		$this->db->where('id', $id_aktifitas);
		$this->db->delete('ts_kinerja');
		echo 'aktifitas telah dihapus';
	}


	function hitung_volume()
	{
		$waktu_efektif = $this->input->post('waktu_efektif');
		$jam_mulai = $this->input->post('jam_mulai');
		$jam_selesai = $this->input->post('jam_selesai');

		$to_time   = strtotime($jam_mulai);
		$from_time = strtotime($jam_selesai);
		$diff      = round(abs($to_time - $from_time) / 60, 2);


		$wktu = number_format($diff / $waktu_efektif, 2);

		$expl = explode(".", $wktu);
		$ex1  = $expl[0];
		$ex2  = $expl[1];

		if ($ex2 < 60) {
			$volume = $ex1;
		} else {

			$volume = $ex1 + 1;
		}

		echo $volume;
	}





	function tarik_data_aktifitas()
	{
		$nip = $this->session->userdata('nip');
		$id_pegawai = $this->session->userdata('id_pegawai');

		$data_ekin = $this->Kinerja_model->getIDPegawaiekin($nip);

		$id_pegawai_ekin = $data_ekin[0]->id_pegawai;


		$getInputan = $this->Kinerja_model->getInputan($id_pegawai_ekin);


		if (count($getInputan) > 0) {
			foreach ($getInputan as $akt) {

				$tgl = $akt->tgl;
				$jns_kegiatan = $akt->jns_kegiatan;
				$id_kegiatan = $akt->id_kegiatan;
				$jam_mulai = $akt->jam_mulai;
				$jam_selesai = $akt->jam_selesai;
				$volume = $akt->volume;
				$ket  = $akt->ket;
				$nama_kegiatan  = $akt->nama_kegiatan;
				$waktu  = $akt->waktu;

				$total = $waktu * $volume;


				$new_data = array(
					'id_pegawai' => $id_pegawai,
					'tgl' => $tgl,
					'jns_kegiatan' => $jns_kegiatan,
					'id_indikator' => 0,
					'nama_kegiatan' => $nama_kegiatan,
					'jam_mulai' => $jam_mulai,
					'jam_selesai' => $jam_selesai,
					'volume' => $volume,
					'waktu_efektif' => $waktu,
					'total' =>  $total,
					'ket' =>  $ket
				);

				$this->db->insert('ts_kinerja', $new_data);
			}



			echo '
			<h3>Success tarik data kinerja</h3>
			<a href="' . base_url() . 'kinerja/index">Kembali</a>';
		} else {
			echo '
			<h3>Gagal Tarik data</h3>
			<a href="' . base_url() . 'kinerja/index">Kembali</a>';
		}
	}



	// function delete_aktifitas($id_pegawai)
	// {
	// 	$sql = "SELECT id FROM ts_kinerja where id_pegawai = $id_pegawai AND tgl like '2024-01%'";
	// 	$qry = $this->db->query($sql);
	// 	$row = $qry->result();

	// 	for ($i = 0; $i < count($row); $i++) {
	// 		$this->db->where('id', $row[$i]->id);
	// 		$this->db->delete('ts_kinerja');
	// 	}
	// 	#print_array($row);


	// 	$this->session->set_flashdata('message', '<strong>Success!!! </strong> Data aktifitas  telah dihapus');
	// 	redirect('admin/pegawai/data_pegawai/non_pns');
	// }

	public function delete_aktifitas()
	{
		$id  = $this->input->post('id');
		$tgl = $this->input->post('tgl');

		$this->db->where('id', $id)->delete('ts_kinerja');

		$id_pegawai = $this->session->userdata('id_pegawai');
		$periode    = date('Y-m', strtotime($tgl));

		// total per tanggal
		$totalTanggal = $this->Kinerja_model->getTotalMenitPerTanggal($id_pegawai, $tgl);

		// summary
		$totalInput = $this->Kinerja_model->getSummaryInput($id_pegawai, $periode);
		$disetujui  = $this->Kinerja_model->getSummaryDisetujui($id_pegawai, $periode);

		echo json_encode([
			'status' => true,
			'tgl' => $tgl,
			'calendar' => [
				'total' => isset($totalTanggal->total) ? $totalTanggal->total : 0,
				'bg'    => isset($totalTanggal->bg) ? $totalTanggal->bg : ''
			],
			'summary' => [
				'total_input' => [
					'jumlah' => isset($totalInput->jumlah) ? $totalInput->jumlah : 0,
					'menit'  => isset($totalInput->menit) ? $totalInput->menit : 0
				],
				'disetujui' => [
					'jumlah' => isset($disetujui->jumlah) ? $disetujui->jumlah : 0,
					'menit'  => isset($disetujui->menit) ? $disetujui->menit : 0
				]
			]
		]);
	}

//
// 	function jumlahPegawai($jns_pegawai=''){
//
// 	    $sql = "SELECT id_pegawai FROM mst_pegawai WHERE jns_pegawai = 'non_pns'";
// 		$qry = $this->db->query($sql);
// 		$row = $qry->num_rows();
//
// 		echo $row;
// 	}



	function capaian()
	{

		$id_pegawai = $this->session->userdata('id_pegawai');
		$nip        = $this->session->userdata('nip');
		$periode	 = $this->getPeriodeAktif();

		$bulan 		 = $periode['bulan'];
		$tahun 		 = $periode['tahun'];

		$data['bulan'] = $bulan;
		$data['tahun'] = $tahun;
		$data['periode']       = $periode['periode'];
		$data['nama_bulan']    = $periode['nama_bulan'];
		$data['detail_pegawai'] = $this->Pegawai_model->getDetailPegawai($id_pegawai);

		$data['capaian_pertahun'] = $this->Kinerja_model->getCapaianPegawaiPertahun($nip, $tahun);

		$this->load->view('kinerja/capaian_kinerja', $data);
	}

	function detail_capaian($id)
	{
		$id_pegawai = $this->session->userdata('id_pegawai');
		$nip        = $this->session->userdata('nip');
		if (!$id_pegawai || !$nip) {
			show_404();
			return;
		}
		$detail = $this->Kinerja_model->getDetailCapaian($id, $nip);
		if (!$detail || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $detail->periode)) {
			show_404();
			return;
		}

		list($tahun, $bulan) = explode('-', $detail->periode);
		$this->load->model('Admin_cuti_model');
		$data['tahun'] = $tahun;
		$data['periode'] = $detail->periode;
		$data['nama_bulan'] = getBulan($bulan);
		$data['detail_pegawai'] = $this->Pegawai_model->getDetailPegawai($id_pegawai);
		if (empty($data['detail_pegawai']) || (string) $data['detail_pegawai'][0]->nip !== (string) $nip) {
			show_404();
			return;
		}
		$data['detail'] = $detail;
		$data['absensi'] = $this->Presensi_model->getRekapAbsensiPegawai($id_pegawai, $detail->periode);
		$data['cuti'] = $this->Admin_cuti_model->getCutiPegawai($id_pegawai, $bulan, $tahun);
		$data['aktifitas'] = $this->Kinerja_model->getSummaryKinerjaLengkap($id_pegawai, $detail->periode);
		$data['perilaku'] = $this->Kinerja_model->getDetailPerilaku($id_pegawai, $bulan, $tahun);
		$data['berakhlak'] = $this->Kinerja_model->getDetailBerakhlak($id_pegawai, $detail->periode);
		$data['rekap_berakhlak'] = $this->Kinerja_model->get_nilai_akhir_sikap_pegawai($id_pegawai, $detail->periode);
		$data['tkd'] = $this->Laporan_model->getRekapTKDPegawai($nip, $detail->periode);
		$this->load->view('kinerja/detail_capaian', $data);
	}

	function cetak_capaian($id){

		$id_pegawai = $this->session->userdata('id_pegawai');
		$nip        = $this->session->userdata('nip');
		if (!$id_pegawai || !$nip) {
			show_404();
			return;
		}
		$detail = $this->Kinerja_model->getDetailCapaian($id, $nip);
		if (!$detail || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $detail->periode)) {
			show_404();
			return;
		}

		list($tahun, $bulan) = explode('-', $detail->periode);

		$data['detail_pegawai'] = $this->Pegawai_model->getDetailPegawai($id_pegawai);
		if (empty($data['detail_pegawai']) || (string) $data['detail_pegawai'][0]->nip !== (string) $nip) {
			show_404();
			return;
		}
		$id_validator = $data['detail_pegawai'][0]->id_validator;
		$data['validator'] = !empty($id_validator) ? $this->Pegawai_model->getDetailPegawai($id_validator) : array();
		$data['tahun'] = $tahun;
		$data['nama_bulan'] = getBulan($bulan);
		$data['detail'] = $detail;
		$data['renkin'] = $this->rm->getRenkinBulanan($id_pegawai, $tahun, $bulan);
		$data['aspek_berakhlak'] = $this->Kinerja_model->getDataBerakhlak();
		$data['berakhlak'] = $this->Kinerja_model->getDetailBerakhlak($id_pegawai, $detail->periode, 'bulanan');
		$data['rekap_berakhlak'] = $this->Kinerja_model->get_nilai_akhir_sikap_pegawai($id_pegawai, $detail->periode, 'bulanan');

		$this->load->view('kinerja/cetak_capaian', $data);
	}


	function renkin()
	{

		$id_pegawai = $this->session->userdata('id_pegawai');
		$tahun = $this->input->get('tahun');
		if (!preg_match('/^\d{4}$/', (string) $tahun)) {
			$tahun = date('Y');
		}

		$data['tahun_renkin'] = (int) $tahun;
		$data['tahun_awal'] = date('Y') - 5;
		$data['tahun_akhir'] = date('Y') + 1;
		$data['list_renkin'] = $this->rm->getDataRenkinPegawai($id_pegawai, (int) $tahun);
		$data['perilaku_tahunan'] = $this->rm->getPerilakuTahunan($id_pegawai, (int) $tahun);
		$data['lampiran_renkin'] = $this->rm->getLampiranRenkin($id_pegawai, (int) $tahun);
		$data['lampiran_input'] = $this->session->flashdata('lampiran_input');
		$data['can_add_indikator'] = true;
		$data['indikator_terpilih'] = array();
		foreach ($data['list_renkin'] as $renkin) {
			$data['indikator_terpilih'][] = (int) $renkin->id_indikator;
			if ((int) $renkin->status !== 0) {
				$data['can_add_indikator'] = false;
			}
		}
		$data['indikator_master'] = $data['can_add_indikator'] ? $this->rm->getIndikatorAktif() : array();
		$this->load->view('kinerja/renkin', $data);
	}

	function simpan_lampiran_renkin()
	{
		if ($this->input->method(TRUE) !== 'POST') {
			show_404();
		}
		$tahun = $this->input->post('tahun');
		if (!is_string($tahun) || !preg_match('/^[0-9]{4}$/', $tahun) || (int) $tahun < 2001 || (int) $tahun > 2100) {
			show_error('Tahun Renkin tidak valid.', 400);
		}
		$input = $this->input->post('lampiran');
		$jenis_list = ['dukungan', 'pertanggungjawaban', 'konsekuensi'];
		$lampiran = [];
		$valid = is_array($input) && count($input) === count($jenis_list);
		foreach ($jenis_list as $jenis) {
			$lampiran[$jenis] = [];
			if (!isset($input[$jenis]) || !is_array($input[$jenis]) || count($input[$jenis]) > 100) {
				$valid = false;
				continue;
			}
			foreach ($input[$jenis] as $isi) {
				if (!is_string($isi)) {
					$valid = false;
					continue;
				}
				if (strlen($isi) > 60000) {
					$valid = false;
				}
				if (trim($isi) !== '') {
					$lampiran[$jenis][] = trim($isi);
				}
			}
		}
		if (!$valid) {
			$result = ['success' => false, 'message' => 'Data lampiran tidak valid atau terlalu panjang.'];
		} else {
			$result = $this->rm->simpanLampiranRenkin($this->session->userdata('id_pegawai'), (int) $tahun, $lampiran);
		}
		if (!$result['success']) {
			$this->session->set_flashdata('lampiran_input', $lampiran);
		}
		$type = $result['success'] ? 'success' : 'danger';
		$this->session->set_flashdata('message', '<div class="alert alert-' . $type . '">' . html_escape($result['message']) . '</div>');
		redirect('kinerja/renkin?tahun=' . (int) $tahun . '#lampiran');
	}

	function input_renkin_atasan(){
		$id_renkin = (int) $this->input->post('id_renkin');
		$renkin_atasan = $this->input->post('renkin_atasan');
		$rencana_hasil = $this->input->post('rencana_hasil');

		$update_data = [
			'renkin_atasan' => $renkin_atasan,
			'rencana_hasil_kerja' => $rencana_hasil
		];

		$this->db->where('id', $id_renkin);
		$this->db->update('ts_renkin', $update_data);
		$this->session->set_flashdata('status', 'sukses');
		redirect('kinerja/renkin');


	}


	function getDataEdtRenkin()
	{
		$id_renkin = (int) $this->input->get('id_renkin');
		$id_pegawai = $this->session->userdata('id_pegawai');
		$response = ['status' => false, 'message' => 'Detail Renkin tidak ditemukan.'];

		if ($id_renkin > 0) {
			$renkin = $this->rm->getRenkinPegawaiById($id_renkin, $id_pegawai);
			if (!empty($renkin)) {
				$response = [
					'status' => true,
					'data' => $renkin
				];
			}
		}

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($response));
	}
	function tambah_indikator_renkin()
	{
		if ($this->input->method(TRUE) !== 'POST') {
			show_404();
		}

		$tahun_input = $this->input->post('tahun');
		$indikator_input = $this->input->post('id_indikator');
		$target_input = $this->input->post('target_tahunan');
		$tahun = is_string($tahun_input) && preg_match('/^\d{4}$/', $tahun_input) ? (int) $tahun_input : (int) date('Y');
		if (!is_string($tahun_input) || !preg_match('/^\d{4}$/', $tahun_input) || $tahun < 2001 || $tahun > 2100 || !is_string($indikator_input) || !ctype_digit($indikator_input) || (int) $indikator_input <= 0) {
			$result = ['success' => false, 'message' => 'Tahun atau indikator tidak valid.'];
		} elseif (!is_string($target_input) || !preg_match('/^[0-9]{1,10}$/', $target_input) || (float) $target_input > 2147483647) {
			$result = ['success' => false, 'message' => 'Target tahunan harus berupa bilangan bulat antara 0 dan 2147483647.'];
		} else {
			$result = $this->rm->tambahIndikatorRenkin($this->session->userdata('id_pegawai'), $tahun, (int) $indikator_input, (int) $target_input);
		}
		$type = $result['success'] ? 'success' : 'warning';
		$this->session->set_flashdata('message', '<div class="alert alert-' . $type . '">' . html_escape($result['message']) . '</div>');
		redirect('kinerja/renkin?tahun=' . $tahun . '#kinerja-utama');
	}

	function hapus_indikator_renkin()
	{
		if ($this->input->method(TRUE) !== 'POST') {
			show_404();
		}

		$tahun_input = $this->input->post('tahun');
		$id_input = $this->input->post('id_renkin');
		if (!is_string($tahun_input) || !preg_match('/^[0-9]{4}$/', $tahun_input) || (int) $tahun_input < 2001 || (int) $tahun_input > 2100) {
			show_error('Tahun Renkin tidak valid.', 400);
		}
		$tahun = (int) $tahun_input;
		if (!is_string($id_input) || !ctype_digit($id_input) || (int) $id_input <= 0) {
			$result = ['success' => false, 'message' => 'Indikator Renkin tidak valid.'];
		} else {
			$result = $this->rm->hapusIndikatorRenkin((int) $id_input, $this->session->userdata('id_pegawai'), $tahun);
		}
		$type = $result['success'] ? 'success' : 'danger';
		$this->session->set_flashdata('message', '<div class="alert alert-' . $type . '">' . html_escape($result['message']) . '</div>');
		redirect('kinerja/renkin?tahun=' . $tahun . '#kinerja-utama');
	}

	function ajax_get_detail_renkin()
	{
		$id_renkin = (int) $this->input->get('id_renkin');
		$bulan = (int) $this->input->get('bulan');
		$id_pegawai = $this->session->userdata('id_pegawai');
		$response = ['status' => false, 'message' => 'Detail Renkin tidak ditemukan.'];

		if ($id_renkin > 0 && $bulan >= 1 && $bulan <= 12) {
			$renkin = $this->rm->getRenkinPegawaiById($id_renkin, $id_pegawai);
			$detail = empty($renkin) ? null : $this->rm->getRenkinDetailByMonth($id_renkin, $bulan);

			if (!empty($renkin) && !empty($detail)) {
				$response = [
					'status' => true,
					'data' => [
						'id_renkin' => (int) $renkin->id,
						'indikator' => $renkin->indikator,
						'satuan' => $renkin->satuan,
						'tahun' => (int) $renkin->tahun,
						'target_tahunan' => $renkin->target_tahunan,
						'bulan' => (int) $detail->bulan,
						'target_bulanan' => $detail->target,
						'realisasi' => $detail->realisasi
					]
				];
			}
		}

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($response));
	}



	function buat_renkin()
	{
		if ($this->input->method(TRUE) !== 'POST') {
			show_404();
		}

		$this->load->library('form_validation');
		$this->form_validation->set_rules('tahun', 'Tahun', 'required|exact_length[4]|integer|greater_than[2000]|less_than[2101]');

		$tahun = (int) $this->input->post('tahun');
		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('message', '<div class="alert alert-danger">Tahun Renkin tidak valid.</div>');
			redirect('kinerja/renkin?tahun=' . $tahun);
		}

		$result = $this->rm->createRenkinPegawai($this->session->userdata('id_pegawai'), $tahun);
		$type = $result['success'] ? 'success' : 'warning';
		$this->session->set_flashdata('message', '<div class="alert alert-' . $type . '">' . $result['message'] . '</div>');
		redirect('kinerja/renkin?tahun=' . $tahun);
	}

	function update_target_renkin()
	{
		if ($this->input->method(TRUE) !== 'POST') {
			show_404();
		}

		$id_renkin = (int) $this->input->post('id_renkin');
		$id_pegawai = $this->session->userdata('id_pegawai');
		$renkin = $this->rm->getRenkinPegawaiById($id_renkin, $id_pegawai);
		if (empty($renkin)) {
			show_404();
		}

		$target_tahunan = $this->input->post('target_tahunan');
		$target_bulanan = $this->input->post('target_bulanan');
		$valid = is_numeric($target_tahunan) && (float) $target_tahunan >= 0 && is_array($target_bulanan);

		if ($valid) {
			for ($bulan = 1; $bulan <= 12; $bulan++) {
				if (!isset($target_bulanan[$bulan]) || !is_numeric($target_bulanan[$bulan]) || (float) $target_bulanan[$bulan] < 0) {
					$valid = false;
					break;
				}
			}
		}

		if (!$valid) {
			$this->session->set_flashdata('message', '<div class="alert alert-danger">Target tahunan dan target bulanan harus berupa angka nol atau lebih.</div>');
			redirect('kinerja/renkin?tahun=' . (int) $renkin->tahun);
		}

		$success = $this->rm->updateTargetRenkin($id_renkin, $id_pegawai, $target_tahunan, $target_bulanan);
		if ($success) {
			$message = '<div class="alert alert-success">Target Renkin berhasil diperbarui.</div>';
		} else {
			$message = '<div class="alert alert-danger">Target Renkin gagal diperbarui.</div>';
		}

		$this->session->set_flashdata('message', $message);
		redirect('kinerja/renkin?tahun=' . (int) $renkin->tahun);
	}

	function ajukan_renkin(){
		if ($this->input->method(TRUE) !== 'POST') {
			show_404();
		}
		$tahun = $this->input->post('tahun');
		if (!is_string($tahun) || !preg_match('/^[0-9]{4}$/', $tahun) || (int) $tahun < 2001 || (int) $tahun > 2100) {
			show_error('Tahun Renkin tidak valid.', 400);
		}
		$result = $this->rm->ajukanRenkinDenganLampiran($this->session->userdata('id_pegawai'), (int) $tahun);
		$type = $result['success'] ? 'success' : 'danger';
		$this->session->set_flashdata('message', '<div class="alert alert-' . $type . '">' . html_escape($result['message']) . '</div>');
		redirect('kinerja/renkin?tahun=' . (int) $tahun . ($result['success'] ? '' : '#lampiran'));
	}

	function update_realisasi(){
		$id_renkin = $this->input->post('id_renkin');
		$bulan = $this->input->post('bulan');
		$realisasi = $this->input->post('realisasi');

		$dataUpdate = [
			'realisasi' => $realisasi,
			'updated_at' => date('Y-m-d H:i:s')
		];

		$this->db->where('id_renkin', $id_renkin);
		$this->db->where('bulan', $bulan);
		$update = $this->db->update('ts_renkin_detail', $dataUpdate);

		if($update){
			// Set flashdata sukses
			$this->session->set_flashdata('status', 'sukses');
			$this->session->set_flashdata('pesan', 'Data realisasi berhasil diperbarui!');
		} else {
			// Set flashdata gagal
			$this->session->set_flashdata('status', 'gagal');
			$this->session->set_flashdata('pesan', 'Gagal memperbarui data realisasi.');
		}

		// Alihkan kembali ke halaman form (sesuaikan URL-nya)
		redirect('kinerja/renkin');
	}

}
