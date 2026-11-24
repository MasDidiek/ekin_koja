<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Capaian_kinerja  extends CI_Controller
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
        $this->load->model('Kinerja_model');
        $this->Ekin_model->cekSessionLogin();
        $this->load->helper('text');
    }

    function index()
    {
        $id_user   = $this->session->userdata('id_user');
        $usergroup = $this->session->userdata('usergroup');

        $id_validator  = $this->session->userdata('id_validator');
        $id_validator_session   = $this->session->userdata('id_validator_session');

        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');
       

        #print_array($this->session->userdata);

        if($usergroup==3){
            //KTU / PLT KTU
            $pj = $id_validator;
            if($id_validator_session <> ''){
                $pj = $id_validator_session;
            }
        }else{
            //Kasatpel, Kapus Kel
            $pj = $id_validator_session;
        }

        

        $data['menu']         = $this->master_model->getMenu($usergroup);
        $data['validator']    = $this->master_model->getListValidator();

        $data['title_page']    = 'Capaian Kinerja Pegawai';
  
       # $data['data_pegawai'] = $this->Pegawai_model->getDataPegawaiGaji();
        $data['data_pegawai'] = $this->Pegawai_model->getListPegawai($pj);
        $this->load->view('admin/capaian_kinerja/main', $data);
    }

    function change_date()
    {
        #print_array($this->input->post());
        $this->session->set_userdata($this->input->post());
       redirect('admin/capaian_kinerja/index');
    }


    public function update_data_capaian()
    {
        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');
        $id_validator = $this->session->userdata('id_validator');
        $id_validator_session = $this->session->userdata('id_validator_session');
        
       
       # print_array( $this->session->userdata);
       # $data_pegawai   = $this->Laporan_model->getLaporanCapaian($id_validator_session, $bulan, $tahun);
       $data_pegawai = $this->Pegawai_model->getDataPegawaiGajiByValidator($id_validator_session);





      # print_array($data_pegawai);
        for ($a = 0; $a < count($data_pegawai); $a++) {

            $nama = $data_pegawai[$a]->nama;

            $id_pegawai = $data_pegawai[$a]->id_pegawai;
            $id_pegawai_ekin = $data_pegawai[$a]->id_pegawai_ekin;
            $nip = trim($data_pegawai[$a]->NIP);
            $pin             = substr($nip, -4);

    
            $id_pegawai2   = $this->Absensi_model->getIDPegawayByNIP($nip);

            $this->Kinerja_model->updateCapaianPegawai($id_pegawai, $id_pegawai2, $id_pegawai_ekin);

            // print_array($detailPegawai);

            // #print_array( $detailPegawai );
            // if (!empty($detailPegawai)) {
            //     $id_pegawai2 = $detailPegawai[0]->id_pegawai; //id_pegawai dari database e-absensi
            // } else {
            //     $id_pegawai2 = 0;
            // }

         


            echo 'update berhasil';

            #$this->Kinerja_model->updateCapaianPegawai($id_pegawai, $id_pegawai2, $id_pegawai_ekin);
        }


        #redirect('admin/capaian_kinerja/index');
    }


    function updateSingleData($id_pegawai, $id_pegawai2, $nip, $from_page = '')
    {

        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');

        $id = $this->input->post('id');
        $pecah = explode("/", $id);


        $pin = substr($nip, -4);


        $periode = $tahun . '-' . $bulan;
        $periode = date('Y-m', strtotime($periode));

        #ambil data rekap absensi dari database e-absensi
        $dataRekap = $this->Absensi_model->getDataRekap($id_pegawai2, $periode); //

        if(empty($dataRekap)){


            echo '<h3>Error!  Data Absensi Belum diupdate</h3>
            <a href="http://10.15.39.96/e-absensi/absensi/update_absen/'.$pin.'">Update data absensi</a>';
            exit;

        }

        $cuti                  = $dataRekap[0]->cuti;
        $izin                  = $dataRekap[0]->izin;
        $sakit                 = $dataRekap[0]->sakit;
        $telat                  = $dataRekap[0]->telat;
        $alpa                  = $dataRekap[0]->alpha;
        $pdp                    = $dataRekap[0]->isoman;
        $pc                    = $dataRekap[0]->pulang_awal;

        $status_kerja = $this->Pegawai_model->getStatusKerjaPegawai($id_pegawai);
       
     

        $pegawai_ekin        = $this->Pegawai_model->getDataPegawaiByNip($nip);

        
        $id_pegawai_ekin     = $pegawai_ekin[0]->id_pegawai_ekin;
        $getTotalJamKerja    = $this->master_model->getTotalJamKerja($bulan, $tahun);

        $getNilaiAktifitas   = $this->master_model->getNilaiAktifitas($id_pegawai_ekin, $bulan, $tahun);
        $perilaku            = $this->master_model->getPoinPerilaku($id_pegawai_ekin, $bulan, $tahun);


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


        //cek data rekap TKD
        $this->db->select('id');
        $qry = $this->db->get_where('ts_rekap_tkd', array('id_pegawai' => $id_pegawai, 'bulan'=> $bulan, 'tahun'=> $tahun));
        $row = $qry->result();

        if(empty($row)){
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
            $this->db->insert('ts_rekap_tkd', $data_insert);
    
        }else{

            $update_data  = array(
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

            $id_rekap = $row[0]->id;
            $this->db->where('id', $id);
            $this->db->update('ts_rekap_tkd', $update_data);
        }

      
        if($from_page==''){
            redirect('admin/capaian_kinerja/index');
        }else{
            redirect('admin/listing_tkd/lihat_absensi/'.$nip);
        }
        
    }

    function lihat_absensi($id_pegawai, $nip){
        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');


        $data['detail_pegawai'] =  $this->Pegawai_model->getDetailDataPegawai($id_pegawai);
        #$data['data_pegawai'] = $this->Pegawai_model->getListPegawai($pj);
        $this->load->view('admin/capaian_kinerja/lihat_absensi', $data);


    }
}
