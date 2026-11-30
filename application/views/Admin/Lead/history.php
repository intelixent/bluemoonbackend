<div class="modal-dialog modal-xl" role="document" data-backdrop="false">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalTitle">
                <i class="fas fa-history text-primary me-2"></i><b>Lead Log History - # <?php echo !empty($lead_details['lead_no']) ? $lead_details['lead_no'] : ($lead_logs[0]['lead_no'] ?? ''); ?></b>
            </h5>
            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body p-3">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;" class="text-center">#</th>
                            <th style="width: 120px;">Type</th>
                            <th style="width: 140px;">Status</th>
                            <th style="width: 130px;">Follow Up Date</th>
                            <th style="width: 140px;">Location (GPS)</th>
                            <th style="width: 130px;">Images / Photos</th>
                            <th>Notes</th>
                            <th style="width: 170px;">Created By & Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($lead_logs)): ?>
                            <?php
                            $i = 1;
                            foreach ($lead_logs as $log): 
                                $type = strtolower($log['type'] ?? '');
                                
                                // Parse images (comma-separated or ~~ separated)
                                $images = [];
                                if (!empty($log['image']) && $log['image'] !== 'N/A') {
                                    $rawImages = preg_split('/(,|~~)/', $log['image']);
                                    foreach ($rawImages as $img) {
                                        $img = trim($img);
                                        if (!empty($img)) {
                                            if (preg_match('/^https?:\/\//i', $img)) {
                                                $images[] = $img;
                                            } else {
                                                $images[] = rtrim(LEAD_IMAGE_URL, '/') . '/' . ltrim($img, '/');
                                            }
                                        }
                                    }
                                }

                                $hasLocation = !empty($log['lat']) && !empty($log['long']) && $log['lat'] !== 'N/A' && $log['long'] !== 'N/A';
                            ?>
                                <tr>
                                    <td class="text-center fw-bold"><?php echo $i; ?></td>
                                    <td>
                                        <?php if ($type === 'check_in'): ?>
                                            <span class="badge bg-info text-white" style="font-size: 11px; padding: 5px 8px;">
                                                <i class="fas fa-sign-in-alt me-1"></i> Check In
                                            </span>
                                        <?php elseif ($type === 'check_out'): ?>
                                            <span class="badge bg-success text-white" style="font-size: 11px; padding: 5px 8px;">
                                                <i class="fas fa-sign-out-alt me-1"></i> Check Out
                                            </span>
                                        <?php elseif ($type === 'web'): ?>
                                            <span class="badge bg-primary text-white" style="font-size: 11px; padding: 5px 8px;">
                                                <i class="fas fa-globe me-1"></i> Web Update
                                            </span>
                                        <?php elseif ($type === 'created' || $log['id'] === 'New'): ?>
                                            <span class="badge bg-secondary text-white" style="font-size: 11px; padding: 5px 8px;">
                                                <i class="fas fa-plus-circle me-1"></i> Created
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-dark text-white" style="font-size: 11px; padding: 5px 8px;">
                                                <?php echo ucfirst($type ?: 'Log'); ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($log['lead_status']) && $log['lead_status'] !== 'N/A'): ?>
                                            <span class="badge bg-light text-dark border px-2 py-1">
                                                <?php echo htmlspecialchars($log['lead_status']); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($log['follow_up_date']) && $log['follow_up_date'] !== 'N/A'): ?>
                                            <span class="text-nowrap"><i class="far fa-calendar-alt text-muted me-1"></i> <?php echo htmlspecialchars($log['follow_up_date']); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($hasLocation): ?>
                                            <a href="https://www.google.com/maps?q=<?php echo urlencode($log['lat'] . ',' . $log['long']); ?>" 
                                               target="_blank" 
                                               class="btn btn-xs btn-outline-danger d-inline-flex align-items-center gap-1"
                                               title="View on Google Maps">
                                                <i class="fas fa-map-marker-alt text-danger"></i>
                                                <span style="font-size: 11px;">View Map</span>
                                            </a>
                                            <div class="text-muted" style="font-size: 10px;"><?php echo htmlspecialchars($log['lat']); ?>, <?php echo htmlspecialchars($log['long']); ?></div>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($images)): ?>
                                            <div class="d-flex flex-wrap gap-1">
                                                <?php foreach ($images as $imgIdx => $imgUrl): ?>
                                                    <a href="<?php echo htmlspecialchars($imgUrl); ?>" 
                                                       target="_blank" 
                                                       rel="noopener noreferrer"
                                                       class="btn btn-xs btn-outline-primary d-inline-flex align-items-center gap-1"
                                                       title="Open photo <?php echo $imgIdx + 1; ?> in new tab">
                                                        <i class="fas fa-image"></i>
                                                        <span style="font-size: 11px;">Photo <?php echo count($images) > 1 ? ($imgIdx + 1) : ''; ?></span>
                                                    </a>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($log['notes']) && $log['notes'] !== 'N/A'): ?>
                                            <div style="max-width: 250px; word-break: break-word; font-size: 12px;">
                                                <?php echo nl2br(htmlspecialchars($log['notes'])); ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark" style="font-size: 12px;"><?php echo htmlspecialchars($log['created_by'] ?? 'N/A'); ?></div>
                                        <small class="text-muted" style="font-size: 11px;"><i class="far fa-clock me-1"></i><?php echo htmlspecialchars($log['created_at'] ?? 'N/A'); ?></small>
                                    </td>
                                </tr>
                            <?php
                                $i++;
                            endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i class="fas fa-info-circle me-1"></i> No log history available for this lead
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary no-print" data-dismiss="modal">Close</button>
        </div>
    </div>
</div>