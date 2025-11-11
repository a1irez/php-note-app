<?php

// DATABASE CLASS
class Database {

    public $conn;
    public $stmt;
    
    public function __construct($config, $username="root", $password=""){

        // $dsnn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['dbname']}";
        $dsn = "mysql:".http_build_query($config, '', ';');


        $this->conn = new PDO($dsn, $username, $password, [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    }

    public function query($qry, $params = []) {

        $this->stmt = $this->conn->prepare($qry);
        $this->stmt->execute($params);

        return $this;
    }

    public function find() {
        return $this->stmt->fetch();
    }

    public function get() {
        return $this->stmt->fetchAll();
    }

    public function findOrFail() {
        $result = $this->find();

        if(! $result) {
            abort();
        }

        return $result;
    }
}