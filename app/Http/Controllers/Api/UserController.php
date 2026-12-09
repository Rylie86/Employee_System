<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{
    //
     public function index()
    {
        // Get all users
        $user = User::all();
         return response()->json([
            'user' => $user,
        ], 200);

        
    }

    public function show(string $id)
    {
        // Get one user
          $user = User::findOrFail($id);
          return response()->json($user , 200);
    }

    public function store(Request $request)
    {
        // Create user
        $request -> validate([
            'name' => 'required|string',
            'email'=> 'required|string',
            'password'=>'required|string',
            'role'=> 'required|in:admin,hr,employee',

        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return response()->json([
            'message' => 'User created successfully',
            'user' => $user,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        // Update user
        $user = User :: findOrFail($id);
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $id,
            'password' => 'sometimes|min:8',
            'role' => 'sometimes|in:admin,hr,employee',
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user
        ], 200);
    }

    public function destroy(string $id)
    {
        // Delete user

        $user = User::findOrFail($id);

        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully'
        ], 200);
    }
}
