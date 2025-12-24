<?php

namespace App\Http\Controllers\Admin;

use App\Models\Contact;
use App\Models\Subscribe;
use App\Models\ProjectBook;
use Illuminate\Http\Request;
use App\Models\PrivacyPolicy;
use App\Models\TermsCondition;
use App\Models\CalendarRequest;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Yajra\DataTables\Facades\DataTables;


class AdminController extends Controller
{
    public function profile()
    {
        $adminProfile = Auth::guard('web')->user();
        return view('admin.profile.edit',compact('adminProfile'));
    }
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'mobile' => ['nullable','exclude_if:mobile,null'],
            'email' => 'required',
            'password' => ['nullable', 'exclude_if:password,null'],
            'image' => ['nullable','exclude_if:image,null'],

        ]);
        $adminProfile = Auth::guard('web')->user();

        if ($request->hasFile('image')) {
            $path = public_path('/uploads/' . $adminProfile->image);

            if (File::exists($path)) {
                File::delete($path);
            }

            $file = $request->file('image');
            $filename = date('YmdHis') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('/uploads'), $filename);
            $adminProfile->image = $filename;
        }
        if(isset($validated['image'])){
            $validated['image'] = $filename ?? null;
        }
        if (isset($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        }
        if (isset($validated['mobile'])) {
            $validated['mobile'] = $validated['mobile'];
        }
        $adminProfile->update($validated);
        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }
    public function contactIndex()
    {
        if (\request()->ajax()) {
            $contacts = Contact::latest();
            return DataTables::of($contacts)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    return view('admin.contact.action', compact('row'));
                })
                ->addColumn('created_at', function ($row) {
                    return view('common.created_at',compact('row'));
                })
                ->rawColumns(['action','created_at'])
                ->make(true);
        }

        return view('admin.contact.index');
    }

    public function contactDestroy(string $id)
    {
        DB::beginTransaction();
        try {
            Contact::findOrFail(decrypt($id))->delete();
        DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }
        notify()->success('Data Deleted Successfully!');
        return redirect()->route('contact_us');
    }

    public function subscribeIndex()
    {
        if (\request()->ajax()) {
            $subscribes = Subscribe::latest();
            return DataTables::of($subscribes)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    return view('admin.subscribe.action', compact('row'));
                })
                ->addColumn('created_at', function ($row) {
                    return view('common.created_at',compact('row'));
                })
                ->rawColumns(['action','created_at'])
                ->make(true);
        }

        return view('admin.subscribe.index');
    }

    public function subscribeDestroy(string $id)
    {
        DB::beginTransaction();
        try {
            Subscribe::findOrFail(decrypt($id))->delete();
        DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }
        notify()->success('Data Deleted Successfully!');
        return redirect()->route('subscribe');
    }

    public function calendarIndex()
    {
         if (\request()->ajax()) {
            $calendars = CalendarRequest::with('bookCalendar')->latest();
            return DataTables::of($calendars)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    return view('admin.calendar_request.action', compact('row'));
                })
                ->addColumn('created_at', function ($row) {
                    return view('common.created_at',compact('row'));
                })
                ->rawColumns(['action','created_at'])
                ->make(true);
        }

        return view('admin.calendar_request.index');
    }

    public function calendarDestroy(string $id)
    {
        DB::beginTransaction();
        try {
            CalendarRequest::findOrFail(decrypt($id))->delete();
        DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }
        notify()->success('Data Deleted Successfully!');
        return redirect()->route('calendar_request');
    }

    public function projectIndex()
    {
         if (\request()->ajax()) {
            $projects = ProjectBook::where('type', 'project_budget')->latest();
            return DataTables::of($projects)
                ->addIndexColumn()
                ->addColumn('project_title', function ($row) {
                    // Try to return related model's title/name field
                    if ($row->item) {
                        return $row->item->title ?? $row->item->name;
                    }
                    return '—';
                })
                ->editColumn('item_type', function ($row) {
                    return class_basename($row->item_type) ?? '-';
                })
                ->addColumn('action', function ($row) {
                    return view('admin.project_request.action', compact('row'));
                })
                ->addColumn('created_at', function ($row) {
                    return view('common.created_at',compact('row'));
                })
                ->rawColumns(['project_title', 'item_type','action','created_at'])
                ->make(true);
        }

        return view('admin.project_request.index');
    }

    public function clientIndex()
    {
         if (\request()->ajax()) {
            $projects = ProjectBook::where('type', 'client_budget')->latest();
            return DataTables::of($projects)
                ->addIndexColumn()
                ->addColumn('project_title', function ($row) {
                    // Try to return related model's title/name field
                    if ($row->item) {
                        return $row->item->title ?? '—';
                    }
                    return '—';
                })
                ->editColumn('item_type', function ($row) {
                    return class_basename($row->item_type) ?? '-';
                })
                ->addColumn('action', function ($row) {
                    return view('admin.project_request.action', compact('row'));
                })
                ->addColumn('created_at', function ($row) {
                    return view('common.created_at',compact('row'));
                })
                ->rawColumns(['project_title', 'item_type','action','created_at'])
                ->make(true);
        }

        return view('admin.project_request.client_index');
    }

    public function projectShow($id)
    {
        $data = ProjectBook::findOrFail(decrypt($id));
        return view('admin.project_request.show', compact('data'));
    }

    public function projectDestroy(string $id)
    {
        DB::beginTransaction();
        try {
            $project = ProjectBook::findOrFail(decrypt($id));
            $type = $project->type; // store before deleting
            $project->delete();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            notify()->info('Something went wrong!');
            return back();
        }

        notify()->success('Data Deleted Successfully!');

        if ($type === 'client_budget') {
            return redirect()->route('project_request_client');
        }
        return redirect()->route('project_request');
    }

    // privacy and policy

    public function privacyAndPolicy()
    {
        $text = PrivacyPolicy::first(); #
        return view('admin.extra.privacy_policy', compact('text'));
    }

    public function savePrivacyAndPolicy(Request $request)
    {
        $text = PrivacyPolicy::where('id', $request->id)->first();
        $text->text = $request->text;
        $text->save();

        return redirect()->back()->with('success', "Successfully added privacy and policy");
    }

    // terms and condision

    public function termsAndCondition()
    {
        $text = TermsCondition::first();
        return view('admin.extra.terms_condition', compact('text'));
    }

    public function saveTermsAndCondition(Request $request)
    {
        $text = TermsCondition::where('id', $request->id)->first();
        $text->text = $request->text;
        $text->save();

        return redirect()->back()->with('success', "Successfully added terms and condition");
    }
}
