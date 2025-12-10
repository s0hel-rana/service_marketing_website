<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (\request()->ajax()) {
            $categories = Category::latest();
            return DataTables::of($categories)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    return view('admin.category.action', compact('row'));
                })
                ->addColumn('created_at', function ($row) {
                    return view('common.created_at',compact('row'));
                })
                ->rawColumns(['action','created_at'])
                ->make(true);
        }
        
        return view('admin.category.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'name' => 'required',
            'status' => 'required',
        ]);
        DB::beginTransaction();
        try {
            Category::create($validated);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }
        notify()->success('Data has been saved successfully!');
        return redirect()->route('categories.index');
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
        $category = Category::findOrFail(decrypt($id));
        return view('admin.category.create', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required',
            'status' => 'required',
        ]);
        DB::beginTransaction();
        try {
            $category = Category::findOrFail($id);
            $category->update($validated);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }
        notify()->success('Data Updated Successfully!');
        return redirect()->route('categories.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::beginTransaction();
        try {
            $category = Category::findOrFail(decrypt($id));
            $category->delete();
        DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }      
        notify()->success('Data Daleted Successfully!');
        return redirect()->route('categories.index');
    }
}
