<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use PhpParser\Node\Stmt\TryCatch;

class UserController extends Controller
{
    //index
    function index(){
        try{
            return User::all();
        }catch(\Throwable $th){
            return response()->json($th->getMessage(),500);
        }
    }
    //
    function store(Request $request){
        try {
                  $request->validate([
            "name"=>["required","string","min:4"],
            "email"=>["required","email"],
            "password"=>["required"]
        ]);
        
        $user = new User();
        $user -> name= request("name");
        $user -> email=request("email");
        $user -> password=Hash::make(request("password"));

        $user ->save();
        return response()->json([
            "message" => "create success",
            "user" =>$user
        ],201);
        } catch (\Throwable $th) {
           return response()->json($th->getMessage(),500);
        }
        
    }

    ///
    function destroy($id){
    try {
         $user = User::find($id);//we can write User::delete($id)

        if(!$user){
            return response()->json(["message" => "User not found"],404);
        }
        $user->delete();

        return response()->json([
            "message"=>"delete success fully"
        ],200);
    } catch (\Throwable $th) {
        return response()->json($th->getMessage(),500);
    }

    }

    function show($id){
    try {
            $show = User::find($id);

        if(!$show){
            return response()->json([
                "message"=>"not fount"
            ],404);
        }
        return response()->json($show,200);
    } catch (\Throwable $th) {
      return response()->json($th->getMessage(),500);
    }
            
        
    }

    //
    function update(Request $request,  $id){
     try {
          $user = User::findOrFail($id);
        if(!$user){
            return response()->json([
                "message"=>"not found user"
            ],404);
        }
        $requestss = $request->validate([
            "name"=>["sometimes","string"],
            "email"=>["sometimes","email"],
            "password"=>["sometimes"]
        ]);
        if(!$requestss){
            return response()->json([
                "message requst not fount"
            ],404);
        }
        $update = $user->update($requestss);
        return response()->json($update,200);
    
     } catch (\Throwable $th) {
        return response()->json($th->getMessage(),500);
     }
        

    }


}
