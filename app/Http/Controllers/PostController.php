<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        // // DB連携前の仮データ
        // $posts = [
        //     ['title' => 'Laravelの基礎入門', 'body' => 'テストテストテスト'],
        //     ['title' => 'JavaScript', 'body' => 'テスト２'],
        // ];

        // // DBからpostsテーブルのレコードを取得する
        // $posts = Post::all();

        $posts = Post::with('user')->get();
    
        return view('posts.index', ['posts' => $posts]);
    }
}
