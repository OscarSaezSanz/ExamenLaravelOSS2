<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts de {{ $user->name }} - Blog</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            background: #f5f5f5;
            line-height: 1.6;
        }
        a { color: #0066cc; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .user-header, .post-card {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        h1, h2 { color: #333; }
        .post-meta { color: #666; font-size: 14px; }
        .user-email { color: #666; }
        .badge {
            background: #0066cc;
            color: white;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('blog.index') }}" class="back-link">← Volver al blog</a>
        
        <div class="user-header">
            <h1 class="user-name">{{ $user->name }}</h1>
            <div class="user-stats">
                <span>{{ $user->email }}</span>
                <span style="margin: 0 15px;">•</span>
                <span class="badge">{{ $user->posts->count() }} posts publicados</span>
            </div>
        </div>

        <h2 style="color: white; margin-bottom: 20px; font-size: 24px;">Posts de {{ $user->name }}</h2>

        @forelse($user->posts as $post)
        <div class="post-card">
            <h3 class="post-title">
                <a href="{{ route('blog.show', $post->id) }}">{{ $post->title }}</a>
            </h3>
            <div class="post-meta">
                Publicado el {{ $post->created_at->format('d/m/Y') }} 
                • <span class="badge">{{ $post->comments->count() }} comentarios</span>
            </div>
            <div class="post-content">
                {{ Str::limit($post->content, 200) }}
            </div>
        </div>
        @empty
        <div class="post-card">
            <p style="text-align: center; color: #666;">Este usuario aún no ha publicado ningún post.</p>
        </div>
        @endforelse
    </div>
</body>
</html>
