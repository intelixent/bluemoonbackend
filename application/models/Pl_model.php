<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pl_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper('path');
    }

    public function get_total_counter_sales($month, $year, $site)
    {
        $this->db->select('SUM(t1.amount) as sales_amount');
        $this->db->from('counter_sales as t1');
        $this->db->where(array(
            "t1.sales_month" => trim($month),
            "t1.sales_year" => trim($year),
            "t1.site_id" => $site
        ));
        $counter_sales = $this->db->get()->row_array();
        return $counter_sales;
    }

    public function get_total_counter_tr($month, $year, $site)
    {
        $this->db->select('COUNT(t1.sno) as tr_count');
        $this->db->from('counter_sales as t1');
        $this->db->where(array(
            "t1.sales_month" => trim($month),
            "t1.sales_year" => trim($year),
            "t1.site_id" => $site
        ));
        $counter_tr = $this->db->get()->row_array();
        return $counter_tr;
    }

    public function get_total_treatment_counts($month, $year, $site)
    {
        $this->db->select('t1.treatment_id, COUNT(*) as treatment_count');
        $this->db->from('counter_sales as t1');
        $this->db->where(array(
            "t1.sales_month" => trim($month),
            "t1.sales_year" => trim($year),
            "t1.site_id" => $site
        ));
        $this->db->group_by('t1.treatment_id');
        $treatment_counts = $this->db->get()->result_array();
        return $treatment_counts;
    }

    public function calculate_o_amount($month, $year, $site_id)
    {
        $treatment_counts = $this->get_total_treatment_counts($month, $year, $site_id);
        $o_amount = 0;

        foreach ($treatment_counts as $treatment) {
            $mapping = $this->db->get_where('counter_invoice_mapping', [
                'site_id' => $site_id,
                'month' => $month,
                'year' => $year,
                'treatment_id' => $treatment['treatment_id']
            ])->row_array();

            if ($mapping) {
                $o_amount += $treatment['treatment_count'] * floatval($mapping['value']);
            }
        }

        return $o_amount;
    }

    public function get_vas_sales($month, $year, $site_id)
    {
        $vas_category_id = $this->db->get_where('treatments_category', ['name' => 'VAS'])->row()->sno;

        $this->db->select('SUM(cs.amount) as sales_amount');
        $this->db->from('counter_sales as cs');
        $this->db->join('treatments as t', 'cs.treatment_id = t.sno', 'inner');
        $this->db->where(array(
            'cs.sales_month' => trim($month),
            'cs.sales_year' => trim($year),
            'cs.site_id' => $site_id,
            't.category' => $vas_category_id
        ));
        $result = $this->db->get()->row_array();
        return $result['sales_amount'] ?? 0;
    }

    public function get_additives_sales($month, $year, $site_id)
    {
        $additives_category_id = $this->db->get_where('treatments_category', ['name' => 'Additives'])->row()->sno;

        $this->db->select('SUM(cs.amount) as sales_amount');
        $this->db->from('counter_sales as cs');
        $this->db->join('treatments as t', 'cs.treatment_id = t.sno', 'inner');
        $this->db->where(array(
            'cs.sales_month' => trim($month),
            'cs.sales_year' => trim($year),
            'cs.site_id' => $site_id,
            't.category' => $additives_category_id
        ));
        $result = $this->db->get()->row_array();
        return $result['sales_amount'] ?? 0;
    }

    public function calculate_department_amounts($month, $year, $site_id)
    {
        $vas_sales = $this->get_vas_sales($month, $year, $site_id);
        $add_sales = $this->get_additives_sales($month, $year, $site_id);

        $crm_amount = $this->calculate_single_department_amount($site_id, $month, $year, 3, $vas_sales, $add_sales);
        $sm_amount = $this->calculate_single_department_amount($site_id, $month, $year, 2, $vas_sales, $add_sales);
        $gm_amount = $this->calculate_single_department_amount($site_id, $month, $year, 4, $vas_sales, $add_sales);
        $acc_amount = $this->calculate_single_department_amount($site_id, $month, $year, 5, $vas_sales, $add_sales);

        return [
            'crm_amount' => $crm_amount,
            'sm_amount' => $sm_amount,
            'gm_amount' => $gm_amount,
            'acc_amount' => $acc_amount
        ];
    }

    private function compareByTimeStamp($time1, $time2)
    {
        if (strtotime($time1) > strtotime($time2))
            return 1;
        else if (strtotime($time1) < strtotime($time2))
            return -1;
        else
            return 0;
    }

    public function get_site_total_expenditure($month, $year, $site_id)
    {
        $regular_exp = ['g_exp' => 0, 'g_gross' => 0, 'g_salary' => 0, 'g_ctc' => 0, 'g_ot' => 0, 'g_advance' => 0, 'g_extra' => 0, 'g_orb' => 0, 'g_inc' => 0];
        $siteincharge_exp = ['g_exp' => 0, 'g_gross' => 0, 'g_salary' => 0, 'g_ctc' => 0, 'g_ot' => 0, 'g_advance' => 0, 'g_extra' => 0, 'g_orb' => 0, 'g_inc' => 0];

        $regular_employees = $this->get_emp_by_site_id(['site_id' => $site_id]);
        $siteincharge_employees = $this->list_site_in_charges(['site_id' => $site_id]);

        $query_date = $year . '-' . $month . '-01';

        $numberof_days = cal_days_in_month(CAL_GREGORIAN, $month, $year);

        $from_date = date('Y-m-01', strtotime($query_date));
        if ($month == date("m")) {
            $current_date = date("d");
            $to_date = date('Y-m-' . $current_date, strtotime($query_date));
        } else {
            $to_date = date('Y-m-t', strtotime($query_date));
        }

        $date_list = $this->Admin_modal->getDatesFromRange($from_date, $to_date);

        $office_leave_dates = array();
        $sundays = $this->Admin_modal->getSunday($from_date, $to_date, 0);
        $sat_days_list = $this->Admin_modal->getSunday($from_date, $to_date, 6);
        $mon_days_list = $this->Admin_modal->getSunday($from_date, $to_date, 1);
        foreach ($sundays as $sunday) {
            $office_leave_dates[] = $sunday;
        }

        $this->db->select('t1.date');
        $this->db->from('holiday_settings as t1');
        $this->db->where(array("MONTH(t1.date)" => $month, "YEAR(t1.date)" => $year));
        $holidays = $this->db->get()->result_array();

        $office_working_days = $numberof_days - count($sundays) - count($holidays);

        foreach ($holidays as $holiday) {
            $office_leave_dates[] = $holiday['date'];
        }

        $office_leave_dates = array_unique($office_leave_dates);

        usort($office_leave_dates, array($this, 'compareByTimeStamp'));

        foreach ($regular_employees  as $list_employee_1) {
            $gross = $list_employee_1['gross'];

            $per_day_gross = $list_employee_1['gross'] / $numberof_days;
            $sat_days = $this->Admin_modal->check_sat_mon_salary($sat_days_list, $list_employee_1['emp_id'], 'sat');
            $mon_days = $this->Admin_modal->check_sat_mon_salary($mon_days_list, $list_employee_1['emp_id'], 'mon');
            $f_array = array_merge($sat_days, $mon_days);
            $f_array_1 = array_unique($f_array);

            $advance_amount = $this->Admin_modal->cal_advance($list_employee_1['emp_id'], $month, $year);
            $orb_amount = $this->Admin_modal->cal_orb($list_employee_1['emp_id'], $month, $year);

            $this->db->select('COUNT(t1.sno) as total_days');
            $this->db->from('attendance as t1');
            $this->db->where_not_in("t1.date", $office_leave_dates);
            $this->db->where(array("t1.emp_id" => $list_employee_1['emp_id'], "MONTH(t1.date)" => $month, "YEAR(t1.date)" => $year));
            $act_working_days = $this->db->get()->row_array();

            if ($act_working_days['total_days'] > 0) {
                $ot_details = $this->Admin_modal->get_ot_details(array("month" => $month, "year" => $year, "emp_id" => $list_employee_1['emp_id']));

                $total_ot_hrs = $total_ot_hrs_amount = 0;
                if (isset($ot_details)) {
                    $per_hr_salary = $per_day_gross / 9;
                    $total_ot_hrs = $ot_details['total_ot_hrs'];
                    $total_ot_hrs_amount = round($ot_details['total_ot_hrs'] * $per_hr_salary, 1);
                }

                $actual_holidays = count($holidays);

                $sunday_working_array = array();
                foreach ($sundays as $index => $sunday) {
                    $this->db->select('t1.date ');
                    $this->db->from('attendance as t1');
                    $this->db->where(array("t1.emp_id" => $list_employee_1['emp_id'], "DATE(t1.date)" => $sunday));
                    $sunday_working = $this->db->get()->row_array();

                    if ($sunday_working != "") {
                        $sunday_working_array[] = $sunday;
                    }
                }

                $sunday_working_count = count($sunday_working_array);

                $hl_working_array = array();
                foreach ($holidays as $holidays_check) {
                    $this->db->select('t1.date ');
                    $this->db->from('attendance as t1');
                    $this->db->where(array("t1.emp_id" => $list_employee_1['emp_id'], "DATE(t1.date)" => $holidays_check['date']));
                    $holiday_working = $this->db->get()->row_array();

                    if ($holiday_working != "") {
                        $hl_working_array[] = $holidays_check;
                    }
                }

                $hl_working_count = count($hl_working_array);

                $actual_office_working_days = $act_working_days['total_days'];
                $lop = $office_working_days - ($act_working_days['total_days']);

                $lop = $lop + count($f_array_1);

                $extra_days = $sunday_working_count + $hl_working_count;

                $e_gross_amount = round($per_day_gross * ($numberof_days - $lop));

                $extra_working_amount = round($per_day_gross * $extra_days);

                if ($list_employee_1['pf_status'] == 1) {

                    $basic = $e_gross_amount / 2;

                    $this->db->select('t1.*');
                    $this->db->from('salary_slips as t1');
                    $this->db->where(array("t1.emp_id" => $list_employee_1['emp_id'], "t1.month" => $month, "t1.year" => $year));
                    $salary_check = $this->db->get()->row_array();

                    if ($salary_check == "") {
                        $employee_pf = (12 / 100) * $basic;
                        $employer_pf = (13 / 100) * $basic;
                        $employee_esi = (0.75 / 100) * $e_gross_amount;
                        $employer_esi = (3.25 / 100) * $e_gross_amount;
                    } else {
                        $employee_pf = $salary_check['emp_pf'];
                        $employer_pf = $salary_check['empy_pf'];
                        $employee_esi = $salary_check['emp_esi'];
                        $employer_esi = $salary_check['empy_esi'];
                    }

                    $total_pf = round($employee_pf + $employer_pf);
                    $total_esi = round($employee_esi + $employer_esi);

                    $take_home = round($e_gross_amount - ($employee_pf + $employee_esi), 1);

                    $pf_star = '<i class="fa fa-star text-primary"></i>';
                } else {
                    $take_home = round($e_gross_amount, 1);
                    $pf_star = "";
                }

                $total_ctc = $take_home + $extra_working_amount;

                $increment = $this->Admin_modal->calculate_inc($list_employee_1['emp_id'], $month, $year);

                if ($increment !== false) {
                    $per_day_inc = $increment['amount'] / $numberof_days;
                    $increment_amount = round($per_day_inc * ($numberof_days - $lop));
                } else {
                    $increment_amount = 0;
                }

                if ($list_employee_1['pf_status'] == 1) {
                    $expendi = round($e_gross_amount + $employer_esi + $employer_pf + $extra_working_amount + $total_ot_hrs_amount, 1);
                } else {
                    $expendi = round($e_gross_amount + $extra_working_amount + $total_ot_hrs_amount, 1);
                }

                $f_orb = ($orb_amount['orr'] == "" ? 0 : $orb_amount['orr']);

                $f_adv = ($advance_amount['adv_amount'] == "" ? 0 : $advance_amount['adv_amount']);

                $regular_exp['g_exp'] += $expendi;
                $regular_exp['g_gross'] += $e_gross_amount;
                $regular_exp['g_salary'] += ($total_ctc + $total_ot_hrs_amount + $f_orb) - $f_adv;
                $regular_exp['g_ctc'] += $total_ctc;
                $regular_exp['g_ot'] += $total_ot_hrs_amount;
                $regular_exp['g_advance'] += $f_adv;
                $regular_exp['g_extra'] += $extra_working_amount;
                $regular_exp['g_orb'] += $f_orb;
                $regular_exp['g_inc'] += $increment_amount;
            }
        }

        foreach ($siteincharge_employees  as $list_employee_1) {
            $gross = $list_employee_1['gross'];

            $per_day_gross = $list_employee_1['gross'] / $numberof_days;
            $sat_days = $this->Admin_modal->check_sat_mon_salary($sat_days_list, $list_employee_1['emp_id'], 'sat');
            $mon_days = $this->Admin_modal->check_sat_mon_salary($mon_days_list, $list_employee_1['emp_id'], 'mon');
            $f_array = array_merge($sat_days, $mon_days);
            $f_array_1 = array_unique($f_array);

            $advance_amount = $this->Admin_modal->cal_advance($list_employee_1['emp_id'], $month, $year);
            $orb_amount = $this->Admin_modal->cal_orb($list_employee_1['emp_id'], $month, $year);

            $this->db->select('COUNT(t1.sno) as total_days');
            $this->db->from('attendance as t1');
            $this->db->where_not_in("t1.date", $office_leave_dates);
            $this->db->where(array("t1.emp_id" => $list_employee_1['emp_id'], "MONTH(t1.date)" => $month, "YEAR(t1.date)" => $year));
            $act_working_days = $this->db->get()->row_array();

            if ($act_working_days['total_days'] > 0) {
                $ot_details = $this->Admin_modal->get_ot_details(array("month" => $month, "year" => $year, "emp_id" => $list_employee_1['emp_id']));

                $total_ot_hrs = $total_ot_hrs_amount = 0;
                if (isset($ot_details)) {
                    $per_hr_salary = $per_day_gross / 9;
                    $total_ot_hrs = $ot_details['total_ot_hrs'];
                    $total_ot_hrs_amount = round($ot_details['total_ot_hrs'] * $per_hr_salary, 1);
                }

                $actual_holidays = count($holidays);

                $sunday_working_array = array();
                foreach ($sundays as $index => $sunday) {
                    $this->db->select('t1.date ');
                    $this->db->from('attendance as t1');
                    $this->db->where(array("t1.emp_id" => $list_employee_1['emp_id'], "DATE(t1.date)" => $sunday));
                    $sunday_working = $this->db->get()->row_array();

                    if ($sunday_working != "") {
                        $sunday_working_array[] = $sunday;
                    }
                }

                $sunday_working_count = count($sunday_working_array);

                $hl_working_array = array();
                foreach ($holidays as $holidays_check) {
                    $this->db->select('t1.date ');
                    $this->db->from('attendance as t1');
                    $this->db->where(array("t1.emp_id" => $list_employee_1['emp_id'], "DATE(t1.date)" => $holidays_check['date']));
                    $holiday_working = $this->db->get()->row_array();

                    if ($holiday_working != "") {
                        $hl_working_array[] = $holidays_check;
                    }
                }

                $hl_working_count = count($hl_working_array);

                $actual_office_working_days = $act_working_days['total_days'];
                $lop = $office_working_days - ($act_working_days['total_days']);

                $lop = $lop + count($f_array_1);

                $extra_days = $sunday_working_count + $hl_working_count;

                $e_gross_amount = round($per_day_gross * ($numberof_days - $lop));

                $extra_working_amount = round($per_day_gross * $extra_days);

                if ($list_employee_1['pf_status'] == 1) {

                    $basic = $e_gross_amount / 2;

                    $this->db->select('t1.*');
                    $this->db->from('salary_slips as t1');
                    $this->db->where(array("t1.emp_id" => $list_employee_1['emp_id'], "t1.month" => $month, "t1.year" => $year));
                    $salary_check = $this->db->get()->row_array();

                    if ($salary_check == "") {
                        $employee_pf = (12 / 100) * $basic;
                        $employer_pf = (13 / 100) * $basic;
                        $employee_esi = (0.75 / 100) * $e_gross_amount;
                        $employer_esi = (3.25 / 100) * $e_gross_amount;
                    } else {
                        $employee_pf = $salary_check['emp_pf'];
                        $employer_pf = $salary_check['empy_pf'];
                        $employee_esi = $salary_check['emp_esi'];
                        $employer_esi = $salary_check['empy_esi'];
                    }

                    $total_pf = round($employee_pf + $employer_pf);
                    $total_esi = round($employee_esi + $employer_esi);

                    $take_home = round($e_gross_amount - ($employee_pf + $employee_esi), 1);

                    $pf_star = '<i class="fa fa-star text-primary"></i>';
                } else {
                    $take_home = round($e_gross_amount, 1);
                    $pf_star = "";
                }

                $total_ctc = $take_home + $extra_working_amount;

                $increment = $this->Admin_modal->calculate_inc($list_employee_1['emp_id'], $month, $year);

                if ($increment !== false) {
                    $per_day_inc = $increment['amount'] / $numberof_days;
                    $increment_amount = round($per_day_inc * ($numberof_days - $lop));
                } else {
                    $increment_amount = 0;
                }

                if ($list_employee_1['pf_status'] == 1) {
                    $expendi = round($e_gross_amount + $employer_esi + $employer_pf + $extra_working_amount + $total_ot_hrs_amount, 1);
                } else {
                    $expendi = round($e_gross_amount + $extra_working_amount + $total_ot_hrs_amount, 1);
                }

                $f_orb = ($orb_amount['orr'] == "" ? 0 : $orb_amount['orr']);

                $f_adv = ($advance_amount['adv_amount'] == "" ? 0 : $advance_amount['adv_amount']);

                $siteincharge_exp['g_exp'] += $expendi;
                $siteincharge_exp['g_gross'] += $e_gross_amount;
                $siteincharge_exp['g_salary'] += ($total_ctc + $total_ot_hrs_amount + $f_orb) - $f_adv;
                $siteincharge_exp['g_ctc'] += $total_ctc;
                $siteincharge_exp['g_ot'] += $total_ot_hrs_amount;
                $siteincharge_exp['g_advance'] += $f_adv;
                $siteincharge_exp['g_extra'] += $extra_working_amount;
                $siteincharge_exp['g_orb'] += $f_orb;
                $siteincharge_exp['g_inc'] += $increment_amount;
            }
        }

        return [
            'total_expenditure' => ($regular_exp['g_exp'] + $regular_exp['g_orb'] + $regular_exp['g_inc']),
            'siteincharge_expenditure' => ($siteincharge_exp['g_exp'] + $siteincharge_exp['g_orb'] + $siteincharge_exp['g_inc'])
        ];
    }

    private function get_emp_by_site_id($site_id)
    {
        $this->db->select('t1.*,t2.user_id,t2.role,t2.org_pwd,t2.user_name');
        $this->db->from('employee_master as t1');
        $this->db->join('login_master as t2', "t2.emp_id = t1.emp_id");
        $this->db->where(array("t1.site_id" => $site_id['site_id']));
        $this->db->where(array("t1.status" => 0, "t2.role!=" => "admin"));
        $this->db->order_by("t1.emp_code", "ASC");
        $list_emp = $this->db->get()->result_array();
        return $list_emp;
    }

    private function list_site_in_charges($site_id)
    {
        $this->db->select('t1.*,t2.user_id,t2.role,t2.org_pwd,t2.user_name');
        $this->db->from('employee_master as t1');
        $this->db->join('login_master as t2', "t2.emp_id = t1.emp_id");
        $this->db->where(array("t1.site_id" => $site_id['site_id']));
        $this->db->where(array("t1.status" => 0, "t2.role" => "siteincharge"));
        $this->db->order_by("t1.emp_code", "ASC");
        $list_emp = $this->db->get()->result_array();
        return $list_emp;
    }

    public function get_site_consumption_net_value($month, $year, $site_id)
    {
        $this->db->select('t1.consumption_list');
        $this->db->from('site_consumption as t1');
        $this->db->where(array(
            "t1.month" => $month,
            "t1.year" => $year,
            "t1.site_id" => $site_id,
            "t1.status" => "0"
        ));
        $consumption_lists = $this->db->get()->result_array();

        $total_net_value = 0;

        foreach ($consumption_lists as $consumption_list) {
            $ex_cons_pro = json_decode($consumption_list['consumption_list'], true);

            foreach ($ex_cons_pro['consumption_list'] as $consumption) {
                $this->db->select('price, tax');
                $this->db->from('product_master');
                $this->db->where('sno', $consumption['pro_id']);
                $product = $this->db->get()->row_array();

                $line_value = $consumption['quantity'] * $product['price'];
                $line_tax = $line_value * ($product['tax'] / 100);
                $total_net_value += $line_value + $line_tax;
            }
        }

        return round($total_net_value, 2);
    }

    public function get_site_expenses($month, $year, $site_id)
    {
        $start_date = date("Y-m-d", strtotime("$year-$month-01"));
        $end_date = date("Y-m-t", strtotime("$year-$month-01"));

        $this->db->select('emp_id, site_id');
        $this->db->from('employee_master');
        $this->db->where('status', 0);
        $employees = $this->db->get()->result_array();

        $relevant_emp_ids = [];
        foreach ($employees as $employee) {
            $site_ids = explode(',', $employee['site_id']);
            if (in_array($site_id, $site_ids)) {
                $relevant_emp_ids[] = $employee['emp_id'];
            }
        }

        if (empty($relevant_emp_ids)) {
            return 0;
        }

        $this->db->select('SUM(amount) as total_amount');
        $this->db->from('expense_master as t1');
        $this->db->where(array(
            'DATE(t1.date) >=' => $start_date,
            'DATE(t1.date) <=' => $end_date,
            't1.status' => 0,
            't1.paid_status' => 1
        ));
        $this->db->where_in('t1.emp_id', $relevant_emp_ids);

        $this->db->where('t1.site_id IS NOT NULL');
        $this->db->where('t1.site_id !=', 0);

        $this->db->group_start();
        $this->db->where('t1.site_id', $site_id);
        $this->db->or_where("FIND_IN_SET('$site_id', t1.site_id) >", 0);
        $this->db->group_end();

        $result = $this->db->get()->row_array();
        return round($result['total_amount'] ?? 0, 2);
    }

    private function calculate_single_department_amount($site_id, $month, $year, $department, $vas_sales, $add_sales)
    {
        $amount_1 = $amount_2 = 0;

        $mapping_1 = $this->db->get_where('counter_invoice_mapping', [
            'site_id' => $site_id,
            'month' => $month,
            'year' => $year,
            'department' => $department,
            'treatment_category_id' => 1
        ])->row_array();

        $mapping_2 = $this->db->get_where('counter_invoice_mapping', [
            'site_id' => $site_id,
            'month' => $month,
            'year' => $year,
            'department' => $department,
            'treatment_category_id' => 2
        ])->row_array();

        if ($mapping_1) {
            $amount_1 = $vas_sales * floatval($mapping_1['value']) / 100;
        }

        if ($mapping_2) {
            $amount_2 = $add_sales * floatval($mapping_2['value']) / 100;
        }

        return $amount_1 + $amount_2;
    }
}
