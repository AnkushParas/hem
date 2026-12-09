<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Contact extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'contact_name',
        'contact_email',
        'contact_msg',
        'user_id',
        'created_at'
    ];
}
