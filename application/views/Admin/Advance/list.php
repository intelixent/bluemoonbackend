<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">
                    <b>Employee Advance Entry </b>
                    <div class="float-right mb-4">
                        <a class="btn btn-eci_1 " href="#add_modal" data-toggle="modal"><i class="fas fa-plus-circle"></i> Advance</a>
                    </div>
                </h4>

                <div class="table-responsive m-t-40">
                    <table class="table table-bordered myTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Advance Date</th>
                                <th>Employee Name</th>
                                <th>Amount</th>
                                <th>Remarks</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            $adv_total = 0;
                            foreach ($list_advances as $list_advance) :
                                $adv_total += $list_advance['amount'];
                                
                                // Status badge logic
                                $status_badge = '';
                                switch($list_advance['status']) {
                                    case 0:
                                        $status_badge = '<span class="badge badge-warning">Pending</span>';
                                        break;
                                    case 1:
                                        $status_badge = '<span class="badge badge-success">Approved</span>';
                                        break;
                                    case 2:
                                        $status_badge = '<span class="badge badge-secondary">Deleted</span>';
                                        break;
                                    case 3:
                                        $status_badge = '<span class="badge badge-danger">Declined</span>';
                                        break;
                                    default:
                                        $status_badge = '<span class="badge badge-secondary">Unknown</span>';
                                        break;
                                }
                            ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $list_advance['adv_date']; ?></td>
                                    <td><?php echo $list_advance['name'] . '-' . $list_advance['emp_code']; ?></td>
                                    <td><?php echo $list_advance['amount']; ?></td>
                                    <td><?php echo $list_advance['remarks']; ?></td>
                                    <td><?php echo $status_badge; ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn <?php echo ($list_advance['status'] == 0 ? " btn-primary" : ($list_advance['status'] == 1 ? " btn-success" : " btn-danger")); ?> dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Action <i class="mdi mdi-chevron-down"></i> </button>
                                            <div class="dropdown-menu">
                                                <?php if ($list_advance['status'] == 0): ?>
                                                    <a class="dropdown-item adv_approve" data-sno="<?php echo $list_advance['sno']; ?>" data-emp="<?php echo $list_advance['emp_id']; ?>" data-empname="<?php echo $list_advance['name'] . '-' . $list_advance['emp_code']; ?>" data-amount="<?php echo $list_advance['amount']; ?>" data-date="<?php echo $list_advance['adv_date']; ?>" data-remarks="<?php echo $list_advance['remarks']; ?>" href="#approve_modal" data-toggle="modal">Approve</a>
                                                <?php endif; ?>
                                                <a class="dropdown-item adv_delete" data-sno="<?php echo $list_advance['sno']; ?>" data-status="2" href="javascript:void(0)">Delete</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php $i++;
                            endforeach; ?>
                        </tbody>
                        <tfoot class="bg-primary text-white">
                            <tr>
                                <td colspan="4">Total: </td>
                                <td colspan="3"><?php echo $adv_total; ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>