<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cron extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Admin_modal');
        $this->load->model('Pl_model');
        $this->load->model('Report_model');
        $this->load->model('Common_modal');
        $this->load->library('excel');
    }

    public function test()
    {
        log_message('debug', 'Cron test method called');
        echo "Cron test successful at " . date('Y-m-d H:i:s');
    }

    public function generate_pl_report($report_id)
    {
        try {
            log_message('debug', 'Starting P&L report generation for report_id: ' . $report_id);

            $report = $this->Report_model->get_report($report_id);

            if (!$report) {
                throw new Exception('Report not found');
            }

            $month = $report->month;
            $year = $report->year;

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

            $month_name = isset($months[$month]) ? $months[$month] : 'Unknown Month';

            $list_active_sites = $this->Common_modal->site_master();

            log_message('debug', 'Number of active sites: ' . count($list_active_sites));

            $objPHPExcel = new PHPExcel();
            $objPHPExcel->getProperties()->setCreator("Vignesh");
            $objPHPExcel->getProperties()->setLastModifiedBy("Intellixent");
            $objPHPExcel->getProperties()->setTitle("Office 2007 XLSX Test Document");
            $objPHPExcel->getProperties()->setSubject("Office 2007 XLSX Test Document");
            $objPHPExcel->setActiveSheetIndex(0);

            $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'HHH VAS SALES PROFIT & LOSS REPORT - ' . $month_name . ' - ' . $year);

            $objPHPExcel->getActiveSheet()->SetCellValue('A2', 'Location');
            $objPHPExcel->getActiveSheet()->SetCellValue('B2', 'Counter Name');
            $objPHPExcel->getActiveSheet()->SetCellValue('C2', 'Total Sales');
            $objPHPExcel->getActiveSheet()->SetCellValue('D2', 'No of Tm');
            $objPHPExcel->getActiveSheet()->SetCellValue('E2', 'Inn Orc');
            $objPHPExcel->getActiveSheet()->SetCellValue('F2', 'R.T');
            $objPHPExcel->getActiveSheet()->SetCellValue('G2', 'Royalty');
            $objPHPExcel->getActiveSheet()->SetCellValue('H2', 'HHH Amount');
            $objPHPExcel->getActiveSheet()->SetCellValue('I2', 'Material');
            $objPHPExcel->getActiveSheet()->SetCellValue('J2', 'OEM');
            $objPHPExcel->getActiveSheet()->SetCellValue('K2', 'App. Salary');
            $objPHPExcel->getActiveSheet()->SetCellValue('L2', 'INC. SA');
            $objPHPExcel->getActiveSheet()->SetCellValue('M2', 'INC. CRM');
            $objPHPExcel->getActiveSheet()->SetCellValue('N2', 'INC. SM');
            $objPHPExcel->getActiveSheet()->SetCellValue('O2', 'INC. GM');
            $objPHPExcel->getActiveSheet()->SetCellValue('P2', 'INC. ACC');
            $objPHPExcel->getActiveSheet()->SetCellValue('Q2', 'Counters Exp');
            $objPHPExcel->getActiveSheet()->SetCellValue('R2', 'Expenses');
            $objPHPExcel->getActiveSheet()->SetCellValue('S2', 'Bonus');
            $objPHPExcel->getActiveSheet()->SetCellValue('T2', 'Sweet');
            $objPHPExcel->getActiveSheet()->SetCellValue('U2', 'Balance');

            $objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:U1');
            $objPHPExcel->getActiveSheet()->getStyle('A1:U1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $objPHPExcel->getActiveSheet()->getStyle('A1:U1')->getFont()->setBold(true);

            $i = 3;
            $j = 1;
            $total_sales = 0;
            $total_tr_count = 0;
            $total_o_amount = 0;
            $total_crm_amount = 0;
            $total_sm_amount = 0;
            $total_gm_amount = 0;
            $total_acc_amount = 0;
            $total_siteincharge_expenditure = 0;
            $total_expenditure = 0;
            $total_material_value = 0;
            $total_site_expenses = 0;

            foreach ($list_active_sites as $list_active_site) {
                log_message('debug', '--- Processing Site: ' . $list_active_site['site_id'] . ' ---');

                $counter_sales = $this->Pl_model->get_total_counter_sales($month, $year, $list_active_site['site_id']);
                log_message('debug', 'Counter sales amount: ' . json_encode($counter_sales));

                $counter_tr = $this->Pl_model->get_total_counter_tr($month, $year, $list_active_site['site_id']);
                log_message('debug', 'Transaction count: ' . json_encode($counter_tr));

                $o_amount = $this->Pl_model->calculate_o_amount($month, $year, $list_active_site['site_id']);
                log_message('debug', 'O Amount: ' . $o_amount);

                $department_amounts = $this->Pl_model->calculate_department_amounts($month, $year, $list_active_site['site_id']);
                log_message('debug', 'Department amounts: ' . json_encode($department_amounts));

                $expenditures = $this->Pl_model->get_site_total_expenditure($month, $year, $list_active_site['site_id']);
                log_message('debug', 'Expenditures: ' . json_encode($expenditures));

                $site_material_value = $this->Pl_model->get_site_consumption_net_value($month, $year, $list_active_site['site_id']);
                log_message('debug', 'Site material amounts: ' . json_encode($site_material_value));

                $site_expenses = $this->Pl_model->get_site_expenses($month, $year, $list_active_site['site_id']);
                log_message('debug', 'Site Expense amounts: ' . json_encode($site_expenses));

                $total_sales += floatval($counter_sales['sales_amount']);
                $total_tr_count += $counter_tr['tr_count'];
                $total_o_amount += $o_amount;
                $total_crm_amount += $department_amounts['crm_amount'];
                $total_sm_amount += $department_amounts['sm_amount'];
                $total_gm_amount += $department_amounts['gm_amount'];
                $total_acc_amount += $department_amounts['acc_amount'];
                $total_expenditure += $expenditures['total_expenditure'];
                $total_siteincharge_expenditure += $expenditures['siteincharge_expenditure'];
                $total_material_value += $site_material_value;
                $total_site_expenses += $site_expenses;

                $hhh_amount = floatval($counter_sales['sales_amount']);

                $total_expenses = $site_material_value + $expenditures['total_expenditure'] +
                    $department_amounts['crm_amount'] + $o_amount + $department_amounts['sm_amount'] +
                    $department_amounts['gm_amount'] + $department_amounts['acc_amount'] +
                    $site_expenses + 0 + 0 + 0;

                $balance = $hhh_amount - $total_expenses;

                $objPHPExcel->getActiveSheet()->SetCellValue('A' . $i, $list_active_site['site_location']);
                $objPHPExcel->getActiveSheet()->SetCellValue('B' . $i, $list_active_site['site_name']);
                $objPHPExcel->getActiveSheet()->SetCellValue('C' . $i, $counter_sales['sales_amount']);
                $objPHPExcel->getActiveSheet()->SetCellValue('D' . $i, $counter_tr['tr_count']);
                $objPHPExcel->getActiveSheet()->SetCellValue('E' . $i, 0);
                $objPHPExcel->getActiveSheet()->SetCellValue('F' . $i, 0);
                $objPHPExcel->getActiveSheet()->SetCellValue('G' . $i, 0);
                $objPHPExcel->getActiveSheet()->SetCellValue('H' . $i, $hhh_amount);
                $objPHPExcel->getActiveSheet()->SetCellValue('I' . $i, $site_material_value);
                $objPHPExcel->getActiveSheet()->SetCellValue('J' . $i, 0);
                $objPHPExcel->getActiveSheet()->SetCellValue('K' . $i, $expenditures['total_expenditure']);
                $objPHPExcel->getActiveSheet()->SetCellValue('L' . $i, $o_amount);
                $objPHPExcel->getActiveSheet()->SetCellValue('M' . $i, $department_amounts['crm_amount']);
                $objPHPExcel->getActiveSheet()->SetCellValue('N' . $i, $department_amounts['sm_amount']);
                $objPHPExcel->getActiveSheet()->SetCellValue('O' . $i, $department_amounts['gm_amount']);
                $objPHPExcel->getActiveSheet()->SetCellValue('P' . $i, $department_amounts['acc_amount']);
                $objPHPExcel->getActiveSheet()->SetCellValue('Q' . $i, $site_expenses);
                $objPHPExcel->getActiveSheet()->SetCellValue('R' . $i, 0);
                $objPHPExcel->getActiveSheet()->SetCellValue('S' . $i, 0);
                $objPHPExcel->getActiveSheet()->SetCellValue('T' . $i, 0);
                $objPHPExcel->getActiveSheet()->SetCellValue('U' . $i, $balance);

                $j++;
                $i++;
            }

            $last_row = $i;

            $total_expenses = $total_material_value + $total_expenditure + $total_crm_amount +
                $total_o_amount + $total_sm_amount + $total_gm_amount + $total_acc_amount +
                $total_site_expenses + 0 + 0 + 0;

            $total_balance = $total_sales - $total_expenses;

            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $last_row, "Total");
            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $last_row, "");
            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $last_row, $total_sales);
            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $last_row, $total_tr_count);
            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $last_row, 0);
            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $last_row, 0);
            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $last_row, 0);
            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $last_row, $total_sales);
            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $last_row, $total_material_value);
            $objPHPExcel->getActiveSheet()->SetCellValue('J' . $last_row, 0);
            $objPHPExcel->getActiveSheet()->SetCellValue('K' . $last_row, $total_expenditure);
            $objPHPExcel->getActiveSheet()->SetCellValue('L' . $last_row, $total_o_amount);
            $objPHPExcel->getActiveSheet()->SetCellValue('M' . $last_row, $total_crm_amount);
            $objPHPExcel->getActiveSheet()->SetCellValue('N' . $last_row, $total_sm_amount);
            $objPHPExcel->getActiveSheet()->SetCellValue('O' . $last_row, $total_gm_amount);
            $objPHPExcel->getActiveSheet()->SetCellValue('P' . $last_row, $total_acc_amount);
            $objPHPExcel->getActiveSheet()->SetCellValue('Q' . $last_row, $total_site_expenses);
            $objPHPExcel->getActiveSheet()->SetCellValue('R' . $last_row, 0);
            $objPHPExcel->getActiveSheet()->SetCellValue('S' . $last_row, 0);
            $objPHPExcel->getActiveSheet()->SetCellValue('T' . $last_row, 0);
            $objPHPExcel->getActiveSheet()->SetCellValue('U' . $last_row, $total_balance);

            log_message('debug', '=== Final Totals ===');
            log_message('debug', 'Total Sales: ' . $total_sales);
            log_message('debug', 'Total Transactions: ' . $total_tr_count);
            log_message('debug', 'Total O Amount: ' . $total_o_amount);
            log_message('debug', 'Total Expenditure: ' . $total_expenditure);
            log_message('debug', 'Total Balance: ' . $total_balance);

            log_message('debug', 'Report generation completed successfully');

            $filename = 'PLReport' . '-' . $month . '-' . $year . '_' . $report_id . '.xlsx';
            $filepath = 'assets/reports/' . $filename;

            $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
            $objWriter->save(FCPATH . $filepath);

            log_message('debug', 'Report generation completed successfully for report_id: ' . $report_id);
        } catch (Exception $e) {
            log_message('error', 'P&L Report Generation Error: ' . $e->getMessage());
        }
    }
}
