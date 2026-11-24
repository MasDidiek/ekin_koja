<!doctype html>
<html lang="en">

<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- Bootstrap CSS -->

	<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
	<style>
		.num_percent {
			font-size: 30px;
			font-weight: bold;
		}

		table {
			border-collapse: collapse;
			width: 100%;
		}

		table tr th {
			border: 1px solid #CCC;
			padding: 5px;
			font-family: Arial, Helvetica, sans-serif;
			font-size: 12px;
		}

		table tr td {
			border: 1px solid #CCC;
			padding: 5px;
			font-family: Arial, Helvetica, sans-serif;
			font-size: 12px;
		}
	</style>
	<title>e-kinerja Cilincing | Data Absensi</title>
</head>

<body class="bg-light">


<?php
				$tahun     = $this->session->userdata('periode_tahun');
				$bulan     = $this->session->userdata('periode_bulan');
				?>


	<div style="width: 100%; border:1px solid #CCC; padding:20px; margin:10px auto">
		<div class="row">
			<div class="col-sm-12">
				<h3>Periode : <strong><?php echo getBulan($bulan);?> 2022</strong></h3>
			</div>


			<div class="col-sm-12">





				<table id="data-table-export" class="table table-sm table-striped">
					<thead>
						<tr>
							<th style="text-align:center" width="20">#</th>
							<th style="text-align:center">Nama</th>
							<th style="text-align:center">Jabatan</th>
							<th style="text-align:center">NPWP</th>
							<th style="text-align:center">TKD Pokok</th>
							<th style="text-align:center" width="50">Capaian</th>
							<th style="text-align:center">TKD Brutto</th>
							<th style="text-align:center">PPH 21</th>
							<th style="text-align:center">BPJS Kesehatan 2%</th>
							<th style="text-align:center">Jamsostek 3%</th>
							<th style="text-align:center">Jumlah Diterima</th>
							<th style="text-align:center">No Rekening</th>


						</tr>
					</thead>

					<tbody>
						<?php

						for ($a = 0; $a < count($data_pegawai); $a++) {

							$id_pegawai = $data_pegawai[$a]->id_pegawai;
							$nama = $data_pegawai[$a]->nama;
							$npwp       = $data_pegawai[$a]->npwp;
							$no_rekening   = $data_pegawai[$a]->no_rekening;
							$jabatan = $data_pegawai[$a]->jabatan;
							$gaji_pokok   = $data_pegawai[$a]->gaji_pokok;
							$pengali = $data_pegawai[$a]->pengali;
							$tgl_masuk = $data_pegawai[$a]->tgl_masuk;

							$tkd_pokok = $gaji_pokok * $pengali;

							$pph21    = $data_pegawai[$a]->pph21;
							$bpjs     = $data_pegawai[$a]->bpjs;
							$bpjs_tk  = $data_pegawai[$a]->bpjs_tk;

							$totalCapaian = $this->Laporan_model->getTotalCapaian($id_pegawai, $bulan, $tahun);
							$tkd_bruto    = ($tkd_pokok * $totalCapaian) / 100;

							//echo strtotime($tgl_masuk);

							if (strtotime($tgl_masuk) < strtotime('-120 days')) {



								$isPegawaiBaru = '';
							} else {
								// kurang dari 3 bulan / pegawi baru
								$isPegawaiBaru = ' Kurang dari 3 bulan ' . $tgl_masuk;
								$tkd_bruto = $tkd_bruto * 0.75;
							}


							if (strtotime($tgl_masuk) > strtotime('-30 days')) {
								$isPegawaiBaru = ' Kurang dari 1 bulan ' . $tgl_masuk;
							}

							$color = "color: green";

							if ($totalCapaian < 95) {
								$color = "color: orange";
							}

							if ($totalCapaian < 90) {
								$color = "color: red";
							}


							$potongan     = $pph21 + $bpjs + $bpjs_tk;
							$thp          = $tkd_bruto - $potongan;

							// print_array($dataCapaian);
							echo '
                      <tr>
                         <td>' . ($a + 1) . '</td>
                         <td>' . strtoupper($nama) . '</td>
                         <td>' . $jabatan . '</td>
						 <td style="text-align:right !important">`' . $npwp . '</td>
                         <td style="text-align:right !important">' . $tkd_pokok . '</td>
                         <td style="text-align:center; font-weight:bold; ' . $color . '"> ' . str_replace(".", ",", $totalCapaian) . '</td>
                         <td style="text-align:right; font-weight:bold">' . $tkd_bruto . '</td>
                         <td style="text-align:right">' . $pph21. '</td>
                         <td style="text-align:right">' . $bpjs . '</td>
                         <td style="text-align:right">' . $bpjs_tk . '</td>
                         <td style="text-align:right; font-weight:bold">' . $thp . '</td>

                         <td>`' . $no_rekening . '</td>
                        
                      </tr>';
						}
						?>


					</tbody>
				</table>

			</div>


		</div>

	</div>

	<!--row-->
</body>

<!-- Option 1: Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</html>