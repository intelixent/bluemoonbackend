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
                  <select class="select_common" name="emp_name" id="emp_name" style="width:100%" required>
                    <option value="">Choose Employee</option>
                      <?php 
		        foreach($list_employee as $list_employee_1):
		        ?>
                      <option value="<?php echo $list_employee_1['emp_id'];?>"><?php echo $list_employee_1['name'].'-'.$list_employee_1['emp_code'] ;?></option>
                      <?php endforeach;?>
                    </select>
                  </div>
              </div>


              <div class="col-sm-12">
                <div class="form-group">
                  <label>Permission Date</label> 
                  <input type="text" class="form-control date_timepicker" name="per_date" id="" placeholder="Permission Date" required>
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
                                        
            <h4 class="card-title mb-4" >
            <b>Employee Permission</b>
            <div class="float-right mb-4">
       <a class="btn btn-eci_1 " href="#add_modal" data-toggle="modal" ><i class="fas fa-plus-circle"></i> Permission</a>
       </div>

            
            </h4>
            
            <div class="table-responsive m-t-40">
            <table  class="table table-bordered  myTable">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Permission Date</th>
                    <th>Name</th>
                  
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                  $i=1;
                  foreach($list_permission as $list_permission_1):
                    ?>
                    <tr>
                      <td><?php echo $i;?></td>
                      <td><?php echo $list_permission_1['permission_date_log'];?></td>
                      <td><?php echo $list_permission_1['name'].'-'.$list_permission_1['emp_code'];?></td>
                      <td></td>
                  </tr>
                    <?php $i++; endforeach;?>
               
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
    $('.date_timepicker').bootstrapMaterialDatePicker({ format : 'YYYY-MM-DD HH:mm',weekStart: 0, time: true });
	<?php 
if($this->session->flashdata('not'))
{
?>
toastr.info('<?php echo $this->session->flashdata('not');?>');
<?php }?> 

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
					location.reload(-1);
				//	loadera_hide();
          
				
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