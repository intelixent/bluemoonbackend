 <?php
    $asset_url = base_url('assets/');

    ?>
 <div class="vertical-menu">

     <div data-simplebar class="h-100">

         <!--- Sidemenu -->
         <div id="sidebar-menu">
             <!-- Left Menu Start -->
             <ul class="metismenu list-unstyled" id="side-menu">
                 <li class="menu-title">Menu</li>

                 <li>
                     <a href="<?php echo base_url('Admin/Dashboard'); ?>" class="waves-effect">
                         <i class="ri-dashboard-line"></i>
                         <span>Dashboard</span>
                     </a>
                 </li>

                 <!--<li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="ri-team-fill"></i>
                                    <span>Customer</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="<?php echo base_url('Admin/Customer'); ?>">List</a></li>
                                     <li><a href="<?php echo base_url('Admin/Customer/Add'); ?>"  >Add</a></li>
                                  
                                    
                                </ul>
                            </li>-->



                 <li>
                     <a href="javascript: void(0);" class="has-arrow waves-effect">
                         <i class="ri-team-fill"></i>
                         <span>Employee</span>
                     </a>
                     <ul class="sub-menu" aria-expanded="false">
                         <li><a href="<?php echo base_url('Admin/Employee'); ?>">List</a></li>
                         <li><a href="<?php echo base_url('Admin/Employee/Add'); ?>">Add</a></li>

                         <li><a href="<?php echo base_url('Admin/Employee/permission'); ?>">Permission</a></li>
                         <li><a href="<?php echo base_url('Admin/Employee/add_attendance'); ?>">Add Attendance</a></li>
                         <li><a href="<?php echo base_url('Admin/Report/daily'); ?>">Daily Attendance</a></li>
                         <li>
                             <a href="<?php echo base_url('Admin/Holiday'); ?>">Holiday Settings</a>
                         </li>
                         <li><a href="<?php echo base_url('Admin/Advance'); ?>">Advance Entry</a></li>
                         <li><a href="<?php echo base_url('Admin/Orb'); ?>">ORB Entry</a></li>
                         <li><a href="<?php echo base_url('Admin/Increment'); ?>">Increment Entry</a></li>
                         <li><a href="<?php echo base_url('Admin/Incentive'); ?>">Incentive Mapping</a></li>

                     </ul>
                 </li>

                 <li>
                     <a href="javascript: void(0);" class="has-arrow waves-effect">
                         <i class="ri-team-fill"></i>
                         <span>Product</span>
                     </a>
                     <ul class="sub-menu" aria-expanded="false">
                         <li><a href="<?php echo base_url('Admin/Products'); ?>">List</a></li>
                         <li><a href="<?php echo base_url('Admin/Products/Stock'); ?>">Warehouse Stock</a></li>


                     </ul>
                 </li>

                 <li>
                     <a href="javascript: void(0);" class="has-arrow waves-effect">
                         <i class="ri-team-fill"></i>
                         <span>Site </span>
                     </a>
                     <ul class="sub-menu" aria-expanded="false">
                         <li><a href="<?php echo base_url('Admin/Site'); ?>">Product Stock</a></li>
                         <li><a href="<?php echo base_url('Admin/Site/Request'); ?>">Request List</a></li>
                         <li><a href="<?php echo base_url('Admin/Site/Consumption'); ?>">Consumption List </a></li>
                         <li><a href="<?php echo base_url('Admin/Site/Transfer'); ?>">Transfer </a></li>
                         <li><a href="<?php echo base_url('Admin/Counter_Sales/daily_sales'); ?>">Daily Counter Sales</a></li>
                         <li><a href="<?php echo base_url('Admin/Counter_Sales/treatment_master'); ?>">Counter Sales Treatment</a></li>
                         <li><a href="<?php echo base_url('Admin/Counter_Sales/treatment_category_master'); ?>">Counter Sales Treatment Category</a></li>
                         <li><a href="<?php echo base_url('Admin/Counter_Sales/treatment_mapping_master'); ?>">Counter Sales Treatment Mapping</a></li>
                     </ul>
                 </li>
                 <li>
                     <a href="javascript: void(0);" class="has-arrow waves-effect">
                         <i class="ri-team-fill"></i>
                         <span>Counter Invoice </span>
                     </a>
                     <ul class="sub-menu" aria-expanded="false">
                         <li><a href="<?php echo base_url('Admin/Counter/upload'); ?>">Upload</a></li>
                         <li><a href="<?php echo base_url('Admin/Counter/'); ?>">Master</a></li>
                         <li><a href="<?php echo base_url('Admin/Counter/manual_upload'); ?>">Manual</a></li>



                     </ul>
                 </li>
                 <li>
                     <a href="javascript: void(0);" class="has-arrow waves-effect">
                         <i class="ri-team-fill"></i>
                         <span>Expense </span>
                     </a>
                     <ul class="sub-menu" aria-expanded="false">
                         <li><a href="<?php echo base_url('Admin/Expense/Report'); ?>">Report</a></li>
                         <li><a href="<?php echo base_url('Admin/Expense/Category'); ?>">Category</a></li>



                     </ul>
                 </li>

                 <li>
                     <a href="javascript: void(0);" class="has-arrow waves-effect">
                         <i class="ri-team-fill"></i>
                         <span>Office Expense </span>
                     </a>
                     <ul class="sub-menu" aria-expanded="false">
                         <li><a href="<?php echo base_url('Admin/Office'); ?>">List</a></li>
                         <li><a href="<?php echo base_url('Admin/Office/category'); ?>">Category</a></li>
                     </ul>
                 </li>

                 <li>
                     <a href="<?php echo base_url('Admin/Lead'); ?>" class="waves-effect">
                         <i class="ri-dashboard-line"></i>
                         <span>Lead</span>
                     </a>
                 </li>

                 <li>
                     <a href="javascript: void(0);" class="has-arrow waves-effect">
                         <i class="ri-line-chart-fill"></i>
                         <span>Salary</span>
                     </a>
                     <ul class="sub-menu" aria-expanded="false">
                         <li><a href="<?php echo base_url('Admin/Generate/salary'); ?>">Generate</a></li>
                         <li><a href="<?php echo base_url('Admin/Generate/salary_master'); ?>">Master</a></li>
                     </ul>
                 </li>

                 <li>
                     <a href="javascript: void(0);" class="has-arrow waves-effect">
                         <i class="ri-line-chart-fill"></i>
                         <span>Reports</span>
                     </a>
                     <ul class="sub-menu" aria-expanded="false">


                         <li><a href="<?php echo base_url('Admin/Employee/attendance'); ?>">Attendance</a></li>
                         <li><a href="<?php echo base_url('Admin/Employee/salary'); ?>">Salary</a></li>
                         <li><a href="<?php echo base_url('Admin/Report/counter_stock'); ?>">Counter Stock</a></li>
                         <li><a href="<?php echo base_url('Admin/Report/warehouse_transfer'); ?>">Warehouse Transfer</a></li>
                         <li><a href="<?php echo base_url('Admin/Report/transfer'); ?>">Transfer</a></li>
                         <li><a href="<?php echo base_url('Admin/Expense/Report'); ?>">Expense</a></li>
                         <li><a href="<?php echo base_url('Admin/Report/PL'); ?>">P&L Reports</a></li>
                         <li><a href="<?php echo base_url('Admin/Report/incentive'); ?>">Incentive Reports</a></li>
                         <li><a href="<?php echo base_url('Admin/Report/counter_incentive'); ?>">Counter Incentive Reports</a></li>
                         <li><a href="<?php echo base_url('Admin/Report/daily_counter_sale'); ?>">Daily Counter Sale</a></li>
                     </ul>
                 </li>

                 <li>
                     <a href="javascript: void(0);" class="has-arrow waves-effect">
                         <i class="ri-team-fill"></i>
                         <span>PS</span>
                     </a>
                     <ul class="sub-menu" aria-expanded="false">
                         <li><a href="<?php echo base_url('Admin/PS_Settings/product'); ?>">Product</a></li>
                         <li><a href="<?php echo base_url('Admin/PS_Settings/customer'); ?>">Customer</a></li>
                         <li><a href="<?php echo base_url('Admin/PS_Settings/vendor'); ?>">Vendor</a></li>
                         <li><a href="<?php echo base_url('Admin/Purchase'); ?>">Purchase</a></li>
                         <li><a href="<?php echo base_url('Admin/Sale'); ?>">Sale</a></li>
                         <li><a href="<?php echo base_url('Admin/PS_Report/Stock'); ?>">Report</a></li>
                     </ul>
                 </li>

                 <li>
                     <a href="javascript: void(0);" class="has-arrow waves-effect">
                         <i class="ri-settings-2-fill"></i>
                         <span>Settings</span>
                     </a>
                     <ul class="sub-menu" aria-expanded="false">
                         <li><a href="<?php echo base_url("Admin/Settings/Site"); ?>">Site</a></li>
                         <li><a href="<?php echo base_url("Admin/Settings/Zone"); ?>">Zone</a></li>
                         <li><a href="<?php echo base_url("Admin/Settings/Designation"); ?>">Designation</a></li>
                         <li><a href="<?php echo base_url("Admin/Settings/Department"); ?>">Department</a></li>
                         <li><a href="<?php echo base_url("Admin/Settings/City"); ?>">City</a></li>
                         <li><a href="<?php echo base_url("Admin/Settings/District"); ?>">District</a></li>
                         <li><a href="<?php echo base_url("Admin/Settings/State"); ?>">State</a></li>
                         <li><a href="<?php echo base_url("Admin/Settings/Treatment"); ?>">Treatment</a></li>
                         <li><a href="<?php echo base_url("Admin/Settings/Treatment_category"); ?>">Treatment Category</a></li>
                         <li><a href="<?php echo base_url("Admin/Counter/mapping_master"); ?>">Counter Invoice Mapping</a></li>
                         <li><a href="<?php echo base_url("Admin/Counter/treatment_mapping_master"); ?>">Counter Treatment Mapping</a></li>
                         <li><a href="<?php echo base_url("Admin/Counter/counter_emp"); ?>">Counter Employee</a></li>
                         <li><a href="<?php echo base_url("Admin/Settings/Salary"); ?>">Salary Setting</a></li>
                     </ul>
                 </li>





             </ul>
         </div>
         <!-- Sidebar -->
     </div>
 </div>