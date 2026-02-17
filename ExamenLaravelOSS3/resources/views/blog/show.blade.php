<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} - Blog</title>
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
        .post-detail {
            background: white;
            padding: 25px;
            border-radius: 4px;
        }
        .post-title { font-size: 24px; margin-bottom: 15px; color: #333; }
        .post-meta { color: #666; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #ddd; }
        .post-content { color: #444; margin-bottom: 25px; }
        .comments-section { border-top: 1px solid #ddd; padding-top: 20px; }
        .comments-title { color: #333; margin-bottom: 15px; }
        .comment {
            background: #f9f9f9;
            padding: 12px;
            margin: 10px 0;
            border-left: 3px solid #0066cc;
        }
        .comment-author { font-weight: bold; }
        .comment-date { color: #999; font-size: 13px; }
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
        <a href="{{ route('blog.index') }}" class="back-link">← Volver a todos los posts</a>
        
        <div class="post-detail">
            <h1 class="post-title">{{ $post->title }}</h1>
            
            <div class="post-meta">
                <span>Autor: {{ $post->user->name }}</span>
                <span style="margin: 0 10px;">•</span>
                <span>{{ $post->created_at->format('d/m/Y H:i') }}</span>
                <span style="margin: 0 10px;">•</span>
                <span class="badge">{{ $post->comments->count() }} comentarios</span>
            </div>
            
            <div class="post-content">
                {{ $post->content }}
            </div>

            <div class="comments-section">
                <h2 class="comments-title">Comentarios ({{ $post->comments->count() }})</h2>
                
                @forelse($post->comments as $comment)
                <div class="comment">
                    <div class="comment-header">
                        <span class="comment-author">{{ $comment->user->name }}</span>
                        <span class="comment-date">{{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="comment-content">
                        {{ $comment->content }}
                    </div>
                </div>
                @empty
                <p style="color: #999; font-style: italic;">No hay comentarios aún.</p>
                @endforelse
            </div>
        </div>
    </div>
</body>
</html>
