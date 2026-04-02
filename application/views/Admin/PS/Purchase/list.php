<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <a href="<?php echo base_url('Excel_class/download_purchases_excel?vendor_id=' . $vendor_id . '&from_date=' . $from_date . '&to_date=' . $to_date); ?>" class="btn btn-success btn-sm float-right">
                    <i class="mdi mdi-download"></i> Download Excel
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive m-t-40">
                    <table class="table table-bordered myTable_2">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Purchase No</th>
                                <th>Purchase Date</th>
                                <th>Vendor</th>
                                <th>Product Count</th>
                                <th>Total Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            foreach ($list_purchases as $purchase) :
                            ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn <?php echo ($purchase['status'] == 0 ? "btn-primary" : "btn-danger"); ?> dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <?php echo $purchase['purchase_no']; ?> <i class="mdi mdi-chevron-down"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item purchase_view" data-sno="<?php echo $purchase['id']; ?>" href="javascript:void(0)">View</a>
                                                <a class="dropdown-item purchase_edit" data-sno="<?php echo $purchase['id']; ?>" href="javascript:void(0)">Edit</a>
                                                <a class="dropdown-item purchase_delete" data-sno="<?php echo $purchase['id']; ?>" href="javascript:void(0)">Delete</a>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo date('d-m-Y', strtotime($purchase['purchase_date'])); ?></td>
                                    <td><?php echo $purchase['vendor_name']; ?></td>
                                    <td class="text-center"><?php echo $purchase['product_count']; ?></td>
                                    <td class="text-right">₹ <?php echo number_format($purchase['total_amount'], 2); ?></td>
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