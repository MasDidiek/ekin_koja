<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class Transaksi  extends CI_Controller {

public function __construct()

	{
		parent :: __construct();
    
    
    	$this->load->model('Ekin_model');

  }

    
    
    
    function getDataPost()
    {
        //Receive the RAW post data via the php://input IO stream.
        $content = file_get_contents("php://input");
        
        //Make sure that it is a POST request.
        if(strcasecmp($_SERVER['REQUEST_METHOD'], 'POST') != 0){
             throw new Exception('Request method must be POST!');
        }
        
        //Make sure that the content type of the POST request has been set to application/json
        $contentType = isset($_SERVER["CONTENT_TYPE"]) ? trim($_SERVER["CONTENT_TYPE"]) : '';
        if(strcasecmp($contentType, 'application/json') != 0){
         throw new Exception('Content type must be: application/json');
        }
        
        //Receive the RAW post data.
        $content = trim(file_get_contents("php://input"));
        
        //Attempt to decode the incoming RAW post data from JSON.
        $decoded = json_decode($content, true);
        
        //If json_decode failed, the JSON is invalid.
        if(!is_array($decoded)){
            throw new Exception('Received content contained invalid JSON!');
        }
        
        
        $id_puskesmas = $decoded['id_puskesmas'];
        $dataAbsen = $decoded['data'];
        
        
        //print_array($dataAbsen);
        $insert = 'no data';
        
        for($a=0; $a < count($dataAbsen); $a++)
        {
            $kode_pegawai = $dataAbsen[$a]['kode_pegawai'];
            $tgl_jam      = $dataAbsen[$a]['tgl_jam'];
            $status       = $dataAbsen[$a]['status'];
            
            $insert =  $this->insertAbsen($kode_pegawai,  $tgl_jam,  $status, $id_puskesmas);
         
            
        }
        
       // $inputAbsen = 'sukses';
       return  $insert;
        

    }
    
    
    function getDataJson()
    {
       
        //Receive the RAW post data via the php://input IO stream.
        $content = file_get_contents("php://input");
        
        //Make sure that it is a POST request.
        if(strcasecmp($_SERVER['REQUEST_METHOD'], 'POST') != 0){
             throw new Exception('Request method must be POST!');
        }
        
        //Make sure that the content type of the POST request has been set to application/json
        $contentType = isset($_SERVER["CONTENT_TYPE"]) ? trim($_SERVER["CONTENT_TYPE"]) : '';
        if(strcasecmp($contentType, 'application/json') != 0){
         throw new Exception('Content type must be: application/json');
        }
        
        //Receive the RAW post data.
        $content = trim(file_get_contents("php://input"));
        
        //Attempt to decode the incoming RAW post data from JSON.
        $decoded = json_decode($content, true);
        
        //If json_decode failed, the JSON is invalid.
        if(!is_array($decoded)){
            throw new Exception('Received content contained invalid JSON!');
        }
        
        
        $id_puskesmas = $decoded['id_puskesmas'];
        $dataAbsen = $decoded['data'];
        
        
        //print_array($dataAbsen);
        $insert = 'no data';
        
    
            $kode_pegawai = $dataAbsen['kode_pegawai'];
            $tgl_jam      = $dataAbsen['tgl_jam'];
            $status       = $dataAbsen['status'];
            
            
          //  echo $kode_pegawai .'---'.$tgl_jam.'---'.$status ;
            
            $insert =  $this->insertAbsen($kode_pegawai,  $tgl_jam,  $status, $id_puskesmas);
         
     
       // $inputAbsen = 'sukses';
       return  $insert;
        
    }

	function insertAbsen($kode_pegawai,  $tgl_jam,  $status, $id_puskesmas)
	{
	    $tgl_input = date('Y-m-d H:i:s');
		
	                 $array = array(
                        'id_puskesmas' => $id_puskesmas,
                        'tanggal' => $tgl_jam,
                        'id_pegawai' => $kode_pegawai,
                        'transaksi' => $status,
                        'tgl_upload' =>$tgl_input
		            
		            );
	    
	   // print_array($array);
	            $insert =  $this->db->insert('ts_absensi', $array);
	            
	         //   echo $insert;
	             
	            return true;
	}

    function getData()
    {
        
       $dataGet = $this->input->get('data');
       $res = json_decode($dataGet);
       $hasil = base64_decode($res);
       $decodeData = json_decode($hasil);
       $id_puskesmas = $this->input->get('id_puskesmas'); 
       

       $tgl_input = date('Y-m-d H:i:s');
     
      	 for($a=0; $a < count($decodeData); $a++)
		 {
			 $id_pegawai 		    = $decodeData[$a]->id_absen;
			 $jamInput 		= $decodeData[$a]->tanggal;
			 $masuk_pulang  = $decodeData[$a]->transaksi;
			 
	
		        $array = array(
                        'id_puskesmas' => $id_puskesmas,
                        'tanggal' => $jamInput,
                        'id_pegawai' => $id_pegawai,
                        'transaksi' => $masuk_pulang,
                        'tgl_upload' =>$tgl_input
		            
		            );
	    
	             $this->db->insert('ts_absensi', $array);

				
		 }
		
	
	 $return = array(
	       'input_data' => 'success',
	       'message'=> ''
	     ); 
		 
      echo json_encode($return);
		 
    }

    
	function json_get_pegawai()
	{

        $id_puskesmas = $this->input->get('id_puskesmas'); 
        //$id_puskesmas = 1;
        if($id_puskesmas==0)
        {
            $WHERE =" ORDER BY a.nama AS";
        }else{
            $WHERE = " WHERE a.id_puskesmas = $id_puskesmas  ORDER BY a.nama ASC";
        }
		$table = "mst_pegawai a LEFT JOIN mst_jabatan b ON a.jabatan = b.id LEFT JOIN mst_puskesmas c ON a.id_puskesmas = c.id_puskesmas";
		$select = "a.id_pegawai, a.photo,  a.nama, a.nip, a.rumpun, a.tgl_masuk, b.nama as jabatan, c.nama as puskesmas";

		$data_pegawai= $this->Ekin_model->select_in($table, $select,  $WHERE);
	
		 $return = array(
	       'hasil' => $data_pegawai,
	       'message'=> ''
	     ); 
		 
      echo json_encode($return);
		 
	}



















	
	function upload_data_absen($id_puskesmas){
	    
	    //print_array($this->input->post());
	    
	    
	    
	    $tgl_absen = $this->input->post('tgl_absen');
	    $id_absen_pegawai = $this->input->post('id_pegawai');
	    $jns_transaksi = $this->input->post('jns_transaksi');
	    	 $tgl_input = date('Y-m-d H:i:s');
	    
	    
	    print_array($tgl_absen );
	     for($a=0; $a < count($tgl_absen); $a++)
		 {
			 $UID 		    = $id_absen_pegawai[$a];
			 $jamInput 		= $tgl_absen[$a];
			 $masuk_pulang  = $jns_transaksi[$a];
			 
			 
	           /* $cekDataLogAbsen = $this->cekTglInput($jamInput, $UID, $masuk_pulang);
	 
				if($cekDataLogAbsen==0)
				{
					
			        $array = array(
                            'id_puskesmas' => $id_puskesmas,
                            'tgl_absen' => $jamInput,
                            'id_pegawai' => $UID,
                            'jns_transaksi' => $masuk_pulang,
                            'tgl_upload' =>$tgl_input
			            
			            );
		    
		             $this->db->insert('log_upload_absensi', $array);
		            
		             echo 'data masuk<br>';
	                
				}*/
				
		 }
		 
		 
		
	
	}
	
	
	 public function cekTglInput($tgl, $UID, $Status)
     {		
			
		    $query  = "SELECT id from log_upload_absensi  WHERE tgl_absen = '$tgl' AND id_pegawai = '$UID' AND jns_transaksi  = '$Status' ";
			$result = $this->db->query($query);
			$num 	= $result->num_rows();
			
			
		   return  $num;
     }
	
	
}
?>