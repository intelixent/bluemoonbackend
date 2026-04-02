<?php
defined('BASEPATH') or exit('No direct script access allowed');

class PS_Settings extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('PS_model');
        $this->load->library('Crud_operations');
        $this->load->model('pagination_model');
        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }

    public function product()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $page_data['page_name']  = 'PS Product Master';
        $page_data['page_title'] = 'PS Product Master';
        $page_data['active_menu'] = 'Product';
        $page_data['role'] = ucfirst($this->session->userdata('role'));
        $page_data['products'] = $this->PS_model->get_products();
        $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Settings/Product/master', $page_data);
    }

    public function product_add()
    {
        $html_content = $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Settings/Product/add', '', true);
        echo $html_content;
    }

    public function product_store()
    {
        $data = $_POST;
        $emp_id = $this->session->userdata('emp_id');

        $insert_values = array(
            "name" => $data['name'],
            "hsn_code" => isset($data['hsn_code']) ? $data['hsn_code'] : '',
            "uom" => isset($data['uom']) ? $data['uom'] : '',
            "amount" => $data['amount'],
            "tax_percentage" => $data['tax_percentage'],
            "opening_stock" => $data['opening_stock'],
            "description" => isset($data['description']) ? $data['description'] : '',
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $emp_id,
            'status' => 0
        );

        $result = $this->crud_operations->insertCommon("ps_product_master", $insert_values);

        if ($result) {
            echo json_encode(array('status' => true, 'message' => 'Product added successfully'));
        } else {
            echo json_encode(array('status' => false, 'message' => 'Failed to add product'));
        }
    }

    public function product_details()
    {
        $data = $this->input->post();

        $this->db->select('*');
        $this->db->from('ps_product_master');
        $this->db->where('id', $data['id']);
        $product_detail = $this->db->get()->row_array();

        $page_data['product_detail'] = $product_detail;

        $html_content = $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Settings/Product/details', $page_data, true);
        echo $html_content;
    }

    public function product_edit()
    {
        $data = $this->input->post();

        $this->db->select('*');
        $this->db->from('ps_product_master');
        $this->db->where('id', $data['id']);
        $product_detail = $this->db->get()->row_array();

        $page_data['product_detail'] = $product_detail;

        $html_content = $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Settings/Product/edit', $page_data, true);
        echo $html_content;
    }

    public function product_update()
    {
        $data = $_POST;

        $update_values = array(
            "name" => $data['name'],
            "hsn_code" => isset($data['hsn_code']) ? $data['hsn_code'] : '',
            "uom" => isset($data['uom']) ? $data['uom'] : '',
            "amount" => $data['amount'],
            "tax_percentage" => $data['tax_percentage'],
            "opening_stock" => $data['opening_stock'],
            "description" => isset($data['description']) ? $data['description'] : '',
        );

        $result = $this->crud_operations->updateCommon("ps_product_master", $update_values, array("id" => $data['product_id']));

        if ($result) {
            echo json_encode(array('status' => true, 'message' => 'Product updated successfully'));
        } else {
            echo json_encode(array('status' => false, 'message' => 'Failed to update product'));
        }
    }

    public function customer()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $page_data['page_name']  = 'PS Customer Master';
        $page_data['page_title'] = 'PS Customer Master';
        $page_data['active_menu'] = 'Customer';
        $page_data['role'] = ucfirst($this->session->userdata('role'));
        $page_data['customers'] = $this->PS_model->get_customers();
        $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Settings/Customer/master', $page_data);
    }

    public function customer_add()
    {
        $page_data['states'] = $this->PS_model->get_states();
        $html_content = $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Settings/Customer/add', $page_data, true);
        echo $html_content;
    }

    public function customer_store()
    {
        $data = $_POST;
        $emp_id = $this->session->userdata('emp_id');

        $insert_values = array(
            "name" => $data['name'],
            "mobile_no" => isset($data['mobile_no']) ? $data['mobile_no'] : '',
            "email" => isset($data['email']) ? $data['email'] : '',
            "address" => isset($data['address']) ? $data['address'] : '',
            "state" => $data['state'],
            "gst_no" => isset($data['gst_no']) ? $data['gst_no'] : '',
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $emp_id,
            'status' => 0
        );

        $result = $this->crud_operations->insertCommon("ps_customer_master", $insert_values);

        if ($result) {
            echo json_encode(array('status' => true, 'message' => 'Customer added successfully'));
        } else {
            echo json_encode(array('status' => false, 'message' => 'Failed to add customer'));
        }
    }

    public function customer_details()
    {
        $data = $this->input->post();

        $this->db->select('t1.*, t2.name as state_name');
        $this->db->from('ps_customer_master as t1');
        $this->db->join('ps_state_master as t2', 't1.state = t2.id', 'left');
        $this->db->where('t1.id', $data['id']);
        $customer_detail = $this->db->get()->row_array();

        $page_data['customer_detail'] = $customer_detail;

        $html_content = $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Settings/Customer/details', $page_data, true);
        echo $html_content;
    }

    public function customer_edit()
    {
        $data = $this->input->post();

        $this->db->select('t1.*, t2.name as state_name');
        $this->db->from('ps_customer_master as t1');
        $this->db->join('ps_state_master as t2', 't1.state = t2.id', 'left');
        $this->db->where('t1.id', $data['id']);
        $customer_detail = $this->db->get()->row_array();

        $page_data['customer_detail'] = $customer_detail;
        $page_data['states'] = $this->PS_model->get_states();

        $html_content = $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Settings/Customer/edit', $page_data, true);
        echo $html_content;
    }

    public function customer_update()
    {
        $data = $_POST;

        $update_values = array(
            "name" => $data['name'],
            "mobile_no" => isset($data['mobile_no']) ? $data['mobile_no'] : '',
            "email" => isset($data['email']) ? $data['email'] : '',
            "address" => isset($data['address']) ? $data['address'] : '',
            "state" => $data['state'],
            "gst_no" => isset($data['gst_no']) ? $data['gst_no'] : '',
        );

        $result = $this->crud_operations->updateCommon("ps_customer_master", $update_values, array("id" => $data['customer_id']));

        if ($result) {
            echo json_encode(array('status' => true, 'message' => 'Customer updated successfully'));
        } else {
            echo json_encode(array('status' => false, 'message' => 'Failed to update customer'));
        }
    }

    public function vendor()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $page_data['page_name']  = 'PS Vendor Master';
        $page_data['page_title'] = 'PS Vendor Master';
        $page_data['active_menu'] = 'Vendor';
        $page_data['role'] = ucfirst($this->session->userdata('role'));
        $page_data['vendors'] = $this->PS_model->get_vendors();
        $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Settings/Vendor/master', $page_data);
    }

    public function vendor_add()
    {
        $page_data['states'] = $this->PS_model->get_states();
        $html_content = $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Settings/Vendor/add', $page_data, true);
        echo $html_content;
    }

    public function vendor_store()
    {
        $data = $_POST;
        $emp_id = $this->session->userdata('emp_id');

        $insert_values = array(
            "name" => $data['name'],
            "mobile_no" => isset($data['mobile_no']) ? $data['mobile_no'] : '',
            "email" => isset($data['email']) ? $data['email'] : '',
            "address" => isset($data['address']) ? $data['address'] : '',
            "state" => $data['state'],
            "gst_no" => isset($data['gst_no']) ? $data['gst_no'] : '',
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $emp_id,
            'status' => 0
        );

        $result = $this->crud_operations->insertCommon("ps_vendor_master", $insert_values);

        if ($result) {
            echo json_encode(array('status' => true, 'message' => 'Vendor added successfully'));
        } else {
            echo json_encode(array('status' => false, 'message' => 'Failed to add vendor'));
        }
    }

    public function vendor_details()
    {
        $data = $this->input->post();

        $this->db->select('t1.*, t2.name as state_name');
        $this->db->from('ps_vendor_master as t1');
        $this->db->join('ps_state_master as t2', 't1.state = t2.id', 'left');
        $this->db->where('t1.id', $data['id']);
        $vendor_detail = $this->db->get()->row_array();

        $page_data['vendor_detail'] = $vendor_detail;

        $html_content = $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Settings/Vendor/details', $page_data, true);
        echo $html_content;
    }

    public function vendor_edit()
    {
        $data = $this->input->post();

        $this->db->select('t1.*, t2.name as state_name');
        $this->db->from('ps_vendor_master as t1');
        $this->db->join('ps_state_master as t2', 't1.state = t2.id', 'left');
        $this->db->where('t1.id', $data['id']);
        $vendor_detail = $this->db->get()->row_array();

        $page_data['vendor_detail'] = $vendor_detail;
        $page_data['states'] = $this->PS_model->get_states();

        $html_content = $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Settings/Vendor/edit', $page_data, true);
        echo $html_content;
    }

    public function vendor_update()
    {
        $data = $_POST;

        $update_values = array(
            "name" => $data['name'],
            "mobile_no" => isset($data['mobile_no']) ? $data['mobile_no'] : '',
            "email" => isset($data['email']) ? $data['email'] : '',
            "address" => isset($data['address']) ? $data['address'] : '',
            "state" => $data['state'],
            "gst_no" => isset($data['gst_no']) ? $data['gst_no'] : '',
        );

        $result = $this->crud_operations->updateCommon("ps_vendor_master", $update_values, array("id" => $data['vendor_id']));

        if ($result) {
            echo json_encode(array('status' => true, 'message' => 'Vendor updated successfully'));
        } else {
            echo json_encode(array('status' => false, 'message' => 'Failed to update vendor'));
        }
    }
}
