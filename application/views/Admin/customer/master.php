    
<?php 
	$this->load->view($role.'/temp_top');
	?>
      <div class="modal  fade" id="view_modal">
     </div>
   
            
                <div class="page-content">
                    <div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <h4 class="mb-0"><?php echo $page_title;?></h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Bluemoon</a></li>
                                            <li class="breadcrumb-item active"><?php echo $page_title;?></li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        
                         <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">

                                    <h4 class="card-title">Customer Master</h4>
            <a href="<?php echo base_url('Admin/Customer/Add');?>" class="btn btn-info" style="float:right">Add Customer</a>
            <div class="row">
              <div class="col-sm-12">
                <div id="pagination" align="center"> 
                  
                  <!-- Show pagination links -->
                  <?php foreach ($links as $link) {
echo  $link;
} 

?>
                  <br/>
                  <?php echo $total_row_dis;?> </div>
              </div>
            </div>
            <div class="row">
            <div class="col-sm-12">
            <form action="<?php echo base_url('Admin/customer/');?>" method="get">
            <div class="form-group">
               <div class="input-group">
               <input type="text" class="form-control" name="search_key" placeholder="Enter any Key to Search" value="<?php echo (isset($_GET['search_key']) && $_GET['search_key']!="" ? $_GET['search_key'] : "");?>" />
               <button class="btn btn-primary" type="submit">search</button>
               </div>
               </div>
               </form>
            </div>
            </div>
            <div class="table-responsive m-t-40">
              <table id="myTablev" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Name</th>
                   <th>Email</th>
                    <th>Mobile</th>
                    <th>Zone</th>
                    <th>City</th>
                    <th>District</th>
                    <th>State</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if(count($customer_master)>0){
			$i=1;
			foreach($customer_master as $customer_master_1):
			
                $cus_details= $this->Admin_modal->cus_details($customer_master_1['cus_id']);
			
			?>
                  <tr>
                    <td><?php echo $i;?></td>
                    <td><?php echo $customer_master_1['company_name'];?></td>
                    <td><?php echo $customer_master_1['mail_id'];?></td>
                    <td><?php echo $customer_master_1['mobile_no'];?></td>
                    <td><?php echo $cus_details['zone_name'];?></td>
                    <td><?php echo $cus_details['city_name'];?></td>
                    <td><?php echo $cus_details['dist_name'];?></td>
                    <td><?php echo $cus_details['state_name'];?></td>
                  
                    <td><div class="btn-group">
                        <button type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Action </button>
                        <div class="dropdown-menu"> 
                        <a class="dropdown-item" href="<?php echo base_url('Admin/Customer/update/?id='.$customer_master_1['cus_id']);?>">Update</a> 
                       
                        
                          <div class="dropdown-divider"></div>
                        
                          <a class="dropdown-item " data-cust_id="<?php echo $customer_master_1['cus_id'];?>" data-status="2" href="javascript:void(0)">Delete</a> </div>
                      </div></td>
                  </tr>
                  <?php $i++;endforeach;}?>
                </tbody>
              </table>
            </div>
            <div class="row">
              <div class="col-sm-12">
                <div id="pagination" align="center"> 
                  
                  <!-- Show pagination links -->
                  <?php foreach ($links as $link) {
echo  $link;
} 

?>
                  <br/>
                  <?php echo $total_row_dis;?> </div>
              </div>
            </div>
          

                                    </div>
                                            </div>
                                            </div>
                                            </div>
                       

                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

            
            
       
<?php 
	$this->load->view($role.'/temp_bottom');
	?>
<script type="text/javascript">
$(document).ready(function(e) {
    $("#myTable").DataTable();
	$(".select_common").select2();

	<?php 
if($this->session->flashdata('not'))
{
?>
toastr.info('<?php echo $this->session->flashdata('not');?>');
<?php }?> 




});
</script>
    <?php 
	$this->load->view($role.'/temp_footer');
	?>