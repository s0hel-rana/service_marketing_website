<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\CaseStudy;
use App\Models\Milestone;
use App\Models\Achievement;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class CaseStudyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (\request()->ajax()) {
            $cases = CaseStudy::with('category')->latest();
            return DataTables::of($cases)
                ->addIndexColumn()
                ->editColumn('title', function ($row) {
                    return strlen(strip_tags($row->title)) > 30
                        ? substr(strip_tags($row->title), 0, 30) . '...'
                        : strip_tags($row->title);
                })
                ->editColumn('intro', function ($row) {
                    return strlen(strip_tags($row->intro)) > 30
                        ? substr(strip_tags($row->intro), 0, 30) . '...'
                        : strip_tags($row->intro);
                })
                ->addColumn('image', function ($row) {
                    return '<img src="' . asset($row->image) . '" width="100px" height="100px">';
                })
                 ->addColumn('status', function ($row) {
                    return showStatus($row->status);
                })
                ->addColumn('action', function ($row) {
                    return view('admin.case_study.action', compact('row'));
                })
                ->addColumn('created_at', function ($row) {
                    return view('common.created_at',compact('row'));
                })
                ->rawColumns(['status','title','intro','image','action','created_at'])
                ->make(true);
        }

        return view('admin.case_study.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $testimonials = Testimonial::all();
        $categories = Category::all();
        return view('admin.case_study.create',compact('categories','testimonials'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // return $request->all();
        $validated = $request->validate([
            'title' => 'required',
            // 'sub_title' => 'nullable',
            'image' => 'nullable',
            'intro' => 'nullable',
            'category_id' => 'nullable',
            'details_image' => 'nullable',
            'video_url' => 'nullable',
            'testimonial_id' => 'nullable',
            'content' => 'nullable',
            'status' => 'required',
        ]);
        DB::beginTransaction();
        try {
            $validated['slug'] = str_replace(' ', '-', strtolower($request->title));

            if ($request->case_image_baseImage != null) {
                $baseImage = $request->case_image_baseImage;

                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "case-" . time() . ".png";
                $location = public_path('upload/case/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['image'] = 'upload/case/' . $image_name;
            }

            if ($request->details_image_baseImage != null) {
                $baseImage = $request->details_image_baseImage;

                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "case_details-" . time() . ".png";
                $location = public_path('upload/case/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['details_image'] = 'upload/case/' . $image_name;
            }

            $case = CaseStudy::create($validated);

            /** 🏆 Handle Achievements */
            $ratings = $request->rating ?? [];
            $achievementDescriptions = $request->achievement_description ?? []; // separate description
            $achievementImages = $request->file('achievement_image') ?? [];

            foreach ($ratings as $index => $rating) {
                $imagePath = null;

                if (isset($achievementImages[$index])) {
                    $file = $achievementImages[$index];
                    $filename = 'achievement-' . time() . '-' . $index . '.' . $file->getClientOriginalExtension();
                    $location = public_path('upload/achievements/');
                    if (!file_exists($location)) mkdir($location, 0755, true);
                    $file->move($location, $filename);
                    $imagePath = 'upload/achievements/' . $filename;
                }

                Achievement::create([
                    'case_study_id' => $case->id,
                    'rating' => $rating,
                    'description' => $achievementDescriptions[$index] ?? null,
                    'image' => $imagePath,
                ]);
            }

            // /** 🧩 Handle Milestones */
            $periods = $request->period_type ?? [];
            $milestoneTitles = $request->milestone_title ?? []; // separate title
            $tasks = $request->task ?? [];
            $milestoneDescriptions = $request->milestone_description ?? []; // separate description
            $milestoneImages = $request->file('milestone_image') ?? [];

            foreach ($milestoneTitles as $index => $milestone_title) {
                $imagePath = null;

                if (isset($milestoneImages[$index])) {
                    $file = $milestoneImages[$index];
                    $filename = 'milestone-' . time() . '-' . $index . '.' . $file->getClientOriginalExtension();
                    $location = public_path('upload/milestones/');
                    if (!file_exists($location)) mkdir($location, 0755, true);
                    $file->move($location, $filename);
                    $imagePath = 'upload/milestones/' . $filename;
                }

                Milestone::create([
                    'case_study_id' => $case->id,
                    'period_type' => $periods[$index] ?? null,
                    'milestone_title' => $milestone_title,
                    'task' => $tasks[$index] ?? null,
                    'milestone_description' => $milestoneDescriptions[$index] ?? null,
                    'image' => $imagePath,
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }
        notify()->success('Data has been saved successfully!');

        return redirect()->route('case-studies.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $case = CaseStudy::with(['achievements', 'milestones'])->findOrFail(decrypt($id));
        $categories = Category::all();
        $testimonials = Testimonial::all();
        return view('admin.case_study.edit', compact('case','categories','testimonials'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $validated = $request->validate([
        'title' => 'required',
        'sub_title' => 'nullable',
        'image' => 'nullable',
        'intro' => 'required',
        'category_id' => 'required',
        'details_image' => 'nullable',
        'video_url' => 'nullable',
        'testimonial_id' => 'nullable',
        'content' => 'nullable',
        'status' => 'required',
    ]);

    DB::beginTransaction();
    try {
        $case = CaseStudy::findOrFail($id);
        $validated['slug'] = str_replace(' ', '-', strtolower($validated['title']));

        // Main case image
        if (!empty($request->case_image_baseImage)) {
            if ($case->image && file_exists(public_path($case->image))) unlink(public_path($case->image));

            $baseImage = $request->case_image_baseImage;
            $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
            $image = base64_decode($base64_str);
            $image_name = "case-" . time() . ".png";
            $location = public_path('upload/case/');
            if (!file_exists($location)) mkdir($location, 0755, true);
            file_put_contents($location . '/' . $image_name, $image);
            $validated['image'] = 'upload/case/' . $image_name;
        }

        // Details image
        if (!empty($request->details_image_baseImage)) {
            if ($case->details_image && file_exists(public_path($case->details_image))) unlink(public_path($case->details_image));

            $baseImage = $request->details_image_baseImage;
            $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
            $image = base64_decode($base64_str);
            $image_name = "case_details-" . time() . ".png";
            $location = public_path('upload/case/');
            if (!file_exists($location)) mkdir($location, 0755, true);
            file_put_contents($location . '/' . $image_name, $image);
            $validated['details_image'] = 'upload/case/' . $image_name;
        }

        $case->update($validated);

        /** 🏆 Achievements **/
        $ratings = $request->rating ?? [];
        $descriptions = $request->achievement_description ?? [];
        $achievementImages = $request->file('achievement_image') ?? [];

        foreach ($ratings as $i => $rating) {
            $achievement = $case->achievements()->skip($i)->first();
            $imagePath = $achievement ? $achievement->image : null;

            // If new image uploaded → replace
            if (isset($achievementImages[$i])) {
                if ($imagePath && file_exists(public_path($imagePath))) unlink(public_path($imagePath));

                $file = $achievementImages[$i];
                $filename = 'achievement-' . time() . '-' . $i . '.' . $file->getClientOriginalExtension();
                $location = 'upload/achievements/';
                if (!file_exists($location)) mkdir($location, 0755, true);
                $file->move($location, $filename);
                $imagePath = $location . $filename;
            }

            if ($achievement) {
                $achievement->update([
                    'rating' => $rating,
                    'description' => $descriptions[$i] ?? null,
                    'image' => $imagePath,
                ]);
            } else {
                Achievement::create([
                    'case_study_id' => $case->id,
                    'rating' => $rating,
                    'description' => $descriptions[$i] ?? null,
                    'image' => $imagePath,
                ]);
            }
        }

        /** 🧩 Milestones **/
        $periods = $request->period_type ?? [];
        $titles = $request->milestone_title ?? [];
        $tasks = $request->task ?? [];
        $descriptions = $request->milestone_description ?? [];
        $milestoneImages = $request->file('milestone_image') ?? [];

        foreach ($titles as $i => $title) {
            $milestone = $case->milestones()->skip($i)->first();
            $imagePath = $milestone ? $milestone->image : null;

            if (isset($milestoneImages[$i])) {
                if ($imagePath && file_exists(public_path($imagePath))) unlink(public_path($imagePath));

                $file = $milestoneImages[$i];
                $filename = 'milestone-' . time() . '-' . $i . '.' . $file->getClientOriginalExtension();
                $location = 'upload/milestones/';
                if (!file_exists($location)) mkdir($location, 0755, true);
                $file->move($location, $filename);
                $imagePath = $location . $filename;
            }

            if ($milestone) {
                $milestone->update([
                    'period_type' => $periods[$i] ?? null,
                    'milestone_title' => $title,
                    'task' => $tasks[$i] ?? null,
                    'milestone_description' => $descriptions[$i] ?? null,
                    'image' => $imagePath,
                ]);
            } else {
                Milestone::create([
                    'case_study_id' => $case->id,
                    'period_type' => $periods[$i] ?? null,
                    'milestone_title' => $title,
                    'task' => $tasks[$i] ?? null,
                    'milestone_description' => $descriptions[$i] ?? null,
                    'image' => $imagePath,
                ]);
            }
        }

        DB::commit();
        notify()->success('Data Updated successfully!');
        return redirect()->route('case-studies.index');

    } catch (\Exception $e) {
        DB::rollBack();
        report($e);
        notify()->info('Something went wrong!');
        return back()->withInput();
    }
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::beginTransaction();
        try {
            $case = CaseStudy::findOrFail(decrypt($id));

            // Delete case main image from public path if it exists
            if ($case->image && file_exists(public_path($case->image))) {
                unlink(public_path($case->image));
            }
            // Delete case details image from public path if it exists
            if ($case->details_image && file_exists(public_path($case->details_image))) {
                unlink(public_path($case->details_image));
            }
            // Delete the case record
            $case->delete();
            DB::commit();
            notify()->success('Data Deleted successfully!');
            return redirect()->route('case-studies.index');
        } catch (\Exception $e) {
            DB::rollBack();
            report($e); // Optional: helpful for debugging
            notify()->info('Something went wrong!');
            return back();
        }
    }
}
