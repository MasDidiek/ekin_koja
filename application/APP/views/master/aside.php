<aside class="navbar navbar-vertical navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <h1 class="navbar-brand navbar-brand-autodark">
            <a href="<?php echo base_url(); ?>dashboard/index">
              Ekinerja
            </a>
        </h1>

        <?php
        //print_array($this->session->userdata);
        $username = $this->session->userdata('nama');
        $nip = $this->session->userdata('nip');
        $photo_profile = $this->session->userdata('photo_profile');

        if ($photo_profile == '') {
            $pp = 'user.png';
        } else {
            $pp = $photo_profile;
        }



        ?>
        <div>

            <div class="nav-item dropdown" style="margin: 20px 0;">
                <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
                    <span class="avatar" style="background-image: url(<?php echo base_url(); ?>uploads/photo/<?php echo $pp; ?>)"></span>
                    <div class="d-none d-xl-block">
                        <div class="d-none d-xl-block">
                            <div><?php echo $username; ?> &nbsp; &nbsp; <i class="fa fa-caret-down"></i></div>
                            <div class="mt-1 small text-muted"><?php echo $nip; ?> </div>
                        </div>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <a href="<?php echo base_url(); ?>profile/my_profile" class="dropdown-item">Profile & account</a>
                    <a href="<?php echo base_url(); ?>" class="dropdown-item">Change Password</a>
                    <div class="dropdown-divider"></div>
                    <a href="<?php echo base_url(); ?>login/logout" class="dropdown-item">Logout</a>
                </div>
            </div>
        </div>


        <div class="collapse navbar-collapse" id="navbar-menu">
            <ul class="navbar-nav pt-lg-3">
                <?php

                $cont = $this->uri->segment(1);

                for ($a = 0; $a < count($menu); $a++) {
                    $menu_id = $menu[$a]->menu_id;
                    $menu_name = $menu[$a]->menu_name;
                    $menu_link = $menu[$a]->menu_link;
                    $menu_icon = $menu[$a]->menu_icon;

                    $expl = explode("/", $menu_link);
                    $link_menu = $expl[0];

                    if ($cont == $link_menu) {
                        $class = 'pure-menu-selected';
                    } else {
                        $class = '';
                    }

                    echo '
                           <li class="nav-item">
                               <a class="nav-link" href="' . base_url() . $menu_link . '">
                               <i class="' . $menu_icon . '"></i> &nbsp; &nbsp;
                                   <span class="nav-link-title">
                                   ' . $menu_name . '
                                   </span>
                               </a>
                           </li> ';
                }

                ?>



            </ul>
        </div>
    </div>
</aside>
