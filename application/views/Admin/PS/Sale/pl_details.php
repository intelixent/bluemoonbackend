<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">P/L Summary - <?php echo $sale['sale_no']; ?> - ₹ <?php echo $sale['total_amount']; ?></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">

            <h6>Item-wise Sale vs Purchase</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead>
                        <tr class="text-center">
                            <th>Product</th>
                            <th>Purchase No</th>
                            <th>Qty</th>
                            <th class="text-right">Purchase Price</th>
                            <th class="text-right">Purchase Total</th>
                            <th class="text-right">Sale Price</th>
                            <th class="text-right">Sale Total</th>
                            <th class="text-right">Difference</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($pl_data['items'])): ?>
                            <?php foreach ($pl_data['items'] as $item): ?>
                                <tr>
                                    <td><?php echo $item['product_name']; ?></td>
                                    <td><?php echo $item['purchase_no']; ?></td>
                                    <td class="text-center"><?php echo $item['quantity']; ?></td>
                                    <td class="text-right">₹ <?php echo number_format($item['purchase_unit_cost'], 2); ?></td>
                                    <td class="text-right">₹ <?php echo number_format($item['purchase_total_cost'], 2); ?></td>
                                    <td class="text-right">₹ <?php echo number_format($item['sale_unit_price'], 2); ?></td>
                                    <td class="text-right">₹ <?php echo number_format($item['sale_total_amount'], 2); ?></td>
                                    <td class="text-right <?php echo $item['item_difference'] >= 0 ? 'text-success' : 'text-danger'; ?>">
                                        <strong>₹ <?php echo number_format($item['item_difference'], 2); ?></strong>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">No items found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr style="background-color: #f8f9fa;">
                            <th colspan="4" class="text-right">Totals</th>
                            <th class="text-right">₹ <?php echo number_format($pl_data['total_purchase_cost'], 2); ?></th>
                            <th></th>
                            <th class="text-right">₹ <?php echo number_format($pl_data['total_sale_amount'], 2); ?></th>
                            <th class="text-right">₹ <?php echo number_format($pl_data['difference'], 2); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <h6 class="mt-3">P/L Summary</h6>
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <td><strong>Sale Value (Without Tax)</strong></td>
                        <td class="text-right">₹ <?php echo number_format($pl_data['total_sale_amount'], 2); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Purchase Value (Without Tax)</strong></td>
                        <td class="text-right">₹ <?php echo number_format($pl_data['total_purchase_cost'], 2); ?></td>
                    </tr>
                    <tr style="background-color: #f8f9fa;">
                        <td><strong>Difference</strong></td>
                        <td class="text-right"><strong>₹ <?php echo number_format($pl_data['difference'], 2); ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="text-center" style="background-color: #e9ecef;"><strong>Other Deductions</strong></td>
                    </tr>
                    <tr>
                        <td>Shipping Charge</td>
                        <td class="text-right">₹ <?php echo number_format($pl_data['shipping_charge'], 2); ?></td>
                    </tr>
                    <tr>
                        <td>Discount</td>
                        <td class="text-right">₹ <?php echo number_format($pl_data['discount'], 2); ?></td>
                    </tr>
                    <tr>
                        <td>Incentive Value</td>
                        <td class="text-right">₹ <?php echo number_format($pl_data['total_incentive'], 2); ?></td>
                    </tr>
                    <tr class="<?php echo $pl_data['final_pl_amount'] >= 0 ? 'table-success' : 'table-danger'; ?>" style="font-size: 16px;">
                        <td><strong>Net Value</strong>
                            </br>
                            <small>Difference - Deductions</small>
                        </td>
                        <td class="text-right">
                            <strong>
                                <?php
                                $final_sign = $pl_data['final_pl_amount'] >= 0 ? '+' : '';
                                echo '₹ ' . $final_sign . number_format($pl_data['final_pl_amount'], 2);
                                ?>
                            </strong>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
    </div>
</div>