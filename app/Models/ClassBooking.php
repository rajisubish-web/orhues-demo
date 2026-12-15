<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassBooking extends Model
{
    public const TYPES = ['booking' => 'Seat booking', 'callback' => 'Call back', 'ceo_call' => 'CEO call'];

    public const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled'];

    public const CALLBACK_TIMES = ['Anytime', 'Morning (9 AM – 12 PM)', 'Afternoon (12 – 4 PM)', 'Evening (4 – 7 PM)'];

    /** The bookable half-hour slots for a paid 1-on-1 call with the CEO. */
    public const CEO_SLOTS = [
        '10:00 AM – 10:30 AM',
        '11:30 AM – 12:00 PM',
        '02:00 PM – 02:30 PM',
        '04:00 PM – 04:30 PM',
        '06:00 PM – 06:30 PM',
    ];

    /** Minutes and fee shown on the "Talk with CEO" popup, and quoted back on submit. */
    public const CEO_CALL_MINUTES = 30;

    public const CEO_CALL_FEE = 500;

    protected $fillable = [
        'type', 'class_batch_id', 'format', 'name', 'phone', 'email', 'seats',
        'city', 'preferred_time', 'preferred_date', 'message', 'status', 'ip_address', 'user_agent',
    ];

    protected $casts = [
        'seats' => 'integer',
        'preferred_date' => 'date',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(ClassBatch::class, 'class_batch_id');
    }
}
