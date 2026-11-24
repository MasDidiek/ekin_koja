<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class Pengaturan extends CI_Controller {

public function __construct()

	{



		parent :: __construct();



		$this->load->model('Ekin_model');

		//$this->db = $this->load->database('ekin', true);

		$this->Ekin_model->cekSessionLogin();

		$this->link = 'ekin/pengaturan/jam_kerja';

    }

	

	function jam_kerja()

	{

		$data['datalist'] = $this->Ekin_model->select_in("mst_hari_kerja", "*", "");

		$this->load->view('ekin/pengaturan/hari_kerja', $data);

	}

	

	function add_setting()

	{

		$this->load->view('ekin/pengaturan/add_setting');

	}

	

	function insert_jamkerja()

	{

		$bulan = $this->input->post('periode_bulan');

		$tahun = $this->input->post('periode_tahun');

		$jumlah_hari = $this->input->post('jumlah_hari');

		

		$data= array(

		  'bulan' => $bulan,

		  'tahun' => $tahun,

		  'jumlah_hari' => $jumlah_hari,

		  'jam_kerja_perhari' => 300,

		);

		

		

		$this->db->insert('mst_hari_kerja', $data);

		

		redirect($this->link);

	}

	

	function edit_setting()

	{

		$id = $this->input->post('id');

		$dataEdit = $this->Ekin_model->select_in("mst_hari_kerja", "*", "WHERE id = $id");

		$bulan 			 = $dataEdit[0]->bulan;

		$tahun 			 = $dataEdit[0]->tahun;

		$jumlah_hari	 = $dataEdit[0]->jumlah_hari;

		

		 $arrayBulan = array_bulan();

		

		echo '

		

			<div class="modal-header">

					<h4 class="modal-title" id="defaultModalLabel">Ubah Hari Kerja</h4>

				</div>

				<div class="modal-body">

				 <form method="post" name="add_kegiatan" action="'.EKIN.'pengaturan/edit_process_hari_kerja/'.$id.'">

                 <p>

				   

							<label>Bulan</label>

													 

								<select name="periode_bulan" class="form-control">';

								 

									for($b=0; $b < 13; $b++)

									{

										if($b==$bulan)

										{

											$sel = 'selected="selected"';

										}else{

											$sel = '';

										}

									

										echo ' <option value="'.$b .'" '.$sel.'>'.$arrayBulan[$b] .'</option>';	

									}

								

								 

							echo 	'</select>

				   <br>

							<label>Tahun</label>

													  

							 <select name="periode_tahun" class="form-control">';

							

								for($c=2018; $c < 2025; $c++)

								{

									if($c==$tahun)

									{

										$sel2 = 'selected="selected"';

									}else{

										$sel2 = '';

									}

									

									echo ' <option value="'.$c .'"  '.$sel2.'>'.$c .'</option>';	

								}

							

							echo 	'</select>

						  

				   <br>

							<label>Jumlah Hari</label>



							  <select name="jumlah_hari" class="form-control" style="width:130px">';

							 

								for($d=10; $d < 31; $d++)

								{

									if($d==$jumlah_hari)

									{

										$sel3 = 'selected="selected"';

									}else{

										$sel3 = '';

									}

									echo ' <option value="'.$d.'"  '.$sel3.'>'.$d .'</option>';	

								}

							

							echo '</select>

						

					  

				  </p>

				  

				   <div class="modal-footer">

                            <button type="submit" class="btn btn-success waves-effect">SIMPAN</button>

                            <button type="button" class="btn  waves-effect" data-dismiss="modal">CLOSE</button>

                        </div>

                         </form>   

                    </div>

		';

		//$this->load->view('ekin/pengaturan/edit_setting',$data);

	}

	

	function edit_process_hari_kerja($id)

	{

		$bulan = $this->input->post('periode_bulan');

		$tahun = $this->input->post('periode_tahun');

		$jumlah_hari = $this->input->post('jumlah_hari');

		

		$data= array(

		  'bulan' => $bulan,

		  'tahun' => $tahun,

		  'jumlah_hari' => $jumlah_hari,

		  'jam_kerja_perhari' => 300,

		);

		


		$this->db->where('id', $id);

		$this->db->update('mst_hari_kerja', $data);

		

		redirect($this->link);

	}

	

	function hapus_setting($id)

	{

		$this->db->where('id', $id);

		$this->db->delete('mst_hari_kerja');

		

		redirect($this->link);

	}

	

}



?>