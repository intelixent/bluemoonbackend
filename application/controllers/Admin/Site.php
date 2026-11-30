<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Site extends CI_Controller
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


	public function index()
	{
		//print_r($_SESSION);
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');


		$page_data['page_name']  = 'Site Stock Master';
		$page_data['page_title'] = 'Site Stock Master';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['list_active_sites'] = $this->Common_modal->site_master();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Site/stock', $page_data);
	}

	public function Request()
	{
		//print_r($_SESSION);
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');


		$page_data['page_name']  = 'Product Request Master';
		$page_data['page_title'] = 'Product Request Master';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));

		$page_data['list_requests'] = $this->Admin_modal->list_requests($this->session->userdata('branch_id'));
		$this->load->view(ucfirst($this->session->userdata('role')) . '/Site/Request', $page_data);
	}



	public function request_view()
	{
		$data = $_POST;
		$page_data['req_id'] = $data['req_id'];


		$page_data['request_detail'] = $this->Admin_modal->request_detail($data['req_id']);
		$html_content = $this->load->view('Ajax_page/request_view', $page_data, true);

		echo $html_content;
	}

	public function transfer_request_view()
	{
		$data = $_POST;
		$page_data['req_id'] = $data['req_id'];


		$page_data['request_detail'] = $this->Admin_modal->request_detail($data['req_id']);
		$html_content = $this->load->view('Ajax_page/transfer_request_view', $page_data, true);

		echo $html_content;
	}



	public function transfer_stock()
	{
		$data   = $_POST;
		$emp_id = $this->session->userdata('emp_id');

		$site_details  = $this->Common_modal->site_details($data['site_id']);
		$transfer_array = array();

		foreach ($data['transfer_pro_id'] as $key => $transfer_pro_id) :

			$this->db->select('price, tax');
			$this->db->from('product_master');
			$this->db->where('sno', $transfer_pro_id);
			$product = $this->db->get()->row_array();

			$price = $product['price'] ?? 0;
			$tax   = $product['tax']   ?? 0;

			$transfer_array['transfer_list'][] = array(
				"pro_id"   => $transfer_pro_id,
				"quantity" => $data['transfer_qty'][$key],
				"price"    => $price,
				"tax"      => $tax,
			);

			// Add to site counter stock
			$this->crud_operations->insertCommon("counter_stock", array(
				"site_id"    => $data['site_id'],
				"pro_id"     => $transfer_pro_id,
				"quantity"   => $data['transfer_qty'][$key],
				"type"       => "Add",
				"notes"      => "Request",
				"created_at" => date('Y-m-d H:i:s'),
				"created_by" => $emp_id,
			));

			// Deduct from warehouse stock
			$this->crud_operations->insertCommon("stock_in", array(
				"pro_id"     => $transfer_pro_id,
				"quantity"   => '-' . $data['transfer_qty'][$key],
				"type"       => "Transfer",
				"notes"      => $site_details['site_name'],
				"created_at" => date('Y-m-d H:i:s'),
				"created_by" => $emp_id,
			));

		endforeach;

		$transfer_array['transfer_at'] = date('Y-m-d H:i:s');

		$up_values = array(
			"transfer_list"  => json_encode($transfer_array),
			"request_status" => 1,
		);
		$this->crud_operations->updateCommon("pro_request", $up_values, array('sno' => $data['request_id']));

		// Send notification to MIS app
		$item_count = count($data['transfer_pro_id']);
		$emp = $this->db->get_where('employee_master', array('emp_id' => $emp_id))->row();
		$emp_name = $emp ? $emp->name : 'Admin';
		$this->load->model('Notification_model');
		$this->Notification_model->processNotification([
			'type_id' => 8,
			'vars' => [$item_count, 'Warehouse', $site_details['site_name'], $emp_name],
			'created_by' => $emp_id ?: 1
		]);

		$this->session->set_flashdata('not', 'Stock Transfer Successfully');
		redirect_back();
	}




	public function product_stock_list()
	{
		$data = $_POST;
		$page_data['site_id'] = $data['site_id'];

		$page_data['list_products'] = $this->Admin_modal->list_products($this->session->userdata('branch_id'));
		$html_content = $this->load->view('Admin/Site/stock_list', $page_data, true);
		echo $html_content;
	}


	public function stock_update()
	{
		$data = $_POST;
		$page_data['pro_id'] = $data['pro_id'];
		$page_data['site_id'] = $data['site_id'];
		$page_data['stock_operation'] = $data['stock_operation'];
		$page_data['pro_detail'] = $data['pro_detail'];


		if ($data['stock_operation'] == "add") {

			$html_content = $this->load->view('Ajax_page/site_stock_update_add', $page_data, true);
		} else {
			$html_content = $this->load->view('Ajax_page/site_stock_update_remove', $page_data, true);
		}
		//print_r($page_data['site_details']);
		echo $html_content;
	}



	public function stock_update_add()
	{
		//print_r($_POST);
		$data = $_POST;

		$emp_id = $this->session->userdata('emp_id');



		$login_values = array(
			"site_id" => $data['site_id'],
			"pro_id" => $data['pro_id'],
			"quantity" => $data['quantity'],
			"type" => "Add",
			"created_at" => date('Y-m-d H:i:s'),
			"created_by" => $emp_id,
		);
		$result = $this->crud_operations->insertCommon("counter_stock", $login_values);

		$this->session->set_flashdata('not', 'Stock Add Succesfully');

		//redirect_back();
	}

	public function stock_update_remove()
	{
		//print_r($_POST);
		$data = $_POST;

		$emp_id = $this->session->userdata('emp_id');



		$login_values = array(
			"site_id" => $data['site_id'],
			"pro_id" => $data['pro_id'],
			"quantity" => '-' . $data['quantity'],
			"type" => "Remove",
			"created_at" => date('Y-m-d H:i:s'),
			"created_by" => $emp_id,
		);
		$result = $this->crud_operations->insertCommon("counter_stock", $login_values);

		$this->session->set_flashdata('not', 'Stock Remove Succesfully');

		//redirect_back();
	}


	public function transfer_detail_view()
	{
		$data = $_POST;
		$page_data['req_id'] = $data['req_id'];


		$page_data['request_detail'] = $this->Admin_modal->request_detail($data['req_id']);
		$html_content = $this->load->view('Ajax_page/transfer_detail_view', $page_data, true);

		echo $html_content;
	}


	public function transfer_delete()
	{
		$data = $_POST;

		$this->db->where('sno', $data['req_id']);
		$table_name = "pro_request";

		$this->db->delete($table_name);

		$this->session->set_flashdata('not', 'Deleted Succesfully');
		echo json_encode(array("status" => "true"));
	}


	public function consumption()
	{
		//print_r($_SESSION);
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');


		$page_data['page_name']  = 'Site Consumption List';
		$page_data['page_title'] = 'Site Consumption List';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['list_active_sites'] = $this->Common_modal->site_master();
		$page_data['years'] = $this->Common_modal->get_years();
		//$page_data['list_requests'] =$this->Admin_modal->list_requests($this->session->userdata('branch_id'));
		$this->load->view(ucfirst($this->session->userdata('role')) . '/Site/Consumption', $page_data);
	}



	public function get_consumption()
	{
		$data = $_POST;
		$page_data['month'] = $data['month'];
		$page_data['year'] = $data['year'];
		$page_data['site_id'] = $data['site_id'];


		$html_content = $this->load->view('Ajax_page/consumption_list', $page_data, true);

		echo $html_content;
	}

	public function stock_history()
	{
		$data = $_POST;
		$page_data['pro_id'] = $data['pro_id'];

		$page_data['pro_detail'] = $data['pro_detail'];

		$page_data['site_id'] = $data['site_id'];
		$page_data['site_details'] = $this->Common_modal->site_details($data['site_id']);
		$html_content = $this->load->view('Ajax_page/site_stock_history', $page_data, true);


		//print_r($page_data['site_details']);
		echo $html_content;
	}



	public function report()
	{
		$data = $_POST;
		$page_data['month'] = $data['month'];

		$page_data['year'] = $data['year'];

		$page_data['site_id'] = $data['site_id'];
		$page_data['site_details'] = $this->Common_modal->site_details($data['site_id']);
		$page_data['list_products'] = $this->Admin_modal->list_products($this->session->userdata('branch_id'));
		$html_content = $this->load->view('Ajax_page/site_stock_report', $page_data, true);


		//print_r($page_data['site_details']);
		echo $html_content;
	}

	public function Transfer()
	{
		//print_r($_SESSION);
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');


		$page_data['page_name']  = 'Site Stock Transfer';
		$page_data['page_title'] = 'Site Stock Transfer';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['list_active_sites'] = $this->Common_modal->site_master();
		//$page_data['list_requests'] =$this->Admin_modal->list_requests($this->session->userdata('branch_id'));
		$this->load->view(ucfirst($this->session->userdata('role')) . '/Site/Transfer', $page_data);
	}


	public function get_transfer_list()
	{
		$data = $_POST;
		$page_data['from_site_id'] = $data['from_site_id'];
		$page_data['to_site_id'] = $data['to_site_id'];
		$page_data['transfer_date'] = $data['transfer_date'];
		$page_data['list_products'] = $this->Admin_modal->list_products($this->session->userdata('branch_id'));

		$html_content = $this->load->view('Ajax_page/transfer_list', $page_data, true);

		echo $html_content;
	}

	public function add_transfer_product()
	{
		$data = $_GET;
		$page_data['product_row'] = $data['product_row'];
		$page_data['pro_id'] = $data['pro_id'];
		$page_data['transfer_from_site_id'] = $data['transfer_from_site_id'];
		// $page_data['list_brand'] =$this->Tele_modal->list_brand();
		// $page_data['list_brand_part_no'] =$this->Tele_modal->list_brand_part_no($page_data['brand_name']);

		$html_content = $this->load->view('Ajax_page/add_transfer_product', $page_data, true);
		echo $html_content;
	}




	public function put_transfer_list()
	{
		$data = $_POST;
		$emp_id = $this->session->userdata('emp_id');

		if ($data['transfer_to_site_id'] != 0) {
			$exp_transfer = explode('-', $data['transfer_date']);

			$transfer_array = array();
			foreach ($data['transfer_pro_id'] as $key => $transfer_pro_id) {
				$transfer_array['transfer_list'][] = array(
					"pro_id" => $transfer_pro_id,
					"quantity" => $data['transfer_qunatity'][$key]
				);

				$insert_stock = array(
					"site_id" => $data['transfer_to_site_id'],
					"pro_id" => $transfer_pro_id,
					"quantity" => $data['transfer_qunatity'][$key],
					"type" => "Add",
					"notes" => "Site Transfer",
					"created_month" => $exp_transfer[1],
					"created_year" => $exp_transfer[0],
					"created_at" => date('Y-m-d H:i:s'),
					"created_by" => $emp_id,
				);
				$result = $this->crud_operations->insertCommon("counter_stock", $insert_stock);

				$remove_stock = array(
					"site_id" => $data['transfer_from_site_id'],
					"pro_id" => $transfer_pro_id,
					"quantity" => '-' . $data['transfer_qunatity'][$key],
					"type" => "Remove",
					"notes" => "Site Transfer",
					"created_month" => $exp_transfer[1],
					"created_year" => $exp_transfer[0],
					"created_at" => date('Y-m-d H:i:s'),
					"created_by" => $emp_id,
				);
				$result = $this->crud_operations->insertCommon("counter_stock", $remove_stock);
			}

			$insert_values = array(
				"from_site_id" => $data['transfer_from_site_id'],
				"to_site_id" => $data['transfer_to_site_id'],
				"transfer_list" => json_encode($transfer_array),
				"transfer_date" => $data['transfer_date'],
				"created_at" => date('Y-m-d H:i:s'),
				"created_by" => $emp_id,
			);

			$result = $this->crud_operations->insertCommon("site_transfer", $insert_values);
		} else {
			$exp_transfer = explode('-', $data['transfer_date']);

			$transfer_array = array();
			foreach ($data['transfer_pro_id'] as $key => $transfer_pro_id) {
				$transfer_array['transfer_list'][] = array(
					"pro_id" => $transfer_pro_id,
					"quantity" => $data['transfer_qunatity'][$key]
				);

				$insert_stock = array(
					"site_id" => $data['transfer_to_site_id'],
					"pro_id" => $transfer_pro_id,
					"quantity" => $data['transfer_qunatity'][$key],
					"type" => "Add",
					"notes" => "Site Transfer",
					"created_month" => $exp_transfer[1],
					"created_year" => $exp_transfer[0],
					"created_at" => date('Y-m-d H:i:s'),
					"created_by" => $emp_id,
				);
				$result = $this->crud_operations->insertCommon("counter_stock", $insert_stock);

				$remove_stock = array(
					"site_id" => $data['transfer_from_site_id'],
					"pro_id" => $transfer_pro_id,
					"quantity" => '-' . $data['transfer_qunatity'][$key],
					"type" => "Remove",
					"notes" => "Site Transfer",
					"created_month" => $exp_transfer[1],
					"created_year" => $exp_transfer[0],
					"created_at" => date('Y-m-d H:i:s'),
					"created_by" => $emp_id,
				);
				$result = $this->crud_operations->insertCommon("counter_stock", $remove_stock);
			}

			$insert_values = array(
				"from_site_id" => $data['transfer_from_site_id'],
				"to_site_id" => $data['transfer_to_site_id'],
				"transfer_list" => json_encode($transfer_array),
				"transfer_date" => $data['transfer_date'],
				"created_at" => date('Y-m-d H:i:s'),
				"created_by" => $emp_id,
			);

			$result = $this->crud_operations->insertCommon("site_transfer", $insert_values);

			$insert_values = array(
				"pro_id" => $transfer_pro_id,
				"quantity" => $data['transfer_qunatity'][$key],
				"type" => "Add",
				"created_at" => date('Y-m-d H:i:s'),
				"created_by" => $emp_id,
			);
			$result = $this->crud_operations->insertCommon("stock_in", $insert_values);

			$insert_values = array(
				"from_site_id" => $data['transfer_from_site_id'],
				"to_site_id" => $data['transfer_to_site_id'],
				"transfer_list" => json_encode($transfer_array),
				"transfer_date" => $data['transfer_date'],
				"created_at" => date('Y-m-d H:i:s'),
				"created_by" => $emp_id,
			);

			$result = $this->crud_operations->insertCommon("warehouse_transfer", $insert_values);
		}

		// Send notification to MIS app
		$item_count = isset($data['transfer_pro_id']) ? count($data['transfer_pro_id']) : 0;
		$from_site = $this->db->get_where('site_master', array('site_id' => $data['transfer_from_site_id']))->row();
		$from_site_name = $from_site ? $from_site->site_name : 'Site #' . $data['transfer_from_site_id'];
		$to_site_name = 'Warehouse';
		if (!empty($data['transfer_to_site_id'])) {
			$to_site = $this->db->get_where('site_master', array('site_id' => $data['transfer_to_site_id']))->row();
			$to_site_name = $to_site ? $to_site->site_name : 'Site #' . $data['transfer_to_site_id'];
		}
		$emp = $this->db->get_where('employee_master', array('emp_id' => $emp_id))->row();
		$emp_name = $emp ? $emp->name : 'Admin';
		$this->load->model('Notification_model');
		$this->Notification_model->processNotification([
			'type_id' => 8,
			'vars' => [$item_count, $from_site_name, $to_site_name, $emp_name],
			'created_by' => $emp_id ?: 1
		]);

		$this->session->set_flashdata('not', 'Stock Transfer Successfully');

		header('Content-Type: application/json');
		echo json_encode(array("message" => 'Stock Transfer Successfully', "status" => "true"), JSON_PRETTY_PRINT);
	}

	public function consumption_delete()
	{
		$data = $_POST;

		$this->db->select('t1.*');
		$this->db->from('site_consumption as t1');
		$this->db->where(array("t1.sno" => $data['consu_id']));
		$this->db->where(array("t1.status" => "0"));
		$consumption_lists = $this->db->get()->row_array();

		$consum_products = array();
		$ex_cons_pro = json_decode($consumption_lists['consumption_list'], true);

		foreach ($ex_cons_pro['consumption_list'] as $key => $consumpitons) {
			if ($consumpitons['pro_id'] != $data['pro_id']) {
				$consum_products[] = array(
					"pro_id"   => $consumpitons['pro_id'],
					"quantity" => $consumpitons['quantity'],
					"price"    => $consumpitons['price'] ?? 0,
					"tax"      => $consumpitons['tax']   ?? 0,
					"treatment"=> isset($consumpitons['treatment']) ? $consumpitons['treatment'] : 0,
				);
			}
		}

		$up_values = array(
			"consumption_list" => json_encode(array('consumption_list' => $consum_products)),
		);
		$result = $this->crud_operations->updateCommon("site_consumption", $up_values, array('sno' => $data['consu_id']));

		header('Content-Type: application/json');
		echo json_encode(array("message" => 'Consumption Delete Successfully', "status" => "true"), JSON_PRETTY_PRINT);
	}

	public function consumption_update()
	{
		$data = $_POST;

		$this->db->select('t1.*');
		$this->db->from('site_consumption as t1');
		$this->db->where(array("t1.sno" => $data['consu_id']));
		$this->db->where(array("t1.status" => "0"));
		$consumption_lists = $this->db->get()->row_array();

		$consum_products = array();
		$ex_cons_pro = json_decode($consumption_lists['consumption_list'], true);

		foreach ($ex_cons_pro['consumption_list'] as $key => $consumpitons) {

			// Backfill price/tax from product_master if missing or zero
			$price = isset($consumpitons['price']) && $consumpitons['price'] != 0
				? $consumpitons['price']
				: $this->_get_product_price($consumpitons['pro_id']);

			$tax = isset($consumpitons['tax']) && $consumpitons['tax'] != 0
				? $consumpitons['tax']
				: $this->_get_product_tax($consumpitons['pro_id']);

			if ($consumpitons['pro_id'] == $data['pro_id']) {
				// ── Updated row: apply new qty AND new treatment count ──
				$consum_products[] = array(
					"pro_id"    => $consumpitons['pro_id'],
					"quantity"  => $data['qty'],
					"price"     => $price,
					"tax"       => $tax,
					"treatment" => isset($data['treatment']) ? intval($data['treatment']) : (isset($consumpitons['treatment']) ? $consumpitons['treatment'] : 0),
				);
			} else {
				// ── Other rows: preserve existing values unchanged ──
				$consum_products[] = array(
					"pro_id"    => $consumpitons['pro_id'],
					"quantity"  => $consumpitons['quantity'],
					"price"     => $price,
					"tax"       => $tax,
					"treatment" => isset($consumpitons['treatment']) ? $consumpitons['treatment'] : 0,
				);
			}
		}

		$up_values = array(
			"consumption_list" => json_encode(array('consumption_list' => $consum_products)),
		);
		$result = $this->crud_operations->updateCommon("site_consumption", $up_values, array('sno' => $data['consu_id']));

		header('Content-Type: application/json');
		echo json_encode(array("message" => 'Consumption Update Successfully', "status" => "true"), JSON_PRETTY_PRINT);
	}

	private function _get_product_price($pro_id)
	{
		$this->db->select('old_price');
		$this->db->from('product_master');
		$this->db->where('sno', $pro_id);
		$row = $this->db->get()->row_array();
		return isset($row['old_price']) ? $row['old_price'] : 0;
	}

	private function _get_product_tax($pro_id)
	{
		$this->db->select('tax');
		$this->db->from('product_master');
		$this->db->where('sno', $pro_id);
		$row = $this->db->get()->row_array();
		return isset($row['tax']) ? $row['tax'] : 0;
	}

	public function close_consumption()
	{
		$data = $_POST;
		$emp_id = $this->session->userdata('emp_id');

		foreach ($data['consumption_pro_id'] as $key => $consumption_pro_id) :

			// Check if record already exists for this product, site, month, and year
			$this->db->select('sno');
			$this->db->from('counter_stock');
			$this->db->where(array(
				"site_id" => $data['site_id'],
				"pro_id" => $consumption_pro_id,
				"created_month" => $data['con_month'],
				"created_year" => $data['con_year'],
				"type" => "Remove",
				"notes" => "Consumption"
			));
			$existing_record = $this->db->get()->row_array();

			if ($existing_record) {
				// Update existing record
				$update_stock = array(
					"quantity" => '-' . $data['consumption_qty'][$key],
				);
				$this->crud_operations->updateCommon("counter_stock", $update_stock, array('sno' => $existing_record['sno']));
			} else {
				// Insert new record
				$remove_stock = array(
					"site_id" => $data['site_id'],
					"pro_id" => $consumption_pro_id,
					"quantity" => '-' . $data['consumption_qty'][$key],
					"type" => "Remove",
					"notes" => "Consumption",
					"created_at" => date('Y-m-d H:i:s'),
					"created_month" => $data['con_month'],
					"created_year" => $data['con_year'],
					"created_by" => $emp_id,
				);
				$this->crud_operations->insertCommon("counter_stock", $remove_stock);
			}

		endforeach;

		// Check if consumption_status record exists
		$this->db->select('sno');
		$this->db->from('consumption_status');
		$this->db->where(array(
			"site_id" => $data['site_id'],
			"month" => $data['con_month'],
			"year" => $data['con_year']
		));
		$existing_status = $this->db->get()->row_array();

		if (!$existing_status) {
			// Insert only if it doesn't exist
			$insert_values = array(
				"site_id" => $data['site_id'],
				"month" => $data['con_month'],
				"year" => $data['con_year'],
				"created_at" => date('Y-m-d H:i:s'),
				"created_by" => $emp_id,
			);
			$this->crud_operations->insertCommon("consumption_status", $insert_values);
		}

		header('Content-Type: application/json');
		echo json_encode(array("message" => 'Consumption Approved and Closed', "status" => "true"), JSON_PRETTY_PRINT);
	}

	public function reopen_consumption()
	{
		$data = $_POST;

		$this->db->where('site_id', $data['site_id']);
		$this->db->where('month', $data['con_month']);
		$this->db->where('year', $data['con_year']);
		$this->db->delete('consumption_status');

		header('Content-Type: application/json');
		echo json_encode(array("message" => 'Consumption Reopened Successfully', "status" => "true"), JSON_PRETTY_PRINT);
	}
}
