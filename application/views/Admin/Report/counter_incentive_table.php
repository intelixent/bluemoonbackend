<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h4 class="m-b-0 text-black">
                Counter Incentive Report - <?php echo date('F Y', strtotime($year . '-' . $month . '-01')); ?>
            </h4>
            <h5 class="text-black">
                Site: <?php echo $site_name; ?> |
                Total Incentive Amount: <?php
                                        $advisor_total = 0;
                                        foreach ($report_data as $row) {
                                            $advisor_total += $row['total_incentive'];
                                        }

                                        $dept_cat1_total = 0;
                                        foreach ($department_wise_category1 as $row) {
                                            $dept_cat1_total += $row['total_incentive'];
                                        }

                                        $dept_cat2_total = 0;
                                        foreach ($department_wise_category2 as $row) {
                                            $dept_cat2_total += $row['total_incentive'];
                                        }

                                        $grand_total = $advisor_total + $dept_cat1_total + $dept_cat2_total;

                                        echo number_format($grand_total, 2);
                                        ?>
            </h5>
        </div>
        <div>
            <a
                class="btn btn-sm btn-success download_excel" target="_blank" data-month="<?php echo $month; ?>" data-year="<?php echo $year; ?>" data-site-id="<?php echo $site_id; ?>" href="javascript: void(0);">
                <i class="fa fa-download"></i> Download Excel
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive m-t-40">
            <div class="table-responsive m-t-40">
                <h4>Service Advisor Incentives</h4>
                <table class="table table-bordered myTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Advisor Name</th>
                            <th>Treatment Count</th>
                            <th>Total Incentive</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        $g_total = 0;
                        $g_total_incentive = 0;

                        if (!empty($report_data)):
                            foreach ($report_data as $row):
                                // combine category1 + category2 counts & incentives
                                $treatment_count = $row['category1_count'] + $row['category2_count'];
                                $total_incentive = $row['category1_incentive'] + $row['category2_incentive'];
                                $g_total += $treatment_count;
                                $g_total_incentive += $total_incentive;
                        ?>
                                <tr>
                                    <td><?= $i ?></td>
                                    <td><?= $row['advisor_name'] ?></td>
                                    <td><?= $treatment_count ?></td>
                                    <td><?= number_format($total_incentive, 2) ?></td>
                                </tr>
                            <?php
                                $i++;
                            endforeach;
                        else: ?>
                            <tr>
                                <td colspan="4" class="text-center">No advisor incentive data available</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td></td>
                            <td>Total</td>
                            <td><?php echo $g_total; ?></td>
                            <td><?php echo number_format($g_total_incentive, 2); ?></td>
                        </tr>
                    </tfoot>
                </table>

                <?php if (!empty($treatment_breakdown_data)) : ?>
                    <h4>Advisor Treatment Breakdown</h4>
                    <table class="table table-bordered myTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Advisor Name</th>
                                <th>Category</th>
                                <th>Treatment Name</th>
                                <th>Treatment Count</th>
                                <th>Incentive</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            $last_advisor = null;
                            foreach ($treatment_breakdown_data as $row) :
                            ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= ($last_advisor !== $row['advisor_name']) ? $row['advisor_name'] : '' ?></td>
                                    <td><?= ($row['category'] == 1 ? 'VAS' : 'Additives') ?></td>
                                    <td><?= $row['treatment_name'] ?></td>
                                    <td><?= $row['count'] ?></td>
                                    <td><?= number_format($row['incentive'], 2) ?></td>
                                </tr>
                            <?php
                                $last_advisor = $row['advisor_name'];
                            endforeach;
                            ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <h4 class="mt-4">Department Incentives For VAS</h4>
            <table class="table table-bordered myTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Department Name</th>
                        <th>Treatment Count</th>
                        <th>Percentage</th>
                        <th>Total Incentive Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($department_wise_category1)): ?>
                        <?php
                        $i = 1;
                        foreach ($department_wise_category1 as $row):
                        ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $row['department']; ?></td>
                                <td><?php echo $row['treatment_count']; ?></td>
                                <td><?php echo $row['percentage']; ?>%</td>
                                <td><?php echo number_format($row['total_incentive'], 2); ?></td>
                            </tr>
                        <?php
                            $i++;
                        endforeach;
                        ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">No department incentive data available for VAS</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <h4 class="mt-4">Department Incentives For Additives</h4>
            <table class="table table-bordered myTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Department Name</th>
                        <th>Treatment Count</th>
                        <th>Percentage</th>
                        <th>Total Incentive Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($department_wise_category2)): ?>
                        <?php
                        $i = 1;
                        foreach ($department_wise_category2 as $row):
                        ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $row['department']; ?></td>
                                <td><?php echo $row['treatment_count']; ?></td>
                                <td><?php echo $row['percentage']; ?>%</td>
                                <td><?php echo number_format($row['total_incentive'], 2); ?></td>
                            </tr>
                        <?php
                            $i++;
                        endforeach;
                        ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">No department incentive data available for Additives</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php
            // Collect all department totals (VAS + Additives)
            $department_totals = [];

            foreach ($department_wise_category1 as $row) {
                $dept = strtoupper($row['department']);
                if (!isset($department_totals[$dept])) {
                    $department_totals[$dept] = 0;
                }
                $department_totals[$dept] += $row['total_incentive'];
            }

            foreach ($department_wise_category2 as $row) {
                $dept = strtoupper($row['department']);
                if (!isset($department_totals[$dept])) {
                    $department_totals[$dept] = 0;
                }
                $department_totals[$dept] += $row['total_incentive'];
            }

            // SM gets advisor total separately
            $department_totals['SM'] = isset($department_totals['SM'])
                ? $department_totals['SM'] + $advisor_total
                : $advisor_total;

            // Grand Total
            $summary_grand_total = array_sum($department_totals);
            ?>

            <h4 class="mt-4">Incentive Summary</h4>
            <table class="table table-bordered myTable">
                <thead>
                    <tr>
                        <th>Department</th>
                        <th>Total Incentive</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($department_totals as $dept => $amount): ?>
                        <tr>
                            <td><?php echo $dept; ?></td>
                            <td><?php echo number_format($amount, 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td><strong>Grand Total</strong></td>
                        <td><strong><?php echo number_format($summary_grand_total, 2); ?></strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>