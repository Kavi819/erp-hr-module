<?php

namespace App\Http\Controllers;

use App\Services\EmployeeService;
use Illuminate\Http\Request;
use Exception;

class EmployeeController extends Controller
{
    protected $employeeService;

    // Inject the EmployeeService
    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }

    // Handle the incoming API request
    public function register(Request $request)
    {
        try {
            // Validate the incoming data
            $validatedData = $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|email',
                'phone' => 'nullable|string',
                'department' => 'required|string',
                'designation' => 'required|string',
                'basic_salary' => 'required|numeric',
                'joining_date' => 'nullable|date',
            ]);

            // Pass data to the service layer and get the result back
            $employee = $this->employeeService->registerEmployee($validatedData);

            // Return a success JSON response
            return response()->json([
                'success' => true,
                'message' => 'Employee registered successfully.',
                'data' => $employee
            ], 201);

        } catch (Exception $e) {
            // Catch any errors from the service layer and return a JSON error response
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
