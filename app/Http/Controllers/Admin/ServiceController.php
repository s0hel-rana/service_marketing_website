<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;
use App\Models\Overview;
use Illuminate\Http\Request;
use App\Models\ServiceCategory;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PartnerOutcomeSlider;
use Yajra\DataTables\Facades\DataTables;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (\request()->ajax()) {
            $services = Service::with('category')->latest();
            return DataTables::of($services)
                ->addIndexColumn()
                ->editColumn('subtitle', function ($row) {
                    return strlen(strip_tags($row->subtitle)) > 30
                        ? substr(strip_tags($row->subtitle), 0, 30) . '...'
                        : strip_tags($row->subtitle);
                })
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
                    return view('admin.service.action', compact('row'));
                })
                ->addColumn('created_at', function ($row) {
                    return view('common.created_at',compact('row'));
                })
                ->rawColumns(['title','subtitle','image','status','intro','action','created_at'])
                ->make(true);
        }

        return view('admin.service.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $outcomes =PartnerOutcomeSlider::all();
        $categories = ServiceCategory::all();
        return view('admin.service.create',compact('categories','outcomes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            // Prepare service data
            $data = [
                'title' => $request->title,
                'subtitle' => $request->subtitle,
                'slug' => str_replace(' ', '-', strtolower($request->title)),
                'image' => null,
                'details_image' => null,
                'content' => $request->content,
                'service_category_id' => $request->service_category_id,
                'video_url' => $request->video_url,
                'outcome_id' => $request->outcome_id,
                'status' => $request->status,
            ];

            // Handle Base64 service image
            if ($request->service_image_baseImage) {
                $base64 = $request->service_image_baseImage;
                $imageData = base64_decode(substr($base64, strpos($base64, ",") + 1));
                $imageName = 'service-' . time() . '.png';
                $location = public_path('upload/service/');
                if (!file_exists($location)) mkdir($location, 0755, true);
                file_put_contents($location . $imageName, $imageData);
                $data['image'] = 'upload/service/' . $imageName;
            }

            // Handle Base64 details image
            if ($request->details_image_baseImage) {
                $base64 = $request->details_image_baseImage;
                $imageData = base64_decode(substr($base64, strpos($base64, ",") + 1));
                $imageName = 'service_details-' . time() . '.png';
                $location = public_path('upload/service/');
                if (!file_exists($location)) mkdir($location, 0755, true);
                file_put_contents($location . $imageName, $imageData);
                $data['details_image'] = 'upload/service/' . $imageName;
            }

            // Create Service
            $service = Service::create($data);

            // Handle Overview Sections
            $titles = $request->overview_title ?? [];
            $contents = $request->overview_content ?? [];
            $imageFiles = $request->file('overview_image') ?? [];
            $baseImages = $request->overview_image_baseImage ?? [];

            foreach ($titles as $index => $title) {
                $content = $contents[$index] ?? null;
                $imagePath = null;

                // Base64 image
                if (!empty($baseImages[$index])) {
                    $base64_str = substr($baseImages[$index], strpos($baseImages[$index], ",") + 1);
                    $imageData = base64_decode($base64_str);
                    $imageName = 'overview-' . time() . '-' . $index . '.png';
                    $location = public_path('upload/overview/');
                    if (!file_exists($location)) mkdir($location, 0755, true);
                    file_put_contents($location . $imageName, $imageData);
                    $imagePath = 'upload/overview/' . $imageName;
                }

                // Regular file upload
                if (isset($imageFiles[$index])) {
                    $file = $imageFiles[$index];
                    $filename = 'overview-' . time() . '-' . $index . '.' . $file->getClientOriginalExtension();
                    $location = 'upload/overview/';
                    $file->move(public_path($location), $filename);
                    $imagePath = $location . $filename;

                }
                // Save Overview
                Overview::create([
                    'service_id' => $service->id,
                    'title'      => $title,
                    'content'    => $content,
                    'image'      => $imagePath,
                ]);
            }

            DB::commit();
            notify()->success('Data has been saved successfully!');
            return redirect()->route('services.index');

        } catch (\Exception $e) {
            DB::rollBack();
            notify()->error('Something went wrong! ' . $e->getMessage());
            return redirect()->back();
        }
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
        $outcomes =PartnerOutcomeSlider::all();
        $service = Service::with('overviews')->findOrFail(decrypt($id));
        $categories = ServiceCategory::all();
        return view('admin.service.edit', compact('service','categories','outcomes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required',
            'image' => 'nullable',
            'subtitle' => 'nullable',
            'outcome_id' => 'nullable',
            'details_image' => 'nullable',
            'content' => 'nullable',
            'service_category_id' => 'nullable',
            'video_url' => 'nullable',
            'status' => 'required',
        ]);

        DB::beginTransaction();
        try {
            $service = Service::findOrFail($id);
            $validated['slug'] = str_replace(' ', '-', strtolower($validated['title']));
            // Handle main service image
            if (!empty($request->service_image_baseImage)) {
                if ($service->image && file_exists(public_path($service->image))) {
                    unlink(public_path($service->image));
                }

                $baseImage = $request->service_image_baseImage;
                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "service-" . time() . ".png";
                $location = public_path('upload/service/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['image'] = 'upload/service/' . $image_name;
            }

            // Handle details image
            if (!empty($request->details_image_baseImage)) {
                if ($service->details_image && file_exists(public_path($service->details_image))) {
                    unlink(public_path($service->details_image));
                }

                $baseImage = $request->details_image_baseImage;
                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "service_details-" . time() . ".png";
                $location = public_path('upload/service/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['details_image'] = 'upload/service/' . $image_name;
            }

            // Update main service
                $service->update($validated);

                // Always treat as arrays even if user removes all overview items
                $titles      = $request->overview_title ?? [];
                $contents    = $request->overview_content ?? [];
                $imageFiles  = $request->file('overview_image') ?? [];
                $baseImages  = $request->overview_image_baseImage ?? [];
                $overviewIds = $request->overview_id ?? [];

                // Keep track of updated IDs
                $updatedIds = [];

                foreach ($titles as $index => $title) {
                    $content = $contents[$index] ?? null;
                    $imagePath = null;

                    // Handle base64 image
                    if (!empty($baseImages[$index])) {
                        $base64_str = substr($baseImages[$index], strpos($baseImages[$index], ",") + 1);
                        $imageData = base64_decode($base64_str);
                        $image_name = 'overview-' . time() . '-' . $index . '.png';
                        $location = 'upload/overview/';
                        if (!file_exists($location)) {
                            mkdir($location, 0755, true);
                        }
                        file_put_contents($location . '/' . $image_name, $imageData);
                        $imagePath = $location . $image_name;
                    }

                    // Handle uploaded file
                    if (isset($imageFiles[$index])) {
                        $file = $imageFiles[$index];
                        $filename = 'overview-' . time() . '-' . $index . '.' . $file->getClientOriginalExtension();
                        $location = 'upload/overview/';
                        $file->move(public_path($location), $filename);
                        $imagePath = $location . $filename;
                    }

                    // Update existing overview
                    if (!empty($overviewIds[$index])) {
                        $overview = Overview::find($overviewIds[$index]);
                        if ($overview) {
                            // Delete old image if new one exists
                            if ($overview->image && file_exists(public_path($overview->image))) {
                                unlink(public_path($overview->image));
                            }
                            $overview->update([
                                'title' => $title,
                                'content' => $content,
                                'image' => $imagePath ?? $overview->image,
                            ]);
                            $updatedIds[] = $overview->id;
                        }
                    } else {
                        // Create new overview
                        $newOverview = Overview::create([
                            'service_id' => $service->id,
                            'title' => $title,
                            'content' => $content,
                            'image' => $imagePath,
                        ]);
                        $updatedIds[] = $newOverview->id;
                    }
                }

                // Delete removed overviews
                Overview::where('service_id', $service->id)
                        ->whereNotIn('id', $updatedIds)
                        ->each(function($overview) {
                            if ($overview->image && file_exists(public_path($overview->image))) {
                                unlink(public_path($overview->image));
                            }
                            $overview->delete();
                        });
            DB::commit();

            notify()->success('Data Updated successfully!');
            return redirect()->route('services.index');

        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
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
            $service = Service::findOrFail(decrypt($id));

            // Delete service main image from public path if it exists
            if ($service->image && file_exists(public_path($service->image))) {
                unlink(public_path($service->image));
            }
            // Delete service details image from public path if it exists
            if ($service->details_image && file_exists(public_path($service->details_image))) {
                unlink(public_path($service->details_image));
            }
            // Delete the service record
            $service->delete();
            DB::commit();
            notify()->success('Data Deleted successfully!');
            return redirect()->route('services.index');
        } catch (\Exception $e) {
            DB::rollBack();
            report($e); // Optional: helpful for debugging
            notify()->info('Something went wrong!');
            return back();
        }
    }
}
