 <?php 
$asset_url=base_url('assets/');
?>
<header id="page-topbar">
                <div class="navbar-header">
                    <div class="d-flex">
                   
                        <!-- LOGO -->
                        <div class="navbar-brand-box">
                           
                            <a href="<?php echo base_url('Admin/Dashboard');?>" class="logo logo-light" style="text-align:center"> 
                                <span class="logo-sm">
                                    <img src="<?php echo $asset_url;?>hhh.png" alt="" style="max-height:70px;">
                                </span>
                                <span class="logo-lg">
                               
                                    <img src="<?php echo $asset_url;?>hhh.png" alt="" style="max-height:70px;">
                                </span>
                            </a>
                        </div>

                        <button type="button" class="btn btn-sm px-3 font-size-24 header-item waves-effect" id="vertical-menu-btn">
                            <i class="ri-menu-2-line align-middle"></i>
                        </button>

                       

                        
                    </div>

                    <div class="d-flex">

                        

                        

                        

                        <div class="dropdown d-none d-lg-inline-block ml-1">
                            <button type="button" class="btn header-item noti-icon waves-effect" data-toggle="fullscreen">
                                <i class="ri-fullscreen-line"></i>
                            </button>
                        </div>

                     
                        <div class="dropdown d-inline-block user-dropdown">
                            <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img class="rounded-circle header-profile-user" src="<?php echo $asset_url;?>hhh.png"
                                    alt="Header Avatar">
                                <span class="d-none d-xl-inline-block ml-1"><?php echo $this->session->userdata('user_name');?></span>
                                <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <!-- item-->
                                <a class="dropdown-item" href="#"><i class="ri-user-line align-middle mr-1"></i> Profile</a>
                               
                                <a class="dropdown-item d-block" href="#"><i class="ri-settings-2-line align-middle mr-1"></i> Settings</a>
                                <a class="dropdown-item" href="#"><i class="ri-lock-unlock-line align-middle mr-1"></i> Lock screen</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="javascript:void(0);" data-toggle="modal" data-target="#changePasswordModal"><i class="ri-key-2-line align-middle mr-1"></i> Change Password</a>
                                <a class="dropdown-item text-danger" href="<?php echo base_url('Login/logout');?>"><i class="ri-shut-down-line align-middle mr-1 text-danger"></i> Logout</a>
                            </div>
                        </div>

                        
            
                    </div>
                </div>
            </header>