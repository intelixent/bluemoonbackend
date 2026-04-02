<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class PS_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper('path');
    }

    public function get_products()
    {
        $this->db->select('t1.*');
        $this->db->from('ps_product_master as t1');
        $this->db->where(array("t1.status !=" => 2));
        $this->db->order_by("t1.id", "DESC");
        return $this->db->get()->result_array();
    }

    public function get_customers()
    {
        $this->db->select('t1.*, t2.name as state_name');
        $this->db->from('ps_customer_master as t1');
        $this->db->join('ps_state_master as t2', 't1.state = t2.id', 'left');
        $this->db->where(array("t1.status !=" => 2));
        $this->db->order_by("t1.id", "DESC");
        return $this->db->get()->result_array();
    }

    public function get_vendors()
    {
        $this->db->select('t1.*, t2.name as state_name');
        $this->db->from('ps_vendor_master as t1');
        $this->db->join('ps_state_master as t2', 't1.state = t2.id', 'left');
        $this->db->where(array("t1.status !=" => 2));
        $this->db->order_by("t1.id", "DESC");
        return $this->db->get()->result_array();
    }

    public function get_states()
    {
        $this->db->select('*');
        $this->db->from('ps_state_master');
        $this->db->where('status', 0);
        $this->db->order_by('id', 'ASC');
        return $this->db->get()->result_array();
    }

    public function get_stock_report()
    {
        $this->db->select('
            t1.id,
            t1.name,
            t1.hsn_code,
            t1.uom,
            t1.amount,
            t1.tax_percentage,
            t1.current_stock,
            t1.opening_stock,
            COALESCE(SUM(t2.quantity), 0) as total_purchased,
            COALESCE(SUM(t3.quantity), 0) as total_sold
        ');
        $this->db->from('ps_product_master as t1');
        $this->db->join('ps_purchase_detail_master as t2', 't2.product_id = t1.id AND t2.status = 0', 'left');
        $this->db->join('ps_sale_detail_master as t3', 't3.product_id = t1.id AND t3.status = 0', 'left');
        $this->db->where('t1.status', 0);
        $this->db->group_by('t1.id');
        $this->db->order_by('t1.name', 'ASC');

        return $this->db->get()->result_array();
    }

    public function get_product_by_id($product_id)
    {
        $this->db->select('*');
        $this->db->from('ps_product_master');
        $this->db->where('id', $product_id);
        return $this->db->get()->row_array();
    }

    public function get_product_purchases($product_id)
    {
        $this->db->select('
            t1.purchase_no,
            t1.purchase_date,
            t1.batch_no,
            t2.vendor_name,
            t3.quantity,
            t3.amount,
            t3.line_total as taxable_amount,
            t3.tax_percentage,
            t3.tax_amount,
            t3.total_amount
        ');
        $this->db->from('ps_purchase_master as t1');
        $this->db->join('(SELECT id, name as vendor_name FROM ps_vendor_master) as t2', 't2.id = t1.vendor_id', 'left');
        $this->db->join('ps_purchase_detail_master as t3', 't3.purchase_id = t1.id', 'inner');
        $this->db->where('t3.product_id', $product_id);
        $this->db->where('t1.status', 0);
        $this->db->where('t3.status', 0);
        $this->db->order_by('t1.purchase_date', 'DESC');
        $this->db->order_by('t1.id', 'DESC');

        return $this->db->get()->result_array();
    }

    public function get_product_sales($product_id)
    {
        $this->db->select('
            t1.sale_no,
            t1.sale_date,
            t2.customer_name,
            t3.quantity,
            t3.amount,
            t3.line_total as taxable_amount,
            t3.tax_percentage,
            t3.tax_amount,
            t3.total_amount,
            t3.employee_incentive_amount,
            t4.batch_no
        ');
        $this->db->from('ps_sale_master as t1');
        $this->db->join('(SELECT id, name as customer_name FROM ps_customer_master) as t2', 't2.id = t1.customer_id', 'left');
        $this->db->join('ps_sale_detail_master as t3', 't3.sale_id = t1.id', 'inner');
        $this->db->join('ps_purchase_master as t4', 't4.id = t3.batch_id', 'left');
        $this->db->where('t3.product_id', $product_id);
        $this->db->where('t1.status', 0);
        $this->db->where('t3.status', 0);
        $this->db->order_by('t1.sale_date', 'DESC');
        $this->db->order_by('t1.id', 'DESC');

        return $this->db->get()->result_array();
    }
}
