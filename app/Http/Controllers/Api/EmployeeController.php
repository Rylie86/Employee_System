<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
  public function index(Request $request){
    $employee = Employee::with([
        'user',
        'department',
        'position'
    ])->get();

     return response()->json([
            'message' => 'Employees retrieved successfully',
            'data' => $employee
        ], 200);
  }
  public function store(Request $request){
    $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:employees,user_id',
            'department_id' => 'required|exists:departments,id',
            'position_id' => 'required|exists:positions,id',
            'employee_code' => 'required|string|max:30|unique:employees,employee_code',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'gender' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'hire_date' => 'required|date',
            'salary' => 'required|numeric|min:0',
            'status' => 'nullable|string|max:20',
        ]);

        $employee = Employee::create($validated);
        return response()->json([
            'message' => 'Employee created successfully',
            'data' => $employee
        ],201);

  }
   // 3. Get one employee
    public function show($id)
    {
        $employee = Employee::with([
            'user',
            'department',
            'position'
        ])->findOrFail($id);

        return response()->json([
            'message' => 'Employee retrieved successfully',
            'data' => $employee
        ], 200);
    }

    public function update(Request $request , $id){
        $employee = Employee::findOrFail($id);
        $validated = $request->validate([
            'user_id' => 'sometimes|required|exists:users,id|unique:employees,user_id,' . $id,
            'department_id' => 'sometimes|required|exists:departments,id',
            'position_id' => 'sometimes|required|exists:positions,id',
            'employee_code' => 'sometimes|required|string|max:30|unique:employees,employee_code,' . $id,
            'first_name' => 'sometimes|required|string|max:100',
            'last_name' => 'sometimes|required|string|max:100',
            'gender' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'hire_date' => 'sometimes|required|date',
            'salary' => 'sometimes|required|numeric|min:0',
            'status' => 'nullable|string|max:20',
        ]);
        $employee->update($validated);
        return response()->json([
            'message' => 'Employee updated successfully',
            'data' => $employee
        ], 200);

    }
    public function destroy($id){
        $employee = Employee::findOrFail($id);
        if(!$employee){
            return response()->json([
                'message' => 'Employee not found .',
                
            ],404);
        }

        $employee->delete();

        return response()->json([
            'message' => 'Employee deleted successfully'
        ], 200);
            }

}
