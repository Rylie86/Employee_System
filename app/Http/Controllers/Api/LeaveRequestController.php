<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class LeaveRequestController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (in_array($user->role, ['admin', 'hr'])) {
            $requests = LeaveRequest::with([
                'employee.user',
                'approver'
            ])->latest()->get();
        } else {
            $employee = $user->employee;

            if (!$employee) {
                return response()->json([
                    'message' => 'Employee profile not found'
                ], 404);
            }

            $requests = LeaveRequest::with('employee.user')
                ->where('employee_id', $employee->id)
                ->latest()
                ->get();
        }

        return response()->json([
            'message' => 'Leave requests retrieved successfully',
            'data' => $requests
        ], 200);
    }
    public function store(Request $request)
    {
        $user = Auth::user();

        $employee = $user->employee;

        if (!$employee) {
            return response()->json([
                'message' => 'Employee profile not found'
            ], 404);
        }

        $validated = $request->validate([
            'leave_type' => 'required|string|max:50',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string',
        ]);

        $leaveRequest = LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type' => $validated['leave_type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'reason' => $validated['reason'] ?? null,
            'status' => 'pending',
            'approved_by' => null,
        ]);

        return response()->json([
            'message' => 'Leave request submitted successfully',
            'data' => $leaveRequest
        ], 201);
    }
    public function show($id)
    {
        $user = Auth::user();

        $leaveRequest = LeaveRequest::with([
            'employee.user',
            'approver'
        ])->findOrFail($id);

        if ($user->role === 'employee') {
            $employee = $user->employee;

            if (!$employee || $leaveRequest->employee_id !== $employee->id) {
                return response()->json([
                    'message' => 'Unauthorized'
                ], 403);
            }
        }

        return response()->json([
            'message' => 'Leave request retrieved successfully',
            'data' => $leaveRequest
        ], 200);
    }
    public function update(Request $request, $id)
    {
        $user = Auth::user();

        if (!in_array($user->role, ['admin', 'hr'])) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $leaveRequest = LeaveRequest::findOrFail($id);

        if ($leaveRequest->status !== 'pending') {
            return response()->json([
                'message' => 'This leave request has already been processed'
            ], 422);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
        ]);

        $leaveRequest->update([
            'status' => $validated['status'],
            'approved_by' => $user->id,
        ]);

        return response()->json([
            'message' => 'Leave request ' . $validated['status'] . ' successfully',
            'data' => $leaveRequest->fresh()->load('approver')
        ], 200);
    }
    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $leaveRequest = LeaveRequest::findOrFail($id);

        $leaveRequest->delete();

        return response()->json([
            'message' => 'Leave request deleted successfully'
        ], 200);
    }
}
