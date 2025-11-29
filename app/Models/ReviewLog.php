<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewLog extends Model
{
    protected $table = 'review_logs';
    protected $primaryKey = 'id_log';

    protected $fillable = [
        'id_profile',
        'id_reviewer',
        'review_date',
        'notes',
        'status_at_review',
    ];

    protected $casts = [
        'review_date' => 'datetime',
    ];

    public function applicantProfile(): BelongsTo
    {
        return $this->belongsTo(ApplicantProfile::class, 'id_profile', 'id_profile');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_reviewer', 'id_user');
    }
    public function registration()
{
    return $this->hasOne(Registration::class);
}

public function sentNotifications()
{
    return $this->hasMany(Notification::class, 'sent_by');
}

public function readNotifications()
{
    return $this->belongsToMany(Notification::class, 'notification_reads')
        ->withPivot('read_at')
        ->withTimestamps();
}
}