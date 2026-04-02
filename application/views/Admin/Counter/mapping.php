<?php
$this->load->view($role . '/temp_top');
?>
<style type="text/css">
    .card-header .btn-link {
        text-decoration: none;
        color: #333;
        padding: 15px;
    }

    .card-header .btn-link:hover {
        background-color: #f8f9fa;
    }

    .card-header .btn-link[aria-expanded="true"] .fa-chevron-down {
        transform: rotate(180deg);
    }

    .fa-chevron-down {
        transition: transform 0.2s ease-in-out;
    }
</style>

<div class="modal  fade" id="view_modal"></div>

<div class="page-content">
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0"><?php echo $page_title; ?></h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);"><?php echo appname; ?></a></li>
                            <li class="breadcrumb-item active"><?php echo $page_title; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <form class="get_counter_mapping" method="post">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="float-right mb-4"></div>
                            <h4 class="card-title mb-4"><b>Upload Counter Invoice</b></h4>
                            <div class="row">
                                <div class="col-lg-4">
                                    <label class="control-label mt-3">Choose Counter</label>
                                    <select class="form-control select_common" name="counter_id" id="counter_id" required>
                                        <option value="">Choose Counter</option>
                                        <?php
                                        foreach ($list_active_sites as $list_active_site):
                                        ?>
                                            <option value="<?php echo $list_active_site['site_id']; ?>"><?php echo $list_active_site['site_name']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-lg-4" id="custom_div">
                                    <label class="control-label mt-3">Month</label>
                                    <?php
                                    $months = array(1 => 'Jan.', 2 => 'Feb.', 3 => 'Mar.', 4 => 'Apr.', 5 => 'May', 6 => 'Jun.', 7 => 'Jul.', 8 => 'Aug.', 9 => 'Sep.', 10 => 'Oct.', 11 => 'Nov.', 12 => 'Dec.');
                                    ?>
                                    <select class="form-control select_common" name="month" id="month">
                                        <?php foreach ($months as $key => $month) : ?>
                                            <option value="<?php echo $key; ?>"><?php echo $month; ?></option>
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
                            </div>
                        </div>
                        <div class="card-footer text-muted">
                            <button type="submit" class="btn btn-info" style="float:right">GO</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <div class="view_html_div"></div>
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

<?php
$this->load->view($role . '/temp_bottom');
?>
<script type="text/javascript">
    $(document).ready(function(e) {
        $(".select_common").select2();

        // Store DataTable reference globally
        var dataTable;

        <?php
        if ($this->session->flashdata('not')) {
        ?>
            toastr.info('<?php echo $this->session->flashdata('not'); ?>');
        <?php } ?>

        $(document).on('submit', '.get_counter_mapping', function(e) {
            e.preventDefault();
            var formData = $(this).serialize();

            $.ajax({
                type: 'POST',
                url: "<?php echo base_url(); ?>Admin/Counter/get_mapping",
                cache: false,
                data: formData,
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(result) {
                    $(".view_html_div").html(result);
                    $(".select_common").select2();

                    // Initialize DataTable and store reference
                    dataTable = $(".myTable_2").DataTable({
                        "paging": true,
                        "searching": true,
                        "ordering": true
                    });

                    loadera_hide();
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        });

        $(document).on('submit', '#counterMappingForm', function(e) {
            e.preventDefault();

            // Create FormData object to capture all form data
            var formData = new FormData();

            // Add hidden fields
            $('#counterMappingForm input[type="hidden"]').each(function() {
                formData.append(this.name, this.value);
            });

            // Add percentage fields (not in DataTable)
            $('#counterMappingForm input[name^="percentage"]').each(function() {
                if (this.value !== '') {
                    formData.append(this.name, this.value);
                }
            });

            // Add amount fields from all DataTable rows (including hidden pages)
            if (dataTable) {
                dataTable.rows().every(function(rowIdx, tableLoop, rowLoop) {
                    var row = this.node();
                    var input = $(row).find('input[name^="amount"]');
                    if (input.length > 0 && input.val() !== '') {
                        formData.append(input.attr('name'), input.val());
                    }
                });
            } else {
                // Fallback if DataTable is not initialized
                $('#counterMappingForm input[name^="amount"]').each(function() {
                    if (this.value !== '') {
                        formData.append(this.name, this.value);
                    }
                });
            }

            $.ajax({
                url: '<?php echo base_url(); ?>Admin/Counter/save_mapping',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(response) {
                    loadera_hide();

                    try {
                        let result = JSON.parse(response);

                        if (result.status === 'success') {
                            toastr.success(result.message);
                            setTimeout(function() {
                                window.location.href = '<?php echo base_url("Admin/Counter/mapping_master"); ?>';
                            }, 1500);
                        } else {
                            toastr.error(result.message);
                        }
                    } catch (e) {
                        toastr.error('An error occurred while processing the response');
                    }
                },
                error: function(xhr, status, error) {
                    loadera_hide();
                    console.error(xhr.responseText);
                }
            });
        });

        // Alternative function to get all form data as object (if needed)
        function getAllFormDataAsObject() {
            var allData = {};

            // Get basic form fields (hidden inputs)
            $('#counterMappingForm input[type="hidden"]').each(function() {
                allData[this.name] = this.value;
            });

            // Get percentage data
            $('#counterMappingForm input[name^="percentage"]').each(function() {
                if (this.name && this.value !== '') {
                    allData[this.name] = this.value;
                }
            });

            // Get all amount data from DataTable (including hidden pages)
            var amountData = {};
            if (dataTable) {
                dataTable.rows().every(function(rowIdx, tableLoop, rowLoop) {
                    var row = this.node();
                    var input = $(row).find('input[name^="amount"]');
                    if (input.length > 0) {
                        var name = input.attr('name');
                        var value = input.val();
                        if (name && value !== '') {
                            // Parse the name to get department and treatment IDs
                            var matches = name.match(/amount\[(\d+)\]\[(\d+)\]/);
                            if (matches) {
                                var deptId = matches[1];
                                var treatmentId = matches[2];

                                if (!amountData[deptId]) {
                                    amountData[deptId] = {};
                                }
                                amountData[deptId][treatmentId] = value;
                            }
                        }
                    }
                });

                // Convert amountData to the expected format
                if (Object.keys(amountData).length > 0) {
                    for (var deptId in amountData) {
                        for (var treatmentId in amountData[deptId]) {
                            allData['amount[' + deptId + '][' + treatmentId + ']'] = amountData[deptId][treatmentId];
                        }
                    }
                }
            }

            return allData;
        }
    });
</script>
<?php
$this->load->view($role . '/temp_footer');
?>