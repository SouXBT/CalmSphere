<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CommunityPost;

class CommunityLikeController extends Controller
{
    public function toggle(Request $request, $postId)
    {
        $post = CommunityPost::findOrFail($postId);
        
        // Simple toggle - increment or decrement
        // In a real app, you'd track which users liked which posts
        $action = $request->input('action', 'like');
        
        if ($action === 'like') {
            $post->increment('likes');
        } else {
            $post->decrement('likes');
        }
        
        return response()->json([
            'success' => true,
            'likes' => $post->likes
        ]);
    }
}
