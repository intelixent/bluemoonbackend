<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Counter_incentive_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function get_site_info($site_id)
    {
        $this->db->select('site_name as site_name');
        $this->db->from('site_master');
        $this->db->where('site_id', $site_id);
        $site_info = $this->db->get()->row_array();
        return $site_info['site_name'] ?? 'Unknown Site';
    }

    public function get_counter_employees($site_id)
    {
        $this->db->select('id, name');
        $this->db->from('counter_employee_master');
        $this->db->where('site_id', $site_id);
        $this->db->where('department_id', 1);
        $this->db->where('status', 0);
        return $this->db->get()->result_array();
    }

    public function get_treatment_ids_by_category($category)
    {
        $this->db->select('sno');
        $this->db->from('treatments');
        $this->db->where('category', $category);
        $treatments = $this->db->get()->result_array();
        return array_column($treatments, 'sno');
    }

    /**
     * Get treatment name map: [treatment_id => treatment_name]
     */
    public function get_treatment_name_map()
    {
        $this->db->select('sno, name, category');
        $this->db->from('treatments');
        $results = $this->db->get()->result_array();

        $map = [];
        foreach ($results as $row) {
            $map[$row['sno']] = [
                'name'     => $row['name'],
                'category' => $row['category'],
            ];
        }
        return $map;
    }

    /**
     * Get all manual sales treatment rows for a site/month/year.
     * Joins counter_manual_sales to get counter_sales_id context.
     */
    public function get_manual_sales_treatments($site_id, $month, $year)
    {
        $this->db->select('cmst.*');
        $this->db->from('counter_manual_sales_treatments cmst');
        $this->db->where('cmst.site_id', $site_id);
        $this->db->where('cmst.month', $month);
        $this->db->where('cmst.year', $year);
        $this->db->where('cmst.status', 0);
        return $this->db->get()->result_array();
    }

    /**
     * Get the counter_manual_sales summary row for a site/month/year.
     * Returns vas, additives, bodyshop totals.
     */
    public function get_manual_sales_summary($site_id, $month, $year)
    {
        $this->db->select('vas, additives, bodyshop, water_wash, treatment_count');
        $this->db->from('counter_manual_sales');
        $this->db->where('site_id', $site_id);
        $this->db->where('month', $month);
        $this->db->where('year', $year);
        $this->db->where('status', 0);
        return $this->db->get()->row_array();
    }

    public function get_incentive_mapping($site_id, $month, $year, $treatment_ids)
    {
        if (empty($treatment_ids)) {
            return [];
        }

        $this->db->select('treatment_id, value as incentive_rate');
        $this->db->from('counter_invoice_mapping');
        $this->db->where('site_id', $site_id);
        $this->db->where('month', $month);
        $this->db->where('year', $year);
        $this->db->where_in('treatment_id', $treatment_ids);
        $rates = $this->db->get()->result_array();

        $incentive_rates = [];
        foreach ($rates as $row) {
            $incentive_rates[$row['treatment_id']] = floatval($row['incentive_rate']);
        }

        return $incentive_rates;
    }

    public function get_department_rates($site_id, $month, $year, $category_id)
    {
        $this->db->select('department, treatment_category_id, value');
        $this->db->from('counter_invoice_mapping');
        $this->db->where('site_id', $site_id);
        $this->db->where('month', $month);
        $this->db->where('year', $year);
        $this->db->where('treatment_category_id', $category_id);
        $this->db->where('type', 'percentage');
        $rates = $this->db->get()->result_array();

        $dept_rates = [];
        foreach ($rates as $rate) {
            $dept_rates[$rate['department']] = floatval($rate['value']);
        }

        return $dept_rates;
    }

    public function get_departments()
    {
        $this->db->select('id, name');
        $this->db->from('counter_invoice_department');
        $this->db->where('status', 0);
        return $this->db->get()->result_array();
    }

    public function generate_incentive_report($month, $year, $site_id)
    {
        if (empty($month) || empty($year) || empty($site_id)) {
            return ["status" => false, "message" => "Month, Year, and Site ID are required."];
        }

        // ── Basic lookups ──────────────────────────────────────────────────────
        $site_name = $this->get_site_info($site_id);

        $employees = $this->get_counter_employees($site_id);

        // Map: employee_id => employee_name
        $employee_map = [];
        foreach ($employees as $emp) {
            $employee_map[$emp['id']] = $emp['name'];
        }

        // Treatment category sets
        $valid_category1_treatment_ids = $this->get_treatment_ids_by_category(1); // VAS
        $valid_category2_treatment_ids = $this->get_treatment_ids_by_category(2); // Additives

        $all_treatment_ids = array_merge($valid_category1_treatment_ids, $valid_category2_treatment_ids);

        // Treatment name/category map
        $treatment_map = $this->get_treatment_name_map();

        // Incentive rates per treatment
        $incentive_rates = $this->get_incentive_mapping($site_id, $month, $year, $all_treatment_ids);

        // Department percentage rates
        $dept_rates_cat1 = $this->get_department_rates($site_id, $month, $year, 1);
        $dept_rates_cat2 = $this->get_department_rates($site_id, $month, $year, 2);

        $departments = $this->get_departments();

        // Manual sales treatments (all rows for site/month/year)
        $all_treatment_rows = $this->get_manual_sales_treatments($site_id, $month, $year);

        // Manual sales summary (for total VAS / Additives amounts)
        $sales_summary = $this->get_manual_sales_summary($site_id, $month, $year);
        $category1_total_amount = floatval($sales_summary['vas'] ?? 0);
        $category2_total_amount = floatval($sales_summary['additives'] ?? 0);

        // ── Build per-employee data ────────────────────────────────────────────
        // Index treatment rows by employee_id
        $rows_by_employee = [];
        foreach ($all_treatment_rows as $row) {
            $emp_id = $row['employee_id'];
            if (!isset($rows_by_employee[$emp_id])) {
                $rows_by_employee[$emp_id] = [];
            }
            $rows_by_employee[$emp_id][] = $row;
        }

        $report_data            = [];
        $treatment_breakdown_data = [];

        foreach ($employees as $employee) {
            $emp_id       = $employee['id'];
            $advisor_name = $employee['name'];

            $cat1_count     = 0;
            $cat2_count     = 0;
            $cat1_incentive = 0.0;
            $cat2_incentive = 0.0;

            $treatment_summary = []; // [treatment_id => [...]]

            $emp_rows = $rows_by_employee[$emp_id] ?? [];

            foreach ($emp_rows as $row) {
                $treatment_id   = $row['treatment_id'];
                $row_count      = intval($row['count']);

                // Skip treatments not in either category
                $is_cat1 = in_array($treatment_id, $valid_category1_treatment_ids);
                $is_cat2 = in_array($treatment_id, $valid_category2_treatment_ids);
                if (!$is_cat1 && !$is_cat2) continue;

                $category       = $is_cat1 ? 1 : 2;
                $treatment_name = $treatment_map[$treatment_id]['name'] ?? ('Treatment #' . $treatment_id);

                // Incentive = rate × count
                $rate           = isset($incentive_rates[$treatment_id]) ? floatval($incentive_rates[$treatment_id]) : 0;
                $line_incentive = $rate * $row_count;

                // Accumulate per-treatment summary (group by treatment_id within employee)
                if (!isset($treatment_summary[$treatment_id])) {
                    $treatment_summary[$treatment_id] = [
                        'treatment_name' => $treatment_name,
                        'category'       => $category,
                        'count'          => $row_count,
                        'incentive_rate' => $rate,
                        'incentive'      => $line_incentive,
                    ];
                } else {
                    $treatment_summary[$treatment_id]['count']     += $row_count;
                    $treatment_summary[$treatment_id]['incentive'] += $line_incentive;
                }

                if ($is_cat1) {
                    $cat1_count     += $row_count;
                    $cat1_incentive += $line_incentive;
                } else {
                    $cat2_count     += $row_count;
                    $cat2_incentive += $line_incentive;
                }
            }

            $total_count     = $cat1_count + $cat2_count;
            $total_incentive = $cat1_incentive + $cat2_incentive;

            if ($total_count > 0) {
                $report_data[] = [
                    'advisor_name'       => $advisor_name,
                    'category1_count'    => $cat1_count,
                    'category2_count'    => $cat2_count,
                    'total_count'        => $total_count,
                    'category1_incentive' => $cat1_incentive,
                    'category2_incentive' => $cat2_incentive,
                    'total_incentive'    => $total_incentive,
                ];

                foreach ($treatment_summary as $summary) {
                    $treatment_breakdown_data[] = [
                        'advisor_name'   => $advisor_name,
                        'treatment_name' => $summary['treatment_name'],
                        'count'          => $summary['count'],
                        'incentive_rate' => $summary['incentive_rate'],
                        'incentive'      => $summary['incentive'],
                        'category'       => $summary['category'],
                    ];
                }
            }
        }

        // ── Department-wise counts from treatment rows ────────────────────────
        // For department tables we need: treatment_count = total count of
        // VAS / Additives treatments across ALL employees.
        $cat1_treatment_count = 0;
        $cat2_treatment_count = 0;

        foreach ($all_treatment_rows as $row) {
            $tid = $row['treatment_id'];
            $cnt = intval($row['count']);

            if (in_array($tid, $valid_category1_treatment_ids)) {
                $cat1_treatment_count += $cnt;
            } elseif (in_array($tid, $valid_category2_treatment_ids)) {
                $cat2_treatment_count += $cnt;
            }
        }

        // ── Build department incentive tables ─────────────────────────────────
        $department_wise_category1 = [];
        foreach ($departments as $dept) {
            if (in_array($dept['id'], [1, 6])) continue;

            $dept_id        = $dept['id'];
            $dept_name      = $dept['name'];
            $percentage     = isset($dept_rates_cat1[$dept_id]) ? $dept_rates_cat1[$dept_id] : 0;
            $incentive_amount = ($percentage / 100) * $category1_total_amount;

            if ($percentage > 0 || $incentive_amount > 0) {
                $department_wise_category1[] = [
                    'department'       => $dept_name,
                    'treatment_count'  => $cat1_treatment_count,
                    'total_amount'     => $category1_total_amount,
                    'percentage'       => $percentage,
                    'total_incentive'  => $incentive_amount,
                ];
            }
        }

        $department_wise_category2 = [];
        foreach ($departments as $dept) {
            if (in_array($dept['id'], [1, 6])) continue;

            $dept_id        = $dept['id'];
            $dept_name      = $dept['name'];
            $percentage     = isset($dept_rates_cat2[$dept_id]) ? $dept_rates_cat2[$dept_id] : 0;
            $incentive_amount = ($percentage / 100) * $category2_total_amount;

            if ($percentage > 0 || $incentive_amount > 0) {
                $department_wise_category2[] = [
                    'department'      => $dept_name,
                    'treatment_count' => $cat2_treatment_count,
                    'total_amount'    => $category2_total_amount,
                    'percentage'      => $percentage,
                    'total_incentive' => $incentive_amount,
                ];
            }
        }

        return [
            'report_data'               => $report_data,
            'treatment_breakdown_data'  => $treatment_breakdown_data,
            'department_wise_category1' => $department_wise_category1,
            'department_wise_category2' => $department_wise_category2,
            'month'                     => $month,
            'year'                      => $year,
            'site_id'                   => $site_id,
            'site_name'                 => $site_name,
            'category1_total'           => $category1_total_amount,
            'category2_total'           => $category2_total_amount,
        ];
    }
}
