<?php 
	$this->load->view($role.'/temp_top');
	?>
      <div class="modal  fade" id="view_modal">
     </div>

     <div class="modal  fade" id="add_modal">
  
            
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
            <b>Product Stock Master</b>
        

            
            </h4>
            
            <div class="table-responsive m-t-40">
            <table  class="table table-bordered  myTable_2">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Current Stock</th>
                    <th>UOM</th>
                    <th>Gross Stock Value</th>
                    <th>Tax Value</th>
                    <th>Net Stock Value</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                  $i=1;
                  $total_stock_value=0;
                  $total_stock_value_net = 0;
                  $total_stock_tax_value_array = array();
                  $total_stock_tax_value = 0;
                  foreach($list_products as $list_product):

                    $this->db->select('SUM(t1.quantity) as stock_count');
					$this->db->from('stock_in as t1');
					$this->db->where(array("t1.pro_id"=>trim($list_product['sno'])));
					$stock_list = $this->db->get()->row_array();

          $total_stock_value+=$stock_list['stock_count']*$list_product['price'];

          $stock_tax_value = ($stock_list['stock_count']*$list_product['price'])*($list_product['tax']/100);
      $total_stock_tax_value+= $stock_tax_value;
          $total_stock_tax_value_array[$list_product['tax']] = $total_stock_tax_value;
        $total_stock_value_net+= ($stock_list['stock_count']*$list_product['price'])+$stock_tax_value;
                    ?>
                    <tr>
                      <td><?php echo $i;?></td>
                      <td>
                        <?php echo $list_product['pro_name'];?> (<?php echo $list_product['tax'];?> %)<br/>
                      <div class="btn-group">
                      <button type="button" class="btn btn-sm btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <?php echo $list_product['pro_name'];?> (<?php echo $list_product['tax'];?> %)
                        <i class="mdi mdi-chevron-down"></i> </button>
                        <div class="dropdown-menu"> 
                        <a class="dropdown-item stock_update" href="javascript:void(0);" data-pro_id="<?php echo $list_product['sno'];?> " data-stock_operation="add" data-pro_detail="<?php echo $list_product['pro_name'].'~'.round($stock_list['stock_count'],2);?>">Add Stock</a> 
                        <a  class="dropdown-item stock_update" href="javascript:void(0);" data-pro_id="<?php echo $list_product['sno'];?>" data-stock_operation="remove" data-pro_detail="<?php echo $list_product['pro_name'].'~'.round($stock_list['stock_count'],2);?>"> Remove Stock</a> 
                        </div>
                  </div>
                    </td>
                    <td><?php echo $list_product['price'];?></td> 
                      <td><a class="stock_history" data-pro_id="<?php echo $list_product['sno'];?>" href="javascript:void(0)" style="text-decoration:underline !important" data-pro_detail="<?php echo $list_product['pro_name'].'~'.round($stock_list['stock_count'],2);?>"><?php echo round($stock_list['stock_count'],2);?></td>
                      <td><?php echo $list_product['uom'];?></td> 
                      <td align="right"><?php echo round($stock_list['stock_count']*$list_product['price'],2);?></td> 
                      <td align="right"><?php echo round($stock_tax_value,2);?></td> 
                      <td align="right"><?php echo round(($stock_list['stock_count']*$list_product['price'])+$stock_tax_value,2);?></td> 
                  </tr>
                    <?php $i++; endforeach;?>
               
               </tbody>

            <tfoot class="bg-dark text-white">
                <tr>
                  <td colspan=2>Warestock Value (Gross) </td>
                  <td><a href="<?php echo base_url();?>Excel_class/product_stock" target="_blank"><i class="fa fa-download text-white"></i></a></td>
                  <td colspan=5 align="right">
                    <?php echo round($total_stock_value,2);?>
                    
                  </td>

                  
                </tr>
<?php 
foreach($total_stock_tax_value_array as $key=>$total_stock_tax_value):
  ?>
                <tr>
                  <td colspan=2>Warestock Tax Value (<?php echo $key;?>%) </td>
                  <td></td>
                  <td colspan=5 align="right">
                    <?php echo round($total_stock_tax_value,2);?>
                    
                  </td>

                  
                </tr>
                <?php endforeach;?>

                <tr>
                  <td colspan=2>Warestock Net Value </td>
                  <td></td>
                  <td colspan=5 align="right">
                    <?php echo round($total_stock_value_net,2);?>
                    
                  </td>

                  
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
    $('.date_timepicker').bootstrapMaterialDatePicker({ format : 'YYYY-MM-DD HH:mm',weekStart: 0, time: true });
    
    $(".myTable_2").DataTable({ paging: false,});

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


$(document).on('click','.stock_update',function(e)
{
	 var pro_id=$(this).data('pro_id');
     var stock_operation=$(this).data('stock_operation');
     var pro_detail=$(this).data('pro_detail');
	 
	 $.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Admin/Products/stock_update",
				cache:false,
				data:{"pro_id":pro_id,"stock_operation":stock_operation,"pro_detail":pro_detail},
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


$(document).on('click','.stock_history',function(e)
{
	 var pro_id=$(this).data('pro_id');
     
     var pro_detail=$(this).data('pro_detail');
	 
	 $.ajax({
				type :'POST',
				url:"<?php echo base_url();?>Admin/Products/stock_history",
				cache:false,
				data:{"pro_id":pro_id,"pro_detail":pro_detail},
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
</script>
    <?php 
	$this->load->view($role.'/temp_footer');
	?>