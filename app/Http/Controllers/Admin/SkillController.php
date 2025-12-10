<?php

namespace App\Http\Controllers\Admin;

use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;


class SkillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (\request()->ajax()) {
            $skills = Skill::latest();
            return DataTables::of($skills)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    return view('admin.skill.action', compact('row'));
                })
                ->addColumn('created_at', function ($row) {
                    return view('common.created_at',compact('row'));
                })
                ->rawColumns(['action','created_at'])
                ->make(true);
        }
        
        return view('admin.skill.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $categories = ['design', 'development', 'creative', 'marketing'];
        return view('admin.skill.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'icon_class' => 'required|string|max:255',
            'percentage' => 'required|integer|min:1|max:100',
            'category' => 'nullable',
        ]);
        DB::beginTransaction();
        try {
            Skill::create($validated);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }
        notify()->success('Data has been saved successfully!');
        return redirect()->route('skills.index');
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
        $skill = Skill::findOrFail(decrypt($id));
        // $categories = ['design', 'development', 'creative', 'marketing'];
        return view('admin.skill.create', compact('skill'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'icon_class' => 'required|string|max:255',
            'percentage' => 'required|integer|min:1|max:100',
            'category' => 'nullable',
        ]);
        DB::beginTransaction();
        try {
            $skill = Skill::findOrFail($id);
            $skill->update($validated);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }
        notify()->success('Data Updated Successfully!');
        return redirect()->route('skills.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::beginTransaction();
        try {
            $skill = Skill::findOrFail(decrypt($id));
            $skill->delete();
        DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }      
        notify()->success('Data Daleted Successfully!');
        return redirect()->route('skills.index');
    }
}
