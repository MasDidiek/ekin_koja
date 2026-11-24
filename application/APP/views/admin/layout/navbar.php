<div class="theme-setting-wrapper">
    <div id="settings-trigger"><i class="typcn typcn-cog-outline"></i></div>
    <div id="theme-settings" class="settings-panel">
        <i class="settings-close typcn typcn-delete-outline"></i>
        <p class="settings-heading">SIDEBAR SKINS</p>
        <div class="sidebar-bg-options" id="sidebar-light-theme">
            <div class="img-ss rounded-circle bg-light border mr-3"></div>
            Light
        </div>
        <div class="sidebar-bg-options selected" id="sidebar-dark-theme">
            <div class="img-ss rounded-circle bg-dark border mr-3"></div>
            Dark
        </div>
        <p class="settings-heading mt-2">HEADER SKINS</p>
        <div class="color-tiles mx-0 px-4">
            <div class="tiles success"></div>
            <div class="tiles warning"></div>
            <div class="tiles danger"></div>
            <div class="tiles primary"></div>
            <div class="tiles info"></div>
            <div class="tiles dark"></div>
            <div class="tiles default border"></div>
        </div>
    </div>
</div>

<?php

$nama = $this->session->userdata('nama');
$nip = $this->session->userdata('nip');
?>
<!-- partial -->
<!-- partial:partials/_sidebar.html -->
<nav class="sidebar sidebar-offcanvas " id="sidebar">
    <ul class="nav">
        <li class="nav-item" style="background-color: #3e5871;">
            <div class="d-flex sidebar-profile">
                <div class="sidebar-profile-image">
                    <img src="<?php echo base_url(); ?>new_assets/images/avatar-female.png" alt="image">
                    <span class="sidebar-status-indicator"></span>
                </div>
                <div class="sidebar-profile-name">
                    <p class="sidebar-name">
                        <?php echo $nama; ?>
                    </p>
                    <p class="sidebar-designation">
                        <?php echo $nip; ?>
                    </p>
                </div>
            </div>
            <!-- <div class="nav-search">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Type to search..." aria-label="search" aria-describedby="search">
                    <div class="input-group-append">
                        <span class="input-group-text" id="search">
                            <i class="typcn typcn-zoom"></i>
                        </span>
                    </div>
                </div>
            </div> -->

        </li>


        <?php
        $menu = array('Dashboard', 'Penilaian Kinerja', 'Capaian Kinerja', 'Listing TKD', 'Absensi', 'Data Pegawai', 'Data Cuti', 'Validator');
        $controller = array('dashboard', 'admin/penilaian_kinerja', 'admin/capaian_kinerja', 'admin/listing_tkd', 'admin/absensi', 'admin/data_pegawai', 'cuti', 'admin/validator');
        $icon = array('fa fa-home', 'fa fa-check-square', 'fa fa-area-chart', 'fa fa-file-text-o', 'fa fa-calendar', 'fa fa-users', 'fa fa-calendar-times-o', 'fa fa-id-card');
        #print_array($this->session->userdata);
        for ($i = 0; $i < count($menu); $i++) {
            echo '
                           <li class="nav-item">
                               <a class="nav-link" href="' . base_url() . '' . $controller[$i] . '">
                                   <i class="' . $icon[$i] . '"></i>
                                   <span class="menu-title" style="margin-left:10px">' . $menu[$i] . '</span>
                               </a>
                           </li> ';
        }

        ?>


    </ul>
    <!-- <ul class="sidebar-legend">
        <li>
            <p class="sidebar-menu-title">Category</p>
        </li>
        <li class="nav-item"><a href="#" class="nav-link">#Sales</a></li>
        <li class="nav-item"><a href="#" class="nav-link">#Marketing</a></li>
        <li class="nav-item"><a href="#" class="nav-link">#Growth</a></li>
    </ul> -->
</nav>
