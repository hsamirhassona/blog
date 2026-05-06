<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Resources\UserResource;

use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
     function index(){
    
        $users=User::all();
    
        return UserResource::collection($users);

    }

    function show($id){
        $user=User::find($id);
        return  new UserResource($user);

    }

    function store(Request $request){
     
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

       return "Done";
    }

      function update($id,Request $request){
        
         $user=User::find($id);
         $user->name=$request->name;
         $user->email=$request->email;
         $user->password= Hash::make($request->password);
         $user->save();
        return "update done";

    }

     function destroy($id){
        User::destroy($id);
        return "destroy done";

    }

}
