<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Common_controller extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->model('Admin_modal');
		$this->load->model('Common_modal');
		$this->load->model('Sms_model');
		$this->load->library('Crud_operations');
		// $this->load->model('pagination_model');
		/*cache control*/
		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
		$this->output->set_header('Pragma: no-cache');
	}





	public function operations()
	{
		//if ($this->session->userdata('login_type') != 'ADMIN')
		//redirect(base_url(), 'refresh');
		$data = $_POST;
		echo $this->Admin_modal->operations($data['id'], $data['oper_type'], $data['other_key']);

		//$this->load->view('Admin/dashboard',$page_data);
	}

	public function get_employee_by_dep()
	{
		$dep = $this->input->post('dep');
		$site_id = $this->input->post('site_id');

		if (!empty($site_id) || !empty($dep)) {
			$employees = $this->Common_modal->get_employees_by_filter($site_id, $dep);
		} else {
			$employees = $this->Common_modal->get_resellers_by_city($dep);
		}

		$options = '<option value="">Choose Employee</option>';
		foreach ($employees as $employee) {
			$options .= '<option value="' . $employee->emp_id . '">' . $employee->name . '</option>';
		}

		echo $options;
	}
}
