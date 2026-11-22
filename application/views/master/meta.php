  <!-- Required meta tags -->
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <!-- Favicon icon-->
  <link rel="shortcut icon" type="image/png" href="<?php echo base_url(); ?>assets/images/pavicon-petruk.png" />

  <!-- Core Css -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/main.css" />

  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/tabler-icons.css" />
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/datepicker.css" />
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/prettify.css" />
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/my_custom.css" />

  <link rel="stylesheet" href="https://cdn.datatables.net/2.0.3/css/dataTables.dataTables.css">


  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.0.1/css/buttons.dataTables.css">

  <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.bootstrap5.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">


  <title>Petruk Koja - Puskesmas Koja</title>

  <style>
    .text-success {
      color: #0fb877 !important;
    }
    body {
      font-family: 'Inter', sans-serif;
    }

     .text-darkblue {
      color: #1d3f72 !important;
    }
     .text-red {
      color: #cc2020 !important;
    }
    .flat-btn{
      border:none;
      border-radius: 2px;
      padding: 3px 10px;
      font-size: 11px;
       color: white;
       display: inline-block;
    }

    .text-gold {
      color: #a57e0b !important;
    }

    .bg-gold {
      background-color: #f7f2e6 !important;
    }
    .border-gold {
      border-color: #f0e8d0 !important;
    }

    .btn-info-absensi {
      background-color: #f36868;
      transition: ease-in-out 0.3s;
      color: white;
    }
      .btn-info-absensi:hover {
      background-color: #c24d4d;
      color: white;
    }

    .btn-light {
      background-color: #fcfbfb;
      transition: ease-in-out 0.3s;
      border: 1px solid #DDD;
      color: #333;
    }
     .btn-light:hover {
      background-color: #e9e5e5;
      border: 1px solid #d4d0d0;
      color: #333;
    }
    .btn-md{
      padding: 8px 15px;
      font-size: 14px;
    }

/* =========================================
   CUSTOM BUTTONS - PETRUK KOJA THEME (REVISED)
   ========================================= */

   .sidebar-nav ul .sidebar-item.selected > .sidebar-link.active, .sidebar-nav ul .sidebar-item.selected > .sidebar-link, .sidebar-nav ul .sidebar-item > .sidebar-link.active {
    background-color: #fcf4de !important;
    color: #a57e0b !important;
}

.sidebar-nav ul .sidebar-item .first-level .sidebar-item .sidebar-link.active {
  background-color: transparent !important;
  color:#a57e0b !important;
}

      /* 1. Primary (Classic Navy Blue - dari warna Info sebelumnya) */
      .btn-primary {
        background-color: #1D5B9E !important;
        border-color: #1D5B9E !important;
        color: #ffffff !important;
        transition: all 0.3s ease-in-out;
      }
      .btn-primary:hover,
      .btn-primary:focus {
        background-color: #15457A !important;
        border-color: #15457A !important;
        color: #ffffff !important;
      }

      /* 2. Info (Tailwind Sky-500) */
      .btn-info {
        background-color: #0EA5E9 !important;
        border-color: #0EA5E9 !important;
        color: #ffffff !important;
        transition: all 0.3s ease-in-out;
      }
      .btn-info:hover,
      .btn-info:focus {
        background-color: #0284C7 !important; /* Setara sky-600 untuk efek hover */
        border-color: #0284C7 !important;
        color: #ffffff !important;
      }

      /* 3. Secondary (Teal Emerald - tetap mengambil identitas tulisan KOJA) */
      .btn-secondary {
        background-color: #f7fafc !important;
        border-color: #eff4f6 !important;
        color: #333 !important;
        transition: all 0.3s ease-in-out;
      }
      .btn-secondary:hover,
      .btn-secondary:focus {
        background-color: #eff4f6 !important;
        border-color: #e4e9ed !important;
        color: #333 !important;
      }

      /* 4. Success (Fresh Leaf Green) */
      .btn-success {
        background-color: #2E8B57 !important;
        border-color: #2E8B57 !important;
        color: #ffffff !important;
        transition: all 0.3s ease-in-out;
      }
      .btn-success:hover,
      .btn-success:focus {
        background-color: #236B43 !important;
        border-color: #236B43 !important;
        color: #ffffff !important;
      }

      /* 5. Warning (Amber Gold) */
      .btn-warning {
        background-color: #D99B26 !important;
        border-color: #D99B26 !important;
        color: #ffffff !important;
        transition: all 0.3s ease-in-out;
      }
      .btn-warning:hover,
      .btn-warning:focus {
        background-color: #B8811B !important;
        border-color: #B8811B !important;
        color: #ffffff !important;
      }

      /* 6. Danger (Crimson Red) */
      .btn-danger {
        background-color: #C83737 !important;
        border-color: #C83737 !important;
        color: #ffffff !important;
        transition: all 0.3s ease-in-out;
      }
      .btn-danger:hover,
      .btn-danger:focus {
        background-color: #A32929 !important;
        border-color: #A32929 !important;
        color: #ffffff !important;
      }

      /* 7. Light / Netral (Untuk tombol Batal/Kembali) */
      .btn-light {
        background-color: #EFEEEE !important;
        border: 1px solid #e9e5e5 !important;
        color: #333333 !important;
        transition: all 0.3s ease-in-out;
      }
      .btn-light:hover,
      .btn-light:focus {
        background-color: #e2e0e0 !important;
        border: 1px solid #d6d3d3 !important;
        color: #333333 !important;
      }


      /* =========================================
   CUSTOM TABS - PETRUK KOJA THEME
   ========================================= */

/* Garis bawah wadah utama tab */
.nav-tabs {
  border-bottom: 2px solid #E2E8F0 !important;
  gap: 4px;
}

/* Gaya default item tab (tidak aktif) */
.nav-tabs .nav-link {
  color: #64748B !important;
  background-color: transparent !important;
  border: none !important;
  border-bottom: 3px solid transparent !important;
  font-weight: 500;
  padding: 10px 18px;
  transition: all 0.25s ease-in-out;
}

/* Efek saat kursor diarahkan (hover) */
.nav-tabs .nav-link:hover {
  color: #1D5B9E !important;
  background-color: #F1F5F9 !important;
  border-bottom: 3px solid #93C5FD !important;
  border-top-left-radius: 6px;
  border-top-right-radius: 6px;
}

/* Gaya tab yang sedang aktif */
.nav-tabs .nav-link.active,
.nav-tabs .nav-item.show .nav-link {
  color: #1D5B9E !important;
  background-color: #EFF6FF !important; /* Biru sangat lembut agar kontras */
  border: none !important;
  border-bottom: 3px solid #1D5B9E !important; /* Garis aktif Classic Navy Blue */
  font-weight: 600;
  border-top-left-radius: 6px;
  border-top-right-radius: 6px;
}


  </style>