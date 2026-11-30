<?php
defined('BASEPATH') or exit('No direct script access allowed');

class PL_controller extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Admin_modal');
        $this->load->model('Pl_model');
        $this->load->model('Report_model');
        $this->load->library('Crud_operations');
        $this->load->model('pagination_model');
        $this->load->library('excel');

        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
    }

    public function check_existing_report()
    {
        $month = $this->input->post('month');
        $year = $this->input->post('year');

        $existing_report = $this->Report_model->get_existing_report($month, $year);

        if ($existing_report) {
            echo json_encode([
                "status" => "exists",
                "message" => "A report for this month and year already exists. Do you want to regenerate it?",
                "report_id" => $existing_report['id']
            ]);
        } else {
            echo json_encode(["status" => "not_exists"]);
        }
    }
    
    public function create_report()
    {
        $data = [
            'month' => $this->input->post('month'),
            'year' => $this->input->post('year'),
            'created_by' => $this->session->userdata('emp_id'),
            'status' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $report_id = $this->Report_model->create_report($data);
        //$report_id = 1;

        if ($report_id) {
            $month = $this->input->post('month');
            $year = $this->input->post('year');
            $filename = 'PLReport-' . $month . '-' . $year . '_' . $report_id . '.xlsx';
            $filepath = 'assets/reports/' . $filename;
        
            $update_data = [
                'file_path' => $filepath,
                'updated_at' => date('Y-m-d H:i:s'),
            ];
        
            $this->Report_model->update_report_status($report_id, $update_data);
        }

        if ($report_id) {
            log_message('error', 'Opennnnnnnnnnnnnn ' . $report_id );
            try {
                log_message('error', 'Enterrrrrrrrrrr ' . $report_id );
                $isWindows = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';

                if ($isWindows) {
                    $phpPath = "C:\\xampp74\\php\\php.exe";
                    $scriptPath = FCPATH . "index.php";
                    $command = "START /B \"\" \"$phpPath\" \"$scriptPath\" cron generate_pl_report $report_id";

                    $handle = pclose(popen($command, "r"));
                } else {
                    $phpPath = "/usr/bin/php";
                    $scriptPath = FCPATH . "index.php";
                    $outputFile = "/dev/null";

                    $command = "nohup $phpPath $scriptPath cron generate_pl_report $report_id > $outputFile 2>&1 & echo $!";

                    exec($command, $output, $returnCode);
                    $handle = ($returnCode === 0);
                }

                if ($handle !== false) {
                    while (ob_get_level() > 0) {
                        ob_end_clean();
                    }
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode(["status" => true, "report_id" => $report_id]);
                    return;
                } else {
                    throw new Exception("Failed to create process");
                }


                $phpPath = "/usr/local/bin/php"; // Path to PHP executable on Linux (adjust if needed)
                $scriptPath = FCPATH . "index.php"; // Path to the entry script
                $controller = "Cron";
                $method = "generate_pl_report";
                $parameter = $report_id;
    
                // Construct the command
                $command = "$phpPath $scriptPath $controller $method $parameter > /dev/null 2>&1 &";
    
                // Execute the command
                exec($command);

                echo json_encode(["status" => true, "report_id" => $report_id]);

            } catch (Exception $e) {
                while (ob_get_level() > 0) {
                    ob_end_clean();
                }
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(["status" => false, "message" => "Failed to start background process: " . $e->getMessage()]);
                return;
            }
        } else {
            while (ob_get_level() > 0) {
                ob_end_clean();
            }
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(["status" => false, "message" => "Failed to create report"]);
            return;
        }
    }
}
