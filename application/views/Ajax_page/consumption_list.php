<?php

$this->db->select('t1.site_name');
$this->db->from('site_master as t1');
$this->db->where(array("t1.site_id" => $site_id));
$this->db->where(array("t1.status" => "0"));
$site_details = $this->db->get()->row_array();

$this->db->select('t1.*,t2.site_name,t3.name as emp_name');
$this->db->from('site_consumption as t1');
$this->db->join('site_master as t2', "t2.site_id = t1.site_id");
$this->db->join('employee_master as t3', 't3.emp_id=t1.created_by');
$this->db->where(array("t1.month" => $month, "t1.year" => $year, "t1.site_id" => $site_id));
$this->db->where(array("t1.status" => "0"));
$consumption_lists = $this->db->get()->result_array();

$consum_products = array();

foreach ($consumption_lists as $consumption_list):
    $ex_cons_pro = json_decode($consumption_list['consumption_list'], true);

    foreach ($ex_cons_pro['consumption_list'] as $key => $consumpitons) {
        $treatment = isset($consumpitons['treatment']) ? $consumpitons['treatment'] : 0;

        $consum_products[] = array(
            "pro_id"    => $consumpitons['pro_id'],
            "quantity"  => $consumpitons['quantity'],
            "price"     => $consumpitons['price'] ?? 0,   // ← from JSON
            "tax"       => $consumpitons['tax']   ?? 0,   // ← from JSON
            "cons_id"   => $consumption_list['sno'],
            "treatment" => $treatment,
        );
    }
endforeach;

$consum_products = array_map("unserialize", array_unique(array_map("serialize", $consum_products)));

$this->db->select('t1.*');
$this->db->from('consumption_status as t1');
$this->db->where(array("t1.site_id" => $site_id, "t1.month" => $month, "t1.year" => $year));
$consumption_status = $this->db->get()->row_array();

$entry = ($consumption_status == "") ? true : false;
?>

<form class="cons_close">
    <input type="hidden" value=<?php echo $site_id; ?> name="site_id" style="width:70px" />
    <input type="hidden" value=<?php echo $month; ?> name="con_month" style="width:70px" />
    <input type="hidden" value=<?php echo $year; ?> name="con_year" style="width:70px" />

    <div class="card">
        <div class="card-body">
            <table class="table table-hover table-striped table-bordered">
                <tr>
                    <th colspan="3" align="center">
                        <h5 style="text-align:center !important;text-transform:uppercase">HHH Car Care</h5>
                        <h5 style="text-align:center !important;text-transform:uppercase">Consumption Reports</h5>
                        <a href="javascript:void(0)" style="float:right" class="print_div"><i class="fa fa-print"></i></a>
                    </th>
                </tr>
                <tr>
                    <th align="center">
                        <h4>Month : <?php echo $month . ' / ' . $year; ?></h4>
                    </th>
                    <th align="center">
                        <h4>Site : <?php echo $site_details['site_name']; ?></h4>
                    </th>
                    <th>
                        <?php if ($entry == true) { ?>
                            <button class="btn btn-success" type="submit">Approve &amp; Close Consumption</button>
                        <?php } else { ?>
                            <span class="badge badge-primary">Consumption Closed</span>
                            <button type="button"
                                class="btn btn-warning reopen_consumption"
                                data-site_id="<?php echo $site_id; ?>"
                                data-month="<?php echo $month; ?>"
                                data-year="<?php echo $year; ?>">
                                Reopen Consumption
                            </button>
                        <?php } ?>
                    </th>
                </tr>
            </table>

            <div class="table-responsive">
                <table class="myTable display nowrap table table-hover table-striped table-bordered table-fixed" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Sl. No</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Treatment</th>
                            <th align="right">Gross Total</th>
                            <th align="right">Net Value</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total_consumption_value     = 0;
                        $total_consumption_net_value = 0;

                        if (isset($consum_products) && count($consum_products) > 0) {
                            $i        = 1;
                            $dup_pro  = array();

                            foreach ($consum_products as $consum_product):

                                $cell_color = in_array($consum_product['pro_id'], $dup_pro) ? "bg-warning text-white" : "";
                                array_push($dup_pro, $consum_product['pro_id']);

                                // Fetch only name & UOM — price/tax come from JSON
                                $this->db->select('pro_name, uom, old_price, tax');
                                $this->db->from('product_master as t1');
                                $this->db->where(array("t1.sno" => $consum_product['pro_id']));
                                $pro_detail = $this->db->get()->row_array();

                                // Use snapshot price & tax from JSON
                                $price = (isset($consum_product['price']) && $consum_product['price'] != 0) ? $consum_product['price'] : ($pro_detail['old_price'] ?? 0);
                                $tax   = (isset($consum_product['tax']) && $consum_product['tax'] != 0) ? $consum_product['tax'] : ($pro_detail['tax'] ?? 0);
                                $quantity = $consum_product['quantity'];

                                $line_consumption = round($quantity * $price, 2);
                                $tax_amount       = round($line_consumption * ($tax / 100), 2);
                                $line_tax         = round($line_consumption + $tax_amount, 2);

                                $total_consumption_value     += $line_consumption;
                                $total_consumption_net_value += $line_tax;
                        ?>
                                <tr class="<?php echo $cell_color; ?>">
                                    <td>
                                        <?php echo $i; ?>
                                        <input type="hidden" value=<?php echo $consum_product['pro_id']; ?> name="consumption_pro_id[]" style="width:70px" />
                                        <input type="hidden" value=<?php echo $consum_product['quantity']; ?> name="consumption_qty[]" style="width:70px" />
                                    </td>
                                    <td>
                                        <?php echo $pro_detail['pro_name']; ?>
                                        [<?php echo $pro_detail['uom']; ?>]
                                        <?php echo $tax; ?> %
                                    </td>
                                    <td><?php echo $price; ?></td>
                                    <td>
                                        <div class="input-group">
                                            <input type="number"
                                                value=<?php echo $consum_product['quantity']; ?>
                                                class="c_qty_<?php echo $consum_product['cons_id'] . '_' . $consum_product['pro_id']; ?>"
                                                name="consumption[<?php echo $consum_product['cons_id']; ?>]['qty']"
                                                style="width:70px"
                                                <?php echo ($entry == false ? "disabled" : ""); ?>
                                                data-treatment="<?php echo $consum_product['treatment']; ?>" />
                                            <div class="input-group-append">
                                                <button class="input-group-text consumption_update <?php echo ($entry == false ? "d-none" : ""); ?>"
                                                    data-consu_id="<?php echo $consum_product['cons_id']; ?>"
                                                    data-pro_id="<?php echo $consum_product['pro_id']; ?>"
                                                    type="button">Update</button>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="number"
                                            value="<?php echo $consum_product['treatment']; ?>"
                                            class="c_treatment_<?php echo $consum_product['cons_id'] . '_' . $consum_product['pro_id']; ?>"
                                            style="width:70px"
                                            <?php echo ($entry == false ? "disabled" : ""); ?> />
                                    </td>
                                    <td align="right"><?php echo $line_consumption; ?></td>
                                    <td align="right"><?php echo $line_tax; ?></td>
                                    <td align="right">
                                        <a class="consumption_delete <?php echo ($entry == false ? "d-none" : ""); ?>"
                                            href="javascript:void(0);"
                                            data-consu_id="<?php echo $consum_product['cons_id']; ?>"
                                            data-pro_id="<?php echo $consum_product['pro_id']; ?>">
                                            <i class="fa fa-trash text-danger"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php $i++;
                            endforeach;
                        } else { ?>
                            <tr>
                                <td class="text-danger" colspan="8">Consumption Records Not Found</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot class="bg-dark text-white">
                        <tr>
                            <td colspan="5">Total Consumption Value:</td>
                            <td align="right"><?php echo round($total_consumption_value, 2); ?></td>
                            <td align="right"><?php echo round($total_consumption_net_value, 2); ?></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</form>