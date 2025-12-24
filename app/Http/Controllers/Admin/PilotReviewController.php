<?php

namespace App\Http\Controllers\Admin;

use App\Models\PilotReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class PilotReviewController extends Controller
{
    public function index()
    {
        if (\request()->ajax()) {
            $reviews = PilotReview::latest();
            return DataTables::of($reviews)
                ->addIndexColumn()
                ->addColumn('image', function ($row) {
                    return '<img src="' . asset($row->image) . '" width="100px" height="100px">';
                })
                ->addColumn('action', function ($row) {
                    return view('admin.review.action', compact('row'));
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

        return view('admin.review.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.review.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'review_title' => 'required',
            'image' => 'nullable',
            'review_link' => 'nullable',
            'status' => 'required',
        ]);
        DB::beginTransaction();
        try {
            if ($request->review_image_baseImage != null) {
                $baseImage = $request->review_image_baseImage;

                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "review-" . time() . ".png";
                $location = public_path('upload/review/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['image'] = 'upload/review/' . $image_name;
            }

            PilotReview::create($validated);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }
        notify()->success('Data has been saved successfully!');

        return redirect()->route('reviews.index');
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
        $review = PilotReview::findOrFail(decrypt($id));
        return view('admin.review.edit', compact('review'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'review_title' => 'required',
            'image' => 'nullable',
            'review_link' => 'nullable',
            'status' => 'required',
        ]);

        DB::beginTransaction();
        try {
            $review = PilotReview::findOrFail($id);
            // Handle main review image
            if (!empty($request->review_image_baseImage)) {
                if ($review->image && file_exists(public_path($review->image))) {
                    unlink(public_path($review->image));
                }

                $baseImage = $request->review_image_baseImage;
                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "review-" . time() . ".png";
                $location = public_path('upload/review/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['image'] = 'upload/review/' . $image_name;
            }

            $review->update($validated);
            DB::commit();

            notify()->success('Data Updated successfully!');
            return redirect()->route('reviews.index');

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
            $review = PilotReview::findOrFail(decrypt($id));

            // Delete review main image from public path if it exists
            if ($review->image && file_exists(public_path($review->image))) {
                unlink(public_path($review->image));
            }
            // Delete the review record
            $review->delete();
            DB::commit();
            notify()->success('Data Deleted successfully!');
            return redirect()->route('reviews.index');
        } catch (\Exception $e) {
            DB::rollBack();
            report($e); // Optional: helpful for debugging
            notify()->info('Something went wrong!');
            return back();
        }
    }
}
