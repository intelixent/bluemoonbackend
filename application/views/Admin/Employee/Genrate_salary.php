<style type="text/css">

.table-scroll {
  position: relative;
  width:100%;
  z-index: 1;
  margin: auto;
  overflow: auto;
  height: 450px;
}
.table-scroll table {
  width: 100%;
  min-width: 1280px;
  margin: auto;
  border-collapse: separate;
  border-spacing: 0;
}
.table-wrap {
  position: relative;
}
.table-scroll th,
.table-scroll td {
  padding: 5px 10px;
  border: 1px solid #000;
 
  vertical-align: top;
}
.table-scroll thead th {
 
 
  position: -webkit-sticky;
  position: sticky;
  top: 0;
}
/* safari and ios need the tfoot itself to be position:sticky also */
.table-scroll tfoot,
.table-scroll tfoot th,
.table-scroll tfoot td {
  position: -webkit-sticky;
  position: sticky;
  bottom: 0;
  
 
  z-index:4;
}


th:first-child {
  position: -webkit-sticky;
  position: sticky;
  left: 0;
  z-index: 2;
 
}
thead th:first-child,
tfoot th:first-child {
  z-index: 5;
}


    /*.table td, .table th {
    padding: 0.25rem;
    }*/
    </style>
<div class="card">
<div align="right">
  <a class="btn btn-success btn-xs text-white" 
     href="<?php echo base_url('Excel_class/salary_report?month='.$month.'&year='.$year.'&dep='.$dep.'&emp='.(isset($emp) ? $emp : ''));?>" 
     target="_blank">Download <i class="fa fa-file-excel"></i></a>
</div>
          <div class="my_style card-body">
<?php 

			$query_date = $year.'-'.$month.'-01';
			
			$numberof_days = cal_days_in_month(CAL_GREGORIAN,  $month,  $year);
			
			$from_date=date('Y-m-01', strtotime($query_date));
			if($month == date("m"))
			{
				$current_date=date("d");
			 $to_date= date('Y-m-'.$current_date, strtotime($query_date));
			}
			else
			{
				$to_date= date('Y-m-t', strtotime($query_date));
			}
			 $date_list=$this->Admin_modal->getDatesFromRange($from_date,$to_date);


             $office_leave_dates = array();
$sundays = $this->Admin_modal->getSunday($from_date, $to_date, 0);
$sat_days_list = $this->Admin_modal->getSunday($from_date, $to_date, 6);
$mon_days_list = $this->Admin_modal->getSunday($from_date, $to_date, 1);
foreach($sundays as $sunday)
{
    $office_leave_dates[] = $sunday; 
}




                
                $this->db->select('t1.date');
                $this->db->from('holiday_settings as t1');
                $this->db->where(array("MONTH(t1.date)"=>$month,"YEAR(t1.date)"=>$year));
                $holidays = $this->db->get()->result_array();


                $office_working_days = $numberof_days - count($sundays) -  count($holidays);


                foreach($holidays as $holiday)
                {
                        $office_leave_dates[] = $holiday['date']; 
                }


                $office_leave_dates = array_unique($office_leave_dates);

                function compareByTimeStamp($time1, $time2)
                {
                    if (strtotime($time1) > strtotime($time2))
                    return 1;
                    else if (strtotime($time1) < strtotime($time2)) 
                    return -1;
                    else
                    return 0;
                }

              

                // sort array with given user-defined function
                usort($office_leave_dates, "compareByTimeStamp");

             //   print_r($office_leave_dates);

              


			   ?> 
               <div  id="table-scroll" class="table-scroll">
				<table id="main-table" class="main-table" style="font-size:12px">
                <thead class="bg_bb">
                <tr>
                <th class="bg_bb">Name</th>
                <th class="bg_bb">Total Days <br/><span  style="font-size:10px"> In Month </span></th>
              <!-- <th class="bg_bb">Sundays</th>
                <th class="bg_bb">Holidays</th> -->
                <th class="bg_bb">Total Working Days</th>
                <th class="bg-danger text-white" align="center">LOP</th>
                <th class="bg-success text-white" align="center">Extra Working</th>
                <th class="bg_bb" align="right"> Ea. Gross Amount <br/><span  style="font-size:10px">(Pay Slip Amount)</span></th>
                <th class="bg-primary text-white " align="right">CTC Amount</th>
                <th class="bg-pink text-white " align="right">Extra Amount <br/><span  style="font-size:10px">(Sunday + Holiday)</span></th>
                
                <th class="bg-danger text-white " align="right">Advance</th>
                
                <th class="bg_bb" align="center">Ot</th>
                <th class="bg-danger text-white " align="right">ORB</th>
                <th class="bg-success text-white " align="right">Increament</th>
                <th class="bg-success text-white " align="right">F.Salary</th>
                <th class="bg_bb" align="center">Company <br/> Expenditure</th>
                </tr>
                </thead>
                <tbody>
                <?php 
				$i=$j=1;
                $g_exp=$g_gross=$g_salary=$g_ctc=$g_ot=$g_advance=$g_extra=$g_orb=$g_inc=0;
                $salary_settings = $this->Common_modal->get_salary_settings();
				foreach($list_employee as $list_employee_1):
				
                   
                  
                    $gross = $list_employee_1['gross'];

                    $per_day_gross = $list_employee_1['gross']/$numberof_days; 
                    $sat_days =  $this->Admin_modal->check_sat_mon_salary($sat_days_list, $list_employee_1['emp_id'] , 'sat');
                    $mon_days =  $this->Admin_modal->check_sat_mon_salary($mon_days_list, $list_employee_1['emp_id'],'mon');
                    $f_array  = array_merge($sat_days,$mon_days);
                    $f_array_1 = array_unique($f_array);
                    
                    $advance_amount =  $this->Admin_modal->cal_advance($list_employee_1['emp_id'], $month,$year);
                    $orb_amount =  $this->Admin_modal->cal_orb($list_employee_1['emp_id'], $month,$year);
                   // array_unique($f_array);

                  // print_r($office_leave_dates);
                    $this->db->select('COUNT(t1.sno) as total_days');
                    $this->db->from('attendance as t1');
                    if(count($office_leave_dates)>0)
                    {
                    $this->db->where_not_in("t1.date",$office_leave_dates);
                    }
                    $this->db->where(array("t1.emp_id"=>$list_employee_1['emp_id'],"MONTH(t1.date)"=>$month,"YEAR(t1.date)"=>$year));
                    $this->db->limit(1);
                    $act_working_days = $this->db->get()->row_array();

  if($act_working_days['total_days']>0) // Attendance Check
  {

                    $ot_details=$this->Admin_modal->get_ot_details(array("month"=>$month,"year"=>$year,"emp_id"=>$list_employee_1['emp_id']));

                    $total_ot_hrs = $total_ot_hrs_amount = 0;
                    if(isset($ot_details))
                    {
                        $per_hr_salary = $per_day_gross / 9;
                        $total_ot_hrs = $ot_details['total_ot_hrs'];
                        $total_ot_hrs_amount = round($ot_details['total_ot_hrs'] * $per_hr_salary,1);
                    }

                    

                    
                    $actual_holidays = count($holidays);

                    // Check Sunday Working 

                    $sunday_working_array = array();
                        foreach($sundays as $index => $sunday)
                        {
                            $this->db->select('t1.date ');
                            $this->db->from('attendance as t1');
                            $this->db->where(array("t1.emp_id"=>$list_employee_1['emp_id'],"DATE(t1.date)"=>$sunday));
                            $sunday_working = $this->db->get()->row_array();

                            if($sunday_working!="")
                            {
                                $sunday_working_array[]=$sunday;
                            }
                                
                        } 

                        $sunday_working_count = count($sunday_working_array);
//print_r($sunday_working_count);

                        // Check Hoilday Working 



                    $hl_working_array = array();
                    foreach($holidays as $holidays_check)
                    {
                        $this->db->select('t1.date ');
                        $this->db->from('attendance as t1');
                        $this->db->where(array("t1.emp_id"=>$list_employee_1['emp_id'],"DATE(t1.date)"=>$holidays_check['date']));
                        $holiday_working = $this->db->get()->row_array();

                        if($holiday_working!="")
                        {
                            $hl_working_array[]=$holidays_check;
                        }
                            
                    } 

                    $hl_working_count = count($hl_working_array);

                      $actual_office_working_days = $act_working_days['total_days'];
                        $lop = $office_working_days - ($act_working_days['total_days']) ;

                        
                      //  echo "<pre>".print_r($f_array_1,true)."</pre>";

                        $lop = $lop + count($f_array_1);



                        $extra_days = $sunday_working_count + $hl_working_count;

                       // $e_gross_amount = round( $per_day_gross * ($actual_office_working_days + $actual_holidays +) ) ;

                       $e_gross_amount = round( $per_day_gross * ($numberof_days-$lop) ) ;

                        $extra_working_amount = round( $per_day_gross * $extra_days ) ;


                        
// Take Home Calculation
if($list_employee_1['pf_status']==1)
{
    $pf_esi_gross = isset($list_employee_1['gross_pf_esi']) ? $list_employee_1['gross_pf_esi'] : 0;
    $pf_esi_calc = $this->Common_modal->calculate_pf_esi($salary_settings, $pf_esi_gross);
    $basic = $pf_esi_calc['basic'];

    $this->db->select('t1.*');
    $this->db->from('salary_slips as t1');
    $this->db->where(array("t1.emp_id"=>$list_employee_1['emp_id'],"t1.month"=>$month,"t1.year"=>$year));
    $salary_check = $this->db->get()->row_array();

    if($salary_check=="")
    {
        $employee_pf = $pf_esi_calc['employee_pf'];
        $employer_pf = $pf_esi_calc['employer_pf'];
        $employee_esi = $pf_esi_calc['employee_esi'];
        $employer_esi = $pf_esi_calc['employer_esi'];
    }
    else
    {
        $employee_pf = $salary_check['emp_pf'];
        $employer_pf = $salary_check['empy_pf'];
        $employee_esi = $salary_check['emp_esi'];
        $employer_esi = $salary_check['empy_esi'];
    }

    $total_pf = round($employee_pf + $employer_pf);
    $total_esi = round($employee_esi + $employer_esi);
   
    $take_home = round($e_gross_amount - ($employee_pf + $employee_esi),1);

    $pf_star = '<i class="fa fa-star text-primary"></i>';
}
else
{
  $take_home = round($e_gross_amount,1);
  $pf_star=""
;}

// End Take Home
$total_ctc = $take_home + $extra_working_amount ;

//Increment Calculation
//$this->db->where(array("t1.emp_id"=>$list_employee_1['emp_id'],"t1.month"=>$month,"t1.year"=>$year));
$increment =$this->Admin_modal->calculate_inc($list_employee_1['emp_id'],$month,$year);

if($increment!==false)
{
	$actual_increment_amount = (float)$increment['amount'];
	$per_day_inc = $actual_increment_amount/$numberof_days;
	$increment_amount = round( $per_day_inc * ($numberof_days-$lop) ) ;
	//$increment_amount = ($numberof_days-$lop) * $per_day_inc;
}
else
{
	$actual_increment_amount = 0;
	$increment_amount = 0;
}
$per_day_gross_inc = ($gross + $actual_increment_amount) / $numberof_days;

// Expenditure 

if($list_employee_1['pf_status']==1)
{
  $expendi = round($e_gross_amount + $employer_esi + $employer_pf +  $extra_working_amount + $total_ot_hrs_amount,1) ;
}
else
{
  $expendi = round($e_gross_amount + $extra_working_amount + $total_ot_hrs_amount,1) ;
}

$f_orb=($orb_amount['orr']=="" ? 0 : $orb_amount['orr']);

$f_adv=($advance_amount['adv_amount']=="" ? 0 : $advance_amount['adv_amount']);

		$g_exp+=$expendi;	
        
        $g_gross+=$e_gross_amount;
        $g_salary+=($total_ctc+$total_ot_hrs_amount+$f_orb)-$f_adv;
        $g_ctc+=$total_ctc;
        $g_ot+=$total_ot_hrs_amount;
        $g_advance+=$f_adv;
        $g_extra+=$extra_working_amount;
        $g_orb+=$f_orb;
        $g_inc+=$increment_amount;	
       
				?>
                <tr>
                <td>
                    <b>Emp Name :</b> <?php echo $list_employee_1['name'].' '.$pf_star;?> <br/>
                    <b>Gross Amount :</b> <?php echo $list_employee_1['gross'];?><br/>
                    <b>Per Day Salary :</b> <?php echo round($per_day_gross,2);?><br/>
                    <b>Actual Increment Amount :</b> <?php echo $actual_increment_amount;?><br/>
                    <b>Per Day Salary (Including Gross + Increment) :</b> <?php echo round($per_day_gross_inc,2);?>
                </td>
                <td><?php echo $numberof_days;?></td>
                <!-- <td><a class="badge badge-warning" href="#" title="Working / Total Days" style="font-size:15px"><?php echo $sunday_working_count;?> / <?php echo count($sundays);?></a></td>
                <td><a class="badge badge-info" title="Working / Total Days" href="#" style="font-size:15px"><?php echo $hl_working_count;?> / <?php echo $actual_holidays;?></a> </td>
                <td><a class="badge badge-success" title="Working / Total Days" href="#" style="font-size:15px"><?php echo $actual_office_working_days;?> / <?php echo $office_working_days;?></a></td> -->

                <td><a class="badge badge-success" href="#" title="Working Total Days" style="font-size:15px"><?php echo $numberof_days-$lop;?></a></td>
                
                <td class="bg-danger text-white " align="center"><a href="javascript:void(0)" 
                class="view_lop text-white text-underline " 
                data-emp_id="<?php echo $list_employee_1['emp_id'];?>" 
                data-month="<?php echo $month;?>" 
                data-year="<?php echo $year;?>" 
                data-gross="<?php echo $e_gross_amount;?>" 
                data-workingdays="<?php echo $actual_office_working_days;?>" 
                data-lop="<?php echo $lop;?>"  style="text-decoration:underline !important">
                <?php echo $lop;?></a></td>
                
                <td class="bg-success text-white " align="center"><?php echo $extra_days;?></td>
                <td class="bg_bb  text-default " align="right"><a href="javascript:void(0)" class="view_salary_slip text-white text-underline " 
                data-emp_id="<?php echo $list_employee_1['emp_id'];?>" 
                data-month="<?php echo $month;?>" 
                data-year="<?php echo $year;?>" 
                data-gross="<?php echo $e_gross_amount;?>" 
                data-workingdays="<?php echo $actual_office_working_days;?>" 
                data-lop="<?php echo $lop;?>" 
               style="text-decoration:underline !important"
                >
               <?php echo $e_gross_amount;?> </a></td>
               <td class="bg-primary text-white " align="right"><?php echo $take_home;?></td>
                <td class="bg-pink text-white " align="right" ><?php echo $extra_working_amount;?></td>
                
                <td class="bg-danger text-white " align="right"><?php echo $f_adv;?></td>
                <td class="" align="center"><?php echo $total_ot_hrs_amount;?> <br/> [<?php echo $total_ot_hrs;?> Hr]</td>
                <td class="" align="center"><?php echo $f_orb;?></td>
                <td class="" align="center"><?php echo $increment_amount;?></td>
                <td class="bg-success text-white " align="right">
                  <?php echo ($total_ctc+$total_ot_hrs_amount+$f_orb+$increment_amount)-$f_adv;?></td>
                
                <td class="" align="center"><?php echo ($expendi + $f_orb +$increment_amount)?></td>
                
                <?php $i++;
                  }// End of days Checking
              endforeach;

                ?>
                </tbody>
                <tfoot class="bg-dark text-white" style="font-size:14px">
                    <tr>
                    <td colspan=5>Total </td>
                        <td align="right"><?php echo $g_gross;?></td>
                        <td align="right"><?php echo $g_ctc;?></td>
                        <td align="right"><?php echo $g_extra;?></td>
                        <td align="right"><?php echo $g_advance;?></td>
                        <td align="right"><?php echo $g_ot;?></td>
                        <td class="" align="center"><?php echo $g_orb;?></td>
                        <td class="" align="center"><?php echo $g_inc;?></td>
                        <td align="right"><?php echo $g_salary+$g_inc;?></td>
                        <td align="right"><?php echo ($g_exp+$g_orb+$g_inc);?></td>
                </tr>
                </tfoot>
                </table>
                
                </div>
                </div>
                </div>