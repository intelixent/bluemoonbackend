<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-4">
                        <b>Lead Master</b>
                    </h4>
                    <button class="btn btn-sm btn-primary" onclick="window.location.href='<?php echo base_url('Excel_class/lead_report') . '?emp_id=' . $emp_id . '&lead_status_id=' . $lead_status_id . '&from_date=' . $from_date . '&to_date=' . $to_date; ?>'" target="_blank">
                        <i class="fa fa-download text-white"> Excel</i>
                    </button>
                </div>

                <div class="table-responsive m-t-40">
                    <table class="table table-bordered myTable_2">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Lead No</th>
                                <th>Lead Details</th>
                                <th>Contact Person</th>
                                <th>Company</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            foreach ($leads as $lead):
                            ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <?php echo $lead['lead_no']; ?> <i class="mdi mdi-chevron-down"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item view_lead" data-lead_id="<?php echo $lead['lead_id']; ?>">View</a>
                                                <a class="dropdown-item edit_lead" data-lead_id="<?php echo $lead['lead_id']; ?>">Edit</a>
                                                <a class="dropdown-item lead_history" data-lead_id="<?php echo $lead['lead_id']; ?>">Lead History</a>
                                                <a class="dropdown-item lead_status" data-lead_id="<?php echo $lead['lead_id']; ?>">Lead Status Update</a>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item lead_delete" data-lead_id="<?php echo $lead['lead_id']; ?>" data-status="2" href="javascript:void(0)">Delete</a>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php echo $lead['lead_name']; ?>
                                        <ul class="pl-3">
                                            <li><?php echo $lead['mobile_number']; ?></li>
                                            <li><?php echo $lead['email'] ?? 'N/A'; ?></li>
                                            <li><?php echo $lead['city_name'] ?? 'N/A'; ?></li>
                                        </ul>
                                    </td>
                                    <td><?php echo $lead['contact_person']; ?></td>
                                    <td><?php echo $lead['company_name']; ?></td>
                                    <td>
                                        <?php
                                        echo date('d-m-Y H:i A', strtotime($lead['created_at']));
                                        echo '<br>By: ' . $lead['created_by_name'];
                                        ?>
                                    </td>
                                </tr>
                            <?php $i++;
                            endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>