<?php

namespace App\Http\Requests;

use App\Models\ClassBatch;
use App\Models\ClassFormat;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** "Book Your Seat" — the Class page form and the header popup share it. */
class StoreClassBookingRequest extends FormRequest
{
    public const MAX_SEATS = 20;

    // Kept apart from the contact form's errors, which can share the page.
    protected $errorBag = 'booking';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40', 'regex:/^[\d\s()+\-.]{6,}$/'],
            'email' => ['required', 'email', 'max:180'],
            'format' => ['required', Rule::in(ClassFormat::query()->pluck('key')->all())],
            'class_batch_id' => ['nullable', 'integer', function (string $attribute, mixed $value, Closure $fail) {
                $batch = ClassBatch::query()->upcoming()->find($value);
                if (! $batch || ! $batch->is_bookable) {
                    $fail('That batch is no longer open for booking. Please pick another.');
                } elseif ($batch->format !== $this->input('format')) {
                    $fail('That batch runs '.strtolower($batch->format_label).'. Pick a matching format or another batch.');
                }
            }],
            'seats' => ['required', 'integer', 'min:1', 'max:'.self::MAX_SEATS],
            'city' => ['required', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:2000'],
            // Honeypot — must be empty
            'website' => ['nullable', 'size:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number.',
            'format.required' => 'Please choose a training format.',
            'format.in' => 'Please choose a training format.',
            'seats.max' => 'For more than '.self::MAX_SEATS.' seats, please call us.',
            'website.size' => 'Spam detected.',
        ];
    }

    public function attributes(): array
    {
        return ['city' => 'city / location', 'seats' => 'number of seats'];
    }
}
