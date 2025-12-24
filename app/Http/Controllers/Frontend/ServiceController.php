<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class ServiceController extends Controller
{
    public function index()
    {
        $faqs = \App\Models\Faq::where('status', 'active')->get();
        $serviceCategories = \App\Models\ServiceCategory::with(['services' => function($query) {
        $query->where('status', 'active');
    }])
    ->where('status', 'active')
    ->get();
        return view('frontend.service.index', compact('serviceCategories','faqs'));
    }

    public function details($slug)
    {
        $service_detail = \App\Models\Service::with('overviews','outcome')->where('slug', $slug)->first();
        $faqs = \App\Models\Faq::where('status', 'active')->get();
        return view('frontend.service.details', compact('faqs','service_detail'));
    }

    public function ajaxSearch(Request $request)
{
    $query = $request->input('query', '');

    // Fetch services that match title
    $services = \App\Models\Service::with('category')
        ->when($query, function ($q) use ($query) {
            $q->where('title', 'like', "%{$query}%");
        })
        ->latest()
        ->get();

    return view('frontend.partials.service_list', compact('services'))->render();
}
}
