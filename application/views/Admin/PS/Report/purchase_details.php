<div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
        <div class="modal-header bg-primary text-white">
            <h5 class="modal-title">
                <i class="fas fa-shopping-cart mr-2"></i>Purchase Details - <?php echo $product['name']; ?>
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

            <?php if (!empty($purchases)) : ?>
                <h6 class="mb-3"><strong>Purchase History:</strong></h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%">#</th>
                                <th width="12%">Purchase No</th>
                                <th width="10%">Batch No</th>
                                <th width="10%">Date</th>
                                <th width="18%">Vendor</th>
                                <th width="8%">Quantity</th>
                                <th width="10%">Rate</th>
                                <th width="8%">Tax %</th>
                                <th width="10%">Taxable Amt</th>
                                <th width="10%">Total Amt</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            $total_quantity = 0;
                            $total_taxable = 0;
                            $total_amount = 0;

                            foreach ($purchases as $purchase) :
                                $total_quantity += $purchase['quantity'];
                                $total_taxable += $purchase['taxable_amount'];
                                $total_amount += $purchase['total_amount'];
                            ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $purchase['purchase_no']; ?></td>
                                    <td><?php echo $purchase['batch_no']; ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($purchase['purchase_date'])); ?></td>
                                    <td><?php echo $purchase['vendor_name']; ?></td>
                                    <td class="text-center"><?php echo number_format($purchase['quantity'], 2); ?></td>
                                    <td class="text-right">₹ <?php echo number_format($purchase['amount'], 2); ?></td>
                                    <td class="text-center"><?php echo $purchase['tax_percentage']; ?>%</td>
                                    <td class="text-right">₹ <?php echo number_format($purchase['taxable_amount'], 2); ?></td>
                                    <td class="text-right">₹ <?php echo number_format($purchase['total_amount'], 2); ?></td>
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
                                <td class="text-right">₹ <?php echo number_format($total_taxable, 2); ?></td>
                                <td class="text-right">₹ <?php echo number_format($total_amount, 2); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php else : ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle mr-2"></i>No purchase records found for this product.
                </div>
            <?php endif; ?>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
    </div>
</div>