<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\CustomerService;
use Illuminate\Support\Facades\DB;
use App\Models\CustomerServiceType;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class CustomerServicesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // dd($request->ajax());
        if ($request->ajax()) {
            $query = CustomerService::with('customerServiceType')->latest();
            // dd($query);

            // Apply filters
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('type')) {
                $query->where('customer_service_type_id', $request->type);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('service_type', function ($row) {
                    return $row->customerServiceType
                        ? '<span class="badge bg-primary">' . $row->customerServiceType->name . '</span>'
                        : '<span class="badge bg-secondary">N/A</span>';
                })
                ->addColumn('featured_image', function ($row) {
                    if ($row->featured_image) {
                        return '<img src="' . asset($row->featured_image) . '" width="80" height="80" class="rounded">';
                    }

                    return '<span class="badge bg-secondary">No Image</span>';
                })
                ->addColumn('short_title', function ($row) {
                    return strlen(strip_tags($row->short_title)) > 25
                        ? substr(strip_tags($row->short_title), 0, 25) . '...'
                        : strip_tags($row->short_title);
                })
                ->addColumn('views', function ($row) {
                    return $row->views ?? 0;
                })
                ->addColumn('action', function ($row) {
                    return view('admin.recommended.services.action', compact('row'))->render();
                })
                ->addColumn('status', function ($row) {
                    $checked = $row->status == 'active' ? 'checked' : '';
                    return '<div class="form-check form-switch">
                                <input class="form-check-input status-toggle" type="checkbox"
                                data-id="' . $row->id . '" ' . $checked . '>
                            </div>';
                })
                ->addColumn('created_at', function ($row) {
                    return view('common.created_at', compact('row'))->render();
                })
                ->rawColumns(['service_type', 'featured_image', 'short_title', 'action', 'status', 'created_at'])
                ->make(true);
        }

        // Get service types for filter
        $serviceTypes = CustomerServiceType::where('status', 1)->get();

        return view('admin.recommended.services.index', compact('serviceTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $serviceTypes = CustomerServiceType::where('status', 1)->get();
        return view('admin.recommended.services.create', compact('serviceTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            // CLEAN DATA
            $data = $request->except('_token');

            // UNIQUE SLUG
            $slug = Str::slug($request->title);
            $originalSlug = $slug;
            $count = 1;

            while (CustomerService::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $count;
                $count++;
            }
            $data['slug'] = $slug;

            // DEFAULT VALUES
            $data['status'] = $request->status ?? 'active';
            $data['sort_order'] = $request->sort_order ?? 0;

            // UPLOAD DIRECTORY
            $uploadPath = public_path('upload/customer_services/');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // IMAGE FIELDS
            $imageFields = [
                'featured_image',
                'banner_image',
                'icon1_image',
                'icon2_image',
                'icon3_image',
                'last_image',
                'package_image'
            ];

            foreach ($imageFields as $field) {
                if ($request->hasFile($field)) {

                    $file = $request->file($field);
                    $filename = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();

                    $file->move($uploadPath, $filename);

                    $data[$field] = 'upload/customer_services/' . $filename;
                }
            }

            // CREATE RECORD
            // dd($data);
            CustomerService::create($data);

            DB::commit();

            notify()->success('Customer Service Created Successfully');
            return redirect()->route('customer-services.index');

        } catch (\Exception $e) {

            DB::rollBack();
            report($e);

            notify()->error('Error: ' . $e->getMessage());
            return back()->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $customerService = CustomerService::with('customerServiceType')->findOrFail(decrypt($id));
        return view('admin.recommended.services.show', compact('customerService'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $customerService = CustomerService::findOrFail(decrypt($id));
        $serviceTypes = CustomerServiceType::where('status', 1)->get();
        return view('admin.recommended.services.edit', compact('customerService', 'serviceTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        DB::beginTransaction();

        try {
            $customerService = CustomerService::findOrFail(decrypt($id));

            // CLEAN DATA
            $data = $request->except('_token', '_method');

            // UNIQUE SLUG ONLY IF TITLE CHANGED
            if ($request->title != $customerService->title) {
                $slug = Str::slug($request->title);
                $originalSlug = $slug;
                $count = 1;

                while (CustomerService::where('slug', $slug)->where('id', '!=', $customerService->id)->exists()) {
                    $slug = $originalSlug . '-' . $count;
                    $count++;
                }
                $data['slug'] = $slug;
            }

            // DEFAULT VALUES
            $data['status'] = $request->status ?? $customerService->status;
            $data['sort_order'] = $request->sort_order ?? $customerService->sort_order;

            // UPLOAD DIRECTORY
            $uploadPath = public_path('upload/customer_services/');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // IMAGE FIELDS
            $imageFields = [
                'featured_image',
                'banner_image',
                'icon1_image',
                'icon2_image',
                'icon3_image',
                'last_image',
                'package_image'
            ];

            foreach ($imageFields as $field) {
                if ($request->hasFile($field)) {

                    // DELETE OLD FILE
                    if (!empty($customerService->$field) && file_exists(public_path($customerService->$field))) {
                        unlink(public_path($customerService->$field));
                    }

                    // UPLOAD NEW FILE
                    $file = $request->file($field);
                    $filename = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
                    $file->move($uploadPath, $filename);

                    $data[$field] = 'upload/customer_services/' . $filename;
                }
            }

            // UPDATE RECORD
            $customerService->update($data);

            DB::commit();

            notify()->success('Customer Service Updated Successfully');
            return redirect()->route('customer-services.index');

        } catch (\Exception $e) {

            DB::rollBack();
            report($e);

            notify()->error('Error: ' . $e->getMessage());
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
            $customerService = CustomerService::findOrFail(decrypt($id));
            $customerService->delete();
            DB::commit();

            notify()->success('Customer Service has been deleted successfully!');
            return redirect()->route('customer-services.index');
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            notify()->error('Something went wrong: ' . $e->getMessage());
            return back();
        }
    }

    /**
     * Toggle status of the resource.
     */
    public function toggleStatus(Request $request)
    {
        try {
            $customerService = CustomerService::findOrFail($request->id);
            $customerService->status = $customerService->status == 1 ? 'inactive' : 1;
            $customerService->save();

            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully!',
                'status' => $customerService->status
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload image for Summernote editor.
     */
    public function uploadImage(Request $request)
    {
        try {
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $filename = 'summernote-' . time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
                $location = public_path('upload/summernote/');

                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }

                $file->move($location, $filename);
                $url = asset('upload/summernote/' . $filename);

                return response()->json([
                    'success' => true,
                    'location' => $url,
                    'url' => $url
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'No file uploaded'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Image upload failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk delete selected resources.
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:customer_services,id'
        ]);

        DB::beginTransaction();
        try {
            CustomerService::whereIn('id', $request->ids)->delete();
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Selected items have been deleted successfully!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update sort order.
     */
    public function updateSortOrder(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:customer_services,id',
            'items.*.sort_order' => 'required|integer'
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->items as $item) {
                CustomerService::where('id', $item['id'])
                    ->update(['sort_order' => $item['sort_order']]);
            }
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sort order updated successfully!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong: ' . $e->getMessage()
            ], 500);
        }
    }
}
