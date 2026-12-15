<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ClassBatch extends Model
{
    public const FORMATS = ['offline' => 'Offline', 'online' => 'Online'];

    public const STATUSES = ['open' => 'Open for booking', 'closed' => 'Booking closed', 'completed' => 'Completed'];

    /** At or below this many seats the batch shows as "few seats left". */
    public const FEW_SEATS = 5;

    protected $fillable = [
        'batch_number', 'format', 'starts_on', 'ends_on', 'time_label', 'location',
        'total_seats', 'seats_booked', 'status', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'starts_on' => 'date',
        'ends_on' => 'date',
        'batch_number' => 'integer',
        'total_seats' => 'integer',
        'seats_booked' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /** Active batches that have not started yet (or start today), soonest first. */
    public function scopeUpcoming(Builder $q): Builder
    {
        return $q->where('is_active', true)
            ->where('status', '!=', 'completed')
            ->whereDate('starts_on', '>=', today())
            ->orderBy('starts_on')
            ->orderBy('sort_order');
    }

    public function getSeatsLeftAttribute(): int
    {
        return max(0, $this->total_seats - $this->seats_booked);
    }

    /** open | few | full | closed */
    public function getAvailabilityAttribute(): string
    {
        if ($this->status !== 'open') {
            return 'closed';
        }

        return match (true) {
            $this->seats_left === 0 => 'full',
            $this->seats_left <= self::FEW_SEATS => 'few',
            default => 'open',
        };
    }

    public function getIsBookableAttribute(): bool
    {
        return in_array($this->availability, ['open', 'few'], true);
    }

    public function getAvailabilityLabelAttribute(): string
    {
        return match ($this->availability) {
            'full' => 'Fully booked',
            'closed' => 'Booking closed',
            'few' => 'Few seats left',
            default => 'Open for booking',
        };
    }

    /** "Only 5 seats available" / "12 seats available" / "Fully booked" */
    public function getSeatsTextAttribute(): string
    {
        return match ($this->availability) {
            'full' => 'Fully booked',
            'closed' => 'Booking closed',
            'few' => 'Only '.$this->seats_left.' '.Str::plural('seat', $this->seats_left).' available',
            default => $this->seats_left.' seats available',
        };
    }

    /** Share of seats already taken, 0–100, for the availability bar. */
    public function getFilledPercentAttribute(): int
    {
        return $this->total_seats > 0
            ? (int) round(min(100, $this->seats_booked / $this->total_seats * 100))
            : 100;
    }

    public function getFormatLabelAttribute(): string
    {
        return self::FORMATS[$this->format] ?? ucfirst((string) $this->format);
    }

    /** "Batch #22" */
    public function getNameAttribute(): string
    {
        return 'Batch #'.$this->batch_number;
    }

    /** "18 Oct 2026", "27 – 29 Oct 2026" or "30 Oct – 1 Nov 2026" */
    public function getDateLabelAttribute(): string
    {
        $start = $this->starts_on;
        $end = $this->ends_on;

        if (! $start) {
            return '';
        }
        if (! $end || $end->isSameDay($start)) {
            return $start->format('j M Y');
        }
        if ($end->isSameMonth($start)) {
            return $start->format('j').' – '.$end->format('j M Y');
        }

        return $start->format('j M').' – '.$end->format('j M Y');
    }

    /** Option text in the booking form's batch list. */
    public function getOptionLabelAttribute(): string
    {
        return $this->name.' · '.$this->format_label.' · '.$this->date_label
            .' · '.($this->is_bookable ? $this->seats_left.' '.Str::plural('seat', $this->seats_left).' left' : $this->availability_label);
    }
}
