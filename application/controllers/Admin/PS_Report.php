<?php
defined('BASEPATH') or exit('No direct script access allowed');

class PS_Report extends CI_Controller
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

    public function stock()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $page_data['page_name']  = 'PS Stock Report';
        $page_data['page_title'] = 'PS Stock Report';
        $page_data['active_menu'] = 'Report';
        $page_data['role'] = ucfirst($this->session->userdata('role'));
        $page_data['stocks'] = $this->PS_model->get_stock_report();

        $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Report/stock_master', $page_data);
    }

    public function get_purchase_details()
    {
        $product_id = $this->input->post('product_id');

        $page_data['product'] = $this->PS_model->get_product_by_id($product_id);
        $page_data['purchases'] = $this->PS_model->get_product_purchases($product_id);

        $html_content = $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Report/purchase_details', $page_data, true);
        echo $html_content;
    }

    public function get_sale_details()
    {
        $product_id = $this->input->post('product_id');

        $page_data['product'] = $this->PS_model->get_product_by_id($product_id);
        $page_data['sales'] = $this->PS_model->get_product_sales($product_id);

        $html_content = $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Report/sale_details', $page_data, true);
        echo $html_content;
    }
}
