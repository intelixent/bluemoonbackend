<div class="modal-dialog modal-lg" role="document" data-backdrop="false">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalTitle"><b>Lead Log History - # <?php echo $lead_logs['0']['lead_no']; ?></b> </h5>
            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
        <div class="modal-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Status</th>
                            <th>Follow Up Date</th>
                            <th>Notes</th>
                            <th>Created By & Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($lead_logs)): ?>
                            <?php
                            $i = 1;
                            foreach ($lead_logs as $log): ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $log['lead_status']; ?></td>
                                    <td>
                                        <?php echo !empty($log['follow_up_date']) && $log['follow_up_date'] != 'N/A'
                                            ? $log['follow_up_date']
                                            : 'No follow-up date set'; ?>
                                    </td>
                                    <td>
                                        <?php echo !empty($log['notes']) && $log['notes'] != 'N/A'
                                            ? $log['notes']
                                            : 'No notes available'; ?>
                                    </td>
                                    <td>
                                        <div><?php echo $log['created_by']; ?></div>
                                        <small class="text-muted"><?php echo $log['created_at']; ?></small>
                                    </td>
                                </tr>
                            <?php
                                $i++;
                            endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">No log history available</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
        </div>
    </div>
</div>