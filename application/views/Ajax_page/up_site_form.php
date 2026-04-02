<div class="modal-dialog" role="document" data-backdrop="false">
                <div class="modal-content">
          <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><b>Update Site</b> </h5>
                    <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  </div>
          <form name="product_forms" class="from-horizontal product_forms" method="post"  action="<?php echo base_url('Settings_controller/site_update');?>" enctype="multipart/form-data">
            <input type="hidden" name="site_id" value="<?php echo $site_details['site_id'];?>" />
          <div class="row modal-padding">
          <div class="col-sm-12">
                <div class="form-group">
                  <label>Site Code</label>
                  <input type="text" class="form-control" name="site_code" id="" value="<?php echo $site_details['site_code'];?>" placeholder="Site Code">
                  </div>
              </div>
          <div class="col-sm-12">
                <div class="form-group">
                  <label>Site Name</label>
                  <input type="text" class="form-control" name="site_name" id="" value="<?php echo $site_details['site_name'];?>" placeholder="Site Name">
                  </div>
              </div>

              <div class="col-sm-12">
                <div class="form-group">
                  <label>Site Location</label>
                  <input type="text" class="form-control" name="site_loc" id="" value="<?php echo $site_details['site_location'];?>" placeholder="Site Location">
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
            
