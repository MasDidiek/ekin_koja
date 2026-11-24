<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Absensi  extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Ekin_model');
        //$this->db = $this->load->database('ekin', true);
        $this->load->model('Laporan_model');
        $this->load->model('Master_model');
        $this->load->model('Absensi_model');
        $this->load->model('Pegawai_model');


        $this->Ekin_model->cekSessionLogin();
        $this->load->helper('text');
    }

    public function index()
    {
        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');
        $periode = $tahun . '-' . $bulan;
        $periode = date('Y-m', strtotime($periode));
        $id_validator = $this->session->userdata('id_validator_session');


        $id_puskesmas_selected = $this->session->userdata('id_puskesmas_selected');
        if ($id_puskesmas_selected == '') {
            $id_puskesmas_selected = 0;
        }
        #print_array($this->session->userdata);
        $usergroup               = $this->session->userdata('usergroup');
        $id_user   = $this->session->userdata('id_user');
        $data['menu']         = $this->Master_model->getMenu($usergroup);
        $data['list_pegawai']    = $this->Absensi_model->getDataPegawaiByPuskesmas('*', $id_puskesmas_selected);
        $data['validator']    = $this->Ekin_model->getValidator($id_user);
        $data['puskesmas'] = $this->Master_model->getListPuskesmas();
        $this->load->view('admin/absensi/main', $data);
    }

    function filter_data()
    {
        $this->session->set_userdata($this->input->post());

        redirect('admin/absensi/index');
    }

    public function lihat_absensi($pin, $id_pegawai)
    {
        $data['detail_pegawai']    = $this->Absensi_model->detailPegawaiById($id_pegawai);
        $this->load->view('admin/absensi/lihat_absensi', $data);
    }
}
