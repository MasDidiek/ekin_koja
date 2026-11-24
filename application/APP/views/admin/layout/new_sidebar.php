<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

<!-- ! Hide app brand if navbar-full -->
<div class="app-brand demo">
    <a href="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template-free/demo" class="app-brand-link">
        <span class="app-brand-logo demo">

        </span>
        <span class="app-brand-text demo menu-text fw-bold ms-2">ekinerja</span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-autod-block d-xl-none">
    <i class="fa fa-home"></i> 
    </a>
</div>

<?php
        $controller = $this->uri->segment(2);

        

?>
<div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <li class="menu-item <?php echo  ($controller =='home') ? "active" : "";?>">
            <a href="<?php echo base_url();?>home/index" class="menu-link">
                <i class="fa fa-home"></i> &nbsp;  &nbsp; <div>Dashboard</div>
            </a>
        </li>
        
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Pages</span>
        </li>


        <li class="menu-item <?php echo  ($controller =='presensi') ? "active" : "";?>">
        <a href="<?php echo base_url();?>admin/presensi" class="menu-link">
                <i class="fa fa-calendar"></i> &nbsp; &nbsp;  <div>Absensi</div>
            </a>
        </li>

    
        <li class="menu-item <?php echo  ($controller =='penilaian_kinerja') ? "active" : "";?>">
        <a href="<?php echo base_url();?>admin/penilaian_kinerja" class="menu-link">
                <i class="fa fa-edit"></i> &nbsp; &nbsp;  <div>Penilaian Kinerja</div>
            </a>
        </li>


        
        <li class="menu-item ">
        <a href="<?php echo base_url();?>admin/capaian_kinerja" class="menu-link">
                <i class="fa fa-dashboard"></i> &nbsp; &nbsp;  <div>Capaian Kinerja</div>
            </a>
        </li>

        <li class="menu-item <?php echo  ($controller =='data_pegawai') ? "active" : "";?>">
        <a href="<?php echo base_url();?>admin/data_pegawai" class="menu-link">
                <i class="fa fa-users"></i> &nbsp; &nbsp;  <div>Data Pegawai</div>
            </a>
        </li>

        <li class="menu-item <?php echo  ($controller =='data_gaji_pegawai') ? "active" : "";?>">
        <a href="<?php echo base_url();?>admin/data_gaji_pegawai" class="menu-link">
                <i class="fa fa-money"></i> &nbsp;  &nbsp;  <div>Data Gaji Pegawai</div>
            </a>
        </li>
                
        <li class="menu-item <?php echo  ($controller =='listing_tkd') ? "active" : "";?> ">
        <a href="<?php echo base_url();?>admin/listing_tkd" class="menu-link">
                <i class="fa fa-list"></i> &nbsp; &nbsp; <div>Listing TKD</div>
            </a>
        </li>
    </ul>

</aside>