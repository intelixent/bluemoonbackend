<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sale extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Sale_model');
        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }

    public function index()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $page_data['page_name']  = 'PS Sale Master';
        $page_data['page_title'] = 'PS Sale Master';
        $page_data['active_menu'] = 'Sale';

        $page_data['role'] = ucfirst($this->session->userdata('role'));
        $page_data['list_customers'] = $this->Sale_model->get_customers();

        $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Sale/master', $page_data);
    }

    public function get_sales()
    {
        $data = $_POST;
        $page_data['customer_id'] = $data['customer_id'];
        $page_data['from_date'] = $data['from_date'];
        $page_data['to_date'] = $data['to_date'];

        $page_data['list_sales'] = $this->Sale_model->get_sales($page_data['customer_id'], $page_data['from_date'], $page_data['to_date']);

        $html_content = $this->load->view('Admin/PS/Sale/list', $page_data, true);
        echo $html_content;
    }

    public function add_sale()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $page_data['page_name']  = 'Add Sale';
        $page_data['page_title'] = 'Add Sale';
        $page_data['active_menu'] = 'Sale';
        $page_data['role'] = ucfirst($this->session->userdata('role'));

        $page_data['customers'] = $this->Sale_model->get_customers();
        $page_data['products'] = $this->Sale_model->get_products();
        $page_data['business_settings'] = $this->Sale_model->get_company_state_business_settings();

        $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Sale/add', $page_data);
    }

    public function get_customer_state()
    {
        $customer_id = $this->input->post('customer_id');
        $customer = $this->Sale_model->get_customer_by_id($customer_id);
        $business_settings = $this->Sale_model->get_company_state_business_settings();

        $response = array(
            'customer_state' => $customer['state'] ?? '',
            'company_state' => $business_settings['company_state'] ?? '',
            'is_same_state' => ($customer['state'] == $business_settings['company_state'])
        );

        echo json_encode($response);
    }

    public function get_product_batches()
    {
        $product_id = $this->input->post('product_id');
        $batches = $this->Sale_model->get_product_batches($product_id);

        echo json_encode($batches);
    }

    public function store_sale()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $customer_id = $this->input->post('customer_id');
        $sale_date = $this->input->post('sale_date');
        $invoice_no = $this->input->post('invoice_no');
        $shipping_charge = $this->input->post('shipping_charge') ?: 0;
        $discount = $this->input->post('discount') ?: 0;
        $round_off = $this->input->post('round_off') ?: 0;
        $taxable_amount = $this->input->post('taxable_amount') ?: 0;
        $total_tax = $this->input->post('total_tax') ?: 0;
        $grand_total = $this->input->post('grand_total') ?: 0;
        $tax_type = $this->input->post('tax_type') ?: 'GST';
        $products_data = json_decode($this->input->post('products_data'), true);
        $remarks = $this->input->post('remarks') ?: '';

        if (empty($products_data)) {
            $this->session->set_flashdata('error', 'No products added to sale');
            redirect('Admin/Sale/add_sale', 'refresh');
        }

        // Validate stock availability for all products
        foreach ($products_data as $product) {
            $batch = $this->Sale_model->get_batch_by_id($product['batch_id']);
            $available_stock = $this->Sale_model->get_batch_available_stock($product['batch_id'], $product['id']);

            if ($product['quantity'] > $available_stock) {
                $this->session->set_flashdata('error', "Insufficient stock for {$product['name']}. Available: {$available_stock}");
                redirect('Admin/Sale/add_sale', 'refresh');
            }
        }

        // Generate sale number
        $sale_no = $this->Sale_model->generate_sale_no();

        // Prepare sale master data
        $sale_master_data = array(
            'sale_no' => $sale_no,
            'sale_date' => $sale_date,
            'invoice_no' => $invoice_no,
            'customer_id' => $customer_id,
            'shipping_charge' => $shipping_charge,
            'discount' => $discount,
            'round_off' => $round_off,
            'taxable_amount' => $taxable_amount,
            'tax_type' => $tax_type,
            'tax_amount' => $total_tax,
            'total_amount' => $grand_total,
            'remarks' => $remarks,
            'created_by' => $this->session->userdata('emp_id'),
            'created_at' => date('Y-m-d H:i:s'),
            'status' => 0
        );

        // Start transaction
        $this->db->trans_start();

        // Insert sale master
        $sale_id = $this->Sale_model->insert_sale_master($sale_master_data);

        if ($sale_id) {
            // Insert sale details and update stock
            foreach ($products_data as $product) {
                // Calculate tax amount for this product
                $product_taxable = $product['price'] * $product['quantity'];
                $product_tax_amount = ($product_taxable * $product['tax']) / 100;

                $detail_data = array(
                    'sale_id' => $sale_id,
                    'product_id' => $product['id'],
                    'batch_id' => $product['batch_id'],
                    'quantity' => $product['quantity'],
                    'amount' => $product['price'],
                    'line_total' => $product_taxable,
                    'employee_incentive_amount' => $product['incentive'],
                    'tax_percentage' => $product['tax'],
                    'tax_amount' => $product_tax_amount,
                    'total_amount' => $product_taxable + $product_tax_amount,
                    'created_by' => $this->session->userdata('emp_id'),
                    'created_at' => date('Y-m-d H:i:s'),
                    'status' => 0
                );

                $this->Sale_model->insert_sale_detail($detail_data);

                // Update stock (SUBTRACT for sale)
                $stock_before = $this->Sale_model->get_current_stock($product['id']);
                $stock_after = $stock_before - $product['quantity'];
                $this->Sale_model->update_product_stock($product['id'], $stock_after);

                // Log stock transaction
                $stock_log_data = array(
                    'product_id' => $product['id'],
                    'transaction_type' => 'SALE',
                    'transaction_id' => $sale_id,
                    'quantity' => $product['quantity'],
                    'transaction_date' => $sale_date,
                    'stock_before' => $stock_before,
                    'stock_after' => $stock_after,
                    'created_by' => $this->session->userdata('emp_id'),
                    'created_at' => date('Y-m-d H:i:s')
                );

                $this->Sale_model->log_stock_transaction($stock_log_data);
            }

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                $this->session->set_flashdata('error', 'Failed to add sale and update stock');
                redirect('Admin/Sale/add_sale', 'refresh');
            }

            $this->session->set_flashdata('not', 'Sale added successfully with Sale No: ' . $sale_no);
            redirect('Admin/Sale', 'refresh');
        } else {
            $this->db->trans_complete();
            $this->session->set_flashdata('error', 'Failed to add sale');
            redirect('Admin/Sale/add_sale', 'refresh');
        }
    }

    public function edit_sale($sale_id)
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $page_data['page_name']  = 'Edit Sale';
        $page_data['page_title'] = 'Edit Sale';
        $page_data['active_menu'] = 'Sale';
        $page_data['role'] = ucfirst($this->session->userdata('role'));

        $page_data['sale'] = $this->Sale_model->get_sale_by_id($sale_id);
        $page_data['sale_details'] = $this->Sale_model->get_sale_details($sale_id);
        $page_data['customers'] = $this->Sale_model->get_customers();
        $page_data['products'] = $this->Sale_model->get_products();
        $page_data['business_settings'] = $this->Sale_model->get_company_state_business_settings();

        if (!$page_data['sale']) {
            $this->session->set_flashdata('error', 'Sale not found');
            redirect('Admin/Sale', 'refresh');
        }

        $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Sale/edit', $page_data);
    }

    public function update_sale()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $sale_id = $this->input->post('sale_id');
        $customer_id = $this->input->post('customer_id');
        $sale_date = $this->input->post('sale_date');
        $invoice_no = $this->input->post('invoice_no');
        $shipping_charge = $this->input->post('shipping_charge') ?: 0;
        $discount = $this->input->post('discount') ?: 0;
        $round_off = $this->input->post('round_off') ?: 0;
        $taxable_amount = $this->input->post('taxable_amount') ?: 0;
        $total_tax = $this->input->post('total_tax') ?: 0;
        $grand_total = $this->input->post('grand_total') ?: 0;
        $tax_type = $this->input->post('tax_type') ?: 'GST';
        $products_data = json_decode($this->input->post('products_data'), true);
        $remarks = $this->input->post('remarks') ?: '';

        if (empty($products_data)) {
            $this->session->set_flashdata('error', 'No products added to sale');
            redirect('Admin/Sale/edit_sale/' . $sale_id, 'refresh');
        }

        // Get old sale details to reverse stock
        $old_sale_details = $this->Sale_model->get_sale_details($sale_id);

        // Validate stock availability for all products
        foreach ($products_data as $product) {
            // Check if this product was in the old sale
            $old_product = null;
            foreach ($old_sale_details as $old_detail) {
                if ($old_detail['product_id'] == $product['id'] && $old_detail['batch_id'] == $product['batch_id']) {
                    $old_product = $old_detail;
                    break;
                }
            }

            // Calculate available stock (including the quantity from old sale if same batch)
            $batch_available = $this->Sale_model->get_batch_available_stock($product['batch_id'], $product['id']);

            if ($old_product) {
                // Add back the old quantity for this batch
                $batch_available += floatval($old_product['quantity']);
            }

            if ($product['quantity'] > $batch_available) {
                $this->session->set_flashdata('error', "Insufficient stock for {$product['name']}. Available: {$batch_available}");
                redirect('Admin/Sale/edit_sale/' . $sale_id, 'refresh');
            }
        }

        // Prepare sale master data
        $sale_master_data = array(
            'sale_date' => $sale_date,
            'invoice_no' => $invoice_no,
            'customer_id' => $customer_id,
            'shipping_charge' => $shipping_charge,
            'discount' => $discount,
            'round_off' => $round_off,
            'taxable_amount' => $taxable_amount,
            'tax_type' => $tax_type,
            'tax_amount' => $total_tax,
            'total_amount' => $grand_total,
            'remarks' => $remarks,
        );

        // Start transaction
        $this->db->trans_start();

        // Reverse stock from old sale details
        foreach ($old_sale_details as $old_detail) {
            $product_id = $old_detail['product_id'];
            $quantity = floatval($old_detail['quantity']);

            // Add back the stock
            $stock_before = $this->Sale_model->get_current_stock($product_id);
            $stock_after = $stock_before + $quantity;
            $this->Sale_model->update_product_stock($product_id, $stock_after);
        }

        // Delete old stock logs
        $this->Sale_model->delete_stock_logs('SALE', $sale_id);

        // Delete old sale details
        $this->Sale_model->delete_sale_detail($sale_id);

        // Update sale master
        $this->Sale_model->update_sale_master($sale_id, $sale_master_data);

        // Insert new sale details and update stock
        foreach ($products_data as $product) {
            // Calculate tax amount for this product
            $product_taxable = $product['price'] * $product['quantity'];
            $product_tax_amount = ($product_taxable * $product['tax']) / 100;

            $detail_data = array(
                'sale_id' => $sale_id,
                'product_id' => $product['id'],
                'batch_id' => $product['batch_id'],
                'quantity' => $product['quantity'],
                'amount' => $product['price'],
                'line_total' => $product_taxable,
                'employee_incentive_amount' => $product['incentive'],
                'tax_percentage' => $product['tax'],
                'tax_amount' => $product_tax_amount,
                'total_amount' => $product_taxable + $product_tax_amount,
                'created_by' => $this->session->userdata('emp_id'),
                'created_at' => date('Y-m-d H:i:s'),
                'status' => 0
            );

            $this->Sale_model->insert_sale_detail($detail_data);

            // Update stock (SUBTRACT for sale)
            $stock_before = $this->Sale_model->get_current_stock($product['id']);
            $stock_after = $stock_before - $product['quantity'];
            $this->Sale_model->update_product_stock($product['id'], $stock_after);

            // Log stock transaction
            $stock_log_data = array(
                'product_id' => $product['id'],
                'transaction_type' => 'SALE',
                'transaction_id' => $sale_id,
                'quantity' => $product['quantity'],
                'transaction_date' => $sale_date,
                'stock_before' => $stock_before,
                'stock_after' => $stock_after,
                'created_by' => $this->session->userdata('emp_id'),
                'created_at' => date('Y-m-d H:i:s')
            );

            $this->Sale_model->log_stock_transaction($stock_log_data);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Failed to update sale');
            redirect('Admin/Sale/edit_sale/' . $sale_id, 'refresh');
        }

        $sale = $this->Sale_model->get_sale_by_id($sale_id);
        $this->session->set_flashdata('not', 'Sale updated successfully: ' . $sale['sale_no']);
        redirect('Admin/Sale', 'refresh');
    }

    public function get_sale_view()
    {
        $sno = $this->input->post('sno');
        $page_data['sale'] = $this->Sale_model->get_sale_by_id($sno);
        $page_data['sale_details'] = $this->Sale_model->get_sale_details($sno);
        $page_data['business_settings'] = $this->Sale_model->get_company_state_business_settings();

        $html_content = $this->load->view('Admin/PS/Sale/view', $page_data, true);
        echo $html_content;
    }

    public function sale_delete()
    {
        $sno = $this->input->post('sno');

        // Start transaction
        $this->db->trans_start();

        // Get sale details to reverse stock
        $sale_details = $this->Sale_model->get_sale_details($sno);

        foreach ($sale_details as $detail) {
            $product_id = $detail['product_id'];
            $quantity = floatval($detail['quantity']);

            // Add back the stock (reverse sale)
            $stock_before = $this->Sale_model->get_current_stock($product_id);
            $stock_after = $stock_before + $quantity;
            $this->Sale_model->update_product_stock($product_id, $stock_after);
        }

        // Delete stock logs
        $this->Sale_model->delete_stock_logs('SALE', $sno);

        // Delete sale
        $result = $this->Sale_model->delete_sale($sno);

        $this->db->trans_complete();

        if ($this->db->trans_status() !== FALSE && $result) {
            echo json_encode(array('status' => 'success'));
        } else {
            echo json_encode(array('status' => 'error'));
        }
    }

    public function get_sale_pl_details()
    {
        $sale_id = $this->input->post('sale_id');
        $page_data['pl_data'] = $this->Sale_model->calculate_sale_pl($sale_id);
        $page_data['sale'] = $this->Sale_model->get_sale_by_id($sale_id);
        
        $html_content = $this->load->view('Admin/PS/Sale/pl_details', $page_data, true);
        echo $html_content;
    }
}
