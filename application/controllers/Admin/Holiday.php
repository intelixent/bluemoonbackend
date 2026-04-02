<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Holiday extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Holiday_model');
        $this->load->library('Crud_operations');
        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }

    public function index()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');


		$page_data['page_name']  = 'Holiday Master';
        $page_data['page_title'] = 'Holiday Master';
        $page_data['active_menu'] = 'Customer';

        $page_data['role'] = ucfirst($this->session->userdata('role'));
		$page_data['list_holiday']=$this->Holiday_model->list_holiday();

        $this->load->view(ucfirst($this->session->userdata('role')) . '/Holiday/master', $page_data);
    }

    public function add_holiday()
    {

        $data = $_POST;

        $insert_values = array(
            "date" => $data['holiday_date'],
            "desc" => $data['holiday_desc'],
            "short" => $data['holiday_short'],
            "date_log" => date('Y-m-d H:i:s'),
        );
        $result = $this->crud_operations->insertCommon("holiday_settings", $insert_values);


        redirect("Admin/Holiday/");
    }

    public function get_holiday_data()
    {
        $data = $_POST;
        $sno = $data['sno'];

        $holiday_data = $this->Holiday_model->holiday_details($sno);
        $page_data['holiday_details'] = $holiday_data;
        $page_data['sno'] = $sno;

        $html_c = $this->load->view(ucfirst($this->session->userdata('role')) . '/Holiday/update', $page_data, true);

        echo $html_c;
    }

    public function update_holiday($sno = "")
    {
        $data = $_POST;

        $update_values = array(
            "date" => $data['holiday_date'],
            "desc" => $data['holiday_desc'],
            "short" => $data['holiday_short'],
        );
        $result = $this->crud_operations->updateCommon("holiday_settings", $update_values, array("sno" => $sno));

        redirect("Admin/Holiday");
    }

    public function holiday_delete()
    {
        $data = $_POST;

        $this->db->where('sno', $data['sno']);
        $table_name = "holiday_settings";

        $this->db->delete($table_name);

        $this->session->set_flashdata('not', 'Deleted Succesfully');
        echo json_encode(array("status" => "true"));
    }
}
