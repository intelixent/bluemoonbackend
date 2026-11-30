<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Office extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Office_model');
        $this->load->library('Crud_operations');
        $this->load->model('pagination_model');
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }

    public function index()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');


        $page_data['page_name']  = 'Office Expense Master';
        $page_data['page_title'] = 'Office Expense Master';
        $page_data['active_menu'] = 'Office';

        $page_data['role'] = ucfirst($this->session->userdata('role'));
        $page_data['expense_categorys'] = $this->Office_model->expense_category();

        $this->load->view(ucfirst($this->session->userdata('role')) . '/Office/master', $page_data);
    }

    public function get_expense()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $page_data['role'] = ucfirst($this->session->userdata('role'));

        if (isset($_GET['from_date'])) {
            $filter['from_date'] = $_GET['from_date'];
            $page_data['from_date'] = $_GET['from_date'];
        } else {
            $filter['from_date'] = date('Y-m-d');
            $page_data['from_date'] = date('Y-m-d');
        }
        if (isset($_GET['to_date'])) {
            $filter['to_date'] = $_GET['to_date'];
            $page_data['to_date'] = $_GET['to_date'];
        } else {
            $filter['to_date'] = date('Y-m-d');
            $page_data['to_date'] = date('Y-m-d');
        }

        if (isset($_GET['category'])) {
            $filter['category'] = $_GET['category'];
            $page_data['category'] = $_GET['category']; // Add this line
        }

        $page_data['list_expenses'] = $this->Office_model->list_expenses($filter);

        $this->load->view(ucfirst($this->session->userdata('role')) . '/Office/list', $page_data);
    }

    public function category()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');
        $page_data['page_name']  = 'Office Expense Category Master';
        $page_data['page_title'] = 'Office Expense Category Master';
        $page_data['active_menu'] = 'Customer';

        $page_data['role'] = ucfirst($this->session->userdata('role'));
        $page_data['expense_categorys'] = $this->Office_model->expense_category();

        $this->load->view(ucfirst($this->session->userdata('role')) . '/Office/category', $page_data);
    }

    public function expense_category()
    {
        $data = $_POST;

        $insert_values = array(
            "name" => $data['cat_name'],
        );
        $result = $this->crud_operations->insertCommon("office_expense_type", $insert_values);

        redirect_back();
    }

    public function expense_category_update_form()
    {
        $data = $_POST;
        $page_data['id'] = $data['id'];

        $page_data['expense_category_details'] = $this->Office_model->expense_category_details($data['id']);
        $html_content = $this->load->view('Admin/Office/category_update', $page_data, true);
        echo $html_content;
    }

    public function expense_add()
    {
        $data = $_POST;

        $page_data['expense_categorys'] = $this->Office_model->expense_category();

        $html_c = $this->load->view(ucfirst($this->session->userdata('role')) . '/Office/add', $page_data, true);

        echo $html_c;
    }

    public function add_expense()
    {
        if ($_FILES['exp_file']['name'] == "") {
            $file_name = "";
        } else {
            $file_name = $this->uploadfile('exp_file');
        }

        $data = array(
            'date' => $this->input->post('exp_date'),
            'expense_name' => $this->input->post('exp_name'),
            'expense_amount' => $this->input->post('exp_amount'),
            'expense_description' => $this->input->post('exp_desc'),
            'expense_cat' => $this->input->post('exp_cat'),
            'attachment' => $file_name,
            'created_at' => date('Y-m-d H:i:s')
        );

        $this->Office_model->addexpense($data);

        // Send notification to MIS app
        $cat = $this->db->get_where('office_expense_type', array('id' => $data['expense_cat']))->row();
        $cat_name = $cat ? $cat->name : 'Office Expense';
        $this->load->model('Notification_model');
        $this->Notification_model->processNotification([
            'type_id' => 7,
            'vars' => [number_format($data['expense_amount'], 2), $cat_name, $data['expense_name'] . ' (' . $data['date'] . ')'],
            'created_by' => $this->session->userdata('emp_id') ?: 1
        ]);

        $this->session->set_flashdata('not', 'Expense Added Successfully');

        redirect('Admin/Office/');
    }

    public function get_expense_data()
    {
        $data = $_POST;
        $id = $data['id'];

        $page_data['expense_categorys'] = $this->Office_model->expense_category();

        $orb_data = $this->Office_model->orb_details($id);
        $page_data['expense_details'] = $orb_data;
        $page_data['id'] = $id;

        $html_c = $this->load->view(ucfirst($this->session->userdata('role')) . '/Office/update', $page_data, true);

        echo $html_c;
    }

    public function update_expense($id = "")
    {
        $data = $_POST;

        $update_values = array(
            'date' => $this->input->post('exp_date'),
            'expense_name' => $this->input->post('exp_name'),
            'expense_amount' => $this->input->post('exp_amount'),
            'expense_description' => $this->input->post('exp_desc'),
            'expense_cat' => $this->input->post('exp_cat'),
        );
        $result = $this->crud_operations->updateCommon("office_expense", $update_values, array("id" => $id));

        redirect("Admin/Orb");
    }

    public function expense_delete()
    {
        $data = $_POST;

        $this->db->where('id', $data['id']);
        $table_name = "office_expense";

        $this->db->delete($table_name);

        $this->session->set_flashdata('not', 'Deleted Succesfully');
        echo json_encode(array("status" => "true"));
    }

    private function uploadfile($name)
    {
        $config['upload_path'] = './assets/expense_image/';
        $config['allowed_types'] = '*';

        $this->load->library('upload', $config);
        $this->upload->do_upload($name);

        $data = $this->upload->data();

        return $data['file_name'];
    }
}
