<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Laporan  extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Ekin_model');
        //$this->db = $this->load->database('ekin', true);
        $this->load->model('master_model');
        $this->load->model('Absensi_model');
        $this->load->model('Laporan_model');
        $this->load->model('Pegawai_model');
        $this->Ekin_model->cekSessionLogin();
        $this->load->helper('text');
    }

    function index()
    {
        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');

        $orderBy   = $this->session->userdata('order_by');
        $sortBy    = $this->session->userdata('sort_by');

        $periode = $tahun . '-' . $bulan;

        if ($orderBy == '') {
            $orderBy   = 'a.total_kinerja';
            $sortBy    = 'ASC';
        }

        $usergroup               = $this->session->userdata('usergroup');
        $data['menu']         = $this->master_model->getMenu($usergroup);
        //$data['data_tkd']    = $this->Laporan_model->getListTKD($bulan, $tahun, $orderBy, $sortBy);
        //$data['data_tkd']    = $this->Laporan_model->getDataCapaian($bulan, $tahun);

        $data['data_tkd']    = $this->Laporan_model->getDataCapaian($periode);


        $this->load->view('laporan/main', $data);
    }

    function create_list_laporan()
    {

        $getList = $this->Pegawai_model->getDataSelect('id_pegawai, nama, nip, jabatan');
        $data['datalist'] = $getList;

        $this->load->view('laporan/create_list_laporan', $data);
    }


    public function ajaxLihatDetailCapaian()
    {
        $id_pegawai = $this->input->get('id_pegawai');

        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');
        if ($bulan == '') {
            $tahun = date('Y');
            $bulan = date('m');
        }


        $data['detail_pegawai']      = $this->Ekin_model->getEditPegawai($id_pegawai);
        $data['absensi_harian']   = $this->Absensi_model->getDataAbsenHarian($id_pegawai, $bulan, $tahun);
        $data['rekap_absensi']    = $this->Absensi_model->getRakapAbsensi($id_pegawai, $bulan, $tahun);

        $this->load->view('laporan/ajaxDetailCapaian', $data);
    }




    function confirm_delete($id_pegawai)
    {


        $dataPegawai = $this->Ekin_model->getEditPegawai($id_pegawai);


        echo '
			<table class="table" border="1">
			   <tr>


					<td width="100">NIP</td>
					<td>' . $dataPegawai[0]->nip . '</td>

				</tr>

				<tr>

					<td>Nama</td>
					<td>' . $dataPegawai[0]->nama . '</td>

				</tr>

				<tr>


					<td>&nbsp;</td>
					<td>
					   <a href="' . base_url() . 'laporan/delete_from_list/' . $id_pegawai . '">Confirm Delete</a> &nbsp;&nbsp;
					   <a href="' . base_url() . 'laporan/index">Cancel</a>
					</td>

				</tr>
			</table>';
    }

    function delete_from_list($id_pegawai)
    {

        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');


        $this->db->where('id_pegawai', $id_pegawai);
        $this->db->where('bulan', $bulan);
        $this->db->where('tahun', $tahun);
        $this->db->delete('ts_temp_tkd');


        $dataPegawai = $this->Ekin_model->getEditPegawai($id_pegawai);


        echo '

		<h3>Data Berhasil dihapus</h3>
			<table class="table" border="1">
			   <tr>


					<td width="100">NIP</td>
					<td>' . $dataPegawai[0]->nip . '</td>

				</tr>

				<tr>

					<td>Nama</td>
					<td>' . $dataPegawai[0]->nama . '</td>

				</tr>

				<tr>


					<td>&nbsp;</td>
					<td>

					   <a href="' . base_url() . 'laporan/index">Kembali</a>
					</td>

				</tr>
			</table>';
    }







    function update_data_laporan()
    {


        $dataList = $this->Pegawai_model->getDataSelect('id_pegawai');
        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');

        for ($a = 0; $a < count($dataList); $a++) {

            $id_pegawai = $dataList[$a]->id_pegawai;;

            $this->rekapTKD($id_pegawai, $bulan, $tahun);
            $this->Laporan_model->updateDataLaporanPerPegawai($id_pegawai);
        }
        echo 'selesai';
        return true;
    }

    function updateDataLaporanPegawai($id_pegawai)
    {

        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');
        $this->rekapTKD($id_pegawai, $bulan, $tahun);
        $this->Laporan_model->updateDataLaporanPerPegawai($id_pegawai);

        redirect('laporan/index');
    }

    function rekapTKD($id_pegawai, $bulan, $tahun)
    {
        $totalAktifitas        = $this->Ekin_model->getTotalNilaiAktifitas($id_pegawai, $bulan, $tahun);
        $dataKehadiran         = $this->Ekin_model->getDataKehadiran($id_pegawai, $bulan, $tahun);
        $maxkinerja            = $totalAktifitas + $dataKehadiran['penambah'];
        $totalJam              = $this->master_model->getTotalJamkerjaPerbulan($bulan, $tahun);


        $kehadiran             = $totalJam - $dataKehadiran['pengurang'];

        $min                     = min($maxkinerja, $kehadiran);
        $capaian               = round(($min / $totalJam) * 100, 2);
        $AktifitasBobot        = round(($capaian * 70) / 100, 2);    //bobot aktifitas
        $WHERE               = "WHERE id_pegawai = $id_pegawai AND periode_bulan = $bulan AND periode_tahun = $tahun";
        $getDataPenilaian = $this->Ekin_model->select_in('penilaian_perilaku', 'sum(poin) as total', $WHERE);
        $total_penilaian  = $getDataPenilaian[0]->total;

        if ($total_penilaian == '') {
            $perilaku = 0;
        } else {
            $perilaku = ($total_penilaian / 250) * 10; //perilaku
        }

        $id_rekap = $this->master_model->cekRekapTKD($id_pegawai, $bulan, $tahun);

        $serapan = SERAPAN;
        $total   = $AktifitasBobot + $perilaku + $serapan;

        $rekapAbsensi = $this->Absensi_model->getRakapAbsensi($id_pegawai, $bulan, $tahun);


        $terlambat = $rekapAbsensi[0]->terlambat;
        $sakit       = $rekapAbsensi[0]->sakit;
        $izin        = $rekapAbsensi[0]->izin;
        $cuti      = $rekapAbsensi[0]->cuti;

        $menitizin       = $izin * 300;
        $menitsakit      = $sakit * 300;

        $totalPengurang  = $menitizin + $menitsakit;
        $total_menit     = $terlambat + $totalPengurang;

        $data = array(
            'nilai_aktifitas' => $capaian,
            'bobot_aktifitas' => $AktifitasBobot,
            'perilaku' => $perilaku,
            'serapan' => $serapan,
            'total' => $total,
            'cuti' => $cuti,
            'izin' => $izin,
            'sakit' => $sakit,
            'telat' => $terlambat,
            'total_menit' => $total_menit,
        );



        $this->db->where('id', $id_rekap);
        $this->db->update('ts_rekap_tkd', $data);

        $this->Laporan_model->updateDataLaporanPerPegawai($id_pegawai);


        return true;
    }

    function create_laporan_bulanan()
    {

        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');
        $today = date('Y-m-d');
        $date_update    = date('Y-m-d H:i:s');

        $dataList      = $this->Pegawai_model->getDataSelect('id_pegawai, nama');
        //print_array($dataList);
        //exit;

        for ($a = 0; $a < count($dataList); $a++) {
            $id_pegawai     = $dataList[$a]->id_pegawai;
            $nama           = $dataList[$a]->nama;
            $jabatan        = $dataList[$a]->jabatan;
            $gp_tkd         = $dataList[$a]->total;
            $gaji_pokok     = $dataList[$a]->gaji_pokok;
            $bpjs_kes         = $dataList[$a]->bpjs_kes;
            $bpjs_kerja     = $dataList[$a]->bpjs_kerja;
            $tgl_masuk        = $dataList[$a]->tgl_masuk;

            if ($bpjs_kes == 0) {
                $bpjs_kes_val = 0;
            } else {
                $bpjs_kes_val = $gaji_pokok * 0.02;
            }

            if ($bpjs_kerja == 0) {
                $bpjs_kerja_val = 0;
            } else {
                $bpjs_kerja_val = $gaji_pokok * 0.03;
            }


            $masaKerja       = datediff('m', $tgl_masuk, $today); //dalam hari


            $data = array(
                'id_pegawai' => $id_pegawai,
                'nama' => strtoupper($dataList[$a]->nama),
                'Jabatan' => $dataList[$a]->jabatan,
                'Cuti' => 0,
                'izin' => 0,
                'sakit' => 0,
                'telat' => 0,
                'total' => 0,
                'tkd_pokok' => $gp_tkd,
                'kinerja' => 0,
                'perilaku' => 0,
                'serapan' => 0,
                'total_kinerja' => 0,
                'total_tkd' => 0,
                'pph' => 0,
                'bpjs_kes' => $bpjs_kes_val,
                'jamsostek' => $bpjs_kerja_val,
                'thp' => 0,
                'masa_kerja' => $masaKerja,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'date_update' => $date_update
            );

            //print_array($data);

            $this->db->insert('ts_temp_tkd', $data);
        }
        //print_array($dataList);

        redirect('laporan/index');
    }


    function getDataInputKinerjaPegawai()
    {
        $id_pegawai = $this->input->post('id_pegawai');
        $data['data_pegawai']   = $this->master_model->detailPegawai($id_pegawai);
        $this->load->view('laporan/part/tab_input_kinerja', $data);
    }

    function getDataAbsensi()
    {
        $tahun         = $this->session->userdata('periode_tahun');
        $bulan         = $this->session->userdata('periode_bulan');
        $id_pegawai = $this->input->post('id_pegawai');

        $query                     = $this->db->get_where('ts_rekap_tkd', array('id_pegawai' => $id_pegawai, 'bulan' => $bulan, 'tahun' => $tahun), 1, 0);
        $data['row']                 = $query->result();
        $data['absensi_harian'] = $this->Absensi_model->getDataAbsenHarian($id_pegawai, $bulan, $tahun);

        $data['data_pegawai']   = $this->master_model->detailPegawai($id_pegawai);

        $this->load->view('laporan/part/absensi', $data);
    }

    function getDataBobotAktifitas()
    {

        $tahun         = $this->session->userdata('periode_tahun');
        $bulan         = $this->session->userdata('periode_bulan');
        $id_pegawai = $this->input->post('id_pegawai');

        $query                     = $this->db->get_where('ts_rekap_tkd', array('id_pegawai' => $id_pegawai, 'bulan' => $bulan, 'tahun' => $tahun), 1, 0);
        $data['row']                 = $query->result();
        $data['data_pegawai']   = $this->master_model->detailPegawai($id_pegawai);

        $this->load->view('laporan/part/bobot_aktifitas', $data);
    }




    function sort_laporan($sort_by)
    {

        $id_user   = $this->session->userdata('id_user');
        $usergroup = $this->session->userdata('usergroup');
        $id_validator_session = $this->session->userdata('id_validator_session');

        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');

        //print_array($this->session->userdata);
        if ($id_validator_session == '') {
            $id_validator_session = $id_user;
        }

        $id_puskesmas = $this->session->userdata('id_puskesmas');

        $data['menu']  = $this->master_model->getMenu($usergroup);
        $data['validator']    = $this->Ekin_model->getValidator($id_user);
        $data['data_tkd']    = $this->master_model->getDataLaporan($bulan, $tahun, $sort_by);


        $this->load->view('laporan/sort_laporan', $data);
    }



    function order_data()
    {
        $orderBy = $this->input->post('order_by');
        $sortBy  = $this->input->post('sort_by');
        $tahun   = $this->session->userdata('periode_tahun');
        $bulan   = $this->session->userdata('periode_bulan');


        $this->session->set_userdata('order_by', $orderBy);
        $this->session->set_userdata('sort_by', $sortBy);

        redirect('laporan/lihat_laporan_detail');
    }

    function checkValid($id)
    {
        $this->db->where('id', $id);
        $this->db->set('valid', 1);
        $this->db->update('ts_temp_tkd');
        redirect('laporan/index');
        return true;
    }

    function lihat_laporan_detail()
    {
        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');

        $orderBy   = $this->session->userdata('order_by');
        $sortBy    = $this->session->userdata('sort_by');

        if ($orderBy == '') {
            $orderBy   = 'id_jabatan';
            $sortBy    = 'ASC';
        }

        $usergroup               = $this->session->userdata('usergroup');
        $data['menu']         = $this->master_model->getMenu($usergroup);
        $data['data_tkd']    = $this->Laporan_model->getListTKDValid($bulan, $tahun, $orderBy, $sortBy);

        //print_array($data['data_tkd']);
        $this->load->view('laporan/lihat_laporan_detail', $data);
    }

    function lihat_laporan_detail2()
    {
        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');

        $data['data_tkd']    = $this->Laporan_model->getListTKD($bulan, $tahun);

        //print_array($data['data_tkd']);
        $this->load->view('laporan/lihat_laporan_detail2', $data);
    }


    function change_date()
    {

        $this->session->set_userdata($this->input->post());
        /*$dataAll = $this->Laporan_model->getDataPegawai_detail();
		for($a=0; $a < count($dataAll); $a++)
		{
			$id_pegawai = $dataAll[$a]->id_pegawai2;
			$this->updateDataLaporanPegawai($id_pegawai);

		}*/


        redirect('laporan/index');
    }


    function deleteDataTemp($bulan, $tahun)
    {
        $this->db->where('bulan', $bulan);
        $this->db->where('tahun', $tahun);
        $this->db->delete('ts_temp_tkd');

        return true;
    }

    function index2()
    {
        $id_user   = $this->session->userdata('id_user');
        $usergroup = $this->session->userdata('usergroup');
        $id_validator_session = $this->session->userdata('id_validator_session');

        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');

        //print_array($this->session->userdata);
        if ($id_validator_session == '') {
            $id_validator_session = $id_user;
        }

        $id_puskesmas = $this->session->userdata('id_puskesmas');

        $data['menu']  = $this->master_model->getMenu($usergroup);
        $data['validator']    = $this->Ekin_model->getValidator($id_user);
        $data['data_pegawai'] = $this->master_model->getListLaporanTKD(500, 0);


        $this->load->view('laporan/main', $data);
    }

    function updateRekapCapaian($offset)
    {
        $data_pegawai = $this->Laporan_model->getListPegawai();

        //print_array($data_pegawai );
        for ($i = 0; $i < count($data_pegawai); $i++) {
            $id_pegawai     = $data_pegawai[$i]->id_pegawai;
            //$this->rekap_data_tkd_pegawai($id_pegawai);
            $this->updateDataLaporanPegawai($id_pegawai);
        }



        echo 'sukses';
    }

    function capaian_pegawai($id_pegawai, $nama = '')
    {
        $usergroup  = $this->session->userdata('usergroup');
        $tahun         = $this->session->userdata('periode_tahun');
        $bulan         = $this->session->userdata('periode_bulan');

        if ($bulan == '') {
            $bulan = date('m');
            $tahun = date('Y');
        }

        $tgl_dari = $tahun . '-' . $bulan . '-01';
        $tgl_sampai = $tahun . '-' . $bulan . '-31';


        $bulan_tahun = $bulan . '-' . $tahun;
        $data['rekap_tkd']   = $this->master_model->getDataRekapTKD($id_pegawai, $bulan, $tahun);

        $data['data_pegawai']   = $this->master_model->detailPegawai($id_pegawai);
        $data['absensi_harian'] = $this->Absensi_model->getDataAbsenHarian($id_pegawai, $bulan, $tahun);
        $data['cekShift']         = $this->Absensi_model->cekShift($id_pegawai, $bulan_tahun);
        $data['menu']           = $this->master_model->getMenu($usergroup);
        $data['total_input']   = $this->master_model->countTotalInputKinerja($id_pegawai, $tgl_dari, $tgl_sampai);
        $data['input_accept']   = $this->master_model->countTotalInputKinerja($id_pegawai, $tgl_dari, $tgl_sampai, 1);
        $data['input_reject']   = $this->master_model->countTotalInputKinerja($id_pegawai, $tgl_dari, $tgl_sampai, 2);
        $data['absensi_harian'] = $this->Absensi_model->getDataAbsenHarian($id_pegawai, $bulan, $tahun);

        $this->load->view('laporan/capaian_pegawai', $data);
    }


    function updateDataRekapTKDPegawai()
    {

        $id_pegawai  = $this->input->post('id_pegawai');

        $this->Laporan_model->updateTableRekapTKD($id_pegawai);
        $this->Laporan_model->updateDataLaporanPerPegawai($id_pegawai);

        echo '<span style="color:#2B6E1B"> <i class="mdi mdi-check-circle"></i> Data berhasil diupdate</span>';
        //redirect('laporan/capaian_pegawai/'.$id_pegawai);
    }


    function update_absensi_harian($id_pegawai, $nama = '')
    {
        $detail_pegawai           = $this->Ekin_model->getEditPegawai($id_pegawai);
        $shift                     = $detail_pegawai[0]->shift;
        $this->Absensi_model->update_data_absensi_harian($id_pegawai, $shift);

        redirect('laporan/capaian_pegawai/' . $id_pegawai . '/' . $nama);
    }


    function updateDataRekapTKDPegawai2($id_pegawai)
    {

        $this->Laporan_model->updateTableRekapTKD($id_pegawai);
        $this->Laporan_model->updateDataLaporanPerPegawai($id_pegawai);

        redirect('laporan/index');
    }



    function detail_data_pegawai()
    {
        $id_pegawai                = $this->input->post('id_pegawai');
        $usergroup                 = $this->session->userdata('usergroup');
        $data['menu']           = $this->master_model->getMenu($usergroup);

        $data['data_pegawai']   = $this->Laporan_model->getDataPegawai($id_pegawai);

        $this->load->view('laporan/info_detail_pegawai', $data);
    }


    function updatingDataDashboard()
    {
        $id_pegawai               = $this->input->post('id_pegawai');
        $tahun                     = $this->session->userdata('periode_tahun');
        $bulan                     = $this->session->userdata('periode_bulan');

        $detail_pegawai           = $this->Ekin_model->getEditPegawai($id_pegawai);
        $shift                     = $detail_pegawai[0]->shift;
        $this->Absensi_model->update_data_absensi_harian($id_pegawai, $shift);

        return true;
    }


    function getDataCapaianKinerja()
    {
        $id_pegawai               = $this->input->post('id_pegawai');
        $tahun             = $this->session->userdata('periode_tahun');
        $bulan             = $this->session->userdata('periode_bulan');

        echo $id_pegawai;

        $query = $this->db->get_where('ts_rekap_tkd', array('id_pegawai' => $id_pegawai, 'bulan' => $bulan, 'tahun' => $tahun), 1, 0);
        $row = $query->result();

        $total = $row[0]->total;

        echo '
				<div class="amount orange-text">' . $total . '%</div>
              <span class="title-box1"> Capaian Kinerja</span><br> <br>

              <div class="progress-bar">
                    <span class="progress-bar-fill progress-bar-orange" style="width: ' . $total . '%;">' . $total . ' %</span>
                </div>';
    }



    function createDataLaporan($bulan, $tahun)
    {

        $data_pegawai   = $this->master_model->getListLaporanTKD(400, 0);
        $today             = date('Y-m-d');
        $date_update    = date('Y-m-d H:i:s');


        for ($i = 0; $i < count($data_pegawai); $i++) {
            $id_pegawai     = $data_pegawai[$i]->id_pegawai;
            $gp_tkd         = $data_pegawai[$i]->total;
            $gaji_pokok         = $data_pegawai[$i]->gaji_pokok;
            $bpjs_kes         = $data_pegawai[$i]->bpjs_kes;
            $bpjs_kerja     = $data_pegawai[$i]->bpjs_kerja;
            $tgl_masuk        = $data_pegawai[$i]->tgl_masuk;



            if ($bpjs_kes == 0) {
                $bpjs_kes_val = 0;
            } else {
                $bpjs_kes_val = $gaji_pokok * 0.02;
            }

            if ($bpjs_kerja == 0) {
                $bpjs_kerja_val = 0;
            } else {
                $bpjs_kerja_val = $gaji_pokok * 0.03;
            }


            $masaKerja       = datediff('m', $tgl_masuk, $today); //dalam hari


            $data = array(
                'id_pegawai' => $id_pegawai,
                'nama' => strtoupper($data_pegawai[$i]->nama),
                'Jabatan' => $data_pegawai[$i]->jabatan,
                'Cuti' => 0,
                'izin' => 0,
                'sakit' => 0,
                'telat' => 0,
                'total' => 0,
                'tkd_pokok' => $gp_tkd,
                'kinerja' => 0,
                'perilaku' => 0,
                'serapan' => 0,
                'total_kinerja' => 0,
                'total_tkd' => 0,
                'pph' => 0,
                'bpjs_kes' => $bpjs_kes_val,
                'jamsostek' => $bpjs_kerja_val,
                'thp' => 0,
                'masa_kerja' => $masaKerja,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'date_update' => $date_update
            );

            //print_array($data);

            $this->db->insert('ts_temp_tkd', $data);
            //$this->db->update('ts_temp_tkd', $data);

        }

        echo 'sukses';
    }



    function createDataTempTKD($id_pegawai)
    {

        $tahun         = $this->session->userdata('periode_tahun');
        $bulan         = $this->session->userdata('periode_bulan');

        $data_pegawai   = $this->master_model->dataDetailGajiTKD($id_pegawai);
        $today             = date('Y-m-d');
        $date_update    = date('Y-m-d H:i:s');

        $id_pegawai     = $data_pegawai[0]->id_pegawai;
        $gp_tkd         = $data_pegawai[0]->total;
        $gaji_pokok         = $data_pegawai[0]->gaji_pokok;
        $bpjs_kes         = $data_pegawai[0]->bpjs_kes;
        $bpjs_kerja     = $data_pegawai[0]->bpjs_kerja;
        $tgl_masuk        = $data_pegawai[0]->tgl_masuk;



        if ($bpjs_kes == 0) {
            $bpjs_kes_val = 0;
        } else {
            $bpjs_kes_val = $gaji_pokok * 0.02;
        }

        if ($bpjs_kerja == 0) {
            $bpjs_kerja_val = 0;
        } else {
            $bpjs_kerja_val = $gaji_pokok * 0.03;
        }


        $masaKerja       = datediff('m', $tgl_masuk, $today); //dalam hari


        $data = array(
            'id_pegawai' => $id_pegawai,
            'nama' => strtoupper($data_pegawai[0]->nama),
            'Jabatan' => $data_pegawai[0]->jabatan,
            'Cuti' => 0,
            'izin' => 0,
            'sakit' => 0,
            'telat' => 0,
            'total' => 0,
            'tkd_pokok' => $gp_tkd,
            'kinerja' => 0,
            'perilaku' => 0,
            'serapan' => 0,
            'total_kinerja' => 0,
            'total_tkd' => 0,
            'pph' => 0,
            'bpjs_kes' => $bpjs_kes_val,
            'jamsostek' => $bpjs_kerja_val,
            'thp' => 0,
            'masa_kerja' => $masaKerja,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'date_update' => $date_update
        );

        //print_array($data);

        $this->db->insert('ts_temp_tkd', $data);




        echo 'sukses';
    }


    function cekData()
    {

        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');

        $orderBy   = $this->session->userdata('order_by');
        $sortBy    = $this->session->userdata('sort_by');

        if ($orderBy == '') {
            $orderBy   = 'nama';
            $sortBy    = 'ASC';
        }

        $usergroup               = $this->session->userdata('usergroup');
        $data['menu']         = $this->master_model->getMenu($usergroup);
        $data['data_tkd']    = $this->Laporan_model->getListTKDValid($bulan, $tahun, $orderBy, $sortBy);

        //print_array($data['data_tkd']);
        $this->load->view('laporan/cekData', $data);
    }



    function export_laporan()
    {

        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');
        $data['data_laporan'] = $this->Laporan_model->getListTKDValid($bulan, $tahun);
        $this->load->view('laporan/export_laporan_tkd', $data);
    }




























    function update_laporan()
    {
        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');

        $this->deleteDataTemp($bulan, $tahun);

        $data_pegawai = $this->master_model->getListLaporanTKD(500, 0);


        $bpjs_kes_val   = 0;
        $bpjs_kerja_val = 0;
        $today = date('Y-m-d');
        $pph21      = 0.05; //pph21
        $bpjskes    = 0; //bpjskes
        $jamsostek  = 0; //jamsostek

        $totalMenit = 0;

        $totalPPH = 0;
        $totalBPJSKES = 0;
        $totalTKDALL = 0;
        $totalTKDPOKOK = 0;

        $datajamKerja  = $this->Ekin_model->select_in('mst_hari_kerja', 'jumlah_hari, jam_kerja_perhari', "WHERE bulan = $bulan AND tahun = '$tahun' ");
        $jamKerja        = $datajamKerja[0]->jam_kerja_perhari;
        $jumlah_hari   = $datajamKerja[0]->jumlah_hari;
        $totalJam      = $jamKerja * $jumlah_hari;

        $date_update  = date('Y-m-d H:i:s');
        for ($i = 0; $i < count($data_pegawai); $i++) {
            $id_pegawai     = $data_pegawai[$i]->id_pegawai;
            $nama             = $data_pegawai[$i]->nama;
            $jabatan         = $data_pegawai[$i]->jabatan;

            $npwp             = $data_pegawai[$i]->npwp;
            $tgl_masuk         = $data_pegawai[$i]->tgl_masuk;
            $status_kerja     = $data_pegawai[$i]->status_kerja;
            $masaKerja = datediff('d', $tgl_masuk, $today); //dalam hari

            $getRakapAbsensi = $this->Ekin_model->getRakapAbsensi($id_pegawai, $bulan, $tahun);
            if (!empty($getRakapAbsensi)) {
                $cuti         = $getRakapAbsensi[0]->cuti;
                $sakit         = $getRakapAbsensi[0]->sakit;
                $izin         = $getRakapAbsensi[0]->izin;

                $m1         = $sakit * 300;
                $m2         = $izin * 300;

                $total_dl         = $getRakapAbsensi[0]->dl;
                $totalTelat     = $getRakapAbsensi[0]->terlambat;
                $update         = $getRakapAbsensi[0]->date_update;
                //total menit izin+sakit+telat;
                $totalMenit = $m1 + $m2 + $totalTelat;
            } else {
                $cuti         = 0;
                $sakit         = 0;
                $izin         = 0;

                $total_dl         = 0;
                $totalTelat     = 0;
                $update         = '';
                $totalMenit = 0;
                $totalJamPengurang = 0;
            }



            $totalJamPengurang = $totalMenit;
            $totalAktifitas    = ceil(($totalJam - $totalJamPengurang) / $totalJam * 70);


            $getRakapTKD = $this->Ekin_model->getRakapTKD($id_pegawai, $bulan, $tahun);
            if (!empty($getRakapTKD)) {
                $nilaiAktifitas = $getRakapTKD[0]->nilai_aktifitas;
                $bobot_aktifitas = $getRakapTKD[0]->bobot_aktifitas;
                $perilaku = $getRakapTKD[0]->perilaku;
                $serapan = $getRakapTKD[0]->serapan;
            } else {
                $nilaiAktifitas = 0;
                $bobot_aktifitas = 0;
                $perilaku = 0;
                $serapan = 0;
            }


            if ($status_kerja == 1) {
                $total   = $bobot_aktifitas + $perilaku + $serapan; //total capaian
            } else if ($status_kerja == 2) {
                $total   = 0; //pegawai yang tidak aktif/keluar
            } else {
                $total   = 50; //pegawai yang hamil dapet 50%
            }



            $getDataTKD = $this->master_model->getDataTKD($id_pegawai);
            if (!empty($getDataTKD)) {
                $gp   = $getDataTKD[0]->gaji_pokok;
                $total_gp   = $getDataTKD[0]->total; // total stelah hitung pengali
                $bpjs_kerja = $getDataTKD[0]->bpjs_kerja;
                $bpjs_kes   = $getDataTKD[0]->bpjs_kes;

                if ($masaKerja < 3) {

                    $totalHitung = $total_gp * 0.75;
                    //total TKD
                    $tkd_bruto     = ($totalHitung * $total) / 100; //total sebelum pemotongan
                } else {
                    //total TKD
                    $tkd_bruto     = ($total_gp * $total) / 100; //total sebelum pemotongan
                }

                $totalTKDPOKOK = $totalTKDPOKOK + $tkd_bruto;

                //5% dari total pengali TKD
                if ($id_pegawai == 249) {
                    $pajak_pph21      = 0; //karna gaji nya di bawah PTKP
                } else {
                    $pajak_pph21      = round($tkd_bruto * $pph21);
                }


                if ($bpjs_kes == 1) {
                    //2% dari gaji pokok
                    $bpjskes = round($gp * 0.02);
                }

                if ($bpjs_kerja == 1) {
                    //3% dari gaji pokok
                    $jamsostek = round($gp * 0.03);
                }

                $total_potongan = $pajak_pph21 + $bpjskes + $jamsostek;
                //penerimaan = total tkd-total potongan
                $totalPenerimaan = $tkd_bruto - $total_potongan;
            } else {
                $total_gp = 0;
                $total1   = 0;
                $pajak    = round($tkd_bruto * $pph21);
                $total_potongan = $pajak;
                $totalPenerimaan = $total_gp - $pajak;
            }



            $data = array(
                'id_pegawai' => $id_pegawai,
                'nama' => strtoupper($nama),
                'Jabatan' => $jabatan,
                'Cuti' => $cuti,
                'izin' => $izin,
                'sakit' => $sakit,
                'telat' => $totalTelat,
                'total' => $totalMenit,
                'tkd_pokok' => $total_gp,
                'kinerja' => $bobot_aktifitas,
                'perilaku' => $perilaku,
                'serapan' => $serapan,
                'total_kinerja' => $total,
                'total_tkd' => $tkd_bruto,
                'pph' => $pajak_pph21,
                'bpjs_kes' => $bpjskes,
                'jamsostek' => $jamsostek,
                'thp' => $totalPenerimaan,
                'masa_kerja' => $masaKerja,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'date_update' => $date_update
            );


            $this->db->insert('ts_temp_tkd', $data);

            //print_array($data);

        }

        echo 'Data Masuk';
    }


    function rekap_data_tkd_pegawai($id_pegawai)
    {
        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');

        $getTotalJamKerja =  $this->master_model->getTotalJamKerja($bulan, $tahun);
        $getNilaiAktifitas =  $this->master_model->getNilaiAktifitas($id_pegawai, $bulan, $tahun);

        $getRakapAbsensi = $this->Ekin_model->getRakapAbsensi($id_pegawai, $bulan, $tahun);
        if (!empty($getRakapAbsensi)) {
            $cuti         = $getRakapAbsensi[0]->cuti;
            $sakit         = $getRakapAbsensi[0]->sakit;
            $izin         = $getRakapAbsensi[0]->izin;

            $total_dl         = $getRakapAbsensi[0]->dl;
            $totalTelat     = $getRakapAbsensi[0]->terlambat;
        } else {
            $cuti         = 0;
            $sakit         = 0;
            $izin         = 0;
            $total_dl         = 0;
            $totalTelat     = 0;
        }

        $totalJamPengurang  = ($sakit * 300) + ($izin * 300) + $totalTelat;
        $totalAktifitas     = ceil(($getTotalJamKerja - $totalJamPengurang) / $getTotalJamKerja * 70);
        $totalJamCuti         = $cuti * 300;
        $totalPenambah         = $getNilaiAktifitas + $totalJamCuti;
        $batasMax              = $getTotalJamKerja - $totalJamPengurang; //batas maksimum penginputan kinerja
        $min                 = $totalPenambah; //

        if ($totalPenambah > $batasMax) {
            $min = $batasMax;
        }

        $capaian = round(($min / $getTotalJamKerja) * 100, 2);
        $AktifitasBobot  = round(($capaian * 70) / 100, 2);

        $WHERE               = "WHERE id_pegawai = $id_pegawai AND periode_bulan = $bulan AND periode_tahun = $tahun";
        $getDataPenilaian = $this->Ekin_model->select_in('penilaian_perilaku', 'sum(poin) as total', $WHERE);
        $total_penilaian  = $getDataPenilaian[0]->total;
        if ($total_penilaian == '') {
            $perilaku = 0;
        } else {
            $perilaku = ($total_penilaian / 250) * 10;
        }
        $serapan = SERAPAN;
        $totalPersen = $AktifitasBobot + $perilaku + $serapan;

        $checkRekap = $this->master_model->cekRekapTKD($id_pegawai, $bulan, $tahun);

        if ($checkRekap == false) {
            $data = array(
                'id_pegawai' => $id_pegawai,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'nilai_aktifitas' => $capaian,
                'bobot_aktifitas' => $AktifitasBobot,
                'perilaku' => $perilaku,
                'serapan' => $serapan,
                'total' => $totalPersen,
            );

            $this->db->insert('ts_rekap_tkd', $data);
        } else {
            $data = array(
                'nilai_aktifitas' => $capaian,
                'bobot_aktifitas' => $AktifitasBobot,
                'perilaku' => $perilaku,
                'serapan' => $serapan,
                'total' => $totalPersen,
                'date_in' => date('Y-m-d H:i:s')
            );


            $this->db->where('id', $checkRekap);
            $this->db->update('ts_rekap_tkd', $data);
        }




        /*print_array($data);
		exit;

	echo 'updated';*/
    }


    function update_masa_kerja()
    {

        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');

        $this->db->select('id_pegawai, id');
        $this->db->from('ts_rekap_tkd');
        $this->db->where('bulan', $bulan);
        $this->db->where('tahun', $tahun);
        $query = $this->db->get();
        $row = $query->result();

        $today = $tahun . '-' . $bulan . '-01';
        for ($a = 0; $a < count($row); $a++) {
            $id = $row[$a]->id;
            $id_pegawai = $row[$a]->id_pegawai;

            $tgl_masuk = $this->master_model->getTglMasukPegawai($id_pegawai);

            $masa_kerja = datediff('d', $tgl_masuk, $today);

            $this->db->where('id', $id);
            $this->db->set('masa_kerja', $masa_kerja);
            $this->db->update('ts_rekap_tkd');
        }

        redirect('laporan/index');
    }



    function update_rekap_absensi($id_pegawai)
    {
        /*$data['data_pegawai']= $this->Ekin_model->select_in('mst_pegawai', '*', "WHERE usergroup = 0  ORDER BY nama ASC");
		$data['datapegawai']= $this->Ekin_model->select_in('mst_pegawai', 'nama', "WHERE usergroup = 0 ORDER BY nama ASC");
		$this->load->view('absensi/update_rekap_absensi', $data);*/
        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');


        $today = date('Y-m-d');
        $detail_pegawai   = $this->Ekin_model->getEditPegawai($id_pegawai);
        $nip = $detail_pegawai[0]->nip;

        $checkRekap = $this->Ekin_model->cekRekapAbsen($id_pegawai, $bulan, $tahun);


        if (!empty($checkRekap)) {
            $id = $checkRekap[0]->id;
            $date_update = $checkRekap[0]->date_update;

            $this->Ekin_model->updateRekapAbsensi($id_pegawai, $nip, $bulan, $tahun, $id);
        } else {

            $this->Ekin_model->insertRekapAbsensi($id_pegawai, $nip, $bulan, $tahun);
        }


        redirect('laporan/index');
    }




























    function updateLaporan()
    {


        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');
        $id_puskesmas = $this->session->userdata('id_puskesmas');

        $datajamKerja  = $this->Ekin_model->select_in('mst_hari_kerja', 'jumlah_hari, jam_kerja_perhari', "WHERE bulan = $bulan AND tahun = '$tahun' ");
        $jamKerja        = $datajamKerja[0]->jam_kerja_perhari;
        $jumlah_hari   = $datajamKerja[0]->jumlah_hari;
        $totalJam      = $jamKerja * $jumlah_hari;


        $data_pegawai = $this->master_model->getListLaporanTKD(500, 0);
        $totalMenit = 0;

        $totalPPH = 0;
        $totalBPJSKES = 0;
        $totalTKDALL = 0;
        $totalTKDPOKOK = 0;

        $today = date('Y-m-d');
        for ($i = 0; $i < count($data_pegawai); $i++) {



            $id_pegawai     = $data_pegawai[$i]->id_pegawai;
            $nama             = $data_pegawai[$i]->nama;
            $nip             = $data_pegawai[$i]->nip;
            $jabatan         = $data_pegawai[$i]->jabatan;

            $npwp             = $data_pegawai[$i]->npwp;
            $no_rekening     = $data_pegawai[$i]->no_rekening;
            $tgl_masuk         = $data_pegawai[$i]->tgl_masuk;
            $status_kerja         = $data_pegawai[$i]->status_kerja;


            $masaKerja = datediff('m', $tgl_masuk, $today);

            $cekIDRekap =  $this->master_model->cekIDRekap($id_pegawai, $bulan, $tahun);
            //print_array($cekIDRekap);
            $getRakapAbsensi = $this->Ekin_model->getRakapAbsensi($id_pegawai, $bulan, $tahun);

            if (!empty($getRakapAbsensi)) {
                $cuti         = $getRakapAbsensi[0]->cuti;
                $sakit         = $getRakapAbsensi[0]->sakit;
                $izin         = $getRakapAbsensi[0]->izin;

                $m1 = $sakit * 300;
                $m2 = $izin * 300;

                $total_dl         = $getRakapAbsensi[0]->dl;
                $totalTelat     = $getRakapAbsensi[0]->terlambat;
                $update         = $getRakapAbsensi[0]->date_update;
                //total menit izin+sakit+telat;
                $totalMenit = $m1 + $m2 + $totalTelat;
            } else {
                $cuti         = 0;
                $sakit         = 0;
                $izin         = 0;

                $total_dl         = 0;
                $totalTelat     = 0;
                $update         = '';
                $totalMenit = 0;
                $totalJamPengurang = 0;
            }

            $totalJamPengurang = $totalMenit;
            $totalAktifitas    = ceil(($totalJam - $totalJamPengurang) / $totalJam * 70);


            $getRakapTKD = $this->Ekin_model->getRakapTKD($id_pegawai, $bulan, $tahun);
            if (!empty($getRakapTKD)) {
                $nilaiAktifitas = $getRakapTKD[0]->nilai_aktifitas;
                $bobot_aktifitas = $getRakapTKD[0]->bobot_aktifitas;
                $perilaku = $getRakapTKD[0]->perilaku;
                $serapan = $getRakapTKD[0]->serapan;
            } else {
                $nilaiAktifitas = 0;
                $bobot_aktifitas = 0;
                $perilaku = 0;
                $serapan = 0;
            }


            if ($status_kerja == 1) {
                $total   = $bobot_aktifitas + $perilaku + $serapan; //total capaian
            } else if ($status_kerja == 2) {
                $total   = 0; //pegawai yang tidak aktif/keluar
            } else {
                $total   = 50; //pegawai yang hamil dapet 50%
            }




            $bpjs_kes_val   = 0;
            $bpjs_kerja_val = 0;

            $pph21      = 0.05; //pph21
            $bpjskes    = 0; //bpjskes
            $jamsostek  = 0; //jamsostek

            $getDataTKD = $this->master_model->getDataTKD($id_pegawai);
            if (!empty($getDataTKD)) {
                $gp   = $getDataTKD[0]->gaji_pokok;
                $total_gp   = $getDataTKD[0]->total; // total stelah hitung pengali
                $bpjs_kerja = $getDataTKD[0]->bpjs_kerja;
                $bpjs_kes   = $getDataTKD[0]->bpjs_kes;

                if ($masaKerja < 3) {

                    $totalHitung = $total_gp * 0.75;
                    //total TKD
                    $tkd_bruto     = ($totalHitung * $total) / 100; //total sebelum pemotongan
                } else {
                    //total TKD
                    $tkd_bruto     = ($total_gp * $total) / 100; //total sebelum pemotongan
                }

                $totalTKDPOKOK = $totalTKDPOKOK + $tkd_bruto;

                //5% dari total pengali TKD
                if ($id_pegawai == 249) {
                    $pajak_pph21      = 0; //karna gaji nya di bawah PTKP
                } else {
                    $pajak_pph21      = round($tkd_bruto * $pph21);
                }


                if ($bpjs_kes == 1) {
                    //2% dari gaji pokok
                    $bpjskes = round($gp * 0.02);
                }

                if ($bpjs_kerja == 1) {
                    //3% dari gaji pokok
                    $jamsostek = round($gp * 0.03);
                }

                $total_potongan = $pajak_pph21 + $bpjskes + $jamsostek;

                //penerimaan = total tkd-total potongan
                $totalPenerimaan = $tkd_bruto - $total_potongan;
            } else {
                $total_gp = 0;
                $total1   = 0;
                $pajak    = round($tkd_bruto * $pph21);
                $total_potongan = $pajak;
                $totalPenerimaan = $total_gp - $pajak;
            }


            //id_pegawai 289 lia oktaviasari
            if ($masaKerja == 0) {
                $tkd_bruto = 0;
                $pajak_pph21 = 0;
                $bpjskes = 0;
                $jamsostek = 0;
                $totalPenerimaan = 0;
            }


            $totalPPH = $totalPPH + $pajak_pph21;
            $totalBPJSKES = $totalBPJSKES + $bpjskes;
            $totalTKDALL = $totalTKDALL + $totalPenerimaan;


            $dataUpdate = array(
                'bobot_aktifitas' => $bobot_aktifitas,
                'perilaku' => $perilaku,
                'serapan' => $serapan,
                'total' => $total,
                'cuti' => $cuti,
                'izin' => $izin,
                'sakit' => $sakit,
                'telat' => $totalTelat,
                'total_menit' => $totalMenit,
                'masa_kerja' => $masaKerja

            );


            if (count($cekIDRekap) <> 0) {
                $id_rekap = $cekIDRekap[0]->id;
                $this->db->where('id', $id_rekap);
                $this->db->update('ts_rekap_tkd', $dataUpdate);
            }
        } //close for

        redirect('laporan/lihat_laporan/updated');
    }


    function tabel_laporan($orderby = '')
    {
        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');
        $id_validator_session = $this->session->userdata('id_validator_session');
        $id_user   = $this->session->userdata('id_user');
        $usergroup = $this->session->userdata('usergroup');


        if ($id_validator_session == '') {
            $id_validator_session = $id_user;
        }
        $id_puskesmas = $this->session->userdata('id_puskesmas');
        $jabatan      = $this->session->userdata('jabatan');
        $data['menu']  = $this->master_model->getMenu($usergroup);
        $data['validator']    = $this->Ekin_model->getValidator($id_user);

        $data['data_laporan'] = $this->master_model->getDataRekapLaporan($bulan, $tahun, $orderby);
        $this->load->view('laporan/tabel_laporan', $data);

        //print_array($data['data_pegawai']);
    }

    function lihat_laporan()
    {
        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');
        $id_validator_session = $this->session->userdata('id_validator_session');
        $id_user   = $this->session->userdata('id_user');
        $usergroup = $this->session->userdata('usergroup');


        if ($id_validator_session == '') {
            $id_validator_session = $id_user;
        }
        $id_puskesmas = $this->session->userdata('id_puskesmas');
        $jabatan      = $this->session->userdata('jabatan');
        $data['menu']  = $this->master_model->getMenu($usergroup);
        $data['validator']    = $this->Ekin_model->getValidator($id_user);
        //$data['data_pegawai'] = $this->Ekin_model-> getDataPegawaiByValidator($id_validator_session);
        $data['data_pegawai'] = $this->master_model->getListLaporanTKD(500, 0);
        $this->load->view('laporan/lihat_laporan', $data);
    }


    function lihat_laporan_tkd()
    {
        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');
        $id_validator_session = $this->session->userdata('id_validator_session');
        $id_user   = $this->session->userdata('id_user');
        $usergroup = $this->session->userdata('usergroup');


        if ($id_validator_session == '') {
            $id_validator_session = $id_user;
        }

        $id_puskesmas = $this->session->userdata('id_puskesmas');
        $jabatan      = $this->session->userdata('jabatan');


        $usergroup               = $this->session->userdata('usergroup');
        $data['menu']         = $this->master_model->getMenu($usergroup);
        $data['data_tkd']    = $this->Laporan_model->getListTKD($bulan, $tahun, 'b.id', 'ASC');


        $this->load->view('laporan/lihat_laporan', $data);
    }




    function export_laporan_tkd()
    {
        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');
        $id_validator_session = $this->session->userdata('id_validator_session');
        $id_user   = $this->session->userdata('id_user');
        $usergroup = $this->session->userdata('usergroup');


        if ($id_validator_session == '') {
            $id_validator_session = $id_user;
        }

        $id_puskesmas = $this->session->userdata('id_puskesmas');
        $jabatan      = $this->session->userdata('jabatan');


        $usergroup               = $this->session->userdata('usergroup');
        $data['menu']         = $this->master_model->getMenu($usergroup);
        $data['data_tkd']    = $this->Laporan_model->getListTKD($bulan, $tahun, 'b.id', 'ASC');
        $this->load->view('laporan/export_laporan_tkd', $data);
    }




    function hitung_laporan_tkd()
    {
        $tahun = $this->session->userdata('periode_tahun');
        $bulan = $this->session->userdata('periode_bulan');
        $id_validator_session = $this->session->userdata('id_validator_session');
        $id_user   = $this->session->userdata('id_user');
        $usergroup = $this->session->userdata('usergroup');


        if ($id_validator_session == '') {
            $id_validator_session = $id_user;
        }

        $id_puskesmas = $this->session->userdata('id_puskesmas');
        $jabatan      = $this->session->userdata('jabatan');

        $data['menu']  = $this->master_model->getMenu($usergroup);
        $data['data_pegawai'] = $this->Ekin_model->getDataPegawai(400, 2, $id_puskesmas, $jabatan);;
        $this->load->view('laporan/hitung', $data);
    }


    function update_all_rekap()
    {

        $id_user   = $this->session->userdata('id_user');
        $usergroup = $this->session->userdata('usergroup');
        $id_validator_session = $this->session->userdata('id_validator_session');

        if ($id_validator_session == '') {
            $id_validator_session = $id_user;
        }

        $data_pegawai = $this->Ekin_model->getDataPegawaiByValidator($id_validator_session);

        for ($a = 0; $a < count($data_pegawai); $a++) {
            $id_pegawai = $data_pegawai[$a]->id_pegawai;

            $this->rekap_data_tkd_pegawai($id_pegawai);
        }

        redirect('laporan/index');
    }


    function sinkronTbl()
    {

        $this->db->select('nama,  id_pegawai');
        $this->db->from('mst_pegawai_detail');
        $this->db->order_by('nama', 'ASC');
        $query = $this->db->get();
        $row = $query->result();

        for ($i = 0; $i < count($row); $i++) {
            $nama = $row[$i]->nama;
            $id_pegawai = $row[$i]->id_pegawai;

            $expl = explode(' ', $nama);
            $nm1 = $expl[0];
            $nm2 = @$expl[1];

            $nm = $nm1 . ' ' . $nm2;

            echo $nm . '<br>';


            $det = $this->getDtPg($nm);

            if (!empty($det)) {
                $id_peg = $det[0]->id_pegawai;
                $nip = $det[0]->nip;

                $this->db->where('id_pegawai', $id_pegawai);
                $this->db->set('id_pegawai2', $id_peg);
                $this->db->set('nik', $nip);
                $this->db->update('mst_pegawai_detail');
            }

            //print_array($det);
        }
    }

    function getDtPg($nm)
    {
        $nm = trim($nm);
        $sql = "SELECT nama, id_pegawai, nip FROM mst_pegawai WHERE nama like '$nm%' order by nama ASC limit 1";
        $qry = $this->db->query($sql);
        $row = $qry->result();

        return $row;
    }


    function getDataCapaian()
    {

        $bulan = 11;
        $tahun = 2021;

        $sql = "SELECT a.nama, a.id_pegawai, a.npwp, a.no_rekening, a.nip, a.status_kerja, c.nama as jabatan, b.*, d.gaji_pokok, d.pengali, d.total as tkd_pokok, bpjs_kes, bpjs_kerja
		FROM mst_pegawai a
		LEFT JOIN ts_rekap_tkd b ON a.id_pegawai = b.id_pegawai
		LEFT JOIN mst_jabatan c ON a.jabatan = c.id
		LEFT JOIN perhitungan_tkd d ON a.id_pegawai = d.id_pegawai
		WHERE  (b.bulan='$bulan' AND b.tahun = '$tahun')";


        $query = $this->db->query($sql);
        $row = $query->result();

        print_array($row);

        exit;
        return $row;
    }

    function updateListingTKD()
    {


        $bulan = 11;
        $tahun = 2021;

        $sql = "SELECT a.nama, a.tgl_masuk, a.id_pegawai, a.npwp, a.jabatan as id_jabatan, a.no_rekening, a.nip, a.status_kerja, c.nama as jabatan, b.*, d.gaji_pokok, d.pengali, d.total as tkd_pokok, bpjs_kes, bpjs_kerja
		FROM mst_pegawai a
		LEFT JOIN ts_rekap_tkd b ON a.id_pegawai = b.id_pegawai
		LEFT JOIN mst_jabatan c ON a.jabatan = c.id
		LEFT JOIN perhitungan_tkd d ON a.id_pegawai = d.id_pegawai
		WHERE  (b.bulan='$bulan' AND b.tahun = '$tahun') AND a.status_kerja <> 2";


        $query = $this->db->query($sql);
        $row = $query->result();

        for ($a = 0; $a < count($row); $a++) {
            $this->Laporan_model->insertDataTKD($row[$a]);
        }


        $this->session->set_flashdata('info_update', '<div class="alert alert-success"><strong>Success!</strong> Data berhasil diupdate</div>');

        redirect('laporan/index');
    }



    function save_pot_thr()
    {

        $id_pegawai = $this->input->post('id_pegawai');
        $jmlah = $this->input->post('jmlah');
        $plus_min = $this->input->post('plus_min');

        for ($a = 0; $a < count($id_pegawai); $a++) {

            $data = array(
                'jmlah' => $jmlah[$a],
                'plus_min' => $plus_min[$a],
            );

            $this->db->where('id_pegawai', $id_pegawai[$a]);
            $this->db->update('pot_thr', $data);
        }

        echo 'sukses';
    }

    function potongan_thr()
    {
        $data['datalist'] = $this->Laporan_model->potongan_thr();
        $this->load->view('laporan/potongan_thr', $data);
    }
}
