
<div class="modal-dialog modal-lg" role="document" data-backdrop="false">
                <div class="modal-content">
          <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Product Request Transfer Form <b> [#<?php echo $request_detail['request_no'];?>]</b> </h5>
                    <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  </div>
          <form name="product_forms" class="from-horizontal product_forms" method="post"  action="<?php echo base_url('Admin/Site/transfer_stock');?>" enctype="multipart/form-data">
          <input type="hidden" class="form-control" name="request_id" value="<?php echo $req_id;?>">
          <input type="hidden" class="form-control" name="site_id" value="<?php echo $request_detail['site_id'];?>">
          <div class="row modal-padding">
          <div class="col-sm-12">
            <table class="table table-bordered" style="width:100%">
                <tr>
                     <td><b>Request For<b> <br/>  <?php echo $request_detail['site_name'];?></td>
                     <td><b>Request By<b> <br/>  <?php echo $request_detail['created_name'];?></td>
                     <td><b>Request At<b> <br/>  <?php echo $request_detail['created_at'];?></td>
                </tr>
            </table>
<h3 align="center">Request List</h3>
<?php 
$i=1;
$request_lists = json_decode($request_detail['product_list'],true);

?>
            <table class="table table-bordered" style="width:100%">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Request QTY</th>
                    <th>Transfer QTY</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                
                foreach($request_lists['request_list'] as $request_list):

                        $this->db->select('t1.*');
                        $this->db->from('product_master as t1');
                        $this->db->where(array("t1.sno"=>$request_list['pro_id']));
                        $this->db->order_by("t1.sno","DESC");
                        $product_detail = $this->db->get()->row_array();

                    ?>
                <tr>
                    <td><?php echo $i;?></td>
                    <td><?php echo $product_detail['pro_name'];?> [<?php echo $product_detail['uom'];?>]</td>
                    <td><?php echo $request_list['quantity'];?></td>
                    <td>
                    <input type="hidden" class="form-control" name="transfer_pro_id[]" value="<?php echo $request_list['pro_id'];?>" required>
                        <input type="number" step="any" min="0.01" class="form-control" name="transfer_qty[]" placeholder="Transfer Qty" max="<?php echo $request_list['quantity'];?>" required></td>
                </tr>
                <?php $i++; endforeach;?>
            </tbody>

            </table>
                
              </div>

             
              
             
              
              
            </div>
            
            <div class="modal-footer">
          <button class="btn btn-primary no-print status_submit" id="update_statue" type="submit"> <i class="fa fa-print"></i> Transfer Stock</button>
          <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
        </div>
        
                
                </form>
              </div>
    </div>
            
