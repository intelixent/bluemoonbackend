<div class="modal-dialog" role="document" data-backdrop="false">
                <div class="modal-content">
          <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><b>Update Site</b> </h5>
                    <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  </div>
          <form name="product_forms" class="from-horizontal product_forms" method="post"  action="<?php echo base_url('Settings_controller/designation_update');?>" enctype="multipart/form-data">
            <input type="hidden" name="des_id" value="<?php echo $des_details['des_id'];?>" />
          <div class="row modal-padding">
          <div class="col-sm-12">
                <div class="form-group">
                  <label>Designation Name</label>
                  <input type="text" class="form-control" name="des_name" id="" placeholder="Designation Name" value="<?php echo $des_details['des_name'];?>">
                  </div>
              </div>

             
              
             
              
              
            </div>
            
          
        
                <div class="modal-footer">
          <button class="btn btn-primary no-print status_submit "  id="update_statue" type="submit" ><i class="fa fa-print"></i> Update </button>
          <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
        </div>
                </form>
              </div>
    </div>
            
