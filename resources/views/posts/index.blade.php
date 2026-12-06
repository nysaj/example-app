
@extends('layouts.app')

@section('title', '記事ページ')
    
@section('content')
    
    <h2>ブログ記事一覧</h2>
    
    @forelse ($posts as $post)
        <article>
            <h3>{{ $post->title }}</h3>
            <p>{{ $post->body }}</p>
            <p>投稿者: {{ $post->user->name }}</p>
        </article>
    @empty
        <p>記事はまだ1件もありません。</p>    
    @endforelse

@endsection

