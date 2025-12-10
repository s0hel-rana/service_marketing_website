<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\RecommendedService;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class RecommendedServiceController extends Controller
{
    public function index()
    {
        if (\request()->ajax()) {
            $recommendedServices = RecommendedService::latest();
            return DataTables::of($recommendedServices)
                ->addIndexColumn()
                ->addColumn('image', function ($row) {
                    return '<img src="' . asset($row->image) . '" width="100px" height="100px">';
                })
                ->addColumn('action', function ($row) {
                    return view('admin.recommended.action', compact('row'));
                })
                ->addColumn('created_at', function ($row) {
                    return view('common.created_at',compact('row'));
                })
                ->rawColumns(['image','action','created_at'])
                ->make(true);
        }

        return view('admin.recommended.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.recommended.create');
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
            'performance' => 'nullable',
        ]);
        DB::beginTransaction();
        try {
            if ($request->recommended_image_baseImage != null) {
                $baseImage = $request->recommended_image_baseImage;

                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "recommended-" . time() . ".png";
                $location = public_path('upload/recommended/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['image'] = 'upload/recommended/' . $image_name;
            }

            RecommendedService::create($validated);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }
        notify()->success('Data has been saved successfully!');

        return redirect()->route('recommended-services.index');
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
        $recommended = RecommendedService::findOrFail(decrypt($id));
        return view('admin.recommended.edit', compact('recommended'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required',
            'image' => 'nullable',
            'performance' => 'nullable',
            'status' => 'required',
        ]);

        DB::beginTransaction();
        try {
            $recommended = RecommendedService::findOrFail($id);
            // Handle main recommended image
            if (!empty($request->recommended_image_baseImage)) {
                if ($recommended->image && file_exists(public_path($recommended->image))) {
                    unlink(public_path($recommended->image));
                }

                $baseImage = $request->recommended_image_baseImage;
                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "recommended-" . time() . ".png";
                $location = public_path('upload/recommended/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['image'] = 'upload/recommended/' . $image_name;
            }

            $recommended->update($validated);
            DB::commit();

            notify()->success('Data Updated successfully!');
            return redirect()->route('recommended-services.index');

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
            $recommended = RecommendedService::findOrFail(decrypt($id));

            // Delete recommended main image from public path if it exists
            if ($recommended->image && file_exists(public_path($recommended->image))) {
                unlink(public_path($recommended->image));
            }
            // Delete the recommended record
            $recommended->delete();
            DB::commit();
            notify()->success('Data Deleted successfully!');
            return redirect()->route('recommended-services.index');
        } catch (\Exception $e) {
            DB::rollBack();
            report($e); // Optional: helpful for debugging
            notify()->info('Something went wrong!');
            return back();
        }
    }
}
