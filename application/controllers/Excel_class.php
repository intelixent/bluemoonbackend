<?php
defined('BASEPATH') or exit('No direct script access allowed');

class excel_class extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->model('Admin_modal');
		$this->load->model('Lead_model');
		$this->load->model('counter_incentive_model');
		$this->load->model('Incentive_model');
		$this->load->model('Office_model');
		$this->load->model('Sale_model');
		$this->load->model('Purchase_model');
		$this->load->library('Crud_operations');
		$this->load->model('pagination_model');
		$this->load->library('excel');
		/*cache control*/
		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
		$this->output->set_header('Pragma: no-cache');
	}



	public function attendance()
	{
		$data = $_GET;


		$month = $_GET['month'];
		$year = $_GET['year'];
		$dep = $_GET['dep'];
		if (isset($_GET['pf_esi'])) {
			$pf_esi = $data['pf_esi'];
		} else {
			$pf_esi = 0;
		}

		$page_data['month'] = $_GET['month'];
		$page_data['year'] = $_GET['year'];
		//$page_data['plant']=$data['plant'];
		$page_data['site_id'] = (isset($_GET['site_id']) ? $_GET['site_id'] : "");
		$page_data['dep'] = $_GET['dep'];
		$page_data['emp'] = (isset($_GET['emp']) ? $_GET['emp'] : "");
		if (isset($_GET['pf_esi'])) {
			$page_data['pf_esi'] = $_GET['pf_esi'];
		} else {
			$page_data['pf_esi'] = 0;
		}


		$list_employee = $this->Admin_modal->list_allemployee($page_data);

		//$query_date = '2022-'.$month.'-01';
		$query_date = $year . '-' . $month . '-01';
		$from_date = date('Y-m-01', strtotime($query_date));
		$cur_month = date('m');
		$cur_day = date('d');
		if ($month == $cur_month) {
			$to_date = date('Y-m-d');
		} else {
			$to_date = date('Y-m-t', strtotime($query_date));
		}

		$date_list = $this->Admin_modal->getDatesFromRange($from_date, $to_date);



		$objPHPExcel = new PHPExcel();
		$objPHPExcel->getProperties()->setCreator("Vignesh");
		$objPHPExcel->getProperties()->setLastModifiedBy("Intellixent");
		$objPHPExcel->getProperties()->setTitle("Office 2007 XLSX Test Document");
		$objPHPExcel->getProperties()->setSubject("Office 2007 XLSX Test Document");
		$objPHPExcel->setActiveSheetIndex(0);

		$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Monthly Attendance Report - ' . $month . '/' . $year);

		$objPHPExcel->getActiveSheet()->SetCellValue('A2', 'Date / Employee Name ');
		$col = 1;
		$row = 2;
		foreach ($list_employee as $list_employee_1):
			//$objPHPExcel->getActiveSheet()->SetCellValue('B1', $list_employee_1['name'].'-'.$list_employee_1['emp_code']);

			$this->db->select('t1.emp_id');
			$this->db->from('attendance as t1');
			$this->db->where(array("t1.emp_id" => $list_employee_1['emp_id'],  "MONTH(t1.date)" => $month, "YEAR(t1.date)" => $year));
			$emp_check_attendance = $this->db->get()->result_array();

			if (count($emp_check_attendance) > 0) {

				$column = PHPExcel_Cell::stringFromColumnIndex($col);
				$row = $row;
				$cell = $column . $row;


				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $list_employee_1['name'] . '-' . $list_employee_1['emp_code']);

				$objPHPExcel->getActiveSheet()->getStyle($cell)->applyFromArray(
					array(

						'fill' => array(
							'type' => PHPExcel_Style_Fill::FILL_SOLID,
							'color' => array('rgb' => "fff8dc")
						)
					)
				);


				$col++;
			}
		endforeach;

		$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:G1');
		$objPHPExcel->getActiveSheet()->getStyle('A1:G1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle('A1:G1')->getFont()->setBold(true);

		$i = 3;
		$j = 1;

		foreach ($date_list as $date_list_1):

			$date_no = explode(' ', $date_list_1);
			$unixTimestamp = strtotime($date_list_1);
			$dayOfWeek = date("D", $unixTimestamp);
			$f_date = $this->Admin_modal->date_MMtomm($date_list_1);





			$objPHPExcel->getActiveSheet()->SetCellValue('A' . $i, $date_no[0] . '-' . $dayOfWeek);

			$objPHPExcel->getActiveSheet()->getStyle('A' . $i)->applyFromArray(
				array(

					'fill' => array(
						'type' => PHPExcel_Style_Fill::FILL_SOLID,
						'color' => array('rgb' => "7fffd4")
					)
				)
			);

			$i_col = 1;
			$i_row = $i;
			foreach ($list_employee as $list_employee_1):

				$this->db->select('t1.emp_id');
				$this->db->from('attendance as t1');
				$this->db->where(array("t1.emp_id" => $list_employee_1['emp_id'],  "MONTH(t1.date)" => $month, "YEAR(t1.date)" => $year));
				$emp_check_attendance = $this->db->get()->result_array();

				if (count($emp_check_attendance) > 0) {

					$this->db->select('t1.*');
					$this->db->from('attendance as t1');
					$this->db->where(array("DATE(t1.date)" => $f_date, "t1.emp_id" => $list_employee_1['emp_id'], "t1.status" => 0));
					$emp_attendance = $this->db->get()->row_array();
					if ($emp_attendance != "") {
						$in_time = $emp_attendance['in_time'];
						$out_time = $emp_attendance['out_time'];

						if ($emp_attendance['in_time'] != "" && $emp_attendance['out_time'] != "") {
							$diff = (strtotime($emp_attendance['out_time']) - strtotime($emp_attendance['in_time']));
							$total  = $diff / 60;
							$total_hours        = floor($diff / (60 * 60));
							$minutes = $diff % (60 * 60);
							$total_minutes = floor($minutes / 60);
							$total_hours_worked = sprintf('%02dh%02dm', $total_hours, $total_minutes);

							//$color = "1cbb8c";

							$text_color = "000";

							$color = "FFFFFF";

							if ($total_hours > 9) {
								$ot = "OT";
							} else {
								$ot = "";
							}
						} else {
							$total_hours_worked = 'Er.';
							$color = "ffa500";

							$text_color = "FFFFFF";
							$ot = "";
						}


						$attendance = $total_hours_worked;
					} else {

						$get_holiday = $this->Admin_modal->get_holiday($f_date);

						if ($get_holiday == "") {
							if ($dayOfWeek == "Sun") {

								$attendance = 'HL';
								$color = "0000ff";
								$text_color = "FFFFFF";
								$ot = "";
							} else {


								$attendance = 'AB';
								$color = "ff0000";
								$text_color = "FFFFFF";
								$ot = "";
							}
						} else {
							$attendance = $get_holiday;
							$color = "0000ff";
							$text_color = "FFFFFF";
							$ot = "";
						}
					}

					//$column = PHPExcel_Cell::stringFromColumnIndex(45);

					//$column_name = $objPHPExcel->getActiveSheet()->getCellByColumnAndRow($i_col, $i_row);

					//print_r($column_name);

					$column = PHPExcel_Cell::stringFromColumnIndex($i_col);
					$row = $i_row;
					$cell = $column . $row;


					$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($i_col, $i_row, $attendance);


					$objPHPExcel->getActiveSheet()->getStyle($cell)->applyFromArray(
						array(

							'fill' => array(
								'type' => PHPExcel_Style_Fill::FILL_SOLID,
								'color' => array('rgb' => $color)
							)
						)
					);






					$i_col++;
				}
			endforeach;

			$i++;


		endforeach;





		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);



		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="attendance_report"' . $month . '-' . $year . '".xlsx"');
		header('Cache-Control: max-age=0');
		$objWriter->save('php://output');

		//$objWriter->save('reports/DE_Executive_Report_'.$data['from_date'].'.xlsx');	
	}


	public function upload_counter()
	{


		$this->db->truncate('zone_master');

		//$excel_file=$this->uploadfile('excel_file');

		$file = './assets/counter.xlsx';

		//load the excel library
		$this->load->library('excel');

		//read file from path
		$objPHPExcel = PHPExcel_IOFactory::load($file);

		//get only the Cell Collection
		$cell_collection = $objPHPExcel->getActiveSheet()->getCellCollection();

		//extract to a PHP readable array format
		foreach ($cell_collection as $cell) {

			$column = $objPHPExcel->getActiveSheet()->getCell($cell)->getColumn();
			$row = $objPHPExcel->getActiveSheet()->getCell($cell)->getRow();
			$data_value = $objPHPExcel->getActiveSheet()->getCell($cell)->getValue();

			//The header will/should be in row 1 only. of course, this can be modified to suit your need.
			/*if ($row == 1) {
			$header[$row][$column] = $data_value;
			} else {
			$arr_data[$row][$column] = $data_value;
			}*/

			if ($row > 1) {
				$arr_data[$row][$column] = $data_value;
			}
		}

		//send the data in an array format
		//$data['header'] = $header;
		$data['values'] = $arr_data;

		print "<pre>";
		print_r($arr_data);
		print "</pre>";

		$missing_cus_code = array();
		$inv_amount = 0;
		foreach ($arr_data as $e_data):

			if (trim($e_data['A']) != "") {



				$insert_values = array(
					"site_name" => trim($e_data['A']),


				);
				$result = $this->crud_operations->insertCommon("site_master", $insert_values);
			}
		endforeach;
	}

	public function upload_emp()
	{




		//$excel_file=$this->uploadfile('excel_file');

		$file = './assets/emp1.xlsx';

		//load the excel library
		$this->load->library('excel');

		//read file from path
		$objPHPExcel = PHPExcel_IOFactory::load($file);

		//get only the Cell Collection
		$cell_collection = $objPHPExcel->getActiveSheet()->getCellCollection();

		//extract to a PHP readable array format
		foreach ($cell_collection as $cell) {

			$column = $objPHPExcel->getActiveSheet()->getCell($cell)->getColumn();
			$row = $objPHPExcel->getActiveSheet()->getCell($cell)->getRow();
			$data_value = $objPHPExcel->getActiveSheet()->getCell($cell)->getValue();

			//The header will/should be in row 1 only. of course, this can be modified to suit your need.
			/*if ($row == 1) {
			$header[$row][$column] = $data_value;
			} else {
			$arr_data[$row][$column] = $data_value;
			}*/

			if ($row > 1) {
				$arr_data[$row][$column] = $data_value;
			}
		}

		//send the data in an array format
		//$data['header'] = $header;
		$data['values'] = $arr_data;

		print "<pre>";
		print_r($arr_data);
		print "</pre>";

		$missing_cus_code = array();
		$inv_amount = 0;
		foreach ($arr_data as $e_data):

			if (trim($e_data['A']) != "") {

				$format	=	$this->db->get_where('prefix_setting', array('prefix_id' => '1'))->row()->format;
				$number	=	$this->db->get_where('prefix_setting', array('prefix_id' => '1'))->row()->number;
				$emp_code = $format . str_pad($number, 4, "0", STR_PAD_LEFT);

				$insert_values = array(
					"name" => trim($e_data['B']),
					"designation" => trim($e_data['K']),
					"department" => trim($e_data['C']),
					"site_id" => trim($e_data['M']),
					"mobile" => trim($e_data['E']),
					"emp_code" => $emp_code,
					"doj" => trim($e_data['D']),
					"uan" => trim($e_data['F']),
					"esic" => trim($e_data['G']),
					"acc_no" => trim($e_data['H']),
					"bank_name" => trim($e_data['I']),
					"ifsc_code" => trim($e_data['J']),
					"gross" => trim($e_data['N']),
					"basic" => trim($e_data['O']),
					"hra" => trim($e_data['P']),
					"conveyance" => trim($e_data['Q']),
					"allowance" => trim($e_data['R']),
					"date_log" => date('Y-m-d H:i:s'),


				);
				$result = $this->crud_operations->insertCommon("employee_master", $insert_values);

				$up_ser_values = array("number" => $number + 1);
				$resultsss = $this->crud_operations->updateCommon("prefix_setting", $up_ser_values, array("prefix_id" => "1"));


				$empp_id = $result[0]['lastInsertID'];

				$login_values = array(
					//"emp_id" =>$empp_id,
					"user_name" => $emp_code,
					//"password"=>md5("123"),
					//"org_pwd"=>"123",
					//"role"=>strtolower(trim($e_data['L'])),
				);
				//$result = $this->crud_operations->insertCommon("login_master",$login_values);
				$resultsss = $this->crud_operations->updateCommon("login_master", $login_values, array("emp_id" => $empp_id));
			}
		endforeach;
	}

	public function update_site()
	{
		$this->db->select('t1.site_id,t1.emp_id');
		$this->db->from('employee_master as t1');
		$this->db->where(array("t1.status" => 0));

		$site_datas = $this->db->get()->result_array();
		foreach ($site_datas as $site_data) {
			if ($site_data['site_id'] != "") {
				$site_exp = explode(',', $site_data['site_id']);

				$site_id_u = '';

				foreach ($site_exp  as $site_exp_1) {
					$this->db->select('t1.site_id');
					$this->db->from('site_master as t1');
					$this->db->where(array("t1.site_name" => trim($site_exp_1)));
					$site_id = $this->db->get()->row_array();
					$site_id_u .= $site_id['site_id'] . ',';
				}



				$up_ser_values = array("site_id" => rtrim($site_id_u, ','));
				if ($up_ser_values['site_id'] != "") {

					print "<pre>";
					print_r($up_ser_values);
					print "</pre>";

					$resultsss = $this->crud_operations->updateCommon("employee_master", $up_ser_values, array("emp_id" => $site_data['emp_id']));
				}
			}
		}
	}


	public function update_desc()
	{
		$this->db->select('t1.designation,t1.emp_id');
		$this->db->from('employee_master as t1');
		$this->db->where(array("t1.status" => 0));

		$site_datas = $this->db->get()->result_array();
		foreach ($site_datas as $site_data) {
			if ($site_data['designation'] != "") {

				$this->db->select('t1.des_id');
				$this->db->from('designation as t1');
				$this->db->where(array("t1.des_name" => trim($site_data['designation'])));
				$site_id = $this->db->get()->row_array();

				$up_ser_values = array("designation" => $site_id['des_id']);
				if ($up_ser_values['designation'] != "") {

					print "<pre>";
					print_r($up_ser_values);
					print "</pre>";

					$resultsss = $this->crud_operations->updateCommon("employee_master", $up_ser_values, array("emp_id" => $site_data['emp_id']));
				}
			}
		}
	}

	public function update_dep()
	{
		$this->db->select('t1.department,t1.emp_id');
		$this->db->from('employee_master as t1');
		$this->db->where(array("t1.status" => 0));

		$site_datas = $this->db->get()->result_array();
		foreach ($site_datas as $site_data) {
			if ($site_data['department'] != "") {

				$this->db->select('t1.sno');
				$this->db->from('department as t1');
				$this->db->where(array("t1.dep_name" => trim($site_data['department'])));
				$site_id = $this->db->get()->row_array();

				$up_ser_values = array("department" => $site_id['sno']);
				if ($up_ser_values['department'] != "") {

					print "<pre>";
					print_r($up_ser_values);
					print "</pre>";

					$resultsss = $this->crud_operations->updateCommon("employee_master", $up_ser_values, array("emp_id" => $site_data['emp_id']));
				}
			}
		}
	}

	public function upload_product()
	{




		//$excel_file=$this->uploadfile('excel_file');

		$file = './assets/pro_master.xlsx';

		//load the excel library
		$this->load->library('excel');

		//read file from path
		$objPHPExcel = PHPExcel_IOFactory::load($file);

		//get only the Cell Collection
		$cell_collection = $objPHPExcel->getActiveSheet()->getCellCollection();

		//extract to a PHP readable array format
		foreach ($cell_collection as $cell) {

			$column = $objPHPExcel->getActiveSheet()->getCell($cell)->getColumn();
			$row = $objPHPExcel->getActiveSheet()->getCell($cell)->getRow();
			$data_value = $objPHPExcel->getActiveSheet()->getCell($cell)->getValue();

			//The header will/should be in row 1 only. of course, this can be modified to suit your need.
			/*if ($row == 1) {
			$header[$row][$column] = $data_value;
			} else {
			$arr_data[$row][$column] = $data_value;
			}*/

			if ($row > 1) {
				$arr_data[$row][$column] = $data_value;
			}
		}

		//send the data in an array format
		//$data['header'] = $header;
		$data['values'] = $arr_data;

		print "<pre>";
		print_r($arr_data);
		print "</pre>";

		$missing_cus_code = array();
		$inv_amount = 0;
		foreach ($arr_data as $e_data):

			if (trim($e_data['A']) != "") {


				$insert_values = array(
					"pro_name" => trim($e_data['B']),
					"uom" => trim($e_data['C']),
					"price" => trim($e_data['D']),
					"opening_stock" => trim($e_data['E']),
				);
				$result = $this->crud_operations->insertCommon("product_master", $insert_values);

				$pro_id = $result[0]['lastInsertID'];

				$login_values = array(
					"pro_id" => $pro_id,
					"quantity" => trim($e_data['E']),
					"type" => "Opening",
					"created_at" => date('Y-m-d H:i:s'),
					"created_by" => 1,
				);
				$result = $this->crud_operations->insertCommon("stock_in", $login_values);
			}
		endforeach;
	}

	public function upload_counter_stock($sheet)
	{




		//$excel_file=$this->uploadfile('excel_file');

		$file = './assets/counter_stock.xlsx';

		//load the excel library
		$this->load->library('excel');

		//read file from path
		$objPHPExcel = PHPExcel_IOFactory::load($file);

		//get only the Cell Collection
		$objPHPExcel->setActiveSheetIndex($sheet);

		$cell_collection = $objPHPExcel->getActiveSheet()->getCellCollection();

		//extract to a PHP readable array format

		$site_name = "";
		foreach ($cell_collection as $cell) {

			$column = $objPHPExcel->getActiveSheet()->getCell($cell)->getColumn();
			$row = $objPHPExcel->getActiveSheet()->getCell($cell)->getRow();
			$data_value = $objPHPExcel->getActiveSheet()->getCell($cell)->getValue();

			//The header will/should be in row 1 only. of course, this can be modified to suit your need.
			/*if ($row == 1) {
			$header[$row][$column] = $data_value;
			} else {
			$arr_data[$row][$column] = $data_value;
			}*/

			if ($row == 1) {

				$header[$row][$column] = $data_value;
				//$site_name = $data_value;

			}
			//echo $site_name.'--';

			if ($row > 2) {
				$arr_data[$row][$column] = $data_value;
			}
		}

		//send the data in an array format
		$data['header'] = $header;
		$data['values'] = $arr_data;

		print "<pre>";
		print_r($header);
		print "</pre>";

		$missing_cus_code = array();
		$inv_amount = 0;
		foreach ($arr_data as $e_data):

			if (trim($e_data['A']) != "") {
				$this->db->select('t1.*');
				$this->db->from('product_master as t1');
				$this->db->where(array("t1.pro_name" => trim($e_data['B'])));
				$query = $this->db->get();
				$check_product = $query->row_array();

				$this->db->select('t1.site_id');
				$this->db->from('site_master as t1');
				$this->db->where(array("t1.site_name" => trim($header[1]['A'])));
				$query = $this->db->get();
				$check_site = $query->row_array();

				if ($check_site != "") {
					$site_id = $check_site['site_id'];
				} else {
					$site_id = "NA";
				}


				if ($check_product != "" && $site_id != "NA") {
					$insert_values = array(
						"site_id" => $site_id,
						"pro_id" => $check_product['sno'],
						"quantity" => trim($e_data['C']),
						"type" => "Opening",
						"created_at" => date('Y-m-d H:i:s'),
						"created_by" => 1,
					);
					$result = $this->crud_operations->insertCommon("counter_stock", $insert_values);
				}

				print "<pre>";
				print_r($insert_values);
				print "</pre>";
			}
		endforeach;
	}




	public function product_stock()
	{

		$list_products = $this->Admin_modal->list_products($this->session->userdata('branch_id'));



		$objPHPExcel = new PHPExcel();
		$objPHPExcel->getProperties()->setCreator("Vignesh");
		$objPHPExcel->getProperties()->setLastModifiedBy("Intellixent");
		$objPHPExcel->getProperties()->setTitle("Office 2007 XLSX Test Document");
		$objPHPExcel->getProperties()->setSubject("Office 2007 XLSX Test Document");
		$objPHPExcel->setActiveSheetIndex(0);

		$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Warehouse Stock ');

		$objPHPExcel->getActiveSheet()->SetCellValue('A2', 'Sl.no');
		$objPHPExcel->getActiveSheet()->SetCellValue('B2', 'Product Name');
		$objPHPExcel->getActiveSheet()->SetCellValue('C2', 'Price');
		$objPHPExcel->getActiveSheet()->SetCellValue('D2', 'Current Stock');
		$objPHPExcel->getActiveSheet()->SetCellValue('E2', 'UOM');
		$objPHPExcel->getActiveSheet()->SetCellValue('F2', 'Stock Value');
		$i = 3;
		$j = 1;
		$total_stock_value = 0;
		foreach ($list_products as $list_product):

			$this->db->select('SUM(t1.quantity) as stock_count');
			$this->db->from('stock_in as t1');
			$this->db->where(array("t1.pro_id" => trim($list_product['sno'])));
			$stock_list = $this->db->get()->row_array();

			if($stock_list['stock_count']!=0)
{
			$total_stock_value += $stock_list['stock_count'] * $list_product['price'];

			$objPHPExcel->getActiveSheet()->SetCellValue('A' . $i, $j);
			$objPHPExcel->getActiveSheet()->SetCellValue('B' . $i, $list_product['pro_name']);
			$objPHPExcel->getActiveSheet()->SetCellValue('C' . $i, $list_product['price']);
			$objPHPExcel->getActiveSheet()->SetCellValue('D' . $i, round($stock_list['stock_count'], 2));
			$objPHPExcel->getActiveSheet()->SetCellValue('E' . $i, $list_product['uom']);
			$objPHPExcel->getActiveSheet()->SetCellValue('F' . $i, round($stock_list['stock_count'] * $list_product['price'], 2));

			$j++;
			$i++;
}

		endforeach;

		$last_row = $objPHPExcel->getActiveSheet()->getHighestRow() + 1;

		$objPHPExcel->getActiveSheet()->getStyle('A' . $last_row . ':F' . $last_row)->applyFromArray(
			array(
				'fill' => array(
					'type' => PHPExcel_Style_Fill::FILL_SOLID,
					'color' => array('rgb' => 'fbbc05')
				)
			)
		);


		$objPHPExcel->getActiveSheet()->SetCellValue('A' . $last_row, "Warehouse Stock Value");

		$objPHPExcel->getActiveSheet()->SetCellValue('F' . $last_row, round($total_stock_value, 2));








		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);



		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="Product_Stock_As_on_"' . date('Y-m-d') . '".xlsx"');
		header('Cache-Control: max-age=0');
		$objWriter->save('php://output');
	}

	public function counter_stock()
	{
		$data = $_GET;

		$month = $_GET['month'];
		$year = $_GET['year'];

		$site_details  = $this->Common_modal->site_details($data['site_id']);

		$site_id = $data['site_id'];
		$list_products = $this->Admin_modal->list_products($this->session->userdata('branch_id'));



		$objPHPExcel = new PHPExcel();
		$objPHPExcel->getProperties()->setCreator("Vignesh");
		$objPHPExcel->getProperties()->setLastModifiedBy("Intellixent");
		$objPHPExcel->getProperties()->setTitle("Office 2007 XLSX Test Document");
		$objPHPExcel->getProperties()->setSubject("Office 2007 XLSX Test Document");
		$objPHPExcel->setActiveSheetIndex(0);

		$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Counter Stock - ' . $site_details['site_name']);

		$objPHPExcel->getActiveSheet()->mergeCells('A1:H1');

		$style = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
			)
		);

		$objPHPExcel->getActiveSheet()->getStyle("A1:H1")->applyFromArray($style);


		$objPHPExcel->getActiveSheet()->SetCellValue('A2', 'Month - ' . $month . ' / ' . $year);
		$objPHPExcel->getActiveSheet()->mergeCells('A2:H2');
		$objPHPExcel->getActiveSheet()->getStyle("A2:H2")->applyFromArray($style);
		$objPHPExcel->getActiveSheet()->SetCellValue('A3', 'Sl.no');
		$objPHPExcel->getActiveSheet()->SetCellValue('B3', 'Product Name');
		$objPHPExcel->getActiveSheet()->SetCellValue('C3', 'UOM');
		$objPHPExcel->getActiveSheet()->SetCellValue('D3', 'Price');
		$objPHPExcel->getActiveSheet()->SetCellValue('E3', 'Opening');
		$objPHPExcel->getActiveSheet()->SetCellValue('F3', 'Received');
		$objPHPExcel->getActiveSheet()->SetCellValue('G3', 'Consumption');
		$objPHPExcel->getActiveSheet()->SetCellValue('H3', 'Closing');
		$i = 4;
		$j = 1;
		$prev_month = str_pad($month - 1, 2, "0", STR_PAD_LEFT);
		$total_opening_stock_value = $total_current_stock_value = $total_closing_stock_value = $total_consumption_stock_value = 0;


		foreach ($list_products as $list_product):

			$this->db->select('SUM(t1.quantity) as current_stock_count');
			$this->db->from('counter_stock as t1');
			$this->db->where(array("t1.pro_id" => trim($list_product['sno']), "t1.site_id" => trim($site_id), "t1.type" => "Add"));
			$this->db->where(array("MONTH(t1.created_at)" => $month, "YEAR(t1.created_at) " => $year));
			$stock_list = $this->db->get()->row_array();

			if ($stock_list == "") {
				$current_stock = 0;
			} else {
				$current_stock = ($stock_list['current_stock_count'] == "" ? 0 : $stock_list['current_stock_count']);
			}

			if($current_stock!=0)
			{

			$this->db->select('SUM(t1.quantity) as stock_count');
			$this->db->from('counter_stock as t1');
			$this->db->where(array("t1.pro_id" => trim($list_product['sno']), "t1.site_id" => trim($site_id), "t1.type" => "Add"));
			$this->db->where(array("MONTH(t1.created_at) <" => $month, "YEAR(t1.created_at) " => $year));
			$opening_stock_db = $this->db->get()->row_array();
			//echo $this->db->last_query();


			if ($opening_stock_db == "") {
				$opening_stock = 0;
			} else {
				$opening_stock = ($opening_stock_db['stock_count'] == "" ? 0 : $opening_stock_db['stock_count']);
			}

			$this->db->select('SUM(t1.quantity) as stock_count');
			$this->db->from('counter_stock as t1');
			$this->db->where(array("t1.pro_id" => trim($list_product['sno']), "t1.site_id" => trim($site_id), "t1.type" => "Remove"));
			$this->db->where(array("t1.created_month <" => $month, "t1.created_year " => $year));
			$opening_stock_db_1 = $this->db->get()->row_array();
			//echo $this->db->last_query();


			if ($opening_stock_db_1 == "") {
				$opening_stock_c = 0;
			} else {
				$opening_stock_c = ($opening_stock_db_1['stock_count'] == "" ? 0 : $opening_stock_db_1['stock_count']);
			}

			$opening_stock_f = abs($opening_stock) - abs($opening_stock_c);

			$this->db->select('abs(SUM(t1.quantity)) as stock_count');
			$this->db->from('counter_stock as t1');
			$this->db->where(array("t1.pro_id" => trim($list_product['sno']), "t1.site_id" => trim($site_id), "t1.type" => "Remove"));
			$this->db->where(array("t1.created_month" => $month, "t1.created_year" => $year));
			$consumption_stock_db = $this->db->get()->row_array();

			// echo $this->db->last_query();

			if ($consumption_stock_db == "") {
				$consumption_stock = 0;
			} else {
				$consumption_stock = ($consumption_stock_db['stock_count'] == "" ? 0 : $consumption_stock_db['stock_count']);
			}



			/* $this->db->select('SUM(t1.quantity) as stock_count');
			$this->db->from('counter_stock as t1');
			$this->db->where(array("t1.pro_id"=>trim($list_product['sno']),"t1.site_id"=>trim($site_id)));
			$this->db->where(array("MONTH(t1.created_at)"=>$month,"YEAR(t1.created_at)"=>$year));
			$closing_stock_db = $this->db->get()->row_array();

			//echo $this->db->last_query();

			if($closing_stock_db=="")
			{
				$closing_stock = 0;
			}
			else
			{
				$closing_stock = ($closing_stock_db['stock_count']=="" ? 0 : $closing_stock_db['stock_count']);
			}*/

			$closing_stock = ($opening_stock_f + $current_stock) - $consumption_stock;


			$total_opening_stock_value += round($opening_stock * $list_product['price'], 2);
			$total_current_stock_value += round($current_stock * $list_product['price'], 2);
			$total_closing_stock_value += round($closing_stock * $list_product['price'], 2);
			$total_consumption_stock_value += round($consumption_stock * $list_product['price'], 2);

			$objPHPExcel->getActiveSheet()->SetCellValue('A' . $i, $j);
			$objPHPExcel->getActiveSheet()->SetCellValue('B' . $i, $list_product['pro_name']);
			$objPHPExcel->getActiveSheet()->SetCellValue('C' . $i, $list_product['uom']);
			$objPHPExcel->getActiveSheet()->SetCellValue('D' . $i, $list_product['price']);
			$objPHPExcel->getActiveSheet()->SetCellValue('E' . $i, $opening_stock_f);
			$objPHPExcel->getActiveSheet()->SetCellValue('F' . $i, $current_stock);
			$objPHPExcel->getActiveSheet()->SetCellValue('G' . $i, $consumption_stock);
			$objPHPExcel->getActiveSheet()->SetCellValue('H' . $i, $closing_stock);

			$j++;
			$i++;
			}

		endforeach;

		$last_row = $objPHPExcel->getActiveSheet()->getHighestRow() + 1;

		$objPHPExcel->getActiveSheet()->getStyle('A' . $last_row . ':H' . $last_row)->applyFromArray(
			array(
				'fill' => array(
					'type' => PHPExcel_Style_Fill::FILL_SOLID,
					'color' => array('rgb' => 'fbbc05')
				)
			)
		);


		$objPHPExcel->getActiveSheet()->SetCellValue('A' . $last_row, "Total Stock Value");

		$objPHPExcel->getActiveSheet()->SetCellValue('E' . $last_row, $total_opening_stock_value);
		$objPHPExcel->getActiveSheet()->SetCellValue('F' . $last_row, $total_current_stock_value);
		$objPHPExcel->getActiveSheet()->SetCellValue('G' . $last_row, $total_consumption_stock_value);
		$objPHPExcel->getActiveSheet()->SetCellValue('H' . $last_row, $total_closing_stock_value);








		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);



		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="Counter_Stock_As_on_"' . date('Y-m-d') . '".xlsx"');
		header('Cache-Control: max-age=0');
		$objWriter->save('php://output');
	}

	public function expense()
	{
		$data = $_GET;

		// Employee filter
		$filter['f_emp_id'] = isset($data['emp_id']) ? $data['emp_id'] : '';

		// Site filters
		$filter['site_id'] = isset($data['site_id']) ? $data['site_id'] : '';

		// Date filters
		$filter['from_date'] = isset($data['from_date']) ? $data['from_date'] : date('Y-m-d');
		$filter['to_date']   = isset($data['to_date']) ? $data['to_date'] : date('Y-m-d');

		// Category filter
		if (isset($data['category']) && $data['category'] !== '') {
			$filter['category'] = $data['category'];
		}

		// Paid status filter
		if (isset($data['paid_status']) && $data['paid_status'] !== '') {
			$filter['paid_status'] = $data['paid_status'];
		}

		$list_expenses = $this->Admin_modal->list_expenses($filter);

		$objPHPExcel = new PHPExcel();
		$objPHPExcel->getProperties()->setCreator("Vignesh");
		$objPHPExcel->getProperties()->setLastModifiedBy("Intellixent");
		$objPHPExcel->getProperties()->setTitle("Office 2007 XLSX Test Document");
		$objPHPExcel->getProperties()->setSubject("Office 2007 XLSX Test Document");
		$objPHPExcel->setActiveSheetIndex(0);

		$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Expense Report ');

		$objPHPExcel->getActiveSheet()->mergeCells('A1:H1');

		$style = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
			)
		);

		$objPHPExcel->getActiveSheet()->getStyle("A1:G1")->applyFromArray($style);

		$objPHPExcel->getActiveSheet()->SetCellValue('A2', 'Period of  - ' . $_GET['from_date'] . ' / ' . $_GET['to_date']);
		$objPHPExcel->getActiveSheet()->mergeCells('A2:H2');
		$objPHPExcel->getActiveSheet()->getStyle("A2:H2")->applyFromArray($style);
		$objPHPExcel->getActiveSheet()->SetCellValue('A3', 'Sl.no');
		$objPHPExcel->getActiveSheet()->SetCellValue('B3', 'Expense Date');
		$objPHPExcel->getActiveSheet()->SetCellValue('C3', 'Expense Category');
		$objPHPExcel->getActiveSheet()->SetCellValue('D3', 'Amount');
		$objPHPExcel->getActiveSheet()->SetCellValue('E3', 'Created By');
		$objPHPExcel->getActiveSheet()->SetCellValue('F3', 'Created At');
		$objPHPExcel->getActiveSheet()->SetCellValue('G3', 'Description');
		$objPHPExcel->getActiveSheet()->SetCellValue('H3', 'Site');

		$i = 4;
		$j = 1;

		$exp_total_amount = 0;

		foreach ($list_expenses as $list_expense):
			$exp_total_amount += $list_expense['amount'];

			if($list_expense['site_id']!=0)
			{
				$this->db->select('t1.site_name');
				$this->db->from('site_master as t1');

				$this->db->where(array("t1.status" => "0", "t1.site_id" => $list_expense['site_id']));

				$site_detail = $this->db->get()->row_array();
				$site_name=$site_detail['site_name'];
			}
			else
			{
			$site_name="NA";
			}

			$objPHPExcel->getActiveSheet()->SetCellValue('A' . $i, $j);
			$objPHPExcel->getActiveSheet()->SetCellValue('B' . $i, $this->Admin_modal->date_change_2($list_expense['date']));
			$objPHPExcel->getActiveSheet()->SetCellValue('C' . $i,  $list_expense['type_name']);
			$objPHPExcel->getActiveSheet()->SetCellValue('D' . $i, $list_expense['amount']);
			$objPHPExcel->getActiveSheet()->SetCellValue('E' . $i, $list_expense['emp_name']);
			$objPHPExcel->getActiveSheet()->SetCellValue('F' . $i, $list_expense['date_log']);
			$objPHPExcel->getActiveSheet()->SetCellValue('G' . $i, $list_expense['descrp']);
			$objPHPExcel->getActiveSheet()->SetCellValue('H' . $i, $site_name);

			$j++;
			$i++;

		endforeach;

		$last_row = $objPHPExcel->getActiveSheet()->getHighestRow() + 1;

		$objPHPExcel->getActiveSheet()->getStyle('A' . $last_row . ':H' . $last_row)->applyFromArray(
			array(
				'fill' => array(
					'type' => PHPExcel_Style_Fill::FILL_SOLID,
					'color' => array('rgb' => 'fbbc05')
				)
			)
		);

		$objPHPExcel->getActiveSheet()->SetCellValue('A' . $last_row, "Expense Total Amount");

		$objPHPExcel->getActiveSheet()->SetCellValue('D' . $last_row, $exp_total_amount);

		$objPHPExcel->getActiveSheet()->mergeCells('A' . $last_row . ':C' . $last_row);
		$objPHPExcel->getActiveSheet()->getStyle('A' . $last_row . ':C' . $last_row)->applyFromArray($style);

		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);

		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="Expense_report_As_on_"' . date('Y-m-d') . '".xlsx"');
		header('Cache-Control: max-age=0');
		$objWriter->save('php://output');
	}

	public function salary_report()
{
    $data = $_GET;

    $month = $_GET['month'];
    $year = $_GET['year'];
    $dep = $_GET['dep'];
    $emp_id = isset($_GET['emp']) ? $_GET['emp'] : ''; // Add employee ID parameter

    $list_employee = $this->Admin_modal->list_allemployee($_GET);

    // Department name logic
    if ($dep != "") {
        $this->db->select('t1.dep_name');
        $this->db->from('department as t1');
        $this->db->where(array("t1.sno" => $dep));
        $this->db->order_by('t1.sno', 'ASC');
        $query = $this->db->get();
        $dep_details = $query->row_array();
        $dep_name = $dep_details['dep_name'];
    } else {
        $dep_name = "ALL";
    }

    // Employee name logic for individual reports
    $emp_name = "";
    if ($emp_id != "") {
        $this->db->select('t1.name');
        $this->db->from('employee_master as t1');
        $this->db->where(array("t1.emp_id" => $emp_id));
        $query = $this->db->get();
        $emp_details = $query->row_array();
        $emp_name = " - " . $emp_details['name'];
    }

    $objPHPExcel = new PHPExcel();
    $objPHPExcel->getProperties()->setCreator("Vignesh");
    $objPHPExcel->getProperties()->setLastModifiedBy("Intellixent");
    $objPHPExcel->getProperties()->setTitle("Office 2007 XLSX Test Document");
    $objPHPExcel->getProperties()->setSubject("Office 2007 XLSX Test Document");
    $objPHPExcel->setActiveSheetIndex(0);

    // Update title to include employee name if filtering by employee
    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Salary Report - ' . $dep_name . $emp_name);

    $objPHPExcel->getActiveSheet()->mergeCells('A1:Y1');

    $style = array(
        'alignment' => array(
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        )
    );

    $objPHPExcel->getActiveSheet()->getStyle("A1:Y1")->applyFromArray($style);

    $objPHPExcel->getActiveSheet()->SetCellValue('A2', 'Period of  - ' . $_GET['month'] . ' / ' . $_GET['year']);
    $objPHPExcel->getActiveSheet()->mergeCells('A2:Y2');
    $objPHPExcel->getActiveSheet()->getStyle("A2:Y2")->applyFromArray($style);

    // Headers
    $objPHPExcel->getActiveSheet()->SetCellValue('A3', 'Sl.no');
    $objPHPExcel->getActiveSheet()->SetCellValue('B3', 'Name');
    $objPHPExcel->getActiveSheet()->SetCellValue('C3', 'Emp. Code');
    $objPHPExcel->getActiveSheet()->SetCellValue('D3', 'Gross Salary');
    $objPHPExcel->getActiveSheet()->SetCellValue('E3', 'Per Day Salary');
    $objPHPExcel->getActiveSheet()->SetCellValue('F3', 'Total Days in Month');
    $objPHPExcel->getActiveSheet()->SetCellValue('G3', 'Total Working Days');
    $objPHPExcel->getActiveSheet()->SetCellValue('H3', 'LOP');
    $objPHPExcel->getActiveSheet()->SetCellValue('I3', 'Extra Working');
    $objPHPExcel->getActiveSheet()->SetCellValue('J3', 'Ea. Gross Amount');
    $objPHPExcel->getActiveSheet()->SetCellValue('K3', 'Basic');
    $objPHPExcel->getActiveSheet()->SetCellValue('L3', 'Employee PF');
    $objPHPExcel->getActiveSheet()->SetCellValue('M3', 'Employer PF');
    $objPHPExcel->getActiveSheet()->SetCellValue('N3', 'Employee ESI');
    $objPHPExcel->getActiveSheet()->SetCellValue('O3', 'Employer ESI');
    $objPHPExcel->getActiveSheet()->SetCellValue('P3', 'PF');
    $objPHPExcel->getActiveSheet()->SetCellValue('Q3', 'ESI');
    $objPHPExcel->getActiveSheet()->SetCellValue('R3', 'CTC Amount');
    $objPHPExcel->getActiveSheet()->SetCellValue('S3', 'Extra Amount (Sunday + Holiday) ');
    $objPHPExcel->getActiveSheet()->SetCellValue('T3', 'Advance');
    $objPHPExcel->getActiveSheet()->SetCellValue('U3', 'Ot Amount');
    $objPHPExcel->getActiveSheet()->SetCellValue('V3', 'Ot Hrs');
    $objPHPExcel->getActiveSheet()->SetCellValue('W3', 'ORB');
    $objPHPExcel->getActiveSheet()->SetCellValue('X3', 'Increment');
    $objPHPExcel->getActiveSheet()->SetCellValue('Y3', 'F. Salary');
    $objPHPExcel->getActiveSheet()->SetCellValue('Z3', 'Company Expenditure');

    $i = 4;
    $j = 1;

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

    function compareByTimeStamp($time1, $time2)
    {
        if (strtotime($time1) > strtotime($time2))
            return 1;
        else if (strtotime($time1) < strtotime($time2))
            return -1;
        else
            return 0;
    }

    usort($office_leave_dates, "compareByTimeStamp");

    $g_exp = $g_gross = $g_salary = $g_ctc = $g_ot = $g_advance = $g_extra = $g_orb = $g_inc = 0;

    $salary_settings = $this->Common_modal->get_salary_settings();

    foreach ($list_employee as $list_employee_1):
        // Skip this employee if filtering by specific employee ID
        if ($emp_id != "" && $list_employee_1['emp_id'] != $emp_id) {
            continue;
        }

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

            // Check Sunday Working 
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

            // Check Holiday Working 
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
            
            // Calculate Total Working Days like the view: Total Days in Month - LOP
            $total_working_days = $numberof_days - $lop;
            
            $extra_days = $sunday_working_count + $hl_working_count;
            $e_gross_amount = round($per_day_gross * ($numberof_days - $lop));
            $extra_working_amount = round($per_day_gross * $extra_days);
            $basic = ($salary_settings['basic_percent'] / 100) * $e_gross_amount;

            // Take Home Calculation
            if ($list_employee_1['pf_status'] == 1) {
                $pf_esi_gross = isset($list_employee_1['gross_pf_esi']) ? $list_employee_1['gross_pf_esi'] : 0;
                $pf_esi_calc = $this->Common_modal->calculate_pf_esi($salary_settings, $pf_esi_gross);
                $basic = $pf_esi_calc['basic'];

                $this->db->select('t1.*');
                $this->db->from('salary_slips as t1');
                $this->db->where(array("t1.emp_id" => $list_employee_1['emp_id'], "t1.month" => $month, "t1.year" => $year));
                $salary_check = $this->db->get()->row_array();

                if ($salary_check == "") {
                    $employee_pf = $pf_esi_calc['employee_pf'];
                    $employer_pf = $pf_esi_calc['employer_pf'];
                    $employee_esi = $pf_esi_calc['employee_esi'];
                    $employer_esi = $pf_esi_calc['employer_esi'];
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
                $employee_pf = $employer_pf = $employee_esi = $employer_esi = $total_pf = $total_esi = 0;
            }

            $total_ctc = $take_home + $extra_working_amount;

            // Increment Calculation
            $increment = $this->Admin_modal->calculate_inc($list_employee_1['emp_id'], $month, $year);

            if ($increment !== false) {
                $per_day_inc = $increment['amount'] / $numberof_days;
                $increment_amount = round($per_day_inc * ($numberof_days - $lop));
            } else {
                $increment_amount = 0;
            }

            // Expenditure 
            if ($list_employee_1['pf_status'] == 1) {
                $expendi = round($e_gross_amount + $employer_esi + $employer_pf + $extra_working_amount + $total_ot_hrs_amount, 1);
            } else {
                $expendi = round($e_gross_amount + $extra_working_amount + $total_ot_hrs_amount, 1);
            }

            $f_orb = ($orb_amount['orr'] == "" ? 0 : $orb_amount['orr']);
            $f_adv = ($advance_amount['adv_amount'] == "" ? 0 : $advance_amount['adv_amount']);

            $g_exp += $expendi;
            $g_gross += $e_gross_amount;
            $g_salary += ($total_ctc + $total_ot_hrs_amount + $f_orb) - $f_adv;
            $g_ctc += $total_ctc;
            $g_ot += $total_ot_hrs_amount;
            $g_advance += $f_adv;
            $g_extra += $extra_working_amount;
            $g_orb += $f_orb;
            $g_inc += $increment_amount;

            // Set Excel values
            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $i, $j);
            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $i, $list_employee_1['name']);
            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $i, $list_employee_1['emp_code']);
            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $i, $list_employee_1['gross']);
            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $i, round($per_day_gross, 2));
            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $i, $numberof_days);
            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $i, $total_working_days);
            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $i, $lop);
            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $i, $extra_days);
            $objPHPExcel->getActiveSheet()->SetCellValue('J' . $i, $e_gross_amount);
            $objPHPExcel->getActiveSheet()->SetCellValue('K' . $i, $basic);
            $objPHPExcel->getActiveSheet()->SetCellValue('L' . $i, round($employee_pf));
            $objPHPExcel->getActiveSheet()->SetCellValue('M' . $i, round($employer_pf));
            $objPHPExcel->getActiveSheet()->SetCellValue('N' . $i, round($employee_esi));
            $objPHPExcel->getActiveSheet()->SetCellValue('O' . $i, round($employer_esi));
            $objPHPExcel->getActiveSheet()->SetCellValue('P' . $i, $total_pf);
            $objPHPExcel->getActiveSheet()->SetCellValue('Q' . $i, $total_esi);
            $objPHPExcel->getActiveSheet()->SetCellValue('R' . $i, $take_home);
            $objPHPExcel->getActiveSheet()->SetCellValue('S' . $i, $extra_working_amount);
            $objPHPExcel->getActiveSheet()->SetCellValue('T' . $i, $advance_amount['adv_amount']);
            $objPHPExcel->getActiveSheet()->SetCellValue('U' . $i, $total_ot_hrs_amount);
            $objPHPExcel->getActiveSheet()->SetCellValue('V' . $i, $total_ot_hrs);
            $objPHPExcel->getActiveSheet()->SetCellValue('W' . $i, $f_orb);
            $objPHPExcel->getActiveSheet()->SetCellValue('X' . $i, $increment_amount);
            $objPHPExcel->getActiveSheet()->SetCellValue('Y' . $i, ($total_ctc + $total_ot_hrs_amount + $f_orb + $increment_amount) - $f_adv);
            $objPHPExcel->getActiveSheet()->SetCellValue('Z' . $i, ($expendi + $f_orb + $increment_amount));

            $j++;
            $i++;
        }

    endforeach;

    // Totals row
    $last_row = $objPHPExcel->getActiveSheet()->getHighestRow() + 1;

    $objPHPExcel->getActiveSheet()->getStyle('A' . $last_row . ':Z' . $last_row)->applyFromArray(
        array(
            'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => 'fbbc05')
            )
        )
    );

    $objPHPExcel->getActiveSheet()->SetCellValue('A' . $last_row, "Total");
    $objPHPExcel->getActiveSheet()->mergeCells('A' . $last_row . ':I' . $last_row);
    $objPHPExcel->getActiveSheet()->getStyle('A' . $last_row . ':I' . $last_row)->applyFromArray($style);

    $objPHPExcel->getActiveSheet()->SetCellValue('J' . $last_row, $g_gross);
    $objPHPExcel->getActiveSheet()->SetCellValue('K' . $last_row, '');
    $objPHPExcel->getActiveSheet()->SetCellValue('L' . $last_row, '');
    $objPHPExcel->getActiveSheet()->SetCellValue('M' . $last_row, '');
    $objPHPExcel->getActiveSheet()->SetCellValue('N' . $last_row, '');
    $objPHPExcel->getActiveSheet()->SetCellValue('O' . $last_row, '');
    $objPHPExcel->getActiveSheet()->SetCellValue('P' . $last_row, '');
    $objPHPExcel->getActiveSheet()->SetCellValue('Q' . $last_row, '');
    $objPHPExcel->getActiveSheet()->SetCellValue('R' . $last_row, $g_ctc);
    $objPHPExcel->getActiveSheet()->SetCellValue('S' . $last_row, $g_extra);
    $objPHPExcel->getActiveSheet()->SetCellValue('T' . $last_row, $g_advance);
    $objPHPExcel->getActiveSheet()->SetCellValue('U' . $last_row, $g_ot);
    $objPHPExcel->getActiveSheet()->SetCellValue('V' . $last_row, '');
    $objPHPExcel->getActiveSheet()->SetCellValue('W' . $last_row, $g_orb);
    $objPHPExcel->getActiveSheet()->SetCellValue('X' . $last_row, $g_inc);
    $objPHPExcel->getActiveSheet()->SetCellValue('Y' . $last_row, $g_salary + $g_inc);
    $objPHPExcel->getActiveSheet()->SetCellValue('Z' . $last_row, ($g_exp + $g_orb + $g_inc));

    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="Salary_report_As_on_"' . date('Y-m-d') . '".xlsx"');
    header('Cache-Control: max-age=0');
    $objWriter->save('php://output');
}

	public function update_product()
	{



		//$excel_file=$this->uploadfile('excel_file');

		$file = './assets/Product_Stock_As_on__2023-06-20_.xlsx';

		//load the excel library
		$this->load->library('excel');

		//read file from path
		$objPHPExcel = PHPExcel_IOFactory::load($file);

		//get only the Cell Collection
		$cell_collection = $objPHPExcel->getActiveSheet()->getCellCollection();

		//extract to a PHP readable array format
		foreach ($cell_collection as $cell) {

			$column = $objPHPExcel->getActiveSheet()->getCell($cell)->getColumn();
			$row = $objPHPExcel->getActiveSheet()->getCell($cell)->getRow();
			$data_value = $objPHPExcel->getActiveSheet()->getCell($cell)->getValue();

			//The header will/should be in row 1 only. of course, this can be modified to suit your need.
			/*if ($row == 1) {
			$header[$row][$column] = $data_value;
			} else {
			$arr_data[$row][$column] = $data_value;
			}*/

			if ($row > 1) {
				$arr_data[$row][$column] = $data_value;
			}
		}

		//send the data in an array format
		//$data['header'] = $header;
		$data['values'] = $arr_data;



		foreach ($arr_data as $e_data):

			if (trim($e_data['A']) != "") {


				$this->db->select('t1.sno');
				$this->db->from('product_master as t1');
				$this->db->where(array("t1.pro_name" => trim($e_data['B'])));
				$pro_check = $this->db->get()->row_array();

				if ($pro_check != "") {

					///echo $this->db->last_query().'<br/>';	


					$insert_values = array(
						"price" => round(trim($e_data['C']), 2),

					);
					echo "<pre>" . print_r($pro_check, true) . "</pre>";
					echo "<pre>" . print_r($insert_values, true) . "</pre>";

					$result = $this->crud_operations->updateCommon("product_master", $insert_values, array("sno" => $pro_check['sno']));
				}
			}
		endforeach;
	}

	public function upload_counter_invoice()
    {
        $data = $_POST;

        $excel_file = $this->uploadfile('excel_file');
        $file = './assets/uploads/' . $excel_file;

        log_message('info', 'Starting counter invoice upload. File: ' . $excel_file . ', Site ID: ' . ($data['counter_id'] ?? 'N/A'));

        // Load the Excel library
        $this->load->library('excel');

        // Read the file
        try {
            $objPHPExcel = PHPExcel_IOFactory::load($file);
        } catch (Exception $e) {
            log_message('error', 'Failed to load Excel file: ' . $e->getMessage());
            $this->session->set_flashdata('not', 'Error reading Excel file.');
            redirect_back();
            return;
        }

        // Get the cell collection
        $cell_collection = $objPHPExcel->getActiveSheet()->getCellCollection();

        // Extract data from Excel
        $header = [];
        $arr_data = [];
        foreach ($cell_collection as $cell) {
            $column = $objPHPExcel->getActiveSheet()->getCell($cell)->getColumn();
            $row = $objPHPExcel->getActiveSheet()->getCell($cell)->getRow();
            $data_value = $objPHPExcel->getActiveSheet()->getCell($cell)->getValue();

            if ($row == 2) {
                $header[$row][$column] = $data_value;
            }

            if ($row > 3) {
                $arr_data[$row][$column] = $data_value;
            }
        }

        $data['values'] = $arr_data;
        $row_count = count($arr_data);
        log_message('info', 'Extracted ' . $row_count . ' data rows from Excel.');

        $missing_treatments = [];
        $all_treatments_found = true;

        $bill_fdate = PHPExcel_Style_NumberFormat::toFormattedString($header[2]['H'], PHPExcel_Style_NumberFormat::FORMAT_DATE_YYYYMMDD2);
        $bill_month = date('m', strtotime($this->Admin_modal->date_change_1($bill_fdate)));
        $bill_year = date('Y', strtotime($this->Admin_modal->date_change_1($bill_fdate)));
        $site_id = trim($data['counter_id']);

        log_message('info', 'Bill month: ' . $bill_month . ', Bill year: ' . $bill_year . ', Site ID: ' . $site_id);

        // First, check for missing treatments
        foreach ($arr_data as $e_data) {
            if (trim($e_data['A']) != "") {
                $treatment_desc = trim($e_data['B']);
                $where = array("t1.name" => $treatment_desc);
                $this->db->select("t1.sno");
                $this->db->from("treatments as t1");
                $this->db->where($where);
                $check_data = $this->db->get()->result_array();

                if (count($check_data) == 0) {
                    $missing_treatments[] = $treatment_desc;
                    $all_treatments_found = false;
                    log_message('info', 'Missing treatment: ' . $treatment_desc);
                }
            }
        }

        if (!$all_treatments_found) {
            $unique_missing_treatments = array_unique($missing_treatments);
            $this->session->set_flashdata('missing_treatment_code', $unique_missing_treatments);
            $this->session->set_flashdata('not', 'Some treatments are missing in the database: ' . implode(', ', $unique_missing_treatments));
            log_message('warning', 'Upload aborted due to missing treatments: ' . implode(', ', $unique_missing_treatments));
            redirect_back();
            return;
        }

        log_message('info', 'All treatments found. Proceeding with upload.');

        // Check for existing sales data
        $this->db->where('site_id', $site_id);
        $this->db->where('sales_month', $bill_month);
        $this->db->where('sales_year', $bill_year);
        $existing_sales = $this->db->get('counter_sales')->result_array();
        $existing_count = count($existing_sales);

        if (!empty($existing_sales)) {
            log_message('info', 'Found ' . $existing_count . ' existing records for site ' . $site_id . ', month ' . $bill_month . ', year ' . $bill_year . '. Deleting them.');
            $this->db->where('site_id', $site_id);
            $this->db->where('sales_month', $bill_month);
            $this->db->where('sales_year', $bill_year);
            $this->db->delete('counter_sales');
            log_message('info', 'Deleted ' . $existing_count . ' records.');
        }

        // Insert new sales data
        $inserted_count = 0;
        foreach ($arr_data as $e_data) {
            if (trim($e_data['A']) != "") {
                $treatment_desc = trim($e_data['B']);
                $where = array("t1.name" => $treatment_desc);
                $this->db->select("t1.sno");
                $this->db->from("treatments as t1");
                $this->db->where($where);
                $check_data = $this->db->get()->result_array();

                if (count($check_data) > 0) {
                    $bill_date = PHPExcel_Style_NumberFormat::toFormattedString($e_data['C'], PHPExcel_Style_NumberFormat::FORMAT_DATE_DDMMYYYY);
                    $treat_id = $check_data[0]['sno'];
                    $insert_values = array(
                        "site_id" => $site_id,
                        "treatment_id" => trim($treat_id),
                        "treatment_desc" => $treatment_desc,
                        "treatment_date" => trim($bill_date),
                        "vehicle_model" => trim($e_data['D']),
                        "reg_no" => trim($e_data['E']),
                        "ro_no" => trim($e_data['F']),
                        "advisor_name" => trim($e_data['G']),
                        "amount" => trim($e_data['H']),
                        "sales_month" => trim($bill_month),
                        "sales_year" => trim($bill_year),
                        "created_at" => date('Y-m-d H:i:s'),
                        "created_by" => 2,
                    );

                    if ($this->crud_operations->insertCommon("counter_sales", $insert_values)) {
                        $inserted_count++;
                    } else {
                        log_message('error', 'Failed to insert row: ' . json_encode($insert_values));
                    }
                }
            }
        }

        log_message('info', 'Inserted ' . $inserted_count . ' rows into counter_sales.');

        if ($inserted_count == 0) {
            log_message('warning', 'No rows were inserted. The Excel file may be empty or all rows skipped (e.g., column A empty).');
        }

        $this->session->set_flashdata('not', 'Excel Uploaded Successfully. ' . $inserted_count . ' rows inserted.');
        redirect_back();
    }

	public function lead_report()
    {
        $emp_id = $this->input->get('emp_id');
        $lead_status_id = $this->input->get('lead_status_id');
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');

		$leads = $this->Lead_model->get_leads_excel($emp_id, $lead_status_id, $from_date, $to_date);

		$objPHPExcel = new PHPExcel();
		$objPHPExcel->getProperties()
			->setCreator("BLUEMOON")
			->setTitle("Lead Report")
			->setSubject("Comprehensive Lead Details");

		$sheet = $objPHPExcel->setActiveSheetIndex(0);
		$sheet->setTitle('Lead Report');

		$sheet->setCellValue('A1', 'Lead Master Report')->mergeCells('A1:W1');
		$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);

		$columns = [
			'Lead Number',
			'Company Name',
			'Name',
			'Mobile Number',
			'Email',
			'Contact Person',
			'Designation',
			'City',
			'District',
			'State',
			'Intro By',
			'Assigned To',
			'Source',
			'Notes',
			'Created By',
			'Created At',
			'Latest Log Follow Up Date',
			'Latest Log Notes',
			'Latest Log Status',
			'Latest Log Created By',
			'Latest Log Created At'
		];

		$col = 'A';
		foreach ($columns as $column) {
			$sheet->setCellValue($col . '2', $column);
			$sheet->getStyle($col . '2')->getFont()->setBold(true);
			$col++;
		}

		$row = 3;
		foreach ($leads as $lead) {
			$col = 'A';
			$sheet->setCellValue($col++ . $row, $lead['lead_no']);
			$sheet->setCellValue($col++ . $row, $lead['company_name']);
			$sheet->setCellValue($col++ . $row, $lead['lead_name']);
			$sheet->setCellValue($col++ . $row, $lead['mobile_number']);
			$sheet->setCellValue($col++ . $row, $lead['email']);
			$sheet->setCellValue($col++ . $row, $lead['contact_person']);
			$sheet->setCellValue($col++ . $row, $lead['designation']);
			$sheet->setCellValue($col++ . $row, $lead['city_name']);
			$sheet->setCellValue($col++ . $row, $lead['district_name']);
			$sheet->setCellValue($col++ . $row, $lead['state_name']);
			$sheet->setCellValue($col++ . $row, $lead['intro_by_name']);
			$sheet->setCellValue($col++ . $row, $lead['assigned_to_name']);
			$sheet->setCellValue($col++ . $row, $lead['source_name']);
			$sheet->setCellValue($col++ . $row, $lead['notes']);
			$sheet->setCellValue($col++ . $row, $lead['created_by_name']);
			$sheet->setCellValue($col++ . $row, $lead['created_at']);
			$sheet->setCellValue($col++ . $row, $lead['log_follow_up_date']);
			$sheet->setCellValue($col++ . $row, $lead['log_notes']);
			$sheet->setCellValue($col++ . $row, $lead['lead_status_name']);
			$sheet->setCellValue($col++ . $row, $lead['log_created_by_name']);
			$sheet->setCellValue($col++ . $row, $lead['log_created_at']);
			$row++;
		}

		foreach (range('A', $col) as $columnID) {
			$sheet->getColumnDimension($columnID)->setAutoSize(true);
		}

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="Lead_Report_' . date('Y-m-d') . '.xlsx"');
		header('Cache-Control: max-age=0');

		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('php://output');
		exit;
	}

	public function upload_treatments()
	{
		$data = $_POST;

		$excel_file = $this->uploadfile('excel_file');
		$file = './assets/uploads/' . $excel_file;

		$this->load->library('excel');

		try {
			$objPHPExcel = PHPExcel_IOFactory::load($file);
			$worksheet = $objPHPExcel->getActiveSheet();

			$existing_treatments = [];
			$new_treatments = [];

			$highestRow = $worksheet->getHighestRow();
			for ($row = 2; $row <= $highestRow; $row++) {
				$treatment_name = trim($worksheet->getCell('B' . $row)->getValue());

				if (empty($treatment_name)) {
					continue;
				}

				$existing_treatment = $this->db->select('name')
					->from('treatments')
					->where('name', $treatment_name)
					->get()
					->row();

				if (!$existing_treatment) {
					$insert_data = [
						'name' => $treatment_name,
						'category' => 1,
						'created_at' => date('Y-m-d H:i:s'),
					];

					$this->crud_operations->insertCommon('treatments', $insert_data);
					$new_treatments[] = $treatment_name;
				} else {
					$existing_treatments[] = $treatment_name;
				}
			}

			$this->session->set_flashdata('not', 'New treatments added successfully. ');
		} catch (Exception $e) {
			$this->session->set_flashdata('error', 'Error processing Excel file: ' . $e->getMessage());
		}

		redirect_back();
	}

	public function export_employees()
	{
		$list_employees = $this->Admin_modal->get_active_employees();

		$objPHPExcel = new PHPExcel();
		$objPHPExcel->getProperties()->setCreator("Vignesh")
			->setLastModifiedBy("Intellixent")
			->setTitle("Employee Details")
			->setSubject("Employee Data Export");
		$objPHPExcel->setActiveSheetIndex(0);

		$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'BLUEMOON EMPLOYEE DETAILS');
		$objPHPExcel->getActiveSheet()->mergeCells('A1:J1');

		$titleStyle = [
			'alignment' => [
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
			],
			'font' => [
				'bold' => true,
				'size' => 14
			]
		];
		$objPHPExcel->getActiveSheet()->getStyle('A1:J1')->applyFromArray($titleStyle);

		$headerStyle = [
			'font' => [
				'bold' => true
			],
			'fill' => [
				'type' => PHPExcel_Style_Fill::FILL_SOLID,
				'color' => ['rgb' => '00BFFF']
			],
			'borders' => [
				'allborders' => [
					'style' => PHPExcel_Style_Border::BORDER_THIN
				]
			]
		];

		$headers = ['S.no', 'Date Of Joining', 'Emp.Code', 'Designation', 'Name', 'PF Number', 'ESI Number', 'Account Number', 'Bank Name', 'IFSC Code'];
		$col = 'A';
		foreach ($headers as $header) {
			$objPHPExcel->getActiveSheet()->SetCellValue($col . '2', $header);
			$objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
			$col++;
		}

		$objPHPExcel->getActiveSheet()->getStyle('A2:J2')->applyFromArray($headerStyle);

		$i = 3;
		$j = 1;
		foreach ($list_employees as $employee) {
			$objPHPExcel->getActiveSheet()->SetCellValue('A' . $i, $j);
			$objPHPExcel->getActiveSheet()->SetCellValue('B' . $i, $employee['doj']);
			$objPHPExcel->getActiveSheet()->SetCellValue('C' . $i, $employee['emp_code']);
			$objPHPExcel->getActiveSheet()->SetCellValue('D' . $i, $employee['designation_name']);
			$objPHPExcel->getActiveSheet()->SetCellValue('E' . $i, $employee['name']);
			$objPHPExcel->getActiveSheet()->SetCellValue('F' . $i, $employee['uan']);
			$objPHPExcel->getActiveSheet()->SetCellValue('G' . $i, $employee['esic']);
			$objPHPExcel->getActiveSheet()->SetCellValue('H' . $i, $employee['acc_no']);
			$objPHPExcel->getActiveSheet()->SetCellValue('I' . $i, $employee['bank_name']);
			$objPHPExcel->getActiveSheet()->SetCellValue('J' . $i, $employee['ifsc_code']);
			$i++;
			$j++;
		}

		$dataStyle = [
			'borders' => [
				'allborders' => [
					'style' => PHPExcel_Style_Border::BORDER_THIN
				]
			]
		];
		$objPHPExcel->getActiveSheet()->getStyle('A3:J' . $i)->applyFromArray($dataStyle);

		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="BLUEMOON_Employee_Details_' . date('Y-m-d') . '.xlsx"');
		header('Cache-Control: max-age=0');
		$objWriter->save('php://output');
	}


	private function uploadfile($name)
	{
		$config['upload_path']          = './assets/uploads';
		$config['allowed_types']        = '*';
		$this->load->library('upload', $config);
		$this->upload->do_upload($name);

		$data = $this->upload->data();

		return $data['file_name'];
	}

	public function counter_incentive()
{
    $month = $this->input->get('month');
    $year = $this->input->get('year');
    $site_id = $this->input->get('site_id');

    $this->load->model('counter_incentive_model');
    $data = $this->counter_incentive_model->generate_incentive_report($month, $year, $site_id);

    require_once APPPATH . 'third_party/PHPExcel.php';
    $excel = new PHPExcel();

    $excel->getProperties()
        ->setCreator("Counter Incentive Report")
        ->setTitle("Counter Incentive Report");

    $sheet = $excel->setActiveSheetIndex(0);

    $advisor_total = 0;
    foreach ($data['report_data'] as $row) {
        $advisor_total += $row['total_incentive'];
    }

    $dept_cat1_total = 0;
    foreach ($data['department_wise_category1'] as $row) {
        $dept_cat1_total += $row['total_incentive'];
    }

    $dept_cat2_total = 0;
    foreach ($data['department_wise_category2'] as $row) {
        $dept_cat2_total += $row['total_incentive'];
    }

    $grand_total = $advisor_total + $dept_cat1_total + $dept_cat2_total;

    $sheet->setCellValue('A1', 'Counter Incentive Report');
    $sheet->getStyle("A1")->getFont()->setBold(true);
    $sheet->setCellValue('A2', 'Site: ' . $data['site_name'] . ' | Total Incentive Amount: ' . number_format($grand_total, 2));
    $sheet->getStyle("A2")->getFont()->setBold(true);
    $row = 4;

    // Service Advisor Incentives
    $sheet->setCellValue('A' . $row, 'Service Advisor Incentives');
    $sheet->getStyle("A$row")->getFont()->setBold(true);
    $row++;
    $sheet
        ->setCellValue('A' . $row, 'Advisor Name')
        ->setCellValue('B' . $row, 'Treatment Count')
        ->setCellValue('C' . $row, 'Total Incentive');
    $sheet->getStyle("A$row:C$row")->getFont()->setBold(true);
    $row++;

    if (!empty($data['report_data'])) {
        foreach ($data['report_data'] as $report) {
            $treatmentCount = ($report['category1_count'] ?? 0) + ($report['category2_count'] ?? 0);

            $sheet
                ->setCellValue('A' . $row, $report['advisor_name'])
                ->setCellValue('B' . $row, $treatmentCount)
                ->setCellValue('C' . $row, $report['total_incentive']);
            $row++;
        }
    } else {
        $sheet->setCellValue('A' . $row, 'No advisor data available');
        $row++;
    }

    $row++;
    $sheet->setCellValue('A' . $row, 'Advisor Treatment Breakdown');
    $sheet->getStyle("A$row")->getFont()->setBold(true);
    $row++;

    if (!empty($data['treatment_breakdown_data'])) {
        $last_advisor = null;

        foreach ($data['treatment_breakdown_data'] as $index => $entry) {
            if ($last_advisor !== $entry['advisor_name']) {
                $sheet->setCellValue('A' . $row, $entry['advisor_name']);
                $sheet->getStyle('A' . $row)->getFont()->setBold(true);
                $row++;

                $sheet
                    ->setCellValue('A' . $row, 'Treatment Name')
                    ->setCellValue('B' . $row, 'Category')
                    ->setCellValue('C' . $row, 'Treatment Count')
                    ->setCellValue('D' . $row, 'Incentive');
                $sheet->getStyle("A$row:D$row")->getFont()->setBold(true);
                $row++;

                $last_advisor = $entry['advisor_name'];
            }

            $sheet
                ->setCellValue('A' . $row, $entry['treatment_name'])
                ->setCellValue('B' . $row, $entry['category'] == 1 ? 'VAS' : 'Additives')
                ->setCellValue('C' . $row, $entry['count'])
                ->setCellValue('D' . $row, number_format($entry['incentive'], 2));
            $row++;

            $next_entry = $data['treatment_breakdown_data'][$index + 1] ?? null;
            if (!$next_entry || $next_entry['advisor_name'] !== $last_advisor) {
                $row++;
            }
        }
    } else {
        $sheet->setCellValue('A' . $row, 'No treatment breakdown data available');
        $row++;
    }

    // Department Incentives VAS
    $row++;
    $sheet->setCellValue('A' . $row, 'Department Incentives For VAS');
    $sheet->getStyle("A$row")->getFont()->setBold(true);
    $row++;
    $sheet
        ->setCellValue('A' . $row, 'Department Name')
        ->setCellValue('B' . $row, 'Treatment Count')
        ->setCellValue('C' . $row, 'Percentage')
        ->setCellValue('D' . $row, 'Total Incentive Amount');
    $sheet->getStyle("A$row:D$row")->getFont()->setBold(true);
    $row++;

    if (!empty($data['department_wise_category1'])) {
        foreach ($data['department_wise_category1'] as $dept) {
            $sheet
                ->setCellValue('A' . $row, $dept['department'])
                ->setCellValue('B' . $row, $dept['treatment_count'])
                ->setCellValue('C' . $row, $dept['percentage'] . '%')
                ->setCellValue('D' . $row, $dept['total_incentive']);
            $row++;
        }
    } else {
        $sheet->setCellValue('A' . $row, 'No VAS data available');
        $row++;
    }

    // Department Incentives Additives
    $row++;
    $sheet->setCellValue('A' . $row, 'Department Incentives For Additives');
    $sheet->getStyle("A$row")->getFont()->setBold(true);
    $row++;
    $sheet
        ->setCellValue('A' . $row, 'Department Name')
        ->setCellValue('B' . $row, 'Treatment Count')
        ->setCellValue('C' . $row, 'Percentage')
        ->setCellValue('D' . $row, 'Total Incentive Amount');
    $sheet->getStyle("A$row:D$row")->getFont()->setBold(true);
    $row++;

    if (!empty($data['department_wise_category2'])) {
        foreach ($data['department_wise_category2'] as $dept) {
            $sheet
                ->setCellValue('A' . $row, $dept['department'])
                ->setCellValue('B' . $row, $dept['treatment_count'])
                ->setCellValue('C' . $row, $dept['percentage'] . '%')
                ->setCellValue('D' . $row, $dept['total_incentive']);
            $row++;
        }
    } else {
        $sheet->setCellValue('A' . $row, 'No Additives data available');
        $row++;
    }

    // =========================
    // ✅ Incentive Summary Section
    // =========================
    $row++;
    $sheet->setCellValue('A' . $row, 'Incentive Summary');
    $sheet->getStyle("A$row")->getFont()->setBold(true);
    $row++;

    $sheet
        ->setCellValue('A' . $row, 'Department')
        ->setCellValue('B' . $row, 'Total Incentive');
    $sheet->getStyle("A$row:B$row")->getFont()->setBold(true);
    $row++;

    // Calculate department totals (VAS + Additives)
    $department_totals = [];

    foreach ($data['department_wise_category1'] as $dept) {
        $d = strtoupper($dept['department']);
        if (!isset($department_totals[$d])) {
            $department_totals[$d] = 0;
        }
        $department_totals[$d] += $dept['total_incentive'];
    }

    foreach ($data['department_wise_category2'] as $dept) {
        $d = strtoupper($dept['department']);
        if (!isset($department_totals[$d])) {
            $department_totals[$d] = 0;
        }
        $department_totals[$d] += $dept['total_incentive'];
    }

    // Add SM (Advisor total)
    $department_totals['SM'] = isset($department_totals['SM'])
        ? $department_totals['SM'] + $advisor_total
        : $advisor_total;

    // Grand total
    $summary_grand_total = array_sum($department_totals);

    foreach ($department_totals as $dept => $amount) {
        $sheet
            ->setCellValue('A' . $row, $dept)
            ->setCellValue('B' . $row, number_format($amount, 2));
        $row++;
    }

    $sheet
        ->setCellValue('A' . $row, 'Grand Total')
        ->setCellValue('B' . $row, number_format($summary_grand_total, 2));
    $sheet->getStyle("A$row:B$row")->getFont()->setBold(true);

    // =========================
    // Output file
    // =========================
    $filename = 'Counter_Incentive_Report_' . $data['site_name'] . '_' . $month . '_' . $year . '.xlsx';
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment;filename=\"$filename\"");
    header('Cache-Control: max-age=0');

    $writer = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
    $writer->save('php://output');
    exit;
}

	public function daily_counter_sale()
	{
		$date = $this->input->get('date');
		$site_id = $this->input->get('site_id');

		$this->load->model('Counter_sales_model');
		$data = $this->Counter_sales_model->get_daily_counter_reports($date, $site_id);

		require_once APPPATH . 'third_party/PHPExcel.php';
		$excel = new PHPExcel();

		$excel->getProperties()
			->setCreator("Daily Counter Sale Report")
			->setTitle("Daily Counter Sale Report");

		$sheet = $excel->setActiveSheetIndex(0);

		$sheet->setCellValue('A1', 'Daily Counter Sale Report');
		$sheet->setCellValue('A2', 'Site: ' . $data['site_name']);
		$sheet->setCellValue('A3', 'Date: ' . $data['date']);
		$sheet->getStyle("A1:A3")->getFont()->setBold(true);

		$row = 5;
		$sheet
			->setCellValue('A' . $row, 'S.No')
			->setCellValue('B' . $row, 'Treatment Name')
			->setCellValue('C' . $row, 'Treatment Category')
			->setCellValue('D' . $row, 'Nos')
			->setCellValue('E' . $row, 'Amount');

		$sheet->getStyle("A$row:E$row")->getFont()->setBold(true);
		$row++;

		$sno = 1;
		if (!empty($data['daily_counter_data_reports'])) {
			foreach ($data['daily_counter_data_reports'] as $report) {
				$sheet
					->setCellValue('A' . $row, $sno)
					->setCellValue('B' . $row, $report['treatment_name'])
					->setCellValue('C' . $row, $report['treatment_category_name'])
					->setCellValue('D' . $row, $report['total_nos'])
					->setCellValue('E' . $row, $report['total_amount']);
				$row++;
				$sno++;
			}

			$sheet
				->setCellValue('C' . $row, 'Total')
				->setCellValue('D' . $row, $data['total_nos'])
				->setCellValue('E' . $row, $data['total_amount']);
			$sheet->getStyle("C$row:E$row")->getFont()->setBold(true);
		} else {
			$sheet->setCellValue('A' . $row, 'No daily counter sale data available');
		}

		$filename = 'Daily_Counter_Sale_Report_' . $data['site_name'] . '_' . $date . '.xlsx';
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header("Content-Disposition: attachment;filename=\"$filename\"");
		header('Cache-Control: max-age=0');

		$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
		$writer->save('php://output');
		exit;
	}

public function combined_counter_sale()
{
    $from_date = $this->input->get('from_date');
    $to_date = $this->input->get('to_date');
    $site_id = $this->input->get('site_id');

    $this->load->model('Counter_sales_model');
    $data = $this->Counter_sales_model->get_combined_counter_reports($from_date, $to_date, $site_id);

    require_once APPPATH . 'third_party/PHPExcel.php';
    $excel = new PHPExcel();

    $excel->getProperties()
        ->setCreator("Combined Counter Sale Report")
        ->setTitle("Combined Counter Sale Report");

    $sheet = $excel->setActiveSheetIndex(0);

    // Header Information with merged cells - CENTERED
    $sheet->setCellValue('A1', 'Combined Counter Sale Report');
    $sheet->mergeCells('A1:E1');
    $sheet->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    
    $sheet->setCellValue('A2', 'Site: ' . $data['site_name']);
    $sheet->mergeCells('A2:E2');
    $sheet->getStyle('A2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    
    $sheet->setCellValue('A3', 'Date Range: ' . date('d-m-Y', strtotime($from_date)) . ' to ' . date('d-m-Y', strtotime($to_date)));
    $sheet->mergeCells('A3:E3');
    $sheet->getStyle('A3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    
    $sheet->getStyle("A1:A3")->getFont()->setBold(true);
    $sheet->getStyle("A1")->getFont()->setSize(14);

    // Column Headers
    $row = 5;
    $sheet
        ->setCellValue('A' . $row, 'S.No')
        ->setCellValue('B' . $row, 'Treatment Name')
        ->setCellValue('C' . $row, 'Treatment Category')
        ->setCellValue('D' . $row, 'Total Quantity')
        ->setCellValue('E' . $row, 'Total Amount');

    $sheet->getStyle("A$row:E$row")->getFont()->setBold(true);
    $sheet->getStyle("A$row:E$row")->getFill()
        ->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
        ->getStartColor()->setRGB('4472C4');
    $sheet->getStyle("A$row:E$row")->getFont()->getColor()->setRGB('FFFFFF');
    $sheet->getStyle("A$row:E$row")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    
    $row++;

    // Data Rows
    $sno = 1;
    $grand_total_nos = 0;
    $grand_total_amount = 0;

    if (!empty($data['combined_reports'])) {
        foreach ($data['combined_reports'] as $report) {
            $sheet
                ->setCellValue('A' . $row, $sno)
                ->setCellValue('B' . $row, $report['treatment_name'])
                ->setCellValue('C' . $row, $report['treatment_category_name'])
                ->setCellValue('D' . $row, number_format($report['total_nos'], 2))
                ->setCellValue('E' . $row, number_format($report['total_amount'], 2));
            
            // Center align S.No
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            // Align numbers to the right
            $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            
            $grand_total_nos += $report['total_nos'];
            $grand_total_amount += $report['total_amount'];
            
            $row++;
            $sno++;
        }

        // Grand Total Row
        $sheet->setCellValue('C' . $row, 'GRAND TOTAL');
        $sheet->setCellValue('D' . $row, number_format($grand_total_nos, 2));
        $sheet->setCellValue('E' . $row, number_format($grand_total_amount, 2));
        
        $sheet->getStyle("C$row:E$row")->getFont()->setBold(true);
        $sheet->getStyle("C$row:E$row")->getFill()
            ->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
            ->getStartColor()->setRGB('E7E6E6');
        $sheet->getStyle('C' . $row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
    } else {
        $sheet->setCellValue('A' . $row, 'No sales data available for the selected date range');
        $sheet->mergeCells("A$row:E$row");
        $sheet->getStyle("A$row")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    }

    // Set column widths
    $sheet->getColumnDimension('A')->setWidth(8);
    $sheet->getColumnDimension('B')->setWidth(30);
    $sheet->getColumnDimension('C')->setWidth(30);
    $sheet->getColumnDimension('D')->setWidth(18);
    $sheet->getColumnDimension('E')->setWidth(18);

    // Add borders to data
    if (!empty($data['combined_reports'])) {
        $styleArray = array(
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                )
            )
        );
        $sheet->getStyle('A5:E' . $row)->applyFromArray($styleArray);
    }

    $filename = 'Combined_Counter_Sale_Report_' . $data['site_name'] . '_' . date('d-m-Y', strtotime($from_date)) . '_to_' . date('d-m-Y', strtotime($to_date)) . '.xlsx';
    
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment;filename=\"$filename\"");
    header('Cache-Control: max-age=0');

    $writer = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
    $writer->save('php://output');
    exit;
}

	public function treatment()
{
    // Get all treatments with category (if needed)
    $this->db->select('t1.sno, t1.name, t1.status, t1.created_at, 
                       (SELECT name FROM treatments_category WHERE sno = t1.category) as category_name');
    $this->db->from('treatments as t1');
    $treatments = $this->db->get()->result_array();

    // Load PHPExcel
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->getProperties()->setCreator("Vignesh");
    $objPHPExcel->getProperties()->setLastModifiedBy("Intellixent");
    $objPHPExcel->getProperties()->setTitle("Treatments Report");
    $objPHPExcel->getProperties()->setSubject("Treatments Report");
    $objPHPExcel->setActiveSheetIndex(0);

    // Title Row
    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'All Treatments');
    $objPHPExcel->getActiveSheet()->mergeCells('A1:C1');
    $style = array(
        'alignment' => array(
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        ),
        'font' => array(
            'bold' => true,
            'size' => 14
        )
    );
    $objPHPExcel->getActiveSheet()->getStyle("A1:C1")->applyFromArray($style);

    // Header Row
    $objPHPExcel->getActiveSheet()->SetCellValue('A3', 'S.No');
    $objPHPExcel->getActiveSheet()->SetCellValue('B3', 'Treatment Name');
    $objPHPExcel->getActiveSheet()->SetCellValue('C3', 'Category');

    // Apply bold style for header
    $objPHPExcel->getActiveSheet()->getStyle("A3:C3")->applyFromArray([
        'font' => ['bold' => true],
        'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER],
        'borders' => [
            'allborders' => ['style' => PHPExcel_Style_Border::BORDER_THIN]
        ]
    ]);

    // Data Rows
    $i = 4;
    $j = 1;
    foreach ($treatments as $row) {
        $objPHPExcel->getActiveSheet()->SetCellValue('A' . $i, $j);
        $objPHPExcel->getActiveSheet()->SetCellValue('B' . $i, $row['name']);
        $objPHPExcel->getActiveSheet()->SetCellValue('C' . $i, $row['category_name']);
        $i++;
        $j++;
    }

    // Auto-size columns
    foreach (range('A', 'C') as $col) {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
    }

    // Output Excel file
    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="Treatments_' . date('Y-m-d') . '.xlsx"');
    header('Cache-Control: max-age=0');
    $objWriter->save('php://output');
}

public function incentive_excel()
{
    $data = $_GET;
    $site_id = isset($data['site_id']) ? $data['site_id'] : null;
    $month = isset($data['month']) ? $data['month'] : null;
    $year = isset($data['year']) ? $data['year'] : null;

    // Load the model and get data using the same method as the report
    $this->load->model('Incentive_model');
    $raw_reports = $this->Incentive_model->incentive_report_details($month, $year, $site_id);

    // Calculate incentive values (same logic as incentive_report)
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

    // Create new PHPExcel object
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->getProperties()->setCreator("Incentive System");
    $objPHPExcel->getProperties()->setLastModifiedBy("System");
    $objPHPExcel->getProperties()->setTitle("Incentive Report");
    $objPHPExcel->getProperties()->setSubject("Incentive Report");
    $objPHPExcel->setActiveSheetIndex(0);

    // Set title - only "Incentive Report"
    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Incentive Report');
    $objPHPExcel->getActiveSheet()->mergeCells('A1:G1');

    $style = array(
        'alignment' => array(
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        ),
        'font' => array(
            'bold' => true,
            'size' => 14
        )
    );
    $objPHPExcel->getActiveSheet()->getStyle("A1:G1")->applyFromArray($style);

    // Set headers (matching the table view)
    $objPHPExcel->getActiveSheet()->SetCellValue('A2', '#');
    $objPHPExcel->getActiveSheet()->SetCellValue('B2', 'Site Name');
    $objPHPExcel->getActiveSheet()->SetCellValue('C2', 'Employee Name');
    $objPHPExcel->getActiveSheet()->SetCellValue('D2', 'Total Amount');
    $objPHPExcel->getActiveSheet()->SetCellValue('E2', 'Target Amount');
    $objPHPExcel->getActiveSheet()->SetCellValue('F2', 'Attained Target');
    $objPHPExcel->getActiveSheet()->SetCellValue('G2', 'Incentive Value');

    // Header styling
    $headerStyle = array(
        'font' => array('bold' => true),
        'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER),
        'fill' => array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => 'E6E6FA')
        ),
        'borders' => array(
            'allborders' => array(
                'style' => PHPExcel_Style_Border::BORDER_THIN
            )
        )
    );
    $objPHPExcel->getActiveSheet()->getStyle('A2:G2')->applyFromArray($headerStyle);

    // Fill data
    $row = 3;
    $i = 1;
    foreach ($calculated_reports as $report) {
        $objPHPExcel->getActiveSheet()->SetCellValue('A' . $row, $i);
        $objPHPExcel->getActiveSheet()->SetCellValue('B' . $row, $report['site_name']);
        $objPHPExcel->getActiveSheet()->SetCellValue('C' . $row, $report['emp_name']);
        $objPHPExcel->getActiveSheet()->SetCellValue('D' . $row, number_format($report['total_amount'], 2));
        $objPHPExcel->getActiveSheet()->SetCellValue('E' . $row, number_format($report['target_amount'], 2));
        $objPHPExcel->getActiveSheet()->SetCellValue('F' . $row, number_format($report['attained_target'], 2) . '%');
        $objPHPExcel->getActiveSheet()->SetCellValue('G' . $row, number_format($report['incentive_value'], 2));

        // Add borders to data rows
        $objPHPExcel->getActiveSheet()->getStyle('A' . $row . ':G' . $row)->applyFromArray(array(
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                )
            )
        ));

        $i++;
        $row++;
    }

    // Auto-size columns
    foreach (range('A', 'G') as $columnID) {
        $objPHPExcel->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
    }

    // Create filename with filters
    $filename = "Incentive_Report";
    if ($month && $year) {
        $months = [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
        ];
        $filename .= "_" . $months[$month] . "_" . $year;
    }
    if ($site_id) {
        $filename .= "_Site_" . $site_id;
    }
    $filename .= "_" . date('Y-m-d') . ".xlsx";

    // Output Excel file
    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
    $objWriter->save('php://output');
}
public function office_expense()
{
    $data = $_GET;

    // Date filters
    $filter['from_date'] = isset($data['from_date']) ? $data['from_date'] : date('Y-m-d');
    $filter['to_date']   = isset($data['to_date']) ? $data['to_date'] : date('Y-m-d');

    // Category filter
    if (isset($data['category']) && $data['category'] !== '') {
        $filter['category'] = explode(',', $data['category']);
    }

    $list_expenses = $this->Office_model->list_expenses($filter);

    $objPHPExcel = new PHPExcel();
    $objPHPExcel->getProperties()->setCreator("Vignesh");
    $objPHPExcel->getProperties()->setLastModifiedBy("Intellixent");
    $objPHPExcel->getProperties()->setTitle("Office Expense Report");
    $objPHPExcel->getProperties()->setSubject("Office Expense Report");
    $objPHPExcel->setActiveSheetIndex(0);

    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Office Expense Report');
    $objPHPExcel->getActiveSheet()->mergeCells('A1:G1');

    $style = array(
        'alignment' => array(
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        )
    );

    $objPHPExcel->getActiveSheet()->getStyle("A1:G1")->applyFromArray($style);

    // Format dates in header
    $from_date_formatted = date('d-m-Y', strtotime($filter['from_date']));
    $to_date_formatted = date('d-m-Y', strtotime($filter['to_date']));
    
    $objPHPExcel->getActiveSheet()->SetCellValue('A2', 'Period of  - ' . $from_date_formatted . ' / ' . $to_date_formatted);
    $objPHPExcel->getActiveSheet()->mergeCells('A2:G2');
    $objPHPExcel->getActiveSheet()->getStyle("A2:G2")->applyFromArray($style);
    
    $objPHPExcel->getActiveSheet()->SetCellValue('A3', 'Sl.no');
    $objPHPExcel->getActiveSheet()->SetCellValue('B3', 'Expense Name');
    $objPHPExcel->getActiveSheet()->SetCellValue('C3', 'Amount');
    $objPHPExcel->getActiveSheet()->SetCellValue('D3', 'Date');
    $objPHPExcel->getActiveSheet()->SetCellValue('E3', 'Description');
    $objPHPExcel->getActiveSheet()->SetCellValue('F3', 'Category');
    $objPHPExcel->getActiveSheet()->SetCellValue('G3', 'Attachment');

    $i = 4;
    $j = 1;
    $exp_total_amount = 0;

    foreach ($list_expenses as $list_expense):
        $exp_total_amount += $list_expense['expense_amount'];

        // Format the date
        $expense_date = date('d-m-Y', strtotime($list_expense['date']));

        $objPHPExcel->getActiveSheet()->SetCellValue('A' . $i, $j);
        $objPHPExcel->getActiveSheet()->SetCellValue('B' . $i, $list_expense['expense_name']);
        $objPHPExcel->getActiveSheet()->SetCellValue('C' . $i, $list_expense['expense_amount']);
        $objPHPExcel->getActiveSheet()->SetCellValue('D' . $i, $expense_date);
        $objPHPExcel->getActiveSheet()->SetCellValue('E' . $i, $list_expense['expense_description']);
        $objPHPExcel->getActiveSheet()->SetCellValue('F' . $i, $list_expense['cat_name']);
        $objPHPExcel->getActiveSheet()->SetCellValue('G' . $i, $list_expense['attachment'] != "" ? "Yes" : "No");

        $j++;
        $i++;
    endforeach;

    $last_row = $objPHPExcel->getActiveSheet()->getHighestRow() + 1;

    $objPHPExcel->getActiveSheet()->getStyle('A' . $last_row . ':G' . $last_row)->applyFromArray(
        array(
            'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => 'fbbc05')
            )
        )
    );

    $objPHPExcel->getActiveSheet()->SetCellValue('A' . $last_row, "Total Amount");
    $objPHPExcel->getActiveSheet()->SetCellValue('C' . $last_row, $exp_total_amount);

    $objPHPExcel->getActiveSheet()->mergeCells('A' . $last_row . ':B' . $last_row);
    $objPHPExcel->getActiveSheet()->getStyle('A' . $last_row . ':B' . $last_row)->applyFromArray($style);

    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="Office_Expense_Report_' . date('d-m-Y') . '.xlsx"');
    header('Cache-Control: max-age=0');
    $objWriter->save('php://output');
}

public function download_salary_excel($generation_id)
{
    if ($this->session->userdata('role') != 'admin') {
        redirect(base_url(), 'refresh');
    }

    // Get generation details
    $this->db->where('id', $generation_id);
    $generation = $this->db->get('generate_salary_master')->row_array();

    if (!$generation) {
        show_404();
        return;
    }

    $month = $generation['month'];
    $year  = $generation['year'];

    $this->db->select('esd.*, e.pf_status, e.emp_code, e.gross_pf_esi,
                       e.bank_name, e.acc_no, e.branch_name, e.ifsc_code');
    $this->db->from('employee_salary_details esd');
    $this->db->join('employee_master e', 'e.emp_id = esd.emp_id', 'left');
    $this->db->where('esd.generation_id', $generation_id);
    $this->db->order_by('esd.emp_id', 'ASC');
    $salary_details = $this->db->get()->result_array();

    $objPHPExcel = new PHPExcel();
    $objPHPExcel->getProperties()->setCreator("BLUEMOON");
    $objPHPExcel->getProperties()->setLastModifiedBy("BLUEMOON");
    $objPHPExcel->getProperties()->setTitle("Salary Report");
    $objPHPExcel->getProperties()->setSubject("Salary Report");
    $objPHPExcel->setActiveSheetIndex(0);

    // Title rows — extended to AD
    $month_name = $this->month_name($month);
    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Salary Report - ALL');
    $objPHPExcel->getActiveSheet()->mergeCells('A1:AD1');

    $style = array(
        'alignment' => array(
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        )
    );

    $objPHPExcel->getActiveSheet()->getStyle("A1:AD1")->applyFromArray($style);

    $objPHPExcel->getActiveSheet()->SetCellValue('A2', 'Period of - ' . $month_name . ' / ' . $year);
    $objPHPExcel->getActiveSheet()->mergeCells('A2:AD2');
    $objPHPExcel->getActiveSheet()->getStyle("A2:AD2")->applyFromArray($style);

    // Headers — A through Z (existing) + AA–AD (new bank detail columns)
    $objPHPExcel->getActiveSheet()->SetCellValue('A3',  'Sl.no');
    $objPHPExcel->getActiveSheet()->SetCellValue('B3',  'Name');
    $objPHPExcel->getActiveSheet()->SetCellValue('C3',  'Emp. Code');
    $objPHPExcel->getActiveSheet()->SetCellValue('D3',  'Gross Salary');
    $objPHPExcel->getActiveSheet()->SetCellValue('E3',  'Per Day Salary');
    $objPHPExcel->getActiveSheet()->SetCellValue('F3',  'Total Days in Month');
    $objPHPExcel->getActiveSheet()->SetCellValue('G3',  'Total Working Days');
    $objPHPExcel->getActiveSheet()->SetCellValue('H3',  'LOP');
    $objPHPExcel->getActiveSheet()->SetCellValue('I3',  'Extra Working');
    $objPHPExcel->getActiveSheet()->SetCellValue('J3',  'Ea. Gross Amount');
    $objPHPExcel->getActiveSheet()->SetCellValue('K3',  'Basic');
    $objPHPExcel->getActiveSheet()->SetCellValue('L3',  'Employee PF');
    $objPHPExcel->getActiveSheet()->SetCellValue('M3',  'Employer PF');
    $objPHPExcel->getActiveSheet()->SetCellValue('N3',  'Employee ESI');
    $objPHPExcel->getActiveSheet()->SetCellValue('O3',  'Employer ESI');
    $objPHPExcel->getActiveSheet()->SetCellValue('P3',  'PF');
    $objPHPExcel->getActiveSheet()->SetCellValue('Q3',  'ESI');
    $objPHPExcel->getActiveSheet()->SetCellValue('R3',  'CTC Amount');
    $objPHPExcel->getActiveSheet()->SetCellValue('S3',  'Extra Amount (Sunday + Holiday)');
    $objPHPExcel->getActiveSheet()->SetCellValue('T3',  'Advance');
    $objPHPExcel->getActiveSheet()->SetCellValue('U3',  'OT Amount');
    $objPHPExcel->getActiveSheet()->SetCellValue('V3',  'OT Hrs');
    $objPHPExcel->getActiveSheet()->SetCellValue('W3',  'ORB');
    $objPHPExcel->getActiveSheet()->SetCellValue('X3',  'Increment');
    $objPHPExcel->getActiveSheet()->SetCellValue('Y3',  'F. Salary');
    $objPHPExcel->getActiveSheet()->SetCellValue('Z3',  'Company Expenditure');
    $objPHPExcel->getActiveSheet()->SetCellValue('AA3', 'Bank Name');
    $objPHPExcel->getActiveSheet()->SetCellValue('AB3', 'Account No');
    $objPHPExcel->getActiveSheet()->SetCellValue('AC3', 'Branch');
    $objPHPExcel->getActiveSheet()->SetCellValue('AD3', 'IFSC Code');

    $i = 4;
    $j = 1;

    $query_date    = $year . '-' . $month . '-01';
    $numberof_days = cal_days_in_month(CAL_GREGORIAN, $month, $year);

    // Totals accumulators
    $g_exp = $g_gross = $g_salary = $g_ctc = $g_ot = $g_advance = $g_extra = $g_orb = $g_inc = 0;

    $salary_settings = $this->Common_modal->get_salary_settings();

    foreach ($salary_details as $detail) {
        $gross        = $detail['gross_salary'];
        $per_day_gross = $gross / $numberof_days;

        if ($detail['pf_status'] == 1) {
            $pf_esi_gross = isset($detail['gross_pf_esi']) ? $detail['gross_pf_esi'] : 0;
            $pf_esi_calc  = $this->Common_modal->calculate_pf_esi($salary_settings, $pf_esi_gross);
            $basic        = $pf_esi_calc['basic'];
            $employee_pf  = $pf_esi_calc['employee_pf'];
            $employer_pf  = $pf_esi_calc['employer_pf'];
            $employee_esi = $pf_esi_calc['employee_esi'];
            $employer_esi = $pf_esi_calc['employer_esi'];
            $total_pf     = round($employee_pf  + $employer_pf);
            $total_esi    = round($employee_esi + $employer_esi);
        } else {
            $employee_pf = $employer_pf = $employee_esi = $employer_esi = $total_pf = $total_esi = 0;
            $basic       = 0;
        }

        // Accumulate totals
        $g_exp     += $detail['company_expenditure'];
        $g_gross   += $detail['ea_gross_amount'];
        $g_salary  += $detail['final_salary'];
        $g_ctc     += $detail['ctc_amount'];
        $g_ot      += $detail['ot_amount'];
        $g_advance += $detail['advance'];
        $g_extra   += $detail['extra_amount'];
        $g_orb     += $detail['orb'];
        $g_inc     += $detail['increment'];

        // Existing columns
        $objPHPExcel->getActiveSheet()->SetCellValue('A' . $i, $j);
        $objPHPExcel->getActiveSheet()->SetCellValue('B' . $i, $detail['name']);
        $objPHPExcel->getActiveSheet()->SetCellValue('C' . $i, $detail['emp_code']);
        $objPHPExcel->getActiveSheet()->SetCellValue('D' . $i, $detail['gross_salary']);
        $objPHPExcel->getActiveSheet()->SetCellValue('E' . $i, round($per_day_gross, 2));
        $objPHPExcel->getActiveSheet()->SetCellValue('F' . $i, $numberof_days);
        $objPHPExcel->getActiveSheet()->SetCellValue('G' . $i, $detail['total_working_days']);
        $objPHPExcel->getActiveSheet()->SetCellValue('H' . $i, $detail['lop']);
        $objPHPExcel->getActiveSheet()->SetCellValue('I' . $i, $detail['extra_working']);
        $objPHPExcel->getActiveSheet()->SetCellValue('J' . $i, $detail['ea_gross_amount']);
        $objPHPExcel->getActiveSheet()->SetCellValue('K' . $i, round($basic, 2));
        $objPHPExcel->getActiveSheet()->SetCellValue('L' . $i, round($employee_pf));
        $objPHPExcel->getActiveSheet()->SetCellValue('M' . $i, round($employer_pf));
        $objPHPExcel->getActiveSheet()->SetCellValue('N' . $i, round($employee_esi));
        $objPHPExcel->getActiveSheet()->SetCellValue('O' . $i, round($employer_esi));
        $objPHPExcel->getActiveSheet()->SetCellValue('P' . $i, $total_pf);
        $objPHPExcel->getActiveSheet()->SetCellValue('Q' . $i, $total_esi);
        $objPHPExcel->getActiveSheet()->SetCellValue('R' . $i, $detail['ctc_amount']);
        $objPHPExcel->getActiveSheet()->SetCellValue('S' . $i, $detail['extra_amount']);
        $objPHPExcel->getActiveSheet()->SetCellValue('T' . $i, $detail['advance']);
        $objPHPExcel->getActiveSheet()->SetCellValue('U' . $i, $detail['ot_amount']);
        $objPHPExcel->getActiveSheet()->SetCellValue('V' . $i, $detail['ot_hours']);
        $objPHPExcel->getActiveSheet()->SetCellValue('W' . $i, $detail['orb']);
        $objPHPExcel->getActiveSheet()->SetCellValue('X' . $i, $detail['increment']);
        $objPHPExcel->getActiveSheet()->SetCellValue('Y' . $i, $detail['final_salary']);
        $objPHPExcel->getActiveSheet()->SetCellValue('Z' . $i, $detail['company_expenditure']);
        $objPHPExcel->getActiveSheet()->SetCellValue('AA' . $i, $detail['bank_name']   ?? '');
        $objPHPExcel->getActiveSheet()->SetCellValue('AB' . $i, $detail['acc_no']      ?? '');
        $objPHPExcel->getActiveSheet()->SetCellValue('AC' . $i, $detail['branch_name'] ?? '');
        $objPHPExcel->getActiveSheet()->SetCellValue('AD' . $i, $detail['ifsc_code']   ?? '');

        // Force account number to be treated as text to preserve leading zeros
        $objPHPExcel->getActiveSheet()->getStyle('AB' . $i)
            ->getNumberFormat()
            ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

        $j++;
        $i++;
    }

    // Totals row
    $last_row = $objPHPExcel->getActiveSheet()->getHighestRow() + 1;

    $objPHPExcel->getActiveSheet()->getStyle('A' . $last_row . ':AD' . $last_row)->applyFromArray(
        array(
            'fill' => array(
                'type'  => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => 'fbbc05')
            )
        )
    );

    $objPHPExcel->getActiveSheet()->SetCellValue('A' . $last_row, "Total");
    $objPHPExcel->getActiveSheet()->mergeCells('A' . $last_row . ':I' . $last_row);
    $objPHPExcel->getActiveSheet()->getStyle('A' . $last_row . ':I' . $last_row)->applyFromArray($style);

    $objPHPExcel->getActiveSheet()->SetCellValue('J' . $last_row, $g_gross);
    $objPHPExcel->getActiveSheet()->SetCellValue('K' . $last_row, '');
    $objPHPExcel->getActiveSheet()->SetCellValue('L' . $last_row, '');
    $objPHPExcel->getActiveSheet()->SetCellValue('M' . $last_row, '');
    $objPHPExcel->getActiveSheet()->SetCellValue('N' . $last_row, '');
    $objPHPExcel->getActiveSheet()->SetCellValue('O' . $last_row, '');
    $objPHPExcel->getActiveSheet()->SetCellValue('P' . $last_row, '');
    $objPHPExcel->getActiveSheet()->SetCellValue('Q' . $last_row, '');
    $objPHPExcel->getActiveSheet()->SetCellValue('R' . $last_row, $g_ctc);
    $objPHPExcel->getActiveSheet()->SetCellValue('S' . $last_row, $g_extra);
    $objPHPExcel->getActiveSheet()->SetCellValue('T' . $last_row, $g_advance);
    $objPHPExcel->getActiveSheet()->SetCellValue('U' . $last_row, $g_ot);
    $objPHPExcel->getActiveSheet()->SetCellValue('V' . $last_row, '');
    $objPHPExcel->getActiveSheet()->SetCellValue('W' . $last_row, $g_orb);
    $objPHPExcel->getActiveSheet()->SetCellValue('X' . $last_row, $g_inc);
    $objPHPExcel->getActiveSheet()->SetCellValue('Y' . $last_row, $g_salary);
    $objPHPExcel->getActiveSheet()->SetCellValue('Z' . $last_row, $g_exp);
    $objPHPExcel->getActiveSheet()->SetCellValue('AA' . $last_row, '');
    $objPHPExcel->getActiveSheet()->SetCellValue('AB' . $last_row, '');
    $objPHPExcel->getActiveSheet()->SetCellValue('AC' . $last_row, '');
    $objPHPExcel->getActiveSheet()->SetCellValue('AD' . $last_row, '');

    // Auto-size all columns A–AD
    $col = 'A';
    while ($col !== 'AE') {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
        $col++;
    }

    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);

    $filename = 'Salary_Report_' . $month_name . '_' . $year . '_' . date('Y-m-d') . '.xlsx';

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
    $objWriter->save('php://output');
    exit;
}

public function download_sales_excel()
{
    $data = $_GET;
    $page_data['customer_id'] = isset($data['customer_id']) ? $data['customer_id'] : null;
    $page_data['from_date']   = isset($data['from_date']) ? $data['from_date'] : date('Y-m-d');
    $page_data['to_date']     = isset($data['to_date']) ? $data['to_date'] : date('Y-m-d');

    $list_sales = $this->Sale_model->get_sales(
        $page_data['customer_id'],
        $page_data['from_date'],
        $page_data['to_date']
    );

    usort($list_sales, function ($a, $b) {
        return strtotime($a['sale_date']) <=> strtotime($b['sale_date']);
    });

    $objPHPExcel = new PHPExcel();
    $objPHPExcel->getProperties()->setCreator("Sales System");
    $objPHPExcel->getProperties()->setLastModifiedBy("Intellixent");
    $objPHPExcel->getProperties()->setTitle("Sales Report");
    $objPHPExcel->getProperties()->setSubject("Sales Report");
    $objPHPExcel->setActiveSheetIndex(0);

    $sheet = $objPHPExcel->getActiveSheet();

    // Title
    $sheet->SetCellValue('A1', 'Sales Report');
    $sheet->mergeCells('A1:I1');

    $style = array(
        'alignment' => array(
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        ),
        'font' => array(
            'bold' => true,
        )
    );

    $sheet->getStyle("A1:I1")->applyFromArray($style);

    // Date Range
    $from_date_formatted = date('d-m-Y', strtotime($page_data['from_date']));
    $to_date_formatted   = date('d-m-Y', strtotime($page_data['to_date']));

    $sheet->SetCellValue('A2', 'Period: ' . $from_date_formatted . ' to ' . $to_date_formatted);
    $sheet->mergeCells('A2:I2');
    $sheet->getStyle("A2:I2")->applyFromArray($style);

    // Headers
    $sheet->SetCellValue('A3', '#');
    $sheet->SetCellValue('B3', 'Sale No');
    $sheet->SetCellValue('C3', 'Sale Date');
    $sheet->SetCellValue('D3', 'Customer');
    $sheet->SetCellValue('E3', 'Product Count');
    $sheet->SetCellValue('F3', 'Expense');
    $sheet->SetCellValue('G3', 'Incentive');
    $sheet->SetCellValue('H3', 'Total Amount');
    $sheet->SetCellValue('I3', 'P/L Amount');

    // Header styling
    $headerStyle = array(
        'fill' => array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => '4472C4')
        ),
        'font' => array(
            'bold' => true,
            'color' => array('rgb' => 'FFFFFF')
        ),
        'alignment' => array(
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
            'vertical'   => PHPExcel_Style_Alignment::VERTICAL_CENTER
        )
    );

    $sheet->getStyle('A3:I3')->applyFromArray($headerStyle);

    // Data rows
    $i = 4;
    $j = 1;

    $total_expense   = 0;
    $total_incentive = 0;
    $total_amount    = 0;
    $total_pl        = 0;

    foreach ($list_sales as $sale) {
        $sale_date = date('d-m-Y', strtotime($sale['sale_date']));

        $expense   = floatval($sale['expense_amount'] ?? 0);
        $incentive = floatval($sale['incentive_amount'] ?? 0);
        $amount    = floatval($sale['total_amount'] ?? 0);
        $pl_amount = floatval($sale['pl_amount'] ?? 0);

        $sheet->SetCellValue('A' . $i, $j);
        $sheet->SetCellValue('B' . $i, $sale['sale_no']);
        $sheet->SetCellValue('C' . $i, $sale_date);
        $sheet->SetCellValue('D' . $i, $sale['customer_name']);
        $sheet->SetCellValue('E' . $i, $sale['product_count']);
        $sheet->SetCellValue('F' . $i, $expense);
        $sheet->SetCellValue('G' . $i, $incentive);
        $sheet->SetCellValue('H' . $i, $amount);
        $sheet->SetCellValue('I' . $i, $pl_amount);

        // P/L color code
        $plCellStyle = array(
            'fill' => array(
                'type'  => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => $pl_amount >= 0 ? 'C6EFCE' : 'FFC7CE')
            ),
            'font' => array(
                'color' => array('rgb' => $pl_amount >= 0 ? '006100' : '9C0006')
            )
        );
        $sheet->getStyle('I' . $i)->applyFromArray($plCellStyle);

        $total_expense   += $expense;
        $total_incentive += $incentive;
        $total_amount    += $amount;
        $total_pl        += $pl_amount;

        $j++;
        $i++;
    }

    // Total row
    $total_row = $i;

    $sheet->getStyle('A' . $total_row . ':I' . $total_row)->applyFromArray(
        array(
            'fill' => array(
                'type'  => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => 'FFF2CC')
            ),
            'font' => array(
                'bold' => true
            )
        )
    );

    $sheet->SetCellValue('A' . $total_row, 'Total');
    $sheet->mergeCells('A' . $total_row . ':E' . $total_row);
    $sheet->SetCellValue('F' . $total_row, $total_expense);
    $sheet->SetCellValue('G' . $total_row, $total_incentive);
    $sheet->SetCellValue('H' . $total_row, $total_amount);
    $sheet->SetCellValue('I' . $total_row, $total_pl);

    // Format P/L with + and - sign
    $signedFormat = '+#,##0.00;-#,##0.00;0.00';
    $sheet->getStyle('I4:I' . $total_row)
        ->getNumberFormat()
        ->setFormatCode($signedFormat);

    // Optional: normal number format for amount columns
    $sheet->getStyle('F4:H' . $total_row)
        ->getNumberFormat()
        ->setFormatCode('#,##0.00');

    // Column width
    $sheet->getColumnDimension('A')->setWidth(8);
    $sheet->getColumnDimension('B')->setWidth(15);
    $sheet->getColumnDimension('C')->setWidth(15);
    $sheet->getColumnDimension('D')->setWidth(20);
    $sheet->getColumnDimension('E')->setWidth(15);
    $sheet->getColumnDimension('F')->setWidth(15);
    $sheet->getColumnDimension('G')->setWidth(15);
    $sheet->getColumnDimension('H')->setWidth(15);
    $sheet->getColumnDimension('I')->setWidth(15);

    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="Sales_Report_' . date('d-m-Y') . '.xlsx"');
    header('Cache-Control: max-age=0');
    $objWriter->save('php://output');
}

public function download_purchases_excel()
{
    $data = $_GET;
    $page_data['vendor_id']  = isset($data['vendor_id'])  ? $data['vendor_id']  : null;
    $page_data['from_date']  = isset($data['from_date'])  ? $data['from_date']  : date('Y-m-d');
    $page_data['to_date']    = isset($data['to_date'])    ? $data['to_date']    : date('Y-m-d');

    $list_purchases = $this->Purchase_model->get_purchases(
        $page_data['vendor_id'],
        $page_data['from_date'],
        $page_data['to_date']
    );

    usort($list_purchases, function ($a, $b) {
        return strtotime($a['purchase_date']) <=> strtotime($b['purchase_date']);
    });

    $objPHPExcel = new PHPExcel();
    $objPHPExcel->getProperties()->setCreator("Purchase System");
    $objPHPExcel->getProperties()->setLastModifiedBy("Intellixent");
    $objPHPExcel->getProperties()->setTitle("Purchase Report");
    $objPHPExcel->getProperties()->setSubject("Purchase Report");
    $objPHPExcel->setActiveSheetIndex(0);

    // ── Title ──────────────────────────────────────────────────────────────
    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Purchase Report');
    $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');

    $centreStyle = array(
        'alignment' => array(
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        ),
        'font' => array('bold' => true)
    );
    $objPHPExcel->getActiveSheet()->getStyle('A1:F1')->applyFromArray($centreStyle);

    // ── Date range ─────────────────────────────────────────────────────────
    $from_fmt = date('d-m-Y', strtotime($page_data['from_date']));
    $to_fmt   = date('d-m-Y', strtotime($page_data['to_date']));

    $objPHPExcel->getActiveSheet()->SetCellValue('A2', 'Period: ' . $from_fmt . ' to ' . $to_fmt);
    $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
    $objPHPExcel->getActiveSheet()->getStyle('A2:F2')->applyFromArray($centreStyle);

    // ── Headers ────────────────────────────────────────────────────────────
    $objPHPExcel->getActiveSheet()->SetCellValue('A3', '#');
    $objPHPExcel->getActiveSheet()->SetCellValue('B3', 'Purchase No');
    $objPHPExcel->getActiveSheet()->SetCellValue('C3', 'Purchase Date');
    $objPHPExcel->getActiveSheet()->SetCellValue('D3', 'Vendor');
    $objPHPExcel->getActiveSheet()->SetCellValue('E3', 'Product Count');
    $objPHPExcel->getActiveSheet()->SetCellValue('F3', 'Total Amount');

    $headerStyle = array(
        'fill' => array(
            'type'  => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => '4472C4')
        ),
        'font' => array(
            'bold'  => true,
            'color' => array('rgb' => 'FFFFFF')
        ),
        'alignment' => array(
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
            'vertical'   => PHPExcel_Style_Alignment::VERTICAL_CENTER
        )
    );
    $objPHPExcel->getActiveSheet()->getStyle('A3:F3')->applyFromArray($headerStyle);

    // ── Data rows ──────────────────────────────────────────────────────────
    $i = 4;
    $j = 1;

    foreach ($list_purchases as $purchase) {
        $purchase_date = date('d-m-Y', strtotime($purchase['purchase_date']));

        $objPHPExcel->getActiveSheet()->SetCellValue('A' . $i, $j);
        $objPHPExcel->getActiveSheet()->SetCellValue('B' . $i, $purchase['purchase_no']);
        $objPHPExcel->getActiveSheet()->SetCellValue('C' . $i, $purchase_date);
        $objPHPExcel->getActiveSheet()->SetCellValue('D' . $i, $purchase['vendor_name']);
        $objPHPExcel->getActiveSheet()->SetCellValue('E' . $i, $purchase['product_count']);
        $objPHPExcel->getActiveSheet()->SetCellValue('F' . $i, $purchase['total_amount']);

        $j++;
        $i++;
    }

    // ── Total row ──────────────────────────────────────────────────────────
    $total_row    = $i;
    $total_amount = array_sum(array_column($list_purchases, 'total_amount'));

    $totalStyle = array(
        'fill' => array(
            'type'  => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => 'FFF2CC')
        ),
        'font' => array('bold' => true)
    );
    $objPHPExcel->getActiveSheet()->getStyle('A' . $total_row . ':F' . $total_row)->applyFromArray($totalStyle);

    $objPHPExcel->getActiveSheet()->SetCellValue('A' . $total_row, 'Total');
    $objPHPExcel->getActiveSheet()->mergeCells('A' . $total_row . ':E' . $total_row);
    $objPHPExcel->getActiveSheet()->SetCellValue('F' . $total_row, $total_amount);

    // ── Column widths ──────────────────────────────────────────────────────
    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(8);
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(25);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);

    // ── Output ─────────────────────────────────────────────────────────────
    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="Purchase_Report_' . date('d-m-Y') . '.xlsx"');
    header('Cache-Control: max-age=0');
    $objWriter->save('php://output');
}

 private function month_name($month_num)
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
        return $months[(int)$month_num] ?? 'Unknown';
    }
}
