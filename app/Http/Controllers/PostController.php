<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Like;
use App\Models\Comment;
use Illuminate\Support\Facades\Storage;
use App\Notifications\NewCommentNotification;

class PostController extends Controller
{
    // Tampilkan semua post
    public function index()
    {
        $posts = Post::with('user','likes','comments.user','comments.replies.user')->latest()->get();
        return view('dashboard', compact('posts'));
    }

    // Upload post baru
    public function store(Request $request)
    {
        $request->validate([
            'images.*'=>'required|image',
            'caption'=>'nullable|string|max:255'
        ]);

        if($request->hasFile('images')){
            foreach($request->file('images') as $file){
                $path = $file->store('posts','public');
                Post::create([
                    'user_id'=>auth()->id(),
                    'image'=>$path,
                    'caption'=>$request->caption
                ]);
            }
        }

        return back();
    }

    // Update caption post
    public function update(Request $request, Post $post)
    {
        // Pastikan hanya owner yang bisa edit
        if($post->user_id != auth()->id()){
            abort(403);
        }

        $request->validate([
            'caption'=>'required|string|max:255'
        ]);

        $post->update([
            'caption'=>$request->caption
        ]);

        return back();
    }

    // Like/unlike post
    public function like(Post $post)
    {
        $like = $post->likes()->where('user_id', auth()->id())->first();
        if($like){
            $like->delete();
        } else {
            $post->likes()->create(['user_id'=>auth()->id()]);
        }
        return back();
    }

    // Tambah komentar
    public function comment(Request $request, Post $post)
    {
        $request->validate(['comment'=>'required|string|max:255']);

        $comment = Comment::create([
            'user_id'=>auth()->id(),
            'post_id'=>$post->id,
            'comment'=>$request->comment
        ]);

        // Notifikasi ke owner post
        if($post->user_id != auth()->id()){
            $post->user->notify(new NewCommentNotification($comment));
        }

        return back();
    }

    // Balas komentar
    public function replyComment(Request $request, Comment $comment)
    {
        $request->validate(['comment'=>'required|string|max:255']);

        $reply = Comment::create([
            'user_id'=>auth()->id(),
            'post_id'=>$comment->post_id,
            'comment'=>$request->comment,
            'parent_id'=>$comment->id
        ]);

        // Notifikasi ke user yang dikomentari
        if($comment->user_id != auth()->id()){
            $comment->user->notify(new NewCommentNotification($reply));
        }

        return back();
    }

    // Hapus komentar/reply
    public function deleteComment(Comment $comment)
    {
        if($comment->user_id == auth()->id() || $comment->post->user_id == auth()->id()){
            $comment->delete();
        }
        return back();
    }

    // Hapus post (opsional)
    public function destroy(Post $post)
    {
        if($post->user_id != auth()->id()){
            abort(403);
        }

        // Hapus gambar dari storage
        if($post->image && Storage::disk('public')->exists($post->image)){
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();
        return back();
    }
}
