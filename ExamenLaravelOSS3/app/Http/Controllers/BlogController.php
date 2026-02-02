<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Muestra todos los posts con sus comentarios y autores (eager loading)
     */
    public function index()
    {
        // Carga ansiosa (eager loading) de relaciones para evitar N+1 queries
        $posts = Post::with(['user', 'comments.user'])
            ->latest()
            ->get();

        return view('blog.index', compact('posts'));
    }

    /**
     * Muestra un post específico con sus comentarios y autores
     */
    public function show($id)
    {
        // Carga ansiosa de relaciones
        $post = Post::with(['user', 'comments.user'])
            ->findOrFail($id);

        return view('blog.show', compact('post'));
    }

    /**
     * Muestra los posts de un usuario específico
     */
    public function userPosts($userId)
    {
        $user = User::with(['posts.comments.user'])
            ->findOrFail($userId);

        return view('blog.user-posts', compact('user'));
    }

    /**
     * Estadísticas del blog
     */
    public function stats()
    {
        // Obtener usuarios con conteo de posts y comentarios
        $users = User::withCount(['posts', 'comments'])
            ->having('posts_count', '>', 0)
            ->orderBy('posts_count', 'desc')
            ->get();

        // Posts con más comentarios
        $popularPosts = Post::with('user')
            ->withCount('comments')
            ->orderBy('comments_count', 'desc')
            ->limit(5)
            ->get();

        return view('blog.stats', compact('users', 'popularPosts'));
    }
}
