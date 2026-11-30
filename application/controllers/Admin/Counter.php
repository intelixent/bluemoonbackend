<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Counter extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->model('Admin_modal');
		$this->load->model('Common_modal');
		$this->load->model('Counter_model');
		$this->load->library('Crud_operations');
		$this->load->model('pagination_model');
		/*cache control*/
		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
		$this->output->set_header('Pragma: no-cache');
	}


	public function index()
	{
		//print_r($_SESSION);
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');


		$page_data['page_name']  = 'Counter Invoice Master';
		$page_data['page_title'] = 'Counter Invoice Master';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['counters'] = $this->Counter_model->get_grouped_counter_sales();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Counter/invoice', $page_data);
	}

	public function upload()
	{
		//print_r($_SESSION);
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');


		$page_data['page_name']  = 'Counter Invoice Upload';
		$page_data['page_title'] = 'Counter Invoice Upload';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['list_active_sites'] = $this->Common_modal->site_master();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Counter/upload', $page_data);
	}

	public function get_counter_details($site_id = null, $month = null, $year = null)
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');

		$site_details = $this->db->get_where('site_master', ['site_id' => $site_id])->row();

		$page_data['page_name']  = 'Counter Invoice Details';
		$page_data['page_title'] = 'Counter Invoice Details';
		$page_data['active_menu'] = 'Customer';

		$months = array(
			1 => 'January',
			2 => 'February',
			3 => 'March',
			4 => 'April',
			5 => 'May',
			6 => 'June',
			7 => 'July',
			8 => 'August',
			9 => 'September',
			10 => 'October',
			11 => 'November',
			12 => 'December'
		);

		$page_data['month_name'] = isset($months[$month]) ? $months[$month] : 'Unknown';

		$page_data['counter_id'] = $site_id;
		$page_data['counter_name'] = $site_details ? $site_details->site_name : '';
		$page_data['month'] = $month;
		$page_data['year'] = $year;

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['sales'] = $this->Counter_model->get_counter_details($site_id, $month, $year);

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Counter/counter_details', $page_data);
	}

	public function counter_delete()
	{
		$site_id = $this->input->post('id');
		$month = $this->input->post('month');
		$year = $this->input->post('year');

		if ($site_id && $month && $year) {
			$this->db->where('site_id', $site_id);
			$this->db->where('sales_month', $month);
			$this->db->where('sales_year', $year);
			$result = $this->db->delete('counter_sales');

			if ($result) {
				echo json_encode(['status' => 'success', 'message' => 'Counter Sales deleted successfully']);
			} else {
				echo json_encode(['status' => 'error', 'message' => 'Failed to delete counter sales']);
			}
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Invalid input parameters']);
		}
	}

	public function mapping_master()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');


		$page_data['page_name']  = 'Counter Invoice Mapping';
		$page_data['page_title'] = 'Counter Invoice Mapping';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['counters'] = $this->Counter_model->get_counter_mappings();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Counter/master', $page_data);
	}

	public function mapping()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');


		$page_data['page_name']  = 'Add Counter Invoice Mapping';
		$page_data['page_title'] = 'Add Counter Invoice Mapping';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['list_active_sites'] = $this->Common_modal->site_master();
		$page_data['years'] = $this->Common_modal->get_years();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Counter/mapping', $page_data);
	}

	public function get_mapping()
	{
		$data = $_POST;
		$page_data['counter_id'] = $data['counter_id'];
		$page_data['month'] = $data['month'];
		$page_data['year'] = $data['year'];

		$page_data['treatments'] = $this->Counter_model->get_treatments();
		$page_data['departments'] = $this->Counter_model->get_departments();
		$page_data['categories'] = $this->Counter_model->get_categories();

		$html_content = $this->load->view('Admin/Counter/mapping_list', $page_data, true);
		echo $html_content;
	}

	public function save_mapping()
	{
		$data = $this->input->post();
		$counter_id = $data['counter_id'];
		$month = $data['month'];
		$year = $data['year'];
		$created_by = $this->session->userdata('user_id');
		$created_at = date('Y-m-d H:i:s');

		$existing_mapping = $this->db->get_where('counter_invoice_mapping', [
			'site_id' => $counter_id,
			'month' => $month,
			'year' => $year
		])->num_rows();

		if ($existing_mapping > 0) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Mapping already exists for this counter, month and year'
			]);
			return;
		}

		$batch_data = [];

		if (isset($data['amount'])) {
			foreach ($data['amount'] as $department_id => $treatments) {
				foreach ($treatments as $treatment_id => $amount) {
					$treatment_category = $this->Counter_model->get_treatment_category($treatment_id);

					$amount = ($amount === '' || $amount === null) ? 0 : $amount;

					$batch_data[] = [
						'site_id' => $counter_id,
						'month' => $month,
						'year' => $year,
						'department' => $department_id,
						'treatment_id' => $treatment_id,
						'treatment_category_id' => $treatment_category,
						'value' => $amount,
						'type' => 'fixed',
						'created_by' => $created_by,
						'created_at' => $created_at
					];
				}
			}
		}

		if (isset($data['percentage'])) {
			foreach ($data['percentage'] as $department_id => $categories) {
				foreach ($categories as $category_id => $percentage) {
					$percentage = ($percentage === '' || $percentage === null) ? 0 : $percentage;

					$batch_data[] = [
						'site_id' => $counter_id,
						'month' => $month,
						'year' => $year,
						'department' => $department_id,
						'treatment_id' => NULL,
						'treatment_category_id' => $category_id,
						'value' => $percentage,
						'type' => 'percentage',
						'created_by' => $created_by,
						'created_at' => $created_at
					];
				}
			}
		}

		if (!empty($batch_data)) {
			$result = $this->db->insert_batch('counter_invoice_mapping', $batch_data);

			if ($result) {
				echo json_encode(['status' => 'success', 'message' => 'Mapping saved successfully']);
			} else {
				echo json_encode(['status' => 'error', 'message' => 'Failed to save mapping']);
			}
		} else {
			echo json_encode(['status' => 'error', 'message' => 'No data to save']);
		}
	}

	public function get_mapping_details($site_id = null, $month = null, $year = null)
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');

		$site_details = $this->db->get_where('site_master', ['site_id' => $site_id])->row();

		$page_data['page_name']  = 'Update Counter Invoice Mapping';
		$page_data['page_title'] = 'Update Counter Invoice Mapping';
		$page_data['active_menu'] = 'Customer';

		$months = array(
			1 => 'January',
			2 => 'February',
			3 => 'March',
			4 => 'April',
			5 => 'May',
			6 => 'June',
			7 => 'July',
			8 => 'August',
			9 => 'September',
			10 => 'October',
			11 => 'November',
			12 => 'December'
		);

		$page_data['month_name'] = isset($months[$month]) ? $months[$month] : 'Unknown';

		$page_data['counter_id'] = $site_id;
		$page_data['counter_name'] = $site_details ? $site_details->site_name : '';
		$page_data['month'] = $month;
		$page_data['year'] = $year;
		$page_data['treatments'] = $this->Counter_model->get_treatments();
		$page_data['departments'] = $this->Counter_model->get_departments();
		$page_data['categories'] = $this->Counter_model->get_categories();

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['mapping_details'] = $this->Counter_model->get_counter_mapping_details($site_id, $month, $year);

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Counter/update', $page_data);
	}

	public function update_mapping()
	{
		$data = $this->input->post();
		$counter_id = $data['counter_id'];
		$month = $data['month'];
		$year = $data['year'];

		$batch_data = [];

		if (isset($data['amount'])) {
			foreach ($data['amount'] as $department_id => $treatments) {
				foreach ($treatments as $treatment_id => $amount) {
					$treatment_category = $this->Counter_model->get_treatment_category($treatment_id);

					$amount = ($amount === '' || $amount === null) ? 0 : $amount;

					$batch_data[] = [
						'site_id' => $counter_id,
						'month' => $month,
						'year' => $year,
						'department' => $department_id,
						'treatment_id' => $treatment_id,
						'treatment_category_id' => $treatment_category,
						'value' => $amount,
						'type' => 'fixed',
					];
				}
			}
		}

		if (isset($data['percentage'])) {
			foreach ($data['percentage'] as $department_id => $categories) {
				foreach ($categories as $category_id => $percentage) {

					$percentage = ($percentage === '' || $percentage === null) ? 0 : $percentage;

					$batch_data[] = [
						'site_id' => $counter_id,
						'month' => $month,
						'year' => $year,
						'department' => $department_id,
						'treatment_id' => NULL,
						'treatment_category_id' => $category_id,
						'value' => $percentage,
						'type' => 'percentage',
					];
				}
			}
		}

		if (!empty($batch_data)) {
			$this->db->where('site_id', $counter_id);
			$this->db->where('month', $month);
			$this->db->where('year', $year);
			$this->db->delete('counter_invoice_mapping');

			$result = $this->db->insert_batch('counter_invoice_mapping', $batch_data);

			if ($result) {
				echo json_encode(['status' => 'success', 'message' => 'Mapping updated successfully']);
			} else {
				echo json_encode(['status' => 'error', 'message' => 'Failed to update mapping']);
			}
		} else {
			echo json_encode(['status' => 'error', 'message' => 'No data to update']);
		}
	}

	public function mapping_delete()
	{
		$site_id = $this->input->post('id');
		$month = $this->input->post('month');
		$year = $this->input->post('year');

		if ($site_id && $month && $year) {
			$this->db->where('site_id', $site_id);
			$this->db->where('month', $month);
			$this->db->where('year', $year);
			$result = $this->db->delete('counter_invoice_mapping');

			if ($result) {
				echo json_encode(['status' => 'success', 'message' => 'Mapping deleted successfully']);
			} else {
				echo json_encode(['status' => 'error', 'message' => 'Failed to delete mapping']);
			}
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Invalid input parameters']);
		}
	}

	public function counter_emp()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'Counter Employee Master';
		$page_data['page_title'] = 'Counter Employee Master';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['counters'] = $this->Counter_model->get_counter_employees();
		$page_data['departments'] = $this->Counter_model->get_departments_with_sa();
		$page_data['list_active_sites'] = $this->Common_modal->site_master();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Counter/counter_emp', $page_data);
	}

	public function counter_emp_insert()
	{
		$data = $_POST;
		$insert_values = array(
			"name" => $data['name'],
			"site_id" => $data['site_id'],
			"department_id" => $data['department_id'],
			'created_by' => $this->session->userdata('emp_id'),
			'created_at' => date('Y-m-d H:i:s'),
		);
		$result = $this->crud_operations->insertCommon("counter_employee_master", $insert_values);
		redirect_back();
	}

	public function counter_emp_update_form()
	{
		$data = $_POST;
		$page_data['counter_id'] = $data['counter_id'];
		$page_data['counter_emp_details'] = $this->Counter_model->counter_emp_details($data['counter_id']);
		$page_data['departments'] = $this->Counter_model->get_departments_with_sa();
		$page_data['list_active_sites'] = $this->Common_modal->site_master();

		$html_content = $this->load->view('Admin/Counter/counter_emp_update', $page_data, true);
		echo $html_content;
	}

	public function counter_emp_update()
	{
		$data = $_POST;
		$update_values = array(
			"name" => $data['name'],
			"site_id" => $data['site_id'],
			"department_id" => $data['department_id'],
		);
		$result = $this->crud_operations->updateCommon("counter_employee_master", $update_values, array("id" => $data['counter_id']));
		redirect_back();
	}

	// ── manual_upload (page load) ─────────────────────────────────────────────────

	public function manual_upload()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');

		$page_data['page_name']   = 'Manual Upload';
		$page_data['page_title']  = 'Manual Upload';
		$page_data['active_menu'] = 'Counter';
		$page_data['role']        = ucfirst($this->session->userdata('role'));
		$page_data['years']       = $this->Common_modal->get_years(); // your existing helper

		$this->load->view(
			ucfirst($this->session->userdata('role')) . '/Counter/manual_upload',
			$page_data
		);
	}

	// ── get_manual_upload_details (AJAX — returns the accordion HTML) ─────────────

	public function get_manual_upload_details()
	{
		$month = $this->input->post('month');
		$year  = $this->input->post('year');

		if (!$month || !$year) {
			echo '<div class="alert alert-warning">Please select a month and year.</div>';
			return;
		}

		$active_sites = $this->Common_modal->site_master();
		$existing_sales = $this->Counter_model->get_manual_sales_by_month($month, $year);

		// Per-employee counts: [ site_id => [ treatment_id => [ employee_id => count ] ] ]
		$existing_treatment_counts = $this->Counter_model->get_manual_treatment_counts_by_employee($month, $year);

		$site_treatments           = [];
		$site_sa_employees         = [];
		// Saved unit amounts from counter_manual_sales_treatments
		// [ site_id => [ treatment_id => unit_amount ] ]
		$existing_saved_unit_amounts = [];

		foreach ($active_sites as $site) {
			$sid = $site['site_id'];
			$site_treatments[$sid]   = $this->Counter_model->get_site_treatments($sid);
			$site_sa_employees[$sid] = $this->Counter_model->get_site_sa_employees($sid);

			// Load the saved unit amount per treatment for this site/period
			$saved_amounts = $this->Counter_model->get_saved_treatment_unit_amounts($sid, $month, $year);
			foreach ($saved_amounts as $tid => $unit_amt) {
				$existing_saved_unit_amounts[$sid][$tid] = $unit_amt;
			}
		}

		$page_data = [
			'month'                      => $month,
			'year'                       => $year,
			'active_sites'               => $active_sites,
			'existing_sales'             => $existing_sales,
			'existing_treatment_counts'  => $existing_treatment_counts,
			'site_treatments'            => $site_treatments,
			'site_sa_employees'          => $site_sa_employees,
			'existing_saved_unit_amounts' => $existing_saved_unit_amounts,
		];

		$this->load->view(
			ucfirst($this->session->userdata('role')) . '/Counter/manual_upload_details',
			$page_data
		);
	}

	// ── save_manual_upload (AJAX POST — saves everything) ────────────────────────

	public function save_manual_upload()
	{
		// ── Read JSON body instead of standard POST ──────────────────────────
		$raw  = file_get_contents('php://input');
		$body = json_decode($raw, true);

		if (json_last_error() !== JSON_ERROR_NONE || !is_array($body)) {
			echo json_encode(['status' => 'error', 'message' => 'Invalid or malformed JSON payload.']);
			return;
		}

		$month   = isset($body['month']) ? $body['month'] : null;
		$year    = isset($body['year'])  ? $body['year']  : null;
		$sales   = isset($body['sales']) ? $body['sales'] : [];               // [ site_id => [vas, additives, bodyshop, royalty, treatment_count] ]
		$tc      = isset($body['treatment_counts']) ? $body['treatment_counts'] : [];        // [ site_id => [ treatment_id => [ employee_id => count ] ] ]
		$tua     = isset($body['treatment_unit_amounts']) ? $body['treatment_unit_amounts'] : []; // [ site_id => [ treatment_id => unit_price ] ]
		$user_id = $this->session->userdata('emp_id');

		if (!$month || !$year) {
			echo json_encode(['status' => 'error', 'message' => 'Missing month or year.']);
			return;
		}

		// ── 1. Build and save main sales batch ───────────────────────────────────
		$sales_batch = [];
		if (!empty($sales)) {
			foreach ($sales as $site_id => $vals) {
				$sales_batch[] = [
					'site_id'         => $site_id,
					'month'           => $month,
					'year'            => $year,
					'vas'             => isset($vals['vas'])             ? $vals['vas']             : 0,
					'additives'       => isset($vals['additives'])       ? $vals['additives']       : 0,
					'bodyshop'        => isset($vals['bodyshop'])        ? $vals['bodyshop']        : 0,
					'water_wash'      => isset($vals['water_wash'])      ? $vals['water_wash']      : 0,
					'royalty'         => isset($vals['royalty'])         ? floatval($vals['royalty']) : 0,
					'treatment_count' => isset($vals['treatment_count']) ? $vals['treatment_count'] : 0,
					'created_by'      => $user_id,
					'created_at'      => date('Y-m-d H:i:s'),
				];
			}
		}

		// Returns [ site_id => counter_manual_sales.id ]
		$site_id_map = $this->Counter_model->save_manual_sales($month, $year, $sales_batch);

		// ── 2. Save per-treatment per-employee counts (with unit amount) ──────────
		if (!empty($tc)) {
			foreach ($tc as $site_id => $treatment_map) {
				$counter_sales_id = isset($site_id_map[$site_id]) ? $site_id_map[$site_id] : 0;

				// Unit amounts submitted in the JSON payload (one per treatment per site)
				$site_unit_amounts = isset($tua[$site_id]) ? $tua[$site_id] : [];

				$rows = [];
				foreach ($treatment_map as $treatment_id => $emp_map) {
					$unit_amount = isset($site_unit_amounts[$treatment_id])
						? (float)$site_unit_amounts[$treatment_id]
						: 0;

					foreach ($emp_map as $employee_id => $count) {
						$count = (int)$count;
						if ($count < 0) $count = 0;
						$rows[] = [
							'counter_sales_id' => $counter_sales_id,
							'site_id'          => $site_id,
							'month'            => $month,
							'year'             => $year,
							'treatment_id'     => $treatment_id,
							'employee_id'      => $employee_id,
							'count'            => $count,
							'amount'           => $unit_amount,
							'created_by'       => $user_id,
							'created_at'       => date('Y-m-d H:i:s'),
						];
					}
				}

				$this->Counter_model->save_site_treatment_employee_counts(
					$site_id,
					$month,
					$year,
					$rows
				);
			}
		}

		echo json_encode(['status' => 'success', 'message' => 'Data saved successfully.']);
	}

	// ─── Counter Treatment Mapping ───────────────────────────────────────────────

	public function treatment_mapping_master()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');

		$page_data['page_name']   = 'Counter Treatment Mapping';
		$page_data['page_title']  = 'Counter Treatment Mapping';
		$page_data['active_menu'] = 'Customer';
		$page_data['role']        = ucfirst($this->session->userdata('role'));
		$page_data['mappings']    = $this->Counter_model->get_all_counter_treatment_mappings();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Counter/treatment_mapping/master', $page_data);
	}

	public function add_treatment_mapping()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');

		$page_data['page_name']   = 'Add Counter Treatment Mapping';
		$page_data['page_title']  = 'Add Counter Treatment Mapping';
		$page_data['active_menu'] = 'Customer';
		$page_data['role']        = ucfirst($this->session->userdata('role'));
		$page_data['list_active_sites'] = $this->Common_modal->site_master();
		$page_data['mapped_site_ids']   = $this->Counter_model->get_mapped_site_ids();
		$page_data['treatments']        = $this->Counter_model->get_treatments();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Counter/treatment_mapping/add', $page_data);
	}

	public function edit_treatment_mapping($master_id = '')
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');

		$master = $this->Counter_model->get_counter_treatment_master_by_id($master_id);
		if (!$master) {
			$this->session->set_flashdata('not', 'Mapping not found.');
			redirect(base_url('Admin/Counter/treatment_mapping_master'), 'refresh');
		}

		// Get site name
		$site = $this->db->get_where('site_master', ['site_id' => $master['site_id']])->row_array();

		// Build existing amounts keyed by treatment_id
		$details = $this->Counter_model->get_counter_treatment_details($master_id);
		$existing_amounts = [];
		foreach ($details as $d) {
			$existing_amounts[$d['treatment_id']] = $d['amount'];
		}

		$page_data['page_name']        = 'Edit Counter Treatment Mapping';
		$page_data['page_title']       = 'Edit Counter Treatment Mapping';
		$page_data['active_menu']      = 'Customer';
		$page_data['role']             = ucfirst($this->session->userdata('role'));
		$page_data['master']           = $master;
		$page_data['site_name']        = $site ? $site['site_name'] : '';
		$page_data['treatments']       = $this->Counter_model->get_treatments();
		$page_data['existing_amounts'] = $existing_amounts;

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Counter/treatment_mapping/edit', $page_data);
	}

	public function save_treatment_mapping()
	{
		if ($this->session->userdata('role') != 'admin') {
			echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
			return;
		}

		$site_id = $this->input->post('site_id');
		$amounts = $this->input->post('amount') ?: [];
		$user_id = $this->session->userdata('user_id');

		if (!$site_id) {
			echo json_encode(['status' => 'error', 'message' => 'Please select a counter.']);
			return;
		}

		if ($this->Counter_model->counter_treatment_mapping_exists($site_id)) {
			echo json_encode(['status' => 'error', 'message' => 'A mapping already exists for this counter. Please edit the existing one.']);
			return;
		}

		$this->Counter_model->save_counter_treatment_mapping($site_id, $amounts, $user_id);
		echo json_encode(['status' => 'success', 'message' => 'Mapping saved successfully']);
	}

	public function update_treatment_mapping()
	{
		if ($this->session->userdata('role') != 'admin') {
			echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
			return;
		}

		$master_id = $this->input->post('master_id');
		$amounts   = $this->input->post('amount') ?: [];
		$user_id   = $this->session->userdata('user_id');

		if (!$master_id) {
			echo json_encode(['status' => 'error', 'message' => 'Invalid mapping.']);
			return;
		}

		$this->Counter_model->update_counter_treatment_mapping($master_id, $amounts, $user_id);
		echo json_encode(['status' => 'success', 'message' => 'Mapping updated successfully']);
	}

	public function delete_treatment_mapping()
	{
		if ($this->session->userdata('role') != 'admin') {
			echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
			return;
		}

		$master_id = $this->input->post('master_id');

		if (!$master_id) {
			echo json_encode(['status' => 'error', 'message' => 'Invalid mapping.']);
			return;
		}

		$this->Counter_model->delete_counter_treatment_mapping($master_id);
		echo json_encode(['status' => 'success', 'message' => 'Mapping deleted successfully']);
	}
}
