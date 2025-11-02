<?php

namespace App\Services;

use App\Models\ExampleModel;

class ExampleService
{
    protected $exampleModel;

    public function __construct()
    {
        $this->exampleModel = new ExampleModel();
    }

    public function getAllExamples()
    {
        return $this->exampleModel->fetchAll();
    }

    public function createExample(array $data)
    {
        return $this->exampleModel->save($data);
    }

    // Additional business logic methods can be added here
}