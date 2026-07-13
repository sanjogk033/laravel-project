<?php

namespace App\Http\Controllers;

use App\Models\Comment;

use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, $postId)
    {
        $request->validate([
            'body' => 'required|max:1000',
        ]);

        Comment::create([
            'body'    => $request->body,
            'post_id' => $postId,
            'user_id' => auth()->id() ?? 1 ,
        ]);

        return redirect()->back()->with('success', 'Comment added!');
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();
        return redirect()->back()->with('success', 'Comment deleted!');
    }
}
