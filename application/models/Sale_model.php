<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Sale_model extends CI_Model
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

    public function get_customers()
    {
        $this->db->select('t1.*');
        $this->db->from('ps_customer_master as t1');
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

    public function get_sales($customer_id = null, $from_date, $to_date)
    {
        $this->db->select('t1.*, t2.name as customer_name, COUNT(t3.id) as product_count');
        $this->db->from('ps_sale_master as t1');
        $this->db->join('ps_customer_master as t2', "t2.id = t1.customer_id", 'left');
        $this->db->join('ps_sale_detail_master as t3', "t3.sale_id = t1.id", 'left');

        $this->db->where('t1.sale_date >=', $from_date);
        $this->db->where('t1.sale_date <=', $to_date);
        $this->db->where('t1.status !=', 2);

        if (!empty($customer_id)) {
            $this->db->where('t1.customer_id', $customer_id);
        }

        $this->db->group_by('t1.id');
        $this->db->order_by('t1.id', 'DESC');

        $sales = $this->db->get()->result_array();

        foreach ($sales as &$sale) {
            $pl_data = $this->calculate_sale_pl($sale['id']);
            $sale['expense_amount'] = floatval($sale['shipping_charge']);
            $sale['incentive_amount'] = $pl_data['total_incentive'];
            $sale['pl_amount'] = $pl_data['final_pl_amount'];
        }

        return $sales;
    }

    public function generate_sale_no()
    {
        $this->db->select('*');
        $this->db->from('ps_prefix_setting');
        $this->db->where('type', 'Sale');
        $prefix_data = $this->db->get()->row_array();

        if ($prefix_data) {
            $number = $prefix_data['number'];
            $format = $prefix_data['format'];
            $sale_no = $format . str_pad($number, 4, '0', STR_PAD_LEFT);

            // Update prefix number
            $this->db->where('prefix_id', $prefix_data['prefix_id']);
            $this->db->update('ps_prefix_setting', array('number' => $number + 1));

            return $sale_no;
        }

        return 'SAL0001';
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

    public function get_customer_by_id($customer_id)
    {
        $this->db->select('*');
        $this->db->from('ps_customer_master');
        $this->db->where('id', $customer_id);
        return $this->db->get()->row_array();
    }

    public function get_product_batches($product_id)
    {
        $this->db->select('
        t1.batch_no,
        t1.id as purchase_id,
        t1.purchase_date,
        t2.product_id,
        t2.quantity as purchased_quantity,
        t2.amount,
        (t2.quantity - COALESCE(SUM(t3.quantity), 0)) as available_quantity
    ');
        $this->db->from('ps_purchase_master as t1');
        $this->db->join('ps_purchase_detail_master as t2', 't2.purchase_id = t1.id', 'inner');
        $this->db->join('ps_sale_detail_master as t3', 't3.batch_id = t1.id AND t3.product_id = t2.product_id', 'left');
        $this->db->where('t2.product_id', $product_id);
        $this->db->where('t1.status', 0);
        $this->db->group_by('t1.id, t1.batch_no, t1.purchase_date, t2.product_id, t2.quantity, t2.amount');
        $this->db->having('available_quantity >', 0);
        $this->db->order_by('t1.purchase_date', 'ASC');

        return $this->db->get()->result_array();
    }

    public function get_batch_by_id($batch_id)
    {
        $this->db->select('*');
        $this->db->from('ps_purchase_master');
        $this->db->where('id', $batch_id);
        return $this->db->get()->row_array();
    }

    public function get_batch_available_stock($batch_id, $product_id)
    {
        $this->db->select('
        t2.quantity as purchased_quantity,
        t2.product_id,
        COALESCE(SUM(t3.quantity), 0) as sold_quantity
    ');
        $this->db->from('ps_purchase_detail_master as t2');
        $this->db->join('ps_sale_detail_master as t3', 't3.batch_id = t2.purchase_id AND t3.product_id = t2.product_id', 'left');
        $this->db->where('t2.purchase_id', $batch_id);
        $this->db->where('t2.product_id', $product_id);
        $this->db->group_by('t2.purchase_id, t2.product_id, t2.quantity');

        $result = $this->db->get()->row_array();

        if ($result) {
            return $result['purchased_quantity'] - $result['sold_quantity'];
        }

        return 0;
    }

    public function insert_sale_master($data)
    {
        $this->db->insert('ps_sale_master', $data);
        return $this->db->insert_id();
    }

    public function insert_sale_detail($data)
    {
        return $this->db->insert('ps_sale_detail_master', $data);
    }

    public function update_sale_master($sale_id, $data)
    {
        $this->db->where('id', $sale_id);
        return $this->db->update('ps_sale_master', $data);
    }

    public function delete_sale_detail($sale_id)
    {
        $this->db->where('sale_id', $sale_id);
        return $this->db->delete('ps_sale_detail_master');
    }

    public function get_sale_detail_with_batch_info($sale_id)
    {
        $this->db->select('
        t1.*,
        t2.name as product_name,
        t2.uom,
        t2.tax_percentage as product_tax,
        t3.batch_no,
        t3.id as purchase_id
    ');
        $this->db->from('ps_sale_detail_master as t1');
        $this->db->join('ps_product_master as t2', 't2.id = t1.product_id', 'left');
        $this->db->join('ps_purchase_master as t3', 't3.id = t1.batch_id', 'left');
        $this->db->where('t1.sale_id', $sale_id);
        $this->db->where('t1.status', 0);
        return $this->db->get()->result_array();
    }

    public function get_sale_by_id($id)
    {
        $this->db->select('t1.*, t2.name as customer_name, t2.state as customer_state');
        $this->db->from('ps_sale_master as t1');
        $this->db->join('ps_customer_master as t2', 't2.id = t1.customer_id', 'left');
        $this->db->where('t1.id', $id);
        return $this->db->get()->row_array();
    }

    public function get_sale_details($sale_id)
    {
        $this->db->select('t1.*, t2.name as pro_name, t2.uom, t3.batch_no');
        $this->db->from('ps_sale_detail_master as t1');
        $this->db->join('ps_product_master as t2', 't2.id = t1.product_id', 'left');
        $this->db->join('ps_purchase_master as t3', 't3.id = t1.batch_id', 'left');
        $this->db->where('t1.sale_id', $sale_id);
        return $this->db->get()->result_array();
    }

    public function delete_sale($id)
    {
        // Delete sale details first
        $this->db->where('sale_id', $id);
        $this->db->delete('ps_sale_detail_master');

        // Delete sale master
        $this->db->where('id', $id);
        return $this->db->delete('ps_sale_master');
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

    public function delete_stock_logs($transaction_type, $transaction_id)
    {
        $this->db->where('transaction_type', $transaction_type);
        $this->db->where('transaction_id', $transaction_id);
        return $this->db->delete('ps_product_stock_log_master');
    }

    public function calculate_sale_pl($sale_id)
    {
        $sale = $this->get_sale_by_id($sale_id);

        $this->db->select('
        t1.*,
        t2.name as product_name,
        t3.purchase_no,
        t3.batch_no,
        t3.id as purchase_id,
        t4.amount as purchase_unit_cost,
        t4.tax_percentage as purchase_tax_percentage
    ');
        $this->db->from('ps_sale_detail_master as t1');
        $this->db->join('ps_product_master as t2', 't2.id = t1.product_id', 'left');
        $this->db->join('ps_purchase_master as t3', 't3.id = t1.batch_id', 'left');
        $this->db->join(
            'ps_purchase_detail_master as t4',
            't4.purchase_id = t1.batch_id AND t4.product_id = t1.product_id',
            'left'
        );
        $this->db->where('t1.sale_id', $sale_id);
        $this->db->where('t1.status', 0);
        $sale_details = $this->db->get()->result_array();

        $total_purchase_cost = 0;
        $total_sale_amount   = 0;
        $total_incentive     = 0;
        $items                = [];

        foreach ($sale_details as $detail) {
            $quantity = floatval($detail['quantity']);

            $purchase_unit_cost = floatval($detail['purchase_unit_cost']);
            $purchase_cost      = $purchase_unit_cost * $quantity;

            $sale_amount_without_tax = floatval($detail['line_total']);
            $sale_unit_price = $quantity > 0 ? ($sale_amount_without_tax / $quantity) : 0;

            $incentive = floatval($detail['employee_incentive_amount']);

            $total_purchase_cost += $purchase_cost;
            $total_sale_amount   += $sale_amount_without_tax;
            $total_incentive     += $incentive;

            $items[] = [
                'product_name'        => $detail['product_name'],
                'purchase_no'         => $detail['purchase_no'],   // <-- new, distinct from batch_no
                'batch_no'            => $detail['batch_no'],
                'quantity'             => $quantity,
                'purchase_unit_cost'   => $purchase_unit_cost,
                'purchase_total_cost'  => $purchase_cost,
                'sale_unit_price'      => $sale_unit_price,
                'sale_total_amount'    => $sale_amount_without_tax,
                'item_difference'      => $sale_amount_without_tax - $purchase_cost,
            ];
        }

        $difference = $total_sale_amount - $total_purchase_cost;

        $shipping_charge = floatval($sale['shipping_charge']);
        $discount = floatval($sale['discount']);

        $net_value = $difference - $shipping_charge - $discount - $total_incentive;

        $rounded_net_value = round($net_value);
        $round_off_amount = $rounded_net_value - $net_value;

        return [
            'items'               => $items,
            'total_purchase_cost' => $total_purchase_cost,
            'total_sale_amount'   => $total_sale_amount,
            'difference'          => $difference,
            'shipping_charge'     => $shipping_charge,
            'discount'            => $discount,
            'total_incentive'     => $total_incentive,
            'net_value'           => $net_value,
            'round_off'           => $round_off_amount,
            'final_pl_amount'     => $rounded_net_value
        ];
    }
}
