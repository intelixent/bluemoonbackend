<div class="card">
    <div class="my_style card-body">
        <div class="table-responsive m-t-40">
            <table class="table table-bordered  myTable_2">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Transfer From Site</th>
                        <th>Total Products</th>
                        <th>Transfer Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    foreach ($transfer_data as $transfer) :
                        $site_name = $this->Common_modal->get_site_name($transfer['from_site_id']);
                    ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $site_name; ?></td>
                            <td>
                                <a href="#" class="unique_pro_count" data-transfer_id="<?php echo $transfer['sno']; ?>">
                                    <?php echo $transfer['unique_pro_count']; ?>
                                </a>
                            </td>
                            <td><?php echo date('d-m-Y', strtotime($transfer['transfer_date'])); ?></td>
                        </tr>
                    <?php $i++;
                    endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>