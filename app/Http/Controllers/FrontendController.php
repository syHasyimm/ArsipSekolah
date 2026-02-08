<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;

class FrontendController extends Controller
{
    /**
     * Home / Landing Page
     */
    public function home()
    {
        return view('frontend.home');
    }

    /**
     * Sejarah Sekolah
     */
    public function sejarah()
    {
        return view('frontend.sejarah');
    }

    /**
     * Gallery
     */
    public function gallery(Request $request)
    {
        $query = Gallery::active()->latest();

        if ($request->has('category') && in_array($request->category, ['kegiatan', 'fasilitas', 'prestasi'])) {
            $query->where('category', $request->category);
        }

        $galleries = $query->paginate(12)->withQueryString();
        $activeCategory = $request->category;

        return view('frontend.gallery', compact('galleries', 'activeCategory'));
    }

    /**
     * Contact
     */
    public function contact()
    {
        return view('frontend.contact');
    }

    /**
     * Berita
     */
    public function berita(Request $request)
    {
        $query = \App\Models\Post::with(['user', 'categoryPost'])
            ->published()
            ->latest('published_at');
        
        // Filter by category if provided
        $activeCategory = null;
        if ($request->has('category')) {
            $activeCategory = \App\Models\CategoryPost::where('slug', $request->category)->first();
            if ($activeCategory) {
                $query->where('category_post_id', $activeCategory->id);
            }
        }
        
        $posts = $query->paginate(9)->withQueryString();
        
        $categories = \App\Models\CategoryPost::withCount(['posts' => function($query) {
            $query->where('status', 'published');
        }])->get();
        
        return view('frontend.berita', compact('posts', 'categories', 'activeCategory'));
    }

    /**
     * Show individual berita post
     */
    public function beritaShow(string $slug)
    {
        $post = \App\Models\Post::with(['user', 'categoryPost', 'comments.user'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();
        
        // Related posts from same category
        $relatedPosts = \App\Models\Post::with('categoryPost')
            ->published()
            ->where('id', '!=', $post->id)
            ->when($post->category_post_id, function($query) use ($post) {
                $query->where('category_post_id', $post->category_post_id);
            })
            ->latest('published_at')
            ->take(3)
            ->get();
        
        return view('frontend.berita-show', compact('post', 'relatedPosts'));
    }

    /**
     * Biodata Guru
     */
    public function guru()
    {
        $teachers = \App\Models\User::where('role', 'guru')->orderBy('name')->get();
        return view('frontend.guru', compact('teachers'));
    }

    /**
     * Show individual teacher profile
     */
    public function guruShow(\App\Models\User $teacher)
    {
        // Ensure we're only showing guru users
        if ($teacher->role !== 'guru') {
            abort(404);
        }

        $teacher->load('careerHistories');
        return view('frontend.guru-show', compact('teacher'));
    }
}
