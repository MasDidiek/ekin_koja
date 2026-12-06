<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Renkin extends CI_Controller
{
	public function __construct()
	{

		parent::__construct();
	
		$this->Auth_model->cekAuthLogin();
		$this->load->model('Renkin_model', 'rm');
		$this->load->model('Master_model');
		$this->load->model('Kinerja_model');
		$this->load->model('Pegawai_model');

	}

	function index()
	{

		
		//$data['renkin'] = $this->Pegawai_model->detailPegawaiPJLP($id_pjlp);
		$this->load->view('admin/renkin/index');
		
       
    }

    function indikator_renkin(){
		$data['list_jabatan'] = $this->Master_model->getlistJabatan();
		$data['list_indikator'] = $this->rm->getListIndikator($this->input->get('id_jabatan'));
        $this->load->view('admin/renkin/indikator_renkin', $data);
    }
    
    public function import_excel() {
        $date_now = date("Ymd_Hi");
        $file_name = $date_now.'indikator';
        //$periode = $this->input->post("periode");
        $path = "lain_lain";

        $upload = $this->Master_model->upload_file($file_name, $path);

       // print_array($upload);
     
        
        if ($upload["result"] == "success") {
            // Jika proses upload sukses
            // Load plugin PHPExcel nya
            include APPPATH . "third_party/PHPExcel/PHPExcel.php";
            $excelreader = new PHPExcel_Reader_Excel2007();
            $loadexcel = $excelreader->load( "uploads/" . $path . "/" . $file_name . ".xlsx" ); // Load file yang tadi diupload ke folder excel
            $sheetData = $loadexcel
                ->getActiveSheet()
                ->toArray(null, true, true, true);


            // Buat sebuah variabel array untuk menampung array data yg akan kita insert ke database
            $data = [];
            $numrow = 1;
            $nip = 0;


            // 1. Ambil seluruh master jabatan untuk keperluan pencarian (mapping nama => id)
            $insert_batch = [];

                // 1. Ambil seluruh master jabatan
                $list_jabatan = $this->Master_model->getlistJabatan();

                $map_jabatan = [];

                foreach ($list_jabatan as $j) {

                    // Untuk pencarian saja
                    $map_jabatan[strtolower(trim($j->nama))] = $j->id;
                }


                // 2. Looping data Excel
                for ($i = 2; $i <= count($sheetData); $i++) {

                    $nama_indikator = trim($sheetData[$i]['A'] ?? '');
                    $satuan          = trim($sheetData[$i]['B'] ?? '');
                    $target          = (int) trim($sheetData[$i]['C'] ?? 0);
                    $nama_jabatan    = trim($sheetData[$i]['D'] ?? '');

                    $auto_fill_target = !empty($sheetData[$i]['E'])
                        ? strtoupper(trim($sheetData[$i]['E']))
                        : 'T';


                    if (empty($nama_indikator)) {
                        continue;
                    }


                    // 3. Cari jabatan
                    $key_jabatan = strtolower($nama_jabatan);

                    if (array_key_exists($key_jabatan, $map_jabatan)) {

                        // Jabatan sudah ada
                        $id_profesi = $map_jabatan[$key_jabatan];

                    } else {

                        // Jabatan belum ada → buat baru
                        $data_jabatan = [
                            'nama' => $nama_jabatan
                        ];

                        $this->db->insert('mst_jabatan', $data_jabatan);

                        $id_profesi = $this->db->insert_id();

                        // Simpan ke mapping
                        // supaya kalau nama jabatan yang sama muncul
                        // di baris berikutnya tidak insert ulang
                        $map_jabatan[$key_jabatan] = $id_profesi;
                    }


                    // 4. Siapkan data indikator
                    $insert_batch[] = [
                        'indikator'        => $nama_indikator,
                        'satuan'           => $satuan,
                        'target_tahunan'   => $target,
                        'profesi'          => $id_profesi,
                        'jns_indikator' => $auto_fill_target
                    ];
                }


                // 5. Simpan seluruh indikator
                if (!empty($insert_batch)) {

                    $this->rm->insert_batch_indikator($insert_batch);

                    $this->session->set_flashdata(
                        'success',
                        count($insert_batch) . ' data indikator berhasil diimport.'
                    );

                } else {

                    $this->session->set_flashdata(
                        'error',
                        'Gagal import! Tidak ada data indikator yang valid.'
                    );
                }

                redirect('admin/renkin/indikator_renkin');


        }

    }


	function pertanyaan_berakhlak() {
		$this->db->select('*')->from('tbl_berakhlak');
		$data['pertanyaan'] = $this->db->get()->result();

		
		$this->load->view('admin/renkin/pertanyaan_berakhlak', $data);
	}

	function update_pertanyaan_berakhlak() {
		$ekspektasi = $this->input->post('ekspektasi');


		if (!empty($ekspektasi) && is_array($ekspektasi)) {
			foreach ($ekspektasi as $id => $value) {
				$this->db->where('id', $id);
				$this->db->update('tbl_berakhlak', ['ekspektasi_pimpinan' => $value]);
			}
		}

		$this->session->set_flashdata('success', 'Ekspektasi pimpinan berhasil diperbarui.');
		redirect('admin/renkin/pertanyaan_berakhlak');
	}

    function renkin_pegawai() {

			$tahun = $this->input->get('tahun');
			$id_validator = $this->input->get('id_validator');
			$tahun = is_string($tahun) && preg_match('/^[1-9][0-9]{3}$/', $tahun) ? $tahun : date('Y');
			$id_validator = is_string($id_validator) && ctype_digit($id_validator) && (int) $id_validator > 0 ? $id_validator : 29519;
			$validator = $this->Pegawai_model->getValidator();
			$validator_ids = array();
			foreach ($validator as $pj) {
				$validator_ids[] = (string) $pj->id_pegawai;
			}
			if (!in_array((string) $id_validator, $validator_ids, true)) {
				$id_validator = 29519;
			}

			$data['tahun'] = $tahun;
			$data['id_validator'] = $id_validator;
			$data['validator'] = $validator;
		$data['renkin_pegawai'] = $this->Kinerja_model->getListRenkinPegawai($id_validator, $tahun);
		$this->load->view('admin/renkin/renkin_pegawai', $data);
    }


	function penilaian_perilaku_tahunan() {
		$id_pegawai = $this->input->get('id_pegawai');
		$tahun = $this->input->get('tahun');
		$tw = $this->tw_penilaian_renkin($this->input->get('tw'));
		$jns_penilaian = $tw === 0 ? 'tahunan' : 'triwulan';
		$pegawai = $this->pegawai_penilaian_tahunan($id_pegawai, $tahun);
		$id_validator = $pegawai[0]->id_validator;
		$indikator = $this->Kinerja_model->getDataBerakhlak();

		if (!$this->Kinerja_model->inisiasi_penilaian_sikap_renkin($id_pegawai, $tahun, $id_validator, $indikator, $tw)) {
			log_message('error', 'Gagal menginisiasi penilaian sikap pegawai ' . $id_pegawai . ' tahun ' . $tahun . ' TW ' . $tw);
			show_error('Gagal menginisiasi penilaian perilaku.', 500);
		}

		$data['pegawai'] = $pegawai;
		$data['tahun_renkin'] = $tahun;
		$data['periode'] = $tahun;
		$data['id_pegawai'] = $id_pegawai;
		$data['id_validator'] = $id_validator;
		$data['indikator'] = $indikator;
		$data['tw'] = $tw;
		$data['jns_penilaian'] = $jns_penilaian;
		$data['rekap_penilaian_sikap'] = $this->Kinerja_model->get_nilai_akhir_sikap_pegawai($id_pegawai, $tahun, $jns_penilaian, $tw);

		$this->load->view('penilaian_kinerja/penilaian_perilaku_tahunan', $data);
	}

	function simpan_penilaian_perilaku_tahunan() {
		if ($this->input->method(TRUE) !== 'POST') {
			show_404();
		}

		$id_pegawai = $this->input->post('id_pegawai', TRUE);
		$tahun = $this->input->post('tahun', TRUE);
		$tw_input = $this->input->post('tw', TRUE);
		if ($tw_input === null || $tw_input === '') {
			show_error('Periode penilaian perilaku wajib dipilih.', 400);
		}
		$tw = $this->tw_penilaian_renkin($tw_input);
		$jns_penilaian = $tw === 0 ? 'tahunan' : 'triwulan';
		$pegawai = $this->pegawai_penilaian_tahunan($id_pegawai, $tahun);
		$id_validator = $pegawai[0]->id_validator;
		$indikator = $this->Kinerja_model->getDataBerakhlak();
		$ekspektasi = $this->input->post('ekspektasi', TRUE);
		$catatan = $this->input->post('catatan');
		$redirect = 'admin/renkin/penilaian_perilaku_tahunan?id_pegawai=' . $id_pegawai
			. '&tahun=' . $tahun . '&id_validator=' . $id_validator . '&tw=' . $tw;

		$valid = !empty($indikator) && is_array($ekspektasi) && count($ekspektasi) === count($indikator)
			&& is_array($catatan) && count($catatan) === count($indikator);
		foreach ($indikator as $item) {
			if (!isset($ekspektasi[$item->id]) || !in_array($ekspektasi[$item->id], array('diatas', 'sesuai', 'dibawah'), true)
				|| !isset($catatan[$item->id]) || !is_string($catatan[$item->id])) {
				$valid = false;
				break;
			}
		}
		if (!$valid) {
			$this->session->set_flashdata('error', 'Penilaian perilaku belum lengkap atau tidak valid.');
			$this->session->set_flashdata('penilaian_tahunan_input', array(
				'ekspektasi' => is_array($ekspektasi) ? $ekspektasi : array(),
				'catatan' => is_array($catatan) ? $catatan : array(),
			));
			redirect($redirect);
			return;
		}

		if (!$this->db->trans_start()) {
			log_message('error', 'Gagal memulai transaksi penilaian perilaku Renkin.');
			show_error('Gagal menyimpan penilaian perilaku.', 500);
		}
		if (!$this->db->query('SELECT id_pegawai FROM mst_pegawai WHERE id_pegawai = ? FOR UPDATE', array($id_pegawai))) {
			$this->db->trans_complete();
			log_message('error', 'Gagal mengunci data pegawai untuk penilaian perilaku Renkin.');
			show_error('Gagal menyimpan penilaian perilaku.', 500);
		}
		foreach ($indikator as $item) {
			$exists = $this->db->where('id_pegawai', $id_pegawai)
				->where('periode', $tahun)
				->where('jns_penilaian', $jns_penilaian)
				->where('tw', $tw)
				->where('id_berakhlak', $item->id)
				->count_all_results('ts_penilaian_sikap');
			if ($exists !== 1) {
				$this->db->trans_rollback();
				log_message('error', 'Data penilaian sikap Renkin tidak ditemukan atau duplikat.');
				show_error('Data penilaian perilaku tidak lengkap atau duplikat.', 500);
			}
			$this->db->where('id_pegawai', $id_pegawai)
				->where('periode', $tahun)
				->where('jns_penilaian', $jns_penilaian)
				->where('tw', $tw)
				->where('id_berakhlak', $item->id)
				->update('ts_penilaian_sikap', array(
					'ekspektasi_sesuai' => $ekspektasi[$item->id],
					'catatan_pimpinan' => $catatan[$item->id],
					'id_penilai' => $id_validator,
					'status' => 1,
				));
		}
		if (!$this->db->trans_complete()) {
			log_message('error', 'Gagal menyimpan penilaian sikap pegawai ' . $id_pegawai . ' tahun ' . $tahun . ' TW ' . $tw);
			show_error('Gagal menyimpan penilaian perilaku.', 500);
		}

		$this->session->set_flashdata('success', 'Penilaian perilaku ' . ($tw === 0 ? 'tahunan' : 'TW' . $tw) . ' berhasil disimpan.');
		redirect($redirect);
	}

	private function tw_penilaian_renkin($tw) {
		if ($tw === null || $tw === '') {
			return 0;
		}
		if (!is_string($tw) || !in_array($tw, array('0', '1', '2', '3', '4'), true)) {
			show_404();
		}
		return (int) $tw;
	}

	private function pegawai_penilaian_tahunan($id_pegawai, $tahun) {
		if (!is_string($id_pegawai) || !ctype_digit($id_pegawai) || (int) $id_pegawai <= 0
			|| !is_string($tahun) || !preg_match('/^[1-9][0-9]{3}$/', $tahun)) {
			show_404();
		}
		$pegawai = $this->Pegawai_model->getDetailPegawai($id_pegawai);
		if (empty($pegawai)) {
			show_404();
		}
		if (empty($pegawai[0]->id_validator)) {
			log_message('error', 'Penilaian perilaku tahunan gagal: pegawai tidak memiliki validator.');
			show_error('Pegawai belum memiliki atasan penilai.', 400);
		}
		if (!in_array((string) $this->session->userdata('usergroup'), array('0', '1', '2'), true)
			&& (string) $pegawai[0]->id_validator !== (string) $this->session->userdata('id_pegawai')) {
			show_error('Anda tidak berhak mengakses data pegawai ini.', 403);
		}
		return $pegawai;
	}

	function detail_renkin_pegawai() {
		$id_pegawai = (int) $this->input->get('id_pegawai');
		$tahun = (int) $this->input->get('tahun');
		$id_validator = (int) $this->input->get('id_validator');
		if ($id_pegawai <= 0 || $tahun < 1000 || $tahun > 9999 || $id_validator <= 0) {
			show_404();
		}

		$data['detail_pegawai'] = $this->Pegawai_model->getDetailPegawai($id_pegawai);
		if (empty($data['detail_pegawai'])) {
			show_404();
		}
		$data['id_pegawai'] = $id_pegawai;
		$data['tahun_renkin'] = $tahun;
		$data['id_validator'] = $id_validator;
		$data['list_renkin'] = $this->rm->getDataRenkinPegawai($id_pegawai, $tahun);
		$data['can_access_perilaku'] = !empty($data['detail_pegawai'][0]->id_validator)
			&& (in_array((string) $this->session->userdata('usergroup'), array('0', '1', '2'), true)
				|| (string) $data['detail_pegawai'][0]->id_validator === (string) $this->session->userdata('id_pegawai'));
		if ($data['can_access_perilaku']) {
			$data['tw_perilaku'] = $this->tw_penilaian_renkin($this->input->get('tw_perilaku'));
			$data['perilaku_renkin'] = $this->rm->getPerilakuRenkin($id_pegawai, $tahun, $data['tw_perilaku']);
			$periode = $this->input->get('periode');
			if ($periode === null || $periode === '') {
				$periode = 'TAHUNAN';
			}
			if (!in_array($periode, array('TW1', 'TW2', 'TW3', 'TW4', 'TAHUNAN'), true)) {
				show_404();
			}
			$data['periode_rating'] = $periode;
			$data['rekap_predikat'] = $this->rm->getRekapPredikat($id_pegawai, $tahun, $periode);
		}
		$data['lampiran_renkin'] = $this->rm->getLampiranRenkin($id_pegawai, $tahun);
		$data['detail_bulanan'] = array();
		foreach ($data['list_renkin'] as $renkin) {
			$data['detail_bulanan'][$renkin->id] = $this->rm->getRenkinDetail($renkin->id);
		}
		$this->load->view('admin/renkin/detail_renkin_pegawai', $data);
	}

	function simpan_rating_kinerja() {
		if ($this->input->method(TRUE) !== 'POST') {
			show_404();
		}
		$id_pegawai = $this->input->post('id_pegawai', TRUE);
		$tahun = $this->input->post('tahun', TRUE);
		$pegawai = $this->pegawai_penilaian_tahunan($id_pegawai, $tahun);
		$periode = $this->input->post('periode', TRUE);
		if (!in_array($periode, array('TW1', 'TW2', 'TW3', 'TW4', 'TAHUNAN'), true)) {
			show_404();
		}
		$tw_perilaku = $this->tw_penilaian_renkin($this->input->post('tw_perilaku', TRUE));
		$redirect = 'admin/renkin/detail_renkin_pegawai?id_pegawai=' . (int) $id_pegawai
			. '&tahun=' . (int) $tahun . '&id_validator=' . (int) $pegawai[0]->id_validator
			. '&periode=' . $periode . '&tw_perilaku=' . $tw_perilaku . '#rating';
		$data = array(
			'rating_hasil_kerja' => $this->input->post('rating_hasil_kerja', TRUE),
			'rating_perilaku_kerja' => $this->input->post('rating_perilaku_kerja', TRUE),
			'predikat_kinerja' => $this->input->post('predikat_kinerja', TRUE),
			'catatan_mentoring' => $this->input->post('catatan_mentoring'),
		);
		$ratings = array('', 'diatas', 'sesuai', 'dibawah');
		if (!in_array($data['rating_hasil_kerja'], $ratings, true)
			|| !in_array($data['rating_perilaku_kerja'], $ratings, true)
			|| !in_array($data['predikat_kinerja'], array('', 'SB', 'B', 'BP', 'K', 'KS'), true)
			|| !is_string($data['catatan_mentoring'])
			|| strlen($data['catatan_mentoring']) > 65535) {
			$this->session->set_flashdata('rating_error', 'Nilai rating tidak valid atau catatan melebihi 65535 byte.');
			$this->session->set_flashdata('rating_input', $data);
			redirect($redirect);
			return;
		}
		foreach (array('rating_hasil_kerja', 'rating_perilaku_kerja', 'predikat_kinerja') as $field) {
			if ($data[$field] === '') {
				$data[$field] = null;
			}
		}
		if (!$this->rm->simpanRekapPredikat($id_pegawai, $tahun, $periode, $pegawai[0]->id_validator, $data)) {
			log_message('error', 'Gagal menyimpan rekap predikat pegawai ' . $id_pegawai . ' tahun ' . $tahun . ' periode ' . $periode);
			$this->session->set_flashdata('rating_error', 'Gagal menyimpan rating kinerja. Silakan coba kembali.');
			$this->session->set_flashdata('rating_input', $data);
		} else {
			$this->session->set_flashdata('rating_success', 'Rating kinerja ' . ($periode === 'TAHUNAN' ? 'tahunan' : $periode) . ' berhasil disimpan.');
		}
		redirect($redirect);
	}

	function validasi_kinerja_utama() {
		if ($this->input->method(TRUE) !== 'POST') {
			show_404();
		}
		$id_pegawai = $this->input->post('id_pegawai', TRUE);
		$tahun = $this->input->post('tahun', TRUE);
		$pegawai = $this->pegawai_penilaian_tahunan($id_pegawai, $tahun);
		$id_validator = (int) $pegawai[0]->id_validator;
		$id_renkin = $this->input->post('id_renkin', TRUE);
		$jenis = $this->input->post('jenis', TRUE);
		$redirect = 'admin/renkin/detail_renkin_pegawai?id_pegawai=' . (int) $id_pegawai
			. '&tahun=' . (int) $tahun . '&id_validator=' . $id_validator . '#kinerja-utama';
		$success = false;
		$pesan = 'Validasi gagal. Periksa kembali data dan status Renkin.';

		if (is_string($id_renkin) && ctype_digit($id_renkin) && (int) $id_renkin > 0) {
			if ($jenis === 'target') {
				$tindakan = $this->input->post('tindakan', TRUE);
				$catatan = $this->input->post('catatan', TRUE);
				if (in_array($tindakan, array('setuju', 'revisi'), true)
					&& is_string($catatan) && ($tindakan !== 'revisi' || trim($catatan) !== '')) {
					$status = $tindakan === 'setuju' ? Renkin_model::STATUS_DISETUJUI : Renkin_model::STATUS_REVISI;
					$success = $this->rm->validasiTargetDiajukan($id_renkin, $id_pegawai, $tahun, $status, $tindakan === 'revisi' ? trim($catatan) : '');
					$pesan = $success ? 'Validasi target Renkin berhasil disimpan.' : $pesan;
				} elseif ($tindakan === 'revisi') {
					$pesan = 'Alasan revisi wajib diisi.';
				}
			} elseif ($jenis === 'bulanan') {
				$bulan = $this->input->post('bulan', TRUE);
				$validasi = $this->input->post('validasi', TRUE);
				$periode = strtotime('first day of previous month');
				if ((int) $tahun === (int) date('Y', $periode)
					&& is_string($bulan) && ctype_digit($bulan) && (int) $bulan === (int) date('n', $periode)
					&& is_string($validasi) && is_numeric(trim($validasi))
					&& is_finite((float) $validasi) && (float) $validasi >= 0) {
					$success = $this->rm->validasiBulananDisetujui($id_renkin, $id_pegawai, $tahun, $bulan, (float) $validasi);
					$pesan = $success ? 'Validasi bulanan berhasil disimpan.' : $pesan;
				}
			}
		}
		$this->session->set_flashdata($success ? 'renkin_success' : 'renkin_error', $pesan);
		redirect($redirect);
	}

	function detail_renkin() {
		$id_pegawai = (int) $this->input->get('id_pegawai');
		$tahun = (int) $this->input->get('tahun');
		$id_validator = (int) $this->input->get('id_validator');
		if ($id_pegawai <= 0 || $tahun < 1000 || $tahun > 9999) {
			show_404();
		}

		$data['detail_pegawai'] = $this->Pegawai_model->getDetailPegawai($id_pegawai);
		if (empty($data['detail_pegawai'])) {
			show_404();
		}
		$data['tahun_renkin'] = $tahun;
		$data['tahun_awal'] = min(date('Y') - 5, $tahun);
		$data['tahun_akhir'] = max(date('Y') + 1, $tahun);
		$data['list_renkin'] = $this->rm->getDataRenkinPegawai($id_pegawai, $tahun);
		$data['id_pegawai'] = $id_pegawai;
		$data['id_validator'] = $id_validator;
		$data['admin_renkin'] = true;
		
		$this->load->view('penilaian_kinerja/validasi_renkin', $data);
	}

	function print_renkin() {
		//show_error('Format cetak renkin belum tersedia.', 501, 'Cetak Renkin');

		$id_pegawai = (int) $this->input->get('id_pegawai');
		$tahun = (int) $this->input->get('tahun');
		$jns = $this->input->get('jns');

		$periode_input = $this->input->get('periode');
		if ($periode_input !== null && !is_string($periode_input)) {
			show_404();
		}
		$periode = strtoupper(trim($periode_input ?? 'TAHUNAN'));
		if (!in_array($periode, array('TW1', 'TW2', 'TW3', 'TW4', 'TAHUNAN'), true)) {
			show_404();
		}

			// Pemetaan periode ke rentang bulan & label dokumen
			$map_periode = [
				'TW1' => [
					'bulan'   => [1, 2, 3],
					'judul'   => 'TRIWULAN I',
					'rentang' => "1 Januari S.D. 31 Maret $tahun",
				],
				'TW2' => [
					'bulan'   => [4, 5, 6],
					'judul'   => 'TRIWULAN II',
					'rentang' => "1 April S.D. 30 Juni $tahun",
				],
				'TW3' => [
					'bulan'   => [7, 8, 9],
					'judul'   => 'TRIWULAN III',
					'rentang' => "1 Juli S.D. 30 September $tahun",
				],
				'TW4' => [
					'bulan'   => [10, 11, 12],
					'judul'   => 'TRIWULAN IV',
					'rentang' => "1 Oktober S.D. 31 Desember $tahun",
				],
				'TAHUNAN' => [
					'bulan'   => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12],
					'judul'   => 'TAHUNAN',
					'rentang' => "1 Januari S.D. 31 Desember $tahun",
				],
			];


		
		$detail_pegawai = $this->Pegawai_model->getDetailPegawai($id_pegawai);
		if (empty($detail_pegawai)) {
			show_404();
		}



		// 1. Ambil rekap jumlah pegawai dari database (sesuaikan $id_puskesmas dengan data pegawai)
		$rekap_predikat = $this->rm->getPolaDistribusi($tahun, $periode);
		$total_pegawai  = array_sum($rekap_predikat);

		// 2. Hitung koordinat untuk Garis Biru (DATA KINERJA RIIL)
		$x_posisi     = ['KS' => 150, 'K' => 300, 'BP' => 450, 'B' => 600, 'SB' => 750];
		$points_biru  = [];
		$titik_biru   = [];

		foreach ($x_posisi as $kode => $x) {
			$jumlah = $rekap_predikat[$kode];
			$persen = $total_pegawai > 0 ? ($jumlah / $total_pegawai) * 100 : 0;
			
			// Rumus konversi persentase ke posisi Y SVG
			$y = round(165 - ($persen * 1.5), 1);

			$points_biru[] = "{$x},{$y}";
			$titik_biru[]  = [
				'x'      => $x,
				'y'      => $y,
				'persen' => round($persen, 1),
				'jumlah' => $jumlah
			];
		}

		$data['svg_polyline_biru']  = implode(' ', $points_biru);
		$data['svg_titik_biru']     = $titik_biru;
		$data['total_distribusi'] = $total_pegawai;



		//print_array($detail_pegawai);
		$data['detail_pegawai'] = $detail_pegawai;
		$id_validator = $detail_pegawai[0]->id_validator;
		
		$data['tahun_renkin'] = $tahun;
		$data['tahun_awal'] = min(date('Y') - 5, $tahun);
		$data['tahun_akhir'] = max(date('Y') + 1, $tahun);
		$data['list_renkin'] = $this->rm->getDataRenkinPegawai($id_pegawai, $tahun, $periode);

		if ($jns === 'evaluasi') {
			$data['rekap_evaluasi'] = $this->rm->getRekapPredikat($id_pegawai, $tahun, $periode);
			if (!empty($data['rekap_evaluasi']->id_pejabat_penilai)) {
				$id_validator = $data['rekap_evaluasi']->id_pejabat_penilai;
			}
			$data['detail_evaluasi'] = array();
			foreach ($data['list_renkin'] as $renkin) {
				$data['detail_evaluasi'][$renkin->id] = array();
				foreach ($this->rm->getRenkinDetail($renkin->id) as $detail) {
					if (in_array((int) $detail->bulan, $map_periode[$periode]['bulan'], true)) {
						$data['detail_evaluasi'][$renkin->id][] = $detail;
					}
				}
			}
			$tw = $periode === 'TAHUNAN' ? 0 : (int) substr($periode, 2);
			$nilai_perilaku = array();
			foreach ($this->rm->getPerilakuRenkin($id_pegawai, $tahun, $tw, true) as $nilai) {
				if (isset($nilai_perilaku[$nilai->id])) {
					log_message('error', 'Penilaian perilaku duplikat untuk pegawai ' . $id_pegawai . ', tahun ' . $tahun . ', TW ' . $tw);
					show_error('Penilaian perilaku periode ini duplikat.', 500);
				}
				$nilai_perilaku[$nilai->id] = $nilai;
			}
			$data['perilaku_tahunan'] = $this->Kinerja_model->getDataBerakhlak();
			$data['perilaku_belum_lengkap'] = empty($data['perilaku_tahunan']);
			foreach ($data['perilaku_tahunan'] as $indikator) {
				if (isset($nilai_perilaku[$indikator->id])) {
					$indikator->umpan_balik = $nilai_perilaku[$indikator->id]->umpan_balik;
				} else {
					$indikator->umpan_balik = 'Belum dinilai';
					$data['perilaku_belum_lengkap'] = true;
				}
			}
		} else {
			$data['perilaku_tahunan'] = $this->rm->getPerilakuKerjaPegawai($id_pegawai, $tahun, $periode);
		}
		$getKapus = $this->db->get_where('mst_pegawai', array('usergroup' => 1))->row();
		$data['lampiran_renkin'] = $this->rm->getLampiranRenkin($id_pegawai, $tahun);
		$data['validator'] = !empty($id_validator) ? $this->Pegawai_model->getDetailPegawai($id_validator) : array();
		$data['kapus'] = $getKapus;

		if ($jns === 'evaluasi') {
			$id_atasan_penilai = $data['validator'][0]->id_validator ?? null;
			$data['atasan_penilai'] = !empty($id_atasan_penilai) && (string) $id_atasan_penilai !== (string) $id_validator
				? $this->Pegawai_model->getDetailPegawai($id_atasan_penilai) : array();
		}
		$data['id_pegawai'] = $id_pegawai;
		$data['id_validator'] = $id_validator;
		$data['map_periode'] = $map_periode;
		$data['periode'] = $periode;
		$data['admin_renkin'] = true;

		if ($jns === 'evaluasi') {
			$this->load->view('admin/renkin/print_renkin_evaluasi', $data);
		} else {
			$this->load->view('admin/renkin/print_renkin', $data);
		}
	}


	function simpan_indikator_kinerja(){
		$this->load->library('form_validation');
		$this->form_validation->set_rules('indikator', 'Indikator Kinerja', 'required|trim');
		$this->form_validation->set_rules('satuan', 'Satuan', 'required|trim');
		$this->form_validation->set_rules('target_tahunan', 'Target Tahunan', 'required|integer|greater_than[0]');
		$this->form_validation->set_rules('profesi', 'Jabatan/Profesi', 'required|integer');
		
		$this->form_validation->set_rules('jns_indikator', 'Jenis Indikator', 'required|in_list[absolut,akumulatif]');

		if (!$this->form_validation->run()) {
			$this->session->set_flashdata('message', '<div class="alert alert-danger">' . validation_errors() . '</div>');
			redirect('admin/renkin/indikator_renkin');
		}

		$data = array(
			'indikator' => $this->input->post('indikator', TRUE),
			'satuan' => $this->input->post('satuan', TRUE),
			'target_tahunan' => $this->input->post('target_tahunan'),
			'profesi' => $this->input->post('profesi'),
			'jns_indikator' => $this->input->post('jns_indikator')
		);
		$id = $this->input->post('id');

		if (!empty($id)) {
			if (!$this->rm->get_indikator_by_id($id)) {
				$this->session->set_flashdata('message', '<div class="alert alert-danger">Data indikator tidak ditemukan.</div>');
				redirect('admin/renkin/indikator_renkin');
			}

			$this->rm->update_indikator($id, $data);
			$message = 'Data indikator berhasil diperbarui.';
		} else {
			$data['publish'] = 1;
			$this->rm->insert_indikator($data);
			$message = 'Data indikator berhasil ditambahkan.';
		}

		$this->session->set_flashdata('message', '<div class="alert alert-success">' . $message . '</div>');
		redirect('admin/renkin/indikator_renkin');
	}

	function update_publish_indikator($id){
		if ($this->input->method(TRUE) !== 'POST') {
			show_404();
		}

		$publish = $this->input->post('publish');
		if (!in_array((string) $publish, array('0', '1'), TRUE) || !$this->rm->get_indikator_by_id($id)) {
			$this->session->set_flashdata('message', '<div class="alert alert-danger">Status indikator tidak valid.</div>');
			redirect('admin/renkin/indikator_renkin');
		}

		$this->rm->update_indikator($id, array('publish' => (int) $publish));
		$message = $publish == '1' ? 'Indikator berhasil dipublikasikan.' : 'Indikator berhasil di-unpublish.';
		$this->session->set_flashdata('message', '<div class="alert alert-success">' . $message . '</div>');
		redirect('admin/renkin/indikator_renkin');
	}

}
