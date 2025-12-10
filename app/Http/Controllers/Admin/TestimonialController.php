<?php

namespace App\Http\Controllers\Admin;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class TestimonialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (\request()->ajax()) {
            $testimonials = Testimonial::latest();
            return DataTables::of($testimonials)
                ->addIndexColumn()
                ->editColumn('content', function ($row) {
                    return strlen(strip_tags($row->content)) > 30
                        ? substr(strip_tags($row->content), 0, 30) . '...'
                        : strip_tags($row->content);
                })
                ->addColumn('image', function ($row) {
                    return '<img src="' . asset($row->image) . '" width="100px" height="100px">';
                })
                ->addColumn('action', function ($row) {
                    return view('admin.testimonial.action', compact('row'));
                })
                ->addColumn('created_at', function ($row) {
                    return view('common.created_at',compact('row'));
                })
                 ->addColumn('status', function ($row) {
                    return showStatus($row->status);
                })
                ->rawColumns(['status','content','image','action','created_at'])
                ->make(true);
        }

        return view('admin.testimonial.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.testimonial.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'name' => 'required',
            'image' => 'nullable',
            'content' => 'nullable',
            'video_url' => 'nullable',
            'company_logo' => 'nullable',
            'designation' => 'required',
            'status' => 'required',
        ]);
        DB::beginTransaction();
        try {
            if ($request->testimonial_image_baseImage != null) {
                $baseImage = $request->testimonial_image_baseImage;

                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "testimonial-" . time() . ".png";
                $location = public_path('upload/testimonial/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['image'] = 'upload/testimonial/' . $image_name;
            }
            //handle company logo
            if ($request->company_logo_baseImage != null) {
                $baseImage = $request->company_logo_baseImage;

                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "company-logo-" . time() . ".png";
                $location = public_path('upload/testimonial/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['company_logo'] = 'upload/testimonial/' . $image_name;
            }

            Testimonial::create($validated);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }
        notify()->success('Data has been saved successfully!');

        return redirect()->route('testimonials.index');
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
        $testimonial = Testimonial::findOrFail(decrypt($id));
        return view('admin.testimonial.edit', compact('testimonial'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required',
            'image' => 'nullable',
            'content' => 'nullable',
            'video_url' => 'nullable',
            'company_logo' => 'nullable',
            'designation' => 'required',
            'status' => 'required',
        ]);

        DB::beginTransaction();
        try {
            $testimonial = Testimonial::findOrFail($id);
            // Handle main testimonial image
            if (!empty($request->testimonial_image_baseImage)) {
                if ($testimonial->image && file_exists(public_path($testimonial->image))) {
                    unlink(public_path($testimonial->image));
                }

                $baseImage = $request->testimonial_image_baseImage;
                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "testimonial-" . time() . ".png";
                $location = public_path('upload/testimonial/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['image'] = 'upload/testimonial/' . $image_name;
            }

            if (!empty($request->company_logo_baseImage)) {
                if ($testimonial->company_logo && file_exists(public_path($testimonial->company_logo))) {
                    unlink(public_path($testimonial->company_logo));
                }

                $baseImage = $request->company_logo_baseImage;
                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "company-logo-" . time() . ".png";
                $location = public_path('upload/testimonial/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['company_logo'] = 'upload/testimonial/' . $image_name;
            }

            $testimonial->update($validated);
            DB::commit();

            notify()->success('Data Updated successfully!');
            return redirect()->route('testimonials.index');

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
            $testimonial = Testimonial::findOrFail(decrypt($id));

            // Delete testimonial main image from public path if it exists
            if ($testimonial->image && file_exists(public_path($testimonial->image))) {
                unlink(public_path($testimonial->image));
            }
            // Delete the testimonial record
            $testimonial->delete();
            DB::commit();
            notify()->success('Data Deleted successfully!');
            return redirect()->route('testimonials.index');
        } catch (\Exception $e) {
            DB::rollBack();
            report($e); // Optional: helpful for debugging
            notify()->info('Something went wrong!');
            return back();
        }
    }
}
