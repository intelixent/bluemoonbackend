
<?php 
$pro_detail_exp = explode('~',$pro_detail);

$this->db->select('t1.*');
$this->db->from('stock_in as t1');
$this->db->where(array("t1.pro_id"=>trim($pro_id)));
$this->db->where_in("t1.type",array("Opening","Add"));
$this->db->order_by('sno','desc');
$stock_lists = $this->db->get()->result_array();

$this->db->select('t1.*');
$this->db->from('stock_in as t1');
$this->db->where(array("t1.pro_id"=>trim($pro_id)));
$this->db->where_in("t1.type",array("Transfer","Remove"));
$this->db->order_by('sno','desc');
$stock_out_lists = $this->db->get()->result_array();

?>
<div class="modal-dialog modal-xl" role="document" data-backdrop="false">
                <div class="modal-content">
          <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Product Stocks <b> [#<?php echo $pro_detail_exp[0];?>]</b> </h5>
                    <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  </div>
          <form name="product_forms" class="from-horizontal product_forms" method="post"  action="<?php echo base_url('Admin/Products/stock_update_add');?>" enctype="multipart/form-data">
          
          <div class="row modal-padding">
          <div class="col-sm-6">
           

            <table class="table table-bordered" style="width:100%">

            <thead class="bg-dark text-white">
                <tr ><th colspan=5>Stock In</th></tr>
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
                $current_stock_in=0;
                foreach($stock_lists as $stock_list):

                      $current_stock_in+= $stock_list['quantity'];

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
                    <td colspan=2>Total Stock In: </td>
                    <td colspan=3><?php echo $current_stock_in;?></td>
                </tr>
                </tfoot>

            </table>
                
              </div>

              <div class="col-sm-6">
           

            <table class="table table-bordered" style="width:100%">

            <thead class="bg-secondary text-white">
                <tr ><th colspan=5>Stock Out</th></tr>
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
                $current_stock_out=0;
                foreach($stock_out_lists as $stock_list):

                      $current_stock_out+= abs($stock_list['quantity']);

                    ?>
                <tr>
                    <td><?php echo $i;?></td>
                    <td><?php echo $stock_list['type'];?></td>
                    <td><?php echo abs($stock_list['quantity']);?></td>
                    <td><?php echo $stock_list['notes'];?></td>
                    <td><?php echo $this->Common_modal->date_change_time($stock_list['created_at']);?></td>
                </tr>
                <?php $i++; endforeach;?>
            </tbody>

            <tfoot class="bg-primary text-white">
                <tr>
                    <td colspan=2>Total Stock Out: </td>
                    <td colspan=3><?php echo $current_stock_out;?></td>
                </tr>
                </tfoot>

            </table>
                
              </div>

             
              
             
              
              
            </div>
            
          
        
                
                </form>

                <div class="modal-footer">
          <button class="btn btn-success btn-block no-print status_submit "  id="update_statue" type="submit">Available Stock : <span style="font-size:20px"><?php echo isset($pro_detail_exp[1]) ? $pro_detail_exp[1] : '0';?> </span> </button>
         
        </div>

              </div>

              
    </div>
            
