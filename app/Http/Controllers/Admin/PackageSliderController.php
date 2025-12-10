<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\PackageSlider;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class PackageSliderController extends Controller
{
    public function index()
    {
        if (\request()->ajax()) {
            $packages = PackageSlider::latest();
            return DataTables::of($packages)
                ->addIndexColumn()
                ->addColumn('image', function ($row) {
                    return '<img src="' . asset($row->image) . '" width="100px" height="100px">';
                })
                ->addColumn('action', function ($row) {
                    return view('admin.package.action', compact('row'));
                })
                ->addColumn('created_at', function ($row) {
                    return view('common.created_at',compact('row'));
                })
                ->rawColumns(['image','action','created_at'])
                ->make(true);
        }

        return view('admin.package.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.package.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // return $request->all();
        $validated = $request->validate([
            'title' => 'nullable',
            'image' => 'nullable',
            'icon_image' => 'nullable',
            'package' => 'nullable',
            'description' => 'nullable',
            'status' => 'required',
        ]);
        DB::beginTransaction();
        try {
            if ($request->package_image_baseImage != null) {
                $baseImage = $request->package_image_baseImage;

                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "package-" . time() . ".png";
                $location = public_path('upload/package/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['image'] = 'upload/package/' . $image_name;
            }

            if ($request->icon_image_baseImage != null) {
                $baseImage = $request->icon_image_baseImage;

                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "package_icon-" . time() . ".png";
                $location = public_path('upload/package/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['icon_image'] = 'upload/package/' . $image_name;
            }

            PackageSlider::create($validated);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            // dd($e->getMessage(), $e->getLine(), $e->getFile());
            notify()->info('Something went wrong!');
            return back();
        }
        notify()->success('Data has been saved successfully!');

        return redirect()->route('packages.index');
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
        $package = PackageSlider::all();
        return view('admin.package.edit', compact('package'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required',
            'image' => 'nullable',
            'icon_image' => 'nullable',
            'package' => 'nullable',
            'description' => 'nullable',
            'status' => 'required',
        ]);

        DB::beginTransaction();
        try {
            $package = PackageSlider::findOrFail($id);
            // Handle main package image
            if (!empty($request->package_image_baseImage)) {
                if ($package->image && file_exists(public_path($package->image))) {
                    unlink(public_path($package->image));
                }

                $baseImage = $request->package_image_baseImage;
                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "package-" . time() . ".png";
                $location = public_path('upload/package/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['image'] = 'upload/package/' . $image_name;
            }

            // Handle icon image
            if (!empty($request->icon_image_baseImage)) {
                if ($package->icon_image && file_exists(public_path($package->icon_image))) {
                    unlink(public_path($package->icon_image));
                }

                $baseImage = $request->icon_image_baseImage;
                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "package_icon-" . time() . ".png";
                $location = public_path('upload/package/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['icon_image'] = 'upload/package/' . $image_name;
            }

            // Update main package
                $package->update($validated);
            DB::commit();

            notify()->success('Data Updated successfully!');
            return redirect()->route('packages.index');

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
            $package = PackageSlider::findOrFail(decrypt($id));

            // Delete package main image from public path if it exists
            if ($package->image && file_exists(public_path($package->image))) {
                unlink(public_path($package->image));
            }
            // Delete package details image from public path if it exists
            if ($package->icon_image && file_exists(public_path($package->icon_image))) {
                unlink(public_path($package->icon_image));
            }
            // Delete the package record
            $package->delete();
            DB::commit();
            notify()->success('Data Deleted successfully!');
            return redirect()->route('packages.index');
        } catch (\Exception $e) {
            DB::rollBack();
            report($e); // Optional: helpful for debugging
            notify()->info('Something went wrong!');
            return back();
        }
    }
}
