<?php

namespace App\Http\Controllers\Admin;

use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class FaqController extends Controller
{
    public function index()
    {
        if (\request()->ajax()) {
            $faqs = Faq::latest();
            return DataTables::of($faqs)
                ->addIndexColumn()
                ->editColumn('question', function ($row) {
                    return strlen(strip_tags($row->question)) > 30
                        ? substr(strip_tags($row->question), 0, 30) . '...'
                        : strip_tags($row->question);
                })
                ->editColumn('answer', function ($row) {
                    return strlen(strip_tags($row->answer)) > 30
                        ? substr(strip_tags($row->answer), 0, 30) . '...'
                        : strip_tags($row->answer);
                })
                ->addColumn('action', function ($row) {
                    return view('admin.faq.action', compact('row'));
                })
                 ->addColumn('status', function ($row) {
                    return showStatus($row->status);
                })
                ->addColumn('created_at', function ($row) {
                    return view('common.created_at',compact('row'));
                })
                ->rawColumns(['status','question','answer','action','created_at'])
                ->make(true);
        }

        return view('admin.faq.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.faq.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'question' => 'required',
            'answer' => 'required',
            'status' => 'required',
        ]);
        DB::beginTransaction();
        try {
            Faq::create($validated);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }
        notify()->success('Data has been saved successfully!');
        return redirect()->route('faqs.index');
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
        $faq = Faq::findOrFail(decrypt($id));
        return view('admin.faq.create', compact('faq'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'question' => 'required',
            'answer' => 'required',
            'status' => 'required',
        ]);
        DB::beginTransaction();
        try {
            $faq = Faq::findOrFail($id);
            $faq->update($validated);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }
        notify()->success('Data Updated Successfully!');
        return redirect()->route('faqs.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::beginTransaction();
        try {
            $faq = Faq::findOrFail(decrypt($id));
            $faq->delete();
        DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }
        notify()->success('Data Daleted Successfully!');
        return redirect()->route('faqs.index');
    }
}
