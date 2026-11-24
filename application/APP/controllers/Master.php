<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Master extends CI_Controller {
public function __construct()
	{
		parent :: __construct();
		$this->load->model('Ekin_model');
		//$this->db = $this->load->database('ekin', true);
		$this->Ekin_model->cekSessionLogin();
		$this->load->model('master_model');
    }
	function index()
	{
	   $tgl = date('Y-m-d');
		$id_user 			    = $this->session->userdata('id_user');
	    $usergroup 				= $this->session->userdata('usergroup');
		$table = "mst_pegawai a LEFT JOIN mst_jabatan b ON a.jabatan = b.id LEFT JOIN mst_puskesmas c ON a.id_puskesmas = c.id_puskesmas";
		$select = "a.id_pegawai, a.photo,  a.nama, a.nip, a.rumpun, a.tgl_masuk, b.nama as jabatan, c.nama as puskesmas";
		if($usergroup==1)
		{
			$data['data_pegawai'] = $this->Ekin_model->select_in($table, $select, "ORDER BY a.nama ASC LIMIT 380");
		}else{
			$data['data_pegawai'] = $this->Ekin_model->select_in($table, $select, "WHERE id_validator = $id_user AND id_pegawai  <> $id_user ORDER BY a.nama ASC");
		}
		$this->load->view('ekin/dashboard', $data);
	}
	
	
	
	
	
	function myprofile()
	{
		//print_array($this->session->userdata);
		$id_user = $this->session->userdata('id_user');
		$data['data_pegawai'] = $this->Ekin_model->getEditPegawai($id_user);
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		//$data['data_aktifitas']     = $this->Ekin_model->getAktifitasPegawai($id_user);
		
		
		$bulan = date('m');
		$tahun = date('Y');
		
		$data['datalist'] = $this->Ekin_model->getListKinerjaPegawai($id_user, $bulan, $tahun, $limit = 15, 'tgl DESC');
		
		
		$this->load->view('myprofile/myprofile', $data);
	}
	function change_photo($id_pegawai, $nama)
	{
		   $ImageName_temp = $nama.'_temp.'.substr($_FILES['imageupload']['name'], strrpos($_FILES['imageupload']['name'], '.') + 1);
		   $ImageName_db   = $nama.'.'.substr($_FILES['imageupload']['name'], strrpos($_FILES['imageupload']['name'], '.') + 1);
		   $upload    	   = $this->Ekin_model->do_upload($ImageName_temp);
		   if($upload=='')
		   {
				#delete image exist
				$fileImageName 	= './uploads/photo/'.$ImageName_db;
				if (file_exists($fileImageName) && $nama != ''){unlink($fileImageName);}
				#delete image temp
				$fileImageName 	= './uploads/photo/'.$ImageName_temp;
				unlink($fileImageName);
				#upload new image
				$this->Ekin_model->do_upload($nama);
				$this->db->where('id_pegawai', $id_pegawai);
				$this->db->set('photo', $ImageName_db);
				$this->db->update('mst_pegawai');
		   }else{
				echo '<script language="javascript">alert("'.$upload.'!");window.history.go(-1);</script>';
				exit();
		   }
			redirect('Master/myprofile');
	}

	
	function edit_myprofile()
	{
		$id_pegawai = $this->session->userdata('id_user');
		
		
		$query = $this->db->get_where('mst_pegawai', array('id_pegawai' => $id_pegawai), 1, 0);
		
		
		$data['data_edit'] = $query->result();
		$data['mst_pendidikan'] = $this->Ekin_model->select_in('mst_pendidikan', '*', 'order by id ASC');
		$data['mst_puskesmas']  = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] 	= $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		$this->load->view('myprofile/edit_myprofile', $data);
	}
	function edit_password($err='')
	{
		$id_pegawai = $this->session->userdata('id_user');
		$data['data_pegawai'] = $this->Ekin_model->select_in('mst_pegawai', 'password',  "WHERE id_pegawai = $id_pegawai");
		$this->load->view('ekin/profile/edit_password', $data);
	}
	function save_new_password()
	{
		$id_pegawai = $this->session->userdata('id_user');
		$pass 		= $this->input->post('password');
		$new_pass   = $this->input->post('new_password');
		$re_pass    = $this->input->post('re_password');
		$password   = md5($pass);
		$query      = $this->db->get_where('mst_pegawai', array('password' => $password), 1, 0);
		$cekPass    = $query->result();
		if(empty($cekPass))
		{
			redirect('Master/edit_password/error1');
		}else{
			if($new_pass<>$re_pass)
			{
				redirect('Master/edit_password/error2');
			}else{
				$password   = md5($new_pass);
				$this->db->where('id_pegawai',$id_pegawai);
				$this->db->set('password',$password);
				$this->db->update('mst_pegawai');
			    redirect('Master/edit_password/success');
			}
		}
	}
	function pegawai()
	{
		$data['datalist'] = $this->Ekin_model->getDataPegawai();
			$data['mst_pendidikan'] = $this->Ekin_model->select_in('mst_pendidikan', '*', 'order by id ASC');
		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		$this->load->view('ekin/masterdata/pegawai', $data);
	}
	function add_pegawai()
	{
		$data['mst_pendidikan'] = $this->Ekin_model->select_in('mst_pendidikan', '*', 'order by id ASC');
		$data['mst_puskesmas'] = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		$this->load->view('ekin/masterdata/add_pegawai', $data);
	}
	function insert_pegawai()
	{
		$name = $this->input->post('name');
		$tmt = $this->input->post('tmt');
		$jabatan = $this->input->post('jabatan');
		$pendidikan = $this->input->post('pendidikan');
		$id_puskesmas = $this->input->post('id_puskesmas');
		$status_pegawai = $this->input->post('status_pegawai');
		$nrk = $this->input->post('nrk');
		$nip = $this->input->post('nip');
		$status_pernikahan = $this->input->post('status_pernikahan');
		$kota_lahir = $this->input->post('kota_lahir');
		$tgl_lahir = $this->input->post('tgl_lahir');
		$alamat = $this->input->post('alamat');
		$tgl_masuk = format_db($tmt);
		$today = date('Y-m-d');
		$masaKerja = hitungMasaKerja($tgl_masuk, $today);
		$tahun = $masaKerja['tahun'];
		$bulan = $masaKerja['bulan'];
		$hari  = $masaKerja['hari'];
		//$cekMasaKerja = cekMasaKerja($tahun, $bulan, $hari);
		//$id_masa_kerja = $this->Ekin_model->masaKerja($tahun, $bulan, $hari);
		$id_masa_kerja = 11;
		$table = 'mst_pegawai';
		$id = $this->Ekin_model->mst_last_id_2($table, 'id_pegawai');
		$data = array(
			'id_pegawai' => $id,
			'nama' =>  $name,
			'nip' => $nip,
			'nrk' => $nrk,
			'jabatan' => $jabatan,
			'tgl_masuk' => $tgl_masuk,
			'status_pegawai' => $status_pegawai,
			'pendidikan' => $pendidikan,
			'masa_kerja' => $id_masa_kerja,
			'masa_kerja_detail' => $tahun.'-'.$bulan.'-'.$hari,
		    'rumpun' =>  $this->input->post('rumpun'),
			'no_ktp' =>  $this->input->post('ktp'),
			'npwp' =>  $this->input->post('npwp'),
			'no_hp' =>  $this->input->post('hp'),
			'kota_lahir' =>  $kota_lahir,
			'tgl_lahir' =>  format_db($tgl_lahir),
			'alamat' =>  $alamat,
			'status_pernikahan' =>  $status_pernikahan,
			'jns_kel' => $this->input->post('jns_kel'),
			'id_puskesmas' =>  $this->input->post('id_puskesmas'),
			'password' => md5(123456),
			'usergroup' => 0,
		);
		//print_array($data);
		//exit;
        $this->db->insert($table,$data);
        redirect('Master/pegawai');
	}
	
	function edit_pegawai()
	{
		
		$id_pegawai = $this->input->post('id_pegawai');
		
		
		$query = $this->db->get_where('mst_pegawai', array('id_pegawai' => $id_pegawai), 1, 0);
		
		
		$data['data_edit'] = $query->result();
		$data['mst_pendidikan'] = $this->Ekin_model->select_in('mst_pendidikan', '*', 'order by id ASC');
		$data['mst_puskesmas']  = $this->Ekin_model->select_in('mst_puskesmas', '*', 'order by id_puskesmas ASC');
		$data['mst_jabatan'] 	= $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		$this->load->view('pegawai/edit_profile_pegawai', $data);
		
		//print_array($data['data_edit']);
	}
	
	
	function edit_process_pegawai($id, $from_page='master')
	{
		$name = $this->input->post('name');
		$tmt = $this->input->post('tmt');
		$jabatan = $this->input->post('jabatan');
		$pendidikan = $this->input->post('pendidikan');
		$id_puskesmas = $this->input->post('id_puskesmas');
		$status_pegawai = $this->input->post('status_pegawai');
		$nrk = $this->input->post('nrk');
		$nip = $this->input->post('nip');
		$status_pernikahan = $this->input->post('status_pernikahan');
		$kota_lahir = $this->input->post('kota_lahir');
		$tgl_lahir = $this->input->post('tgl_lahir');
		$alamat = $this->input->post('alamat');
		$tgl_masuk = format_db($tmt);
		$today = date('Y-m-d');
		$masaKerja = hitungMasaKerja($tgl_masuk, $today);
		$tahun = $masaKerja['tahun'];
		$bulan = $masaKerja['bulan'];
		$hari  = $masaKerja['hari'];
		//$cekMasaKerja = cekMasaKerja($tahun, $bulan, $hari);
		$id_masa_kerja = $this->Ekin_model->masaKerja($tahun, $bulan, $hari);
		$table = 'mst_pegawai';
		$data = array(
			'nama' =>  $name,
			'nip' => $nip,
			'nrk' => $nrk,
			'jabatan' => $jabatan,
			'tgl_masuk' => $tgl_masuk,
			'status_pegawai' => $status_pegawai,
			'pendidikan' => $pendidikan,
			'masa_kerja' => $id_masa_kerja,
			'masa_kerja_detail' => $tahun.'-'.$bulan.'-'.$hari,
		    'rumpun' =>  $this->input->post('rumpun'),
			'no_ktp' =>  $this->input->post('ktp'),
			'npwp' =>  $this->input->post('npwp'),
			'no_hp' =>  $this->input->post('hp'),
			'kota_lahir' =>  $kota_lahir,
			'tgl_lahir' =>  format_db($tgl_lahir),
			'alamat' =>  $alamat,
			'status_pernikahan' =>  $status_pernikahan,
			'jns_kel' => $this->input->post('jns_kel'),
			'id_puskesmas' =>  $this->input->post('id_puskesmas')
		);
		    $this->db->where('id_pegawai',$id);
        	$this->db->update($table,$data);
			if($from_page=='master')
			{
				redirect('Master/detail_pegawai/'.$id);
			}elseif($from_page=='profile'){
				redirect('Master/myprofile');
			}else {
				redirect('Setting/setting_aktifitas_bawahan');
			}
	}
	function validator()
	{
		$data['datalist'] = $this->Ekin_model->select_in('validator', '*', 'order by id ASC');
		$this->load->view('ekin/masterdata/validator', $data);
	}
	function search_by_nama()
	{
		$keyword = $this->input->post('keyword');
		$datalist = $this->Ekin_model->select_in('mst_pegawai', 'id_pegawai, nama, nip',  "where nama like '%$keyword%'");
		echo '
		<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
		<script>
		  $(document).ready(function(e) {
				 $(".pilih_nama").click(function(){
					 $(".autocomplete").hide();
					 var dataget = $(this).attr("id");
					 // alert("test");
					 var epx = dataget.split("/");
					 var id = epx[0];
					 var nama = epx[1];
					 $("#input_nama").val(nama);
					 $("#id_pegawai").val(id);
				  });
			})
		</script>
		';
		for($a=0; $a < count($datalist); $a++)
		{
				$id      = $datalist[$a]->id_pegawai;
				$nama    = $datalist[$a]->nama;
				$nip    = $datalist[$a]->nip;
				  echo '
				  <div class="list-pegawai">
					<a class="pilih_nama" id="'.$id.'/'.$nip .' - '.$nama.'" style="cursor:pointer">  '.$nip .' - '.$nama.'<br> </a>
				  </div>';
	    }
		//print_array($datalist );
	}
	function delete_pegawai($id)
	{
		$this->db->where('id_pegawai',$id);
        $this->db->delete('mst_pegawai');
        redirect('Master/pegawai');
	}
	function detail_pegawai($id)
	{
		$tgl = date('Y-m-d');
		$data['data_pegawai'] = $this->Ekin_model->getEditPegawai($id);
		$data['datalist'] = $this->Ekin_model->select_in("ts_kinerja", "*", "WHERE id_pegawai = $id AND tgl = '$tgl' ORDER BY tgl ASC");
		$this->load->view('pegawai/detail_pegawai', $data);
	}
	function getKegiatanPegawai()
	{
		$id_pegawai = $this->input->post('id_pegawai');
		$status_kegiatan = $this->input->post('status_kegiatan');
		$datalist = $this->Ekin_model->select_in("ts_kinerja", "*", "WHERE id_pegawai = $id_pegawai AND status = $status_kegiatan ORDER BY tgl ASC");
		if(count($datalist)==0)
		{
			echo '<div class="alert alert-danger"><strong>Tidak ada data</strong></div>';
		}else{
			echo ' <table class="table table-bordered table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th style="text-align:center">No.</th>
                                        <th  width="100">Tanggal</th>
                                        <th>Nama Kegiatan</th>
                                        <th>Volume</th>
                                        <th width="300">Keterangan</th>
                                        <th>Status Validasi</th>
                                    </tr>
                                </thead>
                                <tbody class="get_customer">';
                                          for ($a=0; $a < count($datalist) ; $a++) {
                                              # code...
                                                $id             = $datalist[$a]->id;
                                                $tgl    = $datalist[$a]->tgl;
                                                $jns_kegiatan      = $datalist[$a]->jns_kegiatan;
                                                $id_kegiatan    = $datalist[$a]->id_kegiatan;
                                                $jam_mulai     = $datalist[$a]->jam_mulai;
                                                $jam_selesai    = $datalist[$a]->jam_selesai;
                                                $volume    = $datalist[$a]->volume;
                                                $ket    = $datalist[$a]->ket;
                                                $status    = $datalist[$a]->status;
                                                $date_in    = $datalist[$a]->date_in;
                                                $Kegiatan = $this->Ekin_model->mst_data_edit('mst_kegiatan', $id_kegiatan);
                                                $namaKegiatan = $Kegiatan[0]->nama_kegiatan;
                                                $waktuKegiatan = $Kegiatan[0]->waktu;
                                                if($jns_kegiatan==1)
                                                {
                                                  $jns = "Utama";
                                                }else{
                                                  $jns = "Tambahan";
                                                }
                                                if($status==0)
                                                {
                                                  $flag = '<div class="label label-warning">Belum Divalidasi</div>';
                                                }elseif($status==1){
                                                  $flag = '<div class="label label-success">Disetujuai</div>';
                                                }else{
                                                  $flag = '<div class="label label-danger">Ditolak</div>';
                                                }
                                                $jam = date('H:i', strtotime($jam_mulai)).' - '.date('H:i', strtotime($jam_selesai));
                                       echo '
                                        <tr>
                                            <td  style="text-align:center">'.($a+1).'</td>
                                            <td>'.format_view($tgl).'
                                                <br> '.$jam.'
                                            </td>
                                             <td><strong>Kegiatan '.$jns.'</strong>
                                              <br>'. $namaKegiatan.' ('.$waktuKegiatan.')'.'
                                             </td>
                                            <td  style="text-align:center">'.$volume.'</td>
                                            <td>'.$ket.'</td>
                                            <td>'.$flag.'</td>
                                        </tr>';
                                       }
                                    echo '</tbody>
                              </table>';
		}
	}
	function listKegiatan($id_pegawai)
	{
		$data['list_kegiatan']  = $this->Ekin_model->select_in('mst_kegiatan', '*', "ORDER BY nama_kegiatan ASC");
		$data['data_pegawai'] = $this->Ekin_model->getEditPegawai($id_pegawai);
		$data['list_kegiatan_pegawai'] = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
		$this->load->view('ekin/setting/list_add_aktifitas', $data);
	}
	
	
	function search_kegiatan()
	{
		$keyword = $this->input->post('keyword');
		$data['list_kegiatan'] = $this->Ekin_model->select_in('mst_kegiatan', '*',  "where nama_kegiatan like '%$keyword%'");
		
		$this->load->view('pengaturan/view_ajax_search', $data);
	}
	
	
	
	
	
	
	
	function listKegiatanPegawai()
	{
		$id_pegawai = $this->input->post('id_pegawai');
		$list_kegiatan = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
		echo '
		<script>
		   function hapus(id, id_pegawai)
		   {
				if (confirm("hapus data aktifitas ini?"))
				{
					$.ajax({
						 type: "POST",
						 dataType: "html",
						 url: "'.EKIN.'Master/delete_aktifitas",
						 data:"id="+id+"&id_pegawai="+id_pegawai,
						 success: function(msg){
							$(".form-group").html(msg);
							$(".alert-success").show();
						 }
					  });
				}
		   }
		   </script>
		<br><br>
				 <div class="form-group" style="font-weight:100">
                   <div class="alert alert-success" style="display:none"><strong> Success !! </strong> Data aktifitas pegawai berhasil dihapus</div>
                    <table class="table table-bordered">
					<thead>
					  <tr>
							<th>Nama Aktifitas</th>
							<th>Waktu</th>
							<th>Hapus</th>
						</tr>
					 </thead>
					 <tbody>';
						  for ($a=0; $a < count($list_kegiatan) ; $a++) {
						  		$id_aktifitas = $list_kegiatan[$a]->id;//id_aktifitas
								$cekKegiatan = $this->cekKegiatan($id_aktifitas, $id_pegawai);
								$waktu = $list_kegiatan[$a]->waktu;//id_aktifitas
								if($cekKegiatan)
								{
									$ceklist = 'checked';
								}else{
									$ceklist = '';
								}
								echo '
								 <tr>
									 <td style="font-weight:100">'.$list_kegiatan[$a]->nama_kegiatan.'</td>
									 <td style="text-align:center; font-weight:100">'.$list_kegiatan[$a]->waktu.' </td>
									 <td style="text-align:center; font-weight:100">
									   <a  class="btn btn-xs btn-danger" onClick="hapus('.$id_aktifitas.', '.$id_pegawai.')"> <i class="glyphicon glyphicon-trash"></i></a>
									 </td>
								</tr>';
						  }
                  echo'
				    </tbody>
				  </table>
                </div>
          </p>
		';
	}
	function delete_aktifitas2($id)
	{
		$id = $this->input->post('id_aktifitas');
		$this->db->where('id', $id);
		$this->db->delete('aktifitas_pegawai');
		
		redirect('setting_aktifitas/aktifitas');
	}
	function delete_aktifitas()
	{
		$id = $this->input->post('id_aktifitas');
		$this->db->where('id', $id);
		$this->db->delete('aktifitas_pegawai');
	/*
	    $id_pegawai = $this->input->post('id_pegawai');
		$list_kegiatan = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
		echo '
 		  <table class="table table-bordered">
					<thead>
					  <tr>
							<th>Nama Aktifitas</th>
							<th>Waktu</th>
							<th>Hapus</th>
						</tr>
					 </thead>
					 <tbody>';
						  for ($a=0; $a < count($list_kegiatan) ; $a++) {
						  		$id_aktifitas = $list_kegiatan[$a]->id;//id_aktifitas
								$cekKegiatan = $this->cekKegiatan($id_aktifitas, $id_pegawai);
								$waktu = $list_kegiatan[$a]->waktu;//id_aktifitas
								if($cekKegiatan)
								{
									$ceklist = 'checked';
								}else{
									$ceklist = '';
								}
								echo '
								 <tr>
									 <td style="font-weight:100">'.$list_kegiatan[$a]->nama_kegiatan.'</td>
									 <td style="text-align:center; font-weight:100">'.$list_kegiatan[$a]->waktu.' </td>
									 <td style="text-align:center; font-weight:100">
									   <a  class="btn btn-xs btn-danger" onClick="hapus('.$id_aktifitas.', '.$id_pegawai.')"> <i class="glyphicon glyphicon-trash"></i></a>
									 </td>
								</tr>';
						  }
                  echo'
				    </tbody>
				  </table>';*/
	}
	function insert_aktifitas_rutin_pegawai()
	{
		//print_array($this->input->post());
		$id_pegawai = $this->input->post('id_pegawai');
		$aktifitas = $this->input->post('id_aktifitas');
		$table = 'aktifitas_pegawai';
		//$cekKegiatan = $this->cekKegiatan($id_aktifitas, $id_pegawai);
			$data = array(
				'id_pegawai' => $id_pegawai,
				'id_aktifitas' =>  $aktifitas,
			);
			$this->db->insert($table, $data);
	$list_kegiatan_pegawai = $this->Ekin_model->getAktifitasPegawai($id_pegawai);
	
	echo '	
		<script>
		  $(".btn-warning").click(function() {
				 var id_aktifitas_hapus = $(this).val();
						$.ajax({
						 type: "POST",
						 url: "'.EKIN.'master/delete_aktifitas",
						 data: "id_aktifitas="+id_aktifitas_hapus,
						 success: function(msg) {
							  $(".info_remove_aktifitas").show();
							  $("."+id_aktifitas_hapus).fadeOut(500);
							  setTimeout( function ( ) { $(".info_remove_aktifitas").fadeOut(); }, 5000 ); //displays msg in 10 seconds
							
						 }
					 })
					 return false;
				  });
				  
				  
		   </script>
		<br><br>';
		echo ' 
		<table>
		 <thead>
			<tr>
				<th>No</th>
				<th>Nama Aktifitas</th>
				<th style="text-align:center">Waktu</th>
				<th style="text-align:center">Action</th>
			</tr>
		   </thead>
		  <tbody>';
		  
		  //print_array($list_kegiatan_pegawai);
				for ($a=0; $a < count($list_kegiatan_pegawai) ; $a++) {
					$id_aktifitas   = $list_kegiatan_pegawai[$a]->id;
					$waktu 			= $list_kegiatan_pegawai[$a]->waktu;
					
					
					echo '
					 <tr class="'.$id_aktifitas.'">
						<td>'.($a+1).'</td>
						 <td style="font-weight:100">'.$list_kegiatan_pegawai[$a]->nama_kegiatan.'</td>
						 <td style="text-align:center; font-weight:100">'.$list_kegiatan_pegawai[$a]->waktu.' menit </td>
						 <td style="text-align:center; font-weight:100">
						     <button type="button" class="btn btn-warning btn-xs" value="'.$id_aktifitas.'">
									Hapus
								</button>
						 </td>
					</tr>';
			  }
		 echo '</tbody>
		 </table>';
	/*
		for($a=0; $a < count($aktifitas); $a++)
		{
			$id_aktifitas =  $aktifitas[$a];
			$cekKegiatan = $this->cekKegiatan($id_aktifitas, $id_pegawai);
			if($cekKegiatan==false)
			{
				$data = array(
					'id_pegawai' => $id_pegawai,
					'id_aktifitas' =>  $aktifitas[$a],
				);
				$this->db->insert($table, $data);
			}
		}
		  redirect('ekin/Master/detail_pegawai/'.$id_pegawai);*/
	}
	function delete_aktifitas_pegawai($id_pegawai, $id)
	{
		$sql ="DELETE FROM aktifitas_pegawai WHERE  id = $id";
		$this->db->query($sql);
		redirect('Master/detail_pegawai/'.$id_pegawai);
	}
	function jabatan()
	{
		$data['datalist'] = $this->Ekin_model->mst_data('mst_jabatan', 'id');
		$this->load->view('ekin/masterdata/jabatan', $data);
	}
	function insert_jabatan()
	{
		$data = array(
			'id' => $this->Ekin_model->mst_last_id('mst_jabatan'),
			'nama' => $this->input->post('jabatan'),
		);
		$this->db->insert('mst_jabatan', $data);
		redirect('Master/jabatan');
	}
	function delete_jabatan($id)
	{
		$this->db->where('id',$id);
        $this->db->delete('mst_jabatan');
		redirect('Master/jabatan');
	}
	function kegiatan()
	{
		//$data['datalist'] = $this->Ekin_model->dataKegiatan();
		$data['datalist'] = $this->Ekin_model->select_in('mst_kegiatan', '*', 'order by id DESC');
		$this->load->view('ekin/masterdata/kegiatan', $data);
	}
	function kegiatan_per_jabatan($id)
	{
		$where   = "WHERE id_jabatan = $id ORDER BY id DESC";
		$data['mst_jabatan'] = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		$data['datalist'] = $this->Ekin_model->select_in('mst_kegiatan', '*', $where);
		$this->load->view('ekin/masterdata/kegiatan_per_jabatan', $data);
	}
	function insert_kegiatan($form_page='', $id_pegawai=0)
	{
				$data = array(
						'id' => $this->Ekin_model->mst_last_id('mst_kegiatan'),
						'id_jabatan' => 1,
						'nama_kegiatan' => $this->input->post('nama'),
						'satuan' => $this->input->post('satuan'),
						'waktu'=> $this->input->post('waktu'),
				);
				$this->db->insert('mst_kegiatan', $data);
				if($form_page=='verifikator')
				{
					redirect('master/listKegiatan/'.$id_pegawai);
				}else{
					redirect('master/kegiatan');
				}
	}
	function editKegiatan()
	{
		$id_kegiatan   = $this->input->post('id');
		$dataEdit	 = $this->Ekin_model->select_in('mst_kegiatan', '*', "WHERE id = $id_kegiatan");
		$mst_jabatan  = $this->Ekin_model->select_in('mst_jabatan', '*', 'order by id ASC');
		$nama_kegiatan 	= $dataEdit[0]->nama_kegiatan;
		$satuan		    = $dataEdit[0]->satuan;
		$waktu			= $dataEdit[0]->waktu;
		echo '
		<div class="modal-header">
				<h4 class="modal-title" id="defaultModalLabel">Tambah Kegiatan</h4>
			</div>
			<div class="modal-body">
			 	 <form method="post" name="add_kegiatan" action="'.EKIN.'Master/edit_process_kegiatan/'.$id_kegiatan.'">
					  <p>
							<div class="form-group">
								<label>Nama Kegiatan</label>
								<div class="form-line">
									<input type="text" name="nama" value="'.$nama_kegiatan.'" class="form-control" required id="nama_kegiatan">
							   </div>
							</div>
							<div class="form-group">
								<label>Satuan</label>
								<div class="form-line">
									<input type="text" name="satuan"  value="'.$satuan.'"  class="form-control" required id="satuan">
							   </div>
							</div>
							<div class="form-group">
								<label>Waktu (<small>menit</small>)</label>
								 <div class="form-line">
								<input type="text" name="waktu" class="form-control"  value="'.$waktu.'"  style="width:80px" value="0" id="waktu">
								</div>
							</div>
					  </p>
				<div class="modal-footer">
				 <input type="submit" class="btn btn-success btn-fill" value="Simpan perubahan" id="save">
				  <button type="button" class="btn btn-default" data-dismiss="modal" style="margin-right:5px;">Close</button>
				</div><!--modal-footer-->
			</form>
			</div>
		';
	}
	function edit_process_kegiatan($id)
	{
		$data = array(
			'id_jabatan' => $this->input->post('id_jabatan'),
			'nama_kegiatan' => $this->input->post('nama'),
			'waktu'=> $this->input->post('waktu'),
		);
		$this->db->where('id', $id);
		$this->db->update('mst_kegiatan', $data);
		redirect('master/kegiatan');
	}
	function delete_kegiatan($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('mst_kegiatan');
		redirect('master/kegiatan');
	}
	function status()
	{
		$data['datalist'] = $this->Ekin_model->mst_data('mst_status', 'id');
		$this->load->view('ekin/masterdata/status', $data);
	}
	function masa_kerja()
	{
		$data['datalist'] = $this->Ekin_model->mst_data('mst_masa_kerja', 'id');
		$this->load->view('ekin/masterdata/masa_kerja', $data);
	}
	function list_masa_kerja()
	{
		$data['datalist'] = $this->Ekin_model->select_in('mst_masa_kerja', '*', 'order by id ASC');
		$this->load->view('ekin/masterdata/list_masa_kerja', $data);
	}
	function user()
	{
		$data['datalist'] = $this->Ekin_model->select_in('mst_masa_kerja', '*', 'order by id ASC');
	}
	function updatePass()
	{
		$data = $this->Ekin_model->select_in('mst_masa_kerja', '*', 'order by id ASC');
	}
	function import_data()
	{
		 echo form_open_multipart(base_url().'Master/do_import');
			echo form_fieldset('IMPORT FILE');
			echo '
			<label>Upload file (*.xls) : </label>
			<input name="userfile" type="file"><br>
			<br>
			<button type="submit" class="btn btn-sm btn-info" id="clickme">
				<i class="fa fa-external-link-square"></i> &nbsp; Import
			</button>';
			echo form_fieldset_close();
			echo form_close();
	}
   function do_import()
   {
		include_once ( APPPATH."libraries/excel_reader2.php");
		$data = new Spreadsheet_Excel_Reader($_FILES['userfile']['tmp_name']);
	    $fileNm = $_FILES['userfile']['name'];
		$dataImport = $data->rowcount($sheet_index=0);
			$dataHasil = array();
			
			$j = 0;
			for ($i=2; $i <= ($data->rowcount($sheet_index=0)); $i++)
			{
			    
				$index1[$j]		   = $data->val($i, 1); // nama
				$index2[$j]		   = $data->val($i, 2); // npwp
				$index3[$j]		   = $data->val($i, 3); // rekening
				$getIDPeg = $this->master_model->getIDPegawai($index1[$j]);
				$id_pegawai = $getIDPeg[0]->id_pegawai;
	
						$dataHasil = array(
							'npwp' =>	$index2[$j],
							'no_rekening' =>$index3[$j]
							
						);
				 $j++;
				 
				 $this->db->where('id_pegawai', $id_pegawai);
			 	 $this->db->update('mst_pegawai', $dataHasil);
			
			}
			
			
			
			echo $j.'<br>';
		//	$this->Ekin_model->insertImportKegiatan($dataHasil);
			echo 'data insertd';
	}
	function search_by_jabatan()
	{
		$id_jab = $this->input->post('id_jabatan');
		$datalist = $this->Ekin_model->search_pegawai_by("WHERE jabatan = $id_jab");
		echo '  <table id="example2" class="table table-bordered table-striped">
					<thead>
						<tr>
						<th>No.</th>
						<th>NIP</th>
						<th>Nama</th>
						 <th>Jabatan</th>
						<th>Puskesmas</th>
						<th>Rumpun Kerja</th>
						<th>Action</th>
						</tr>
					</thead>
					 <tbody class="get_customer">';
                for ($a=0; $a < count($datalist) ; $a++) {
                              # code...
						$id_pegawai      = $datalist[$a]->id_pegawai;
						$nama      = $datalist[$a]->nama;
						$nip      = $datalist[$a]->nip;
						$puskesmas      = $datalist[$a]->puskesmas;
						$tgl_masuk      = $datalist[$a]->tgl_masuk;
						$jabatan      = $datalist[$a]->jabatan;
						$rumpun      = $datalist[$a]->rumpun;
						if($rumpun==0)
						{
							$rumpun_kerja = 'Semua';
						}else if($rumpun==1){
							$rumpun_kerja = 'Admen';
						}else if($rumpun==2){
							$rumpun_kerja = 'UKP';
						}else{
							$rumpun_kerja = 'UKM';
						}
                    echo' <tr>
                            <td style="text-align:center">'.($a+1).'</td>
                            <td style="text-align:center">'.$nip.'</td>
                            <td>'.$nama.'</td>
                            <td>'.$jabatan.'</td>
                            <td style="text-align:left">'.$puskesmas.'</td>
                   			<td>'.$rumpun_kerja.'</td>
                            <td style="text-align:center">
                             <a href="'.EKIN.'master/edit_pegawai/'.$id_pegawai.'" class="btn btn-success btn-xs">Edit</a>
                            </td>
                        </tr>
                  ';
		  }
		  echo '</tbody>
		  </table>
		  ';
	}
	function search_by_rumpun()
	{
		$id_rumpun = $this->input->post('id_rumpun');
		$datalist = $this->Ekin_model->search_pegawai_by("WHERE rumpun = $id_rumpun");
		echo '  <table id="example2" class="table table-bordered table-striped">
					<thead>
						<tr>
						<th>No.</th>
						<th>NIP</th>
						<th>Nama</th>
						 <th>Jabatan</th>
						<th>Puskesmas</th>
						<th>Rumpun Kerja</th>
						<th>Action</th>
						</tr>
					</thead>
					 <tbody class="get_customer">';
                for ($a=0; $a < count($datalist) ; $a++) {
                              # code...
						$id_pegawai      = $datalist[$a]->id_pegawai;
						$nama      = $datalist[$a]->nama;
						$nip      = $datalist[$a]->nip;
						$puskesmas      = $datalist[$a]->puskesmas;
						$tgl_masuk      = $datalist[$a]->tgl_masuk;
						$jabatan      = $datalist[$a]->jabatan;
						$rumpun      = $datalist[$a]->rumpun;
						if($rumpun==0)
						{
							$rumpun_kerja = 'Semua';
						}else if($rumpun==1){
							$rumpun_kerja = 'Admen';
						}else if($rumpun==2){
							$rumpun_kerja = 'UKP';
						}else{
							$rumpun_kerja = 'UKM';
						}
                    echo' <tr>
                            <td style="text-align:center">'.($a+1).'</td>
                            <td style="text-align:center">'.$nip.'</td>
                            <td>'.$nama.'</td>
                            <td>'.$jabatan.'</td>
                            <td style="text-align:left">'.$puskesmas.'</td>
                   			<td>'.$rumpun_kerja.'</td>
                            <td style="text-align:center">
                             <a href="'.EKIN.'master/edit_pegawai/'.$id_pegawai.'" class="btn btn-success btn-xs">Edit</a>
                            </td>
                        </tr>
                  ';
		  }
		  echo '</tbody>
		  </table>
		  ';
	}
	function update_pass()
	{
		$datalist = $this->Ekin_model->getDataPegawai();
		$pass = md5(123456);
		for($a=0; $a < count($datalist); $a++)
		  {
				$id      = $datalist[$a]->id_pegawai;
				$nama    = $datalist[$a]->nama;
				$nip    = $datalist[$a]->nip;
			 	$expl = explode(" ", $nama);
				$username = $expl[0];
				$username = strtolower($username);
				$username = str_replace("'","&rsquo;", $username);
				$sql = "UPDATE mst_pegawai set nip = '$username', password = '$pass' WHERE id_pegawai = $id ";
				echo $sql;
				$this->db->query($sql);
				 echo $username.'<br>';
		  }
		exit;
	}
	function insert_validator()
	{
		$id_validator = $this->input->post('id_pegawai');
		$data = array(
			'id' => $this->Ekin_model->mst_last_id('validator'),
			'id_pegawai' => $this->input->post('id_pegawai'),
			'level' => $this->input->post('level'),
			'rumpun' => $this->input->post('rumpun'),
			'keterangan'=> $this->input->post('ket'),
		);
		$this->db->insert('validator', $data);
		$this->db->where('id_pegawai', $id_validator);
		$this->db->set('usergroup', '2');
		$this->db->update('mst_pegawai');
		redirect('Master/validator');
	}
	function list_bawahan($id_pegawai)
	{
		$tbl = "mst_pegawai a LEFT JOIN mst_puskesmas b ON a.id_puskesmas = b.id_puskesmas";
		$select = 'id_pegawai, a.nama, nip, tgl_masuk, b. nama AS puskesmas ';
		$data['datalist'] = $this->Ekin_model->select_in($tbl, $select, "WHERE id_validator = $id_pegawai  order by nama  ASC");
		$this->load->view('ekin/masterdata/list_bawahan', $data);
	}
	function add_bawahan($id_pegawai, $nama)
	{
		$tbl = "mst_pegawai a LEFT JOIN mst_puskesmas b ON a.id_puskesmas = b.id_puskesmas";
		$select = 'id_pegawai, a.nama, nip, tgl_masuk, b. nama AS puskesmas ';
		$data['datalist'] = $this->Ekin_model->select_in($tbl, $select, "WHERE id_validator <> $id_pegawai AND id_validator = 0  order by nama  ASC");
		$this->load->view('ekin/masterdata/add_data_pegawai', $data);
	}
	function save_bawahan()
	{
		$id_pegawai   = $this->input->post('id_pegawai');
		$id_validator = $this->input->post('id_validator');
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->set('id_validator',$id_validator);
		$this->db->update('mst_pegawai');
		 /* for($a=0; $a < count($pegawai); $a++)
		  {
				$id_pegawai      = $pegawai[$a];
				$this->db->where('id_pegawai', $id_pegawai);
				$this->db->set('id_validator',$id_validator);
				$this->db->update('mst_pegawai');
		  }*/
		  echo 'Pegawai berhasil ditambahkan';
		//redirect('ekin/Master/list_bawahan/'.$id_validator.'/'.$nama);
	}
	function delete_validator($id_validator)
	{
		$this->db->where('id_pegawai', $id_validator);
		$this->db->set('usergroup', '2');
		$this->db->update('mst_pegawai');
		$this->db->where('id_pegawai', $id_validator);
		$this->db->delete('validator');
		redirect('Master/validator');
	}
	function delete_bawahan($id_pegawai, $id_validator, $nama)
	{
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->set('id_validator', '0');
		$this->db->update('mst_pegawai');
		redirect('Master/list_bawahan/'.$id_validator.'/'.$nama);
	}
	
	
	
}
