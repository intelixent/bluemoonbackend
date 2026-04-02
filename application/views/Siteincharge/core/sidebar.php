 <?php 
$asset_url=base_url('assets/');

?>
<div class="vertical-menu">

                <div data-simplebar class="h-100">

                    <!--- Sidemenu -->
                    <div id="sidebar-menu">
                        <!-- Left Menu Start -->
                        <ul class="metismenu list-unstyled" id="side-menu">
                            <li class="menu-title">Menu</li>

                            <li>
                                <a href="<?php echo base_url('Siteincharge/Dashboard');?>" class="waves-effect">
                                    <i class="ri-dashboard-line"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>

                           
                            

                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="ri-team-fill"></i>
                                    <span>Employee</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    
                                     <li><a href="<?php echo base_url('Siteincharge/Employee/attendance');?>"  >Attendance</a></li>
                                     
                                    
                                </ul> 
                            </li>

                           
                            
                            

                            

                        </ul>
                    </div>
                    <!-- Sidebar -->
                </div>
            </div>