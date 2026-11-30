<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Increment extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Increment_model');
        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }

    public function index()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $page_data['page_name']  = 'Employee Increment Master';
        $page_data['page_title'] = 'Employee Increment Master';
        $page_data['active_menu'] = 'Customer';

        $page_data['role'] = ucfirst($this->session->userdata('role'));
        $page_data['list_employee'] = $this->Increment_model->list_employee();
        $page_data['increment_years'] = $this->Increment_model->get_increment_years();

        $this->load->view(ucfirst($this->session->userdata('role')) . '/Increment/master', $page_data);
    }

    public function get_increment()
    {
        $data = $_POST;
        $page_data['emp_id'] = $data['emp_id'];

        $page_data['list_employee'] = $this->Increment_model->list_employee();
        $page_data['increments'] = $this->Increment_model->get_increments($page_data['emp_id']);

        $page_data['increment_years'] = $this->Increment_model->get_increment_years();

        $html_content = $this->load->view('Admin/Increment/list', $page_data, true);
        echo $html_content;
    }

    public function add_increment()
    {
        $data = $_POST;

        $insert_values = array(
            "start_month" => $data['start_month'],
            "start_year" => $data['start_year'],
            "end_month" => $data['end_month'],
            "end_year" => $data['end_year'],
            "emp_id" => $data['emp_name'],
            "amount" => $data['amount'],
            "remarks" => $data['remarks'],
            "date_log" => date('Y-m-d H:i:s'),
            "status" => 0
        );

        $insert_result = $this->Increment_model->insert_increment($insert_values);

        redirect("Admin/Increment/");
    }

    public function edit_increment()
    {
        if ($this->session->userdata('role') != 'admin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $data = $_POST;
        $increment_id = $data['increment_id'];

        if (empty($increment_id)) {
            echo json_encode(['success' => false, 'message' => 'Invalid increment ID']);
            return;
        }

        $increment = $this->Increment_model->get_increment_by_id($increment_id);

        if (!$increment) {
            echo json_encode(['success' => false, 'message' => 'Increment not found']);
            return;
        }

        $update_values = array(
            "start_month" => $data['start_month'],
            "start_year"  => $data['start_year'],
            "end_month"   => $data['end_month'],
            "end_year"    => $data['end_year'],
            "emp_id"      => $data['emp_name'],
            "amount"      => $data['amount'],
            "remarks"     => $data['remarks'],
        );

        $result = $this->Increment_model->update_increment($increment_id, $update_values);

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Increment updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update increment']);
        }
    }

    public function delete_increment()
    {
        if ($this->session->userdata('role') != 'admin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $increment_id = $this->input->post('increment_id');

        if (empty($increment_id)) {
            echo json_encode(['success' => false, 'message' => 'Invalid increment ID']);
            return;
        }

        $increment = $this->Increment_model->get_increment_by_id($increment_id);

        if (!$increment) {
            echo json_encode(['success' => false, 'message' => 'Increment not found']);
            return;
        }

        if ($increment['status'] != 0) {
            echo json_encode(['success' => false, 'message' => 'Cannot delete this increment. Status must be 0']);
            return;
        }

        $result = $this->Increment_model->delete_increment($increment_id);

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Increment deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete increment']);
        }
    }
}
