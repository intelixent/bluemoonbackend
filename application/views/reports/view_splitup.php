<div class="modal-dialog modal-xl" role="document" data-backdrop="false">
                <div class="modal-content ">
          <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><b>Status Details</b> </h5>
                    <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  </div>
          <form name="product_forms" class="from-horizontal product_forms" method="post"  action="<?php echo base_url('Settings_controller/city_update');?>" enctype="multipart/form-data">
           
          <div class="row modal-padding">
          <div class="col-sm-12">
            <table class="table table-bordered">
                <tr>
                    <td>Emp Name: <br/>
<span class="text-bold"><?php echo $emp_details['name'];?></span>
                    </td>
                    </tr>

                    <tr>
                    <td>Status: <br/>
<span class="text-bold"><?php echo $status_name;?></span>
                    </td>
                    
                    <td>
                        Report Date: <br/><?php echo $this->Admin_modal->date_change_2($from_date);?> -  <?php echo $this->Admin_modal->date_change_2($to_date);?>
                    </td>

</tr>
</table>
<?php 
if($status=="2" || $status=="3" || $status=="9")
{
  $t_style="";
}
else{
  $t_style="display:none";
}

if($status=="2" || $status=="3" || $status=="9" || $status=="4" || $status=="6" || $status=="8")
{
  $t_style_1="";
}
else{
  $t_style_1="display:none";
}

?>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Date</th>
            <th>Customer</th>

            <th style="<?php echo $t_style ;?>">Status</th>
            
            <th style="<?php echo $t_style ;?>">Amount</th>

            <th>Remarks</th>
</tr>
</thead>

<tbody>
<?php 
$this->db->select('t1.*');
$this->db->from('customer_log as t1');
$this->db->where(array("t1.status"=>0));
//$where=array("DATE(t1.date_log) >= " =>$filter['from_date'] , "DATE(t1.date_log) <= " =>$filter['to_date']);
$this->db->where(array("DATE(t1.date_log) >= " =>$from_date, "DATE(t1.date_log) <= " =>$to_date));	        
$this->db->where("t1.reason_status",$status);
$this->db->where("t1.created_by",$emp_id);
$this->db->order_by("t1.sno","desc");
 $ret_data = $this->db->get()->result_array();
 $i=1;
 foreach($ret_data as $spiltup_data):
    $cus_details = $this->Admin_modal->cus_details($spiltup_data['cus_id']);
 ?>
<tr>
            <td><?php echo $i;?></td>
            <td><?php echo $this->Admin_modal->date_change_2($spiltup_data['date_log']);?></td>
            <td><?php echo $cus_details['company_name'];?>
         <ul>
                 <li><b>Mobile :</b> <?php echo $cus_details['mobile_no'];?></li>
                 <li><b>Email :</b> <?php echo $cus_details['mail_id'];?></li>
                 <li><b>City :</b> <?php echo $cus_details['city_name'];?></li>
                
                 </ul></td>
            <td style="<?php echo $t_style ;?>"><?php echo strtoupper($spiltup_data['confirm_status']);?></td>
            <td style="<?php echo $t_style ;?>"><?php echo $spiltup_data['amount'];?></td>
            <td><?php echo $spiltup_data['reason'];?></td>
</tr>
<?php $i++; endforeach;?>
    <tbody>
</table>
              </div>

             
              
             
              
              
            </div>
            
          
        
                <div class="modal-footer">
                <a href="<?php echo base_url('Excel_class/marketing_status_report?from_date='.$from_date.'&to_date='.$to_date.'&emp_id='.$emp_id.'&status='.$status.'&status_name='.$status_name);?>" target_blank class="btn btn-success "><i class="fa fa-download"></i> Excel</a>
          <button type="button" class="btn btn-primary no-print" data-dismiss="modal">Close</button>
        </div>
                </form>
              </div>
    </div>
            
