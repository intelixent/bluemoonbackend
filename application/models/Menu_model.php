<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Menu_model extends CI_Model {
	
	function __construct()
    {
        parent::__construct();
		//$this->load->library('Numbertowords');
		$this->load->helper('path');

    }


	
	public function topMenuList($grp_code) { 
    $this->db->select("id,m_id,title,icon,url,is_sub_menu");	
    $this->db->from("main_menu");
    $this->db->where(array("status"=>0,"m_id"=>0,"role"=>$grp_code));
    $this->db->order_by("m_order","ASC");
    $resultMenu = $this->db->get()->result_array();
    
    $result = array();
		
    foreach($resultMenu as $rk => $rList) {
        $resultArray = array();
        
        $resultArray['id'] = $rList['id'];
        $resultArray['sideMenuName'] = $rList['title'];
        $resultArray['iconClassName'] = $rList['icon'];
        $resultArray['controllerName'] = $rList['url'];
        $resultArray['isSubCatHaving'] = $rList['is_sub_menu'];
        $resultArray['subMenuId'] = $rList['m_id'];
        $resultArray['subMenu'] = array();
			
      	$this->db->select("id,m_id,title,icon,url,is_sub_menu");	
        $this->db->from("main_menu");
        $this->db->where(array("status"=>0,"m_id"=>$rList['id']));
        $this->db->order_by("m_order","ASC");
        $resultSUbMenu = $this->db->get()->result_array();
        
        foreach($resultSUbMenu as $rsk => $rSList) {
            $resultArray1 = array();
            $resultArray1['id'] = $rSList['id'];
            $resultArray1['sideMenuName'] = $rSList['title'];
            $resultArray1['iconClassName'] = $rSList['icon'];
            $resultArray1['controllerName'] = $rSList['url'];
            $resultArray1['isSubCatHaving'] = $rSList['is_sub_menu'];
            $resultArray1['subMenuId'] = $rSList['m_id'];
            
            array_push($resultArray['subMenu'],$resultArray1);
        }
        array_push($result,$resultArray);
    }
    return $result;
}
}
	?>