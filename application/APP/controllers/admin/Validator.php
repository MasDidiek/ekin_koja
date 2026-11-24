<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Validator  extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Ekin_model');

        $this->load->model('master_model');
        $this->load->model('Pegawai_model');

        $this->db_gaji = $this->load->database('db_penggajian', TRUE);
        $this->Ekin_model->cekSessionLogin();
        $this->load->helper('text');

        $this->db_gaji = $this->load->database('db_penggajian', TRUE);
    }

    public function index()
    {

        $id_user   = $this->session->userdata('id_user');
        $usergroup = $this->session->userdata('usergroup');
        $id_puskesmas = $this->session->userdata('id_puskesmas');
        $jabatan      = $this->session->userdata('jabatan');

        $data['title_page']    = 'Datalist Pegawai';
        $data['validator']    = $this->master_model->getListValidator();

        $this->load->view('admin/validator', $data);
    }

    public function list_pegawai($id_validator, $nama){
        $data['data_pegawai'] = $this->Pegawai_model->getListPegawai($id_validator);
        $data['date_edit'] = $this->master_model->getDataEditValidator( $id_validator);
        $this->load->view('admin/list_pegawai_validator', $data);
    }

    public function remove_pegawai_from_list($id_validator, $nama)
    {
        
       $id_pegawai_array = $this->input->post('id_pegawai');
       for ($i=0; $i < count($id_pegawai_array) ; $i++) { 
            $id_pegawai = $id_pegawai_array[$i];

            $this->db_gaji->where('id_pegawai', $id_pegawai);
            $this->db_gaji->set('id_validator', 0);
            $this->db_gaji->update('mst_pegawai');
       }

       $this->session->set_flashdata('msg', 'Data Pegawai berhasil dihapus dari datalist');

       redirect('admin/validator/list_pegawai/'.$id_validator.'/'.$nama);

    }


    function list_pegawai_unvalidator($id_validator, $nama){

        $data['data_pegawai'] = $this->Pegawai_model->getPegawaiUnPJ();
        $this->load->view('admin/list_pegawai_unvalidator', $data);
    }

    function add_pegawai_to_list($id_validator, $nama){
  
        $id_pegawai_array = $this->input->post('id_pegawai');
        for ($i=0; $i < count($id_pegawai_array) ; $i++) { 
             $id_pegawai = $id_pegawai_array[$i];
 
             $this->db_gaji->where('id_pegawai', $id_pegawai);
             $this->db_gaji->set('id_validator', $id_validator);
             $this->db_gaji->update('mst_pegawai');
        }
 
        $this->session->set_flashdata('msg', 'Data Pegawai berhasil ditambahkan di datalist');
 
        redirect('admin/validator/list_pegawai/'.$id_validator.'/'.$nama);
 
    }

    public function add_validator()
    {
        $data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
        $this->load->view('admin/add_validator', $data);
    }

    public  function edit_validator($id_validator, $nama){
        $data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
        $data['date_edit'] = $this->master_model->getDataEditValidator( $id_validator);
        $this->load->view('admin/edit_validator', $data);
    }

    function edit_process($id_validator){
        $nip  = $this->input->post('nip');
        $nrk      = $this->input->post('nrk');
        $nama = $this->input->post('nama');
        $id_puskesmas = $this->input->post('id_puskesmas');

        
        $new_array = array(
            'nama' => $nama,
            'nip' => $nip,
            'nrk' => $nrk,
            'id_puskesmas' => $id_puskesmas,
            'ket' => $this->input->post('keterangan')


        );

        $this->db->where('id_validator', $id_validator);
        $this->db->update('mst_validator', $new_array);

        $this->session->set_flashdata('msg', 'Data Berhasil disimpan');

        redirect('admin/validator/index');
    }

    

    public function insert()
    {
        $nip  = $this->input->post('nip');
        $nrk      = $this->input->post('nrk');
        $nama = $this->input->post('nama');
        $id_puskesmas = $this->input->post('id_puskesmas');
        $jabatan = $this->input->post('jabatan');


        $new_array = array(
            'nama' => $nama,
            'nip' => $nip,
            'nrk' => $nrk,
            'password' => md5(123456),
            'id_puskesmas' => $id_puskesmas,
            'jabatan' => $jabatan,
            'ket' => $this->input->post('keterangan')


        );


        $this->db->insert('mst_validator', $new_array);

        $this->session->set_flashdata('msg', 'Data Berhasil disimpan');

        redirect('admin/validator/index');
    }

    public function update_all()
    {

        $id_peg = $this->input->post('id_pegawai');
        $gp = $this->input->post('gp');
        $pengali = $this->input->post('pengali');


        for ($i = 0; $i < count($id_peg); $i++) {
            $id_pegawai = $id_peg[$i];
            $pengali_db = $pengali[$i];
            $gaji_pokok = $gp[$i];

            $jadi_pokok2 = str_replace(".", "", $gaji_pokok);

            $new_array = array(
                'gaji_pokok' => $jadi_pokok2,
                'pengali' => $pengali_db,

            );


            $this->db->where('id_pegawai', $id_pegawai);
            $this->db->update('mst_pegawai', $new_array);
        }

        echo 'data updated.....';
    }


    public function edit_pegawai($id_pegawai, $nama)
    {
        $id_user   = $this->session->userdata('id_user');
        $usergroup = $this->session->userdata('usergroup');

        $data['menu'] = $this->master_model->getMenu($usergroup);

        $data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
        $data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
        $data['mst_bagian'] = $this->Ekin_model->select_in('mst_bagian_kerja', '*', 'order by id ASC');
        $data['data_edit']         = $this->Pegawai_model->getEditPegawai($id_pegawai);
        $data['listValidator']   = $this->master_model->getListValidator();

        $this->load->view('admin/data_pegawai/edit_data_pegawai', $data);
    }

    public function change_password()
    {
        $id_user   = $this->session->userdata('id_user');
        $usergroup = $this->session->userdata('usergroup');

        $this->load->view('admin/change_password');
    }

    public function update_process()
    {
        $nip   = $this->session->userdata('nip');
        $usergroup = $this->session->userdata('usergroup');

        $curr_pass   = $this->input->post('curr_pass');
        $new_pass   = $this->input->post('new_pass');
        $confirm_pass   = $this->input->post('confirm_pass');

        $password  = md5($curr_pass);
        $qry = $this->db->get_where('mst_validator', array('nip'=> $nip, 'password'=> $password));
        $cek = $qry->num_rows();
        
        if($cek==0){
            //password lama salah
            $this->session->set_flashdata('msg','error_curr_pass');
            redirect('admin/validator/change_password');
        }else{

            if($new_pass !== $confirm_pass){
                $this->session->set_flashdata('msg','error_match_pass');
                redirect('admin/validator/change_password');
            }else{

                $password  = md5($new_pass);

                $this->db->where('nip', $nip);
                $this->db->set('password', $password);
                $this->db->update('mst_validator');

                $this->session->set_flashdata('msg','success');
                redirect('admin/validator/change_password');
            }

            //password lama benar
        }

        



    }
}
