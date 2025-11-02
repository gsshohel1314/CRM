<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadHistory extends Model
{
    protected $guarded = ['id'];

    protected $appends = [
        'formatted_followup_date',
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFormattedFollowupDateAttribute()
    {
        return $this->followup_date ? \Carbon\Carbon::parse($this->followup_date)->format('d-m-Y') : null;
    }
}
