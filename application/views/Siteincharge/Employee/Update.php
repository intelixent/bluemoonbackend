    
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
                                        
            <h4 class="card-title"> Update Employee
             
             </h4>
              <form  method="post" action="<?php echo base_url('Admin/employee/update_emp/'.$emp_id);?>" required>
             <div class="row">
               <div class="col-sm-4">
                 <div class="form-group">
                   <label>Name</label>
                   <input type="text" class="form-control" name="emp_name" id="emp_name" placeholder="Employee Name" value="<?php echo $emp_details['name'];?>" required>
                    </div>
               </div>
               <div class="col-sm-4">
                 <div class="form-group">
                   <label>Employee Code</label>
                   <input type="text" class="form-control" name="emp_code" id="" value="<?php echo $emp_details['emp_code'];?>" placeholder="Employee Code">
                   </div>
               </div>
               <div class="col-sm-4">
                 <div class="form-group">
                   <label>Mobile Number</label>
                   <input type="text" class="form-control" name="emp_mob" id="" value="<?php echo $emp_details['mobile'];?>" placeholder="Employee Mobile">
                   </div>
               </div>
               
               
             </div>
             
             <div class="row">
             <div class="col-sm-4">
                 <div class="form-group">
                   <label>Choose Site</label>
                  <select class="form-control select_common" name="site" required>
                  <option value="">Choose Site</option>
                  <?php 
                  foreach($site_master as $site_master_1)
                  {
                    if($emp_details['site_id']==$site_master_1['site_id'])
                    {
                      $selected="selected";
                    }
                    else{
                      $selected="";
                    }
                  ?>
                 <option value="<?php echo $site_master_1['site_id'];?>" <?php echo $selected;?> ><?php echo $site_master_1['site_name'].'-'.$site_master_1['site_location'];?></option>
                  <?php }?>
                  
                 
                  </select>
                    </div>
               </div>

               <div class="col-sm-4">
                 <div class="form-group">
                   <label>Choose Department</label>
                  <select class="form-control select_common" name="department" required>
                  <option value="">Choose department</option>
                  <?php 
                   foreach($department_master as $department_master_1)
                  {
                    if($emp_details['department']==$department_master_1['sno'])
                    {
                      $selected="selected";
                    }
                    else{
                      $selected="";
                    }
                  ?>
                  <option value="<?php echo $department_master_1['sno'];?>" <?php echo $selected;?> ><?php echo $department_master_1['dep_name'];?></option>
                  <?php }?>
                 
                  </select>
                    </div>
               </div>


             <div class="col-sm-4">
                 <div class="form-group">
                   <label>Choose Designation</label>
                  <select class="form-control select_common" name="designation" required>
                  <option value="">Choose designation</option>
                  <?php 
                  foreach($designation as $designation_1)
                  {
                    if($emp_details['designation']==$designation_1['des_id'])
                    {
                      $selected="selected";
                    }
                    else{
                      $selected="";
                    }
                  ?>
                  <option value="<?php echo $designation_1['des_id'];?>" <?php echo $selected;?> ><?php echo $designation_1['des_name'];?></option>
                  <?php }?>
                 
                  </select>
                    </div>
               </div>

               
              
               
             </div>

<hr/>
             <div class="row">



              
               <div class="col-sm-4">
                 <div class="form-group">
                   <label>Username</label>
                   <input type="text" class="form-control" name="username" id="" value="<?php echo $emp_details['user_name'];?>" placeholder="Username" required>
                   </div>
               </div>
               <div class="col-sm-4">
                 <div class="form-group">
                   <label>Password</label>
                   <input type="text" class="form-control" name="pasword" id="" value="<?php echo $emp_details['org_pwd'];?>" placeholder="Password" required>
                    </div>
               </div>
               
             </div>
             
              <div class="row">
              <div class="col-sm-12">
              <button class="btn btn-primary" type="submit" name="emp_submit">Update</button>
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
	
	$(".select_common").select2();

	<?php 
if($this->session->flashdata('not'))
{
?>
toastr.info('<?php echo $this->session->flashdata('not');?>');
<?php }?> 



$(document).on('change','.prod_change',function(e)
{
    var product_id=$(this).val();

    $.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Settings_controller/get_existing_price_list",
				cache:false,
				data:{"product_id":product_id},
				//dataType:"json",
				beforeSend: function()
				{
					loadera_show('Loading...');
				},
				success: function(result)
				{
					$(".view_price_city_form").html(result);
				
					loadera_hide();
				},
				error:function(err,sts,xh)
				{
					console.log(err.responseText);
				}
			});

});

$(document).on('click','.view_price_list',function(e)
{
var product_id=$(this).data('product_id');	
	$.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Settings_controller/price_update_form",
				cache:false,
				data:{"product_id":product_id},
				//dataType:"json",
				beforeSend: function()
				{
					loadera_show('Loading...');
				},
				success: function(result)
				{
					$("#view_modal").html(result);
					$(".select_common_1").select2();
					$("#view_modal").modal('show');
					loadera_hide();
				},
				error:function(err,sts,xh)
				{
					console.log(err.responseText);
				}
			});
			
			});
});
</script>
    <?php 
	$this->load->view($role.'/temp_footer');
	?>