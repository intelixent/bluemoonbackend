<?php 
$this->db->select('t1.*');
$this->db->from('salary_slips as t1');
$this->db->where(array("t1.emp_id"=>$emp_id,"t1.month"=>$month,"t1.year"=>$year));
$salary_check = $this->db->get()->row_array();

if($salary_check=="")
{
    $basic = $gross / 2; 
    $employee_pf = (12 / 100) * $basic;
    $employer_pf = (13 / 100) * $basic;
    $total_pf = round($employee_pf + $employer_pf);
    $employee_esi = (0.75 / 100) * $gross;
    $employer_esi = (3.25 / 100) * $gross;
    $total_esi = round($employee_esi + $employer_esi);
}
else
{
    $basic = $gross / 2; 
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
                        <td>Basic Amount (50 % Gross )</td>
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