<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Complaint extends Model
{
    use HasFactory;

    public const PRIORITIES = ['Low', 'Medium', 'High', 'Urgent'];

    public const STATUSES = ['Pending', 'In Progress', 'Resolved', 'Rejected'];

    protected $fillable = [
        'complaint_number',
        'customer_id',
        'category_id',
        'subject',
        'complaint_type',
        'description',
        'priority',
        'status',
        'complaint_date',
        'resolution_date',
        'remarks',
    ];

    /**
     * Attribute type casts.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'complaint_date' => 'date',
            'resolution_date' => 'date',
        ];
    }

    /**
     * Each complaint belongs to one customer.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Each complaint belongs to one category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ComplaintCategory::class, 'category_id');
    }

    /**
     * A complaint can have many responses.
     */
    public function responses(): HasMany
    {
        return $this->hasMany(ComplaintResponse::class)->latest('response_date')->latest('id');
    }

    /**
     * Generate the next unique complaint number (e.g., CMP-2026-0001).
     */
    public static function generateComplaintNumber(): string
    {
        $year = now()->format('Y');
        $prefix = "CMP-{$year}-";

        $existingNumbers = static::query()
            ->where('complaint_number', 'like', "{$prefix}%")
            ->pluck('complaint_number');

        $maxSequence = 0;

        foreach ($existingNumbers as $number) {
            if (preg_match('/^' . preg_quote($prefix, '/') . '(\d+)$/', $number, $matches)) {
                $maxSequence = max($maxSequence, (int) $matches[1]);
            }
        }

        return sprintf('%s%04d', $prefix, $maxSequence + 1);
    }

    /**
     * CSS class for priority badge.
     */
    public function priorityBadgeClass(): string
    {
        return match ($this->priority) {
            'Low' => 'badge-priority-low',
            'Medium' => 'badge-priority-medium',
            'High' => 'badge-priority-high',
            'Urgent' => 'badge-priority-urgent',
            default => 'badge-priority-low',
        };
    }

    /**
     * CSS class for status badge.
     */
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'Pending' => 'badge-status-pending',
            'In Progress' => 'badge-status-progress',
            'Resolved' => 'badge-status-resolved',
            'Rejected' => 'badge-status-rejected',
            default => 'badge-status-pending',
        };
    }
}
