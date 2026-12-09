<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('employee')->get();

        return response()->json([
            'message' => 'Attendance list',
            'data'  => $attendances
        ],200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'attendance_date' => 'required|date',
            'check_in' => 'nullable|date_format:H:i:s',
            'check_out' => 'nullable|date_format:H:i:s',
            'status' => 'required|in:present,absent,late,leave'
        ]);

        $attendance = Attendance::create($request->all());

        return response()->json([
            'message' => 'Attendance created successfully',
            'data' => $attendance
        ], 201);
    }

    public function show(Attendance $attendance){
        return response()->json([
            'data' => $attendance->load('employee')
        ]);
    }
    // 4. Update attendance (Admin, HR)
    public function update(Request $request, Attendance $attendance)
    {
        $request->validate([
            'check_in' => 'nullable|date_format:H:i:s',
            'check_out' => 'nullable|date_format:H:i:s',
            'status' => 'sometimes|required|in:present,absent,late,leave'
        ]);

        $attendance->update($request->only([
            'check_in',
            'check_out',
            'status'
        ]));

        return response()->json([
            'message' => 'Attendance updated successfully',
            'data' => $attendance
        ]);
    }

    // 5. Delete attendance (Admin)
    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return response()->json([
            'message' => 'Attendance deleted successfully'
        ]);
    }

    // 6. Employee check in
    public function checkIn(Request $request)
    {
        $employee = Employee::where(
            'user_id',
            $request->user()->id
        )->firstOrFail();

        $attendance = Attendance::firstOrCreate(
            [
                'employee_id' => $employee->id,
                'attendance_date' => now()->toDateString()
            ],
            [
                'check_in' => now()->format('H:i:s'),
                'status' => 'present'
            ]
        );

        if (!$attendance->wasRecentlyCreated) {
            return response()->json([
                'message' => 'Already checked in today'
            ], 409);
        }

        return response()->json([
            'message' => 'Check in successful',
            'data' => $attendance
        ], 201);
    }

    // 7. Employee check out
    public function checkOut(Request $request)
    {
        $employee = Employee::where(
            'user_id',
            $request->user()->id
        )->firstOrFail();

        $attendance = Attendance::where(
            'employee_id',
            $employee->id
        )->where(
            'attendance_date',
            now()->toDateString()
        )->firstOrFail();

        if ($attendance->check_out !== null) {
            return response()->json([
                'message' => 'Already checked out'
            ], 409);
        }

        $attendance->update([
            'check_out' => now()->format('H:i:s')
        ]);

        return response()->json([
            'message' => 'Check out successful',
            'data' => $attendance
        ]);
    }

    // 8. Employee view own attendance
    public function myAttendances(Request $request)
    {
        $employee = Employee::where(
            'user_id',
            $request->user()->id
        )->firstOrFail();

        $attendances = Attendance::where(
            'employee_id',
            $employee->id
        )->get();

        return response()->json([
            'data' => $attendances
        ]);
    }
}
