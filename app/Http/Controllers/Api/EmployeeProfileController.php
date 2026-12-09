<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EmployeeProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeProfileController extends Controller
{
    public function index()
    {
        $profiles = EmployeeProfile::with('employee')->get();
        return response()->json([
            'message' => 'Employee profiles retrieved successfully',
            'data' => $profiles
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id|unique:employee_profiles,employee_id',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'bio' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'emergency_contact_relationship' => 'nullable|string|max:50',
        ]);
        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')
                ->store('profiles', 'public');
        }

        $profile = EmployeeProfile::create($validated);

        return response()->json([
            'message' => 'Employee profile created successfully',
            'data' => $profile
        ], 201);
    }
    public function show($id)
    {
        $profile = EmployeeProfile::with('employee')->findOrFail($id);

        return response()->json([
            'message' => 'Employee profile retrieved successfully',
            'data' => $profile
        ], 200);
    }

    // PUT: Update employee profile

    public function update(Request $request, $id)
    {
        $profile = EmployeeProfile::findOrFail($id);

        $validated = $request->validate([
            'employee_id' => 'sometimes|required|exists:employees,id|unique:employee_profiles,employee_id,' . $id,
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'bio' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'emergency_contact_relationship' => 'nullable|string|max:50',
        ]);

        // Upload new image
        if ($request->hasFile('profile_image')) {

            // Save new image first
            $newImage = $request->file('profile_image')
                ->store('profiles', 'public');

            // Delete old image
            if ($profile->profile_image) {
                Storage::disk('public')->delete($profile->profile_image);
            }

            $validated['profile_image'] = $newImage;
        }

        // Update database
        $profile->update($validated);

        // Refresh latest data
        $profile->refresh();

        return response()->json([
            'message' => 'Employee profile updated successfully',
            'data' => $profile
        ], 200);
    }


    // DELETE: Remove employee profile
    public function destroy(int $id)
    {
        $profile = EmployeeProfile::findOrFail($id);

        if ($profile->profile_image) {
            Storage::disk('public')->delete($profile->profile_image);
        }

        $profile->delete();

        return response()->json([
            'message' => 'Employee profile deleted successfully'
        ], 200);
    }
}
