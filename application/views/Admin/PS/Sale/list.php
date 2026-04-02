<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <a href="<?php echo base_url('Excel_class/download_sales_excel?customer_id=' . $customer_id . '&from_date=' . $from_date . '&to_date=' . $to_date); ?>" class="btn btn-success btn-sm float-right">
                    <i class="mdi mdi-download"></i> Download Excel
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive m-t-40">
                    <table class="table table-bordered myTable_2">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Sale No</th>
                                <th>Sale Date</th>
                                <th>Customer</th>
                                <th>Product Count</th>
                                <th>Total Amount</th>
                                <th>P/L Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            foreach ($list_sales as $sale) :
                                $pl_amount = floatval($sale['pl_amount']);
                                $pl_class = $pl_amount >= 0 ? 'text-success' : 'text-danger';
                                $pl_sign = $pl_amount >= 0 ? '+' : '';
                            ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn <?php echo ($sale['status'] == 0 ? "btn-primary" : "btn-danger"); ?> dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <?php echo $sale['sale_no']; ?> <i class="mdi mdi-chevron-down"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item sale_view" data-sno="<?php echo $sale['id']; ?>" href="javascript:void(0)">View</a>
                                                <a class="dropdown-item sale_edit" data-sno="<?php echo $sale['id']; ?>" href="javascript:void(0)">Edit</a>
                                                <a class="dropdown-item sale_delete" data-sno="<?php echo $sale['id']; ?>" href="javascript:void(0)">Delete</a>
                                            </div>
                                        </div>
                                        <?php if (!empty($sale['invoice_no'])) : ?>
                                            <br><small class="text-muted">Invoice: <?php echo $sale['invoice_no']; ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('d-m-Y', strtotime($sale['sale_date'])); ?></td>
                                    <td><?php echo $sale['customer_name']; ?></td>
                                    <td class="text-center"><?php echo $sale['product_count']; ?></td>
                                    <td class="text-right">₹ <?php echo number_format($sale['total_amount'], 2); ?></td>
                                    <td class="text-right">
                                        <a href="javascript:void(0)" class="view_pl_details <?php echo $pl_class; ?>"
                                            data-sale-id="<?php echo $sale['id']; ?>"
                                            style="font-weight: bold; text-decoration: none; cursor: pointer;">
                                            ₹ <?php echo $pl_sign . number_format($pl_amount, 2); ?>
                                        </a>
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