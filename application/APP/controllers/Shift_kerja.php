<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Shift_kerja  extends CI_Controller {
	
public function __construct()
	{
		parent :: __construct();
		$this->load->model('Ekin_model');
		//$this->db = $this->load->database('ekin', true);
		$this->load->model('Shift_model');
		$this->load->model('master_model');
		$this->load->model('Pegawai_model');
		$this->load->model('Absensi_model');
		$this->Ekin_model->cekSessionLogin();
		$this->load->helper('text');
    }
	
	function index()
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$tahun 		= $this->session->userdata('periode_tahun');
		$bulan 		= $this->session->userdata('periode_bulan');

		$data['menu']  = $this->master_model->getMenu($usergroup);
		$data['data_puskesmasRB']  = $this->master_model->getPuskesmasRB();
		
		
		$this->load->view('shift_kerja/main', $data);
	}
	
	
	function filter_data(){
		
		$this->session->set_userdata($this->input->post());
		redirect('shift_kerja/index');
	}
	
	
	function master_shift()
	{
		
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		
		
		$data['menu']  = $this->master_model->getMenu($usergroup);
		$data['datalist']  = $this->Shift_model->getDataMasterShift();
		
		$this->load->view('shift_kerja/master_shift', $data);
	}
	
	function add_master_shift_kerja()
	{
		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		
		
		$data['menu']  = $this->master_model->getMenu($usergroup);
		$data['datalist']  = $this->Shift_model->getDataMasterShift();
		
		$this->load->view('shift_kerja/add_master_shift_kerja', $data);
	}
	
	function save_master_shift_kerja()
	{
		
		$this->Shift_model->insertDataShift();
		redirect('shift_kerja/master_shift');
	}
	
	function search_pegawai()
	{
		
		echo '
		  <script>
				  $(".list_pegawai").click(function(){
					  var id_pegawai = $(this).attr("id");  
					  $("#keyword").val(id_pegawai);					  
					  $("#listpegawai").hide();
					
				});
		  
		  </script>
		';
		
		$keyword = $this->input->post('keyword');
		
		$sql = "SELECT nama, id_pegawai FROM mst_pegawai WHERE nama like '%$keyword%'";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		
		for($a=0; $a < count($row); $a++)
		{
			$nama = $row[$a]->nama;
			$id_pegawai = $row[$a]->id_pegawai;
			
			
			echo '
			   <a class="list_pegawai" id="'.$id_pegawai.'-'.$nama.'">'.$nama.'</a>
			';
			
		}
		
		//print_array($row);
	}
	
	
	function atur_shift_kerja(){
		$dataPost = $this->input->post('id');
		$xplod = explode("/", $dataPost);
		$id_pegawai  = $xplod[0];
		$bulan_tahun = $xplod[1];
		
		//$dataShift = $this->Shift_model->getDataShiftPerPegawai($id_pegawai, $bulan_tahun);
		 
		$data['id_pegawai']  =  $id_pegawai;
		//$data['data_shift']  =  $dataShift;
		$data['master_shift']  = $this->Shift_model->getDataMasterShift();
		
		$this->load->view('shift_kerja/atur_shift', $data);
	}
	
	function ajax_edit_shift_harian(){
		
		$id_pegawai = $this->input->post('id_pegawai');
		$data_shift = $this->input->post('data_shift');
		
		
		$xplod = explode("/", $data_shift);
		$kode_shift  = $xplod[0]; //M, P, PS
		$tgl = $xplod[1];
		$bulan_tahun = $xplod[2];
		
		
		$date = $tgl.'-'.$bulan_tahun;
		$newDate = format_view($date);
		
		
		
		$this->db->select('id');
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->where('tanggal', $tgl);
		$this->db->where('bulan_tahun', $bulan_tahun);
		$this->db->from('ts_shift_kerja');
		
		$query = $this->db->get();
		$row   = $query->result();
		
		if(!empty($row))
		{
			$id_shift    = $row[0]->id;
			$master_shift  = $this->Shift_model->getDataMasterShift();
		
				echo '<Br><strong>'.$newDate.'</strong><br>
				<span class="infoedit"></span><br>
				
				<div id="datalist_shift">';
				
					for($i=0; $i < count($master_shift); $i++){
					  
						$id = $master_shift[$i]->id;
						$shiftID = $master_shift[$i]->shift;
						$name = $master_shift[$i]->name;
						$jam_masuk = $master_shift[$i]->jam_masuk;
						$jam_pulang = $master_shift[$i]->jam_pulang;
						
							if($name==$kode_shift)
							{
								$active = 'shift-active';
							}else{
								$active = '';
							}
						  
						  echo '<a class="shiftlist '.$active.'" alt="'.$id_pegawai.'/'.$id_shift.'/'.$shiftID.'/'.$name.'">
									'.$name.' <br>
									<span>'.$jam_masuk.' - '.$jam_pulang.'</span>
								</a>';
					  }
					  
					  
					echo 
					'</div>
					<script>
					
					 $(document).ready(function(e) {
						$(".shiftlist").click(function(e) {
						   var date_edit = $(this).attr("alt");
						
							$(this).html("<span style=\'color:#F00\'>loading</span>");
						   $.ajax({
								type: "POST",
								dataType:"html",
								data: "date_edit="+date_edit,
								url:"'.base_url().'shift_kerja/do_update_shift",
								success: function(msg){
										$(".infoedit").html("berhasil diupdate");
										$("#datalist_shift").html(msg);
										
									}
								
								
							});
							
						});
						
						
						
						
					});
					</script>';	  
								  
		}else{
			//klo belum bikin shift samasekali
			
			$master_shift  = $this->Shift_model->getDataMasterShift();
		
				echo '<Br><strong>'.$newDate.'</strong><br>
				<span class="infoedit"></span><br>
				
				<div id="datalist_shift">';
				
					for($i=0; $i < count($master_shift); $i++){
					  
						$id = $master_shift[$i]->id;
						$shiftID = $master_shift[$i]->shift;
						$name = $master_shift[$i]->name;
						$jam_masuk = $master_shift[$i]->jam_masuk;
						$jam_pulang = $master_shift[$i]->jam_pulang;
						
						  echo '<a class="shiftlist_insert_new" alt="'.$id_pegawai.'/'.$shiftID.'/'.$name.'">
									'.$name.' <br>
									<span>'.$jam_masuk.' - '.$jam_pulang.'</span>
								</a>';
					  }
					  
					  
					echo 
					'</div>
					<script>
					
					 $(document).ready(function(e) {
						$(".shiftlist_insert_new").click(function(e) {
						   var date_edit = $(this).attr("alt");
						   var tgl = "'.$tgl.'";
						   var bulan_tahun = "'.$bulan_tahun.'";
						
							$(this).html("<span style=\'color:#F00\'>loading</span>");
							   $.ajax({
									type: "POST",
									dataType:"html",
									data: "date_edit="+date_edit+"&tgl="+tgl+"&bulan_tahun="+$bulan_tahun,
									url:"'.base_url().'shift_kerja/insertShiftKerjaHarianPegawai",
									success: function(msg){
											$(".infoedit").html("berhasil diupdate");
											$("#datalist_shift").html(msg);
											
										}
									
									
								});
								
						});
						
						
						
						
					});
					</script>';	  
		}
		
		
		
		
		
		
		
		
	}
	
	
	function do_update_shift(){
		
		$date_edit = $this->input->post('date_edit');

		$xplod = explode("/", $date_edit);
		$id_pegawai  = $xplod[0]; //M, P, PS
		$id_shift = $xplod[1];
		$shiftID = $xplod[2];
		$kode_shift= $xplod[3];
		
		
		$this->db->where('id', $id_shift);
		$this->db->set('shift', $shiftID);
		$this->db->update('ts_shift_kerja');
		
		$master_shift  = $this->Shift_model->getDataMasterShift();
		
		for($i=0; $i < count($master_shift); $i++){
			  
				$id = $master_shift[$i]->id;
				$shiftID = $master_shift[$i]->shift;
				$name = $master_shift[$i]->name;
				$jam_masuk = $master_shift[$i]->jam_masuk;
				$jam_pulang = $master_shift[$i]->jam_pulang;
				
					if($name == $kode_shift)
					{
						$active = 'shift-active';
					}else{
						$active = '';
					}
				  
				  echo '<a class="shiftlist '.$active.'" alt="'.$id_pegawai.'/'.$id_shift.'/'.$shiftID.'">
							'.$name.' <br>
							<span>'.$jam_masuk.' - '.$jam_pulang.'</span>
						</a>';
			  }
		
		
	}
	
	
	
	function insertShiftKerjaHarianPegawai(){
		
		$date_edit = $this->input->post('date_edit');
		$xplod = explode("/", $date_edit);
		$id_pegawai  = $xplod[0]; //M, P, PS
		$shiftID = $xplod[1];
		$kode_shift= $xplod[2];
		
		$tgl = $this->input->post('tgl');
		$bulan_tahun = $this->input->post('bulan_tahun');
		
			$data=array(
			  'tanggal' => $tgl,
			  'id_pegawai' => $id_pegawai,
			  'shift' =>$shiftID,
			  'bulan_tahun' => $bulan_tahun
			);
			
			$this->db->insert('ts_shift_kerja', $data);
			
			echo 'Shift berhasil diinput';
		
	}
	
	
	
	
	
	
	
	
	
	
	function save_atur_shift(){
		print_array($this->input->post());
	}
	
	function add_shift_pegawai()
	{
		//print_array($this->input->post());
		
		$nama_pegawai = $this->input->post('nama_pegawai');
		$bulan_tahun  = $this->input->post('bulan_tahun');
		
		$expl1 = explode('-', $nama_pegawai);
		$id_pegawai = $expl1[0];
		
		$date = '01-'.$bulan_tahun;
		
		$lastDate = date('t', strtotime($date));

		for($a=0; $a < $lastDate; $a++)
		{
			
			$data=array(
			  'tanggal' => ($a+1),
			  'id_pegawai' => $id_pegawai,
			  'shift' =>0,
			  'bulan_tahun' => $bulan_tahun
			);
			
			$this->db->insert('ts_shift_kerja', $data);
			
		}
		
		
		redirect('shift_kerja/index');
		
	}
	
	function edit_shift()
	{
		
		$id_shift = $this->input->post('id_shift');
		
		$detailShift = $this->Shift_model->getDetailShift($id_shift);
		//print_array($detailShift);
		
		$tanggal = $detailShift[0]->tanggal;
		$shift = $detailShift[0]->shift;
		$bulan_tahun = $detailShift[0]->bulan_tahun;
		
		$date = $tanggal.'-'.$bulan_tahun;
		
		$dateFormat = format_full_day($date);
		
		$dataMaster= $this->Shift_model->getDataMasterShift();
	
	   echo '
		  
		
		
        	<div class="modal-header">Edit Shift Harian Pegawai</div> 
            <div class="modal-body">
			   <h3> Tanggal : '.$dateFormat.'</h3>';
				
				
				 for($a=0; $a < count($dataMaster); $a++)
				  {
					  $id = $dataMaster[$a]->id;
					  $shift_id = $dataMaster[$a]->shift;
					  $name = $dataMaster[$a]->name;
					  $jam_masuk = $dataMaster[$a]->jam_masuk;
					  $jam_pulang = $dataMaster[$a]->jam_pulang;
					  $keterangan = $dataMaster[$a]->keterangan;
  					
					  $jam_kerja = $jam_masuk.' - '.$jam_pulang;
						
					  if($name==$shift)
					  {
						  echo '<a class="green-btn disable"><strong>'.$name.'</strong><br> (<small>'.$jam_kerja.'</small>)</a>';
					  }else{
						  echo '<a class="white-btn" href="'.base_url().'shift_kerja/edit_process_shift_harian_pegawai/'.$id_shift.'/'.$shift_id.'"><strong>'.$name.'</strong><br> (<small>'.$jam_kerja.'</small>)</a>';
					  }
						
					  
				  } 
                     
            echo '</div> 
            <div class="modal-footer">
              <a href="'.base_url().'shift_kerja/index" class="btn red close-modal">Tutup</a>
             
            </div> 
            
		';
		
		
		
	}
	
	function edit_process_shift_harian_pegawai($id_shift, $shift)
	{
		
		$this->db->where('id', $id_shift);
		$this->db->set('shift', $shift);
		$this->db->update('ts_shift_kerja');
		
		redirect('shift_kerja/index');
	}
	
	
	
	
	
	
	
	
	
	
	
	
}


?>