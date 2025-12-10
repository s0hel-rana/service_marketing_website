<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Contact;
use App\Models\Partner;
use App\Models\Subscribe;
use Illuminate\Http\Request;
use App\Models\CalendarRequest;
use App\Mail\CalendarBookedMail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        $books = \App\Models\BookCalendar::where('status', 'active')->get();
        $testimonials = \App\Models\Testimonial::where('status', 'active')->get();
        $faqs = \App\Models\Faq::where('status', 'active')->get();
        $partners = Partner::where('status','active')->get();
        return view('frontend.contact.index', compact('testimonials', 'faqs', 'partners', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required',
            'email'   => 'required|email',
            'subject' => 'required',
            'message' => 'required',
        ]);

        Contact::create($validated);

        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }

    public function subscribeStore(Request $request)
    {
        $validated = $request->validate([
            'email'   => 'required|email',
        ]);
        Subscribe::create($validated);
        return response()->json(['success' => true]);
    }


    public function bookCalendarStore(Request $request)
    {
        $validated = $request->validate([
            'user_name' => 'required|string|max:255',
            'user_email' => 'required|email|max:255',
            'user_phone' => 'nullable|string|max:20',
            'user_linkedin' => 'nullable|max:255',
            'user_website' => 'nullable|max:255',
            'message' => 'nullable|string',
            'book_id' => 'nullable',
        ]);

        $calendar = CalendarRequest::create($validated);

        $book = \App\Models\BookCalendar::where('id', $validated['book_id'])->first();

        if ($book) {
            Mail::to($book->email)->cc('sajjad@timerni.com')->send(new CalendarBookedMail($calendar));
        }

        // 📩 Send Email
        Mail::to($validated['user_email'])
            ->cc('sajjad@timerni.com')
            ->send(new CalendarBookedMail($calendar));

        return response()->json([
            'status' => 'success',
            'message' => 'Form submitted successfully!',
        ]);
    }

    public function viewCalendar($id)
    {
        $book = \App\Models\BookCalendar::findOrFail($id);
        $books = \App\Models\BookCalendar::where('status', 'active')->get();

        return view('frontend.calendar_view', [
            'book' => $book,
            'books' => $books
        ]);
    }

}
