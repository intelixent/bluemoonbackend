<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Employee extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->model('Admin_modal');
		$this->load->model('Common_modal');
		$this->load->model('Notification_model');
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


		$page_data['page_name']  = 'Employee Master';
		$page_data['page_title'] = 'Employee Master';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));

		$page_data['list_employee'] = $this->Admin_modal->list_employee($this->session->userdata('branch_id'));
		$this->load->view(ucfirst($this->session->userdata('role')) . '/Employee/master', $page_data);
	}


	public function add()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'Employee';
		$page_data['page_title'] = 'Employee';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['designation'] = $this->Common_modal->designation();
		$page_data['site_master'] = $this->Common_modal->site_master();
		$page_data['department_master'] = $this->Common_modal->department_master();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Employee/Add', $page_data);
	}

	public function update()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');
		$page_data['page_name']  = 'Employee';
		$page_data['page_title'] = 'Employee';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['designation'] = $this->Common_modal->designation();
		$page_data['site_master'] = $this->Common_modal->site_master();
		$page_data['department_master'] = $this->Common_modal->department_master();



		$page_data['emp_id'] = $_GET['emp_id'];
		$page_data['emp_details'] = $this->Admin_modal->emp_details($_GET['emp_id']);
		$this->load->view(ucfirst($this->session->userdata('role')) . '/Employee/Update', $page_data);
	}


	public function insert()
	{
		$data = $_POST;
		$emp_id = $this->session->userdata('emp_id');
		$branch_id = $this->session->userdata('branch_id');

		$format	=	$this->db->get_where('prefix_setting', array('prefix_id' => '1'))->row()->format;
		$number	=	$this->db->get_where('prefix_setting', array('prefix_id' => '1'))->row()->number;
		$emp_code = $format . str_pad($number, 4, "0", STR_PAD_LEFT);

		$kyc_file_names = $this->upload_kyc_files();

		$insert_values = array(
			"branch_id" => $branch_id,
			"name" => $data['emp_name'],
			"designation" => $data['designation'],
			"department" => $data['department'],
			"mobile" => $data['emp_mob'],
			"address" => $data['address'],
			"emp_code" => $emp_code,
			"site_id" => $data['site'],
			"aadhar" => $data['aadhar'],
			"doj" => $data['doj'],
			"uan" => $data['uan'],
			"esic" => $data['esic'],
			"gross" => $data['gross'],
			"gross_pf_esi" => isset($data['gross_pf_esi']) ? $data['gross_pf_esi'] : '',
			"acc_no" => $data['acc_no'],
			"bank_name" => $data['bank_name'],
			"branch_name" => $data['branch_name'],
			"ifsc_code" => $data['ifsc_code'],
			"kyc_files" => !empty($kyc_file_names) ? implode(',', $kyc_file_names) : null,
			"created_by" => $emp_id,
		);
		$result = $this->crud_operations->insertCommon("employee_master", $insert_values);

		$empp_id = $result[0]['lastInsertID'];

		$login_values = array(
			"emp_id" => $empp_id,
			"user_name" => $emp_code,
			"password" => md5("123"),
			"org_pwd" => "123",
			"role" => $data['role'],
		);
		$result = $this->crud_operations->insertCommon("login_master", $login_values);

		$up_ser_values = array("number" => $number + 1);
		$resultsss = $this->crud_operations->updateCommon("prefix_setting", $up_ser_values, array("prefix_id" => "1"));

		redirect("Admin/employee/");
	}

	public function update_emp($emp_id = "")
	{
		$data = $_POST;

		$emp_detail = $this->Admin_modal->emp_details($emp_id);
		$existing_files = !empty($emp_detail['kyc_files']) ? explode(',', $emp_detail['kyc_files']) : array();

		if (!empty($data['removed_kyc_files'])) {
			$removed = explode(',', $data['removed_kyc_files']);
			foreach ($removed as $r) {
				$r = trim($r);
				if ($r === '') continue;

				$key = array_search($r, $existing_files);
				if ($key !== false) {
					unset($existing_files[$key]);
				}

				$file_path = './assets/employee_kyc/' . $r;
				if (file_exists($file_path)) {
					unlink($file_path);
				}
			}
			$existing_files = array_values($existing_files);
		}

		$new_files = $this->upload_kyc_files();
		$final_files = array_merge($existing_files, $new_files);

		$update_values = array(
			"name" => $data['emp_name'],
			"designation" => $data['designation'],
			"department" => $data['department'],
			"mobile" => $data['emp_mob'],
			"address" => $data['address'],
			"emp_code" => $data['emp_code'],
			"site_id" => implode(',', $data['site']),
			"aadhar" => $data['aadhar'],
			"doj" => $data['doj'],
			"uan" => $data['uan'],
			"esic" => $data['esic'],
			"acc_no" => $data['acc_no'],
			"bank_name" => $data['bank_name'],
			"branch_name" => $data['branch_name'],
			"ifsc_code" => $data['ifsc_code'],
			"gross" => $data['gross_salary'],
			"gross_pf_esi" => isset($data['gross_pf_esi']) ? $data['gross_pf_esi'] : '',
			"pf_status" => isset($data['pf_status']) ? 1 : 0,
			"kyc_files" => !empty($final_files) ? implode(',', $final_files) : null,
		);
		$result = $this->crud_operations->updateCommon("employee_master", $update_values, array("emp_id" => $emp_id));

		$login_values = array(
			"user_name" => $data['username'],
			"password" => md5($data['pasword']),
			"org_pwd" => $data['pasword'],
			"role" => $data['role'],
		);
		$result = $this->crud_operations->updateCommon("login_master", $login_values, array("emp_id" => $emp_id));

		redirect("Admin/employee/");
	}

	private function upload_kyc_files()
	{
		$saved_names = array();

		if (empty($_FILES['kyc_files']['name'][0])) {
			return $saved_names;
		}

		$upload_path = './assets/employee_kyc/';
		if (!is_dir($upload_path)) {
			mkdir($upload_path, 0777, true);
		}

		$config['upload_path'] = $upload_path;
		$config['allowed_types'] = 'gif|jpg|jpeg|png|pdf|doc|docx';
		$config['max_size'] = 5120; // 5MB per file

		$this->load->library('upload');

		$file_count = count($_FILES['kyc_files']['name']);
		for ($i = 0; $i < $file_count; $i++) {
			if (empty($_FILES['kyc_files']['name'][$i])) continue;

			$_FILES['single_kyc_file']['name']     = $_FILES['kyc_files']['name'][$i];
			$_FILES['single_kyc_file']['type']     = $_FILES['kyc_files']['type'][$i];
			$_FILES['single_kyc_file']['tmp_name'] = $_FILES['kyc_files']['tmp_name'][$i];
			$_FILES['single_kyc_file']['error']    = $_FILES['kyc_files']['error'][$i];
			$_FILES['single_kyc_file']['size']     = $_FILES['kyc_files']['size'][$i];

			$config['file_name'] = 'kyc_' . uniqid() . '_' . time() . '_' . $i;
			$this->upload->initialize($config);

			if ($this->upload->do_upload('single_kyc_file')) {
				$upload_data = $this->upload->data();
				$saved_names[] = $upload_data['file_name'];
			}
		}

		return $saved_names;
	}

	public function download_kyc_file($filename)
	{
		$file_path = './assets/employee_kyc/' . $filename;

		if (file_exists($file_path)) {
			$this->load->helper('download');
			$data = file_get_contents($file_path);
			force_download($filename, $data);
		} else {
			show_404();
		}
	}

	public function status_up()
	{
		$data = $_POST;

		$up_values = array(
			"status" => $data['status'],
		);

		$result = $this->crud_operations->updateCommon("employee_master", $up_values, array("emp_id" => $data['emp_id']));

		$result = $this->crud_operations->updateCommon("login_master", $up_values, array("emp_id" => $data['emp_id']));

		echo json_encode(array("status" => "true"));
	}

	public function zone_up()
	{
		$data = $_POST;
		$page_data['emp_id'] = $data['emp_id'];

		$page_data['emp_details'] = $this->Admin_modal->emp_details($data['emp_id']);
		$page_data['zone_masters'] = $this->Common_modal->settings_zone_master();
		$html_content = $this->load->view('Ajax_page/up_emp_zone_form', $page_data, true);
		//print_r($page_data['site_details']);
		echo $html_content;
	}
	public function zone_alocate()
	{
		$data = $_POST;

		$up_values = array(
			"zone_id" => $data['zone'],
		);

		$result = $this->crud_operations->updateCommon("employee_master", $up_values, array("emp_id" => $data['emp_id']));
		redirect_back();
	}


	public function permission()
	{
		//print_r($_SESSION);
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');


		$page_data['page_name']  = 'Employee Permission';
		$page_data['page_title'] = 'Employee Permission';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));

		$page_data['list_employee'] = $this->Admin_modal->list_employee($this->session->userdata('branch_id'));
		$page_data['list_permission'] = $this->Admin_modal->list_permission();
		$this->load->view(ucfirst($this->session->userdata('role')) . '/Employee/permission', $page_data);
	}


	public function add_permission()
	{

		$data = $_POST;

		$ex_permission = explode(' ', $data['per_date']);
		$insert_values = array(
			"emp_id" => $data['emp_name'],
			"permission_date" => $ex_permission[0],
			"permission_time" => $ex_permission[1],
			"permission_date_log" => $data['per_date'],
			"date_log" => date('Y-m-d H:i:s'),
		);
		$result = $this->crud_operations->insertCommon("permission_master", $insert_values);

		$this->db->select('name');
		$this->db->where('emp_id', $data['emp_name']);
		$emp_query = $this->db->get('employee_master');
		$employee_name = ($emp_query->num_rows() > 0) ? $emp_query->row()->name : 'Employee';

		$date_obj = new DateTime($ex_permission[0]);
		$formatted_date = $date_obj->format('d-m-Y');

		$formatted_time = '';
		if (isset($ex_permission[1])) {
			$time_obj = new DateTime($ex_permission[0] . ' ' . $ex_permission[1]);
			$formatted_time = $time_obj->format('h:i A');
			$formatted_date .= ' ' . $formatted_time;
		}

		$notification_data = [
			'type_id' => 1,
			'vars' => [
				'1' => $employee_name,
				'2' => $formatted_date
			],
			'created_by' => $this->session->userdata('emp_id')
		];

		$this->Notification_model->processNotification($notification_data);

		//redirect_back();
		//redirect("Admin/employee/");
	}


	public function attendance()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');

		$page_data['page_name']  = 'Attendance Master';
		$page_data['page_title'] = 'Attendance Master';
		$page_data['active_menu'] = 'Attendance Master';

		$page_data['role'] = ucfirst($this->session->userdata('role'));

		//$month=date("m");
		$month = 2;
		//$page_data['list_employee']=$this->Admin_modal->list_employee(); 
		//$page_data['list_department']=$this->Admin_modal->list_department();
		//$page_data['list_plant']=$this->Admin_modal->list_plant();
		//	$page_data['list_employee']=$this->Admin_modal->list_employee();

		//print_r($page_data['list_attendance']);
		$page_data['list_departments'] = $this->Common_modal->department_master();
		$page_data['list_employees'] = $this->Common_modal->list_employee();
		$page_data['site_master'] = $this->Common_modal->site_master();
		$page_data['years'] = $this->Common_modal->get_years();
		$this->load->view(ucfirst($this->session->userdata('role')) . '/Employee/Attendance', $page_data);
	}


	public function holiday()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');

		$data = $_POST;
		$page_data['page_name']  = 'Holiday';
		$page_data['page_title'] = 'Holiday';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['list_employee'] = $this->Admin_modal->list_employee();
		$this->load->view(ucfirst($this->session->userdata('role')) . '/Employee/Holiday', $page_data);
	}

	public function holiday_master()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');

		$data = $_POST;
		$page_data['page_name']  = 'Holiday Master';
		$page_data['page_title'] = 'Holiday Master';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['list_holiday'] = $this->Admin_modal->list_holiday();
		$this->load->view(ucfirst($this->session->userdata('role')) . '/Employee/Holiday_master', $page_data);
	}


	public function salary()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');

		$page_data['page_name']  = 'Employee Salary Report';
		$page_data['page_title'] = 'Employee Salary Report';
		$page_data['active_menu'] = 'Attendance Master';

		$page_data['role'] = ucfirst($this->session->userdata('role'));

		//$month=date("m");
		$month = 2;
		//$page_data['list_employee']=$this->Admin_modal->list_employee(); 
		//$page_data['list_department']=$this->Admin_modal->list_department();
		//$page_data['list_plant']=$this->Admin_modal->list_plant();
		//	$page_data['list_employee']=$this->Admin_modal->list_employee();

		//print_r($page_data['list_attendance']);
		$page_data['list_departments'] = $this->Common_modal->department_master();
        $page_data['years'] = $this->Common_modal->get_years();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Employee/salary', $page_data);
	}

	public function advance()
	{
		//print_r($_SESSION);
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');


		$page_data['page_name']  = 'Employee Advance Master';
		$page_data['page_title'] = 'Employee Advance Master';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));

		$page_data['list_employee'] = $this->Admin_modal->list_employee($this->session->userdata('branch_id'));
		$page_data['list_advances'] = $this->Admin_modal->list_advances();
		$this->load->view(ucfirst($this->session->userdata('role')) . '/Employee/advance', $page_data);
	}

	public function add_advance()
	{

		$data = $_POST;

		$ex_permission = explode(' ', $data['per_date']);
		$insert_values = array(
			"emp_id" => $data['emp_name'],
			"amount" => $data['adv_amount'],
			"remarks" => $data['adv_remarks'],
			"adv_date" => $data['adv_date'],
			"date_log" => date('Y-m-d H:i:s'),
		);
		$result = $this->crud_operations->insertCommon("advance_master", $insert_values);


		//redirect_back();
		//redirect("Admin/employee/");
	}

	public function orb()
	{
		//print_r($_SESSION);
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');


		$page_data['page_name']  = 'Employee ORB Master';
		$page_data['page_title'] = 'Employee ORB Master';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));

		$page_data['list_employee'] = $this->Admin_modal->list_employee($this->session->userdata('branch_id'));
		$page_data['list_orbs'] = $this->Admin_modal->list_orbs();
		$this->load->view(ucfirst($this->session->userdata('role')) . '/Employee/orb', $page_data);
	}

	public function add_orb()
	{

		$data = $_POST;

		$ex_permission = explode(' ', $data['per_date']);
		$insert_values = array(
			"emp_id" => $data['emp_name'],
			"amount" => $data['adv_amount'],
			"remarks" => $data['adv_remarks'],
			"orb_date" => $data['adv_date'],
			"date_log" => date('Y-m-d H:i:s'),
		);
		$result = $this->crud_operations->insertCommon("orb_master", $insert_values);


		//redirect_back();
		//redirect("Admin/employee/");
	}

	public function update_esi()
	{

		$data = $_POST;

		$this->db->select('t1.*');
		$this->db->from('salary_slips as t1');
		$this->db->where(array("t1.emp_id" => $data['emp_id'], "t1.month" => $data['month'], "t1.year" => $data['year']));
		$salary_check = $this->db->get()->row_array();

		if ($salary_check == "") {
			$insert_values = array(
				"emp_id" => $data['emp_id'],
				"month" => $data['month'],
				"year" => $data['year'],
				"emp_esi" => $data['emp_esi'],
				"emp_pf" => $data['emp_pf'],
				"empy_esi" => $data['employer_esi'],
				"empy_pf" => $data['employer_pf'],
				"created_at" => date('Y-m-d H:i:s'),
			);
			$result = $this->crud_operations->insertCommon("salary_slips", $insert_values);
		} else {
			$update_values = array(
				"emp_esi" => $data['emp_esi'],
				"emp_pf" => $data['emp_pf'],
				"empy_esi" => $data['employer_esi'],
				"empy_pf" => $data['employer_pf'],
				"created_at" => date('Y-m-d H:i:s'),
			);
			$result = $this->crud_operations->updateCommon("salary_slips", $update_values, array("emp_id" => $data['emp_id'], "month" => $data['month'], "year" => $data['year']));
		}

		echo json_encode(array("status" => true));
	}

	public function add_attendance()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');

		$page_data['page_name']  = 'Add Attendance';
		$page_data['page_title'] = 'Add Attendance';
		$page_data['active_menu'] = 'Customer';

		$page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['list_employee'] = $this->Admin_modal->list_employee();

		$this->load->view(ucfirst($this->session->userdata('role')) . '/Employee/add_attendance', $page_data);
	}

	public function store_attendance()
	{
		if ($this->session->userdata('role') != 'admin')
			redirect(base_url(), 'refresh');

		$emp_id   = $this->input->post('emp_id');
		$date     = $this->input->post('date');
		$in_time  = $this->input->post('in_time');
		$out_time = $this->input->post('out_time');

		if (strtotime($date) > strtotime(date('Y-m-d'))) {
			echo json_encode([
				'status'  => 'error',
				'message' => 'Attendance cannot be added for a future date'
			]);
			return;
		}

		// Check if attendance already exists for this employee on this date with status 0
		$this->db->select('sno');
		$this->db->from('attendance');
		$this->db->where('emp_id', $emp_id);
		$this->db->where('date', $date);
		$this->db->where('status', 0);
		$existing_attendance = $this->db->get()->row_array();

		if ($existing_attendance) {
			// Attendance already exists
			echo json_encode(array(
				'status' => 'error',
				'message' => 'Attendance already exists for this employee on ' . date('d-M-Y', strtotime($date))
			));
			return;
		}

		// Insert new attendance record
		$data = array(
			'emp_id'     => $emp_id,
			'date'       => $date,
			'in_time'    => $in_time,
			'out_time'   => $out_time,
			'date_log'   => date('Y-m-d H:i:s'),
			'status'     => 0,
			'permission' => 0
		);

		$this->db->insert('attendance', $data);

		if ($this->db->affected_rows() > 0) {
			$this->session->set_flashdata('not', 'Attendance added successfully!');
			echo json_encode(array(
				'status' => 'success',
				'message' => 'Attendance added successfully!'
			));
		} else {
			echo json_encode(array(
				'status' => 'error',
				'message' => 'Failed to add attendance. Please try again.'
			));
		}
	}
}
