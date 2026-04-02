<style>
#sites_accordion .card-header button {
    text-decoration: none;
    color: #212529;
}

#sites_accordion .card-header button:hover {
    text-decoration: none;
}

#sites_accordion .card-header button:focus {
    box-shadow: none;
}

.is-invalid {
    border-color: #dc3545;
    padding-right: calc(1.5em + 0.75rem);
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}
</style>
<div class="modal-dialog modal-lg" role="document" data-backdrop="false">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle"><b>Add Incentive</b></h5>
                <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="incentive_form" class="form-horizontal" method="post">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <label class="control-label mt-3">Employee</label>
                            <select class="form-select select_common" id="emp_id" name="emp_id" required>
                                <option value="">Select Employees</option>
                                <?php foreach ($employees as $employee) : ?>
                                    <option value="<?php echo $employee['emp_id']; ?>">
                                        <?php echo $employee['name'] . '-' . $employee['emp_code']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div id="sites_container" class="mt-3" style="display:none;">
                        <div class="row">
                            <div class="col-sm-12">
                                <label class="control-label mt-3">Select Sites</label>
                                <select class="form-select select_common" id="site_selection" name="site_selection[]" multiple="multiple">
                                </select>
                            </div>
                        </div>

                        <div id="sites_accordion" class="mt-3"></div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" id="generate_incentives" class="btn btn-primary" style="display:none;">
                        Generate Incentives
                    </button>
                    <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>