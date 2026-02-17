<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estadísticas del Blog</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
            background: #f5f5f5;
            line-height: 1.6;
        }
        a { color: #0066cc; text-decoration: none; }
        a:hover { text-decoration: underline; }
        header, .stats-card {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        h1, h2 { color: #333; }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
            gap: 20px;
        }
        .user-item, .post-item {
            padding: 12px;
            background: #f9f9f9;
            margin-bottom: 10px;
            border-left: 3px solid #0066cc;
        }
        .user-email { color: #666; font-size: 14px; }
        .badge {
            background: #0066cc;
            color: white;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 12px;
            margin-left: 5px;
        }
        .rank {
            display: inline-block;
            background: #0066cc;
            color: white;
            width: 25px;
            height: 25px;
            text-align: center;
            line-height: 25px;
            border-radius: 50%;
            margin-right: 10px;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('blog.index') }}" class="back-link">← Volver al blog</a>
        
        <header>
            <h1>Estadísticas del Blog</h1>
            <p>Análisis de usuarios más activos y posts más populares</p>
        </header>

        <div class="stats-grid">
            <!-- Usuarios más activos -->
            <div class="stats-card">
                <h2 class="stats-title">Usuarios más activos</h2>
                @foreach($users as $index => $user)
                <div class="user-item">
                    <div class="rank">{{ $index + 1 }}</div>
                    <div class="user-info">
                        <div class="user-name">
                            <a href="{{ route('blog.user', $user->id) }}">{{ $user->name }}</a>
                        </div>
                        <div class="user-email">{{ $user->email }}</div>
                    </div>
                    <div class="stats-badges">
                        <span class="badge">{{ $user->posts_count }} posts</span>
                        <span class="badge success">{{ $user->comments_count }} comentarios</span>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Posts más comentados -->
            <div class="stats-card">
                <h2 class="stats-title">Posts más populares</h2>
                @foreach($popularPosts as $index => $post)
                <div class="post-item">
                    <div class="rank">{{ $index + 1 }}</div>
                    <div class="user-info">
                        <div class="post-title-text">
                            <a href="{{ route('blog.show', $post->id) }}">{{ Str::limit($post->title, 50) }}</a>
                        </div>
                        <div class="user-email">
                            Por {{ $post->user->name }}
                        </div>
                    </div>
                    <div class="stats-badges">
                        <span class="badge warning">{{ $post->comments_count }} comentarios</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>
