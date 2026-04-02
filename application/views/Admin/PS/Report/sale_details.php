<div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
        <div class="modal-header bg-danger text-white">
            <h5 class="modal-title">
                <i class="fas fa-dollar-sign mr-2"></i>Sale Details - <?php echo $product['name']; ?>
            </h5>
            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>Product:</strong> <?php echo $product['name']; ?></p>
                    <p><strong>HSN Code:</strong> <?php echo $product['hsn_code']; ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>UOM:</strong> <?php echo $product['uom']; ?></p>
                    <p><strong>Current Stock:</strong> <span class="badge badge-success"><?php echo number_format($product['current_stock'] ?: 0, 2); ?></span></p>
                </div>
            </div>

            <?php if (!empty($sales)) : ?>
                <h6 class="mb-3"><strong>Sale History:</strong></h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%">#</th>
                                <th width="10%">Sale No</th>
                                <th width="10%">Batch No</th>
                                <th width="10%">Date</th>
                                <th width="15%">Customer</th>
                                <th width="8%">Quantity</th>
                                <th width="10%">Rate</th>
                                <th width="8%">Tax %</th>
                                <th width="10%">Incentive</th>
                                <th width="10%">Taxable Amt</th>
                                <th width="10%">Total Amt</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            $total_quantity = 0;
                            $total_incentive = 0;
                            $total_taxable = 0;
                            $total_amount = 0;

                            foreach ($sales as $sale) :
                                $total_quantity += $sale['quantity'];
                                $total_incentive += $sale['employee_incentive_amount'];
                                $total_taxable += $sale['taxable_amount'];
                                $total_amount += $sale['total_amount'];
                            ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $sale['sale_no']; ?></td>
                                    <td><?php echo $sale['batch_no']; ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($sale['sale_date'])); ?></td>
                                    <td><?php echo $sale['customer_name']; ?></td>
                                    <td class="text-center"><?php echo number_format($sale['quantity'], 2); ?></td>
                                    <td class="text-right">₹ <?php echo number_format($sale['amount'], 2); ?></td>
                                    <td class="text-center"><?php echo $sale['tax_percentage']; ?>%</td>
                                    <td class="text-right">₹ <?php echo number_format($sale['employee_incentive_amount'], 2); ?></td>
                                    <td class="text-right">₹ <?php echo number_format($sale['taxable_amount'], 2); ?></td>
                                    <td class="text-right">₹ <?php echo number_format($sale['total_amount'], 2); ?></td>
                                </tr>
                            <?php
                                $i++;
                            endforeach;
                            ?>
                        </tbody>
                        <tfoot class="bg-light font-weight-bold">
                            <tr>
                                <td colspan="5" class="text-right">Total:</td>
                                <td class="text-center"><?php echo number_format($total_quantity, 2); ?></td>
                                <td></td>
                                <td></td>
                                <td class="text-right">₹ <?php echo number_format($total_incentive, 2); ?></td>
                                <td class="text-right">₹ <?php echo number_format($total_taxable, 2); ?></td>
                                <td class="text-right">₹ <?php echo number_format($total_amount, 2); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php else : ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle mr-2"></i>No sale records found for this product.
                </div>
            <?php endif; ?>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
    </div>
</div>