<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Admin_login extends CI_Controller {
public function __construct()

	{

		parent :: __construct();
		$this->load->model('Ekin_model');

    }
	
	function index(){
		
		
		$this->load->view('admin/login_admin');
	}
	
}


?>

