<?php

namespace App\Http\Controllers\Api;
use App\Models\Department;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    // GET: View all departments (Admin and HR)
    public function index(Request $request)
    {
        $user = $request->user();

        if (!$user || !in_array($user->role, ['admin', 'hr'])) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json([
            'data' => Department::all()
        ], 200);
    }

    // GET: View one department (Admin and HR)
    public function show(Request $request, Department $department)
    {
        $user = $request->user();

        if (!$user || !in_array($user->role, ['admin', 'hr'])) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json([
            'data' => $department
        ], 200);
    }

    // POST: Create department (Admin and HR)
    public function store(Request $request)
    {
        $user = $request->user();

        if (!$user || !in_array($user->role, ['admin', 'hr'])) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:departments,name',
            'description' => 'nullable|string'
        ]);

        $department = Department::create($validated);

        return response()->json([
            'message' => 'Department created successfully',
            'data' => $department
        ], 201);
    }

    // PUT: Update department (Admin and HR)
    public function update(Request $request, Department $department)
    {
        $user = $request->user();

        if (!$user || !in_array($user->role, ['admin', 'hr'])) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:departments,name,' . $department->id,
            'description' => 'nullable|string'
        ]);

        $department->update($validated);

        return response()->json([
            'message' => 'Department updated successfully',
            'data' => $department->fresh()
        ], 200);
    }

    // DELETE: Delete department (Admin only)
    public function destroy(Request $request, Department $department)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'admin') {
            return response()->json([
                'message' => 'Only admin can delete departments'
            ], 403);
        }

        $department->delete();

        return response()->json([
            'message' => 'Department deleted successfully'
        ], 200);
    }
}
