    <?php
    $this->load->view($role . '/temp_top');
    ?>
    <div class="modal  fade" id="view_modal">
    </div>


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
                                <b>Employee Master</b>
                                <div class="float-right mb-4">
                                    <a class="btn btn-eci_1 me-2" href="<?php echo base_url('excel_class/export_employees'); ?>">
                                        <i class="fas fa-download"></i> Download Employees
                                    </a>
                                    <a class="btn btn-eci_1" href="<?php echo base_url('Admin/Employee/add/7/8'); ?>">
                                        <i class="fas fa-plus-circle"></i> Employee
                                    </a>
                                </div>
                            </h4>

                            <div class="table-responsive m-t-40">
                                <table class="table table-bordered  myTable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>

                                            <th>Role</th>
                                            <th>Allocated Counter</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 1;

                                        foreach ($list_employee as $list_employee_1):


                                            $this->db->select('des_name');
                                            $this->db->from('designation');
                                            $this->db->where(array("des_id" => $list_employee_1['designation']));
                                            $designation = $this->db->get()->row_array();



                                            $this->db->select('site_name , site_location');
                                            $this->db->from('site_master');
                                            $this->db->where_in("site_id", explode(',', $list_employee_1['site_id']));
                                            $sites  = $this->db->get()->result_array();

                                            if (count($sites) > 0) {
                                                $site_name_arr = array();
                                                foreach ($sites as $site) {
                                                    $site_name_arr[] = $site['site_name'];
                                                }
                                                $site_name = implode(' <br/> ', $site_name_arr);
                                            } else {
                                                $site_name = "NA";
                                            }



                                            if ($list_employee_1['status'] == 0) {
                                                $emp_status_name = "Active";
                                            } else {
                                                $emp_status_name = "De-active";
                                            }
                                        ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $list_employee_1['name']; ?><br /> <b><?php echo $designation['des_name']; ?><b><br /> <b>CODE: <?php echo $list_employee_1['user_name']; ?><b></td>

                                                <td><?php echo strtoupper($list_employee_1['role']); ?></td>
                                                <td><?php echo $site_name; ?></td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" class="btn <?php echo ($list_employee_1['status'] == 0 ? " btn-success" : " btn-danger"); ?> dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <?php echo $emp_status_name ?> <i class="mdi mdi-chevron-down"></i> </button>
                                                        <div class="dropdown-menu">
                                                            <a class="dropdown-item" href="<?php echo base_url('Admin/employee/update/?emp_id=' . $list_employee_1['emp_id']); ?>">Update</a>


                                                            <div class="dropdown-divider"></div>

                                                            <?php
                                                            if ($list_employee_1['status'] == 0) {
                                                            ?>
                                                                <a class="dropdown-item emp_status" data-emp_id="<?php echo $list_employee_1['emp_id']; ?>" data-status="1" href="javascript:void(0)">De-active</a>
                                                            <?php
                                                            } else {
                                                            ?>
                                                                <a class="dropdown-item emp_status" data-emp_id="<?php echo $list_employee_1['emp_id']; ?>" data-status="0" href="javascript:void(0)">Active</a>
                                                            <?php
                                                            } ?>
                                                            <a class="dropdown-item emp_status" data-emp_id="<?php echo $list_employee_1['emp_id']; ?>" data-status="2" href="javascript:void(0)">Delete</a>

                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item bg_bb text-white" href="javascript:void(0)">Username: <?php echo $list_employee_1['user_name']; ?></a>
                                                            <a class="dropdown-item bg-info text-white" href="javascript:void(0)">Password: <?php echo $list_employee_1['org_pwd']; ?></a>
                                                        </div>
                                                    </div>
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


        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->




    <?php
    $this->load->view($role . '/temp_bottom');
    ?>
    <script type="text/javascript">
        $(document).ready(function(e) {

            $(".select_common").select2();

            <?php
            if ($this->session->flashdata('not')) {
            ?>
                toastr.info('<?php echo $this->session->flashdata('not'); ?>');
            <?php } ?>

        });

        $(document).on('click', '.emp_status', function(e) {
            var emp_id = $(this).data('emp_id');
            var status = $(this).data('status');
            $.ajax({
                type: 'POST',
                url: "<?php echo base_url(); ?>Admin/Employee/status_up",
                cache: false,
                data: {
                    "emp_id": emp_id,
                    "status": status
                },
                //dataType:"json",
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(data) {
                    loadera_hide();

                    location.reload(-1);

                },
                error: function(err, sts, xh) {
                    console.log(err.responseText);
                }
            });
        });


        $(document).on('click', '.up_zone', function(e) {
            var emp_id = $(this).data('emp_id');

            $.ajax({
                type: 'POST',
                url: "<?php echo base_url(); ?>Admin/Employee/zone_up",
                cache: false,
                data: {
                    "emp_id": emp_id
                },
                //dataType:"json",
                beforeSend: function() {
                    loadera_show('Loading...');
                },
                success: function(result) {
                    $("#view_modal").html(result);
                    $(".select_common_1").select2();
                    $("#view_modal").modal('show');
                    loadera_hide();

                },
                error: function(err, sts, xh) {
                    console.log(err.responseText);
                }
            });
        });
    </script>
    <?php
    $this->load->view($role . '/temp_footer');
    ?>