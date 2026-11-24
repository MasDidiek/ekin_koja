<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mastermodel extends CI_Model
{

	function __construct()
	{
        parent::__construct();
    }


	function getValidUserData($username, $password, $database='default')
	{

		$this->db = $this->load->database($database, true);
		$sql = "SELECT * FROM  mst_user WHERE username = '$username' AND password = '$password'";
        $qry = $this->db->query($sql);
        $row = $qry->result();
		return $row;
	}

	public function cekLogin()
	{

		$UserID = $this->session->userdata('UserID');
		if($UserID=='')
		{
			redirect('Welcome/index');
		}

	}

    function select_in($table, $select, $option)
	 {

		$database = $this->session->userdata('db');
		$this->db = $this->load->database($database, true);
		$sql = "SELECT $select FROM $table $option";
		$qry = $this->db->query($sql);
		$row = $qry->result();
		return $row;
	 }

	  function getDataPegawai()
	 {

		$sql = "SELECT a.id_pegawai, a.nama, a.tgl_masuk, b.nama AS jabatan, c.pendidikan, d.status, d.ket, e.masa_kerja,  a.masa_kerja_detail


		FROM mst_pegawai a 


		LEFT JOIN mst_jabatan b ON a.jabatan=b.id


		LEFT JOIN mst_pendidikan c ON a.pendidikan=c.id


		LEFT JOIN mst_status d ON a.status =d.id


		LEFT JOIN mst_masa_kerja e ON a.masa_kerja =e.id


		order by id_pegawai DESC";


		//echo $sql;


		$qry = $this->db->query($sql);


		$row = $qry->result();


		return $row;


	 }





	 public function getPtkp($id)


	 {





		$dataPegawai = $this->select_in('mst_pegawai', '*', "WHERE id_pegawai = $id");


		$jabatan    = $dataPegawai[0]->jabatan;


		$tgl_masuk    = $dataPegawai[0]->tgl_masuk;


		$id_status    = $dataPegawai[0]->status;


		$id_pend    = $dataPegawai[0]->pendidikan;


		$id_masa_kerja    = $dataPegawai[0]->masa_kerja;








		$qry = $this->db->query("SELECT jumlah FROM mst_gaji WHERE id_masa_kerja = $id_masa_kerja AND id_pendidikan = $id_pend AND id_status = $id_status" );


		$row = $qry->result();


		$jumlah = $row[0]->jumlah;





		return $jumlah;


	 }





	function mst_last_id($table)


	{


		$database = $this->session->userdata('db');


		$this->db = $this->load->database($database, true);


		$sql = "SELECT (id + 1) AS id FROM $table ORDER BY id DESC LIMIT 1";


		$qry = $this->db->query($sql);


		$num = $qry->num_rows();


		if($num > 0)


		{


			$row = $qry->result_array();


			return $row[0]['id'];


		}else{


			return 1;


		}


	}


	function mst_last_id_2($table, $col)


	{


		$database = $this->session->userdata('db');


		$this->db = $this->load->database($database, true);


		$sql = "SELECT ($col + 1) AS id FROM $table ORDER BY $col DESC LIMIT 1";


		$qry = $this->db->query($sql);


		$num = $qry->num_rows();


		if($num > 0){


			$row = $qry->result_array();


			return $row[0]['id'];


		}else{


			return 1;


		}


	}


	


	function masaKerja($tahun, $bulan, $hari)


	{


		$table = 'mst_masa_kerja';


		$where = "WHERE masa_kerja like '%$tahun%'";


		//8 tahn, 0 bulan 1 hari


		if($tahun%2==0 && $tahun > 1)


		{


			//klo angkanya genap


			


			if($bulan==0)


			{


				if($hari==0)


				{


					#ambil id 2


				$getID = $this->select_in($table, 'id', "WHERE end = $tahun ");


				}else{


					#ambil id 3


					$getID = $this->select_in($table, 'id', "WHERE start = $tahun ");


					


				}


			}else{


				


				$getID = $this->select_in($table, 'id', "WHERE start = $tahun ");


			}


			


			


		}else{


			$getID = $this->select_in($table, 'id', "WHERE $tahun between start AND end");


		}


		


		$id = $getID[0]->id;


		return $id;


	}


	





	 function mst_data($table, $orderby='id')


	 {


		 $database = $this->session->userdata('db');


		$this->db = $this->load->database($database, true);


		$sql = "SELECT * FROM $table ORDER BY $orderby DESC";


		$qry = $this->db->query($sql);


		$row = $qry->result();


		return $row;


	 }


	 


	function mst_data_edit($modul, $ID)


	{


		$database = $this->session->userdata('db');


		$this->db = $this->load->database($database, true);


        $sql = "SELECT * FROM $modul WHERE ID = $ID";


        $qry = $this->db->query($sql);


        $row = $qry->result();


		return $row;


	}


	


	function mst_update($table, $option, $ID)


	{


        $sql = "UPDATE $table SET $option WHERE id='$ID'";


        $qry = $this->db->query($sql);


	}


	


	function getMstGaji($id_masa_kerja, $id_status, $id_pend)


	{


		


		$sql = "SELECT jumlah FROM mst_gaji WHERE id_masa_kerja = $id_masa_kerja AND id_status = $id_status AND id_pendidikan = $id_pend";


        $qry = $this->db->query($sql);


        $row = $qry->result();


		


		if(!empty($row))


		{


			$jumlah = $row[0]->jumlah;


		}else{


			$jumlah = 0;


		}


		


		


		return $jumlah;


		


	}


	


	function cekRecordGaji($id_masa_kerja, $id_status, $id_pend)


	{


		$sql = "SELECT id FROM mst_gaji WHERE id_masa_kerja = $id_masa_kerja AND id_status = $id_status AND id_pendidikan = $id_pend";


        $qry = $this->db->query($sql);


        $row = $qry->result();


		


		if(!empty($row))


		{


			return true;


		}else{


			return false;


		}


	}


	


	function updateGaji($id_masa_kerja, $id_status, $id_pend, $val)


	{


		$sql = "UPDATE mst_gaji SET jumlah = '$val' WHERE id_masa_kerja = $id_masa_kerja AND id_status = $id_status AND id_pendidikan = $id_pend";


        $qry = $this->db->query($sql);


		


		return true;


	}


	 


	 function insertGaji($id_masa_kerja, $id_status, $id_pend, $val)


	{


		$id = $this->Mastermodel->mst_last_id('mst_gaji');


		$data = array(


			'id' => $id,


			'jumlah' =>  $val,


			'id_masa_kerja' => $id_masa_kerja,


			'id_status' => $id_status,


			'id_pendidikan' => $id_pend


		);


		


        $this->db->insert('mst_gaji',$data);


		


		return true;


	}


	


	


}





?>