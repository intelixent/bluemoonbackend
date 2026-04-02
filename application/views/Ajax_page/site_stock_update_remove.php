<?php 

$pro_detail_exp = explode('~',$pro_detail);

?>

<div class="modal-dialog" role="document" data-backdrop="false">

                <div class="modal-content">

          <div class="modal-header bg-danger">

                    <h5 class="modal-title" id="modalTitle">Remove Stock <b> [<?php echo $pro_detail_exp[0];?>]</b> </h5>

                    <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

                  </div>

          <form name="site_stock_remove_forms" class="from-horizontal site_stock_remove_forms" method="post"  action="" enctype="multipart/form-data">

            <input type="hidden" name="pro_id" value="<?php echo $pro_id;?>" />

            <input type="hidden" name="stock_operation" value="<?php echo $stock_operation;?>" />

            <input type="hidden" name="site_id" value="<?php echo $site_id;?>" />

          <div class="row modal-padding">

          <div class="col-sm-12">

                <div class="form-group">

                  <label>Quantity</label>

                  <input type="number" class="form-control" name="quantity" id="" placeholder="Stock Remove Quantity" step="0.1" value="">

                  <label class="text-danger">Current Stock: <?php echo isset($pro_detail_exp[1]) ? $pro_detail_exp[1] : '0';?></label>

                  </div>

              </div>



             

              

             

              

              

            </div>

            

          

        

                <div class="modal-footer">

          <button class="btn btn-primary no-print status_submit "  id="update_statue" type="submit" ><i class="fa fa-print"></i> Update Stock</button>

          <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>

        </div>

                </form>

              </div>

    </div>

            

