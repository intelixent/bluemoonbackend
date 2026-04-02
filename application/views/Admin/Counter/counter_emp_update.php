<div class="modal-dialog" role="document" data-backdrop="false">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalTitle"><b>Update Counter Employee</b> </h5>
            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
        <form name="product_forms" class="from-horizontal product_forms" method="post" action="<?php echo base_url('Admin/Counter/counter_emp_update'); ?>" enctype="multipart/form-data">
            <input type="hidden" name="counter_id" value="<?php echo $counter_emp_details['id']; ?>" />
            <div class="row modal-padding">
                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Employee Name</label>
                        <input type="text" class="form-control" name="name" id="" value="<?php echo $counter_emp_details['name']; ?>" placeholder="Employee Name">
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="form-group">
                        <label for="site_id">Site</label>
                        <select class="form-control select_common_1" name="site_id" id="site_id" required>
                            <option value="">Choose Counter</option>
                            <?php foreach ($list_active_sites as $list_active_site): ?>
                                <option value="<?php echo $list_active_site['site_id']; ?>"
                                    <?php echo ($list_active_site['site_id'] == $counter_emp_details['site_id']) ? 'selected' : ''; ?>>
                                    <?php echo ($list_active_site['site_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="form-group">
                        <label for="department_id">Department</label>
                        <select class="form-control select_common_1" name="department_id" id="department_id">
                            <option value="">Select Department</option>
                            <?php foreach ($departments as $department): ?>
                                <option value="<?php echo $department['id']; ?>"
                                    <?php echo ($department['id'] == $counter_emp_details['id']) ? 'selected' : ''; ?>>
                                    <?php echo ($department['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-primary no-print status_submit " id="update_statue" type="submit"><i class="fa fa-print"></i> Update </button>
                <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
            </div>
        </form>
    </div>
</div>