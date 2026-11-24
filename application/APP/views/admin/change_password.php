<!DOCTYPE html>
<html lang="en">

<head>
    <?php $this->load->view('admin/layout/header'); ?>
    <style>
        .btn-mini{
            padding:5px 8px;
            font-size:12px;
        }

        .ptxt{
            color:#337ab7;
            cursor: pointer;
            float:right;
            font-size:12px;
        }
    </style>

</head>

<body>

    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->
        <?php $this->load->view('admin/layout/top-navbar'); ?>
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_settings-panel.html -->
            <?php $this->load->view('admin/layout/navbar'); ?>
            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">

                    <div class="row  mt-3">
                        <div class="col-xl-12 d-flex grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex flex-wrap justify-content-between">
                                        <h4 class="card-title mb-3">Change Password </h4>
                                       
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-4">


                                            <?php
                                            
                                                $id_validator = $this->session->userdata('id_user');
                                                
                                                $msg     = $this->session->flashdata('msg');

                                                if($msg=='error_curr_pass'){
                                                    echo '<div class="alert alert-danger"><strong>Error !!!</strong> Password lama salah</div>';
                                                }else if($msg=='error_match_pass'){
                                                    echo '<div class="alert alert-danger"><strong>Error !!!</strong> Password tidak cocok</div>';
                                                }else if($msg=='success'){
                                                    echo '<div class="alert alert-success"><strong>Success !!!</strong> Password berhasil diubah</div>';
                                                }
                                           
                                            ?>

                                            <form method="post" name="search" action="<?php echo EKIN; ?>admin/validator/update_process">
                                                <label>Current Password</label>
                                                <div class="form-group pass_show"> 
                                                    <input type="password" value="" name="curr_pass" required class="form-control" placeholder="Current Password"> 
                                                </div> 
                                                    <label>New Password</label>
                                                <div class="form-group pass_show"> 
                                                    <input type="password" required name="new_pass" class="form-control" id="new_pass" placeholder="New Password"> 
                                                </div> 
                                                    <label>Confirm Password</label>
                                                <div class="form-group pass_show"> 
                                                <span id="msg_error_confirm_pass" class="text-danger"></span>
                                                    <input type="password" required name="confirm_pass" id="confirm_pass"  class="form-control" placeholder="Confirm Password"> 
                                                    
                                                </div> 

                                                <div class="form-group"> 
                                                    <button type="submit" class="btn btn-info">Save Change</button>
                                                </div>

                                            </form>


                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>


                </div>
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                <footer class="footer">
                    <div class="d-sm-flex justify-content-center justify-content-sm-between">
                        <span class="text-center text-sm-left d-block d-sm-inline-block">Copyright © <a href="https://www.bootstrapdash.com/" target="_blank">bootstrapdash.com</a> 2020</span>
                        <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Free <a href="https://www.bootstrapdash.com/" target="_blank">Bootstrap dashboard </a>templates from Bootstrapdash.com</span>
                    </div>
                </footer>
                <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <?php $this->load->view('admin/layout/footer_js'); ?>

    <script>
        $(document).ready(function(){
             $('.pass_show').append('<span class="ptxt">Show Password</span>');  

            $("#confirm_pass").keyup(function(){
                var new_pass = $("#new_pass").val();
                var conf_pass = $(this).val();

    
                    if(conf_pass != ''){
                        if(conf_pass !== new_pass){
                            $("#msg_error_confirm_pass").html('Password tidak cocok');
                        }else{
                            $("#msg_error_confirm_pass").html('');
                        }
                    }
                    
             
                
            });

        });
        

        $(document).on('click','.pass_show .ptxt', function(){ 
                $(this).text($(this).text() == "Show Password" ? "Hide Password" : "Show Password"); 
                $(this).prev().attr('type', function(index, attr){return attr == 'password' ? 'text' : 'password'; }); 

        });  
    </script>
</body>

</html>