<nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row ">
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center bg-primary">
        <a class="navbar-brand brand-logo" href="<?php echo base_url(); ?>dashboard/index"><img src="<?php echo base_url(); ?>assets/images/logo_puskes.png" alt="logo" /></a>
        <a class="navbar-brand brand-logo-mini" href="index.html"><img src="images/logo-mini.svg" alt="logo" /></a>
        <button class="navbar-toggler navbar-toggler text-white align-self-center d-none d-lg-flex" type="button" data-toggle="minimize">
            <i class="fa fa-bars"></i>
        </button>
    </div>

    <?php

    $nama = $this->session->userdata('nama');
    $nip = $this->session->userdata('nip');
    ?>
    <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end bg-primary">

        <ul class="navbar-nav navbar-nav-right">

            <li class="nav-item nav-profile dropdown">
                <a class="nav-link dropdown-toggle text-white  pl-0 pr-0" href="#" data-toggle="dropdown" id="profileDropdown">
                      <img src="<?php echo base_url(); ?>new_assets/images/avatar-female.png" alt="image">
                    <span class="nav-profile-name"><?php echo $nama; ?></span>
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
                    <a class="dropdown-item"  href="<?php echo base_url(); ?>admin/validator/change_password">
                        <i class="typcn typcn-cog text-primary"></i>
                       Change Password
                    </a>
                    <a href="<?php echo base_url(); ?>login/logout" class="dropdown-item">
                        <i class="typcn typcn-power text-primary"></i>
                        Logout
                    </a>
                </div>
            </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="typcn typcn-th-menu"></span>
        </button>
    </div>
</nav>
