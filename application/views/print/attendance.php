<html>
<style type="text/css" media="print">
@media print {

    @page {
		size: A4 landscape;
		max-height:100%; 
		max-width:100%;
		margin: 10px 10px; 
		}



	
.table-bordered, .table-bordered td, .table-bordered th {
    border: 1px solid #000000;
}
}

</style>

<style>
.table td, .table th {
	padding:5px;
	font-size:12px;
}
.table-bordered, .table-bordered td, .table-bordered th {
    border: 1px solid #000000;
}

th {
    text-align:none;
}
td
{
	vertical-align:middle !important;
	padding:20px 0px 0px 0px;
}
.myTable 
{
	table-layout:fixed;
}
.myTable thead th:nth-child(1){
  width: 3%;
}
/*.myTable thead th:nth-child(1){
  width: 2%;
}
 
.myTable thead th:nth-child(2){
  width: 11%;
}
.myTable thead th:nth-child(8),.myTable thead th:nth-child(9),.myTable thead th:nth-child(10),.myTable thead th:nth-child(11),.myTable thead th:nth-child(12){
  width: 6%
}

.myTable thead th:nth-child(4){
  width: 8%;
}
.myTable thead th:nth-child(5),.myTable thead th:nth-child(6),.myTable thead th:nth-child(7){
  width: 4%;
}*/

.hidden
{
	display:none;
}
</style>
<!--<body class="A4 landscape" onLoad="window.print()">-->
<body class="A4" onLoad="window.print()">
<?php 
$this->db->select('t1.*');
$this->db->from('employee_master as t1');
$this->db->join('login_master as t2',"t2.emp_id = t1.emp_id");
$this->db->where(array("t1.site_id"=>$site_id,"t2.role"=>"om"));
$employee_lists = $this->db->get()->result_array();

?>


<div class="card">
          <div class="card-body"> 
      
 <table class="table  table-hover table-striped table-bordered" cellspacing="0" width="100%">
 <tr>
 <th colspan="2" align="center">
 <h5 style="text-align:center !important;text-transform:uppercase">Enviro Care  - Madurai</h5>
 <h5 style="text-align:center !important;text-transform:uppercase">Attendance Reports</h5>
 <a target="_blank" href="<?php echo base_url('Print_class/daily_report?type=sales').'&from_date='.$from_date.'&site_id='.$site_id;?>" style="float:right"><i class="fa fa-print"></i></a>
 </th>
 </tr>
 <tr>
 <th  align="center"><h4>Date : <?php echo $from_date;?></h4></th>
 <th  align="center"><h4>Site : <?php echo $site_details['site_name'].' - '.$site_details['site_location'];?></h4></th>
 </tr>
 
 </table>  
        
<div class="table-responsive">
<table class="myTable display nowrap table table-hover table-striped table-bordered table-fixed" cellspacing="0" width="100%">


<thead>

<tr>
<th width="5%">Sl. No</th>
<th width="15%">Employee Name</th>
<th width="10%">In Time</th>
<th width="10%">Out Time</th>
<th width="10%">Total Hours</th>
<th >Location</th>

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
</ul>

</td>
</tr>

        <?php $i++; endforeach;?>
</tbody>
</table>

 
   

</div>
</div>
</div>

</body>
</html>