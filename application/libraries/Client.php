<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Client extends CI_Controller {
	public function __construct()
	{
		parent :: __construct();	
		$this->load->model('Mastermodel');
    }
	

	function index($menuid)
	{

		define("menuid", $menuid);
        $UserID = $this->session->userdata('UserID');      
        //$this->redirectNoAuthRead($UserID, menuid);
		$data['data_menu'] = $this->Mastermodel->select_in('ms_client','*'," ORDER BY name ASC");

		$this->load->view('client/main', $data);

	}

	
	function insert_client($menuid)
	{
		define("menuid", $menuid);
        $UserID = $this->session->userdata('UserID');   
        //$this->redirectNoAuthRead($UserID, menuid);
		
		$ID = $this->Mastermodel->mst_last_id('ms_client');

		$data = array
		(
			'id'   => $ID,
			'name' => $this->input->post('name'),
			'address' => $this->input->post('addr'),
			'telp' => $this->input->post('tlp'),
			'pic' => $this->input->post('pic'),
			'pic_no' => $this->input->post('pic_no'),
			'email' => strtolower($this->input->post('email')),
		);

		$this->db->insert('ms_client', $data);

		redirect('Client/index/'.$menuid);
	}
	
	
	
	function insert_group()
	{
		$data_menu=$this->Mastermodel->mst_data('ms_menu');
		for($a=0; $a < count($data_menu); $a++)
		{
			$id_menu=$data_menu[$a]->ID;
			$id_detail=$this->Mastermodel->mst_last_id('user_group_detail');
			$data=array(
				'ID' => $id_detail,
				'id_group'=> 4,
				'id_menu'=> $id_menu,
				'read_flg'=> 1,
				'sort'=> $id_detail
			);
			
			$this->db->insert('user_group_detail', $data);
		}
		
	}

	

	function edit_client($menuid)
	{		
		
		$name		 = $this->input->post('name');
		
	}

	

	public function delete_group($menuid, $ID)
	{
		$this->db->where('ID', $ID);

		$this->db->delete('user_group');

		$this->db->where('id_group', $ID);
		$this->db->delete('user_group_detail');
		
		$this->db->where('id_group', $ID);
		$this->db->delete('user');
		
	  	redirect('admin/group/index/'.$menuid);
	}
	
	
	function edit_group($menuid)
	{
		$ID=$this->input->post('ID');
		
		
		//$data['data_edit'] = $this->Mastermodel->mst_data_edit('user_group', $ID);
		//$data['data_edit_detail'] = $this->Mastermodel->mst_data_edit('user_group_detail', $ID);
		
		$data['data_edit'] = $this->Mastermodel->edit_group_detail($ID);
		$data['menuid'] = $menuid;
		$data['ID'] = $ID;
		
		$this->load->view('admin/user/group_edit', $data);
	}
	
	
	function edit_group_process($menuid,$UserGroupID)
	{
		$MenuID      = $this->input->post('MenuID');
		
		$ReadFlg     = $this->input->post('ReadFlg');

		$UserGroupName = $this->input->post('UserGroupName');



		$this->admin_group_model->SetNullUserGroupDetail($UserGroupID);

		$this->SetChecked($UserGroupID, $ReadFlg);

		$dataUserGroup=array(
			'UserGroupName'=>$UserGroupName,
		);

		$this->db->where('UserGroupID', $UserGroupID);

		$this->db->update('usergroupmst', $dataUserGroup);


		redirect('admin/useradmin/usergroup/'.$menuid);
	}


	

	public function user($menuid, $id_group)

	{
		define("menuid", $menuid);
        $UserID = $this->session->userdata('UserID');   
       // $this->redirectNoAuthRead($UserID, menuid);
		
		$data['data_user']		    = $this->Mastermodel->select_in('user_admin','*',"WHERE id_group=$id_group AND id <>1 ORDER BY ID ASC");

		//$data['DataUserGroup']   = $this->admin_group_model->DataUserGroup();

		$this->load->view('admin/user/user',$data);
	}
	
	
	public function insert_user($MENU_ID)
	{
			$UserPwd        = $this->input->post('UserPwd');
			$UserPwdConfirm = $this->input->post('UserPwdConfirm');
			
			$id_group = $this->input->post('usergroup');
			
			
			if($UserPwd != $UserPwdConfirm)
			{
				$confirmText = "wrong confirmation password";
			}else{
					$data = array(
					 	'id' => $this->Mastermodel->mst_last_id('user_admin'),
						'name'     => $this->input->post('name'),
						'password'      => md5(sha1($this->input->post('password'))),
						'since'     => date('Y-m-d'),
						'sort'     => 1,
						'id_group'  => $this->input->post('usergroup')
					);
				$this->db->insert('user_admin', $data);
				$confirmText = "new user added";
			}
			redirect('Group/user/'.$MENU_ID.'/'.$id_group);
	}
	
	
	public function edit_user($menuid, $err='')
	{
		$ID   = $this->input->post('ID');

		$data_edit = $this->Mastermodel->mst_data_edit('user',$ID);
		$id_group=$data_edit[0]->id_group;
		
		echo '
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal">&times;</button>
			<h4 class="modal-title">Edit User</h4>
		</div>
		<div class="modal-body">

			<form action="'.base_url().'admin/groudp/edit_proccess_user/'.$menuid.'/'.$ID.'" method="post" name="createUser" class="contact">

				<div class="form-group">
					<label>Nama User</label>
					<input type="text" name="name" id="name" class="form-control" value="'.$data_edit[0]->name.'">
				</div>

				<div class="form-group">
					<label>Password</label>
					';
					?>
					<div class="form-group input-group">
						<input type="password" id="password2" name="password" class="form-control" required placeholder="Password" autocomplete="off"/>
						<label class="input-group-addon">
						  <input type="checkbox" style="display:none"
							onclick="(function(e, el){
							  document.getElementById('password2').type = el.checked ? 'text' : 'password';
							  el.parentNode.lastElementChild.innerHTML = el.checked ? '<i class=\'glyphicon glyphicon-eye-close\'>' : '<i class=\'glyphicon glyphicon-eye-open\'>';
							  })(event, this)">
						   <span><i class="glyphicon glyphicon-eye-open"></i></span>
						</label>
					</div>
                    <?php
					echo'
				</div>

				<div class="form-group">
					<label> Type </label>
					<select name="UserGroupID" id="UserGroupID" required class="form-control">
						'; 
							$data_group = $this->Mastermodel->mst_data('user_group');

							for($a=0; $a < count($data_group); $a++)
							{
								$ID   = $data_group[$a]->ID;
								$name = $data_group[$a]->name;
								
								if($id_group == $ID)
								{
									$selected='selected="selected"';
								}else
								{
									$selected='';
								}
								echo ' <option value="'.$ID.'" '.$selected.'>'.$name.'</option>';
							}
						echo'
					</select>
				</div>
        	</form>
		</div>
		<div class="modal-footer">
			<input type="submit" class="btn btn-info btn-fill pull-right" value="Simpan" id="save">
			<button type="button" class="btn btn-default" data-dismiss="modal" style="margin-right:5px;">Tutup</button>
		</div>
		';
	}
	
	public function delete_user($menuid, $id_group, $ID)
	{
		define("menuid", $menuid);
        $UserID = $this->session->userdata('UserID');   
        $this->redirectNoAuthRead($UserID, menuid);
		
		$this->db->where('ID', $ID);
		$this->db->delete('user');
		
		redirect('admin/group/user/'.$menuid.'/'.$id_group);
	}
	
	public function reset_password($menuid, $id_group, $ID)
	{
		$password=md5(sha1(123));
		
		$data=array
		(
			'password'=>$password
		);
		$this->db->where('ID', $ID);
		$this->db->update('user', $data);
		
		redirect('admin/group/user/'.$menuid.'/'.$id_group);
	}
	
	public function change_password($menuid)
	{
		define("menuid", $menuid);
        $UserID = $this->session->userdata('UserID');   
        $this->redirectNoAuthRead($UserID, menuid);
		
		$this->load->view('admin/user/change_password');
	}
	
	public function get_password($menuid, $id_admin)
	{
		$password=$this->input->post('password');
		
		//echo $password;
		
		$password=md5(sha1($password));
		
		$get_passord=$this->Mastermodel->select_in('user','ID',"WHERE ID=$id_admin AND password='$password'");
		$count=count($get_passord);
		
		echo $count;
	}
	
	public function change_password_password($menuid, $id_admin)
	{
		define("menuid", $menuid);
        $UserID = $this->session->userdata('UserID');   
        $this->redirectNoAuthRead($UserID, menuid);
		
		$data=array
		(
			'password'=>$this->input->post('password'),
		);
		$this->db->where('ID',$id_admin);
		$this->db->update('user',$data);
		
		redirect('admin/group/change_password/'.$menuid);
	}

	
}