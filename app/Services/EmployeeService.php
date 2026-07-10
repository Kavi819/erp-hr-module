<?php

namespace App\Services;

use App\Repositories\EmployeeRepository;
use Exception;

class EmployeeService
{
    protected $employeeRepository;

    // Inject the EmployeeRepository
    public function __construct(EmployeeRepository $employeeRepository)
    {
        $this->employeeRepository = $employeeRepository;
    }

    // Handle the business logic for registering an employee
    public function registerEmployee(array $data)
    {
        // Business Logic 1: Check if the email already exists using the repository
        $existingEmployee = $this->employeeRepository->findByEmail($data['email']);

        if ($existingEmployee) {
            throw new Exception('Email is already registered in the system.');
        }

        // Business Logic 2: Set the joined date to today if it is missing
        if (!isset($data['joining_date'])) {
            $data['joining_date'] = now()->format('Y-m-d');
        }

        // Call the repository to save the data
        return $this->employeeRepository->create($data);
    }
}
