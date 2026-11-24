<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Laporan  extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Ekin_model');
		//$this->db = $this->load->database('ekin', true);
		$this->load->model('master_model');
		$this->load->model('Absensi_model');
		$this->load->model('Laporan_model');
		$this->load->model('Pegawai_model');
		$this->load->model('Kinerja_model');
		$this->Ekin_model->cekSessionLogin();
		$this->load->helper('text');
	}

	function index()
	{
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		$orderBy   = $this->session->userdata('order_by');
		$sortBy    = $this->session->userdata('sort_by');

		$periode = $tahun . '-' . $bulan;

		if ($orderBy == '') {
			$orderBy   = 'a.total_kinerja';
			$sortBy    = 'ASC';
		}

		$usergroup 			  = $this->session->userdata('usergroup');
		$data['menu']         = $this->master_model->getMenu($usergroup);
		$data['data_pegawai']    = $this->Pegawai_model->getListLaporanPegawai();
		$data['page']    = 'laporan/index';
		$data['title_page']    = 'Laporan TKD';
		$this->load->view('laporan/main', $data);
	}

	public function creata_listing_tkd()
	{
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		$orderBy   = $this->session->userdata('order_by');
		$sortBy    = $this->session->userdata('sort_by');

		$periode = $tahun . '-' . $bulan;

		if ($orderBy == '') {
			$orderBy   = 'a.total_kinerja';
			$sortBy    = 'ASC';
		}

		$usergroup 			  = $this->session->userdata('usergroup');
		$data['menu']         = $this->master_model->getMenu($usergroup);
		$data['data_pegawai']    = $this->Pegawai_model->getListLaporanPegawai();


		$this->load->view('laporan/laporan_plain', $data);
	}
	function export_excel()
	{
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		$orderBy   = $this->session->userdata('order_by');
		$sortBy    = $this->session->userdata('sort_by');

		$periode = $tahun . '-' . $bulan;

		if ($orderBy == '') {
			$orderBy   = 'a.total_kinerja';
			$sortBy    = 'ASC';
		}

		$usergroup 			  = $this->session->userdata('usergroup');
		$data['menu']         = $this->master_model->getMenu($usergroup);
		$data['data_pegawai']    = $this->Pegawai_model->getListLaporanPegawai();


		$this->load->view('laporan/export_laporan', $data);
	}

	function changeMonth()
	{

		$this->session->set_userdata($this->input->post());
		redirect('laporan/index');
	}

	function create_data_list()
	{

		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		if (strlen($bulan)) {
			$bulan = '0' . $bulan;
		}

		$periode = $tahun . '-' . $bulan;

		$today = date('Y-m-d');

		$dataPegawai = $this->Pegawai_model->getListLaporanPegawai();

		for ($i = 0; $i < count($dataPegawai); $i++) {
			$tgl_masuk = $dataPegawai[$i]->tgl_masuk;
			$dif = datediff('d', $tgl_masuk, $today);
			$id_pegawai = $dataPegawai[$i]->id_pegawai;

			$dataInsert = array(
				'id' => $this->Laporan_model->getlastIDListing(),
				'periode' => $periode,
				'nip' => $dataPegawai[$i]->nip,
				'nama' =>   $dataPegawai[$i]->nama,
				'jabatan' => $dataPegawai[$i]->jabatan,
				'npwp' => $dataPegawai[$i]->npwp,
				'tkd_pokok' => $dataPegawai[$i]->total,
				'capaian' => 0,
				'total_tkd' => 0,
				'pph21' => 0,
				'bpjs_kes' => 0,
				'jamsostek' => 0,
				'thp' => 0,
				'no_rekening' => $dataPegawai[$i]->no_rekening,
				'status_kerja' => $dataPegawai[$i]->status_kerja,
				'id_jabatan' => $dataPegawai[$i]->id_jabatan,
				'masa_kerja' => $dif,
				'keterangan' => ''

			);
			$this->db->insert('ts_listing_tkd', $dataInsert);
		}


		echo 'data inserted';
	}


	function updateListingTKD()
	{
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		$prd = $tahun . '-' . $bulan;
		$periode = date('Y-m', strtotime($prd));

		$this->db->select('nip, nama');
		$this->db->where('periode', $periode);
		$qry = $this->db->get('ts_listing_tkd');
		$data_tkd    = $qry->result();

		for ($a = 0; $a < count($data_tkd); $a++) {
			$nip = $data_tkd[$a]->nip;
			$this->db->where('nip', $nip);
			$this->db->set('updated_count', 0);
			$this->db->update('ts_listing_tkd');
		}


		redirect('laporan/update_listing_tkd_perpegawai');
	}




	public function change_status_cuti($id, $new_status)
	{

		if ($new_status == 1) {

			$qry = $this->db->get_where('ts_listing_tkd', array('id' => $id), 1, 0);
			$row    = $qry->result();

			$tkd_pokok = $row[0]->tkd_pokok;
			$capaian   = 50;
			$bpjs_kes  = $row[0]->bpjs_kes;
			$jamsostek = $row[0]->jamsostek;

			$totalBruto = ($tkd_pokok * $capaian) / 100;
			$ppn21      = $totalBruto * 0.05;

			$total_potongan =  $ppn21 + $bpjs_kes + $jamsostek;

			$totalTKD = $totalBruto - $total_potongan;

			$dataUpdate = array(
				'tkd_pokok' => $tkd_pokok,
				'capaian' =>  $capaian,
				'total_tkd' => $totalBruto,
				'pph21' => $ppn21,
				'bpjs_kes' => $bpjs_kes,
				'jamsostek' => $jamsostek,
				'thp' => $totalTKD,
				'cuti_nifas' => 1,
				'check_data' => 1,

			);

			$this->db->where('id', $id);
			$this->db->update('ts_listing_tkd', $dataUpdate);
		} else {
			$this->db->where('id', $id);
			$this->db->set('cuti_nifas', $new_status);
			$this->db->update('ts_listing_tkd');
		}





		redirect('laporan/index');
	}

	public function update_check_data($id, $new_status)
	{
		$this->db->where('id', $id);
		$this->db->set('check_data', $new_status);
		$this->db->update('ts_listing_tkd');

		redirect('laporan/index');
	}

	public function update_listing_tkd_allpegawai()
	{
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		$prd = $tahun . '-' . $bulan;
		$periode = date('Y-m', strtotime($prd));

		$getTotalJamKerja    = $this->master_model->getTotalJamKerja($bulan, $tahun);

		$this->db->select('nip, nama, masa_kerja');
		$qry = $this->db->get_where('ts_listing_tkd', array('periode' => $periode), 300, 0);
		$row    = $qry->result();
		$num    = $qry->num_rows();

		//print_array($row);

		echo '<table width="100%" border="1">';
		for ($i = 0; $i < $num; $i++) {

			$nip = $row[$i]->nip;
			$nama = $row[$i]->nama;
			$masa_kerja = $row[$i]->masa_kerja;

			$pin = substr($nip, -4);
			$detailPegawai = $this->Absensi_model->detailPegawaiAbsen($pin);
			$id_pegawai = $detailPegawai[0]->id_pegawai;
			$id_user = $this->Pegawai_model->getidPegawaiByNIP($nip);

			$getRekapAbsensi	 = $this->master_model->getRakapAbsensi($id_pegawai, $periode);
			$perilaku	 		 = $this->master_model->getPoinPerilaku($id_user, $bulan, $tahun);
			$menit_pengurang    = $getRekapAbsensi['menit_pengurang'];
			$menit_penambah     = $getRekapAbsensi['menit_penambah'];


			$data_kinerja = $this->Kinerja_model->getDataKinerja($id_user, $bulan, $tahun);

			$aktifitas_disetujui = $data_kinerja['disetujui'];

			$maks_menit_input      = $getTotalJamKerja - $menit_pengurang;
			$nilaiAktifitas        = $aktifitas_disetujui + $menit_penambah; # 6000+300

			$min              	   = min($nilaiAktifitas, $maks_menit_input);

			$capaian               = round(($min / $getTotalJamKerja) * 100, 2);
			$bobot_aktifitas       = round(($capaian * 70) / 100, 2);    //bobot aktifitas 

			$serapan  			   = SERAPAN;
			$totalPersen  		   = $bobot_aktifitas + $perilaku + $serapan;


			$query2 = $this->db->get_where('mst_gaji', array('nip' => $nip), 1, 0); //limit 500 offset 0
			$row2 = $query2->result();

			if (!empty($row)) {
				$gaji_pokok = $row2[0]->gaji_pokok;
				$tkd_pokok = $row2[0]->total; //tkd pokok
				$bpjs_kes = $row2[0]->bpjs_kes;
				$bpjs_tk = $row2[0]->bpjs_tk;
			} else {
				$tkd_pokok = 0;
				$bpjs_kes = 0;
				$bpjs_tk = 0;
				$gaji_pokok = 0;
			}

			$totalBruto = ($tkd_pokok * $totalPersen) / 100;


			if ($masa_kerja < 122) {
				$totalBruto  = $totalBruto * 0.75;
			}


			$ppn21      = $totalBruto * 0.05;



			if ($bpjs_kes == 0) {
				$potongan_bpjs_kes = 0;
			} else {
				$potongan_bpjs_kes = round($gaji_pokok * 0.02);
			}


			if ($bpjs_tk == 0) {
				$potongan_bpjs_tk = 0;
			} else {
				$potongan_bpjs_tk = round($gaji_pokok * 0.03);
			}


			$total_potongan =  $ppn21 + $potongan_bpjs_kes + $potongan_bpjs_tk;

			$totalTKD = $totalBruto - $total_potongan;

			if ($totalPersen > 92) {
				$check_data = '1';
			} else {
				$check_data = '0';
			}

			$dataUpdate = array(
				'tkd_pokok' => $tkd_pokok,
				'capaian' =>  $totalPersen,
				'total_tkd' => $totalBruto,
				'pph21' => $ppn21,
				'bpjs_kes' => $potongan_bpjs_kes,
				'jamsostek' => $potongan_bpjs_tk,
				'thp' => $totalTKD,
				'check_data' => $check_data,
				'cuti_nifas' => 0

			);

			$this->db->where('periode', $periode);
			$this->db->where('nip', $nip);
			$this->db->update('ts_listing_tkd', $dataUpdate);

			$rekapTKD =  $this->master_model->getDataRekapTKD($id_user, $bulan, $tahun);
			if (!empty($rekapTKD)) {

				$id = $rekapTKD[0]->id;
				$data = array(
					'nilai_aktifitas' => $capaian,
					'bobot_aktifitas' => $bobot_aktifitas,
					'perilaku' => $perilaku,
					'serapan' => $serapan,
					'total' => $totalPersen
				);

				$this->db->where('id', $id);
				$this->db->update('ts_rekap_tkd', $data);
			}
			echo '<tr>
						<td>' . $nip . '</td>
						<td>' . $nama . '</td>
						<td>' . $totalPersen . '</td>
						<td>' . rupiah($totalBruto) . '</td>
						<td>' . rupiah($ppn21) . '</td>
						<td>' . rupiah($potongan_bpjs_kes) . '</td>
						<td>' . rupiah($potongan_bpjs_tk) . '</td>
						<td>' . rupiah($totalTKD) . '</td>
						
			</tr>';




			// echo $totalTKD . '<br>';
		} ///-------------------------close loopp--------------------------------


		echo '<table>';
	}

	public function update_listing_tkd_perpegawai($nip)
	{
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		$prd = $tahun . '-' . $bulan;
		$periode = date('Y-m', strtotime($prd));

		$getTotalJamKerja    = $this->master_model->getTotalJamKerja($bulan, $tahun);

		$this->db->select('nip, nama, masa_kerja');
		$qry = $this->db->get_where('ts_listing_tkd', array('periode' => $periode, 'nip' => $nip), 1, 0);
		$row    = $qry->result();
		$num    = $qry->num_rows();


		echo '<table width="100%" border="1">';


		$nip = $row[0]->nip;
		$nama = $row[0]->nama;
		$masa_kerja = $row[0]->masa_kerja;

		$pin = substr($nip, -4);
		$detailPegawai = $this->Absensi_model->detailPegawaiAbsen($pin);
		$id_pegawai = $detailPegawai[0]->id_pegawai;
		$id_user = $this->Pegawai_model->getidPegawaiByNIP($nip);

		$getRekapAbsensi	 = $this->master_model->getRakapAbsensi($id_pegawai, $periode);
		$perilaku	 		 = $this->master_model->getPoinPerilaku($id_user, $bulan, $tahun);
		$menit_pengurang    = $getRekapAbsensi['menit_pengurang'];
		$menit_penambah     = $getRekapAbsensi['menit_penambah'];


		$data_kinerja = $this->Kinerja_model->getDataKinerja($id_user, $bulan, $tahun);

		$aktifitas_disetujui = $data_kinerja['disetujui'];

		$maks_menit_input      = $getTotalJamKerja - $menit_pengurang;
		$nilaiAktifitas        = $aktifitas_disetujui + $menit_penambah; # 6000+300

		$min              	   = min($nilaiAktifitas, $maks_menit_input);

		$capaian               = round(($min / $getTotalJamKerja) * 100, 2);
		$bobot_aktifitas       = round(($capaian * 70) / 100, 2);    //bobot aktifitas 

		$serapan  			   = SERAPAN;
		$totalPersen  		   = $bobot_aktifitas + $perilaku + $serapan;


		$query2 = $this->db->get_where('mst_gaji', array('nip' => $nip), 1, 0); //limit 500 offset 0
		$row2 = $query2->result();

		if (!empty($row)) {
			$gaji_pokok = $row2[0]->gaji_pokok;
			$tkd_pokok = $row2[0]->total; //tkd pokok
			$bpjs_kes = $row2[0]->bpjs_kes;
			$bpjs_tk = $row2[0]->bpjs_tk;
		} else {
			$tkd_pokok = 0;
			$bpjs_kes = 0;
			$bpjs_tk = 0;
			$gaji_pokok = 0;
		}

		$totalBruto = ($tkd_pokok * $totalPersen) / 100;


		if ($masa_kerja < 122) {
			$totalBruto  = $totalBruto * 0.75;
		}


		$ppn21      = $totalBruto * 0.05;



		if ($bpjs_kes == 0) {
			$potongan_bpjs_kes = 0;
		} else {
			$potongan_bpjs_kes = round($gaji_pokok * 0.02);
		}


		if ($bpjs_tk == 0) {
			$potongan_bpjs_tk = 0;
		} else {
			$potongan_bpjs_tk = round($gaji_pokok * 0.03);
		}


		$total_potongan =  $ppn21 + $potongan_bpjs_kes + $potongan_bpjs_tk;

		$totalTKD = $totalBruto - $total_potongan;

		if ($totalPersen > 92) {
			$check_data = '1';
		} else {
			$check_data = '0';
		}

		$dataUpdate = array(
			'tkd_pokok' => $tkd_pokok,
			'capaian' =>  $totalPersen,
			'total_tkd' => $totalBruto,
			'pph21' => $ppn21,
			'bpjs_kes' => $potongan_bpjs_kes,
			'jamsostek' => $potongan_bpjs_tk,
			'thp' => $totalTKD,
			'check_data' => $check_data,
			'cuti_nifas' => 0

		);

		$this->db->where('periode', $periode);
		$this->db->where('nip', $nip);
		$this->db->update('ts_listing_tkd', $dataUpdate);

		$rekapTKD =  $this->master_model->getDataRekapTKD($id_user, $bulan, $tahun);
		if (!empty($rekapTKD)) {

			$id = $rekapTKD[0]->id;
			$data = array(
				'nilai_aktifitas' => $capaian,
				'bobot_aktifitas' => $bobot_aktifitas,
				'perilaku' => $perilaku,
				'serapan' => $serapan,
				'total' => $totalPersen
			);

			$this->db->where('id', $id);
			$this->db->update('ts_rekap_tkd', $data);
		}
		echo '<tr>
						<td>' . $nip . '</td>
						<td>' . $nama . '</td>
						<td>' . $totalPersen . '</td>
						<td>' . rupiah($totalBruto) . '</td>
						<td>' . rupiah($ppn21) . '</td>
						<td>' . rupiah($potongan_bpjs_kes) . '</td>
						<td>' . rupiah($potongan_bpjs_tk) . '</td>
						<td>' . rupiah($totalTKD) . '</td>
						
			</tr>';


		echo '<table>';
	}


	public function get_detail($nip)
	{
		$usergroup 			  = $this->session->userdata('usergroup');
		$data['menu']         = $this->master_model->getMenu($usergroup);
		$this->load->view('laporan/info_detail_pegawai', $data);
	}


	public function detail_capaian($id_pegawai)
	{

		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		$data['detail_pegawai']    	 = $this->Ekin_model->getEditPegawai($id_pegawai);
		$query = $this->db->get_where('ts_rekap_tkd', array('bulan' => $bulan, 'tahun' => $tahun, 'id_pegawai' => $id_pegawai));
		$data['data_rekap_tkd']   = $query->result();
		$this->load->view('laporan/detail_capaian', $data);
	}

	public function ajaxGetDataAbsensi()
	{
		$nip = $this->input->post('nip');
		$pin = substr($nip, -4);

		$detailPegawai = $this->Absensi_model->detailPegawaiAbsen($pin);

		$id_pegawai = $detailPegawai[0]->id_pegawai;
		$shift = $detailPegawai[0]->shift;

		//print_array($detailPegawai);

		$data['id_pegawai'] = $id_pegawai;
		$data['pin'] = $pin;


		if ($shift == 0) {
			$this->load->view('dashboard/absen_reguler', $data);
		} else {
			$this->load->view('dashboard/absen_shift', $data);
		}
	}



	public function ajaxUpdateRekapAbsensi()
	{
		$nip = $this->input->post('nip');
		$pin = substr($nip, -4);
		$detailPegawai = $this->Absensi_model->detailPegawaiAbsen($pin);
		$id_pegawai = $detailPegawai[0]->id_pegawai;
		$shift = $detailPegawai[0]->shift;

		$periode_bulan   = $this->session->userdata('periode_bulan');
		$periode_tahun   = $this->session->userdata('periode_tahun');

		$prd = $periode_tahun . '-' . $periode_bulan;
		$periode = date('Y-m', strtotime($prd));

		if ($shift == 0) {
			$this->Absensi_model->perhitunganRekapAbsen($periode, $pin, $id_pegawai);
		} else {
			$this->Absensi_model->perhitunganRekapAbsenShift($periode, $pin, $id_pegawai);
		}

		$dataRekapAbsen = $this->Absensi_model->getDataRekap($id_pegawai, $periode);
		$terlambat = $dataRekapAbsen[0]->telat;
		$pulang_awal = $dataRekapAbsen[0]->pulang_awal;
		$izin = $dataRekapAbsen[0]->izin;
		$sakit = $dataRekapAbsen[0]->sakit;
		$cuti = $dataRekapAbsen[0]->cuti;
		$isoman = $dataRekapAbsen[0]->isoman;


		$menit_izin = 0;
		if ($izin > 0) {
			$menit_izin = $izin * 300;
		}

		$menit_sakit = 0;
		if ($sakit > 0) {
			$menit_sakit = $sakit * 300;
		}

		$total_menit = $terlambat + $pulang_awal + $menit_izin + $menit_sakit;

		$id_user = $this->Pegawai_model->getidPegawaiByNIP($nip);
		$rekapTKD =  $this->master_model->getDataRekapTKD($id_user, $periode_bulan, $periode_tahun);
		//print_array($rekapTKD);
		if (!empty($rekapTKD)) {

			$id = $rekapTKD[0]->id;
			$data = array(
				'cuti' => $cuti,
				'izin' => $izin,
				'sakit' => $sakit,
				'telat' => $terlambat,
				'total_menit' => $total_menit
			);

			$this->db->where('id', $id);
			$this->db->update('ts_rekap_tkd', $data);
		} else {
			$data = array(
				'id_pegawai' => $id_user,
				'bulan' => $periode_bulan,
				'tahun' => $periode_tahun,
				'nilai_aktifitas' => 0,
				'bobot_aktifitas' => 0,
				'perilaku' => 0,
				'serapan' => 0,
				'cuti' => $cuti,
				'izin' => $izin,
				'sakit' => $sakit,
				'telat' => $terlambat,
				'total_menit' => $total_menit,
				'total' => 0,
			);

			$this->db->insert('ts_rekap_tkd', $data);
		}


		echo '<table width="100%">

						<tr>
							<td style="padding-bottom:15px">Terlambat</td>
							<td style="text-align: right;"> <span style="font-weight:bold; color:#000">' . $terlambat . '</span> <small>Menit</small></td>
						</tr>

						<tr height="50" style="border-bottom: 1px solid #CCC;">
							<td style="padding-bottom:15px">Pulang Cepat</td>
							<td style="text-align: right;"><span style="font-weight:bold; color:#000">' . $pulang_awal . '</span> <small>Menit</small></td>
						</tr>

						<tr height="50" style="border-bottom: 1px solid #CCC;">
							<td style="padding-bottom:10px">Izin</td>
							<td  style="text-align: right;"><span style="font-weight:bold; color:orange"> ' . $izin . ' </span><small>Hari</small></td>
						</tr>
						<tr height="50" style="border-bottom: 1px solid #CCC;">
							<td style="padding-bottom:1px">Sakit</td>
							<td style="text-align: right;"><span style="font-weight:bold; color:orange">' . $sakit . '</span> <small>Hari</small></td>
						</tr>

						<tr height="50">
							<td style="padding-bottom:10px">Cuti</td>
							<td style="text-align: right;"><span style="font-weight:bold; color:green"> ' . $cuti . ' </span><small>Hari</small></td>
						</tr>


						<tr height="50">
							<td style="padding-bottom:10px">Isoman</td>
							<td style="text-align: right;"> <span style="font-weight:bold; color:green"> ' . $isoman . ' </span><small>Hari</small></td>
						</tr>
					</table>';
	}

	public function ajaxGetCapaianKinerja()
	{

		$nip = $this->input->post('nip');

		$id_user = $this->Pegawai_model->getidPegawaiByNIP($nip);
		$pin = substr($nip, -4);
		$detailPegawai = $this->Absensi_model->detailPegawaiAbsen($pin);
		$id_pegawai = $detailPegawai[0]->id_pegawai;
		//print_array($this->session->userdata);
		$bulan   = $this->session->userdata('periode_bulan');
		$tahun   = $this->session->userdata('periode_tahun');

		if (strlen($bulan) == 1) {
			$bulan = '0' . $bulan;
		}


		$getTotalJamKerja    = $this->master_model->getTotalJamKerja($bulan, $tahun);

		$data_kinerja = $this->Kinerja_model->getDataKinerja($id_user, $bulan, $tahun);

		$aktifitas_disetujui = $data_kinerja['disetujui'];

		$prd = $tahun . '-' . $bulan;
		$periode = date('Y-m', strtotime($prd));

		$getRakapAbsensi	 = $this->master_model->getRakapAbsensi($id_pegawai, $periode);
		$perilaku	 		 = $this->master_model->getPoinPerilaku($id_user, $bulan, $tahun);

		$menit_pengurang    = $getRakapAbsensi['menit_pengurang'];
		$menit_penambah     = $getRakapAbsensi['menit_penambah'];

		$maks_menit_input      = $getTotalJamKerja - $menit_pengurang;
		$nilaiAktifitas        = $aktifitas_disetujui + $menit_penambah; # 6000+300

		$min              	   = min($nilaiAktifitas, $maks_menit_input);

		$capaian               = round(($min / $getTotalJamKerja) * 100, 2);
		$bobot_aktifitas       = round(($capaian * 70) / 100, 2);    //bobot aktifitas 

		$serapan  			   = SERAPAN;
		$totalPersen   = $bobot_aktifitas + $perilaku + $serapan;


		$rekapTKD =  $this->master_model->getDataRekapTKD($id_user, $bulan, $tahun);

		//print_array($rekapTKD);
		if (!empty($rekapTKD)) {

			$id = $rekapTKD[0]->id;
			$data = array(
				'nilai_aktifitas' => $capaian,
				'bobot_aktifitas' => $bobot_aktifitas,
				'perilaku' => $perilaku,
				'serapan' => $serapan,
				'total' => $totalPersen
			);

			$this->db->where('id', $id);
			$this->db->update('ts_rekap_tkd', $data);
		}

		echo $bobot_aktifitas . ' % /' . $perilaku . ' % /' . $serapan . ' % /' . $totalPersen . ' %';
	}


	public function getDataPerhitunganTKD()
	{

		$nip = $this->input->post('nip');

		//echo $nip;
		$id_user = $this->Pegawai_model->getidPegawaiByNIP($nip);
		//echo $id_user;

		$bulan   = $this->session->userdata('periode_bulan');
		$tahun   = $this->session->userdata('periode_tahun');

		if (strlen($bulan) == 1) {
			$bulan = '0' . $bulan;
		}

		$prd = $tahun . '-' . $bulan;
		$periode = date('Y-m', strtotime($prd));


		$query = $this->db->get_where('mst_gaji', array('nip' => $nip), 1, 0); //limit 500 offset 0

		$row = $query->result();
		//print_array($row);

		if (!empty($row)) {
			$gaji_pokok = $row[0]->gaji_pokok;
			$tkd_pokok = $row[0]->total; //tkd pokok
			$bpjs_kes = $row[0]->bpjs_kes;
			$bpjs_tk = $row[0]->bpjs_tk;
		} else {
			$tkd_pokok = 0;
			$bpjs_kes = 0;
			$bpjs_tk = 0;
			$gaji_pokok = 0;
		}

		//print_array($row);

		$rekapTKD =  $this->master_model->getDataRekapTKD($id_user, $bulan, $tahun);
		$total_capaian  = $rekapTKD[0]->total;

		$totalBruto = ($tkd_pokok * $total_capaian) / 100;
		$ppn21      = $totalBruto * 0.05;


		if ($bpjs_kes == 0) {
			$potongan_bpjs_kes = 0;
		} else {
			$potongan_bpjs_kes = round($gaji_pokok * 0.02);
		}


		if ($bpjs_tk == 0) {
			$potongan_bpjs_tk = 0;
		} else {
			$potongan_bpjs_tk = round($gaji_pokok * 0.03);
		}


		$total_potongan =  $ppn21 + $potongan_bpjs_kes + $potongan_bpjs_tk;

		$totalTKD = $totalBruto - $total_potongan;

		echo '

		<h3>Utama</h3>

		Gaji Pokok : <strong> Rp. ' . rupiah($gaji_pokok) . ' </strong> &nbsp; &nbsp; &nbsp; &nbsp;&nbsp; 
		Besaran TKD  Pokok: <strong> Rp. ' . rupiah($tkd_pokok) . ' </strong>
		 <Br><Br>
		<strong style="color:green">Perhitungan Tunjangan Pokok </strong> <br>
		TKD Bruto  &nbsp; &nbsp;  = <strong>Capaian Kinerja </strong> X  <strong>Besaran TKD  Pokok </strong> <br>
		&nbsp;&nbsp; &nbsp;&nbsp; &nbsp; &nbsp; &nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp;   = <strong>' . $total_capaian . ' %</strong> X  <strong>' . rupiah($tkd_pokok) . ' </strong> <br>
		&nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;  &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp;   =
		 <strong style="font-size:20px;  color: darkgreen;"> Rp.' . rupiah($totalBruto) . ' </strong>

		 <br><br>
		 <strong style="color:red">Potongan </strong> <br>

		 Pajak ppn21 &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp;&nbsp; &nbsp;  &nbsp; &nbsp;&nbsp; &nbsp; = <strong> Rp. ' . rupiah($ppn21) . ' </strong><br><br>
		 BPJS Kesehatan &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp;&nbsp; &nbsp;  = <strong> Rp. ' . rupiah($potongan_bpjs_kes) . ' </strong><br>
		 BPJS  Ketenagakerjaan &nbsp; &nbsp; = <strong> Rp. ' . rupiah($potongan_bpjs_tk) . ' </strong>
		<br>
		<hr>
		 Total Potongan  &nbsp; &nbsp;&nbsp; &nbsp;  &nbsp; &nbsp; &nbsp;&nbsp; &nbsp; = 
		 <strong style="font-size:17px;  color: firebrick;"> Rp. ' . rupiah($total_potongan) . ' </strong>

		 <br><br>
		 <strong style="color:green">Total TKD </strong> <br>
		 Total TKD Netto  &nbsp;&nbsp; = <strong>TKD Bruto</strong> -  <strong>Total Potongan </strong> <br>

		 &nbsp;&nbsp; &nbsp;&nbsp;  &nbsp;&nbsp;  &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp;   &nbsp;&nbsp;&nbsp;&nbsp;  &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp;   = 
		 <strong>Rp.' . rupiah($totalBruto) . ' </strong>  - <strong> Rp. ' . rupiah($total_potongan) . ' </strong>
		 <br>
		 <hr>
		
		 <div style="font-size:22px;  color: darkblue; text-decoration:underline; margin-left:150px; font-weight:bold"> = Rp. ' . rupiah($totalTKD) . ' </div>
		';
	}

	function importDataPajak()
	{

		//$this->load->view('laporan/import_data_pajak');

		echo '

		<table>
		<form method="post" action="' . base_url() . 'laporan/do_import" enctype="multipart/form-data">
			  <textarea name="dataget" ></textarea>
		
			<button type="submit" class="btn btn-success">Upload</button>
		</form>
		</table>
		';
	}





	public function do_import()
	{
		$data_import   = $this->input->post('dataget');
		$dataParse     = explode("\n", $data_import);


		for ($i = 0; $i < count($dataParse); $i++) {

			$dataRow = $dataParse[$i];
			$dataRaw = preg_replace('/\s/', '', $dataRow);

			echo $i . '-' . $dataRaw . '<br>';
		}


		$this->db->where('bulan', 1);
		$this->db->order_by('nama', 'ASC');
		$qry = $this->db->get('tbl_import_pajak');
		$row = $qry->result();

		print_array($row);
	}



	public function getDataDiff($datefrom, $dateto)
	{
		$diff = datediff('d', $datefrom, $dateto, $using_timestamps = false);

		echo $diff;
	}
}
