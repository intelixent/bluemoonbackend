<style type="text/css">
	.atn_table th:first-child,
	.atn_table td:first-child {
		position: sticky;
		left: 0;
		background-color: #ad6c80;
		color: #373737;
	}
</style>
<?php
$this->load->view($role . '/temp_top');
?>
<div class="modal  fade" id="view_modal">
</div>

<div class="modal  fade" id="add_modal"></div>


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
						<form method="post" class="get_attendance" name="get_attendance">
							<div class="row">
								<div class="col-lg-2" id="custom_div">
									<label class="control-label mt-3">Month</label>
									<?php
									$months = array(1 => 'Jan.', 2 => 'Feb.', 3 => 'Mar.', 4 => 'Apr.', 5 => 'May', 6 => 'Jun.', 7 => 'Jul.', 8 => 'Aug.', 9 => 'Sep.', 10 => 'Oct.', 11 => 'Nov.', 12 => 'Dec.');
									?>
									<select class="form-control select_common" name="month" id="month">
										<?php foreach ($months as $key => $month) : ?>
											<option value="<?php echo $key; ?>"><?php echo $month; ?></option>
										<?php endforeach; ?>
									</select>
									<br />
									<input type="checkbox" name="pf_esi" id="pf_esi" value="1" />
									<label for="pf_esi">Show ESI / PF Employee Only </label>
								</div>
								<div class="col-lg-2">
									<label class="control-label mt-3">Year</label>
									<select class="form-select select_common" id="year" name="year">
                                        <option value="">Select Year</option>
                                        <?php foreach ($years as $year): ?>
                                            <option value="<?= $year['year'] ?>"><?= $year['year'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
								</div>
								<div class="col-lg-3">
									<label class="control-label mt-3">Choose Department</label>
									<select class="form-control select_common" name="dep" id="dep">
										<option value="">Choose Department</option>
										<?php
										foreach ($list_departments as $list_department) :
										?>
											<option value="<?php echo $list_department['sno']; ?>"><?php echo $list_department['dep_name']; ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								<div class="col-lg-3">
									<label class="control-label mt-3">Choose Employee</label>
									<select class="form-control select_common" name="emp" id="emp">
										<option value="">Choose Employee</option>
										<?php
										foreach ($list_employees as $list_employee) :
										?>
											<option value="<?php echo $list_employee['emp_id']; ?>"><?php echo $list_employee['name']; ?></option>
										<?php endforeach; ?>
									</select>
								</div>
							</div>
							<div class="row">
								<div class="col-lg-12 ">
									<div class="mt-5">
										<button type="submit" class="btn btn-info" style="float:right">GO</button>
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-lg-12">
				<div class="show_html"></div>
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
		$('.date_timepicker').bootstrapMaterialDatePicker({
			format: 'DD-MM-YYYY HH:mm',
			weekStart: 0,
			time: true
		});
		<?php
		if ($this->session->flashdata('not')) {
		?>
			toastr.info('<?php echo $this->session->flashdata('not'); ?>');
		<?php } ?>

	});


	$(document).on("submit", ".get_attendance", function(e) {
		e.preventDefault();
		var data = $(this).serialize();
		$.ajax({
			type: 'POST',
			url: "<?php echo base_url(); ?>Attendance_controller/salary",
			cache: false,
			data: data,
			//dataType:"json",
			beforeSend: function() {
				loadera_show('Loading...');
			},
			success: function(data) {
				loadera_hide();
				$(".show_html").html(data);

				//$('.scrop').table_scroll({fixedColumnsLeft: 1});

				// $(".main-table").clone(true).appendTo('#table-scroll').addClass('clone'); 



				//$("table").fixMe();  
			},
			error: function(err, sts, xh) {
				console.log(err.responseText);
			}
		});
	});



	$(document).on('click', '.view_salary_slip', function(e) {

		var emp_id = $(this).data('emp_id');
		var month = $(this).data('month');
		var year = $(this).data('year');

		var gross = $(this).data('gross');
		var workingdays = $(this).data('workingdays');
		var lop = $(this).data('lop');
		$.ajax({
			type: 'POST',
			url: "<?php echo base_url(); ?>Attendance_controller/salary_slip",
			cache: false,
			data: {
				"emp_id": emp_id,
				"month": month,
				"year": year,
				"gross": gross,
				"workingdays": workingdays,
				"lop": lop
			},
			//dataType:"json",
			beforeSend: function() {
				loadera_show('Loading...');
			},
			success: function(result) {
				$("#view_modal").html(result);
				$("#view_modal").modal('show');
				loadera_hide();
			},
			error: function(err, sts, xh) {
				console.log(err.responseText);
			}
		});

	});

	$(document).on('submit', '.add_attn_forms', function(e) {
		e.preventDefault();
		var data = $(this).serialize();

		$.ajax({
			type: 'POST',
			url: "<?php echo base_url(); ?>Attendance_controller/add_attendance",
			cache: false,
			data: data,
			//dataType:"json",
			beforeSend: function() {
				loadera_show('Loading...');
			},
			success: function(result) {

				//$(".select_common_1").select2();
				$("#view_modal").modal('hide');
				loadera_hide();
				toastr.info('Added Succesfully');

			},
			error: function(err, sts, xh) {
				console.log(err.responseText);
			}
		});
	});


	$(document).on('submit', '.permission_form', function(e) {
		e.preventDefault();
		var data = $(this).serialize();

		$.ajax({
			type: 'POST',
			url: "<?php echo base_url(); ?>Admin/Employee/add_permission",
			cache: false,
			data: data,
			//dataType:"json",
			beforeSend: function() {
				loadera_show('Loading...');
			},
			success: function(result) {
				$("#view_modal").html(result);
				//$(".select_common_1").select2();
				$("#view_modal").modal('show');
				loadera_hide();

			},
			error: function(err, sts, xh) {
				console.log(err.responseText);
			}
		});
	});

	$(document).on('click', '.view_lop', function(e) {

		var emp_id = $(this).data('emp_id');
		var month = $(this).data('month');
		var year = $(this).data('year');

		var gross = $(this).data('gross');
		var workingdays = $(this).data('workingdays');
		$.ajax({
			type: 'POST',
			url: "<?php echo base_url(); ?>Attendance_controller/lop_details",
			cache: false,
			data: {
				"emp_id": emp_id,
				"month": month,
				"year": year,
				"gross": gross,
				"workingdays": workingdays
			},
			//dataType:"json",
			beforeSend: function() {
				loadera_show('Loading...');
			},
			success: function(result) {
				$("#view_modal").html(result);
				$("#view_modal").modal('show');
				loadera_hide();
			},
			error: function(err, sts, xh) {
				console.log(err.responseText);
			}
		});

	});
	$(document).on('submit', '.update_esi_form', function(e) {
		e.preventDefault();
		var data = $(this).serialize();

		$.ajax({
			type: 'POST',
			url: "<?php echo base_url(); ?>Admin/Employee/update_esi",
			cache: false,
			data: data,
			dataType: "json",
			beforeSend: function() {
				loadera_show('Loading...');
			},
			success: function(result) {
				$("#view_modal").modal('hide');
				$(".get_attendance").trigger('submit');
				//loadera_hide();


			},
			error: function(err, sts, xh) {
				console.log(err.responseText);
			}
		});
	});
	$(document).on('change', '#dep', function(e) {
		var depSelected = $(this).val();
		if (depSelected !== "") {
			$.ajax({
				type: 'POST',
				url: "<?php echo base_url(); ?>Common_controller/get_employee_by_dep",
				cache: false,
				data: {
					"dep": depSelected
				},
				beforeSend: function() {
					loadera_show('Loading...');
				},
				success: function(res) {
					$("#emp").html(res);
					$("#emp").prop("disabled", false);
					loadera_hide();
				},
				error: function(err) {
					console.log(err.responseText);
				}
			});
		} else {
			$("#emp").prop("disabled", true);
			$("#emp").html("<option value=''>Choose Employee</option>");
		}
	});

	$("#emp").prop("disabled", true);
</script>
<?php
$this->load->view($role . '/temp_footer');
?>