<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
class Shift extends CI_Controller {
public function __construct()
	{
		parent :: __construct();	
		$this->load->model('Ekin_model');
		$this->load->model('master_model');
		$this->load->model('Absensi_model');
		$this->load->model('Shift_model');
		//$this->db = $this->load->database('ekin', true);
		$this->Ekin_model->cekSessionLogin();
    }
	
	function index()
	{		
		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup    = $this->session->userdata('usergroup');
		$tahun        = $this->session->userdata('periode_tahun');
	
		$data['data_pegawai'] = $this->Ekin_model->getListPetugas24();
		$data['shift_kerja']  = $this->Ekin_model->select_in("mst_shift_kerja", "*", "ORDER BY shift ASC");
		
		$data['menu']           = $this->master_model->getMenu($usergroup);
		
	
		$this->load->view('shift/main', $data);
		
	}
	
	function add_petugas()
	{
		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup    = $this->session->userdata('usergroup');
		$data['data_pegawai'] = $this->Ekin_model->getDataPegawai(400);
		$data['menu']           = $this->master_model->getMenu($usergroup);
		
	
		$this->load->view('shift/add_petugas', $data);
	}
	
	function add_pegawai_shift()
	{
		
		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup    = $this->session->userdata('usergroup');
		$data['data_pegawai'] = $this->Ekin_model->getDataPegawai(400);
		$data['menu']           = $this->master_model->getMenu($usergroup);
		$data['shift_kerja']	  = $this->Ekin_model->select_in('mst_shift_kerja', '*', "ORDER BY shift ASC");	
	
		$this->load->view('shift/add_pegawai_shift', $data);
	}
	
	
	
	function ajaxSearchPegawai()
	{
		echo '
		<script>
				
				$(".pilih").click(function(){
					var dataPegawai = $(this).attr("id");
					var pecah = dataPegawai.split("/");

					var nama_pegawai = pecah[0];
					var id_pegawai   = pecah[1];
					
					
					$("#nama_pegawai").val(nama_pegawai);
					$("#id_pegawai").val(id_pegawai);
					
					$(".list_pegawai").hide();
					
				});
				
		</script>
		';
		$keyword = $this->input->post('keyword');
		$new_key = strtolower($keyword);
		if($keyword <> '')
		{
			$sql = "SELECT nama, id_pegawai FROM mst_pegawai WHERE lower(nama) like '%$new_key%' AND shift = 1 ORDER BY nama ASC limit 10";
			$qry = $this->db->query($sql);
			$pegawai = $qry->result();
			
		
			for($a=0; $a < count($pegawai); $a++)
			{
				$nama = $pegawai[$a]->nama;
				$id_pegawai = $pegawai[$a]->id_pegawai;

				
				
				echo '<a class="pilih" id="'.$nama.'/'.$id_pegawai.'">'.$nama.'</a>';
			}
			
			
		}
		
	}
	
	
	function save_process_shift($jns, $id_puskes)
	{
		
		#$jns = ugd/rb
		
		$id_pegawai 	= $this->input->post('id_pegawai');
		$tgl_date 			= $this->input->post('tgl');#array
		$jadwal_shift 		= $this->input->post('jadwal_shift'); #array
		
		
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		if($bulan=='')
		{
			$tahun = date('Y');
			$bulan = date('m');
		}
		
		$strlen = strlen($bulan);
		if($strlen <2)
		{
			$bulan = '0'.$bulan;
		}
		
		
		
		for($a=0; $a < count($tgl_date); $a++)
		{
			
			$d   = $tgl_date[$a];
			$jdw = $jadwal_shift[$a];
			
			
			$xplod = explode("_", $jdw);
			$shift = $xplod[0];
			$shift_name = $xplod[1];
			
			$tgl  = $tahun.'-'.$bulan.'-'.$d;
			$deleteData = $this->Shift_model->deleteData($tgl, $id_pegawai);
			
			$insertData = $this->Shift_model->insertData($tgl, $id_pegawai, $jns, $shift, $shift_name);
			

		}
		
		
		#update data mstpegawai 
		
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->set('bagian', $jns);
		$this->db->update('mst_pegawai');
		
		redirect('shift/shift_pegawai');
		
		
	
	}
	
	
	function simpan_petugas24jam()
	{
		
		$petugas = $this->input->post('check');
		
		for($a=0; $a < count($petugas); $a++)
		{
			$id_pegawai = $petugas[$a];
			
			$this->db->where('id_pegawai', $id_pegawai);
			$this->db->set('shift', 1);
			$this->db->update('mst_pegawai');
		}
		
		redirect('shift/index');
	}
	
	function remove($id_pegawai)
	{
		
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->set('shift', 0);
		$this->db->update('mst_pegawai');
		
		
		redirect('shift/index');
	}
	
	
	function setting_shift_kerja($id_pegawai_shift)
	{
		
		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup    = $this->session->userdata('usergroup');
		$data['detail_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai_shift);
		$data['menu']           = $this->master_model->getMenu($usergroup);
		$data['shift_kerja']  = $this->Ekin_model->select_in("mst_shift_kerja", "*", "ORDER BY shift ASC");
		
	
		$this->load->view('shift/setting_shift_kerja', $data);
	}
	
	
	function add_setting_shift($id_pegawai_shift)
	{
		
		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup    = $this->session->userdata('usergroup');
		$data['detail_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai_shift);
		$data['menu']           = $this->master_model->getMenu($usergroup);
		$data['shift_kerja']  = $this->Ekin_model->select_in("mst_shift_kerja", "*", "ORDER BY shift ASC");
		
	
		$this->load->view('shift/add_setting_shift', $data);
	}
	
	function create_session_date($id_pegawai_shift){
		
		 $datapost =  $this->input->post();
		 $this->session->set_userdata($datapost);
		 
		 redirect('shift/setting_shift_kerja/'.$id_pegawai_shift);	
	}
	
	function insert_jadwal_shit()
	{
		$id_pegawai   = $this->input->post('id_pegawai');
		$shift   = $this->input->post('jadwal');
		$tanggal  = $this->input->post('tgl');
		$bulan    = $this->input->post('bulan');
		$tahun    = $this->input->post('tahun');
		
		$bulan_tahun = $bulan.'-'.$tahun;
		
		
		$cekShift = $this->master_model->cekShiftKerja($id_pegawai, $bulan_tahun, $tanggal);
		
		if(count($cekShift)==0)
		{
			$this->Ekin_model->insert_jadwal_shift($tanggal, $id_pegawai, $shift, $bulan_tahun);
		}else{
			$id_shift = $cekShift[0]->id;
			$this->Ekin_model-> update_jadwal_shift($id_shift, $shift);
		}
		
		
		redirect('shift/setting_shift_kerja/'.$id_pegawai);
		
	}
	
	
	function shift_kerja()
	{
		
		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup    = $this->session->userdata('usergroup');
		$data['detail_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai_shift);
		$data['menu']           = $this->master_model->getMenu($usergroup);
		
	
		$this->load->view('shift/setting_shift_kerja', $data);
	}
	
	
	function lihat_absensi_pegawai($id_pegawai)
	{
		$id_user   = $this->session->userdata('id_user');
	    $usergroup = $this->session->userdata('usergroup');
		$data['menu']         = $this->master_model->getMenu($usergroup);
		$data['detail_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);
		
		$this->load->view('shift/absensi_shift', $data);
		
	}
	
	
	function shift_pegawai($jns=1)
	{
		$id_user   = $this->session->userdata('id_user');
	    $usergroup = $this->session->userdata('usergroup');
		
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		
		if($bulan=='')
		{
			$tahun = date('Y');
			$bulan = date('m');
		}
		
		$strlen = strlen($bulan);
		if($strlen <2)
		{
			$bulan = '0'.$bulan;
		}
		
		$tgl = $tahun.'-'.$bulan;
		$data['menu']         = $this->master_model->getMenu($usergroup);
		$data['data_shift']   = $this->Shift_model->getDataShift($tgl, $jns);
		
		$this->load->view('shift/shift_pegawai', $data);
	}
	
	
	
	
	
	
	
	
	
	
	function lihat_aktifitas_harian()
	{
			
		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$tahun = $this->session->userdata('periode_tahun');
		$bulan = $this->session->userdata('periode_bulan');
		
		 if($bulan=='')
		  {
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
		redirect('kinerja/index');
	}
	
	function create_session_search()
	{
		$this->session->set_userdata($this->input->post());
		redirect('kinerja/lihat_aktifitas_harian');
	}
	
	function input_aktifitas_utama()
	{
		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		
		$data['menu']           = $this->master_model->getMenu($usergroup);
		
		$data['aktifitas_pegawai'] = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
		$data['list_kinerja']  = $this->Ekin_model->select_in("ts_kinerja", "*", "WHERE id_pegawai  = $id_pegawai ORDER BY tgl ASC");
		
		$this->load->view('kinerja/input_aktifitas_utama', $data);
		
	}
	
	function input_aktifitas_tambahan()
	{
		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		
		$data['menu']           = $this->master_model->getMenu($usergroup);
		
		
		$data['kegiatan'] = $this->Ekin_model->select_in("mst_kegiatan", "*, id AS id_aktifitas", "");
		//$data['aktifitas_pegawai'] = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
		$data['list_kinerja']  = $this->Ekin_model->select_in("ts_kinerja", "*", "WHERE id_pegawai  = $id_pegawai ORDER BY tgl ASC");
		
		$this->load->view('kinerja/input_aktifitas_tambahan', $data);
		
	}
		
	
	function edit_kinerja($id_aktifitas)
	{
		$id_pegawai   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		
		$data['menu']           = $this->master_model->getMenu($usergroup);
		$data['aktifitas_pegawai'] = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
	    $data['ts_kinerja'] = $this->Ekin_model->select_in("ts_kinerja", "*", "WHERE id = $id_aktifitas");
		$data['kegiatan'] = $this->Ekin_model->select_in("mst_kegiatan", "*, id AS id_aktifitas", "");
		
	    $this->load->view('kinerja/edit_kinerja', $data);
	}
	
	function edit_process_kinerja($id_aktifitas)
	{
	        $id_user = $this->session->userdata('id_user');	
			$nama_aktifitas = $this->input->post('nama_aktifitas');
	
			$xpl = explode(" - ",$nama_aktifitas);
			$namaKeg = $xpl[0];
			$waktu   = $xpl[1];
			$waktu   = str_replace("menit", "", $waktu);
			$namaKegiatan = trim($namaKeg);
			$time = trim($waktu);
			
			$id_kegiatan =  $this->Ekin_model->getIDKegiatan($namaKegiatan, $time);
			$tanggal = $this->input->post('tanggal');
			$tgl = date('Y-m-d', strtotime($tanggal));
			$jns_kegiatan = $this->input->post('jns_kegiatan');
			
			$jam_mulai = $this->input->post('jam_mulai');
			$jam_selesai = $this->input->post('jam_selesai');
			$volume = $this->input->post('volume');
			$ket = $this->input->post('ket');
			
			
			$data = array(
					
					'tgl' => $tgl,
					'jns_kegiatan' => $jns_kegiatan,
					'id_kegiatan' => $id_kegiatan,
					'jam_mulai' => $jam_mulai.':00',
					'jam_selesai' => $jam_selesai.':00',
					'volume' => $volume,
					'ket' => $ket
			);
			
			$this->db->where('id', $id_aktifitas);
			$this->db->update('ts_kinerja', $data);
			 redirect('kinerja/index');
	}
	
	
		
	function search_kegiatan()
	{
		 $id_pegawai   = $this->session->userdata('id_user');
		
		 $list_kegiatan_pegawai = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
		
		  $id_akt = "";
		  for ($a=0; $a < count($list_kegiatan_pegawai) ; $a++) {
				
				$id_aktifitas = $list_kegiatan_pegawai[$a]->id_aktifitas;
			    $id_akt .=  "'$id_aktifitas', ";
			   
		  }
		  
		$newId = substr(trim($id_akt), 0, -1);
		  
			
		$keyword = $this->input->post('keyword');
		$data['list_kegiatan'] = $this->Ekin_model->select_in('mst_kegiatan', '*',  "where nama_kegiatan like '%$keyword%' AND id IN ($newId )");
		
		$this->load->view('kinerja/view_ajax_search', $data);
	}
	
	
		
	function search_kegiatan_all()
	{
		 $id_pegawai   = $this->session->userdata('id_user');
		
		 $list_kegiatan_pegawai = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
		
		  $id_akt = "";
		  for ($a=0; $a < count($list_kegiatan_pegawai) ; $a++) {
				
				$id_aktifitas = $list_kegiatan_pegawai[$a]->id_aktifitas;
			    $id_akt .=  "'$id_aktifitas', ";
			   
		  }
		  
		$newId = substr(trim($id_akt), 0, -1);
		  
			
		$keyword = $this->input->post('keyword');
		$data['list_kegiatan'] = $this->Ekin_model->select_in('mst_kegiatan', '*',  "where nama_kegiatan like '%$keyword%'");
		
		$this->load->view('kinerja/view_ajax_search', $data);
	}
	
	
	function insert_kinerja()
	{
	
	        $id_user = $this->session->userdata('id_user');	
			$nama_aktifitas = $this->input->post('nama_aktifitas');
	
			$xpl = explode(" - ",$nama_aktifitas);
			$namaKeg = $xpl[0];
			$waktu   = $xpl[1];
			$waktu   = str_replace("menit", "", $waktu);
			$namaKegiatan = trim($namaKeg);
			$time = trim($waktu);
			
			$id_kegiatan =  $this->Ekin_model->getIDKegiatan($namaKegiatan, $time);
			
			
			$tanggal = $this->input->post('tanggal');
			
			$tgl = date('Y-m-d', strtotime($tanggal));
			$jns_kegiatan = $this->input->post('jns_kegiatan');
			
			$jam_mulai = $this->input->post('jam_mulai');
			$jam_selesai = $this->input->post('jam_selesai');
			$volume = $this->input->post('volume');
			$ket = $this->input->post('ket');
			
			
			$data = array(
					'id_pegawai' => $id_user,
					'tgl' => $tgl,
					'jns_kegiatan' => $jns_kegiatan,
					'id_kegiatan' => $id_kegiatan,
					'jam_mulai' => $jam_mulai.':00',
					'jam_selesai' => $jam_selesai.':00',
					'volume' => $volume,
					'ket' => $ket,
					'status' => 0,
					'date_in' => date('Y-m-d H:i:s')
			);
		
			$this->db->insert('ts_kinerja', $data);
		    redirect('kinerja/index');
			
		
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
		if($newdate > $today )
		{
			echo '<div class="alert alert-danger"> Maaf, Input Akifitas untuk tanggal <strong>'.$tgl.'</strong> belum dibuka.</div><br><br>';
		}else{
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
	    if($tgl=='')
		{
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
		 for($a=0; $a < count($list_kegiatan); $a++)
		 {
			  $namaKegiatan = trim($list_kegiatan[$a]->nama_kegiatan);
			  
			  $listKeg .= '"'.$namaKegiatan.'",';
			 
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
	
	
	    echo 'sukses';
		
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
		
		if($jam_selesai < $jam_mulai)
		{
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
		$diff      = round(abs($to_time - $from_time) / 60,2);
		
		$vol = ceil($diff/$waktu_efektif);
		
		echo $vol;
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
		
		echo $waktu.'-*-'.$nama_kegiatan.'('.$waktu .')';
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
?>