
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
                        
                        
                        <form method="get">

                         
            <div class="row">
      <div class="col-lg-12">
                <div class="card">
          <div class="card-header"> Filters </div>
          <div class="my_style card-body">
                   
              <div class="row">
                        <div class="col-lg-4" id="custom_div">
                  <label class="control-label mt-3">Date</label>
                  <div class="form-group">
                            <div class="input-group">
                      <input type="text" class="form-control datepicker" id="from_date" name="from_date" placeholder="Form" value="<?php echo (isset($_GET['from_date']) ? $_GET['from_date'] : date('Y-m-d'));?>">
                      <span class="input-group-text">TO</span>
                      <input type="text" id="to_date" name="to_date" class="form-control datepicker" placeholder="To" value="<?php echo (isset($_GET['to_date']) ? $_GET['to_date'] : date('Y-m-d'));?>">
                    </div>
                          </div>
                </div>
                        <div class="col-lg-4">
                  <label class="control-label mt-3">Status</label> 
                  <select class="form-control select_common " name="status[]" id="status" multiple="multiple">
                          
                            <?php 
		foreach($list_status as $list_status_1):
		
            if(isset($_GET['status']))
            {
		if(in_array($list_status_1['sno'],$_GET['status']))
		{
			$selected="selected";
		}
		else
		{
			$selected="";
		}
    }
    else{
        $selected="";   
    }
		?>
                            <option value="<?php echo $list_status_1['sno'];?>" <?php echo $selected;?>><?php echo $list_status_1['name_status'];?></option>
                            <?php endforeach;?>
                          </select>
                </div>
                        <div class="col-lg-3">
                  <label class="control-label mt-3">Employee</label>
                  <select class="form-control select_common" name="sales_person" id="sales_person" >
                           
                            <?php 
							
		
		
		foreach($list_marketing_employee as $list_marketing_employee_1):
		
			
			
			
		
		
		if(isset($_GET['sales_person']) && $_GET['sales_person']==$list_marketing_employee_1['emp_id'])
		{
			$selected="selected";
		}
		else
		{
			$selected="";
		}
		?>
                            <option value="<?php echo $list_marketing_employee_1['emp_id'];?>" <?php echo $selected;?>><?php echo $list_marketing_employee_1['name'];?></option>
                            <?php endforeach;?>
                          </select>
                </div>
                       
                      </div>
           
                  </div>
          <div class="card-footer text-muted">
                    <button type="submit" class="btn btn-info" style="float:right">GO</button>
                  </div>
        </div>
              </div>
    </div>
     

                        </form>
     
                        
                         <div class="row">

                         
      <div class="col-lg-12">
                <div class="card">
          <div class="card-body"> 
<div class="table-responsive">
    <table  class="myTable display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
        <thead>
        <tr>
        <th>#</th>
        <th>Date</th>
        <th>Name</th>
        <th>Status</th>
        <th>Remarks</th>
        <th>Created By</th>
        <th>Created At</th>
        </tr>
        </thead>
        <tbody>
        <?php 
		if(count($list_activities)>0)
		{
			$i=1;
			foreach($list_activities as $list_activities_1):
			
                $cus_details = $this->Admin_modal->cus_details($list_activities_1['cus_id']);
		?>
        <tr>
         <td><?php echo $i;?></td>
         <td><?php echo $this->Admin_modal->date_change_2($list_activities_1['date_log']);?></td>
         <td><?php echo $list_activities_1['company_name'];?>
         <ul>
                 <li><b>Mobile :</b> <?php echo $cus_details['mobile_no'];?> | <b>Email :</b> <?php echo $cus_details['mail_id'];?></li>
                 <li><b>City :</b> <?php echo $cus_details['city_name'];?></li>
                
                 </ul>
         </td>
         <td>
         <a href="javascript:void(0)" class="status_detail" data-cus_id="<?php echo $list_activities_1['cus_id'];?>"  data-log_id=" <?php echo $list_activities_1['sno'];?>">
         <?php echo $list_activities_1['status_name'];?>
         </a>
         <br/>
        
         </td>

         <td><p style=" word-wrap: break-word;"><?php echo $list_activities_1['reason'];?></p></td>
         
         <td>
         
         <b><?php echo $list_activities_1['emp_name'];?></b>
         
         </td>
         <td><p style=" word-wrap: break-word;"><?php echo $list_activities_1['address'];?></p></td>
        </tr>
        <?php $i++; endforeach; }?>
        </tbody>
    </table>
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
	
	 $('.datepicker').bootstrapMaterialDatePicker({ weekStart: 0, time: false });

	<?php 
if($this->session->flashdata('not'))
{
?>
toastr.info('<?php echo $this->session->flashdata('not');?>');
<?php }?> 


$(document).on('submit','.get_atn_reports',function(e)
{
    e.preventDefault();
var data=$(this).serialize();	
	$.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Report_controller/attendance_report",
				cache:false,
				data:data,
				//dataType:"json",
				beforeSend: function()
				{
					loadera_show('Loading...');
				},
				success: function(result)
				{
					$(".view_html_div").html(result);
					//$(".myTable_1").dataTable();
					loadera_hide();
				},
				error:function(err,sts,xh)
				{
					console.log(err.responseText);
				}
			});
});

$(document).on('click','.view_order',function(e)
{

    var order_id=$(this).data('order_id');	
	$.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Common_controller/order_view", 
				cache:false,
				data:{"order_id":order_id},
				//dataType:"json",
				beforeSend: function()
				{
					loadera_show('Loading...');
				},
				success: function(result)
				{
					$("#view_modal").html(result);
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