<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Ekinerja | Capaian Kinerja Pegawai</title>
    <!-- CSS files -->
    <link href="<?php echo CSS_PATH; ?>tabler.min.css" rel="stylesheet" />
    <link href="<?php echo CSS_PATH; ?>tabler-flags.min.css" rel="stylesheet" />
    <link href="<?php echo CSS_PATH; ?>tabler-payments.min.css" rel="stylesheet" />
    <link href="<?php echo CSS_PATH; ?>tabler-vendors.min.css" rel="stylesheet" />
    <link href="<?php echo CSS_PATH; ?>demo.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lykmapipo/themify-icons@0.1.2/css/themify-icons.css">

    <link rel="stylesheet" href="<?php echo base_url(); ?>new_assets/css/lib/datatable/dataTables.bootstrap.min.css">

    <style>
        .table-custom {
            width: 100%;
            margin: 10px 0;
            border-collapse: collapse;
        }

        .table-custom tr th {
            padding: 5px;
            border-top: 1px solid #DDD;
            border-right: 1px solid #DDD;
            background-color: ghostwhite;
            border-bottom: 1px solid #DDD;

        }

        .table-custom tr td {
            padding: 5px;
            border-bottom: 1px solid #DDD;
            border-right: 1px solid #DDD;
        }

        .nav-link {
            font-size: 15px;
        }

        .badge-success {
            background-color: dodgerblue;
        }
    </style>

</head>

<body class=" layout-fluid">
    <div class="page">
        <aside class="navbar navbar-vertical navbar-expand-lg navbar-dark">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <h1 class="navbar-brand navbar-brand-autodark">
                    <a href="<?php echo base_url(); ?>dashboard/index">
                        <img src="https://puskesmascilincing.id/ekin/assets/images/logo-ekin-baru.png" alt="Logo">
                    </a>
                </h1>

                <?php
                // print_array($this->session->userdata);
                $username = $this->session->userdata('nama');
                $nip = $this->session->userdata('nip');

                ?>

                <div class="nav-item dropdown my-2" style="background-color:#333 ;">
                    <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
                        <span class="avatar avatar-sm" style="background-image: url(./static/avatars/000m.jpg)"></span>
                        <div class="d-none d-xl-block ps-2">
                            <div><?php echo $username; ?></div>
                            <div class="mt-1 small text-muted"><?php echo $nip; ?> </div>
                        </div>
                        <i class="fa fa-caret-down"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <a href="#" class="dropdown-item">Profile & account</a>
                        <a href="#" class="dropdown-item">Feedback</a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">Logout</a>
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
        <div class="page-wrapper">
            <div class="container-xl">
                <!-- Page title -->
                <div class="page-header d-print-none">
                    <div class="row g-2 align-items-center">
                        <div class="col">
                            <!-- Page pre-title -->
                            <div class="page-pretitle">
                                Overview
                            </div>
                            <h2 class="page-title">
                                <?php echo $title_page; ?>
                            </h2>
                        </div>
                        <!-- Page title actions -->

                    </div>
                </div>
            </div>
            <?php

            $this->load->view($page);
            ?>
            <footer class="footer footer-transparent d-print-none">
                <div class="container-xl">
                    <div class="row text-center align-items-center flex-row-reverse">
                        <div class="col-lg-auto ms-lg-auto">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item"><a href="./docs/index.html" class="link-secondary">Documentation</a></li>
                                <li class="list-inline-item"><a href="./license.html" class="link-secondary">License</a></li>
                                <li class="list-inline-item"><a href="https://github.com/tabler/tabler" target="_blank" class="link-secondary" rel="noopener">Source code</a></li>
                                <li class="list-inline-item">
                                    <a href="https://github.com/sponsors/codecalm" target="_blank" class="link-secondary" rel="noopener">
                                        <!-- Download SVG icon from http://tabler-icons.io/i/heart -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-pink icon-filled icon-inline" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M19.5 13.572l-7.5 7.428l-7.5 -7.428m0 0a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" />
                                        </svg>
                                        Sponsor
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item">
                                    Copyright &copy; 2022
                                    <a href="." class="link-secondary">Tabler</a>.
                                    All rights reserved.
                                </li>
                                <li class="list-inline-item">
                                    <a href="./changelog.html" class="link-secondary" rel="noopener">
                                        v1.0.0-beta10
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Libs JS -->
    <script src="<?php echo base_url(); ?>assets/tabler/dist/libs/list.js/dist/list.min.js" defer></script>
    <!-- Tabler Core -->
    <script src="<?php echo DIST_PATH; ?>js/tabler.min.js" defer></script>
    <script src="<?php echo DIST_PATH; ?>js/demo.min.js" defer></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const list = new List('table-default', {
                sortClass: 'table-sort',
                listClass: 'table-tbody',
                valueNames: ['sort-name', 'sort-type', 'sort-city', 'sort-score', 'sort-no',

                    {
                        attr: 'data-date',
                        name: 'sort-date'
                    },
                    {
                        attr: 'data-progress',
                        name: 'sort-progress'
                    },

                    'sort-quantity'
                ]
            });


        })
    </script>


</body>

</html>