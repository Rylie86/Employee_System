<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    //
    public function index(Request $request){
        $user = $request -> user();
        if(!in_array($user->role , ['hr','admin'])){
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        return response()->json([
            'data'=>Position::all()
        ],200);
    }
    public function store(Request $request){
        $request->validate([
            'position_name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $position = Position::create($request -> all());
        return response()->json([
            'message'=>'You created postion success !!',
            'data'=>$position,
        ],201);
    }
    public function show($id){
        $position = Position::find($id);
        if(!$position){
            return response()->json([
                'message' => 'Position not found .'
            ],404);
        }
    
            return response()->json([
                'data' => $position
            ],200);
    } 

    public function update(Request $request , $id){
        $position = Position::find($id);
        if(!$position){
            return response()->json([
                'message' => 'Position not found to update .'
            ],404);
        }

        $request->validate([
            'position_name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $position->update($request->all());

        return response()->json([
            'message'=>'Update position successfully .'
        ],200);
    }

    public function destroy($id){
        $position = Position::find($id);
        if(!$position){
            return response()->json([
            'message' => 'Position not found .'
            ],404);
        }
        $position->delete();
        return response()->json([
            'message' => 'Position deleted successfully !!'
        ],200);
    }
}
