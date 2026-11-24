<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mesin_absensi extends CI_Controller
{


	public function __construct()
	{
		parent::__construct();
		$this->load->model('Sinkron_model');

		$this->load->model('Absensi_model');
		$this->load->model('Pegawai_model');
		$this->load->model('Presensi_model');

		$this->load->helper('text');
	}

	public function index()
	{

        $data['mesin_absensi'] = $this->Presensi_model->getListMesin();

        $this->load->view('admin/mesin_absensi/list_mesin', $data);

    }

    public function list_user($serial_number)
    {
       
        $detail_mesin = $this->Presensi_model->detailMesin($serial_number);
        $ip_address   = $detail_mesin[0]->ip_address;
        $data['list_user']    = $this->Sinkron_model->getListUserMesin($ip_address);
        $data['detail_mesin'] = $detail_mesin;

        $this->load->view('admin/mesin_absensi/list_user', $data);
    }

    function detail_user($pin, $ip_address){
     
        $data['dataPresensi']   = $this->Sinkron_model->getDataAbsenMesin($ip_address, $pin);
      
        #print_array($data['dataPresensi'] );
        $data['detail_pegawai'] = $this->Presensi_model->getdetPegawaiBYNIP($pin);
        $data['sidik_jari']   = $this->Sinkron_model->getSidikJari($ip_address, $pin);

        $this->load->view('admin/mesin_absensi/data_absensi',$data);
    }


    public function insert_user($ip_address, $serial_number)
    {
        $pin  = $this->input->post('pin');
        $nama = $this->input->post('nama');

        $insert_user = $this->Sinkron_model->insertUser($ip_address, $pin, $nama);

        $this->session->set_flashdata('msg_insert', '<div class="alert alert-success">User berhasil ditambahkan</div>');
        redirect('admin/mesin_absensi/list_user/'.$serial_number);



    }
    function getDataPresensi($ip_address){
        $data_presensi = $this->Sinkron_model->tarikDataAll($ip_address);

        print_array($data_presensi);

        
    }

    function  refresh_mesin($ip_address){
         $cekStatusOnlineMesin = $this->Sinkron_model->cekKoneksi($ip_address);

         if($cekStatusOnlineMesin){
            $statusMesin = 1;
        }else{
            $statusMesin = 0;
        }


        $this->Presensi_model->updateStatusMesinAbsensi($ip_address,$statusMesin );
       

        redirect('admin/mesin_absensi/index');
    }

    function edit_mesin(){

        $serial_number = $this->input->post('serial_no');

        $detail_mesin = $this->Presensi_model->detailMesin($serial_number);

        echo ' <div class="mb-3">
                    <label>Serial Number</label>
                    <input type="text" class="form-control" name="sn" value="'.$detail_mesin[0]->serial_number.'">
                
            </div>
            <div class="mb-3">
                    <label>IP Address</label>
                    <input type="text" class="form-control" name="ip_address" " value="'.$detail_mesin[0]->ip_address.'">
                
            </div>
            <div class="mb-3">
                    <label>Puskesmas</label>
                    <input type="text" class="form-control" name="nama_mesin" " value="'.$detail_mesin[0]->nama_mesin.'">
                
            </div>
            <input type="hidden" name="action" value="edit">';
     

    }

    public function insert_sidik_jari($ip_address)
    {
        $pin  = $this->input->post('pin');
        $fingerID = $this->input->post('fn');
        $template = $this->input->post('temp');

        $insert_user = $this->Sinkron_model->insertSidikJari($ip_address, $pin, $template, $fingerID);

        $this->session->set_flashdata('message', '<div class="alert alert-success">Sidik jari berhasil ditambahkan</div>');
        redirect('mesin_absensi/detail_user/'.$pin.'/'.$ip_address);



    }

    function insertUpdateMesin(){
        $this->Presensi_model->insertUpdateMesinAbsensi();

        $this->session->set_flashdata('message', 'Data mesin absensi berhasil diupdate');
        redirect('admin/mesin_absensi/index');

    }
    


    public function delete_user($pin, $ip_address, $serial_number)
    {
        $delete_user = $this->Sinkron_model->deleteUser($pin, $ip_address);

        $this->session->set_flashdata('msg_delete', $delete_user);

        redirect('mesin_absensi/list_user/'.$serial_number);
    }
}