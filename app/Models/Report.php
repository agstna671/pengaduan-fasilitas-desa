<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Report extends Model
{
    protected $fillable = [
        'ticket_code',
        'hamlet_id',
        'report_category_id',
        'reporter_name',
        'reporter_phone',
        'title',
        'location_detail',
        'description',
        'photo_path',
        'report_source',
        'status',
        'reported_at',
        'archived_at',
        'archive_reason',
    ];

    protected function casts(): array
    {
        return [
            'reported_at' => 'datetime',
            'archived_at' => 'datetime',
        ];
    }

    public function hamlet()
    {
        return $this->belongsTo(Hamlet::class);
    }

    public function category()
    {
        return $this->belongsTo(ReportCategory::class, 'report_category_id');
    }

    public function followUps()
    {
        return $this->hasMany(FollowUp::class);
    }

    public static function generateTicketCode(): string
    {
        do {
            $code = 'ADU-' . date('Y') . '-' . strtoupper(Str::random(8));
        } while (self::where('ticket_code', $code)->exists());

        return $code;
    }

    public function syncStatusFromFollowUps(): void
    {
        $latestFollowUp = $this->followUps()
            ->orderByDesc('action_date')
            ->orderByDesc('id')
            ->first();

        $newStatus = $latestFollowUp ? $latestFollowUp->result_status : 'menunggu';

        if ($this->status !== $newStatus) {
            $this->update(['status' => $newStatus]);
        }
    }
}