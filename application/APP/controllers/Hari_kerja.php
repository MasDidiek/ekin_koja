<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
class Hari_kerja extends CI_Controller {
public function __construct()
	{
		parent :: __construct();	
		$this->load->model('Ekin_model');
		$this->load->model('master_model');
		
    }
	
	function index()
	{	
	    

		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');	
		$data['menu']  = $this->master_model->getMenu($usergroup);
	
		$data['data_hari_kerja']  = $this->master_model->getDatahariKerja();
		$data['data_hari_libur']  = $this->master_model->getDatahariLibur();
		$this->load->view('hari_kerja/main', $data);
		
	}
	
	
	function add_new_hari_kerja(){
	
			
		$arrayBulan = array_bulan();
			echo '
			<form method="post" action="'.base_url().'hari_kerja/insert_hari_kerja">
			<div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Insert Hari Kerja</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                  <p>
				     <label>Bulan</label>
					 <select name="bulan" class="form-control">';
					 	  for($b=0; $b < 13; $b++)
                        {
                           
                            echo ' <option value="'.$b .'">'.$arrayBulan[$b] .'</option>';
                        }
					echo ' </select>
				  </p>
				  <p>
				     <label>Tahun</label>
					 <input type="number" name="tahun" value="2020" class="form-control">
				  </p>
				  
				   <p>
				     <label>Jumlah hari</label>
					 <input type="number" name="jmlh_hari" value="20" class="form-control">
				  </p>
				  
				  
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success">Submit</button>
                  <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                </div>
		</form>';
	}
	
	function insert_hari_kerja(){
		$bulan = $this->input->post('bulan');
		$tahun = $this->input->post('tahun');
		$jmlh_hari = $this->input->post('jmlh_hari');
		
		$data = array(
		  'bulan' => $bulan,
		  'tahun' => $tahun,
		  'bulan' => $bulan,
		  'jumlah_hari' => $jmlh_hari,
		  'jam_kerja_perhari' => 300
		);
		
		$this->db->insert('mst_hari_kerja', $data);
		
		redirect('hari_kerja/index');
	}
	
	function edit_hari_kerja(){
			$arrayBulan = array_bulan();
			$id = $this->input->post('id');
			$dataEdit = $this->master_model->getMasterDataEdit('mst_hari_kerja', $id);
			
			$bulan = $dataEdit[0]->bulan;
			$tahun = $dataEdit[0]->tahun;
			$jumlah_hari = $dataEdit[0]->jumlah_hari;
			
			
			echo '
			<form method="post" action="'.base_url().'hari_kerja/edit_process_hari_kerja/'.$id.'">
			<div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Edit Hari Kerja</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                  <p>
				     <label>Bulan</label>
					 <select name="bulan" class="form-control">';
					 	for($b=0; $b < 13; $b++)
                        {
                           
						    if($bulan==$b)
                            {
                                $slc = 'selected="selected"';
                            }else{
                                $slc = '';
                            }
                            echo ' <option value="'.$b .'" '.$slc.'>'.$arrayBulan[$b] .'</option>';
                        }
					echo ' </select>
				  </p>
				  <p>
				     <label>Tahun</label>
					 <input type="number" name="tahun" value="'.$tahun.'" class="form-control">
				  </p>
				  
				   <p>
				     <label>Jumlah hari</label>
					 <input type="number" name="jmlh_hari" value="'.$jumlah_hari.'" class="form-control">
				  </p>
				  
				  
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success">Submit</button>
                  <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                </div>
		</form>';
		
	}
	
	function edit_process_hari_kerja($id){
		$bulan = $this->input->post('bulan');
		$tahun = $this->input->post('tahun');
		$jmlh_hari = $this->input->post('jmlh_hari');
		
		$data = array(
		  'bulan' => $bulan,
		  'tahun' => $tahun,
		  'bulan' => $bulan,
		  'jumlah_hari' => $jmlh_hari,
		);
		
		$this->db->where('id', $id);
		$this->db->update('mst_hari_kerja', $data);
		
		redirect('hari_kerja/index');
	}
	
	
	function add_new_hari_libur(){
	
		$today = date('d-m-Y');
		$arrayBulan = array_bulan();
			echo '
			
			<script>
				 $( function() {
					 $( "#datepicker" ).datepicker({ minDate: "-1M -10D", maxDate: "+3M +10D", dateFormat:"dd-mm-yy" });
					 
				  } );
				

			</script>
			
			
			
			<form method="post" action="'.base_url().'hari_kerja/insert_libur_kerja">
			<div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Insert Hari Libur Kerja</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
               
				  <p>
				     <label>Tanggal</label>
					 <input type="text" name="tanggal" id="datepicker" value="'.$today.'" class="form-control">
				  </p>
				  
				   <p>
				     <label>Keterangan</label>
					 <input type="text" name="keterangan" class="form-control">
				  </p>
				  
				  
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success">Submit</button>
                  <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                </div>
		</form>';
	}
	
	function insert_libur_kerja(){
		$tanggal = $this->input->post('tanggal');
		$keterangan = $this->input->post('keterangan');
		
		$data = array(
		  'tgl' => format_db($tanggal),
		  'keterangan' => $keterangan,
		);
		
		$this->db->insert('ts_hari_libur', $data);
		
		redirect('hari_kerja/index');
	}
	
	
	function hapus_data_hari_libur($id){
		$this->db->where('id', $id);
		$this->db->delete('ts_hari_libur');
		
		redirect('hari_kerja/index');
	}
	
	
	function edit_hari_libur(){
	
		$today = date('d-m-Y');
		$id = $this->input->post('id');
		
		$dataEdit = $this->master_model->getMasterDataEdit('ts_hari_libur', $id);
		$tgl = $dataEdit[0]->tgl;
		$keterangan = $dataEdit[0]->keterangan;
		
			echo '
			
			<script>
				 $( function() {
					 $( "#datepicker" ).datepicker({ minDate: "-1M -10D", maxDate: "+3M +10D", dateFormat:"dd-mm-yy" });
					 
				  } );
				
			</script>
			
			
			
			<form method="post" action="'.base_url().'hari_kerja/update_libur_kerja/'.$id.'">
			<div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Insert Hari Libur Kerja</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
               
				  <p>
				     <label>Tanggal</label>
					 <input type="text" name="tanggal" id="datepicker" value="'.$tgl.'" class="form-control">
				  </p>
				  
				   <p>
				     <label>Keterangan</label>
					 <input type="text" name="keterangan" class="form-control" value="'.$keterangan.'">
				  </p>
				  
				  
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success">Submit</button>
                  <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                </div>
		</form>';
	}
	
	
	function update_libur_kerja($id){
		$tanggal = $this->input->post('tanggal');
		$keterangan = $this->input->post('keterangan');
		
		$data = array(
		  'tgl' => format_db($tanggal),
		  'keterangan' => $keterangan,
		);
		
		$this->db->where('id', $id);
		$this->db->update('ts_hari_libur', $data);
		
		redirect('hari_kerja/index');
	}
	
	
	
	
	
	
	
	
	
	
	
}