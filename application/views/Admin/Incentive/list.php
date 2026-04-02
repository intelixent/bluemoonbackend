<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive m-t-40">
                    <table class="table table-bordered  myTable_2">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Employee</th>
                                <th>Site</th>
                                <th>Incentive Amount</th>
                                <th>Attained Target %</th>
                                <th>Incentive Value %</th>
                                <th>Month</th>
                                <th>Year</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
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

                            foreach ($incentives as $incentive) :
                            ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo htmlspecialchars($incentive['employee_name']); ?></td>
                                    <td><?php echo htmlspecialchars($incentive['site_name']); ?></td>
                                    <td><?php echo number_format($incentive['target_amount'], 2); ?></td>
                                    <td><?php echo htmlspecialchars($incentive['attained_target_percentage']); ?>%</td>
                                    <td><?php echo htmlspecialchars($incentive['incentive_value_percentage']); ?>%</td>
                                    <td><?php echo $months[$incentive['target_month']]; ?></td>
                                    <td><?php echo $incentive['target_year']; ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn <?php echo ($incentive['status'] == 0 ? "btn-primary" : "btn-danger"); ?> dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Action <i class="mdi mdi-chevron-down"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item incentive_update" data-id="<?php echo $incentive['id']; ?>" href="javascript:void(0)">Update</a>
                                                <a class="dropdown-item incentive_delete" data-id="<?php echo $incentive['id']; ?>" href="javascript:void(0)">Delete</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                                $i++;
                            endforeach;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>