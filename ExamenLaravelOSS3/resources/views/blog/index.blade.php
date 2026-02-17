<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Lista de Posts</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            background: #f5f5f5;
            line-height: 1.6;
        }
        h1 { color: #333; }
        a { color: #0066cc; text-decoration: none; }
        a:hover { text-decoration: underline; }
        header {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .nav-links a { margin-right: 20px; }
        .post-card {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .post-title { font-size: 20px; margin-bottom: 10px; color: #333; }
        .post-meta { color: #666; font-size: 14px; margin-bottom: 15px; }
        .post-content { color: #444; margin-bottom: 15px; }
        .comments-section { border-top: 1px solid #ddd; padding-top: 15px; margin-top: 10px; }
        .comments-title { font-size: 16px; color: #333; margin-bottom: 10px; }
        .comment {
            background: #f9f9f9;
            padding: 10px;
            margin: 8px 0;
            border-left: 3px solid #0066cc;
        }
        .comment-author { font-weight: bold; margin-bottom: 4px; }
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
        <header>
            <h1>Blog de Laravel</h1>
            <p>Sistema de blog con relaciones de modelos y carga ansiosa</p>
        </header>

        @forelse($posts as $post)
        <div class="post-card">
            <h2 class="post-title">
                <a href="{{ route('blog.show', $post->id) }}">{{ $post->title }}</a>
            </h2>
            <div class="post-meta">
                Por {{ $post->user->name }} 
                • {{ $post->created_at->format('d/m/Y') }} 
                • <span class="badge">{{ $post->comments->count() }} comentarios</span>
            </div>
            <div class="post-content">
                {{ Str::limit($post->content, 200) }}
            </div>

            @if($post->comments->count() > 0)
            <div class="comments-section">
                <h3 class="comments-title">Comentarios recientes:</h3>
                @foreach($post->comments->take(3) as $comment)
                <div class="comment">
                    <div class="comment-author">{{ $comment->user->name }}</div>
                    <div class="comment-content">{{ Str::limit($comment->content, 100) }}</div>
                </div>
                @endforeach
                @if($post->comments->count() > 3)
                <p style="margin-top: 10px; color: #0066cc;">
                    <a href="{{ route('blog.show', $post->id) }}">Ver todos los {{ $post->comments->count() }} comentarios →</a>
                </p>
                @endif
            </div>
            @endif
        </div>
        @empty
        <div class="post-card">
            <p style="text-align: center; color: #666;">No hay posts disponibles. Ejecuta los seeders para generar datos.</p>
        </div>
        @endforelse
    </div>
</body>
</html>
