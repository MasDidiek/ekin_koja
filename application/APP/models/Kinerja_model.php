<?php ob_start();
defined('BASEPATH') or exit('No direct script access allowed');
class Kinerja_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
        //$this->db = $this->load->database('ekin', true);
    }

    public function getVolumePerhari($id_pegawai, $tgl)
     {
        // $sql = "SELECT tgl, volume, b.waktu, status FROM ts_kinerja a 
        //     LEFT JOIN mst_kegiatan b ON a.id_kegiatan = b.id 
        // WHERE id_pegawai = $id_pegawai AND year(tgl) ='$tahun' AND month(tgl) = '$bulan' ";

        $sql ="SELECT tgl, volume, b.waktu, status FROM ts_kinerja a 
        LEFT JOIN mst_kegiatan b ON a.id_kegiatan = b.id WHERE id_pegawai = $id_pegawai AND tgl = '$tgl' ";
      
        $qry = $this->db->query($sql);
        $dataAktifitas = $qry->result();



        $status_validasi = 1;
        $num = 0;
        for ($i = 0; $i < count($dataAktifitas); $i++) {
                $tgl = $dataAktifitas[$i]->tgl;

                $waktu = $dataAktifitas[$i]->waktu;
                $volume = $dataAktifitas[$i]->volume;
                $status = $dataAktifitas[$i]->status;

                $total_input = $waktu * $volume;
                $num = $num + $total_input;

                if ($status == 0) {
                    $status_validasi = 0;
                } 
        }

        return array($num, $status_validasi);


    }


    public function getTotalInputPerhari($id_pegawai, $tgl)
    {
        $sql = "SELECT tgl, volume, b.waktu, (volume*waktu) as total_volume, status FROM ts_kinerja a 
        LEFT JOIN mst_kegiatan b ON a.id_kegiatan = b.id 
        WHERE id_pegawai = $id_pegawai AND tgl = '$tgl' ";

        $qry = $this->db->query($sql);
        $row = $qry->result();

        return $row;
    }

    function getDataKinerja($id_pegawai, $bulan, $tahun)
    {

        $sql = "SELECT b.waktu, a.volume, a.status FROM `ts_kinerja` a
			  LEFT JOIN mst_kegiatan b ON a.id_kegiatan  = b.id
			  WHERE id_pegawai = $id_pegawai AND year(tgl) ='$tahun' AND month(tgl) = '$bulan'";

        $qry = $this->db->query($sql);
        $row = $qry->result();

        $input = 0;
        $disetujui = 0;
        $ditolak = 0;


        for ($a = 0; $a < count($row); $a++) {

            $waktu = $row[$a]->waktu;
            $volume = $row[$a]->volume;
            $status = $row[$a]->status;


            $total_input = $waktu * $volume;
            $input = $input + $total_input;


            if ($status == 1) {
                $total_valid = $waktu * $volume;
                $disetujui = $disetujui + $total_valid;
            }

            if ($status == 2) {
                $total_reject = $waktu * $volume;
                $ditolak = $ditolak + $total_reject;
            }
        }



        $array_return = array(
            'input' => $input,
            'disetujui' => $disetujui,
            'ditolak' => $ditolak

        );

        return $array_return;

        // return $totalKinerja;
    }

    function updateCapaianPegawai($id_pegawai, $id_pegawai2, $id_pegawai_ekin)
    {

        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');

        $id = $this->input->post('id');
        $pecah = explode("/", $id);



        $periode = $tahun . '-' . $bulan;
        $periode = date('Y-m', strtotime($periode));

        #ambil data rekap absensi dari database e-absensi
        $dataRekap = $this->Absensi_model->getDataRekap($id_pegawai2, $periode); //
       # echo $nip.'<br>';
       # print_array($dataRekap);




       #echo $id_pegawai2;
        $cuti                  = $dataRekap[0]->cuti;
        $izin                  = $dataRekap[0]->izin;
        $sakit                 = $dataRekap[0]->sakit;
        $telat                  = $dataRekap[0]->telat;
        $alpa                  = $dataRekap[0]->alpha;
        $pdp                    = $dataRekap[0]->isoman;
        $pc                    = $dataRekap[0]->pulang_awal;

        $status_kerja = $this->Pegawai_model->getStatusKerjaPegawai($id_pegawai);
        //print_array($dataPegawai);
        //exit;

        $getTotalJamKerja    = $this->master_model->getTotalJamKerja($bulan, $tahun);
        $getNilaiAktifitas   = $this->master_model->getNilaiAktifitas($id_pegawai_ekin, $bulan, $tahun);
        $perilaku                    = $this->master_model->getPoinPerilaku($id_pegawai_ekin, $bulan, $tahun);



        $totalMenitIzin      = $izin * 300;
        $totalMenitSakit     = $sakit * 300;
        $totalMenitCuti      = $cuti * 300;
        $totalMenitAlpa      = $alpa * 600;

        $totalMenitPDP        = $pdp * 300;

        $menit_pengurang         = $totalMenitIzin + $totalMenitSakit + $telat + $totalMenitAlpa + $pc;
        $menit_penambah          = $totalMenitPDP + $totalMenitCuti;

        $kehadiran             = $getTotalJamKerja - $menit_pengurang;
        $nilaiAktifitas        = $getNilaiAktifitas + $menit_penambah;
        $min                     = min($nilaiAktifitas, $kehadiran);
        $capaian               = round(($min / $getTotalJamKerja) * 100, 2);
        $bobot_aktifitas       = round(($capaian * 70) / 100, 2);    //bobot aktifitas
        $serapan                     = SERAPAN;

        $totalPersen           = $bobot_aktifitas + $perilaku + $serapan;

        if ($cuti > 18) {
            $totalPersen  = 50; //cuti melahirkan
        }

        $this->db->where('id_pegawai', $id_pegawai);
        $this->db->where('bulan', $bulan);
        $this->db->where('tahun', $tahun);
        $this->db->delete('ts_rekap_tkd');


        if ($status_kerja == 3) {
            //cuti melahirkan
            $totalPersen = 50;
        }

        $data_insert  = array(
            'id_pegawai' => $id_pegawai,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'nilai_aktifitas' => $getNilaiAktifitas,
            'bobot_aktifitas' => $bobot_aktifitas,
            'perilaku' => $perilaku,
            'serapan' => $serapan,
            'total' => $totalPersen,
            'cuti' => $cuti,
            'pdp' => $pdp,
            'izin' => $izin,
            'sakit' => $sakit,
            'telat' => $telat,
            'p_awal' => $pc,
            'alpa' => $alpa,
            'total_menit' => $menit_pengurang,
            'masa_kerja' => 0,
        );

        //print_array($data_insert);

        $this->db->insert('ts_rekap_tkd', $data_insert);

        return true;
    }
}
