<aside id="left-panel" class="left-panel">
    <nav class="navbar navbar-expand-sm navbar-default">

        <div id="main-menu" class="main-menu collapse navbar-collapse">
            <ul class="nav navbar-nav">


                <?php
                $cont = $this->uri->segment(1);
                for ($a = 0; $a < count($menu); $a++) {
                    $menu_id = $menu[$a]->menu_id;
                    $menu_name = $menu[$a]->menu_name;
                    $menu_link = $menu[$a]->menu_link;
                    $menu_icon = $menu[$a]->menu_icon;

                    $expl = explode("/", $menu_link);
                    $link_menu = $expl[0];



                    echo '
                                <li>
                                 <a href="' . base_url() . $menu_link . '"><i class="' . $menu_icon . '"></i> ' . $menu_name . ' </a>
                                </li>';
                }
                ?>




            </ul>
        </div><!-- /.navbar-collapse -->
    </nav>
</aside><!-- /#left-panel -->