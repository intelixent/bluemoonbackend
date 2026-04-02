<div class="modal-dialog modal-lg" role="document" data-backdrop="false">
                <div class="modal-content ">
          <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><b>Attendance</b> </h5>
                    <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  </div>
          <form name="add_attn_forms" class="from-horizontal add_attn_forms" method="post"  action="" enctype="multipart/form-data">
           
          <input type="hidden" name="emp_id" value="<?php echo $emp_id;?>" />
          <input type="hidden" name="atn_date" value="<?php echo $date;?>" />
          <div class="row modal-padding">
          <div class="col-sm-12">
            <?php 
if($attendance_details!="")
{
    $in_time= $attendance_details['in_time'];

    $in_loc=$attendance_details['in_address'];
    $out_loc=$attendance_details['out_address'];

    $loc = '<ul><li>IN : <i class="fa fa-map-marker"></i> '.$in_loc.'</li><li>OUT : <i class="fa fa-map-marker"></i> '.$out_loc.'</li></ul>';

    $out_time= ($attendance_details['out_time']!="" && $attendance_details['out_time']!=null ? $attendance_details['out_time'] : "");
}
else{
    $in_time=$out_time='';
    $in_loc=$out_loc=$loc='';
}
            ?>
            <table class="table table-bordered" width="100%">
                <tr>
                    <td>Emp Name: <br/>
<span class="text-bold"><?php echo $emp_details['name'];?></span>
                    </td>

                    <td>Attendance Date: <br/>
<span class="text-bold"><?php echo $date;?></span>
                    </td>
                    </tr>

                    <tr>
                    <td>
                    <label>In Time : </label>
                    <div class="form-group">
                 
                   <input type="text" class="form-control" name="in_time" id="in_time" value="<?php echo $in_time;?>" required>
                 <label>Ex: HH:MM (24 Hours Format)</label>
               
                    </div>
                    </td>
                    <td>
                    <label>Out Time : </label>
                    <div class="form-group">
                 
                   <input type="text" class="form-control" name="out_time" id="out_time" value="<?php echo $out_time;?>">
                   <label>Ex: HH:MM (24 Hours Format)</label>
                    </div>
                    </td>
                    </tr>

                    <tr> 
                      <td colspan=2>
                        <?php echo $loc; ?>
</td>
           </tr>

                
</table>


              </div>

             
              
             
              
              
            </div>
            
          
        
                <div class="modal-footer">
              <?php 
              if($this->session->userdata('role')=="admin"){
                ?>
                <button type="submit" class="btn btn-success ">Update</button>
                <?php }?>
          <button type="button" class="btn btn-primary no-print" data-dismiss="modal">Close</button>
        </div>
                </form>
              </div>
    </div>
            
