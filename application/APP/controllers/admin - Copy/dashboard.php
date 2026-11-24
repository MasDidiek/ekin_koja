<?php 
include('./application/controllers/authcontroller'.EXT);
class Dashboard extends Authcontroller {
	public function __construct()
	{
		parent :: __construct();	
		$this->load->model('admin/master_model');
    }



	function index($menuid)
	{		
       // $UserID = $this->session->userdata('UserID');
        //$this->redirectNoAuthRead($UserID, $menuid); // take from function in application/controllers/a

        	$id_admin = $this->session->userdata('id_admin');
        
        	//print_array($this->session->userdata);

	        $data['collection'] = $this->master_model->getDataCollect($id_admin);
		$this->load->view('admin/operator/collection', $data);
	}



	public function input_collection($menuid)
	{
		
		//print_array($this->input->post());
		//exit;
		$id_admin = $this->session->userdata('id_admin');

		$tanggal 	= $this->input->post('tanggal');
		$jam 		= $this->input->post('jam');
		$phone      = $this->input->post('phone');

		$jam = $jam.':00';
		$tgl = format_db($tanggal);


		$days1 = $this->input->post('days1');
	    $Amount= $this->input->post('Amount');
	    $action= $this->input->post('action');
	    $days2= $this->input->post('days2');
	    $note_cbl= $this->input->post('note_cbl');
	    $note_bt= $this->input->post('note_bt');
	    $note_dt= $this->input->post('note_dt');
	    $note_others= $this->input->post('note_others');
	    $Alasan= $this->input->post('Alasan');
	    $rencana= $this->input->post('rencana');
	    $Kondisi= $this->input->post('Kondisi');
	    $kat_cust= $this->input->post('kat_cust');

	    $id_account = $this->input->post('id_account');

	    $id 	    = $this->master_model->mst_last_id(TBL_TS);

	    $tiket_no   = $this->master_model->create_tiket_no($id);
	   
	   	$hari = 0;
	   	$amount = 0;
	   

	   	$dueDate  = datePlus($tgl, 1);

	    if($action==1) // ptp
	    {
	    	$catatan = 'Akan dibayarkan dalam waktu ' .$days1.' hari';
	    	$hari = $days1;
	    	$amount = $Amount;
	    	$status = 1;// ga bisa dipick dulu sampe hari perjanjian
	    	$dueDate  = datePlus($tgl, $hari);
	    	$result   = 'PTP';
	    }elseif ($action==2) { //CBL
	    	$catatan = $note_cbl;
	    	$hari = $days2;
	    	$status = 1;// ga bisa dipick dulu sampe hari perjanjian
	    	$dueDate  = datePlus($tgl, $hari);
	    	$result   = 'CBL';

	    }elseif ($action==3) {//BT
	    	$catatan = $note_bt;
	    	$status = 0;// bisa di pick oleh operator lain dihari yang berbeda
	    	$result   = 'BT';
	    }elseif ($action==4) { //DT
	    	$catatan = $note_dt;
	    	$status = 0;// bisa di pick oleh operator lain dihari yang berbeda
	    	$result   = 'DT';
	    }else{ //others
	    	$catatan = $note_others;
	    	$status = 0;// bisa di pick oleh operator lain dihari yang berbeda
	    	$status_col = 5;// 
	    	$result   = 'OTH'; //others

	    }


	    $data = array(
	    		'ID' => $id, 
	    		'id_account' => $id_account, 
	    		'no_tiket' => $tiket_no, 
	    		'tanggal' => $tgl, 
	    		'jam' => $jam, 
	    		'no_hp' => $phone, 
	    		'id_user' => $id_admin, 
	    		'result' => $result, 
	    		'days' => $hari, 
	    		'note' => $catatan, 
	    		'amount' => $Amount,
	    		'due_date' => $dueDate

	    	);

	    //print_array($data);
	   // exit;
	    $this->db->insert(TBL_TS,$data);


		$this->db->where('ID', $id_account);
		$this->db->set('status', 3); // 3 = on process
		$this->db->set('status_col', $action);
		$this->db->set('id_coll', $id);
		$this->db->update(TBL_MS);

	    redirect('admin/home/index/'.$menuid);

	}




	public function detail_collection($menuid, $id)
	{
	
	 	$id_admin 			= $this->session->userdata('id_admin');
	 	$dataAccount        = $this->master_model->mst_get_data(TBL_MS, 'ID', $id);
	 	$cn 				= $dataAccount[0]->cn;
        $data['collection'] = $dataAccount;
        $data['history']    = $this->master_model->mst_get_data(TBL_TS, 'id_account', $id);
        $data['payment']    = $this->master_model->getPayment($cn);


		$this->load->view('admin/home/detail_collection', $data);
	}

	public function detail_activity($menuid, $no_tiket)
	{
	
	 	$id_admin 			= $this->session->userdata('id_admin');

	 	$detail_activity    = $this->master_model->mst_get_data(TBL_TS, 'no_tiket', $no_tiket);
	 	$ID                 = $detail_activity[0]->id_account;


        $data['collection'] 	    = $this->master_model->mst_get_data(TBL_MS, 'ID', $ID);
        $data['detail_activity']    = $detail_activity ;


		$this->load->view('admin/home/detail_activity', $data);
	}


	public function update_data_collection($menuid, $ID,  $no_tiket)
	{
		# code...

		//print_array($this->input->post());

		$new_status = $this->input->post('new_status');
		$amount		= $this->input->post('amount');
		$note		= $this->input->post('note');
		$tanggal    = $this->input->post('tanggal');
		$kondisi    = $this->input->post('Kondisi');
		//$jumlah =  clear_tags($amount);

		if($new_status==4)
		{
			//sukses
			
			$jumlah =  clear_tags($amount);
			
		}else{
			//lainnya
			$jumlah = 0;
			
		}

//print_array($this->input->post());


		$data  = array(
			'alasan_tunggakan' => $this->input->post('Alasan'), 
			'rencana_tunggakan' => $this->input->post('rencana'), 
			'kondisi_aset' => $kondisi, 
			'kategori_customer' => $this->input->post('kat_cust'),
			'status' => $new_status, 
			'amount' => $jumlah, 
			'note'   => $note, 
			'date'   => format_db($tanggal),  
	
		);

		//print_array($data);
		//exit;
		$this->db->where('ID', $ID);
		$this->db->update(TBL_MS, $data);


		redirect('admin/dashboard/detail_activity/'.$menuid.'/'.$no_tiket);

	}




	
}


?>