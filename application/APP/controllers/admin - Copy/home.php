<?php 
include('./application/controllers/authcontroller'.EXT);
class Home extends Authcontroller {
	public function __construct()
	{
		parent :: __construct();	
		$this->load->model('admin/master_model');
    }
	function index($menuid)
	{		
        /*$UserID = $this->session->userdata('UserID');
        $this->redirectNoAuthRead($UserID, $menuid); // take from function in application/controllers/a
		$this->load->view('admin/service/main');*/
		
		//print_array($this->session->userdata);
		
		$usergroupID = $this->session->userdata('usergroup');
		$id_admin = $this->session->userdata('id_admin');
		
		$data['dataFollowup'] = $this->master_model->getDataFollowup($id_admin);
		//$this->load->view('admin/service/system');
		if($usergroupID==4)
		{
			$data['dataImport'] = $this->master_model->select_in('log_import', '*', 'ORDER BY id DESC');
			$this->load->view('admin/home/spv_page', $data);
		}else{
			$this->load->view('admin/home/follow_up', $data);
		}
		
		//


	}
	
	function import()
	{
		$this->load->view('admin/service/import');
	}
	
	function do_import($menuid)
	{
		
	
		include_once ( APPPATH."libraries/excel_reader2.php");
		$data = new Spreadsheet_Excel_Reader($_FILES['userfile']['tmp_name']);

	    $fileNm = $_FILES['userfile']['name'];

	    $dateNow    = date('Ymd-Hi');
	    $importCode = 'DIK-'.$dateNow;

		$dataImport = $data->rowcount($sheet_index=0);
			
			$dataHasil = array();

			$j = 0;
			for ($i=1; $i <= ($data->rowcount($sheet_index=0)); $i++)
			{ 
					
					
				$index1[$j]		   = $data->val($i, 1); // no urut
					
				$index2[$j]		   = $data->val($i, 2);// CN
				$index3[$j]		   = $data->val($i, 3); //  nama
				$index4[$j]		   = $data->val($i, 4); //balance
				$index5[$j]		   = $data->val($i, 5); // dob
				$index6[$j]		   = $data->val($i, 6); //alamat1
				$index7[$j]		   = $data->val($i, 7); //alamat2
				$index8[$j]		   = $data->val($i, 8);//tlp1
				$index9[$j]		   = $data->val($i, 9); //tlp2
				$index10[$j]	   = $data->val($i, 10); // tlp3
				$index11[$j]	   = $data->val($i, 11); // lastpy
				$index12[$j]	   = $data->val($i, 12); // pydate
				$index13[$j]	   = $data->val($i, 13); // tanggal pelimpahan
				
				
				$balance = clear_tags($index4[$j]);
				$lastpy  = clear_tags($index11[$j]);

				$cekData = $this->master_model->cekDataExist($index2[$j], $balance);
				if($cekData==0)
	    		{
	    			//file keep
	    			$status = 2;
	    		}else{
	    			//file back
	    			$status = 1;
	    		}

					if($index2[$j] <> '')
					{
						$dataHasil[] = array(
	
							'cn' =>	$index2[$j],
							'nama' =>$index3[$j],
							'balance' =>$balance,
							'dob' =>format_db($index5[$j]),
							'alamat1' =>$index6[$j],
							'alamat2' =>$index7[$j],
							'telp1' =>$index8[$j],
							'telp2' =>	$index9[$j],
							'telp3' =>$index10[$j],
							'lastpy' =>	$lastpy,
							'pydate' =>format_db($index12[$j]),
							'tgl_pelimpahan' =>format_db($index13[$j]),
							'import_code' => $importCode, 
							'status' => $status
						);
					}
		
				 $j++;
			}


			$this->master_model->insert_log_import($importCode);
			$this->master_model->insert_import_data($dataHasil);
		
			redirect('admin/home/detail_import/'.$menuid.'/'.$importCode);	
							
	}
	
	

	function detail_import($menuid, $importCode)
	{		
        $UserID = $this->session->userdata('UserID');
        $this->redirectNoAuthRead($UserID, $menuid); // take from function in application/controllers/a

         $data['column_db'] = $this->master_model->getColDB('ms_account');

        $data['data_import'] = $this->master_model->select_in('ms_account', '*', "WHERE import_code = '$importCode'");
		 $data['import_detail'] = $this->master_model->select_in('log_import', '*', "WHERE import_code = '$importCode'");
		$this->load->view('admin/service/data_import', $data);
	}


	function data_process($menuid, $importCode)
	{
		$id_admin 			 = $this->session->userdata('id_admin');
		$data['dataFollowup'] = $this->master_model->getDataCollection($importCode, 3); //on process
		$this->load->view('admin/home/follow_up', $data);
	}

	function data_keep($menuid, $importCode)
	{
		$id_admin = $this->session->userdata('id_admin');
		$data['dataFollowup'] = $this->master_model->getDataCollection($importCode, 2);//on keep
		//$this->load->view('admin/home/follow_up', $data);
		$this->load->view('admin/home/databack', $data);
	}
	function data_back($menuid, $importCode)
	{
		$id_admin = $this->session->userdata('id_admin');
		$data['dataFollowup'] = $this->master_model->getDataBack($importCode);//on keep
		$this->load->view('admin/home/databack', $data);
	}



	
	function collection($menuid, $ID)
	{		

		$id_admin = $this->session->userdata('id_admin');
        
       // $this->redirectNoAuthRead($id_admin, $menuid); // take from function in application/controllers/a
		
        $data['dataFollowup'] = $this->master_model->getDataFollowup($id_admin);

		//$this->load->view('admin/service/system');

		$this->load->view('admin/home/follow_up', $data);


	}
}
?>