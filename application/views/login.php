<!doctype html>
<?php 
$asset_url=base_url('assets/');
?>
<html lang="en">

    <head>
        
        <meta charset="utf-8" />
        <title>Login | <?php echo appname;?> </title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="<?php echo appname;?>" name="description" />
        <meta content="<?php echo appname;?>" name="author" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="<?php echo $asset_url;?>/hhh.png">

        <!-- Bootstrap Css -->
        <link href="<?php echo $asset_url;?>css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="<?php echo $asset_url;?>css/icons.min.css" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="<?php echo $asset_url;?>css/app.css" id="app-style" rel="stylesheet" type="text/css" />
        <link href="<?php echo $asset_url;?>css/bb.css" rel="stylesheet" type="text/css" />

<style type="text/css">
.bg-overlay {
    
    opacity: 0.3;
	/* background-color:inherit; */
    background-color: #0116fd;
}
</style>
    </head>

    <body class="auth-body-bg">
        
        <div>
            <div class="container-fluid p-0">
                <div class="row no-gutters">
                <div class="col-lg-8">
                        <div class="authentication-bg">
                            <div class="bg-overlay"></div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="authentication-page-content p-4 d-flex align-items-center min-vh-100">
                            <div class="w-100">
                                <div class="row justify-content-center">
                                    <div class="col-lg-9">
                                        <div>
                                            <div class="text-center">
                                                <div>
                                                    <a href="javascript:void(0)" class="logo"><img src="<?php echo $asset_url;?>hhh.png" style="max-height:80px;"  alt="logo"></a>
                                                </div>
    
                                                <h4 class="font-size-18 mt-4">Welcome Back !</h4>
                                              	
                                            </div>

                                            <div class="p-2 mt-5">
                                                <form class="form-horizontal" method="post" action="<?php echo base_url('login/check');?>">
                    
                                                    <div class="form-group auth-form-group-custom mb-4">
                                                        <i class="ri-user-2-line auti-custom-input-icon color-bb"></i>
                                                        <label for="username">Username</label>
                                                        <input type="text" class="form-control" name="us_name" id="username" placeholder="Enter username">
                                                    </div>
                            
                                                    <div class="form-group auth-form-group-custom mb-4">
                                                        <i class="ri-lock-2-line auti-custom-input-icon color-bb"></i>
                                                        <label for="userpassword">Password</label>
                                                        <input type="password" name="password" class="form-control" id="userpassword" placeholder="Enter password">
                                                    </div>
                            
                                                    

                                                    <div class="mt-4 text-center">
                                                        <button class="btn btn-eci_1 w-md waves-effect waves-light" type="submit">Log In</button>
                                                    </div>

                                                    
                                                </form>
                                            </div>

                                            <div class="mt-5 text-center">
                                                
                                                <p>© <?php echo date('Y');?> Bluemoon. <br/> Crafted with <i class="mdi mdi-heart text-danger"></i> by Intelixent It Solutions</p>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        
    <!-- JAVASCRIPT -->
        <script src="<?php echo $asset_url;?>libs/jquery/jquery.min.js"></script>
        <script src="<?php echo $asset_url;?>libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="<?php echo $asset_url;?>libs/metismenu/metisMenu.min.js"></script>
        <script src="<?php echo $asset_url;?>libs/simplebar/simplebar.min.js"></script>
        <script src="<?php echo $asset_url;?>libs/node-waves/waves.min.js"></script>

        <script src="<?php echo $asset_url;?>js/app.js"></script>
    <!--Custom JavaScript -->
    <script type="text/javascript">
        $(function() {
            $(".preloader").fadeOut();
        });
        $(function() {
            $('[data-toggle="tooltip"]').tooltip()
        });
        
      
    </script>
    
</body>

</html>