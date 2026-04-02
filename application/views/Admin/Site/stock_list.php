<div class="card">
          
          <div class="my_style card-body">
<div class="table-responsive m-t-40">
            <table  class="table table-bordered  myTable_2">
                <thead>
                  <tr>
                  <th>#</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>UOM</th>
                    <th>Available Stock</th>
                    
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
					$this->db->from('counter_stock as t1');
					$this->db->where(array("t1.pro_id"=>trim($list_product['sno']),"t1.site_id"=>trim($site_id)));
					$stock_list = $this->db->get()->row_array();
if(round($stock_list['stock_count'],2)>0)
{
    $bg_colr = "green";
}
else
{
    $bg_colr = "red";
}

$total_stock_value+=$stock_list['stock_count']*$list_product['price'];

$stock_tax_value = ($stock_list['stock_count']*$list_product['price'])*($list_product['tax']/100);
$total_stock_tax_value+= $stock_tax_value;
$total_stock_tax_value_array[$list_product['tax']] = $total_stock_tax_value;
$total_stock_value_net+= ($stock_list['stock_count']*$list_product['price'])+$stock_tax_value;

                    ?>
                    <tr>
                      <td><?php echo $i;?></td>

                      <td>
                         <?php echo $list_product['pro_name'];?>
                      <div class="btn-group">
                      <button type="button" class="btn btn-sm btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <?php echo $list_product['pro_name'];?> (<?php echo $list_product['tax'];?> %)
                        <i class="mdi mdi-chevron-down"></i> </button>
                        <div class="dropdown-menu"> 
                        <a class="dropdown-item stock_update" href="javascript:void(0);" data-pro_id="<?php echo $list_product['sno'];?> " data-stock_operation="add" data-site_id="<?php echo $site_id;?> " data-pro_detail="<?php echo $list_product['pro_name'].'~'.round($stock_list['stock_count'],2);?>">Add Stock</a> 
                        <a  class="dropdown-item stock_update" href="javascript:void(0);" data-pro_id="<?php echo $list_product['sno'];?>" data-stock_operation="remove" data-site_id="<?php echo $site_id;?> " data-pro_detail="<?php echo $list_product['pro_name'].'~'.round($stock_list['stock_count'],2);?>"> Remove Stock</a> 
                        </div>
                  </div>
                    </td>
                    <td><?php echo round($list_product['price'],2);?></td> 
                    <td><?php echo $list_product['uom'];?></td>
                    <td align="center" ><a class="stock_history" data-pro_id="<?php echo $list_product['sno'];?>" href="javascript:void(0)" style="text-decoration:underline !important" data-pro_detail="<?php echo $list_product['pro_name'].'~'.round($stock_list['stock_count'],2);?>" data-site_id="<?php echo $site_id;?> "><?php echo round($stock_list['stock_count'],2);?></td>
                    <td align="right"><?php echo round($stock_list['stock_count']*$list_product['price'],2);?></td> 
                      <td align="right"><?php echo round($stock_tax_value,2);?></td> 
                      
                      <td align="right"><?php echo round(($stock_list['stock_count']*$list_product['price'])+$stock_tax_value,2);?></td>
                      
                  </tr>
                    <?php $i++; endforeach;?>
               
               </tbody>
               <tfoot class="bg-dark text-white">
                <tr>
                  <td colspan=2>Stock Value (Gross) </td>
                  <td></td>
                  <td colspan=5 align="right">
                    <?php echo round($total_stock_value,2);?>
                    
                  </td>

                  
                </tr>
<?php 
foreach($total_stock_tax_value_array as $key=>$total_stock_tax_value):
  ?>
                <tr>
                  <td colspan=2>Stock Tax Value (<?php echo $key;?>%) </td>
                  <td></td>
                  <td colspan=5 align="right">
                    <?php echo round($total_stock_tax_value,2);?>
                    
                  </td>

                  
                </tr>
                <?php endforeach;?>

                <tr>
                  <td colspan=2>Stock Net Value </td>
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