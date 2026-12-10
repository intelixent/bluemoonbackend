<?php
defined('BASEPATH') or exit('No direct script access allowed');

class settings extends CI_Controller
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

	public function Site()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'Site Master';
		$page_data['page_title'] = 'Site Master';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['site_masters'] = $this->Common_modal->settings_site_master();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Settings/Site/Master', $page_data);
	}

	public function Zone()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'Zone Master';
		$page_data['page_title'] = 'Zone Master';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['zone_masters'] = $this->Common_modal->settings_zone_master();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Settings/Zone/Master', $page_data);
	}

	public function Designation()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'Designation Master';
		$page_data['page_title'] = 'Designation Master';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['designation_masters'] = $this->Common_modal->settings_designation_master();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Settings/Designation/Master', $page_data);
	}

	public function Department()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'Department Master';
		$page_data['page_title'] = 'Department Master';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['department_masters'] = $this->Common_modal->settings_department_master();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Settings/Department/Master', $page_data);
	}

	public function City()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'City Master';
		$page_data['page_title'] = 'City Master';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['city_masters'] = $this->Common_modal->settings_city_master();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Settings/City/Master', $page_data);
	}


	public function District()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'District Master';
		$page_data['page_title'] = 'District Master';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['district_masters'] = $this->Common_modal->settings_district_master();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Settings/District/Master', $page_data);
	}

	public function State()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'State Master';
		$page_data['page_title'] = 'State Master';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['state_masters'] = $this->Common_modal->settings_state_master();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Settings/State/Master', $page_data);
	}

	public function Treatment()
	{
		if ($this->session->userdata('role') != 'admin')
		redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'Treatment Master';
        $page_data['page_title'] = 'Treatment Master';
		$page_data['active_menu'] = 'Customer';
	
		$page_data['role'] =ucfirst($this->session->userdata('role'));
		$page_data['treatments'] =$this->Common_modal->settings_treatments();
		$page_data['categories'] = $this->Common_modal->settings_treatments_categories();
	
		$this->load->view(ucfirst($this->session->userdata('role')).'/Settings/Treatment/Master',$page_data);
	}

	public function Treatment_category()
	{
		if ($this->session->userdata('role') != 'admin')
		redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'Treatment Category Master';
        $page_data['page_title'] = 'Treatment Category Master';
		$page_data['active_menu'] = 'Customer';
	
		$page_data['role'] =ucfirst($this->session->userdata('role'));
		$page_data['categories'] = $this->Common_modal->settings_treatments_categories_1();
	
		$this->load->view(ucfirst($this->session->userdata('role')).'/Settings/Treatment_category/Master',$page_data);
	}

	public function treatment_upload()
	{
		//print_r($_SESSION);
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');


		$page_data['page_name']  = 'Treatments Upload';
		$page_data['page_title'] = 'Treatments Upload';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Settings/Treatment/upload', $page_data);
	}

	public function Salary()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');

		$page_data['page_name']       = 'Salary Setting';
		$page_data['page_title']      = 'Salary Setting';
		$page_data['active_menu']     = 'Settings';
		$page_data['role']            = ucfirst($this->session->userdata('role'));
		$page_data['salary_settings'] = $this->Common_modal->get_salary_settings();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Settings/Salary/Master', $page_data);
	}

	public function update_salary_settings()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');

		$data = array(
			'basic_percent'        => $this->input->post('basic_percent', true),
			'employee_pf_percent'  => $this->input->post('employee_pf_percent', true),
			'employee_esi_percent' => $this->input->post('employee_esi_percent', true),
			'employer_pf_percent'  => $this->input->post('employer_pf_percent', true),
			'employer_esi_percent' => $this->input->post('employer_esi_percent', true),
			'updated_at'           => date('Y-m-d H:i:s'),
		);

		$existing = $this->db->order_by('id', 'ASC')->limit(1)->get('salary_settings')->row_array();
		if (!empty($existing)) {
			$this->db->where('id', $existing['id']);
			$this->db->update('salary_settings', $data);
		} else {
			$this->db->insert('salary_settings', $data);
		}

		$this->session->set_flashdata('salary_settings_success', 'Salary settings updated successfully.');
		redirect(base_url('Admin/Settings/Salary'));
	}
}
