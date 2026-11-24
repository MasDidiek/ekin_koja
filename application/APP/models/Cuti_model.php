<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Cuti_model extends CI_Model
{
	function __construct()
	{
		parent::__construct();
		$this->db = $this->load->database('db_cuti', true); //database e-absensi
	}


	function cekCutiPegawai($id_pegawai){
		$sql ="SELECT * FROM ts_cuti WHERE id_pegawai = $id_pegawai  AND tgl_dari >= '2023-09-20' ORDER BY tgl_dari DESC";

		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;

    }


	function resetPass($nip){
		$new_pass = md5('123456');
		$this->db->where('nip', $nip);
		$this->db->set('password', $new_pass);
		$this->db->update('mst_pegawai');

		return true;
		
	}
	function getDataCutiPegawaiPerRumpun($rumpun, $ktu='', $status=0){

		if($ktu==''){
			$AND = "AND b.rumpun = '$rumpun' AND b.id_puskesmas = 1";
			
		}else{
			$AND = "";
		}

		if($status=='all'){
			$and_status = "";
		}else{
			$and_status = "AND status = $status";
		}
		

		$periode_bulan = $this->session->userdata('periode_bulan');
		$periode_tahun = $this->session->userdata('periode_tahun');
	
		$periode = $periode_tahun.'-'.$periode_bulan;
		$periode = date('Y-m', strtotime($periode));

		$where = "(tgl_dari like '$periode%' OR tgl_sampai like '$periode%')";
		

		$sql = "SELECT a.*, b.id_pegawai, b.nama, b.nip, b.jns_pegawai
		FROM `ts_cuti` a LEFT JOIN mst_pegawai b ON a.id_pegawai = b.id_pegawai 
		WHERE $where   $and_status  AND cek_pengganti = 1  $AND  ORDER BY tgl_dari DESC";

		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;

	}

	
	function getDataPegawaiPNS(){
		$sql = "SELECT a.*,  b.nama as jabatan FROM mst_pegawai a LEFT JOIN mst_jabatan b ON a.id_jabatan = b.id WHERE jns_pegawai = 'pns'";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;

	}


	function getDataCutiPegawaiKelurahan($id_puskesmas){
		$sql = "SELECT a.*, b.id_pegawai, b.nama, b.nip, b.jns_pegawai FROM ts_cuti a 
		LEFT JOIN mst_pegawai b ON a.id_pegawai = b.id_pegawai 
		WHERE tgl_dari >= '2023-01-01' AND b.id_puskesmas = $id_puskesmas AND b.jns_pegawai <> 'pns' AND status = 0 ORDER BY tgl_dari DESC ";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}


	function kalenderCuti($tgl, $id_puskesmas){
		$sql = "SELECT a.id AS id_cuti, a.tgl_dari, a.tgl_sampai, b.nama,b.id_puskesmas FROM `ts_cuti` a 
		LEFT JOIN mst_pegawai b ON a.id_pegawai = b.id_pegawai 
		WHERE '$tgl' BETWEEN tgl_dari 
		AND tgl_sampai AND a.status < 2 AND b.id_puskesmas= $id_puskesmas";
		$qry = $this->db->query($sql);
		$row = $qry->result();


		return $row;
	}

	function getCutiPertanggal($tgl, $id_puskesmas){
		$sql = "SELECT a.id AS id_cuti, a.tgl_dari, a.tgl_sampai, a.hari_cuti, b.nama, b.id_puskesmas, a.alasan_cuti, a.status
		FROM `ts_cuti` a 
		LEFT JOIN mst_pegawai b ON a.id_pegawai = b.id_pegawai 
		WHERE '$tgl' BETWEEN tgl_dari 
		AND tgl_sampai AND a.status < 2 AND b.id_puskesmas= $id_puskesmas";
		$qry = $this->db->query($sql);
		$row = $qry->result();


		return $row;
	}

	function updateDataPegawai($nip){
		$tgl_lahir 	  = $this->input->post('tgl_lahir');
		$data = array(
			'nama'   => $this->input->post('nama'),
			'nrk' =>  $this->input->post('nrk'),
			'rumpun' =>  $this->input->post('rumpun_kerja'),
			'id_puskesmas' =>  $this->input->post('id_puskesmas'),
			'id_jabatan' =>  $this->input->post('id_jabatan'),
			'jns_jam_kerja' =>  $this->input->post('jam_kerja'),
			'no_hp' =>  $this->input->post('no_hp'),
			'id_pj' =>  $this->input->post('id_pj'),
			'no_rekening' =>  $this->input->post('no_rekening'),
			'npwp' =>  $this->input->post('npwp'),
			'no_ktp' =>  $this->input->post('no_ktp'),
			'email' =>  $this->input->post('email'),
			'jurusan' =>  $this->input->post('jurusan'),
			'nama_sekolah' =>  $this->input->post('nama_sekolah'),
			'kota_lahir' =>  $this->input->post('kota_lahir'),
			'tgl_lahir' =>  format_db($tgl_lahir),
			'alamat' =>  $this->input->post('alamat_ktp'),
			'alamat_domisili' =>  $this->input->post('alamat_domisili'),

		);

		// print_array($data);
		// exit;

		$this->db->where('nip', $nip);
		$this->db->update('mst_pegawai', $data);
		return true;
	}
	
	function doLoginPegawaiCuti($nip, $password){

		$qry = $this->db->get_where('mst_pegawai', array('nip' => $nip, 'password' => $password));
		$row = $qry->result();

		if (!empty($row)) {
			$usergroup = $row[0]->usergroup;
			$newdata = array(
				'id_pegawai'   => $row[0]->id_pegawai,
				'id_user'   => $row[0]->id_pegawai,
				'nip'   => $row[0]->nip,
				'nama'   => $row[0]->nama,
				'usergroup'  => $row[0]->usergroup,
				'id_puskesmas'  => $row[0]->id_puskesmas,
				'update_absen'  => true,
				'logged_in'  => TRUE,
				'periode_bulan'  => date('m'),
				'periode_tahun'  => date('Y'),

			);

			$this->session->set_userdata($newdata);
			return true;
		}else{
			return false;
		}
	}

	
	public function getDetailPegawai($id_pegawai)
	{
	  $qry = $this->db->get_where('mst_pegawai', array('id_pegawai' => $id_pegawai));
	  $row = $qry->result();
	  return $row;
	}
  

	public function getDetailCuti($id_cuti)
	{
	  $qry = $this->db->get_where('ts_cuti', array('id' => $id_cuti));
	  $row = $qry->result();
	  return $row;
	}
  
	public function updateStatusCuti($id_cuti, $status)
    {
        $this->db->where('id', $id_cuti);
        $this->db->set('status', $status);
        $this->db->update('ts_cuti');

        $this->db->where('id_cuti', $id_cuti);
        $this->db->set('status', $status);
        $this->db->update('ts_cuti_detail');
        return true;
    }



	

	function updateSisaCuti($id_pegawai,  $sisa_cuti_2022, $sisa_cuti_2023, $piket_cuber){
		
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->set('sisa_cuti_2022', $sisa_cuti_2022);
		$this->db->set('sisa_cuti_2023', $sisa_cuti_2023);
		$this->db->set('piket_cuber', $piket_cuber);
		$this->db->update('mst_pegawai');

		return true;
	}
	
	function getCutiPegawaiPending($id_pegawai){
		$sql ="SELECT a.*, b.nama, b.nip, jns_pegawai
		FROM ts_cuti  a LEFT JOIN mst_pegawai b  ON a.id_pegawai = b.id_pegawai 
		WHERE  status = 0  AND a.id_pegawai = $id_pegawai ORDER BY tgl_dari ASC";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}



	#status 1  =  menunggu ACC atasan langsung, kapus kel, kasatpel
	function getCutiPegawaiStatus1($id_pegawai){
		$sql ="SELECT a.*, b.nama, b.nip, jns_pegawai
		FROM ts_cuti  a LEFT JOIN mst_pegawai b  ON a.id_pegawai = b.id_pegawai 
		WHERE  status = 0  AND a.id_pegawai = $id_pegawai ORDER BY tgl_dari ASC";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	}


	function dataCutiPegawai(){
		$sql ="SELECT a.*, b.nama, b.nip, jns_pegawai
		FROM ts_cuti  a LEFT JOIN mst_pegawai b  ON a.id_pegawai = b.id_pegawai 
		WHERE  tgl_dari >= '2023-08-01' AND tgl_sampai <= '2023-09-30' ORDER BY tgl_dari ASC";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;

    }

	function getPegawaiByID($id_pegawai)
	{
  
	  $sql = "SELECT a.*,  b.nama as jabatan FROM mst_pegawai a LEFT JOIN mst_jabatan b ON a.id_jabatan = b.id WHERE a.id_pegawai = '$id_pegawai'";
  
	  $qry = $this->db->query($sql);
	  $row = $qry->result();
	  return $row;
	}


	function getDataPegawaiPNSPerpuskesmas($id_puskesmas){
		$qry = $this->db->get_where('mst_pegawai', array('id_puskesmas'=> $id_puskesmas, 'jns_pegawai'=> 'pns'));
		$row = $qry->result();
		return $row;
	}

	#SELECT nama, nip FROM `mst_pegawai` WHERE id_puskesmas = 6 AND jns_pegawai = 'pns' ORDER BY `id_pegawai` ASC 

	
	function  getMyCuti($id_pegawai){
		$this->db->order_by('tgl_dari', 'DESC');
		$this->db->where('id_pegawai', $id_pegawai);
		$qry = $this->db->get('ts_cuti');
		$row = $qry->result();
		return $row;
	}


	function  getDataEditPegawai($id_pegawai){
		$this->db->where('id_pegawai', $id_pegawai);
		$qry = $this->db->get('mst_pegawai');
		$row = $qry->result();
		return $row;
	}

	function updatePhotoProfile($id_pegawai, $ImageName_db){
			$this->db->where('id_pegawai', $id_pegawai);
			$this->db->set('photo_profile', $ImageName_db);
			$this->db->update('mst_pegawai');

			return true;
	}

	function getDetailPegawaiByNIP($nip){
	
		$this->db->where('nip', $nip);
		$qry = $this->db->get('mst_pegawai');
		$row = $qry->result();
		return $row;
	}

	function getIdPegawaiByPIN($pin){
		$sql = "SELECT id_pegawai FROM mst_pegawai WHERE nip like '%$pin' AND jns_pegawai = 'non_pns'";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		$id_pegawai = $row[0]->id_pegawai;
		 return $id_pegawai;

	}

	
	function getLogCutiByIdCuti($id_cuti){
		$this->db->where('id_cuti', $id_cuti);
        $qry = $this->db->get('log_cuti');
        $row = $qry->result();

        return $row;
    }

	function getLogCuti($id_pegawai, $tahun){
        $sql = "SELECT * FROM log_cuti WHERE id_pegawai = $id_pegawai AND kode_jns_cuti like 'TAHUNAN'";
        $qry = $this->db->query($sql);
        $row = $qry->result();

        return $row;
    }

	
	
	function getLogSisaCuti($id_pegawai){
        $sql = "SELECT * FROM log_cuti WHERE id_pegawai = $id_pegawai AND kode_jns_cuti = 'SISACUTI'";
        $qry = $this->db->query($sql);
        $row = $qry->result();

        return $row;
    }


	
	function getLogCuber($id_pegawai){
        $sql = "SELECT * FROM log_cuti WHERE id_pegawai = $id_pegawai AND kode_jns_cuti = 'CUBER'";
        $qry = $this->db->query($sql);
        $row = $qry->result();

        return $row;
    }


	function getDataDetailCuti($id_cuti){
		$sql = "SELECT a.*, b.nama as nama_pengganti, b.nip as nip_pengganti
		FROM ts_cuti a  LEFT JOIN mst_pegawai b ON a.id_pengganti  = b.id_pegawai WHERE a.id  = $id_cuti";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;

	}

	function getListHariCuti($id_cuti){
		$this->db->where('id_cuti', $id_cuti);
		$qry = $this->db->get('ts_cuti_detail');
		$row = $qry->result();
		return $row;
	}


	public function getHariCuti($datediff, $start_date)
	{
		
		  $countDateCuti = 0;
		  $arrayHariCuti = array(format_db($start_date));
		  $initDate      = $start_date;

		
	
		  
		   for($a=0; $a < $datediff; $a++){
			  $newDate = addDaysToDate($initDate, 1);
			
			  $hari_ke = formatDayOfWeek($newDate);
			  
			  $cekhariLibur = $this->cekHariLiburNasional($newDate);
			  
			  if($hari_ke < 6){
				  
					
					  if($cekhariLibur==false){
						  $countDateCuti   =  $countDateCuti + 1;
						  $arrayHariCuti[] = $newDate;
					  }
			  }
			
			  $initDate = $newDate;
		 }
		 
			#countDatecuti dimulai sehari dari tanggal cuti dari, jadi harus tambah dengan tanggal awal cuti agar tgl awal cuti juga dihitung sebagai hari cuti
		   $jumlah_hari_cuti = $countDateCuti+1;

		   return array($jumlah_hari_cuti, $arrayHariCuti);
	}

	public function cekHariLiburNasional($tgl)
	{
	  $qry = $this->db->get_where('mst_hari_libur', array('tanggal' => $tgl));
	  $num = $qry->num_rows();

	  #print_array($qry->result());
  
	  if ($num == 0) {
		return false;
	  } else {
		return true;
	  }
	}

	function updateStatusPenggantiCuti($id_cuti, $status){

		$this->db->where('id', $id_cuti);
		$this->db->set('cek_pengganti',  $status);
		$this->db->set('tgl_cek', date('Y-m-d'));
		$this->db->update('ts_cuti');

		return true;
	}


	public function search_pegawai($keyword) {
		$sql = "SELECT id_pegawai, nama FROM mst_pegawai WHERE nama like '%$keyword%'";
        $qry = $this->db->query($sql);
        $row = $qry->result();

		return $row;
	}


	function getPenggantiCuti($id_pengganti){
		$qry = $this->db->get_where('ts_cuti', array('cek_pengganti'=> 0, 'id_pengganti' => $id_pengganti, 'status'=>0));
		$row = $qry->result();

		return $row;

	}

	
	function getDokumenSipStr($nip, $jns_dokumen='SIP'){
		$qry = $this->db->get_where('tbl_sip_str', array('nip'=> $nip, 'jns_dokumen' => $jns_dokumen));
		$row = $qry->result();

		return $row;

	}

	function deleteLogCuti($id_cuti){
		$this->db->where('id_cuti', $id_cuti);
		$this->db->delete('log_cuti');
		return true;
	}

	function rollBackSisaCuti($id_pegawai, $colm, $jmlh){
		$sql = "update mst_pegawai set $colm = $colm + '$jmlh' where id_pegawai = '$id_pegawai'";
		$qry = $this->db->query($sql);
		return true;

	}


	function getDataSipStr($id){
		$qry = $this->db->get_where('tbl_sip_str', array('id'=> $id));
		$row = $qry->result();

		return $row;
	}


	function deleteDataSipStr($id){
		$this->db->where('id', $id);
		$this->db->delete('tbl_sip_str');
		return true;
	}

	function deleteListHariCuti($id_cuti){

		$this->db->where('id_cuti', $id_cuti);
		$this->db->delete('ts_cuti_detail');
		return true;
	}

	function updateSisaCutiByNip($nip, $jumlah, $colm){

		$this->db->where('nip', $nip);
		$this->db->set($colm, $jumlah);
		$this->db->update('mst_pegawai');

		return true;

	}


	function updateDataCuti($id_cuti, $data){

		$this->db->where('id', $id_cuti);
		$this->db->update('ts_cuti', $data);

		return true;

	}
	
	function getPegawaiIDByName($nama)
	{
  
	  $sql = "SELECT id_pegawai FROM mst_pegawai WHERE nama = '$nama'";
	  $qry = $this->db->query($sql);
	  $row = $qry->result();

	  if(!empty($row)){
		return $row[0]->id_pegawai;
	  }else{
         return 0;
	  }
	 
	 
	}

	function insertDokumenStr($nip, $db_nama){

		$tgl_terbit = $this->input->post('tgl_terbit');
		$tgl_akhir = $this->input->post('tgl_exp');

		$dataInsert = array(
			'nip' => $nip,
			'jns_dokumen' => $this->input->post('jns_dokumen'),
			'no_dokumen'  => $this->input->post('no_sip_str'),
			'tgl_upload'  => date('Y-m-d H:i:s'),
			'tgl_terbit'  => format_db($tgl_terbit),
			'tgl_akhir'   => format_db($tgl_akhir),
			'file_pdf'       => $db_nama
		);


	   $this->db->insert('tbl_sip_str', $dataInsert);
	   return true;
	}

	function insertCuti($id_pegawai, $str_tugas){
		$tgl_dari       = $this->session->userdata('start_date');
		$tgl_sampai     = $this->session->userdata('end_date');

		$dataInsert = array(
			'tgl' => date('Y-m-d'),
			'jns_cuti' => $this->session->userdata('jns_cuti'),
			'id_pegawai' => $id_pegawai,
			'alasan_cuti' => $this->session->userdata('alasan_cuti'),
			'tgl_dari' => format_db($tgl_dari),
			'tgl_sampai' => format_db($tgl_sampai),
			'alamat_cuti' => $this->session->userdata('alamat'),
			'no_tlp' => $this->session->userdata('tlp'),
			'hari_cuti' => $this->session->userdata('jumlah_hari_cuti'),
			'status' => 0,
			'id_pengganti' => $this->session->userdata('id_pengganti'),
			'delegasi_tugas' => $str_tugas
		);

	   $this->db->insert('ts_cuti', $dataInsert);

	   return true;
	}


	function approvePengajuanCuti($status, $id_cuti){
		if($status==1){
			//disetujui
			$alasan_tolak = '';
			$alasan_tangguh = '';
			$status_utama = 0;
		}else if($status==2){
			//ditolak
			$alasan_tolak = $this->input->post('alasan_tolak');
			$alasan_tangguh = '';
			$status_utama = 2;
		}else{
			//ditangguhkan
			$alasan_tangguh = $this->input->post('alasan_tangguh');
			$alasan_tolak = '';
			$status_utama = 2;

		}

		
        $data = array(
            'check_kapuskel' => $status,
            'tgl_check' => date('Y-m-d'),
			'alasan_tolak' => $alasan_tolak,
			'alasan_penangguhan' => $alasan_tangguh,
            'status' => $status_utama 

        );

		$this->db->where('id', $id_cuti);
		$this->db->update('ts_cuti', $data);

		return true;


	}

	
	function approvePengajuanCutiKTU($status, $id_cuti){


		if($status==1){
			//disetujui
			$alasan_tolak = '';
			$alasan_tangguh = '';
			$status_utama = 1;

			$detail_cuti = $this->Cuti_model->getDetailCuti($id_cuti);
			$id_pegawai = $detail_cuti[0]->id_pegawai;
			$jumlah_hari_cuti = $detail_cuti[0]->hari_cuti;
			$this->processPotongCuti($id_pegawai, $jumlah_hari_cuti, $id_cuti);
			$this->insertUpdateApprovalCuti($id_cuti);



				
			$data = array(
				'check_kapuskel' => 1,
				'tgl_check' => date('Y-m-d H:i:s'),
				'check_kapuskec' => 1,
				'tgl_check2' => date('Y-m-d H:i:s'),
				'check_ktu' => 1,
				'tgl_check_ktu' => date('Y-m-d'),
				'alasan_tolak' => '',
				'alasan_penangguhan' =>  '',
				'status' => 1 
	
			);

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


		}else{
			//ditangguhkan
			$alasan_tangguh = $this->input->post('alasan');
			$alasan_tolak = $this->input->post('alasan');
			$status_utama = 2;

				
			$data = array(
				'check_ktu' => $status,
				'tgl_check_ktu' => date('Y-m-d'),
				'alasan_tolak' => $alasan_tolak,
				'alasan_penangguhan' => $alasan_tangguh,
				'status' => 1 
	
			);
	

		}

	

		$this->db->where('id', $id_cuti);
		$this->db->update('ts_cuti', $data);

		return true;


	}


	function insertUpdateApprovalCuti($id_cuti){
	
		$nip   = $this->session->userdata('nip');
		$detailPegawai = $this->getDetailPegawaiByNIP($nip);
		$nama = $detailPegawai[0]->nama;

	
			$arrayLogCuti = array(
				'id_cuti'       => $id_cuti,
				'nama_atasan'   => '', // jumlah hari yang terpakai
				'nip_atasan' => '', //SISACUTI,  sisa  hak cuti tahun 2022
				'nama_ktu'    => $nama, 
				'nip_ktu' => $nip,
				'nama_kapuskec' => NAMA_KAPUS,
				'nip_kapuskec' => NIP_KAPUS
				
	
			);
	
			$this->db->insert('ts_cuti_approval', $arrayLogCuti);

			return true;

	}


	function getSisaCutiPegawai($id_pegawai){
        $this->db->select('sisa_cuti_2022, sisa_cuti_2023, piket_cuber');
        $this->db->where('id_pegawai', $id_pegawai);
        $qry = $this->db->get('mst_pegawai');
        $row = $qry->result();
        return $row;

    }

	function processPotongCuti($id_pegawai, $jumlah_hari_cuti, $id_cuti){
        
        $cutiPegawai  = $this->getSisaCutiPegawai($id_pegawai);
        $sisa_cuti_n  = $cutiPegawai[0]->sisa_cuti_2022;
        $sisa_cuti_n1 = $cutiPegawai[0]->sisa_cuti_2023;
        $piket_cuber  = $cutiPegawai[0]->piket_cuber;
      
        
          if($piket_cuber != 0){
            //gunakan piket cuber dulu
            $log_cuti  = 'menggunakan penggantian piket cuti bersama ';
            #cuti piket cuber = 1. 5-1 = 4, kurang 4 hari ambil dari cuti tahunan
            $sisa_cuber = $piket_cuber-$jumlah_hari_cuti;
 
            if($sisa_cuber < 0){
                //misal -1, -2  #ambil selisihnya ke sisa cuti tahun lalu
                 $sisa_piket_cuber = 0;
                 $this->insertLogCuti($id_pegawai, $id_cuti, $piket_cuber, 'CUBER', $log_cuti);
                 $use_cuti = abs($sisa_cuber);
                  
                 if($sisa_cuti_n < 1){
                     #ga punya sisa cuti tahun lalu, pake cuti tahun ini, #echo 'ga ada sisa cuti tahun lalu';
                     #merubah nilai min (-) jadi positif(+), untuk input log jmlah cuti yang digunakan
                    
                    $ket = 'menggunakan sisa cuti tahun 2023';
                    $this->insertLogCuti($id_pegawai, $id_cuti, $use_cuti, 'TAHUNAN', $ket);
               
                      $sisa_cuti = $sisa_cuti_n1+$sisa_cuber; //sisa cuti tahun 2023

                      $array_update = array(
                        'sisa_cuti_2023' => $sisa_cuti,
                        'piket_cuber' => 0
                        );
                        
                      $this->db->where('id_pegawai', $id_pegawai);
                      $this->db->update('mst_pegawai', $array_update);
                             
                 }else{
                    $ket = 'menggunakan sisa cuti tahun 2022';
                    $this->insertLogCuti($id_pegawai, $id_cuti, $use_cuti, 'SISACUTI', $ket);
                    $sisa_cuti = $sisa_cuti_n+$sisa_cuber; //sisa cuti tahun 2023

                    $array_update = array(
                        'sisa_cuti_2022' => $sisa_cuti,
                        'piket_cuber' => 0
                       );
                        
                    $this->db->where('id_pegawai', $id_pegawai);
                    $this->db->update('mst_pegawai', $array_update);

                 }

                 return true;
                
            }else if($sisa_cuber == 0){
                //jumlah hari pengajuan cuti = sisa cuti bersama
                $log_cuti  = 'menggunakan penggantian piket cuti bersama';
                $this->insertLogCuti($id_pegawai, $id_cuti, $jumlah_hari_cuti, 'CUBER', $log_cuti);
                
                $this->db->where('id_pegawai', $id_pegawai);
                $this->db->set('piket_cuber', 0);
                $this->db->update('mst_pegawai');
                
                return true;
            }else{
                
            }
        }else{
            //tidak punya piket cuber

            if($sisa_cuti_n < 1){
                #ga punya sisa cuti tahun lalu, pake cuti tahun ini, #echo 'ga ada sisa cuti tahun lalu';
                #merubah nilai min (-) jadi positif(+), untuk input log jmlah cuti yang digunakan
               
               $ket = 'menggunakan sisa cuti tahun 2023';
               $this->insertLogCuti($id_pegawai, $id_cuti, $jumlah_hari_cuti, 'TAHUNAN', $ket);
          
                 $sisa_cuti = $sisa_cuti_n1-$jumlah_hari_cuti; //sisa cuti tahun 2023

                 $array_update = array(
                   'sisa_cuti_2023' => $sisa_cuti,
                   'piket_cuber' => 0
                   );
                   
                 $this->db->where('id_pegawai', $id_pegawai);
                 $this->db->update('mst_pegawai', $array_update);
                        
            }else{
               $ket = 'menggunakan sisa cuti tahun 2022';
               $this->insertLogCuti($id_pegawai, $id_cuti, $jumlah_hari_cuti, 'SISACUTI', $ket);
               $sisa_cuti = $sisa_cuti_n-$jumlah_hari_cuti; //sisa cuti tahun 2023

               $array_update = array(
                   'sisa_cuti_2022' => $sisa_cuti,
                   'piket_cuber' => 0
                  );
                   
               $this->db->where('id_pegawai', $id_pegawai);
               $this->db->update('mst_pegawai', $array_update);

            }

            return true;
           
        }
        

    }
    
    
    
    
    function insertLogCuti($id_pegawai, $id_cuti, $jumlah_hari_cuti, $kode_jns_cuti, $keterangan){
            $arrayLogCuti = array(
                        'id_pegawai'    => $id_pegawai,
                        'id_cuti'       => $id_cuti,
                        'jumlah_hari'   => $jumlah_hari_cuti, // jumlah hari yang terpakai
                        'kode_jns_cuti' => $kode_jns_cuti, //SISACUTI,  sisa  hak cuti tahun 2022
                        'keterangan'    => $keterangan, 
                        'created_at'    => date('Y-m-d H:i:s'),
            
                    );
            
            $this->db->insert('log_cuti', $arrayLogCuti);
            
            return true;
    }

	function insertDetailCuti($id_cuti, $id_pegawai, $cuti_date)
    {
        $dataDetailCuti = array(
            'id_cuti' => $id_cuti,
            'id_pegawai' => $id_pegawai,
            'tanggal' => format_db($cuti_date),
            'status' => 0

        );

        $this->db->insert('ts_cuti_detail', $dataDetailCuti);

        return true;
    }


	public function getLastIdCuti()
    {
        $this->db->select('id');
        $this->db->order_by('id', 'DESC');
        $qry = $this->db->get('ts_cuti', 1, 0);
        $row = $qry->result();

        if (!empty($row)) {
            $last_id = $row[0]->id;
        } else {
            $last_id = 1;
        }

        return $last_id;
    }

  
	
}