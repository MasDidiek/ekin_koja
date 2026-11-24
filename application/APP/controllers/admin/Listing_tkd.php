<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Listing_tkd  extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Ekin_model');
        //$this->db = $this->load->database('ekin', true);
        $this->load->model('Laporan_model');
        $this->load->model('master_model');
        $this->load->model('Absensi_model');
        $this->load->model('Pegawai_model');
        $this->load->model('Presensi_model');


        $this->Ekin_model->cekSessionLogin();
        $this->load->helper('text');
        $this->db_gaji = $this->load->database('db_penggajian', TRUE);
    }

    public function index()
    {
        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');
        $periode = $tahun . '-' . $bulan;
        $periode = date('Y-m', strtotime($periode));
        $usergroup               = $this->session->userdata('usergroup');

        $data['menu']            = $this->master_model->getMenu($usergroup);
        $data['data_tkd']        = $this->Laporan_model->getDataCapaian($periode);
        $data['page']            = 'laporan/index';
        $data['title_page']      = 'Laporan TKD';
        $this->load->view('admin/listing_tkd/main', $data);
    }


    function list_pegawai(){
        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');
        $periode = $tahun . '-' . $bulan;
        $periode = date('Y-m', strtotime($periode));
        $usergroup               = $this->session->userdata('usergroup');

        $data['menu']            = $this->master_model->getMenu($usergroup);
        $data['data_tkd']        = $this->Laporan_model->getDataCapaian($periode);
        $data['page']            = 'laporan/index';
        $data['title_page']      = 'Laporan TKD';
        $this->load->view('admin/listing_tkd/list_pegawai', $data);
    }
    public function create_listing_tkd()
    {
        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');
        $periode = $tahun . '-' . $bulan;
        $periode = date('Y-m', strtotime($periode));



        $periode = $tahun . '-' . $bulan;
        $periode = date('Y-m', strtotime($periode));
        $usergroup               = $this->session->userdata('usergroup');

        $data['menu']            = $this->master_model->getMenu($usergroup);
        $data['data_tkd']        = $this->Laporan_model->getDataCapaian($periode);
        $data['page']            = 'laporan/index';
        $data['title_page']      = 'Laporan TKD';
        $this->load->view('admin/listing_tkd/create_listing_tkd', $data);
       # $this->load->view('admin/listing_tkd/listing_tkd', $data);
    }


    public function change_date()
    {
        $this->session->set_userdata($this->input->post());

        redirect('admin/listing_tkd/index');
    }

    public function update_data_listing_tkd($id)
    {
        $pph21 = $this->input->post('pph21');
        $bpjs = $this->input->post('bpjs');
        $bpjs_tk = $this->input->post('bpjs_tk');
        $tkd_bruto = $this->input->post('tkd_bruto');

        #print_array($this->input->post());

        $pph = clear_tags($pph21);
        $bpjs = clear_tags($bpjs);
        $bpjs_tk = clear_tags($bpjs_tk);

        $totalTHP =  $tkd_bruto-$pph-$bpjs-$bpjs_tk;

        $dataUpdate = array(
          
            'pph21' => $pph,
            'bpjs_kes' => $bpjs,
            'jamsostek' => $bpjs_tk,
            'thp' => $totalTHP,
            'keterangan' => 'Update On :'.date('Y-m-d H:i:s')

        );

        $this->db->where('id', $id);
        $this->db->update('ts_listing_tkd', $dataUpdate);

        redirect('admin/listing_tkd/add_pengurang_penambah/'.$id);



    }

    public function detail_capaian($id)
    {

        $data['detail_tkd'] = $this->Laporan_model->getDetailListingTKD($id);

        $this->load->view('admin/listing_tkd/detail_capaian', $data);

    }

    function lihat_absensi($nip){
        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');

        #$data['data_pegawai'] = $this->Pegawai_model->getListPegawai($pj);
        $this->load->view('admin/listing_tkd/lihat_absensi');

    }

    function update_rekap_absensi($nip){


    }

    function updateListingTKDperPegawai($nip, $id_listing_tkd){
        $tahun        = $this->session->userdata('periode_tahun');
        $bulan        = $this->session->userdata('periode_bulan');
        $today        = date('Y-m-d');
        $periode      = $tahun . '-' . $bulan;
        $periode      = date('Y-m', strtotime($periode));

        $qry          = $this->db->get_where('ts_listing_tkd', array('id' => $id_listing_tkd));
		$row          = $qry->result();

        

        $lebih_bayar        = $row[0]->lebih_bayar; // puskesmas kelebihan bayar ke pegawai, jadi tkd dipotong
        $kurang_bayar      = $row[0]->kurang_bayar; // puskesmas kurang bayar ke pegawai, jadi tkd ditambahin

       

        $penambah_tkd = $kurang_bayar ;


         $detPegawai  = $this->Pegawai_model->getidPegawaiByNIP($nip);

        //  print_array($detPegawai);
        //  exit;
         $id_pegawai  = $detPegawai[0]->id_pegawai;
         $pengali     = $detPegawai[0]->pengkalian;
         $gaji_pokok  = $detPegawai[0]->gaji_pokok;
         $no_rekening = $detPegawai[0]->no_rekening;
         $tgl_masuk   = $detPegawai[0]->tgl_masuk;
         $pph21        = $detPegawai[0]->pph21;
        $bpjs_tk      = $detPegawai[0]->bpjs_tk;
        $bpjs         = $detPegawai[0]->bpjs;

        $potongan     = $pph21 + $bpjs + $bpjs_tk+$lebih_bayar;


         $tkd_pokok    = $gaji_pokok * $pengali;

         $totalCapaian    = $this->Laporan_model->getTotalCapaian($id_pegawai, $bulan, $tahun);
         $tkd_bruto       = ($tkd_pokok * $totalCapaian) / 100;

         
      

        
        $thp          = $tkd_bruto - $potongan + $penambah_tkd;

        $masaKerja       = datediff('d', $tgl_masuk, $today);

        $dataUpdate = array(
            'tkd_pokok' => $tkd_pokok,
            'capaian'   => $totalCapaian,
            'total_tkd' => $tkd_bruto,
            'pph21'     => $pph21,
            'bpjs_kes'  => $bpjs,
            'jamsostek' => $bpjs_tk,
            'thp'       => $thp,
            'no_rekening' => $no_rekening,
            'status_kerja' => $detPegawai[0]->status_kerja,
            'masa_kerja' => $masaKerja,

        );

        $this->db->where('id', $id_listing_tkd);
        $this->db->update('ts_listing_tkd', $dataUpdate);

        #print_array($detPegawai);

        $this->session->set_flashdata('info_success', '<div class="alert alert-success"><strong>Success!</strong> Status pegawai berhasil diupdate.</div>');
		redirect('admin/listing_tkd/detail_capaian/'.$id_listing_tkd);

    }

    function updateDataListingTKD()
    {
        $tahun        = $this->session->userdata('periode_tahun');
        $bulan        = $this->session->userdata('periode_bulan');

        $ta           = '2023'; //tahun anggaran
        $data_pegawai = $this->Pegawai_model->getDataPegawaiGaji();
        $periode      = $tahun . '-' . $bulan;
        $periode      = date('Y-m', strtotime($periode));
       # print_array($data_pegawai);
        $today        = date('Y-m-d');





        for ($a = 0; $a < count($data_pegawai); $a++) {

            $id_pegawai   = $data_pegawai[$a]->id_pegawai; //id pegawai table penggajian
            $nama         = $data_pegawai[$a]->nama;
            $npwp         = $data_pegawai[$a]->npwp;
            $no_rekening  = $data_pegawai[$a]->no_rekening;
            $id_jabatan   = $data_pegawai[$a]->jabatan;
            $jabatan      = $data_pegawai[$a]->nama_jabatan;
            $tgl_masuk    = $data_pegawai[$a]->tgl_masuk;
            $gaji_pokok   = $data_pegawai[$a]->gaji_pokok;
            //$bpjs         = $data_pegawai[$a]->bpjs;
            $pengali      = $data_pegawai[$a]->pengkalian;
            $tkd_pokok    = $gaji_pokok * $pengali;



            $totalCapaian    = $this->Laporan_model->getTotalCapaian($id_pegawai, $bulan, $tahun);
            $tkd_bruto       = ($tkd_pokok * $totalCapaian) / 100;
           
            $cekDataExist    =  $this->Laporan_model->cekDatalistingTKD($nama, $periode);

            $masaKerja       = datediff('d', $tgl_masuk, $today);
            if (!empty($cekDataExist)) {
                // $pph21 = $cekDataExist[0]->pph21;
                // $bpjs_tk = $cekDataExist[0]->jamsostek;
                // $bpjs = $cekDataExist[0]->bpjs_kes;

                // $potongan        = $pph21 + $bpjs + $bpjs_tk;
                // $thp             = $tkd_bruto - $potongan;
                // $bpjs         = $bpjs;

                $lebih_bayar        = $cekDataExist[0]->lebih_bayar; // puskesmas kelebihan bayar ke pegawai, jadi tkd dipotong
                $kurang_bayar      = $cekDataExist[0]->kurang_bayar; // puskesmas kurang bayar ke pegawai, jadi tkd ditambahin
        
                $penambah_tkd = $kurang_bayar ;

                $pph21        = $data_pegawai[$a]->pph21;
                $bpjs     = $data_pegawai[$a]->bpjs;
                $bpjs_tk      = $data_pegawai[$a]->bpjs_tk;
                $potongan        = $pph21 + $bpjs + $bpjs_tk+$lebih_bayar;
                $thp             = $tkd_bruto - $potongan+ $penambah_tkd ;



                $dataUpdate = array(
                    'periode' => $periode,
                    'nip' => $data_pegawai[$a]->NIP,
                    'nama' =>  $nama,
                    'jabatan' => $this->master_model->getNamaJabatan($id_jabatan),
                    'npwp' => $npwp,
                    'tkd_pokok' => $tkd_pokok,
                    'capaian' => $totalCapaian,
                    'total_tkd' => $tkd_bruto,
                    'pph21' => $pph21,
                    'bpjs_kes' => $bpjs,
                    'jamsostek' => $bpjs_tk,
                    'thp' => $thp,
                    'no_rekening' => $no_rekening,
                    'status_kerja' => $data_pegawai[$a]->status_kerja,
                    'id_jabatan' => $data_pegawai[$a]->jabatan,
                    'masa_kerja' => $masaKerja,

                );

                $id = $cekDataExist[0]->id;
                $this->db->where('id', $id);
                $this->db->update('ts_listing_tkd', $dataUpdate);

               #print_array($dataUpdate);
            } else {
                $pph21        = $data_pegawai[$a]->pph21;
                $bpjs     = $data_pegawai[$a]->bpjs;
                $bpjs_tk      = $data_pegawai[$a]->bpjs_tk;
                $potongan        = $pph21 + $bpjs + $bpjs_tk;
                $thp             = $tkd_bruto - $potongan;
           
                $dataInsert = array(
                    'id' => $this->Laporan_model->getlastIDListing(),
                    'periode' => $periode,
                    'nip' => $data_pegawai[$a]->NIP,
                    'nama' =>  $nama,
                    'jabatan' => $jabatan,
                    'npwp' => $npwp,
                    'tkd_pokok' => $tkd_pokok,
                    'capaian' => $totalCapaian,
                    'total_tkd' => $tkd_bruto,
                    'pph21' => $pph21,
                    'bpjs_kes' => $bpjs,
                    'jamsostek' => $bpjs_tk,
                    'thp' => $thp,
                    'no_rekening' => $no_rekening,
                    'status_kerja' =>  $data_pegawai[$a]->status_kerja,
                    'id_jabatan' => $data_pegawai[$a]->jabatan,
                    'masa_kerja' => $masaKerja,
                    'keterangan' => ''

                );

                $this->db->insert('ts_listing_tkd', $dataInsert);
                // print_array($dataInsert);
            }
        }



       $this->session->set_flashdata('success', 'Data listing TKD berhasil diupdate');
       redirect('admin/listing_tkd/index');
    }


    
    function import_data_update_pegawai(){
        echo form_open_multipart(base_url() . 'admin/listing_tkd/import_process_data_update');
		echo form_fieldset('IMPORT FILE');
		echo '
			<label>Upload file (*.xls) : </label>
			<input name="file" type="file"><br>
			<br>
			<button type="submit" class="btn btn-sm btn-info" id="clickme">
				<i class="fa fa-external-link-square"></i> &nbsp; Import
			</button>';
		echo form_fieldset_close();
		echo form_close();
    }

    function import_pajak(){
        echo form_open_multipart(base_url() . 'admin/listing_tkd/import_temp');
		echo form_fieldset('IMPORT FILE');
		echo '
			<label>Upload file (*.xls) : </label>
			<input name="file" type="file"><br>
			<br>
			<button type="submit" class="btn btn-sm btn-info" id="clickme">
				<i class="fa fa-external-link-square"></i> &nbsp; Import
			</button>';
		echo form_fieldset_close();
		echo form_close();
    }


    
    public function import_process_data_update()
	{
		  $data = array(); // Buat variabel $data sebagai array
          $tahun = $this->session->userdata('periode_tahun');
          $bulan = $this->session->userdata('periode_bulan');
          $periode = $tahun . '-' . $bulan;
          $periode = date('Y-m', strtotime($periode));

          
		  $date_now  = date('Ymd_Hi');
		  $file_name = "cthree_$date_now";
		 
		  $upload = $this->master_model->upload_file($file_name);
		  
		  if($upload['result'] == "success"){ // Jika proses upload sukses
			// Load plugin PHPExcel nya
			include APPPATH.'third_party/PHPExcel/PHPExcel.php';
			
			$excelreader = new PHPExcel_Reader_Excel2007();
			$loadexcel = $excelreader->load('uploads/import_excel/'.$file_name.'.xlsx'); // Load file yang tadi diupload ke folder excel
			$sheet = $loadexcel->getActiveSheet()->toArray(null, true, true ,true);
			
			// Buat sebuah variabel array untuk menampung array data yg akan kita insert ke database
			$data = array();
			
			$numrow = 1;

            $num = 0;
			foreach($sheet as $row){
				// Cek $numrow apakah lebih dari 1
				// Artinya karena baris pertama adalah nama-nama kolom
				// Jadi dilewat saja, tidak usah diimport

              
				if($numrow > 2){
				// Kita push (add) array data ke variabel data

					print_array($row);
					foreach($sheet as $row){
                        // Cek $numrow apakah lebih dari 1
                        // Artinya karena baris pertama adalah nama-nama kolom
                        // Jadi dilewat saja, tidak usah diimport
                        if($numrow > 1){
                        // Kita push (add) array data ke variabel data
        
                        #print_array($row);
                        $nama      = $row['A'];	
                        $bpjs_tk   = $row['B'];	
                        $bpjs      = $row['C'];	
        
        
                        $dataPegawai = $this->Pegawai_model->getIDPegawaiByNama($nama);
                        if(!empty($dataPegawai)){
                            $nip = $dataPegawai[0]->NIP;
                            $id_pegawai = $dataPegawai[0]->id_pegawai;
        
                        }else{
                            $nip = 0;
                            $id_pegawai =  0;
        
                        }
        
                        $bpjs_tk = str_replace(",", "", $bpjs_tk);
        
                        if($nip != 0){
                            $this->Pegawai_model->updateDataBpjsPegawai($id_pegawai, $bpjs, $bpjs_tk);
                        }
        
        
                        echo '<h2>Data BPJS Telah diupdate</h2>';
        
        
                        echo '
                        <tr>
                          <td>'.$numrow .'</td>
                          <td>'.$nip.'</td>
                          <td>'.$nama.'</td>
                          <td>'.$bpjs_tk.'</td>
                          <td>'.$bpjs.'</td>
                        </tr>';
        
        
        
                        #print_array($dataPegawai);
                                
                            // $nip  = trim($row['B']);	
                            // $nama  =$row['C'];	
                            // #$norek  = $row['F'];	
                            // $bpjs_tk  = round($row['D']);
                            // $bpjs_kes  = round($row['E']);
                            // $pph21  = round($row['F']);
        
                            // $query = $this->db->get_where('ts_listing_tkd', array('nip' => $nip, 'periode'=> $periode),1);
                            // $dataTKD = $query->result();
                    
                            // $id = $dataTKD[0]->id;
                            // $total_tkd = $dataTKD[0]->total_tkd;
                            // #$pph21     = $dataTKD[0]->pph21;
                            // #$bpjs_kes  = $dataTKD[0]->bpjs_kes;
        
                            // $thp = $total_tkd- $pph21- $bpjs_tk - $bpjs_kes;
        
                            //         $dataUpdate = array(
                            //                 'bpjs_kes' => $bpjs_kes,
                            //                 'jamsostek' => $bpjs_tk,
                            //                 'pph21' => $pph21,
                            //                 'thp' => $thp
                            //         );
                                    
                            //   $this->db->where('id', $id);
                            //  $this->db->update('ts_listing_tkd', $dataUpdate);
                           #print_array($dataUpdate);
                           
                          
         
                             
                        }
                    
                        $numrow++; // Tambah 1 setiap kali looping
                    }
                    
 
					 
				}
			
				$numrow++; // Tambah 1 setiap kali looping
			}
			
			echo 'berhasil';
			
		  }else{ // Jika proses upload gagal

            echo  $upload['error'];
			#$this->session->set_userdata('error_msg', $upload['error']); // Ambil pesan error uploadnya untuk dikirim ke file form dan ditampilkan
			#redirect('admin/swab/error_import');
		  }

          exit;
	}



	public function import_temp()
	{
		  $data = array(); // Buat variabel $data sebagai array
          $tahun = $this->session->userdata('periode_tahun');
          $bulan = $this->session->userdata('periode_bulan');
          $periode = $tahun . '-' . $bulan;
          $periode = date('Y-m', strtotime($periode));

          
		  $date_now  = date('Ymd_Hi');
		  $file_name = "tkd$date_now";
		 
		  $upload = $this->master_model->upload_file($file_name);
		  
		  if($upload['result'] == "success"){ // Jika proses upload sukses
			// Load plugin PHPExcel nya
			include APPPATH.'third_party/PHPExcel/PHPExcel.php';
			
			$excelreader = new PHPExcel_Reader_Excel2007();
			$loadexcel = $excelreader->load('uploads/import_excel/'.$file_name.'.xlsx'); // Load file yang tadi diupload ke folder excel
			$sheet = $loadexcel->getActiveSheet()->toArray(null, true, true ,true);
			
			// Buat sebuah variabel array untuk menampung array data yg akan kita insert ke database
			$data = array();
			echo '<table>';
			$numrow = 1;
			foreach($sheet as $row){
                print_array($row);
				// Cek $numrow apakah lebih dari 1
				// Artinya karena baris pertama adalah nama-nama kolom
				// Jadi dilewat saja, tidak usah diimport
				if($numrow > 1){
				
                    $NIP      = $row['B'];	
                    $bpjs_tk   = $row['H'];
                    $nip       = str_replace('P ', '', $NIP);
                    $bpjs_tk    = str_replace(',', '', $bpjs_tk);

                    echo $nip.' - '.$bpjs_tk;


                  
                    $update = $this->Pegawai_model->updateDataBpjsPegawai($nip, $bpjs_tk);

                   #echo $nip .' data has been updated<br>';
                 
 
					 
				}
			
				$numrow++; // Tambah 1 setiap kali looping
			}
            echo '</table>';
			echo 'berhasil';
			
		  }else{ // Jika proses upload gagal

            echo  $upload['error'];
			#$this->session->set_userdata('error_msg', $upload['error']); // Ambil pesan error uploadnya untuk dikirim ke file form dan ditampilkan
			#redirect('admin/swab/error_import');
		  }


       
          exit;
	}




    public function add_pengurang_penambah($id)
    {
        $qry = $this->db->get_where('ts_listing_tkd', array('id'=> $id));
       
        $data['data_tkd'] = $qry->result();
        $this->load->view('admin/listing_tkd/add_pengurang_penambah', $data);
    }

    public  function save_pengurang_penambah($id){

        $jns  = $this->input->post('jns');
        $jumlah  = $this->input->post('jumlah');
        $keterangan  = $this->input->post('keterangan');

        if($jns==1){
            $new_array = array(
                'lebih_bayar' => $jumlah, //  thp akan dikurangi dengan jumlah lebih bayar
                'keterangan' => $keterangan,
            );
        }else{
            $new_array = array(
                'kurang_bayar' => $jumlah, //  thp akan ditambahkan dengan jumlah kurang bayar
                'keterangan' => $keterangan,
            );
        }
       
        
		$this->db->where('id', $id);
        $this->db->update('ts_listing_tkd', $new_array);

        $this->session->set_flashdata('success', 'Data pengurang / penambah diupdate');
        redirect('admin/listing_tkd/add_pengurang_penambah/'.$id);
    }


    public function FunctionName()
    {
        $periode ='2023-01';
        $periode2 ='2023-02';
        $data_tkd    = $this->Laporan_model->getDataCapaian($periode);

        for ($i=0; $i < count($data_tkd) ; $i++) { 
            $pph21 = $data_tkd[$i]->pph21;
            $nip   = $data_tkd[$i]->nip;

            $this->db->where('nip', $nip);
            $this->db->where('periode', $periode2);
            $this->db->set('pph21', $pph21);
            $this->db->update('ts_listing_tkd');

            echo $nip.' success inserted<br>';
        }

       
    }



	function preview_import2($filename){

		$data['upload_error'] = 'success';

		$this->db->from('import_temp');
		$this->db->where('filename', $filename);
		$query = $this->db->get();
		
		$data['data_import'] =   $query->result();

		$this->load->view('admin/swab/preview_import', $data);
	}

	public function roll_back($filename)
	{
		$this->db->where('filename', $filename);
		$this->db->delete('import_temp');

		redirect('admin/swab/preview_import2/'.$filename.'/roll_back');

    }
	

}
