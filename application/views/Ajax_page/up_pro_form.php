<div class="modal-dialog" role="document" data-backdrop="false">
                <div class="modal-content">
          <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><b>Update Product</b> </h5>
                    <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  </div>
          <form name="pro_update" class="from-horizontal" method="post"  action="<?php echo base_url('Admin/Products/update');?>" enctype="multipart/form-data">
          <input type="hidden" name="pro_id" value="<?php echo $product_detail['sno'];?>" />
          <div class="row modal-padding">
            <div class="col-sm-12">
                <div class="form-group">
                <label>Product Name</label> 
                  <input type="text" class="form-control" name="pro_name" id="" placeholder="Product Name" value="<?php echo $product_detail['pro_name'];?>" required>
                  </div>
              </div>


              <div class="col-sm-6">
                <div class="form-group">
                  <label>Price</label> 
                  <input type="text" class="form-control" name="price" id="" placeholder="Price" value="<?php echo $product_detail['price'];?>" required>
                  </div>
              </div>

              <div class="col-sm-6">
                <div class="form-group">
                  <label>Uom</label> 
                  <select class="form-control " name="uom" required>
                  <option value="">Choose Uom</option>
                  <option value="Litre" <?php echo ($product_detail['uom']=="Litre" ? "selected" : "");?>>Litre</option>
                  <option value="Kg" <?php echo ($product_detail['uom']=="Kg" ? "selected" : "");?>>Kg</option>
                  <option value="Nos" <?php echo ($product_detail['uom']=="Nos" ? "selected" : "");?>>Nos</option>
                 
                  </select>
                  </div>
              </div>

              <div class="col-sm-6">
                <div class="form-group">
                  <label>Tax (%)</label> 
                  <select class="form-control " name="tax" required>
                  <option value="">Choose Tax</option>
                  <option value="5" <?php echo ($product_detail['tax']=="5" ? "selected" : "");?>>5</option>
                  <option value="18" <?php echo ($product_detail['tax']=="18" ? "selected" : "");?>>18</option>
                  <option value="12" <?php echo ($product_detail['tax']=="12" ? "selected" : "");?>>12</option>
                 
                 
                  </select>
                  </div>
              </div>

              <div class="col-sm-6 d-none">
                <div class="form-group">
                  <label>Openning Stock</label> 
                  <input type="text" class="form-control" name="stock" id="" placeholder="Openning Stock" value="<?php echo $product_detail['opening_stock'];?>" required>
                  </div>
              </div>

              

              
            </div>
            
          
        
                <div class="modal-footer">
          <button class="btn btn-primary no-print  "  id="update_statue" type="submit" ><i class="fa fa-print"></i> Update </button>
          <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
        </div>
                </form>
              </div>
    </div>