<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

namespace databases;

/**
 * Description of Membres
 *
 * @author A621267
 */
class Emplois extends \databases\Application{

    function __construct() {
        parent::__construct();
    }

    function getRecordById($table_name, $column_name, $value) {
        $clause = $this->db->whereClause(array($column_name,'=',$value));
        $result = $this->db->select()->from($table_name)->where($clause)->results();
        return ($result->count()>0 ? $result->All()->getArray() : array());
    }

    function deleteRecordById($table_name, $column_name, $value) {
        $clause = $this->db->whereClause(array($column_name,'=',$value));
        return $this->db->delete()->from($table_name)->where($clause)->execute();
    }
    

    //$sql = "SELECT id FROM jobs WHERE id = :id AND employer_id = :employer_id";
    //$sql = "DELETE FROM payments WHERE job_id = :job_id";


}
