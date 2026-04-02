<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Counter_sales_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->load->helper('path');
    }

    public function get_treatments()
    {
        $this->db->select('t1.id, t1.name, t1.status, t2.name as counter_sales_category_name, t2.id as counter_sales_category_id');
        $this->db->from('counter_sales_treatment as t1');
        $this->db->join('counter_sales_treatment_category as t2', "t2.id = t1.treatment_category_id");
        $this->db->where_in('t1.status', [0, 1]);

        $query = $this->db->get()->result_array();
        return $query;
    }

    public function get_treatment_details($treatment_id)
    {
        $this->db->select('counter_sales_treatment.*');
        $this->db->from('counter_sales_treatment');
        $this->db->where('counter_sales_treatment.id', $treatment_id);
        $query = $this->db->get()->row_array();

        return $query;
    }

    public function get_treatment_categories()
    {
        $this->db->select('t1.id, t1.name, t1.status');
        $this->db->from('counter_sales_treatment_category as t1');
        $this->db->where_in('t1.status', [0, 1]);

        $query = $this->db->get()->result_array();
        return $query;
    }

    public function get_treatment_category_details($treatment_category_id)
    {
        $this->db->select('t1.*');
        $this->db->from('counter_sales_treatment_category as t1');
        $this->db->where('t1.id', $treatment_category_id);
        $query = $this->db->get()->row_array();

        return $query;
    }

    public function get_sites()
    {
        $this->db->select('t1.*');
        $this->db->from('site_master as t1');
        $this->db->where(array("t1.status !=" => 2));
        $this->db->order_by('t1.site_id', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_treatment_mapping()
    {
        $this->db->select('m.id, m.site_id, s.site_name as site_name, m.status, COUNT(t.id) as treatment_count');
        $this->db->from('counter_sales_treatment_mapping m');
        $this->db->join('site_master s', 's.site_id = m.site_id', 'left');
        $this->db->join('counter_sales_treatment_mapping_details d', 'd.mapping_id = m.id', 'left');
        $this->db->join('counter_sales_treatment t', 't.id = d.treatment_id', 'left');
        $this->db->where('m.status !=', 2);
        $this->db->group_by('m.id');
        $this->db->order_by('m.id', 'DESC');

        return $this->db->get()->result_array();
    }

    public function check_site_mapping($site_id)
    {
        $this->db->where('site_id', $site_id);
        $this->db->where('status !=', 2);

        return $this->db->count_all_results('counter_sales_treatment_mapping');
    }

    public function delete_site_mappings($site_id)
    {
        $this->db->where('site_id', $site_id);
        $this->db->update('counter_sales_treatment_mapping', ['status' => 2]);

        $this->db->query("DELETE d FROM counter_sales_treatment_mapping_details d 
                    JOIN counter_sales_treatment_mapping m ON d.mapping_id = m.id 
                    WHERE m.site_id = $site_id AND m.status = 2");

        return true;
    }

    public function save_treatment_mapping($site_id, $treatment_ids, $amounts)
    {
        $mapping_data = [
            'site_id' => $site_id,
            "created_by" => $this->session->userdata('emp_id'),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $this->db->insert('counter_sales_treatment_mapping', $mapping_data);
        $mapping_id = $this->db->insert_id();

        $details_data = [];
        for ($i = 0; $i < count($treatment_ids); $i++) {
            $details_data[] = [
                'mapping_id' => $mapping_id,
                'treatment_id' => $treatment_ids[$i],
                'amount' => $amounts[$i],
                "created_by" => $this->session->userdata('emp_id'),
                'created_at' => date('Y-m-d H:i:s'),
            ];
        }

        if (!empty($details_data)) {
            $this->db->insert_batch('counter_sales_treatment_mapping_details', $details_data);
        }

        return true;
    }

    public function get_treatment_mapping_by_id($id)
    {
        $this->db->where('id', $id);
        return $this->db->get('counter_sales_treatment_mapping')->row_array();
    }

    public function get_site_name($site_id)
    {
        $this->db->select('site_name');
        $this->db->where('site_id', $site_id);
        $result = $this->db->get('site_master')->row();

        return $result ? $result->site_name : 'Unknown Site';
    }

    public function get_treatment_mapping_details($mapping_id)
    {
        $this->db->select('d.*, t.name as treatment_name');
        $this->db->from('counter_sales_treatment_mapping_details d');
        $this->db->join('counter_sales_treatment t', 't.id = d.treatment_id', 'left');
        $this->db->where('d.mapping_id', $mapping_id);

        return $this->db->get()->result_array();
    }

    public function delete_mapping_details($mapping_id)
    {
        $this->db->where('mapping_id', $mapping_id);
        $this->db->delete('counter_sales_treatment_mapping_details');

        return true;
    }

    public function update_treatment_mapping($mapping_id, $site_id, $treatment_ids, $amounts)
    {
        $mapping_data = [
            'site_id' => $site_id,
        ];

        $this->db->where('id', $mapping_id);
        $this->db->update('counter_sales_treatment_mapping', $mapping_data);

        $details_data = [];
        for ($i = 0; $i < count($treatment_ids); $i++) {
            $details_data[] = [
                'mapping_id' => $mapping_id,
                'treatment_id' => $treatment_ids[$i],
                'amount' => $amounts[$i]
            ];
        }

        if (!empty($details_data)) {
            $this->db->insert_batch('counter_sales_treatment_mapping_details', $details_data);
        }

        return true;
    }

    public function delete_treatment_mapping($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('counter_sales_treatment_mapping');

        $this->db->where('mapping_id', $id);
        $this->db->delete('counter_sales_treatment_mapping_details');

        return true;
    }
}
