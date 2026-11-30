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
		$this->load->model('Pl_model');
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
		$page_data['page_name']  = 'Counter Stock';
		$page_data['page_title'] = 'Counter Stock';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['list_active_sites'] = $this->Common_modal->site_master();
        $page_data['years'] = $this->Common_modal->get_years();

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
		$page_data['years'] = $this->Common_modal->get_years();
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
		$page_data['years'] = $this->Common_modal->get_years();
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
        $page_data['years'] = $this->Common_modal->get_years();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Report/counter_incentive', $page_data);
	}

	public function daily_counter_sale()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'Daily Counter Sale Report';
		$page_data['page_title'] = 'Daily Counter Sale Report';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['list_active_sites'] = $this->Common_modal->site_master();


		$this->load->view(ucfirst($this->session->userdata('role')) . '/Report/daily_counter_sale', $page_data);
	}

	public function get_site_pl($site_id, $month, $year)
	{
		if ($this->session->userdata('role') != 'admin') {
			redirect(base_url(), 'refresh');
		}

		$this->db->select('*');
		$this->db->from('site_master');
		$this->db->where('site_id', $site_id);
		$site_info = $this->db->get()->row_array();

		if (!$site_info) {
			show_error('Site not found', 404);
			return;
		}

		$counter_sales = $this->Pl_model->get_total_counter_sales($month, $year, $site_id);
		$counter_tr = $this->Pl_model->get_total_counter_tr($month, $year, $site_id);
		$site_royalty = $this->Pl_model->get_site_royalty($month, $year, $site_id);
		$o_amount = $this->Pl_model->calculate_o_amount($month, $year, $site_id);
		$department_amounts = $this->Pl_model->calculate_department_amounts($month, $year, $site_id);
		$expenditures = $this->Pl_model->get_site_total_expenditure($month, $year, $site_id);
		$site_material_value = $this->Pl_model->get_site_consumption_gross_value($month, $year, $site_id);
		$site_expenses = $this->Pl_model->get_site_expenses($month, $year, $site_id);

		$vas_sales = $this->Pl_model->get_vas_sales($month, $year, $site_id);
		$add_sales = $this->Pl_model->get_additives_sales($month, $year, $site_id);

		$hhh_amount = floatval($counter_sales['sales_amount']);

		$total_expenses = $site_material_value +
			$expenditures['total_expenditure'] +
			$department_amounts['crm_amount'] +
			$o_amount +
			$department_amounts['sm_amount'] +
			$department_amounts['gm_amount'] +
			$department_amounts['acc_amount'] +
			$site_expenses +
			$site_royalty;

		$balance = $hhh_amount - $total_expenses;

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
		$month_name = $months[$month];

		$pl_data = array(
			'site_info' => array(
				'site_id' => $site_id,
				'site_name' => $site_info['site_name'],
			),
			'period' => array(
				'month' => $month_name,
				'year' => $year
			),
			'sales' => array(
				'total_sales' => floatval($counter_sales['sales_amount']),
				'transaction_count' => intval($counter_tr['tr_count']),
				'vas_sales' => floatval($vas_sales),
				'additives_sales' => floatval($add_sales)
			),
			'revenue' => array(
				'hhh_amount' => $hhh_amount,
				'inn_orc' => 0,
				'rt' => 0,
				'royalty' => floatval($site_royalty)
			),
			'expenses' => array(
				'material_cost' => floatval($site_material_value),
				'oem_cost' => 0,
				'salary' => array(
					'total_expenditure' => floatval($expenditures['total_expenditure']),
					'regular_staff' => floatval($expenditures['total_expenditure']) - floatval($expenditures['siteincharge_expenditure']),
					'site_incharge' => floatval($expenditures['siteincharge_expenditure'])
				),
				'incentives' => array(
					'sa_incentive' => floatval($o_amount),
					'crm_incentive' => floatval($department_amounts['crm_amount']),
					'sm_incentive' => floatval($department_amounts['sm_amount']),
					'gm_incentive' => floatval($department_amounts['gm_amount']),
					'acc_incentive' => floatval($department_amounts['acc_amount']),
					'total_incentive' => floatval($o_amount) +
						floatval($department_amounts['crm_amount']) +
						floatval($department_amounts['sm_amount']) +
						floatval($department_amounts['gm_amount']) +
						floatval($department_amounts['acc_amount'])
				),
				'counter_expenses' => floatval($site_expenses),
				'other_expenses' => 0,
				'bonus' => 0,
				'sweet' => 0,
				'total_expenses' => $total_expenses
			),
			'profitloss' => array(
				'balance' => $balance,
				'percentage' => ($hhh_amount > 0) ? round(($balance / $hhh_amount) * 100, 2) : 0,
				'status' => ($balance >= 0) ? 'profit' : 'loss'
			)
		);

		header('Content-Type: application/json');
		echo json_encode($pl_data, JSON_PRETTY_PRINT);
	}
}
