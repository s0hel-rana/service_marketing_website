<?php

namespace App\Http\Controllers\Admin;

use App\Models\BookCalendar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class BookCalendarController extends Controller
{
    public function index()
    {
        if (\request()->ajax()) {
            $bookCalendars = BookCalendar::latest();
            return DataTables::of($bookCalendars)
                ->addIndexColumn()
                ->addColumn('image', function ($row) {
                    return '<img src="' . asset($row->image) . '" width="100px" height="100px">';
                })
                ->addColumn('action', function ($row) {
                    return view('admin.book.action', compact('row'));
                })
                 ->addColumn('status', function ($row) {
                    return showStatus($row->status);
                })
                ->addColumn('created_at', function ($row) {
                    return view('common.created_at',compact('row'));
                })
                ->rawColumns(['status','image','action','created_at'])
                ->make(true);
        }

        return view('admin.book.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.book.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'image' => 'nullable',
            'description' => 'nullable',
            'designation' => 'nullable',
            'calender_link' => 'nullable',
            'status' => 'required',
        ]);
        DB::beginTransaction();
        try {
            if ($request->book_image_baseImage != null) {
                $baseImage = $request->book_image_baseImage;

                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "book-" . time() . ".png";
                $location = public_path('upload/book/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['image'] = 'upload/book/' . $image_name;
            }

            BookCalendar::create($validated);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }
        notify()->success('Data has been saved successfully!');

        return redirect()->route('book-calendars.index');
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
        $book = BookCalendar::findOrFail(decrypt($id));
        return view('admin.book.edit', compact('book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'image' => 'nullable',
            'description' => 'nullable',
            'designation' => 'nullable',
            'calender_link' => 'nullable',
            'status' => 'required',
        ]);

        DB::beginTransaction();
        try {
            $book = BookCalendar::findOrFail($id);
            // Handle main book image
            if (!empty($request->book_image_baseImage)) {
                if ($book->image && file_exists(public_path($book->image))) {
                    unlink(public_path($book->image));
                }

                $baseImage = $request->book_image_baseImage;
                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "book-" . time() . ".png";
                $location = public_path('upload/book/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['image'] = 'upload/book/' . $image_name;
            }

            $book->update($validated);
            DB::commit();

            notify()->success('Data Updated successfully!');
            return redirect()->route('book-calendars.index');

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
            $book = BookCalendar::findOrFail(decrypt($id));

            // Delete book main image from public path if it exists
            if ($book->image && file_exists(public_path($book->image))) {
                unlink(public_path($book->image));
            }
            // Delete the book record
            $book->delete();
            DB::commit();
            notify()->success('Data Deleted successfully!');
            return redirect()->route('book-calendars.index');
        } catch (\Exception $e) {
            DB::rollBack();
            report($e); // Optional: helpful for debugging
            notify()->info('Something went wrong!');
            return back();
        }
    }
}
