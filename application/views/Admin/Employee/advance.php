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
          <form name="advance_form" class="from-horizontal advance_form" method="post"  action="#" enctype="multipart/form-data">
          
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
                  <label>Date</label> 
                  <input type="date" class="form-control datepicker" name="adv_date" id="" placeholder="Advance Date" required>
                  </div>
              </div>

              <div class="col-sm-12">
                <div class="form-group">
                  <label>Amount</label> 
                  <input type="number" class="form-control " name="adv_amount" id="" placeholder="Advance Amount" required>
                  </div>
              </div>


              <div class="col-sm-12">
                <div class="form-group">
                  <label>Remarks</label> 
                  <textarea class="form-control" name="adv_remarks" id="" placeholder="Remarks"></textarea>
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
            <b>Employee Advance Entry </b>
            <div class="float-right mb-4">
       <a class="btn btn-eci_1 " href="#add_modal" data-toggle="modal" ><i class="fas fa-plus-circle"></i> Advance</a>
       </div>

            
            </h4>
            
            <div class="table-responsive m-t-40">
            <table  class="table table-bordered  myTable">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Advance Date</th>
                    <th>Employee Name</th>
                    <th>Amount</th>
                    <th>Remarks</th>
                   
                  </tr>
                </thead>
                <tbody>
                  <?php 
                  $i=1;
                  $adv_total =0;
                  foreach($list_advances as $list_advance):
                    $adv_total+=$list_advance['amount'];
                    ?>
                    <tr>
                      <td><?php echo $i;?></td>
                      <td><?php echo $list_advance['adv_date'];?></td>
                      <td><?php echo $list_advance['name'].'-'.$list_advance['emp_code'];?></td>
                      <td><?php echo $list_advance['amount'];?></td>
                      <td><?php echo $list_advance['remarks'];?></td>
                  </tr>
                    <?php $i++; endforeach;?>
               
               </tbody>
               <tfoot class="bg-primary text-white">
                <tr>
                  <td colspan=3>Total: </td>
                  <td colspan=2><?php echo $adv_total;?></td>
                  
                  </tr>
                  </tfoot>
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

});




$(document).on('submit','.advance_form',function(e)
{
   e.preventDefault();
	 var data=$(this).serialize();
	 
	 $.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Admin/Employee/add_advance",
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