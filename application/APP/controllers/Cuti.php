<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Cuti extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Ekin_model');
		//$this->db = $this->load->database('ekin', true);
		$this->load->model('master_model');
		$this->load->model('Absensi_model');
		$this->load->model('Pegawai_model');
		$this->load->model('Cuti_model');
		$this->Ekin_model->cekSessionLogin();
	}

	function index($id_validator = 0)
	{
		#print_array($this->session->userdata);
		$id_pegawai   = $this->session->userdata('id_pegawai');
		$nip   = $this->session->userdata('nip');

		$usergroup = $this->session->userdata('usergroup');
		if($usergroup==6){
			 //pegawai PNS sebagai user
			$data['detailPegawai'] = $this->Cuti_model->getDataEditPegawai($id_pegawai);
			$data['pengganti'] = $this->Cuti_model->getPenggantiCuti($id_pegawai);
		}else{
			//user PNS segabai validator
			$detailPegawai = $this->Cuti_model->getDetailPegawaiByNIP($nip);
			$id_pegawai = $detailPegawai[0]->id_pegawai;

			$this->session->set_userdata('id_pegawai', $id_pegawai);
			$data['pengganti'] = $this->Cuti_model->getPenggantiCuti($id_pegawai);
			
			
			$data['detailPegawai'] = $detailPegawai ;
			
		}


		$data['riwayat_cuti']  = $this->Cuti_model->getMyCuti($id_pegawai);
		$data['my_cuti']  = $this->Cuti_model->getCutiPegawaiPending($id_pegawai);
		$this->load->view('cuti/main', $data);
	}

	
    function my_cuti($case=''){

	
		$id_pegawai   = $this->session->userdata('id_user');
		$nip   = $this->session->userdata('nip');
		#print_array($this->session->userdata);
		$data['detail_pegawai']   	= $this->Pegawai_model->getDetailDataPegawai($id_pegawai);
		$detail_pegawai_cuti = $this->Cuti_model->getDetailPegawaiByNIP($nip); //cuti

		$id_pegawai_cuti = $detail_pegawai_cuti[0]->id_pegawai;
		$data['detailPegawai'] = $detail_pegawai_cuti;
		$data['dataLog'] = $this->Cuti_model->getLogCuti($id_pegawai_cuti, $case);
		
        $this->load->view('cuti/my_cuti', $data);
    }


	function pengajuan_cuti(){

		$id_pegawai   = $this->session->userdata('id_user');
		$nip   = $this->session->userdata('nip');
		$data['detail_pegawai']   	= $this->Pegawai_model->getDetailDataPegawai($id_pegawai);
		$detail_pegawai_cuti = $this->Cuti_model->getDetailPegawaiByNIP($nip); //cuti

		$id_pegawai_cuti = $detail_pegawai_cuti[0]->id_pegawai;
		$data['detailPegawai'] = $detail_pegawai_cuti;
		$data['my_cuti']  = $this->Cuti_model->getMyCuti($id_pegawai_cuti);

        $this->load->view('cuti/pengajuan_cuti', $data);
	}

	function log_cuti($case){

		$nip        = $this->session->userdata('nip');
		$usergroup  = $this->session->userdata('usergroup');
		$detail_pegawai_cuti = $this->Cuti_model->getDetailPegawaiByNIP($nip);

		 if($usergroup==6){
			//pegawai PNS
			$id_pegawai   = $this->session->userdata('id_user');
		  }else if($usergroup==3){
			//ktu , kasatpel. kapuskel
			$id_pegawai = $detail_pegawai_cuti[0]->id_pegawai;
		  }else if($usergroup==7){
			//pegawai non PNS
			#print_array($detail_pegawai_cuti );
			$id_pegawai = $detail_pegawai_cuti[0]->id_pegawai;
		  }



		  if($case=='sisacuti'){
			$data['log_cuti']  = $this->Cuti_model->getLogSisaCuti($id_pegawai);
			$data['title_cuti'] = 'Sisa Cuti Tahun Lalu';
		}else if($case=='cuber'){
			$data['log_cuti']  = $this->Cuti_model->getLogCuber($id_pegawai);
			$data['title_cuti'] = 'Piket Cuti Bersama';
		}else{
			$data['log_cuti']  = $this->Cuti_model->getLogCuti($id_pegawai, $case);
			$data['title_cuti'] = 'Cuti Tahun 2023';
		}

		$data['detail_pegawai']  = $detail_pegawai_cuti;
		
		$this->load->view('cuti/sisa_cuti', $data);

	}


	function sisa_cuti($case){

		$nip        = $this->session->userdata('nip');
		$usergroup  = $this->session->userdata('usergroup');
		$detail_pegawai_cuti = $this->Cuti_model->getDetailPegawaiByNIP($nip);
		

		 if($usergroup==6){
			//pegawai PNS
			$id_pegawai   = $this->session->userdata('id_user');
		  }else if($usergroup==3){
			//ktu , kasatpel. kapuskel
			$id_pegawai = $detail_pegawai_cuti[0]->id_pegawai;
		  }else if($usergroup==7){
			//pegawai non PNS
			#print_array($detail_pegawai_cuti );
			$id_pegawai = $detail_pegawai_cuti[0]->id_pegawai;
		  }
		  

		
		if($case=='sisacuti'){
			$data['log_cuti']  = $this->Cuti_model->getLogSisaCuti($id_pegawai);
			$data['title_cuti'] = 'Sisa Cuti Tahun Lalu';
		}else if($case=='cuber'){
			$data['log_cuti']  = $this->Cuti_model->getLogCuber($id_pegawai);
			$data['title_cuti'] = 'Piket Cuti Bersama';
		}else{
			$data['log_cuti']  = $this->Cuti_model->getLogCuti($id_pegawai, $case);
			$data['title_cuti'] = 'Cuti Tahun 2023';
		}


		$data['detail_pegawai']  = $detail_pegawai_cuti;
		
		$this->load->view('cuti/sisa_cuti', $data);
	}







	function check_date(){
		#print_array($this->input->post());
		$start_date     = $this->input->post('start_date');
		$end_date     = $this->input->post('end_date');
		$jns_cuti     = $this->input->post('jns_cuti');

		#print_array($this->session->userdata);

		$date1 = strtotime($start_date);
		$date2 = strtotime($end_date);
		$this->session->set_userdata($this->input->post());


		$nip   = $this->session->userdata('nip');
		$detail_pegawai_cuti = $this->Cuti_model->getDetailPegawaiByNIP($nip); //cuti
		$id_pegawai      = $detail_pegawai_cuti[0]->id_pegawai;
		$jns_pegawai     = $detail_pegawai_cuti[0]->jns_pegawai;
		$jam_kerja       = $detail_pegawai_cuti[0]->jns_jam_kerja;
		$sisa_cuti_2022  = $detail_pegawai_cuti[0]->sisa_cuti_2022;
		$sisa_cuti_2023  = $detail_pegawai_cuti[0]->sisa_cuti_2023;
		$piket_cuber     = $detail_pegawai_cuti[0]->piket_cuber;

		$total = $sisa_cuti_2022+$sisa_cuti_2023+$piket_cuber;

		#print_array($detail_pegawai_cuti);
		
		$today = date('Y-m-d');

		$diff = dateDifference(format_db($start_date), $today);

		//klo pengajuan cuti untuk tanggal kedepannya maka tidak ada masalah
		if ($start_date > $today  ) {
			$diff = 0;
		}

	
	
		if($diff > 30){
				$this->session->set_flashdata('message_error','<div class="alert alert-danger"><strong><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-exclamation-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
						<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
						<path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
						<path d="M12 9v4"></path>
						<path d="M12 16v.01"></path>
					</svg> </strong>Maksimal pengajuan cuti adalah 14 hari dari tanggal hari ini!</div>');

			

				if($jns_pegawai=='pns'){
					redirect('cuti/index');
				}else{
					redirect('cuti/pengajuan_cuti');
				}
		}


		if($date2 < $date1){
			$this->session->set_flashdata('message_error','<div class="alert alert-danger"><strong><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-exclamation-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
					<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
					<path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
					<path d="M12 9v4"></path>
					<path d="M12 16v.01"></path>
				</svg> </strong>Tanggal tidak valid, periksa kembali tanggal cuti</div>');

		redirect('cuti/pengajuan_cuti_step2');
		
			
		}else{

		
			$datediff     = dateDifference($start_date, $end_date);

		

			if($jns_cuti != 3){

			
      
				if($jam_kerja == 'reg'){
					//jika pegawai jam kerja regular, bukan shift, jns_cuti != 3  = selain cuti cuti melahirkan
					if($jns_cuti !=3){
						$data_cuti = $this->Cuti_model->getHariCuti($datediff,$start_date );
						$jumlh_hari_cuti = $data_cuti[0];
						$list_hari_cuti  = $data_cuti[1];
					}else{
						
						$countDateCuti = 0;
						$arrayHariCuti = array(format_db($tgl_dari));
						$initDate      =$start_date ;
						
						 for($a=0; $a < $datediff; $a++){
							$newDate = addDaysToDate($initDate, 1);
							$countDateCuti   =  $countDateCuti + 1;
							$arrayHariCuti[] = $newDate;
							
							$initDate = $newDate;
						 }
					   
					   
						$list_hari_cuti  = $arrayHariCuti;
						$jumlh_hari_cuti = $countDateCuti +1;
						
					}
				}else{
					   //klo shift2an jam kerjanya
						$countDateCuti = 0;
						$arrayHariCuti = array(format_db($start_date));
						$initDate      =$start_date ;
						
						 for($a=0; $a < $datediff; $a++){
							$newDate = addDaysToDate($initDate, 1);
							$countDateCuti   =  $countDateCuti + 1;
							$arrayHariCuti[] = $newDate;
							
							$initDate = $newDate;
						 }
					   
					   
						$list_hari_cuti  = $arrayHariCuti;
						$jumlh_hari_cuti = $countDateCuti +1;
				   
				   
				}

			
			}else{
				$countDateCuti = 0;
				$arrayHariCuti = array(format_db($start_date));
				$initDate      =$start_date ;
				
				 for($a=0; $a < $datediff; $a++){
					$newDate = addDaysToDate($initDate, 1);
					$countDateCuti   =  $countDateCuti + 1;
					$arrayHariCuti[] = $newDate;
					
					$initDate = $newDate;
				 }
			   
			   
				$list_hari_cuti  = $arrayHariCuti;
				$jumlh_hari_cuti = $countDateCuti +1;
			}
	
			$new_session = array(
				'tgl_dari' =>$start_date ,
				'tgl_sampai' => $tgl_sampai,
				'jns_cuti' => $jns_cuti,
				'jumlah_hari_cuti' => $jumlh_hari_cuti,
				'list_hari_cuti' => $list_hari_cuti
			);
	
		   $this->session->set_userdata($new_session);


				
				if($total <  $jumlh_hari_cuti){
					$this->session->set_flashdata('message_error','<div class="alert alert-danger"><strong><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-exclamation-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
							<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
							<path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
							<path d="M12 9v4"></path>
							<path d="M12 16v.01"></path>
						</svg> </strong>Sisa cuti tidak mencukupi</div>');

				
				}



		   redirect('cuti/pengajuan_cuti_step2');

		//    if($jns_pegawai=='pns'){
		// 	redirect('cuti/pengajuan_cuti_step2');
		// }else{
		// 	redirect('cuti/pengajuan_cuti_step2_nonpns');
		// }
			
		}


	}


	function pengajuan_cuti_step2(){
		$this->load->view('cuti/pengajuan_cuti_step2');
	}

	function pengajuan_cuti_step2_nonpns(){
		$id_pegawai   = $this->session->userdata('id_user');
		$nip   = $this->session->userdata('nip');
		$data['detail_pegawai']   	= $this->Pegawai_model->getDetailDataPegawai($id_pegawai);
		$detail_pegawai_cuti = $this->Cuti_model->getDetailPegawaiByNIP($nip); //cuti

		$id_pegawai_cuti = $detail_pegawai_cuti[0]->id_pegawai;
		$data['detailPegawai'] = $detail_pegawai_cuti;
		$this->load->view('cuti/pengajuan_cuti_step2', $data);
	}


	

	public function search_pegawai()
    {
        $keyword = $this->input->post('keyword');

        echo '<script>


                $(".choose_pegawai").click(function() {
                    var data = $(this).attr("id");
                    var pecah = data.split("/");
                    var id_pegawai = pecah[0];
                    var nama_pegawai = pecah[1];

                    $("#myInput").val(nama_pegawai);
                    $("#id_pegawai_choose").val(id_pegawai);
                    $("#list_pegawai").hide();
                });
                </script>';



		$row = $this->Cuti_model->search_pegawai($keyword);

        for ($i = 0; $i < count($row); $i++) {
            $id_pegawai = $row[$i]->id_pegawai;
            $nama = $row[$i]->nama;

            echo '<div class="choose_pegawai" id="' . $id_pegawai . '/' . $nama . '">' . $nama . '</div>';
        }
    }

	function create_session_pengajuan_cuti(){

		$this->session->set_userdata($this->input->post());

		$nama_pengganti = $this->input->post('nama_pengganti');
		$id_pengganti   = $this->Cuti_model->getPegawaiIDByName($nama_pengganti);

		$nip   = $this->session->userdata('nip');
		$detail_pegawai_cuti = $this->Cuti_model->getDetailPegawaiByNIP($nip); //cuti
		$jns_pegawai = $detail_pegawai_cuti[0]->jns_pegawai;


		if($id_pengganti==0){
			$this->session->set_flashdata('message_error','<div class="alert alert-danger"><strong><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-exclamation-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
					<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
					<path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
					<path d="M12 9v4"></path>
					<path d="M12 16v.01"></path>
				</svg> Gagal menyimpan data! </strong>Pengganti cuti tidak ditemukan didalam database</div>');
		
				redirect('cuti/pengajuan_cuti_step2');
	
		}else{
			$this->session->set_userdata('id_pengganti', $id_pengganti);
				redirect('cuti/formulir_delegasi_tugas');

			
		}

		
	
	}

	function formulir_delegasi_tugas(){
		

		$this->load->view('cuti/formulir_delegasi_tugas');
	}


	function formulir_delegasi_tugas_nonpns(){
		
		$id_pegawai   = $this->session->userdata('id_user');
		$nip   = $this->session->userdata('nip');
		$data['detail_pegawai']   	= $this->Pegawai_model->getDetailDataPegawai($id_pegawai);
		$detail_pegawai_cuti = $this->Cuti_model->getDetailPegawaiByNIP($nip); //cuti

		$id_pegawai_cuti = $detail_pegawai_cuti[0]->id_pegawai;
		$data['detailPegawai'] = $detail_pegawai_cuti;
		$this->load->view('cuti/formulir_delegasi_tugas_nonpns', $data);
	}

	function simpan_pengajuan_cuti(){
	#print_array($this->session->userdata);
		#print_array($this->input->post());
		$tgl_dari       = $this->session->userdata('tgl_dari');
		$tgl_sampai     = $this->session->userdata('tgl_sampai');
		$id_pengganti   =  $this->session->userdata('id_pengganti');
		$list_hari_cuti = $this->session->userdata('list_hari_cuti');
		#$id_pegawai     = $this->session->userdata('id_pegawai');
		$usergroup      = $this->session->userdata('usergroup');

	

		$nip   = $this->session->userdata('nip');
		$detail_pegawai_cuti = $this->Cuti_model->getDetailPegawaiByNIP($nip); //cuti
		$jns_pegawai = $detail_pegawai_cuti[0]->jns_pegawai;
		$id_pegawai  = $detail_pegawai_cuti[0]->id_pegawai;

		if($jns_pegawai =='non_pns'){
			$id_pegawai = $detail_pegawai_cuti[0]->id_pegawai;
		}
		

		$tugas          = $this->input->post('tugas');
	
		$str_tugas = '';
		for ($i = 0; $i < count($tugas); $i++) {
			$list_tgs = $tugas[$i];
	
			$str_tugas .= $list_tgs . '-+-';
		}
	

		$this->Cuti_model->insertCuti($id_pegawai, $str_tugas);
		
	
		   $jumlah_hari_cuti = $this->session->userdata('jumlah_hari_cuti');
		   $id_cuti = $this->Cuti_model->getLastIdCuti();
		   if ($jumlah_hari_cuti == 1) {
				$this->Cuti_model->insertDetailCuti($id_cuti, $id_pegawai, format_db($tgl_dari));
			} else {
				
				for ($f = 0; $f < count($list_hari_cuti); $f++) {
					$cuti_date = $list_hari_cuti[$f];
					$this->Cuti_model->insertDetailCuti($id_cuti, $id_pegawai, $cuti_date);
				}
			}
	
			$this->session->set_flashdata('message_success','<div class="alert alert-success"><strong><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-circle-check" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
			<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
			<path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
			<path d="M9 12l2 2l4 -4"></path>
				 </svg> Berhasil!  </strong>Cuti berhasil disimpan</div>');

		redirect('cuti/index');
			
			
	}

	function cancel_pengajuan_cuti($id_cuti, $group = 'user')
    {

        # 0 = cuti pending
        # 1 = cuti sudah disetujui kapus kel/PJ
        # 2 = cuti sudah disetujui japus cam
        # 3 = cuti dibatalkan
        # 4 = cuti ditolak
        # 5 = cuti disetujui dengan syarat / jumlah hari tidak sesuai dengan pengajuan

        $usergroup         = $this->session->userdata('usergroup');
        $detail_cuti       = $this->Cuti_model->getDetailCuti($id_cuti);
        $jumlah_hari_cuti  = $detail_cuti[0]->hari_cuti;
        $id_pegawai        = $detail_cuti[0]->id_pegawai;
        $status            = $detail_cuti[0]->status;



        if ($status == 1) {
            //kembalikan sisa cuti

            $detail_pegawai = $this->Cuti_model->getDataEditPegawai($id_pegawai);
            $sisa_cuti_n    = $detail_pegawai[0]->sisa_cuti_n; //tahun lalu
            $sisa_cuti_n1   = $detail_pegawai[0]->sisa_cuti_n1; // tahun ini

            $total_cuti = $sisa_cuti_n + $sisa_cuti_n1; // total cuti yang ada saat ini

            $sisa_cuti =  $total_cuti + $jumlah_hari_cuti; //total cuti setelah ditambah dengan hari cuti yang dibatalkan

            if ($sisa_cuti >= 12) {
                $mod  = $sisa_cuti - 12; #mod = sisa cuti setelah dikurang 12. Contoh 15-12 = 3, maka sisa cuti tahun lalu = 3
                if ($mod == 0) {
                    $sisa_cuti_n = 0;
                } else {
                    $sisa_cuti_n = $mod;
                }

                $sisa_cuti_n1 = 12;
            } else {
                $sisa_cuti_n = 0;
                $sisa_cuti_n1 = $sisa_cuti;
            }
			$this->Cuti_model->updateSisaCuti($id_pegawai,  $sisa_cuti_n, $sisa_cuti_n1);
        } // jika cuti sudah disetujui, maka cuti dikembalikan

        $status = 3; #dibatalkan
        $this->Cuti_model->updateStatusCuti($id_cuti, $status);

        $this->session->set_flashdata('message_success', '<div class="alert alert-success"> Pengajuan cuti telah dibatalkan.</div>');


        redirect('cuti/index' );
    }


	
	function  detail_cuti()
	{

		$id_cuti = $this->input->post('id_cuti');
		$id_pegawai  = $this->session->userdata('id_pegawai');
		$nip   = $this->session->userdata('nip');


		$data['data_cuti'] = $this->Cuti_model->getDataDetailCuti($id_cuti);
		$data['detail_pegawai_cuti'] = $this->Cuti_model->getDetailPegawaiByNIP($nip);
		$this->load->view('cuti/detail_cuti_pegawai', $data);

		
	}
	
	function  detail_cuti_pns($id_cuti )
	{

	
		$id_pegawai  = $this->session->userdata('id_pegawai');
		$nip   = $this->session->userdata('nip');


		$data['data_cuti'] = $this->Cuti_model->getDataDetailCuti($id_cuti);
		$data['detail_pegawai_cuti'] = $this->Cuti_model->getDetailPegawaiByNIP($nip);
		$this->load->view('cuti/detail_cuti_pns', $data);

		
	}


	function edit_cuti($id_cuti){


		$id_pegawai  = $this->session->userdata('id_user');
		$nip   = $this->session->userdata('nip');

		$data['detail_pegawai']   	= $this->Pegawai_model->getDetailDataPegawai($id_pegawai);
		$data['data_cuti'] = $this->Cuti_model->getDataDetailCuti($id_cuti);
		$data['detailPegawai'] = $this->Cuti_model->getDetailPegawaiByNIP($nip);
		$this->load->view('cuti/edit_cuti_pegawai', $data);
	}


	
	function edit_cuti_pns($id_cuti){


		$id_pegawai  = $this->session->userdata('id_user');
		$nip   = $this->session->userdata('nip');

		$data['detail_pegawai']   	= $this->Pegawai_model->getDetailDataPegawai($id_pegawai);
		$data['data_cuti'] = $this->Cuti_model->getDataDetailCuti($id_cuti);
		$data['detailPegawai'] = $this->Cuti_model->getDetailPegawaiByNIP($nip);
		$this->load->view('cuti/edit_cuti_pns', $data);
	}

	function update_cuti_pns($id_cuti){
		
		$nama_pengganti     = $this->input->post('nama_pengganti');
		$alasan_cuti     = $this->input->post('alasan_cuti');
		$tlp     = $this->input->post('tlp');
		$alamat     = $this->input->post('alamat');


		$nama_pengganti = $this->input->post('nama_pengganti');
		$id_pengganti   = $this->Cuti_model->getPegawaiIDByName($nama_pengganti);

		$nip   = $this->session->userdata('nip');
		$detail_pegawai_cuti = $this->Cuti_model->getDetailPegawaiByNIP($nip); //cuti
		$jns_pegawai = $detail_pegawai_cuti[0]->jns_pegawai;


		if($id_pengganti==0){
			$this->session->set_flashdata('message','<div class="alert alert-danger"><strong><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-exclamation-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
					<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
					<path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
					<path d="M12 9v4"></path>
					<path d="M12 16v.01"></path>
				</svg> Gagal menyimpan data! </strong>Pengganti cuti tidak ditemukan didalam database</div>');

				redirect('cuti/edit_cuti_pns/'.$id_cuti);

		}else{

			$new_data = array(
				'alasan_cuti' =>  $this->input->post('alasan_cuti'),
				'alamat_cuti' => $this->input->post('alamat'),
				'no_tlp' => $this->input->post('tlp'),
				'id_pengganti' => $id_pengganti 
			);

			$this->Cuti_model->updateDataCuti($id_cuti, $new_data);

					
			$this->session->set_flashdata('message','<div class="alert alert-success"><strong><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-exclamation-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
			<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
			<path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
			<path d="M12 9v4"></path>
			<path d="M12 16v.01"></path>
			</svg> Berhasil!!! </strong>Data cuti berhasil diubah</div>');

			redirect('cuti/edit_cuti_pns/'.$id_cuti);

		}

	}
	
	function change_tanggal_cuti($id_cuti){

		$start_date     = $this->input->post('start_date');
		$end_date     = $this->input->post('end_date');
		$jns_cuti     = $this->input->post('jns_cuti');

		$date1 = strtotime($start_date);
		$date2 = strtotime($end_date);

		$nip   = $this->session->userdata('nip');
		$detail_pegawai_cuti = $this->Cuti_model->getDetailPegawaiByNIP($nip); //cuti
		$id_pegawai = $detail_pegawai_cuti[0]->id_pegawai;
	
		
		$today = date('Y-m-d');

		$diff = dateDifference(format_db($start_date), $today);
	
		if($diff > 14){
				$this->session->set_flashdata('message','<div class="alert alert-danger"><strong><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-exclamation-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
						<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
						<path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
						<path d="M12 9v4"></path>
						<path d="M12 16v.01"></path>
					</svg> </strong>Maksimal pengajuan cuti adalah 14 hari dari tanggal hari ini!</div>');

	
			redirect('cuti/edit_cuti_pns/'.$id_cuti);
				
		}


		if($date2 < $date1){
			$this->session->set_flashdata('message','<div class="alert alert-danger"><strong><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-exclamation-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
					<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
					<path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
					<path d="M12 9v4"></path>
					<path d="M12 16v.01"></path>
				</svg> </strong>Tanggal tidak valid, periksa kembali tanggal cuti</div>');

				redirect('cuti/edit_cuti_pns/'.$id_cuti);
			
		}else{

			if($jns_cuti == 3){
					//cuti melahirkan
				$countDateCuti = 0;
				$arrayHariCuti = array(format_db($tgl_dari));
				$initDate      = $start_date ;

				for($a=0; $a < $datediff; $a++){
					$newDate = addDaysToDate($initDate, 1);
					$countDateCuti   =  $countDateCuti + 1;
					$arrayHariCuti[] = $newDate;

					$initDate = $newDate;
				}

				$list_hari_cuti  = $arrayHariCuti;
				$jumlh_hari_cuti = $countDateCuti +1;
      
			}else{
				///cuti tahunan, cuti sakit, dll

				$datediff     = dateDifference($start_date, $end_date);

				$data_cuti = $this->Cuti_model->getHariCuti($datediff,$start_date );
				$jumlh_hari_cuti = $data_cuti[0];
				$list_hari_cuti  = $data_cuti[1];

			
			}

		

				$new_data = array(
					'tgl_dari' => format_db($start_date) ,
					'tgl_sampai' => format_db($end_date),
					'jns_cuti' => $jns_cuti,
					'hari_cuti' => $jumlh_hari_cuti
				);

				$this->Cuti_model->updateDataCuti($id_cuti, $new_data);
				$this->Cuti_model->deleteListHariCuti($id_cuti);


				if ($jumlh_hari_cuti == 1) {
					$this->Cuti_model->insertDetailCuti($id_cuti, $id_pegawai, format_db($start_date));
				} else {
					
					for ($f = 0; $f < count($list_hari_cuti); $f++) {
						$cuti_date = $list_hari_cuti[$f];
						$this->Cuti_model->insertDetailCuti($id_cuti, $id_pegawai, $cuti_date);
					}
				}

					
				$this->session->set_flashdata('message','<div class="alert alert-success"><strong><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-exclamation-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
				<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
				<path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
				<path d="M12 9v4"></path>
				<path d="M12 16v.01"></path>
				</svg> Berhasil!!! </strong>Tanggal cuti berhasil diubah</div>');

				redirect('cuti/edit_cuti_pns/'.$id_cuti);
				

		}



	}
	
	function permohonan_pengganti_cuti($id_pegawai){
		$nip   = $this->session->userdata('nip');
		$data['detail_pegawai']   	= $this->Pegawai_model->getDetailDataPegawai($id_pegawai);
		$detail_pegawai_cuti = $this->Cuti_model->getDetailPegawaiByNIP($nip); //cuti
		$id_pegawai_cuti = $detail_pegawai_cuti[0]->id_pegawai;

		$data['data_cuti'] = $this->Cuti_model->getPenggantiCuti($id_pegawai_cuti);

		$this->load->view('cuti/pengganti_cuti_pns', $data);
	}
	
	// function pengganti_cuti_pns(){

	// 	$id_pegawai   = $this->session->userdata('id_user');
	// 	$nip   = $this->session->userdata('nip');
	// 	$data['detail_pegawai']   	= $this->Pegawai_model->getDetailDataPegawai($id_pegawai);
	// 	$detail_pegawai_cuti = $this->Cuti_model->getDetailPegawaiByNIP($nip); //cuti
	// 	$id_pegawai_cuti = $detail_pegawai_cuti[0]->id_pegawai;

	// 	$data['data_cuti'] = $this->Cuti_model->getPenggantiCuti($id_pegawai_cuti);

	// 	$this->load->view('cuti/pengganti_cuti_pns', $data);
	// }

	function pengganti_cuti(){

		$id_pegawai   = $this->session->userdata('id_user');
		$nip   = $this->session->userdata('nip');
		$data['detail_pegawai']   	= $this->Pegawai_model->getDetailDataPegawai($id_pegawai);
		$detail_pegawai_cuti = $this->Cuti_model->getDetailPegawaiByNIP($nip); //cuti
		$id_pegawai_cuti = $detail_pegawai_cuti[0]->id_pegawai;

		$data['data_cuti'] = $this->Cuti_model->getPenggantiCuti($id_pegawai_cuti);

		$this->load->view('cuti/datalist_cuti_pengganti', $data);
	}

	function approve_pengganti_cuti($status, $id_cuti,  $id_pengganti=0){

		if($status==1){
			$this->session->set_flashdata('message','toast-success');
		}else{
			$this->session->set_flashdata('message','toast-warning');
		}
		
		$this->Cuti_model->updateStatusPenggantiCuti($id_cuti, $status);

		if($id_pengganti==0){
			echo '<strong>Success.</strong> <br> Permohonan Pengganti cuti telah disetujui';
		}else{
			redirect('cuti/permohonan_pengganti_cuti/'.$id_pengganti);
		}
		
		// if($id_cuti==0){
		// 	$id_cuti = $this->input->post('id_cuti');
		// 	$this->Cuti_model->updateStatusPenggantiCuti($id_cuti);
		// 	echo '  <div class="alert alert-success"><strong>Berhasil!</strong> Penggantian cuti telah disetujui</div>';
		// }else{

		
		// 		$this->Cuti_model->updateStatusPenggantiCuti($id_cuti);

					
		// 		$this->session->set_flashdata('message','<div class="alert alert-success"><strong><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-exclamation-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
		// 		<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
		// 		<path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
		// 		<path d="M12 9v4"></path>
		// 		<path d="M12 16v.01"></path>
		// 		</svg> Berhasil!!! </strong>permohonan pengganti cuti telah disetujui</div>');

		// 		redirect('cuti/pengganti_cuti_pns');
				
		// }
		
	}

	
	function update_data_cuti($id_cuti)
	{

		$start_date     = $this->input->post('start_date');
		$end_date     = $this->input->post('end_date');
		$jns_cuti     = $this->input->post('jns_cuti');

		$date1 = strtotime($start_date);
		$date2 = strtotime($end_date);
		$this->session->set_userdata($this->input->post());


		$nip   = $this->session->userdata('nip');
		$detail_pegawai_cuti = $this->Cuti_model->getDetailPegawaiByNIP($nip); //cuti
		$jns_pegawai = $detail_pegawai_cuti[0]->jns_pegawai;
		
		$today = date('Y-m-d');

		$diff = dateDifference(format_db($start_date), $today);

		
	
		if($diff > 30){
				$this->session->set_flashdata('message_error','<div class="alert alert-danger"><strong><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-exclamation-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
						<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
						<path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
						<path d="M12 9v4"></path>
						<path d="M12 16v.01"></path>
					</svg> </strong>Maksimal pengajuan cuti adalah 14 hari dari tanggal hari ini!</div>');

			

				redirect('cuti/edit_cuti/'.$id_cuti);
			
		}else{

			$nama_pengganti = $this->input->post('nama_pengganti');
			$id_pengganti   = $this->Cuti_model->getPegawaiIDByName($nama_pengganti);
					
				if($id_pengganti==0){
					$this->session->set_flashdata('message_error_pengganti','<div class="alert alert-danger"><strong><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-exclamation-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
							<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
							<path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
							<path d="M12 9v4"></path>
							<path d="M12 16v.01"></path>
						</svg> Gagal menyimpan data! </strong>Pengganti cuti tidak ditemukan didalam database</div>');

						redirect('cuti/edit_cuti/'.$id_cuti);

				}
				

				
			if($date2 < $date1){
				$this->session->set_flashdata('message_error','<div class="alert alert-danger"><strong><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-exclamation-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
						<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
						<path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
						<path d="M12 9v4"></path>
						<path d="M12 16v.01"></path>
					</svg> </strong>Tanggal tidak valid, periksa kembali tanggal cuti</div>');

			

					redirect('cuti/edit_cuti/'.$id_cuti);
				
			}else{

				
					$id_pegawai   = $this->session->userdata('id_pegawai');
				
					#print_array($dataPegawai);
					$jam_kerja    = $detail_pegawai_cuti[0]->jns_jam_kerja;
					$datediff     = dateDifference($start_date, $end_date);
					

				

						if($jns_cuti != 3){ //cuti bersalin

						
				
							if($jam_kerja == 'reg'){
								//jika pegawai jam kerja regular, bukan shift, jns_cuti != 3  = selain cuti cuti melahirkan
								if($jns_cuti !=3){
									$data_cuti = $this->Cuti_model->getHariCuti($datediff,$start_date );
									print_array($data_cuti);
									$jumlh_hari_cuti = $data_cuti[0];
									$list_hari_cuti  = $data_cuti[1];
								}else{
									
									$countDateCuti = 0;
									$arrayHariCuti = array(format_db($tgl_dari));
									$initDate      =$start_date ;
									
									for($a=0; $a < $datediff; $a++){
										$newDate = addDaysToDate($initDate, 1);
										$countDateCuti   =  $countDateCuti + 1;
										$arrayHariCuti[] = $newDate;
										
										$initDate = $newDate;
									}
								
								
									$list_hari_cuti  = $arrayHariCuti;
									$jumlh_hari_cuti = $datediff +1;

									
								}

								
							}else{
								//klo shift2an jam kerjanya
									$countDateCuti = 0;
									$arrayHariCuti = array(format_db($start_date));
									$initDate      =$start_date ;
									
									for($a=0; $a < $datediff; $a++){
										$newDate = addDaysToDate($initDate, 1);
										$countDateCuti   =  $countDateCuti + 1;
										$arrayHariCuti[] = $newDate;
										
										$initDate = $newDate;
									}
								
								
									$list_hari_cuti  = $arrayHariCuti;
									$jumlh_hari_cuti = $countDateCuti +1;

							}
						}else{
							$countDateCuti = 0;
							$arrayHariCuti = array(format_db($start_date));
							$initDate      =$start_date ;
							
							for($a=0; $a < $datediff; $a++){
								$newDate = addDaysToDate($initDate, 1);
								$countDateCuti   =  $countDateCuti + 1;
								$arrayHariCuti[] = $newDate;
								
								$initDate = $newDate;
							}
						
						
							$list_hari_cuti  = $arrayHariCuti;
							$jumlh_hari_cuti = $countDateCuti +1;
							
						}


					
				
						$new_session = array(
							'tgl_dari' => format_db($start_date) ,
							'tgl_sampai' => format_db($end_date),
							'jns_cuti' => $jns_cuti,
							'hari_cuti' => $jumlh_hari_cuti,
							'id_pengganti' => $id_pengganti,
							'alamat_cuti' => $this->input->post('alamat'),
							'alasan_cuti' => $this->input->post('alasan_cuti'),
							'no_tlp' => $this->input->post('tlp')

						);

						

						$this->Cuti_model->updateDataCuti($id_cuti, $new_session);
		             #$this->session->set_userdata($new_session);

			     	 $this->session->set_flashdata('message_error','<div class="alert alert-success"><strong><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-exclamation-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
							<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
							<path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
							<path d="M12 9v4"></path>
							<path d="M12 16v.01"></path>
						</svg> Berhasil!!  </strong>Data cuti berhasil diupdate. <br><br>
						
						<a href="'.base_url().'cuti/pengajuan_cuti" class="btn btn-success">Kembali</a>
						
						</div>');

				

						redirect('cuti/edit_cuti/'.$id_cuti);
			
			}


		}


	}

	
	function cancel_cuti($id_cuti)
	{

		
		$data = array(
			'status' => 3

		);

		$this->Cuti_model->updateDataCuti($id_cuti, $data);
		$this->session->set_flashdata('message_success', '<div class="alert alert-success"><strong>Success! </strong> Cuti telah dibatalkan.</div>');
		redirect('cuti/pengajuan_cuti');
	}




	// function hapus_cuti($id_pegawai, $nama, $id_cuti)
	// {

	// 	$this->db->where('id', $id_cuti);
	// 	$this->db->delete('ts_cuti');

	// 	redirect('absensi/data_absen_dl/' . $id_pegawai . '/' . $nama);
	// }


	// function cuti_pegawai()
	// {
	// 	$id_user      = $this->session->userdata('id_user');
	// 	$usergroup    = $this->session->userdata('usergroup');
	// 	$id_jabatan   = $this->session->userdata('id_jabatan');

	// 	if ($id_jabatan == '') {
	// 		$id_jabatan = 1;
	// 	}

	// 	$data['menu']        		 = $this->master_model->getMenu($usergroup);
	// 	$data['ListJabatan']         = $this->master_model->getListJabatan();
	// 	$data['list_pegawai']        = $this->master_model->getListPegawaiByJabatan($id_jabatan);


	// 	$this->load->view('cuti/cuti_pegawai', $data);
	// }

	// function ajax_cuti_pegawai()
	// {
	// 	$id_jabatan     = $this->input->post('id_jabatan');

	// 	$this->session->set_userdata('id_jabatan', $id_jabatan);

	// 	$data['list_pegawai']        = $this->master_model->getListPegawaiByJabatan($id_jabatan);
	// 	$this->load->view('cuti/ajax_cuti_pegawai', $data);
	// }


	// function update_data_cuti_process()
	// {

	// 	$id_pegawai_array = $this->input->post('id_pegawai');
	// 	$sisa_cuti_array = $this->input->post('sisa_cuti');
	// 	$cuti_tah_array = $this->input->post('cuti_tah');
	// 	$cap_array = $this->input->post('cap');
	// 	$cuti_bersama_array = $this->input->post('cuti_bersama');



	// 	for ($a = 0; $a < count($id_pegawai_array); $a++) {

	// 		$id_pegawai = $id_pegawai_array[$a];
	// 		$sisa_cuti = $sisa_cuti_array[$a];
	// 		$cuti_tah = $cuti_tah_array[$a];
	// 		$cap = $cap_array[$a];
	// 		$cuti_bersama = $cuti_bersama_array[$a];

	// 		$total = $sisa_cuti + $cuti_tah + $cuti_bersama + $cap;

	// 		$cekCuti = $this->master_model->cekCutiPegawai($id_pegawai);
	// 		$data = array(
	// 			'id_pegawai' => $id_pegawai,
	// 			'total' => $total,
	// 			'sisa_cuti' => $sisa_cuti,
	// 			'cuti_tahunan' => $cuti_tah,
	// 			'cuti_bersama' => $cuti_bersama,
	// 			'cap' => $cap,

	// 		);

	// 		if ($cekCuti == 0) {
	// 			$this->db->insert('mst_cuti_pegawai', $data);
	// 		} else {
	// 			$this->db->where('id_pegawai', $id_pegawai);
	// 			$this->db->update('mst_cuti_pegawai', $data);
	// 		}
	// 	}

	// 	redirect('cuti/cuti_pegawai');
	// }

	// function change_date()
	// {
	// 	$this->session->set_userdata($this->input->post());

	// 	redirect('cuti/my_cuti');
	// }

	// function ajaxHistoryCuti()
	// {
	// 	$id_pegawai = $this->input->post('id_pegawai');
	// 	$data['listCuti']   = $this->master_model->getDataCutiPegawaiValid($id_pegawai);
	// 	$data['id_pegawai'] = $id_pegawai;
	// 	$this->load->view('cuti/ajax_history_cuti', $data);
	// }

	// function input_cuti_admin($id_pegawai)
	// {
	// 	$usergroup  = $this->session->userdata('usergroup');


	// 	$data['menu']                = $this->master_model->getMenu($usergroup);
	// 	$data['detailPegawai']    	 = $this->Ekin_model->getEditPegawai($id_pegawai);
	// 	$data['dataCuti'] 			 = $this->Ekin_model->select_in('mst_cuti_pegawai', '*', "WHERE id_pegawai = $id_pegawai");
	// 	$data['listCuti']            = $this->Ekin_model->select_in('mst_cuti', '*', "order by id");
	// 	$this->load->view('cuti/input_cuti_admin', $data);
	// }

	// function pengajuan_cuti($id_validator = 0)
	// {
	// 	if ($id_validator == 0) {
	// 		$id_validator = $this->session->userdata('id_user');
	// 	}

	// 	$data['cuti'] = $this->master_model->getDataCuti($id_validator);
	// 	$data['validator']    = $this->Ekin_model->getValidator();
	// 	$this->load->view('cuti/pengajuan_cuti', $data);
	// }


	// function edit_cuti($id_cuti)
	// {
	// 	$id_pegawai = $this->session->userdata('id_user');
	// 	$usergroup  = $this->session->userdata('usergroup');
	// 	$data['detail_cuti'] = $this->master_model->getDetCuti($id_cuti);

	// 	$data['menu']                = $this->master_model->getMenu($usergroup);
	// 	$data['listCuti']            = $this->Ekin_model->select_in('mst_cuti', '*', "order by id");

	// 	$this->load->view('cuti/edit_cuti', $data);
	// }



	// function setujui_cuti($id_cuti)
	// {
	// 	$this->db->select('status, hari_cuti, id_pegawai');
	// 	$qry = $this->db->get_where('ts_cuti', array('id' => $id_cuti));
	// 	$row = $qry->result();

	// 	$status       = $row[0]->status;
	// 	$hari_cuti    = $row[0]->hari_cuti;
	// 	$id_pegawai   = $row[0]->id_pegawai;


	// 	$alasan_tolak   	= '';
	// 	$update = array(
	// 		'check_kapus' => 1,
	// 		'check_ktu' => 1,
	// 		'status' => 1,
	// 		'alasan_tolak' => $alasan_tolak,
	// 	);

	// 	$this->db->where('id', $id_cuti);
	// 	$this->db->update('ts_cuti', $update);

	// 	$sisa_cuti = $this->Cuti_model->getSisaCuti($id_pegawai);
	// 	$total     = $sisa_cuti - $hari_cuti;
	// 	$this->Cuti_model->updateTotalCuti($id_pegawai, $total);

	// 	$this->session->set_flashdata('info_status', '<div class="alert alert-success"><strong>Success! </strong> Cuti telah setujui.</div>');

	// 	redirect('cuti/detail_cuti_pegawai/' . $id_pegawai);
	// }


	// function delete_cuti($id_cuti)
	// {
	// 	$this->db->select('status, hari_cuti, id_pegawai');
	// 	$qry = $this->db->get_where('ts_cuti', array('id' => $id_cuti));
	// 	$row = $qry->result();

	// 	$status       = $row[0]->status;
	// 	$hari_cuti    = $row[0]->hari_cuti;
	// 	$id_pegawai   = $row[0]->id_pegawai;

	// 	if ($status == 1) {
	// 		//udah disetujui // ambil sisa cuti pegawai

	// 		$sisa_cuti = $this->Cuti_model->getSisaCuti($id_pegawai);
	// 		$total     = $sisa_cuti + $hari_cuti;
	// 		$this->Cuti_model->updateTotalCuti($id_pegawai, $sisa_cuti);
	// 	}

	// 	$this->db->where('id', $id_cuti);
	// 	$this->db->delete('ts_cuti');

	// 	$this->session->set_flashdata('info_status', '<div class="alert alert-success"><strong>Success! </strong> Cuti telah dihapus.</div>');

	// 	redirect('cuti/detail_cuti_pegawai/' . $id_pegawai);
	// }



	// function my_cuti()
	// {

	// 	$id_pegawai = $this->session->userdata('id_user');
	// 	$usergroup  = $this->session->userdata('usergroup');
	// 	$bulan 		= $this->session->userdata('bulan_cuti');
	// 	$tahun  	= $this->session->userdata('tahun_cuti');


	// 	if ($bulan == '') {
	// 		$tahun = date('Y');
	// 		$bulan = date('m');
	// 	}

	// 	if (strlen($bulan) == 1 &&  $bulan < 10) {
	// 		$bulan = '0' . $bulan;
	// 	}

	// 	$tgl_dari = $tahun . '-' . $bulan . '-01';

	// 	$data['menu']                = $this->master_model->getMenu($usergroup);

	// 	$WHERE = "WHERE id_pegawai = $id_pegawai AND tgl_dari >= '$tgl_dari' ORDER BY tgl DESC";

	// 	$data['myCuti'] = $this->Ekin_model->select_in('mst_cuti_pegawai', '*', "WHERE id_pegawai = $id_pegawai");
	// 	$data['listCuti'] = $this->master_model->getDataCutiPegawai($id_pegawai);

	// 	$this->load->view('cuti/my_cuti', $data);
	// }


	// function edit_cuti_pegawai($id, $id_pegawai)
	// {
	// 	$usergroup  = $this->session->userdata('usergroup');

	// 	$data['data_cuti'] = $this->master_model->getHistoryCutiPegawai($id_pegawai);
	// 	$data['data_pegawai'] = $this->master_model->detailPegawai($id_pegawai);
	// 	$data['menu']                = $this->master_model->getMenu($usergroup);
	// 	$data['detail_cuti'] = $this->master_model->getDetCuti($id);
	// 	$data['listCuti']            = $this->Ekin_model->select_in('mst_cuti', '*', "order by id");

	// 	$this->load->view('cuti/edit_cuti_pegawai', $data);
	// }

	// // function edit_process_cuti($id_pegawai, $id_cuti)
	// // {


	// // 	$jenis_cuti 	      = $this->input->post('jns_cuti');
	// // 	$alasan 			  = $this->input->post('alasan');
	// // 	$tgl_mulai 			  = $this->input->post('date_from');
	// // 	$tgl_sampai 		  = $this->input->post('date_to');
	// // 	$alamat 			  = $this->input->post('alamat');
	// // 	$tlp    		      = $this->input->post('no_tlp');
	// // 	$hari_cuti            = $this->input->post('hari_cuti');

	// // 	$fromDate = format_db($tgl_mulai);
	// // 	if ($hari_cuti == 1) {
	// // 		$tgl_sampai = $fromDate;
	// // 	} else {
	// // 		$tgl_sampai = format_db($tgl_sampai);
	// // 	}



	// // 	$array = array(
	// // 		'jns_cuti'     => $jenis_cuti,
	// // 		'tgl_dari'     => $fromDate,
	// // 		'tgl_sampai'   => $tgl_sampai,
	// // 		'alamat_cuti'  => $alamat,
	// // 		'alasan_cuti'  => $alasan,
	// // 		'no_tlp' 		 => $tlp,
	// // 		'id_pengganti' => $id_pegawai_pengganti,
	// // 		'hari_cuti'  	 => $hari_cuti,
	// // 		'catatan' 	 => '',
	// // 		'status'		=> 0,
	// // 		'delegasi_tugas' => $delegasi_tugas,
	// // 		'color_code'  => $this->createColorCode()
	// // 	);


	// // 	$this->db->where('id', $id_cuti);
	// // 	$this->db->update('ts_cuti', $array);

	// // 	$jns = 4; //cuti = 4
	// // 	$keterangan =  'cuti ' . $alasan;


	// // 	$this->master_model->update_data_cuti_pegawai($id_pegawai, $hari_cuti);
	// // 	redirect('cuti/detail_cuti_pegawai/' . $id_pegawai);
	// // }





	// public function ajaxJumlahHariCuti()
	// {
	// 	$date_from = $this->input->post('date_from');
	// 	$date_to   = $this->input->post('date_to');

	// 	if ($date_to == '') {

	// 		echo '0';
	// 	} else {
	// 		if ($date_from == $date_to) {
	// 			echo '1';
	// 		} else {

	// 			$id_pegawai = $this->session->userdata('id_user');

	// 			$checkShift = $this->pegawai_model->cekPegawaiShift($id_pegawai);
	// 			if ($checkShift == 0) {
	// 				//pegawai_non_shift
	// 				$getJumlahHari = $this->master_model->getJumlahHariCuti($date_from, $date_to);
	// 			} else {
	// 				//pegawai shift
	// 				$getJumlahHari = $this->master_model->getJumlahHariCutiShift($date_from, $date_to);
	// 			}



	// 			echo $getJumlahHari;

	// 			//echo 'bulan  a'.$bulan_a.' - bulan b'.$bulan_b;
	// 		}
	// 	}




	// 	//echo $date_from.' - '.$date_to;
	// }


	// function getDetCutiPegawai()
	// {
	// 	$id_pegawai = $this->input->post('id_pegawai');

	// 	$data_cuti = $this->master_model->getMasterCutiPegawai($id_pegawai);
	// 	$total     = $data_cuti[0]->total;
	// 	$sisa_cuti     = $data_cuti[0]->sisa_cuti;
	// 	$cuti_tahunan     = $data_cuti[0]->cuti_tahunan;

	// 	echo form_open('cuti/edit_proses_data_cuti/' . $id_pegawai);


	// 	echo '   
	// 		<label>Sisa Cuti</label>
	// 		<input type="text" name="sisa_cuti" value="' . $sisa_cuti . '" class="form-control" style="width:100px;"/><br>
			  
	// 		 <label>Cuti Tahunan</label> 
    //    		<input type="text" name="cuti_tahunan" value="' . $cuti_tahunan . '"  class="form-control"  style="width:100px;"/><br>
			
	// 		<button type="submit" name="simpan" class="btn btn-success">Simpan</button>';
	// 	echo form_close();
	// }

	// function edit_proses_data_cuti($id_pegawai)
	// {
	// 	$sisa_cuti    = $this->input->post('sisa_cuti');
	// 	$cuti_tahunan = $this->input->post('cuti_tahunan');

	// 	$total = $sisa_cuti + $cuti_tahunan;



	// 	$cekData = $this->Cuti_model->cekDataMasterCutiPegawai($id_pegawai);

	// 	if ($cekData) {
	// 		//klo datanya udah ada

	// 		$data = array(
	// 			'total' => $total,
	// 			'sisa_cuti' => $sisa_cuti,
	// 			'cuti_tahunan' => $cuti_tahunan,

	// 		);
	// 		$this->db->where('id_pegawai', $id_pegawai);
	// 		$this->db->update('mst_cuti_pegawai', $data);
	// 	} else {
	// 		//klo belum ada

	// 		$data = array(
	// 			'id_pegawai' => $id_pegawai,
	// 			'total' => 0,
	// 			'sisa_cuti' => 0,
	// 			'cuti_tahunan' => 0,
	// 			'cuti_bersama' => 0,
	// 			'cap' => 0,

	// 		);

	// 		$this->db->insert('mst_cuti_pegawai', $data);
	// 	}


	// 	redirect('cuti/index');
	// }


	// function print_cuti($id_cuti)
	// {
	// 	$id_pegawai = $this->session->userdata('id_user');
	// 	$usergroup  = $this->session->userdata('usergroup');


	// 	$data['detail_cuti'] = $this->master_model->getDetCuti($id_cuti);

	// 	$data['menu']                = $this->master_model->getMenu($usergroup);
	// 	$data['myCuti']     = $this->master_model->getMasterCutiPegawai($id_pegawai);

	// 	$this->load->view('cuti/print_cuti', $data);
	// }

	// function print_surat_permohonan_cuti($id_cuti)
	// {
	// 	$id_pegawai = $this->session->userdata('id_user');
	// 	$data['detail_cuti'] = $this->master_model->getDetCuti($id_cuti);
	// 	$data['myCuti']     = $this->master_model->getMasterCutiPegawai($id_pegawai);

	// 	$this->load->view('cuti/print_surat_permohonan_cuti', $data);
	// }


	// function print_surat_pendelegasian_tugas($id_cuti)
	// {
	// 	$id_pegawai = $this->session->userdata('id_user');
	// 	$data['detail_cuti'] = $this->master_model->getDetCuti($id_cuti);
	// 	$data['myCuti']     = $this->master_model->getMasterCutiPegawai($id_pegawai);

	// 	$this->load->view('cuti/print_surat_pendelegasian_tugas', $data);
	// }


	// function print_surat_cuti($id_cuti)
	// {
	// 	$id_pegawai = $this->session->userdata('id_user');
	// 	$data['detail_cuti'] = $this->master_model->getDetCuti($id_cuti);
	// 	$data['myCuti']     = $this->master_model->getMasterCutiPegawai($id_pegawai);

	// 	$this->load->view('cuti/print_surat_cuti', $data);
	// }



	// function print_form_pengajuan($id_cuti)
	// {
	// 	$id_pegawai = $this->session->userdata('id_user');
	// 	$data['detail_cuti'] = $this->master_model->getDetCuti($id_cuti);
	// 	$data['myCuti']     = $this->master_model->getMasterCutiPegawai($id_pegawai);

	// 	$this->load->view('cuti/print_form_pengajuan', $data);
	// }

	// function print_form_pengajuan_admin($id_cuti, $id_pegawai)
	// {

	// 	$data['detail_cuti'] = $this->master_model->getDetCuti($id_cuti);
	// 	$data['myCuti']     = $this->master_model->getMasterCutiPegawai($id_pegawai);

	// 	$this->load->view('cuti/print_form_pengajuan', $data);
	// }
	// function print_delegasi_tugas($id_cuti)
	// {

	// 	$id_pegawai = $this->session->userdata('id_user');
	// 	$data['detail_cuti'] = $this->master_model->getDetCuti($id_cuti);
	// 	$data['myCuti']     = $this->master_model->getMasterCutiPegawai($id_pegawai);

	// 	$this->load->view('cuti/print_delegasi_tugas', $data);
	// }




	// public function input_pengajuan_cuti($id_pegawai)
	// {
	// 	$id_user    = $this->session->userdata('id_user');
	// 	$usergroup  = $this->session->userdata('usergroup');
	// 	$bln 	    = $this->session->userdata('bulan_cuti');
	// 	$tahun      = $this->session->userdata('tahun_cuti');

	// 	$data['menu']                = $this->master_model->getMenu($usergroup);
	// 	$data['detailPegawai']    	 = $this->Ekin_model->getEditPegawai($id_pegawai);
	// 	$data['listCuti']            = $this->Ekin_model->select_in('mst_cuti', '*', "order by id");

	// 	$this->load->view('cuti/input_pengajuan_cuti', $data);
	// }


	// function insert_process_pengajuan_cuti($id_pegawai)
	// {

	// 	//print_array($this->input->post());

	// 	$jenis_cuti 	      = $this->input->post('jns_cuti');
	// 	$alasan 			  = $this->input->post('alasan');
	// 	$tgl_mulai 			  = $this->input->post('date_from');
	// 	$tgl_sampai 		  = $this->input->post('date_to');
	// 	$alamat 			  = $this->input->post('alamat');
	// 	$tlp    		      = $this->input->post('no_tlp');
	// 	$id_pegawai_pengganti = $this->input->post('id_pegawai_pengganti');
	// 	$hari_cuti            = $this->input->post('hari_cuti');
	// 	$from_page    		      = $this->input->post('from_page');


	// 	$nip_pengganti 	      = $this->input->post('nip_pengganti');

	// 	$fromDate = format_db($tgl_mulai);
	// 	if ($hari_cuti == 1) {
	// 		$tgl_sampai = $fromDate;
	// 	} else {
	// 		$tgl_sampai = format_db($tgl_sampai);
	// 	}


	// 	$this->db->select('id_pegawai');
	// 	$this->db->from('mst_pegawai');
	// 	$this->db->where('nip', $nip_pengganti);
	// 	$query = $this->db->get();
	// 	$row = $query->result();

	// 	$id_pegawai_pengganti = $row[0]->id_pegawai;


	// 	$tugas1 = $this->input->post('tugas1');
	// 	$tugas2 = $this->input->post('tugas2');
	// 	$tugas3 = $this->input->post('tugas3');
	// 	$tugas4 = $this->input->post('tugas4');
	// 	$tugas5 = $this->input->post('tugas5');
	// 	$tugas6 = $this->input->post('tugas6');
	// 	$tugas7 = $this->input->post('tugas7');
	// 	$tugas8 = $this->input->post('tugas8');
	// 	$tugas9 = $this->input->post('tugas9');
	// 	$tugas10 = $this->input->post('tugas10');

	// 	$delegasi_tugas = $tugas1 . '<br>' . $tugas2 . '<br>' . $tugas3 . '<br>' . $tugas4 . '
	// 	<br>' . $tugas5 . '<br>' . $tugas6 . '<br>' . $tugas7 . '<br>' . $tugas8 . '<br>' . $tugas9 . '<br>' . $tugas10;



	// 	$getLastID = $this->master_model->lastIDCuti();

	// 	$array = array(
	// 		'id' 		 	 => $getLastID,
	// 		'tgl' 		 => date('Y-m-d'),
	// 		'id_pegawai'   => $id_pegawai,
	// 		'jns_cuti'     => $jenis_cuti,
	// 		'tgl_dari'     => $fromDate,
	// 		'tgl_sampai'   => $tgl_sampai,
	// 		'alamat_cuti'  => $alamat,
	// 		'alasan_cuti'  => $alasan,
	// 		'no_tlp' 		 => $tlp,
	// 		'id_pengganti' => $id_pegawai_pengganti,
	// 		'hari_cuti'  	 => $hari_cuti,
	// 		'catatan' 	 => '',
	// 		'status'		=> 0,
	// 		'delegasi_tugas' => $delegasi_tugas,
	// 		'color_code'  => $this->createColorCode()
	// 	);


	// 	$this->db->insert('ts_cuti', $array);
	// 	//$this->master_model->update_data_cuti_pegawai($id_pegawai, $hari_cuti);



	// 	if ($jenis_cuti == 1) {
	// 		$jnsCUTI = 'Sisa Cuti';
	// 	} else if ($jenis_cuti == 2) {
	// 		$jnsCUTI = 'Cuti Tahunan';
	// 	} else {
	// 		$jnsCUTI = 'Cuti Melahirkan';
	// 	}

	// 	$deskripsi_cuti = 'Pengajuan cuti, ' . $jnsCUTI . ', tanggal cuti' . $tgl_mulai . ' s/d' . $tgl_sampai . ' selama ' . $hari_cuti;

	// 	$logCuti = array(
	// 		'id_pegawai'   => $id_pegawai,
	// 		'keterangan'   => $deskripsi_cuti,
	// 	);

	// 	$this->db->insert('log_cuti', $logCuti);

	// 	redirect('cuti/my_cuti');
	// }



	// function edit_process_pengajuan_cuti($id_pegawai, $id_cuti)
	// {
	// 	$hari_cuti            = $this->input->post('hari_cuti');
	// 	$from_page            = $this->input->post('from_page');
	// 	$this->Cuti_model->update_cuti($id_cuti);
	// 	$this->master_model->update_data_cuti_pegawai($id_pegawai, $hari_cuti);

	// 	if ($from_page == 'admin') {
	// 		$this->session->set_flashdata('info_status', '<div class="alert alert-success"><strong>Success! </strong> data cuti berhasil diubah.</div>');
	// 		redirect('cuti/edit_cuti/' . $id_cuti);
	// 	} else {
	// 		redirect('cuti/my_cuti');
	// 	}
	// }











	// function createColorCode()
	// {
	// 	$hex = '#';

	// 	//Create a loop.
	// 	foreach (array('r', 'g', 'b') as $color) {
	// 		//Random number between 0 and 255.
	// 		$val = mt_rand(0, 255);
	// 		//Convert the random number into a Hex value.
	// 		$dechex = dechex($val);
	// 		//Pad with a 0 if length is less than 2.
	// 		if (strlen($dechex) < 2) {
	// 			$dechex = "0" . $dechex;
	// 		}
	// 		//Concatenate
	// 		$hex .= $dechex;
	// 	}

	// 	//Print out our random hex color.
	// 	return $hex;
	// }
	// function ajax_confirm_cuti()
	// {
	// 	$id_cuti 		= $this->input->post('id_cuti');
	// 	$this->db->where('id', $id_cuti);
	// 	$this->db->set('status', 1);
	// 	$this->db->update('ts_cuti');

	// 	echo ' 
	// 	<div class="w3-panel w3-green w3-border">
	// 	  <h3>Success!</h3>
	// 	  <p>Pengajuan cuti telah disetujui.</p>
	// 	</div>
	// 	';
	// }


	// function ajax_confirm_cuti_reject()
	// {
	// 	$id_cuti 		= $this->input->post('id_cuti');
	// 	$this->db->where('id', $id_cuti);
	// 	$this->db->set('status', 2);
	// 	$this->db->update('ts_cuti');


	// 	$detail_cuti  = $this->master_model->getDetCuti($id_cuti);
	// 	$id_pegawai    = $detail_cuti[0]->id_pegawai;
	// 	$hari_cuti    = $detail_cuti[0]->hari_cuti;
	// 	$jns_cuti     = $detail_cuti[0]->jns_cuti;

	// 	$this->master_model->rollBackDataCuti($id_pegawai, $hari_cuti, $jns_cuti);

	// 	$detail_pegawai   		= $this->Ekin_model->getEditPegawai($id_pegawai);
	// 	$shift 					= $detail_pegawai[0]->shift;
	// 	$this->Absensi_model->update_data_absensi_harian($id_pegawai, $shift);


	// 	echo ' 
	// 	<div class="w3-panel w3-green w3-border">
	// 	  <h3>Success!</h3>
	// 	  <p>Pengajuan cuti telah ditolak.</p>
	// 	</div>
	// 	';
	// }


	// function ajaxDetailCuti()
	// {
	// 	$id_cuti	   = $this->input->post('id_cuti');
	// 	$detail_cuti   = $this->master_model->getDetCuti($id_cuti);
	// 	$id_pegawai    = $detail_cuti[0]->id_pegawai;
	// 	$hari_cuti     = $detail_cuti[0]->hari_cuti;
	// 	$jns_cuti      = $detail_cuti[0]->jns_cuti;
	// 	$delegasi_tugas   = $detail_cuti[0]->delegasi_tugas;

	// 	$split = explode('<br>', $delegasi_tugas);


	// 	//print_array($detail_cuti);
	// }




	// function terima_pengajuan_cuti($id_cuti)
	// {

	// 	$this->db->where('id', $id_cuti);
	// 	$this->db->set('status', 1);
	// 	$this->db->update('ts_cuti');

	// 	redirect('cuti/index');
	// }


	// function tolak_pengajuan_cuti($id_cuti)
	// {

	// 	$this->db->where('id', $id_cuti);
	// 	$this->db->set('status', 2);
	// 	$this->db->update('ts_cuti');

	// 	redirect('cuti/index');
	// }



	// function konfirmasi_cuti()
	// {
	// 	$alasan_tolak 	= $this->input->post('alasan_tolak');
	// 	$id_cuti 		= $this->input->post('id_cuti');

	// 	$this->db->where('id', $id_cuti);
	// 	$this->db->set('status', 2);
	// 	$this->db->set('alasan_tolak', $alasan_tolak);
	// 	$this->db->update('ts_cuti');

	// 	redirect('cuti/index');
	// }


	// function getDetCuti()
	// {
	// 	echo 'test';
	// }


	// function cetak_form_cuti($id_cuti)
	// {

	// 	$data['detail_cuti'] = $this->master_model->getDetCuti($id_cuti);

	// 	$this->load->view('cuti/print_cuti', $data);
	// }



	// function ajaxSearchPegawai()
	// {
	// 	echo '
	// 	<script>
				
	// 			$(".pilih").click(function(){
	// 				var dataPegawai = $(this).attr("id");
	// 				var pecah = dataPegawai.split("/");
	// 				var nama_pegawai = pecah[0];
	// 				var id_pegawai   = pecah[1];
	// 				var nip 	     = pecah[2];
	// 				var jabatan      = pecah[3];
					
	// 				$("#nama_pengganti").val(nama_pegawai);
	// 				$("#nip_pengganti").val(nip);
	// 				$("#jabatan_pengganti").val(jabatan);
					
					
	// 				$(".list_pegawai").hide();
					
	// 			});
				
	// 	</script>
	// 	';
	// 	$keyword = $this->input->post('keyword');
	// 	$new_key = strtolower($keyword);
	// 	if ($keyword <> '') {
	// 		$sql = "SELECT a.nama, a.nip, a.id_pegawai, b.nama as jabatan FROM mst_pegawai a LEFT JOIN mst_jabatan b ON a.jabatan = b.id WHERE lower(a.nama) like '%$new_key%' ORDER BY a.nama ASC limit 10";
	// 		$qry = $this->db->query($sql);
	// 		$pegawai = $qry->result();


	// 		for ($a = 0; $a < count($pegawai); $a++) {
	// 			$nama = $pegawai[$a]->nama;
	// 			$nip = $pegawai[$a]->nip;
	// 			$id_pegawai = $pegawai[$a]->id_pegawai;
	// 			$jabatan = $pegawai[$a]->jabatan;


	// 			echo '<a class="pilih" id="' . $nama . '/' . $id_pegawai . '/' . $nip . '/' . $jabatan . '">' . $nama . '</a>';
	// 		}
	// 	}
	// }


	// function ajax_add_date()
	// {

	// 	$tgl_from = $this->input->post('tgl_from');
	// 	$hari     = $this->input->post('hari_cuti');

	// 	$cutiDay = $hari - 1;

	// 	$fromDate = format_db($tgl_from);
	// 	$newDate = datePlus($fromDate, $cutiDay);
	// 	$newDate = format_view($newDate);
	// 	echo $newDate;
	// }


	// function buat_pengajuan_cuti()
	// {
	// 	$id_pegawai = $this->session->userdata('id_user');
	// 	$usergroup  = $this->session->userdata('usergroup');


	// 	$data['menu']                = $this->master_model->getMenu($usergroup);
	// 	$data['detailPegawai']    	 = $this->Ekin_model->getEditPegawai($id_pegawai);
	// 	$data['dataCuti'] 			 = $this->Ekin_model->select_in('mst_cuti_pegawai', '*', "WHERE id_pegawai = $id_pegawai");
	// 	$data['listCuti']            = $this->Ekin_model->select_in('mst_cuti', '*', "order by id");
	// 	$this->load->view('cuti/buat_pengajuan_cuti', $data);
	// }


	// function pengajuan_cuti_pegawai()
	// {

	// 	$id_validator = $this->session->userdata('id_user');
	// 	$data['dataCuti'] = $this->master_model->getDataCuti($id_validator);

	// 	$this->load->view('cuti/pengajuan_cuti', $data);
	// }

	// function search_date()
	// {

	// 	$this->session->set_userdata($this->input->post());
	// 	redirect('cuti/pengajuan_cuti_pegawai');
	// }


	// function batal($id_cuti)
	// {

	// 	$this->db->where('id', $id_cuti);
	// 	$this->db->delete('ts_cuti');

	// 	redirect('cuti/pengajuan_cuti');
	// }


	// function confirm_cuti($id_cuti, $status)
	// {
	// 	$this->db->where('id', $id_cuti);
	// 	$this->db->set('status', $status);
	// 	$this->db->update('ts_cuti');

	// 	redirect('cuti/index');
	// }

	// /*	
	// function cuti_pegawai()
	// {
		  
	//     $id_user   = $this->session->userdata('id_user');
	//     $usergroup = $this->session->userdata('usergroup');
		
	// 	$this->load->library('pagination');
	// 	$config['base_url'] = base_url().'cuti/cuti_pegawai/';
	// 	$config['total_rows'] = $this->master_model->num_data();
	// 	$config['per_page'] = 25;
	// 	$from = $this->uri->segment(3);
		
	// 	if($from =='')
	// 	{
	// 		$offset = 0;
	// 	}else{
	// 		$offset = $from;
	// 	}
	// 	$this->pagination->initialize($config);		
		
		
		
	// 	$data['data_pegawai'] = $this->master_model->getListPegawai($offset);
	// 	$data['datapegawai']= $this->Ekin_model->select_in('mst_pegawai', 'nama', "ORDER BY nama ASC");
		
	// 	$this->load->view('cuti/cuti_pegawai', $data);
	// }
	// */




	// /*
	
	// function ajaxSearchPegawai()
	// {
	// 	$keyword = $this->input->post('keyword');
		
		
	// 	if($keyword <> '')
	// 	{
	// 		$sql = "SELECT a.id_pegawai, a.photo,  a.nama, a.nip, a.rumpun, a.tgl_masuk, b.nama as jabatan, c.nama as puskesmas 
	// 				FROM mst_pegawai a 
	// 				LEFT JOIN mst_jabatan b ON a.jabatan = b.id 
	// 				LEFT JOIN mst_puskesmas c ON a.id_puskesmas = c.id_puskesmas
	// 				WHERE a.nama = '$keyword' ORDER BY a.nama ASC LIMIT 25 OFFSET 0";
	// 		$qry = $this->db->query($sql);
	// 		$row = $qry->result();
	// 		$data['data_pegawai'] = $row;
	// 		$this->load->view('cuti/ajax_datalist', $data);
			
		
	// 	}else{
	// 		$sql = "SELECT a.id_pegawai, a.photo,  a.nama, a.nip, a.rumpun, a.tgl_masuk, b.nama as jabatan, c.nama as puskesmas 
	// 				FROM mst_pegawai a 
	// 				LEFT JOIN mst_jabatan b ON a.jabatan = b.id 
	// 				LEFT JOIN mst_puskesmas c ON a.id_puskesmas = c.id_puskesmas
	// 				ORDER BY a.nama ASC LIMIT 25 OFFSET 0";
	// 		$qry = $this->db->query($sql);
	// 		$row = $qry->result();
	// 		$data['data_pegawai'] = $row;
			
	// 		//$this->load->view('penilaian/ajax_result', $data);
	// 	}
		
		
	
	// }
	// */
	// function ajaxGetDetPegawai()
	// {
	// 	$nama_pegawai   = $this->input->post('nama_pegawai');
	// 	$detailPegawai  = $this->Ekin_model->select_in('mst_pegawai', 'nip, id_pegawai, jabatan', "WHERE nama = '$nama_pegawai'");

	// 	$id_pegawai = $detailPegawai[0]->id_pegawai;
	// 	$id_jabatan = $detailPegawai[0]->jabatan;
	// 	$nip 		= $detailPegawai[0]->nip;

	// 	$getJab  = $this->Ekin_model->select_in('mst_jabatan', 'nama', "WHERE id = '$id_jabatan'");
	// 	$jabatan = $getJab[0]->nama;

	// 	echo  $id_pegawai . '/' . $nip . '/' . $jabatan;
	// }

















	// function edit_data_cuti()
	// {


	// 	$jumlah_data = $this->Ekin_model->select_in('mst_pegawai', 'id_pegawai', "ORDER BY nama ASC");
	// 	$num_rows = count($jumlah_data);

	// 	$offset = $this->uri->segment(3);
	// 	$perpage = 10;



	// 	$this->load->library('pagination');


	// 	$config = array();
	// 	$config["base_url"] = EKIN . "cuti/edit_data_cuti/";
	// 	$config["total_rows"] = $num_rows;
	// 	$config["per_page"] = $perpage;
	// 	$config['use_page_numbers'] = TRUE;
	// 	$config['num_links'] = 2;
	// 	$config['cur_tag_open'] = '&nbsp;<a class="current">';
	// 	$config['cur_tag_close'] = '</a>';
	// 	$config['next_link'] = 'Next';
	// 	$config['prev_link'] = 'Previous';

	// 	$this->pagination->initialize($config);
	// 	if ($offset) {
	// 		$page = ($offset - 1) * $perpage;
	// 	} else {
	// 		$page = 0;
	// 	}
	// 	$data['datalist'] = $this->Ekin_model->getListPegawai($perpage, $page);
	// 	$data['offset'] = $page;
	// 	$data['page'] = $this->pagination->create_links();

	// 	$this->load->view('ekin/cuti/edit_data_cuti', $data);
	// }
}
