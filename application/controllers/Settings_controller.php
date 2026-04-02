<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Settings_controller extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->model('Admin_modal');


		$this->load->library('Crud_operations');
		$this->load->model('pagination_model');
		/*cache control*/
		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
		$this->output->set_header('Pragma: no-cache');
	}

	public function site_insert()
	{
		//print_r($_POST);
		$data = $_POST;


		$insert_values = array(
			"site_code" => $data['site_code'],
			"site_name" => $data['site_name'],
			"site_location" => $data['site_loc'],
		);
		$result = $this->crud_operations->insertCommon("site_master", $insert_values);

		redirect_back();
	}

	public function site_update_form()
	{
		$data = $_POST;
		$page_data['site_id'] = $data['site_id'];

		$page_data['site_details'] = $this->Common_modal->site_details($data['site_id']);
		$html_content = $this->load->view('Ajax_page/up_site_form', $page_data, true);
		//print_r($page_data['site_details']);
		echo $html_content;
	}

	public function site_update()
	{
		$data = $_POST;
		$update_values = array(
			"site_code" => $data['site_code'],
			"site_name" => $data['site_name'],
			"site_location" => $data['site_loc'],
		);
		$result = $this->crud_operations->updateCommon("site_master", $update_values, array("site_id" => $data['site_id']));

		redirect_back();
	}

	public function zone_insert()
	{
		//print_r($_POST);
		$data = $_POST;


		$insert_values = array(
			"zone_name" => $data['site_name'],

		);
		$result = $this->crud_operations->insertCommon("zone_master", $insert_values);

		redirect_back();
	}

	public function zone_update_form()
	{
		$data = $_POST;
		$page_data['zone_id'] = $data['zone_id'];

		$page_data['zone_details'] = $this->Common_modal->zone_details($data['zone_id']);
		$html_content = $this->load->view('Ajax_page/up_zone_form', $page_data, true);
		//print_r($page_data['site_details']);
		echo $html_content;
	}

	public function zone_update()
	{
		$data = $_POST;
		$update_values = array(
			"zone_name" => $data['zone_name'],

		);
		$result = $this->crud_operations->updateCommon("zone_master", $update_values, array("id" => $data['zone_id']));

		redirect_back();
	}

	public function designation_insert()
	{
		//print_r($_POST);
		$data = $_POST;


		$insert_values = array(
			"des_name" => $data['des_name'],

		);
		$result = $this->crud_operations->insertCommon("designation", $insert_values);

		redirect_back();
	}

	public function designation_update_form()
	{
		$data = $_POST;
		$page_data['des_id'] = $data['des_id'];

		$page_data['des_details'] = $this->Common_modal->des_details($data['des_id']);
		$html_content = $this->load->view('Ajax_page/up_des_form', $page_data, true);
		//print_r($page_data['site_details']);
		echo $html_content;
	}

	public function designation_update()
	{
		$data = $_POST;
		$update_values = array(
			"des_name" => $data['des_name'],
		);
		$result = $this->crud_operations->updateCommon("designation", $update_values, array("des_id" => $data['des_id']));

		redirect_back();
	}

	public function department_insert()
	{
		//print_r($_POST);
		$data = $_POST;


		$insert_values = array(
			"dep_name" => $data['dep_name'],

		);
		$result = $this->crud_operations->insertCommon("department", $insert_values);

		redirect_back();
	}

	public function department_update_form()
	{
		$data = $_POST;
		$page_data['dep_id'] = $data['dep_id'];

		$page_data['dep_details'] = $this->Common_modal->dep_details($data['dep_id']);
		$html_content = $this->load->view('Ajax_page/up_dep_form', $page_data, true);
		//print_r($page_data['site_details']);
		echo $html_content;
	}

	public function department_update()
	{
		$data = $_POST;
		$update_values = array(
			"dep_name" => $data['dep_name'],
		);
		$result = $this->crud_operations->updateCommon("department", $update_values, array("sno" => $data['dep_id']));

		redirect_back();
	}

	public function city_insert()
	{
		//print_r($_POST);
		$data = $_POST;
		$insert_values = array(
			"city_name" => $data['city_name'],
		);
		$result = $this->crud_operations->insertCommon("city_master", $insert_values);
		redirect_back();
	}

	public function city_update_form()
	{
		$data = $_POST;
		$page_data['city_id'] = $data['city_id'];
		$page_data['city_details'] = $this->Common_modal->city_details($data['city_id']);
		$html_content = $this->load->view('Ajax_page/up_city_form', $page_data, true);
		//print_r($page_data['site_details']);
		echo $html_content;
	}

	public function city_update()
	{
		$data = $_POST;
		$update_values = array(
			"city_name" => $data['city_name'],
		);
		$result = $this->crud_operations->updateCommon("city_master", $update_values, array("city_code" => $data['city_id']));
		redirect_back();
	}

	public function district_insert()
	{
		//print_r($_POST);
		$data = $_POST;
		$insert_values = array(
			"dist_name" => $data['dist_name'],
		);
		$result = $this->crud_operations->insertCommon("district_master", $insert_values);
		redirect_back();
	}

	public function district_update_form()
	{
		$data = $_POST;
		$page_data['dis_id'] = $data['dis_id'];
		$page_data['district_details'] = $this->Common_modal->district_details($data['dis_id']);
		$html_content = $this->load->view('Ajax_page/up_district_form', $page_data, true);
		//print_r($page_data['site_details']);
		echo $html_content;
	}

	public function district_update()
	{
		$data = $_POST;
		$update_values = array(
			"dist_name" => $data['dist_name'],
		);
		$result = $this->crud_operations->updateCommon("district_master", $update_values, array("dist_code" => $data['dis_id']));
		redirect_back();
	}

	public function state_insert()
	{
		//print_r($_POST);
		$data = $_POST;
		$insert_values = array(
			"state_name" => $data['state_name'],
		);
		$result = $this->crud_operations->insertCommon("state_master", $insert_values);
		redirect_back();
	}

	public function state_update_form()
	{
		$data = $_POST;
		$page_data['state_id'] = $data['state_id'];
		$page_data['state_details'] = $this->Common_modal->state_details($data['state_id']);
		$html_content = $this->load->view('Ajax_page/up_state_form', $page_data, true);
		//print_r($page_data['site_details']);
		echo $html_content;
	}

	public function state_update()
	{
		$data = $_POST;
		$update_values = array(
			"state_name" => $data['state_name'],
		);
		$result = $this->crud_operations->updateCommon("state_master", $update_values, array("state_code" => $data['state_id']));
		redirect_back();
	}

	public function expense_category()
	{
		//print_r($_POST);
		$data = $_POST;


		$insert_values = array(
			"type_name" => $data['cat_name'],

		);
		$result = $this->crud_operations->insertCommon("expense_type", $insert_values);

		redirect_back();
	}

	public function expense_category_update_form()
	{
		$data = $_POST;
		$page_data['exp_cat_id'] = $data['exp_cat_id'];

		$page_data['expense_category_details'] = $this->Common_modal->expense_category_details($data['exp_cat_id']);
		$html_content = $this->load->view('Ajax_page/up_exp_cat_form', $page_data, true);
		//print_r($page_data['site_details']);
		echo $html_content;
	}

	public function expense_category_update()
	{
		$data = $_POST;
		$update_values = array(
			"type_name" => $data['cat_name'],

		);
		$result = $this->crud_operations->updateCommon("expense_type", $update_values, array("type_id" => $data['exp_cat_id']));

		redirect_back();
	}

	public function treatment_insert()
	{
		//print_r($_POST);
		$data = $_POST;


		$insert_values = array(
			"name" => $data['treatment_name'],
			"category" => $data['treatment_category'],
		);
		$result = $this->crud_operations->insertCommon("treatments", $insert_values);

		redirect_back();
	}

	public function treatment_update_form()
	{
		$data = $_POST;
		$page_data['treatment_id'] = $data['treatment_id'];

		$page_data['treatment_details'] = $this->Common_modal->treatment_details($data['treatment_id']);
		$page_data['categories'] = $this->Common_modal->settings_treatments_categories();
		$html_content = $this->load->view('Ajax_page/up_treatment_form', $page_data, true);
		//print_r($page_data['site_details']);
		echo $html_content;
	}

	public function treatment_update()
	{
		$data = $_POST;
		$update_values = array(
			"name" => $data['treatment_name'],
			"category" => $data['treatment_category'],
		);
		$result = $this->crud_operations->updateCommon("treatments", $update_values, array("sno" => $data['treatment_id']));

		redirect_back();
	}

	public function treatment_category_insert()
	{
		//print_r($_POST);
		$data = $_POST;
		$insert_values = array(
			"name" => $data['category_name'],
		);
		$result = $this->crud_operations->insertCommon("treatments_category", $insert_values);
		redirect_back();
	}

	public function treatment_category_update_form()
	{
		$data = $_POST;
		$page_data['category_id'] = $data['category_id'];
		$page_data['treatment_category_details'] = $this->Common_modal->treatment_category_details($data['category_id']);
		$html_content = $this->load->view('Ajax_page/up_treatment_category_form', $page_data, true);
		//print_r($page_data['site_details']);
		echo $html_content;
	}

	public function treatment_category_update()
	{
		$data = $_POST;
		$update_values = array(
			"name" => $data['category_name'],
		);
		$result = $this->crud_operations->updateCommon("treatments_category", $update_values, array("sno" => $data['category_id']));
		redirect_back();
	}
}
