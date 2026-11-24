<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Cuti  extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Ekin_model');

		$this->load->model('Absensi_model');
		$this->load->model('Pegawai_model');
		$this->load->model('Presensi_model');
		$this->load->model('Cuti_model');
        $this->load->model('Master_model');
		$this->Ekin_model->cekSessionLogin();
		$this->load->helper('text');
	}
    public function index()
	{

		$id_user   = $this->session->userdata('id_user');
		$usergroup = $this->session->userdata('usergroup');
		$id_puskesmas = $this->session->userdata('id_puskesmas');
		$jabatan      = $this->session->userdata('jabatan');

		$data['data_cuti']= $this->Cuti_model->dataCutiPegawai();
		$this->load->view('admin/cuti/main', $data);
	}



    function testData(){


        
        $testData = array(
            'pendidikan' => 'test',
            'ket' => 'test keterangan'
        );

        $this->db->insert('mst_pendidikan', $testData);

        
        echo  json_encode('data berhasil disimpan');

        
    }

    function change_date(){
		$this->session->set_userdata($this->input->post());
		redirect('admin/cuti/pengajuan_cuti');
	}


    function pengajuan_cuti($status=0){
        $nip   = $this->session->userdata('nip');
        $id_pegawai   = $this->session->userdata('id_validator');
        $jabatan   = $this->session->userdata('jabatan');
        $usergroup = $this->session->userdata('usergroup');
        $id_puskesmas = $this->session->userdata('id_puskesmas');


        if($jabatan=='kasatpel_ukm'){
            $datacuti = $this->Cuti_model->getDataCutiPegawaiPerRumpun('ukm');
        }else if($jabatan=='kasatpel_ukp'){
            $datacuti = $this->Cuti_model->getDataCutiPegawaiPerRumpun('ukp');
        }else if($jabatan=='kapuskel'){
            $datacuti = $this->Cuti_model->getDataCutiPegawaiKelurahan($id_puskesmas);
        }else{
            //ktu
            $datacuti = $this->Cuti_model->getDataCutiPegawaiPerRumpun('admen', 'ktu', $status);
        }

        $data['data_cuti']= $datacuti;
		$this->load->view('admin/cuti/pengajuan_cuti', $data);

    }

    function detail_cuti($id_cuti){
        $data['detail_cuti'] = $this->Cuti_model->getDetailCuti($id_cuti);
        $this->load->view('admin/cuti/detail_cuti', $data);

    }


    function detail_hari_cuti($id_cuti){
        $data['detail_cuti'] = $this->Cuti_model->getDetailCuti($id_cuti);
        $data['detail_hari_cuti'] = $this->Cuti_model->getListHariCuti($id_cuti);
        $this->load->view('admin/cuti/detail_hari_cuti', $data);
    }


    
    function ubah_cuti($id_cuti){
        $data['detail_cuti'] = $this->Cuti_model->getDetailCuti($id_cuti);
        $data['detail_hari_cuti'] = $this->Cuti_model->getListHariCuti($id_cuti);
        $this->load->view('admin/cuti/ubah_cuti', $data);

    }

    function update_cuti($id_cuti, $status, $id_pegawai){
        $start_date     = $this->input->post('start_date');
		$end_date       = $this->input->post('end_date');
		$jns_cuti       = $this->input->post('jns_cuti');

       

		$date1 = strtotime($start_date);
		$date2 = strtotime($end_date);
		$nama_pengganti  = $this->input->post('nama_pengganti');
		$alasan_cuti     = $this->input->post('alasan_cuti');
		$tlp             = $this->input->post('tlp');
		$alamat          = $this->input->post('alamat');

        $jns_jam_kerja             = $this->input->post('jns_jam_kerja');
		$jns_pegawai          = $this->input->post('jns_pegawai');

    

		$nama_pengganti = $this->input->post('nama_pengganti');
		$id_pengganti   = $this->Cuti_model->getPegawaiIDByName($nama_pengganti);

		// $nip   = $this->session->userdata('nip');
		// $detail_pegawai_cuti = $this->Cuti_model->getDataEditPegawai($id_pegawai); //cuti



        // print_array($detail_pegawai_cuti);
		// $jns_pegawai         = $detail_pegawai_cuti[0]->jns_pegawai;
        // $jns_jam_kerja       = $detail_pegawai_cuti[0]->jns_jam_kerja;
       

     
		$today = date('Y-m-d');
		$diff = dateDifference(format_db($start_date), $today);

      

		if($date2 < $date1){
			$this->session->set_flashdata('message','<div class="alert alert-danger"><strong><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-exclamation-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
					<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
					<path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
					<path d="M12 9v4"></path>
					<path d="M12 16v.01"></path>
				</svg> </strong>Tanggal tidak valid, periksa kembali tanggal cuti</div>');

                redirect('admin/cuti/ubah_cuti/'.$id_cuti);

		}



		if($id_pengganti==0){
			$this->session->set_flashdata('message','<div class="alert alert-danger"><strong><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-exclamation-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
					<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
					<path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
					<path d="M12 9v4"></path>
					<path d="M12 16v.01"></path>
				</svg> Gagal menyimpan data! </strong>Pengganti cuti tidak ditemukan didalam database</div>');

                redirect('admin/cuti/ubah_cuti/'.$id_cuti);

		}else{
            $datediff     = dateDifference($start_date, $end_date);


         

                    if($jns_cuti == 3 || $jns_jam_kerja=='shift'){
                            //cuti melahirkan
                        $countDateCuti = 0;
                        $arrayHariCuti = array(format_db($start_date));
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

                        $data_cuti = $this->Cuti_model->getHariCuti($datediff,$start_date );
                        $jumlh_hari_cuti = $data_cuti[0];
                        $list_hari_cuti  = $data_cuti[1];

                    
                    }

                    if($status==1){
                        //klo sudah disetujui, ubah potongan cutinya
                        $log_cuti = $this->Cuti_model->getLogCutiByIdCuti($id_cuti);

                        for ($t=0; $t < count($log_cuti) ; $t++) { 
         

                                $id_pegawai = $log_cuti[$t]->id_pegawai;
                                $kode_jns_cuti = $log_cuti[$t]->kode_jns_cuti;
                                $jumlah_hari = $log_cuti[$t]->jumlah_hari;

                                if($kode_jns_cuti=='TAHUNAN'){
                                    $colm = 'sisa_cuti_2023';
                                }else if($kode_jns_cuti=='SISACUTI'){
                                    $colm = 'sisa_cuti_2022';
                                }else{
                                    //cuber
                                    $colm = 'piket_cuber';
                                }

                               $this->Cuti_model->deleteLogCuti($id_cuti);
                               #$this->Cuti_model->rollBackSisaCuti($id_pegawai, $colm, $jumlah_hari);   
                               
                        }


                        //jika cuti sudah disetujui, ubah status jadi pending menunggu acc kapuskec dan KTU
                        $new_data = array(
                            'tgl_dari' => format_db($start_date),
                            'tgl_sampai' => format_db($end_date),
                            'jns_cuti' => $jns_cuti,
                            'hari_cuti' => $jumlh_hari_cuti,
                            'alasan_cuti' =>  $this->input->post('alasan_cuti'),
                            'alamat_cuti' => $this->input->post('alamat'),
                            'no_tlp' => $this->input->post('tlp'),
                            'id_pengganti' => $id_pengganti,
                            'status' => 0,
                            'check_ktu'=> 0,
                            'check_kapuskec' => 0
                            
                        );
                    }else{
  
                        $new_data = array(
                            'tgl_dari' => format_db($start_date) ,
                            'tgl_sampai' => format_db($end_date),
                            'jns_cuti' => $jns_cuti,
                            'hari_cuti' => $jumlh_hari_cuti,
                            'alasan_cuti' =>  $this->input->post('alasan_cuti'),
                            'alamat_cuti' => $this->input->post('alamat'),
                            'no_tlp' => $this->input->post('tlp'),
                            'id_pengganti' => $id_pengganti
                            
                        );
                    }

           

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
			</svg> Berhasil!!! </strong>Data cuti berhasil diubah</div>');

            redirect('admin/cuti/ubah_cuti/'.$id_cuti);

		}

	}

    function pembatalan_cuti($id_cuti){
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
			$this->Cuti_model->updateSisaCuti($id_pegawai,  $sisa_cuti_n, $sisa_cuti_n1, 0);
        } // jika cuti sudah disetujui, maka cuti dikembalikan

        $status = 3; #dibatalkan
        $this->Cuti_model->updateStatusCuti($id_cuti, $status);

        $this->session->set_flashdata('message', '<span class="text-success"> Pengajuan cuti telah dibatalkan.</span>');


        redirect('admin/cuti/detail_cuti/'.$id_cuti );
    }


    function print_cuti($id_cuti)
	{
		$id_pegawai = $this->session->userdata('id_user');
		$usergroup  = $this->session->userdata('usergroup');


        $data['detail_cuti'] = $this->Cuti_model->getDetailCuti($id_cuti);

		$this->load->view('cuti/print_cuti', $data);
	}


    function approval_cuti($status, $id_cuti){

        $message = $this->Cuti_model->approvePengajuanCuti($status, $id_cuti);
        $this->session->set_flashdata('message','<strong>Success!!! </strong> Cuti telah disimpan');

		redirect('admin/cuti/detail_cuti/'.$id_cuti);

    }

    function log_cuti($case, $id_pegawai){

		$nip        = $this->session->userdata('nip');
		$usergroup  = $this->session->userdata('usergroup');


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

		$data['detail_pegawai']  =  $this->Cuti_model->getDetailPegawaiByNIP($nip);

		
		$this->load->view('cuti/sisa_cuti', $data);

	}

    function approval_cuti_ktu($id_cuti){

        $status   = $this->input->post('status');

         $message = $this->Cuti_model->approvePengajuanCutiKTU($status, $id_cuti);
         $this->session->set_flashdata('message','<strong>Success!!! </strong> Cuti telah disetujui');

		redirect('admin/cuti/detail_cuti/'.$id_cuti);
    }


   


    // $this->session->set_flashdata('message_error','<div class="alert alert-danger"><strong><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-exclamation-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
    //     <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
    //     <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
    //     <path d="M12 9v4"></path>
    //     <path d="M12 16v.01"></path>
    // </svg> </strong>Tanggal tidak valid, periksa kembali tanggal cuti</div>');



    //     if($jns_pegawai=='pns'){
    //           redirect('cuti/index');
    //     }else{
    //        redirect('cuti/pengajuan_cuti');
    //     }














    function update_data_ransaksi_cuti()
    {

        $content = file_get_contents("php://input");

        //Make sure that it is a POST request.
        if (strcasecmp($_SERVER['REQUEST_METHOD'], 'POST') != 0) {
            throw new Exception('Request method must be POST!');
        }

        //Make sure that the content type of the POST request has been set to application/json
        $contentType = isset($_SERVER["CONTENT_TYPE"]) ? trim($_SERVER["CONTENT_TYPE"]) : '';
        if (strcasecmp($contentType, 'application/json') != 0) {
            throw new Exception('Content type must be: application/json');
        }

        //Attempt to decode the incoming RAW post data from JSON.
        $decoded = json_decode($content, true);


        #print_array( $decoded);
        //If json_decode failed, the JSON is invalid.
        if (!is_array($decoded)) {
            throw new Exception('Received content contained invalid JSON!');
        }


        $testData = array(
            'pendidikan' => 'test',
            'ket' => 'test keterangan'
        );

        $this->db->insert('mst_pendidikan', $testData);


        // $nip            = $decoded['nip'];
        // $alasan_cuti    = $decoded['alasan_cuti'];
        // $jns_cuti       = $decoded['jns_cuti'];
        // $data_cuti      = $decoded['data_cuti'];

        // //print_array($data_cuti);

        // $detPegawai = $this->Absensi_model->detailPegawaiByNip($nip);
        // $id_pegawai = $detPegawai[0]->id_pegawai;


        // $status = '';
        // for ($i = 0; $i < count($data_cuti); $i++) {
        //     $tanggal = $data_cuti[$i]['tanggal'];
        //     $cekData = $this->Absensi_model->getCuti($id_pegawai, $tanggal);


        //     if (empty($cekData)) {
        //         $this->Absensi_model->insertCuti($id_pegawai, $tanggal, $jns_cuti, $alasan_cuti);
        //         $status = 'data_inserted';
        //     } else {
        //         $status = 'data_exist';
        //     }
        // }


        echo  json_encode('data brehasildisimpan');
    }


}