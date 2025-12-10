<?php

namespace App\Http\Controllers\Admin;

use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class SliderController extends Controller
{
    public function index()
    {
        if (\request()->ajax()) {
            $sliders = Slider::latest();
            return DataTables::of($sliders)
                ->addIndexColumn()
                ->editColumn('title', function ($row) {
                    return strlen(strip_tags($row->title)) > 30
                        ? substr(strip_tags($row->title), 0, 30) . '...'
                        : strip_tags($row->title);
                })
                ->editColumn('sub_title', function ($row) {
                    return strlen(strip_tags($row->sub_title)) > 30
                        ? substr(strip_tags($row->sub_title), 0, 30) . '...'
                        : strip_tags($row->sub_title);
                })
                ->addColumn('image', function ($row) {
                    return '<img src="' . asset($row->image) . '" width="100px" height="100px">';
                })
                ->addColumn('action', function ($row) {
                    return view('admin.slider.action', compact('row'));
                })
                 ->addColumn('status', function ($row) {
                    return showStatus($row->status);
                })
                ->addColumn('created_at', function ($row) {
                    return view('common.created_at',compact('row'));
                })
                ->rawColumns(['status','title','sub_title','image','action','created_at'])
                ->make(true);
        }

        return view('admin.slider.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.slider.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'title' => 'nullable',
            'button_text' => 'nullable',
            'button_url' => 'nullable',
            'image' => 'nullable',
            'sub_title' => 'nullable',
            'video_url' => 'nullable',
            'status' => 'required',
        ]);
        DB::beginTransaction();
        try {
            if ($request->slider_image_baseImage != null) {
                $baseImage = $request->slider_image_baseImage;

                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "slider-" . time() . ".png";
                $location = public_path('upload/slider/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['image'] = 'upload/slider/' . $image_name;
            }

            Slider::create($validated);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }
        notify()->success('Data has been saved successfully!');

        return redirect()->route('sliders.index');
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
        $slider = Slider::findOrFail(decrypt($id));
        return view('admin.slider.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'nullable',
            'button_text' => 'nullable',
            'button_url' => 'nullable',
            'image' => 'nullable',
            'sub_title' => 'nullable',
            'video_url' => 'nullable',
            'status' => 'required',
        ]);

        DB::beginTransaction();
        try {
            $slider = Slider::findOrFail($id);
            // Handle main slider image
            if (!empty($request->slider_image_baseImage)) {
                if ($slider->image && file_exists(public_path($slider->image))) {
                    unlink(public_path($slider->image));
                }

                $baseImage = $request->slider_image_baseImage;
                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "slider-" . time() . ".png";
                $location = public_path('upload/slider/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['image'] = 'upload/slider/' . $image_name;
            }

            $slider->update($validated);
            DB::commit();

            notify()->success('Data Updated successfully!');
            return redirect()->route('sliders.index');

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
            $slider = Slider::findOrFail(decrypt($id));

            // Delete slider main image from public path if it exists
            if ($slider->image && file_exists(public_path($slider->image))) {
                unlink(public_path($slider->image));
            }
            // Delete the slider record
            $slider->delete();
            DB::commit();
            notify()->success('Data Deleted successfully!');
            return redirect()->route('sliders.index');
        } catch (\Exception $e) {
            DB::rollBack();
            report($e); // Optional: helpful for debugging
            notify()->info('Something went wrong!');
            return back();
        }
    }
}
