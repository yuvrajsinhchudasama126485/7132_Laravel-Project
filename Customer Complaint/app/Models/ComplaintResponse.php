<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplaintResponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'complaint_id',
        'response_message',
        'responded_by',
        'response_date',
    ];

    /**
     * Attribute type casts.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'response_date' => 'datetime',
        ];
    }

    /**
     * Each response belongs to one complaint.
     */
    public function complaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class);
    }
}
