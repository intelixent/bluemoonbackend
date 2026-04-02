<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h4 class="m-b-0 text-black">
                Date: <?php echo date('d-m-Y', strtotime($date)); ?>
            </h4>
            <h5 class="text-black">
                Site: <?php echo $site_name; ?>
            </h5>
        </div>
        <div>
            <a
                class="btn btn-sm btn-success download_excel" target="_blank" data-date="<?php echo $date; ?>" data-site-id="<?php echo $site_id; ?>" href="javascript: void(0);">
                <i class="fa fa-download"></i> Download Excel
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive m-t-40">
            <table class="table table-bordered myTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Treatment Name</th>
                        <th>Treatment Category</th>
                        <th>Nos</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $total_nos = 0;
                    $total_amount = 0;
                    ?>
                    <?php if (!empty($daily_counter_data_reports)): ?>
                        <?php foreach ($daily_counter_data_reports as $report): ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $report['treatment_name']; ?></td>
                                <td><?php echo $report['treatment_category_name']; ?></td>
                                <td><?php echo number_format($report['total_nos'], 2); ?></td>
                                <td><?php echo number_format($report['total_amount'], 2); ?></td>
                            </tr>
                            <?php
                            $total_nos += $report['total_nos'];
                            $total_amount += $report['total_amount'];
                            $i++;
                            ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">No daily counter sale report available</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <?php if (!empty($daily_counter_data_reports)): ?>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-right">Total</th>
                            <th><?php echo number_format($total_nos, 2); ?></th>
                            <th><?php echo number_format($total_amount, 2); ?></th>
                        </tr>
                    </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>