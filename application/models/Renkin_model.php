<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Renkin_model extends CI_Model{


 // Definisikan konstanta agar kode mudah dibaca
    const STATUS_DRAFT    = 0;
    const STATUS_DIAJUKAN  = 1;
    const STATUS_DISETUJUI = 2;
    const STATUS_DITOLAK   = 3;
    const STATUS_REVISI    = 4;


     public function get_status_list() {
        return [
            self::STATUS_DRAFT    => ['label' => 'Draft', 'class' => 'bg-secondary'],
            self::STATUS_DIAJUKAN  => ['label' => 'Diajukan', 'class' => 'bg-warning text-white'],
            self::STATUS_DISETUJUI => ['label' => 'Disetujui', 'class' => 'bg-success'],
            self::STATUS_DITOLAK   => ['label' => 'Ditolak', 'class' => 'bg-danger'],
            self::STATUS_REVISI    => ['label' => 'Revisi', 'class' => 'bg-warning text-dark']
        ];
    }

    function getListIndikator($id_jabatan = null){
        //$qry = $this->db->get('mst_indikator_kinerja');

        $this->db->select('ik.*, j.nama AS jabatan');
		$this->db->from('mst_indikator_kinerja ik');
		$this->db->join('mst_jabatan j', 'ik.profesi = j.id', 'left');
        if (!empty($id_jabatan)) {
            $this->db->where('ik.profesi', $id_jabatan);
        }
		$this->db->order_by('ik.id', 'DESC');
		$qry = $this->db->get();
		$row = $qry->result();
        return $row;

    }

    // Menambah data indikator kinerja baru
    public function insert_indikator($data) {
        return $this->db->insert('mst_indikator_kinerja', $data);
    }

    // Ambil list indikator + filter profesi jika dipilih
    public function get_all_indikator($profesi = NULL) {
        $this->db->select('a.*, b.nama as jabatan');
        $this->db->from('mst_indikator_kinerja a');
        $this->db->join('mst_jabatan b', 'b.id = a.profesi', 'left');

        if (!empty($profesi)) {
            $this->db->where('a.profesi', $profesi);
        }

        $this->db->order_by('a.id', 'DESC');
        return $this->db->get()->result();
    }

    // Ambil 1 data indikator berdasarkan ID
    public function get_indikator_by_id($id) {
        return $this->db->get_where('mst_indikator_kinerja', ['id' => $id])->row();
    }

    // Update
    public function update_indikator($id, $data) {
        return $this->db->where('id', $id)->update('mst_indikator_kinerja', $data);
    }

    // Delete
    public function delete_indikator($id) {
        return $this->db->where('id', $id)->delete('mst_indikator_kinerja');
    }

    // Import Batch
    public function insert_batch_indikator($data) {
        return $this->db->insert_batch('mst_indikator_kinerja', $data);
    }

    function getIndikatorByProfesi($profesi){
        return $this->db->get_where('mst_indikator_kinerja', ['profesi' => $profesi, 'publish'=> 1])->result();
    }

    function getIndikatorAktif(){
        $this->db->select('ik.*, j.nama AS jabatan');
        $this->db->from('mst_indikator_kinerja ik');
        $this->db->join('mst_jabatan j', 'ik.profesi = j.id', 'left');
        $this->db->where('ik.publish', 1);
        $this->db->order_by('ik.indikator', 'ASC');
        return $this->db->get()->result();
    }

    function tambahIndikatorRenkin($id_pegawai, $tahun, $id_indikator, $target_tahunan){
        $indikator = $this->db->get_where('mst_indikator_kinerja', ['id' => $id_indikator, 'publish' => 1])->row();
        if (!$indikator) {
            return ['success' => false, 'message' => 'Indikator tidak ditemukan atau tidak aktif.'];
        }

        if (!$this->db->trans_begin()) {
            return ['success' => false, 'message' => 'Transaksi tambah indikator gagal dimulai.'];
        }
        $pegawai = $this->db->query('SELECT id_pegawai FROM mst_pegawai WHERE id_pegawai = ? FOR UPDATE', [$id_pegawai]);
        $renkin = $this->db->query('SELECT id_indikator, status FROM ts_renkin WHERE id_pegawai = ? AND tahun = ? FOR UPDATE', [$id_pegawai, $tahun]);
        if (!$pegawai || !$pegawai->num_rows() || !$renkin) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => 'Data pegawai atau status Renkin gagal diperiksa.'];
        }
        foreach ($renkin->result() as $row) {
            if ((int) $row->status !== self::STATUS_DRAFT) {
                $this->db->trans_rollback();
                return ['success' => false, 'message' => 'Indikator tidak dapat ditambahkan karena Renkin sudah diajukan.'];
            }
            if ((int) $row->id_indikator === (int) $id_indikator) {
                $this->db->trans_rollback();
                return ['success' => false, 'message' => 'Indikator sudah ada pada Renkin tahun tersebut.'];
            }
        }

        $id_renkin = $this->insertRenkin($id_pegawai, $tahun, $id_indikator, $target_tahunan);
        if (!$id_renkin || !$this->insertRenkinDetail($id_renkin, $id_indikator) || $this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => 'Indikator gagal ditambahkan. Silakan coba kembali.'];
        }
        if (!$this->db->trans_commit()) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => 'Indikator gagal disimpan. Silakan coba kembali.'];
        }
        return ['success' => true, 'message' => 'Indikator berhasil ditambahkan.'];
    }

    function getlistRenkinPegawai($id_pegawai, $tahun){
        $qry = $this->db->get_where('ts_renkin', ['id_pegawai'=> $id_pegawai, 'tahun'=> $tahun]);
        $row = $qry->result();
        return $row;

    }

    // function getDataRenkinPegawai($id_pegawai, $tahun = null){

    //     $this->db->where('id_pegawai', $id_pegawai);
    //     if ($tahun !== null) {
    //         $this->db->where('tahun', $tahun);
    //     }
    //     $this->db->order_by('id', 'ASC');
    //     return $this->db->get('ts_renkin')->result();
    // }


    public function getPerilakuKerjaPegawai($id_pegawai, $tahun, $periode = 'TAHUNAN')
    {
        $periode = strtoupper(trim((string) $periode));
        $id_pegawai = (int) $id_pegawai;
        $tahun = (int) $tahun;

        // Jika cetak TAHUNAN, ambil dari jns_penilaian = 'tahunan'
        if ($periode === 'TAHUNAN') {
            $this->db->select("
                b.id,
                b.sub_kategori,
                b.panduan_perilaku,
                b.ekspektasi_pimpinan,
                COALESCE(s.ekspektasi_sesuai, 'sesuai') AS status_ekspektasi,
                COALESCE(NULLIF(TRIM(s.catatan_pimpinan), ''), '-') AS umpan_balik
            ", false);
            $this->db->from('tbl_berakhlak b');
            $this->db->join(
                'ts_penilaian_sikap s',
                "b.id = s.id_berakhlak 
                AND s.id_pegawai = {$id_pegawai} 
                AND s.tahun = {$tahun} 
                AND s.jns_penilaian = 'tahunan' 
                AND s.status = 1",
                'left',
                false
            );
            $this->db->order_by('b.id', 'ASC');
            return $this->db->get()->result();
        }

        // Jika cetak TRIWULAN (TW1 - TW4), agregasi dari jns_penilaian = 'bulanan'
        $map_bulan_tw = [
            'TW1' => ["{$tahun}-01", "{$tahun}-02", "{$tahun}-03"],
            'TW2' => ["{$tahun}-04", "{$tahun}-05", "{$tahun}-06"],
            'TW3' => ["{$tahun}-07", "{$tahun}-08", "{$tahun}-09"],
            'TW4' => ["{$tahun}-10", "{$tahun}-11", "{$tahun}-12"],
        ];

        $list_periode = $map_bulan_tw[$periode] ?? $map_bulan_tw['TW1'];
        $in_periode   = "'" . implode("','", $list_periode) . "'";

        $this->db->select("
            b.id,
            b.sub_kategori,
            b.panduan_perilaku,
            b.ekspektasi_pimpinan,
            COALESCE(
                NULLIF(
                    GROUP_CONCAT(NULLIF(TRIM(s.catatan_pimpinan), '') ORDER BY s.periode ASC SEPARATOR ' | '),
                    ''
                ), 
                '-'
            ) AS umpan_balik,
            SUM(CASE WHEN s.ekspektasi_sesuai = 'diatas' THEN 1 ELSE 0 END) AS jml_diatas,
            SUM(CASE WHEN s.ekspektasi_sesuai = 'sesuai' THEN 1 ELSE 0 END) AS jml_sesuai,
            SUM(CASE WHEN s.ekspektasi_sesuai = 'dibawah' THEN 1 ELSE 0 END) AS jml_dibawah
        ", false);

        $this->db->from('tbl_berakhlak b');
        $this->db->join(
            'ts_penilaian_sikap s',
            "b.id = s.id_berakhlak 
            AND s.id_pegawai = {$id_pegawai} 
            AND s.jns_penilaian = 'bulanan' 
            AND s.periode IN ({$in_periode}) 
            AND s.status = 1",
            'left',
            false
        );

        $this->db->group_by('b.id');
        $this->db->order_by('b.id', 'ASC');
        return $this->db->get()->result();
    }



    public function getPolaDistribusi($tahun, $periode = 'TAHUNAN')
    {
        $this->db->select('predikat_kinerja, COUNT(*) AS total');
        $this->db->from('ts_rekap_predikat');
        $this->db->where('tahun', (int) $tahun);
        $this->db->where('periode', strtoupper(trim($periode)));
        $this->db->where('predikat_kinerja IS NOT NULL', null, false);
        $this->db->group_by('predikat_kinerja');

        $rows = $this->db->get()->result();

        // Siapkan template default 0 untuk semua kategori predikat (urut dari kiri ke kanan grafik)
        $rekap = [
            'KS' => 0, // Sangat Kurang
            'K'  => 0, // Kurang (Misconduct)
            'BP' => 0, // Butuh Perbaikan
            'B'  => 0, // Baik
            'SB' => 0, // Sangat Baik
        ];

        foreach ($rows as $r) {
            $kode = strtoupper(trim($r->predikat_kinerja));
            if (array_key_exists($kode, $rekap)) {
                $rekap[$kode] = (int) $r->total;
            }
        }

        return $rekap;
    }




    public function getDataRenkinPegawai($id_pegawai, $tahun = null, $periode = 'TAHUNAN')
    {
        $periode = strtoupper(trim((string) $periode));

        // Pemetaan bulan berdasarkan periode
        $map_bulan = [
            'TW1'     => [1, 2, 3],
            'TW2'     => [4, 5, 6],
            'TW3'     => [7, 8, 9],
            'TW4'     => [10, 11, 12],
            'TAHUNAN' => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12],
        ];

        $bulan_list = $map_bulan[$periode] ?? $map_bulan['TAHUNAN'];
        $in_bulan   = implode(',', array_map('intval', $bulan_list));

        $this->db->select("
            r.*,
            CASE 
                WHEN LOWER(r.satuan) IN ('%', 'persen') THEN ROUND(COALESCE(AVG(d.target), 0), 2)
                ELSE COALESCE(SUM(d.target), 0)
            END AS target_periode,
            CASE 
                WHEN LOWER(r.satuan) IN ('%', 'persen') THEN ROUND(COALESCE(AVG(d.realisasi), 0), 2)
                ELSE COALESCE(SUM(d.realisasi), 0)
            END AS realisasi_periode,
            CASE 
                WHEN LOWER(r.satuan) IN ('%', 'persen') THEN ROUND(COALESCE(AVG(CASE WHEN d.status = 1 THEN d.validasi ELSE 0 END), 0), 2)
                ELSE COALESCE(SUM(CASE WHEN d.status = 1 THEN d.validasi ELSE 0 END), 0)
            END AS validasi_periode,
            ROUND(
                (
                    SUM(CASE WHEN d.status = 1 THEN d.validasi ELSE 0 END) / 
                    NULLIF(SUM(d.target), 0)
                ) * 100, 
            2) AS persentase_capaian
        ", false);

        $this->db->from('ts_renkin r');
        $this->db->join(
            'ts_renkin_detail d',
            "r.id = d.id_renkin AND d.bulan IN ({$in_bulan})",
            'left',
            false
        );

        $this->db->where('r.id_pegawai', (int) $id_pegawai);

        if ($tahun !== null) {
            $this->db->where('r.tahun', $tahun);
        }

        // Opsional: aktifkan baris di bawah ini jika hanya renkin berstatus Disetujui (2) yang boleh dicetak
        // $this->db->where('r.status', 2);

        $this->db->group_by('r.id');
        $this->db->order_by('r.id', 'ASC');

        return $this->db->get()->result();
    }

    public function getPerilakuTahunan($id_pegawai, $tahun) {
        return $this->db->select('b.sub_kategori, b.panduan_perilaku, b.ekspektasi_pimpinan, s.ekspektasi_sesuai, s.catatan_pimpinan, s.status')
            ->from('ts_penilaian_sikap s')
            ->join('tbl_berakhlak b', 'b.id = s.id_berakhlak')
            ->where('s.id_pegawai', $id_pegawai)
            ->where('s.periode', (string) $tahun)
            ->where('s.jns_penilaian', 'tahunan')
            ->order_by('b.id', 'ASC')
            ->get()->result();
    }

    public function getPerilakuRenkin($id_pegawai, $tahun, $tw, $dinilai_saja = false) {
        $jns_penilaian = $tw === 0 ? 'tahunan' : 'triwulan';
        $this->db->select('b.id, b.sub_kategori, b.panduan_perilaku, b.ekspektasi_pimpinan, s.ekspektasi_sesuai, s.catatan_pimpinan, s.catatan_pimpinan AS umpan_balik, s.status')
            ->from('ts_penilaian_sikap s')
            ->join('tbl_berakhlak b', 'b.id = s.id_berakhlak')
            ->where('s.id_pegawai', $id_pegawai)
            ->where('s.periode', (string) $tahun)
            ->where('s.jns_penilaian', $jns_penilaian)
            ->where('s.tw', $tw);
        if ($dinilai_saja) {
            $this->db->where('s.status', 1)
                ->where_in('s.ekspektasi_sesuai', array('diatas', 'sesuai', 'dibawah'));
        }
        return $this->db->order_by('b.id', 'ASC')->get()->result();
    }

    public function getRekapPredikat($id_pegawai, $tahun, $periode) {
        $query = $this->db->get_where('ts_rekap_predikat', [
            'id_pegawai' => $id_pegawai,
            'tahun' => $tahun,
            'periode' => $periode,
        ]);
        if (!$query) {
            log_message('error', 'Gagal mengambil rekap predikat pegawai ' . $id_pegawai . ' tahun ' . $tahun . ' periode ' . $periode);
            show_error('Gagal mengambil rating kinerja pegawai.', 500);
        }
        return $query->row();
    }

    public function simpanRekapPredikat($id_pegawai, $tahun, $periode, $id_penilai, $data) {
        return $this->db->query(
            'INSERT INTO ts_rekap_predikat
                (id_pegawai, tahun, periode, rating_hasil_kerja, rating_perilaku_kerja, predikat_kinerja, catatan_mentoring, id_pejabat_penilai, tgl_penilaian)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE rating_hasil_kerja = VALUES(rating_hasil_kerja),
                rating_perilaku_kerja = VALUES(rating_perilaku_kerja), predikat_kinerja = VALUES(predikat_kinerja),
                catatan_mentoring = VALUES(catatan_mentoring), id_pejabat_penilai = VALUES(id_pejabat_penilai),
                tgl_penilaian = VALUES(tgl_penilaian)',
            [$id_pegawai, $tahun, $periode, $data['rating_hasil_kerja'], $data['rating_perilaku_kerja'],
                $data['predikat_kinerja'], $data['catatan_mentoring'], $id_penilai, date('Y-m-d')]
        );
    }

    public function getLampiranRenkin($id_pegawai, $tahun) {
        return $this->db->where('id_pegawai', $id_pegawai)
            ->where('tahun', $tahun)
            ->order_by('id', 'ASC')
            ->get('ts_renkin_lampiran')->result();
    }

    public function simpanLampiranRenkin($id_pegawai, $tahun, $lampiran) {
        if (!$this->db->trans_begin()) {
            return ['success' => false, 'message' => 'Transaksi lampiran gagal dimulai.'];
        }
        $query = $this->db->query(
            'SELECT status FROM ts_renkin WHERE id_pegawai = ? AND tahun = ? FOR UPDATE',
            [$id_pegawai, $tahun]
        );
        if (!$query) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => 'Status Renkin gagal diperiksa.'];
        }
        $renkin = $query->result();
        if (empty($renkin)) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => 'Buat Renkin terlebih dahulu sebelum mengisi lampiran.'];
        }
        foreach ($renkin as $row) {
            if ((int) $row->status !== self::STATUS_DRAFT) {
                $this->db->trans_rollback();
                return ['success' => false, 'message' => 'Lampiran hanya dapat diubah saat seluruh Renkin masih draft.'];
            }
        }
        $this->db->where('id_pegawai', $id_pegawai)->where('tahun', $tahun)->delete('ts_renkin_lampiran');
        foreach ($lampiran as $jenis => $items) {
            foreach ($items as $isi) {
                $this->db->insert('ts_renkin_lampiran', [
                    'id_pegawai' => $id_pegawai,
                    'tahun' => $tahun,
                    'jenis' => $jenis,
                    'isi' => $isi,
                ]);
            }
        }
        if (!$this->db->trans_status() || !$this->db->trans_commit()) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => 'Lampiran gagal disimpan.'];
        }
        return ['success' => true, 'message' => 'Lampiran berhasil disimpan.'];
    }

    public function ajukanRenkinDenganLampiran($id_pegawai, $tahun) {
        if (!$this->db->trans_begin()) {
            return ['success' => false, 'message' => 'Transaksi pengajuan gagal dimulai.'];
        }
        $query = $this->db->query(
            'SELECT status FROM ts_renkin WHERE id_pegawai = ? AND tahun = ? FOR UPDATE',
            [$id_pegawai, $tahun]
        );
        if (!$query) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => 'Status Renkin gagal diperiksa.'];
        }
        $renkin = $query->result();
        if (empty($renkin)) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => 'Renkin belum dibuat.'];
        }
        foreach ($renkin as $row) {
            if ((int) $row->status !== self::STATUS_DRAFT) {
                $this->db->trans_rollback();
                return ['success' => false, 'message' => 'Renkin hanya dapat diajukan saat seluruh indikator berstatus draft.'];
            }
        }
        $jenis_terisi = [];
        foreach ($this->getLampiranRenkin($id_pegawai, $tahun) as $row) {
            if (trim($row->isi) !== '') {
                $jenis_terisi[$row->jenis] = true;
            }
        }
        foreach (['dukungan', 'pertanggungjawaban', 'konsekuensi'] as $jenis) {
            if (!isset($jenis_terisi[$jenis])) {
                $this->db->trans_rollback();
                return ['success' => false, 'message' => 'Isi setiap jenis lampiran sebelum mengajukan Renkin.'];
            }
        }
        $this->db->where('id_pegawai', $id_pegawai)->where('tahun', $tahun)
            ->update('ts_renkin', ['status' => self::STATUS_DIAJUKAN]);
        if (!$this->db->trans_status() || !$this->db->trans_commit()) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => 'Renkin gagal diajukan.'];
        }
        return ['success' => true, 'message' => 'Target Renkin berhasil diajukan.'];
    }

    function createRenkinPegawai($id_pegawai, $tahun){
        $pegawai = $this->db->get_where('mst_pegawai', ['id_pegawai' => $id_pegawai])->row();
        if (empty($pegawai)) {
            return ['success' => false, 'message' => 'Data pegawai tidak ditemukan.'];
        }

        if (!empty($this->getlistRenkinPegawai($id_pegawai, $tahun))) {
            return ['success' => false, 'message' => 'Renkin untuk tahun tersebut sudah dibuat.'];
        }

        $indikator_list = $this->getIndikatorByProfesi($pegawai->id_jabatan);
        if (empty($indikator_list)) {
            return ['success' => false, 'message' => 'Tidak ada indikator aktif untuk jabatan Anda.'];
        }

        $this->db->trans_begin();
        foreach ($indikator_list as $indikator) {
            $id_renkin = $this->insertRenkin($id_pegawai, $tahun, $indikator->id);
            if (empty($id_renkin) || !$this->insertRenkinDetail($id_renkin, $indikator->id)) {
                $this->db->trans_rollback();
                return ['success' => false, 'message' => 'Renkin gagal dibuat. Silakan coba kembali.'];
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => 'Renkin gagal dibuat. Silakan coba kembali.'];
        }

        $this->db->trans_commit();
        return ['success' => true, 'message' => count($indikator_list) . ' indikator berhasil dibuat.'];
    }

    public function hapusIndikatorRenkin($id_renkin, $id_pegawai, $tahun) {
        if (!$this->db->trans_begin()) {
            return ['success' => false, 'message' => 'Transaksi penghapusan gagal dimulai.'];
        }

        $query = $this->db->query(
            'SELECT id, status FROM ts_renkin WHERE id = ? AND id_pegawai = ? AND tahun = ? FOR UPDATE',
            [$id_renkin, $id_pegawai, $tahun]
        );
        if (!$query) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => 'Indikator gagal diperiksa.'];
        }
        $renkin = $query->row();
        if (!$renkin) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => 'Indikator Renkin tidak ditemukan.'];
        }
        if (!in_array((int) $renkin->status, [self::STATUS_DRAFT, self::STATUS_REVISI], true)) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => 'Indikator tidak dapat dihapus karena target sudah dikunci.'];
        }

        $detail = $this->db->query(
            'SELECT realisasi, validasi, status FROM ts_renkin_detail WHERE id_renkin = ? FOR UPDATE',
            [$id_renkin]
        );
        if (!$detail) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => 'Detail Renkin gagal diperiksa.'];
        }
        foreach ($detail->result() as $row) {
            if ((float) $row->realisasi != 0 || (float) $row->validasi != 0 || (int) $row->status !== 0) {
                $this->db->trans_rollback();
                return ['success' => false, 'message' => 'Indikator tidak dapat dihapus karena sudah memiliki realisasi atau validasi.'];
            }
        }

        $detail_deleted = $this->db->where('id_renkin', $id_renkin)->delete('ts_renkin_detail');
        $renkin_deleted = $this->db->where('id', $id_renkin)
            ->where('id_pegawai', $id_pegawai)
            ->where('tahun', $tahun)
            ->where_in('status', [self::STATUS_DRAFT, self::STATUS_REVISI])
            ->delete('ts_renkin');
        if (!$detail_deleted || !$renkin_deleted || $this->db->affected_rows() !== 1 || !$this->db->trans_status()) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => 'Indikator gagal dihapus. Silakan coba kembali.'];
        }
        if (!$this->db->trans_commit()) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => 'Penghapusan indikator gagal disimpan.'];
        }
        return ['success' => true, 'message' => 'Indikator Renkin berhasil dihapus.'];
    }

    function getRenkinDetail($id_renkin){
        return $this->db->get_where('ts_renkin_detail', ['id_renkin' => $id_renkin])->result();
    }

    function getRenkinDetailByMonth($id_renkin, $bulan){
        return $this->db->get_where('ts_renkin_detail', [
            'id_renkin' => $id_renkin,
            'bulan' => $bulan
        ])->row();
    }

    function getRenkinBulanan($id_pegawai, $tahun, $bulan){
        return $this->db->select('r.*, d.target AS target_bulanan, d.realisasi, d.validasi, d.status AS status_bulanan')
            ->from('ts_renkin r')
            ->join('ts_renkin_detail d', 'd.id_renkin = r.id AND d.bulan = ' . (int) $bulan, 'left')
            ->where('r.id_pegawai', $id_pegawai)
            ->where('r.tahun', $tahun)
            ->where('d.target > ',0)
            ->order_by('r.id', 'ASC')
            ->get()->result();
    }

    function validasiTargetDiajukan($id_renkin, $id_pegawai, $tahun, $status, $catatan){
        $updated = $this->db->where('id', $id_renkin)
            ->where('id_pegawai', $id_pegawai)
            ->where('tahun', $tahun)
            ->where('status', self::STATUS_DIAJUKAN)
            ->update('ts_renkin', ['status' => $status, 'catatan' => $catatan]);
        return $updated && $this->db->affected_rows() === 1;
    }

    function validasiBulananDisetujui($id_renkin, $id_pegawai, $tahun, $bulan, $validasi){
        $updated = $this->db->query(
            'UPDATE ts_renkin_detail d JOIN ts_renkin r ON r.id = d.id_renkin
             SET d.validasi = ?, d.status = 1
             WHERE r.id = ? AND r.id_pegawai = ? AND r.tahun = ? AND r.status = ?
               AND d.bulan = ? AND d.status != 1',
            [$validasi, $id_renkin, $id_pegawai, $tahun, self::STATUS_DISETUJUI, $bulan]
        );
        return $updated && $this->db->affected_rows() === 1;
    }

    function updateValidasiRenkinDetail($id_renkin, $bulan, $validasi){
        $this->db->where('id_renkin', $id_renkin);
        $this->db->where('bulan', $bulan);
        $this->db->where('status !=', 1);
        $updated = $this->db->update('ts_renkin_detail', [
            'validasi' => $validasi,
            'status' => 1
        ]);

        return $updated && $this->db->affected_rows() > 0;
    }

    function getRenkinPegawaiById($id_renkin, $id_pegawai){
        return $this->db->get_where('ts_renkin', [
            'id' => $id_renkin,
            'id_pegawai' => $id_pegawai
        ])->row();
    }

    function updateTargetRenkin($id_renkin, $id_pegawai, $target_tahunan, $target_bulanan){
        if (count($target_bulanan) !== 12 || !$this->getRenkinPegawaiById($id_renkin, $id_pegawai)) {
            return false;
        }

        $detail = $this->getRenkinDetail($id_renkin);
        $bulan_tersedia = array();
        foreach ($detail as $row) {
            $bulan_tersedia[(int) $row->bulan] = true;
        }
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            if (!isset($bulan_tersedia[$bulan]) || !array_key_exists($bulan, $target_bulanan)) {
                return false;
            }
        }

        $renkin_header = $this->getRenkinPegawaiById($id_renkin, $id_pegawai);
        if($renkin_header->status==4){
            $new_status = 1; 
        }else{
             $new_status = 0; 
        }

        $this->db->trans_begin();
        $this->db->where('id', $id_renkin);
        $this->db->where('id_pegawai', $id_pegawai);
        $parent_updated = $this->db->update('ts_renkin', ['target_tahunan' => $target_tahunan, 'status'=> $new_status]);

        if (!$parent_updated) {
            $this->db->trans_rollback();
            return false;
        }

        foreach ($target_bulanan as $bulan => $target) {
            $this->db->where('id_renkin', $id_renkin);
            $this->db->where('bulan', $bulan);
            if (!$this->db->update('ts_renkin_detail', ['target' => $target])) {
                $this->db->trans_rollback();
                return false;
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return true;
    }

    function insertRenkin($id_pegawai, $tahun, $id_indikator, $target_tahunan = null){

        $indikator = $this->get_indikator_by_id($id_indikator);

        $data = [
            'id_pegawai' => $id_pegawai,
            'tahun' => $tahun,
            'id_indikator' => $id_indikator,
            'indikator' => $indikator->indikator,
            'satuan' => $indikator->satuan,
            'target_tahunan' => $target_tahunan !== null ? $target_tahunan : $indikator->target_tahunan,
            'jns_indikator' => $indikator->jns_indikator,
        ];
         if (!$this->db->insert('ts_renkin', $data)) {
             return false;
         }
         $id = $this->db->insert_id();
         return $id;
    }

    function updateOrInsertDetail($id_renkin, $bulan,  $target, $realisasi){
      
         $data = [
                'target'    => $target,
                'realisasi' => $realisasi,
            ];

        $this->db->where('id_renkin', $id_renkin);
        $this->db->where('bulan', $bulan);
        $this->db->update('ts_renkin_detail', $data);  
        return true;
    }



   function insertRenkinDetail($id_renkin, $id_indikator)
    {
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $data = [
                'id_renkin' => $id_renkin,
                'bulan'     => $bulan,
                'target'    => 0,
                'realisasi' => 0,
                'status'    => 0
            ];

            if (!$this->db->insert('ts_renkin_detail', $data)) {
                return false;
            }
        }

        return true;
    }

    function update_status($id, $status){
        $this->db->where('id', $id);
        $this->db->set('status', $status);
         $this->db->set('catatan', "");
        $update =$this->db->update('ts_renkin');
        return $update;

    }

       function update_revisi($id, $status, $alasan){
        $this->db->where('id', $id);
        $this->db->set('status', $status);
        $this->db->set('catatan', $alasan);
        
        $update =$this->db->update('ts_renkin');
        return $update;

    }

    
    

}