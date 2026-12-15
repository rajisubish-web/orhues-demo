<?php

namespace App\Http\Requests;

use App\Models\ClassBooking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** "Call Us Back" — for visitors who want to talk before booking. */
class StoreClassCallbackRequest extends FormRequest
{
    protected $errorBag = 'callback';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40', 'regex:/^[\d\s()+\-.]{6,}$/'],
            'preferred_time' => ['required', Rule::in(ClassBooking::CALLBACK_TIMES)],
            'message' => ['nullable', 'string', 'max:1000'],
            'website' => ['nullable', 'size:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number.',
            'website.size' => 'Spam detected.',
        ];
    }
}
