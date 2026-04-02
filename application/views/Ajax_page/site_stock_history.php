
<?php 
$pro_detail_exp = explode('~',$pro_detail);

$this->db->select('t1.*');
$this->db->from('counter_stock as t1');
$this->db->where(array("t1.pro_id"=>trim($pro_id),"t1.site_id"=>trim($site_id)));
$this->db->order_by('sno','desc');
$stock_lists = $this->db->get()->result_array();

?>
<div class="modal-dialog modal-lg" role="document" data-backdrop="false">
                <div class="modal-content">
          <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Counter Stocks <b> [#<?php echo $site_details['site_name'];?>]</b> </h5>
                    <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  </div>
          <form name="product_forms" class="from-horizontal product_forms" method="post"  action="<?php echo base_url('Admin/Products/stock_update_add');?>" enctype="multipart/form-data">
          
          <div class="row modal-padding">
          <div class="col-sm-12">
           

            <table class="table table-bordered" style="width:100%">

            <thead>
                <tr>
                    <th colspan=5>Product Name: <?php echo $pro_detail_exp[0];?></th>
</tr>
                <tr>
                    <th>#</th>
                    <th>Type</th>
                    <th>QTY</th>
                    <th>Notes</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $i=1;
                $current_stock=0;
                foreach($stock_lists as $stock_list):

                      $current_stock+= $stock_list['quantity'];

                    ?>
                <tr>
                    <td><?php echo $i;?></td>
                    <td><?php echo $stock_list['type'];?></td>
                    <td><?php echo $stock_list['quantity'];?></td>
                    <td><?php echo $stock_list['notes'];?></td>
                    <td><?php echo $this->Common_modal->date_change_time($stock_list['created_at']);?></td>
                </tr>
                <?php $i++; endforeach;?>
            </tbody>

            <tfoot class="bg-primary text-white">
                <tr>
                    <td colspan=2>Current Stock: </td>
                    <td colspan=3><?php echo $current_stock;?></td>
                </tr>
                </tfoot>

            </table>
                
              </div>

             
              
             
              
              
            </div>
            
          
        
                
                </form>
              </div>
    </div>
            
