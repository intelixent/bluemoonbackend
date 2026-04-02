<div class="modal-dialog modal-lg" role="document" data-backdrop="false">
                <div class="modal-content ">
          <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><b>Attendance Details</b> </h5>
                    <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  </div>
          <form name="attn_forms" class="from-horizontal attn_forms" method="post"  action="" enctype="multipart/form-data">
           
          <input type="hidden" name="emp_id" value="<?php echo $emp_id;?>" />
          <input type="hidden" name="atn_date" value="<?php echo $date;?>" />
          <div class="row modal-padding">
          <div class="col-sm-12">
            <table class="table table-bordered">
                <tr>
                    <td>Emp Name: <br/>
<span class="text-bold"><?php echo $emp_details['name'];?></span>
                    </td>

                    <td>Attendance Date: <br/>
<span class="text-bold"><?php echo $date;?></span>
                    </td>
                    </tr>

                    <tr>
                    <td colspan=2>
                    <label>Delete : </label>
                    <div class="form-group">
                 
                   <input type="radio" class="" name="delete_type" id="delete_type_1" value="1" required><label for="delete_type_1">Check Out</label><br/>
                   <input type="radio" class="" name="delete_type" id="delete_type_2" value="2" required><label for="delete_type_2">All (Both Check In & Check Out)</label>
                    </div>
                    </td>
                    </tr>

                
</table>


              </div>

             
              
             
              
              
            </div>
            
          
        
                <div class="modal-footer">
              
                <button type="submit" class="btn btn-success ">Update</button>
          <button type="button" class="btn btn-primary no-print" data-dismiss="modal">Close</button>
        </div>
                </form>
              </div>
    </div>
            
