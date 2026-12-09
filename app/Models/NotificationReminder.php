<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class NotificationReminder extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'days',
        'start_time',
        'end_time',
        'times_per_day',
        'timezone',
        'user_id',
    ];
}
