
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
                        
                        
                        <form method="get" class="get_atn_reports" method="post"> 
            <div class="row">
      <div class="col-lg-12">
                <div class="card">
         
          <div class="my_style card-body">
                   <h4 class="card-title mb-4"><b>Daily Report</b></h4>
              <div class="row">
              
             
                
                        <div class="col-lg-6" id="custom_div">
                  <label class="control-label">Date</label>
                  <div class="form-group">
                          
                      <input type="text" class="form-control datepicker" id="from_date" name="from_date" placeholder="Form" value="<?php echo (isset($_GET['from_date']) ? $_GET['from_date'] : date('Y-m-d'));?>">
                    
                    
                          </div>
                </div>

                <div class="col-sm-6 ">
                  <div class="form-group">
                    <label>Choose Site</label>
                    <select class="select_common site" name="site_id" id="site_id" style="width:100%">
                    <option value="">Choose Site</option>
                      <?php 
		  foreach($site_master as $site_master_1):
		  ?>
                      <option value="<?php echo $site_master_1['site_id'];?>"><?php echo $site_master_1['site_name'] .'|'. $site_master_1['site_location'];?></option>
                      <?php endforeach;?>
                    </select>
                  </div>
                </div>
                        
                        
                        
                        
                      </div>
           
                  </div>
          <div class="card-footer text-muted">
                    <button type="submit" class="btn btn-info sub_rep" name="sub_rep" style="float:right">GO</button>
                  </div>
        </div>
              </div>
    </div>
     </form>
     
                        
                         <div class="view_html_div">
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

$(document).on('click','.atten_clear',function(e)
{

    var emp_id=$(this).data('emp_id');	
    var date=$(this).data('date');	
	$.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Report_controller/atten_view", 
				cache:false,
				data:{"emp_id":emp_id,"date":date},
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


$(document).on('submit','.attn_forms',function(e)
{
    e.preventDefault();
var data=$(this).serialize();	
	$.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Report_controller/attendance_update",
				cache:false,
				data:data,
				//dataType:"json",
				beforeSend: function()
				{
					loadera_show('Loading...');
				},
				success: function(result)
				{
					
					//$(".myTable_1").dataTable();
                    $("#view_modal").modal('hide');
                   
                    $('[name="sub_rep"]').click();
					loadera_hide();
                    toastr.info('Update Succesfully');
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