<?php

namespace App\Http\Controllers;
 use App\Models\Post;
 use App\Models\Comment;

use App\Http\Controllers\PostController;

use Illuminate\Http\Request;

class PostController extends Controller
{
    //
    public function index_comment()
    {
      $comments =Post::find(1)->comments;
      return view('comments',compact('comments'));

    }
    public function index_post()
    {
    
          $post =Comment::find(1)->post;
      return view('post',compact('post'));

    }
     public function insert_post()
       {
        $new_post=new Post;
         $new_post->title="studing";
         $new_post->content="studing is not easy but when you study good you will be rich";
         $new_post->save();
         return "Data inserted on table posts";

       }
        public function insert_comment()
       {
        $new_comt=new Comment;
         $new_comt->post_id = 3;
         $new_comt->author="esraa";
         $new_comt->body="studing is not easy but when you study good you will be rich";
         $new_comt->save();
         return "Data inserted on table comments";
       }
}
