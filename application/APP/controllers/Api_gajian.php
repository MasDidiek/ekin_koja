<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Api_gajian extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_api_gajian');
        $this->load->model('master_model');
    }


    function index()
    {
        ini_set("allow_url_fopen", 1);
        $url = 'http://puskesmascilincing.id/gajian/penggajian/master/getDataGaji';

        echo $url;
        $ch = curl_init();
        // IMPORTANT: the below line is a security risk, read https://paragonie.com/blog/2017/10/certainty-automated-cacert-pem-management-for-php-software
        // in most cases, you should set it to true
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        $result = curl_exec($ch);
        curl_close($ch);

        echo $result;

        $obj = json_decode($result);

        print_array($obj);
        echo $obj;
        exit;
        //API Url

        $dataObj = $obj->data;
        $data['datalist'] = $dataObj;
        $this->load->view('api_gajian', $data);
    }


    function dataGet()
    {
        $data = '';
        $obj = json_decode($data);



        $datalist = $obj->data;

        echo '<table border="1" width="100%">
			 <tr>
			  
			   <th>NIP API</th>
			   <th>Nama API</th>
			   <th>NIP DB</th>
			    <th>Nama DB</th>
			   <th>Gaji Pokok</th>
			   <th>Pengali</th>
			   <th>TKD Pokok</th>
			 </tr>
			';

        for ($a = 0; $a < count($datalist); $a++) {
            $NIP = $datalist[$a]->NIP;
            $nama = $datalist[$a]->nama;
            $gaji_pokok = $datalist[$a]->gajiPokok;
            $pengkalian = $datalist[$a]->pengkalian;
            $tkd_pokok  = $datalist[$a]->tkd_pokok;

            if ($NIP <> '') {
                $dataPegawai  = $this->model_api_gajian->getDataPegawai($NIP);
                $nip2         = $dataPegawai[0]->nip;
                $id_pegawai2  = $dataPegawai[0]->id_pegawai;
                $nama2        = $dataPegawai[0]->nama;
            } else {
                $nip2  = '';
                $id_pegawai2  = '';
                $nama2        =  '';
            }



            echo '<tr>
						 <td>' . $NIP . '</td>
						 <td>' . $nama . '</td>
						 <td>' . $nip2 . '</td>
						 <td>' . $nama2 . '</td>
						 <td>' . rupiah($gaji_pokok) . '</td>
						 <td>' . $pengkalian . '</td>
						 <td>' . rupiah($tkd_pokok) . '</td>
					
				</tr>';

            //$this->model_api_gajian->updateDataGajiPokok($NIP, $gaji_pokok);
            //$this->model_api_gajian->updateDataPerhitunganGaji($id_pegawai, $gaji_pokok, $pengkalian, $tkd_pokok);


        }


        echo '</table>';
    }

    function getDataUpdatePegawai()
    {


        $qry = $this->db->get('mst_pegawai');

        $datalist = $qry->result();

        $data = array(
            'data' => $datalist,
            'status' => '200'
        );


        echo  json_encode($data);
    }

    function getDataCapaian($bulan, $tahun)
    {

        /* $sql = "SELECT a.id_pegawai, a.total, b.nip, b.nama, c.bpjs_kes, c.bpjs_kerja, a.bulan, a.tahun, b.jabatan
            FROM ts_rekap_tkd a
            LEFT JOIN mst_pegawai b ON a.id_pegawai = b.id_pegawai
            LEFT JOIN perhitungan_tkd c ON a.id_pegawai = c.id_pegawai
            WHERE bulan = $bulan AND tahun = $tahun ORDER BY total ASC";*/

        $sql = "SELECT a.nama,  a.status_kerja, a.jabatan, a.tgl_masuk, a.npwp, a.no_rekening, a.id_pegawai, a.nip, a.status_kerja, b.total AS total_capaian,  d.*
			FROM mst_pegawai a
			LEFT JOIN ts_rekap_tkd b ON a.id_pegawai = b.id_pegawai
			LEFT JOIN perhitungan_tkd d ON a.id_pegawai = d.id_pegawai
			WHERE b.bulan='$bulan' AND b.tahun = '$tahun' ORDER BY a.jabatan ASC";


        $qry = $this->db->query($sql);
        $row = $qry->result();


        $array = 0;
        for ($a = 0; $a < count($row); $a++) {
            $id_pegawai = $row[$a]->id_pegawai;

            $statusKerja = $row[$a]->status_kerja;
            if ($statusKerja == 3) {
                $cuti_melahirkan = 1;
                //$total_capaian   = 50;
            } else {
                $cuti_melahirkan = 0;
                //$total_capaian   = $row[$a]->total_capaian;
            }



            $new_array[] = array(
                'id_pegawai' => $id_pegawai,
                'nip' => $row[$a]->nip,
                'nama' => $row[$a]->nama,
                'total' => $row[$a]->total_capaian,
                'id_jabatan' => $row[$a]->jabatan,
                'bpjs_kes' => $row[$a]->bpjs_kes,
                'bpjs_kerja' => $row[$a]->bpjs_kerja,
                'cuti_melahirkan' => $cuti_melahirkan,
                'bulan' => $bulan,
                'tahun' => $tahun,
            );
        }

        // print_array($new_array);
        $data = array(
            'data' => $new_array,
            'status' => '200'
        );


        //print_Array($data);
        echo  json_encode($data);
    }


    function getDataPengjuanCuti()
    {
        $url = "http://puskesmascilincing.id/ekin/api_cuti/test";

        echo $url;
        $body = ['foo' => 'bar'];
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);

        $json_response = curl_exec($ch);

        echo $json_response;
        curl_close($ch); //important, always close cURL connections.
        $parsed_response = json_decode($json_response);
        var_dump($parsed_response);
    }




    function curlData($url)
    {

        ini_set("allow_url_fopen", 1);

        $ch = curl_init();
        // IMPORTANT: the below line is a security risk, read https://paragonie.com/blog/2017/10/certainty-automated-cacert-pem-management-for-php-software
        // in most cases, you should set it to true
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        $result = curl_exec($ch);
        curl_close($ch);

        echo 'ini hasilnyua ' . $result;

        //$obj = json_decode($result);
        // $data = $obj->data;

        return $result;
    }




    function update_data()
    {

        $url = "http://puskesmascilincing.id/gajian/penggajian/master/ApiGetPegawai";

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $headers = array(
            "Accept: application/json",
        );
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        curl_close($curl);
        var_dump($resp);


        exit;

        ini_set("allow_url_fopen", 1);
        $url = 'http://puskesmascilincing.id/gajian/penggajian/master/ApiGetPegawai';
        $ch = curl_init($url);
        // IMPORTANT: the below line is a security risk, read https://paragonie.com/blog/2017/10/certainty-automated-cacert-pem-management-for-php-software
        // in most cases, you should set it to true
        //curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // curl_setopt($ch, CURLOPT_URL, $url);
        $result = curl_exec($ch);
        curl_close($ch);
        $obj = json_decode($result, true);


        var_dump(json_decode(file_get_contents($url), true));


        // $datalist = $obj->data;

        print_array($obj);

        // for($a=0; $a < count($datalist); $a++){
        // 	$NIP = $datalist[$a]->NIP;
        // 	$nama = $datalist[$a]->nama;
        // 	$gaji_pokok = $datalist[$a]->gaji_pokok;
        // 	$pengkalian = $datalist[$a]->pengkalian;

        // 	$dataPegawai = $this->model_api_gajian->getDataGajiPokok($NIP);
        // 	$gp          = $dataPegawai[0]->gaji_pokok;
        // 	$id_pegawai  = $dataPegawai[0]->id_pegawai;
        // 	$tkd_pokok   = $gaji_pokok*$pengkalian;
        // 	$this->model_api_gajian->updateDataGajiPokok($NIP, $gaji_pokok);
        // 	$this->model_api_gajian->updateDataPerhitunganGaji($id_pegawai, $gaji_pokok, $pengkalian, $tkd_pokok);


        // }


        // redirect('api_gajian/index/success');
    }

    function getIDPegawai($pin)
    {

        $sql = "SELECT id_pegawai FROM mst_pegawai WHERE nip like '%$pin'";
        $qry = $this->db->query($sql);
        $row = $qry->result();

        if (!empty($row)) {
            $id_pegawai = $row[0]->id_pegawai;
        } else {
            $id_pegawai = 0;
        }


        return $id_pegawai;
    }


    function receiveDataPenggajian()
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

        $nama        = $decoded[0]['nama'];
        $nip        = $decoded[0]['nip'];
        $pengali    = $decoded[0]['pengali'];
        $gaji_pokok = $decoded[0]['gaji_pokok'];


        $dataPegawai = $this->master_model->getPegawaiByNip($nip);

        if (!empty($dataPegawai)) {
            echo 1;
            $this->db->where('nip', $nip);
            $this->db->set('gaji_pokok', $gaji_pokok);
            $this->db->set('pengali', $pengali);
            $this->db->update('mst_pegawai');
        } else {

            echo $nama . ' tidak berhasil di update';
            echo 2;
        }

        return true;
    } //close function



    function updateDataPPH()
    {
        $qry       = $this->db->get('tbl_import_pajak');
        $rowData  = $qry->result();


        echo '<table width="50%" border="1">';
        for ($a = 0; $a < count($rowData); $a++) {
            $nama_pegawai =  $rowData[$a]->nama;
            $jumlah =  $rowData[$a]->jumlah;

            $dataPegawai = $this->master_model->getPegawaiByNama($nama_pegawai);

            if (!empty($dataPegawai)) {
                $id_pegawai = $dataPegawai[0]->id_pegawai;

                $this->db->where('id_pegawai', $id_pegawai);
                $this->db->set('pph21', $jumlah);
                $this->db->update('mst_pegawai');


                echo  '<tr>
                   <td>' . ($a + 1) . '</td>
                   <td>' . $nama_pegawai . '</td>
                   <td> Berhasil </td>
                <?tr>';
            } else {
                echo  '<tr>
                <td>' . ($a + 1) . '</td>
                <td>' . $nama_pegawai . '</td>
                <td> Gagal </td>
             <?tr>';
            }
        }


        echo '</table>';
    }
}
