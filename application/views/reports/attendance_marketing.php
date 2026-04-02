<?php 
$this->db->select('t1.*');
$this->db->from('employee_master as t1');
$this->db->join('login_master as t2',"t2.emp_id = t1.emp_id");
$this->db->where(array("t1.status"=>0,"t2.role"=>"marketing"));
$employee_lists = $this->db->get()->result_array();

?>


<div class="card">
          <div class="card-body"> 
      
 <table class="table  table-hover table-striped table-bordered">
 <tr>
 <th colspan="2" align="center">
 <h5 style="text-align:center !important;text-transform:uppercase">Enviro Care  - Madurai</h5>
 <h5 style="text-align:center !important;text-transform:uppercase">Attendance Reports Marketing</h5>
 <a target="_blank" href="<?php echo base_url('Print_class/attendance_report_marketing').'?from_date='.$from_date;?>" style="float:right"><i class="fa fa-print"></i></a>
 </th>
 </tr>
 <tr>
 <th  align="center"><h4>Date : <?php echo $from_date;?></h4></th>
 <th></th>
 </tr>
 
 </table>  
        
<div class="table-responsive">
<table class="myTable display nowrap table table-hover table-striped table-bordered table-fixed" cellspacing="0" width="100%">


<thead>

<tr>
<th>Sl. No</th>
<th>Employee Name</th>
<th>In Time</th>
<th>Out Time</th>
<th>Total Hours</th>
<th>Location</th>

</tr>
</thead>

<tbody>
    <?php 
    $i=1;
    foreach($employee_lists  as $employee_list):

        $this->db->select('t1.*');
$this->db->from('attendance as t1');
$this->db->where(array("t1.emp_id"=>$employee_list['emp_id'],"t1.date"=>$from_date));
$attendance_data = $this->db->get()->row_array();
if($attendance_data!="")
{
    if($attendance_data['in_time']!="")
    {
         
        $time_convertion= $this->Admin_modal->date_change_only_time($from_date.' '.$attendance_data['in_time']);
        $in_time= $time_convertion;
    }
    else{
        $in_time= "NA";
    }

    if($attendance_data['out_time']!="")
    {
         
        $time_convertion= $this->Admin_modal->date_change_only_time($from_date.' '.$attendance_data['out_time']);
        $out_time= $time_convertion;
    }
    else{
        $out_time= "NA";
    }

    $in_loc=$attendance_data['in_address'];
    $out_loc=$attendance_data['out_address'];

    $in_lat=$attendance_data['lat'].' | '.$attendance_data['lon'];
    $out_lat=$attendance_data['out_lat'].' | '.$attendance_data['out_lon'];

    if($attendance_data['in_time']!="" && $attendance_data['out_time'] !="")
    {
    $diff= (strtotime($attendance_data['out_time']) - strtotime($attendance_data['in_time']));
    $total  = $diff / 60;
    $total_hours        = floor ($diff / (60 * 60));
    $minutes = $diff % (60 * 60);
    $total_minutes = floor ($minutes / 60);
    $total_hours_worked = sprintf('%02dh%02dm', $total_hours, $total_minutes);
    }
    else{
        $total_hours_worked="NA";
    }
    

}
else{
$in_time="NA";
$out_time="NA";
$in_loc=$out_loc=$total_hours_worked="NA";
$in_lat=$out_lat="";
}

        ?>
<tr>
<td><?php echo $i;?></td>
<td><?php echo $employee_list['name'];?></td>
<td><?php echo $in_time;?></td>
<td><?php echo $out_time;?></td>
<td><?php echo $total_hours_worked;?></td>
<td>
<ul>
    <li>IN: <?php echo $in_loc;?></li>
    <li>OUT: <?php echo $out_loc;?></li>
    <li>In Lat | Lon : <?php echo $in_lat;?></li>
    <li>Out Lat | Lon : <?php echo $out_lat;?></li>
</ul>

</td>
</tr>

        <?php $i++; endforeach;?>
</tbody>
</table>

 
   

</div>
</div>
</div>

<?php //}?>