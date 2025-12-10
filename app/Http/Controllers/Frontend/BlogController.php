<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Faq;
use App\Models\Blog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('query', '');

        $blogs = Blog::where('status', 'active')
            ->when($query, function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%");
            })
            ->latest()
            ->paginate(6) // change items per page as needed
            ->appends(['query' => $query]);

        $faqs = Faq::where('status', 'active')->get();

        // If AJAX request → return only blog cards
        if ($request->ajax()) {
            return view('frontend.blog.blog_card', compact('blogs'))->render();
        }

        return view('frontend.blog.index', compact('blogs', 'faqs'));
    }
    public function details($slug)
    {
        $blog_detail = Blog::where('slug', $slug)->first();
        $faqs = Faq::where('status', 'active')->get();
        $blogs = Blog::where('status', 'active')->latest()->take(6)->get();
        $totalBlogs = Blog::where('status', 'active')->count();
        return view('frontend.blog.details', compact('blog_detail','faqs','blogs','totalBlogs'));
    }

    public function ajaxSearch(Request $request)
    {
        $query = $request->input('query', '');

        $blogs = Blog::when($query, function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%");
            })
            ->latest()
            ->paginate(6)
            ->appends(['query' => $query]);

        return view('frontend.blog.blog_card', compact('blogs'))->render();
    }
}
