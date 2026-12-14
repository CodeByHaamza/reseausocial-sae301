<?php
require_once __DIR__ . '/../config/database.php';

class Like
{
    private PDO $db;
    
    public function __construct()
    {
        $this->db = Database::getConnection();
    }
}