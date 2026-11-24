     <!-- partial:partials/_sidebar.html -->
     <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">

        <?php
                    $cont = $this->uri->segment(1);
                    for($a=0; $a < count($menu); $a++)
                    {
                        $menu_id = $menu[$a]->menu_id;
                        $menu_name = $menu[$a]->menu_name;
                        $menu_link = $menu[$a]->menu_link;
                        $menu_icon = $menu[$a]->menu_icon;

                        $expl = explode("/", $menu_link);
                        $link_menu = $expl[0];



                        echo '
                         <li class="nav-item">
                            <a class="nav-link" href="'.base_url().$menu_link.'">
                             <i class="'.$menu_icon.'"></i> &nbsp;
                             <span class="menu-title"> '.$menu_name.'</span>
                            </a>
                        </li>';


                    }
        ?>
        </ul>
      </nav>
