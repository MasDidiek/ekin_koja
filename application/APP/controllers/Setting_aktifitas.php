<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Setting_aktifitas extends CI_Controller {
public function __construct()
	{
		parent :: __construct();
		$this->load->model('Ekin_model');
		$this->Ekin_model->cekSessionLogin();
    }
	function index()
	{
      	    $id_pegawai = $this->session->userdata('id_user');
    		$data['list_kegiatan']  = $this->Ekin_model->select_in('mst_kegiatan', '*', "ORDER BY id DESC");
    		$data['data_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);
    		$data['list_kegiatan_pegawai'] = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
    		$this->load->view('profile/my_list_aktifitas', $data);
   }
   
   function list_aktifitas()
	{
      	    $id_pegawai = $this->session->userdata('id_user');
			$data['list_kegiatan']  = $this->Ekin_model->select_in('mst_kegiatan', '*', "ORDER BY id DESC LIMIT 10 OFFSET 0");
    		$this->load->view('setting/aktifitas', $data);
   }
   
   
   
   function add_aktifitas()
   {
	   
	   $this->load->view('setting/add_aktifitas');
   }
   
   function insert_kegiatan()
	{
		$data = array(
			'id' => $this->Ekin_model->mst_last_id('mst_kegiatan'),
			'id_jabatan' => 1,
			'nama_kegiatan' => $this->input->post('nama'),
			'satuan' => $this->input->post('satuan'),
			'waktu'=> $this->input->post('waktu'),
		);
		$this->db->insert('mst_kegiatan', $data);
		
		redirect('setting_aktifitas/list_aktifitas');
			
	}
	
	
	function edit_aktifitas($id)
   {
	   $data['data_edit']  = $this->Ekin_model->select_in('mst_kegiatan', '*', "WHERE id = $id");
	   
	   $this->load->view('ekin/setting/edit_aktifitas', $data);
   }
   
    function update_kegiatan($id)
	{
		$data = array(
			
			'nama_kegiatan' => $this->input->post('nama'),
			'satuan' => $this->input->post('satuan'),
			'waktu'=> $this->input->post('waktu'),
		);
		
		$this->db->where('id', $id);
		$this->db->update('mst_kegiatan', $data);
		
		redirect('setting_aktifitas/index');
			
	}
   
	
	
	function getKegPegawai()
   {
	   $data = $this->Ekin_model->select_in('aktifitas_pegawai2', '*', "WHERE id_pegawai <>'' AND id_aktifitas <> '' ORDER BY id ASC LIMIT 1000 OFFSET 9000");
	
	
		for($a=0; $a < count($data); $a++)
		{
			$id_peg = $data[$a]->id_pegawai;
			$id_akt = $data[$a]->id_aktifitas;
			
			$cek = $this->Ekin_model->cekKegPeg($id_peg, $id_akt);
			
			if($cek==false)
			{
					$data2= array(
					  'id_pegawai' => $id_peg,
					  'id_aktifitas' => $id_akt
					);


//print_array($data2);
				$this->db->insert('aktifitas_pegawai', $data2);

			}
			
			echo '<br> Insert : '.$id_peg;
			
		}
		
	
   }
   
   	
	function getKinerja()
   {
	   $data = $this->Ekin_model->select_in('ts_kinerja2', '*', " WHERE tgl > '2019-02-28' AND tgl < '2019-04-01' ORDER BY id ASC LIMIT 10000 OFFSET 20000");
	
	
	//print_array($data);
	//exit;
		for($a=0; $a < count($data); $a++)
		{
			$id_peg 	= $data[$a]->id_pegawai;
			$tgl 		= $data[$a]->tgl;
			$jns_kegiatan 	= $data[$a]->jns_kegiatan;
			$jam_mulai 		= $data[$a]->jam_mulai;
			$jam_selesai 	= $data[$a]->jam_selesai;
			$volume 		= $data[$a]->volume;
			$ket 	= $data[$a]->ket;
			$status 		= $data[$a]->status;
			$date_in 		= $data[$a]->date_in;
			$tgl_validasi 	= $data[$a]->tgl_validasi;
			$id_validator 		= $data[$a]->id_validator;
			$id_kegiatan 	= $data[$a]->id_kegiatan;
	
				$data_insert = array(
					'id_pegawai' => $id_peg,
					'tgl' => $tgl,
					'jns_kegiatan' => $jns_kegiatan,
					'id_kegiatan' => $id_kegiatan,
					'jam_mulai' => $jam_mulai,
					'jam_selesai' => $jam_selesai,
					'volume' => $volume,
					'ket' => $ket,
					'status' => $status,
					'date_in' => $date_in
			);
			
			$this->db->insert('ts_kinerja', $data_insert);

			echo '<br> Insert : '.$id_peg;
			
		}
		
	
   }
   
   
   
	
	
}?>
