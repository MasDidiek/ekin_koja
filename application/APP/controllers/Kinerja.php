<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Kinerja extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Ekin_model');
		$this->load->model('Kinerja_model');
		$this->load->model('master_model');
		$this->load->model('Pegawai_model');
		//$this->db = $this->load->database('ekin', true);
		$this->Ekin_model->cekSessionLogin();
	}


	function index()
	{

		redirect('kinerja/kinerja_pegawai');
		/*
		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup    = $this->session->userdata('usergroup');
		$tahun        = $this->session->userdata('periode_tahun');
		$bulan        = $this->session->userdata('periode_bulan');
		
		// print_array($this->session->userdata);
		 
		 if($bulan=='')
		  {
			  // print_array($data_pegawai);
			  $tahun = date('Y');
			  $bulan = date('m');
			 
		  }
		  
		$data['detail_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);
		
		$data['menu']           = $this->master_model->getMenu($usergroup);
		$datajamKerja  		    = $this->Ekin_model->select_in('mst_hari_kerja', 'jumlah_hari, jam_kerja_perhari', "WHERE bulan = $bulan AND tahun = '$tahun' ");
		$jamKerja 	   			= $datajamKerja[0]->jam_kerja_perhari;
		$jumlah_hari   		    = $datajamKerja[0]->jumlah_hari;
		$totalJam     		    = $jamKerja*$jumlah_hari;
		
		$data['last_aktivitas'] = $this->Ekin_model->getListKinerjaPegawai($id_pegawai, $bulan, $tahun, $limit=1, 'tgl DESC, jam_selesai DESC');
		$data['datalist'] 		= $this->Ekin_model->getListKinerjaPegawai($id_pegawai, $bulan, $tahun);
		$data['totalJam'] = $totalJam;
		$this->load->view('kinerja/main', $data);*/
	}

	public function kinerja_pegawai()
	{


		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup    = $this->session->userdata('usergroup');
		$data['title_page'] = 'Kinerja';
		$data['menu']         = $this->master_model->getMenu($usergroup);
		$data['detail_pegawai'] = $this->Pegawai_model->getDetailDataPegawai($id_pegawai);

		$this->load->view('kinerja/main2', $data);
	}




	public function kinerja_pegawai2()
	{
		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup    = $this->session->userdata('usergroup');
		$tahun        = $this->session->userdata('periode_tahun');
		$bulan        = $this->session->userdata('periode_bulan');

		$data['detail_pegawai'] = $this->Pegawai_model->getDetailDataPegawai($id_pegawai);

		if ($bulan == '') {

			$tahun = date('Y');
			$bulan = date('m');
		}

		$periode = $tahun . '-' . $bulan;



	$this->load->view('kinerja/main2', $data);

		// $startDate  = '2022-01-01';
		// $today      = date('Y-m-d');



		// $diff = datediff('d', $startDate, $today);

		// $datainitjs = array();
		// $initDate = $startDate;

		// for ($i = 0; $i < $diff; $i++) {
		// 	$date = $i + 1;
		// 	//$fullDate = $periode . '-' . $date;
		// 	$fullDate = $initDate;
		// 	$formatDate = format_db($fullDate);

		// 	$dataAktifitas =  $this->Ekin_model->getListKinerjaPegawaiPerhari($id_pegawai, $formatDate);


		// 	$totalVolume = 0;
		// 	if (!empty($dataAktifitas)) {
		// 		for ($c = 0; $c < count($dataAktifitas); $c++) {
		// 			$volume = $dataAktifitas[$c]->volume;
		// 			$waktu = $dataAktifitas[$c]->waktu;
		// 			$status = $dataAktifitas[$c]->status;
		// 			$total = $volume * $waktu;
		// 			$totalVolume = $totalVolume + $total;

		// 			if ($status == 1) {
		// 				$class_bg = 'bg-success';
		// 			} else if ($status == 2) {
		// 				$class_bg = 'bg-danger';
		// 			} else {
		// 				$class_bg = 'bg-warning';
		// 			}
		// 		}


		// 		$datainitjs[] = array(
		// 			'title' => $totalVolume,
		// 			'start' => $formatDate,
		// 			'end' => $formatDate,
		// 			'className' => $class_bg,
		// 		);
		// 	} //close if



		// 	$initDate = add_date($fullDate, 1);
		// 	//print_array($data_cuti);
		// }


		// //print_array($datainitjs);
		// $data_absen_cuti  = $this->master_model->getAbsensiTidakHadir($id_pegawai, $periode);
		// $data_absen_sakit  = $this->master_model->getAbsensiTidakHadir($id_pegawai, $periode, 'SAKIT');
		// $data_absen_izin  = $this->master_model->getAbsensiTidakHadir($id_pegawai, $periode, 'IZIN');


		// if (!empty($data_absen_cuti)) {


		// 	for ($i = 0; $i < count($data_absen_cuti); $i++) {

		// 		$datainitjs[] = array(
		// 			'title' => 'CUTI',
		// 			'start' => $data_absen_cuti[$i]->tanggal,
		// 			'end' => $data_absen_cuti[$i]->tanggal,
		// 			'className' => 'bg-info',
		// 		);
		// 	}
		// }



		// if (!empty($data_absen_sakit)) {


		// 	for ($i = 0; $i < count($data_absen_sakit); $i++) {

		// 		$datainitjs[] = array(
		// 			'title' => 'SAKIT',
		// 			'start' => $data_absen_sakit[$i]->tanggal,
		// 			'end' => $data_absen_sakit[$i]->tanggal,
		// 			'className' => 'bg-danger',
		// 		);
		// 	}
		// }



		// if (!empty($data_absen_izin)) {


		// 	for ($i = 0; $i < count($data_absen_izin); $i++) {

		// 		$datainitjs[] = array(
		// 			'title' => 'IZIN',
		// 			'start' => $data_absen_izin[$i]->tanggal,
		// 			'end' => $data_absen_izin[$i]->tanggal,
		// 			'className' => 'bg-danger',
		// 		);
		// 	}
		// }

		// $dataInputKinerja = json_encode($datainitjs);

		// $data['dataInputKinerja'] = $dataInputKinerja;
		// $data['menu']         = $this->master_model->getMenu($usergroup);
		// $data['detPegawai'] = $this->Ekin_model->select_in('mst_pegawai', 'nama, nip, id_pegawai', "WHERE id_pegawai = $id_pegawai ");
		// //$this->load->view('penilaian/aktifitas_harian', $data);
		// $this->load->view('kinerja/view_aktifitas_pegawai', $data);
	}



	function ubah_periode($periode)
	{
		$explode = explode("-", $periode);
		$tahun   = $explode[0];
		$bulan   = $explode[1];

		$this->session->set_userdata('bulan', $bulan);
		$this->session->set_userdata('tahun', $tahun);


		redirect('kinerja/kinerja_pegawai');
	}



	function get_list_aktifitas()
	{
		$tanggal    = $this->input->post('tanggal');
		$id_pegawai = $this->input->post('id_pegawai');

		$today = date('Y-m-d');
		$formatDate = format_db($tanggal);
		//$formatDate = changeFormatDate($tanggal);

		$todayStr = strtotime($today);
		$dategetStr = strtotime($formatDate);

		$inputKinerja = true;
		if ($dategetStr > $todayStr) {
			$inputKinerja = false;
		}

		$data['datalist'] = $this->Ekin_model->getListKinerjaPegawaiPerhari($id_pegawai, $formatDate);
		$data['id_pegawai'] = $id_pegawai;
		$data['tanggal'] = format_full($formatDate);

		$data_absen  = $this->master_model->getAbsensiTidakHadirByDate($id_pegawai, $formatDate);


		if ($inputKinerja == false) {
			$this->load->view('kinerja/ajax_view_aktifitas_disabled', $data);
		} else {

			if (!empty($data_absen)) {
				$jam_absen_masuk = $data_absen[0]->jam_absen_masuk;
				$jam_absen_masuk = trim($jam_absen_masuk);
				if ($jam_absen_masuk == 'CUTI' || $jam_absen_masuk == 'IZIN' || $jam_absen_masuk == 'SAKIT') {
					$this->load->view('kinerja/ajax_view_aktifitas_disabled', $data);
				} else {
					$this->load->view('kinerja/ajax_view_aktifitas', $data);
				}
			} else {
				$this->load->view('kinerja/ajax_view_aktifitas', $data);
			}
		}
	}


	function get_list_aktifitas_hp()
	{
		$tanggal    = $this->input->post('tanggal');
		$id_pegawai = $this->input->post('id_pegawai');

		$today = date('Y-m-d');
		$formatDate = format_db($tanggal);
		//$formatDate = changeFormatDate($tanggal);

		$todayStr = strtotime($today);
		$dategetStr = strtotime($formatDate);

		$inputKinerja = true;
		if ($dategetStr > $todayStr) {
			$inputKinerja = false;
		}


		$data['datalist'] = $this->Ekin_model->getListKinerjaPegawaiPerhari($id_pegawai, $formatDate);
		$data['id_pegawai'] = $id_pegawai;
		$data['tanggal'] = format_full($formatDate);

		$data_absen  = $this->master_model->getAbsensiTidakHadirByDate($id_pegawai, $formatDate);


		if ($inputKinerja == false) {
			$this->load->view('kinerja/ajax_view_aktifitas_disabled', $data);
		} else {

			if (!empty($data_absen)) {
				$this->load->view('kinerja/ajax_view_aktifitas_disabled', $data);
			} else {
				$this->load->view('kinerja/ajax_view_aktifitas_hp', $data);
			}
		}
	}


	public function ajax_input_aktifitas()
	{
		$tanggal      = $this->input->post('tanggal');
		$jns_kegiatan      = $this->input->post('jns_kegiatan');

		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup    = $this->session->userdata('usergroup');



		$data['aktifitas_pegawai'] = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
		$data['list_kinerja']  = $this->Ekin_model->select_in("ts_kinerja", "*", "WHERE id_pegawai  = $id_pegawai ORDER BY tgl ASC");
		$data['tanggal_input']  = $tanggal;
		$data['jns_kegiatan']  = $jns_kegiatan;

		$this->load->view('kinerja/form_input_aktifitas', $data);
	}



	function insert_proccess_kinerja()
	{

		$id_user = $id_pegawai   = $this->session->userdata('id_pegawai_ekin');

		$id_kegiatan  = $this->input->post('id_aktifitas');
		$tanggal 	  = $this->input->post('tanggal');

		$tgl          = date('Y-m-d', strtotime($tanggal));
		$jns_kegiatan = $this->input->post('jns_kegiatan');

		$jam_mulai    = $this->input->post('jam_mulai');
		$jam_selesai  = $this->input->post('jam_selesai');
		$volume       = $this->input->post('volume');
		$ket          = $this->input->post('ket');


		$data = array(
			'id_pegawai' => $id_user,
			'tgl' => $tgl,
			'jns_kegiatan' => $jns_kegiatan,
			'id_kegiatan' => $id_kegiatan,
			'jam_mulai' => $jam_mulai . ':00',
			'jam_selesai' => $jam_selesai . ':00',
			'volume' => $volume,
			'ket' => $ket,
			'status' => 0,
			'date_in' => date('Y-m-d H:i:s')
		);


		$this->db->insert('ts_kinerja', $data);
		#echo '<div class="alert alert-success">data telah berhasil disimpan</div>';


	
		// $today = date('Y-m-d');
		// $formatDate = format_db($tanggal);
		// //$formatDate = changeFormatDate($tanggal);

		// $todayStr = strtotime($today);
		// $dategetStr = strtotime($formatDate);

		// $inputKinerja = true;
		// if ($dategetStr > $todayStr) {
		// 	$inputKinerja = false;
		// }

		// $data['datalist'] = $this->Ekin_model->getListKinerjaPegawaiPerhari($id_pegawai, $formatDate);
		// $data['id_pegawai'] = $id_pegawai;
		// $data['tanggal'] = format_full($formatDate);

		// $data_absen  = $this->master_model->getAbsensiTidakHadirByDate($id_pegawai, $formatDate);


		// if ($inputKinerja == false) {
		// 	$this->load->view('kinerja/ajax_view_aktifitas_disabled', $data);
		// } else {

		// 	if (!empty($data_absen)) {
		// 		$jam_absen_masuk = $data_absen[0]->jam_absen_masuk;
		// 		$jam_absen_masuk = trim($jam_absen_masuk);
		// 		if ($jam_absen_masuk == 'CUTI' || $jam_absen_masuk == 'IZIN' || $jam_absen_masuk == 'SAKIT') {
		// 			$this->load->view('kinerja/ajax_view_aktifitas_disabled', $data);
		// 		} else {
		// 			$this->load->view('kinerja/ajax_view_aktifitas', $data);
		// 		}
		// 	} else {
		// 		$this->load->view('kinerja/ajax_view_aktifitas', $data);
		// 	}
		// }

		//redirect('kinerja/input_aktifitas_utama/'.$tgl);


	}































	// public function form_input_aktifitas_tambahan()
	// {
	// 	$tanggal    = $this->input->post('tanggal');

	// 	$id_pegawai   = $this->session->userdata('id_user');
	// 	$usergroup = $this->session->userdata('usergroup');



	// 	$data['kegiatan'] = $this->Ekin_model->select_in("mst_kegiatan", "*, id AS id_aktifitas", "");

	// 	$data['list_kinerja']  = $this->Ekin_model->select_in("ts_kinerja", "*", "WHERE id_pegawai  = $id_pegawai ORDER BY tgl ASC");
	// 	$data['tanggal_input']  = $tanggal;

	// 	$this->load->view('kinerja/form_input_aktifitas_tambahan', $data);
	// }

	function ajaxGetDataEditKinerja()
	{
		$id_aktifitas = $this->input->post('id_kinerja');
		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');

		$data['menu']                = $this->master_model->getMenu($usergroup);
		$data['aktifitas_pegawai']   = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
		$ts_kinerja			 = $this->Ekin_model->select_in("ts_kinerja", "*", "WHERE id = $id_aktifitas");
		$data['ts_kinerja']			 = $ts_kinerja;

		$data['kegiatan']            = $this->Ekin_model->select_in("mst_kegiatan", "*, id AS id_aktifitas", "");
		$data['list_kinerja']        = $this->Ekin_model->select_in("ts_kinerja", "*", "WHERE id_pegawai  = $id_pegawai ORDER BY tgl ASC");

		$this->load->view('kinerja/form_edit_aktifitas_utama', $data);
	}

	function edit_process_kinerja($id_aktifitas)
	{

		$id_kegiatan   = $this->input->post('id_aktifitas');
		$jns_kegiatan  = $this->input->post('jns_kegiatan');
		$jam_mulai     = $this->input->post('jam_mulai');
		$jam_selesai   = $this->input->post('jam_selesai');
		$volume        = $this->input->post('volume');
		$ket           = $this->input->post('ket');


		$data = array(

			'jns_kegiatan' => $jns_kegiatan,
			'id_kegiatan' => $id_kegiatan,
			'jam_mulai' => $jam_mulai . ':00',
			'jam_selesai' => $jam_selesai . ':00',
			'volume' => $volume,
			'ket' => $ket
		);


		$this->db->where('id', $id_aktifitas);
		$this->db->update('ts_kinerja', $data);
		// redirect('kinerja/index');

		echo 'data telah berhasil diubah';
	}












	function create_session_periode($bulan, $tahun)
	{
		$this->session->set_userdata('periode_bulan', $bulan);
		$this->session->set_userdata('periode_tahun', $tahun);

		redirect('kinerja/input_kinerja_hp');
	}



















	function myDayliKinerja()
	{
		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup    = $this->session->userdata('usergroup');
		$tahun        = $this->session->userdata('periode_tahun');
		$bulan        = $this->session->userdata('periode_bulan');

		if ($bulan == '') {

			$tahun = date('Y');
			$bulan = date('m');
		}


		$tahun_bulan = $tahun . '-' . $bulan;
		$tahun_bulan = date('Y-m', strtotime($tahun_bulan));



		$data['detail_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);
		$data['menu']           = $this->master_model->getMenu($usergroup);
		$data['DataKinerja']    = $this->master_model->getListKinerja($id_pegawai, $tahun_bulan);

		//print_array($getDataKinerja);

		$this->load->view('kinerja/main_kinerja', $data);
	}






	function ajaxGetKegiatanHarian()
	{

		$id_pegawai   = $this->session->userdata('id_user');
		$tahun        = $this->session->userdata('periode_tahun');
		$bulan        = $this->session->userdata('periode_bulan');
		$tanggal = $this->input->post('tanggal');


		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
		}

		if ($tanggal < 10) {
			$tanggal = '0' . $tanggal;
		}

		$date = $tahun . '-' . $bulan . '-' . $tanggal;
		$newDate = format_db($date);

		echo '  <table class="table table-bordered">
                        <thead style="background:#F8f8f8">
                             <tr>
                                <th style="text-align:center">No.</th>
                                <th width="130">Waktu</th>
                                <th width="400">Kegiatan</th>
                                <th width="600">Deskripsi Pekerjaan</th>
                                <th  style="text-align:center">Volume</th>
                                <th  style="text-align:center">Status</th>
                                <th  style="text-align:center">Total</th>
                                <th width="200" style="text-align:center">Action</th>
                            </tr>
                        </thead>';

		$listAsktifitas = $this->Ekin_model->getListKinerjaPegawaiPerhari($id_pegawai, $date);
		$totalKinerjaHarian = 0;
		for ($i = 0; $i < count($listAsktifitas); $i++) {
			$no = $i + 1;
			$tgl2 = $listAsktifitas[$i]->tgl;
			$id = $listAsktifitas[$i]->id;
			$jam_mulai = $listAsktifitas[$i]->jam_mulai;
			$jam_selesai = $listAsktifitas[$i]->jam_selesai;
			$volume = $listAsktifitas[$i]->volume;
			$ket = $listAsktifitas[$i]->ket;
			$status = $listAsktifitas[$i]->status;
			$nama_kegiatan = $listAsktifitas[$i]->nama_kegiatan;
			$waktu = $listAsktifitas[$i]->waktu;
			$jns_kegiatan = $listAsktifitas[$i]->jns_kegiatan;

			$jns = ($jns_kegiatan == 1 ? '<span class="text-success strong">Kegiatan Utama</span>' : '<span class="text-warning strong">Kegiatan TambahanM</span>');

			if ($status == 0) {
				$flag = '<div class="badge badge-warning" style="width:50px; text-align:center;" id="status_valid_' . $id . '">Belum</div>';
				$edit_btn = '<a href="' . base_url() . 'kinerja/edit_kinerja/' . $id . '" class="mybtn btn-success btn-sm">Edit</a> &nbsp; 
								  <a href="' . base_url() . 'kinerja/delete_aktifitas/' . $id . '" class="mybtn btn-danger btn-sm" onClick="return confirm(\'Hapus aktifitas ini?\');">Delete</a>';
			} elseif ($status == 1) {
				$flag = '<div class="badge badge-success"  style="width:50px; text-align:center;" id="status_valid_' . $id . '">Disetujui</div>';
				$edit_btn = '<span  class="btn-disable mybtn btn-light btn-sm" disabled="disabled">Edit</span> <span  class="btn-disable btn-xs" >Delete</span>';
			} else {
				$flag = '<div class="badge badge-danger"  style="width:50px; text-align:center;" id="status_valid_' . $id . '">Ditolak</div>';
				$edit_btn = '<span  class="btn-disable mybtn btn-light btn-sm" >Edit</span>
								  <span  class="text-red" >Delete</span>';
			}

			$totalHarian = $waktu * $volume;

			$totalKinerjaHarian = $totalKinerjaHarian + $totalHarian;


			echo ' <tr>
											<td style="text-align:center; width:50px;">' . $no . '</td>
											<td style="text-align:center; width:130px;">' . date('H:i', strtotime($jam_mulai)) . ' - ' . date('H:i', strtotime($jam_selesai)) . '</td>
											<td><strong>' . $jns . '</strong> - ' . $nama_kegiatan . ' (' . $waktu . ')</td>
											<td>' . $ket . ' </td>
											<td style="text-align:center; width:50px;">' . $volume . ' </td>
											<td style="text-align:center;">' . $flag . ' </td>
											<td style="text-align:right; width:50px;">' . $totalHarian . '</td>
											<td style="text-align:center;">' . $edit_btn . ' </td>
											
									 </tr>';
		}

		echo '<tr>
						    
						     <td colspan="6"></td>
						     <td style="font-weight:bold; text-align:right;">' . $totalKinerjaHarian . '</td>
						     <td>&nbsp;</td>
						</tr>
                        ';
		// print_array($listAsktifitas);	



		echo '</table>';
	}



	function hapus_kinerja($id_kinerja)
	{


		$this->db->where('id', $id_kinerja);
		$this->db->delete('ts_kinerja');

		redirect('kinerja/myDayliKinerja');
	}

	function ajaxHapusKinerja()
	{
		$id_kinerja = $this->input->post('id_kinerja');

		$this->db->where('id', $id_kinerja);
		$this->db->delete('ts_kinerja');

		echo 'data berhasil dihapus.';
	}




	function ajaxGetAktifitasUtamaPegawai()
	{
		$id_pegawai     = $this->session->userdata('id_user');
		$list_kegiatan_pegawai = $this->Ekin_model->getAktifitasPegawai($id_pegawai);

		//print_array($list_kegiatan_pegawai);

		echo '
		  <script>
		      $(".datalistaktifitas").click(function(){
		          var getData = $(this).attr("id");
		          var explo = getData.split("-*-");
		          var id_aktifitas = explo[0];
		          var nama_aktifitas = explo[1];
		          var waktu_efektif = explo[2];
		          
		           $("#id_aktifitas").val(id_aktifitas);
		           $("#nama_aktifitas").val(nama_aktifitas);
		           $("#waktu_efektif").val(waktu_efektif);
		           
		           $("#jam_mulai").focus();
		           $("#list-aktifitas").hide();    
		          
		      })
		       
		  </script>';


		for ($a = 0; $a < count($list_kegiatan_pegawai); $a++) {

			$id 			= $list_kegiatan_pegawai[$a]->id_aktifitas;
			$nama_kegiatan  = $list_kegiatan_pegawai[$a]->nama_kegiatan;
			$waktu 			= $list_kegiatan_pegawai[$a]->waktu;

			echo '<span class="datalistaktifitas" id="' . $id . '-*-' . $nama_kegiatan . ' - ' . $waktu . '-*-' . $waktu . '"> ' . ($a + 1) . '. ' . $nama_kegiatan . ' - ' . $waktu . ' menit</span>';
		}
	}


	function lihat_aktifitas_harian()
	{

		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		if ($bulan == '') {
			// print_array($data_pegawai);
			$tahun = date('Y');
			$bulan = date('m');
			//$bulan = 7;
		}

		$data['detail_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);
		$data['datalist'] 		= $this->Ekin_model->getListKinerjaPegawai($id_pegawai, $bulan, $tahun);
		$data['menu']           = $this->master_model->getMenu($usergroup);
		$this->load->view('kinerja/lihat_aktifitas_harian', $data);
	}

	function change_date()
	{
		$this->session->set_userdata($this->input->post());
		redirect('kinerja/kinerja_pegawai');
	}

	function create_session_search()
	{
		$this->session->set_userdata($this->input->post());
		redirect('kinerja/lihat_aktifitas_harian');
	}


	function edit_kinerja($id_aktifitas)
	{
		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');

		$data['menu']           = $this->master_model->getMenu($usergroup);
		$data['aktifitas_pegawai'] = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
		$data['ts_kinerja'] = $this->Ekin_model->select_in("ts_kinerja", "*", "WHERE id = $id_aktifitas");
		$data['kegiatan'] = $this->Ekin_model->select_in("mst_kegiatan", "*, id AS id_aktifitas", "");
		$data['list_kinerja']  = $this->Ekin_model->select_in("ts_kinerja", "*", "WHERE id_pegawai  = $id_pegawai ORDER BY tgl ASC");

		$this->load->view('kinerja/edit_kinerja', $data);
	}


	function search_aktifitas_pegawai()
	{

		$id_pegawai   = $this->session->userdata('id_pegawai_ekin');

		$list_kegiatan_pegawai = $this->Ekin_model->getAktifitasPegawai($id_pegawai);

		$id_akt = "";
		for ($a = 0; $a < count($list_kegiatan_pegawai); $a++) {

			$id_aktifitas = $list_kegiatan_pegawai[$a]->id_aktifitas;
			$id_akt .=  "'$id_aktifitas', ";
		}

		$newId = substr(trim($id_akt), 0, -1);

		echo '
		  <script>
		      $(".datalistaktifitas").click(function(){
		          var getData = $(this).attr("id");
		          var explo = getData.split("-*-");
		          var id_aktifitas = explo[0];
		          var nama_aktifitas = explo[1];
		          var waktu_efektif = explo[2];
		          
		           $("#id_aktifitas").val(id_aktifitas);
		           $("#nama_aktifitas").val(nama_aktifitas);
		           $("#waktu_efektif").val(waktu_efektif);
		           
		           
		           $("#list-aktifitas").hide();
		          
		          //alert(id_aktifitas);
		          
		          
		             
		          
		      })
		       
		  </script>
		';


		$keyword = $this->input->post('keyword');
		$list_kegiatan = $this->Ekin_model->select_in('mst_kegiatan', '*',  "where nama_kegiatan like '%$keyword%' AND id IN ($newId )");


		for ($a = 0; $a < count($list_kegiatan); $a++) {
			$id 			= $list_kegiatan[$a]->id;
			$nama_kegiatan  = $list_kegiatan[$a]->nama_kegiatan;
			$waktu 			= $list_kegiatan[$a]->waktu;

			echo '<span class="datalistaktifitas" id="' . $id . '-*-' . $nama_kegiatan . ' - ' . $waktu . '-*-' . $waktu . '"> ' . ($a + 1) . '. ' . $nama_kegiatan . ' - ' . $waktu . ' menit</span>';
		}
	}


	function search_all_aktifitas()
	{
		$id_pegawai   = $this->session->userdata('id_user');


		echo '
		  <script>
		      $(".datalistaktifitas").click(function(){
		          var getData = $(this).attr("id");
		          var explo = getData.split("-*-");
		          var id_aktifitas = explo[0];
		          var nama_aktifitas = explo[1];
		          var waktu_efektif = explo[2];
		          
		           $("#id_aktifitas").val(id_aktifitas);
		           $("#nama_aktifitas").val(nama_aktifitas);
		           $("#waktu_efektif").val(waktu_efektif);
		           
				   $("#jam_mulai").focus();
		           
		           $("#list-aktifitas").hide();

		      })
		       
		  </script>
		';


		$keyword = $this->input->post('keyword');
		$list_kegiatan = $this->Ekin_model->select_in('mst_kegiatan', '*',  "where nama_kegiatan like '%$keyword%'");

		$no = 0;
		for ($a = 0; $a < count($list_kegiatan); $a++) {
			$id 			= $list_kegiatan[$a]->id;
			$nama_kegiatan  = $list_kegiatan[$a]->nama_kegiatan;
			$waktu 			= $list_kegiatan[$a]->waktu;

			$no = $a+1;

			echo '<span class="datalistaktifitas" id="' . $id . '-*-' . $nama_kegiatan . ' - ' . $waktu . '-*-' . $waktu . '">' . $nama_kegiatan . ' - ' . $waktu . ' menit</span>';
		
			// echo '
			// <tr>
			// 	<td>'.$no.'</td>
			// 	<td>'.$nama_kegiatan .'</td>
			// 	<td>'.$waktu .'</td>
			// 	<td></td>
			// </tr>';
		}
	}

	function search_kegiatan()
	{
		$id_pegawai   = $this->session->userdata('id_pegawai_ekin');
		$list_kegiatan_pegawai = $this->Ekin_model->getAktifitasPegawai($id_pegawai);

		$id_akt = "";
		for ($a = 0; $a < count($list_kegiatan_pegawai); $a++) {

			$id_aktifitas = $list_kegiatan_pegawai[$a]->id_aktifitas;
			$id_akt .=  "'$id_aktifitas', ";
		}

		$newId = substr(trim($id_akt), 0, -1);


		$keyword = $this->input->post('keyword');
		$data['list_kegiatan'] = $this->Ekin_model->select_in('mst_kegiatan', '*',  "where nama_kegiatan like '%$keyword%' AND id IN ($newId )");

		$this->load->view('kinerja/view_ajax_search', $data);
	}




	function newDataListKinerja()
	{

		$id_pegawai = $this->input->post('id_pegawai');
		$tgl = $this->input->post('tgl');

		$listAsktifitas = $this->Ekin_model->getListKinerjaPegawaiPerhari($id_pegawai, format_db($tgl));

		for ($i = 0; $i < count($listAsktifitas); $i++) {
			$jam_mulai = $listAsktifitas[$i]->jam_mulai;
			$jam_selesai = $listAsktifitas[$i]->jam_selesai;
			$volume = $listAsktifitas[$i]->volume;
			$ket = $listAsktifitas[$i]->ket;
			$status = $listAsktifitas[$i]->status;
			$nama_kegiatan = $listAsktifitas[$i]->nama_kegiatan;
			$waktu = $listAsktifitas[$i]->waktu;
			$jns_kegiatan = $listAsktifitas[$i]->jns_kegiatan;
			$totalHarian = $waktu * $volume;

			$jns = ($jns_kegiatan == 1 ? 'Kegiatan Utama' : 'Kegiatan Tambahan');

			echo '
                   <table width="100%">
                     <tr>
                         <td width="130">Jam Kegiatan</td>
                         <td style="font-weight:bold">' . date('H:i', strtotime($jam_mulai)) . ' - ' . date('H:i', strtotime($jam_selesai)) . '</td>
                      </tr>
                      
                      <tr>
                         <td>Jenis Kegiatan</td>
                         <td>' . $jns . '</td>
                      </tr>
                      
                      <tr>
                         <td>Nama Kegiatan</td>
                         <td>' . $nama_kegiatan . '</td>
                      </tr>
                
                      <tr>
                         <td>Waktu Efektif</td>
                         <td>' . $waktu . ' Menit</td>
                      </tr>
                      
                      <tr>
                         <td>Volume</td>
                         <td>' . $volume . '</td>
                      </tr>
                      
                       
                      <tr>
                         <td>Deskripsi Kegiatan</td>
                         <td>' . $ket . '</td>
                      </tr>
                      
                       <tr>
                         <td>Total Volume</td>
                         <td>' . $totalHarian . '</td>
                      </tr>
                      
                      
                      
                   </table>
                   <p>&nbsp;</p>';
		}
	}

	function delete_aktifitas($id_aktifitas)
	{

		$this->db->where('id', $id_aktifitas);
		$this->db->delete('ts_kinerja');

		redirect('kinerja/index');
	}





















	function form_input()
	{
		echo 'ini form';
	}

	function input_kinerja()
	{

		print_array($this->input->post());
	}
	function load_data_aktifitas_pegawai()
	{
		$tgl     = $this->input->post('tgl_aktif');
		$newdate = date('Y-m-d', strtotime($tgl));

		$this->session->set_userdata('tgl_kegiatan', $tgl);
		$today   = date('Y-m-d');
		if ($newdate > $today) {
			echo '<div class="alert alert-danger"> Maaf, Input Akifitas untuk tanggal <strong>' . $tgl . '</strong> belum dibuka.</div><br><br>';
		} else {
			$data['newdate'] =  $newdate;
			$this->load->view('ekin/kinerja/load_data_aktifitas_pegawai', $data);
		}


		// $data['newdate'] =  $newdate;
		//$this->load->view('ekin/kinerja/load_data_aktifitas_pegawai', $data);



	}
	function load_data_aktifitas_tambahan()
	{
		$id_user = $this->session->userdata('id_user');
		$tgl = $this->session->userdata('tgl_kegiatan');
		if ($tgl == '') {
			$tgl   = date('d-m-Y');
		}
		$newdate = format_db($tgl);

		$data['newdate'] =  $newdate;
		$data['data_kegiatan'] =  $this->Ekin_model->getAktifitasTambahan($id_user, $newdate);
		$this->load->view('ekin/kinerja/load_data_aktifitas_tambahan', $data);
	}


	function laporkan_aktifitas($id_pegawai, $id_aktifitas, $tgl)
	{

		$data['kegiatan'] = $this->Ekin_model->select_in("mst_kegiatan", "*", "WHERE id = $id_aktifitas");

		$data['aktifitas_pegawai'] = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
		$data['list_kinerja']  = $this->Ekin_model->select_in("ts_kinerja", "*", "WHERE id_pegawai  = $id_pegawai ORDER BY tgl ASC");

		$this->load->view('ekin/kinerja/laporkan_aktifitas_utama', $data);
	}

	function tambah_aktifitas_tambahan()
	{
		$id_user = $this->session->userdata('id_user');
		//$data['list_kegiatan'] = $this->Ekin_model->select_in("mst_kegiatan", "*", "ORDER BY nama_kegiatan ASC");


		$list_kegiatan = $this->Ekin_model->select_in("mst_kegiatan", "*", "ORDER BY nama_kegiatan ASC");


		$listKeg = '';
		for ($a = 0; $a < count($list_kegiatan); $a++) {
			$namaKegiatan = trim($list_kegiatan[$a]->nama_kegiatan);

			$listKeg .= '"' . $namaKegiatan . '",';
		}


		//echo $listKeg;
		$data['list_kegiatan'] = mb_substr($listKeg, 0, -1);
		$this->load->view('ekin/kinerja/laporkan_aktifitas_tambahan', $data);
	}


	function hapus_kegiatan($id_aktifitas)
	{
		$this->db->where('id', $id_aktifitas);
		$this->db->delete('ts_kinerja');

		redirect('kinerja/index');
	}

	function ajax_delete_kegiatan()
	{
		$id_aktifitas = $this->input->post('id_aktifitas');
		$this->db->where('id', $id_aktifitas);
		$this->db->delete('ts_kinerja');


		echo '<div class="info-edit"><i class="fa fa-check"></i> &nbsp; data telah dihapus</div>';
	}


	function ajax_update_validasi()
	{

		$id_kegiatan 	 = $this->input->post('id_kegiatan');
		$status_validasi = $this->input->post('status_validasi');


		$this->db->where('id', $id_kegiatan);
		$this->db->set('status', $status_validasi);
		$this->db->update('ts_kinerja');

		echo 'sukses';
	}

	function cekTimeDiff()
	{
		$jam_mulai = $this->input->post('jam_mulai');
		$jam_selesai = $this->input->post('jam_selesai');

		if ($jam_selesai < $jam_mulai) {
			$jam_selesai = $jam_mulai;
		}

		echo $jam_selesai;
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

		//$vol = ceil($diff/$waktu_efektif);

		//echo $vol;
		/*
		
		for($a=0; $a < $vol;$a++)
		{
			$b = $a+1;
			echo '<option value="'.$b.'">'.$b.'</option>';
		}*/
	}

	function changeformatdate()
	{
		$tgl = $this->input->post('data');

		$hasil = date('Y-m-d', strtotime($tgl));

		echo $hasil;
	}

	function getDataKegiatan()
	{

		$id_kegiatan   = $this->input->post('id_kegiatan');
		$detkegiatan   = $this->Ekin_model->select_in('mst_kegiatan', 'waktu',  "where id = '$id_kegiatan'");
		$waktu = $detkegiatan[0]->waktu;

		echo $waktu;
	}


	function getDataKegiatan2()
	{

		$id_kegiatan   = $this->input->post('id_kegiatan');
		$detkegiatan   = $this->Ekin_model->select_in('mst_kegiatan', 'waktu, nama_kegiatan ',  "where id = '$id_kegiatan'");
		$waktu = $detkegiatan[0]->waktu;
		$nama_kegiatan = $detkegiatan[0]->nama_kegiatan;

		echo $waktu . '-*-' . $nama_kegiatan . '(' . $waktu . ')';
	}



	function input_kinerja_utama()
	{
		$id_user = $this->session->userdata('id_user');
		$data['list_kegiatan'] = $this->Ekin_model->select_in("mst_kegiatan", "*", "ORDER BY nama_kegiatan ASC");

		$data['aktifitas_pegawai'] = $this->Ekin_model->getAktifitasPegawai($id_user);
		$data['list_kinerja']  = $this->Ekin_model->select_in("ts_kinerja", "*", "WHERE id_pegawai  = $id_user ORDER BY tgl ASC");


		//$this->load->view('ekin/kinerja/input_kinerja_utama', $data);
		$this->load->view('kinerja/input_kinerja_utama', $data);
	}

	function input_kinerja_tambahan()
	{
		$id_user = $this->session->userdata('id_user');
		$data['datalist'] = $this->Ekin_model->select_in("mst_kegiatan", "*", "ORDER BY nama_kegiatan ASC");

		$data['aktifitas_pegawai'] = $this->Ekin_model->getAktifitasPegawai($id_user);
		$data['list_kinerja']  = $this->Ekin_model->select_in("ts_kinerja", "*", "WHERE id_pegawai  = $id_user ORDER BY tgl ASC");


		$this->load->view('kinerja/input_kinerja_tambahan', $data);
	}


	function ajax_get_kinerja()
	{
		$tanggal  = $this->input->post('tanggal');
		$explode  = explode(" ", $tanggal);
		$day      = $explode[0];
		$month      = $explode[1];
		$date      = $explode[2];
		$year      = $explode[3];

		$new_date = $date . '-' . $month . '-' . $year;

		switch ($day) {
			case "Sun":
				$hari = 'Minggu';
				break;
			case "Mon":
				$hari = 'Senin';
				break;
			case "Tue":
				$hari = 'Selasa';
				break;
			case "Wed":
				$hari = 'Rabu';
				break;
			case "Thu":
				$hari = 'Kamis';
				break;
			case "Fri":
				$hari = 'Jumat';
				break;
			default:
				$hari = 'Sabtu';
		}

		$format_view = format_view($new_date);
		$new_date = format_db($new_date);

		$id_pegawai = $this->session->userdata('id_user');

		$numAktifitas   = $this->Ekin_model->getNumKinerjaPerhari($id_pegawai, $new_date);
		$listAsktifitas = $this->Ekin_model->getListKinerjaPegawaiPerhari($id_pegawai, $new_date);


		echo '<div class="title-kinerja">List Kinerja Harian</div>';
		echo '<div class="bulan-kinerja">' . $month . ', ' . $date . ' ' . $year . ' <span style="float:right; font-weight:bold">' . $hari . '</span><br>
		<hr>
					<div class="button-kinerja">
							   <a href="' . base_url() . 'kinerja/input_aktifitas_utama" class="btn-add-utama"><i class="fa fa-pencil"></i> &nbsp; Aktifitas Utama</a>
							  <a href="' . base_url() . 'kinerja/input_aktifitas_tambahan" class="btn-add-tambahan"><i class="fa fa-plus"></i> &nbsp; Aktifitas Tambahan</a>
				   </div>
		    </div>';


		$totalKinerjaHarian = 0;
		for ($i = 0; $i < count($listAsktifitas); $i++) {
			$no = $i + 1;
			$tgl2 = $listAsktifitas[$i]->tgl;
			$id = $listAsktifitas[$i]->id;
			$jam_mulai = $listAsktifitas[$i]->jam_mulai;
			$jam_selesai = $listAsktifitas[$i]->jam_selesai;
			$volume = $listAsktifitas[$i]->volume;
			$ket = $listAsktifitas[$i]->ket;
			$status = $listAsktifitas[$i]->status;
			$nama_kegiatan = $listAsktifitas[$i]->nama_kegiatan;
			$waktu = $listAsktifitas[$i]->waktu;
			$jns_kegiatan = $listAsktifitas[$i]->jns_kegiatan;

			$jns = ($jns_kegiatan == 1 ? 'Kegiatan Utama' : 'Kegiatan Tambahan');
			$classKeg = ($jns_kegiatan == 1 ? 'utama' : 'tambahan');


			if ($status == 0) {
				$flag = '<div class="label label-warning" style="width:50px; text-align:center;" id="status_valid_' . $id . '">Belum divalidasi</div>';
				$edit_btn = '<a href="' . base_url() . 'kinerja/edit_kinerja/' . $id . '" class="btn btn-success btn-xs"><i class="fa fa-pencil"></i> Ubah</a>
				  <a href="' . base_url() . 'kinerja/delete_aktifitas/' . $id . '" class="btn btn-danger btn-xs" onClick="return confirm(\'Hapus aktifitas ini?\');"><i class="fa fa-trash"></i>  Hapus</a>';
			} elseif ($status == 1) {
				$flag = '<div class="label label-success"  style="width:50px; text-align:center;" id="status_valid_' . $id . '">Disetujui</div>';
				$edit_btn = '<span  class="btn-disable btn-xs" disabled="disabled">Edit</span> <span  class="btn-disable btn-xs" ><i class="fa fa-trash"></i>  Hapus</span>';
			} else {
				$flag = '<div class="label label-danger"  style="width:50px; text-align:center;" id="status_valid_' . $id . '">Ditolak</div>';
				$edit_btn = '<span  class="btn-disable btn-xs" >Edit</span>
				  <span  class="btn-disable btn-xs" >Hapus</span>';
			}

			$totalHarian = $waktu * $volume;

			$totalKinerjaHarian = $totalKinerjaHarian + $totalHarian;
			echo ' 
					 		<div class="jenis_kegiatan ' . $classKeg . '">' . $jns . '</div>
							<br> <span class="jam_kegiatan">' . date('H:i', strtotime($jam_mulai)) . ' - ' . date('H:i', strtotime($jam_selesai)) . '</span>
							<br>
							<h5><small>Judul Kegiatan </small> : <br> ' . $nama_kegiatan . '</h5>
							<h5><small>Deskripsi Kegiatan </small> : <br>' . $ket . '</h5>
							<h5><small>Waktu Efektif / Volume </small> : <br>' . $waktu . ' menit / ' . $volume . '</h5>
							<h5><small>Total Waktu Kinerja </small> : <br>' . $waktu * $volume . ' menit</h5>
							<p><h5><small>Status Validasi </small> : <br> ' . $flag . '</p>
							
							<div style="float:right">' . $edit_btn . '</div>
							<div class="cleaner"></div>
							<hr>
					 ';
		}
	}

	function input_aktifitas_utama($tgl = '')
	{
		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');

		$this->session->set_userdata('tgl_ekin', $tgl);
		$data['menu']           = $this->master_model->getMenu($usergroup);

		$data['aktifitas_pegawai'] = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
		$data['list_kinerja']  = $this->Ekin_model->select_in("ts_kinerja", "*", "WHERE id_pegawai  = $id_pegawai ORDER BY tgl ASC");


		//$this->load->view('kinerja/input_kinerja', $data);
		$this->load->view('kinerja/input_aktifitas_utama', $data);
	}

	function input_aktifitas_tambahan($tgl = '')
	{
		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$this->session->set_userdata('tgl_ekin', $tgl);

		$data['menu']           = $this->master_model->getMenu($usergroup);


		$data['kegiatan'] = $this->Ekin_model->select_in("mst_kegiatan", "*, id AS id_aktifitas", "");
		//$data['aktifitas_pegawai'] = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
		$data['list_kinerja']  = $this->Ekin_model->select_in("ts_kinerja", "*", "WHERE id_pegawai  = $id_pegawai ORDER BY tgl ASC");

		$this->load->view('kinerja/input_aktifitas_tambahan', $data);
	}



	function ajaxGetListPekerjaan()
	{
		$id_user		 = $this->session->userdata('id_user');
		$nama_kegiatan   = $this->input->post('nama_kegiatan');



		$data = $this->Ekin_model->getAktifitasPegawai($id_user);


		/*
		
		$sql = "SELECT a.*, b.nama_kegiatan, b.waktu FROM `aktifitas_pegawai` a LEFT JOIN mst_kegiatan b on a.id_aktifitas = b.id WHERE id_pegawai = $id_user and b.nama_kegiatan like '%$nama_kegiatan%'";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		
		echo '
		<script>
			
			$(".pilihan").click(function(a) {
				var data_pilihan = $(this).attr("alt");
				var explodeData = data_pilihan.split("-*-");
				var id_aktifitas  = explodeData[0];
				var nama_aktifitas  = explodeData[1];
				
				
				$("#myInput").val(nama_aktifitas);
				$(".loader_data").hide();
	
			});
			
		</script>
		';
		
		 for($l=0; $l < count($row); $l++)
		{
			
			$id_aktifitas_list = $row[$l]->id_aktifitas;
			$nama_kegiatan_db = $row[$l]->nama_kegiatan;
			$waktu = $row[$l]->waktu;
				
		    echo '<span class="pilihan" alt="'.$id_aktifitas_list.'-*-'.$nama_kegiatan_db.' ('.$waktu.')">'.$nama_kegiatan_db.' ('.$waktu.')</span><br><br>';
			
		
		}*/
	}
}
