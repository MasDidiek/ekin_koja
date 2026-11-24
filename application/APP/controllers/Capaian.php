<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Capaian  extends CI_Controller {
    public function __construct()
	 {
		parent :: __construct();
		$this->load->model('Ekin_model');
		$this->load->model('Laporan_model');
		$this->load->model('master_model');
		$this->load->model('Absensi_model');
		$this->Ekin_model->cekSessionLogin();
     }
	function index()
	{
        $bulan 	       = $this->session->userdata('periode_bulan');
		$tahun  	   = $this->session->userdata('periode_tahun');
		$id_pegawai    = $this->session->userdata('id_user');
		$usergroup     = $this->session->userdata('usergroup');
	
		if($bulan=='')
		{
			$bulan= date('m');
			$tahun = date('Y');

		}
	
		$tgl_dari = $tahun.'-'.$bulan.'-01';
		$tgl_sampai = $tahun.'-'.$bulan.'-31';
		
		
		
	    $data['menu']   = $this->master_model->getMenu($usergroup);
		$data['rekap_tkd']   = $this->master_model->getDataRekapTKD($id_pegawai, $bulan, $tahun);
		$data['total_input']   = $this->master_model->countTotalInputKinerja($id_pegawai, $tgl_dari, $tgl_sampai);
		$data['input_accept']   = $this->master_model->countTotalInputKinerja($id_pegawai, $tgl_dari, $tgl_sampai, 1);
		$data['input_reject']   = $this->master_model->countTotalInputKinerja($id_pegawai, $tgl_dari, $tgl_sampai, 2);

	    $this->load->view('capaian/capaian_kinerja_pegawai', $data);
	
	}
	
	
	function change_date()
	{
		$this->session->set_userdata($this->input->post());
		redirect('capaian/index');
	}
	
	
		//dari halaman user/pegawai
	function updateDataRekapTKDPegawai()
    {
	 
	 	$id_pegawai 		= $this->session->userdata('id_user');
	    $tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		
		$totalJam        = $this->master_model->getTotalJamkerjaPerbulan($bulan, $tahun);
		$getRakapAbsensi = $this->Ekin_model->getRakapAbsensi($id_pegawai, $bulan, $tahun);
		
		$getDataPDP      = $this->master_model->getJmlhPDP($id_pegawai, $bulan, $tahun);
		$menitPDP        = $getDataPDP*300;
		
		if(!empty($getRakapAbsensi))
		{
			$cuti 		       = $getRakapAbsensi[0]->cuti;
			$sakit 	           = $getRakapAbsensi[0]->sakit;
			$izin 		       = $getRakapAbsensi[0]->izin;
			$total_dl 		   = $getRakapAbsensi[0]->dl;
			$totalTelat 	   = $getRakapAbsensi[0]->terlambat;
			
			$totalJamPengurang = ($sakit*300)+($izin*300)+$totalTelat;
			$totalJamPenambah  = ($cuti*300)+$menitPDP;
			
			$totalWaktuEfektif = $totalJam-$totalJamPengurang;
			
			$total = $this->Ekin_model->totalValidasi($id_pegawai, $bulan, $tahun);	

			$totalKinerja = $total+$totalJamPenambah;
			
				
			if($totalKinerja > $totalWaktuEfektif)
			{
				$persenAktifitas = ($totalWaktuEfektif/$totalJam)*100;
			}else{
				$persenAktifitas = ($totalKinerja/$totalJam)*100;
			}
			$capaian       = round($persenAktifitas,2); 
			$bobotAktifias =  round(($capaian*70)/100,2);
			
			$perilaku      = $this->master_model->getPenilaianPerilaku($id_pegawai, $bulan, $tahun);
						
			$this->Ekin_model->updateDataRekapTkd($bulan, $tahun, $id_pegawai, $capaian, $bobotAktifias, $perilaku, $getDataPDP);
		
		}
		
		redirect('capaian_kinerja_pegawai/index');	
    }
	
	/*
	function updateDataRekapTKDPegawai()
    {
	 	$id_pegawai    = $this->session->userdata('id_user');
	    $tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		
		$totalJam        = $this->master_model->getTotalJamkerjaPerbulan($bulan, $tahun);
		$getRakapAbsensi = $this->Ekin_model->getRakapAbsensi($id_pegawai, $bulan, $tahun);
		$getDataPDP      = $this->master_model->getJmlhPDP($id_pegawai, $bulan, $tahun);
		$menitPDP        = $getDataPDP*300;
		
		if(!empty($getRakapAbsensi))
		{
			$cuti 		       = $getRakapAbsensi[0]->cuti;
			$sakit 	           = $getRakapAbsensi[0]->sakit;
			$izin 		       = $getRakapAbsensi[0]->izin;
			$total_dl 		   = $getRakapAbsensi[0]->dl;
			$totalTelat 	   = $getRakapAbsensi[0]->terlambat;
			
			$totalJamPengurang = ($sakit*300)+($izin*300)+$totalTelat;
			$totalJamPenambah  = ($cuti*300)+$menitPDP;
			
			$totalWaktuEfektif = $totalJam-$totalJamPengurang;
			
			$total = $this->Ekin_model->totalValidasi($id_pegawai, $bulan, $tahun);				
			$totalKinerja = $total+$totalJamPenambah;
			if($totalKinerja > $totalWaktuEfektif)
			{
				$persenAktifitas = ($totalWaktuEfektif/$totalJam)*100;
			}else{
				$persenAktifitas = ($totalKinerja/$totalJam)*100;
			}
			$capaian       = round($persenAktifitas,2); 
			$bobotAktifias =  round(($capaian*70)/100,2);
			$perilaku      = $this->master_model->getPenilaianPerilaku($id_pegawai, $bulan, $tahun);
						
			$this->Ekin_model->updateDataRekapTkd($bulan, $tahun, $id_pegawai, $capaian, $bobotAktifias, $perilaku, $getDataPDP);
					
					
		}
		
		redirect('capaian/index');	
    }
 */


	function updateDataRekap()
	{
	
		$id_pegawai   	 = $this->session->userdata('id_user');
		$id_user_pegawai = $this->session->userdata('id_user_pegawai');
		
		if($id_user_pegawai <> '')
		{
			$id_pegawai = $id_user_pegawai;
		}
		
		$tahun 			= $this->session->userdata('periode_tahun');
		$bulan 			= $this->session->userdata('periode_bulan');
		
		$detail_pegawai   		= $this->Ekin_model->getEditPegawai($id_pegawai);
		$shift 					= $detail_pegawai[0]->shift;
		$this->Absensi_model->update_data_absensi_harian($id_pegawai, $shift);
		
		redirect('capaian/index');
	
	}
	
	
	
	function update_rekap_absensi($id_pegawai, $bulan, $tahun)
	{
	
		
		$today = date('Y-m-d');
		$detail_pegawai   = $this->Ekin_model->getEditPegawai($id_pegawai);
		$nip = $detail_pegawai[0]->nip;
		
		$checkRekap = $this->Ekin_model->cekRekapAbsen($id_pegawai, $bulan, $tahun);
		
		
		if(!empty($checkRekap))
		{
			$id = $checkRekap[0]->id;
			$date_update = $checkRekap[0]->date_update;
			
			$this->Ekin_model->updateRekapAbsensi($id_pegawai, $nip, $bulan, $tahun, $id);

		}else{
			
			$this->Ekin_model->insertRekapAbsensi($id_pegawai, $nip, $bulan, $tahun);
		}
		
		
		return true;
		
	}
	
	
	
	function capaian_kinerja_pegawai($id_user)
	{
     // $id_user = $this->session->userdata('id_user');
	
      $data['datalist'] = $this->Ekin_model->select_in("ts_kinerja", "*", "WHERE id_pegawai = $id_user ORDER BY tgl ASC");
	  $this->load->view('ekin/capaian/main', $data);
	}
	
	function cek_capaian_kinerja()
	{
		$id_user = $this->session->userdata('id_user');
		
		  $tahun = $this->session->userdata('tahun');
		  $bulan = $this->session->userdata('bulan');
		  if($bulan=='')
		  {
			  // print_array($data_pegawai);
			  $tahun = date('Y');
			  $bulan = date('m')-1;
		  }
	
			
		$data['datalist']         = $this->Ekin_model->getDataKegiatan($id_user, $bulan, $tahun);
		$data['data_penambahan']  = $this->Ekin_model->select_in("mst_penambahan", "*", "");
		$data['data_pengurangan'] = $this->Ekin_model->select_in("mst_pengurangan", "*", "");
		$data['data_pegawai']   = $this->Ekin_model->getEditPegawai($id_user);
		
		
		$this->load->view('capaian/capaian_kinerja_pegawai', $data);
	}
	function search_by_month()
	{
		$bulan_thn = $this->input->post('bulan');
		$bln_db = date('Y-m', strtotime($bulan_thn));
		
		$this->session->set_userdata('bln_db', $bln_db);
		$this->session->set_userdata('bln', $bulan_thn);
		
		redirect('ekin/capaian/cek_capaian_kinerja');
	}
}
