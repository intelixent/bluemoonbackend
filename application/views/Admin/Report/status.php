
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
                        <!-- <div class="col-lg-4">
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
                  <option value="" >All</option>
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
                </div>-->
                       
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
              <h3 align="center">Consolidate Report - Activity Wise</h3>
              <h4 align="center">From <?php echo $this->Admin_modal->date_change_2((isset($_GET['from_date']) ? $_GET['from_date'] : date('Y-m-d')));?> - To <?php echo $this->Admin_modal->date_change_2((isset($_GET['to_date']) ? $_GET['to_date'] : date('Y-m-d')));?></h4>
<div class="table-responsive">
    <table  class=" display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
        <thead class="bg-primary" style="color:#fff">
        <tr>
        <th>Status / Employee</th>
        <?php 
        foreach($list_marketing_employee as $list_marketing_employee_1):
            ?>
        <th><?php echo $list_marketing_employee_1['name'];?></th>
       <?php endforeach;?>
        </tr>
        </thead>
        <tbody>
        <?php 
		if(count($list_status)>0)
		{
		
			foreach($list_status as $list_status_1):
			
               
		?>
        <tr>
         <td  class="bg-primary" style="color:#fff"><?php echo $list_status_1['name_status'];?></td>
         
         <?php 
        foreach($list_marketing_employee as $list_marketing_employee_1):

            $filter['from_date']=(isset($_GET['from_date']) ? $_GET['from_date'] : date('Y-m-d'));
            $filter['to_date']=(isset($_GET['to_date']) ? $_GET['to_date'] : date('Y-m-d'));
            $filter['status']=$list_status_1['sno'];
            $filter['f_emp_id']=$list_marketing_employee_1['emp_id'];
            $taken_count = $this->Admin_modal->list_consolidate_status($filter);
            ?>
        <td><a href="javascript:void(0)" data-emp_id="<?php echo $list_marketing_employee_1['emp_id'];?>" data-status="<?php echo $filter['status'];?>" data-from_date="<?php echo $filter['from_date'];?>" data-status_name="<?php echo $list_status_1['name_status'];?>" data-to_date="<?php echo $filter['to_date'];?>" class="view_splitup text-bold" style="font-size:15px;text-weight:bold;color:#000;text-decoration: underline !important;"><?php echo $taken_count['count'];?></a></td>
       <?php endforeach;?>
      
        </tr>
        <?php  endforeach; }?>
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

$(document).on('click','.view_splitup',function(e)
{
    
    var emp_id=$(this).data('emp_id');	
    var status=$(this).data('status');	
    var from_date=$(this).data('from_date');	
    var to_date=$(this).data('to_date');
    var status_name=$(this).data('status_name');
    	
	$.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Report_controller/status_splitup_view", 
				cache:false,
				data:{"emp_id":emp_id,"status":status,"status_name":status_name,"from_date":from_date,"to_date":to_date},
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