<!DOCTYPE html>
<html lang="en">

<head>
    <?php $this->load->view('admin/layout/header'); ?>
    <style>
        .btn-mini{
            padding:5px 8px;
            font-size:12px;
        }

        .alert-info{
            display: none;
        }
        
        .closebtn {
            margin-left: 15px;
            color: darkgreen;
            font-weight: bold;
            float: right;
            font-size: 22px;
            line-height: 20px;
            cursor: pointer;
            transition: 0.3s;
        }

        .closebtn:hover {
        color: black;
        }
    </style>

</head>

<body>

    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->
        <?php $this->load->view('admin/layout/top-navbar'); ?>
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_settings-panel.html -->
            <?php $this->load->view('admin/layout/navbar'); ?>
            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">

                    <div class="row  mt-3">
                        <div class="col-xl-12 d-flex grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex flex-wrap justify-content-between">
                                        <h4 class="card-title mb-3">Datalist Pegawai </h4>
                                        <hr>
                                    </div>
                                 

                                    <?php 
                                        $id_puskesmas = $date_edit[0]->id_puskesmas;
                                        $ket = $date_edit[0]->ket;
                                        $jabatan = $date_edit[0]->jabatan;

                                        $puskesmas = $this->master_model->getNamaPuskesmas($id_puskesmas);

                                    ?>
                                    
                                    <table>
                                        <tr>
                                            <td width="200">Validator</td>
                                            <td width="30">:</td>
                                            <td><?php echo $date_edit[0]->nama;?></td>
                                        </tr>
                                        <tr>
                                            <td>Puskesmas</td>
                                            <td>:</td>
                                            <td><?php echo $puskesmas ;?></td>
                                        </tr>
                                    </table>
                                    <div class="row">
                                        <div class="col-12">


                                            <?php
                                            $id_validator_session = $this->session->userdata('id_validator_session');
                                            $id_validator = $this->session->userdata('id_user');
                                            $usergroup      = $this->session->userdata('usergroup');

                                            #print_array($this->session->userdata);
                                            $usergroup = $this->session->userdata('usergroup');
                                            $tahun     = $this->session->userdata('periode_tahun');
                                            $bulan     = $this->session->userdata('periode_bulan');
                                         
                                             $msg_info = $this->session->flashdata('msg');


                                            if ($msg_info <> '') {
                                                echo '<Br><Br><div class="alert alert-success">' . $msg_info . '</div>';
                                            }



                                            ?>



                                            <br>

                                            <form method="post" action="<?php echo base_url(); ?>admin/validator/remove_pegawai_from_list/<?php echo $date_edit[0]->id_validator.'/'.$this->uri->segment(5);?>">
                                            <button type="submit" class="btn btn-danger btn-sm float-right ml-2"><i class="fa fa-times"></i> Remove Pegawai</button>
                                            <a href="<?php echo base_url(); ?>admin/validator/list_pegawai_unvalidator/<?php echo $date_edit[0]->id_validator.'/'.$this->uri->segment(5);?>" class="btn btn-sm btn-success float-right"><i class="fa fa-plus"></i> Tambah List Pegawai</a>
                                           
                                            <div class="clearfix"></div>
                                            <br>
                                            <table class="table table-bordered table-sm">
                                                <thead>
                                                    <tr>
                                                        <th style="text-align:center">#</th>
                                                        <th>Nama</th>
                                                         <th style="text-align:center">
                                                            <input type= "checkbox" onclick= 'checkUncheck(this)'/> Check All<br/>
                                                        </th>

                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    <?php


                                                    $no = 0;
                                                    for ($i = 0; $i < count($data_pegawai); $i++) {

                                                        $id_pegawai =    $data_pegawai[$i]->id_pegawai;
                                                        $id_pegawai_ekin =    $data_pegawai[$i]->id_pegawai_ekin;

                                                      
                                                        $nama =    $data_pegawai[$i]->nama;
                                                        $nip                = $data_pegawai[$i]->NIP;
                                                        $newName             = upperCase($nama);
                                                      

                                                    ?>
                                                        <tr>
                                                            <td style="text-align:center"><?php echo ($no); ?></td>

                                                            <td class="sort-name">
                                                                <?php echo $newName; ?>
                                                            </td>

                                                            <td  style="text-align:center">
                                                                 <input type= "checkbox" name= "id_pegawai[]" class="id_pegawai" value= "<?php echo $id_pegawai;?>">
                                                            </td>



                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                            </form>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>


                </div>
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                <footer class="footer">
                    <div class="d-sm-flex justify-content-center justify-content-sm-between">
                        <span class="text-center text-sm-left d-block d-sm-inline-block">Copyright © <a href="https://www.bootstrapdash.com/" target="_blank">bootstrapdash.com</a> 2020</span>
                        <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Free <a href="https://www.bootstrapdash.com/" target="_blank">Bootstrap dashboard </a>templates from Bootstrapdash.com</span>
                    </div>
                </footer>
                <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <?php $this->load->view('admin/layout/footer_js'); ?>
 
    <script>

        function checkUncheck(checkBox) {

        get = document.getElementsByClassName('id_pegawai');

        for(var i=0; i<get.length; i++) {

        get[i].checked = checkBox.checked;}

        }


        $(document).ready(function(){
           

        });
      
    </script>
</body>

</html>