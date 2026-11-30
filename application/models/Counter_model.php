<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Counter_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->load->helper('path');
    }

    public function get_counter_mappings()
    {
        $months = array(
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December'
        );

        $this->db->select('t2.site_name, t1.site_id, t1.month, t1.year');
        $this->db->from('counter_invoice_mapping t1');
        $this->db->join('site_master t2', 't2.site_id = t1.site_id');
        $this->db->group_by('t1.site_id, t1.month, t1.year');
        $this->db->order_by('t2.site_name, t1.month, t1.year');
        $result = $this->db->get()->result_array();

        foreach ($result as &$row) {
            $row['month_name'] = isset($months[$row['month']]) ? $months[$row['month']] : 'Unknown';
        }

        return $result;
    }

    public function get_treatments()
    {
        $this->db->select('t1.sno, t1.name, t2.name as category, t2.sno as category_sno');
        $this->db->from('treatments as t1');
        $this->db->join('treatments_category as t2', "t2.sno = t1.category");
        $this->db->where("t1.status", 0);
        return $this->db->get()->result_array();
    }

    public function get_departments()
    {
        $this->db->select('*');
        $this->db->from('counter_invoice_department');
        $this->db->where('status', 0);
        $this->db->where('name !=', 'SA');
        return $this->db->get()->result_array();
    }

    public function get_departments_with_sa()
    {
        $this->db->select('*');
        $this->db->from('counter_invoice_department');
        $this->db->where('status', 0);
        return $this->db->get()->result_array();
    }

    public function get_categories()
    {
        $this->db->select('*');
        $this->db->from('counter_invoice_category');
        $this->db->where('status', 0);
        return $this->db->get()->result_array();
    }

    public function get_treatment_category($treatmentId)
    {
        $this->db->select('category');
        $this->db->from('treatments');
        $this->db->where('sno', $treatmentId);
        $result = $this->db->get()->row_array();
        return $result ? $result['category'] : null;
    }

    public function get_counter_mapping_details($site_id, $month, $year)
    {
        $months = array(
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December'
        );

        $this->db->select('t1.*, t2.name as treatment_name, t3.name as category_name');
        $this->db->from('counter_invoice_mapping t1');
        $this->db->join('treatments t2', 't2.sno = t1.treatment_id', 'left');
        $this->db->join('treatments_category t3', 't3.sno = t1.treatment_category_id', 'left');
        $this->db->where('t1.site_id', $site_id);
        $this->db->where('t1.month', $month);
        $this->db->where('t1.year', $year);
        $this->db->where('t1.status', 0);

        $result = $this->db->get()->result_array();

        foreach ($result as &$row) {
            $row['month_name'] = isset($months[$row['month']]) ? $months[$row['month']] : 'Unknown';
        }

        return $result;
    }

    public function update_counter_mapping($site_id, $year, $data)
    {
        $this->db->where('site_id', $site_id);
        $this->db->where('year', $year);
        $this->db->delete('counter_invoice_mapping');

        if (!empty($data)) {
            $this->db->insert_batch('counter_invoice_mapping', $data);
        }
        return true;
    }

    public function get_counter_employees()
    {
        $this->db->select('t1.*, t2.site_name, t3.name as department_name');
        $this->db->from('counter_employee_master as t1');
        $this->db->join('site_master as t2', "t2.site_id = t1.site_id");
        $this->db->join('counter_invoice_department as t3', "t3.id = t1.department_id");
        $this->db->where_in("t1.status", [0, 1]);
        return $this->db->get()->result_array();
    }

    public function counter_emp_details($counter_id = "")
    {
        $this->db->select('t1.*');
        $this->db->from('counter_employee_master as t1');
        $this->db->where(array("t1.id" => $counter_id));
        $this->db->order_by('t1.id', 'ASC');
        return $this->db->get()->row_array();
    }

    public function get_grouped_counter_sales()
    {
        $months = array(
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December'
        );

        $this->db->select('
            counter_sales.site_id,
            site_master.site_name,
            counter_sales.sales_month,
            counter_sales.sales_year,
            COUNT(*) as total_sales,
            SUM(counter_sales.amount) as total_amount
        ');
        $this->db->from('counter_sales');
        $this->db->join('site_master', 'site_master.site_id = counter_sales.site_id', 'left');
        $this->db->group_by(['counter_sales.site_id', 'counter_sales.sales_month', 'counter_sales.sales_year']);
        $this->db->order_by('counter_sales.sales_year', 'DESC');
        $this->db->order_by('counter_sales.sales_month', 'DESC');
        $this->db->order_by('counter_sales.site_id', 'ASC');

        $result = $this->db->get()->result_array();

        foreach ($result as &$row) {
            $row['month_name'] = isset($months[$row['sales_month']]) ? $months[$row['sales_month']] : 'Unknown';
        }

        return $result;
    }

    public function get_counter_details($site_id, $sales_month, $sales_year)
    {
        $this->db->select('counter_sales.*');
        $this->db->from('counter_sales');
        $this->db->where('counter_sales.site_id', $site_id);
        $this->db->where('counter_sales.sales_month', $sales_month);
        $this->db->where('counter_sales.sales_year', $sales_year);
        return $this->db->get()->result_array();
    }

    // ================================================================
    // MANUAL UPLOAD — Main Sales
    // ================================================================

    /**
     * Get saved manual sales for a month/year, keyed by site_id.
     * Returns: [ site_id => ['vas'=>x, 'additives'=>y, 'bodyshop'=>z, 'treatment_count'=>n] ]
     */
    public function get_manual_sales_by_month($month, $year)
    {
        $rows = $this->db->get_where('counter_manual_sales', [
            'month' => $month,
            'year'  => $year
        ])->result_array();

        $result = [];
        foreach ($rows as $row) {
            $result[$row['site_id']] = [
                'vas'             => $row['vas'],
                'additives'       => $row['additives'],
                'bodyshop'        => $row['bodyshop'],
                'water_wash'      => isset($row['water_wash']) ? $row['water_wash'] : 0,
                'royalty'         => isset($row['royalty']) ? $row['royalty'] : 0,
                'treatment_count' => isset($row['treatment_count']) ? $row['treatment_count'] : 0,
            ];
        }
        return $result;
    }

    /**
     * Upsert main sales rows for the given month/year.
     * Deletes all existing rows for that period, then inserts the new batch.
     */
    public function save_manual_sales($month, $year, $batch_data)
    {
        // Delete old rows for this period
        $this->db->where('month', $month)->where('year', $year)->delete('counter_manual_sales');

        $site_id_map = [];

        if (!empty($batch_data)) {
            foreach ($batch_data as $row) {
                $this->db->insert('counter_manual_sales', $row);
                $site_id_map[$row['site_id']] = $this->db->insert_id();
            }
        }

        return $site_id_map;
    }


    // ================================================================
    // MANUAL UPLOAD — Treatment Counts (detail table)
    // ================================================================

    /**
     * Get treatments for a site from counter_treatment_mapping_details
     * joined with treatments + category. Returns all active treatments for the site.
     */
    public function get_site_treatments($site_id)
    {
        $this->db->select('
            d.treatment_id,
            t.name  AS treatment_name,
            tc.name AS category_name,
            tc.sno  AS category_id,
            d.amount
        ');
        $this->db->from('counter_treatment_mapping_details d');
        $this->db->join('counter_treatment_mapping_master m', 'm.id = d.master_id',   'left');
        $this->db->join('treatments t',           't.sno = d.treatment_id',           'left');
        $this->db->join('treatments_category tc', 'tc.sno = t.category',              'left');
        $this->db->where('m.site_id', $site_id);
        $this->db->where('m.status',  0);
        $this->db->where('d.amount >', 0);
        $this->db->order_by('tc.name, t.name');
        return $this->db->get()->result_array();
    }

    // ── Get SA employees for a site ───────────────────────────────────────────────
    //
    // "SA" is the department whose name = 'SA' in counter_invoice_department.
    // Returns: [ ['id' => x, 'name' => 'Employee Name'], ... ]
    //
    public function get_site_sa_employees($site_id)
    {
        $this->db->select('e.id, e.name');
        $this->db->from('counter_employee_master e');
        $this->db->join('counter_invoice_department d', 'd.id = e.department_id', 'left');
        $this->db->where('e.site_id',  $site_id);
        $this->db->where('e.status',   0);
        $this->db->where('d.name',     'SA');
        $this->db->order_by('e.name',  'ASC');
        return $this->db->get()->result_array();
    }

    public function get_manual_treatment_counts_by_employee($month, $year)
    {
        $rows = $this->db->get_where('counter_manual_sales_treatments', [
            'month'  => $month,
            'year'   => $year,
            'status' => 0
        ])->result_array();

        $result = [];
        foreach ($rows as $row) {
            $sid = $row['site_id'];
            $tid = $row['treatment_id'];
            $eid = $row['employee_id'];
            $result[$sid][$tid][$eid] = (int)$row['count'];
        }
        return $result;
    }

    // ── Save (replace) employee treatment counts for one site/month/year ──────────
    //
    // Deletes all existing rows for site+month+year then re-inserts.
    // $rows: array of associative arrays with keys:
    //   counter_sales_id, site_id, month, year, treatment_id, employee_id,
    //   count, created_by, created_at
    //
    public function save_site_treatment_employee_counts($site_id, $month, $year, $rows)
    {
        // Remove existing rows for this site/period
        $this->db->where('site_id', $site_id)
            ->where('month',   $month)
            ->where('year',    $year)
            ->delete('counter_manual_sales_treatments');

        if (empty($rows)) {
            return true;
        }

        return $this->db->insert_batch('counter_manual_sales_treatments', $rows);
    }

    /**
     * Get saved unit amounts per treatment for a site/month/year.
     * Reads from counter_manual_sales_treatments (one row per employee,
     * so we just need the first non-null amount for each treatment_id).
     *
     * Returns: [ treatment_id => unit_amount ]
     */
    public function get_saved_treatment_unit_amounts($site_id, $month, $year)
    {
        $rows = $this->db->select('treatment_id, amount')
            ->get_where('counter_manual_sales_treatments', [
                'site_id' => $site_id,
                'month'   => $month,
                'year'    => $year,
            ])->result_array();

        $result = [];
        foreach ($rows as $row) {
            $tid = $row['treatment_id'];
            // All rows for the same treatment share the same unit price —
            // keep the first one encountered.
            if (!isset($result[$tid])) {
                $result[$tid] = (float)$row['amount'];
            }
        }
        return $result;
    }

    // ─── Counter Treatment Mapping ───────────────────────────────────────────────

    public function get_all_counter_treatment_mappings()
    {
        $this->db->select('m.id, m.site_id, s.site_name, m.created_at');
        $this->db->from('counter_treatment_mapping_master m');
        $this->db->join('site_master s', 's.site_id = m.site_id', 'left');
        $this->db->order_by('m.id', 'DESC');
        return $this->db->get()->result_array();
    }

    public function counter_treatment_mapping_exists($site_id)
    {
        return $this->db->get_where('counter_treatment_mapping_master', [
            'site_id' => $site_id
        ])->num_rows() > 0;
    }

    public function get_counter_treatment_master_by_site($site_id)
    {
        return $this->db->get_where('counter_treatment_mapping_master', [
            'site_id' => $site_id
        ])->row_array();
    }

    public function get_counter_treatment_master_by_id($id)
    {
        return $this->db->get_where('counter_treatment_mapping_master', [
            'id' => $id
        ])->row_array();
    }

    public function get_counter_treatment_details($master_id)
    {
        $this->db->select('d.*, t.name as treatment_name, tc.name as category_name');
        $this->db->from('counter_treatment_mapping_details d');
        $this->db->join('treatments t', 't.sno = d.treatment_id', 'left');
        $this->db->join('treatments_category tc', 'tc.sno = t.category', 'left');
        $this->db->where('d.master_id', $master_id);
        $this->db->order_by('d.treatment_id', 'ASC');
        return $this->db->get()->result_array();
    }

    public function save_counter_treatment_mapping($site_id, $amounts, $user_id)
    {
        $now = date('Y-m-d H:i:s');

        // Insert master
        $this->db->insert('counter_treatment_mapping_master', [
            'site_id'    => $site_id,
            'created_by' => $this->session->userdata('emp_id'),
            'created_at' => $now
        ]);
        $master_id = $this->db->insert_id();

        // Insert details
        $batch = [];
        foreach ($amounts as $treatment_id => $amount) {
            $batch[] = [
                'master_id'    => $master_id,
                'treatment_id' => $treatment_id,
                'amount'       => ($amount === '' || $amount === null) ? 0 : $amount,
                'created_by'      => $this->session->userdata('emp_id'),
                'created_at'      => date('Y-m-d H:i:s'),
            ];
        }

        if (!empty($batch)) {
            $this->db->insert_batch('counter_treatment_mapping_details', $batch);
        }

        return $master_id;
    }

    public function update_counter_treatment_mapping($master_id, $amounts, $user_id)
    {
        $now = date('Y-m-d H:i:s');

        // Update master timestamp
        $this->db->where('id', $master_id);
        $this->db->update('counter_treatment_mapping_master', [
            'updated_by' => $this->session->userdata('emp_id'),
            'updated_at' => $now
        ]);

        // Delete old details and re-insert
        $this->db->delete('counter_treatment_mapping_details', ['master_id' => $master_id]);

        $batch = [];
        foreach ($amounts as $treatment_id => $amount) {
            $batch[] = [
                'master_id'    => $master_id,
                'treatment_id' => $treatment_id,
                'amount'       => ($amount === '' || $amount === null) ? 0 : $amount,
                'updated_by' => $this->session->userdata('emp_id'),
                'updated_at' => $now
            ];
        }

        if (!empty($batch)) {
            $this->db->insert_batch('counter_treatment_mapping_details', $batch);
        }

        return true;
    }

    public function delete_counter_treatment_mapping($master_id)
    {
        $this->db->delete('counter_treatment_mapping_details', ['master_id' => $master_id]);
        $this->db->delete('counter_treatment_mapping_master', ['id' => $master_id]);
        return true;
    }

    public function get_mapped_site_ids()
    {
        $result = $this->db->select('site_id')->get('counter_treatment_mapping_master')->result_array();
        return array_column($result, 'site_id');
    }
}
