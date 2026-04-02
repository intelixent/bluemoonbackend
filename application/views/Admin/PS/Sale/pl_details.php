<div class="modal-dialog modal-md">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">P/L Summary - <?php echo $sale['sale_no']; ?> - ₹ <?php echo $sale['total_amount']; ?></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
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