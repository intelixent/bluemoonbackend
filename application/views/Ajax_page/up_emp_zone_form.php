<div class="modal-dialog" role="document" data-backdrop="false">
                <div class="modal-content">
          <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><b>Allocate Zone</b> </h5>
                    <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  </div>
          <form name="product_forms" class="from-horizontal product_forms" method="post"  action="<?php echo base_url('Admin/Employee/zone_alocate');?>" enctype="multipart/form-data">
          <input type="hidden" name="emp_id" value="<?php echo $emp_id;?>" />
          <div class="row modal-padding">
          <div class="col-sm-12">
          <div class="form-group">
                   <label>Choose Zone</label>
                  <select class="form-control select_common_1" name="zone" required>
                  <option value="">Choose Zone</option>
                  <?php 
                  foreach($zone_masters as $zone_master)
                  {
                    if($emp_details['zone_id']==$zone_master['id'])
                    {
                      $selected="selected";
                    }
                    else{
                      $selected="";
                    }
                  ?>
                 <option value="<?php echo $zone_master['id'];?>" <?php echo $selected;?> ><?php echo $zone_master['zone_name'];?></option>
                  <?php }?>
                  
                 
                  </select>
                    </div>
            
              
             
              
              
            </div>
            
          
        
                <div class="modal-footer">
          <button class="btn btn-primary no-print status_submit "  id="update_statue" type="submit" ><i class="fa fa-print"></i> Update </button>
          <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
        </div>
                </form>
              </div>
    </div>
            
