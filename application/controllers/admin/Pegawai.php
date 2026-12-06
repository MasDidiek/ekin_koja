<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Pegawai extends CI_Controller
{
	public function __construct()
	{

		parent::__construct();
		$this->load->model('Old_model');
		$this->load->model('Admin_cuti_model');
		$this->Auth_model->cekAuthLogin();
	}

	public function cari_pegawai($keyword)
	{
		$this->db->select('id_pegawai, nama_pegawai, nip');
		$this->db->from('mst_pegawai');
		if (!empty($keyword)) {
			$this->db->like('nama_pegawai', $keyword);
			$this->db->or_like('nip', $keyword);
		}
		return $this->db->get()->result_array();
	}

	// Mengubah status pegawai menjadi 1
	public function update_status($id)
	{
		$this->db->set('status', 1);
		$this->db->where('id_pegawai', $id);
		return $this->db->update('tb_pegawai');
	}


	public function data_pegawai($jns_pegawai = 'non_pns', $status_kerja = 1)
	{
		$thn_anggrn = 2024;
		$data['title'] = 'Data Pegawai';
		$data['list_jabatan']   = $this->Master_model->getlistJabatan();
		$data['list_puskesmas'] = $this->Master_model->getlistPuskesmas();

		// Tangkap parameter filter dari GET
		$filters = array(
			'status'       => $this->input->get('status', TRUE),
			'id_jabatan'   => $this->input->get('id_jabatan', TRUE),
			'id_puskesmas' => $this->input->get('id_puskesmas', TRUE),
			'q'            => $this->input->get('q', TRUE) // keyword pencarian (Nama / NIP)
		);

		if ($jns_pegawai == 'pjlp') {
			$data['pegawai'] = $this->Pegawai_model->getPegawaiPJLP($filters);
			$this->load->view('admin/pegawai/pegawai_pjlp', $data);
		} else {
			// Oper $filters ke method Model
			$data['pegawai'] = $this->Pegawai_model->getListPegawai($jns_pegawai, $thn_anggrn, $filters);
			$this->load->view('admin/pegawai/main', $data);
		}
	}

	public function edit_data_pegawai_all($jns_pegawai = '')
	{
		$this->periksa_akses_edit_pegawai_all();
		$jenis = $this->input->get('jenis');
		if ($jenis === null) {
			$jenis = $jns_pegawai;
		}
		$jenis_pegawai = [
			'non_pns' => 'Non PNS',
			'pns' => 'PNS',
			'pppk' => 'PPPK',
			'pppk_pw' => 'PPPK PW',
		];
		if (!is_string($jenis) || ($jenis !== '' && !isset($jenis_pegawai[$jenis]))) {
			show_error('Jenis pegawai tidak valid.', 400);
		}

		if (!$this->session->userdata('edit_pegawai_all_token')) {
			//$this->session->set_userdata('edit_pegawai_all_token', bin2hex(random_bytes(32)));
			$bytes = $this->security->get_random_bytes(32);
			$token = ($bytes !== FALSE) ? bin2hex($bytes) : md5(uniqid(mt_rand(), true));
			$this->session->set_userdata('edit_pegawai_all_token', $token);
		}

		$data['jenis_pegawai'] = $jenis_pegawai;
		$data['jenis'] = $jenis;
		$data['pegawai'] = [];
		$data['list_jabatan'] = $this->Master_model->getlistJabatan();
		$data['list_puskesmas'] = $this->Master_model->getlistPuskesmas();
		if ($jenis !== '') {
			$data['pegawai'] = $this->db
				->select('id_pegawai, nip, nama, tgl_masuk, id_jabatan, jns_jabatan, klaster, id_puskesmas')
				->where('jns_pegawai', $jenis)
				->group_start()
				->where('is_deleted', 0)
				->or_where('is_deleted IS NULL', null, false)
				->group_end()
				->order_by('nama', 'ASC')
				->get('mst_pegawai')->result();
		}
		$this->load->view('admin/pegawai/edit_data_pegawai_all', $data);
	}

	private function periksa_akses_edit_pegawai_all()
	{
		if (!in_array((string) $this->session->userdata('usergroup'), ['0', '1', '2'], true)) {
			show_error('Anda tidak berhak mengubah data pegawai.', 403);
		}
	}

	public function simpan_data_pegawai_all()
	{
		$this->periksa_akses_edit_pegawai_all();
		if ($this->input->method() !== 'post') {
			show_error('Metode permintaan tidak diizinkan.', 405);
		}
		$token = $this->input->post('edit_pegawai_all_token');
		$session_token = $this->session->userdata('edit_pegawai_all_token');
		if (!is_string($token) || !is_string($session_token) || !hash_equals($session_token, $token)) {
			show_error('Permintaan tidak valid. Muat ulang halaman dan coba lagi.', 403);
		}

		$jenis = $this->input->post('jenis');
		if (!in_array($jenis, ['non_pns', 'pns', 'pppk', 'pppk_pw'], true)) {
			show_error('Jenis pegawai tidak valid.', 400);
		}
		$payload = $this->input->post('perubahan');
		$rows = is_string($payload) ? json_decode($payload, true) : null;
		if (!is_array($rows) || !$rows) {
			$this->session->set_flashdata('edit_pegawai_error', 'Tidak ada perubahan atau data yang dikirim tidak valid.');
			redirect('admin/pegawai/edit_data_pegawai_all/' . $jenis);
			return;
		}

		$pilihan = [
			'id_jabatan' => [],
			'jns_jabatan' => ['fungsional' => true, 'pelaksana' => true],
			'klaster' => ['1' => true, '2' => true, '3' => true, '4' => true, '5' => true],
			'id_puskesmas' => [],
		];
		foreach ($this->Master_model->getlistJabatan() as $jabatan) {
			$pilihan['id_jabatan'][(string) $jabatan->id] = true;
		}
		foreach ($this->Master_model->getlistPuskesmas() as $puskesmas) {
			$pilihan['id_puskesmas'][(string) $puskesmas->id_puskesmas] = true;
		}

		$updates = [];
		foreach ($rows as $row) {
			if (!is_array($row) || !isset($row['id'], $row['fields']) || !is_string($row['id'])
				|| !ctype_digit($row['id']) || (int) $row['id'] < 1
				|| !is_array($row['fields']) || !$row['fields'] || isset($updates[$row['id']])) {
				show_error('Data perubahan pegawai tidak valid.', 400);
			}
			foreach ($row['fields'] as $field => $change) {
				if (!isset($pilihan[$field]) || !is_array($change) || !isset($change['lama'], $change['baru'])
					|| !is_string($change['lama']) || !is_string($change['baru'])
					|| !isset($pilihan[$field][$change['baru']])) {
					show_error('Pilihan data pegawai tidak valid.', 400);
				}
			}
			$updates[$row['id']] = $row['fields'];
		}

		if (!$this->db->trans_begin()) {
			$this->session->set_flashdata('edit_pegawai_error', 'Gagal memulai penyimpanan data pegawai.');
			redirect('admin/pegawai/edit_data_pegawai_all/' . $jenis);
			return;
		}
		ksort($updates, SORT_NUMERIC);
		foreach ($updates as $id => $fields) {
			$query = $this->db->query(
				'SELECT id_jabatan, jns_jabatan, klaster, id_puskesmas FROM mst_pegawai WHERE id_pegawai = ? AND jns_pegawai = ? AND (is_deleted = 0 OR is_deleted IS NULL) FOR UPDATE',
				[$id, $jenis]
			);
			if (!$query || !($pegawai = $query->row())) {
				$this->db->trans_rollback();
				$this->session->set_flashdata('edit_pegawai_error', 'Data pegawai tidak ditemukan atau gagal dibaca. Tidak ada perubahan yang disimpan.');
				redirect('admin/pegawai/edit_data_pegawai_all/' . $jenis);
				return;
			}
			$data = [];
			foreach ($fields as $field => $change) {
				if ((string) $pegawai->$field !== $change['lama']) {
					$this->db->trans_rollback();
					$this->session->set_flashdata('edit_pegawai_error', 'Data pegawai telah berubah. Muat ulang dan periksa kembali sebelum menyimpan.');
					redirect('admin/pegawai/edit_data_pegawai_all/' . $jenis);
					return;
				}
				$data[$field] = $change['baru'];
			}
			$this->db->where('id_pegawai', $id)->where('jns_pegawai', $jenis)->update('mst_pegawai', $data);
		}
		if ($this->db->trans_status() === false || !$this->db->trans_commit()) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('edit_pegawai_error', 'Gagal menyimpan data pegawai. Tidak ada perubahan yang disimpan.');
		} else {
			$this->session->set_flashdata('edit_pegawai_success', count($updates) . ' data pegawai berhasil diperbarui.');
		}
		redirect('admin/pegawai/edit_data_pegawai_all/' . $jenis);
	}


	public function ajax_search_pegawai($jns_pegawai = 'non_pns')
	{
		$filters = array(
			'status'       => $this->input->get('status', TRUE),
			'id_jabatan'   => $this->input->get('id_jabatan', TRUE),
			'id_puskesmas' => $this->input->get('id_puskesmas', TRUE),
			'q'            => $this->input->get('q', TRUE)
		);

		$pegawai = $this->Pegawai_model->getListPegawai($jns_pegawai, 2024, $filters);

		// Format tanggal helper jika diperlukan
		foreach ($pegawai as $key => $peg) {
			$pegawai[$key]->tgl_masuk_formatted = format_semi($peg->tgl_masuk);
		}

		echo json_encode(['data' => $pegawai]);
	}


	function detail_pegawai($id_pegawai)
	{
		$data_pegawai   = $this->Pegawai_model->getDetailPegawai($id_pegawai);
		$nip = $data_pegawai[0]->nip;
		$data['data_gaji'] = $this->Pegawai_model->getDataGajiPegawai($id_pegawai);

		$data['list_jabatan'] 	   = $this->Master_model->getlistJabatan();
		$data['list_pendidikan']   = $this->Master_model->getlistPendidikan();
		$data['list_poli'] 		   = $this->Master_model->getlistPoli();
		$data['list_puskesmas']    = $this->Master_model->getlistPuskesmas();
		$data['list_Status']       = $this->Master_model->getlistStatus();
		$data['list_validator']    = $this->Pegawai_model->getValidator();
		//$data['cutiPegawai']       = $this->Cuti_model->getHistoryCutiPegawai($id_pegawai);
		$data['pegawai'] 		   = $data_pegawai;


		$this->db->select('id');
		$cekDataDetailPegawai = $this->db->get_where('detail_pegawai', ['nip', $nip]);
		if (empty($cekDataDetailPegawai)) {
			$data_detail = array(
				'id_pegawai'      => $id_pegawai, // <-- JANGAN LUPA DITAMBAHKAN
				'nip'             => $nip,
				'npwp'            => 0,
				'no_rekening'      => 0,
				'no_ktp'          => 0,
				'tempat_lahir'    => '-',
				'tgl_lahir'       => date('Y-m-d'), // Format tanggal MySQL (YYYY-MM-DD)
				'alamat_ktp'      => '-',
				'alamat_domisili' => '-',
				'no_tlp'          => 0,
				'email'           => '-',
				'photo'           => 'avatar.png'
			);

			// 3. Lakukan Insert
			$this->db->insert('detail_pegawai', $data_detail);
		}


		$data['data_detail_pegawai'] = $this->Pegawai_model->getDataDetailPegawai($nip);
		$this->load->view('admin/pegawai/detail_pegawai', $data);
	}



	function edit_pegawai($id_pegawai)
	{
		$data_pegawai   = $this->Pegawai_model->getDetailPegawai($id_pegawai);
		$nip = $data_pegawai[0]->nip;
		$data['data_gaji'] = $this->Pegawai_model->getDataGajiPegawai($id_pegawai);

		$data['list_jabatan'] 	   = $this->Master_model->getlistJabatan();
		$data['list_pendidikan']   = $this->Master_model->getlistPendidikan();
		$data['list_poli'] 		   = $this->Master_model->getlistPoli();
		$data['list_puskesmas']    = $this->Master_model->getlistPuskesmas();
		$data['list_Status']       = $this->Master_model->getlistStatus();
		$data['list_validator']    = $this->Pegawai_model->getValidator();
		//$data['cutiPegawai']       = $this->Cuti_model->getHistoryCutiPegawai($id_pegawai);
		$data['pegawai'] 		   = $data_pegawai;
		$data['data_detail_pegawai'] = $this->Pegawai_model->getDataDetailPegawai($nip);

		$this->load->view('admin/pegawai/edit_pegawai', $data);
	}


	function detail_pegawai_pjlp($id)
	{
		$data['list_puskesmas']    = $this->Master_model->getlistPuskesmas();
		$data['pegawai'] 		   = $this->Pegawai_model->getDataEditPegawaiPJLPByID($id);
		$this->load->view('admin/pegawai/detail_pegawai_pjlp', $data);
	}



	function update_data_pegawai_pjlp($id)
	{
		$data = array(
			'nama' => $this->input->post('nama'),
			'id_pjlp' => $this->input->post('id_pjlp'),
			'id_mesin' =>  $this->input->post('id_mesin'),
			'jabatan' =>  $this->input->post('jabatan'),
			'lokasi_kerja' => $this->input->post('puskesmas'),
			'no_tlp' => $this->input->post('no_tlp'),
			'tgl_lahir' => format_db($this->input->post('tgl_lahir')),
			'gaji_pokok' => $this->input->post('gaji_pokok'),
			'no_kk' => $this->input->post('no_kk'),
			'nik' => $this->input->post('nik'),
			'tmpat_lahir' => $this->input->post('tmpat_lahir'),
			'alamat' => $this->input->post('alamat'),
			'no_rekening' => $this->input->post('no_rekening'),
			'npwp' => $this->input->post('npwp'),

		);

		$this->db->where('id', $id);
		$this->db->update('tbl_pegawai_pjlp', $data);

		redirect('admin/pegawai/detail_pegawai_pjlp/' . $id);
	}


	function add_pegawai($jns_pegawai = '')
	{
		$data['list_jabatan'] = $this->Master_model->getlistJabatan();
		$data['list_pendidikan'] = $this->Master_model->getlistPendidikan();
		$data['list_poli'] = $this->Master_model->getlistPoli();
		$data['list_puskesmas'] = $this->Master_model->getlistPuskesmas();
		$data['list_Status'] = $this->Master_model->getlistStatus();
		$data['list_validator'] = $this->Pegawai_model->getValidator();
		//	$data['list_validator_pjlp'] = $this->Pegawai_model->getPJ_PJLP();

		if ($jns_pegawai == 'pjlp') {
			$this->load->view('admin/pegawai/insert_pegawai_pjlp', $data);
		} else {
			$this->load->view('admin/pegawai/insert_pegawai', $data);
		}
	}


	function insert_pegawai($jns_pegawai = 'non_pns')
	{
		if ($jns_pegawai == 'pjlp') {
			$this->Pegawai_model->insertNewPegawaiPJLP();
		} else {
			$this->Pegawai_model->insertNewPegawai();
		}

		$pesan =  createMessageInfo('Data  pegawai  berhasil disimpan');
		$this->session->set_flashdata('message', $pesan);
		redirect('admin/pegawai/data_pegawai/' . $jns_pegawai);
	}

	function update_data_pegawai($id_pegawai, $nip)
	{

		$update = $this->Pegawai_model->updateDataPegawai($id_pegawai);
		$this->Pegawai_model->updateDataDetailPegawai($nip);

		$nip_inputan = $this->input->post('nip');
		if ($nip_inputan !== $nip && $nip_inputan !== '-' && !empty($nip_inputan)) {
			// Cek apakah NIP baru sudah dipakai pegawai lain
			$cek_nip = $this->db->get_where('mst_pegawai', ['nip' => $nip_inputan])->num_rows();

			if ($cek_nip > 0) {
				// Return error JSON jika NIP sudah terdaftar
				echo json_encode([
					'status'  => 'error',
					'message' => 'NIP ' . $nip_inputan . ' sudah digunakan oleh pegawai lain!'
				]);
				return;
			}

			// Jika unik, jalankan update NIP berdasarkan id_pegawai
			$this->Pegawai_model->update_nip_pegawai($id_pegawai, $nip_inputan);
		}


		// Respon JSON untuk AJAX
		if ($update) {
			$response = array(
				'status'  => 'success',
				'message' => 'Data pegawai berhasil diperbarui.'
			);
		} else {
			$response = array(
				'status'  => 'error',
				'message' => 'Gagal memperbarui data pegawai ke database.'
			);
		}

		// Output dalam bentuk JSON
		echo json_encode($response);
		return;
	}

	function delete_pegawai($id_pegawai)
	{

		// $this->db->where('id_pegawai', $id_pegawai);
		// $this->db->delete('mst_pegawai');
		//
		// query delete diubah jadi query update, untuk menghindari datapegawai yg suatu saat bisa digunakan lagi (Soft delete)
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->update('mst_pegawai', ['is_deleted ' => 1]);

		$pesan =  createMessageInfo('Data  pegawai  berhasil dihapus');
		$this->session->set_flashdata('message', $pesan);
		redirect('admin/pegawai/data_pegawai/non_pns');
	}

	function delete_pegawai_pjlp($id)
	{

		$this->db->where('id', $id);
		$this->db->delete('tbl_pegawai_pjlp');

		$pesan =  createMessageInfo('Data  pegawai  berhasil dihapus');
		$this->session->set_flashdata('message', $pesan);
		redirect('admin/pegawai/data_pegawai/pjlp');
	}




	public function cuti_pegawai($jns_pegawai = 'non_pns')
	{
		$data['pegawai'] = $this->Pegawai_model->getListPegawai('non_pns', 2024);
		$this->load->view('admin/pegawai/cuti_pegawai', $data);
	}

	function detail_cuti($id_cuti = 0)
	{
		$data['cuti'] = $this->Cuti_model->get_detail_pengajuan($id_cuti);

		$this->load->view('admin/pegawai/detail_cuti', $data);
	}

	function cancel_cuti($id_cuti = 0)
	{
		$cuti = $this->db->get_where('ts_pengajuan_cuti', ['id' => $id_cuti])->row();

		if ($cuti) {
			if ($cuti->status_akhir != 'dibatalkan') {
				$lama_cuti = $cuti->lama_cuti;
				$hak_tahun = $cuti->tahun_hak_cuti;
				$jns_hak_cuti = $cuti->jenis_hak_cuti;
				$id_pegawai = $cuti->id_pegawai;
				$status_sebelum = $cuti->status_akhir;

				$this->db->trans_start();

				// 1. Update status pengajuan cuti
				$this->db->where('id', $id_cuti)
					->update('ts_pengajuan_cuti', [
						'status_akhir' => 'dibatalkan',
						'updated_at' => date('Y-m-d H:i:s')
					]);

				// 2. Update status approval
				$this->db->where('id_pengajuan_cuti', $id_cuti)
					->update('ts_pengajuan_cuti_approval', [
						'status' => 'cancelled'
					]);

				// 3. Kembalikan kuota cuti jika ada
				if ($jns_hak_cuti != 'lainnya') {
					$table_hak = ($jns_hak_cuti == 'tahunan') ? 'ts_hak_cuti_pegawai' : 'ts_hak_cuti_bersama';
					$rowHak = $this->db->where('id_pegawai', $id_pegawai)
						->where('tahun', $hak_tahun)
						->get($table_hak)
						->row();

					if ($rowHak) {
						$saldo_sebelum = $rowHak->hak_total - ($rowHak->hak_terpakai + $rowHak->hak_reserved);

						if ($status_sebelum == 'disetujui') {
							$this->db->set('hak_terpakai', 'GREATEST(0, hak_terpakai - ' . (int)$lama_cuti . ')', false);
						} else {
							$this->db->set('hak_reserved', 'GREATEST(0, hak_reserved - ' . (int)$lama_cuti . ')', false);
						}
						$this->db->where('id_pegawai', $id_pegawai)
							->where('tahun', $hak_tahun)
							->update($table_hak);

						$saldo_sesudah = $saldo_sebelum + $lama_cuti;

						$this->db->insert('ts_log_mutasi_cuti', [
							'id_pegawai' => $id_pegawai,
							'tahun' => $hak_tahun,
							'id_pengajuan_cuti' => $id_cuti,
							'tipe' => 'release',
							'jumlah' => $lama_cuti,
							'saldo_sebelum' => $saldo_sebelum,
							'saldo_sesudah' => $saldo_sesudah,
							'keterangan' => 'Pengajuan dibatalkan oleh admin',
							'created_by' => $this->session->userdata('id_pegawai')
						]);
					}
				}

				$this->db->trans_complete();
				$this->session->set_flashdata('message', 'Pengajuan cuti berhasil dibatalkan.');
			} else {
				$this->session->set_flashdata('message', 'Pengajuan cuti sudah dibatalkan sebelumnya.');
			}
		} else {
			$detail_cuti = $this->Cuti_model->getDetailCuti($id_cuti);
			if (!empty($detail_cuti)) {
				$this->db->where('id', $id_cuti);
				$this->db->set('status', 'CANCEL');
				$this->db->update('ts_cuti');
				$this->session->set_flashdata('message', 'Cuti telah dibatalkan');
			}
		}

		redirect('admin/pegawai/detail_cuti/' . $id_cuti);
	}
	function update_data_gaji($id_pegawai)
	{

		#print_array($this->input->post());

		$this->Pegawai_model->updateDataGaji($id_pegawai);

		$pesan =  createMessageInfo('Data gaji  berhasil diupdate');
		$this->session->set_flashdata('message', $pesan);
		redirect('admin/pegawai/detail_pegawai/' . $id_pegawai);
	}

	function change_status_kerja()
	{

		//print_array($this->input->post());
		$id_pegawai = $this->input->post('id_pegawai');
		$status = $this->input->post('status');
		$this->db->where('id_pegawai', $id_pegawai);
		$this->db->set('status_kerja', $status);
		$this->db->update('mst_pegawai');

		
		$response = array(
				'status'  => 'success',
				'message' => 'Status pegawai berhasil diperbarui.'
			);

			echo json_encode($response);
		return;


		// $this->session->set_flashdata('message', $pesan);
		// redirect('admin/pegawai/detail_pegawai/' . $id_pegawai);
	}

	public function reset_password()
	{
		$id_pegawai = $this->input->post('id_pegawai');
		$pass = $this->input->post('password');

		if (empty($id_pegawai) || $pass === NULL || $pass === '') {
			$this->session->set_flashdata('message', createMessageInfo('ID pegawai dan password wajib diisi.'));
			redirect('admin/pegawai/detail_pegawai/' . $id_pegawai);
			return;
		}

		$updated = $this->db->update('mst_pegawai', ['password' => $pass], ['id_pegawai' => $id_pegawai]);
		$pesan = createMessageInfo($updated ? 'Password berhasil direset' : 'Gagal mereset password.');
		$this->session->set_flashdata('message', $pesan);
		redirect('admin/pegawai/detail_pegawai/' . $id_pegawai);
	}


	function insert_sisa_cuti($id_pegawai)
	{

		$hak_total = $this->input->post('hak_total');
		$used  = $this->input->post('used');
		$process = $this->input->post('process');
		$jns_hak  = $this->input->post('jns_hak');
		$tahun  = $this->input->post('tahun');

		$status = false;
		$pesan = 'Terjadi kesalahan saat memperbarui kuota cuti.';

		if ($jns_hak == 'tahunan') {
			$qry = $this->db->get_where('ts_hak_cuti_pegawai', ['id_pegawai' => $id_pegawai, 'tahun' => $tahun]);
			$cekExist = $qry->row();

			print_array($cekExist);
			if ($cekExist) {
				//update
				$update = $this->Admin_cuti_model->updateHakCuti('ts_hak_cuti_pegawai', $cekExist->id, $hak_total, $used, $process);
			} else {
				//insert
				$update = $this->Admin_cuti_model->insertHakCuti('ts_hak_cuti_pegawai', $id_pegawai, $tahun, $hak_total, $used, $process);
			}
			// Asumsi method model mengembalikan boolean (true/false) atau jumlah affected rows
			if ($update) {
				$status = true;
				$pesan = 'Sisa cuti berhasil diperbarui.';
			}
		} else {
			$qry = $this->db->get_where('ts_hak_cuti_bersama', ['id_pegawai' => $id_pegawai, 'tahun' => $tahun]);
			$cekExist = $qry->row();
			if ($cekExist) {
				//update
				$update = $this->Admin_cuti_model->updateHakCuti('ts_hak_cuti_bersama', $cekExist->id, $hak_total, $used, $process);
			} else {
				//insert
				$update = $this->Admin_cuti_model->insertHakCuti('ts_hak_cuti_bersama', $id_pegawai, $tahun, $hak_total, $used, $process);
			}
			if ($update) {
				$status = true;
				$pesan = 'Sisa cuti berhasil diperbarui.';
			}
		}

		// Return JSON ke AJAX
		header('Content-Type: application/json');
		echo json_encode([
			'status' => $status,
			'message' => $pesan
		]);
		exit();
	}


	function import_pajak()
	{
		$data = array(); // Buat variabel $data sebagai array

		$date_now  = date('Ymd_Hi');
		$file_name = $date_now;
		$path = 'pajak';

		$upload = $this->Master_model->upload_file($file_name, $path);

		if ($upload['result'] == "success") { // Jika proses upload sukses
			// Load plugin PHPExcel nya
			include APPPATH . 'third_party/PHPExcel/PHPExcel.php';

			$excelreader = new PHPExcel_Reader_Excel2007();
			$loadexcel = $excelreader->load('uploads/' . $path . '/' . $file_name . '.xlsx'); // Load file yang tadi diupload ke folder excel
			$sheet = $loadexcel->getActiveSheet()->toArray(null, true, true, true);

			// Buat sebuah variabel array untuk menampung array data yg akan kita insert ke database
			$data   = array();
			$numrow = 1;
			$num    = 0;
			foreach ($sheet as $row) {

				if ($numrow > 0) {
					$nama      = $row['A'];
					$pajak      = $row['B'];
					$bpjs_tk      = $row['C'];
					$pph21 = str_replace(",", "", $pajak);
					$tk = str_replace(",", "", $bpjs_tk);
					$id_pegawai = $this->Pegawai_model->getIDpegawaiByName($nama);
					$updatePajak = array(

						'id_pegawai' => $id_pegawai,
						'pph21' => $pph21,
						'bpjs_tk' => $tk,
					);


					//print_array( $updatePajak);
					if ($id_pegawai  > 0) {
						$this->db->where('id_pegawai', $id_pegawai);
						$this->db->update('gaji_pegawai', $updatePajak);
					}


					$numrow++; // Tambah 1 setiap kali looping



				}

				$numrow++; // Tambah 1 setiap kali looping
			}

			echo 'berhasil';
		} else { // Jika proses upload gagal

			echo  $upload['error'];
			#$this->session->set_userdata('error_msg', $upload['error']); // Ambil pesan error uploadnya untuk dikirim ke file form dan ditampilkan
			#redirect('admin/swab/error_import');
		}

		exit;
	}
	function importPegawaiPJLP()
	{



		$data = array(); // Buat variabel $data sebagai array

		$date_now  = date('Ymd_Hi');
		$file_name = $date_now;
		$path = 'pajak';

		$ta = 2024;
		$upload = $this->Master_model->upload_file($file_name, $path);

		if ($upload['result'] == "success") { // Jika proses upload sukses
			// Load plugin PHPExcel nya
			include APPPATH . 'third_party/PHPExcel/PHPExcel.php';

			$excelreader = new PHPExcel_Reader_Excel2007();
			$loadexcel = $excelreader->load('uploads/' . $path . '/' . $file_name . '.xlsx'); // Load file yang tadi diupload ke folder excel
			$sheet = $loadexcel->getActiveSheet()->toArray(null, true, true, true);

			// Buat sebuah variabel array untuk menampung array data yg akan kita insert ke database
			$data = array();
			$numrow = 1;
			$num = 0;

			foreach ($sheet as $row) {

				if ($numrow > 1) {

					$nama      = $row['B'];
					$jabatan      = $row['D'];
					$ID_PJLP      = $row['C'];
					$lokasi_kerja      = $row['E'];

					$data[] = array(
						'id_pjlp' => $ID_PJLP,
						'nama' => $nama,
						'jabatan' => $jabatan,
						'lokasi_kerja' => $lokasi_kerja
					);
				}

				$numrow++; // Tambah 1 setiap kali looping
			}


			#print_array($data);

			$this->db->insert_batch('tbl_pegawai_pjlp', $data);

			echo '<h3>Data BPJS TK berhasil diupdate</h3>';
		} else { // Jika proses upload gagal

			echo  $upload['error'];
			#$this->session->set_userdata('error_msg', $upload['error']); // Ambil pesan error uploadnya untuk dikirim ke file form dan ditampilkan
			#redirect('admin/swab/error_import');
		}

		exit;
	}
}
