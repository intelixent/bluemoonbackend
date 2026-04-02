<?php 
	$this->load->view($role.'/temp_top');
	?>
      <div class="modal  fade" id="view_modal">
     </div>

     <div class="modal  fade" id="add_modal"></div>
   
            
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
            <b>Product Request Master</b>
            

            
            </h4>
            
            <div class="table-responsive m-t-40">
            <table  class="table table-bordered  myTable">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Request Id</th>
                    <th>Site Name</th>
                    <th>Requested By</th>
                    <th>Requested At</th>
                    
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                  $i=1;
                  foreach($list_requests as $list_request):

                    if($list_request['request_status']==0)
                    {
                        $status='<span class="badge badge-warning">In Request</span>';
                    }
                    else{
                        $status='<span class="badge badge-success">Transfered</span>';
                    }
                    ?>
                    <tr>
                      <td><?php echo $i;?></td>
                      <td>
                      <div class="btn-group">
                      <button type="button" class="btn btn-sm btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <?php echo $list_request['request_no'];?>
                        <i class="mdi mdi-chevron-down"></i> </button>
                        <div class="dropdown-menu"> 
                        <a class="dropdown-item request_view" href="javascript:void(0);" data-req_id="<?php echo $list_request['sno'];?>">Request Details</a>

                        <?php
                        if($list_request['request_status']==0)
                        {
                            ?>
                        <a class="dropdown-item stock_transfer" href="javascript:void(0);" data-req_id="<?php echo $list_request['sno'];?>">Transfer</a> 
                        <a class="dropdown-item transfer_delete" href="javascript:void(0);" data-req_id="<?php echo $list_request['sno'];?>">Delete</a> 
                        <?php }else{?>
                        <a class="dropdown-item stock_transfer_detail" href="javascript:void(0);" data-req_id="<?php echo $list_request['sno'];?>">Transfer Details</a>
                        <?php }?>

                        </div>
                  </div>
                    </td>
                      <td><?php echo $list_request['site_name'];?></td>
                      <td><?php echo $list_request['created_name'];?></td>
                      <td><?php echo $list_request['created_at'];?></td>
                      <td><?php echo $status;?></td>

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




$(document).on('click','.request_view',function(e)
{
	 var req_id=$(this).data('req_id');
    
	 $.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Admin/Site/request_view",
				cache:false,
				data:{"req_id":req_id},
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


$(document).on('click','.stock_transfer',function(e)
{
	 var req_id=$(this).data('req_id');
    
	 $.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Admin/Site/transfer_request_view",
				cache:false,
				data:{"req_id":req_id},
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



$(document).on('click','.stock_transfer_detail',function(e)
{
	 var req_id=$(this).data('req_id');
    
	 $.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Admin/Site/transfer_detail_view",
				cache:false,
				data:{"req_id":req_id},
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

$(document).on('click','.transfer_delete',function(e)
 {
	
	 var req_id=$(this).data('req_id');
	  
	  Swal.fire({
          title: "Are you sure ? You Want to Delete",
		  type: "warning",
		  showCancelButton: !0,
		  reverseButtons: !0,
        }).then((willDelete) => {
			
			 if (willDelete.value==true) {
				 $.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Admin/Site/transfer_delete",
				cache:false,
				data:{"req_id":req_id},
				//dataType:"json",
				beforeSend: function()
				{
					loadera_show('Loading...');
				},
				success: function(data)
				{
					loadera_hide();
					
					location.reload(-1);
				
				},
				error:function(err,sts,xh)
				{
					console.log(err.responseText);
				}
			});
			
			 }
			 
            });
 });

$(document).on('submit', '.product_forms', function () {
    let $btn = $(this).find('.status_submit');

    // prevent double click
    if ($btn.prop('disabled')) {
        return false;
    }

    $btn.prop('disabled', true);
    $btn.html('<i class="fa fa-spinner fa-spin"></i> Transferring...');
});
</script>
    <?php 
	$this->load->view($role.'/temp_footer');
	?>