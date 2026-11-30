<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Orb extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Orb_model');
        $this->load->library('crud_operations');
        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }


    public function index()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');


        $page_data['page_name']  = 'Employee ORB Master';
        $page_data['page_title'] = 'Employee ORB Master';
        $page_data['active_menu'] = 'Customer';

        $page_data['role'] = ucfirst($this->session->userdata('role'));

        $page_data['list_employee'] = $this->Orb_model->list_employee();

        $this->load->view(ucfirst($this->session->userdata('role')) . '/Orb/master', $page_data);
    }

    public function get_orb()
    {
        $data = $_POST;
        $page_data['emp_id'] = $data['emp_id'];
        $page_data['from_date'] = $data['from_date'];
        $page_data['to_date'] = $data['to_date'];

        $page_data['list_employee'] = $this->Orb_model->list_employee();
        $page_data['list_orbs'] = $this->Orb_model->get_orbs($page_data['emp_id'], $page_data['from_date'], $page_data['to_date']);

        $html_content = $this->load->view('Admin/Orb/list', $page_data, true);
        echo $html_content;
    }

    public function add_orb()
    {

        $data = $_POST;

      //  $ex_permission = explode(' ', $data['per_date']);
        $insert_values = array(
            "emp_id" => $data['emp_name'],
            "amount" => $data['adv_amount'],
            "remarks" => $data['adv_remarks'],
            "orb_date" => $data['adv_date'],
            "date_log" => date('Y-m-d H:i:s'),
        );
        $result = $this->crud_operations->insertCommon("orb_master", $insert_values);

        // Send notification to MIS app
        $emp = $this->db->get_where('employee_master', array('emp_id' => $data['emp_name']))->row();
        $emp_name = $emp ? $emp->name : 'Employee #' . $data['emp_name'];
        $this->load->model('Notification_model');
        $this->Notification_model->processNotification([
            'type_id' => 9,
            'vars' => [number_format($data['adv_amount'], 2), $emp_name, $data['adv_date']],
            'created_by' => $this->session->userdata('emp_id') ?: 1
        ]);

        echo "ok";

        //redirect("Admin/Orb/");
    }

    public function get_orb_data()
    {
        $data = $_POST;
        $sno = $data['sno'];

        $page_data['list_employee'] = $this->Orb_model->list_employee();

        $orb_data = $this->Orb_model->orb_details($sno);
        $page_data['orb_details'] = $orb_data;
        $page_data['sno'] = $sno;

        $html_c = $this->load->view(ucfirst($this->session->userdata('role')) . '/Orb/update', $page_data, true);

        echo $html_c;
    }

    public function update_orb($sno = "")
    {
        $data = $_POST;

        $update_values = array(
            "emp_id" => $data['emp_name'],
            "amount" => $data['adv_amount'],
            "remarks" => $data['adv_remarks'],
            "orb_date" => $data['adv_date'],
        );
        $result = $this->crud_operations->updateCommon("orb_master", $update_values, array("sno" => $sno));

        redirect("Admin/Orb");
    }

    public function orb_delete()
    {
        $data = $_POST;

        $this->db->where('sno', $data['sno']);
        $table_name = "orb_master";

        $this->db->delete($table_name);

        $this->session->set_flashdata('not', 'Deleted Succesfully');
        echo json_encode(array("status" => "true"));
    }
}
