<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Sale Details - <?php echo $sale['sale_no']; ?></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>Sale No:</strong> <?php echo $sale['sale_no']; ?></p>
                    <p><strong>Sale Date:</strong> <?php echo date('d-m-Y', strtotime($sale['sale_date'])); ?></p>
                    <p><strong>Customer:</strong> <?php echo $sale['customer_name']; ?></p>
                    <p><strong>Invoice No:</strong> <?php echo $sale['invoice_no']; ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Tax Type:</strong>
                        <span class="badge <?php echo ($sale['tax_type'] == 'GST' ? 'bg-success' : 'bg-info'); ?>">
                            <?php echo $sale['tax_type']; ?>
                            <?php if ($sale['tax_type'] == 'GST') : ?>
                                (CGST + SGST)
                            <?php endif; ?>
                        </span>
                    </p>
                    <p><strong>Shipping Charge:</strong> ₹ <?php echo number_format($sale['shipping_charge'], 2); ?></p>
                    <?php if (!empty($sale['remarks'])) : ?>
                        <p><strong>Remarks:</strong> <?php echo nl2br(htmlspecialchars($sale['remarks'])); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <h6 class="mb-3"><strong>Product Details:</strong></h6>
            <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Product Name</th>
                            <th>Batch No</th>
                            <th>Price</th>
                            <th>Tax %</th>
                            <th>Quantity</th>
                            <th>Incentive</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        $taxable_amount = 0;
                        $tax_breakdown = array();
                        $total_tax_amount = 0;
                        $total_incentive = 0;

                        foreach ($sale_details as $detail) :
                            $product_taxable = $detail['line_total'];
                            $product_tax = $detail['tax_amount'];
                            $incentive = $detail['employee_incentive_amount'];

                            $taxable_amount += $product_taxable;
                            $total_tax_amount += $product_tax;
                            $total_incentive += $incentive;

                            if (!isset($tax_breakdown[$detail['tax_percentage']])) {
                                $tax_breakdown[$detail['tax_percentage']] = 0;
                            }
                            $tax_breakdown[$detail['tax_percentage']] += $product_tax;
                        ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $detail['pro_name'] . ' (' . $detail['uom'] . ')'; ?></td>
                                <td><?php echo $detail['batch_no']; ?></td>
                                <td class="text-right">₹ <?php echo number_format($detail['amount'], 2); ?></td>
                                <td class="text-center"><?php echo $detail['tax_percentage']; ?>%</td>
                                <td class="text-center"><?php echo $detail['quantity']; ?></td>
                                <td class="text-right">₹ <?php echo number_format($incentive, 2); ?></td>
                                <td class="text-right">₹ <?php echo number_format($product_taxable, 2); ?></td>
                            </tr>
                        <?php
                            $i++;
                        endforeach;
                        ?>
                    </tbody>
                    <?php if ($total_incentive > 0) : ?>
                        <tfoot>
                            <tr class="table-info">
                                <td colspan="6" class="text-right"><strong>Total Incentive:</strong></td>
                                <td colspan="2" class="text-right"><strong>₹ <?php echo number_format($total_incentive, 2); ?></strong></td>
                            </tr>
                        </tfoot>
                    <?php endif; ?>
                </table>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <tbody>
                        <tr>
                            <td class="text-right" width="70%"><strong>Taxable Amount:</strong></td>
                            <td class="text-right" width="30%">₹ <?php echo number_format($taxable_amount, 2); ?></td>
                        </tr>
                        <?php
                        // Determine if GST (CGST+SGST) or IGST
                        $is_gst = ($sale['tax_type'] == 'GST');

                        ksort($tax_breakdown);

                        if ($is_gst) {
                            // Show CGST and SGST (half each)
                            foreach ($tax_breakdown as $tax_percent => $tax_amount) :
                                $cgst_percent = $tax_percent / 2;
                                $cgst_amount = $tax_amount / 2;
                                $sgst_amount = $tax_amount / 2;
                        ?>
                                <tr>
                                    <td class="text-right">CGST @ <?php echo number_format($cgst_percent, 2); ?>%:</td>
                                    <td class="text-right">₹ <?php echo number_format($cgst_amount, 2); ?></td>
                                </tr>
                                <tr>
                                    <td class="text-right">SGST @ <?php echo number_format($cgst_percent, 2); ?>%:</td>
                                    <td class="text-right">₹ <?php echo number_format($sgst_amount, 2); ?></td>
                                </tr>
                            <?php
                            endforeach;
                        } else {
                            // Show IGST
                            foreach ($tax_breakdown as $tax_percent => $tax_amount) :
                            ?>
                                <tr>
                                    <td class="text-right">IGST @ <?php echo $tax_percent; ?>%:</td>
                                    <td class="text-right">₹ <?php echo number_format($tax_amount, 2); ?></td>
                                </tr>
                        <?php
                            endforeach;
                        }
                        ?>
                        <tr>
                            <td class="text-right"><strong>Total Tax:</strong></td>
                            <td class="text-right"><strong>₹ <?php echo number_format($sale['tax_amount'], 2); ?></strong></td>
                        </tr>
                        <?php
                        $subtotal_before_additions = $taxable_amount + $sale['tax_amount'];
                        ?>
                        <tr>
                            <td class="text-right"><strong>Subtotal:</strong></td>
                            <td class="text-right"><strong>₹ <?php echo number_format($subtotal_before_additions, 2); ?></strong></td>
                        </tr>
                        <tr>
                            <td class="text-right">Shipping Charge:</td>
                            <td class="text-right">₹ <?php echo number_format($sale['shipping_charge'], 2); ?></td>
                        </tr>
                        <tr>
                            <td class="text-right">Discount:</td>
                            <td class="text-right">- ₹ <?php echo number_format(isset($sale['discount']) ? $sale['discount'] : 0, 2); ?></td>
                        </tr>
                        <tr>
                            <td class="text-right">Round Off:</td>
                            <td class="text-right">₹ <?php echo number_format($sale['round_off'], 2); ?></td>
                        </tr>
                        <tr class="table-success">
                            <td class="text-right"><strong>Grand Total:</strong></td>
                            <td class="text-right"><strong>₹ <?php echo number_format($sale['total_amount'], 2); ?></strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <?php if (!empty($sale['created_at'])) : ?>
                <div class="row mt-3">
                    <div class="col-12">
                        <p class="text-muted small">
                            <strong>Created:</strong> <?php echo date('d-m-Y h:i A', strtotime($sale['created_at'])); ?>
                        </p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <a href="<?php echo base_url('Admin/Sale/edit_sale/' . $sale['id']); ?>" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit Sale
            </a>
        </div>
    </div>
</div>