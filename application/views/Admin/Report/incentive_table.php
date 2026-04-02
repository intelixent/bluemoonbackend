<div class="card">
    <div class="card-body">
        <div align="right" style="margin-bottom: 15px;">
            <a class="btn btn-success btn-sm text-white"
                href="<?php echo base_url('Excel_class/incentive_excel?emp_id=' . (isset($emp_id) ? $emp_id : '') . '&site_id=' . (isset($site_id) ? $site_id : '') . '&month=' . (isset($month) ? $month : '') . '&year=' . (isset($year) ? $year : '')); ?>"
                target="_blank">
                <i class="fa fa-file-excel"></i> Download Excel
            </a>
        </div>

        <div class="table-responsive m-t-40">
            <table class="table table-bordered myTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Site Name</th>
                        <th>Employee Name</th> <!-- New Column -->
                        <th>Total Amount</th>
                        <th>Target Amount</th>
                        <th>Attained Target</th>
                        <th>Incentive Value</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($incentive_reports)): ?>
                        <?php
                        $i = 1;
                        foreach ($incentive_reports as $report):
                        ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $report['site_name']; ?></td>
                                <td><?php echo $report['emp_name']; ?></td> <!-- New Data -->
                                <td><?php echo number_format($report['total_amount'], 2); ?></td>
                                <td><?php echo number_format($report['target_amount'], 2); ?></td>
                                <td><?php echo number_format($report['attained_target'], 2) . '%'; ?></td>
                                <td><?php echo number_format($report['incentive_value'], 2); ?></td>
                            </tr>
                        <?php
                            $i++;
                        endforeach;
                        ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">No incentive report available</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>