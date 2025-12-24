<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Partner;
use App\Models\ProjectBook;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use App\Mail\ProjectBookMail;
use App\Models\PrivacyPolicy;
use App\Models\TermsCondition;
use App\Mail\PlanRequestSubmitted;
use App\Mail\ProjectBookAdminMail;
use App\Models\RecommendedService;
use App\Models\CustomerServiceType;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Models\CustomerServicePackage;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $sliders = \App\Models\Slider::where('status', 'active')->get();
        $testimonials = \App\Models\Testimonial::where('status', 'active')->get();
        $blogs = \App\Models\Blog::where('status', 'active')->take(3)->get();
        $totalBlogs = \App\Models\Blog::where('status', 'active')->count();
        $faqs = \App\Models\Faq::where('status', 'active')->get();
        $skills = \App\Models\Skill::where('status', 'active')->get();
        $services = \App\Models\Service::where('status', 'active')->take(4)->get();
        $totalServices = \App\Models\Service::where('status', 'active')->count();
        $categories = \App\Models\Category::with(['casestudies' => function ($query) {
            $query->where('status', 'active')->take(4);
        }])->where('status', 1)->get();

        $totalCaseStudies = \App\Models\CaseStudy::where('status', 'active')->count();

        $teams = \App\Models\Team::where('status','active')->paginate(3);
        $reviews = \App\Models\PilotReview::where('status','active')->take(3)->get();
        $partners = Partner::where('status','active')->get();

        // ✅ Handle AJAX request for teams
        if ($request->ajax()) {
            return view('frontend.partials.team_list', compact('teams'))->render();
        }
        return view('frontend.index', compact(
            'sliders',
            'testimonials',
            'blogs',
            'totalBlogs',
            'faqs',
            'skills',
            'services',
            'totalServices',
            'categories',
            'totalCaseStudies',
            'teams',
            'reviews',
            'partners'
        ));
    }

    public function planRequestStore(Request $request)
    {
        // return $request->all();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'business_name' => 'nullable|string|max:255',
            'linkedin' => 'nullable|url|max:255',
            'webside_url' => 'nullable|url|max:255',
            'message' => 'nullable|string',
            'plan_id' => 'required',
            'billing_period' => 'required|in:monthly,yearly',
            'price' => 'required'
        ]);

        try {
            $planRequest = \App\Models\PlanRequest::create($validated);
         // Send email
            Mail::to($validated['email'])
            ->cc('icpcast@genzmarketing.agency')
            ->send(new PlanRequestSubmitted($planRequest));

            return redirect()->route('home')->with('success', 'Plan request submitted successfully!');

        } catch (\Exception $e) {
            return redirect()->route('home')->with('error', 'Failed to send email.. Please try again.');
        }
    }

    public function projectBookSubmit(Request $request)
    {
        // return $request->all();
        // ✅ Validation
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email',
            'phone'    => 'required|string|max:20',
            'linkedin' => 'nullable|url',
            'website'  => 'nullable|url',
            'budget'   => 'required',
            'message'  => 'required|string',
            'type'     => 'nullable|string',
            'item_id'  => 'nullable|integer',
            'item_type'=> 'nullable|string',
            'timezone' => 'nullable'
        ]);

         // ✅ Save to database
        $projectBook = ProjectBook::create($validated);

        // ✅ Load relation (important for morphTo)
        $projectBook->load('item');
         // Send Email to Admin
        Mail::to('marketing@genzmarketing.xyz')->cc('sajjad@timerni.com')->send(new ProjectBookAdminMail($projectBook));

        // Optional: also send a confirmation to the user
        Mail::to($projectBook->email)->cc('sajjad@timerni.com')->send(new ProjectBookMail($projectBook));

        // ✅ Redirect with success
        return redirect()->back()->with('success', 'Project request submitted successfully!');
    }


    public function about(Request $request)
    {
        $faqs = \App\Models\Faq::where('status', 'active')->get();
        $teams = \App\Models\Team::where('status',1)->paginate(3);
        // ✅ Handle AJAX request for teams
        if ($request->ajax()) {
            return view('frontend.partials.team_list', compact('teams'))->render();
        }
        return view('frontend.about.about_us', compact('teams', 'faqs'));
    }

    public function serviceCustomer()
    {
        $partnerOvercomes = \App\Models\PartnerOutcomeSlider::where('status', 'active')->get();
        $recommendedServices = \App\Models\RecommendedService::where('status', 'active')->get();
        $categories = \App\Models\Category::with('casestudies')->where('status',1)->get();
        $testimonials = \App\Models\Testimonial::where('status', 'active')->get();
        $faqs = \App\Models\Faq::where('status', 'active')->get();
        return view('frontend.service_customer.index', compact('testimonials', 'faqs','categories','partnerOvercomes','recommendedServices'));
    }

    public function CustomerServiceDetails($slug)
    {
        // dd('okay');
        $packages = \App\Models\PackageSlider::where('status', 'active')->get();
        // Fetch customer service with packages relationship
        $customerService = CustomerServiceType::where('slug', $slug)
            ->where('status', 1)
            ->with('service') // Customer service relationship
            ->with([
                'packages' => function ($query) {
                    $query->where('status', 1)
                        ->orderBy('sort_order', 'asc')
                        ->with([
                            'featureHeadings' => function ($q) {
                                $q->select('id', 'customer_service_package_id', 'title', 'sort_order')
                                    ->orderBy('sort_order', 'asc');
                            }
                        ]);
                }
            ])
            ->firstOrFail();

        // dd($customerService->service);

        // Increment views
        if($customerService->service)
        {

            $customerService->service->increment('views');
        }

        // Fetch recommended services
        $recommendedServices = RecommendedService::where('status', 'active')
            ->get();

        // Fetch testimonials
        $testimonials = Testimonial::where('status', 'active')
            ->latest()
            ->get();

        return view('frontend.service_customer.solo_entrepreneur', compact(
            'customerService',
            'testimonials',
            'recommendedServices',
            'packages'
        ));
    }

    /**
     * Display packages page with dynamic service types and packages
     */
    public function package()
    {
        $packages = \App\Models\PackageSlider::where('status', 'active')->get();
        $recommendedServices = \App\Models\RecommendedService::where('status', 'active')->get();
        // Get all active service types with their active packages
        $customerServiceTypes = CustomerServiceType::where('status', 1)
            ->with(['packages' => function ($query) {
                $query->where('status', 'active')
                    ->with(['featureHeadings' => function ($q) {
                        $q->with(['featureItems']);
                    }]);
            }])
            ->get();

        // Get featured/popular packages for highlights
        $featuredPackages = CustomerServicePackage::where('status', 'active')
            ->where('is_featured', 1)
            ->with(['serviceType', 'featureHeadings.featureItems'])
            ->limit(3)
            ->get();

        $popularPackages = CustomerServicePackage::where('status', 'active')
            ->where('is_popular', 1)
            ->with(['serviceType', 'featureHeadings.featureItems'])
            ->limit(3)
            ->get();

        return view('frontend.package.index', compact('customerServiceTypes', 'featuredPackages', 'popularPackages', 'packages', 'recommendedServices'));
    }

    /**
     * Get packages by service type (AJAX)
     */
    public function getPackagesByServiceType($serviceTypeId)
    {
        $packages = CustomerServicePackage::where('customer_service_type_id', $serviceTypeId)
            ->where('status', 'active')
            ->with(['featureHeadings.featureItems'])
            ->get()
            ->groupBy('package_tier');

        return response()->json([
            'success' => true,
            'packages' => $packages
        ]);
    }

    /**
     * Get package details (AJAX)
     */
    public function getPackageDetails($packageId)
    {
        $package = CustomerServicePackage::where('status', 'active')
            ->with(['serviceType', 'featureHeadings.featureItems'])
            ->findOrFail($packageId);

        return response()->json([
            'success' => true,
            'package' => $package
        ]);
    }

    public function termCondition()
    {
        $terms = TermsCondition::first();
        return view('frontend.partials.term_condition', compact('terms'));
    }

    public function privacyPolicy()
    {
        $privacy = PrivacyPolicy::first();
        return view('frontend.partials.privacy_policy', compact('privacy'));
    }
}
