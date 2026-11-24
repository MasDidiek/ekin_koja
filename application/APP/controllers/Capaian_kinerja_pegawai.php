<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Capaian_kinerja_pegawai  extends CI_Controller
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
		$this->Ekin_model->cekSessionLogin();
		$this->load->helper('text');
	}

	function index()
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$id_validator_session = $this->session->userdata('id_validator_session');
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		if ($id_validator_session == '') {
			$id_validator_session = $id_user;
		}

		$data['menu']  = $this->master_model->getMenu($usergroup);
		$data['validator']    = $this->Ekin_model->getValidator($id_user);

		$data['title_page']    = 'Capaian Kinerja Pegawai';
		//$data['data_pegawai'] = $this->Ekin_model->getDataPegawaiByValidator($id_validator_session);
		$data['data_pegawai'] = $this->Laporan_model->getLaporanCapaian($id_validator_session, $bulan, $tahun);
		$this->load->view('capaian_kinerja_pegawai/main', $data);
		//$this->load->view('layout/main', $data);
	}

	function change_date()
	{
		$this->session->set_userdata($this->input->post());
		redirect('capaian_kinerja_pegawai/index');
	}


	function updateDataRekapTKDPegawai()
	{

		$id_validator_session = $this->session->userdata('id_validator_session');
		$pegawai          = $this->Pegawai_model->getDataPegawaiByValidator('id_pegawai, nip, nama', $id_validator_session);


		for ($a = 0; $a < count($pegawai); $a++) {
			$nip 			 = $pegawai[$a]->nip;

			$pin             = substr($nip, -4);
			$id_pegawai 	 = $pegawai[$a]->id_pegawai;
			$detailPegawai   = $this->Absensi_model->detailPegawaiAbsen($pin);
			$id_pegawai2     = $detailPegawai[0]->id_pegawai; //id_pegawai dari database e-absensi

			$hasil  = $this->updateSingleData($id_pegawai, $id_pegawai2);
		}


		redirect('capaian_kinerja_pegawai/index');
	}



	function updateSingleData($id_pegawai, $id_pegawai2)
	{

		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		$id = $this->input->post('id');
		$pecah = explode("/", $id);



		$periode = $tahun . '-' . $bulan;
		$periode = date('Y-m', strtotime($periode));

		#ambil data rekap absensi dari database e-absensi
		$dataRekap = $this->Absensi_model->getDataRekap($id_pegawai2, $periode); //


		$cuti 		 		= $dataRekap[0]->cuti;
		$izin 		 		= $dataRekap[0]->izin;
		$sakit 				= $dataRekap[0]->sakit;
		$telat 		 		= $dataRekap[0]->telat;
		$alpa 		 		= $dataRekap[0]->alpha;
		$pdp 		 		  = $dataRekap[0]->isoman;
		$pc 		 		  = $dataRekap[0]->pulang_awal;

		$dataPegawai = $this->Pegawai_model->getDataEditPegawai($id_pegawai, 'status_kerja');
		$status_kerja = $dataPegawai[0]->status_kerja;

		//print_array($dataPegawai);
		//exit;

		$getTotalJamKerja    = $this->master_model->getTotalJamKerja($bulan, $tahun);
		$getNilaiAktifitas   = $this->master_model->getNilaiAktifitas($id_pegawai, $bulan, $tahun);
		$perilaku	 		       = $this->master_model->getPoinPerilaku($id_pegawai, $bulan, $tahun);



		$totalMenitIzin      = $izin * 300;
		$totalMenitSakit     = $sakit * 300;
		$totalMenitCuti      = $cuti * 300;
		$totalMenitAlpa      = $alpa * 600;

		$totalMenitPDP        = $pdp * 300;

		$menit_pengurang 	    = $totalMenitIzin + $totalMenitSakit + $telat + $totalMenitAlpa + $pc;
		$menit_penambah  	    = $totalMenitPDP + $totalMenitCuti;

		$kehadiran             = $getTotalJamKerja - $menit_pengurang;
		$nilaiAktifitas        = $getNilaiAktifitas + $menit_penambah;
		$min              	   = min($nilaiAktifitas, $kehadiran);
		$capaian               = round(($min / $getTotalJamKerja) * 100, 2);
		$bobot_aktifitas       = round(($capaian * 70) / 100, 2);    //bobot aktifitas
		$serapan  			       = SERAPAN;

		$totalPersen           = $bobot_aktifitas + $perilaku + $serapan;

		if ($cuti > 18) {
			$totalPersen  = 50; //cuti melahirkan
		}

		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);
		$this->db->delete('ts_rekap_tkd');


		if ($status_kerja == 3) {
			//cuti melahirkan
			$totalPersen = 50;
		}

		$data_insert  = array(
			'id_pegawai' => $id_pegawai,
			'bulan' => $bulan,
			'tahun' => $tahun,
			'nilai_aktifitas' => $getNilaiAktifitas,
			'bobot_aktifitas' => $bobot_aktifitas,
			'perilaku' => $perilaku,
			'serapan' => $serapan,
			'total' => $totalPersen,
			'cuti' => $cuti,
			'pdp' => $pdp,
			'izin' => $izin,
			'sakit' => $sakit,
			'telat' => $telat,
			'p_awal' => $pc,
			'alpa' => $alpa,
			'total_menit' => $menit_pengurang,
			'masa_kerja' => 0,
		);

		//print_array($data_insert);

		$this->db->insert('ts_rekap_tkd', $data_insert);

		//return true;
		redirect('capaian_kinerja_pegawai/index');
	}

	/*

















	print_array($data);
			//	$this->db->insert('ts_rekap_tkd', $data);


			/*
			$this->db->select("id");
			$qry = $this->db->get_where('ts_rekap_tkd', array("id_pegawai" => $id_pegawai, "bulan" => $bulan, "tahun"=>$tahun));
			$num = $qry->num_rows();
			if($num ==0){
					//klo belum ada recordnya
					$data=array(
						'id_pegawai'=> $id_pegawai,
						'bulan'=> $bulan,
						'tahun'=> $tahun,
						'nilai_aktifitas'=> $getNilaiAktifitas,
						'bobot_aktifitas'=> $bobot_aktifitas,
						'perilaku'=> $perilaku,
						'serapan'=> $serapan,
						'total'=>$totalPersen,
						'cuti'=>$cuti,
						'pdp'=> $pdp,
						'izin'=> $izin,
						'sakit'=> $sakit,
						'telat'=> $telat,
						'alpa'=> $alpa,
						'total_menit'=>$menit_pengurang,
						'masa_kerja'=>0,
						);

				$this->db->insert('ts_rekap_tkd', $data);
			}else{

					$data=array(
						'nilai_aktifitas'=> $getNilaiAktifitas,
						'bobot_aktifitas'=> $bobot_aktifitas,
						'perilaku'=> $perilaku,
						'serapan'=> $serapan,
						'total'=>$totalPersen,
						'cuti'=>$cuti,
						'pdp'=> $pdp,
						'izin'=> $izin,
						'sakit'=> $sakit,
						'telat'=> $telat,
						'alpa'=> $alpa,
						'total_menit'=>$menit_pengurang,
					);

				$this->db->where('id_pegawai', $id_pegawai);
				$this->db->where('bulan', $bulan);
				$this->db->where('tahun', $tahun);
				$this->db->update('ts_rekap_tkd', $data);
			}

			print_array($data);*/


	function generateRandomString($length = 10)
	{
		$characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$charactersLength = strlen($characters);
		$randomString = '';
		for ($i = 0; $i < $length; $i++) {
			$randomString .= $characters[rand(0, $charactersLength - 1)];
		}
		return $randomString;
	}

	function update($id_validator)
	{


		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		$usergroup = $this->session->userdata('usergroup');
		$data['datalist'] = $this->master_model->getDataListPegawai($id_validator, 100, 0);

		$this->load->view('capaian_kinerja_pegawai/view_update_capaian', $data);
	}
	function updateDataCapaianPegawai($id_validator)
	{
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		$usergroup = $this->session->userdata('usergroup');
		$data['datalist'] = $this->master_model->getDataListPegawai($id_validator, 100, 0);
		$data['menu']  = $this->master_model->getMenu($usergroup);
		//	$this->load->view('capaian_kinerja_pegawai/view_update_capaian', $data);
	}

	function capaian_pegawai($id_pegawai, $nama)
	{

		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');

		if ($bulan == '') {
			$bulan = date('m');
			$tahun = date('Y');
		}

		$tgl_dari = $tahun . '-' . $bulan . '-01';
		$tgl_sampai = $tahun . '-' . $bulan . '-31';



		$data['menu']   = $this->master_model->getMenu($usergroup);
		$data['rekap_tkd']   = $this->master_model->getDataRekapTKD($id_pegawai, $bulan, $tahun);
		$data['total_input']   = $this->master_model->countTotalInputKinerja($id_pegawai, $tgl_dari, $tgl_sampai);
		$data['input_accept']   = $this->master_model->countTotalInputKinerja($id_pegawai, $tgl_dari, $tgl_sampai, 1);
		$data['input_reject']   = $this->master_model->countTotalInputKinerja($id_pegawai, $tgl_dari, $tgl_sampai, 2);
		$data['detail_pegawai']    	 = $this->Ekin_model->getEditPegawai($id_pegawai);

		$data['menu']  = $this->master_model->getMenu($usergroup);

		//$this->load->view('pegawai/profile', $data);
		$this->load->view('capaian_kinerja_pegawai/capaian_kinerja_pegawai', $data);
	}


	/*
	function updateSingleData($id_pegawai ){
           // $id_pegawai = $this->input->post('id_pegawai');
			$tahun = $this->session->userdata('periode_tahun');
			$bulan = $this->session->userdata('periode_bulan');

			$getTotalJamKerja    = $this->master_model->getTotalJamKerja($bulan, $tahun);
			$getNilaiAktifitas   = $this->master_model->getNilaiAktifitas($id_pegawai, $bulan, $tahun);
			$perilaku	 		 = $this->master_model->getPoinPerilaku($id_pegawai, $bulan, $tahun);


			$cuti 		 		= $this->Absensi_model->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'CUTI');
			$izin 		 		= $this->Absensi_model->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'IZIN');
			$sakit 				= $this->Absensi_model->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'SAKIT');
			$telat 		 		= $this->Absensi_model->getTotalTelat($id_pegawai, $bulan, $tahun);
			$alpa 		 		= $this->Absensi_model->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'ALPHA');
			$pdp 		 		  = $this->Absensi_model->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'PDP - POSITIF');
			$pc 		 		  = $this->Absensi_model->hitung_pulang_cepat($id_pegawai, $bulan, $tahun);


			$totalMenitIzin     = $izin*300;
			$totalMenitSakit    = $sakit*300;
			$totalMenitCuti     = $cuti*300;
			$totalMenitAlpa     = $alpa*600;

			$totalMenitPDP         = $pdp*300;

			$menit_pengurang 	   = $totalMenitIzin+$totalMenitSakit+$telat+$totalMenitAlpa+$pc;
			$menit_penambah  	   = $totalMenitPDP+$totalMenitCuti;

			$kehadiran             = $getTotalJamKerja-$menit_pengurang;
			$nilaiAktifitas        = $getNilaiAktifitas+$menit_penambah;
			$min              	   = min($nilaiAktifitas,$kehadiran);
			$capaian               = round(($min/$getTotalJamKerja)*100,2);
			$bobot_aktifitas       = round(($capaian*70)/100,2);    //bobot aktifitas
			$serapan  			   = SERAPAN;

			$totalPersen           = $bobot_aktifitas+$perilaku+$serapan;
			$this->db->select("id");
			$qry = $this->db->get_where('ts_rekap_tkd', array("id_pegawai" => $id_pegawai, "bulan" => $bulan, "tahun"=>$tahun));
			$num = $qry->num_rows();
			if($num ==0){
					//klo belum ada recordnya
					$data=array(
						'id_pegawai'=> $id_pegawai,
						'bulan'=> $bulan,
						'tahun'=> $tahun,
						'nilai_aktifitas'=> $getNilaiAktifitas,
						'bobot_aktifitas'=> $bobot_aktifitas,
						'perilaku'=> $perilaku,
						'serapan'=> $serapan,
						'total'=>$totalPersen,
						'cuti'=>$cuti,
						'pdp'=> $pdp,
						'izin'=> $izin,
						'sakit'=> $sakit,
						'telat'=> $telat,
						'alpa'=> $alpa,
						'total_menit'=>$menit_pengurang,
						'masa_kerja'=>0,
						);

				$this->db->insert('ts_rekap_tkd', $data);
			}else{

					$data=array(
						'nilai_aktifitas'=> $getNilaiAktifitas,
						'bobot_aktifitas'=> $bobot_aktifitas,
						'perilaku'=> $perilaku,
						'serapan'=> $serapan,
						'total'=>$totalPersen,
						'cuti'=>$cuti,
						'pdp'=> $pdp,
						'izin'=> $izin,
						'sakit'=> $sakit,
						'telat'=> $telat,
						'alpa'=> $alpa,
						'total_menit'=>$menit_pengurang,
					);

				$this->db->where('id_pegawai', $id_pegawai);
				$this->db->where('bulan', $bulan);
				$this->db->where('tahun', $tahun);
				$this->db->update('ts_rekap_tkd', $data);
			}
		return $id_pegawai;
	}

	function create_data_rekap($id_validator, $offset=0){

		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		$datalist = $this->master_model->getDataListPegawai($id_validator, 10, $offset);
		//print_array($datalist);
		//exit;

		for($a=0; $a < count($datalist); $a++)
		{
			$id_pegawai = $datalist[$a]->id_pegawai;
			$getTotalJamKerja    = $this->master_model->getTotalJamKerja($bulan, $tahun);
			$getNilaiAktifitas   = $this->master_model->getNilaiAktifitas($id_pegawai, $bulan, $tahun);
			$perilaku	 		 = $this->master_model->getPoinPerilaku($id_pegawai, $bulan, $tahun);
			$cuti 		 		= $this->Absensi_model->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'CUTI');
			$izin 		 		= $this->Absensi_model->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'IZIN');
			$sakit 				= $this->Absensi_model->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'SAKIT');
			$telat 		 		= $this->Absensi_model->getTotalTelat($id_pegawai, $bulan, $tahun);
			$alpa 		 		= $this->Absensi_model->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'ALPHA');
			$pdp 		 		= $this->Absensi_model->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'PDP - POSITIF');
			$pc 		 		= $this->Absensi_model->hitung_pulang_cepat($id_pegawai, $bulan, $tahun);

			$totalMenitIzin  = $izin*300;
			$totalMenitSakit = $sakit*300;
			$totalMenitCuti  = $cuti*300;
			$totalMenitAlpa  = $alpa*600;

			$totalMenitPDP         = $pdp*300;

			$menit_pengurang 	   = $totalMenitIzin+$totalMenitSakit+$telat+$totalMenitAlpa+$pc;
			$menit_penambah  	   = $totalMenitPDP+$totalMenitCuti;

			$kehadiran             = $getTotalJamKerja-$menit_pengurang;
			$nilaiAktifitas        = $getNilaiAktifitas+$menit_penambah;
			$min              	   = min($nilaiAktifitas,$kehadiran);
			$capaian               = round(($min/$getTotalJamKerja)*100,2);
			$bobot_aktifitas       = round(($capaian*70)/100,2);    //bobot aktifitas
			$serapan  			   = SERAPAN;

			$totalPersen           = $bobot_aktifitas+$perilaku+$serapan;
			$this->db->select("id");
			$qry = $this->db->get_where('ts_rekap_tkd', array("id_pegawai" => $id_pegawai, "bulan" => $bulan, "tahun"=>$tahun));
			$num = $qry->num_rows();
			if($num ==0){
					//klo belum ada recordnya
					$data=array(
						'id_pegawai'=> $id_pegawai,
						'bulan'=> $bulan,
						'tahun'=> $tahun,
						'nilai_aktifitas'=> $getNilaiAktifitas,
						'bobot_aktifitas'=> $bobot_aktifitas,
						'perilaku'=> $perilaku,
						'serapan'=> $serapan,
						'total'=>$totalPersen,
						'cuti'=>$cuti,
						'pdp'=> $pdp,
						'izin'=> $izin,
						'sakit'=> $sakit,
						'telat'=> $telat,
						'alpa'=> $alpa,
						'total_menit'=>$menit_pengurang,
						'masa_kerja'=>0,
						);

				$this->db->insert('ts_rekap_tkd', $data);
			}else{

					$data=array(
						'nilai_aktifitas'=> $getNilaiAktifitas,
						'bobot_aktifitas'=> $bobot_aktifitas,
						'perilaku'=> $perilaku,
						'serapan'=> $serapan,
						'total'=>$totalPersen,
						'cuti'=>$cuti,
						'pdp'=> $pdp,
						'izin'=> $izin,
						'sakit'=> $sakit,
						'telat'=> $telat,
						'alpa'=> $alpa,
						'total_menit'=>$menit_pengurang,
					);

				$this->db->where('id_pegawai', $id_pegawai);
				$this->db->where('bulan', $bulan);
				$this->db->where('tahun', $tahun);
				$this->db->update('ts_rekap_tkd', $data);
			}
			//print_array($data);

			echo 'total '.$a;
		}

		//exit;
		redirect('capaian_kinerja_pegawai/index');
	}


	function update_data_rekap($id_validator){

		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		$datalist = $this->master_model->getDataListPegawai($id_validator, 100, 0);

		for($a=0; $a < count($datalist); $a++)
		{
			$id_pegawai = $datalist[$a]->id_pegawai;
			$idRekap = $this->master_model->cekRekapTKD($id_pegawai, $bulan, $tahun);

			$getTotalJamKerja    = $this->master_model->getTotalJamKerja($bulan, $tahun);
			$getNilaiAktifitas   = $this->master_model->getNilaiAktifitas($id_pegawai, $bulan, $tahun);
			$getRakapAbsensi	 = $this->master_model->getRakapAbsensi($id_pegawai, $bulan, $tahun);
			$perilaku	 		 = $this->master_model->getPoinPerilaku($id_pegawai, $bulan, $tahun);

			$cuti      = $getRakapAbsensi['cuti'];
			$sakit     = $getRakapAbsensi['sakit'];
			$izin      = $getRakapAbsensi['izin'];
			$pc        = $getRakapAbsensi['pc'];
			$alpa      = $getRakapAbsensi['alpa'];
			$pdp       = $getRakapAbsensi['pc'];
			$totalTelat            = $getRakapAbsensi['totalTelat'];
			$menit_pengurang       = $getRakapAbsensi['menit_pengurang'];
			$menit_penambah       = $getRakapAbsensi['menit_penambah'];


			$kehadiran             = $getTotalJamKerja-$menit_pengurang;
			$nilaiAktifitas        = $getNilaiAktifitas+$menit_penambah;

			$min              	   = min($nilaiAktifitas,$kehadiran);
			$capaian               = round(($min/$getTotalJamKerja)*100,2);
			$bobot_aktifitas       = round(($capaian*70)/100,2);    //bobot aktifitas
			$serapan  			   = SERAPAN;

			$totalPersen   = $bobot_aktifitas+$perilaku+$serapan;

			$data=array(
				   'id_pegawai'=> $id_pegawai,
				   'bulan'=> $bulan,
				   'tahun'=> $tahun,
				   'nilai_aktifitas'=> $getNilaiAktifitas,
				   'bobot_aktifitas'=> $bobot_aktifitas,
				   'perilaku'=> $perilaku,
				   'serapan'=> $serapan,
				   'total'=>$totalPersen,
				   'cuti'=>$cuti,
				   'pdp'=> $pdp,
				   'izin'=> $izin,
				   'sakit'=> $sakit,
				   'telat'=> $totalTelat,
				   'alpa'=> $alpa,
				   'total_menit'=>$menit_pengurang,
				   'masa_kerja'=>0,
				);
			//print_array($data);
			$this->db->where('id', $idRekap);
		    $this->db->update('ts_rekap_tkd', $data);
		}


		redirect('capaian_kinerja_pegawai/index');
	}





	function updateBobotAktifitasPegawai($id_pegawai, $nama, $nilai_akt, $bobot_akt){
		$tahun 		= $this->session->userdata('periode_tahun');
		$bulan 		= $this->session->userdata('periode_bulan');

		$query = $this->db->get_where('ts_rekap_tkd', array('id_pegawai'=> $id_pegawai, 'bulan' => $bulan, 'tahun' => $tahun));
		$row   = $query->result();
		$id_rekap = $row[0]->id;
		$perilaku = $row[0]->perilaku;
		$serapan  = $row[0]->serapan;

		$total = $bobot_akt+$perilaku+$serapan;

		$newData = array(
			'nilai_aktifitas' => $nilai_akt,
			'bobot_aktifitas' => $bobot_akt,
			'total' => $total
		);

		$this->db->where('id', $id_rekap);
		$this->db->update('ts_rekap_tkd', $newData);
		redirect('capaian_kinerja_pegawai/capaian_pegawai/'.$id_pegawai.'/'.$nama);
	}

	function updateAllRekap($id_validator){

		$this->db->select('id_pegawai, nama');
		$this->db->from('mst_pegawai');
		$this->db->where('id_validator', $id_validator);
		$query = $this->db->get();
		$row = $query->result();
		for($a=0; $a < count($row); $a++){

			$id_pegawai = $row[$a]->id_pegawai;

			$this->Laporan_model->updateRekapTKD($id_pegawai);

		}
		redirect('capaian_kinerja_pegawai/index');
	}

	//dari halaman admin/PJ/Kapus
	function updateDataRekapTKDPegawai($id_pegawai='')
    {

	 	$this->Laporan_model->updateRekapTKD($id_pegawai);
		redirect('capaian_kinerja_pegawai/index');
    }


	function getAbsenPDP(){
	}


*/
	public function updateCapaianKegiatan($id_pegawai)
	{
		$tahun      = $this->session->userdata('periode_tahun');
		$bulan      = $this->session->userdata('periode_bulan');
		if (strlen($bulan) == 1) {
			$new_bulan = '0' . $bulan;
		}
		$periode    = $tahun . '-' . $new_bulan;

		$tgl_dari   = $periode . '-01';
		$tgl_sampai = $periode . '-31';

		$absenDL  = $this->Absensi_model->getTSAbsenDL($id_pegawai, $periode);
		$izin_sakit = 0;
		$izin       = 0;
		$sakit      = 0;


		for ($a = 0; $a < count($absenDL); $a++) {

			$jns_absensi = $absenDL[$a]->jns_absensi;

			if ($jns_absensi == 5) {
				$izin = 	$izin + 1;
			}


			if ($jns_absensi == 6) {
				$sakit = 	$sakit + 1;
			}
		}

		$izin_sakit = $izin + $sakit;


		$totalJam       = $this->master_model->getTotalJamkerjaPerbulan($new_bulan, $tahun);
		$telat 		      = $this->Absensi_model->getTotalTelat($id_pegawai, $bulan, $tahun);
		$pc 		        = $this->Absensi_model->hitung_pulang_cepat($id_pegawai, $bulan, $tahun); //pulang cepat

		$dataAbsen 		  = $this->Absensi_model->getDataAbsensiHarian($id_pegawai, $bulan, $tahun);

		$perilaku	 		  = $this->master_model->getPoinPerilaku($id_pegawai, $bulan, $tahun);

		$alpa 		  = $this->Absensi_model->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'ALPHA');
		$cuti 		  = $this->Absensi_model->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'CUTI');
		$pdp 		    = $this->Absensi_model->getJmlhAbsensiHarian($id_pegawai, $bulan, $tahun, 'PDP - POSITIF');

		$totalMenitAlpa   = $alpa * 600;

		$menit_izin_sakit = $izin_sakit * 300;
		$totalMenitPDP    = $pdp * 300;
		$totalMenitCuti   = $cuti * 300;

		$totalPengurang = $menit_izin_sakit + $telat + $totalMenitAlpa + $pc;
		$waktuEfektif   = $totalJam - $totalPengurang;
		$totalPenambah  = $totalMenitPDP + $totalMenitCuti;
		$input_accept   = $this->master_model->countTotalInputKinerja($id_pegawai, $tgl_dari, $tgl_sampai, 1);
		$menit_kinerja  = $input_accept + $totalPenambah;
		$min 	          = $waktuEfektif;

		if ($waktuEfektif > $menit_kinerja) {
			$min = $menit_kinerja;
		}


		$nilaiAktifitas  = round(($min / $totalJam) * 100, 2);

		$bobot           = ($nilaiAktifitas * 70) / 100;
		$bobot_aktifitas = round($bobot, 2);
		$cekRekapt       = $this->master_model->cekRekapTKD($id_pegawai, $bulan, $tahun);


		$totalPersen = $bobot_aktifitas + SERAPAN + $perilaku;

		if ($cekRekapt == false) {
			//klo belum ada recordnya
			$data = array(
				'id_pegawai' => $id_pegawai,
				'bulan' => $bulan,
				'tahun' => $tahun,
				'nilai_aktifitas' => $nilaiAktifitas,
				'bobot_aktifitas' => $bobot_aktifitas,
				'perilaku' => $perilaku,
				'serapan' => SERAPAN,
				'total' => $totalPersen,
				'cuti' => $cuti,
				'pdp' => $pdp,
				'izin' => $izin,
				'sakit' => $sakit,
				'telat' => $telat,
				'alpa' => $alpa,
				'total_menit' => $totalPengurang,
				'masa_kerja' => 0,
			);

			$this->db->insert('ts_rekap_tkd', $data);
		} else {

			$data = array(
				'nilai_aktifitas' => $nilaiAktifitas,
				'bobot_aktifitas' => $bobot_aktifitas,
				'perilaku' => $perilaku,
				'serapan' => SERAPAN,
				'total' => $totalPersen,
				'cuti' => $cuti,
				'pdp' => $pdp,
				'izin' => $izin,
				'sakit' => $sakit,
				'telat' => $telat,
				'alpa' => $alpa,
				'total_menit' => $totalPengurang,
			);

			$this->db->where('id_pegawai', $id_pegawai);
			$this->db->where('bulan', $bulan);
			$this->db->where('tahun', $tahun);
			$this->db->update('ts_rekap_tkd', $data);
		} //close if

		redirect('absensi/lihat_absensi_pegawai/' . $id_pegawai . '/nama');
	}
}
