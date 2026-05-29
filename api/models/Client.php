<?php


class Client {
    private $db;
    public function __construct($db) {
        
        $this->db = $db;
    }
    
    public function all() {
    $query = "SELECT * FROM client";

    $stmt = $this->db->prepare($query);
    $stmt->execute();

    return $stmt->fetchAll();
}
}