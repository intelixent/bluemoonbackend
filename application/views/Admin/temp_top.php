
<!DOCTYPE html>
<html lang="en">

<head>
  <?php 
   $this->load->view($role.'/core/meta');
   ?>
    <title><?php echo appname;?> | <?php echo $page_title;?></title>
   <?php 
   $this->load->view($role.'/core/css');
   ?>
</head>

 
<body data-sidebar="dark">
    <input type="hidden" value="<?php echo base_url();?>" id="baseUrl" name="baseUrl"/>
    <input type="hidden" value="<?php echo base_url();?>" id="current_url" name="current_url"/>
    <div id="layout-wrapper">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <?php 
		  $this->load->view($role.'/core/header');
		?>
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
         <?php 
		  $this->load->view($role.'/core/sidebar');
		?>
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
 <div class="main-content">