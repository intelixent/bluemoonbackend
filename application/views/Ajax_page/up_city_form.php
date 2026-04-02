<div class="modal-dialog" role="document" data-backdrop="false">
                <div class="modal-content">
          <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><b>Update City</b> </h5>
                    <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  </div>
          <form name="product_forms" class="from-horizontal product_forms" method="post"  action="<?php echo base_url('Settings_controller/city_update');?>" enctype="multipart/form-data">
            <input type="hidden" name="city_id" value="<?php echo $city_details['city_code'];?>" />
          <div class="row modal-padding">
          <div class="col-sm-12">
                <div class="form-group">
                  <label>City Name</label>
                  <input type="text" class="form-control" name="city_name" id="" placeholder="City Name" value="<?php echo $city_details['city_name'];?>">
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
            
