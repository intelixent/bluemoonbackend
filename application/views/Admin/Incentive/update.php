<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalTitle"><b>Update Incentive</b></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <form id="update_incentive_form" class="form-horizontal" method="post">
            <input type="hidden" name="incentive_id" value="<?php echo $incentive['id']; ?>">
            <input type="hidden" name="emp_id" value="<?php echo $incentive['emp_id']; ?>">
            <input type="hidden" name="site_id" value="<?php echo $incentive['site_id']; ?>">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <label class="control-label">Employee</label>
                        <input type="text" class="form-control" value="<?php echo $incentive['employee_name'] ?? ''; ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="control-label">Site</label>
                        <input type="text" class="form-control" value="<?php echo $incentive['site_name'] ?? ''; ?>" readonly>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-4">
                        <label class="control-label">Target Amount *</label>
                        <input type="number" class="form-control" name="target_amount" id="update_target_amount" value="<?php echo $incentive['target_amount']; ?>" min="0" step="0.01" required>
                    </div>
                    <div class="col-md-4">
                        <label class="control-label">Month *</label>
                        <select class="form-control" name="target_month" id="update_target_month" required>
                            <?php
                            $months = [
                                1 => 'January',
                                2 => 'February',
                                3 => 'March',
                                4 => 'April',
                                5 => 'May',
                                6 => 'June',
                                7 => 'July',
                                8 => 'August',
                                9 => 'September',
                                10 => 'October',
                                11 => 'November',
                                12 => 'December'
                            ];
                            foreach ($months as $monthNumber => $monthName) : ?>
                                <option value="<?php echo $monthNumber; ?>"
                                    <?php echo ($monthNumber == $incentive['target_month'] ? 'selected' : ''); ?>>
                                    <?php echo $monthName; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="control-label">Year *</label>
                        <select class="form-control" name="target_year" id="update_target_year" required>
                            <option value="">Select Year</option>
                            <?php foreach ($years as $year): ?>
                                <option value="<?php echo $year['year']; ?>"
                                    <?php echo ($year['year'] == $incentive['target_year'] ? 'selected' : ''); ?>>
                                    <?php echo $year['year']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="control-label">Attained Target Percentage *</label>
                        <input type="number" class="form-control" name="attained_target_percentage" 
                               id="update_attained_target_percentage" 
                               value="<?php echo $incentive['attained_target_percentage'] ?? ''; ?>" 
                               min="0" max="100" step="0.01" required>
                    </div>
                    <div class="col-md-6">
                        <label class="control-label">Incentive Value Percentage *</label>
                        <input type="number" class="form-control" name="incentive_value_percentage" 
                               id="update_incentive_value_percentage" 
                               value="<?php echo $incentive['incentive_value_percentage'] ?? ''; ?>" 
                               min="0" max="100" step="0.01" required>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" id="update_incentive_btn" class="btn btn-primary">Update Incentive</button>
            </div>
        </form>
    </div>
</div>