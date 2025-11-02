<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $guarded = ['id'];

    protected $appends = [
        'formatted_followup_date',
        'formatted_created_at',
        'formatted_updated_at',
    ];

    public function leadHistories()
    {
        return $this->hasMany(LeadHistory::class)->orderBy('created_at', 'desc');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFormattedFollowupDateAttribute()
    {
        return $this->followup_date ? \Carbon\Carbon::parse($this->followup_date)->format('d-m-Y') : null;
    }

    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at ? \Carbon\Carbon::parse($this->created_at)->format('d-m-Y') : null;
    }

    public function getFormattedUpdatedAtAttribute()
    {
        return $this->updated_at ? \Carbon\Carbon::parse($this->updated_at)->format('d-m-Y') : null;
    }
}
