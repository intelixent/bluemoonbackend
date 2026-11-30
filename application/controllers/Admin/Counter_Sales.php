<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Counter_Sales extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Admin_modal');
        $this->load->model('Common_modal');
        $this->load->model('Counter_sales_model');
        $this->load->library('Crud_operations');
        $this->load->model('pagination_model');
        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }

    public function treatment_master()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');


        $page_data['page_name']  = 'Counter Sales Treatment Master';
        $page_data['page_title'] = 'Counter Sales Treatment Master';
        $page_data['active_menu'] = 'Customer';

        $page_data['role'] = ucfirst($this->session->userdata('role'));
        $page_data['treatments'] = $this->Counter_sales_model->get_treatments();

        $this->load->view(ucfirst($this->session->userdata('role')) . '/Counter_Sales/treatment_master', $page_data);
    }

    public function treatment_add()
    {
        $page_data['categories'] = $this->Counter_sales_model->get_treatment_categories();

        $html_c = $this->load->view('Admin/Counter_Sales/treatment_add', $page_data, true);

        echo $html_c;
    }

    public function treatment_save()
    {
        $data = $_POST;

        $insert_values = array(
            "treatment_category_id" => $data['treatment_category_id'],
            "name" => $data['name'],
            "created_by" => $this->session->userdata('emp_id'),
            "created_at" => date('Y-m-d H:i:s'),
        );
        $result = $this->crud_operations->insertCommon("counter_sales_treatment", $insert_values);

        redirect_back();
    }

    public function treatment_edit()
    {
        $page_data['id'] = $this->input->post('id');

        $page_data['treatment'] = $this->Counter_sales_model->get_treatment_details($page_data['id']);

        $page_data['categories'] = $this->Counter_sales_model->get_treatment_categories();

        $html_c = $this->load->view('Admin/Counter_Sales/treatment_edit', $page_data, true);

        echo $html_c;
    }

    public function treatment_update()
    {
        $data = $_POST;
        $treatment_id = !empty($data['treatment_id']) ? $data['treatment_id'] : (!empty($data['id']) ? $data['id'] : null);
        $update_values = array(
            "treatment_category_id" => $data['treatment_category_id'],
            "name" => $data['name'],
        );
        $result = $this->crud_operations->updateCommon("counter_sales_treatment", $update_values, array("id" => $treatment_id));
        $this->session->set_flashdata('not', 'Treatment updated successfully');

        redirect_back();
    }

    public function treatment_delete()
    {
        $data = $_POST;

        $this->db->where('id', $data['id']);
        $table_name = "counter_sales_treatment";

        $this->db->delete($table_name);

        $this->session->set_flashdata('not', 'Deleted Successfully');
        echo json_encode(array("status" => "true"));
    }

    public function treatment_category_master()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');


        $page_data['page_name']  = 'Counter Sales Treatment Category Master';
        $page_data['page_title'] = 'Counter Sales Treatment Category Master';
        $page_data['active_menu'] = 'Customer';

        $page_data['role'] = ucfirst($this->session->userdata('role'));
        $page_data['treatments'] = $this->Counter_sales_model->get_treatment_categories();

        $this->load->view(ucfirst($this->session->userdata('role')) . '/Counter_Sales/treatment_category_master', $page_data);
    }

    public function treatment_category_add()
    {
        $page_data['categories'] = $this->Counter_sales_model->get_treatment_categories();

        $html_c = $this->load->view('Admin/Counter_Sales/treatment_category_add', $page_data, true);

        echo $html_c;
    }

    public function treatment_category_save()
    {
        $data = $_POST;

        $insert_values = array(
            "name" => $data['name'],
            "created_by" => $this->session->userdata('emp_id'),
            "created_at" => date('Y-m-d H:i:s'),
        );
        $result = $this->crud_operations->insertCommon("counter_sales_treatment_category", $insert_values);

        redirect_back();
    }

    public function treatment_category_edit()
    {
        $page_data['id'] = $this->input->post('id');

        $page_data['treatment'] = $this->Counter_sales_model->get_treatment_category_details($page_data['id']);

        $html_c = $this->load->view('Admin/Counter_Sales/treatment_category_edit', $page_data, true);

        echo $html_c;
    }

    public function treatment_category_update()
    {
        $data = $_POST;
        $update_values = array(
            "name" => $data['name'],
        );
        $result = $this->crud_operations->updateCommon("counter_sales_treatment_category", $update_values, array("id" => $data['treatment_category_id']));

        redirect_back();
    }

    public function treatment_category_delete()
    {
        $data = $_POST;

        $this->db->where('id', $data['id']);
        $table_name = "counter_sales_treatment_category";

        $this->db->delete($table_name);

        $this->session->set_flashdata('not', 'Deleted Successfully');
        echo json_encode(array("status" => "true"));
    }

    public function treatment_mapping_master()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $page_data['page_name']  = 'Counter Sales Treatment Mapping Master';
        $page_data['page_title'] = 'Counter Sales Treatment Mapping Master';
        $page_data['active_menu'] = 'Customer';

        $page_data['role'] = ucfirst($this->session->userdata('role'));
        $page_data['mapping'] = $this->Counter_sales_model->get_treatment_mapping();

        $this->load->view(ucfirst($this->session->userdata('role')) . '/Counter_Sales/treatment_mapping_master', $page_data);
    }

    public function add_treatment_mapping()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $page_data['page_name']  = 'Add Counter Sales Treatment Mapping';
        $page_data['page_title'] = 'Add Counter Sales Treatment Mapping';
        $page_data['active_menu'] = 'Customer';
        $page_data['role'] = ucfirst($this->session->userdata('role'));

        $page_data['sites'] = $this->Counter_sales_model->get_sites();
        $page_data['treatments'] = $this->Counter_sales_model->get_treatments();

        $this->load->view(ucfirst($this->session->userdata('role')) . '/Counter_Sales/treatment_mapping_add', $page_data);
    }

    public function check_site_mapping()
    {
        $site_id = $this->input->post('site_id');
        $existing = $this->Counter_sales_model->check_site_mapping($site_id);

        $response = [
            'exists' => $existing > 0,
            'count' => $existing
        ];

        echo json_encode($response);
    }

    public function save_treatment_mapping()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $site_id = $this->input->post('site_id');
        $treatment_ids = $this->input->post('treatment_ids');
        $amounts = $this->input->post('amounts');

        if (empty($site_id) || empty($treatment_ids) || empty($amounts)) {
            $this->session->set_flashdata('not', 'Missing required data');
            redirect(base_url('Admin/Counter_Sales/add_treatment_mapping'), 'refresh');
            return;
        }

        if (count($treatment_ids) < 1) {
            $this->session->set_flashdata('not', 'Please add at least one treatment');
            redirect(base_url('Admin/Counter_Sales/add_treatment_mapping'), 'refresh');
            return;
        }

        $this->Counter_sales_model->delete_site_mappings($site_id);
        $result = $this->Counter_sales_model->save_treatment_mapping($site_id, $treatment_ids, $amounts);

        if ($result) {
            $this->session->set_flashdata('not', 'Treatment mapping saved successfully');
        } else {
            $this->session->set_flashdata('not', 'Failed to save treatment mapping');
        }

        redirect(base_url('Admin/Counter_Sales/treatment_mapping_master'), 'refresh');
    }

    public function edit_treatment_mapping($id = null)
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        if ($id == null) {
            $this->session->set_flashdata('not', 'Invalid mapping ID');
            redirect(base_url('Admin/Counter_Sales/treatment_mapping_master'), 'refresh');
        }

        $mapping = $this->Counter_sales_model->get_treatment_mapping_by_id($id);
        if (!$mapping) {
            $this->session->set_flashdata('not', 'Invalid mapping ID');
            redirect(base_url('Admin/Counter_Sales/treatment_mapping_master'), 'refresh');
        }

        $page_data['page_name']  = 'Edit Counter Sales Treatment Mapping';
        $page_data['page_title'] = 'Edit Counter Sales Treatment Mapping';
        $page_data['active_menu'] = 'Customer';
        $page_data['role'] = ucfirst($this->session->userdata('role'));

        $page_data['mapping'] = $mapping;
        $page_data['site_name'] = $this->Counter_sales_model->get_site_name($mapping['site_id']);
        $page_data['treatments'] = $this->Counter_sales_model->get_treatments();
        $page_data['treatment_details'] = $this->Counter_sales_model->get_treatment_mapping_details($id);

        $this->load->view(ucfirst($this->session->userdata('role')) . '/Counter_Sales/treatment_mapping_edit', $page_data);
    }

    public function update_treatment_mapping()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $mapping_id = $this->input->post('mapping_id');
        $site_id = $this->input->post('site_id');
        $treatment_ids = $this->input->post('treatment_ids');
        $amounts = $this->input->post('amounts');

        if (empty($mapping_id) || empty($site_id) || empty($treatment_ids) || empty($amounts)) {
            $this->session->set_flashdata('not', 'Missing required data');
            redirect(base_url('Admin/Counter_Sales/edit_treatment_mapping/' . $mapping_id), 'refresh');
            return;
        }

        if (count($treatment_ids) < 1) {
            $this->session->set_flashdata('not', 'Please add at least one treatment');
            redirect(base_url('Admin/Counter_Sales/edit_treatment_mapping/' . $mapping_id), 'refresh');
            return;
        }

        $this->Counter_sales_model->delete_mapping_details($mapping_id);
        $result = $this->Counter_sales_model->update_treatment_mapping($mapping_id, $site_id, $treatment_ids, $amounts);

        if ($result) {
            $this->session->set_flashdata('not', 'Treatment mapping updated successfully');
        } else {
            $this->session->set_flashdata('not', 'Failed to update treatment mapping');
        }

        redirect(base_url('Admin/Counter_Sales/treatment_mapping_master'), 'refresh');
    }

    public function treatment_mapping_view()
    {
        $id = $this->input->post('id');

        $mapping = $this->Counter_sales_model->get_treatment_mapping_by_id($id);
        if (!$mapping) {
            echo "Invalid mapping ID";
            return;
        }

        $page_data['mapping'] = $mapping;
        $page_data['site_name'] = $this->Counter_sales_model->get_site_name($mapping['site_id']);
        $page_data['treatment_details'] = $this->Counter_sales_model->get_treatment_mapping_details($id);

        $html_c = $this->load->view('Admin/Counter_Sales/treatment_mapping_view', $page_data, true);
        echo $html_c;
    }

    public function treatment_mapping_delete()
    {
        $id = $this->input->post('id');

        if (empty($id)) {
            echo json_encode(['status' => false, 'message' => 'Invalid ID']);
            return;
        }

        $result = $this->Counter_sales_model->delete_treatment_mapping($id);

        if ($result) {
            $this->session->set_flashdata('not', 'Treatment mapping deleted successfully');
        } else {
            $this->session->set_flashdata('not', 'Failed to delete treatment mapping');
        }

        echo json_encode(['status' => true]);
    }
    
    // ── Daily Counter Sales ──────────────────────────────────────────────────

    public function daily_sales()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $page_data['page_name']   = 'Daily Counter Sales';
        $page_data['page_title']  = 'Daily Counter Sales';
        $page_data['active_menu'] = 'Site';
        $page_data['role']        = ucfirst($this->session->userdata('role'));
        $page_data['list_active_sites'] = $this->Common_modal->site_master();

        $this->load->view(ucfirst($this->session->userdata('role')) . '/Counter_Sales/daily_sales', $page_data);
    }

    public function get_daily_sales_table()
    {
        $site_id = $this->input->post('site_id');
        $date    = $this->input->post('date');

        if (empty($site_id) || empty($date)) {
            echo '<div class="alert alert-warning">Please select both Site and Date.</div>';
            return;
        }

        $page_data['site_id']            = $site_id;
        $page_data['date']               = $date;
        $page_data['site_name']          = $this->Counter_sales_model->get_site_name($site_id);
        $page_data['sales_items']        = $this->Counter_sales_model->get_daily_sales_details($site_id, $date);
        $page_data['mapped_treatments']  = $this->Counter_sales_model->get_site_mapped_treatments($site_id);

        $html = $this->load->view('Admin/Counter_Sales/daily_sales_table', $page_data, true);
        echo $html;
    }

    public function add_treatment_modal()
    {
        $site_id = $this->input->post('site_id');
        $page_data['mapped_treatments'] = $this->Counter_sales_model->get_site_mapped_treatments($site_id);

        $html = $this->load->view('Admin/Counter_Sales/daily_sales_treatment_add', $page_data, true);
        echo $html;
    }

    public function daily_sales_treatment_add()
    {
        $this->add_treatment_modal();
    }

    public function save_daily_sales()
    {
        $raw  = file_get_contents('php://input');
        $body = json_decode($raw, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($body)) {
            $site_id = isset($body['site_id']) ? $body['site_id'] : null;
            $date    = isset($body['date'])    ? $body['date']    : null;
            $items   = isset($body['items'])   ? $body['items']   : [];
        } else {
            $site_id = $this->input->post('site_id');
            $date    = $this->input->post('date');
            $items   = $this->input->post('items') ?: [];
        }

        if (empty($site_id) || empty($date)) {
            echo json_encode(['status' => 'error', 'message' => 'Site and Date are required.']);
            return;
        }

        $user_id = $this->session->userdata('emp_id') ?: 1;
        $result  = $this->Counter_sales_model->save_daily_sales($site_id, $date, $items, $user_id);

        if ($result) {
            // Send notification to MIS app
            $site = $this->db->get_where('site_master', ['site_id' => $site_id])->row();
            $site_name = $site ? $site->site_name : 'Site #' . $site_id;
            $emp = $this->db->get_where('employee_master', ['emp_id' => $user_id])->row();
            $emp_name = $emp ? $emp->name : 'Admin';
            $total_amount = 0;
            if (!empty($items)) {
                foreach ($items as $item) {
                    $total_amount += (float)(isset($item['amount']) ? $item['amount'] : 0);
                }
            }
            $this->load->model('Notification_model');
            $this->Notification_model->processNotification([
                'type_id' => 4,
                'vars' => [$site_name, $date, number_format($total_amount, 2), $emp_name],
                'created_by' => $user_id ?: 1
            ]);

            echo json_encode(['status' => 'success', 'message' => 'Daily counter sales saved successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to save daily counter sales.']);
        }
    }
}
