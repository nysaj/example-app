
@extends('layouts.app')

@section('title', 'プロフィールページ')
    
@section('content')
    
    <h1>Profile</h1>

    <h2>ようこそ {{ $name }}さん！</h2>

    @if ($is_admin)
        <p>あなたは管理者です</p>
    @else
        <p>あなたは一般peopleです</p>
    @endif

    <h2>習得スキル</h2>
    <ul>
        @foreach ($skills as $skill)
            <li>{{ $skill }}</li>            
        @endforeach
    </ul>

    {{-- ログイン状態なら表示 --}}
    @auth
        <p>ログイン中です</p>
        <button>ログアウト</button>
    @endauth
    @guest
        <button>ログイン</button>
    @endguest

    <img src="{{ asset('images/Octocat-400x400.png') }}" alt="Octocat">

    <x-alert bg="bg-gray-800" role="alert">
        <h1>Test</h1>
        <x-slot:title>
            お知らせ
        </x-slot:title>
        プロフィール画面が読み込まれました。
    </x-alert>

@endsection

