<meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title>Ekinerja - Puskesmas Cilincing</title>
    <meta name="msapplication-TileColor" content=""/>
    <meta name="theme-color" content=""/>
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent"/>
    <meta name="apple-mobile-web-app-capable" content="yes"/>
    <meta name="mobile-web-app-capable" content="yes"/>
    <meta name="HandheldFriendly" content="True"/>
    <meta name="MobileOptimized" content="320"/>
    <link rel="icon" href="./favicon.ico" type="image/x-icon"/>
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/images/pavicon-ekin.png" type="image/x-icon"/>
    <meta name="description" content="Ekinerja puskesmas Cilincing adalah aplikasi untuk melakukan penginputan dan penilaian kinerja pegawai Non PNS di Puskesmas"/>
    <meta name="twitter:site" content="@tabler_ui">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="Ekinerja Puskesmas Cilincing">
    <meta name="twitter:description" content="Ekinerja puskesmas Cilincing adalah aplikasi untuk melakukan penginputan dan penilaian kinerja pegawai Non PNS di Puskesmas">
    <meta property="og:image:width" content="1280">
    <meta property="og:image:height" content="640">
    <meta property="og:site_name" content="Ekinerja Puskesmas Cilincing">
    <meta property="og:type" content="object">
    <meta property="og:title" content="Ekinerja Puskesmas Cilincing.">
    <meta property="og:description" content="Ekinerja puskesmas Cilincing adalah aplikasi untuk melakukan penginputan dan penilaian kinerja pegawai Non PNS di Puskesmas">
    <!-- CSS files -->
    <link href="<?php echo CSS_PATH;?>tabler.min.css?1685973381" rel="stylesheet"/>
    <link href="<?php echo CSS_PATH;?>tabler-flags.min.css?1685973381" rel="stylesheet"/>
    <link href="<?php echo CSS_PATH;?>tabler-payments.min.css?1685973381" rel="stylesheet"/>
    <link href="<?php echo CSS_PATH;?>tabler-vendors.min.css?1685973381" rel="stylesheet"/>
    <link href="<?php echo CSS_PATH;?>demo.min.css?1685973381" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
      @import url('https://rsms.me/inter/inter.css');
      :root {
      	--tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
      }
      body {
      	font-feature-settings: "cv03", "cv04", "cv11";
      }
      .nav-link{
        color:#EEE !important;
      }
      .nav-item, .nav-link-title{
        color:#bdc2c8;
      }

      .nav-item:hover, .nav-link-title:hover{
        color:#EEE;
      }


      /* #toast {
          visibility: hidden;
            background-color: #FFF;
            color: #ad460a;
            text-align: left;
            border-radius: 2px;
            position: fixed;
            z-index: 1;
            left: 38%; right:0;
            top: 130px;
            font-size: 17px;
            white-space: nowrap;
            border-radius:10px;
            box-shadow: 13px 21px 22px -12px rgba(138,138,138,0.53);
            -webkit-box-shadow: 13px 21px 22px -12px rgba(138,138,138,0.53);
            -moz-box-shadow: 13px 21px 22px -12px rgba(138,138,138,0.53);
            max-width: 550px;
            height: 150px;
      
            visibility: hidden;
      
      } */

      .alert-danger{
        background: #fdf1f1;
          color:#d73838
      }

        .alert-warning{
          background: #fcf7ef;
            color:#d7840b
        }

        .alert-success{
            background: #f3fdf4;
            color:#17691f
        }
        .font-sm{
            font-size:12px;
        }

      
        .border-bottom-info{
          border-bottom:5px solid #1da1f2;
        }
        
        .border-left-info{
          border-left:4px solid #1fa9d6;
        }
        

        .border-left-green{
          border-left:4px solid #3ab77a;
        }
        
        .border-left-blue{
          border-left:4px solid #5198c7;
        }

        .border-left-orange{
          border-left:4px solid #f6872e;
        }
        .tab-button{
            margin: 2px 20px;
            padding:5px 10px;
            font-size: 14px;
            border: 1px solid #DDD;
            border-radius: 3px;
            color: #333;
        }

        .tab-button:hover{
            text-decoration: none;
            color: #f6995f;
            border: 1px solid #f6995f;
        }
        .tab-active{
            color: #d3360f;
            border: 1px solid #f6995f;
        }



      #toast {
        visibility: hidden;
        color: #FFF;
        text-align: left;
        border-radius: 2px;
        position: absolute;
        z-index: 1;
        right: 20px;
        top: 50px;
        font-size: 14px;
        white-space: nowrap;
        border-radius:1px;
        width: 350px;
      }


      #toast-confirm{
        visibility: hidden;
            background-color: #FFF;
            color: #ad460a;
            text-align: left;
            border-radius: 2px;
            position: fixed;
            z-index: 1;
            left: 38%; right:0;
            top: 130px;
            font-size: 17px;
            white-space: nowrap;
            border-radius:10px;
            box-shadow: 13px 21px 22px -12px rgba(138,138,138,0.53);
            -webkit-box-shadow: 13px 21px 22px -12px rgba(138,138,138,0.53);
            -moz-box-shadow: 13px 21px 22px -12px rgba(138,138,138,0.53);
            max-width: 550px;
            height: 200px;
            visibility: hidden;
      }

  

      .toast-success{
        background-color: #4caf50 !important;
        color: #FFF;
 

      }

  
      .toast-warning{
        border-left:15px solid #f8aa0e;
        border-bottom:1px solid #f8aa0e;
      }

      
      .toast-danger{
        background-color: #eb3645 !important;
        color: #FFF;
      }

      .toast-info{
        border-left:15px solid #2fa2e0;
        border-bottom:1px solid #2fa2e0;
        color:#2fa2e0
      }


      .icon-toast{
          color: #FFF;
          overflow: hidden;
          white-space: nowrap;
          padding:20px;
          width:80px;
          float:left;
          font-size: 30px;
      }

      #toast #desc{
          color: #FFF;
          padding: 16px;
          overflow: hidden;
          white-space: nowrap;
          float:left;
      }

      #toast.show {
        visibility: visible;
        -webkit-animation: fadein 0.8s, expand 0.8s 0.8s,stay 3s 1s, shrink 0.8s 2s, fadeout 0.8s 2.5s;
        animation: fadein 0.8s, expand 0.8s 0.8s,stay 3s 1s, shrink 0.8s 4s, fadeout 0.8s 7.5s;
      }


      
      #toast-confirm.show {
        visibility: visible;
        -webkit-animation: fadein 0.8s, expand 0.8s 0.8s,stay 3s 1s, shrink 0.8s 2s, fadeout 0.8s 2.5s;
        animation: fadein 0.8s, expand 0.8s 0.8s,stay 3s 1s, shrink 0.8s 4s, fadeout 0.8s 7.5s;
      }



      @-webkit-keyframes fadein {
      from {top: 0; opacity: 0;} 
      to {top: 50px; opacity: 1;}
      }

      @keyframes fadein {
      from {top: 0; opacity: 0;}
      to {top: 50px; opacity: 1;}
      }

      @-webkit-keyframes expand {
      from {min-width: 50px} 
      to {min-width: 350px}
      }

      @keyframes expand {
      from {min-width: 50px}
      to {min-width: 350px}
      }
      @-webkit-keyframes stay {
      from {min-width: 350px} 
      to {min-width: 350px}
      }

      @keyframes stay {
      from {min-width: 350px}
      to {min-width: 350px}
      }
      @-webkit-keyframes shrink {
      from {min-width: 350px;} 
      to {min-width: 50px;}
      }

      @keyframes shrink {
      from {min-width: 350px;} 
      to {min-width: 50px;}
      }

      @-webkit-keyframes fadeout {
      from {top: 130px; opacity: 1;} 
      to {top: 0px; opacity: 0;}
      }

      @keyframes fadeout {
      from {top: 130px; opacity: 1;}
      to {top: 0px; opacity: 0;}
      }

    </style>