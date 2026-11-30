<style type="text/css">
    .site-accordion .card-header {
        cursor: pointer;
        user-select: none;
        transition: background 0.15s;
    }

    .site-accordion .card-header:hover {
        background-color: #e9ecef;
    }

    .site-accordion .accordion-toggle-icon {
        transition: transform 0.2s;
    }

    .site-accordion .card-header[aria-expanded="false"] .accordion-toggle-icon {
        transform: rotate(-90deg);
    }

    .site-accordion .card {
        margin-bottom: 8px;
        border: 1px solid #dee2e6;
        border-radius: 6px !important;
        overflow: hidden;
    }

    .header-stat {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 2px 10px;
        font-size: 0.82rem;
        margin-left: 6px;
    }

    .header-stat .stat-label {
        color: #6c757d;
        font-weight: normal;
    }

    .header-stat .stat-value {
        font-weight: bold;
        color: #343a40;
    }

    .treatment-inline-table th,
    .treatment-inline-table td {
        vertical-align: middle;
    }

    .treatment-inline-table .emp-count-input {
        width: 72px;
        min-width: 60px;
        text-align: center;
    }

    .treatment-inline-table td.row-total {
        background: #fff3cd;
        font-weight: bold;
        text-align: center;
    }

    .treatment-inline-table th.emp-col {
        background: #e8f4fd;
        color: #0c5460;
        text-align: center;
    }

    .treatment-inline-table tfoot td {
        background: #f8f9fa;
        font-weight: bold;
    }

    .site-no-employees {
        color: #6c757d;
        font-style: italic;
    }
</style>

<?php $this->load->view($role . '/temp_top'); ?>

<div class="page-content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0"><?php echo $page_title; ?></h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Bluemoon</a></li>
                            <li class="breadcrumb-item active"><?php echo $page_title; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4"><b>Manual Upload</b></h4>

                        <!-- ── Month / Year selector ──────────────────────────── -->
                        <form method="post" class="get_manual_upload" name="get_manual_upload">
                            <div class="row">
                                <div class="col-lg-4">
                                    <label class="control-label mt-3">Month</label>
                                    <?php
                                    $months = [
                                        1 => 'Jan.',
                                        2 => 'Feb.',
                                        3 => 'Mar.',
                                        4 => 'Apr.',
                                        5 => 'May',
                                        6 => 'Jun.',
                                        7 => 'Jul.',
                                        8 => 'Aug.',
                                        9 => 'Sep.',
                                        10 => 'Oct.',
                                        11 => 'Nov.',
                                        12 => 'Dec.'
                                    ];
                                    $current_month = date('n');
                                    ?>
                                    <select class="form-control select_common" name="month" id="month">
                                        <?php foreach ($months as $key => $label): ?>
                                            <option value="<?php echo $key; ?>"
                                                <?php echo ($key == $current_month) ? 'selected' : ''; ?>>
                                                <?php echo $label; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-lg-4">
                                    <label class="control-label mt-3">Year</label>
                                    <select class="form-select select_common" id="year" name="year">
                                        <option value="">Select Year</option>
                                        <?php foreach ($years as $year): ?>
                                            <option value="<?= $year['year'] ?>"><?= $year['year'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mt-5">
                                        <button type="submit" class="btn btn-info" style="float:right">GET</button>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <div class="view_html_div mt-4"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php $this->load->view($role . '/temp_bottom'); ?>

<script type="text/javascript">
    $(document).ready(function() {

        $(".select_common").select2();

        <?php if ($this->session->flashdata('not')): ?>
            toastr.info('<?php echo $this->session->flashdata('not'); ?>');
        <?php endif; ?>

        // ── 1. Load accordion via AJAX ────────────────────────────────────────────
        $(document).on('submit', '.get_manual_upload', function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '<?php echo base_url(); ?>Admin/Counter/get_manual_upload_details',
                cache: false,
                data: $(this).serialize(),
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(result) {
                    $('.view_html_div').html(result);
                    loadera_hide();
                },
                error: function() {
                    loadera_hide();
                    toastr.error('Error loading data');
                }
            });
        });

        // ── 2. Save main form ─────────────────────────────────────────────────────
        $(document).on('submit', '#manualUploadForm', function(e) {
            e.preventDefault();

            var payload = {
                month: $('#manualUploadForm input[name="month"]').val(),
                year: $('#manualUploadForm input[name="year"]').val(),
                sales: {},
                treatment_counts: {},
                treatment_unit_amounts: {}
            };

            $('.site-accordion .card').each(function() {
                var siteId = $(this).data('site-id');

                // ── sales block for this site ───────────────────────────────
                payload.sales[siteId] = {
                    vas: parseFloat($('#vas_' + siteId).val()) || 0,
                    additives: parseFloat($('#additives_' + siteId).val()) || 0,
                    bodyshop: parseFloat($('#bodyshop_' + siteId).val()) || 0,
                    water_wash: parseFloat($('#water_wash_' + siteId).val()) || 0,
                    royalty: parseFloat($('#royalty_' + siteId).val()) || 0,
                    treatment_count: parseInt($('#treatment_total_' + siteId).val()) || 0
                };

                payload.treatment_counts[siteId] = {};
                payload.treatment_unit_amounts[siteId] = {};

                // ── walk each treatment row for this site's table ──────────
                $('#treatTable_' + siteId + ' tbody tr').each(function() {
                    var tid = String($(this).data('treatment-id'));

                    payload.treatment_unit_amounts[siteId][tid] =
                        parseFloat($('#tua_' + siteId + '_' + tid).val()) || 0;

                    payload.treatment_counts[siteId][tid] = {};
                    $(this).find('.emp-count-input').each(function() {
                        var eid = String($(this).data('employee-id'));
                        payload.treatment_counts[siteId][tid][eid] = parseInt($(this).val()) || 0;
                    });
                });
            });

            $.ajax({
                url: '<?php echo base_url(); ?>Admin/Counter/save_manual_upload',
                type: 'POST',
                data: JSON.stringify(payload),
                contentType: 'application/json; charset=utf-8',
                processData: false,
                beforeSend: function() {
                    loadera_show('Saving...');
                },
                success: function(response) {
                    loadera_hide();
                    try {
                        var r = typeof response === 'string' ? JSON.parse(response) : response;
                        if (r.status === 'success') {
                            toastr.success(r.message);
                        } else {
                            toastr.error(r.message);
                        }
                    } catch (ex) {
                        toastr.error('An error occurred while processing the response');
                    }
                },
                error: function() {
                    loadera_hide();
                    toastr.error('Failed to save. Please try again.');
                }
            });
        });

        // ── 3. Live recalc on count input change ──────────────────────────────────
        $(document).on('input', '.emp-count-input', function() {
            var $input = $(this);
            var siteId = $input.data('site-id');
            var tid = String($input.data('treatment-id'));
            var eid = String($input.data('employee-id'));
            var $table = $('#treatTable_' + siteId);

            // a) Row total
            var rowTotal = 0;
            $table.find('tbody tr[data-treatment-id="' + tid + '"] .emp-count-input').each(function() {
                rowTotal += parseInt($(this).val()) || 0;
            });
            $('#rt_' + siteId + '_' + tid).text(rowTotal);

            // b) Column total
            var colTotal = 0;
            $table.find('tbody .emp-count-input[data-employee-id="' + eid + '"]').each(function() {
                colTotal += parseInt($(this).val()) || 0;
            });
            $('#ct_' + siteId + '_' + eid).text(colTotal);

            // c) Site-level sales totals
            recalcSiteTotals(siteId);
        });

        // ── 4. Recalculate checkbox toggled ───────────────────────────────────────
        //
        // Checked  → switch all tua-hidden inputs for this site to mapping_amount
        //            so that save_manual_upload persists the latest prices.
        // Unchecked → switch back to saved_unit_amount (original persisted prices).
        // Either way: immediately re-run recalcSiteTotals to refresh header stats.
        //
        $(document).on('change', '.chk-recalc', function() {
            var siteId = $(this).data('site-id');
            var useLatest = $(this).is(':checked');

            // Update every tua-hidden input for this site so the correct unit
            // price is submitted with the form and saved to the DB.
            $('.tua-hidden[id^="tua_' + siteId + '_"]').each(function() {
                var price = useLatest ?
                    parseFloat($(this).data('mapping-amount')) || 0 :
                    parseFloat($(this).data('saved-unit-amount')) || 0;
                $(this).val(price);
            });

            recalcSiteTotals(siteId);
        });

        /**
         * Recalculate VAS / Additives / Body Shop / Water Wash / treatment count for a site.
         *
         * Unit price per treatment is always read from the corresponding
         * tua-hidden input (which JS keeps in sync with the checkbox state),
         * so this function never needs to know the checkbox state directly.
         */
        function recalcSiteTotals(siteId) {
            var $table = $('#treatTable_' + siteId);
            var vas = 0;
            var additives = 0;
            var bodyshop = 0;
            var water_wash = 0;
            var grandTotal = 0;

            $table.find('tbody tr').each(function() {
                var $row = $(this);
                var tid = String($row.data('treatment-id'));
                var catId = parseInt($row.data('category-id')) || 0;

                // Always read unit price from the hidden input — it already
                // reflects whether the checkbox is checked or unchecked.
                var unitPrice = parseFloat($('#tua_' + siteId + '_' + tid).val()) || 0;

                var rowCount = 0;
                $row.find('.emp-count-input').each(function() {
                    rowCount += parseInt($(this).val()) || 0;
                });

                var rowSales = rowCount * unitPrice;
                grandTotal += rowCount;

                switch (catId) {
                    case 1:
                        vas += rowSales;
                        break;
                    case 2:
                        additives += rowSales;
                        break;
                    case 3:
                        bodyshop += rowSales;
                        break;
                    case 4:
                        water_wash += rowSales;
                        break;
                }
            });

            // Grand-total footer cell
            $('#gt_' + siteId).text(grandTotal);

            // Header stat displays
            $('#hvas_' + siteId).text(vas.toFixed(2));
            $('#hadd_' + siteId).text(additives.toFixed(2));
            $('#hbs_' + siteId).text(bodyshop.toFixed(2));
            $('#hww_' + siteId).text(water_wash.toFixed(2));
            $('#htc_' + siteId).text(grandTotal);

            // Hidden form inputs (submitted with Save All)
            $('#vas_' + siteId).val(vas.toFixed(2));
            $('#additives_' + siteId).val(additives.toFixed(2));
            $('#bodyshop_' + siteId).val(bodyshop.toFixed(2));
            $('#water_wash_' + siteId).val(water_wash.toFixed(2));
            $('#treatment_total_' + siteId).val(grandTotal);
        }

        // Keep accordion chevron in sync with Bootstrap collapse state
        $(document).on('show.bs.collapse', '.site-accordion .collapse', function() {
            $('[data-target="#' + $(this).attr('id') + '"]').attr('aria-expanded', 'true');
        });
        $(document).on('hide.bs.collapse', '.site-accordion .collapse', function() {
            $('[data-target="#' + $(this).attr('id') + '"]').attr('aria-expanded', 'false');
        });

    });
</script>

<?php $this->load->view($role . '/temp_footer'); ?>