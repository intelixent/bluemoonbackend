
<?php 
	$this->load->view($role.'/temp_top');
	?>
    
     <div class="modal  fade" id="view_modal">
     </div>
    <div class="modal  fade" id="product_modal">
      <div class="modal-dialog" role="document" data-backdrop="false">
                <div class="modal-content">
          <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><b>Add State</b> </h5>
                    <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  </div>
          <form name="product_forms" class="from-horizontal product_forms" method="post"  action="<?php echo base_url('Settings_controller/state_insert');?>" enctype="multipart/form-data">
          
          <div class="row modal-padding">
            <div class="col-sm-12">
                <div class="form-group">
                  <label>State Name</label>
                  <input type="text" class="form-control" name="state_name" id="" placeholder="State Name">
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
                                    <div class="float-right mb-4">
       <a class="btn btn-bb " data-toggle="modal" href="#product_modal"><i class="fas fa-plus-circle"></i> State</a>
       </div>
                                        <h4 class="card-title mb-4"><b>State Master</b></h4>
                                        
        <div class="table-responsive">
                                        <table  class="table table-bordered  myTable">
                                            <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>State Name</th>
                                               
                                                <th>Action</th>
                                              
                                            </tr>
                                            </thead>
                                            
                                            <tbody>
                                            <?php 
											$i=1;
											foreach($state_masters as $state_master):
											
											
											?>
                                            <tr>
                                            <td><?php echo $i;?></td>
                                            
                                            <td><?php echo $state_master['state_name'];?></td>
                                          
                                           
                                            <td><div class="btn-group mr-1 mt-2">
                                                <button class="btn <?php echo ($state_master['status']==0 ? "btn-primary" : "btn-danger");?> btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                   Action <i class="mdi mdi-chevron-down"></i>
                                                </button>
                                                <div class="dropdown-menu">
<a class="dropdown-item update_state" href="javascript:void(0)" data-state_id="<?php echo $state_master['state_code'];?>">Update</a>
                                                    
                                                     <?php if($state_master['status']==0) { ?>
                      <a class="dropdown-item operation" href="javascript:void(0);" data-id="<?php echo $state_master['state_code'];?>" data-oper_type="1" data-key="<?php echo base64_encode("state_master~state_code");?>"><i class="fa fa-lock text-danger"></i> In-Active</a> 
                       <?php }else{?>
                        <a class="dropdown-item operation" href="javascript:void(0);" data-id="<?php echo $state_master['state_code'];?>" data-oper_type="0" data-key="<?php echo base64_encode("state_master~state_code");?>"><i class="fa fa-unlock text-success"></i> Active</a> 
                          <div class="dropdown-divider"></div>
                       <a class="dropdown-item operation" href="javascript:void(0);" data-id="<?php echo $state_master['state_code'];?>" data-oper_type="2" data-key="<?php echo base64_encode("state_master~state_code");?>"><i class="fa fa-trash text-danger"></i> Delete</a> 
                       <?php }?>
                       
                                                    
                                                    
                                                    
                                            </div></td>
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

	<?php 
if($this->session->flashdata('not'))
{
?>
toastr.info('<?php echo $this->session->flashdata('not');?>');
<?php }?> 


$(document).on('click','.update_state',function(e)
{
var state_id=$(this).data('state_id');	
	$.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Settings_controller/state_update_form",
				cache:false,
				data:{"state_id":state_id},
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