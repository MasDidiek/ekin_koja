<nav class="pcoded-navbar  ">
    <div class="navbar-wrapper  ">
        <div class="navbar-content scroll-div ">


        <?php
            print_array($this->session->userdata);
            //
            $nama_user = $this->session->userdata('nama');
            $nip = $this->session->userdata('nip');
        ?>
            <div class="">
                <div class="main-menu-header">
                    <img class="img-radius" src="<?php echo base_url(); ?>assets/images/user/avatar-2.jpg" alt="User-Profile-Image">
                    <div class="user-details">
                        <span><?php echo $nama_user ;?></span>
                        <div id="more-details"><?php echo $nip ;?><i class="fa fa-chevron-down m-l-5"></i></div>
                    </div>
                </div>
                <div class="collapse" id="nav-user-link">
                    <ul class="list-unstyled">
                        <li class="list-group-item"><a href="user-profile.html"><i class="feather icon-user m-r-5"></i>View Profile</a></li>
                        <li class="list-group-item"><a href="#!"><i class="feather icon-settings m-r-5"></i>Settings</a></li>
                        <li class="list-group-item"><a href="auth-normal-sign-in.html"><i class="feather icon-log-out m-r-5"></i>Logout</a></li>
                    </ul>
                </div>
            </div>

            <ul class="nav pcoded-inner-navbar ">
                <li class="nav-item pcoded-menu-caption">
                    <label>Navigation</label>
                </li>
                <li class="nav-item">
                    <a href="<?php echo base_url('home/index'); ?>" class="nav-link "><span class="pcoded-micon"><i class="feather icon-home"></i></span>
                        <span class="pcoded-mtext">Dashboard</span></a>
                </li>

                <li class="nav-item pcoded-menu-caption">
                    <label>Forms &amp; table</label>
                </li>

                <li class="nav-item">
                    <a href="<?php echo base_url('admin/penilaian_kinerja/index'); ?>" class="nav-link ">
                        <span class="pcoded-micon"><i class="feather icon-users"></i></span>
                        <span class="pcoded-mtext">Penilaian Kinerja</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?php echo base_url('admin/capaian_kinerja/index'); ?>" class="nav-link ">
                        <span class="pcoded-micon"><i class="feather icon-users"></i></span>
                        <span class="pcoded-mtext">Capaian Kinerja</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?php echo base_url('admin/listing_tkd/index'); ?>" class="nav-link ">
                        <span class="pcoded-micon"><i class="feather icon-users"></i></span>
                        <span class="pcoded-mtext">Listing TKD</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo base_url('admin/absensi/index'); ?>" class="nav-link ">
                        <span class="pcoded-micon"><i class="feather icon-file-text"></i></span>
                        <span class="pcoded-mtext">Absensi</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo base_url('admin/data_pegawai/index'); ?>" class="nav-link ">
                        <span class="pcoded-micon"><i class="feather icon-users"></i></span>
                        <span class="pcoded-mtext">Data Pegawai</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?php echo base_url('cuti/index'); ?>" class="nav-link ">
                        <span class="pcoded-micon"><i class="feather icon-pie-chart"></i></span>
                        <span class="pcoded-mtext">Data Cuti</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?php echo base_url('admin/hari_kerja/index'); ?>" class="nav-link ">
                        <span class="pcoded-micon"><i class="feather icon-users"></i></span>
                        <span class="pcoded-mtext">Hari Kerja</span>
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>
