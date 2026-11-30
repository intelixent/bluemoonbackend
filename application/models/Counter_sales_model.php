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

    public function get_daily_counter_reports($date, $site_id)
    {
        $this->db->select('site_name as site_name');
        $this->db->from('site_master as t1');
        $this->db->where('t1.site_id', $site_id);
        $query = $this->db->get();
        $site_name = ($query->num_rows() > 0) ? $query->row()->site_name : '';

        $this->db->select('
        t.name as treatment_name,
        tc.name as treatment_category_name,
        SUM(cssd.nos) as total_nos,
        SUM(cssd.amount) as total_amount
    ');
        $this->db->from('counter_sales_sold css');
        $this->db->join('counter_sales_sold_details cssd', 'css.id = cssd.sold_id');
        $this->db->join('counter_sales_treatment t', 'cssd.treatment_id = t.id');
        $this->db->join('counter_sales_treatment_category tc', 'cssd.treatment_category_id = tc.id', 'left');
        $this->db->where('css.date', $date);
        $this->db->where('css.site_id', $site_id);
        $this->db->where('css.status', 0);
        $this->db->where('cssd.status', 0);
        $this->db->group_by(['cssd.treatment_id', 'cssd.treatment_category_id']);
        $query = $this->db->get();
        $daily_data = $query->result_array();

        $total_nos = 0;
        $total_amount = 0;

        foreach ($daily_data as $row) {
            $total_nos += $row['total_nos'];
            $total_amount += $row['total_amount'];
        }

        return [
            'date' => $date,
            'site_id' => $site_id,
            'site_name' => $site_name,
            'daily_counter_data_reports' => $daily_data,
            'total_nos' => $total_nos,
            'total_amount' => $total_amount,
        ];
    }

    public function get_range_counter_reports($from_date, $to_date, $site_id)
{
    $this->db->select('site_name');
    $this->db->from('site_master');
    $this->db->where('site_id', $site_id);
    $query = $this->db->get();
    $site_name = ($query->num_rows() > 0) ? $query->row()->site_name : '';

    $range_data  = [];
    $grand_total_nos    = 0;
    $grand_total_amount = 0;

    $period = new DatePeriod(
        new DateTime($from_date),
        new DateInterval('P1D'),
        (new DateTime($to_date))->modify('+1 day')
    );

    foreach ($period as $dateObj) {
        $date = $dateObj->format("Y-m-d");

        $this->db->select('
            t.name as treatment_name,
            tc.name as treatment_category_name,
            SUM(cssd.nos) as total_nos,
            SUM(cssd.amount) as total_amount
        ');
        $this->db->from('counter_sales_sold css');
        $this->db->join('counter_sales_sold_details cssd', 'css.id = cssd.sold_id');
        $this->db->join('counter_sales_treatment t', 'cssd.treatment_id = t.id');
        $this->db->join('counter_sales_treatment_category tc', 'cssd.treatment_category_id = tc.id', 'left');
        $this->db->where('css.date', $date);
        $this->db->where('css.site_id', $site_id);
        $this->db->where('css.status', 0);
        $this->db->where('cssd.status', 0);
        $this->db->group_by(['cssd.treatment_id', 'cssd.treatment_category_id']);
        $query = $this->db->get();
        $daily_data = $query->result_array();

        $total_nos    = array_sum(array_column($daily_data, 'total_nos'));
        $total_amount = array_sum(array_column($daily_data, 'total_amount'));

        $grand_total_nos    += $total_nos;
        $grand_total_amount += $total_amount;

        $range_data[] = [
            'date' => $date,
            'site_id' => $site_id,
            'site_name' => $site_name,
            'daily_counter_data_reports' => $daily_data,
            'total_nos' => $total_nos,
            'total_amount' => $total_amount,
        ];
    }

    return [
        'site_name' => $site_name,
        'site_id' => $site_id,
        'from_date' => $from_date,
        'to_date' => $to_date,
        'range_reports' => $range_data,
        'grand_total_nos' => $grand_total_nos,
        'grand_total_amount' => $grand_total_amount,
    ];
}

public function get_combined_counter_reports($from_date, $to_date, $site_id)
{
    // Get site name
    $this->db->select('site_name');
    $this->db->from('site_master');
    $this->db->where('site_id', $site_id);
    $site_query = $this->db->get();
    $site_name = ($site_query->num_rows() > 0) ? $site_query->row()->site_name : '';

    // Aggregate sales data across the date range
    $this->db->select('
        t.name as treatment_name,
        tc.name as treatment_category_name,
        SUM(cssd.nos) as total_nos,
        SUM(cssd.amount) as total_amount
    ');
    $this->db->from('counter_sales_sold css');
    $this->db->join('counter_sales_sold_details cssd', 'css.id = cssd.sold_id', 'inner');
    $this->db->join('counter_sales_treatment t', 'cssd.treatment_id = t.id', 'inner');
    $this->db->join('counter_sales_treatment_category tc', 'cssd.treatment_category_id = tc.id', 'left');
    $this->db->where('css.site_id', $site_id);
    $this->db->where('css.date >=', $from_date);
    $this->db->where('css.date <=', $to_date);
    $this->db->where('css.status', 0);
    $this->db->where('cssd.status', 0);
    $this->db->group_by(['cssd.treatment_id', 'cssd.treatment_category_id']);
    $this->db->order_by('tc.name', 'ASC');
    $this->db->order_by('t.name', 'ASC');
    
    $query = $this->db->get();
    $combined_reports = $query->result_array();

    return array(
        'site_name' => $site_name,
        'site_id' => $site_id,
        'from_date' => $from_date,
        'to_date' => $to_date,
        'combined_reports' => $combined_reports
    );
}

    /**
     * Get all treatments mapped to a specific site with their unit price and category.
     * If no site mapping exists, fallback to all active treatments with unit price = 0.
     */
    public function get_site_mapped_treatments($site_id)
    {
        $this->db->select('
            t.id as treatment_id,
            t.name as treatment_name,
            t.treatment_category_id,
            tc.name as treatment_category_name,
            d.amount as unit_price
        ');
        $this->db->from('counter_sales_treatment_mapping m');
        $this->db->join('counter_sales_treatment_mapping_details d', 'd.mapping_id = m.id');
        $this->db->join('counter_sales_treatment t', 't.id = d.treatment_id');
        $this->db->join('counter_sales_treatment_category tc', 'tc.id = t.treatment_category_id', 'left');
        $this->db->where('m.site_id', $site_id);
        $this->db->where('m.status !=', 2);
        $this->db->where('d.status', 0);
        $this->db->where('t.status !=', 2);
        $this->db->order_by('tc.name', 'ASC');
        $this->db->order_by('t.name', 'ASC');
        $query = $this->db->get();
        $results = $query->result_array();

        if (!empty($results)) {
            return $results;
        }

        // Fallback: Return all active treatments
        $this->db->select('
            t.id as treatment_id,
            t.name as treatment_name,
            t.treatment_category_id,
            tc.name as treatment_category_name,
            0 as unit_price
        ');
        $this->db->from('counter_sales_treatment t');
        $this->db->join('counter_sales_treatment_category tc', 'tc.id = t.treatment_category_id', 'left');
        $this->db->where('t.status !=', 2);
        $this->db->order_by('tc.name', 'ASC');
        $this->db->order_by('t.name', 'ASC');
        return $this->db->get()->result_array();
    }

    /**
     * Get saved daily counter sales details for a specific site & date.
     */
    public function get_daily_sales_details($site_id, $date)
    {
        $this->db->select('
            cssd.id as detail_id,
            cssd.sold_id,
            cssd.treatment_id,
            cssd.treatment_category_id,
            cssd.nos,
            cssd.amount,
            t.name as treatment_name,
            tc.name as treatment_category_name
        ');
        $this->db->from('counter_sales_sold css');
        $this->db->join('counter_sales_sold_details cssd', 'css.id = cssd.sold_id');
        $this->db->join('counter_sales_treatment t', 'cssd.treatment_id = t.id', 'left');
        $this->db->join('counter_sales_treatment_category tc', 'cssd.treatment_category_id = tc.id', 'left');
        $this->db->where('css.site_id', $site_id);
        $this->db->where('css.date', $date);
        $this->db->where('css.status', 0);
        $this->db->where('cssd.status', 0);
        $this->db->order_by('cssd.id', 'ASC');
        $rows = $this->db->get()->result_array();

        // Get site mapped unit prices for accurate calculations
        $mapped_treatments = $this->get_site_mapped_treatments($site_id);
        $price_map = [];
        foreach ($mapped_treatments as $mt) {
            $price_map[$mt['treatment_id']] = (float)$mt['unit_price'];
        }

        foreach ($rows as &$r) {
            $tid = $r['treatment_id'];
            $nos = (float)$r['nos'];
            $unit_price = isset($price_map[$tid]) ? $price_map[$tid] : ($nos > 0 ? (float)$r['amount'] / $nos : 0);
            $r['unit_price'] = $unit_price;
        }

        return $rows;
    }

    /**
     * Save/update daily counter sales for a site and date.
     */
    public function save_daily_sales($site_id, $date, $items, $user_id = null)
    {
        if (empty($user_id)) {
            $user_id = $this->session->userdata('emp_id') ?: 1;
        }
        $now = date('Y-m-d H:i:s');

        // Check if a record in counter_sales_sold already exists for this site & date
        $existing = $this->db->get_where('counter_sales_sold', [
            'site_id' => $site_id,
            'date'    => $date,
        ])->row_array();

        if (!empty($existing)) {
            $sold_id = $existing['id'];
            // Re-activate if it was inactive
            if ($existing['status'] != 0) {
                $this->db->where('id', $sold_id)->update('counter_sales_sold', [
                    'status'     => 0,
                    'created_by' => $user_id,
                    'created_at' => $now
                ]);
            }
        } else {
            $this->db->insert('counter_sales_sold', [
                'site_id'    => $site_id,
                'date'       => $date,
                'created_by' => $user_id,
                'created_at' => $now,
                'status'     => 0
            ]);
            $sold_id = $this->db->insert_id();
        }

        // Delete old details for this sold_id
        $this->db->where('sold_id', $sold_id)->delete('counter_sales_sold_details');

        if (!empty($items)) {
            $batch_data = [];
            foreach ($items as $item) {
                $treatment_id = $item['treatment_id'];
                $cat_id       = isset($item['treatment_category_id']) ? $item['treatment_category_id'] : 0;
                $nos          = (float)$item['nos'];
                $amount       = (float)$item['amount'];

                if ($nos <= 0) {
                    continue;
                }

                // If category_id was not supplied, lookup from counter_sales_treatment
                if (empty($cat_id)) {
                    $t_info = $this->db->get_where('counter_sales_treatment', ['id' => $treatment_id])->row_array();
                    $cat_id = $t_info ? $t_info['treatment_category_id'] : 0;
                }

                $batch_data[] = [
                    'sold_id'               => $sold_id,
                    'treatment_id'          => $treatment_id,
                    'treatment_category_id' => $cat_id,
                    'nos'                   => $nos,
                    'amount'                => $amount,
                    'created_by'            => $user_id,
                    'created_at'            => $now,
                    'status'                => 0
                ];
            }

            if (!empty($batch_data)) {
                $this->db->insert_batch('counter_sales_sold_details', $batch_data);
            }
        } else {
            // If all items removed, mark counter_sales_sold status as 2 (deleted)
            $this->db->where('id', $sold_id)->update('counter_sales_sold', ['status' => 2]);
        }

        return true;
    }
}
