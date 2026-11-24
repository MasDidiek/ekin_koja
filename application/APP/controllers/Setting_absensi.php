<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Setting_absensi extends CI_Controller {
public function __construct()
	{
		parent :: __construct();
		$this->load->model('Ekin_model');
		//$this->db = $this->load->database('ekin', true);
		$this->Ekin_model->cekSessionLogin();
    }
	
	function index()
	{
	
	  $data['datalist'] = $this->Ekin_model->select_in('setting_absensi', '*', 'order by id ASC');
	  $this->load->view('ekin/absensi/shift', $data);
	}
	
	function add_setting()
	{
	  $this->load->view('ekin/absensi/setting_absensi');
	}
	
	function save_setting()
	{
		
			$from 	     =	$this->input->post('from');
			$to          =	$this->input->post('to');
			$jam_masuk1  = 	$this->input->post('jam_masuk1');
			$jam_pulang1 =	$this->input->post('jam_pulang1');
			$jam_masuk2  =	$this->input->post('jam_masuk2');
			$jam_pulang2 =	$this->input->post('jam_pulang2');
			$jam_masuk3  = 	$this->input->post('jam_masuk3');
			$jam_pulang3 =	$this->input->post('jam_pulang3');
			$keterangan  =	$this->input->post('keterangan');
			
			$this->Ekin_model->insertSettingAbsensi($from, $to,1 ,$jam_masuk1 , $jam_pulang1, $keterangan);
			$this->Ekin_model->insertSettingAbsensi($from, $to,2 ,$jam_masuk2 , $jam_pulang2, $keterangan);
			$this->Ekin_model->insertSettingAbsensi($from, $to,3 ,$jam_masuk3 , $jam_pulang3, $keterangan);
	
	
	   redirect('ekin/setting_absensi/index');
	
	}
	
	function delete_setting($from, $to)
	{
		$sql = "DELETE FROM setting_absensi WHERE tgl_from = '$from' AND tgl_to = '$to'";
		$qry = $this->db->query($sql);
		
		 redirect('ekin/setting_absensi/index');
	}
	
	
}
?>