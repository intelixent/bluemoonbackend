<?php 
	$this->load->view($role.'/temp_top');
	?>
      <div class="modal  fade" id="view_modal">
     </div>

     <div class="modal  fade" id="add_modal">
      <div class="modal-dialog" role="document" data-backdrop="false">
                <div class="modal-content">
          <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><b>Add Product</b> </h5>
                    <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  </div>
          <form name="pro_submit" class="from-horizontal" method="post"  action="<?php echo base_url('Admin/Products/insert');?>" enctype="multipart/form-data">
          
          <div class="row modal-padding">
            <div class="col-sm-12">
                <div class="form-group">
                <label>Product Name</label> 
                  <input type="text" class="form-control" name="pro_name" id="" placeholder="Product Name" required>
                  </div>
              </div>


              <div class="col-sm-6">
                <div class="form-group">
                <label>Gross Price[Before Tax]</label> 
                  <input type="text" class="form-control" name="price" id="" placeholder="Price" required>
                  </div>
              </div>

              <div class="col-sm-6">
                <div class="form-group">
                  <label>Uom</label> 
                  <select class="form-control " name="uom" required>
                  <option value="">Choose Uom</option>
                  <option value="Litre">Litre</option>
                  <option value="Kg">Kg</option>
                  <option value="Nos">Nos</option>
                 
                  </select>
                  </div>
              </div>


              <div class="col-sm-6">
                <div class="form-group">
                  <label>Tax (%)</label> 
                  <select class="form-control " name="tax" required>
                  <option value="">Choose Tax</option>
                  <option value="5">5</option>
                  <option value="12">12</option>
                  <option value="18">18</option>
                 
                 
                  </select>
                  </div>
              </div>

              <div class="col-sm-6">
                <div class="form-group">
                  <label>Openning Stock</label> 
                  <input type="text" class="form-control" name="stock" id="" placeholder="Openning Stock" required>
                  </div>
              </div>

              

              
            </div>
            
          
        
                <div class="modal-footer">
          <button class="btn btn-primary no-print  "  id="update_statue" type="submit" ><i class="fa fa-print"></i> Submit </button>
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
            <b>Product Master</b>
            <div class="float-right mb-4">
       <a class="btn btn-eci_1 " href="#add_modal" data-toggle="modal" ><i class="fas fa-plus-circle"></i> Add Product</a>
       </div>

            
            </h4>
            
            <div class="table-responsive m-t-40">
            <table  class="table table-bordered  myTable">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>UOM</th>
                    <th>Gross Price</th>
                    <th>Tax</th>
                    <th>Net</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                  $i=1;
                  foreach($list_products as $list_product):
                    $tax_value = $list_product['price']*($list_product['tax']/100);
    
                    $mrp_value= round($list_product['price']+$tax_value,2);
                    ?>
                    <tr>
                      <td><?php echo $i;?></td>
                      <td><?php echo $list_product['pro_name'];?></td>
                      <td><?php echo $list_product['uom'];?></td>
                      <td><?php echo $list_product['price'];?></td>
                      <td><?php echo $list_product['tax'];?> %</td>
                      <td><?php echo $mrp_value;?></td>
                      <td><div class="btn-group mr-1 mt-2">
                                                <button class="btn <?php echo ($list_product['status']==0 ? "btn-primary" : "btn-danger");?> btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                   Action <i class="mdi mdi-chevron-down"></i>
                                                </button>
                                                <div class="dropdown-menu">
<a class="dropdown-item update_product" href="javascript:void(0)" data-pro_id="<?php echo $list_product['sno'];?>">Update</a>
                                                    
                                                     <?php if($list_product['status']==0) { ?>
                      <a class="dropdown-item operation" href="javascript:void(0);" data-id="<?php echo $list_product['sno'];?>" data-oper_type="1" data-key="<?php echo base64_encode("product_master~sno");?>"><i class="fa fa-lock text-danger"></i> In-Active</a> 
                       <?php }else{?>
                        <a class="dropdown-item operation" href="javascript:void(0);" data-id="<?php echo $list_product['sno'];?>" data-oper_type="0" data-key="<?php echo base64_encode("product_master~sno");?>"><i class="fa fa-unlock text-success"></i> Active</a> 
                          <div class="dropdown-divider"></div>
                       <a class="dropdown-item operation" href="javascript:void(0);" data-id="<?php echo $list_product['sno'];?>" data-oper_type="2" data-key="<?php echo base64_encode("product_master~sno");?>"><i class="fa fa-trash text-danger"></i> Delete</a> 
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
    $('.date_timepicker').bootstrapMaterialDatePicker({ format : 'YYYY-MM-DD HH:mm',weekStart: 0, time: true });
	<?php 
if($this->session->flashdata('not'))
{
?>
toastr.info('<?php echo $this->session->flashdata('not');?>');
<?php }?> 

});


$(document).on('click','.update_product',function(e)
{
var pro_id=$(this).data('pro_id');	
	$.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Admin/Products/product_update_form",
				cache:false,
				data:{"pro_id":pro_id},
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
</script>
    <?php 
	$this->load->view($role.'/temp_footer');
	?>