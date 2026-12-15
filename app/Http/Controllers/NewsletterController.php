<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscription;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        // The footer form renders on every page, including /contact, which has
        // its own "email" field. Without a named bag a rejected contact submit
        // would light up the newsletter box too, and vice versa.
        $data = $request->validateWithBag('newsletter', [
            'email' => ['required', 'email', 'max:255'],
        ]);

        // Someone re-entering an address they already gave us is not an error —
        // uniqueness is enforced here rather than as a validation failure, so
        // they get the same thank-you either way.
        NewsletterSubscription::firstOrCreate(
            ['email' => $data['email']],
            ['source' => 'footer'],
        );

        return back()->with('newsletter_success', 'Thank you for subscribing!');
    }
}
