<div class="modal-dialog" role="document" data-backdrop="false">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalTitle"><b>Update ORB</b> </h5>
            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
        <form name="update_form" class="from-horizontal update_form" method="post" action="<?php echo base_url('Admin/Orb/update_orb/' . $sno); ?>" enctype="multipart/form-data">
            <div class="row modal-padding">
                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Choose Employee</label>
                        <select class="form-control select_common" name="emp_name" id="emp_name" style="width:100%" required>
                            <option value="">Choose Employee</option>
                            <?php foreach ($list_employee as $list_employee_1) :
                                $selected = ($orb_details['emp_id'] == $list_employee_1['emp_id']) ? "selected" : "";
                            ?>
                                <option value="<?php echo $list_employee_1['emp_id']; ?>" <?php echo $selected; ?>><?php echo $list_employee_1['name'] . '-' . $list_employee_1['emp_code']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" class="form-control datepicker" name="adv_date" id="" value="<?php echo $orb_details['orb_date']; ?>" placeholder="ORB Date" required>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Amount</label>
                        <input type="number" class="form-control " name="adv_amount" id="" value="<?php echo $orb_details['amount']; ?>" placeholder="ORB Amount" required>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Remarks</label>
                        <textarea class="form-control" name="adv_remarks" id="" placeholder="Remarks"><?php echo $orb_details['remarks']; ?></textarea>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-primary no-print status_submit " id="update_statue" type="submit"><i class="fa fa-print"></i> Submit </button>
                <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
            </div>
        </form>
    </div>
</div>