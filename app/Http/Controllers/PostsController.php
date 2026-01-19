<?php

namespace App\Http\Controllers;

use App\Models\posts;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\TryCatch;

class PostsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
       try {
         $post = posts::all();
        if(!$post){
            return response()->json([
                "message"=>"not successfully"
            ],404);
        }
           
       } catch (\Throwable $th) {
         return response()->json($th->getMessage(),500);
       }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        try {
            $validated=$request->validate([
            "content"=>["sometimes","string"],
            "title"=>["sometimes","string"],
           'image' => 'nullable|image|mimes:jpg,jpeg,png'
           ]);

             $filname = null;
        if($request->hasFile("image")){
            $file = $request->file("image");
            $filname = time()."_".$file->getClientOriginalName();
           $file->storeAs("crude_image_stor",$filname,"public");
           $imageUrl = asset("storage/crude_image_stor/" . $filname);
        }
           $post = new posts();
           $post ->content = request("content");
           $post ->title = request("title");
            $post->image = $imageUrl;
           $post->save();

           return response()->json([
            "message"=>"successfully",
            "post" =>$post
           ]);
        } catch (\Throwable $th) {
              return response()->json($th->getMessage(),500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(posts $posts)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(posts $posts)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, posts $posts)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(posts $posts)
    {
        //
    }
}
