<?php
defined('BASEPATH') or exit('No direct script access allowed');

class report extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->model('Admin_modal');
		$this->load->model('Common_modal');
		$this->load->model('Incentive_model');
		$this->load->model('Report_model');
		$this->load->library('Crud_operations');
		$this->load->model('pagination_model');
		/*cache control*/
		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
		$this->output->set_header('Pragma: no-cache');
	}

	public function daily()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'Attendance Report';
		$page_data['page_title'] = 'Attendance Report';
		$page_data['active_menu'] = 'Customer';
		$page_data['mid'] = $this->uri->segment(3);
		$page_data['sid'] = $this->uri->segment(4);
		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['site_master'] = $this->Common_modal->site_master();


		$this->load->view(ucfirst($this->session->userdata('role')) . '/Report/Attendance/daily', $page_data);
	}

	public function daily_marketing()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'Attendance Report';
		$page_data['page_title'] = 'Attendance Report';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		//$page_data['site_master'] =$this->Common_modal->site_master(); 


		$this->load->view(ucfirst($this->session->userdata('role')) . '/Report/Attendance/daily_marketing', $page_data);
	}

	public function counter_stock()

	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'Attendance Report';
		$page_data['page_title'] = 'Attendance Report';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['list_active_sites'] = $this->Common_modal->site_master();


		$this->load->view(ucfirst($this->session->userdata('role')) . '/Report/counter_stock', $page_data);
	}

	public function transfer()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'Transfer Report';
		$page_data['page_title'] = 'Transfer Report';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['list_active_sites'] = $this->Common_modal->site_master();


		$this->load->view(ucfirst($this->session->userdata('role')) . '/Report/transfer', $page_data);
	}




	public function PL()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'P&L Report';
		$page_data['page_title'] = 'P&L Report';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['reports'] = $this->Report_model->get_recent_reports();
		//$page_data['list_active_sites'] =$this->Common_modal->site_master();


		$this->load->view(ucfirst($this->session->userdata('role')) . '/Report/pl', $page_data);
	}

	public function warehouse_transfer()
	{
		if ($this->session->userdata('role') != 'admin') {
			redirect(base_url(), 'refresh');
		}

		$page_data['page_name'] = 'Warehouse Transfer Report';
		$page_data['page_title'] = 'Warehouse Transfer Report';
		$page_data['active_menu'] = 'Customer';
		$page_data['role'] = ucfirst($this->session->userdata('role'));

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Report/warehouse_transfer', $page_data);
	}

	public function warehouse_transfer_table()
	{
		$from_date = $this->input->get('from_date', true);
		$to_date = $this->input->get('to_date', true);

		if (!$from_date) {
			$from_date = date('Y-m-d');
		}
		if (!$to_date) {
			$to_date = date('Y-m-d');
		}

		$transfer_data = $this->Common_modal->get_all_warehouse_transfers($from_date, $to_date);

		foreach ($transfer_data as &$transfer) {
			$transfer['unique_pro_count'] = $this->count_unique_pro_ids($transfer['transfer_list']);
		}

		$page_data['transfer_data'] = $transfer_data;

		echo $this->load->view('Admin/Report/warehouse_transfer_table', $page_data, true);
	}

	public function product_details()
	{
		$data = $_POST;
		$page_data['transfer_id'] = $data['transfer_id'];

		$page_data['get_product_details'] = $this->Common_modal->get_product_details($data['transfer_id']);

		echo $this->load->view('Admin/Report/warehouse_transfer_product_list', $page_data, true);
	}

	private function count_unique_pro_ids($transfer_data)
	{
		$unique_pro_ids = [];
		$transfer_list = json_decode($transfer_data, true);
		if (isset($transfer_list['transfer_list'])) {
			foreach ($transfer_list['transfer_list'] as $item) {
				$unique_pro_ids[$item['pro_id']] = true;
			}
		}
		return count(array_keys($unique_pro_ids));
	}

	public function incentive()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');

		$page_data['page_name']  = 'Incentive Report';
		$page_data['page_title'] = 'Incentive Report';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));

		$page_data['sites'] = $this->Common_modal->site_master();

		$page_data['list_employees'] = $this->Incentive_model->get_assign_users();
		$this->load->view(ucfirst($this->session->userdata('role')) . '/Report/incentive', $page_data);
	}

	public function counter_incentive()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');

		$page_data['page_name']  = 'Counter Incentive Report';
		$page_data['page_title'] = 'Counter Incentive Report';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));

		$page_data['sites'] = $this->Common_modal->site_master();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Report/counter_incentive', $page_data);
	}
}
