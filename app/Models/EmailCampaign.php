<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailCampaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subject',
        'body',
        'schedule_date_time',
        'status',
    ];

    public function emails()
    {
        return $this->hasMany(CampaignEmail::class, 'campaign_id');
    }
}
