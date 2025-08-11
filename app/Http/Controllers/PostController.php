<?php
namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $post = Post::latest()->get();
        $res   = [
            'success' => true,
            'data'    => $post,
            'message' => 'List post',
        ];
        return response()->json($res, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'   => 'required|string|max:255|unique:posts',
            'content' => 'required|string|max:255',
            'status'  => 'required',
            'foto'    => 'required|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $post          = new Post;
        $post->title   = $request->title;
        $post->slug    = Str::slug($request->title, '-');
        $post->content = $request->content;
        $post->status  = $request->status;
        //upload image
        if ($request->hasFle('foto')) {
            $path        = $request->file('foto')->store('post', 'public');
            $post->foto = $path;
        }
        $post->save();

        $res = [
            'success' => true,
            'data'    => $post,
            'message' => 'Store Post',
        ];

        return response()->json($res, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::find($id);
        if (! $post) {
            return response()->json([
                'message' => 'Data Not Found',
            ], 404);
        }

        return response()->json([
            'success'   => true,
            'data'      => $post,
            'message'   => 'Show post detail',
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit(string $id)
    // {
    //     //
    // }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $validator = Validator::make($request->all(), [
            'title'   => 'required|string|max:255|unique:posts',
            'content' => 'required|string|max:255',
            'status'  => 'required',
            'foto'    => 'required|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $post          = Post::find($id);
        $post->title   = $request->title;
        $post->slug    = Str::slug($request->title, '-');
        $post->content = $request->content;
        $post->status  = $request->status;

        //upload image
        if ($request->hasFle('foto')) {
            if($post->foto && Storage::exsist('public/posts/', $post->foto)) {
                Storage::delete('public/posts/' . $post->foto);
            }
            // upload foto baru
            $path        = $request->file('foto')->store('post', 'public');
            $post->foto = $path;
        }
        $post->save();

        $res   = [
            'success' => true,
            'data'    => $post,
            'message' => 'Store post',
        ];
        return response()->json($res, 201);
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::find($id);
        if (! $post) {
            return response()->json(['message' => 'Data Not Found'], 404);
        }
        //delete image di storage
        if ($post->foto && Storage::disk('public')->exists($post->foto)) {
            Storage::disk('public')->delete($post->foto);
        }

        $post->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil di hapus ',

        ]); 
    }
}