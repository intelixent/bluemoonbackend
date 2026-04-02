<?php 

$query_date = $year.'-'.$month.'-01';
$from_date=date('Y-m-01', strtotime($query_date));
$cur_month = date('m');
$cur_day = date('d');
if($month==$cur_month)
{
    $to_date= date('Y-m-d');
}
else{
    $to_date= date('Y-m-t', strtotime($query_date));
}

$date_list=$this->Admin_modal->getDatesFromRange($from_date,$to_date);

$sat_days_list = $this->Admin_modal->getSunday($from_date, $to_date, 6);
$mon_days_list = $this->Admin_modal->getSunday($from_date, $to_date, 1);

$lop_date_array = array();

foreach($date_list as $date_list_1):

    $date_no=explode(' ',$date_list_1);
    $unixTimestamp = strtotime($date_list_1);
    $dayOfWeek = date("D", $unixTimestamp);
    $f_date=$this->Admin_modal->date_MMtomm($date_list_1);

$this->db->select('t1.*');
$this->db->from('attendance as t1');
$this->db->where(array("DATE(t1.date)"=>$f_date,"t1.emp_id"=>$emp_id,"t1.status"=>0 , "t1.out_time !=" => ""));
$emp_attendance = $this->db->get()->row_array();

if($emp_attendance=="")
{
    $get_holiday=$this->Admin_modal->get_holiday($f_date);

    if($get_holiday=="")
    {
        if($dayOfWeek!="Sun")
        {
            $lop_date_array[] = $f_date;
        }
    }

}

endforeach;

$sat_days =  $this->Admin_modal->check_sat_mon_salary($sat_days_list, $emp_id , 'sat');
$mon_days =  $this->Admin_modal->check_sat_mon_salary($mon_days_list, $emp_id,'mon');
$f_array  = array_merge($sat_days,$mon_days);
$f_array_1 = array_unique($f_array);
$lop_date_array = array_merge($lop_date_array,$f_array_1);
 sort($lop_date_array);


?>
<div class="modal-dialog modal-lg" role="document" data-backdrop="false">
                <div class="modal-content">
          <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><b>LOP Details</b> </h5>
                    <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  </div>
          
      
          <div class="row modal-padding">


          <div class="table-responsive">
				<table class="table table-bordered myTable">
                    <thead>
                <tr>
                <th>#</th>
                        <th>Date</th>
                        <th>Leave</th>
                    </tr>
                </thead>

                <tbody>
                    <?php 
$i=1;
                    foreach($lop_date_array as $lop_date):

                    $this->db->select('t1.emp_id');
                    $this->db->from('attendance as t1');
                    $this->db->where(array("DATE(t1.date)"=>$lop_date,"t1.emp_id"=>$emp_id,"t1.status"=>0 ));
                    $emp_attendance_check = $this->db->get()->row_array();

                    if($emp_attendance_check !="") 
                    {
                        $status = "Er.";
                        $status_class = "bg-warning text-white";
                    }
                    else
                    {
                        $status = "AB";
                        $status_class = "bg-danger text-white";
                    }

                    if(in_array($lop_date , $sat_days )== true)
                    {
                        $status = "AB For Sat Day";
                        $status_class = "bg-danger text-white";
                    }else  if(in_array($lop_date , $mon_days )== true)
                    {
                        $status = "AB For Mon Day";
                        $status_class = "bg-danger text-white";
                    }

                        ?>
                    <tr>
                        <td><?php echo $i;?></td>
                        <td><?php echo $this->Admin_modal->date_change_2($lop_date); ?></td>
                        <td align="center" class="<?php echo $status_class;?>"><?php echo $status;?></td>
                    </tr>
                    <?php  $i++ ; endforeach ; ?>
                </tbody>
                   
                </table>
        </div>


           

              
            </div>
            
          
        
                <div class="modal-footer">
        
          <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
        </div>
                </form>
              </div>
    </div>