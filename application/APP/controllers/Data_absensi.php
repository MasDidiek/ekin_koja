<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Data_absensi extends CI_Controller {
public function __construct()
	{
		parent :: __construct();
		$this->load->model('Ekin_model');
		//$this->db = $this->load->database('ekin', true);
		$this->load->model('master_model');
		$this->Ekin_model->cekSessionLogin();
    }
	
	function index()
	{
		$data['datalist'] = $this->Ekin_model->getDataPegawai();
		$this->load->view('ekin/absensi/list_pegawai', $data);
	}
	
	function list_absensi($id_pegawai)
	{
		
		//$data['data_absen']  = $this->Ekin_model->getDataAbsesnsiPegawai($id_pegawai);
		$data['detail_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);
		///print_array($data['data_absen'] );
		$this->load->view('ekin/absensi/laporan_kehadiran', $data);
	}
	
	
	function change_date()
	{
		
		 $this->session->set_userdata($this->input->post());
		 redirect('data_absensi/index');	
	}
	
	
	
	
	function detail_absensi()
	{
		
		$this->load->view('ekin/absensi/data_absensi');
	}
	
	
	
	function lihat_absensi_kehadiran()
	{
		$id_pegawai = $this->session->userdata('id_user');
		$data['detail_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);
		
		$this->load->view('absensi/lihat_absensi_pribadi', $data);
	}
	
	function create_session_absen()
	{
		
		 $this->session->set_userdata($this->input->post());
		 redirect('data_absensi/lihat_absensi_kehadiran');	
	}
	
	function print_kehadiran()
	{
		$id_pegawai = $this->session->userdata('id_user');
		$data['detail_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);
		$this->load->view('absensi/print_absensi', $data);
	}
	
	
	
	
	
	function import_absensi($id_pegawai)
	{
		  $tahun = $this->session->userdata('tahun');
		  $bulan = $this->session->userdata('bulan');
		  if($bulan=='')
		  {
			  // print_array($data_pegawai);
			  $tahun = date('Y');
			  $bulan = date('m')-1;
		  }
		  
		$data['detail_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);
		$data['dataAbsensi']    = $this->Ekin_model->select_in('ts_absensi_pegawai', '*', "WHERE id_pegawai = '$id_pegawai' AND year(tanggal) = '$tahun' AND month(tanggal) = '$bulan'");
		$this->load->view('ekin/absensi/import_absensi', $data);
	}
	
	function do_import_absensi($id_pegawai)
	{
		
		
		include_once ( APPPATH."libraries/excel_reader2.php");
		$data = new Spreadsheet_Excel_Reader($_FILES['importAbsen']['tmp_name']);
		
		$fileNm = $_FILES['importAbsen']['name'];
		if($fileNm=='')
		{
			echo 'belum upload data ';
			exit;
		}
			$dateNow    = date('Ymd-Hi');
			$importCode = 'COLL-'.$dateNow;
			$today  = date('Y-m-d');
		    $dataImport = $data->rowcount($sheet_index=0);
		
			$dataHasil = array();
			$lastID = $this->Ekin_model->mst_last_id('ts_absensi_pegawai');
	
			$j = 0;
			for ($i=2; $i <= ($data->rowcount($sheet_index=0)); $i++)
			{ 
			
					$nip = $data->val($i, 1); //nip
					$tgl = $data->val($i, 3);
					$jam_kerja = $data->val($i, 4);
					$jam_masuk = $data->val($i, 5);
					$jam_pulang = $data->val($i, 6);
					$scan_masuk = $data->val($i, 7);
					$scan_pulang = $data->val($i, 8); //home phone
					$terlambat = $data->val($i, 9);//office phone
					
					$getIdPegawai = $this->Ekin_model->select_in('mst_pegawai', 'id_pegawai', "WHERE nip = '$nip'");
					$id_pegawai   = $getIdPegawai[0]->id_pegawai;
					
					$explode = explode("/", $tgl);
					$tanggal = $explode[0]; $bulan = $explode[1]; $tahun = $explode[2];
					$newDate  = $tahun.'-'.$bulan.'-'.$tanggal;
					
					$dataHasil[] = array(
								'id' => $lastID,
								'id_pegawai' => $id_pegawai,
								'tanggal' => $newDate,
								'jam_masuk' => $jam_masuk.':00',
								'jam_pulang' => $jam_pulang.':00',
								'scan_masuk' => $scan_masuk.':00',
								'scan_pulang' => $scan_pulang.':00',
								'terlambat' => $terlambat.':00',
							);	
			
				 $j++;
				 $lastID = $lastID+1;
			}
			
		
		
			for ($a=0; $a < count($dataHasil); $a++) 
			{ 
			  // print_array($dataHasil[$a]);
				$insert = $this->db->insert("ts_absensi_pegawai", $dataHasil[$a]);
			
    		}	
		  
			redirect('ekin/absensi/import_absensi/'.$id_pegawai);	
							
	}
	

	function getDataEdit()
	{
		$id = $this->input->post('id');
		
		$getDataEdit = $this->Ekin_model->select_in('ts_absensi_pegawai', '*', "WHERE id = '$id'");
		//print_array($getDataEdit);
		$scanMasuk = $getDataEdit[0]->scan_masuk;
		$scanKeluar = $getDataEdit[0]->scan_pulang;
		$keterangan = $getDataEdit[0]->keterangan;
		
		echo '
		<input type="hidden" name="id_absen" value="'.$id.'">
		Scan Masuk : <input type="text" name="scan_masuk" value="'.$scanMasuk.'" class="form-control" style="width:100px"> <br>
		Scan Pulang : <input type="text" name="scan_keluar" value="'.$scanKeluar.'" class="form-control" style="width:100px"> <br>
		Keterangan : <input type="text" name="keterangan" value="'.$keterangan.'" class="form-control">
		';
	}
	
	function edit_absensi($id_pegawai)
	{
		$scan_masuk 	 = $this->input->post('scan_masuk');
		$scan_keluar 	= $this->input->post('scan_keluar');
		$keterangan 	 = $this->input->post('keterangan');
		$id_absen	   = $this->input->post('id_absen');
		
		$dataAbsen = $this->Ekin_model->select_in('ts_absensi_pegawai', '*', "WHERE id = '$id_absen'");
		
		$tanggal = $dataAbsen[0]->tanggal;
		$jam_masuk = $dataAbsen[0]->jam_masuk;
		
		$scan_masuk = $scan_masuk;
	
	
		$to_time 		= strtotime($tanggal." ".$scan_masuk);
		$from_time 	  = strtotime($tanggal." ".$jam_masuk);
		
		
		$terlambat =  round(abs($to_time - $from_time) / 60,2);
		$data = array(					
				'scan_masuk' => $scan_masuk,
				'scan_pulang' => $scan_keluar,
				'keterangan' => $keterangan,
				'terlambat' => $terlambat
			);
		$this->db->where('id', $id_absen);
		$this->db->update("ts_absensi_pegawai", $data);
		
		redirect('ekin/absensi/import_absensi/'.$id_pegawai);	
						
	}
	
	function rool_back($id_pegawai)
	{
		
		  $tahun = $this->session->userdata('tahun');
		  $bulan = $this->session->userdata('bulan');
		  if($bulan=='')
		  {
			  // print_array($data_pegawai);
			  $tahun = date('Y');
			  $bulan = date('m')-1;
		  }
		  
		  $sql = "DELETE FROM ts_absensi_pegawai WHERE id_pegawai = '$id_pegawai' AND year(tanggal) = '$tahun' AND month(tanggal) = '$bulan'";
		  $this->db->query($sql);
		  
		  redirect('ekin/absensi/import_absensi/'.$id_pegawai);	
	}
	
	function pengurang($id_pegawai)
	{
		  $tahun = $this->session->userdata('tahun');
		  $bulan = $this->session->userdata('bulan');
		  if($bulan=='')
		  {
			  // print_array($data_pegawai);
			  $tahun = date('Y');
			  $bulan = date('m')-1;
		  }
		  
		$data['data_pengurangan']= $this->Ekin_model->select_in('mst_pengurangan', '*', "ORDER BY id ASC");
		$this->load->view('ekin/absensi/pengurang', $data);
		
	}
	function penambah($id_pegawai)
	{
		  $tahun = $this->session->userdata('tahun');
		  $bulan = $this->session->userdata('bulan');
		  if($bulan=='')
		  {
			  // print_array($data_pegawai);
			  $tahun = date('Y');
			  $bulan = date('m')-1;
		  }
		  
		$data['data_penambahan']= $this->Ekin_model->select_in('mst_penambahan', '*', "ORDER BY id ASC");
		$this->load->view('ekin/absensi/penambah', $data);
		
	}
	
	function update_pengurang($id_pegawai)
	{
		
		//print_array($this->input->post());
		
		$id_jenis    = $this->input->post('id_jenis');
		$jumlah_hari = $this->input->post('jumlah_hari');
		$keterangan 	= $this->input->post('keterangan');
		
		
		$tahun = $this->session->userdata('tahun');
		$bulan = $this->session->userdata('bulan');
		
		//print_array($this->session->userdata);
		
		if($bulan=='')
		{
		  // print_array($data_pegawai);
		  $tahun = date('Y');
		  $bulan = date('m')-1;
		}
		
		$periode = $bulan.'-'.$tahun;
		
		for($a=0; $a < count($id_jenis); $a++)
		{
			$cekRecord = $this->Ekin_model->cekRecord('ts_pengurangan', $id_jenis[$a], $id_pegawai, $periode);
			$ket  		= $keterangan[$a];	
			$hari       = $jumlah_hari[$a];
			
			
			
			if(empty($cekRecord))
			{
				//masih kosong
				
				$data = array(
						'id_pegawai' => $id_pegawai,
						'id_jns_absensi' => $id_jenis[$a],
						'jmlh_hari' => $jumlah_hari[$a],
						'keterangan' => $ket,
						'periode ' => $periode
					);	
					
				if($hari > 0)
				{
				  $this->db->insert("ts_pengurangan", $data);
				}
			
			}else{
				//udah ada
				$id_ts = $this->Ekin_model->getIDTs('ts_pengurangan', $id_jenis[$a], $id_pegawai, $periode);
				$data = array(					
						'jmlh_hari' => $jumlah_hari[$a],
						'keterangan' => $ket
					);	
					
				if($hari > 0)
				{
					$this->db->where("id", $id_ts);	
					$this->db->update("ts_pengurangan", $data);
				}else{
					$this->db->where("id", $id_ts);	
					$this->db->delete("ts_pengurangan");
				}
			}
			
			
		}
		
		// exit;
			redirect('ekin/absensi/pengurang/'.$id_pegawai.'/updated');	
		
	}
	function update_penambah($id_pegawai)
	{
		
		//print_array($this->input->post());
		
		$id_jenis    = $this->input->post('id_jenis');
		$jumlah_hari = $this->input->post('jumlah_hari');
		$keterangan 	= $this->input->post('keterangan');
		
		
		$tahun = $this->session->userdata('tahun');
		$bulan = $this->session->userdata('bulan');
		$table = 'ts_penambahan';
		//print_array($this->session->userdata);
		
		if($bulan=='')
		{
		  // print_array($data_pegawai);
		  $tahun = date('Y');
		  $bulan = date('m')-1;
		}
		
		$periode = $bulan.'-'.$tahun;
		
		for($a=0; $a < count($id_jenis); $a++)
		{
			$cekRecord = $this->Ekin_model->cekRecord($table, $id_jenis[$a], $id_pegawai, $periode);
			$ket  		= $keterangan[$a];	
			$hari       = $jumlah_hari[$a];
			
			
			
			if(empty($cekRecord))
			{
				//masih kosong
				
				$data = array(
						'id_pegawai' => $id_pegawai,
						'id_jns_absensi' => $id_jenis[$a],
						'jmlh_hari' => $jumlah_hari[$a],
						'keterangan' => $ket,
						'periode ' => $periode
					);	
					
				if($hari > 0)
				{
				  $this->db->insert($table, $data);
				}
			
			}else{
				//udah ada
				$id_ts = $this->Ekin_model->getIDTs($table, $id_jenis[$a], $id_pegawai, $periode);
				$data = array(					
						'jmlh_hari' => $jumlah_hari[$a],
						'keterangan' => $ket
					);	
					
				if($hari > 0)
				{
					$this->db->where("id", $id_ts);	
					$this->db->update($table, $data);
				}else{
					$this->db->where("id", $id_ts);	
					$this->db->delete($table);
				}
			}
			
			
		}
		
		// exit;
			redirect('ekin/absensi/penambah/'.$id_pegawai.'/updated');	
		
	}
	
	
	
	function uploadAbsensi()
	{
		$this->load->view('ekin/absensi/upload_log_absen');
	}
	
	
}
?>