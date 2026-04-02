<?php 
$where=array("t1.status" =>'0','t1.sno'=>$pro_id);
$this->db->select("t1.*");
$this->db->from("product_master as t1");
$this->db->where($where);
$product_info = $this->db->get()->row_array();


$this->db->select('SUM(t1.quantity) as stock_count');
$this->db->from('counter_stock as t1');
$this->db->where(array("t1.pro_id"=>trim($pro_id),"t1.site_id"=>trim($transfer_from_site_id)));
$stock_list = $this->db->get()->row_array();

?>
<tr class="product_row">
<td>
<input type="hidden" name="transfer_pro_id[]" class="form-control transfer_pro_id" value="<?php echo $pro_id;?>">
<?php echo $product_info['pro_name'].'&nbsp;|&nbsp;'.$product_info['uom'];?>
</td>
<td><?php echo round($stock_list['stock_count'],2);?></td>
<td>
<input type="number" class="form-control transfer_qunatity" name="transfer_qunatity[]" max="<?php echo round($stock_list['stock_count'],2);?>" required size="4" step=".01"/>
</td>
<td>
<a class="remove_pro" href="javascript:void(0);"><i class="fas fa-trash text-danger"></i></a>
</td>
</tr>