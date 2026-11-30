<div class="card">
<a class="btn btn-xs btn-primary" style="float:right" href="<?php echo base_url('Excel_class/attendance/?month='.$month.'&year='.$year.'&site_id='.(isset($site_id)?$site_id:'').'&dep='.$dep.'&emp='.(isset($emp)?$emp:'').'&pf_esi='.$pf_esi);?>"><i class="fa fa-download"></i> Download</a>
          <div class="my_style card-body">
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
			   ?> 
               <div class="table-responsive">
				<table class="table table-bordered myTable atn_table">
                <thead>
                <tr style="color:#000;background-color:#fff8dc;height:100px">
                <th >Date / Name</th>
                <?php 
                $color="";
                foreach($list_employee as $list_employee_1)
				//foreach($date_list as $date_list_1)
			{
                $this->db->select('t1.emp_id');
				$this->db->from('attendance as t1');
                $this->db->where(array("t1.emp_id"=>$list_employee_1['emp_id'],  "MONTH(t1.date)"=>$month,"YEAR(t1.date)"=>$year));
				$emp_check_attendance = $this->db->get()->result_array();

                if(count($emp_check_attendance)>0)
                {
				
				?>
                <th width="50%">
				<?php echo $list_employee_1['name'].'<br/>'.$list_employee_1['emp_code'];?> 
               
                </th>
                <?php }}?>
                </tr>
                </thead>
                <tbody>
<?php
$i=$j=1;
foreach($date_list as $date_list_1):

    $date_no=explode(' ',$date_list_1);
    $unixTimestamp = strtotime($date_list_1);
    $dayOfWeek = date("D", $unixTimestamp);
    $f_date=$this->Admin_modal->date_MMtomm($date_list_1);
?>
                <tr>

                <td style="color:#000;background-color:#7fffd4"><?php echo $date_no[0];?><br/><?php echo $dayOfWeek;?></td>

                <?php 
                $ot='';
				foreach($list_employee as $list_employee_1)
			{

                $this->db->select('t1.emp_id');
				$this->db->from('attendance as t1');
                $this->db->where(array("t1.emp_id"=>$list_employee_1['emp_id'],  "MONTH(t1.date)"=>$month,"YEAR(t1.date)"=>$year));
				$emp_check_attendance = $this->db->get()->result_array();

                if(count($emp_check_attendance)>0)
                {

				$this->db->select('t1.*');
				$this->db->from('attendance as t1');
				$this->db->where(array("DATE(t1.date)"=>$f_date,"t1.emp_id"=>$list_employee_1['emp_id'],"t1.status"=>0));
				$emp_attendance = $this->db->get()->row_array();

                if($emp_attendance!="")
                {
                    $in_time = $emp_attendance['in_time'];
                    $out_time = $emp_attendance['out_time'];

                    if($emp_attendance['in_time']!="" && $emp_attendance['out_time'] !="")
                    {
                        $diff= (strtotime($emp_attendance['out_time']) - strtotime($emp_attendance['in_time']));
                        $total  = $diff / 60;
                        $total_hours        = floor ($diff / (60 * 60));
                        $minutes = $diff % (60 * 60);
                        $total_minutes = floor ($minutes / 60);
                        $total_hours_worked = '<a href="javascript:void()" class="atn_view text-white" data-atn_type="view" data-emp_id="'.$list_employee_1['emp_id'].'" data-date="'.$f_date.'"  title="'.$list_employee_1['name'].'">'.sprintf('%02dh%02dm', $total_hours, $total_minutes).'</a>';
                        
                        $total_hours_worked.=' <br/> <a class="text-dark" style="float:left"><i class="fa fa-trash"></i></a>';

                        $color = "#1cbb8c";

                        if($total_hours>9)
                        {
                            $ot="<span class='badge bg-warning' style='float:right;'>OT</span><br/>";
                        }
                        else{
                            $ot="";
                        }
                    }
                    else{
                        $total_hours_worked='<a href="javascript:void()" class="atn_view text-white" data-atn_type="view" data-emp_id="'.$list_employee_1['emp_id'].'" data-date="'.$f_date.'" title="'.$list_employee_1['name'].'">Er.</a>';
                        $color = "orange";
$ot="";

                    }


                    $attendance = $total_hours_worked;
                }
                else{

                   
				
				$get_holiday=$this->Admin_modal->get_holiday($f_date);

                if($get_holiday=="")
                {

                    if($dayOfWeek=="Sun")
                    {


                        $attendance = '<a href="javascript:void()" class=" text-white" data-atn_type="add" data-emp_id="'.$list_employee_1['emp_id'].'" data-date="'.$f_date.'" title="'.$list_employee_1['name'].'" >HL</a>';
                    $color = "blue";
                    $ot="";

                    }
                    else{

                   
                    $attendance = '<a href="javascript:void()" class="atn_view text-white" data-atn_type="add" data-emp_id="'.$list_employee_1['emp_id'].'" data-date="'.$f_date.'" title="'.$list_employee_1['name'].'" >AB</a>';
                    $color = "red";
                    $ot="";

                    }
                }
                else{
                    $attendance = '<a href="javascript:void()" class=" text-white" data-atn_type="add" data-emp_id="'.$list_employee_1['emp_id'].'" data-date="'.$f_date.'" title="'.$list_employee_1['name'].'" >'.$get_holiday.'</a>';
                    $color = "blue";
                    $ot="";
                }
                }
				
				
				?>
                <td valign="center" bgcolor="<?php echo $color;?>" class="col_<?php echo $i.$j;?>" style="color:#fff;text-align:center">
               
            <?php echo $attendance;?>
            <?php echo $ot;?>
              
                
                
              
            
                </td>
                <?php $j++;}}?>


            </tr>
            <?php $i++; endforeach;?>
            </tbody>
                
                </table>
                
                </div>
                </div>
                </div>