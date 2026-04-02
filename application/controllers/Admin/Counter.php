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
}
