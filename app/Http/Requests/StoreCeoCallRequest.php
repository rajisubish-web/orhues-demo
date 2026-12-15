<?php

namespace App\Http\Requests;

use App\Models\ClassBooking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * "Talk with CEO" — a paid 30-minute 1-on-1 slot requested from the Training page.
 *
 * The error bag is kept apart from the seat booking's and the call back's: all
 * three forms can be on the Training page at once, and a shared bag would light
 * up fields in the wrong one.
 */
class StoreCeoCallRequest extends FormRequest
{
    protected $errorBag = 'ceo_call';

    /** How far ahead a slot may be requested. */
    public const WINDOW_DAYS = 60;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40', 'regex:/^[\d\s()+\-.]{6,}$/'],
            // Required here, unlike the call back: the confirmed invite goes by email.
            'email' => ['required', 'email', 'max:180'],
            'preferred_date' => [
                'required',
                'date',
                'after:today',
                'before_or_equal:'.now()->addDays(self::WINDOW_DAYS)->toDateString(),
            ],
            'preferred_time' => ['required', Rule::in(ClassBooking::CEO_SLOTS)],
            // Which card the visitor clicked from — free text, because it also
            // carries the internship tile, which is not a ClassFormat row.
            'context' => ['nullable', 'string', 'max:60'],
            'message' => ['nullable', 'string', 'max:1000'],
            'website' => ['nullable', 'size:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number.',
            'preferred_date.after' => 'Please pick a date from tomorrow onwards.',
            'preferred_date.before_or_equal' => 'Please pick a date within the next '.self::WINDOW_DAYS.' days.',
            'website.size' => 'Spam detected.',
        ];
    }

    public function attributes(): array
    {
        return [
            'preferred_date' => 'preferred date',
            'preferred_time' => 'preferred slot',
        ];
    }
}
