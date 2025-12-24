<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Blog;
use App\Models\Category;
use App\Models\CaseStudy;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CaseStudyController extends Controller
{
    public function index()
    {
        $faqs = \App\Models\Faq::where('status', 'active')->get();
        $testimonials = \App\Models\Testimonial::where('status', 'active')->get();
        $categories = \App\Models\Category::with(['casestudies' => function($query) {
        $query->where('status', 'active');
        }])
        ->where('status', 'active')
        ->get();
        return view('frontend.case_study.index',compact('categories','faqs','testimonials'));
    }

    public function details($slug)
    {
        $partnerOvercomes = \App\Models\PartnerOutcomeSlider::where('status', 'active')->get();
        $faqs = \App\Models\Faq::where('status', 'active')->get();
        $testimonials = \App\Models\Testimonial::where('status', 'active')->get();
        $caseStudy = \App\Models\CaseStudy::with('category','achievements','milestones','testimonial')->where('slug', $slug)->first();
        return view('frontend.case_study.details',compact('faqs','testimonials','caseStudy','partnerOvercomes'));
    }
}
