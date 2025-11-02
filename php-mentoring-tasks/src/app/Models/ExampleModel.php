<?php

namespace App\Models;

class ExampleModel
{
    protected $table = 'example_table'; // Replace with your actual table name
    protected $connection;

    public function __construct($connection)
    {
        $this->connection = $connection;
    }

    public function fetchAll()
    {
        // Logic to fetch all records from the database
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->connection->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function save($data)
    {
        // Logic to save a record to the database
        $query = "INSERT INTO " . $this->table . " (column1, column2) VALUES (:value1, :value2)";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':value1', $data['value1']);
        $stmt->bindParam(':value2', $data['value2']);
        return $stmt->execute();
    }
}