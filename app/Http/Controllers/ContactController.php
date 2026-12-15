<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\ContactMessage;
use App\Models\ContactSubject;
use App\Models\HeroSection;
use App\Models\PageSection;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contact', [
            'hero' => HeroSection::forPage('contact'),
            'pageSections' => PageSection::forPage('contact'),
            'contactSubjects' => ContactSubject::active()->ordered()->get(),
        ]);
    }

    public function store(StoreContactRequest $request)
    {
        $data = $request->safe()->except('website');

        ContactMessage::create(array_merge($data, [
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'is_read' => false,
        ]));

        return back()->with('contact_success', 'Thank you — we will respond shortly.');
    }
}
