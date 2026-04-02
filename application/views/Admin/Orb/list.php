<div class="modal  fade" id="add_modal">
    <div class="modal-dialog" role="document" data-backdrop="false">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle"><b>Add ORB</b> </h5>
                <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form name="advance_form" class="from-horizontal advance_form" method="post" action="#" enctype="multipart/form-data">
                <div class="row modal-padding">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Choose Employee</label>
                            <select class="select_common" name="emp_name" id="emp_name" style="width:100%" required>
                                <option value="">Choose Employee</option>
                                <?php
                                foreach ($list_employee as $list_employee_1) :
                                ?>
                                    <option value="<?php echo $list_employee_1['emp_id']; ?>"><?php echo $list_employee_1['name'] . '-' . $list_employee_1['emp_code']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>


                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Date</label>
                            <input type="date" class="form-control datepicker" name="adv_date" id="" placeholder="ORB Date" required>
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Amount</label>
                            <input type="number" class="form-control " name="adv_amount" id="" placeholder="ORB Amount" required>
                        </div>
                    </div>


                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Remarks</label>
                            <textarea class="form-control" name="adv_remarks" id="" placeholder="Remarks"></textarea>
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

</div>


<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title mb-4">
                    <b>Employee ORB Entry </b>
                    <div class="float-right mb-4">
                        <a class="btn btn-eci_1 " href="#add_modal" data-toggle="modal"><i class="fas fa-plus-circle"></i> ORB</a>
                    </div>


                </h4>

                <div class="table-responsive m-t-40">
                    <table class="table table-bordered  myTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>ORB Date</th>
                                <th>Employee Name</th>
                                <th>Amount</th>
                                <th>Remarks</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            foreach ($list_orbs as $list_orb) :
                            ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $list_orb['orb_date']; ?></td>
                                    <td><?php echo $list_orb['name'] . '-' . $list_orb['emp_code']; ?></td>
                                    <td><?php echo $list_orb['amount']; ?></td>
                                    <td><?php echo $list_orb['remarks']; ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn <?php echo ($list_orb['status'] == 0 ? " btn-primary" : " btn-danger"); ?> dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Action <i class="mdi mdi-chevron-down"></i> </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item orb_update" data-sno="<?php echo $list_orb['sno']; ?>" href="javascript:void(0)">Update</a>
                                                <a class="dropdown-item orb_delete" data-sno="<?php echo $list_orb['sno']; ?>" data-status="2" href="javascript:void(0)">Delete</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php $i++;
                            endforeach; ?>
                        </tbody>
                    </table>
                </div>


            </div>
        </div>
    </div>
</div>