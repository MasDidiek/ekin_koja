<!DOCTYPE html>
<html>
  <head>
    <title>Ekinerj Cilincing</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap -->
    <link href="<?php echo EKIN_ASSETS;?>bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <!-- styles -->
    <link href="<?php echo EKIN_ASSETS;?>css/styles.css" rel="stylesheet">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->
  </head>
  <body class="login-bg">
    <div class="header">
       <div class="container">
          <div class="row">
             <div class="col-md-12">
                <!-- Logo -->
                <div class="logo">
                   
                </div>
             </div>
          </div>
       </div>
  </div>

  <div class="page-content container">
    <div class="row">
      <div class="col-md-4 col-md-offset-4">
        <div class="login-wrapper">
              <div class="box">
                  <div class="content-wrap">
                      <h6>E-KINERJA</h6>
                      <div class="social">
                             <h4>PUSKESMAS KEC. CILINCING </h4>
                              <div class="division">
                                
                                  <span><b>LOGIN</b></span>
                                 
                              </div>
                          </div>
                    <form action="<?php echo EKIN; ?>Login/do_login" method="post">
                      <input class="form-control" name="idpegawai" type="text" required="required" placeholder="ID Pegawai">
                      <input class="form-control" name="password" type="password" required="required" placeholder="Password">
                      <div class="action">
                          <button type="submit" class="btn btn-primary signup">Login</button>
                    </form>
                      </div>                
                  </div>
              </div>

              <div class="already">
                  <p>Don't have an account yet?</p>
                  <a href="signup.html">Sign Up</a>
              </div>
          </div>
      </div>
    </div>
  </div>



    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="https://code.jquery.com/jquery.js"></script>
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="js/custom.js"></script>
  </body>
</html>