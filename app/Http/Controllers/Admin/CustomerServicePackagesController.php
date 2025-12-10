<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\CustomerServicePackage;
use App\Models\CustomerServiceType;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class CustomerServicePackagesController extends Controller
{
    /**
     * Display a listing of the packages
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = CustomerServicePackage::with('serviceType')->latest();

            // Apply filters
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('package_tier')) {
                $query->where('package_tier', $request->package_tier);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('service_type', function ($row) {
                    return $row->serviceType ? $row->serviceType->name : '-';
                })
                ->addColumn('tier', function ($row) {
                    $colors = [
                        'seed' => 'info',
                        'growth' => 'primary',
                        'premium' => 'success'
                    ];
                    $color = $colors[$row->package_tier] ?? 'secondary';
                    return '<span class="badge bg-' . $color . '">' . strtoupper($row->package_tier) . '</span>';
                })
                ->addColumn('badges', function ($row) {
                    $badges = '';
                    if ($row->is_popular) {
                        $badges .= '<span class="badge bg-success me-1">Popular</span>';
                    }
                    if ($row->is_featured) {
                        $badges .= '<span class="badge bg-warning">Featured</span>';
                    }
                    return $badges ?: '-';
                })
                ->addColumn('status', function ($row) {
                    $checked = $row->status == 'active' ? 'checked' : '';
                    return '<div class="form-check form-switch">
                                <input class="form-check-input status-toggle" type="checkbox"
                                data-id="' . $row->id . '" ' . $checked . '>
                            </div>';
                })
                ->addColumn('action', function ($row) {
                    return view('admin.recommended.packages.action', compact('row'))->render();
                })
                ->addColumn('created_at', function ($row) {
                    return $row->created_at->format('d M Y');
                })
                ->rawColumns(['tier', 'badges', 'status', 'action'])
                ->make(true);
        }

        return view('admin.recommended.packages.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $serviceTypes = CustomerServiceType::where('status', 1)->get();

        return view('admin.recommended.packages.create', compact('serviceTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            // Validate main package data
            $validated = $request->validate([
                'customer_service_type_id' => 'required|exists:customer_service_types,id',
                'package_tier' => 'required|in:seed,growth,premium',
                'sort_order' => 'nullable|integer',
                'status' => 'nullable|in:active,inactive',
                'is_popular' => 'nullable',
                'is_featured' => 'nullable',

                // Validate headings
                'headings' => 'required|array|min:1',
                'headings.*.title' => 'required|string|max:255',
                'headings.*.items' => 'required|array|min:1',
                'headings.*.items.*' => 'required|string|max:500',
            ]);

            // Get service type name for slug
            $serviceType = CustomerServiceType::find($validated['customer_service_type_id']);
            $name = $serviceType->name . ' - ' . ucfirst($validated['package_tier']);

            // Generate slug
            $slug = $this->generateUniqueSlug($name);

            // Normalize checkbox values
            $packageData = [
                'customer_service_type_id' => $validated['customer_service_type_id'],
                'name' => $name,
                'slug' => $slug,
                'package_tier' => $validated['package_tier'],
                'is_popular' => $request->has('is_popular') ? 1 : 0,
                'is_featured' => $request->has('is_featured') ? 1 : 0,
                'status' => $validated['status'] ?? 'active',
                'sort_order' => $validated['sort_order'] ?? 0,
            ];

            // Create the main package
            $package = CustomerServicePackage::create($packageData);

            // Store each heading and its items
            $headings = $validated['headings'] ?? [];
            foreach ($headings as $index => $headingData) {
                $heading = $package->featureHeadings()->create([
                    'title' => $headingData['title'],
                    'sort_order' => $index,
                ]);

                foreach ($headingData['items'] as $itemIndex => $item) {
                    $heading->featureItems()->create([
                        'name' => $item,
                        'sort_order' => $itemIndex,
                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('customer-service-packages.index')
                ->with('success', 'Package created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Failed to create package: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $package = CustomerServicePackage::with(['serviceType', 'featureHeadings.featureItems'])->findOrFail($id);

        return view('admin.recommended.packages.show', compact('package'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $package = CustomerServicePackage::with(['serviceType', 'featureHeadings.featureItems'])->findOrFail($id);
        $serviceTypes = CustomerServiceType::where('status', 1)->get();

        return view('admin.recommended.packages.edit', compact('package', 'serviceTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $package = CustomerServicePackage::findOrFail($id);

            // Validate main package data
            $validated = $request->validate([
                'customer_service_type_id' => 'required|exists:customer_service_types,id',
                'package_tier' => 'required|in:seed,growth,premium',
                'sort_order' => 'nullable|integer',
                'status' => 'nullable|in:active,inactive',
                'is_popular' => 'nullable',
                'is_featured' => 'nullable',

                // Validate headings
                'headings' => 'required|array|min:1',
                'headings.*.title' => 'required|string|max:255',
                'headings.*.items' => 'required|array|min:1',
                'headings.*.items.*' => 'required|string|max:500',
            ]);

            // Get service type name for slug if changed
            $serviceType = CustomerServiceType::find($validated['customer_service_type_id']);
            $name = $serviceType->name . ' - ' . ucfirst($validated['package_tier']);

            // Update slug if name changed
            if ($name !== $package->name) {
                $slug = $this->generateUniqueSlug($name, $id);
            } else {
                $slug = $package->slug;
            }

            // Normalize checkbox values
            $packageData = [
                'customer_service_type_id' => $validated['customer_service_type_id'],
                'name' => $name,
                'slug' => $slug,
                'package_tier' => $validated['package_tier'],
                'is_popular' => $request->has('is_popular') ? 1 : 0,
                'is_featured' => $request->has('is_featured') ? 1 : 0,
                'status' => $validated['status'] ?? 'active',
                'sort_order' => $validated['sort_order'] ?? 0,
            ];

            // Update package
            $package->update($packageData);

            // Delete old headings and items
            $package->featureHeadings()->delete();

            // Store new headings and items
            $headings = $validated['headings'] ?? [];
            foreach ($headings as $index => $headingData) {
                $heading = $package->featureHeadings()->create([
                    'title' => $headingData['title'],
                    'sort_order' => $index,
                ]);

                foreach ($headingData['items'] as $itemIndex => $item) {
                    $heading->featureItems()->create([
                        'name' => $item,
                        'sort_order' => $itemIndex,
                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('customer-service-packages.index')
                ->with('success', 'Package updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Failed to update package: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $package = CustomerServicePackage::findOrFail($id);

            // Delete all relationships
            $package->featureHeadings()->delete();

            // Delete package
            $package->delete();

            DB::commit();

            return redirect()
                ->route('customer-service-packages.index')
                ->with('success', 'Package deleted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to delete package: ' . $e->getMessage());
        }
    }

    /**
     * Toggle package status
     */
    public function toggleStatus(Request $request)
    {
        try {
            $package = CustomerServicePackage::findOrFail($request->id);
            $package->status = $package->status == 'active' ? 'inactive' : 'active';
            $package->save();

            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully!',
                'status' => $package->status
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk delete packages
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:customer_service_packages,id'
        ]);

        DB::beginTransaction();
        try {
            CustomerServicePackage::whereIn('id', $request->ids)->delete();
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Selected packages deleted successfully!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete packages: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate unique slug
     */
    private function generateUniqueSlug($name, $ignoreId = null)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $count = 1;

        while (true) {
            $query = CustomerServicePackage::where('slug', $slug);

            if ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            }

            if (!$query->exists()) {
                break;
            }

            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }
}
