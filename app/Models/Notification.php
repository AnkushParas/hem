<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Notification extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'notification_title',
        'notification_msg',
        'notification_image',
        'sender_id',
        'receiver_id',
        'aff_id',
        'date_time',
        'notification_type',
        'notification_read_status',
        'created_at',
    ];
}
