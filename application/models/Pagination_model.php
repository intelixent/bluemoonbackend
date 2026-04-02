<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class pagination_model extends CI_Model {
function __construct() {
parent::__construct();
}
// Count all record of table "contact_info" in database.
public function record_count($search_key='') 
{


if($search_key!="")
{
	$this->db->like('company_name',$search_key);
	$this->db->or_like('mobile_no',$search_key);
	//$this->db->or_like('zone',$search_key);
	//$this->db->or_like('city_code',$search_key);
	
}


 $this->db->where(array("status"=>"0"));
$query = $this->db->count_all_results("customer_master");
return $query;

}

// Fetch data according to per_page limit.
public function customer_master($param1=2,$param2='!=',$limit,$id,$search_key='') {


$this->db->select("*");
    $this->db->from("customer_master");
	$this->db->limit($limit,$id);
    $this->db->where(array("status"=>"0"));

	

	if($search_key!="")
{
	$this->db->like('company_name',$search_key);
	$this->db->or_like('mobile_no',$search_key);
	//$this->db->or_like('zone',$search_key);
	//$this->db->or_like('city_code',$search_key);
	
}
    $this->db->order_by("cus_id","ASC");
    $ret_data = $this->db->get()->result_array();

//echo $this->db->last_query();
return $ret_data;
}




}
?>