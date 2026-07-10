<?php

namespace App\Repositories;

use App\Models\Employee;

class EmployeeRepository
{
    // Find an employee by their email address
    public function findByEmail(string $email)
    {
        return Employee::where('email', $email)->first();
    }

    // Save a new employee record to the database
    public function create(array $data)
    {
        return Employee::create($data);
    }
}
