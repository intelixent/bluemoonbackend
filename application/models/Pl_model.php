<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pl_model extends CI_Model
{
    private $active_site_ids = null;
    private $monthly_expenditure_cache = [];
    private $employee_expenditure_cache = [];

    function __construct()
    {
        parent::__construct();
        $this->load->helper('path');
    }

    // ================================================================
    // UPDATED: now reads from counter_manual_sales instead of counter_sales
    // ================================================================

    /**
     * Total Sales (col C) = vas + additives + bodyshop + water_wash from counter_manual_sales
     */
    public function get_total_counter_sales($month, $year, $site)
    {
        $row = $this->db->get_where('counter_manual_sales', [
            'site_id' => $site,
            'month'   => $month,
            'year'    => $year,
        ])->row_array();

        if (empty($row)) {
            return ['sales_amount' => 0, 'vas' => 0, 'additives' => 0, 'bodyshop' => 0, 'water_wash' => 0];
        }

        $vas        = floatval($row['vas']);
        $additives  = floatval($row['additives']);
        $bodyshop   = floatval($row['bodyshop']);
        $water_wash = floatval(isset($row['water_wash']) ? $row['water_wash'] : 0);

        return [
            'sales_amount' => $vas + $additives + $bodyshop + $water_wash,
            'vas'          => $vas,
            'additives'    => $additives,
            'bodyshop'     => $bodyshop,
            'water_wash'   => $water_wash,
        ];
    }

    /**
     * No of Treatments (col D) = treatment_count from counter_manual_sales
     */
    public function get_total_counter_tr($month, $year, $site)
    {
        $row = $this->db->get_where('counter_manual_sales', [
            'site_id' => $site,
            'month'   => $month,
            'year'    => $year,
        ])->row_array();

        return ['tr_count' => isset($row['treatment_count']) ? (int)$row['treatment_count'] : 0];
    }

    /**
     * Royalty (col G) = royalty field from counter_manual_sales for this site/month/year.
     * Returns 0 if empty or not set.
     */
    public function get_site_royalty($month, $year, $site_id)
    {
        $row = $this->db->get_where('counter_manual_sales', [
            'site_id' => $site_id,
            'month'   => $month,
            'year'    => $year,
        ])->row_array();

        $royalty = isset($row['royalty']) ? floatval($row['royalty']) : 0;
        log_message('debug', "[ROYALTY] Site:{$site_id} Month:{$month} Year:{$year} = {$royalty}");
        return round($royalty, 2);
    }

    /**
     * INC. SA (col L)
     * = SUM(treatment_count × fixed_mapping_value) across all treatments for this site/month/year
     * Mirrors exactly what Counter Incentive report computes for INC. SA per advisor, summed up.
     */
    public function calculate_o_amount($month, $year, $site_id)
    {
        // Get all treatment rows for this site/month/year (status=0)
        $this->db->select('treatment_id, count');
        $this->db->from('counter_manual_sales_treatments');
        $this->db->where('site_id',  $site_id);
        $this->db->where('month',    $month);
        $this->db->where('year',     $year);
        $this->db->where('status',   0);
        $treatment_rows = $this->db->get()->result_array();

        log_message('debug', "[INC.SA] Site:{$site_id} Month:{$month} Year:{$year} — treatment rows: " . count($treatment_rows));

        $o_amount = 0;

        foreach ($treatment_rows as $tr) {
            // Look up the fixed incentive rate for this treatment
            $mapping = $this->db->get_where('counter_invoice_mapping', [
                'site_id'      => $site_id,
                'month'        => $month,
                'year'         => $year,
                'treatment_id' => $tr['treatment_id'],
                'type'         => 'fixed',
            ])->row_array();

            if ($mapping && floatval($mapping['value']) > 0) {
                $line = intval($tr['count']) * floatval($mapping['value']);
                log_message('debug', "[INC.SA]   treatment_id:{$tr['treatment_id']} count:{$tr['count']} x fixed:{$mapping['value']} = {$line}");
                $o_amount += $line;
            } else {
                log_message('debug', "[INC.SA]   treatment_id:{$tr['treatment_id']} — no fixed mapping, skipped");
            }
        }

        log_message('debug', "[INC.SA] Site:{$site_id} TOTAL = {$o_amount}");
        return round($o_amount, 2);
    }

    /**
     * INC. CRM/SM/GM/ACC (cols M–P)
     * = (VAS percentage × vas_sales) + (Additives percentage × additives_sales)
     * for each department — exactly matching Counter Incentive department table totals.
     *
     * Department IDs must match counter_invoice_mapping.department values:
     *   CRM = 3, SM = 2, GM = 4, ACC = 5
     * treatment_category_id: 1 = VAS, 2 = Additives
     */
    public function calculate_department_amounts($month, $year, $site_id)
    {
        $sales     = $this->get_total_counter_sales($month, $year, $site_id);
        $vas_sales = $sales['vas'];
        $add_sales = $sales['additives'];

        log_message('debug', "[INC.DEPT] Site:{$site_id} Month:{$month} Year:{$year} — VAS:{$vas_sales} | Additives:{$add_sales}");

        // department key => [department id in counter_invoice_mapping, log label]
        $dept_map = [
            'crm_amount' => [3, 'CRM'],
            'sm_amount'  => [2, 'SM'],
            'gm_amount'  => [4, 'GM'],
            'acc_amount' => [5, 'ACC'],
        ];

        $result = [];
        foreach ($dept_map as $key => [$dept_id, $label]) {
            $amount = $this->calculate_single_department_amount(
                $site_id,
                $month,
                $year,
                $dept_id,
                $vas_sales,
                $add_sales,
                $label
            );
            log_message('debug', "[INC.{$label}] Site:{$site_id} TOTAL = {$amount}");
            $result[$key] = $amount;
        }

        return $result;
    }

    // ================================================================
    // ALL METHODS BELOW ARE EXACTLY AS ORIGINAL — not changed
    // ================================================================

    private function compareByTimeStamp($time1, $time2)
    {
        if (strtotime($time1) > strtotime($time2))      return 1;
        else if (strtotime($time1) < strtotime($time2)) return -1;
        else                                            return 0;
    }

    public function get_site_total_expenditure($month, $year, $site_id)
    {
        $regular_employees      = $this->get_emp_by_site_id(['site_id' => $site_id]);
        $siteincharge_employees = $this->list_site_in_charges(['site_id' => $site_id]);

        $cache = $this->get_monthly_expenditure_cache($month, $year);

        $regular_exp      = $this->accumulate_site_expenditure($regular_employees, $month, $year, $cache);
        $siteincharge_exp = $this->accumulate_site_expenditure($siteincharge_employees, $month, $year, $cache);

        return [
            'total_expenditure'        => ($regular_exp['g_exp']      + $regular_exp['g_orb']      + $regular_exp['g_inc']),
            'siteincharge_expenditure' => ($siteincharge_exp['g_exp'] + $siteincharge_exp['g_orb'] + $siteincharge_exp['g_inc']),
        ];
    }

    /**
     * Preload and cache all monthly datasets needed for expenditure calculation
     * so repeated site/employee iterations avoid N+1 database queries.
     */
    private function get_monthly_expenditure_cache($month, $year)
    {
        $cache_key = $year . '-' . $month;
        if (isset($this->monthly_expenditure_cache[$cache_key])) {
            return $this->monthly_expenditure_cache[$cache_key];
        }

        $query_date     = $year . '-' . $month . '-01';
        $numberof_days  = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $from_date      = date('Y-m-01', strtotime($query_date));
        $month_end_date = date('Y-m-t', strtotime($query_date));
        if ($month == date("m")) {
            $current_date = date("d");
            $to_date      = date('Y-m-' . $current_date, strtotime($query_date));
        } else {
            $to_date = $month_end_date;
        }

        $sundays       = $this->Admin_modal->getSunday($from_date, $to_date, 0);
        $sat_days_list = $this->Admin_modal->getSunday($from_date, $to_date, 6);
        $mon_days_list = $this->Admin_modal->getSunday($from_date, $to_date, 1);

        $this->db->select('t1.date, DATE(t1.date) as h_date');
        $this->db->from('holiday_settings as t1');
        $this->db->where(["MONTH(t1.date)" => $month, "YEAR(t1.date)" => $year]);
        $holidays = $this->db->get()->result_array();

        $office_working_days = $numberof_days - count($sundays) - count($holidays);

        $office_leave_dates = $sundays;
        $holiday_dates_map  = [];
        foreach ($holidays as $holiday) {
            $office_leave_dates[]               = $holiday['date'];
            $holiday_dates_map[$holiday['h_date']] = true;
        }
        $office_leave_dates = array_unique($office_leave_dates);
        usort($office_leave_dates, [$this, 'compareByTimeStamp']);
        $office_leave_dates_map = array_flip($office_leave_dates);

        // Attendance range covers -1 day before from_date (Monday check) and +1 day after max(to_date, month_end_date) (Saturday check + OT)
        $min_att_date = date('Y-m-d', strtotime($from_date . ' -1 day'));
        $max_end_ref  = (strtotime($to_date) > strtotime($month_end_date)) ? $to_date : $month_end_date;
        $max_att_date = date('Y-m-d', strtotime($max_end_ref . ' +1 day'));

        $att_rows = $this->db->query(
            "SELECT emp_id, date as raw_date, DATE(date) as att_date, MONTH(date) as att_month, YEAR(date) as att_year, in_time, out_time, status
             FROM attendance
             WHERE DATE(date) >= ? AND DATE(date) <= ?",
            [$min_att_date, $max_att_date]
        )->result_array();

        $att_month_counts = [];
        $att_any_status   = [];
        $att_ot_first     = [];
        $target_month     = (int)$month;
        $target_year      = (int)$year;

        foreach ($att_rows as $row) {
            $emp_id   = $row['emp_id'];
            $att_date = $row['att_date'];
            $att_any_status[$emp_id][$att_date] = true;

            if ((int)$row['att_month'] === $target_month && (int)$row['att_year'] === $target_year) {
                if (!isset($att_month_counts[$emp_id][$row['raw_date']])) {
                    $att_month_counts[$emp_id][$row['raw_date']] = 0;
                }
                $att_month_counts[$emp_id][$row['raw_date']]++;
            }

            if ((int)$row['status'] === 0 && !isset($att_ot_first[$emp_id][$att_date])) {
                $att_ot_first[$emp_id][$att_date] = [
                    'in_time'  => $row['in_time'],
                    'out_time' => $row['out_time'],
                ];
            }
        }

        // Preload OT date strings for the full month
        $ot_dates = [];
        foreach ($this->Admin_modal->getDatesFromRange($from_date, $month_end_date) as $d) {
            $ot_dates[] = $this->Admin_modal->date_MMtomm($d);
        }

        // Preload advances
        $adv_rows = $this->db->select('emp_id, SUM(amount) as adv_amount')
            ->from('advance_master')
            ->where(['status' => 1, 'MONTH(adv_date)' => $month, 'YEAR(adv_date)' => $year])
            ->group_by('emp_id')
            ->get()
            ->result_array();
        $advances = [];
        foreach ($adv_rows as $r) {
            $advances[$r['emp_id']] = $r['adv_amount'];
        }

        // Preload ORBs
        $orb_rows = $this->db->select('emp_id, SUM(amount) as orr')
            ->from('orb_master')
            ->where(['status' => 0, 'MONTH(orb_date)' => $month, 'YEAR(orb_date)' => $year])
            ->group_by('emp_id')
            ->get()
            ->result_array();
        $orbs = [];
        foreach ($orb_rows as $r) {
            $orbs[$r['emp_id']] = $r['orr'];
        }

        // Preload salary slips
        $slip_rows = $this->db->select('emp_id, emp_pf, empy_pf, emp_esi, empy_esi')
            ->from('salary_slips')
            ->where(['month' => $month, 'year' => $year])
            ->get()
            ->result_array();
        $salary_slips = [];
        foreach ($slip_rows as $r) {
            if (!isset($salary_slips[$r['emp_id']])) {
                $salary_slips[$r['emp_id']] = $r;
            }
        }

        // Preload increments (matching calculate_inc: ORDER BY id DESC, first row per emp_id)
        $inc_rows = $this->db->query(
            "SELECT emp_id, amount
             FROM increment_master
             WHERE status = 0
               AND (CAST(? AS UNSIGNED) > CAST(start_year AS UNSIGNED)
                    OR (CAST(? AS UNSIGNED) = CAST(start_year AS UNSIGNED) AND CAST(? AS UNSIGNED) >= CAST(start_month AS UNSIGNED)))
               AND (CAST(? AS UNSIGNED) < CAST(end_year AS UNSIGNED)
                    OR (CAST(? AS UNSIGNED) = CAST(end_year AS UNSIGNED) AND CAST(? AS UNSIGNED) <= CAST(end_month AS UNSIGNED)))
             ORDER BY id DESC",
            [$year, $year, $month, $year, $year, $month]
        )->result_array();
        $increments = [];
        foreach ($inc_rows as $r) {
            if (!isset($increments[$r['emp_id']])) {
                $increments[$r['emp_id']] = $r['amount'];
            }
        }

        $this->monthly_expenditure_cache[$cache_key] = [
            'numberof_days'          => $numberof_days,
            'office_working_days'    => $office_working_days,
            'sundays'                => $sundays,
            'sat_days_list'          => $sat_days_list,
            'mon_days_list'          => $mon_days_list,
            'holidays'               => $holidays,
            'holiday_dates_map'      => $holiday_dates_map,
            'office_leave_dates_map' => $office_leave_dates_map,
            'att_month_counts'       => $att_month_counts,
            'att_any_status'         => $att_any_status,
            'att_ot_first'           => $att_ot_first,
            'ot_dates'               => $ot_dates,
            'advances'               => $advances,
            'orbs'                   => $orbs,
            'salary_slips'           => $salary_slips,
            'increments'             => $increments,
        ];

        return $this->monthly_expenditure_cache[$cache_key];
    }

    private function accumulate_site_expenditure($employees, $month, $year, $cache)
    {
        $totals = ['g_exp' => 0, 'g_gross' => 0, 'g_salary' => 0, 'g_ctc' => 0, 'g_ot' => 0, 'g_advance' => 0, 'g_extra' => 0, 'g_orb' => 0, 'g_inc' => 0];

        foreach ($employees as $employee) {
            $components = $this->calculate_employee_expenditure_components($employee, $month, $year, $cache);
            if ($components === null) {
                continue;
            }

            $site_count = $this->get_active_assigned_site_count($employee['site_id']);

            $totals['g_exp']     += $components['expendi'] / $site_count;
            $totals['g_gross']   += $components['e_gross_amount'] / $site_count;
            $totals['g_salary']  += $components['g_salary'] / $site_count;
            $totals['g_ctc']     += $components['total_ctc'] / $site_count;
            $totals['g_ot']      += $components['total_ot_hrs_amount'] / $site_count;
            $totals['g_advance'] += $components['f_adv'] / $site_count;
            $totals['g_extra']   += $components['extra_working_amount'] / $site_count;
            $totals['g_orb']     += $components['f_orb'] / $site_count;
            $totals['g_inc']     += $components['increment_amount'] / $site_count;
        }

        return $totals;
    }

    private function calculate_employee_expenditure_components($employee, $month, $year, $cache)
    {
        $emp_id    = $employee['emp_id'];
        $memo_key  = $year . '-' . $month . '-' . $emp_id;
        if (array_key_exists($memo_key, $this->employee_expenditure_cache)) {
            return $this->employee_expenditure_cache[$memo_key];
        }

        // Count working days in the month excluding office leave dates
        $act_working_days = 0;
        if (isset($cache['att_month_counts'][$emp_id])) {
            foreach ($cache['att_month_counts'][$emp_id] as $raw_date => $cnt) {
                if (!isset($cache['office_leave_dates_map'][$raw_date])) {
                    $act_working_days += $cnt;
                }
            }
        }

        if ($act_working_days <= 0) {
            $this->employee_expenditure_cache[$memo_key] = null;
            return null;
        }

        $numberof_days = $cache['numberof_days'];
        $per_day_gross = $employee['gross'] / $numberof_days;

        // Saturday/Monday consecutive absence salary cut check
        $sat_days  = $this->check_sat_mon_salary_cached($cache['sat_days_list'], $emp_id, 'sat', $cache);
        $mon_days  = $this->check_sat_mon_salary_cached($cache['mon_days_list'], $emp_id, 'mon', $cache);
        $f_array_1 = array_unique(array_merge($sat_days, $mon_days));

        // OT calculation
        $total_ot_hrs = 0;
        if (isset($cache['att_ot_first'][$emp_id])) {
            foreach ($cache['ot_dates'] as $f_date) {
                if (isset($cache['att_ot_first'][$emp_id][$f_date])) {
                    $emp_att = $cache['att_ot_first'][$emp_id][$f_date];
                    if ($emp_att['in_time'] != "" && $emp_att['out_time'] != "") {
                        $diff        = strtotime($emp_att['out_time']) - strtotime($emp_att['in_time']);
                        $total_hours = floor($diff / (60 * 60));
                        if ($total_hours > 9) {
                            $total_ot_hrs += ($total_hours - 9);
                        }
                    }
                }
            }
        }
        $per_hr_salary       = $per_day_gross / 9;
        $total_ot_hrs_amount = round($total_ot_hrs * $per_hr_salary, 1);

        // Sunday & holiday working counts
        $sunday_working_count = 0;
        foreach ($cache['sundays'] as $sunday) {
            if (isset($cache['att_any_status'][$emp_id][$sunday])) {
                $sunday_working_count++;
            }
        }

        $hl_working_count = 0;
        foreach ($cache['holidays'] as $holiday) {
            if (isset($cache['att_any_status'][$emp_id][$holiday['date']])) {
                $hl_working_count++;
            }
        }

        $lop                  = $cache['office_working_days'] - $act_working_days + count($f_array_1);
        $extra_days           = $sunday_working_count + $hl_working_count;
        $e_gross_amount       = round($per_day_gross * ($numberof_days - $lop));
        $extra_working_amount = round($per_day_gross * $extra_days);

        if ($employee['pf_status'] == 1) {
            $pf_esi_gross = isset($employee['gross_pf_esi']) ? $employee['gross_pf_esi'] : 0;
            $pf_esi_calc  = $this->Common_modal->calculate_pf_esi(null, $pf_esi_gross);
            $basic        = $pf_esi_calc['basic'];
            if (!isset($cache['salary_slips'][$emp_id])) {
                $employee_pf  = $pf_esi_calc['employee_pf'];
                $employer_pf  = $pf_esi_calc['employer_pf'];
                $employee_esi = $pf_esi_calc['employee_esi'];
                $employer_esi = $pf_esi_calc['employer_esi'];
            } else {
                $slip         = $cache['salary_slips'][$emp_id];
                $employee_pf  = $slip['emp_pf'];
                $employer_pf  = $slip['empy_pf'];
                $employee_esi = $slip['emp_esi'];
                $employer_esi = $slip['empy_esi'];
            }
            $take_home = round($e_gross_amount - ($employee_pf + $employee_esi), 1);
        } else {
            $take_home    = round($e_gross_amount, 1);
            $employer_pf  = 0;
            $employer_esi = 0;
        }

        $total_ctc        = $take_home + $extra_working_amount;
        $increment_amount = isset($cache['increments'][$emp_id])
            ? round(($cache['increments'][$emp_id] / $numberof_days) * ($numberof_days - $lop))
            : 0;

        if ($employee['pf_status'] == 1) {
            $expendi = round($e_gross_amount + $employer_esi + $employer_pf + $extra_working_amount + $total_ot_hrs_amount, 1);
        } else {
            $expendi = round($e_gross_amount + $extra_working_amount + $total_ot_hrs_amount, 1);
        }

        $f_orb = isset($cache['orbs'][$emp_id]) && $cache['orbs'][$emp_id] !== "" ? $cache['orbs'][$emp_id] : 0;
        $f_adv = isset($cache['advances'][$emp_id]) && $cache['advances'][$emp_id] !== "" ? $cache['advances'][$emp_id] : 0;

        $result = [
            'expendi'              => $expendi,
            'e_gross_amount'       => $e_gross_amount,
            'g_salary'             => ($total_ctc + $total_ot_hrs_amount + $f_orb) - $f_adv,
            'total_ctc'            => $total_ctc,
            'total_ot_hrs_amount'  => $total_ot_hrs_amount,
            'f_adv'                => $f_adv,
            'extra_working_amount' => $extra_working_amount,
            'f_orb'                => $f_orb,
            'increment_amount'     => $increment_amount,
        ];

        $this->employee_expenditure_cache[$memo_key] = $result;
        return $result;
    }

    private function check_sat_mon_salary_cached($days, $emp_id, $type, $cache)
    {
        $salary_cut_days = [];
        foreach ($days as $day) {
            if (!isset($cache['holiday_dates_map'][$day])) {
                if (!isset($cache['att_any_status'][$emp_id][$day])) {
                    $next_day = ($type === 'sat')
                        ? date('Y-m-d', strtotime('+1 day', strtotime($day)))
                        : date('Y-m-d', strtotime('-1 day', strtotime($day)));

                    if (!isset($cache['att_any_status'][$emp_id][$next_day])) {
                        $salary_cut_days[] = $next_day;
                    }
                }
            }
        }
        return $salary_cut_days;
    }

    /**
     * Count how many of an employee's comma-separated assigned sites are active (status = 0 in site_master).
     * Returns at least 1 to avoid division by zero.
     */
    private function get_active_assigned_site_count($site_id_csv)
    {
        if (empty($site_id_csv)) {
            return 1;
        }

        if ($this->active_site_ids === null) {
            $rows = $this->db->select('site_id')
                ->from('site_master')
                ->where('status', 0)
                ->get()
                ->result_array();
            $this->active_site_ids = [];
            foreach ($rows as $row) {
                $this->active_site_ids[(string)$row['site_id']] = true;
            }
        }

        $site_ids = array_unique(array_filter(array_map('trim', explode(',', (string)$site_id_csv)), function ($val) {
            return $val !== '';
        }));

        $active_count = 0;
        foreach ($site_ids as $sid) {
            if (isset($this->active_site_ids[(string)$sid])) {
                $active_count++;
            }
        }

        return max(1, $active_count);
    }

    private function get_emp_by_site_id($site_id)
    {
        $escaped_site_id = $this->db->escape((string)$site_id['site_id']);

        $this->db->select('t1.*,t2.user_id,t2.role,t2.org_pwd,t2.user_name');
        $this->db->from('employee_master as t1');
        $this->db->join('login_master as t2', "t2.emp_id = t1.emp_id");
        $this->db->where("FIND_IN_SET({$escaped_site_id}, REPLACE(t1.site_id, ' ', '')) > 0", null, false);
        $this->db->where("t1.status !=", 2);
        $this->db->order_by("t1.emp_code", "ASC");
        return $this->db->get()->result_array();
    }

    private function list_site_in_charges($site_id)
    {
        $escaped_site_id = $this->db->escape((string)$site_id['site_id']);

        $this->db->select('t1.*,t2.user_id,t2.role,t2.org_pwd,t2.user_name');
        $this->db->from('employee_master as t1');
        $this->db->join('login_master as t2', "t2.emp_id = t1.emp_id");
        $this->db->where("FIND_IN_SET({$escaped_site_id}, REPLACE(t1.site_id, ' ', '')) > 0", null, false);
        $this->db->where(["t1.status !=" => 2, "t2.role" => "siteincharge"]);
        $this->db->order_by("t1.emp_code", "ASC");
        return $this->db->get()->result_array();
    }

    public function get_site_consumption_net_value($month, $year, $site_id)
    {
        return $this->calculate_site_consumption_value($month, $year, $site_id, true);
    }

    /**
     * Gross consumption value (without tax) for a site/month/year.
     */
    public function get_site_consumption_gross_value($month, $year, $site_id)
    {
        return $this->calculate_site_consumption_value($month, $year, $site_id, false);
    }

    private function calculate_site_consumption_value($month, $year, $site_id, $include_tax = true)
    {
        $this->db->select('t1.consumption_list');
        $this->db->from('site_consumption as t1');
        $this->db->where(["t1.month" => $month, "t1.year" => $year, "t1.site_id" => $site_id, "t1.status" => "0"]);
        $consumption_lists = $this->db->get()->result_array();

        $total_value = 0;
        foreach ($consumption_lists as $consumption_list) {
            $ex_cons_pro = json_decode($consumption_list['consumption_list'], true);
            if (isset($ex_cons_pro['consumption_list'])) {
                foreach ($ex_cons_pro['consumption_list'] as $consumption) {
                    $price    = $consumption['price'] ?? 0;
                    $tax      = $consumption['tax']   ?? 0;
                    $quantity = $consumption['quantity'];
                    if ($price == 0 || ($include_tax && $tax == 0)) {
                        $this->db->select('old_price, tax');
                        $this->db->from('product_master');
                        $this->db->where('sno', $consumption['pro_id']);
                        $pro = $this->db->get()->row_array();
                        if ($price == 0) $price = $pro['old_price'] ?? 0;
                        if ($tax == 0)   $tax   = $pro['tax']   ?? 0;
                    }
                    $line_value   = $quantity * $price;
                    $line_tax     = $include_tax ? ($line_value * ($tax / 100)) : 0;
                    $total_value += $line_value + $line_tax;
                }
            }
        }
        return round($total_value, 2);
    }

    public function get_site_expenses($month, $year, $site_id)
    {
        $start_date = date("Y-m-d", strtotime("$year-$month-01"));
        $end_date   = date("Y-m-t", strtotime("$year-$month-01"));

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

        if (empty($relevant_emp_ids)) return 0;

        $this->db->select('SUM(amount) as total_amount');
        $this->db->from('expense_master as t1');
        $this->db->where(['DATE(t1.date) >=' => $start_date, 'DATE(t1.date) <=' => $end_date, 't1.status' => 0, 't1.paid_status' => 1]);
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

    /**
     * Helper: calculates one department's incentive amount.
     * Looks up two rows in counter_invoice_mapping:
     *   - treatment_category_id=1 (VAS)      → pct × vas_sales
     *   - treatment_category_id=2 (Additives)→ pct × add_sales
     * Sums both. This is identical to how Counter Incentive builds department_wise_category1/2.
     */
    private function calculate_single_department_amount($site_id, $month, $year, $department, $vas_sales, $add_sales, $label = '')
    {
        $amount_1 = $amount_2 = 0;

        // VAS percentage mapping for this department
        $mapping_vas = $this->db->get_where('counter_invoice_mapping', [
            'site_id'               => $site_id,
            'month'                 => $month,
            'year'                  => $year,
            'department'            => $department,
            'treatment_category_id' => 1,
            'type'                  => 'percentage',
        ])->row_array();

        // Additives percentage mapping for this department
        $mapping_add = $this->db->get_where('counter_invoice_mapping', [
            'site_id'               => $site_id,
            'month'                 => $month,
            'year'                  => $year,
            'department'            => $department,
            'treatment_category_id' => 2,
            'type'                  => 'percentage',
        ])->row_array();

        if ($mapping_vas) {
            $pct      = floatval($mapping_vas['value']);
            $amount_1 = $vas_sales * $pct / 100;
            log_message('debug', "[INC.{$label}]   VAS: {$vas_sales} × {$pct}% = {$amount_1}");
        } else {
            log_message('debug', "[INC.{$label}]   VAS: no percentage mapping for dept:{$department}");
        }

        if ($mapping_add) {
            $pct      = floatval($mapping_add['value']);
            $amount_2 = $add_sales * $pct / 100;
            log_message('debug', "[INC.{$label}]   Additives: {$add_sales} × {$pct}% = {$amount_2}");
        } else {
            log_message('debug', "[INC.{$label}]   Additives: no percentage mapping for dept:{$department}");
        }

        return round($amount_1 + $amount_2, 2);
    }

    public function get_total_office_expenses($month, $year)
    {
        $start_date = date("Y-m-01", strtotime("$year-$month-01"));
        $end_date   = date("Y-m-t",  strtotime("$year-$month-01"));

        $this->db->select('SUM(CAST(t1.expense_amount AS DECIMAL(15,2))) as total_amount');
        $this->db->from('office_expense as t1');
        $this->db->where(['t1.status' => 0, 'DATE(t1.date) >=' => $start_date, 'DATE(t1.date) <=' => $end_date]);
        $result = $this->db->get()->row_array();
        return round($result['total_amount'] ?? 0, 2);
    }

    /**
     * Get count of active sites for the month/year
     * Active = sites that have treatment_count > 0 in counter_manual_sales
     */
    public function get_active_sites_count($month, $year)
    {
        $this->db->select('COUNT(*) as active_count');
        $this->db->from('counter_manual_sales');
        $this->db->where('month', $month);
        $this->db->where('year',  $year);
        $this->db->where('treatment_count >', 0);
        $result = $this->db->get()->row_array();

        $count = (int)($result['active_count'] ?? 0);
        log_message('debug', "[OFFICE_EXP] Active sites with treatment_count > 0: {$count}");
        return $count;
    }

    /**
     * Office expense equally divided among active sites
     */
    public function get_divided_office_expense($month, $year, $site_id)
    {
        // Check if this site is active (treatment_count > 0)
        $row = $this->db->get_where('counter_manual_sales', [
            'site_id' => $site_id,
            'month'   => $month,
            'year'    => $year,
        ])->row_array();

        $treatment_count = isset($row['treatment_count']) ? (int)$row['treatment_count'] : 0;

        if ($treatment_count == 0) {
            log_message('debug', "[OFFICE_EXP] Site:{$site_id} treatment_count=0, skipped — office expense share = 0");
            return 0;
        }

        $total_office_exp  = $this->get_total_office_expenses($month, $year);
        $active_site_count = $this->get_active_sites_count($month, $year);

        if ($active_site_count == 0) {
            log_message('debug', "[OFFICE_EXP] No active sites found, returning 0");
            return 0;
        }

        $share = round($total_office_exp / $active_site_count, 2);
        log_message('debug', "[OFFICE_EXP] Site:{$site_id} treatment_count:{$treatment_count} | Total Office Exp:{$total_office_exp} / Active Sites:{$active_site_count} = Share:{$share}");

        return $share;
    }
}
