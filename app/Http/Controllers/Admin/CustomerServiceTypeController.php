<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\CustomerServiceType;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class CustomerServiceTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            $customerServiceTypes = CustomerServiceType::latest();
            // dd($customerServiceTypes);
            return DataTables::of($customerServiceTypes)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    return view('admin.recommended.type.action', compact('row'));
                })
                ->addColumn('status', function ($row) {
                    $checked = $row->status == 1 ? 'checked' : '';
                    return '<div class="form-check form-switch">
                                <input class="form-check-input status-toggle" type="checkbox"
                                data-id="' . $row->id . '" ' . $checked . '>
                            </div>';
                })
                ->addColumn('created_at', function ($row) {
                    return view('common.created_at', compact('row'));
                })
                ->rawColumns(['action', 'status', 'created_at'])
                ->make(true);
        }

        return view('admin.recommended.type.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.recommended.type.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            CustomerServiceType::create($validated);
            DB::commit();

            notify()->success('Customer Service Type has been created successfully!');
            return redirect()->route('customer-services-type.index');

        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            notify()->error('Something went wrong!');
            return back()->withInput();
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
        $customerServiceType = CustomerServiceType::findOrFail(decrypt($id));
        return view('admin.recommended.type.edit', compact('customerServiceType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'status' => 'required|boolean',
        ]);

        DB::beginTransaction();
        try {
            $customerServiceType = CustomerServiceType::findOrFail($id);
            $customerServiceType->update($validated);
            DB::commit();

            notify()->success('Customer Service Type has been updated successfully!');
            return redirect()->route('customer-services-type.index');

        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            notify()->error('Something went wrong!');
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
            $customerServiceType = CustomerServiceType::findOrFail(decrypt($id));
            $customerServiceType->delete();
            DB::commit();

            notify()->success('Customer Service Type has been deleted successfully!');
            return redirect()->route('customer-services-type.index');

        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            notify()->error('Something went wrong!');
            return back();
        }
    }

    /**
     * Toggle status of the resource.
     */
    public function toggleStatus(Request $request)
    {
        try {
            $customerServiceType = CustomerServiceType::findOrFail($request->id);
            $customerServiceType->status = !$customerServiceType->status;
            $customerServiceType->save();

            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong!'
            ], 500);
        }
    }
}
