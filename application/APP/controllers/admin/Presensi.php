<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Presensi  extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Ekin_model');

		$this->load->model('Absensi_model');
		$this->load->model('Pegawai_model');
		$this->load->model('Presensi_model');
		$this->load->model('Sinkron_model');
		$this->load->model('Cuti_model');

		$this->Ekin_model->cekSessionLogin();
		$this->load->helper('text');
	}


	public function index()
	{

		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$id_puskesmas = $this->session->userdata('id_puskesmas');
		$jabatan      = $this->session->userdata('jabatan');

		$data['puskesmas'] = $this->Presensi_model->getListPuskesmas();


		if($jabatan=='kasatpel_ukm'){
			$data['data_pegawai']= $this->Presensi_model->getListPegawaiUKP_UKM('UKM');
		}else if($jabatan=='kasatpel_ukp'){
			$data['data_pegawai']= $this->Presensi_model->getListPegawaiUKP_UKM('UKP');
		}else if($jabatan=='ktu'){
				//ktp / PLT KTU
				$data['data_pegawai']= $this->Presensi_model->getListPegawai();
		}else{
				//kapus kelurahan
				$data['data_pegawai']= $this->Presensi_model->getListPegawaiKelurahan($id_puskesmas);
		}

		#print_array($this->session->userdata);

		// [nip] => 199204012019031008
		// [nama] => dr. Aulia Abdillah Ramadhan
		// [usergroup] => 3
		// [id_puskesmas] => 1
		// [jabatan] => kasatpel_ukm
		// [id_validator] => 2

		
		$this->load->view('admin/presensi/main', $data);
	}

	function change_date(){
		$this->session->set_userdata($this->input->post());
		redirect('admin/presensi/index');
	}
	function lihat_absensi($pin, $id_pegawai){

		$tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');


		$periode = $tahun . '-' . $bulan;
        $periode = date('Y-m', strtotime($periode));


		$data['data_pegawai']= $this->Presensi_model->getDetPegawai($pin);
		$data['data_shift_kerja']= $this->Presensi_model->getShiftKerja();
		$data['dataRekap'] = $this->Presensi_model->getRekapAbsensiPegawai($id_pegawai, $periode);
		$this->load->view('admin/presensi/lihat_absensi', $data);
	}

	function insert_shift_kerja(){
		$id_pegawai   = $this->input->post('id_pegawai');
		$tanggal   = $this->input->post('tanggal');
		$kode_shift   = $this->input->post('id_shift');


		$cekShift = $this->Presensi_model->cekDataShift($id_pegawai, $tanggal);
		if(!empty($cekShift)){
			//update
			$id = $cekShift[0]->id;
			$this->Presensi_model->updateShiftPegawai($id, $kode_shift);
			
		}else{
			//insert baru
			$this->Presensi_model->insertShiftPegawai($id_pegawai, $tanggal, $kode_shift);
		
		}
		
	}

	function check_ok($pin, $id_pegawai, $id_rekap){
		$this->Presensi_model->updateStatusAbsensiRekap($id_rekap);

		$this->session->set_flashdata('message','<strong>Success!!! </strong> Data status absensi berhasil diupdate');
		redirect('admin/presensi/lihat_absensi/'.$pin.'/'.$id_pegawai);
	}


	function insert_user(){

		$this->Presensi_model->insertDataPegawai();

		
		$this->session->set_flashdata('message','<strong>Success!!! </strong> Data user berhasil ditambahkan');
		redirect('admin/presensi/index');
	}
	
	function edit_data_pegawai($pin, $id_pegawai){
		$data['data_pegawai']= $this->Presensi_model->getDetPegawai($pin);
		$data['puskesmas'] = $this->Presensi_model->getListPuskesmas();

		$this->load->view('admin/presensi/edit_data_pegawai', $data);
	}


	function update_data_pegawai($pin, $id_pegawai){
		$this->Presensi_model->updateDataPegawai($id_pegawai);
		$this->session->set_flashdata('message','<strong>Success!!! </strong> Data berhasil update');
		redirect('admin/presensi/edit_data_pegawai/'.$pin.'/'.$id_pegawai);
	}

	function insert_absen($pin, $id_pegawai){
		$jns_absensi    = $this->input->post('jns_absen');
		$keterangan   = $this->input->post('keterangan');
		$tanggal      = $this->input->post('tgl');
		$jam_masuk    = $this->input->post('jam_masuk');
		$jam_pulang   = $this->input->post('jam_pulang');

		if($jns_absensi > 0){
			if ($jns_absensi < 4) {

				$this->Presensi_model->insertAbsenDl($tanggal, $jns_absensi, $id_pegawai, $keterangan);
			} else {
				$this->Presensi_model->insertAbsenIzinSakit($tanggal, $jns_absensi, $id_pegawai, $keterangan);
			}
		}else{

			if ($jam_masuk != '') {

				$this->Presensi_model->insertJamAbsen($tanggal, $jam_masuk, $pin, 0);
			} 

			if ($jam_pulang != '') {
				$this->Presensi_model->insertJamAbsen($tanggal, $jam_pulang, $pin, 1);
			} 

		}

		redirect('admin/presensi/lihat_absensi/'.$pin.'/'.$id_pegawai);

	}

	function absensi_raw($pin, $id_pegawai){

		$tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');


		$periode = $tahun . '-' . $bulan;
        $periode = date('Y-m', strtotime($periode));

	    $data['data_pegawai']= $this->Presensi_model->getDetPegawai($pin);
		$data['absensi']= $this->Presensi_model->getRawAbensi($pin, $periode);
		#$data['absensi_db']= $this->Presensi_model->getRawAbensiDB($pin, $periode);
		$data['data_cuti']= $this->Presensi_model->getDataCutiPegawai($id_pegawai);
		$this->load->view('admin/presensi/view_absensi_raw', $data);
	}

	function sinkron_data($pin, $id_pegawai){
		

	    $this->Presensi_model->insertDataAbsen($pin);
		
		$this->session->set_flashdata('message','<strong>Success!!! </strong> Data berhasil disinkron');
		redirect('admin/presensi/absensi_raw/'.$pin.'/'.$id_pegawai);

	}


	function getDataCutiPegawai(){

		$pin = $this->input->post('pin');
		$id_pegawai_absen = $this->input->post('id_pegawai');
		

		$id_pegawai = $this->Cuti_model->getIdPegawaiByPIN($pin);


		$data['data_cuti'] = $this->Cuti_model->cekCutiPegawai($id_pegawai);
		$data['pin'] = $pin;
		$data['id_pegawai'] = $id_pegawai_absen;

		$this->load->view('admin/presensi/data_cuti_pegawai', $data);
	}



	function ajaxGetCutiPertanggal(){
		$tanggal      = $this->input->post('tanggal');
		$id_puskesmas = $this->session->userdata('id_puskesmas');

		$numPegawaiNonPNS = $this->Pegawai_model->numPegawaiPerPuskesmas($id_puskesmas);
		$jumlahNonPNS = count($numPegawaiNonPNS);

		$PegawaiPNS = $this->Cuti_model->getDataPegawaiPNSPerpuskesmas($id_puskesmas);
		$jumlahPNS = count($PegawaiPNS);

		$totalPegawai = $jumlahNonPNS+$jumlahPNS;


		$data_cuti = $getCuti = $this->Cuti_model->getCutiPertanggal($tanggal, $id_puskesmas);
		$numCuti = count($data_cuti);

		$persen = round(($numCuti/$totalPegawai)*100);

		$hari = getNamahari($tanggal);
		echo '  <h2> '.$hari.', '.format_full($tanggal).'</h2>	
	

		<table class="table table-bordered text-center">
			<tr>
			  <th>Jumlah Pegawai</th>
			  <th>Pegawai Cuti</th>
			  <th>Persentase</th>
			</tr>
			<tr>
		     	 <td><strong>'.$totalPegawai.'</strong></td>
				 <td><strong>'.count($data_cuti).'</strong></td>
				 <td><strong>'.$persen.' %</strong>  </td>
			</tr>
		 
		</table>
		';




		echo '<table class="table table-hover">';
		for ($i=0; $i < count($data_cuti) ; $i++) { 
			

			$status = $data_cuti[$i]->status;

			if($status==1){
				$flag_status = '<div class="badge bg-success">Disetujui</div>';
			}else{
				$flag_status = '<div class="badge bg-warning">Pending</div>';
			}

			echo '
			
				<tr>
				<td>'.($i+1).'</td>
				<td>
				<a href="'.base_url().'admin/cuti/detail_cuti/'.$data_cuti[$i]->id_cuti.'" class="text-dark">
					<strong>'.$data_cuti[$i]->nama.'</strong> <br> '.$data_cuti[$i]->alasan_cuti.' <br>
					<small>'.format_view($data_cuti[$i]->tgl_dari).' &nbsp;  s/d &nbsp; '.format_view($data_cuti[$i]->tgl_sampai).'</small> <br>
					'.$flag_status .'
					</a> 
				</td>
				<td><strong>'.$data_cuti[$i]->hari_cuti.' Hari</strong> </td>
			</tr>
		
			';
		}


		echo '</table>';


		
	}


	function send_data_cuti($pin, $id_pegawai, $id_cuti){
			$data_cuti = 	$this->Cuti_model->getDataDetailCuti($id_cuti);
			$list_hari = 	$this->Cuti_model->getListHariCuti($id_cuti);

			$jns_cuti    = $data_cuti[0]->jns_cuti;
			$alasan_cuti = $data_cuti[0]->alasan_cuti;


			for ($i=0; $i < count($list_hari); $i++) { 
				 
				$newArray[] = array(
					'id_pegawai' => $id_pegawai,
					'tanggal' => $list_hari[$i]->tanggal,
					'jns_cuti' => $jns_cuti,
					'keterangan'=> $alasan_cuti
				);
			}

	
			

			$this->Presensi_model->insertDataCuti($newArray);
			$this->session->set_flashdata('message','<strong>Success!!! </strong> Data berhasil disimpan');
			redirect('admin/presensi/lihat_absensi/'.$pin.'/'.$id_pegawai);
	}


	function data_rekap($pin, $id_pegawai){
		
		$data['data_pegawai']= $this->Presensi_model->getDetPegawai($pin);
		$data['rekap_absensi']= $this->Presensi_model->getDataRekapAbsensiPegawai($id_pegawai);
		$this->load->view('admin/presensi/data_rekap', $data);
	}
	function ubah_status_absen()
	{
		$id = $this->input->post('id');
		$this->Presensi_model->EditRawAbsen($id);
	}
	



	function delete_cuti($pin, $id_pegawai, $id_cuti)
	{
		

		$this->Presensi_model->deleteAbsenCuti($id_cuti);
		$this->session->set_flashdata('message','<strong>Success!!! </strong> Data cuti berhasil dihapus');
		redirect('admin/presensi/absensi_raw/'.$pin.'/'.$id_pegawai);
	}

	function delete_absensi_raw()
	{
		$id = $this->input->post('id');

		$this->Presensi_model->deleteRawAbsensi($id);
		echo '<span class="badge badge-red">DELETED</span>';
	}

	function generate_shift($pin, $id_pegawai)  {
		$tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');


		$periode = $tahun . '-' . $bulan;
        $periode = date('Y-m', strtotime($periode));


		$detailPegawai = $this->Presensi_model->getDetPegawai($pin);
		$shift = $detailPegawai[0]->shift;
		$lastDate = date('t', strtotime($periode)) + 1;
		if($shift==0){

			
			for ($t = 1; $t < $lastDate; $t++) {
				$tanggal = $periode . '-' . $t;
				$formatDate = date('Y-m-d', strtotime($tanggal));
				$day = date('D', strtotime($tanggal));
	
				if($day=='Sat' || $day=='Sun'){
					$shift = 'OFF';
				}else if($day=='Fri'){
					$shift = 'REG-JUM';
				}else{
					$shift = 'REG';
				}
	
	
				$insert = $this->Presensi_model->insertShiftPegawai($id_pegawai, $tanggal, $shift);
			}
		}else{

			for ($t = 1; $t < $lastDate; $t++) {
				$tanggal = $periode . '-' . $t;
				$formatDate = date('Y-m-d', strtotime($tanggal));
				$day = date('D', strtotime($tanggal));
				

				
				$absenMasuk = $this->Presensi_model->getAbsenMasuk($pin, $tanggal);
				$absenPulang = $this->Presensi_model->getAbsenPulang($pin, $tanggal);

				if($absenMasuk =='' && $absenPulang==''){
					$shiftKerja = 'OFF';
				}

				if($absenMasuk !='' && $absenPulang==''){
					
					$xplod = explode(":", $absenMasuk);
					$jam = $xplod[0];
					if($jam < 9){
						$shiftKerja = 'PSM';
					}else if($jam > 12 && $jam < 15){
						$shiftKerja = 'SM';
					}else if($jam >= 15 && $jam < 18){
						$shiftKerja = 'SM-RUS';
					}else{
						$shiftKerja = 'M';
					}

			

				}


				if($absenMasuk !='' && $absenPulang !=''){
					
					$xplod = explode(":", $absenMasuk);
					$jam = $xplod[0];

					$xplod2 = explode(":", $absenPulang);
					$jam2 = $xplod2[0];

					if($jam < 9){
						//P atau PS
						if($jam2 < 17){
							//pagi
							$shiftKerja = 'P';
						}else{
							$shiftKerja = 'PS';
						}

					}else if($jam > 13 && $jam < 18){
						$shiftKerja = 'S';
					}else{
						$shiftKerja = 'M';
					}

					
				}

				if($absenMasuk =='' && $absenPulang !=''){
					$shiftKerja = 'L-OFF';
				}

				
				$insert = $this->Presensi_model->insertShiftPegawai($id_pegawai, $tanggal, $shiftKerja);
				
			}

		}

			$this->session->set_flashdata('message','<strong>Success!!! </strong> Data berhasil disimpan');
			redirect('admin/presensi/lihat_absensi/'.$pin.'/'.$id_pegawai);
	}

	function delete_shift($pin, $id_pegawai){
		//hapus semua shift dalam 1 bulan


		$tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');


		$periode = $tahun . '-' . $bulan;
        $periode = date('Y-m', strtotime($periode));

		$this->Presensi_model->deleteDataShift($id_pegawai, $periode);
		
		$this->session->set_flashdata('message','<strong>Success!!! </strong> Data shift telah dihapus');
		redirect('admin/presensi/lihat_absensi/'.$pin.'/'.$id_pegawai);
	}

	function edit_shift_kerja(){
		$tanggal      = $this->input->post('tanggal');
		$list_id    = $this->input->post('list_id');
		$id_pegawai   = $this->input->post('id_pegawai');
		$kode_shift   = $this->input->post('kode_shift');

		
		$data['tanggal'] = $tanggal;
		$data['id_pegawai'] = $id_pegawai;
		$data['list_id'] = $list_id;
		$data['kode_shift'] = $kode_shift;
		$data['data_shift_kerja']= $this->Presensi_model->getShiftKerja();

		$this->load->view('admin/presensi/list_edit_shift', $data);
	}

	function update_rekap_absensi(){
		$id_pegawai   = $this->input->post('id_pegawai');
		$data_post   = $this->input->post('data_post');
	     
		$tahun      = $this->session->userdata('periode_tahun');
		$bulan      = $this->session->userdata('periode_bulan');
		$periode 	= $tahun . '-' . $bulan;
		$periode    = date('Y-m', strtotime($periode));

		$cekRekap = $this->Presensi_model->cekDataRekapAbsensi($id_pegawai, $periode);
		if($cekRekap==0){
			//belum ada
			$this->Presensi_model->insertDataRekapAbsensi($id_pegawai, $periode, $data_post);
		}else{
			//udah ada
			$this->Presensi_model->updateDataRekapAbsensi($cekRekap , $data_post);
		}
		
		return true;

	}

	function delete_absensi_izin_sakit($id, $pin, $id_pegawai){

		$this->Presensi_model->deleteAbsenIzinSakit($id);
		$this->session->set_flashdata('message','<strong>Success!!! </strong> Data berhasil dihapus');
		redirect('admin/presensi/lihat_absensi/'.$pin.'/'.$id_pegawai);
	}

	function delete_absensi_dl($id, $pin, $id_pegawai){

		$this->Presensi_model->deleteAbsenDL($id);
		$this->session->set_flashdata('message','<strong>Success!!! </strong> Data berhasil dihapus');
			redirect('admin/presensi/lihat_absensi/'.$pin.'/'.$id_pegawai);
	}

	function import_absensi_pegawai(){

		$data_import   = $this->input->post('data_import');
		$dataParse     = explode("\n", $data_import);

		#print_array($dataParse);

		#$id_puskesmas = $this->session->userdata('id_puskesmas');
		$id_puskesmas = 1;

		for ($i = 0; $i < count($dataParse); $i++) {
			$dataRow = $dataParse[$i];
			$dataRaw = preg_replace('/\s/', '', $dataRow);
			$revString = strrev($dataRaw);

			#echo $revString;
			$revtime    = substr($revString, 3, 8);  // returns "1111"
			$revdate    = substr($revString, 11, 10);  // returns "1111"
			$revPin    = substr($revString, 21, 5);
			$revStatus    = substr($revString, 1, 1);

			$pin  =  strrev($revPin);
			$date =  strrev($revdate);
			$time =  strrev($revtime);
			$status =  strrev($revStatus);

			$dateTime = $date . ' ' . $time;
							
			$this->Presensi_model->insertImport($dateTime, $pin, $status);

		}



		echo 'import data berhasil';


	}

	function input_cuti_manual($pin, $id_pegawai){

		$tgl      = $this->input->post('tgl');
		$alasan   = $this->input->post('alasan');


		$this->Presensi_model->insertAbsenCuti($id_pegawai, $tgl, $alasan);
		
		$this->session->set_flashdata('message','<strong>Success!!! </strong> Data shift telah dihapus');
		redirect('admin/presensi/absensi_raw/'.$pin.'/'.$id_pegawai);

	}

	public function import_process()
	{
		$data_import   = $this->input->post('data_import');
		$dataParse     = explode("\n", $data_import);

		#print_array($dataParse);

		#$id_puskesmas = $this->session->userdata('id_puskesmas');
		$id_puskesmas = 1;

		for ($i = 0; $i < count($dataParse); $i++) {
			$dataRow = $dataParse[$i];
			$dataRaw = preg_replace('/\s/', '', $dataRow);
			$revString = strrev($dataRaw);

			#echo $revString;
			$revtime    = substr($revString, 3, 8);  // returns "1111"
			$revdate    = substr($revString, 11, 10);  // returns "1111"
			$revPin    = substr($revString, 21, 5);
			$revStatus    = substr($revString, 1, 1);

			$pin  =  strrev($revPin);
			$date =  strrev($revdate);
			$time =  strrev($revtime);
			$status =  strrev($revStatus);

			$dateTime = $date . ' ' . $time;
			
			$this->Presensi_model->insertDataAbsensiImport($dateTime, $pin, $status, $id_puskesmas);

		}

		echo '<span class="text-success"> <i class="fa fa-check "></i> &nbsp; ' . $i . ' Rows </strong> has been inserted</span>';

		echo '<br><br>
				<a href="' . base_url() . 'masteradmin/home/index">Back to home</a>';
	}

	function lihat_data_absensi_mesin(){
		
		$pin   = $this->input->post('pin');
		$id_pegawai   = $this->input->post('id_pegawai');
		$tahun     = $this->session->userdata('periode_tahun');
		$bulan     = $this->session->userdata('periode_bulan');

		$periode = $tahun.'-'.$bulan;
		$periode = date('Y-m', strtotime($periode));

		$detailPegawai = $this->Presensi_model->getDetPegawai($pin);
		$id_puskesmas  = $detailPegawai[0]->id_puskesmas;
		$shift  = $detailPegawai[0]->shift;


		if($id_puskesmas==6){
			//puskesmas kel Kalibaru
			if($shift==1){
				//klo dia shift berarti bidan RB
				$ket = 'RB';
			}else{
				// pegawai reguler di puskesmas
				$ket = '';
			}
		}else{
			$ket = '';
		}

	
		$ip_address = $this->Presensi_model->getIpaddressByPuskesmas($id_puskesmas, $ket);
		$getDataAbsensi = $this->Sinkron_model->getDataPresensi($ip_address,  $pin);

		

		echo '  <table  class="table table-sm table-center text-nowrap table-bordered">
		
				<tr>
					<th>Tanggal</th>  
					<th>Status</th>  
				</tr>';

		   

		for ($i=0; $i < count($getDataAbsensi); $i++) { 
			$stringAbsen  = strip_tags($getDataAbsensi[$i]);

			$tgl = substr($stringAbsen,4, 10);
			$thn_bulan = date('Y-m', strtotime($tgl));

			if($thn_bulan== $periode){

				$jamAbsen = substr($stringAbsen,15, 8);
				$status = substr($stringAbsen,24, 1);
				$datetime = $tgl.' &nbsp;&nbsp;&nbsp;&nbsp;'.$jamAbsen;

				$date = date('d', strtotime($tgl));
				if($date%2==0){
					$class="class='bg-info'";
				}else{
					$class="";
				}


				echo '<tr '.$class.'>
				
					   <td>'.$datetime.'</td>	
					   <td>'.$status .'</td>
					</tr>';

				
			}

			
		}


		echo '</table>';
	}

	function update_absensi(){


		$tahun     = $this->session->userdata('periode_tahun');
		$bulan     = $this->session->userdata('periode_bulan');
		
		$periode = $tahun.'-'.$bulan;
		$periode = date('Y-m', strtotime($periode));

		$pin   = $this->input->post('pin');
		$id_pegawai   = $this->input->post('id_pegawai');

		$detailPegawai = $this->Presensi_model->getDetPegawai($pin);
		$id_puskesmas  = $detailPegawai[0]->id_puskesmas;
		$shift  = $detailPegawai[0]->shift;


		if($id_puskesmas==6){
			//puskesmas kel Kalibaru
			if($shift==1){
				//klo dia shift berarti bidan RB
				$ket = 'RB';
			}else{
				// pegawai reguler di puskesmas
				$ket = '';
			}
		}else{
			$ket = '';
		}

	
		$ip_address = $this->Presensi_model->getIpaddressByPuskesmas($id_puskesmas, $ket);

		$getDataAbsensi = $this->Sinkron_model->getDataPresensi($ip_address,  $pin);
		#print_array($getDataAbsensi);

		for ($i=0; $i < count($getDataAbsensi); $i++) { 
			$stringAbsen  = strip_tags($getDataAbsensi[$i]);

			$tgl = substr($stringAbsen,4, 10);
			$thn_bulan = date('Y-m', strtotime($tgl));

			if($thn_bulan== $periode){

				$jamAbsen = substr($stringAbsen,15, 8);
				$status = substr($stringAbsen,24, 1);
				$datetime = $tgl.' '.$jamAbsen;

				$this->Presensi_model->insertAbsensi($datetime, $pin, $status);
			}

			
		}

		#echo $ip_address ;
		echo '<div class="alert alert-success">Data Absensi berhasil ditarik dari mesin absensi</div> <br>
		
		<a href="'.base_url().'admin/presensi/lihat_absensi/'.$pin.'/'.$id_pegawai.'" class="btn btn-info">Close</a>';
	
		#$this->session->set_flashdata('message','<strong>Success!!! </strong> Data berhasil dihapus');
		#redirect('admin/presensi/lihat_absensi/'.$pin.'/'.$id_pegawai);
	
	}


	function getDataCuti(){
		$url           = 'https://e-cuti.puskesmascilincing.id/cuti/test_api';
        $ch            = curl_init($url);

		$jsonData = array(
			'nip' => '1020',
			'data_cuti' => '3 hari'

		);

		//Encode the array into JSON.
		$jsonDataEncoded = json_encode($jsonData);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDataEncoded);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
		$result = curl_exec($ch);

		
		$obj = json_decode($result);

		print_array($obj);
	}


}