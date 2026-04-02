<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Crud_operations extends CI_Model {
    public function __construct() {
        parent::__construct();	
    }
    
    public function selectCommon($Fields,$TableName,$Conditions,$OrderBy) {
        $this->db->select($Fields);
        $this->db->where($Conditions);
        $this->db->order_by($OrderBy);
        $ReturnData = $this->db->get($TableName)->result_array();
        return $ReturnData;
    }
    
    public function selectLimit($Fields,$TableName,$Conditions,$Limit,$OrderBy) {
        $this->db->select($Fields);
        $this->db->where($Conditions);
        $this->db->limit($Limit);
        $this->db->order_by($OrderBy);
        $ReturnData = $this->db->get($TableName)->result_array();
        return $ReturnData;
    }
    
    public function insertCommon($TableName,$Values) {
        $result = $this->db->insert($TableName,$Values);
        
        if($result) {
            $returnData[] = array("status" => true, "lastInsertID" => $this->db->insert_id());
        } else {
            $returnData[] = array("status" => false, "lastInsertID" => '-');
        }
        return $returnData;
    }
    
    public function insertBulk($TableName,$Values) {
        $result = $this->db->insert_batch($TableName,$Values);
        if($result) {
            $returnData[] = array("status" => true, "lastInsertID" => $this->db->insert_id());
        } else {
            $returnData[] = array("status" => false, "lastInsertID" => '-');
        }
        return $returnData;
    }
    
    public function updateBulk($TableName,$Values, $wherKey) {
        $result = $this->db->update_batch($TableName,$Values, $wherKey);
        if($result) {
            $returnData[] = array("status" => true);
        } else {
            $returnData[] = array("status" => false);
        }
        return $returnData;
    }
    
    public function updateCommon($TableName,$Values,$Conndition) {
        $this->db->set($Values);
        $this->db->where($Conndition);
        $result = $this->db->update($TableName);
        
        if($result) {
            $returnData[] = array("status" => true);
        } else {
            $returnData[] = array("status" => false);
        }
        
        return $returnData;
    }
	
	
}
