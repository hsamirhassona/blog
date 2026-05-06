<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use Illuminate\Http\Request;
use App\Models\Post;


class PostController extends Controller
{
     function index(){
    
        $posts=Post::all();
    
        return PostResource::collection($posts);

    }

    function show($id){
        $post=Post::find($id);
        return  new PostResource($post);

    }

    function store(Request $request){
     
      Post::create([
        "title"=>$request->title,
        "body"=>$request->body,
        "user_id"=>$request->user_id
       ]);

       return "Done";
    }

      function update($id,Request $request){
        
         $post=Post::find($id);
         $post->title=$request->title;
         $post->body=$request->body;
         $post->save();
        return "update done";

    }

     function destroy($id){
        Post::destroy($id);
        return "destroy done";

    }

}
