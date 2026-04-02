<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Expense extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->model('Admin_modal');
		$this->load->model('Common_modal');
		$this->load->library('Crud_operations');
		$this->load->model('pagination_model');
		/*cache control*/
		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
		$this->output->set_header('Pragma: no-cache');
	}

	public function Report()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'Expense Report';
		$page_data['page_title'] = 'Expense Report';
		$page_data['active_menu'] = 'expense';

		$page_data['role'] = ucfirst($this->session->userdata('role'));

		$page_data['expense_categorys'] = $this->Common_modal->expense_category();
		$page_data['list_site_incharges'] = $this->Admin_modal->list_site_incharges();
		$page_data['sites'] = $this->Admin_modal->site_master();

		if (isset($_GET['site_incharge'])) {
			$filter['f_emp_id'] = $_GET['site_incharge'];
			$page_data['f_emp_id'] = $_GET['site_incharge'];
		} else {
			$filter['f_emp_id'] = '';
			$page_data['f_emp_id'] = '';
		}

		// Add site filter
		if (isset($_GET['site_id'])) {
			$filter['site_id'] = $_GET['site_id'];
			$page_data['f_site_id'] = $_GET['site_id'];
		} else {
			$filter['site_id'] = '';
			$page_data['f_site_id'] = '';
		}

		if (isset($_GET['from_date'])) {
			$filter['from_date'] = $_GET['from_date'];
			$page_data['from_date'] = $_GET['from_date'];
		} else {
			$filter['from_date'] = date('Y-m-d');
			$page_data['from_date'] = date('Y-m-d');
		}

		if (isset($_GET['to_date'])) {
			$filter['to_date'] = $_GET['to_date'];
			$page_data['to_date'] = $_GET['to_date'];
		} else {
			$filter['to_date'] = date('Y-m-d');
			$page_data['to_date'] = date('Y-m-d');
		}

		if (isset($_GET['category'])) {
			$filter['category'] = $_GET['category'];
		}

		if (isset($_GET['paid_status'])) {
			$filter['paid_status'] = $_GET['paid_status'];
		}

		$page_data['list_expenses'] = $this->Admin_modal->list_expenses($filter);

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Expense/Master', $page_data);
	}

	public function Category()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'Expense Category Master';
		$page_data['page_title'] = 'Expense Category Master';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['expense_categorys'] = $this->Common_modal->expense_category();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Expense/Category', $page_data);
	}


	public function expense_delete()
	{
		$data = $_POST;

		$this->db->where('exp_id', $data['exp_id']);
		$table_name = "expense_master";

		$this->db->delete($table_name);

		$this->session->set_flashdata('not', 'Deleted Succesfully');
		echo json_encode(array("status" => "true"));
	}

	public function expense_paid_status()
	{
		$exp_ids = explode(',', $_POST['exp_id']);
		$payment_date = $this->input->post('paymentDate');
		foreach ($exp_ids as $exp_id) {
			$data = array(
				'paid_status' => '1',
				'paid_date' => $payment_date
			);
			$this->db->where('exp_id', $exp_id);
			$this->db->update('expense_master', $data);
		}

		$this->session->set_flashdata('not', 'Updated Successfully');
		echo json_encode(array("status" => "true"));
	}

	public function update_amount()
	{
		$exp_id = $this->input->post('exp_id');
		$amount = $this->input->post('amount');
		$expense_date = $this->input->post('expense_date');

		$update_data = [
			'amount' => $amount,
			'date' => $expense_date
		];

		$this->db->where('exp_id', $exp_id);
		$this->db->update('expense_master', $update_data);

		$this->session->set_flashdata('not', 'Expense Updated Successfully');
		echo json_encode(["status" => "true"]);
	}
}
