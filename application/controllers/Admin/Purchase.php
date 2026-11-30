<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Purchase extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Purchase_model');
        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }

    public function index()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $page_data['page_name']  = 'PS Purchase Master';
        $page_data['page_title'] = 'PS Purchase Master';
        $page_data['active_menu'] = 'Customer';

        $page_data['role'] = ucfirst($this->session->userdata('role'));
        $page_data['list_vendors'] = $this->Purchase_model->get_vendors();

        $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Purchase/master', $page_data);
    }

    public function get_purchases()
    {
        $data = $_POST;
        $page_data['vendor_id'] = $data['vendor_id'];
        $page_data['from_date'] = $data['from_date'];
        $page_data['to_date'] = $data['to_date'];

        $page_data['list_purchases'] = $this->Purchase_model->get_purchases($page_data['vendor_id'], $page_data['from_date'], $page_data['to_date']);

        $html_content = $this->load->view('Admin/PS/Purchase/list', $page_data, true);
        echo $html_content;
    }

    public function add_purchase()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $page_data['page_name']  = 'Add Purchase';
        $page_data['page_title'] = 'Add Purchase';
        $page_data['active_menu'] = 'Customer';
        $page_data['role'] = ucfirst($this->session->userdata('role'));

        $page_data['vendors'] = $this->Purchase_model->get_vendors();
        $page_data['products'] = $this->Purchase_model->get_products();
        $page_data['business_settings'] = $this->Purchase_model->get_company_state_business_settings();

        $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Purchase/add', $page_data);
    }

    public function get_vendor_state()
    {
        $vendor_id = $this->input->post('vendor_id');
        $vendor = $this->Purchase_model->get_vendor_by_id($vendor_id);
        $business_settings = $this->Purchase_model->get_company_state_business_settings();

        $response = array(
            'vendor_state' => $vendor['state'] ?? '',
            'company_state' => $business_settings['company_state'] ?? '',
            'is_same_state' => ($vendor['state'] == $business_settings['company_state'])
        );

        echo json_encode($response);
    }

    public function store_purchase()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $vendor_id = $this->input->post('vendor_id');
        $purchase_date = $this->input->post('purchase_date');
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
            $this->session->set_flashdata('error', 'No products added to purchase');
            redirect('Admin/Purchase/add_purchase', 'refresh');
        }

        if (empty($invoice_no)) {
            $this->session->set_flashdata('error', 'Invoice number is required');
            redirect('Admin/Purchase/add_purchase', 'refresh');
        }

        // Generate purchase number and batch number
        $purchase_no = $this->Purchase_model->generate_purchase_no();
        $batch_no = $this->Purchase_model->generate_batch_no();

        // Prepare purchase master data
        $purchase_master_data = array(
            'purchase_no' => $purchase_no,
            'batch_no' => $batch_no,
            'purchase_date' => $purchase_date,
            'invoice_no' => $invoice_no,
            'vendor_id' => $vendor_id,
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

        // Insert purchase master
        $purchase_id = $this->Purchase_model->insert_purchase_master($purchase_master_data);

        if ($purchase_id) {
            // Insert purchase details and update stock
            foreach ($products_data as $product) {
                // Calculate tax amount for this product
                $product_taxable = $product['price'] * $product['quantity'];
                $product_tax_amount = ($product_taxable * $product['tax']) / 100;

                $detail_data = array(
                    'purchase_id' => $purchase_id,
                    'product_id' => $product['id'],
                    'quantity' => $product['quantity'],
                    'amount' => $product['price'],
                    'line_total' => $product_taxable,
                    'tax_percentage' => $product['tax'],
                    'tax_amount' => $product_tax_amount,
                    'total_amount' => $product_taxable + $product_tax_amount,
                    'created_by' => $this->session->userdata('emp_id'),
                    'created_at' => date('Y-m-d H:i:s'),
                    'status' => 0
                );

                $this->Purchase_model->insert_purchase_detail($detail_data);

                // Update stock (ADD for purchase)
                $stock_before = $this->Purchase_model->get_current_stock($product['id']);
                $stock_after = $stock_before + $product['quantity'];
                $this->Purchase_model->update_product_stock($product['id'], $stock_after);

                // Log stock transaction
                $stock_log_data = array(
                    'product_id' => $product['id'],
                    'transaction_type' => 'PURCHASE',
                    'transaction_id' => $purchase_id,
                    'quantity' => $product['quantity'],
                    'transaction_date' => $purchase_date,
                    'stock_before' => $stock_before,
                    'stock_after' => $stock_after,
                    'created_by' => $this->session->userdata('emp_id'),
                    'created_at' => date('Y-m-d H:i:s')
                );

                $this->Purchase_model->log_stock_transaction($stock_log_data);
            }

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                $this->session->set_flashdata('error', 'Failed to add purchase and update stock');
                redirect('Admin/Purchase/add_purchase', 'refresh');
            }

            $this->session->set_flashdata('not', 'Purchase added successfully with Purchase No: ' . $purchase_no . ' and Batch No: ' . $batch_no);
            redirect('Admin/Purchase', 'refresh');
        } else {
            $this->db->trans_complete();
            $this->session->set_flashdata('error', 'Failed to add purchase');
            redirect('Admin/Purchase/add_purchase', 'refresh');
        }
    }

    public function edit_purchase($id = null)
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        if (empty($id)) {
            redirect('Admin/Purchase', 'refresh');
        }

        $page_data['page_name']  = 'Edit Purchase';
        $page_data['page_title'] = 'Edit Purchase';
        $page_data['active_menu'] = 'Customer';
        $page_data['role'] = ucfirst($this->session->userdata('role'));

        $page_data['vendors'] = $this->Purchase_model->get_vendors();
        $page_data['products'] = $this->Purchase_model->get_products();
        $page_data['purchase'] = $this->Purchase_model->get_purchase_by_id($id);
        $page_data['purchase_details'] = $this->Purchase_model->get_purchase_details($id);
        $page_data['business_settings'] = $this->Purchase_model->get_company_state_business_settings();

        if (empty($page_data['purchase'])) {
            $this->session->set_flashdata('error', 'Purchase not found');
            redirect('Admin/Purchase', 'refresh');
        }

        $this->load->view(ucfirst($this->session->userdata('role')) . '/PS/Purchase/edit', $page_data);
    }

    public function update_purchase()
    {
        if ($this->session->userdata('role') != 'admin')
            redirect(base_url(), 'refresh');

        $purchase_id = $this->input->post('purchase_id');
        $vendor_id = $this->input->post('vendor_id');
        $purchase_date = $this->input->post('purchase_date');
        $invoice_no = $this->input->post('invoice_no');
        $shipping_charge = floatval($this->input->post('shipping_charge')) ?: 0;
        $discount = floatval($this->input->post('discount')) ?: 0;
        $round_off = floatval($this->input->post('round_off')) ?: 0;
        $taxable_amount = floatval($this->input->post('taxable_amount')) ?: 0;
        $total_tax = floatval($this->input->post('total_tax')) ?: 0;
        $grand_total = floatval($this->input->post('grand_total')) ?: 0;
        $tax_type = $this->input->post('tax_type') ?: 'GST';
        $products_data = json_decode($this->input->post('products_data'), true);
        $remarks = $this->input->post('remarks') ?: '';

        if (empty($products_data)) {
            $this->session->set_flashdata('error', 'No products added to purchase');
            redirect('Admin/Purchase/edit_purchase/' . $purchase_id, 'refresh');
        }

        if (empty($invoice_no)) {
            $this->session->set_flashdata('error', 'Invoice number is required');
            redirect('Admin/Purchase/edit_purchase/' . $purchase_id, 'refresh');
        }

        // Start transaction
        $this->db->trans_start();

        // Get existing purchase details
        $existing_details = $this->Purchase_model->get_purchase_details($purchase_id);
        $existing_products = array();
        foreach ($existing_details as $detail) {
            $existing_products[$detail['product_id']] = floatval($detail['quantity']);
        }

        // Reverse old stock movements (SUBTRACT for purchase reversal)
        foreach ($existing_details as $detail) {
            $product_id = $detail['product_id'];
            $quantity = floatval($detail['quantity']);

            // Subtract the previously added stock
            $stock_before = $this->Purchase_model->get_current_stock($product_id);
            $stock_after = $stock_before - $quantity;
            $this->Purchase_model->update_product_stock($product_id, $stock_after);
        }

        // Delete old stock logs
        $this->Purchase_model->delete_stock_logs('PURCHASE', $purchase_id);

        // Update purchase master data
        $purchase_master_data = array(
            'purchase_date' => $purchase_date,
            'invoice_no' => $invoice_no,
            'vendor_id' => $vendor_id,
            'shipping_charge' => $shipping_charge,
            'discount' => $discount,
            'round_off' => $round_off,
            'taxable_amount' => $taxable_amount,
            'tax_type' => $tax_type,
            'tax_amount' => $total_tax,
            'total_amount' => $grand_total,
            'remarks' => $remarks,
        );

        $this->Purchase_model->update_purchase_master($purchase_id, $purchase_master_data);

        // Process new product list
        $existing_detail_ids = array();
        foreach ($existing_details as $detail) {
            $existing_detail_ids[$detail['product_id']] = $detail['id'];
        }

        $processed_detail_ids = array();
        $products_to_update = array();
        $products_to_insert = array();

        foreach ($products_data as $product) {
            $line_total = floatval($product['price']) * floatval($product['quantity']);
            $tax_amount = ($line_total * floatval($product['tax'])) / 100;

            $detail_data = array(
                'product_id' => $product['id'],
                'quantity' => floatval($product['quantity']),
                'amount' => floatval($product['price']),
                'line_total' => $line_total,
                'tax_amount' => $tax_amount,
                'tax_percentage' => floatval($product['tax']),
                'total_amount' => $line_total + $tax_amount
            );

            if (isset($existing_detail_ids[$product['id']])) {
                $detail_id = $existing_detail_ids[$product['id']];
                $products_to_update[] = array(
                    'detail_id' => $detail_id,
                    'data' => $detail_data
                );
                $processed_detail_ids[] = $detail_id;
            } else {
                $detail_data['purchase_id'] = $purchase_id;
                $detail_data['created_by'] = $this->session->userdata('emp_id');
                $detail_data['created_at'] = date('Y-m-d H:i:s');
                $detail_data['status'] = 0;
                $products_to_insert[] = $detail_data;
            }

            // Add new stock and log
            $stock_before = $this->Purchase_model->get_current_stock($product['id']);
            $stock_after = $stock_before + floatval($product['quantity']);
            $this->Purchase_model->update_product_stock($product['id'], $stock_after);

            $stock_log_data = array(
                'product_id' => $product['id'],
                'transaction_type' => 'PURCHASE',
                'transaction_id' => $purchase_id,
                'quantity' => floatval($product['quantity']),
                'transaction_date' => $purchase_date,
                'stock_before' => $stock_before,
                'stock_after' => $stock_after,
                'created_by' => $this->session->userdata('emp_id'),
                'created_at' => date('Y-m-d H:i:s')
            );

            $this->Purchase_model->log_stock_transaction($stock_log_data);
        }

        // Update existing products
        foreach ($products_to_update as $update_item) {
            $this->Purchase_model->update_purchase_detail($update_item['detail_id'], $update_item['data']);
        }

        // Insert new products
        foreach ($products_to_insert as $insert_data) {
            $this->Purchase_model->insert_purchase_detail($insert_data);
        }

        // Delete removed products
        $detail_ids_to_delete = array();
        foreach ($existing_detail_ids as $product_id => $detail_id) {
            if (!in_array($detail_id, $processed_detail_ids)) {
                $detail_ids_to_delete[] = $detail_id;
            }
        }

        if (!empty($detail_ids_to_delete)) {
            $this->Purchase_model->delete_purchase_details_by_ids($detail_ids_to_delete);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Failed to update purchase and stock');
            redirect('Admin/Purchase/edit_purchase/' . $purchase_id, 'refresh');
        }

        $this->session->set_flashdata('not', 'Purchase updated successfully');
        redirect('Admin/Purchase', 'refresh');
    }

    public function get_purchase_view()
    {
        $sno = $this->input->post('sno');
        $page_data['purchase'] = $this->Purchase_model->get_purchase_by_id($sno);
        $page_data['purchase_details'] = $this->Purchase_model->get_purchase_details($sno);
        $page_data['business_settings'] = $this->Purchase_model->get_company_state_business_settings();

        $html_content = $this->load->view('Admin/PS/Purchase/view', $page_data, true);
        echo $html_content;
    }

    public function purchase_delete()
    {
        $sno = $this->input->post('sno');

        // Check if any products from this purchase batch have been sold
        $sold_products = $this->Purchase_model->check_batch_sales($sno);

        if (!empty($sold_products)) {
            // Create message with sold product details
            $product_names = array();
            foreach ($sold_products as $sold) {
                $product_names[] = $sold['product_name'] . ' (' . $sold['sold_quantity'] . ' units sold)';
            }

            $message = 'Cannot delete this purchase. The following products from this batch have already been sold: ' . implode(', ', $product_names);

            echo json_encode(array(
                'status' => 'error',
                'message' => $message
            ));
            return;
        }

        // Start transaction
        $this->db->trans_start();

        // Get purchase details to reverse stock
        $purchase_details = $this->Purchase_model->get_purchase_details($sno);

        foreach ($purchase_details as $detail) {
            $product_id = $detail['product_id'];
            $quantity = floatval($detail['quantity']);

            // Subtract the stock (reverse purchase)
            $stock_before = $this->Purchase_model->get_current_stock($product_id);
            $stock_after = $stock_before - $quantity;

            // Check if stock will become negative
            if ($stock_after < 0) {
                $this->db->trans_rollback();
                echo json_encode(array(
                    'status' => 'error',
                    'message' => 'Cannot delete purchase. Stock for ' . $detail['pro_name'] . ' will become negative.'
                ));
                return;
            }

            $this->Purchase_model->update_product_stock($product_id, $stock_after);
        }

        // Delete stock logs
        $this->Purchase_model->delete_stock_logs('PURCHASE', $sno);

        // Delete purchase
        $result = $this->Purchase_model->delete_purchase($sno);

        $this->db->trans_complete();

        if ($this->db->trans_status() !== FALSE && $result) {
            echo json_encode(array('status' => 'success'));
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Failed to delete purchase'));
        }
    }
}
