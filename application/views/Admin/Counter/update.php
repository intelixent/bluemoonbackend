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

<div class="page-content">
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0"><?php echo $page_title; ?></h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Bluemoon</a></li>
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
                        <h4 class="card-title mb-4">
                            <b>Update Counter Invoice Mapping</b>
                        </h4>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="d-flex align-items-center">
                                <h5 class="mb-0 mr-3">Site: <span class="text-primary"><?php echo $counter_name; ?></span></h5>
                                <h5 class="mb-0 mr-3">Month: <span class="text-primary"><?php echo $month_name; ?></span></h5>
                                <h5 class="mb-0">Year: <span class="text-primary"><?php echo $year; ?></span></h5>
                            </div>
                        </div>

                        <form id="counterMappingForm" method="post">
                            <input type="hidden" name="counter_id" value="<?php echo $counter_id; ?>">
                            <input type="hidden" name="month" value="<?php echo $month; ?>">
                            <input type="hidden" name="year" value="<?php echo $year; ?>">

                            <div class="accordion" id="accordionExample">
                                <div class="card">
                                    <div class="card-header" id="headingOne">
                                        <div class="card-header" id="headingOne">
                                            <h5 class="mb-0">
                                                <button class="btn btn-link d-flex justify-content-between align-items-center w-100" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                                    Service Advisor
                                                    <i class="fas fa-chevron-down"></i>
                                                </button>
                                            </h5>
                                        </div>
                                    </div>

                                    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                                        data-parent="#accordionExample">
                                        <div class="card-body">
                                            <table class="table table-bordered myTable_2">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Treatment Name</th>
                                                        <th>Treatment Category</th>
                                                        <th>Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $i = 1;
                                                    $sa_department = $this->db->get_where(
                                                        'counter_invoice_department',
                                                        ['name' => 'SA', 'status' => 0]
                                                    )->row();
                                                    $sa_id = $sa_department ? $sa_department->id : '';

                                                    foreach ($treatments as $treatment):
                                                        $existing_value = '';
                                                        if (!empty($mapping_details)) {
                                                            foreach ($mapping_details as $detail) {
                                                                if (
                                                                    $detail['department'] == $sa_id &&
                                                                    $detail['treatment_id'] == $treatment['sno'] &&
                                                                    $detail['type'] == 'fixed'
                                                                ) {
                                                                    $existing_value = $detail['value'];
                                                                    break;
                                                                }
                                                            }
                                                        }
                                                    ?>
                                                        <tr>
                                                            <td><?php echo $i; ?></td>
                                                            <td><?php echo $treatment['name']; ?></td>
                                                            <td><?php echo $treatment['category']; ?></td>
                                                            <td>
                                                                <input type="number" step="0.01" class="form-control"
                                                                    name="amount[<?php echo $sa_id; ?>][<?php echo $treatment['sno']; ?>]"
                                                                    value="<?php echo $existing_value; ?>">
                                                            </td>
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

                            <div class="mb-4">
                                <h5 class="mt-4 mb-3">Percentage Mapping</h5>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Position</th>
                                            <th>Category</th>
                                            <th>Percentage</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($departments as $department): ?>
                                            <?php if (strcasecmp($department['name'], 'Body Shop') === 0): ?>
                                                <?php foreach ($categories as $category): ?>
                                                    <?php if (strcasecmp($category['name'], 'Body shop') === 0):
                                                        $existing_percentage = '';
                                                        if (!empty($mapping_details)) {
                                                            foreach ($mapping_details as $detail) {
                                                                if (
                                                                    $detail['department'] == $department['id'] &&
                                                                    $detail['treatment_category_id'] == $category['id'] &&
                                                                    $detail['type'] == 'percentage'
                                                                ) {
                                                                    $existing_percentage = $detail['value'];
                                                                    break;
                                                                }
                                                            }
                                                        }
                                                    ?>
                                                        <tr>
                                                            <td><?php echo $department['name']; ?></td>
                                                            <td><?php echo $category['name']; ?></td>
                                                            <td>
                                                                <input type="number" step="0.01" class="form-control"
                                                                    name="percentage[<?php echo $department['id']; ?>][<?php echo $category['id']; ?>]"
                                                                    value="<?php echo $existing_percentage; ?>">
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            <?php elseif (strcasecmp($department['name'], 'Water Wash') === 0): ?>
                                                <?php foreach ($categories as $category): ?>
                                                    <?php if (strcasecmp($category['name'], 'Water Wash') === 0):
                                                        $existing_percentage = '';
                                                        if (!empty($mapping_details)) {
                                                            foreach ($mapping_details as $detail) {
                                                                if (
                                                                    $detail['department'] == $department['id'] &&
                                                                    $detail['treatment_category_id'] == $category['id'] &&
                                                                    $detail['type'] == 'percentage'
                                                                ) {
                                                                    $existing_percentage = $detail['value'];
                                                                    break;
                                                                }
                                                            }
                                                        }
                                                    ?>
                                                        <tr>
                                                            <td><?php echo $department['name']; ?></td>
                                                            <td><?php echo $category['name']; ?></td>
                                                            <td>
                                                                <input type="number" step="0.01" class="form-control"
                                                                    name="percentage[<?php echo $department['id']; ?>][<?php echo $category['id']; ?>]"
                                                                    value="<?php echo $existing_percentage; ?>">
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <?php foreach ($categories as $category): ?>
                                                    <?php if (strcasecmp($category['name'], 'Body shop') !== 0 && strcasecmp($category['name'], 'Water Wash') !== 0):
                                                        $existing_percentage = '';
                                                        if (!empty($mapping_details)) {
                                                            foreach ($mapping_details as $detail) {
                                                                if (
                                                                    $detail['department'] == $department['id'] &&
                                                                    $detail['treatment_category_id'] == $category['id'] &&
                                                                    $detail['type'] == 'percentage'
                                                                ) {
                                                                    $existing_percentage = $detail['value'];
                                                                    break;
                                                                }
                                                            }
                                                        }
                                                    ?>
                                                        <tr>
                                                            <td><?php echo $department['name']; ?></td>
                                                            <td><?php echo $category['name']; ?></td>
                                                            <td>
                                                                <input type="number" step="0.01" class="form-control"
                                                                    name="percentage[<?php echo $department['id']; ?>][<?php echo $category['id']; ?>]"
                                                                    value="<?php echo $existing_percentage; ?>">
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-right">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view($role . '/temp_bottom'); ?>

<script type="text/javascript">
    $(document).ready(function(e) {
        $(".select_common").select2();
        var dataTable = $(".myTable_2").DataTable();
        
        <?php if ($this->session->flashdata('not')) { ?>
            toastr.info('<?php echo $this->session->flashdata('not'); ?>');
        <?php } ?>

        $(document).on('submit', '#counterMappingForm', function(e) {
            e.preventDefault();
            
            // Create FormData object
            var formData = new FormData();
            
            // Add hidden fields
            $('#counterMappingForm input[type="hidden"]').each(function() {
                formData.append(this.name, this.value);
            });
            
            // Add percentage fields
            $('#counterMappingForm input[name^="percentage"]').each(function() {
                if (this.value !== '') {
                    formData.append(this.name, this.value);
                }
            });
            
            // Add amount fields from all DataTable rows
            dataTable.rows().every(function(rowIdx, tableLoop, rowLoop) {
                var row = this.node();
                var input = $(row).find('input[name^="amount"]');
                if (input.length > 0 && input.val() !== '') {
                    formData.append(input.attr('name'), input.val());
                }
            });

            $.ajax({
                url: '<?php echo base_url(); ?>Admin/Counter/update_mapping',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(response) {
                    loadera_hide();
                    toastr.info('Counter Invoice Mapping Updated');
                    setTimeout(function() {
                        window.location.href = '<?php echo base_url("Admin/Counter/mapping_master"); ?>';
                    }, 1500);
                },
                error: function(xhr, status, error) {
                    loadera_hide();
                    console.error(xhr.responseText);
                }
            });
        });
    });
</script>
<?php
$this->load->view($role . '/temp_footer');
?>