<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Api_cuti extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Ekin_model');
        $this->load->model('master_model');
        $this->load->model('Pegawai_model');
        $this->load->model('Cuti_model');
        $this->load->model('Absensi_model');

        //$this->Ekin_model->cekSessionLogin();
    }


 

    function send_data_cuti_pegawai()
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


        //print_array( $decoded);
        //If json_decode failed, the JSON is invalid.
        if (!is_array($decoded)) {
            throw new Exception('Received content contained invalid JSON!');
        }

        $nip            = $decoded['nip'];
        $alasan_cuti    = $decoded['alasan_cuti'];
        $jns_cuti       = $decoded['jns_cuti'];
        $data_cuti      = $decoded['data_cuti'];

        //print_array($data_cuti);

        $detPegawai = $this->Absensi_model->detailPegawaiByNip($nip);
        $id_pegawai = $detPegawai[0]->id_pegawai;


        $status = '';
        for ($i = 0; $i < count($data_cuti); $i++) {
            $tanggal = $data_cuti[$i]['tanggal'];
            $cekData = $this->Absensi_model->getCuti($id_pegawai, $tanggal);


            if (empty($cekData)) {
                $this->Absensi_model->insertCuti($id_pegawai, $tanggal, $jns_cuti, $alasan_cuti);
                $status = 'data_inserted';
            } else {
                $status = 'data_exist';
            }
        }


        echo  json_encode($status);
    }


    function getDataCuti()
    {
        $sql = "SELECT a.id as id_cuti, a.check_kapus, a.tgl as tgl_pengajuan, a.id_pegawai, a.jns_cuti, a.alasan_cuti, a.tgl_dari, a.tgl_sampai, a.alamat_cuti, b.nama, b.nip, d.nama as jabatan, e.nama as puskesmas, c.nama as nama_pengganti
               FROM `ts_cuti` a
               LEFT JOIN mst_pegawai b ON a.id_pegawai = b.id_pegawai
               LEFT JOIN mst_pegawai c ON a.id_pengganti = c.id_pegawai
               LEFT JOIN mst_jabatan d ON b.jabatan = d.id
               LEFT JOIN mst_puskesmas e ON b.id_puskesmas = e.id_puskesmas
               WHERE tgl_dari >= '2021-08-01' AND a.status = 0 ORDER BY a.`tgl_dari` ASC";
        $qry = $this->db->query($sql);
        $row = $qry->result();

        $dataGet = array(
            'status' => 200,
            'data' => $row
        );

        echo json_encode($dataGet);
    }



    function approve_pengajuan_cuti()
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


        //print_array( $decoded);
        //If json_decode failed, the JSON is invalid.
        if (!is_array($decoded)) {
            throw new Exception('Received content contained invalid JSON!');
        }

        print_array($decoded);

        /*
        $id_cuti = $decoded['id_cuti'];
        $status  = $decoded['status'];
        $note    = $decoded['note'];


        $this->db->where('id', $id_cuti);
        $this->db->set('status', $status);
        $this->db->set('alasan_tolak', $note);
        $this->db->update('ts_cuti');


        $getCutiHarian = $this->Cuti_model->getDetailCuti($id_cuti);

        $hari_cuti  = $getCutiHarian[0]->hari_cuti;
        $id_pegawai = $getCutiHarian[0]->id_pegawai;


        $this->master_model->update_data_cuti_pegawai($id_pegawai, $hari_cuti);

        $return_data = 200;

        echo $return_data;*/
    }


    function updateCutiPegawai()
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


        //print_array( $decoded);
        //If json_decode failed, the JSON is invalid.
        if (!is_array($decoded)) {
            throw new Exception('Received content contained invalid JSON!');
        }




        $id_cuti        = $decoded['id_cuti'];
        $nip_pengganti  = $decoded['nip_pengganti'];

        $jns_cuti       = $decoded['jns_cuti'];

        $hari           = $decoded['hari'];
        $start_date     = $decoded['start_date'];
        $end_date       = $decoded['end_date'];

        $this->db->select('id_pegawai');
        $this->db->where('nip', $nip_pengganti);
        $qry = $this->db->get('mst_pegawai');
        $row = $qry->result();
        $id_pegawai_pengganti = $row[0]->id_pegawai;

        $newArray = array(
            'id_pengganti' => $id_pegawai_pengganti,
            'tgl_dari' => format_db($start_date),
            'tgl_sampai' => format_db($end_date),
            'hari_cuti' => $hari,
            'jns_cuti' => $jns_cuti
        );

        $this->db->where('id', $id_cuti);
        $this->db->update('ts_cuti', $newArray);

        $return_data = 200;

        echo $return_data;
    }



    function delete_cuti($id_cuti)
    {
        $this->db->select('status, hari_cuti, id_pegawai');
        $qry = $this->db->get_where('ts_cuti', array('id' => $id_cuti));
        $row = $qry->result();

        $status       = $row[0]->status;
        $hari_cuti    = $row[0]->hari_cuti;
        $id_pegawai   = $row[0]->id_pegawai;

        if ($status == 1) {
            //udah disetujui // ambil sisa cuti pegawai

            $sisa_cuti = $this->Cuti_model->getSisaCuti($id_pegawai);
            $total     = $sisa_cuti + $hari_cuti;
            $this->Cuti_model->updateTotalCuti($id_pegawai, $sisa_cuti);
        }


        $this->db->where('id', $id_cuti);
        $this->db->delete('ts_cuti');

        $return_data = 200;

        echo $return_data;
    }

    function ubah_status_cuti($id_cuti, $new_status)
    {
        $this->db->select('status, hari_cuti, id_pegawai');
        $qry = $this->db->get_where('ts_cuti', array('id' => $id_cuti));
        $row = $qry->result();

        $status       = $row[0]->status;
        $hari_cuti    = $row[0]->hari_cuti;
        $id_pegawai   = $row[0]->id_pegawai;

        if ($status == 1) {
            //udah disetujui // ambil sisa cuti pegawai

            $sisa_cuti = $this->Cuti_model->getSisaCuti($id_pegawai);

            if ($new_status  == 1) {
                //klo mau menyetujui cuti
                $total     = $sisa_cuti - $hari_cuti;
                $this->Cuti_model->updateTotalCuti($id_pegawai, $total);
            } else {
                $total     = $sisa_cuti + $hari_cuti;
                //klo mau mebatalkan, merubah jadi pending dan merubah jadi tolak
                $this->Cuti_model->updateTotalCuti($id_pegawai, $total);
            }
        }


        $this->db->where('id', $id_cuti);
        $this->db->set('status', $new_status);
        $this->db->update('ts_cuti');


        $return_data = 200;

        echo $return_data;
    }

    function kalenderCuti($periode)
    {


        $new_array = array();

        $lastDate = date('t', strtotime($periode));

        for ($a = 0; $a < $lastDate; $a++) {
            $tgl = $a + 1;

            $new_date = $periode . '-' . $tgl;
            $formated_date = format_db($new_date);
            $getCutiHarian = $this->Cuti_model->getCutiPerhari($formated_date);

            $new_array[] = array(
                'tanggal' => $formated_date,
                'datalist' => $getCutiHarian,
            );
        }

        $dataGet = array(
            'status' => 200,
            'data' => $new_array
        );


        echo json_encode($dataGet);
    }


    function getDetailCuti($id_cuti)
    {
        $getCutiHarian = $this->Cuti_model->getDetailCuti($id_cuti);

        $dataGet = array(
            'status' => 200,
            'data' => $getCutiHarian
        );


        echo json_encode($dataGet);
    }
}
