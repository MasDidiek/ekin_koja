<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Perhitungan_gaji  extends CI_Controller {
	
    public function __construct()
	 {
		parent :: __construct();
		$this->load->model('Ekin_model');
		//$this->db = $this->load->database('ekin', true);
		$this->load->model('master_model');
		$this->load->model('Laporan_model');
		$this->Ekin_model->cekSessionLogin();
     }
	 
	function index()
	{
			$bln 	= $this->session->userdata('periode_bulan');
			$tahun  = $this->session->userdata('periode_tahun');
			$id_pegawai   = $this->session->userdata('id_user');
			$usergroup = $this->session->userdata('usergroup');
			
			$data['data_pegawai']= $this->master_model->getListPegawaiNonPNS(0);	
			$data['menu']           = $this->master_model->getMenu($usergroup);

	        $this->load->view('perhitungan_gaji/main', $data);
	}
	
	function edit_perhitungan()
	{
		
		
		$id_pegawai 	= $this->input->post('id_pegawai');
		
		$tkd = $this->master_model->getPerhitunganTKD($id_pegawai);
		
		if(!empty($tkd))
		{
			$gp = $tkd[0]->gaji_pokok;
			$pengali = $tkd[0]->pengali;
			$total = $tkd[0]->total;
			$bpjs_kerja = $tkd[0]->bpjs_kerja;
			$bpjs_kes = $tkd[0]->bpjs_kes;
			$keterangan = $tkd[0]->keterangan;
		}else{
			$gp = 0;
			$pengali = 0;
			$total = 0;
			$bpjs_kerja = 0;
			$bpjs_kes = 0;
			$keterangan ='';
		}
		
		if($bpjs_kerja==0)
		{
			$checkBpjsKerja = '';
		}else{
			$checkBpjsKerja = 'checked';
		}
		
		if($bpjs_kes==0)
		{
			$checkBpjsKes = '';
		}else{
			$checkBpjsKes = 'checked';
		}
		
		$listPendidikan  = $this->master_model->getListPendidikan();
		
		//print_array($listPendidikan);
		
		$DetailPegawai  = $this->Laporan_model->getDataDetailPegawai($id_pegawai);
		$nama_pegawai 	    = $DetailPegawai[0]->nama;
		$tgl_masuk 	    = $DetailPegawai[0]->tgl_masuk;
		$jabatan 	    = $DetailPegawai[0]->jabatan;
		$pendidikan 	= $DetailPegawai[0]->id_pendidikan;
		$statusK 	    = $DetailPegawai[0]->status; #K0, K1,K2
		
		$arrayStatus = array('pilih','K3 &nbsp; (Gapok+Nikah+2 Anak )','K2  &nbsp; (Gapok+Nikah+1 Anak )','K1  &nbsp; (Gapok+Nikah )',' K0  &nbsp; (Gapok)');
		
		echo '
		<div style="font-size:20px">'.$nama_pegawai.'</div>
		<strong>'.$jabatan .'</strong><br><br>
			<table>
					<tr>
						<th>Tgl Masuk</th>
						<th>Status</th>
						<th>Pendidikan</th>
											<th>Pengali TKD</th>
						<th>BPJS Kes</th>
						<th>BPJS Kerja</th>
						<th>Keterangan</th>
			  
					</tr>
					
					<tr>
					   <input type="hidden" name="id_pegawai" value="'.$id_pegawai.'">
					   <td align="center"><input type="text" name="tgl_masuk" class="input-gaji" value="'.$tgl_masuk.'"></td>
					   <td>
					      <select name="status">';
						   for($a=0; $a < count($arrayStatus); $a++)
						   {
							   $status_kerja = $arrayStatus[$a];
							   if($a==$statusK)
							   {
								   echo '<option value="'.$a.'" selected>'.$status_kerja.'</option>';
							   }else{
								    echo '<option value="'.$a.'">'.$status_kerja.'</option>';
							   }
						   }
						      
						  echo '</select>
					   </td>
					   
					    <td>
					      <select name="pendidikan">';
						   for($i=0; $i < count($listPendidikan); $i++)
						   {
							   $nama_pend = $listPendidikan[$i]->pendidikan;
							   $id_pend = $listPendidikan[$i]->id;
							   
							   if($id_pend == $pendidikan)
							   {
								   echo '<option value="'.$id_pend.'" selected>'.$nama_pend.'</option>';
							   }else{
								    echo '<option value="'.$id_pend.'">'.$nama_pend.'</option>';
							   }
						   }
						      
						  echo '</select>
					   </td>
					   
					   <td align="center"><input type="text" name="pengali" class="input-gaji" value="'.$pengali.'" style="width:50px; text-align:center"></td>
					   <td align="center"><input type="checkbox" name="bpjs_kes" '.$checkBpjsKes.'></td>
					   <td align="center"><input type="checkbox" name="bpjs_kerja" '.$checkBpjsKerja.'></td>
					   <td align="center"><input type="text" name="ket" class="input-gaji" style="width:250px" value="'.$keterangan.'"></td>
					
					</tr>
				 </table>
		';
	}
	
	function editDataTKD($id_pegawai)
	{
		$data['tkd'] = $this->master_model->getPerhitunganTKD($id_pegawai);
		$this->load->view('perhitungan_gaji/editDataTKD', $data);
	}
	
	
	function updateDataTKD($id_pegawai){
		$gaji_pokok = $this->input->post('gaji_pokok');	
		$pengali = $this->input->post('pengali');
		$bpjs_kes = $this->input->post('bpjs_kes');
		$bpjs_kerja = $this->input->post('bpjs_kerja');
		$keterangan = $this->input->post('keterangan');
		
		$gaji_pokok = str_replace(".","", $gaji_pokok);
		
		
		$total = $gaji_pokok*$pengali;
		
		$bpjs_kesehatan  = $bpjs_kes == "on" ? 1 : 0;
		$bpjs_tk  = $bpjs_kerja == "on" ? 1 : 0;
		
		
		
		//belum ada
			$dataInsert = array(
				  'pengali'=>$pengali,
				  'total'=>$total,
				  'bpjs_kes'=>$bpjs_kesehatan,
				  'bpjs_kerja'=>$bpjs_tk,
				  'keterangan'=>$keterangan,
				  
				);
				
			$this->db->where('id_pegawai', $id_pegawai);
		   $this->db->update('perhitungan_tkd', $dataInsert);
		
		redirect('perhitungan_gaji/index');	
	}
	
	function update_perhitungan_tkd()
	{
		
		
	
		$tgl_masuk = $this->input->post('tgl_masuk');	
		$status = $this->input->post('status');	
		$pendidikan = $this->input->post('pendidikan');	
		$id_pegawai   = $this->input->post('id_pegawai');
	
		$today 			= date('Y-m-d');
		$masaKerja      = datediff('m',$tgl_masuk , $today); 
		
		if($masaKerja < 12)
		{
			
			$id_masa_kerja  = 1;
		}else{
			$masa_kerja_thn = floor($masaKerja/12); 
			$masa_kerja_bulan = fmod($masaKerja, 12);
	
			$id_masa_kerja = getIdMasaKerja($masa_kerja_thn, $masa_kerja_bulan);
		}
		
		$jmlahGaji = $this->getGajiPokok($id_masa_kerja,  $pendidikan);
	
		$dataPegawai = array(
		  'tgl_masuk' => $tgl_masuk,
		  'status' => $status,
		  'pendidikan' => $pendidikan,
		  'masa_kerja' => $id_masa_kerja,
		);
		
		 $this->db->where('id_pegawai2', $id_pegawai);	
		 $this->db->update('mst_pegawai_detail', $dataPegawai);
		
		
		$pengali      = $this->input->post('pengali');
		$bpjs_kes     = $this->input->post('bpjs_kes');			
		$bpjs_kerja   = $this->input->post('bpjs_kerja');
		$ket          = $this->input->post('ket');
	
		
		$tkd = $this->master_model->getPerhitunganTKD($id_pegawai);
		$total = $jmlahGaji*$pengali;
		
		if($bpjs_kerja=='on')
		{
			$bpjs_kerja = 1;
		}else{
			$bpjs_kerja = 0;
		}
		
		if($bpjs_kes=='on')
		{
			$bpjs_kes = 1;
		}else{
			$bpjs_kes = 0;
		}
		
		
		if(!empty($tkd))
		{
			//sudah ada
			$dataUpdate = array(
				  'id_pegawai'=>$id_pegawai,
				  'gaji_pokok'=>$jmlahGaji,
				  'pengali'=>$pengali,
				  'total'=>$total,
				  'bpjs_kes '=>$bpjs_kes,
				  'bpjs_kerja  '=>$bpjs_kerja,
				  'keterangan '=>$ket
				  
				);
				
		   $this->db->where('id_pegawai', $id_pegawai);	
		   $this->db->update('perhitungan_tkd', $dataUpdate);
		}else{
			
			//belum ada
			$dataInsert = array(
				  'id_pegawai'=>$id_pegawai,
				  'gaji_pokok'=>$jmlahGaji,
				  'pengali'=>$pengali,
				  'total'=>$total,
				  'bpjs_kes '=>$bpjs_kes,
				  'bpjs_kerja  '=>$bpjs_kerja,
				  'keterangan '=>$ket
				  
				);
				
				
		   $this->db->insert('perhitungan_tkd', $dataInsert);
			
		}
		
		redirect('perhitungan_gaji/index');	
			
			
	}
	
	
	function update_all_data()
	{
		$data['data_pegawai'] = $this->Laporan_model->getDataPegawai_detail();
		
		//print_array($data['data_pegawai']);
		$this->load->view('perhitungan_gaji/update_data', $data);
		
	}
	
	
	function ajax_update_data()
	{
		$nama = $this->input->post('nama');
		$id_pegawai = $this->input->post('id_pegawai');
		$pendidikan = $this->input->post('pendidikan');
		$tgl_masuk = $this->input->post('tgl_masuk');
		
		$tkd = $this->master_model->getPerhitunganTKD($id_pegawai);
		
		
		$pengkalian = $tkd[0]->pengali;

		$today 			= date('Y-m-d');
		$masaKerja      = datediff('m',$tgl_masuk , $today); 
		
		if($masaKerja < 12)
		{	
				$id_masa_kerja  = 1;
		}else{
			$masa_kerja_thn = floor($masaKerja/12); 
			$masa_kerja_bulan = fmod($masaKerja, 12);
		
			$id_masa_kerja = getIdMasaKerja($masa_kerja_thn, $masa_kerja_bulan);
		}
		$jmlahGaji = $this->getGajiPokok($id_masa_kerja,  $pendidikan);
		
		$totalTKD = $jmlahGaji*$pengkalian;
		
		
		echo '<h3>'.$nama.'</h3>';
		echo '
		<p>
			Gaji Pokok : <strong>'.rupiah($jmlahGaji).'</strong><br>
			TKD Pokok : <strong>'.rupiah($totalTKD).' ('.$pengkalian.')</strong>
		</p>';
		
		$arrayUpdate = array(
				'gaji_pokok' => $jmlahGaji,
				'total' => $totalTKD,
		);
		
		$this->db->where('id_pegawai', $id_pegawai);	
	    $this->db->update('perhitungan_tkd', $arrayUpdate);
		
		echo 'updated..';
	
	
		
	}
	
	
	
	function getGajiPokok($id_masa_kerja,  $pendidikan)
	{
		
		$sql = "SELECT jumlah FROM mst_gaji WHERE id_masa_kerja = $id_masa_kerja AND id_pendidikan = $pendidikan AND id_status = 4";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		$jmlahGaji = $row[0]->jumlah;
		
		return $jmlahGaji;
	}
	
	
}