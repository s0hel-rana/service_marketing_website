<?php

namespace App\Http\Controllers\Admin;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PartnerOutcomeSlider;
use Yajra\DataTables\Facades\DataTables;

class PartnerOutcomeSliderController extends Controller
{
    public function index()
    {
        if (\request()->ajax()) {
            $outcomes = PartnerOutcomeSlider::with('testimonial')->latest();
            return DataTables::of($outcomes)
                ->addIndexColumn()
                ->addColumn('image', function ($row) {
                    return '<img src="' . asset($row->image) . '" width="100px" height="100px">';
                })
                ->addColumn('action', function ($row) {
                    return view('admin.outcome.action', compact('row'));
                })
                ->addColumn('created_at', function ($row) {
                    return view('common.created_at',compact('row'));
                })
                 ->addColumn('status', function ($row) {
                    return showStatus($row->status);
                })
                ->rawColumns(['status','image','action','created_at'])
                ->make(true);
        }

        return view('admin.outcome.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $testimonials = Testimonial::all();
        return view('admin.outcome.create',compact('testimonials'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'company' => 'required',
            'title' => 'required',
            'image' => 'nullable',
            'country' => 'nullable',
            'line1' => 'nullable',
            'line1_percent' => 'nullable',
            'line2' => 'nullable',
            'line2_percent' => 'nullable',
            'description' => 'nullable',
            'testimonial_id' => 'nullable',
            'status' => 'required',
        ]);
        DB::beginTransaction();
        try {
            if ($request->outcome_image_baseImage != null) {
                $baseImage = $request->outcome_image_baseImage;

                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "outcome-" . time() . ".png";
                $location = public_path('upload/outcome/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['image'] = 'upload/outcome/' . $image_name;
            }

            PartnerOutcomeSlider::create($validated);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }
        notify()->success('Data has been saved successfully!');

        return redirect()->route('partner-outcomes.index');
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
        $outcome = PartnerOutcomeSlider::findOrFail(decrypt($id));
        $testimonials = Testimonial::all();
        return view('admin.outcome.edit', compact('outcome','testimonials'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'company' => 'required',
            'title' => 'required',
            'image' => 'nullable',
            'country' => 'nullable',
            'line1' => 'nullable',
            'line1_percent' => 'nullable',
            'line2' => 'nullable',
            'line2_percent' => 'nullable',
            'description' => 'nullable',
            'testimonial_id' => 'nullable',
            'status' => 'required',
        ]);

        DB::beginTransaction();
        try {
            $outcome = PartnerOutcomeSlider::findOrFail($id);
            // Handle main outcome image
            if (!empty($request->outcome_image_baseImage)) {
                if ($outcome->image && file_exists(public_path($outcome->image))) {
                    unlink(public_path($outcome->image));
                }

                $baseImage = $request->outcome_image_baseImage;
                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "outcome-" . time() . ".png";
                $location = public_path('upload/outcome/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['image'] = 'upload/outcome/' . $image_name;
            }

            $outcome->update($validated);
            DB::commit();

            notify()->success('Data Updated successfully!');
            return redirect()->route('partner-outcomes.index');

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
            $outcome = PartnerOutcomeSlider::findOrFail(decrypt($id));

            // Delete outcome main image from public path if it exists
            if ($outcome->image && file_exists(public_path($outcome->image))) {
                unlink(public_path($outcome->image));
            }
            // Delete the outcome record
            $outcome->delete();
            DB::commit();
            notify()->success('Data Deleted successfully!');
            return redirect()->route('partner-outcomes.index');
        } catch (\Exception $e) {
            DB::rollBack();
            report($e); // Optional: helpful for debugging
            notify()->info('Something went wrong!');
            return back();
        }
    }
}
