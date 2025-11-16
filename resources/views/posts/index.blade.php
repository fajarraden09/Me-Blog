<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Blog Portofolio</title>
    <style>
        body{ font-family: sans-serif; line-height: 1.6; padding: 20px;}
        .post { border-bottom: 1px solid #ccc; padding-bottom: 15px; margin-bottom: 15px;}
        .post h2 {margin: 0;}
        .post small { color: #555;}
        .post {position: fixed; top: 10px; right: 20px;}
    </style>
</head>
<body>
    
    <div class="nav">
        @if (Route::has('login'))
            @auth
                <a href="{{ url('/dashboard') }}">Dashboard</a>
            @else
            <a href="{{ route('login') }}">Login</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}">Register</a>
                @endif
            @endauth
        @endif
    </div>

    <h1>Selamat Datang di Blog Saya</h1>
    <hr>
    @forelse ($posts as $post)
        <article class="post">
            <h2>{{  $post->title }}</h2>
            <small>Ditulis oleh: {{ $post->user->name }} pada {{ $post->created_at->format('d M Y') }}</small>
            <p>{{ \Illuminate\Support\Str::limit($post->body, 200) }}</p>
        </article>
    @empty
        <p>Belum ada postingan.</p>
    @endempty
</body>
</html>