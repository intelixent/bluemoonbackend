<?php 
$salary_settings = $this->Common_modal->get_salary_settings();
$pf_esi_gross = isset($emp_details['gross_pf_esi']) ? (float)$emp_details['gross_pf_esi'] : 0;
$pf_esi_calc = $this->Common_modal->calculate_pf_esi($salary_settings, $pf_esi_gross);

$this->db->select('t1.*');
$this->db->from('salary_slips as t1');
$this->db->where(array("t1.emp_id"=>$emp_id,"t1.month"=>$month,"t1.year"=>$year));
$salary_check = $this->db->get()->row_array();

$basic = ($emp_details['pf_status'] == 1) ? $pf_esi_calc['basic'] : (($salary_settings['basic_percent'] / 100) * $gross);

if($salary_check=="")
{
    $employee_pf = $pf_esi_calc['employee_pf'];
    $employer_pf = $pf_esi_calc['employer_pf'];
    $total_pf = round($employee_pf + $employer_pf);
    $employee_esi = $pf_esi_calc['employee_esi'];
    $employer_esi = $pf_esi_calc['employer_esi'];
    $total_esi = round($employee_esi + $employer_esi);
}
else
{
    $employee_pf = $salary_check['emp_pf'];
    $employer_pf = $salary_check['empy_pf'];
    
    $total_pf = round($employee_pf + $employer_pf);
    
    
    $employee_esi = $salary_check['emp_esi'];
    $employer_esi = $salary_check['empy_esi'];
    
    $total_esi = round($employee_esi + $employer_esi);
}



//$gross = $gross / 2; 

?>
<div class="modal-dialog modal-lg" role="document" data-backdrop="false">
                <div class="modal-content">
                <form name="update_esi_form" class="from-horizontal update_esi_form" method="post"  action="#" enctype="multipart/form-data">
          <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><b>Salary Slip</b> </h5>
                    <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  </div>
                    
                  <input  type="hidden" name="emp_id" value="<?php echo $emp_id;?>"  />
                  <input  type="hidden" name="month" value="<?php echo $month;?>"  />
                  <input  type="hidden" name="year" value="<?php echo $year;?>"  />
          <div class="row modal-padding">


          <div class="table-responsive">
				<table class="table table-bordered myTable">
                <tr>
                        <td>Salary Month</td>
                        <td><?php echo $month .' / '. $year;?></td>
                    </tr>
                    <tr>
                        <td>Name</td>
                        <td><?php echo $emp_details['name'];?></td>
                    </tr>

                    <tr>
                        <td>Gross Amount </td>
                        <td><?php echo $gross;?></td>
                    </tr>
                    <tr>
                        <td>Basic Amount (<?php echo $salary_settings['basic_percent']; ?>% <?php echo ($emp_details['pf_status'] == 1) ? 'of ' . $pf_esi_gross : 'Gross'; ?>)</td>
                        <td><?php echo $basic;?></td>
                    </tr>
                    <?php
                    if($emp_details['pf_status']==1)
                    {
                        ?>
                    <tr>
                        <td>Employee PF</td>
                        <td><input class="form-control" type="text" name="emp_pf" value="<?php echo round($employee_pf);?>" required /></td>
                    </tr>
                    <tr>
                        <td>Employee ESI</td>
                        <td><input class="form-control" type="text" name="emp_esi" value="<?php echo round($employee_esi);?>" required /></td>
                    </tr>
                    <tr>
                        <td>Employer PF</td>
                        <td><input class="form-control" type="text" name="employer_pf" value="<?php echo round($employer_pf);?>" required /></td>
                    </tr>
                    <tr>
                        <td>Employer ESI</td>
                        <td><input class="form-control" type="text" name="employer_esi" value="<?php echo round($employer_esi);?>" required /></td>
                    </tr>
                    <?php }?>
                </table>
        </div>


           

              
            </div>
            
          
        
                <div class="modal-footer">
          <button class="btn btn-primary no-print  "  id="update_statue" type="submit" ><i class="fa fa-print"></i> Update ESI & PF </button>
          <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
        </div>
                </form>
              </div>
    </div>