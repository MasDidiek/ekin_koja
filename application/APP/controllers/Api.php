<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
class Api extends CI_Controller {
public function __construct()
	{
		parent :: __construct();	
		$this->load->model('Ekin_model');
		$this->load->model('master_model');
		
		//$this->Ekin_model->cekSessionLogin();
    }
	
	function index()
	{	
	    
		$dataPegawai  = $this->master_model->getListPegawaiNonPNS(0);	
		  $dataGet = array(
			'data'=>$dataPegawai
		 );

	
	   echo json_encode($dataGet);

		
	}
	
	function getDataPegawai(){
	    $dataPegawai  = $this->master_model->getListPegawaiNonPNS(0);	
		  $dataGet = array(
			'data'=>$dataPegawai
		 );
	   echo json_encode($dataGet);

	}
	
	function add_new()
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		$data['menu']             = $this->master_model->getMenu($usergroup);
		$this->load->view('pegawai/add_pegawai', $data);
	}
	
	function print_data_pegawai()
	{
		  
	    $id_user   = $this->session->userdata('id_user');
	    $usergroup = $this->session->userdata('usergroup');
	
		$status       = $this->session->userdata('status_pegawai');
		$id_puskesmas = $this->session->userdata('id_puskesmas');
		$jabatan      = $this->session->userdata('jabatan');
		
		
		
		$data['menu'] = $this->master_model->getMenu($usergroup);
		$data['data_pegawai'] = $this->Ekin_model->getDataPegawai(400, 2, $id_puskesmas, $jabatan);
		//$data['datapegawai']= $this->Ekin_model->select_in('mst_pegawai', 'nama', "ORDER BY nama ASC");
		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		
		
		$this->load->view('pegawai/print_data_pegawai', $data);
	}
	
	
	function change_status($status, $id_pegawai)
	{
		
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->set('status_kerja', $status);
		$this->db->update('mst_pegawai');
		
		redirect('pegawai/index');
	}
	
	
	function edit($id_pegawai)
	{
		
		  
	    $id_user   = $this->session->userdata('id_user');
	    $usergroup = $this->session->userdata('usergroup');
		
		$data['menu'] = $this->master_model->getMenu($usergroup);
		
		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		$data['data_edit']    	 = $this->Ekin_model->getEditPegawai($id_pegawai);
		$data['listValidator']   = $this->master_model->getListValidator();
		
		$this->load->view('pegawai/edit_data_pegawai', $data);
	}
	
	
	function getDataPegawaiApi(){
	
	    $sql = "SELECT nama, nip, no_ktp, npwp, no_rekening FROM mst_pegawai WHERE status_pegawai = 2 AND status_kerja != 2";
		$query = $this->db->query($sql);
		$row = $query->result();
		
	         $data = array(
	                'data'=>$row,
	                'status'=>'200'
	        );
	    
	   
	   echo  json_encode($data);
		
	}
	
	function insert_pegawai()
	{
		$name = $this->input->post('name');
		$tmt = $this->input->post('tmt');
		$jabatan = $this->input->post('jabatan');
		$pendidikan = $this->input->post('pendidikan');
		$id_puskesmas = $this->input->post('id_puskesmas');
		$status_pegawai = $this->input->post('status_pegawai');
		$nrk = $this->input->post('nrk');
		$nip = $this->input->post('nip');
		$status_pernikahan = $this->input->post('status_pernikahan');
		$kota_lahir = $this->input->post('kota_lahir');
		$tgl_lahir = $this->input->post('tgl_lahir');
		$alamat = $this->input->post('alamat');
		$tgl_masuk = format_db($tmt);
		$today = date('Y-m-d');
		$masaKerja = hitungMasaKerja($tgl_masuk, $today);
		$tahun = $masaKerja['tahun'];
		$bulan = $masaKerja['bulan'];
		$hari  = $masaKerja['hari'];
		//$cekMasaKerja = cekMasaKerja($tahun, $bulan, $hari);
		//$id_masa_kerja = $this->Ekin_model->masaKerja($tahun, $bulan, $hari);
		$id_masa_kerja = 11;
		$table = 'mst_pegawai';
		$id = $this->Ekin_model->mst_last_id_2($table, 'id_pegawai');
		$data = array(
			'id_pegawai' => $id,
			'nama' =>  $name,
			'nip' => $nip,
			'nrk' => $nrk,
			'jabatan' => $jabatan,
			'tgl_masuk' => $tgl_masuk,
			'status_pegawai' => $status_pegawai,
			'pendidikan' => $pendidikan,
			'masa_kerja' => $id_masa_kerja,
			'masa_kerja_detail' => $tahun.'-'.$bulan.'-'.$hari,
		    'rumpun' =>  $this->input->post('rumpun'),
			'no_ktp' =>  $this->input->post('ktp'),
			'npwp' =>  $this->input->post('npwp'),
			'no_hp' =>  $this->input->post('hp'),
			'kota_lahir' =>  $kota_lahir,
			'tgl_lahir' =>  format_db($tgl_lahir),
			'alamat' =>  $alamat,
			'status_pernikahan' =>  $status_pernikahan,
			'jns_kel' => $this->input->post('jns_kel'),
			'id_puskesmas' =>  $this->input->post('id_puskesmas'),
			'password' => md5(123456),
			'usergroup' => 0,
		);
		//print_array($data);
		//exit;
        $this->db->insert($table,$data);
        redirect('pegawai/index');
	}
	
	
	function update_data_pegawai($id_pegawai)
	{

		$name 				= $this->input->post('name');
		$tmt 				= $this->input->post('tmt');
		$status_pegawai 	= $this->input->post('status_pegawai');
		$status_pernikahan  = $this->input->post('status_pernikahan');
		$tgl_lahir 			= $this->input->post('tgl_lahir');
		$tgl_masuk 			= format_db($tmt);
		
		$data = array(
			'nama' =>  $name,
			'nip' => $this->input->post('nip'),
			'nrk' =>  $this->input->post('nrk'),
			'jabatan' => $this->input->post('jabatan'),
			'tgl_masuk' => $tgl_masuk,
			'pendidikan' => $this->input->post('pendidikan'),
			'no_ktp' =>  $this->input->post('ktp'),
			'npwp' =>  $this->input->post('npwp'),
			'no_rekening' =>  $this->input->post('no_rek'),
			'no_hp' =>  $this->input->post('hp'),
			'kota_lahir' =>  $this->input->post('kota_lahir'),
			'tgl_lahir' =>  format_db($tgl_lahir),
			'alamat' => $this->input->post('alamat'),
			'status_pernikahan' =>  $status_pernikahan,
			'jns_kel' => $this->input->post('jns_kel'),
			'id_validator' =>  $this->input->post('id_pj'),
			'id_puskesmas' =>  $this->input->post('id_puskesmas')

		);
		
		
		
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->update('mst_pegawai', $data);
		
		redirect('pegawai/index');
	}
	
	
	
	function delete_pegawai($id)
	{
		$this->db->where('id_pegawai',$id);
        $this->db->delete('mst_pegawai');
        redirect('pegawai/index');
	}
	
	function filter_search()
	{
		
		$status       = $this->input->post('status');
		$id_puskesmas = $this->input->post('id_puskesmas');
		$jabatan      = $this->input->post('jabatan');
		
		
		$new_session = array(
		   'status_pegawai'=>$status,
		   'id_puskesmas'=>$id_puskesmas,
		   'jabatan'=>$jabatan,
		);
		
		$this->session->set_userdata($new_session);
		
		redirect('pegawai/index');
		
	}
	
	function import_data()
	{
		 echo form_open_multipart(base_url().'pegawai/do_import');
			echo form_fieldset('IMPORT FILE');
			echo '
			<label>Upload file (*.xls) : </label>
			<input name="userfile" type="file"><br>
			<br>
			<button type="submit" class="btn btn-sm btn-info" id="clickme">
				<i class="fa fa-external-link-square"></i> &nbsp; Import
			</button>';
			echo form_fieldset_close();
			echo form_close();
	}
   function do_import()
   {
		include_once ( APPPATH."libraries/excel_reader2.php");
		$data = new Spreadsheet_Excel_Reader($_FILES['userfile']['tmp_name']);
	    $fileNm = $_FILES['userfile']['name'];
		$dataImport = $data->rowcount($sheet_index=0);
			$dataHasil = array();
			
			$j = 0;
			for ($i=1; $i <= ($data->rowcount($sheet_index=0)); $i++)
			{
			    
				$index1[$j]		   = $data->val($i, 1); // nama
				$index2[$j]		   = $data->val($i, 2); // npwp
				$index3[$j]		   = $data->val($i, 3); // rekening
				
				$no_rekening = $index1[$j];
						$dataHasil = array(
							
							'nama' =>	$index2[$j],//nama
							'gaji' =>$index3[$j]//gaji
							
						);
				 $j++;
				 
				 
				// print_array($dataHasil);
				 $this->db->where('no_rekening', $no_rekening);
			 	 $this->db->update('mst_pegawai', $dataHasil);
			
			}
			
			
			
			echo $j.'<br>';
		//	$this->Ekin_model->insertImportKegiatan($dataHasil);
			echo 'data insertd';
	}
	
	
	
}

?>