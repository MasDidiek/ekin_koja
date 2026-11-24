<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Rekap_terlambat  extends CI_Controller {
	
public function __construct()
	{
		parent :: __construct();
		$this->load->model('Ekin_model');
		//$this->db = $this->load->database('ekin', true);
		$this->load->model('master_model');
		$this->load->model('Absensi_model');
		$this->load->model('Laporan_model');
		$this->load->model('Pegawai_model');
		$this->Ekin_model->cekSessionLogin();
		$this->load->helper('text');
    }
	
	function index()
	{  
		
		$usergroup      = $this->session->userdata('usergroup');
		$data['menu']   = $this->master_model->getMenu($usergroup);
		$this->load->view('rekap_terlambat/main', $data);
	}
	
	
	function inputPotongan(){
		$usergroup      = $this->session->userdata('usergroup');
		$data['menu']   = $this->master_model->getMenu($usergroup);
		
		$data['datalist']   = $this->master_model->getDataPenambahan();
		$this->load->view('rekap_terlambat/input_potongan', $data);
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
				
					$("#nama_pengganti").val(nama_pegawai);
					$("#id_pegawai").val(id_pegawai);
				
					$(".list_pegawai").hide();
					
				});
				
		</script>
		';
		$keyword = $this->input->post('keyword');
		$new_key = strtolower($keyword);
		if($keyword <> '')
		{
			$sql = "SELECT nama, id_pegawai FROM mst_pegawai WHERE lower(nama) like '%$new_key%'";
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
	
	function change_date(){
		 $this->session->set_userdata($this->input->post());
		 
		 
		 redirect('rekap_terlambat/inputPotongan');	
	}
	
	function insert_process(){
	
		$nama_pengganti = $this->input->post('nama_pengganti');
		$id_pegawai= $this->input->post('id_pegawai');
		$jmlah= $this->input->post('jmlah');
		$type= $this->input->post('type');
		$bln_tahun= $this->input->post('bln_tahun');
		$keterangan= $this->input->post('keterangan');
		
		
		$data = array(
			'id_pegawai' => $id_pegawai,
			'jumlah' => $jmlah,
			'debet_kredit' => $type,
			'keterangan' => $keterangan,
			'bulan_tahun' => $bln_tahun
		);
		
		
		$this->db->insert('ts_penambahan', $data);

		redirect('rekap_terlambat/inputPotongan');

	}
	
	
	function hapus($id){
		$this->db->where('id', $id);
		$this->db->delete('ts_penambahan');
		redirect('rekap_terlambat/inputPotongan');
	}
	
	
	function import_hasil(){
		echo '<form method="post" enctype="multipart/form-data" action="'.base_url().'rekap_terlambat/import">
                       <label>Pilih File yang akan diimport</label><br>
                        <input name="file" type="file" required="required">

                        <br><br>
                        <button type="submit" name="import" class="btn btn-info"> Import</button>

                       
                     </form>';
	}
	
	
	public function import(){
		$data = array(); // Buat variabel $data sebagai array
		
		//if(isset($_POST['preview'])){ // Jika user menekan tombol Preview pada form
		  // lakukan upload file dengan memanggil function upload yang ada di SiswaModel.php
		  
		  
		  
		  $date_now  = date('Ymd_Hi');
		  $file_name = "ekin_$date_now";
		 
		  $upload = $this->upload_file($file_name);
		  
		  if($upload['result'] == "success"){ // Jika proses upload sukses
			// Load plugin PHPExcel nya
			include APPPATH.'third_party/PHPExcel/PHPExcel.php';
			
			$excelreader = new PHPExcel_Reader_Excel2007();
			$loadexcel = $excelreader->load('uploads/'.$file_name.'.xlsx'); // Load file yang tadi diupload ke folder excel
			$sheet = $loadexcel->getActiveSheet()->toArray(null, true, true ,true);
			
			
			// Buat sebuah variabel array untuk menampung array data yg akan kita insert ke database
			$data = array();
			
			$numrow = 1;
			foreach($sheet as $row){
				// Cek $numrow apakah lebih dari 1
				// Artinya karena baris pertama adalah nama-nama kolom
				// Jadi dilewat saja, tidak usah diimport
				if($numrow > 1){
				// Kita push (add) array data ke variabel data
						$nama = $row['B'];
						if($nama <> ''){
								$getID = $this->Pegawai_model->getIDPegawaiByNama($nama);
								if(!empty($getID)){
									$id_pegawai = $getID[0]->id_pegawai;
								}else{
									$id_pegawai = 0;
									echo 'NAMA DIA ('.$nama.') GA SESUAI';
								}
								
								
								array_push($data, array(
									'id_pegawai'=> $id_pegawai, // Insert data nis dari kolom A di excel
									'debet_kredit'=> 1, 
									'jumlah'=> $row['C'], 
									'keterangan'=> $row['D'],
									'bulan_tahun'=> '01-2021'
								));
						}
					
					 
				}
			
				$numrow++; // Tambah 1 setiap kali looping
			}
			
		
			$this->db->insert_batch('ts_penambahan', $data);
			
			echo 'BERHASILLLLLL!!!!!';
			
		  }else{ // Jika proses upload gagal
			$this->session->set_userdata('error_msg', $upload['error']); // Ambil pesan error uploadnya untuk dikirim ke file form dan ditampilkan
			redirect('admin/swab/error_import');
		  }
		//}
		
		
	  }
	  
	  
	  	// Fungsi untuk melakukan proses upload file
	public function upload_file($filename){
		$this->load->library('upload'); // Load librari upload
		
		$config['upload_path'] = './uploads/';
		$config['allowed_types'] = 'xlsx';
		$config['max_size']	= '2048';
		$config['overwrite'] = true;
		$config['file_name'] = $filename;
	
		$this->upload->initialize($config); // Load konfigurasi uploadnya
		if($this->upload->do_upload('file')){ // Lakukan upload dan Cek jika proses upload berhasil
		// Jika berhasil :
		$return = array('result' => 'success', 'file' => $this->upload->data(), 'error' => '');
		return $return;
		}else{
		// Jika gagal :
		$return = array('result' => 'failed', 'file' => '', 'error' => $this->upload->display_errors());
		return $return;
		}
	}
	
	
	
	
	
	
	
	
	
	
	
}

?>