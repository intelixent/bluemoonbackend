    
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
                                        
            <h4 class="card-title"> Add Customer
             
             </h4>
             <form  method="post" action="<?php echo base_url('Admin/Customer/edit');?>" required>
             <input type="text" class="form-control" name="id"  id="id" value="<?php echo $_GET['id'];?>" >
             <div class="row">
               <div class="col-sm-4">
                 <div class="form-group">
                   <label>Name</label>
                   <input type="text" class="form-control" name="cus_name"  id="cus_name" value="<?php echo $customer_details['company_name'];?>"  placeholder="Customer Name" required>
                    </div>
               </div>
               <div class="col-sm-4">
                 <div class="form-group">
                   <label>Contact Person</label>
                   <input type="text" class="form-control" name="cus_person" id="" value="<?php echo $customer_details['contact_person'];?>" placeholder="Contact Person">
                   </div>
               </div>
               <div class="col-sm-4">
                 <div class="form-group">
                   <label>Mobile</label>
                   <input type="text" class="form-control" name="cus_mobile" id="" value="<?php echo $customer_details['mobile_no'];?>" placeholder="Mobile">
                   </div>
               </div>
               
             </div>
             
             <div class="row">
               <div class="col-sm-4">
                 <div class="form-group">
                   <label>Phone 2</label>
                   <input type="text" class="form-control" name="cus_phn2" id="emp_name" value="" placeholder="Phone 2">
                    </div>
               </div>
              
               <div class="col-sm-4">
                 <div class="form-group">
                   <label>Email</label>
                   <input type="text" class="form-control" name="cus_email" id="" value="<?php echo $customer_details['mail_id'];?>" placeholder="Email">
                    </div>
               </div>

               <div class="col-sm-4">
                 <div class="form-group">
                   <label>Zone</label>
                    <select class="form-control select_common" name="cus_zone" required>
                  <option value="">Choose Zone</option>
                  <?php 
                  foreach($zone_master as $zone_master_1):

                    if($zone_master_1['id'] == $customer_details['zone'])
                    {
                      $selected = "selected";
                    }
                    else{
                      $selected = "";
                    }
                  ?>
                 <option value="<?php echo $zone_master_1['id'];?>" <?php echo $selected;?>><?php echo $zone_master_1['zone_name'];?></option>
                 <?php endforeach;?>
                  </select>
                    </div>
               </div>
               
             </div>
             
             <div class="row">

             <div class="col-sm-4">
                 <div class="form-group">
                   <label>City</label>
                    <select class="form-control select_common" name="cus_city" required>
                  <option value="">Choose City</option>
                  <?php 
                  foreach($list_city as $list_city_1):

                    if($list_city_1['city_code'] == $customer_details['city'])
                    {
                      $selected = "selected";
                    }
                    else{
                      $selected = "";
                    }
                  ?>
                 <option value="<?php echo $list_city_1['city_code'];?>" <?php echo $selected;?>><?php echo $list_city_1['city_name'];?></option>
                 <?php endforeach;?>
                  </select>
                    </div>
               </div>

             <div class="col-sm-4">
                 <div class="form-group">
                   <label>District </label>
                   <select class="form-control select_common" name="cus_district" required>
                 <option value="">Choose Area</option>
                  <?php 
                  foreach($list_district as $list_district_1):

                    if($list_district_1['dist_code'] == $customer_details['district'])
                    {
                      $selected = "selected";
                    }
                    else{
                      $selected = "";
                    }

                  ?>
                 <option value="<?php echo $list_district_1['dist_code'];?>" <?php echo $selected;?>><?php echo $list_district_1['dist_name'];?></option>
                 <?php endforeach;?>
                  </select>
                   </div>
               </div>
               
              
               <div class="col-sm-4">
                 <div class="form-group">
                   <label>State</label>
                   <select class="form-control select_common" name="cus_state" required>
                 <option value="">Choose State</option>
                  <?php 
                  foreach($list_state as $list_state_1):

                    if($list_state_1['state_code'] == $customer_details['state'])
                    {
                      $selected = "selected";
                    }
                    else{
                      $selected = "";
                    }


                  ?>
                 <option value="<?php echo $list_state_1['state_code'];?>" <?php echo $selected;?>><?php echo $list_state_1['state_name'];?></option>
                 <?php endforeach;?>
                  </select>
                   </div>
               </div>
               
               
             </div>
             
             <div class="row">
             
             <div class="col-sm-4">
                 <div class="form-group">
                   <label>Customer Type</label>
                   <input type="text" class="form-control" name="cus_type" id="" value="<?php echo $customer_details['cus_type'];?>" placeholder="Customer Type">
                    </div>
               </div>
               
               <div class="col-sm-4">
                 <div class="form-group">
                   <label>Industry Type</label>
                   <input type="text" class="form-control" name="ind_type" id="" value="<?php echo $customer_details['industry_type'];?>" placeholder="Industry Type" required>
                   </div>
               </div>
               <div class="col-sm-4">
                 <div class="form-group">
                   <label>Contract Value</label>
                   <input type="text" class="form-control" name="con_value" id="" value="<?php echo $customer_details['contact_value'];?>" placeholder="Contract Value" required>
                    </div>
               </div>
               
             </div>
             
             <div class="row">
               
               <div class="col-sm-4">
                 <div class="form-group">
                   <label>Address</label>
                   <textarea class="form-control" name="cus_adr" id="" placeholder="Address" required><?php echo $customer_details['address'];?></textarea>
                   </div>
               </div>
               
               
             </div>
             
              <div class="row">
              <div class="col-sm-12">
              <button class="btn btn-primary" type="submit" name="emp_submit">Submit</button>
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