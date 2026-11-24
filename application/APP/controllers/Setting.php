<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Setting  extends CI_Controller {
public function __construct()
	{
		parent :: __construct();
		$this->load->model('Ekin_model');
		//$this->db = $this->load->database('ekin', true);
		$this->Ekin_model->cekSessionLogin();
  }
	function index()
	{
      $id_user = $this->session->userdata('id_user');
      print_array($this->session->userdata);
      exit;
      $data['list_kegiatan'] = $this->Ekin_model->select_in("mst_kegiatan", "*", "ORDER BY nama_kegiatan ASC");
      $data['aktifitas_pegawai'] = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
    	$this->load->view('ekin/masterdata/data_pegawai_bawahan', $data);
	}
	
	function insert_aktifitas_baru()
	{
		$this->load->view('masterdata/data_pegawai_bawahan');
	}
	
	
	
	
  	function setting_aktifitas_bawahan()
  	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$dataUser = $this->Ekin_model->select_in("mst_pegawai", "rumpun", "WHERE id_pegawai = $id_user");
		$rumpun   = $dataUser[0]->rumpun;
		$table = "mst_pegawai a LEFT JOIN mst_jabatan b ON a.jabatan = b.id LEFT JOIN mst_puskesmas c ON a.id_puskesmas = c.id_puskesmas";
		$select = "a.id_pegawai, a.photo, a.nama, a.nip, a.rumpun, a.tgl_masuk, b.nama as jabatan, c.nama as puskesmas";
		if($usergroup==1)
		{
			$data['data_pegawai'] = $this->Ekin_model->select_in($table, $select, "ORDER BY a.nama ASC LIMIT 180");
		}else{
			$data['data_pegawai'] = $this->Ekin_model->select_in($table, $select, "WHERE id_validator = $id_user AND id_pegawai  <> $id_user ORDER BY a.nama ASC");
		}
      	$this->load->view('ekin/setting/setting_aktifitas_bawahan', $data);
  	}
		public function edit_profile_pegawai($id_pegawai)
		{
					$query = $this->db->get_where('mst_pegawai', array('id_pegawai' => $id_pegawai), 1, 0);
				    $data['data_edit'] = $query->result();
					$data['mst_pendidikan'] = $this->Ekin_model->select_in('mst_pendidikan', '*', 'order by id ASC');
					$data['mst_puskesmas']  = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
					$data['mst_jabatan'] 	= $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
					$this->load->view('ekin/setting/edit_data_pegawai', $data);
		}
		public function insert_new_jabatan()
		{
			$data = array(
				'id' => $this->Ekin_model->mst_last_id('mst_jabatan'),
				'nama' => $this->input->post('nama'),
			);
			 $this->db->insert('mst_jabatan', $data);
		   $mst_jabatan	= $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id DESC');
				for ($a=0; $a < count($mst_jabatan) ; $a++) {
					$id_jab = $mst_jabatan[$a]->id;
					echo ' <option value="'.$id_jab.'">'.$mst_jabatan[$a]->nama.'</option>';
				}
		}
	function add_bawahan()
	{
		$id_pegawai   = $this->session->userdata('id_user');
		$tbl = "mst_pegawai a LEFT JOIN mst_puskesmas b ON a.id_puskesmas = b.id_puskesmas";
		$select = 'id_pegawai, a.nama, nip, tgl_masuk, b. nama AS puskesmas ';
		$option = "WHERE id_validator <> $id_pegawai AND id_validator = 0  order by nama  ASC";
		$data['datalist'] = $this->Ekin_model->select_in($tbl, $select, $option);
		$data['detailPegawai'] = $this->Ekin_model->select_in("mst_pegawai", "*", "WHERE id_pegawai= $id_pegawai");
		
		$this->load->view('ekin/setting/add_bawahan', $data);
	}
	function save_bawahan()
	{
		$id_validator   = $this->session->userdata('id_user');
		$pegawai = $this->input->post('id_bawahan');
		  for($a=0; $a < count($pegawai); $a++)
		  {
				$id_pegawai      = $pegawai[$a];
				$this->db->where('id_pegawai', $id_pegawai);
				$this->db->set('id_validator',$id_validator);
				$this->db->update('mst_pegawai');
		  }
		redirect('ekin/Setting/setting_aktifitas_bawahan');
	}
	function check_validasi_bawahan()
	{
		$id_validator   = $this->session->userdata('id_user');
		$data['datalist'] = $this->Ekin_model->select_in("mst_pegawai", "*", "WHERE id_validator = $id_validator AND id_pegawai  <> $id_validator ORDER BY nama ASC");
		$this->load->view('ekin/setting/check_validasi_bawahan', $data);
	}
	
	function validasi_by_month()
	{
		$bln = $this->input->post('bulan');
		$this->session->set_userdata('bln',$bln);
		
		$bulan = date('Y-m', strtotime($bln));
		$this->session->set_userdata('bln_db',$bulan);
		
		 redirect('ekin/Setting/check_validasi_bawahan');
		
	}
	
	function list_aktifitas($id_pegawai)
	{
		
		
		//print_array($this->session->userdata);
		
		$bln_db = $this->session->userdata('bln_db'); //session search month and year
		
		
		if($bln_db=='')
		{
			$periode_bulan = date('m');
			$periode_tahun = date('Y');
		}else{
			$explode = explode("-", $bln_db);
			
			$periode_bulan = $explode[1];
			$periode_tahun = $explode[0];
		}
		
		$data['datalist'] = $this->Ekin_model->select_in("ts_kinerja", "*", "WHERE id_pegawai = $id_pegawai AND month(tgl) = '$periode_bulan' AND year(tgl) = '$periode_tahun' ORDER BY tgl ASC");
		$this->load->view('ekin/setting/list_aktifitas', $data);
	}
	function insert_aktifitas_rutin_pegawai()
	{
		//print_array($this->input->post());
		$aktifitas = $this->input->post('id_aktifitas');
		$id_pegawai = $this->input->post('id_pegawai');
		$table = 'aktifitas_pegawai';
		for($a=0; $a < count($aktifitas); $a++)
		{
			$id_aktifitas =  $aktifitas[$a];
			$cekKegiatan = $this->cekKegiatan($id_aktifitas, $id_pegawai);
			if($cekKegiatan==false)
			{
				$data = array(
					'id_pegawai' => $id_pegawai,
					'id_aktifitas' =>  $aktifitas[$a],
				);
				$this->db->insert($table, $data);
			}
		}
		  redirect('ekin/Setting/setting_aktifitas_bawahan');
	}
	function cekKegiatan($id_aktifitas, $id_pegawai)
	{
		$sql ="SELECT id FROM aktifitas_pegawai WHERE id_pegawai = $id_pegawai AND id_aktifitas = $id_aktifitas";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		if(!empty($row))
		{
			return true;
		}else{
			return false;
		}
	}
	function list_kegiatan($id_pegawai)
	{
		$datalist = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
		print_array($datalist);
	}
	function remove_bawahan($id_pegawai)
	{
			$this->db->where('id_pegawai', $id_pegawai);
			$this->db->set('id_validator',0);
			$this->db->update('mst_pegawai');
			redirect('ekin/Setting/setting_aktifitas_bawahan');
	}
	public function search_data()
	{
	 	$tgl    = $this->input->post('tgl');
		$status = $this->input->post('status');
	
		$newdate = format_db($tgl);
		$dataGet = $this->Ekin_model->searchAktifitas($newdate, $status);
		
		$data['datalist'] = $dataGet;
		$this->load->view('ekin/setting/check_validasi_bawahan', $data);
	
	}
	public function info_aktifitas()
	{
  		$id_aktifitas = $this->input->post('id_aktifitas');
		$detail = $this->Ekin_model->getDetDetailAktifitas($id_aktifitas);
		$id_pegawai     = $detail[0]->id_pegawai;
		$id             = $detail[0]->id;
		$nama    = $detail[0]->nama;
		$nip      = $detail[0]->nip;
		$tgl    = $detail[0]->tgl;
		$jns_kegiatan      = $detail[0]->jns_kegiatan;
		$id_kegiatan    = $detail[0]->id_kegiatan;
		$jam_mulai     = $detail[0]->jam_mulai;
		$jam_selesai    = $detail[0]->jam_selesai;
		$volume    = $detail[0]->volume;
		$ket    = $detail[0]->ket;
		$status    = $detail[0]->status;
		$date_in    = $detail[0]->date_in;
		$namaKegiatan = $detail[0]->nama_kegiatan;
		$waktuKegiatan = $detail[0]->waktu;
	  echo '<h4>	'.$nama .'  ('.$nip .' )</h4>
				 <br>
				<b style="color:#0099ff">'.format_hari($tgl).',  '.format_semi($tgl).'</b>
				<br><br>
				<p>'.$namaKegiatan.' ('.	$waktuKegiatan.' menit)<br>'.	$jam_mulai .' - '.$jam_selesai.'</p>
				<br> <b>Keterangan : <br> </b>';
				echo $ket.'
				<br> <br>
				<b>Hasil Validasi : <br> </b>
				<input type="radio" name="hasil" value="1" checked> <span style="color:#00b300">Setujui </span>&nbsp; &nbsp; &nbsp; &nbsp;
				<input type="radio" name="hasil" value="2"> <span style="color:#e60000">Tolak</span>
				<input type="hidden" name="id" value="'.$id_aktifitas.'">';
		//print_array($detail);
	}
	public function validasi_aktifitas()
	{
		// code...
		   $id_aktifitas = $this->input->post('id');
			 $hasil   = $this->input->post('hasil');
			 $catatan = $this->input->post('catatan');
			 $id_validator   = $this->session->userdata('id_user');
			 $now = date('Y-m-d H:i:s');
			 $data = array(
				 'status' => $hasil,
				 'tgl_validasi' => $now,
				 'id_validator' => $id_validator,
				 'note_validasi '=> $catatan
			 );
			 $this->db->where('id', $id_aktifitas);
			 $this->db->update('ts_kinerja', $data);
			 redirect('ekin/Setting/check_validasi_bawahan');
	}
	
	
}
