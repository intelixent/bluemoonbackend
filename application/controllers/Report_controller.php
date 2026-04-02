<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report_controller extends CI_Controller {

    function __construct()
	{
		parent::__construct();
		$this->load->database();
	   $this->load->model('Admin_modal');
	   $this->load->model('Incentive_model');
	 
	 $this->load->library('Crud_operations');
	  $this->load->model('pagination_model');
       /*cache control*/
		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
		$this->output->set_header('Pragma: no-cache');
    }
	
public function attendance_report()
{
		$data=$_POST;
		$page_data['from_date']=$data['from_date'];
		//$page_data['to_date']=$data['to_date'];
		$page_data['site_id']=$data['site_id'];
       $page_data['site_details']=$this->Admin_modal->site_details($data['site_id']);
		$html_content=$this->load->view('reports/attendance',$page_data,true);
		echo $html_content;
}

public function attendance_report_marketing()
{
		$data=$_POST;
		$page_data['from_date']=$data['from_date'];
		//$page_data['to_date']=$data['to_date'];
	//	$page_data['site_id']=$data['site_id'];
      // $page_data['site_details']=$this->Admin_modal->site_details($data['site_id']);
		$html_content=$this->load->view('reports/attendance_marketing',$page_data,true);
		echo $html_content;
}



public function status_splitup_view()
{
		$data=$_POST;
		$page_data['from_date']=$data['from_date'];
		$page_data['to_date']=$data['to_date'];
	 	$page_data['status']=$data['status'];
		 $page_data['status_name']=$data['status_name'];
		 
		$page_data['emp_id']=$data['emp_id'];
		$page_data['emp_details'] =$this->Admin_modal->emp_details($data['emp_id']);
       
		$html_content=$this->load->view('reports/view_splitup',$page_data,true);
		echo $html_content;
}


public function atten_view()
{
		$data=$_POST;
		$page_data['date']=$data['date'];
		$page_data['emp_id']=$data['emp_id'];
		
		$page_data['emp_details'] =$this->Admin_modal->emp_details($data['emp_id']);
		$html_content=$this->load->view('reports/attendance_views',$page_data,true);
		echo $html_content;
}

public function atten_add()
{
		$data=$_POST;
		$page_data['date']=$data['date'];
		$page_data['emp_id']=$data['emp_id'];
		
		$page_data['emp_details'] =$this->Admin_modal->emp_details($data['emp_id']);
		$html_content=$this->load->view('reports/attendance_add',$page_data,true);
		echo $html_content;
}

public function attendance_update()
{
	$data=$_POST;
	if($data['delete_type']=="2")
	{
	$this->db->where(array('emp_id' => $data['emp_id'],'date' => $data['atn_date']));
    $this->db->delete('attendance');
	}
	else if($data['delete_type']=="1"){


		$up_ser_values = array("out_lat" => "","out_lon" => "","out_address" => "","out_time" => "" );

		$resultsss = $this->crud_operations->updateCommon("attendance",$up_ser_values,array("emp_id" =>$data['emp_id'],'date' => $data['atn_date']));

	}
}

public function attendance_save()
{
    $emp_id = $this->input->post('emp_id');
    $date = $this->input->post('atn_date');
    $in_time = $this->input->post('in_time');
    $out_time = $this->input->post('out_time');

    if (empty($emp_id) || empty($date)) {
        echo json_encode(['status' => 'error', 'message' => 'Employee ID and Date are required.']);
        return;
    }

    $data = [
        'emp_id' => $emp_id,
        'date' => $date,
        'in_time' => $in_time ?? '',
        'out_time' => $out_time ?? '',
        'date_log' => date('Y-m-d H:i:s'),
    ];

    $this->db->insert('attendance', $data);

    if ($this->db->affected_rows() > 0) {
        echo json_encode(['status' => 'success', 'message' => 'Attendance saved successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to save attendance.']);
    }
}

public function incentive_report() {
    $data = $this->input->post();

    if (empty($data['month']) || empty($data['year'])) {
        echo "Month and Year are required.";
        return;
    }

    $page_data['month'] = $data['month'];
    $page_data['year'] = $data['year'];
    $page_data['site_id'] = $data['site_id'] ?? null;

    $this->load->model('Incentive_model');
    $raw_reports = $this->Incentive_model->incentive_report_details(
        $data['month'],
        $data['year'],
        $page_data['site_id']
    );

    $calculated_reports = [];
    if (!empty($raw_reports)) {
        foreach ($raw_reports as $report) {
            $target_amount = (float)$report['target_amount'];
            $total_amount = (float)$report['total_amount'];

            $attained_target = ($target_amount > 0) ? ($total_amount / $target_amount) * 100 : 0;

            $attained_target_percentage = (float)$report['attained_target_percentage'];

            $incentive_value = ($attained_target >= $attained_target_percentage) 
                ? $total_amount * ((float)$report['incentive_value_percentage'] / 100) 
                : 0;

            $calculated_reports[] = [
                'site_name' => $report['site_name'],
                'emp_name' => $report['emp_name'],
                'total_amount' => $total_amount,
                'target_amount' => $target_amount,
                'attained_target' => $attained_target,
                'incentive_value' => $incentive_value,
            ];
        }
    }

    $page_data['incentive_reports'] = $calculated_reports;

    $html_content = $this->load->view('Admin/Report/incentive_table', $page_data, true);
    echo $html_content;
}

public function counter_incentive_report() {
    $data = $this->input->post();
    
    $this->load->model('counter_incentive_model');
    $page_data = $this->counter_incentive_model->generate_incentive_report(
        $data['month'] ?? '', 
        $data['year'] ?? '', 
        $data['site_id'] ?? ''
    );
    
    if (isset($page_data['status']) && $page_data['status'] === false) {
        echo json_encode($page_data);
        return;
    }
    
    $html_content = $this->load->view('Admin/Report/counter_incentive_table', $page_data, true);
    echo $html_content;
}

public function get_daily_counter_reports()
{
    $from_date = $this->input->post('from_date');
    $to_date   = $this->input->post('to_date');
    $site_id   = $this->input->post('site_id');

    $this->load->model('Counter_sales_model');
    $page_data = $this->Counter_sales_model->get_range_counter_reports($from_date, $to_date, $site_id);
    
    // Pass date range to view
    $page_data['from_date'] = $from_date;
    $page_data['to_date'] = $to_date;
    $page_data['site_id'] = $site_id;

    $html_content = $this->load->view('Admin/Report/range_counter_sale_table', $page_data, true);
    echo $html_content;
}
}