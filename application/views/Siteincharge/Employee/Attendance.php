 <style type="text/css">
  .atn_table th:first-child,
.atn_table td:first-child {
  position: sticky;
  left: 0;
  background-color: #ad6c80;
  color: #373737;
}
 </style>   
<?php 
	$this->load->view($role.'/temp_top');
	?>
      <div class="modal  fade" id="view_modal">
     </div>

     <div class="modal  fade" id="add_modal">
      <div class="modal-dialog" role="document" data-backdrop="false">
                <div class="modal-content">
          <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><b>Add Permission</b> </h5>
                    <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  </div>
          <form name="permission_form" class="from-horizontal permission_form" method="post"  action="#" enctype="multipart/form-data">
          
          <div class="row modal-padding">
            <div class="col-sm-12">
                <div class="form-group">
                  <label>Choose Employee</label>
                  <select class="select_common" name="emp_name" id="emp_name" style="width:100%">
                    <option value="">Choose Employee</option>
                      <?php 
		        foreach($list_employee as $list_employee_1):
		        ?>
                      <option value="<?php echo $list_employee_1['emp_id'];?>"><?php echo $list_employee_1['name'] ;?></option>
                      <?php endforeach;?>
                    </select>
                  </div>
              </div>


              <div class="col-sm-12">
                <div class="form-group">
                  <label>Permission Date</label> 
                  <input type="text" class="form-control date_timepicker" name="per_date" id="" placeholder="Permission Date">
                  </div>
              </div>

              

              
            </div>
            
          
        
                <div class="modal-footer">
          <button class="btn btn-primary no-print status_submit "  id="update_statue" type="submit" ><i class="fa fa-print"></i> Submit </button>
          <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
        </div>
                </form>
              </div>
    </div>
            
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
                                        
            <form method="post" class="get_attendance" name="get_attendance">
                                    <div class="row">
                        <div class="col-lg-2" id="custom_div">
                  <label class="control-label mt-3">Month</label>
                  
                <?php
				$months = array(1 => 'Jan.', 2 => 'Feb.', 3 => 'Mar.', 4 => 'Apr.', 5 => 'May', 6 => 'Jun.', 7 => 'Jul.', 8 => 'Aug.', 9 => 'Sep.', 10 => 'Oct.', 11 => 'Nov.', 12 => 'Dec.');

?>  
                  <select class="form-control select_common" name="month" id="month" >
                  <?php foreach($months as $key=>$month) : ?>
                            <option value="<?php echo $key;?>"><?php echo $month;?></option>
                        <?php endforeach;?>  
                          </select>
                </div>
                        
                        <div class="col-lg-2">
                  <label class="control-label mt-3">Year</label>
                  <select class="form-control select_common" name="year" id="year" >
                            <option>2022</option>
							  <option>2023</option>
							  
                          </select>
                </div>
                
                <div class="col-lg-3">
                  <label class="control-label mt-3">Site</label>
                  <select class="form-control select_common" name="site_id" id="site_id" required >
                  <?php
                  foreach($list_sites as $list_site): 
                  ?>
                               <option value="<?php echo $list_site['site_id'];?>"><?php echo $list_site['site_name'];?></option>
                  <?php endforeach;?>
                          </select>
                </div>
                
              
                <div class="col-lg-2 ">
                <div  class="mt-5">
                <button type="submit" class="btn btn-info" style="float:right">GO</button>
                </div>
                </div>
                        
                        
                      </div>
                  </form>
           
            
          
                                    </div>
                                            </div>
                                            </div>
                                            </div>

                                            <div class="row">
      <div class="col-lg-12">
         <div class="show_html"></div>
         
         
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
    $('.date_timepicker').bootstrapMaterialDatePicker({ format : 'DD-MM-YYYY HH:mm',weekStart: 0, time: true });
	<?php 
if($this->session->flashdata('not'))
{
?>
toastr.info('<?php echo $this->session->flashdata('not');?>');
<?php }?> 

});


$(document).on("submit",".get_attendance",function(e)
	{
		e.preventDefault();
		var data=$(this).serialize();
		$.ajax({
			type :'POST',
			url:"<?php echo base_url();?>Attendance_controller/site_month",
			cache:false,
			data:data,
			//dataType:"json",
			beforeSend: function()
			{
				loadera_show('Loading...');
			},
			success: function(data)
			{
				loadera_hide();
				$(".show_html").html(data);
				
				$('.scrop').table_scroll({fixedColumnsLeft: 1});
				 
			// $(".main-table").clone(true).appendTo('#table-scroll').addClass('clone'); 
			
			
		
$("table").fixMe();  
			},
			error:function(err,sts,xh)
			{
				console.log(err.responseText);
			}
		});
	});



  $(document).on('click','.atn_view',function(e)
{

    var emp_id=$(this).data('emp_id');	
    var atn_type = $(this).data('atn_type');	
    var date=$(this).data('date');	
	$.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Attendance_controller/atten_view", 
				cache:false,
				data:{"emp_id":emp_id,"date":date,"atn_type":atn_type},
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

$(document).on('submit','.add_attn_forms',function(e)
{
e.preventDefault();
	 var data=$(this).serialize();
	 
	 $.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Attendance_controller/add_attendance",
				cache:false,
				data:data,
				//dataType:"json",
				beforeSend: function()
				{
					loadera_show('Loading...');
				},
				success: function(result)
				{
				
					//$(".select_common_1").select2();
					$("#view_modal").modal('hide');
					loadera_hide();
          toastr.info('Added Succesfully');
				
				},
				error:function(err,sts,xh)
				{
					console.log(err.responseText);
				}
			});
});


$(document).on('submit','.permission_form',function(e)
{
e.preventDefault();
	 var data=$(this).serialize();
	 
	 $.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Admin/Employee/add_permission",
				cache:false,
				data:data,
				//dataType:"json",
				beforeSend: function()
				{
					loadera_show('Loading...');
				},
				success: function(result)
				{
					$("#view_modal").html(result);
					//$(".select_common_1").select2();
					$("#view_modal").modal('show');
					loadera_hide();
				
				},
				error:function(err,sts,xh)
				{
					console.log(err.responseText);
				}
			});
});
</script>
    <?php 
	$this->load->view($role.'/temp_footer');
	?>