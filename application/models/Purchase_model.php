<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Purchase_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }

    function clear_cache()
    {
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }

    public function get_vendors()
    {
        $this->db->select('t1.*');
        $this->db->from('ps_vendor_master as t1');
        $this->db->where(array("t1.status !=" => 2));
        $this->db->order_by('t1.id', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_products()
    {
        $this->db->select('t1.*');
        $this->db->from('ps_product_master as t1');
        $this->db->where(array('t1.status' => 0));
        $this->db->order_by('t1.id', 'ASC');
        $query = $this->db->get()->result_array();
        return $query;
    }

    public function get_purchases($vendor_id = null, $from_date, $to_date)
    {
        $this->db->select('t1.*, t2.name as vendor_name, COUNT(t3.id) as product_count');
        $this->db->from('ps_purchase_master as t1');
        $this->db->join('ps_vendor_master as t2', "t2.id = t1.vendor_id", 'left');
        $this->db->join('ps_purchase_detail_master as t3', "t3.purchase_id = t1.id", 'left');

        $this->db->where('t1.purchase_date >=', $from_date);
        $this->db->where('t1.purchase_date <=', $to_date);
        $this->db->where('t1.status !=', 2);

        if (!empty($vendor_id)) {
            $this->db->where('t1.vendor_id', $vendor_id);
        }

        $this->db->group_by('t1.id');
        $this->db->order_by('t1.id', 'DESC');

        $query = $this->db->get()->result_array();
        return $query;
    }

    public function generate_purchase_no()
    {
        $this->db->select('*');
        $this->db->from('ps_prefix_setting');
        $this->db->where('type', 'Purchase');
        $prefix_data = $this->db->get()->row_array();

        if ($prefix_data) {
            $number = $prefix_data['number'];
            $format = $prefix_data['format'];
            $purchase_no = $format . str_pad($number, 4, '0', STR_PAD_LEFT);

            // Update prefix number
            $this->db->where('prefix_id', $prefix_data['prefix_id']);
            $this->db->update('ps_prefix_setting', array('number' => $number + 1));

            return $purchase_no;
        }

        return 'PUR0001';
    }

    public function generate_batch_no()
    {
        $this->db->select('*');
        $this->db->from('ps_prefix_setting');
        $this->db->where('type', 'Batch');
        $prefix_data = $this->db->get()->row_array();

        if ($prefix_data) {
            $number = $prefix_data['number'];
            $format = $prefix_data['format'];
            $batch_no = $format . str_pad($number, 4, '0', STR_PAD_LEFT);

            // Update prefix number
            $this->db->where('prefix_id', $prefix_data['prefix_id']);
            $this->db->update('ps_prefix_setting', array('number' => $number + 1));

            return $batch_no;
        }

        return 'BAT0001';
    }

    public function get_company_state_business_settings()
    {
        $this->db->select('ps_business_setting_master.value as company_state');
        $this->db->from('ps_business_setting_master');
        $this->db->where('name', 'company_state');
        $this->db->where('status', 0);
        $this->db->limit(1);
        return $this->db->get()->row_array();
    }

    public function get_vendor_by_id($vendor_id)
    {
        $this->db->select('*');
        $this->db->from('ps_vendor_master');
        $this->db->where('id', $vendor_id);
        return $this->db->get()->row_array();
    }

    public function insert_purchase_master($data)
    {
        $this->db->insert('ps_purchase_master', $data);
        return $this->db->insert_id();
    }

    public function insert_purchase_detail($data)
    {
        return $this->db->insert('ps_purchase_detail_master', $data);
    }

    public function update_purchase_master($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('ps_purchase_master', $data);
    }

    public function update_purchase_detail($detail_id, $data)
    {
        $this->db->where('id', $detail_id);
        return $this->db->update('ps_purchase_detail_master', $data);
    }

    public function delete_purchase_details_by_ids($detail_ids)
    {
        if (!empty($detail_ids)) {
            $this->db->where_in('id', $detail_ids);
            return $this->db->delete('ps_purchase_detail_master');
        }
        return true;
    }

    public function delete_purchase_details($purchase_id)
    {
        $this->db->where('purchase_id', $purchase_id);
        return $this->db->delete('ps_purchase_detail_master');
    }

    public function get_purchase_by_id($id)
    {
        $this->db->select('t1.*, t2.name as vendor_name, t2.state as vendor_state');
        $this->db->from('ps_purchase_master as t1');
        $this->db->join('ps_vendor_master as t2', 't2.id = t1.vendor_id', 'left');
        $this->db->where('t1.id', $id);
        return $this->db->get()->row_array();
    }

    public function get_purchase_details($purchase_id)
    {
        $this->db->select('t1.*, t2.name as pro_name, t2.uom');
        $this->db->from('ps_purchase_detail_master as t1');
        $this->db->join('ps_product_master as t2', 't2.id = t1.product_id', 'left');
        $this->db->where('t1.purchase_id', $purchase_id);
        return $this->db->get()->result_array();
    }

    public function check_batch_sales($purchase_id)
    {
        $this->db->select('
        t1.product_id,
        t2.name as product_name,
        SUM(t1.quantity) as sold_quantity
    ');
        $this->db->from('ps_sale_detail_master as t1');
        $this->db->join('ps_product_master as t2', 't2.id = t1.product_id', 'left');
        $this->db->where('t1.batch_id', $purchase_id);
        $this->db->where('t1.status', 0);
        $this->db->group_by('t1.product_id');

        $result = $this->db->get()->result_array();

        return $result;
    }

    public function delete_purchase($id)
    {
        // Delete purchase details first
        $this->db->where('purchase_id', $id);
        $this->db->delete('ps_purchase_detail_master');

        // Delete purchase master
        $this->db->where('id', $id);
        return $this->db->delete('ps_purchase_master');
    }

    public function get_current_stock($product_id)
    {
        $this->db->select('current_stock, opening_stock');
        $this->db->from('ps_product_master');
        $this->db->where('id', $product_id);
        $result = $this->db->get()->row_array();

        if ($result) {
            return floatval($result['current_stock']);
        }

        return 0;
    }

    public function update_product_stock($product_id, $new_stock)
    {
        $this->db->where('id', $product_id);
        return $this->db->update('ps_product_master', array('current_stock' => $new_stock));
    }

    public function log_stock_transaction($data)
    {
        return $this->db->insert('ps_product_stock_log_master', $data);
    }

    public function get_stock_logs_by_transaction($transaction_type, $transaction_id)
    {
        $this->db->select('*');
        $this->db->from('ps_product_stock_log_master');
        $this->db->where('transaction_type', $transaction_type);
        $this->db->where('transaction_id', $transaction_id);
        return $this->db->get()->result_array();
    }

    public function delete_stock_logs($transaction_type, $transaction_id)
    {
        $this->db->where('transaction_type', $transaction_type);
        $this->db->where('transaction_id', $transaction_id);
        return $this->db->delete('ps_product_stock_log_master');
    }
}
