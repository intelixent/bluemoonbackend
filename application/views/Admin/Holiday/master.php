<?php
$this->load->view($role . '/temp_top');
?>

<div class="modal  fade" id="updateModal"></div>

<div class="modal  fade" id="add_modal">
    <div class="modal-dialog" role="document" data-backdrop="false">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle"><b>Add Permission</b> </h5>
                <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form name="holiday_form" class="from-horizontal holiday_form" method="post" action="#" enctype="multipart/form-data">

                <div class="row modal-padding">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Holiday Date</label>
                            <input type="date" class="form-control datepicker" name="holiday_date" id="" placeholder="Holiday Date" required>
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Holiday Description</label>
                            <input type="text" class="form-control " name="holiday_desc" id="" placeholder="Holiday Description" required>
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Holiday Short</label>
                            <input type="text" class="form-control " name="holiday_short" id="" placeholder="Holiday Short" required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary no-print status_submit " id="update_statue" type="submit"><i class="fa fa-print"></i> Submit </button>
                    <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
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
                            <b>Holiday Master </b>
                            <div class="float-right mb-4">
                                <a class="btn btn-eci_1 " href="#add_modal" data-toggle="modal"><i class="fas fa-plus-circle"></i> Add</a>
                            </div>
                        </h4>
                        <div class="table-responsive m-t-40">
                            <table class="table table-bordered  myTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Holiday Date</th>
                                        <th>Short</th>
                                        <th>Desc</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($list_holiday as $list_holiday_1) :
                                    ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $list_holiday_1['date']; ?></td>
                                            <td><?php echo $list_holiday_1['short']; ?></td>
                                            <td><?php echo $list_holiday_1['desc']; ?></td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button" class="btn <?php echo ($list_holiday_1['status'] == 0 ? " btn-primary" : " btn-danger"); ?> dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Action <i class="mdi mdi-chevron-down"></i> </button>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item holiday_update" data-sno="<?php echo $list_holiday_1['sno']; ?>" href="javascript:void(0)">Update</a>
                                                        <a class="dropdown-item holiday_delete" data-sno="<?php echo $list_holiday_1['sno']; ?>" data-status="2" href="javascript:void(0)">Delete</a>
                                                    </div>
                                                </div>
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
        $('.datepicker').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });
        <?php
        if ($this->session->flashdata('not')) {
        ?>
            toastr.info('<?php echo $this->session->flashdata('not'); ?>');
        <?php } ?>

    });

    $(document).on('submit', '.holiday_form', function(e) {
        e.preventDefault();
        var data = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: "<?php echo base_url(); ?>Admin/Holiday/add_holiday",
            cache: false,
            data: data,
            //dataType:"json",
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(result) {
                location.reload(-1);
                //	loadera_hide();
            },
            error: function(err, sts, xh) {
                console.log(err.responseText);
            }
        });
    });

    $(document).on('click', '.holiday_update', function() {
        var sno = $(this).data('sno');

        $.ajax({
            url: '<?php echo base_url('Admin/Holiday/get_holiday_data'); ?>',
            type: 'POST',
            data: {
                sno: sno
            },
            beforeSend: function() {
                loadera_show('Loading...');
            },
            success: function(response) {
                if (response) {
                    $("#updateModal").html(response);
                    $(".select_common").select2();
                    $('#updateModal').modal('show');
                    loadera_hide();
                } else {
                    alert('Empty or invalid response from the server.');
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('AJAX Error: ' + textStatus, errorThrown);
                alert('Error fetching orb data. Please check the console for more details.');
            }
        });
    });

    $(document).on('click', '.holiday_delete', function(e) {

        var sno = $(this).data('sno');

        Swal.fire({
            title: "Are you sure ? You Want to Delete",
            type: "warning",
            showCancelButton: !0,
            reverseButtons: !0,
        }).then((willDelete) => {

            if (willDelete.value == true) {
                $.ajax({
                    type: 'POST',
                    url: "<?php echo base_url(); ?>Admin/Holiday/holiday_delete",
                    cache: false,
                    data: {
                        "sno": sno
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
            }
        });
    });
</script>
<?php
$this->load->view($role . '/temp_footer');
?>