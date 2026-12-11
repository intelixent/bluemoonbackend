<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Attendance_controller	 extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->library('Crud_operations');
		$this->load->model('Admin_modal');
		$this->load->model('Siteincharge_modal');
		//$this->load->library('times_counter');
		//$this->load->library('TimestampCalc');
		/*cache control*/
		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
		$this->output->set_header('Pragma: no-cache');
	}
	/*Date Change Format*/
	public function date_change_1($date_val)
	{
		$datea = date_create($date_val);
		return date_format($datea, 'Y-m-d');
	}

	public function date_change_2($date_val)
	{
		$datea = date_create($date_val);
		return date_format($datea, 'd-m-Y');
	}





	public function month()
	{
		$data = $_POST;
		$page_data['month'] = $data['month'];
		$page_data['year'] = $data['year'];
		//$page_data['plant']=$data['plant'];
		$page_data['site_id'] = (isset($data['site_id']) ? $data['site_id'] : "");
		$page_data['dep'] = $data['dep'];
		$page_data['emp'] = (isset($data['emp']) ? $data['emp'] : "" );
		if (isset($data['pf_esi'])) {
			$page_data['pf_esi'] = $data['pf_esi'];
		} else {
			$page_data['pf_esi'] = 0;
		}



		$page_data['list_employee'] = $this->Admin_modal->list_allemployee($page_data);

		//$page_data['list_employee'] =$this->Admin_modal->list_filteremployee();
		//$page_data['list_employee']=$this->Admin_modal->list_filteremployee($page_data);
		$this->load->view('Admin/Employee/Genrate_attendance', $page_data);
	}


	public function site_month()
	{
		$data = $_POST;
		$page_data['month'] = $data['month'];
		$page_data['year'] = $data['year'];
		$page_data['site_id'] = array($data['site_id']);
		//$page_data['plant']=$data['plant'];
		//$page_data['dep']=$data['dep'];

		$page_data['list_employee'] = $this->Siteincharge_modal->list_filteremployee($page_data);
		//$page_data['list_employee']=$this->Admin_modal->list_filteremployee($page_data);
		$this->load->view('Siteincharge/Employee/Genrate_attendance', $page_data);
	}

	public function atten_view()
	{
		$data = $_POST;
		$page_data['emp_id'] = $data['emp_id'];
		$page_data['date'] = $data['date'];
		$page_data['atn_type'] = $data['atn_type'];
		//$page_data['plant']=$data['plant'];
		//$page_data['dep']=$data['dep'];

		$page_data['emp_details'] = $this->Admin_modal->emp_details($data['emp_id']);
		$page_data['attendance_details'] = $this->Admin_modal->attendance_details($data['emp_id'], $data['date']);
		if ($data['atn_type'] == "add") {
			$this->load->view('Ajax_page/add_attendance', $page_data);
		} else if ($data['atn_type'] == "view") {
			$this->load->view('Ajax_page/add_attendance', $page_data);
		} else if ($data['atn_type'] == "delete") {
		}
	}

	public function add_attendance()
	{
		$data = $_POST;

		$this->db->select('t1.*');
		$this->db->from('attendance as t1');
		$this->db->where(array("t1.emp_id" => $data['emp_id'], "DATE(t1.date)" => $data['atn_date']));
		$attendance = $this->db->get()->result_array();

		$message = "";
		if (count($attendance) > 0) {

			$up_values = array(
				"in_time" => $data['in_time'],
				"out_time" =>  $data['out_time'],
			);

			$result = $this->crud_operations->updateCommon("attendance", $up_values, array("emp_id" => $data['emp_id'], "DATE(date)" => $data['atn_date']));
		} else {
			$insert_values = array(
				"emp_id" => $data['emp_id'],
				"date" => $data['atn_date'],
				"in_time" => $data['in_time'],
				"out_time" =>  $data['out_time'],
				"date_log" => date('Y-m-d H:i:s'),
			);

			$result = $this->crud_operations->insertCommon("attendance", $insert_values);
		}

		header('Content-Type: application/json');


		echo json_encode(array("message" => "Added Succesfully", "status" => "true"), JSON_PRETTY_PRINT);
	}


	public function add_holiday()
	{
		$data = $_POST;

		//print_r($data);

		foreach ($data['holiday']['date'] as $key => $date) {
			$this->db->select('t1.*');
			$this->db->from('holiday_settings as t1');
			$this->db->where(array("t1.date" => $date, "t1.status" => "0"));
			$holiday_check = $this->db->get()->result_array();

			if (count($holiday_check) > 0) {
				$up_values = array(
					"desc" => $data['holiday']['desc'][$key],
					"short" => $data['holiday']['shrt_desc'][$key],
					"date_log" => date('Y-m-d H:i:s'),
				);
				$result = $this->crud_operations->updateCommon("holiday_settings", $up_values, array("date" => $date));
			} else {
				$insert_values = array(
					"date" => $date,
					"desc" => $data['holiday']['desc'][$key],
					"short" => $data['holiday']['shrt_desc'][$key],
					"date_log" => date('Y-m-d H:i:s'),
				);
				$result = $this->crud_operations->insertCommon("holiday_settings", $insert_values);
			}
		}
	}


	public function salary()
	{
		$data = $_POST;
		$page_data['month'] = $data['month'];
		$page_data['year'] = $data['year'];
		$page_data['dep'] = $data['dep'];
		$page_data['emp'] = (isset($data['emp']) ? $data['emp'] : "" );
		if (isset($data['pf_esi'])) {
			$page_data['pf_esi'] = $data['pf_esi'];
		} else {
			$page_data['pf_esi'] = 0;
		}
		//$page_data['plant']=$data['plant'];
		//$page_data['dep']=$data['dep'];

		$page_data['list_employee'] = $this->Admin_modal->list_allemployee($page_data);
		//$page_data['list_employee']=$this->Admin_modal->list_filteremployee($page_data);
		$this->load->view('Admin/Employee/Genrate_salary', $page_data);
	}



	public function salary_slip()
	{
		$data = $_POST;
		$page_data['month'] = $data['month'];
		$page_data['year'] = $data['year'];
		$page_data['emp_id'] = $data['emp_id'];
		$page_data['gross'] = $data['gross'];
		$page_data['workingdays'] = $data['workingdays'];
		$page_data['lop'] = isset($data['lop']) ? $data['lop'] : 0;
		//$page_data['dep']=$data['dep'];

		$page_data['emp_details'] = $this->Admin_modal->emp_details($data['emp_id']);
		//$page_data['list_employee']=$this->Admin_modal->list_filteremployee($page_data);
		$this->load->view('Admin/Employee/view_salary_slip', $page_data);
	}

	public function lop_details()
	{
		$data = $_POST;
		$page_data['month'] = $data['month'];
		$page_data['year'] = $data['year'];
		$page_data['emp_id'] = $data['emp_id'];
		$page_data['gross'] = $data['gross'];
		$page_data['workingdays'] = $data['workingdays'];
		$page_data['lop'] = isset($data['lop']) ? $data['lop'] : 0;
		//$page_data['dep']=$data['dep'];

		$page_data['emp_details'] = $this->Admin_modal->emp_details($data['emp_id']);
		//$page_data['list_employee']=$this->Admin_modal->list_filteremployee($page_data);
		$this->load->view('Admin/Employee/view_lop_details', $page_data);
	}
}
