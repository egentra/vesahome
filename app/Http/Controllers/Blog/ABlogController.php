<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Models\Blog\Blog;
use App\Models\Blog\BlogCategory;
use App\Models\Blog\BlogTag;
use App\Models\Blog\BlogComment;
use Illuminate\Http\Request;

class ABlogController extends Controller
{
    /* ============================================================
     * BLOG LİSTELEME (blog-v1)
     * ============================================================ */
    public function index(Request $request)
    {
        $query = Blog::with(['category', 'tags'])
            ->where('is_active', 1)
            ->orderBy('published_at', 'desc');

        // Eğer kategori filtresi varsa
        if ($request->has('category')) {
            $slug = $request->category;
            $query->whereHas('category', fn($q) => $q->where('slug', $slug));
        }

        // Eğer tag filtresi varsa
        if ($request->has('tag')) {
            $slug = $request->tag;
            $query->whereHas('tags', fn($q) => $q->where('slug', $slug));
        }

        $blogs = $query->paginate(9);

        // Sidebar içerikleri
        $categories = BlogCategory::withCount('blogs')->orderBy('name')->get();
        $tags       = BlogTag::orderBy('name')->get();
        $recentPosts = Blog::where('is_active', 1)
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        return view('blog-v1', compact('blogs', 'categories', 'tags', 'recentPosts'));
    }


    /* ============================================================
     * BLOG DETAY SAYFASI (blog-details-v3)
     * ============================================================ */
    public function show(string $locale, string $slug)
    {
        $blog = Blog::with(['category', 'tags'])
            ->where('slug', $slug)
            ->where('is_active', 1)
            ->firstOrFail();

        $comments = BlogComment::where('blog_id', $blog->id)
            ->where('is_approved', 1)
            ->orderBy('created_at', 'desc')
            ->get();

        $recentPosts = Blog::where('is_active', 1)
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        $prev = Blog::where('published_at', '<', $blog->published_at)
            ->orderBy('published_at', 'desc')
            ->first();

        $next = Blog::where('published_at', '>', $blog->published_at)
            ->orderBy('published_at', 'asc')
            ->first();

        $relatedPosts = Blog::where('is_active', 1)
            ->where('id', '!=', $blog->id)
            ->where('category_id', $blog->category_id)
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        $categories = BlogCategory::withCount('blogs')->orderBy('name')->get();
        $tags       = BlogTag::orderBy('name')->get();

        return view('blog-details-v2', compact(
            'blog',
            'comments',
            'categories',
            'tags',
            'recentPosts',
            'prev',
            'next',
            'relatedPosts'
        ));
    }



    /* ============================================================
     * KATEGORİ FİLTRE (blog-v1)
     * ============================================================ */
    public function category($slug)
    {
        $category = BlogCategory::where('slug', $slug)->firstOrFail();

        $blogs = Blog::where('category_id', $category->id)
            ->where('is_active', 1)
            ->orderBy('published_at', 'desc')
            ->paginate(9);

        $categories = BlogCategory::withCount('blogs')->orderBy('name')->get();
        $tags = BlogTag::orderBy('name')->get();
        $recentPosts = Blog::where('is_active', 1)
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        return view('blog-v1', compact('blogs', 'categories', 'tags', 'recentPosts'));
    }


    /* ============================================================
     * TAG FİLTRE (blog-v1)
     * ============================================================ */
    public function tag($slug)
    {
        $tag = BlogTag::where('slug', $slug)->firstOrFail();

        $blogs = $tag->blogs()
            ->where('is_active', 1)
            ->orderBy('published_at', 'desc')
            ->paginate(9);

        $categories = BlogCategory::withCount('blogs')->orderBy('name')->get();
        $tags = BlogTag::orderBy('name')->get();
        $recentPosts = Blog::where('is_active', 1)
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        return view('blog-v1', compact('blogs', 'categories', 'tags', 'recentPosts'));
    }


    /* ============================================================
     * YORUM EKLEME
     * ============================================================ */
    public function storeComment(Request $request, $locale, $blogId)
    {
        $request->validate([
            'name'    => 'required|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'required|min:3',
            'parent_id' => 'nullable|integer'
        ]);

        $blog = Blog::where('id', $blogId)
            ->where('is_active', 1)
            ->firstOrFail();

        BlogComment::create([
            'blog_id'   => $blog->id,
            'name'      => $request->name,
            'email'     => $request->email,
            'comment'   => $request->message,
            'parent_id' => $request->parent_id ?? null,
            'is_approved' => 0, // onaysız başlasın
        ]);

        return redirect()
            ->route('blog.details', [$locale, $blog->slug])
            ->with('success', 'Yorumunuz alındı, yönetici onayından sonra yayınlanacak.');
    }
}
