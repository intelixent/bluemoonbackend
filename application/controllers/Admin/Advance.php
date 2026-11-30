<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Advance extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Advance_model');
        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }


    public function index()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');


        $page_data['page_name']  = 'Employee Advance Master';
        $page_data['page_title'] = 'Employee Advance Master';
        $page_data['active_menu'] = 'Customer';

        $page_data['role'] = ucfirst($this->session->userdata('role'));
        $page_data['list_employee'] = $this->Advance_model->list_employee();

        $this->load->view(ucfirst($this->session->userdata('role')) . '/Advance/master', $page_data);
    }

    public function get_advance()
    {
        $data = $_POST;
        $page_data['emp_id'] = $data['emp_id'];
        $page_data['from_date'] = $data['from_date'];
        $page_data['to_date'] = $data['to_date'];

        $page_data['list_employee'] = $this->Advance_model->list_employee();
        $page_data['list_advances'] = $this->Advance_model->get_advances($page_data['emp_id'], $page_data['from_date'], $page_data['to_date']);

        $html_content = $this->load->view('Admin/Advance/list', $page_data, true);
        echo $html_content;
    }

    public function add_advance()
    {
        $data = $_POST;

        $insert_values = array(
            "emp_id" => $data['emp_name'],
            "amount" => $data['adv_amount'],
            "remarks" => $data['adv_remarks'],
            "adv_date" => $data['adv_date'],
            "date_log" => date('Y-m-d H:i:s'),
        );

        $insert_result = $this->Advance_model->insert_advance($insert_values);

        // Send notification to MIS app
        $emp = $this->db->get_where('employee_master', array('emp_id' => $data['emp_name']))->row();
        $emp_name = $emp ? $emp->name : 'Employee #' . $data['emp_name'];
        $this->load->model('Notification_model');
        $this->Notification_model->processNotification([
            'type_id' => 5,
            'vars' => [number_format($data['adv_amount'], 2), $emp_name, $data['adv_date']],
            'created_by' => $this->session->userdata('emp_id') ?: 1
        ]);

        // Return JSON response instead of redirect for AJAX
        echo json_encode(array("status" => "true", "message" => "Advance added successfully"));
    }

    public function adv_delete()
    {
        $data = $_POST;

        $this->db->where('sno', $data['sno']);
        $table_name = "advance_master";

        $this->db->delete($table_name);

        $this->session->set_flashdata('not', 'Deleted Succesfully');
        echo json_encode(array("status" => "true"));
    }

    public function approve_advance()
    {
        $data = $_POST;

        $update_data = array(
            'amount' => $data['approve_adv_amount'],
            'adv_date' => $data['approve_adv_date'],
            'status' => 1, // 1 = Approved
            'approved_date' => date('Y-m-d H:i:s')
        );

        $this->db->where('sno', $data['approve_sno']);
        $this->db->update('advance_master', $update_data);

        echo json_encode(array("status" => "true", "message" => "Advance approved successfully"));
    }

    public function decline_advance()
    {
        $data = $_POST;

        $update_data = array(
            'status' => 3, // 3 = Declined
            'declined_date' => date('Y-m-d H:i:s')
        );

        $this->db->where('sno', $data['sno']);
        $this->db->update('advance_master', $update_data);

        echo json_encode(array("status" => "true", "message" => "Advance declined successfully"));
    }
}
