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

    public function get_sales_data($site_id, $month, $year, $treatment_ids)
    {
        if (empty($treatment_ids)) {
            return [];
        }

        $this->db->select('cs.advisor_name, cs.treatment_id, cs.amount, t.name AS treatment_name');
        $this->db->from('counter_sales cs');
        $this->db->join('treatments t', 'cs.treatment_id = t.sno', 'left');
        $this->db->where('cs.site_id', $site_id);
        $this->db->where('cs.sales_month', $month);
        $this->db->where('cs.sales_year', $year);
        $this->db->where_in('cs.treatment_id', $treatment_ids);
        $this->db->where('cs.status', 0);
        return $this->db->get()->result_array();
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
            $incentive_rates[$row['treatment_id']] = $row['incentive_rate'];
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

        $site_name = $this->get_site_info($site_id);

        $employees = $this->get_counter_employees($site_id);

        $valid_category1_treatment_ids = $this->get_treatment_ids_by_category(1);
        $valid_category2_treatment_ids = $this->get_treatment_ids_by_category(2);

        $category1_sales_data = $this->get_sales_data($site_id, $month, $year, $valid_category1_treatment_ids);
        $category2_sales_data = $this->get_sales_data($site_id, $month, $year, $valid_category2_treatment_ids);

        $all_treatment_ids = array_merge($valid_category1_treatment_ids, $valid_category2_treatment_ids);
        $incentive_rates = $this->get_incentive_mapping($site_id, $month, $year, $all_treatment_ids);

        $dept_rates_cat1 = $this->get_department_rates($site_id, $month, $year, 1);
        $dept_rates_cat2 = $this->get_department_rates($site_id, $month, $year, 2);

        $departments = $this->get_departments();

        $report_data = [];
        $treatment_breakdown_data = [];

        foreach ($employees as $employee) {
            $advisor_name = $employee['name'];

            $cat1_count = 0;
            $cat2_count = 0;
            $cat1_incentive = 0;
            $cat2_incentive = 0;

            $treatment_summary = [];

            foreach ($category1_sales_data as $sale) {
                if ($sale['advisor_name'] == $advisor_name) {
                    $treatment_id = $sale['treatment_id'];
                    $treatment_name = $sale['treatment_name'];
                    $incentive_rate = isset($incentive_rates[$treatment_id]) ? floatval($incentive_rates[$treatment_id]) : 0;

                    if (!isset($treatment_summary['cat1'][$treatment_id])) {
                        $treatment_summary['cat1'][$treatment_id] = [
                            'treatment_name' => $treatment_name,
                            'count' => 1,
                            'incentive' => $incentive_rate,
                            'category' => 1
                        ];
                    } else {
                        $treatment_summary['cat1'][$treatment_id]['count']++;
                        $treatment_summary['cat1'][$treatment_id]['incentive'] += $incentive_rate;
                    }

                    $cat1_count++;
                    $cat1_incentive += $incentive_rate;
                }
            }

            foreach ($category2_sales_data as $sale) {
                if ($sale['advisor_name'] == $advisor_name) {
                    $treatment_id = $sale['treatment_id'];
                    $treatment_name = $sale['treatment_name'];
                    $incentive_rate = isset($incentive_rates[$treatment_id]) ? floatval($incentive_rates[$treatment_id]) : 0;

                    if (!isset($treatment_summary['cat2'][$treatment_id])) {
                        $treatment_summary['cat2'][$treatment_id] = [
                            'treatment_name' => $treatment_name,
                            'count' => 1,
                            'incentive' => $incentive_rate,
                            'category' => 2
                        ];
                    } else {
                        $treatment_summary['cat2'][$treatment_id]['count']++;
                        $treatment_summary['cat2'][$treatment_id]['incentive'] += $incentive_rate;
                    }

                    $cat2_count++;
                    $cat2_incentive += $incentive_rate;
                }
            }

            $total_count = $cat1_count + $cat2_count;
            $total_incentive = $cat1_incentive + $cat2_incentive;

            if ($total_count > 0) {
                $report_data[] = [
                    'advisor_name' => $advisor_name,
                    'category1_count' => $cat1_count,
                    'category2_count' => $cat2_count,
                    'total_count' => $total_count,
                    'category1_incentive' => $cat1_incentive,
                    'category2_incentive' => $cat2_incentive,
                    'total_incentive' => $total_incentive,
                ];

                foreach ($treatment_summary as $cat => $treatments) {
                    foreach ($treatments as $summary) {
                        $treatment_breakdown_data[] = [
                            'advisor_name' => $advisor_name,
                            'treatment_name' => $summary['treatment_name'],
                            'count' => $summary['count'],
                            'incentive' => $summary['incentive'],
                            'category' => $summary['category']
                        ];
                    }
                }
            }
        }

        $category1_total_amount = 0;
        foreach ($category1_sales_data as $sale) {
            $category1_total_amount += floatval($sale['amount']);
        }

        $category2_total_amount = 0;
        foreach ($category2_sales_data as $sale) {
            $category2_total_amount += floatval($sale['amount']);
        }

        $department_wise_category1 = [];
        foreach ($departments as $dept) {
            if (in_array($dept['id'], [1, 6])) continue;

            $dept_id = $dept['id'];
            $dept_name = $dept['name'];
            $percentage = isset($dept_rates_cat1[$dept_id]) ? $dept_rates_cat1[$dept_id] : 0;
            $incentive_amount = ($percentage / 100) * $category1_total_amount;

            if ($percentage > 0 || $incentive_amount > 0) {
                $department_wise_category1[] = [
                    'department' => $dept_name,
                    'treatment_count' => count($category1_sales_data),
                    'total_amount' => $category1_total_amount,
                    'percentage' => $percentage,
                    'total_incentive' => $incentive_amount
                ];
            }
        }

        $department_wise_category2 = [];
        foreach ($departments as $dept) {
            if (in_array($dept['id'], [1, 6])) continue;

            $dept_id = $dept['id'];
            $dept_name = $dept['name'];
            $percentage = isset($dept_rates_cat2[$dept_id]) ? $dept_rates_cat2[$dept_id] : 0;
            $incentive_amount = ($percentage / 100) * $category2_total_amount;

            if ($percentage > 0 || $incentive_amount > 0) {
                $department_wise_category2[] = [
                    'department' => $dept_name,
                    'treatment_count' => count($category2_sales_data),
                    'total_amount' => $category2_total_amount,
                    'percentage' => $percentage,
                    'total_incentive' => $incentive_amount
                ];
            }
        }

        return [
            'report_data' => $report_data,
            'treatment_breakdown_data' => $treatment_breakdown_data,
            'department_wise_category1' => $department_wise_category1,
            'department_wise_category2' => $department_wise_category2,
            'month' => $month,
            'year' => $year,
            'site_id' => $site_id,
            'site_name' => $site_name,
            'category1_total' => $category1_total_amount,
            'category2_total' => $category2_total_amount,
        ];
    }
}
