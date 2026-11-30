<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h4 class="m-b-0 text-black">
                Daily Counter Sale Report
            </h4>
        </div>
        <?php if (!empty($range_reports)): ?>
            <div>
                <a class="btn btn-success download_combined_excel"
                    data-from-date="<?php echo $from_date; ?>"
                    data-to-date="<?php echo $to_date; ?>"
                    data-site-id="<?php echo $site_id; ?>"
                    href="javascript:void(0);"
                    title="Download Combined Report as Excel">
                    <i class="fa fa-download"></i> Download Combined Excel
                </a>
            </div>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <?php if (!empty($range_reports)): ?>
            <div class="card border-primary mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0 font-weight-bold">
                        Combined Total: <?php echo date('d-m-Y', strtotime($from_date)); ?>
                        to <?php echo date('d-m-Y', strtotime($to_date)); ?>
                        | Site: <?php echo $site_name; ?>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="alert alert-info mb-0">
                                <strong>Grand Total Quantity:</strong>
                                <span class="badge badge-primary"><?php echo number_format($grand_total_nos, 2); ?></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="alert alert-success mb-0">
                                <strong>Grand Total Amount:</strong>
                                <span class="badge badge-success">Rs. <?php echo number_format($grand_total_amount, 2); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="accordion" id="dailyAccordion">
            <?php if (!empty($range_reports)): ?>
                <?php foreach ($range_reports as $index => $report): ?>
                    <div class="card border mb-3">
                        <div class="card-header bg-light" id="heading<?php echo $index; ?>">
                            <h5 class="mb-0">
                                <button class="btn btn-link w-100 text-left text-dark font-weight-bold" type="button"
                                    data-toggle="collapse"
                                    data-target="#collapse<?php echo $index; ?>"
                                    aria-expanded="false"
                                    aria-controls="collapse<?php echo $index; ?>">
                                    Date: <?php echo date('d-m-Y', strtotime($report['date'])); ?>
                                    | Site: <?php echo $report['site_name']; ?>
                                    <?php if (!empty($report['daily_counter_data_reports'])): ?>
                                        <span class="badge badge-success ml-2">
                                            <i class="fa fa-check-circle"></i> Sales Available
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary ml-2">
                                            <i class="fa fa-times-circle"></i> No Sales
                                        </span>
                                    <?php endif; ?>
                                    <span class="float-right">
                                        <i class="fa fa-chevron-down"></i>
                                    </span>
                                </button>
                            </h5>
                        </div>

                        <div id="collapse<?php echo $index; ?>" class="collapse"
                            aria-labelledby="heading<?php echo $index; ?>"
                            data-parent="#dailyAccordion">
                            <div class="card-body">
                                <!-- Summary Cards -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="alert alert-info mb-0">
                                            <strong>Total Quantity:</strong>
                                            <span class="badge badge-primary"><?php echo number_format($report['total_nos'], 2); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="alert alert-success mb-0">
                                            <strong>Total Amount:</strong>
                                            <span class="badge badge-success">Rs. <?php echo number_format($report['total_amount'], 2); ?></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Table -->
                                <div class="table-responsive">
                                    <table class="table table-hover table-bordered myTable">
                                        <thead class="table-dark">
                                            <tr>
                                                <th style="width: 5%;">#</th>
                                                <th style="width: 35%;">Treatment Name</th>
                                                <th style="width: 25%;">Treatment Category</th>
                                                <th style="width: 15%; text-align: right;">Quantity</th>
                                                <th style="width: 20%; text-align: right;">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($report['daily_counter_data_reports'])): ?>
                                                <?php $i = 1; ?>
                                                <?php foreach ($report['daily_counter_data_reports'] as $row): ?>
                                                    <tr>
                                                        <td class="text-center"><?php echo $i++; ?></td>
                                                        <td><?php echo $row['treatment_name']; ?></td>
                                                        <td>
                                                            <span class="badge badge-secondary">
                                                                <?php echo $row['treatment_category_name']; ?>
                                                            </span>
                                                        </td>
                                                        <td class="text-right"><?php echo number_format($row['total_nos'], 2); ?></td>
                                                        <td class="text-right">
                                                            <strong>Rs. <?php echo number_format($row['total_amount'], 2); ?></strong>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="5" class="text-center text-muted py-4">
                                                        <i class="fa fa-inbox"></i> No sales on this date
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                        <?php if (!empty($report['daily_counter_data_reports'])): ?>
                                            <tfoot class="table-light font-weight-bold">
                                                <tr class="bg-light">
                                                    <th colspan="3" class="text-right">TOTAL</th>
                                                    <th class="text-right"><?php echo number_format($report['total_nos'], 2); ?></th>
                                                    <th class="text-right">Rs. <?php echo number_format($report['total_amount'], 2); ?></th>
                                                </tr>
                                            </tfoot>
                                        <?php endif; ?>
                                    </table>
                                </div>

                                <!-- Action Buttons -->
                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <a class="btn btn-sm btn-success download_excel float-right"
                                            data-date="<?php echo $report['date']; ?>"
                                            data-site-id="<?php echo $report['site_id']; ?>"
                                            href="javascript:void(0);"
                                            title="Download this report as Excel">
                                            <i class="fa fa-download"></i> Download Excel
                                        </a>
                                        <a class="btn btn-sm btn-primary float-right mr-2"
                                            href="javascript:void(0);"
                                            onclick="window.print();"
                                            title="Print this report">
                                            <i class="fa fa-print"></i> Print
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="fa fa-exclamation-triangle"></i>
                    <strong>No Records Found!</strong>
                    No sales records found for the selected date range and site.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>