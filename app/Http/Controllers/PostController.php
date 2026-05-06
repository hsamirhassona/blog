<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;


class PostController extends Controller
{
    //
    function index(){
    
        $posts=Post::all();
    
        return view("posts.index",["posts"=>$posts]);

    }

    function show($id){
        $post=Post::find($id);
        //select * from posts where 
    return view("posts.show",["post"=>$post]);

    }
    function create(){
        return view("posts.create");
    }

    function store(StorePostRequest $request){
        //validate data
        //add data to db
      // dd($request->all());
       /*$post=new Post;
       $post->title=$request->title;
       $post->body=$request->body;
       $post->user_id=1;
       $post->save();*/

    

    /* $request->validate([
            "title"=>"required|max:200|min:3|unique:posts",
            "body"=>"body"
        ]);*/


      Post::create([
        "title"=>$request->title,
        "body"=>$request->body,
        "user_id"=>Auth::id()
       ]);

       return redirect("/posts");
    }
    function edit($id){
       $post=Post::find($id);
    return view("posts.edit",["post"=>$post]);
    }
    function update($id,Request $request){
        //1- validate new data
        //2-get old post and update its data
         $post=Post::find($id);
         $post->title=$request->title;
         $post->body=$request->body;
         $post->save();
        return redirect("/posts");

    }
    function destroy($id){
        Post::destroy($id);
            return redirect("/posts");

    }
}
