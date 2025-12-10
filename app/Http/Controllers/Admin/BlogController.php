<?php

namespace App\Http\Controllers\Admin;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (\request()->ajax()) {
            $blogs = Blog::latest();
            return DataTables::of($blogs)
                ->addIndexColumn()
                ->editColumn('title', function ($row) {
                    return strlen(strip_tags($row->title)) > 40
                        ? substr(strip_tags($row->title), 0, 40) . '...'
                        : strip_tags($row->title);
                })
                ->addColumn('image', function ($row) {
                    return '<img src="' . asset($row->image) . '" width="100px" height="100px">';
                })
                ->addColumn('action', function ($row) {
                    return view('admin.blog.action', compact('row'));
                })
                 ->addColumn('status', function ($row) {
                    return showStatus($row->status);
                })
                ->addColumn('created_at', function ($row) {
                    return view('common.created_at',compact('row'));
                })
                ->rawColumns(['title','status','image','action','created_at'])
                ->make(true);
        }

        return view('admin.blog.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.blog.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'title' => 'required',
            'image' => 'nullable',
            'intro' => 'nullable',
            'tag' => 'nullable',
            'details_title' => 'nullable',
            'details_image' => 'nullable',
            'content' => 'nullable',
            'content_image' => 'nullable',
            'status' => 'required',
        ]);
        DB::beginTransaction();
        try {
            $validated['slug'] = str_replace(' ', '-', strtolower($request->title));

            if ($request->blog_image_baseImage != null) {
                $baseImage = $request->blog_image_baseImage;

                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "blog-" . time() . ".png";
                $location = public_path('upload/blog/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['image'] = 'upload/blog/' . $image_name;
            }

            if ($request->details_image_baseImage != null) {
                $baseImage = $request->details_image_baseImage;

                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "blog_details-" . time() . ".png";
                $location = public_path('upload/blog/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['details_image'] = 'upload/blog/' . $image_name;
            }

            if ($request->content_image_baseImage != null) {
                $baseImage = $request->content_image_baseImage;

                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "blog_content-" . time() . ".png";
                $location = public_path('upload/blog/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['content_image'] = 'upload/blog/' . $image_name;
            }

            Blog::create($validated);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }
        notify()->success('Data has been saved successfully!');

        return redirect()->route('blogs.index');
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
        $blog = Blog::findOrFail(decrypt($id));
        return view('admin.blog.edit', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required',
            'image' => 'nullable',
            'intro' => 'nullable',
            'tag' => 'nullable',
            'details_title' => 'nullable',
            'details_image' => 'nullable',
            'content' => 'nullable',
            'content_image' => 'nullable',
            'status' => 'required',
        ]);

        DB::beginTransaction();
        try {
            $blog = Blog::findOrFail($id);
            $validated['slug'] = str_replace(' ', '-', strtolower($validated['title']));
            // Handle main blog image
            if (!empty($request->blog_image_baseImage)) {
                if ($blog->image && file_exists(public_path($blog->image))) {
                    unlink(public_path($blog->image));
                }

                $baseImage = $request->blog_image_baseImage;
                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "blog-" . time() . ".png";
                $location = public_path('upload/blog/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['image'] = 'upload/blog/' . $image_name;
            }

            // Handle details image
            if (!empty($request->details_image_baseImage)) {
                if ($blog->details_image && file_exists(public_path($blog->details_image))) {
                    unlink(public_path($blog->details_image));
                }

                $baseImage = $request->details_image_baseImage;
                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "blog_details-" . time() . ".png";
                $location = public_path('upload/blog/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['details_image'] = 'upload/blog/' . $image_name;
            }
            // Handle Content image
            if (!empty($request->content_image_baseImage)) {
                if ($blog->content_image && file_exists(public_path($blog->content_image))) {
                    unlink(public_path($blog->content_image));
                }

                $baseImage = $request->content_image_baseImage;
                $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                $image = base64_decode($base64_str);
                $image_name = "blog_content-" . time() . ".png";
                $location = public_path('upload/blog/');
                if (!file_exists($location)) {
                    mkdir($location, 0755, true);
                }
                file_put_contents($location . '/' . $image_name, $image);
                $validated['content_image'] = 'upload/blog/' . $image_name;
            }

            $blog->update($validated);
            DB::commit();

            notify()->success('Data Updated successfully!');
            return redirect()->route('blogs.index');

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
            $blog = Blog::findOrFail(decrypt($id));

            // Delete blog main image from public path if it exists
            if ($blog->image && file_exists(public_path($blog->image))) {
                unlink(public_path($blog->image));
            }
            // Delete blog details image from public path if it exists
            if ($blog->details_image && file_exists(public_path($blog->details_image))) {
                unlink(public_path($blog->details_image));
            }
            // Delete the blog record
            $blog->delete();
            DB::commit();
            notify()->success('Data Deleted successfully!');
            return redirect()->route('blogs.index');
        } catch (\Exception $e) {
            DB::rollBack();
            report($e); // Optional: helpful for debugging
            notify()->info('Something went wrong!');
            return back();
        }
    }
}
