<div class="card">
          <div class="card-body"> 
          <form method="post" class="put_transfer_list" name="put_transfer_list">

          
          <input type="hidden" id="transfer_from_site_id" name="transfer_from_site_id" value="<?php echo $from_site_id;?>"/>
          <input type="hidden" id="transfer_to_site_id" name="transfer_to_site_id" value="<?php echo $to_site_id;?>"/>
          <input type="hidden" id="transfer_date" name="transfer_date" value="<?php echo $transfer_date;?>"/>
            <div class="row">
                <div class="col-lg-7">

                    <div class="form-group">
                    <label class="control-label">Choose Product </label>
                    <select class="select_common_1 " name="choose_product" id="choose_product" style="width:100%">
                    <option value="">Choose Product</option>
                    <?php 
                    foreach($list_products as $list_product):
                        $this->db->select('SUM(t1.quantity) as stock_count');
                        $this->db->from('counter_stock as t1');
                        $this->db->where(array("t1.pro_id"=>trim($list_product['sno']),"t1.site_id"=>trim($from_site_id)));
                        $stock_list = $this->db->get()->row_array();

                        if($stock_list['stock_count'] > 0)
                        {
                    ?>
                    <option value="<?php echo $list_product['sno'];?>"><?php echo $list_product['pro_name']?> - Available Stock: <?php echo round($stock_list['stock_count'],2);?> </option>
                    <?php } endforeach;?>
                    </select>
                    </div>
                </div>
                <div class="col-lg-3 ">
                <div  class="mt-4">
                <button type="button" class="btn  btn-info add_to_transfer_list" style="float:left"><i class="fa fa-plus"></i> Add</button>
                </div>
                </div>
            </div>

            <input type="hidden" id="item_addition_method" value="1"/>
            <input type="hidden" id="product_row_count" value="0"/>	

            <div class="row">
            <div class="col-lg-12">
                <table class="table table-bordered" id="purchase_table">
                <thead class="bg-info text-white">
                <tr>
                <th>Product Name</th>
                <th>Current Stock</th>
                <th>Transfer Qty</th>
                <th></th>
                </tr>
                </thead>
                <tbody>
                </tbody>

                </table>
           </div>
            </div>
            <div class="card-footer"> 
            <button type="submit" class="btn btn-block btn-success transfer_btn d-none" style="float:right">Transfer</button>
            </div>
        </form>
</div>
</div>